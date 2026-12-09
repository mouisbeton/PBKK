<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Hello Laravel')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand bg-white border-bottom">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">Hello Laravel</a>
        <div class="navbar-nav">
            <a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold' : '' }}" href="{{ route('home') }}">/</a>
            <a class="nav-link" href="{{ route('helo') }}">/helo</a>
            <a class="nav-link {{ request()->routeIs('hello') ? 'active fw-semibold' : '' }}" href="{{ route('hello') }}">/hello</a>
            <a class="nav-link {{ request()->routeIs('sapa') ? 'active fw-semibold' : '' }}" href="{{ route('sapa', 'Bima') }}">/sapa/Bima</a>
            <a class="nav-link {{ request()->routeIs('products.index') ? 'active fw-semibold' : '' }}" href="{{ route('products.index') }}">/products</a>
        </div>
    </div>
</nav>
<main class="container py-5 flex-grow-1">
    @yield('content')
</main>
<footer class="border-top bg-white py-3 text-center text-secondary small">
    Laravel {{ app()->version() }} &middot; PHP {{ PHP_VERSION }}
</footer>
</body>
</html>
