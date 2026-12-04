        <section id="perusahaan" class="section company-section">
            <div class="container">
                <div class="section-header centered reveal-up">
                    <span class="section-tag">PUSAT INFORMASI PERUSAHAAN</span>
                    <h2 class="section-title">Portal Perusahaan, Dokumentasi &amp; Operasional</h2>
                    <p class="section-lead">
                        Pusat dokumentasi kegiatan, produksi konten, kampanye poster kebersihan, inventaris perangkat
                        perusahaan, serta akses Drive Perusahaan.
                    </p>
                </div>

                <!-- Sub-Navigasi Cepat Bagian Perusahaan -->
                <div class="company-subnav reveal-up" role="navigation" aria-label="Navigasi Bagian Perusahaan">
                    <a href="#perusahaan-dokumentasi" class="subnav-pill active">A. Dokumentasi Kegiatan</a>
                    <a href="#perusahaan-pembuatan-konten" class="subnav-pill">B. Dokumentasi Pembuatan Konten</a>
                    <a href="#perusahaan-poster" class="subnav-pill">C. Poster Kebersihan</a>
                    <a href="#perusahaan-poster-jualan" class="subnav-pill">D. Poster Jualan</a>
                    <a href="#perusahaan-inventaris" class="subnav-pill">E. Data Inventaris Laptop</a>
                    <a href="#perusahaan-drive" class="subnav-pill">F. Drive Perusahaan</a>
                </div>

                <!-- A. DOKUMENTASI KEGIATAN -->
                <div id="perusahaan-dokumentasi" class="company-block reveal-up">
                    <div class="company-block-header">
                        <div>
                            <span class="block-kicker">BAGIAN A • DOKUMENTASI KEGIATAN</span>
                            <h3>Dokumentasi Kegiatan &amp; Aktivitas Perusahaan</h3>
                            <p>Foto kegiatan, video keseharian di perusahaan, serta dokumentasi aktivitas dan pekerjaan tim. Klik foto pada album untuk memperbesar.</p>
                        </div>
                    </div>

                    <div class="company-video-showcase glass-card reveal-scale" id="companyVideoCard">
                        <div class="video-animated-aura" aria-hidden="true"></div>
                        <div class="video-floating-sparkles" aria-hidden="true">
                            <span class="sparkle s-1">✦</span>
                            <span class="sparkle s-2">✦</span>
                            <span class="sparkle s-3">✦</span>
                        </div>

                        <div class="video-showcase-grid">
                            <div class="video-frame-wrapper" id="videoFrameWrapper">
                                <div class="video-live-badge">
                                    <span class="pulse-dot" aria-hidden="true"></span>
                                    <span>Keseharian di Perusahaan</span>
                                </div>

                                <div class="video-equalizer" aria-hidden="true">
                                    <span></span><span></span><span></span><span></span><span></span>
                                </div>

                                <video id="companyVideo" class="company-video-player" controls playsinline
                                    preload="metadata">
                                    <source src="{{ asset('videos/keseharian-perusahaan.mp4') }}" type="video/mp4" />
                                    Browser Anda tidak mendukung pemutaran video HTML5.
                                </video>

                                <button type="button" class="video-play-overlay" id="videoPlayOverlay"
                                    aria-label="Putar video keseharian di perusahaan">
                                    <span class="play-ripple" aria-hidden="true"></span>
                                    <span class="play-icon" aria-hidden="true">▶</span>
                                </button>
                            </div>

                            <div class="video-info-panel">
                                <span class="section-tag">VIDEO DOKUMENTASI</span>
                                <h3>Keseharian di Perusahaan</h3>
                                <p>
                                    Rekaman suasana kerja nyata, kekompakan tim, serta aktivitas produktif sehari-hari
                                    di lingkungan perusahaan kami.
                                </p>

                                <div class="video-highlights">
                                    <div class="highlight-pill">
                                        <span class="highlight-dot" aria-hidden="true"></span>
                                        <span>Aktivitas &amp; Pekerjaan</span>
                                    </div>
                                    <div class="highlight-pill">
                                        <span class="highlight-dot" aria-hidden="true"></span>
                                        <span>Kolaborasi Tim</span>
                                    </div>
                                    <div class="highlight-pill">
                                        <span class="highlight-dot" aria-hidden="true"></span>
                                        <span>Budaya Kerja Positif</span>
                                    </div>
                                </div>

                                <div class="video-actions-row">
                                    <button type="button" class="btn btn-primary" id="videoToggleBtn">
                                        <span id="videoToggleIcon" aria-hidden="true">▶</span>
                                        <span id="videoToggleText">Putar Video</span>
                                    </button>
                                    <a href="https://s.id/KELOMPOK014?s=qr" target="_blank" rel="noopener noreferrer"
                                        class="btn btn-ghost">
                                        <span>Arsip Dokumentasi</span>
                                        <span aria-hidden="true">↗</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="gallery-grid docs-grid">
                        <figure class="gallery-item glass-card reveal-up delay-1" data-category="dokumentasi"
                            data-title="Dokumentasi Penyusunan Dokumen &amp; Data Perusahaan"
                            data-tag="Dokumentasi — Aktivitas Kerja"
                            data-image="assets/dokumentasi-aktivitas-1.jpg"
                            data-desc="Tim mengerjakan administrasi dokumen dan pengolahan data laporan perusahaan menggunakan laptop."
                            tabindex="0" role="button">
                            <div class="gallery-thumb gallery-media-thumb">
                                <span class="thumb-tag">Album Foto</span>
                                <img src="{{ asset('images/school/dokumentasi-aktivitas-1.jpg') }}"
                                    alt="Dokumentasi tim menyusun dokumen dan data perusahaan" loading="lazy" />
                            </div>
                            <figcaption>
                                <h4>Penyusunan Dokumen &amp; Data</h4>
                                <p>Aktivitas tim mengolah laporan dan dokumen administrasi perusahaan.</p>
                            </figcaption>
                        </figure>

                        <figure class="gallery-item glass-card reveal-up delay-2" data-category="dokumentasi"
                            data-title="Dokumentasi Kampanye &amp; Review Poster Kebersihan"
                            data-tag="Dokumentasi — Publikasi Digital"
                            data-image="{{ asset('images/school/dokumentasi-aktivitas-2.jpg') }}"
                            data-desc="Dokumentasi pengecekan dan sosialisasi poster kampanye kebersihan lingkungan melalui perangkat smartphone."
                            tabindex="0" role="button">
                            <div class="gallery-thumb gallery-media-thumb">
                                <span class="thumb-tag">Album Foto</span>
                                <img src="{{ asset('images/school/dokumentasi-aktivitas-2.jpg') }}"
                                    alt="Dokumentasi review poster kebersihan di smartphone" loading="lazy" />
                            </div>
                            <figcaption>
                                <h4>Review Poster Kampanye</h4>
                                <p>Pengecekan materi poster kebersihan lingkungan di perangkat mobile.</p>
                            </figcaption>
                        </figure>

                        <figure class="gallery-item glass-card reveal-up delay-3" data-category="dokumentasi"
                            data-title="Dokumentasi Proses Editing Video Konten"
                            data-tag="Dokumentasi — Produksi Konten"
                            data-image="{{ asset('images/school/dokumentasi-aktivitas-3.jpg') }}"
                            data-desc="Dokumentasi proses penyuntingan video kegiatan dan konten publikasi perusahaan."
                            tabindex="0" role="button">
                            <div class="gallery-thumb gallery-media-thumb">
                                <span class="thumb-tag">Album Foto</span>
                                <img src="{{ asset('images/school/dokumentasi-aktivitas-3.jpg') }}"
                                    alt="Dokumentasi proses editing video konten perusahaan" loading="lazy" />
                            </div>
                            <figcaption>
                                <h4>Editing Video Konten</h4>
                                <p>Proses penyuntingan video dokumentasi dan publikasi perusahaan.</p>
                            </figcaption>
                        </figure>

                        <figure class="gallery-item glass-card reveal-up delay-4" data-category="dokumentasi"
                            data-title="Foto Kegiatan Perusahaan &amp; Tim" data-tag="Dokumentasi — Foto Kegiatan"
                            data-image="{{ asset('images/school/dokumentasi-kegiatan.jpg') }}"
                            data-desc="Dokumentasi foto aktivitas dan kebersamaan tim dalam kegiatan operasional serta persiapan konten."
                            tabindex="0" role="button">
                            <div class="gallery-thumb gallery-media-thumb">
                                <span class="thumb-tag">Album Foto</span>
                                <img src="{{ asset('images/school/dokumentasi-kegiatan.jpg') }}" alt="Foto dokumentasi kegiatan perusahaan"
                                    loading="lazy" />
                            </div>
                            <figcaption>
                                <h4>Foto Kegiatan Perusahaan</h4>
                                <p>Klik untuk memperbesar foto dokumentasi aktivitas dan kebersamaan tim.</p>
                            </figcaption>
                        </figure>

                        <figure class="gallery-item gallery-video-item glass-card reveal-up delay-1"
                            data-category="dokumentasi">
                            <div class="gallery-thumb gallery-media-thumb gallery-video-thumb">
                                <span class="thumb-tag">Video Dokumentasi</span>
                                <video controls playsinline preload="metadata">
                                    <source src="{{ asset('videos/keseharian-perusahaan.mp4') }}" type="video/mp4" />
                                    Browser Anda tidak mendukung pemutaran video.
                                </video>
                            </div>
                            <figcaption>
                                <h4>Video Dokumentasi Aktivitas</h4>
                                <p>Rekaman keseharian pekerjaan dan koordinasi tim di lapangan.</p>
                            </figcaption>
                        </figure>

                        <figure class="gallery-item gallery-video-item glass-card reveal-up delay-2"
                            data-category="dokumentasi">
                            <div class="gallery-thumb gallery-media-thumb gallery-video-thumb">
                                <span class="thumb-tag">Video Dokumentasi 1</span>
                                <video controls playsinline preload="metadata">
                                    <source src="{{ asset('videos/dokumentasi-konten-1.mp4') }}" type="video/mp4" />
                                    Browser Anda tidak mendukung pemutaran video.
                                </video>
                            </div>
                            <figcaption>
                                <h4>Video Dokumentasi Kegiatan 1</h4>
                                <p>Dokumentasi aktivitas lapangan dan kerja sama tim perusahaan.</p>
                            </figcaption>
                        </figure>

                        <figure class="gallery-item gallery-video-item glass-card reveal-up delay-3"
                            data-category="dokumentasi">
                            <div class="gallery-thumb gallery-media-thumb gallery-video-thumb">
                                <span class="thumb-tag">Video Dokumentasi 2</span>
                                <video controls playsinline preload="metadata">
                                    <source src="{{ asset('videos/dokumentasi-konten-2.mp4') }}" type="video/mp4" />
                                    Browser Anda tidak mendukung pemutaran video.
                                </video>
                            </div>
                            <figcaption>
                                <h4>Video Dokumentasi Kegiatan 2</h4>
                                <p>Rekaman kegiatan harian dan koordinasi operasional tim.</p>
                            </figcaption>
                        </figure>

                        <figure class="gallery-item gallery-video-item glass-card reveal-up delay-4"
                            data-category="dokumentasi">
                            <div class="gallery-thumb gallery-media-thumb gallery-video-thumb">
                                <span class="thumb-tag">Video Dokumentasi 3</span>
                                <video controls playsinline preload="metadata">
                                    <source src="{{ asset('videos/dokumentasi-konten-3.mp4') }}" type="video/mp4" />
                                    Browser Anda tidak mendukung pemutaran video.
                                </video>
                            </div>
                            <figcaption>
                                <h4>Video Dokumentasi Kegiatan 3</h4>
                                <p>Cuplikan dokumentasi pelaksanaan kegiatan dan proyek perusahaan.</p>
                            </figcaption>
                        </figure>
                    </div>
                </div>

                <!-- B. DOKUMENTASI PEMBUATAN KONTEN -->
                <div id="perusahaan-pembuatan-konten" class="company-block reveal-up">
                    <div class="company-block-header inventaris-header">
                        <div>
                            <span class="block-kicker">BAGIAN B • DOKUMENTASI PEMBUATAN KONTEN</span>
                            <h3>Dokumentasi Pembuatan Konten</h3>
                            <p>Foto dan video di balik layar proses produksi, penyuntingan, serta penyiapan konten digital perusahaan.</p>
                        </div>
                        <div>
                            <a href="https://drive.google.com/drive/folders/1-yQO8V1o3TzpDyBKzZ_XcRBhArmFnlfX?usp=drive_link"
                                target="_blank" rel="noopener noreferrer" class="btn btn-primary">
                                <span>Buka Folder Dokumentasi Konten</span>
                                <span aria-hidden="true">↗</span>
                            </a>
                        </div>
                    </div>

                    <div class="gallery-grid docs-grid">
                        <figure class="gallery-item glass-card reveal-up delay-1" data-category="pembuatan-konten"
                            data-title="Proses Editing Video Konten Perusahaan"
                            data-tag="Pembuatan Konten — Editing Video"
                            data-image="{{ asset('images/school/dokumentasi-aktivitas-3.jpg') }}"
                            data-desc="Dokumentasi proses penyuntingan video dokumentasi dan konten publikasi menggunakan perangkat mobile."
                            tabindex="0" role="button">
                            <div class="gallery-thumb gallery-media-thumb">
                                <span class="thumb-tag">Proses Editing</span>
                                <img src="{{ asset('images/school/dokumentasi-aktivitas-3.jpg') }}"
                                    alt="Dokumentasi proses editing video konten perusahaan" loading="lazy" />
                            </div>
                            <figcaption>
                                <h4>Proses Editing Video Konten</h4>
                                <p>Penyuntingan klip video dan penyusunan alur konten publikasi.</p>
                            </figcaption>
                        </figure>

                        <figure class="gallery-item glass-card reveal-up delay-2" data-category="pembuatan-konten"
                            data-title="Review Desain &amp; Materi Konten Visual"
                            data-tag="Pembuatan Konten — Desain Visual"
                            data-image="{{ asset('images/school/dokumentasi-aktivitas-2.jpg') }}"
                            data-desc="Proses pengecekan hasil desain poster dan materi konten visual sebelum dipublikasikan."
                            tabindex="0" role="button">
                            <div class="gallery-thumb gallery-media-thumb">
                                <span class="thumb-tag">Review Konten</span>
                                <img src="{{ asset('images/school/dokumentasi-aktivitas-2.jpg') }}"
                                    alt="Review desain dan materi konten visual" loading="lazy" />
                            </div>
                            <figcaption>
                                <h4>Review Materi Konten Visual</h4>
                                <p>Pengecekan kualitas desain grafis dan poster sebelum publikasi.</p>
                            </figcaption>
                        </figure>

                        <figure class="gallery-item gallery-video-item glass-card reveal-up delay-3"
                            data-category="pembuatan-konten">
                            <div class="gallery-thumb gallery-media-thumb gallery-video-thumb">
                                <span class="thumb-tag">Video Proses Konten</span>
                                <video controls playsinline preload="metadata">
                                    <source src="{{ asset('videos/keseharian-perusahaan.mp4') }}" type="video/mp4" />
                                    Browser Anda tidak mendukung pemutaran video.
                                </video>
                            </div>
                            <figcaption>
                                <h4>Video Proses Pembuatan Konten</h4>
                                <p>Rekaman aktivitas produksi dan kolaborasi tim pembuatan konten.</p>
                            </figcaption>
                        </figure>

                        <figure class="gallery-item gallery-video-item glass-card reveal-up delay-1"
                            data-category="pembuatan-konten">
                            <div class="gallery-thumb gallery-media-thumb gallery-video-thumb">
                                <span class="thumb-tag">Video Konten 1</span>
                                <video controls playsinline preload="metadata">
                                    <source src="{{ asset('videos/dokumentasi-konten-1.mp4') }}" type="video/mp4" />
                                    Browser Anda tidak mendukung pemutaran video.
                                </video>
                            </div>
                            <figcaption>
                                <h4>Video Dokumentasi Konten 1</h4>
                                <p>Rekaman proses pengambilan gambar dan produksi konten tim.</p>
                            </figcaption>
                        </figure>

                        <figure class="gallery-item gallery-video-item glass-card reveal-up delay-2"
                            data-category="pembuatan-konten">
                            <div class="gallery-thumb gallery-media-thumb gallery-video-thumb">
                                <span class="thumb-tag">Video Konten 2</span>
                                <video controls playsinline preload="metadata">
                                    <source src="{{ asset('videos/dokumentasi-konten-2.mp4') }}" type="video/mp4" />
                                    Browser Anda tidak mendukung pemutaran video.
                                </video>
                            </div>
                            <figcaption>
                                <h4>Video Dokumentasi Konten 2</h4>
                                <p>Aktivitas kreatif dan koordinasi pembuatan materi publikasi.</p>
                            </figcaption>
                        </figure>

                        <figure class="gallery-item gallery-video-item glass-card reveal-up delay-3"
                            data-category="pembuatan-konten">
                            <div class="gallery-thumb gallery-media-thumb gallery-video-thumb">
                                <span class="thumb-tag">Video Konten 3</span>
                                <video controls playsinline preload="metadata">
                                    <source src="{{ asset('videos/dokumentasi-konten-3.mp4') }}" type="video/mp4" />
                                    Browser Anda tidak mendukung pemutaran video.
                                </video>
                            </div>
                            <figcaption>
                                <h4>Video Dokumentasi Konten 3</h4>
                                <p>Cuplikan dokumentasi produksi konten digital perusahaan.</p>
                            </figcaption>
                        </figure>
                    </div>
                </div>

                <!-- C. POSTER KEBERSIHAN -->
                <div id="perusahaan-poster" class="company-block reveal-up">
                    <div class="company-block-header">
                        <div>
                            <span class="block-kicker">BAGIAN C • POSTER KEBERSIHAN</span>
                            <h3>Poster Kebersihan Lingkungan &amp; Kesehatan Diri</h3>
                            <p>Kampanye menjaga lingkungan bersih serta edukasi kesehatan dan kebersihan diri. Klik poster untuk melihat ukuran penuh.</p>
                        </div>
                    </div>

                    <div class="gallery-grid" id="galleryGrid">
                        <figure class="gallery-item glass-card reveal-up delay-1" data-category="poster"
                            data-title="Sekolah Bersih Menciptakan Lingkungan yang Nyaman"
                            data-tag="Poster — Kebersihan Lingkungan" data-image="assets/poster-sekolah-bersih.jpg"
                            data-desc="Poster kampanye lingkungan bersih untuk menciptakan suasana kerja dan belajar yang nyaman."
                            tabindex="0" role="button">
                            <div class="gallery-thumb gallery-media-thumb poster-thumb">
                                <span class="thumb-tag">Kebersihan Lingkungan</span>
                                <img src="{{ asset('images/school/poster-sekolah-bersih.jpg') }}"
                                    alt="Poster Sekolah Bersih Menciptakan Lingkungan yang Nyaman" loading="lazy" />
                            </div>
                            <figcaption>
                                <h4>Lingkungan Bersih &amp; Nyaman</h4>
                                <p>Kampanye menciptakan lingkungan bersih dan nyaman.</p>
                            </figcaption>
                        </figure>

                        <figure class="gallery-item glass-card reveal-up delay-2" data-category="poster"
                            data-title="Jaga Kebersihan Lingkungan — Hidup Lebih Sehat"
                            data-tag="Poster — Kesehatan &amp; Kebersihan Diri"
                            data-image="assets/poster-jaga-kebersihan.jpg"
                            data-desc="Edukasi langkah sederhana menjaga kebersihan lingkungan dan kebersihan diri untuk hidup lebih sehat."
                            tabindex="0" role="button">
                            <div class="gallery-thumb gallery-media-thumb poster-thumb">
                                <span class="thumb-tag">Kesehatan Diri</span>
                                <img src="{{ asset('images/school/poster-jaga-kebersihan.jpg') }}"
                                    alt="Poster Jaga Kebersihan Lingkungan" loading="lazy" />
                            </div>
                            <figcaption>
                                <h4>Jaga Kebersihan, Hidup Sehat</h4>
                                <p>Edukasi langkah sederhana untuk hidup lebih sehat.</p>
                            </figcaption>
                        </figure>

                        <figure class="gallery-item glass-card reveal-up delay-3" data-category="poster"
                            data-title="Buanglah Sampah Pada Tempatnya — Bersih &amp; Sehat"
                            data-tag="Poster — Kebersihan Lingkungan" data-image="assets/poster-buang-sampah-1.jpg"
                            data-desc="Imbauan membuang sampah pada tempatnya demi menciptakan lingkungan yang bersih dan sehat."
                            tabindex="0" role="button">
                            <div class="gallery-thumb gallery-media-thumb poster-thumb">
                                <span class="thumb-tag">Kampanye Lingkungan</span>
                                <img src="{{ asset('images/school/poster-buang-sampah-1.jpg') }}"
                                    alt="Poster Buanglah Sampah Pada Tempatnya" loading="lazy" />
                            </div>
                            <figcaption>
                                <h4>Buang Sampah Pada Tempatnya</h4>
                                <p>Menciptakan lingkungan yang bersih dan sehat.</p>
                            </figcaption>
                        </figure>

                        <figure class="gallery-item glass-card reveal-up delay-4" data-category="poster"
                            data-title="Buanglah Sampah Pada Tempatnya — Prudent School"
                            data-tag="Poster — Kebersihan Lingkungan" data-image="assets/poster-buang-sampah-2.jpg"
                            data-desc="Poster edukasi pemilahan dan pembuangan sampah pada tempatnya di lingkungan Prudent."
                            tabindex="0" role="button">
                            <div class="gallery-thumb gallery-media-thumb poster-thumb">
                                <span class="thumb-tag">Edukasi Pemilahan</span>
                                <img src="{{ asset('images/school/poster-buang-sampah-2.jpg') }}"
                                    alt="Poster Prudent School Buanglah Sampah Pada Tempatnya" loading="lazy" />
                            </div>
                            <figcaption>
                                <h4>Pemilahan Sampah Prudent</h4>
                                <p>Edukasi membuang dan memilah sampah pada tempatnya.</p>
                            </figcaption>
                        </figure>

                        <figure class="gallery-item glass-card reveal-up delay-1" data-category="poster"
                            data-title="Lingkungan Sekolah yang Bersih Tanggung Jawab Bersama"
                            data-tag="Poster — Kebersihan Lingkungan &amp; Diri"
                            data-image="assets/poster-tanggung-jawab.jpg"
                            data-desc="Ajakan menjaga kebersihan lingkungan dan kebersihan diri sebagai tanggung jawab bersama."
                            tabindex="0" role="button">
                            <div class="gallery-thumb gallery-media-thumb poster-thumb">
                                <span class="thumb-tag">Tanggung Jawab</span>
                                <img src="{{ asset('images/school/poster-tanggung-jawab.jpg') }}"
                                    alt="Poster Lingkungan Sekolah yang Bersih Tanggung Jawab Bersama" loading="lazy" />
                            </div>
                            <figcaption>
                                <h4>Tanggung Jawab Bersama</h4>
                                <p>Menjaga kebersihan lingkungan &amp; diri bersama-sama.</p>
                            </figcaption>
                        </figure>
                    </div>
                </div>

                <!-- D. POSTER JUALAN -->
                <div id="perusahaan-poster-jualan" class="company-block reveal-up">
                    <div class="company-block-header inventaris-header">
                        <div>
                            <span class="block-kicker">BAGIAN D • POSTER JUALAN</span>
                            <h3>Poster Jualan &amp; Promosi Produk</h3>
                            <p>Galeri poster promosi produk dan layanan unggulan yang dipasarkan perusahaan. Klik poster untuk melihat detail dalam ukuran penuh.</p>
                        </div>
                        <div>
                            <a href="https://s.id/KELOMPOK014?s=qr" target="_blank" rel="noopener noreferrer"
                                class="btn btn-primary">
                                <span>Kunjungi Katalog Jualan</span>
                                <span aria-hidden="true">↗</span>
                            </a>
                        </div>
                    </div>

                    <div class="gallery-grid">
                        <figure class="gallery-item glass-card reveal-up delay-1" data-category="poster-jualan"
                            data-title="Promo Produk Unggulan — Pick Your Favorite"
                            data-tag="Poster Jualan — Minuman Unggulan"
                            data-image="{{ asset('images/school/poster-promo-1.jpg') }}"
                            data-desc="Poster promosi produk unggulan Kelompok 014: Iced Coffe 5K dan Milky Blend 8K. Pesan sekarang melalui tautan resmi penjualan."
                            tabindex="0" role="button">
                            <div class="gallery-thumb poster-photo-thumb">
                                <img src="{{ asset('images/school/poster-promo-1.jpg') }}"
                                    alt="Poster Promo Produk Unggulan — Iced Coffe & Milky Blend" loading="lazy" />
                                <span class="thumb-tag">Promo Unggulan</span>
                            </div>
                            <figcaption>
                                <h4>Promo Produk Unggulan — Pick Your Favorite</h4>
                                <p>Iced Coffe (5K) &amp; Milky Blend (8K) siap dipesan sekarang.</p>
                            </figcaption>
                        </figure>

                        <figure class="gallery-item glass-card reveal-up delay-2" data-category="poster-jualan"
                            data-title="Promo Produk Unggulan — Corndog &amp; Takoyaki"
                            data-tag="Poster Jualan — Makanan Unggulan"
                            data-image="{{ asset('images/school/poster-promo-2.jpg') }}"
                            data-desc="Poster promo terbaru produk unggulan Kelompok 014: Corndog 5K dan Takoyaki 6K. Pesan sekarang!"
                            tabindex="0" role="button">
                            <div class="gallery-thumb poster-photo-thumb">
                                <img src="{{ asset('images/school/poster-promo-2.jpg') }}"
                                    alt="Poster Promo Produk Unggulan — Corndog & Takoyaki" loading="lazy" />
                                <span class="thumb-tag">Promo Unggulan</span>
                            </div>
                            <figcaption>
                                <h4>Promo Produk Unggulan — Corndog &amp; Takoyaki</h4>
                                <p>Corndog (5K) &amp; Takoyaki (6K) promo terbaru siap dipesan.</p>
                            </figcaption>
                        </figure>
                    </div>
                </div>

                <!-- E. DATA INVENTARIS LAPTOP -->
                <div id="perusahaan-inventaris" class="company-block reveal-up">
                    <div class="company-block-header inventaris-header">
                        <div>
                            <span class="block-kicker">BAGIAN E • DATA INVENTARIS LAPTOP</span>
                            <h3>Data Inventaris Laptop</h3>
                            <p>Pendataan kepemilikan dan perangkat laptop operasional untuk mendukung dokumentasi, pembuatan konten, dan administrasi perusahaan.</p>
                        </div>
                        <div class="inventaris-search-wrap">
                            <input type="search" id="inventarisSearch" class="inventaris-search"
                                placeholder="Cari nama, merek, atau spesifikasi..." aria-label="Cari Data Inventaris Laptop" />
                        </div>
                    </div>

                    <div class="inventaris-table-card glass-card">
                        <div class="table-responsive">
                            <table class="inventaris-table" id="inventarisTable">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Nama</th>
                                        <th>Merek / Tipe Laptop</th>
                                        <th>Spesifikasi</th>
                                        <th>Status Perangkat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><span class="inv-code">01</span></td>
                                        <td><strong>Zyvanna Adya Zahra</strong></td>
                                        <td>Advan Soulmate</td>
                                        <td>Intel Celeron N4020</td>
                                        <td><span class="status-badge status-good">Terdata • Aktif</span></td>
                                    </tr>
                                    <tr>
                                        <td><span class="inv-code">02</span></td>
                                        <td><strong>Syarif Hidayatuloh</strong></td>
                                        <td>ASUS</td>
                                        <td>Intel Celeron N4500</td>
                                        <td><span class="status-badge status-good">Terdata • Aktif</span></td>
                                    </tr>
                                    <tr>
                                        <td><span class="inv-code">03</span></td>
                                        <td><strong>Cessia Natalia</strong></td>
                                        <td>ASUS</td>
                                        <td>Intel Celeron N4500</td>
                                        <td><span class="status-badge status-good">Terdata • Aktif</span></td>
                                    </tr>
                                    <tr>
                                        <td><span class="inv-code">04</span></td>
                                        <td><strong>Khanza Rivasya Ramadhina</strong></td>
                                        <td>Lenovo IdeaPad 100</td>
                                        <td>HDD 2,5 inci (250 GB / 500 GB / 1 TB, 5400 rpm)</td>
                                        <td><span class="status-badge status-good">Terdata • Aktif</span></td>
                                    </tr>
                                    <tr>
                                        <td><span class="inv-code">05</span></td>
                                        <td><strong>Nanda Intani</strong></td>
                                        <td>ADVAN Workmate</td>
                                        <td>AMD Ryzen 5 3500U, RAM 8 GB DDR4, SSD 256 GB</td>
                                        <td><span class="status-badge status-good">Terdata • Aktif</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- F. DRIVE PERUSAHAAN -->
                <div id="perusahaan-drive" class="company-block reveal-up">
                    <div class="company-block-header">
                        <div>
                            <span class="block-kicker">BAGIAN F • DRIVE PERUSAHAAN</span>
                            <h3>Drive Perusahaan &amp; Tautan Resmi</h3>
                            <p>Akses dokumen identitas perusahaan, struktur organisasi, arsip dokumentasi, video, foto, serta link jualan melalui tautan resmi yang tersedia.</p>
                        </div>
                    </div>

                    <div class="drive-hero-banner glass-card">
                        <div class="drive-banner-info">
                            <span class="section-tag">GOOGLE DRIVE &amp; PORTAL KELOMPOK 014</span>
                            <h3>Akses Berkas, Foto, Video &amp; Dokumen Perusahaan</h3>
                            <p>
                                Seluruh berkas perusahaan — mulai dari dokumen identitas, struktur tim, dokumentasi foto
                                &amp; video, hingga tautan penjualan — tersimpan terpusat dan dapat diakses langsung.
                            </p>
                        </div>
                        <div class="drive-banner-action">
                            <a href="https://drive.google.com/drive/folders/1-yQO8V1o3TzpDyBKzZ_XcRBhArmFnlfX?usp=drive_link"
                                target="_blank" rel="noopener noreferrer" class="btn btn-primary">
                                <span>Buka Google Drive Perusahaan</span>
                                <span aria-hidden="true">↗</span>
                            </a>
                        </div>
                    </div>

                    <div class="company-links-grid">
                        <a href="https://s.id/KELOMPOK014?s=qr" target="_blank" rel="noopener noreferrer"
                            class="company-link-card glass-card reveal-up delay-1" data-accent="indigo">
                            <div class="company-card-glow" aria-hidden="true"></div>
                            <div class="company-icon-wrap" aria-hidden="true">🏢</div>
                            <div class="company-card-body">
                                <span class="company-card-kicker">01 • Dokumen</span>
                                <h3>Identitas Perusahaan</h3>
                                <p>Profil resmi, latar belakang, visi, misi, dan informasi utama perusahaan.</p>
                            </div>
                            <span class="company-card-cta">
                                <span>Buka Tautan</span>
                                <span class="cta-arrow" aria-hidden="true">↗</span>
                            </span>
                        </a>

                        <a href="{{ asset('docs/struktur-perusahaan-kgpcc014.pdf') }}" target="_blank" rel="noopener noreferrer"
                            class="company-link-card glass-card reveal-up delay-2" data-accent="cyan">
                            <div class="company-card-glow" aria-hidden="true"></div>
                            <div class="company-icon-wrap" aria-hidden="true">🏛️</div>
                            <div class="company-card-body">
                                <span class="company-card-kicker">02 • Organisasi</span>
                                <h3>Struktur Perusahaan</h3>
                                <p>Bagan struktur organisasi KG-PCC_014, pembagian divisi, dan alur koordinasi kerja.</p>
                            </div>
                            <span class="company-card-cta">
                                <span>Buka Struktur</span>
                                <span class="cta-arrow" aria-hidden="true">↗</span>
                            </span>
                        </a>

                        <a href="#perusahaan-dokumentasi"
                            class="company-link-card glass-card reveal-up delay-3" data-accent="emerald">
                            <div class="company-card-glow" aria-hidden="true"></div>
                            <div class="company-icon-wrap" aria-hidden="true">📸</div>
                            <div class="company-card-body">
                                <span class="company-card-kicker">03 • Foto &amp; Video</span>
                                <h3>Dokumentasi</h3>
                                <p>Lihat album foto kegiatan dan video keseharian perusahaan di bagian atas.</p>
                            </div>
                            <span class="company-card-cta">
                                <span>Lihat Dokumentasi</span>
                                <span class="cta-arrow" aria-hidden="true">↑</span>
                            </span>
                        </a>

                        <a href="https://s.id/KELOMPOK014?s=qr" target="_blank" rel="noopener noreferrer"
                            class="company-link-card glass-card reveal-up delay-4" data-accent="amber">
                            <div class="company-card-glow" aria-hidden="true"></div>
                            <div class="company-icon-wrap" aria-hidden="true">🛍️</div>
                            <div class="company-card-body">
                                <span class="company-card-kicker">04 • Pemasaran</span>
                                <h3>Link Jualan</h3>
                                <p>Katalog produk unggulan, penawaran spesial, dan kanal pemesanan resmi.</p>
                            </div>
                            <span class="company-card-cta">
                                <span>Buka Tautan</span>
                                <span class="cta-arrow" aria-hidden="true">↗</span>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
