<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Blog by Vero')</title>
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >
    <script>
        window.Laravel = {
            csrfToken: "{{ csrf_token() }}",
            banUrl: "{{ route('ban.self') }}"
        };
    </script>
    <!-- Styles / Scripts -->
    <script type="importmap">
        {
            "imports": {
                "three": "https://cdn.jsdelivr.net/npm/three@0.163.0/build/three.module.min.js"
            }
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script async src="https://ga.jspm.io/npm:es-module-shims@1.7.1/dist/es-module-shims.js"></script>
    <script type="module" src="https://cdn.jsdelivr.net/npm/@google/model-viewer@3.5.0/dist/model-viewer-module.min.js"></script>
    <script type="module" src="https://cdn.jsdelivr.net/npm/@google/model-viewer-effects@1.3.0/dist/model-viewer-effects.min.js"></script>
    @stack('scripts')
</head>

<body
    class="text-foreground bg-background-primary relative flex min-h-dvh flex-col items-center justify-center text-base"
>
    @yield('body')

    @hasSection('show-home-button')
        <x-button
            x-data="{ inIframe: window.self !== window.top }"
            x-show="!inIframe"
            x-cloak
            class="z-100 font-emoji fixed bottom-4 left-4 text-2xl px-3"
            href="{{ url('/') }}"
        >
            1
        </x-button>
    @endif
</body>

</html>
