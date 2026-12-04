@extends('layouts.library')

@section('title', 'Panduan Pengunjung – PRUDENT LIBRARY')

@section('content')
    <section class="lib-page-banner">
        <div class="container">
            <h1>Panduan Pengunjung</h1>
            <p>Ikuti 8 langkah mudah berikut saat berkunjung dan memanfaatkan layanan di Prudent Library SMK Prudent School.</p>
        </div>
    </section>

    <section class="lib-section">
        <div class="container grid-4">
            @php
                $steps = [
                    ['num' => '1', 'icon' => '🚪', 'title' => 'Masuk dengan Sopan', 'desc' => 'Masuk ke ruang perpustakaan dengan tertib, tenang, dan mengucapkan salam kepada petugas.'],
                    ['num' => '2', 'icon' => '📝', 'title' => 'Isi Daftar Kunjungan', 'desc' => 'Catat nama, kelas/status, dan keperluan kunjungan pada buku tamu atau formulir digital.'],
                    ['num' => '3', 'icon' => '🎒', 'title' => 'Titipkan Barang', 'desc' => 'Simpan tas atau barang bawaan di loker/area penitipan apabila diwajibkan oleh petugas.'],
                    ['num' => '4', 'icon' => '🔎', 'title' => 'Pilih Buku', 'desc' => 'Gunakan Katalog Buku digital untuk mencari lokasi/kode buku lalu ambil buku dari rak.'],
                    ['num' => '5', 'icon' => '📖', 'title' => 'Baca dengan Tertib', 'desc' => 'Baca buku di area membaca yang tersedia dengan menjaga ketenangan dan kebersihan.'],
                    ['num' => '6', 'icon' => '🙋', 'title' => 'Minta Bantuan Petugas', 'desc' => 'Jika kesulitan menemukan buku atau butuh informasi referensi, hubungi petugas perpustakaan.'],
                    ['num' => '7', 'icon' => '🔄', 'title' => 'Kembalikan Sesuai Prosedur', 'desc' => 'Letakkan buku bacaan di tempat pengembalian atau serahkan buku pinjaman ke meja petugas.'],
                    ['num' => '8', 'icon' => '✨', 'title' => 'Rapikan Tempat', 'desc' => 'Rapikan kembali kursi, meja, dan barang pribadi sebelum meninggalkan ruang perpustakaan.'],
                ];
            @endphp

            @foreach ($steps as $step)
                <article class="card">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
                        <span style="width:34px;height:34px;border-radius:10px;background:var(--navy);color:#fff;display:grid;place-items:center;font-weight:700;">
                            {{ $step['num'] }}
                        </span>
                        <span style="font-size:1.6rem;">{{ $step['icon'] }}</span>
                    </div>
                    <h3 style="font-size:1.05rem;margin-bottom:6px;">{{ $step['title'] }}</h3>
                    <p style="font-size:0.88rem;color:var(--text-muted);margin:0;">{{ $step['desc'] }}</p>
                </article>
            @endforeach
        </div>
    </section>
@endsection
