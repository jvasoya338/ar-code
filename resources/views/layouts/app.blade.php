<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <a class="brand" href="{{ route('products.index') }}">{{ config('app.name') }}</a>
        <nav class="site-nav" aria-label="Primary navigation">
            <a href="{{ route('products.index') }}">Products</a>
            @can('manage-products')
                <a href="{{ route('admin.products.index') }}">Manage products</a>
            @endcan
            @auth
                <form action="{{ route('logout') }}" method="POST">@csrf<button class="link-button">Sign out</button></form>
            @else
                <a href="{{ route('login') }}">Admin sign in</a>
            @endauth
        </nav>
    </header>

    <main class="page-shell">
        @if (session('status'))
            <div class="flash" role="status">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>

    <x-product-3d-viewer />
</body>
</html>
