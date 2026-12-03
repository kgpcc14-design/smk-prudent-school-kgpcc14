<!DOCTYPE html>
<html lang="id" data-theme="dark">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Website Profil Jurusan SMK Prudent School — Explore Your Future')</title>
    <meta name="description"
        content="@yield('meta_description', 'Website informasi kompetensi keahlian SMK Prudent School: DKV, MPLB, TJKT, dan AKL. Discover Your Potential, Create Your Future.')" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/kgpcc14.css') }}?v=20261203-2" />
</head>

<body>
    <div class="scroll-progress" id="scrollProgress" aria-hidden="true"></div>

    <canvas id="bgCanvas" aria-hidden="true"></canvas>
    <div class="ambient-orbs" aria-hidden="true">
        <span class="orb orb-1"></span>
        <span class="orb orb-2"></span>
        <span class="orb orb-3"></span>
    </div>

    @include('partials.header')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <script src="{{ asset('js/kgpcc14.js') }}?v=20261203-2"></script>
</body>

</html>
