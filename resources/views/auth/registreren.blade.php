<x-layout title="Registreren" class="mx-auto flex min-h-dvh max-w-md flex-col justify-center px-4 py-8">
    <div class="card">
        <h1 id="registration-heading">Account aanmaken</h1>

        <form class="mt-6 space-y-4" method="POST" action="{{ route('register.store') }}">
            @csrf

            <div>
                <label for="name">Naam</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required maxlength="100"
                    @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                @error('name')
                    <p id="name-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email">E-mailadres</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required maxlength="255"
                    @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                @error('email')
                    <p id="email-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password">Wachtwoord</label>
                <input id="password" name="password" type="password" autocomplete="new-password" required minlength="8"
                    aria-describedby="password-hint{{ $errors->has('password') ? ' password-error' : '' }}"
                    @error('password') aria-invalid="true" @enderror>
                <p id="password-hint" class="mt-1 text-slate-500">Gebruik minimaal 8 tekens.</p>
                @error('password')
                    <p id="password-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation">Herhaal je wachtwoord</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
            </div>

            <button class="primary w-full py-3" type="submit">Registreren</button>
        </form>

        <p class="mt-6 text-center">
            Al een account?
            <a class="link" href="{{ route('login') }}">Inloggen</a>
        </p>
    </div>
</x-layout>
