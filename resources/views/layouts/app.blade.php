<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'AE_ARA')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Quita Vite si te daba guerra --}}
    {{-- @vite(['resources/css/app.css','resources/js/app.js']) --}}

    {{-- Bootstrap 5 (CSS + JS) por CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Un toque mínimo propio (opcional) --}}
    <style>
      body { background:#f8fafc; }
      .app-card { background:#fff; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,.06); }
      .app-footer { color:#64748b; }
    </style>
</head>
<body>
    @include('partials.header')

    <main class="container my-4">
        @yield('content')
    </main>

    @include('partials.footer')
</body>
</html>
