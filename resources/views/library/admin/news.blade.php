@extends('library.admin.layout')

@section('title', 'Kelola Berita – ADMIN PRUDENT LIBRARY')

@section('content')
    <div style="margin-bottom:22px;">
        <span class="lib-kicker">MANAJEMEN BERITA</span>
        <h1>Kelola Informasi &amp; Berita</h1>
    </div>

    <div class="card" style="margin-bottom:28px;">
        <h3 style="margin-bottom:14px;">Terbitkan Berita / Pengumuman</h3>
        <form action="{{ route('library.admin.news.store') }}" method="POST" enctype="multipart/form-data" class="grid-2" style="gap:14px;">
            @csrf
            <div>
                <label style="font-size:0.82rem;font-weight:600;">Judul Berita</label>
                <input type="text" name="title" class="lib-input" required />
            </div>
            <div>
                <label style="font-size:0.82rem;font-weight:600;">Kategori</label>
                <select name="category" class="lib-select" required>
                    <option value="Pengumuman">Pengumuman</option>
                    <option value="Koleksi Baru">Koleksi Baru</option>
                    <option value="Kegiatan Literasi">Kegiatan Literasi</option>
                    <option value="Program Membaca">Program Membaca</option>
                    <option value="Jam Operasional">Jam Operasional</option>
                </select>
            </div>
            <div>
                <label style="font-size:0.82rem;font-weight:600;">Tanggal</label>
                <input type="date" name="published_date" class="lib-input" value="{{ date('Y-m-d') }}" required />
            </div>
            <div>
                <label style="font-size:0.82rem;font-weight:600;">Gambar Berita (Opsional)</label>
                <input type="file" name="image" class="lib-input" accept="image/*" />
            </div>
            <div style="grid-column:1/-1;">
                <label style="font-size:0.82rem;font-weight:600;">Isi Berita</label>
                <textarea name="content" rows="4" class="lib-textarea" required></textarea>
            </div>
            <div style="grid-column:1/-1;display:flex;justify-content:flex-end;">
                <button type="submit" class="btn btn-primary">Terbitkan Berita</button>
            </div>
        </form>
    </div>

    <div class="card">
        <h3 style="margin-bottom:14px;">Daftar Berita ({{ $newsList->total() }})</h3>
        @foreach ($newsList as $item)
            <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 0;border-bottom:1px solid var(--border);gap:12px;flex-wrap:wrap;">
                <div>
                    <strong>{{ $item->title }}</strong>
                    <small style="color:var(--text-muted);display:block;">{{ $item->category }} • {{ $item->published_date->format('d M Y') }}</small>
                </div>
                <form action="{{ route('library.admin.news.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus berita ini?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </div>
        @endforeach
        <div style="margin-top:16px;">{{ $newsList->links() }}</div>
    </div>
@endsection
