@extends('layouts.library')

@section('title', 'Tentang Perpustakaan – PRUDENT LIBRARY | SMK PRUDENT SCHOOL')

@section('content')
    <section class="lib-page-banner">
        <div class="container">
            <span class="lib-kicker">TENTANG PERPUSTAKAAN • SMK PRUDENT SCHOOL</span>
            <h1>Prudent Library — SMK PRUDENT SCHOOL</h1>
            <p>Profil institusi, sejarah perpustakaan, visi &amp; misi, tata tertib, panduan pengunjung, serta layanan perpustakaan digital dalam satu halaman terpadu.</p>
        </div>
    </section>

    <section class="lib-section">
        <div class="container" style="display:grid;gap:24px;">
            <!-- Company Profile -->
            <article class="card reveal is-visible">
                <span class="lib-kicker">COMPANY PROFILE</span>
                <h2>SMK PRUDENT SCHOOL</h2>
                <p style="color:var(--silver);font-size:1rem;margin-bottom:14px;">
                    {{ $settings['about_profile'] ?? '' }}
                </p>
                <div class="grid-3" style="margin-top:18px;">
                    <div style="background:rgba(16,24,39,0.55);border:1px solid var(--border);border-radius:12px;padding:16px;">
                        <span class="lib-kicker">MODEL PEMBELAJARAN</span>
                        <h4 style="margin-bottom:6px;">Real Life – Job Spiritual – Learning</h4>
                        <p style="font-size:0.88rem;color:var(--silver);margin:0;">Pembelajaran yang langsung, nyata, hidup, dan esensial.</p>
                    </div>
                    <div style="background:rgba(16,24,39,0.55);border:1px solid var(--border);border-radius:12px;padding:16px;">
                        <span class="lib-kicker">INTEGRASI BISNIS</span>
                        <h4 style="margin-bottom:6px;">Virtual Office</h4>
                        <p style="font-size:0.88rem;color:var(--silver);margin:0;">Terintegrasi langsung dengan institusi bisnis jasa layanan manajemen perkantoran.</p>
                    </div>
                    <div style="background:rgba(16,24,39,0.55);border:1px solid var(--border);border-radius:12px;padding:16px;">
                        <span class="lib-kicker">VISI UTAMA</span>
                        <h4 style="margin-bottom:6px;">Kantor Pembelajaran</h4>
                        <p style="font-size:0.88rem;color:var(--gold);margin:0;">“Sebuah kantor pembelajaran di taman kehidupan.”</p>
                    </div>
                </div>
            </article>

            <!-- Sejarah & Visi -->
            <div class="grid-2">
                <article class="card reveal">
                    <span class="lib-kicker">SEJARAH PERPUSTAKAAN</span>
                    <h3>Sejarah Prudent Library</h3>
                    <div style="color:var(--silver);white-space:pre-line;font-size:0.94rem;">{{ $settings['about_history'] ?? '' }}</div>
                </article>

                <article class="card reveal">
                    <span class="lib-kicker">VISI &amp; MISI SEKOLAH</span>
                    <h3>Visi &amp; Misi</h3>
                    <p style="color:var(--gold);font-weight:600;margin-bottom:10px;">“Sebuah kantor pembelajaran di taman kehidupan.”</p>
                    <div style="color:var(--silver);white-space:pre-line;font-size:0.92rem;">{{ $settings['about_mission'] ?? '' }}</div>
                </article>
            </div>

            <!-- Layanan & Prosedur -->
            <div class="grid-2">
                <article class="card reveal">
                    <span class="lib-kicker">LAYANAN PEMINJAMAN</span>
                    <h3>Prosedur Peminjaman Buku</h3>
                    <div style="color:var(--silver);white-space:pre-line;font-size:0.92rem;">{{ $settings['service_borrow_procedure'] ?? '' }}</div>
                </article>

                <article class="card reveal">
                    <span class="lib-kicker">LAYANAN PENGEMBALIAN</span>
                    <h3>Prosedur Pengembalian Buku</h3>
                    <div style="color:var(--silver);white-space:pre-line;font-size:0.92rem;">{{ $settings['service_return_procedure'] ?? '' }}</div>
                </article>
            </div>

            <!-- Fasilitas & Akses Cepat -->
            <article class="card reveal" style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px;">
                <div>
                    <span class="lib-kicker">AKSES CEPAT</span>
                    <h3 style="margin-bottom:6px;">Jelajahi Katalog &amp; Galeri Prudent Library</h3>
                    <p style="color:var(--silver);margin:0;">Lihat koleksi buku pelajaran dan dokumentasi ruang perpustakaan.</p>
                </div>
                <div style="display:flex;gap:10px;flex-wrap:wrap;">
                    <a href="{{ route('library.catalog') }}" class="btn btn-gold btn-sm">Katalog Buku</a>
                    <a href="{{ route('library.gallery') }}" class="btn btn-outline btn-sm">Galeri Foto</a>
                    <a href="{{ route('library.rules') }}" class="btn btn-outline btn-sm">Tata Tertib</a>
                </div>
            </article>
        </div>
    </section>
@endsection
