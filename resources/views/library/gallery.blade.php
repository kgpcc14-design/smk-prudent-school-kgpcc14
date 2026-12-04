@extends('layouts.library')

@section('title', 'Galeri – PRUDENT LIBRARY')

@section('content')
    <section class="lib-page-banner">
        <div class="container">
            <span class="lib-kicker">DOKUMENTASI RESMI</span>
            <h1>EXPLORE OUR LIBRARY</h1>
            <p>Dokumentasi ruang utama perpustakaan, rak koleksi buku, dan area membaca siswa SMK Manajemen Perkantoran PRUDENT SCHOOL. Klik foto untuk memperbesar.</p>
        </div>
    </section>

    <section class="lib-section reveal is-visible">
        <div class="container grid-3">
            @foreach ($galleries as $item)
                <div class="gallery-card"
                    data-lightbox-img="{{ asset($item->image) }}"
                    data-lightbox-title="{{ $item->title }}"
                    data-lightbox-caption="{{ $item->caption }}">
                    <img src="{{ asset($item->image) }}" alt="{{ $item->title }}" loading="lazy" />
                    <div class="gallery-card-body">
                        <span class="lib-kicker" style="font-size:0.72rem;">{{ $item->category }}</span>
                        <h3 style="font-size:1.05rem;margin-bottom:6px;">{{ $item->title }}</h3>
                        <p style="margin:0;font-size:0.86rem;color:var(--silver);">{{ $item->caption }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
