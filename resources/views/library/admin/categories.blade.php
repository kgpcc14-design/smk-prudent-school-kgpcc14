@extends('library.admin.layout')

@section('title', 'Kelola Kategori – ADMIN PRUDENT LIBRARY')

@section('content')
    <div style="margin-bottom:22px;">
        <span class="lib-kicker">MANAJEMEN KATEGORI</span>
        <h1>Kelola Kategori Buku</h1>
    </div>

    <div class="grid-2">
        <div class="card">
            <h3 style="margin-bottom:14px;">Tambah Kategori</h3>
            <form action="{{ route('library.admin.categories.store') }}" method="POST" style="display:grid;gap:12px;">
                @csrf
                <div>
                    <label style="font-size:0.84rem;font-weight:600;">Nama Kategori</label>
                    <input type="text" name="name" class="lib-input" required />
                </div>
                <div>
                    <label style="font-size:0.84rem;font-weight:600;">Deskripsi</label>
                    <input type="text" name="description" class="lib-input" />
                </div>
                <button type="submit" class="btn btn-primary">Tambah Kategori</button>
            </form>
        </div>

        <div class="card">
            <h3 style="margin-bottom:14px;">Daftar Kategori ({{ $categories->count() }})</h3>
            @foreach ($categories as $cat)
                <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid var(--border);gap:10px;">
                    <div>
                        <strong>{{ $cat->name }}</strong>
                        <small style="color:var(--text-muted);display:block;">{{ $cat->books_count }} buku</small>
                    </div>
                    <form action="{{ route('library.admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
@endsection
