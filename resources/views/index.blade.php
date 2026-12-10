@vite(['resources/js/app.js'])

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Uitloggen</button>
</form>
<p>Je bent ingelogd als {{ auth()->user()->name }}.</p>

<canvas id="myChart"></canvas>
