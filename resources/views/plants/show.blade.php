@extends('layouts.plants')

@section('title', $plant['name'] . ' (' . $plant['latin_name'] . ') • ' . $plant['code'])
@section('meta_description', $plant['short_desc'])

@section('nav_actions')
    <a class="btn btn-primary btn-sm" href="{{ route('plants.index') }}">Katalog Tanaman</a>
@endsection

@section('main_attributes', 'style="padding-top: 22px;"')

@section('content')
    <nav class="breadcrumb">
        <a href="{{ route('home') }}">Beranda</a>
        <span>›</span>
        <a href="{{ route('plants.index') }}">Tanaman</a>
        <span>›</span>
        <strong>{{ $plant['name'] }}</strong>
    </nav>

    <section class="detail-hero">
        <div class="detail-media">
            <img src="{{ asset($plant['image']) }}" alt="{{ $plant['name'] }} KGPCC14" />
        </div>

        <div class="detail-summary">
            <div>
                <span class="pill-group">{{ $plant['code'] }} • {{ $plant['category'] }}</span>
                <h1>{{ $plant['name'] }}</h1>
                <div class="detail-latin">{{ $plant['latin_name'] }}</div>
                <p class="detail-desc">{{ $plant['description'] }}</p>
            </div>

            <div class="card-actions" style="margin-top: 12px;">
                <a class="btn btn-primary btn-sm" href="{{ route('plants.index') }}">Lihat Semua Tanaman</a>
                <a class="btn btn-outline btn-sm" href="{{ route('home') }}">Kembali ke Beranda</a>
            </div>
        </div>
    </section>

    <section class="detail-sections">
        <article class="info-card">
            <h3><span class="info-icon">🔍</span> Ciri-Ciri Tanaman</h3>
            <ul class="info-list">
                @foreach ($plant['characteristics'] as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
        </article>

        <article class="info-card">
            <h3><span class="info-icon">✨</span> Manfaat</h3>
            <ul class="info-list">
                @foreach ($plant['benefits'] as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
        </article>

        <article class="info-card">
            <h3><span class="info-icon">💚</span> Khasiat &amp; Kesehatan</h3>
            <ul class="info-list">
                @foreach ($plant['medicinal_properties'] as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
        </article>

        <article class="info-card">
            <h3><span class="info-icon">🪴</span> Informasi Tanaman Hias</h3>
            <div class="care-grid">
                <div class="care-item">
                    <strong>Cahaya</strong>
                    <span>{{ $plant['ornamental_info']['cahaya'] }}</span>
                </div>
                <div class="care-item">
                    <strong>Penyiraman</strong>
                    <span>{{ $plant['ornamental_info']['penyiraman'] }}</span>
                </div>
                <div class="care-item">
                    <strong>Media Tanam</strong>
                    <span>{{ $plant['ornamental_info']['media_tanam'] }}</span>
                </div>
                <div class="care-item">
                    <strong>Penempatan</strong>
                    <span>{{ $plant['ornamental_info']['penempatan'] }}</span>
                </div>
                <div class="care-item" style="grid-column: 1 / -1;">
                    <strong>Perawatan</strong>
                    <span>{{ $plant['ornamental_info']['perawatan'] }}</span>
                </div>
            </div>
        </article>
    </section>

    <section class="other-plants">
        <h3>Tanaman KGPCC14 Lainnya</h3>
        <div class="mini-plant-grid">
            @foreach ($otherPlants as $other)
                <a class="mini-plant-link" href="{{ route('plants.show', $other['slug']) }}">
                    <img src="{{ asset($other['image']) }}" alt="{{ $other['name'] }}" loading="lazy" />
                    <div>
                        <div style="font-size:0.72rem;color:var(--primary);font-weight:700;">{{ $other['code'] }}</div>
                        <strong>{{ $other['name'] }}</strong>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
@endsection

@section('footer_text')
    <strong>Kelompok KGPCC14</strong> • {{ $plant['name'] }} ({{ $plant['latin_name'] }})
@endsection
