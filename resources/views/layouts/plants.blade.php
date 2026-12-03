<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'KGPCC14 • Katalog Tanaman Hias & Obat')</title>
    <meta name="description"
        content="@yield('meta_description', 'Ensiklopedia botani digital kelompok KGPCC14: Kumis Kucing, Kastuba Merah, Lidah Buaya, Bunga Krisan, Lili Paris, dan Pucuk Kuning.')" />
    <link rel="stylesheet" href="{{ asset('css/plants.css') }}" />
</head>

<body>
    <header class="site-header">
        <div class="container nav-inner">
            <a class="brand" href="{{ route('plants.index') }}">
                <span class="brand-badge">KGPCC14</span>
                <span>Ensiklopedia Tanaman</span>
            </a>
            <nav class="nav-links">
                <a class="btn btn-outline btn-sm" href="{{ route('home') }}">← Beranda Utama</a>
                @yield('nav_actions')
            </nav>
        </div>
    </header>

    <main class="container" @yield('main_attributes')>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            @yield('footer_text')
        </div>
    </footer>
</body>

</html>
