<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Latihan Laravel Pertemuan 13')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a class="site-brand" href="{{ route('home') }}">Latihan Laravel 13</a>
            <nav aria-label="Navigasi utama">
                <ul class="nav-list">
                    <li>
                        <a
                            class="nav-link"
                            href="{{ route('home') }}"
                            @if (request()->routeIs('home')) aria-current="page" @endif
                        >Hello World</a>
                    </li>
                    <li>
                        <a
                            class="nav-link"
                            href="{{ route('about') }}"
                            @if (request()->routeIs('about')) aria-current="page" @endif
                        >Tentang</a>
                    </li>
                    <li>
                        <a
                            class="nav-link"
                            href="{{ route('greet') }}"
                            @if (request()->routeIs('greet')) aria-current="page" @endif
                        >Sapa</a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="site-main">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>Tugas Pertemuan 13: Latihan Routing dan View di Laravel {{ app()->version() }}.</p>
        </div>
    </footer>
</body>
</html>
