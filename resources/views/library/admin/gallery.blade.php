@extends('library.admin.layout')

@section('title', 'Kelola Galeri – ADMIN PRUDENT LIBRARY')

@section('content')
    <div style="margin-bottom:22px;">
        <span class="lib-kicker">MANAJEMEN GALERI</span>
        <h1>Kelola Galeri Foto</h1>
    </div>

    <div class="card" style="margin-bottom:28px;">
        <h3 style="margin-bottom:14px;">Tambah Foto Galeri</h3>
        <form action="{{ route('library.admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="grid-2" style="gap:14px;">
            @csrf
            <div>
                <label style="font-size:0.82rem;font-weight:600;">Judul Foto</label>
                <input type="text" name="title" class="lib-input" required />
            </div>
            <div>
                <label style="font-size:0.82rem;font-weight:600;">Kategori</label>
                <select name="category" class="lib-select" required>
                    <option value="Ruang Perpustakaan">Ruang Perpustakaan</option>
                    <option value="Rak Buku">Rak Buku</option>
                    <option value="Area Membaca">Area Membaca</option>
                    <option value="Fasilitas">Fasilitas</option>
                    <option value="Kegiatan Literasi">Kegiatan Literasi</option>
                    <option value="Kegiatan Sekolah">Kegiatan Sekolah</option>
                </select>
            </div>
            <div>
                <label style="font-size:0.82rem;font-weight:600;">Upload Foto</label>
                <input type="file" name="image" class="lib-input" accept="image/*" required />
            </div>
            <div>
                <label style="font-size:0.82rem;font-weight:600;">Keterangan Singkat</label>
                <input type="text" name="caption" class="lib-input" />
            </div>
            <div style="grid-column:1/-1;display:flex;justify-content:flex-end;">
                <button type="submit" class="btn btn-primary">Upload ke Galeri</button>
            </div>
        </form>
    </div>

    <div class="grid-3">
        @foreach ($galleries as $item)
            <div class="card" style="padding:14px;">
                <img src="{{ asset($item->image) }}" alt="{{ $item->title }}"
                    style="width:100%;aspect-ratio:16/10;object-fit:cover;border-radius:10px;margin-bottom:10px;" />
                <span class="lib-kicker" style="font-size:0.7rem;">{{ $item->category }}</span>
                <h4 style="font-size:0.98rem;margin-bottom:6px;">{{ $item->title }}</h4>
                <form action="{{ route('library.admin.gallery.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus foto ini?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </div>
        @endforeach
    </div>
    <div style="margin-top:20px;">{{ $galleries->links() }}</div>
@endsection
