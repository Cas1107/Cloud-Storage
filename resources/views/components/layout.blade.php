<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Cloud Storage</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-100 text-sm text-slate-700">
    <main {{ $attributes }}>
        <div class="mb-6 flex items-center gap-2 text-lg font-bold text-slate-900">
            <img src="{{ asset('images/logo.svg') }}" width="36" height="36" alt="">
            <span>Cloud Storage</span>
            {{ $actions ?? '' }}
        </div>
        {{ $slot }}
    </main>
</body>
</html>
