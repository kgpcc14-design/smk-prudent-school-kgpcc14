@extends('layouts.plants')

@section('title', 'KGPCC14 • Katalog Tanaman Hias & Obat')

@section('nav_actions')
    <a class="btn btn-primary btn-sm" href="#katalog">Daftar Tanaman</a>
@endsection

@section('content')
    <section class="hero">
        <div class="hero-card">
            <span class="hero-tag">PROYEK BOTANI DIGITAL • KGPCC14</span>
            <h1>Kenali Setiap Koleksi Tanaman KGPCC14</h1>
            <p>
                Katalog tanaman hias dan tanaman obat keluarga (TOGA) kelompok KGPCC14. Setiap tanaman memiliki
                halaman khusus dengan foto, penjelasan, ciri-ciri, manfaat, khasiat, serta informasi perawatan
                tanaman hias.
            </p>
            <div class="hero-actions">
                <a class="btn btn-white" href="#katalog">Lihat {{ count($plants) }} Tanaman KGPCC14</a>
                <a class="btn btn-ghost" href="{{ route('home') }}">Kembali ke Beranda</a>
            </div>
        </div>
    </section>

    <section class="section" id="katalog">
        <h2 class="section-title">{{ count($plants) }} Tanaman Koleksi KGPCC14</h2>
        <p class="section-subtitle">Pilih salah satu tanaman di bawah ini untuk melihat foto dan informasi lengkapnya.</p>
        <div class="plant-grid">
            @foreach ($plants as $plant)
                <article class="plant-card">
                    <div class="plant-thumb">
                        <img src="{{ asset($plant['image']) }}" alt="{{ $plant['name'] }} KGPCC14" loading="lazy" />
                        <span class="plant-code-pill">{{ $plant['code'] }}</span>
                    </div>
                    <div class="plant-card-body">
                        <div class="plant-category">{{ $plant['category'] }}</div>
                        <h3>{{ $plant['name'] }}</h3>
                        <div class="plant-latin">{{ $plant['latin_name'] }}</div>
                        <p>{{ $plant['short_desc'] }}</p>
                        <div class="card-actions">
                            <a class="btn btn-primary btn-sm" href="{{ route('plants.show', $plant['slug']) }}">Buka Halaman Tanaman →</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection

@section('footer_text')
    <strong>Kelompok KGPCC14</strong> • Katalog Informasi Tanaman • SMK Prudent School
@endsection
