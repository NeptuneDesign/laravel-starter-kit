<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta
            content="width=device-width, initial-scale=1.0"
            name="viewport"
        />

        <title>
            {{ filled($title ?? null) ? $title . ' - ' . config('app.name', 'Laravel') : config('app.name', 'Laravel') }}
        </title>

        <link
            href="/favicon.ico"
            rel="icon"
            sizes="any"
        >
        <link
            href="/favicon.svg"
            rel="icon"
            type="image/svg+xml"
        >
        <link
            href="/apple-touch-icon.png"
            rel="apple-touch-icon"
        >

        <link
            href="https://fonts.bunny.net"
            rel="preconnect"
        >
        <link
            href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap"
            rel="stylesheet"
        />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-white font-sans antialiased">
        {{ $slot }}

        @fluxScripts
    </body>
</html>
