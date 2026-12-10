@vite(['resources/js/app.js'])

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Uitloggen</button>
</form>
<p>Je bent ingelogd als {{ auth()->user()->name }}.</p>

<form method="POST" action="{{ route('files.store') }}" enctype="multipart/form-data">
    @csrf
    <label for="file">Bestand (maximaal 10 MB)</label>
    <input id="file" name="file" type="file" required
        @error('file') aria-invalid="true" aria-describedby="file-error" @enderror>
    <span id="file-picker" hidden>
        <button id="choose-file" type="button" aria-describedby="file-name @error('file') file-error @enderror">Bestand kiezen</button>
        <span id="file-name" role="status">Geen bestand gekozen</span>
    </span>
    <button type="submit">Uploaden</button>
    @error('file')
        <p id="file-error">{{ $message }}</p>
    @enderror
</form>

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

@if (session('file_status'))
    <p role="status">{{ session('file_status') }}</p>
@endif

<h2>Mijn bestanden</h2>
@error('delete')
    <p role="alert">{{ $message }}</p>
@enderror
@if ($files->isEmpty())
    <p>Je hebt nog geen bestanden geüpload.</p>
@else
    <ul>
        @foreach ($files as $file)
            <li>
                {{ $file->original_name }}
                @unless ($file->download_only)
                    <a href="{{ route('files.preview', $file->id) }}" aria-label="Bekijk {{ $file->original_name }}">Bekijken</a>
                @endunless
                <a href="{{ route('files.download', $file->id) }}" aria-label="Download {{ $file->original_name }}">Downloaden</a>
                <form method="POST" action="{{ route('files.destroy', $file->id) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" aria-label="Verwijder {{ $file->original_name }}">Verwijderen</button>
                </form>
            </li>
        @endforeach
    </ul>
@endif

<canvas id="myChart"></canvas>
