<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="bg-blue-200 min-h-screen flex flex-col">

    <x-header />

    <main class="flex-1">
        {{ $slot }}
    </main>

    <x-footer />

    @livewireScripts
</body>
</html>
