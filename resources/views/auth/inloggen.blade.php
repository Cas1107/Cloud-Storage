<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inloggen | Cloud Storage</title>
</head>
<body>
    <main>
        <h1>Inloggen</h1>

        @if (session('status'))
            <p role="status">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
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

            <button type="submit">Inloggen</button>
        </form>

        <form method="GET" action="{{ route('register') }}">
            <button type="submit">Account aanmaken</button>
        </form>
    </main>
</body>
</html>
