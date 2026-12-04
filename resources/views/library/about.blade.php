@extends('layouts.library')

@section('title', 'Tentang Kami – PRUDENT LIBRARY | SMK Manajemen Perkantoran PRUDENT SCHOOL')

@section('content')
    <section class="lib-page-banner">
        <div class="container">
            <span class="lib-kicker">COMPANY PROFILE &amp; SEJARAH</span>
            <h1>SMK Manajemen Perkantoran PRUDENT SCHOOL</h1>
            <p>Mengenal identitas institusi, model pembelajaran Real Life – Job Spiritual – Learning, visi &amp; misi, serta sejarah Prudent Library.</p>
        </div>
    </section>

    <section class="lib-section">
        <div class="container" style="display:grid;gap:24px;">
            <!-- Identitas & Gambaran Umum Institusi -->
            <article class="card reveal is-visible">
                <span class="lib-kicker">IDENTITAS &amp; GAMBARAN UMUM INSTITUSI</span>
                <h2>SMK Manajemen Perkantoran PRUDENT SCHOOL</h2>
                <p style="color:var(--silver);font-size:1rem;margin-bottom:14px;">
                    {{ $settings['about_profile'] ?? '' }}
                </p>
                <div class="grid-3" style="margin-top:18px;">
                    <div style="background:rgba(16,24,39,0.55);border:1px solid var(--border);border-radius:12px;padding:16px;">
                        <span class="lib-kicker">MODEL PEMBELAJARAN</span>
                        <h4 style="margin-bottom:6px;">Real Life – Job Spiritual – Learning</h4>
                        <p style="font-size:0.88rem;color:var(--silver);margin:0;">Pembelajaran yang langsung, nyata, hidup, dan esensial untuk membentuk kecakapan tinggi.</p>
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

            <!-- Sejarah & Visi Perpustakaan -->
            <div class="grid-2">
                <article class="card reveal">
                    <span class="lib-kicker">SEJARAH PERPUSTAKAAN</span>
                    <h3>Sejarah Prudent Library</h3>
                    <div style="color:var(--silver);white-space:pre-line;font-size:0.94rem;">{{ $settings['about_history'] ?? '' }}</div>
                </article>

                <article class="card reveal">
                    <span class="lib-kicker">VISI PERPUSTAKAAN</span>
                    <h3>Selaras dengan Visi Sekolah</h3>
                    <p style="color:var(--gold);font-size:1.1rem;font-weight:600;margin-bottom:12px;">
                        “Sebuah kantor pembelajaran di taman kehidupan.”
                    </p>
                    <p style="color:var(--silver);font-size:0.94rem;">
                        {{ $settings['about_vision'] ?? '' }}
                    </p>
                </article>
            </div>

            <!-- Pokok-Pokok Visi & Misi Sekolah -->
            <div class="grid-2">
                <article class="card reveal">
                    <span class="lib-kicker">POKOK-POKOK VISI &amp; KONSEP SEKOLAH</span>
                    <h3>5 Pilar Konsep Sekolah</h3>
                    <div style="color:var(--silver);white-space:pre-line;font-size:0.93rem;">{{ $settings['about_goals'] ?? '' }}</div>
                </article>

                <article class="card reveal">
                    <span class="lib-kicker">MISI SEKOLAH</span>
                    <h3>3 Misi Utama</h3>
                    <div style="color:var(--silver);white-space:pre-line;font-size:0.93rem;">{{ $settings['about_mission'] ?? '' }}</div>
                </article>
            </div>

            <!-- Pengelola & Fasilitas -->
            <div class="grid-2">
                <article class="card reveal">
                    <span class="lib-kicker">PENGELOLA</span>
                    <h3>Struktur Pengelola Perpustakaan</h3>
                    <div style="color:var(--silver);white-space:pre-line;font-size:0.93rem;">{{ $settings['about_org_structure'] ?? '' }}</div>
                </article>

                <article class="card reveal">
                    <span class="lib-kicker">SARANA &amp; PRASARANA</span>
                    <h3>Fasilitas Perpustakaan</h3>
                    <div style="color:var(--silver);white-space:pre-line;font-size:0.93rem;">{{ $settings['about_facilities'] ?? '' }}</div>
                </article>
            </div>
        </div>
    </section>
@endsection
