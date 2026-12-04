@extends('layouts.library')

@section('title', $news->title . ' – PRUDENT LIBRARY')

@section('content')
    <section class="lib-section">
        <div class="container" style="max-width:860px;">
            <div style="margin-bottom:18px;font-size:0.88rem;color:var(--text-muted);">
                <a href="{{ route('library.home') }}">Beranda</a> ›
                <a href="{{ route('library.news') }}">Informasi &amp; Berita</a> ›
                <strong>Detail</strong>
            </div>

            <article class="card">
                <span class="lib-kicker">{{ $news->category }} • {{ $news->published_date->format('d F Y') }}</span>
                <h1 style="font-size:clamp(1.5rem,3vw,2.1rem);margin-bottom:18px;">{{ $news->title }}</h1>
                <img src="{{ asset($news->image ?: 'images/library/hero-library.svg') }}" alt="{{ $news->title }}"
                    style="width:100%;max-height:400px;object-fit:cover;border-radius:14px;margin-bottom:20px;" />
                <div style="color:var(--text);white-space:pre-line;line-height:1.75;">{{ $news->content }}</div>
                <div style="margin-top:24px;">
                    <a href="{{ route('library.news') }}" class="btn btn-outline">← Kembali ke Daftar Berita</a>
                </div>
            </article>
        </div>
    </section>
@endsection
