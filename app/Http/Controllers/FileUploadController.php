<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadController extends Controller
{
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

        return to_route('home')->with('upload_status', 'Bestand geüpload: '.$originalName);
    }
}
