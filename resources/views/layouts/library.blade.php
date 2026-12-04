<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'PRUDENT LIBRARY – SMK PRUDENT SCHOOL')</title>
    <meta name="description"
        content="@yield('meta_description', 'Prudent Library SMK Prudent School — Knowledge Begins Here. Pusat informasi dan layanan perpustakaan digital sekolah.')" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/library.css') }}" />
</head>

<body>
    <div class="lib-cursor-glow" id="libCursorGlow" aria-hidden="true"></div>
    <header class="lib-header">
        <div class="container lib-nav-wrap">
            <a href="{{ route('library.home') }}" class="lib-brand" aria-label="Prudent Library Beranda">
                <div class="lib-brand-logo" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M12 6.5C9.5 4.8 5.5 5 3 6.5V19C5.5 17.5 9.5 17.3 12 19C14.5 17.3 18.5 17.5 21 19V6.5C18.5 5 14.5 4.8 12 6.5Z"
                            stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                        <path d="M12 6.5V19" stroke="#D4AF37" stroke-width="2" />
                    </svg>
                </div>
                <div>
                    <span class="lib-brand-title">PRUDENT LIBRARY</span>
                    <span class="lib-brand-sub">SMK PRUDENT SCHOOL</span>
                </div>
            </a>

            <nav aria-label="Navigasi Prudent Library">
                <ul class="lib-nav" id="libNav">
                    <li><a href="{{ route('library.home') }}" class="{{ request()->routeIs('library.home') ? 'active' : '' }}">Beranda</a></li>
                    <li><a href="{{ route('library.tentang-perpustakaan') }}" class="{{ request()->routeIs('library.tentang-perpustakaan') ? 'active' : '' }}">Tentang Perpustakaan</a></li>
                    <li><a href="{{ route('library.about') }}" class="{{ request()->routeIs('library.about') ? 'active' : '' }}">Tentang Kami</a></li>
                    <li><a href="{{ route('library.catalog') }}" class="{{ request()->routeIs('library.catalog', 'library.book') ? 'active' : '' }}">Katalog Buku</a></li>
                    <li><a href="{{ route('library.rules') }}" class="{{ request()->routeIs('library.rules') ? 'active' : '' }}">Tata Tertib</a></li>
                    <li><a href="{{ route('library.guide') }}" class="{{ request()->routeIs('library.guide') ? 'active' : '' }}">Panduan Pengunjung</a></li>
                    <li><a href="{{ route('library.services') }}" class="{{ request()->routeIs('library.services') ? 'active' : '' }}">Layanan</a></li>
                    <li><a href="{{ route('library.news') }}" class="{{ request()->routeIs('library.news*') ? 'active' : '' }}">Informasi &amp; Berita</a></li>
                    <li><a href="{{ route('library.gallery') }}" class="{{ request()->routeIs('library.gallery') ? 'active' : '' }}">Galeri</a></li>
                    <li><a href="{{ route('library.faq') }}" class="{{ request()->routeIs('library.faq') ? 'active' : '' }}">FAQ</a></li>
                    <li><a href="{{ route('library.contact') }}" class="{{ request()->routeIs('library.contact') ? 'active' : '' }}">Kontak</a></li>
                </ul>
            </nav>

            <div class="lib-nav-actions">
                <button type="button" class="lib-icon-btn" id="libSearchToggle" aria-label="Cari buku" title="Cari Buku">
                    🔍
                </button>
                @auth
                    @if (auth()->user()->is_admin)
                        <a href="{{ route('library.admin.dashboard') }}" class="btn btn-gold btn-sm">Admin</a>
                    @else
                        <a href="{{ route('library.admin.login') }}" class="btn btn-primary btn-sm">Login Admin</a>
                    @endif
                @else
                    <a href="{{ route('library.admin.login') }}" class="btn btn-primary btn-sm">Login Admin</a>
                @endauth
                <button type="button" class="lib-hamburger" id="libHamburger" aria-label="Buka menu navigasi"
                    aria-expanded="false" aria-controls="libNav">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>

        <div class="lib-search-drawer" id="libSearchDrawer">
            <div class="container">
                <form action="{{ route('library.catalog') }}" method="GET" class="lib-search-form">
                    <input type="search" id="libQuickSearchInput" name="q" class="lib-input"
                        placeholder="Cari judul buku, penulis, penerbit, atau kode buku (mis. PL-001)..." />
                    <button type="submit" class="btn btn-primary">Cari Buku</button>
                </form>
            </div>
        </div>
    </header>

    <main>
        @if (session('success'))
            <div class="container" style="padding-top: 18px;">
                <div class="alert alert-success">{{ session('success') }}</div>
            </div>
        @endif
        @if (session('error'))
            <div class="container" style="padding-top: 18px;">
                <div class="alert alert-error">{{ session('error') }}</div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="lib-footer">
        <div class="container">
            <div class="lib-footer-grid">
                <div>
                    <h3>PRUDENT LIBRARY</h3>
                    <p style="color:#FDE68A;font-weight:600;margin-bottom:8px;">SMK PRUDENT SCHOOL</p>
                    <p style="margin-bottom:10px;"><em>“Knowledge Begins Here.”</em> — Temukan Ilmu, Bangun Wawasan, Wujudkan Masa Depan.</p>
                    <a href="{{ route('home') }}" style="color:#93C5FD;font-size:0.88rem;">← Kembali ke Website Utama SMK Prudent School</a>
                </div>
                <div>
                    <h4>Navigasi Website</h4>
                    <ul class="lib-footer-links">
                        <li><a href="{{ route('library.home') }}">Beranda</a></li>
                        <li><a href="{{ route('library.about') }}">Tentang Kami</a></li>
                        <li><a href="{{ route('library.catalog') }}">Katalog Buku</a></li>
                        <li><a href="{{ route('library.rules') }}">Tata Tertib</a></li>
                        <li><a href="{{ route('library.guide') }}">Panduan Pengunjung</a></li>
                        <li><a href="{{ route('library.services') }}">Layanan</a></li>
                        <li><a href="{{ route('library.news') }}">Informasi &amp; Berita</a></li>
                        <li><a href="{{ route('library.gallery') }}">Galeri</a></li>
                        <li><a href="{{ route('library.faq') }}">FAQ</a></li>
                        <li><a href="{{ route('library.contact') }}">Kontak</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Kontak &amp; Jam Operasional</h4>
                    <p style="font-size:0.88rem;margin-bottom:8px;">
                        {{ $settings['contact_address'] ?? 'SMK Prudent School, Kota Tangerang' }}
                    </p>
                    <p style="font-size:0.88rem;margin-bottom:8px;">
                        <strong>Jam Operasional:</strong><br />
                        {{ $settings['contact_hours'] ?? 'Senin – Jumat: 07.30 – 15.00 WIB' }}
                    </p>
                </div>
            </div>
            <div class="lib-footer-bottom">
                <span>Copyright © 2026 Prudent Library. All Rights Reserved.</span>
                <span>SMK Prudent School • Digital Library System</span>
            </div>
        </div>
    </footer>

    <div class="lib-lightbox" id="libLightbox" role="dialog" aria-modal="true">
        <div class="lib-lightbox-box">
            <button type="button" class="lib-lightbox-close" id="libLightboxClose" aria-label="Tutup">&times;</button>
            <img id="libLightboxImg" src="" alt="" />
            <div style="padding:16px 20px;">
                <h4 id="libLightboxTitle" style="margin-bottom:4px;"></h4>
                <p id="libLightboxCaption" style="margin:0;color:var(--text-muted);font-size:0.9rem;"></p>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/library-qr.js') }}"></script>
    <script src="{{ asset('js/library.js') }}"></script>
</body>

</html>
