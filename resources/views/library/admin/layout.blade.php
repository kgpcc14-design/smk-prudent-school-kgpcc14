<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Dashboard Admin – PRUDENT LIBRARY')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/library.css') }}" />
</head>

<body>
    <header class="lib-header">
        <div class="container lib-nav-wrap">
            <a href="{{ route('library.admin.dashboard') }}" class="lib-brand">
                <div class="lib-brand-logo" aria-hidden="true">🛡️</div>
                <div>
                    <span class="lib-brand-title">ADMIN PRUDENT LIBRARY</span>
                    <span class="lib-brand-sub">{{ auth()->user()->name ?? 'Pengelola' }}</span>
                </div>
            </a>

            <nav aria-label="Navigasi Admin">
                <ul class="lib-nav" id="libNav">
                    <li><a href="{{ route('library.admin.dashboard') }}" class="{{ request()->routeIs('library.admin.dashboard') ? 'active' : '' }}">Ringkasan</a></li>
                    <li><a href="{{ route('library.admin.books') }}" class="{{ request()->routeIs('library.admin.books') ? 'active' : '' }}">Buku</a></li>
                    <li><a href="{{ route('library.admin.categories') }}" class="{{ request()->routeIs('library.admin.categories') ? 'active' : '' }}">Kategori</a></li>
                    <li><a href="{{ route('library.admin.news') }}" class="{{ request()->routeIs('library.admin.news') ? 'active' : '' }}">Berita</a></li>
                    <li><a href="{{ route('library.admin.gallery') }}" class="{{ request()->routeIs('library.admin.gallery') ? 'active' : '' }}">Galeri</a></li>
                    <li><a href="{{ route('library.admin.visits') }}" class="{{ request()->routeIs('library.admin.visits') ? 'active' : '' }}">Kunjungan</a></li>
                    <li><a href="{{ route('library.admin.settings') }}" class="{{ request()->routeIs('library.admin.settings') ? 'active' : '' }}">Pengaturan</a></li>
                </ul>
            </nav>

            <div class="lib-nav-actions">
                <a href="{{ route('library.home') }}" class="btn btn-outline btn-sm">Lihat Web</a>
                <form action="{{ route('library.admin.logout') }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                </form>
                <button type="button" class="lib-hamburger" id="libHamburger" aria-label="Buka menu admin">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
    </header>

    <main class="lib-section" style="padding-top:28px;">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-error">
                    <ul style="margin:0;padding-left:18px;">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <script src="{{ asset('js/library.js') }}"></script>
</body>

</html>
