@extends('library.admin.layout')

@section('title', 'Kelola Buku – ADMIN PRUDENT LIBRARY')

@section('content')
    <div style="margin-bottom:22px;">
        <span class="lib-kicker">MANAJEMEN KATALOG</span>
        <h1>Kelola Koleksi Buku</h1>
    </div>

    <div class="card" style="margin-bottom:28px;">
        <h3 style="margin-bottom:14px;">Tambah Buku Baru</h3>
        <form action="{{ route('library.admin.books.store') }}" method="POST" enctype="multipart/form-data" class="grid-2" style="gap:14px;">
            @csrf
            <div>
                <label style="font-size:0.82rem;font-weight:600;">Kode Buku</label>
                <input type="text" name="code" class="lib-input" placeholder="PL-013" required />
            </div>
            <div>
                <label style="font-size:0.82rem;font-weight:600;">Kategori</label>
                <select name="category_id" class="lib-select" required>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="font-size:0.82rem;font-weight:600;">Judul Buku</label>
                <input type="text" name="title" class="lib-input" required />
            </div>
            <div>
                <label style="font-size:0.82rem;font-weight:600;">Penulis</label>
                <input type="text" name="author" class="lib-input" required />
            </div>
            <div>
                <label style="font-size:0.82rem;font-weight:600;">Penerbit</label>
                <input type="text" name="publisher" class="lib-input" required />
            </div>
            <div>
                <label style="font-size:0.82rem;font-weight:600;">Tahun Terbit</label>
                <input type="number" name="publication_year" class="lib-input" value="2026" min="1900" max="2100" required />
            </div>
            <div>
                <label style="font-size:0.82rem;font-weight:600;">Status Ketersediaan</label>
                <select name="availability_status" class="lib-select" required>
                    <option value="Tersedia">Tersedia</option>
                    <option value="Dipinjam">Dipinjam</option>
                    <option value="Arsip">Arsip</option>
                </select>
            </div>
            <div>
                <label style="font-size:0.82rem;font-weight:600;">Upload Foto Sampul (Opsional)</label>
                <input type="file" name="cover_image" class="lib-input" accept="image/*" />
            </div>
            <div style="grid-column:1/-1;">
                <label style="font-size:0.82rem;font-weight:600;">Sinopsis</label>
                <textarea name="synopsis" rows="3" class="lib-textarea" required></textarea>
            </div>
            <div style="grid-column:1/-1;display:flex;gap:18px;flex-wrap:wrap;align-items:center;">
                <label style="display:flex;align-items:center;gap:6px;font-size:0.88rem;">
                    <input type="checkbox" name="is_recommended" value="1" /> Buku Rekomendasi
                </label>
                <label style="display:flex;align-items:center;gap:6px;font-size:0.88rem;">
                    <input type="checkbox" name="is_demo" value="1" /> Tandai Data DEMO
                </label>
                <button type="submit" class="btn btn-primary" style="margin-left:auto;">Simpan Buku</button>
            </div>
        </form>
    </div>

    <div class="card" style="overflow-x:auto;">
        <h3 style="margin-bottom:14px;">Daftar Buku ({{ $books->total() }})</h3>
        <table style="width:100%;border-collapse:collapse;font-size:0.88rem;">
            <thead>
                <tr style="border-bottom:2px solid var(--border);text-align:left;">
                    <th style="padding:10px 8px;">Sampul</th>
                    <th style="padding:10px 8px;">Kode &amp; Judul</th>
                    <th style="padding:10px 8px;">Kategori</th>
                    <th style="padding:10px 8px;">Status</th>
                    <th style="padding:10px 8px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($books as $book)
                    <tr style="border-bottom:1px solid var(--border);">
                        <td style="padding:10px 8px;">
                            <img src="{{ asset($book->cover_image ?: 'images/library/cover-navy.svg') }}" alt=""
                                style="width:42px;height:56px;object-fit:cover;border-radius:6px;" />
                        </td>
                        <td style="padding:10px 8px;">
                            <strong>{{ $book->title }}</strong><br />
                            <small style="color:var(--text-muted);">{{ $book->code }} • {{ $book->author }} ({{ $book->publication_year }})</small>
                        </td>
                        <td style="padding:10px 8px;">{{ $book->category->name ?? '-' }}</td>
                        <td style="padding:10px 8px;">
                            <form action="{{ route('library.admin.books.update', $book) }}" method="POST" style="display:flex;gap:6px;align-items:center;">
                                @csrf @method('PUT')
                                <input type="hidden" name="category_id" value="{{ $book->category_id }}" />
                                <input type="hidden" name="code" value="{{ $book->code }}" />
                                <input type="hidden" name="title" value="{{ $book->title }}" />
                                <input type="hidden" name="author" value="{{ $book->author }}" />
                                <input type="hidden" name="publisher" value="{{ $book->publisher }}" />
                                <input type="hidden" name="publication_year" value="{{ $book->publication_year }}" />
                                <input type="hidden" name="synopsis" value="{{ $book->synopsis }}" />
                                <input type="hidden" name="is_recommended" value="{{ $book->is_recommended ? 1 : 0 }}" />
                                <input type="hidden" name="is_demo" value="{{ $book->is_demo ? 1 : 0 }}" />
                                <select name="availability_status" class="lib-select" style="padding:5px 8px;font-size:0.8rem;width:auto;">
                                    <option value="Tersedia" @selected($book->availability_status === 'Tersedia')>Tersedia</option>
                                    <option value="Dipinjam" @selected($book->availability_status === 'Dipinjam')>Dipinjam</option>
                                    <option value="Arsip" @selected($book->availability_status === 'Arsip')>Arsip</option>
                                </select>
                                <button type="submit" class="btn btn-outline btn-sm">Update</button>
                            </form>
                        </td>
                        <td style="padding:10px 8px;">
                            <form action="{{ route('library.admin.books.destroy', $book) }}" method="POST" onsubmit="return confirm('Hapus buku ini?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div style="margin-top:16px;">{{ $books->links() }}</div>
    </div>
@endsection
