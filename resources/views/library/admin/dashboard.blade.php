@extends('library.admin.layout')

@section('title', 'Ringkasan Dashboard – ADMIN PRUDENT LIBRARY')

@section('content')
    <div style="margin-bottom:24px;">
        <span class="lib-kicker">PANEL PENGELOLA</span>
        <h1 style="margin-bottom:4px;">Dashboard Admin Prudent Library</h1>
        <p style="color:var(--text-muted);margin:0;">Ringkasan koleksi buku, berita, galeri, dan catatan kunjungan pengunjung.</p>
    </div>

    <div class="grid-3" style="margin-bottom:28px;">
        <div class="card">
            <div style="font-size:0.85rem;color:var(--text-muted);">Total Buku</div>
            <div style="font-size:2rem;font-weight:700;color:var(--navy);">{{ $stats['books'] }}</div>
            <div style="font-size:0.82rem;color:var(--success);">{{ $stats['available_books'] }} Tersedia</div>
        </div>
        <div class="card">
            <div style="font-size:0.85rem;color:var(--text-muted);">Kategori Buku</div>
            <div style="font-size:2rem;font-weight:700;color:var(--navy);">{{ $stats['categories'] }}</div>
            <a href="{{ route('library.admin.categories') }}" style="font-size:0.82rem;color:var(--blue);">Kelola Kategori →</a>
        </div>
        <div class="card">
            <div style="font-size:0.85rem;color:var(--text-muted);">Data Kunjungan Digital</div>
            <div style="font-size:2rem;font-weight:700;color:var(--navy);">{{ $stats['visits'] }}</div>
            <a href="{{ route('library.admin.visits') }}" style="font-size:0.82rem;color:var(--blue);">Lihat Kunjungan →</a>
        </div>
        <div class="card">
            <div style="font-size:0.85rem;color:var(--text-muted);">Berita &amp; Pengumuman</div>
            <div style="font-size:2rem;font-weight:700;color:var(--navy);">{{ $stats['news'] }}</div>
            <a href="{{ route('library.admin.news') }}" style="font-size:0.82rem;color:var(--blue);">Kelola Berita →</a>
        </div>
        <div class="card">
            <div style="font-size:0.85rem;color:var(--text-muted);">Foto Galeri</div>
            <div style="font-size:2rem;font-weight:700;color:var(--navy);">{{ $stats['galleries'] }}</div>
            <a href="{{ route('library.admin.gallery') }}" style="font-size:0.82rem;color:var(--blue);">Kelola Galeri →</a>
        </div>
        <div class="card">
            <div style="font-size:0.85rem;color:var(--text-muted);">Informasi Perpustakaan</div>
            <div style="font-size:1.15rem;font-weight:700;color:var(--navy);margin:6px 0;">Tentang, Layanan &amp; Kontak</div>
            <a href="{{ route('library.admin.settings') }}" style="font-size:0.82rem;color:var(--blue);">Edit Informasi →</a>
        </div>
    </div>

    <div class="grid-2">
        <div class="card">
            <h3 style="margin-bottom:14px;">Kunjungan Terbaru</h3>
            @forelse ($recentVisits as $visit)
                <div style="padding:10px 0;border-bottom:1px solid var(--border);font-size:0.9rem;">
                    <strong>{{ $visit->visitor_name }}</strong> ({{ $visit->visitor_class_or_role }})<br />
                    <span style="color:var(--text-muted);">{{ $visit->purpose }} • {{ $visit->visited_at->format('d M Y H:i') }}</span>
                </div>
            @empty
                <p style="color:var(--text-muted);">Belum ada data kunjungan.</p>
            @endforelse
        </div>

        <div class="card">
            <h3 style="margin-bottom:14px;">Buku Terbaru Ditambahkan</h3>
            @foreach ($recentBooks as $book)
                <div style="padding:10px 0;border-bottom:1px solid var(--border);font-size:0.9rem;">
                    <strong>{{ $book->title }}</strong> ({{ $book->code }})<br />
                    <span style="color:var(--text-muted);">{{ $book->category->name ?? '-' }} • {{ $book->availability_status }}</span>
                </div>
            @endforeach
        </div>
    </div>
@endsection
