<x-layout title="Inloggen" class="mx-auto flex min-h-dvh max-w-md flex-col justify-center px-4 py-8">
    <div class="card">
        <h1>Inloggen</h1>

        @if (session('status'))
            <p role="status">{{ session('status') }}</p>
        @endif

        <form class="mt-6 space-y-4" method="POST" action="{{ route('login.store') }}">
            @csrf

            <div>
                <label for="email">E-mailadres</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required maxlength="255"
                    @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                @error('email')
                    <p id="email-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password">Wachtwoord</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required
                    @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                @error('password')
                    <p id="password-error">{{ $message }}</p>
                @enderror
            </div>

            <button class="primary w-full py-3" type="submit">Inloggen</button>
        </form>

        <p class="mt-6 text-center">
            Nog geen account?
            <a class="link" href="{{ route('register') }}">Account aanmaken</a>
        </p>
    </div>
</x-layout>
