@php
    $sitio = config('portfolio.sitio');
    $titulo = $perfil['nombre'].' — Desarrollador Web Full Stack';
    $descripcion = $perfil['titulo'].'. Creador de Conexoo y Wildoow. React, Next.js, TypeScript, Laravel y agentes de IA.';
@endphp
<!DOCTYPE html>
<html lang="es" class="antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $titulo }}</title>
    <meta name="description" content="{{ $descripcion }}">
    <meta name="theme-color" content="#10162b">
    <link rel="canonical" href="{{ $sitio }}/">

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    {{-- Absolute URLs on purpose: the static export rewrites APP_URL to root-relative paths, which crawlers reject --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $perfil['nombre'] }}">
    <meta property="og:locale" content="es_ES">
    <meta property="og:url" content="{{ $sitio }}/">
    <meta property="og:title" content="{{ $titulo }}">
    <meta property="og:description" content="{{ $descripcion }}">
    <meta property="og:image" content="{{ $sitio }}/images/og.jpg">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $perfil['nombre'] }} — {{ $perfil['titulo'] }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $titulo }}">
    <meta name="twitter:description" content="{{ $descripcion }}">
    <meta name="twitter:image" content="{{ $sitio }}/images/og.jpg">

    {{-- Aplica el tema antes de pintar para evitar el parpadeo --}}
    <script>
        (() => {
            let tema = null;
            try { tema = localStorage.getItem('tema'); } catch (e) {}
            if (!tema) tema = matchMedia('(prefers-color-scheme: dark)').matches ? 'oscuro' : 'claro';
            document.documentElement.dataset.theme = tema;

            // Activa las animaciones de scroll; si el JS no llega a cargar, se muestra todo
            document.documentElement.classList.add('js');
            setTimeout(() => {
                if (!document.documentElement.classList.contains('reveal-ready')) {
                    document.documentElement.classList.remove('js');
                }
            }, 3000);
        })();
    </script>

    {{-- @vite does not emit the self-hosted font faces; without this the page falls back to system fonts --}}
    {{ Vite::fonts() }}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-paper font-sans text-ink">

    @include('portfolio.partials.nav')

    <main class="overflow-x-clip">
        @yield('content')
    </main>

</body>
</html>
