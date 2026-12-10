@vite(['resources/js/app.js'])

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Uitloggen</button>
</form>
<p>Je bent ingelogd als {{ auth()->user()->name }}.</p>

<form method="POST" action="{{ route('files.store') }}" enctype="multipart/form-data">
    @csrf
    <label for="file">Kies een bestand (maximaal 10 MB)</label>
    <input id="file" name="file" type="file" required
        @error('file') aria-invalid="true" aria-describedby="file-error" @enderror>
    <button type="submit">Uploaden</button>
    @error('file')
        <p id="file-error">{{ $message }}</p>
    @enderror
</form>

@if (session('upload_status'))
    <p role="status">{{ session('upload_status') }}</p>
@endif

<canvas id="myChart"></canvas>
