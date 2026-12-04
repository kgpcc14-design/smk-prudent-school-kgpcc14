@extends('library.admin.layout')

@section('title', 'Pengaturan Informasi – ADMIN PRUDENT LIBRARY')

@section('content')
    <div style="margin-bottom:22px;">
        <span class="lib-kicker">PENGATURAN KONTEN</span>
        <h1>Pengaturan Informasi Perpustakaan</h1>
        <p style="color:var(--text-muted);margin:0;">Perbarui konten Tentang Kami, Prosedur Layanan, serta Kontak &amp; Jam Operasional perpustakaan.</p>
    </div>

    <form action="{{ route('library.admin.settings.update') }}" method="POST" style="display:grid;gap:22px;">
        @csrf @method('PUT')

        <div class="card" style="display:grid;gap:14px;">
            <h3>Identitas &amp; Tentang Kami</h3>
            <div class="grid-2">
                <div>
                    <label style="font-size:0.82rem;font-weight:600;">Tagline</label>
                    <input type="text" name="tagline" value="{{ $settings['tagline'] ?? '' }}" class="lib-input" />
                </div>
                <div>
                    <label style="font-size:0.82rem;font-weight:600;">Kalimat Pendukung</label>
                    <input type="text" name="subtagline" value="{{ $settings['subtagline'] ?? '' }}" class="lib-input" />
                </div>
            </div>
            <div>
                <label style="font-size:0.82rem;font-weight:600;">Profil Perpustakaan</label>
                <textarea name="about_profile" rows="3" class="lib-textarea">{{ $settings['about_profile'] ?? '' }}</textarea>
            </div>
            <div>
                <label style="font-size:0.82rem;font-weight:600;">Sejarah Perpustakaan</label>
                <textarea name="about_history" rows="3" class="lib-textarea">{{ $settings['about_history'] ?? '' }}</textarea>
            </div>
            <div>
                <label style="font-size:0.82rem;font-weight:600;">Visi Perpustakaan</label>
                <textarea name="about_vision" rows="2" class="lib-textarea">{{ $settings['about_vision'] ?? '' }}</textarea>
            </div>
            <div class="grid-2">
                <div>
                    <label style="font-size:0.82rem;font-weight:600;">Misi Perpustakaan</label>
                    <textarea name="about_mission" rows="4" class="lib-textarea">{{ $settings['about_mission'] ?? '' }}</textarea>
                </div>
                <div>
                    <label style="font-size:0.82rem;font-weight:600;">Tujuan Perpustakaan</label>
                    <textarea name="about_goals" rows="4" class="lib-textarea">{{ $settings['about_goals'] ?? '' }}</textarea>
                </div>
            </div>
            <div class="grid-2">
                <div>
                    <label style="font-size:0.82rem;font-weight:600;">Struktur Organisasi Pengelola</label>
                    <textarea name="about_org_structure" rows="4" class="lib-textarea">{{ $settings['about_org_structure'] ?? '' }}</textarea>
                </div>
                <div>
                    <label style="font-size:0.82rem;font-weight:600;">Fasilitas Perpustakaan</label>
                    <textarea name="about_facilities" rows="4" class="lib-textarea">{{ $settings['about_facilities'] ?? '' }}</textarea>
                </div>
            </div>
        </div>

        <div class="card" style="display:grid;gap:14px;">
            <h3>Prosedur Layanan</h3>
            <div class="grid-2">
                <div>
                    <label style="font-size:0.82rem;font-weight:600;">Prosedur Peminjaman Buku</label>
                    <textarea name="service_borrow_procedure" rows="4" class="lib-textarea">{{ $settings['service_borrow_procedure'] ?? '' }}</textarea>
                </div>
                <div>
                    <label style="font-size:0.82rem;font-weight:600;">Prosedur Pengembalian Buku</label>
                    <textarea name="service_return_procedure" rows="4" class="lib-textarea">{{ $settings['service_return_procedure'] ?? '' }}</textarea>
                </div>
            </div>
            <div>
                <label style="font-size:0.82rem;font-weight:600;">Ketentuan Buku Rusak atau Hilang</label>
                <textarea name="service_damaged_policy" rows="2" class="lib-textarea">{{ $settings['service_damaged_policy'] ?? '' }}</textarea>
            </div>
        </div>

        <div class="card" style="display:grid;gap:14px;">
            <h3>Kontak &amp; Jam Operasional</h3>
            <div>
                <label style="font-size:0.82rem;font-weight:600;">Alamat Sekolah</label>
                <input type="text" name="contact_address" value="{{ $settings['contact_address'] ?? '' }}" class="lib-input" />
            </div>
            <div class="grid-2">
                <div>
                    <label style="font-size:0.82rem;font-weight:600;">Lokasi Perpustakaan</label>
                    <input type="text" name="contact_location" value="{{ $settings['contact_location'] ?? '' }}" class="lib-input" />
                </div>
                <div>
                    <label style="font-size:0.82rem;font-weight:600;">Jam Operasional</label>
                    <input type="text" name="contact_hours" value="{{ $settings['contact_hours'] ?? '' }}" class="lib-input" />
                </div>
                <div>
                    <label style="font-size:0.82rem;font-weight:600;">Email Pengelola</label>
                    <input type="text" name="contact_email" value="{{ $settings['contact_email'] ?? '' }}" class="lib-input" />
                </div>
                <div>
                    <label style="font-size:0.82rem;font-weight:600;">Kontak Pengelola</label>
                    <input type="text" name="contact_phone" value="{{ $settings['contact_phone'] ?? '' }}" class="lib-input" />
                </div>
            </div>
            <div>
                <label style="font-size:0.82rem;font-weight:600;">URL Google Maps Resmi (Opsional)</label>
                <input type="url" name="contact_maps_url" value="{{ $settings['contact_maps_url'] ?? '' }}" class="lib-input" placeholder="https://maps.google.com/..." />
            </div>
        </div>

        <div style="display:flex;justify-content:flex-end;">
            <button type="submit" class="btn btn-primary">Simpan Semua Pengaturan</button>
        </div>
    </form>
@endsection
