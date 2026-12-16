<x-layout title="Mijn bestanden" class="mx-auto max-w-4xl px-4 py-8 sm:py-12">
    <x-slot:actions>
        <form class="ml-auto text-sm" method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="border border-slate-300 bg-white hover:bg-slate-50">Uitloggen</button>
        </form>
    </x-slot:actions>

    <h1 class="mb-5 wrap-anywhere">Welkom, {{ auth()->user()->name }}!</h1>

    <form class="card mb-6" method="POST" action="{{ route('files.store') }}" enctype="multipart/form-data">
        @csrf
        <h2>Bestand uploaden</h2>
        <label class="mt-1 text-slate-500" for="file">Maximaal 10 MB per bestand</label>
        <div class="mt-4 flex flex-col gap-3 rounded-xl border border-dashed border-blue-200 bg-blue-50 p-4 sm:flex-row sm:items-center">
            <input id="file" name="file" type="file" required class="min-w-0 flex-1"
                @error('file') aria-invalid="true" aria-describedby="file-error" @enderror>
            <span id="file-picker" hidden class="min-w-0 flex-1">
                <button class="mr-2 border border-slate-300 bg-white hover:bg-slate-50" id="choose-file" type="button" aria-describedby="file-name @error('file') file-error @enderror">Bestand kiezen</button>
                <span class="wrap-anywhere" id="file-name" role="status">Geen bestand gekozen</span>
            </span>
            <button class="primary" type="submit">Uploaden</button>
        </div>
        @error('file')
            <p id="file-error">{{ $message }}</p>
        @enderror
    </form>

    <section class="card">
        <h2>Mijn bestanden <span class="ml-1 rounded-full bg-blue-50 px-2 py-1 text-sm text-blue-700">{{ $files->count() }}</span></h2>
        @if (session('file_status'))
            <p role="status">{{ session('file_status') }}</p>
        @endif
        @error('delete')
            <p role="alert">{{ $message }}</p>
        @enderror
        @if ($files->isEmpty())
            <p class="mt-4 rounded-xl bg-slate-50 p-6 text-center text-slate-500">Je hebt nog geen bestanden geüpload.</p>
        @else
            <ul class="mt-3 divide-y divide-slate-200">
                @foreach ($files as $file)
                    <li class="flex flex-wrap items-center gap-2 py-4">
                        <span class="w-full font-medium wrap-anywhere sm:w-auto sm:flex-1">{{ $file->original_name }}</span>
                        @unless ($file->download_only)
                            <a class="action bg-blue-50 text-blue-700 hover:bg-blue-100" href="{{ route('files.preview', $file->id) }}" aria-label="Bekijk {{ $file->original_name }}">Bekijken</a>
                        @endunless
                        <a class="action secondary" href="{{ route('files.download', $file->id) }}" aria-label="Download {{ $file->original_name }}">Downloaden</a>
                        <form method="POST" action="{{ route('files.destroy', $file->id) }}">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-700 hover:bg-red-50" type="submit" aria-label="Verwijder {{ $file->original_name }}">Verwijderen</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    <canvas id="myChart" hidden></canvas>
    @vite('resources/js/app.js')
    <script>
        const fileInput = document.getElementById('file');
        const chooseFile = document.getElementById('choose-file');
        const fileName = document.getElementById('file-name');

        chooseFile.addEventListener('click', () => fileInput.click());
        fileInput.addEventListener('change', () => {
            fileName.textContent = fileInput.files[0]?.name ?? 'Geen bestand gekozen';
        });
        fileInput.addEventListener('invalid', (event) => {
            event.preventDefault();
            fileName.textContent = 'Kies eerst een bestand.';
            chooseFile.focus();
        });

        fileInput.hidden = true;
        document.getElementById('file-picker').hidden = false;
    </script>
</x-layout>
