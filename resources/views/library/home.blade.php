@extends('layouts.library')

@section('title', 'PRUDENT LIBRARY — BEYOND THE PAGES | SMK Manajemen Perkantoran PRUDENT SCHOOL')

@section('content')
    <!-- CINEMATIC HERO -->
    <section class="lib-hero">
        <div class="container lib-hero-grid">
            <div class="reveal is-visible">
                <span class="lib-hero-tag">✦ PRUDENT LIBRARY • SMK MANAJEMEN PERKANTORAN PRUDENT SCHOOL</span>
                <h1>BEYOND THE PAGES.</h1>
                <div class="lib-hero-tagline">“Every Book Opens a New World.”</div>
                <p>
                    Jelajahi dunia pengetahuan, temukan inspirasi, dan bangun masa depan melalui literasi
                    di sebuah kantor pembelajaran di taman kehidupan.
                </p>
                <div class="lib-hero-actions">
                    <a href="#explore-library" class="btn btn-gold">EXPLORE LIBRARY</a>
                    <a href="{{ route('library.catalog') }}" class="btn btn-primary">DISCOVER BOOKS →</a>
                </div>
            </div>
            <div class="lib-hero-visual">
                <img src="{{ asset('images/library/real-main-room.jpg') }}" alt="Ruang Utama Prudent Library SMK Prudent School" />
            </div>
        </div>
    </section>

    <!-- SECTION 1 — INTRODUCTION -->
    <section id="intro" class="lib-section reveal">
        <div class="container grid-2" style="align-items:center;">
            <div>
                <span class="lib-kicker">COMPANY PROFILE • PRUDENT LIBRARY</span>
                <h2 style="font-size:clamp(1.8rem,3vw,2.5rem);margin-bottom:12px;">Welcome to Prudent Library.</h2>
                <p style="color:var(--silver);margin-bottom:18px;">
                    {{ $settings['about_profile'] ?? '' }}
                </p>
                <a href="{{ route('library.about') }}" class="btn btn-outline btn-sm">Baca Company Profile &amp; Sejarah →</a>
            </div>
            <div class="card" style="padding:12px;">
                <img src="{{ asset('images/library/real-reading-area.jpg') }}" alt="Area Membaca Siswa Prudent Library"
                    style="border-radius:12px;width:100%;" loading="lazy" />
            </div>
        </div>
    </section>

    <!-- SECTION 2 — EXPLORE OUR LIBRARY (3 FOTO ASLI) -->
    <section id="explore-library" class="lib-section lib-section-alt reveal">
        <div class="container">
            <div class="lib-section-head">
                <div>
                    <span class="lib-kicker">DOKUMENTASI ASLI PERPUSTAKAAN</span>
                    <h2>EXPLORE OUR LIBRARY</h2>
                    <p>Ruang utama, rak koleksi buku, dan area membaca siswa SMK Manajemen Perkantoran PRUDENT SCHOOL. Klik foto untuk memperbesar.</p>
                </div>
                <a href="{{ route('library.gallery') }}" class="btn btn-outline btn-sm">Buka Galeri →</a>
            </div>

            <div class="grid-3">
                @foreach ($galleryPreview->take(3) as $item)
                    <div class="gallery-card"
                        data-lightbox-img="{{ asset($item->image) }}"
                        data-lightbox-title="{{ $item->title }}"
                        data-lightbox-caption="{{ $item->caption }}">
                        <img src="{{ asset($item->image) }}" alt="{{ $item->title }}" loading="lazy" />
                        <div class="gallery-card-body">
                            <span class="lib-kicker" style="font-size:0.72rem;">{{ $item->category }}</span>
                            <h3 style="font-size:1.05rem;margin-bottom:4px;">{{ $item->title }}</h3>
                            <p style="margin:0;font-size:0.86rem;color:var(--silver);">{{ $item->caption }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- SECTION 3 — FEATURED BOOKS (3D TILT) -->
    <section class="lib-section reveal">
        <div class="container">
            <div class="lib-section-head">
                <div>
                    <span class="lib-kicker">KOLEKSI BUKU PELAJARAN</span>
                    <h2>Buku Unggulan</h2>
                    <p>Koleksi buku pelajaran dan referensi pendidikan SMK Manajemen Perkantoran PRUDENT SCHOOL.</p>
                </div>
                <a href="{{ route('library.catalog') }}" class="btn btn-outline btn-sm">Lihat Semua Katalog →</a>
            </div>
            <div class="grid-4">
                @foreach ($recommendedBooks as $book)
                    @include('library.partials.book-card', ['book' => $book])
                @endforeach
            </div>
        </div>
    </section>

    <!-- SECTION 4 — FINAL CTA + QR CODE HUB + DIGITAL VISIT -->
    <section class="lib-section lib-section-alt reveal">
        <div class="container">
            <div class="card" style="text-align:center;padding:44px 24px;margin-bottom:28px;background:linear-gradient(135deg, rgba(77,140,255,0.16), rgba(214,181,109,0.12));">
                <span class="lib-kicker">PRUDENT LIBRARY</span>
                <h2 style="font-size:clamp(1.8rem,3.5vw,2.6rem);margin-bottom:14px;">YOUR NEXT DISCOVERY STARTS HERE.</h2>
                <a href="{{ route('library.catalog') }}" class="btn btn-gold">EXPLORE PRUDENT LIBRARY →</a>
            </div>

            <div class="grid-2">
                <div class="card">
                    <span class="lib-kicker">BUKU TAMU DIGITAL</span>
                    <h3 style="margin-bottom:8px;">Formulir Kunjungan Digital</h3>
                    <form action="{{ route('library.visit.store') }}" method="POST" style="display:grid;gap:12px;">
                        @csrf
                        <input type="text" name="visitor_name" class="lib-input" placeholder="Nama Lengkap" required />
                        <input type="text" name="visitor_class_or_role" class="lib-input" placeholder="Kelas / Status" required />
                        <select name="purpose" class="lib-select" required>
                            <option value="Membaca di Tempat">Membaca di Tempat</option>
                            <option value="Meminjam Buku">Meminjam Buku</option>
                            <option value="Mengembalikan Buku">Mengembalikan Buku</option>
                            <option value="Mencari Referensi / Riset">Mencari Referensi / Riset</option>
                        </select>
                        <input type="text" name="notes" class="lib-input" placeholder="Catatan (Opsional)" />
                        <button type="submit" class="btn btn-primary">Catat Kunjungan</button>
                    </form>
                </div>

                <div class="card">
                    <span class="lib-kicker">AKSES CEPAT QR CODE</span>
                    <h3 style="margin-bottom:14px;">QR Code Halaman Penting (PNG &amp; SVG)</h3>
                    <div class="grid-2" style="gap:14px;">
                        @php
                            $qrItems = [
                                ['id' => 'qr-library-home', 'label' => 'Website Utama', 'url' => route('library.home')],
                                ['id' => 'qr-library-catalog', 'label' => 'Katalog Buku', 'url' => route('library.catalog')],
                                ['id' => 'qr-library-rules', 'label' => 'Tata Tertib', 'url' => route('library.rules')],
                                ['id' => 'qr-library-guide', 'label' => 'Panduan', 'url' => route('library.guide')],
                            ];
                        @endphp
                        @foreach ($qrItems as $qr)
                            <div style="background:rgba(16,24,39,0.55);border:1px solid var(--border);border-radius:12px;padding:12px;text-align:center;">
                                <div style="background:#fff;display:inline-block;padding:6px;border-radius:8px;margin-bottom:8px;">
                                    <canvas id="{{ $qr['id'] }}" data-qr-canvas data-qr-url="{{ $qr['url'] }}"></canvas>
                                </div>
                                <div style="font-size:0.82rem;font-weight:600;margin-bottom:6px;">{{ $qr['label'] }}</div>
                                <div style="display:flex;gap:6px;justify-content:center;">
                                    <button type="button" class="btn btn-outline btn-sm" data-qr-download-png="{{ $qr['id'] }}">PNG</button>
                                    <button type="button" class="btn btn-outline btn-sm" data-qr-download-svg="{{ $qr['id'] }}">SVG</button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
