@extends('layouts.library')

@section('title', 'FAQ – PRUDENT LIBRARY')

@section('content')
    <section class="lib-page-banner">
        <div class="container">
            <h1>Pertanyaan yang Sering Diajukan (FAQ)</h1>
            <p>Klik pertanyaan di bawah ini untuk membuka atau menutup jawabannya.</p>
        </div>
    </section>

    <section class="lib-section">
        <div class="container">
            <div class="faq-list">
                @php
                    $faqs = [
                        ['q' => 'Bagaimana cara mengunjungi perpustakaan?', 'a' => 'Pengunjung dapat datang langsung ke Prudent Library pada jam operasional sekolah, mengisi daftar kunjungan/buku tamu digital, dan mengikuti tata tertib yang berlaku.'],
                        ['q' => 'Bagaimana cara meminjam buku?', 'a' => 'Cari buku yang diinginkan melalui Katalog Buku atau rak, bawa ke meja petugas perpustakaan, lalu tunjukkan kartu identitas siswa/anggota untuk dicatat oleh petugas.'],
                        ['q' => 'Berapa lama batas peminjaman?', 'a' => 'Batas waktu peminjaman standar adalah sesuai kebijakan sekolah (umumnya hingga 7 hari kerja) dan dapat diperpanjang apabila tidak sedang dipesan pengunjung lain.'],
                        ['q' => 'Apakah boleh membaca tanpa meminjam?', 'a' => 'Tentu boleh. Pengunjung dapat membaca buku di area baca perpustakaan selama jam operasional, lalu meletakkan kembali buku pada tempat yang disediakan petugas.'],
                        ['q' => 'Bagaimana jika buku tidak tersedia?', 'a' => 'Jika status buku sedang Dipinjam, Anda dapat menanyakan perkiraan tanggal pengembalian kepada petugas atau mencari judul referensi lain yang sejenis di Katalog Buku.'],
                        ['q' => 'Bagaimana jika buku rusak atau hilang?', 'a' => 'Peminjam wajib segera melapor kepada petugas perpustakaan untuk dilakukan pendataan dan penyelesaian sesuai ketentuan serta kebijakan resmi SMK Prudent School.'],
                    ];
                @endphp

                @foreach ($faqs as $idx => $faq)
                    <div class="faq-item {{ $idx === 0 ? 'open' : '' }}">
                        <button type="button" class="faq-question" aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}">
                            <span>{{ $faq['q'] }}</span>
                            <span class="faq-chevron" aria-hidden="true">▾</span>
                        </button>
                        <div class="faq-answer">
                            <p style="margin:12px 0 0;">{{ $faq['a'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
