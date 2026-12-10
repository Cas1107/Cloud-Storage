<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registreren | Cloud Storage</title>
</head>
<body>
    <main>
        <section aria-labelledby="registration-heading">
            <h1 id="registration-heading">Account aanmaken</h1>

            <form method="POST" action="{{ route('register.store') }}">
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
                    <p id="password-hint">Gebruik minimaal 8 tekens.</p>
                    @error('password')
                        <p id="password-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation">Herhaal je wachtwoord</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
                </div>

                <button type="submit">Registreren</button>
            </form>

            <p><a href="{{ route('login') }}">Inloggen</a></p>
        </section>
    </main>
</body>
</html>
