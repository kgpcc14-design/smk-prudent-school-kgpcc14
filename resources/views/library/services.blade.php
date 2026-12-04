@extends('layouts.library')

@section('title', 'Layanan – PRUDENT LIBRARY')

@section('content')
    <section class="lib-page-banner">
        <div class="container">
            <h1>Layanan Perpustakaan</h1>
            <p>Informasi layanan baca, peminjaman, pengembalian, pencarian koleksi, serta ketentuan buku rusak atau hilang.</p>
        </div>
    </section>

    <section class="lib-section">
        <div class="container grid-3" style="margin-bottom:28px;">
            <article class="card">
                <div style="font-size:1.7rem;margin-bottom:8px;">📖</div>
                <h3>Membaca di Tempat</h3>
                <p style="color:var(--text-muted);font-size:0.9rem;">Seluruh siswa dan guru dapat membaca koleksi buku secara langsung di area baca perpustakaan tanpa harus meminjam pulang.</p>
            </article>
            <article class="card">
                <div style="font-size:1.7rem;margin-bottom:8px;">🔎</div>
                <h3>Pencarian Buku Digital</h3>
                <p style="color:var(--text-muted);font-size:0.9rem;">Pengunjung dapat mengecek judul, kategori, kode buku, dan status ketersediaan melalui menu <a href="{{ route('library.catalog') }}" style="color:var(--blue);font-weight:600;">Katalog Buku</a>.</p>
            </article>
            <article class="card">
                <div style="font-size:1.7rem;margin-bottom:8px;">ℹ️</div>
                <h3>Informasi Perpustakaan</h3>
                <p style="color:var(--text-muted);font-size:0.9rem;">Petugas siap membantu penelusuran referensi mata pelajaran, tugas proyek kejuruan, maupun informasi jadwal kegiatan literasi.</p>
            </article>
        </div>

        <div class="container grid-2">
            <article class="card">
                <span class="lib-kicker">PROSEDUR PEMINJAMAN</span>
                <h3>Peminjaman Buku</h3>
                <div style="color:var(--text-muted);white-space:pre-line;font-size:0.93rem;">{{ $settings['service_borrow_procedure'] ?? '' }}</div>
            </article>

            <article class="card">
                <span class="lib-kicker">PROSEDUR PENGEMBALIAN</span>
                <h3>Pengembalian Buku</h3>
                <div style="color:var(--text-muted);white-space:pre-line;font-size:0.93rem;">{{ $settings['service_return_procedure'] ?? '' }}</div>
            </article>
        </div>

        <div class="container" style="margin-top:24px;">
            <article class="card" style="border-left:4px solid var(--gold);">
                <span class="lib-kicker">KETENTUAN KHUSUS</span>
                <h3>Ketentuan Buku Rusak atau Hilang</h3>
                <p style="color:var(--text-muted);margin:0;">{{ $settings['service_damaged_policy'] ?? '' }}</p>
            </article>
        </div>
    </section>
@endsection
