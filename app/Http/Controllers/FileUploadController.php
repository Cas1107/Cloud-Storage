<?php

namespace App\Http\Controllers;

use Illuminate\Database\Query\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class FileUploadController extends Controller
{
    private const PREVIEW_TYPES = [
        'application/pdf', 'text/plain',
        'image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/avif',
        'audio/mpeg', 'audio/ogg', 'audio/wav', 'audio/x-wav',
        'video/mp4', 'video/webm',
    ];

    private function ownFiles(Request $request): Builder
    {
        return DB::table('files')->where('owner_id', $request->user()->id)->whereNull('deleted_at');
    }

    private function isDownloadOnly(object $file): bool
    {
        return Str::endsWith(strtolower($file->original_name), ['.docx', '.zip', '.svg', '.svgz'])
            || in_array($file->mime_type, [
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'application/zip',
                'application/x-zip',
                'application/x-zip-compressed',
                'image/svg+xml',
            ], true);
    }

    public function index(Request $request): View
    {
        $files = $this->ownFiles($request)->orderByDesc('id')->get(['id', 'original_name', 'mime_type']);
        foreach ($files as $file) {
            $file->download_only = $this->isDownloadOnly($file);
        }

        return view('index', ['files' => $files]);
    }

    private function localPath(string $storagePath): string
    {
        $path = Storage::disk('local')->path($storagePath);
        abort_unless(is_file($path), 404);

        return $path;
    }

    public function preview(Request $request, string $id): BinaryFileResponse|RedirectResponse
    {
        $file = $this->ownFiles($request)->where('id', $id)->firstOrFail();
        $path = $this->localPath($file->storage_path);

        if ($this->isDownloadOnly($file)) {
            return to_route('files.download', $id);
        }

        if (! in_array($file->mime_type, self::PREVIEW_TYPES, true)) {
            return to_route('home')->with('file_status', 'Voor '.$file->original_name.' is geen voorbeeld beschikbaar. Gebruik Downloaden om het bestand te openen.');
        }

        return response()->download($path, $file->original_name, [
            'Content-Type' => $file->mime_type,
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'; img-src 'self'; media-src 'self'; object-src 'self'; frame-ancestors 'none'",
            'Cache-Control' => 'no-store',
        ], 'inline')->setPrivate();
    }

    public function download(Request $request, string $id): BinaryFileResponse
    {
        $file = $this->ownFiles($request)->where('id', $id)->firstOrFail();

        return response()->download($this->localPath($file->storage_path), $file->original_name, [
            'Content-Type' => 'application/octet-stream',
            'Cache-Control' => 'no-store',
        ])->setPrivate();
    }

    public function destroy(Request $request, string $id): RedirectResponse
    {
        $name = DB::transaction(function () use ($request, $id): string {
            $query = $this->ownFiles($request)->where('id', $id);
            $file = $query->lockForUpdate()->firstOrFail();
            $query->update(['deleted_at' => now()]);

            if (! Storage::disk('local')->delete($file->storage_path)) {
                throw ValidationException::withMessages([
                    'delete' => 'Verwijderen is mislukt. Probeer het opnieuw.',
                ]);
            }

            return $file->original_name;
        });

        return to_route('home')->with('file_status', 'Bestand verwijderd: '.$name);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['bail', 'required', 'file', 'max:10240'],
        ], [
            'file.required' => 'Kies een bestand.',
            'file.file' => 'Kies een geldig bestand.',
            'file.uploaded' => 'Het uploaden is mislukt. Kies een bestand van maximaal 10 MB.',
            'file.max' => 'Het bestand mag maximaal 10 MB zijn.',
        ]);

        $file = $request->file('file');
        $ownerId = $request->user()->id;
        $originalName = Str::substr($file->getClientOriginalName(), 0, 255);
        $mimeType = $file->getMimeType() ?? 'application/octet-stream';
        $size = $file->getSize();
        $path = $file->storeAs('uploads/'.$ownerId, (string) Str::uuid(), 'local');
        $errorMessage = 'Het bestand kon niet worden opgeslagen. Probeer het opnieuw.';

        if ($path === false) {
            return back()->withErrors(['file' => $errorMessage]);
        }

        try {
            DB::table('files')->insert([
                'owner_id' => $ownerId,
                'original_name' => $originalName,
                'storage_path' => $path,
                'mime_type' => $mimeType,
                'size_bytes' => $size,
            ]);
        } catch (QueryException $exception) {
            Storage::disk('local')->delete($path);
            report($exception);

            return back()->withErrors(['file' => $errorMessage]);
        }

        return to_route('home')->with('file_status', 'Bestand geüpload: '.$originalName);
    }
}
