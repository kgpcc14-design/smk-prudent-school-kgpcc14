@extends('layouts.library')

@section('title', $book->title . ' – PRUDENT LIBRARY')

@section('content')
    <section class="lib-section">
        <div class="container">
            <div style="margin-bottom:20px;font-size:0.88rem;color:var(--text-muted);">
                <a href="{{ route('library.home') }}">Beranda</a> ›
                <a href="{{ route('library.catalog') }}">Katalog Buku</a> ›
                <strong>{{ $book->title }}</strong>
            </div>

            <div class="card" style="display:grid;grid-template-columns:280px 1fr;gap:28px;align-items:start;">
                <div>
                    <img src="{{ asset($book->cover_image ?: 'images/library/cover-navy.svg') }}"
                        alt="Sampul {{ $book->title }}"
                        style="width:100%;border-radius:14px;border:1px solid var(--border);" />
                </div>

                <div>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:10px;">
                        <span class="status-pill status-available" style="background:var(--blue-soft);color:var(--white);">{{ $book->category->name ?? 'Umum' }}</span>
                        <span class="status-pill {{ $book->availability_status === 'Tersedia' ? 'status-available' : ($book->availability_status === 'Dipinjam' ? 'status-borrowed' : 'status-archived') }}">
                            Status: {{ $book->availability_status }}
                        </span>
                    </div>

                    <h1 style="font-size:clamp(1.5rem,3vw,2.1rem);margin-bottom:14px;">{{ $book->title }}</h1>

                    <div class="grid-2" style="gap:12px;margin-bottom:20px;font-size:0.92rem;">
                        <div><strong>Kode Buku:</strong> {{ $book->code }}</div>
                        <div><strong>Penulis:</strong> {{ $book->author }}</div>
                        <div><strong>Penerbit:</strong> {{ $book->publisher }}</div>
                        <div><strong>Tahun Terbit:</strong> {{ $book->publication_year }}</div>
                    </div>

                    <h3 style="font-size:1.05rem;margin-bottom:6px;">Sinopsis</h3>
                    <p style="color:var(--text-muted);margin-bottom:22px;">{{ $book->synopsis }}</p>

                    <div style="display:flex;gap:10px;flex-wrap:wrap;">
                        <a href="{{ route('library.catalog') }}" class="btn btn-outline">← Kembali ke Katalog</a>
                        <a href="{{ route('library.services') }}" class="btn btn-primary">Lihat Prosedur Peminjaman</a>
                    </div>
                </div>
            </div>

            @if ($relatedBooks->isNotEmpty())
                <div style="margin-top:42px;">
                    <h2 style="font-size:1.35rem;margin-bottom:18px;">Buku Terkait</h2>
                    <div class="grid-4">
                        @foreach ($relatedBooks as $related)
                            @include('library.partials.book-card', ['book' => $related])
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
