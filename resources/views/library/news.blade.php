@extends('layouts.library')

@section('title', 'Informasi & Berita – PRUDENT LIBRARY')

@section('content')
    <section class="lib-page-banner">
        <div class="container">
            <h1>Informasi &amp; Berita Perpustakaan</h1>
            <p>Pengumuman resmi, informasi koleksi buku baru, kegiatan literasi, program membaca, dan jadwal operasional.</p>
        </div>
    </section>

    <section class="lib-section">
        <div class="container">
            <div class="grid-3">
                @foreach ($newsList as $item)
                    <article class="card" style="display:flex;flex-direction:column;">
                        <img src="{{ asset($item->image ?: 'images/library/hero-library.svg') }}" alt="{{ $item->title }}"
                            style="border-radius:10px;aspect-ratio:16/9;object-fit:cover;margin-bottom:14px;" loading="lazy" />
                        <span class="lib-kicker">{{ $item->category }} • {{ $item->published_date->format('d M Y') }}</span>
                        <h3 style="font-size:1.08rem;margin-bottom:8px;">{{ $item->title }}</h3>
                        <p style="font-size:0.88rem;color:var(--text-muted);margin-bottom:14px;">{{ \Illuminate\Support\Str::limit($item->content, 130) }}</p>
                        <a href="{{ route('library.news.show', $item) }}" class="btn btn-outline btn-sm" style="margin-top:auto;align-self:flex-start;">Baca Detail →</a>
                    </article>
                @endforeach
            </div>

            <div style="margin-top:28px;display:flex;justify-content:center;">
                {{ $newsList->links() }}
            </div>
        </div>
    </section>
@endsection
