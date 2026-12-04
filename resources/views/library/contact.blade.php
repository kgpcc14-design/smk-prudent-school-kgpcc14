@extends('layouts.library')

@section('title', 'Kontak – PRUDENT LIBRARY')

@section('content')
    <section class="lib-page-banner">
        <div class="container">
            <h1>Kontak &amp; Lokasi Perpustakaan</h1>
            <p>Informasi alamat, lokasi, jam operasional, dan buku tamu digital Prudent Library SMK Manajemen Perkantoran PRUDENT SCHOOL.</p>
        </div>
    </section>

    <section class="lib-section">
        <div class="container grid-2">
            <div class="card">
                <span class="lib-kicker">INFORMASI RESMI</span>
                <h3>Perpustakaan SMK Manajemen Perkantoran PRUDENT SCHOOL</h3>
                <div style="display:grid;gap:14px;margin-top:14px;font-size:0.93rem;">
                    @if (!empty($settings['contact_address']))
                        <div>
                            <strong>Alamat Sekolah</strong><br />
                            <span style="color:var(--silver);">{{ $settings['contact_address'] }}</span>
                        </div>
                    @endif
                    @if (!empty($settings['contact_location']))
                        <div>
                            <strong>Lokasi Perpustakaan</strong><br />
                            <span style="color:var(--silver);">{{ $settings['contact_location'] }}</span>
                        </div>
                    @endif
                    @if (!empty($settings['contact_hours']))
                        <div>
                            <strong>Jam Operasional</strong><br />
                            <span style="color:var(--silver);">{{ $settings['contact_hours'] }}</span>
                        </div>
                    @endif
                    @if (!empty($settings['contact_email']))
                        <div>
                            <strong>Email Pengelola</strong><br />
                            <span style="color:var(--silver);">{{ $settings['contact_email'] }}</span>
                        </div>
                    @endif
                    @if (!empty($settings['contact_phone']))
                        <div>
                            <strong>Kontak Pengelola</strong><br />
                            <span style="color:var(--silver);">{{ $settings['contact_phone'] }}</span>
                        </div>
                    @endif
                </div>

                @if (!empty($settings['contact_maps_url']))
                    <div style="margin-top:18px;">
                        <a href="{{ $settings['contact_maps_url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm">
                            Buka Lokasi di Google Maps ↗
                        </a>
                    </div>
                @endif
            </div>

            <div class="card">
                <span class="lib-kicker">KUNJUNGAN DIGITAL</span>
                <h3>Isi Buku Tamu Perpustakaan</h3>
                <form action="{{ route('library.visit.store') }}" method="POST" style="display:grid;gap:12px;margin-top:12px;">
                    @csrf
                    <div>
                        <label for="c_visitor_name" style="font-size:0.84rem;font-weight:600;display:block;margin-bottom:4px;">Nama Lengkap</label>
                        <input type="text" id="c_visitor_name" name="visitor_name" class="lib-input" required />
                    </div>
                    <div>
                        <label for="c_visitor_role" style="font-size:0.84rem;font-weight:600;display:block;margin-bottom:4px;">Kelas / Status</label>
                        <input type="text" id="c_visitor_role" name="visitor_class_or_role" class="lib-input" required />
                    </div>
                    <div>
                        <label for="c_purpose" style="font-size:0.84rem;font-weight:600;display:block;margin-bottom:4px;">Keperluan</label>
                        <input type="text" id="c_purpose" name="purpose" class="lib-input" placeholder="Membaca / Meminjam / Konsultasi" required />
                    </div>
                    <div>
                        <label for="c_notes" style="font-size:0.84rem;font-weight:600;display:block;margin-bottom:4px;">Pesan / Catatan</label>
                        <textarea id="c_notes" name="notes" rows="3" class="lib-textarea"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Kirim Catatan Kunjungan</button>
                </form>
            </div>
        </div>
    </section>
@endsection
