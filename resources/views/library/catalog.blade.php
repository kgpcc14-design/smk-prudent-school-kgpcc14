@extends('layouts.library')

@section('title', 'Katalog Buku – PRUDENT LIBRARY')

@section('content')
    <section class="lib-page-banner">
        <div class="container">
            <span class="lib-kicker">KOLEKSI PUSTAKA</span>
            <h1>Katalog Buku Digital</h1>
            <p>Telusuri koleksi buku pelajaran dan referensi pendidikan Prudent Library berdasarkan kategori, judul, penulis, atau tahun terbit.</p>
        </div>
    </section>

    <section class="lib-section">
        <div class="container">
            <!-- Visual Category Cards (13 Kategori tanpa jumlah angka) -->
            <div style="margin-bottom:32px;">
                <span class="lib-kicker">13 KATEGORI KOLEKSI</span>
                <h2 style="margin-bottom:16px;">Jelajahi Berdasarkan Kategori</h2>
                <div class="grid-4" style="gap:14px;">
                    @php
                        $catIcons = [
                            'buku-pelajaran' => '📘',
                            'kewirausahaan' => '💡',
                            'matematika' => '📐',
                            'ekonomi-dan-bisnis' => '📊',
                            'multimedia' => '🎬',
                            'ipas' => '🔬',
                            'sejarah-indonesia' => '🏛️',
                            'akuntansi' => '🧾',
                            'bahasa-indonesia' => '✍️',
                            'administrasi-perkantoran' => '🗂️',
                            'pendidikan-agama' => '🕌',
                            'bahasa-inggris' => '🌐',
                            'teknologi-informasi' => '💻',
                        ];
                    @endphp
                    @foreach ($categories as $cat)
                        <a href="{{ route('library.catalog', ['kategori' => $cat->slug]) }}"
                           class="card"
                           style="padding:16px;display:flex;align-items:center;gap:12px;{{ $cat->slug === 'buku-pelajaran' ? 'border-color:var(--gold);background:linear-gradient(135deg, rgba(214,181,109,0.16), rgba(23,43,70,0.8));' : '' }}{{ $filters['kategori'] === $cat->slug ? 'border-color:var(--electric);' : '' }}">
                            <span style="font-size:1.5rem;">{{ $catIcons[$cat->slug] ?? '📚' }}</span>
                            <div>
                                <div style="font-weight:700;font-size:0.92rem;color:var(--white);">{{ $cat->name }}</div>
                                @if ($cat->slug === 'buku-pelajaran')
                                    <span style="font-size:0.72rem;color:var(--gold);font-weight:600;">Kategori Utama</span>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <form action="{{ route('library.catalog') }}" method="GET" class="filter-bar">
                <div>
                    <label for="q" style="font-size:0.8rem;font-weight:600;display:block;margin-bottom:4px;">Cari Koleksi</label>
                    <input type="search" id="q" name="q" value="{{ $filters['q'] }}" class="lib-input"
                        placeholder="Judul, penulis, penerbit, atau kode..." />
                </div>
                <div>
                    <label for="kategori" style="font-size:0.8rem;font-weight:600;display:block;margin-bottom:4px;">Kategori</label>
                    <select id="kategori" name="kategori" class="lib-select">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->slug }}" @selected($filters['kategori'] === $cat->slug)>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="tahun" style="font-size:0.8rem;font-weight:600;display:block;margin-bottom:4px;">Tahun Terbit</label>
                    <select id="tahun" name="tahun" class="lib-select">
                        <option value="">Semua Tahun</option>
                        @foreach ($years as $yr)
                            <option value="{{ $yr }}" @selected($filters['tahun'] == $yr)>{{ $yr }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="urut" style="font-size:0.8rem;font-weight:600;display:block;margin-bottom:4px;">Urutkan</label>
                    <select id="urut" name="urut" class="lib-select">
                        <option value="terbaru" @selected($filters['urut'] === 'terbaru')>Terbaru</option>
                        <option value="judul" @selected($filters['urut'] === 'judul')>Judul (A–Z)</option>
                        <option value="kode" @selected($filters['urut'] === 'kode')>Kode Inventaris</option>
                    </select>
                </div>
                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('library.catalog') }}" class="btn btn-outline">Reset</a>
                </div>
            </form>

            @if ($books->isEmpty())
                <div class="card" style="text-align:center;padding:42px;">
                    <h3>Koleksi pada Kategori Ini Belum Tersedia</h3>
                    <p style="color:var(--silver);">Silakan pilih kategori lain atau tampilkan semua koleksi yang tersedia.</p>
                    <a href="{{ route('library.catalog') }}" class="btn btn-primary">Tampilkan Semua Koleksi</a>
                </div>
            @else
                <div class="grid-3">
                    @foreach ($books as $book)
                        @include('library.partials.book-card', ['book' => $book])
                    @endforeach
                </div>

                <div style="margin-top:28px;display:flex;justify-content:center;">
                    {{ $books->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
