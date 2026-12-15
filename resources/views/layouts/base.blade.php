<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name'))</title>

    <script>
        (() => {
            try {
                const cookie = document.cookie
                    .split('; ')
                    .find((item) => item.startsWith('theme='));
                const theme = cookie ?
                    decodeURIComponent(cookie.split('=').slice(1).join('=')) :
                    'system';
                const dark = theme === 'dark' ||
                    (theme !== 'light' && window.matchMedia('(prefers-color-scheme: dark)').matches);

                document.documentElement.classList.toggle('dark', dark);
                document.documentElement.style.colorScheme = dark ? 'dark' : 'light';
            } catch (error) {
                // Fall back to the light theme if the cookie cannot be read.
            }
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>

<body class="bg-background text-foreground min-h-full font-sans antialiased">
    <x-toast-stack />
    <x-ui.tooltip-layer />

    @yield('content')

    @stack('scripts')
</body>

</html>
