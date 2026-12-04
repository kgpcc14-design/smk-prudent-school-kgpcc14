    <header class="site-header" id="siteHeader">
        <div class="container nav-container">
            <a href="#beranda" class="brand" aria-label="SMK Prudent School Beranda">
                <div class="brand-logo">
                    <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <defs>
                            <linearGradient id="logoGrad" x1="0" y1="0" x2="48" y2="48" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#6366f1" />
                                <stop offset="1" stop-color="#06b6d4" />
                            </linearGradient>
                        </defs>
                        <rect width="48" height="48" rx="14" fill="url(#logoGrad)" />
                        <path d="M24 11L36 17.5L24 24L12 17.5L24 11Z" fill="white" />
                        <path d="M16 22.5V31.5C16 34 19.5 36.5 24 36.5C28.5 36.5 32 34 32 31.5V22.5L24 26.8L16 22.5Z"
                            fill="white" fill-opacity="0.88" />
                    </svg>
                </div>
                <div class="brand-text">
                    <span class="brand-title">SMK PRUDENT SCHOOL</span>
                    <span class="brand-sub">Explore Your Future</span>
                </div>
            </a>

            <nav aria-label="Navigasi Utama">
                <ul class="nav-links" id="navLinks">
                    <li><a href="#beranda" class="nav-link active">Beranda</a></li>
                    <li class="nav-item-dropdown">
                        <a href="#jurusan" class="nav-link dropdown-trigger" aria-haspopup="true" aria-expanded="false">
                            <span>Kompetensi Keahlian</span>
                            <span class="dropdown-caret" aria-hidden="true">▾</span>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="#jurusan" class="dropdown-link" data-target-major="tjkt">TKJ — Teknik Komputer &amp; Jaringan</a></li>
                            <li><a href="#jurusan" class="dropdown-link" data-target-major="dkv">DKV — Desain Komunikasi Visual</a></li>
                            <li><a href="#jurusan" class="dropdown-link" data-target-major="akl">AKL — Akuntansi &amp; Keuangan Lembaga</a></li>
                            <li><a href="#jurusan" class="dropdown-link" data-target-major="mplb">MPLB — Manajemen Perkantoran &amp; Layanan Bisnis</a></li>
                        </ul>
                    </li>
                    <li><a href="#kegiatan" class="nav-link">Kegiatan</a></li>
                    <li class="nav-item-dropdown">
                        <a href="#perusahaan" class="nav-link dropdown-trigger" aria-haspopup="true" aria-expanded="false">
                            <span>Perusahaan</span>
                            <span class="dropdown-caret" aria-hidden="true">▾</span>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="#perusahaan-dokumentasi" class="dropdown-link">A. Dokumentasi Kegiatan</a></li>
                            <li><a href="#perusahaan-pembuatan-konten" class="dropdown-link">B. Dokumentasi Pembuatan Konten</a></li>
                            <li><a href="#perusahaan-poster" class="dropdown-link">C. Poster Kebersihan</a></li>
                            <li><a href="#perusahaan-poster-jualan" class="dropdown-link">D. Poster Jualan</a></li>
                            <li><a href="#perusahaan-inventaris" class="dropdown-link">E. Data Inventaris Laptop</a></li>
                            <li><a href="#perusahaan-drive" class="dropdown-link">F. Drive Perusahaan</a></li>
                        </ul>
                    </li>
                    <li><a href="#tentang" class="nav-link">Tentang Kami</a></li>
                    <li class="nav-item-dropdown">
                        <a href="#tanaman" class="nav-link dropdown-trigger" aria-haspopup="true" aria-expanded="false">
                            <span>Tanaman</span>
                            <span class="dropdown-caret" aria-hidden="true">▾</span>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="{{ route('plants.index') }}" class="dropdown-link">🌿 Katalog Tanaman</a></li>
                            @foreach ($plants as $plant)
                                <li><a href="{{ route('plants.show', $plant['slug']) }}" class="dropdown-link">{{ $plant['code'] }} — {{ $plant['name'] }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                    <li><a href="{{ route('library.home') }}" class="nav-link">Perpustakaan</a></li>
                    <li><a href="#kontak" class="nav-link">Kontak</a></li>
                </ul>
            </nav>

            <div class="nav-actions">
                <button class="theme-toggle" id="themeToggle" type="button" aria-label="Ubah tema gelap atau terang"
                    title="Ubah Tema">
                    <span class="icon-sun" aria-hidden="true">☀️</span>
                    <span class="icon-moon" aria-hidden="true">🌙</span>
                </button>
                <button class="hamburger" id="hamburgerBtn" type="button" aria-label="Buka menu navigasi"
                    aria-expanded="false" aria-controls="navLinks">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </header>
