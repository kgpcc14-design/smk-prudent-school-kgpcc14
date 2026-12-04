        <!-- BAGIAN TANAMAN — KOLEKSI TANAMAN KGPCC14 -->
        <section id="tanaman" class="section">
            <div class="container">
                <div class="section-header reveal-up">
                    <span class="section-tag">PROYEK BOTANI DIGITAL • KGPCC14</span>
                    <h2>Koleksi <span class="gradient-text">Tanaman KGPCC14</span></h2>
                    <p>
                        Kenali koleksi tanaman hias dan tanaman obat keluarga (TOGA) kami lengkap dengan foto,
                        ciri-ciri, manfaat, khasiat, serta panduan perawatannya.
                    </p>
                </div>

                <div class="overview-cards-grid" style="margin-bottom: 2rem;">
                    @foreach ($plants as $plant)
                        <article class="overview-card reveal-up">
                            <div style="margin-bottom: 1rem; border-radius: 14px; overflow: hidden; border: 1px solid rgba(255,255,255,0.14); background: #eef6f0; aspect-ratio: 4/3;">
                                <img src="{{ asset($plant['image']) }}" alt="{{ $plant['name'] }} KGPCC14"
                                    style="width:100%;height:100%;object-fit:cover;display:block;"
                                    loading="lazy" />
                            </div>
                            <span style="display:inline-block;font-size:0.75rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:999px;background:{{ $plant['badge_color'] }}22;color:#34d399;border:1px solid {{ $plant['badge_color'] }}55;margin-bottom:0.45rem;">
                                {{ $plant['code'] }} • {{ $plant['category'] }}
                            </span>
                            <h3 style="margin:0 0 0.2rem;font-size:1.15rem;">{{ $plant['name'] }}</h3>
                            <small style="display:block;opacity:0.75;font-style:italic;margin-bottom:0.65rem;">{{ $plant['latin_name'] }}</small>
                            <p style="margin-bottom:1.1rem;">{{ $plant['short_desc'] }}</p>
                            <div>
                                <a href="{{ route('plants.show', $plant['slug']) }}" class="card-btn" style="text-decoration:none;">
                                    Lihat Informasi Tanaman →
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="hero-cta-group" style="justify-content:center;">
                    <a href="{{ route('plants.index') }}" class="btn btn-primary">
                        <span>Buka Katalog Lengkap Tanaman</span>
                        <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
        </section>
