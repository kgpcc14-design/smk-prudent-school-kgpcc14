@extends('layouts.library')

@section('title', 'Login Admin – PRUDENT LIBRARY')

@section('content')
    <section class="lib-section">
        <div class="container" style="max-width:460px;">
            <div class="card">
                <span class="lib-kicker">AKSES TERLINDUNGI</span>
                <h1 style="font-size:1.6rem;margin-bottom:6px;">Login Admin Prudent Library</h1>
                <p style="color:var(--text-muted);font-size:0.9rem;margin-bottom:20px;">
                    Masuk untuk mengelola katalog buku, kategori, berita, galeri, data kunjungan, dan informasi perpustakaan.
                </p>

                @if ($errors->any())
                    <div class="alert alert-error">{{ $errors->first() }}</div>
                @endif

                <form action="{{ route('library.admin.login.submit') }}" method="POST" style="display:grid;gap:14px;">
                    @csrf
                    <div>
                        <label for="email" style="font-size:0.85rem;font-weight:600;display:block;margin-bottom:4px;">Email Admin</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="lib-input" required autofocus />
                    </div>
                    <div>
                        <label for="password" style="font-size:0.85rem;font-weight:600;display:block;margin-bottom:4px;">Kata Sandi</label>
                        <input type="password" id="password" name="password" class="lib-input" required />
                    </div>
                    <label style="display:flex;align-items:center;gap:8px;font-size:0.86rem;color:var(--text-muted);">
                        <input type="checkbox" name="remember" value="1" /> Ingat sesi saya
                    </label>
                    <button type="submit" class="btn btn-primary">Masuk ke Dashboard Admin</button>
                </form>

                <div style="margin-top:18px;padding:12px;border-radius:10px;background:var(--gold-soft);font-size:0.82rem;color:#78350F;">
                    <strong>Akun Demo Awal:</strong><br />
                    Email: <code>admin@prudentlibrary.local</code><br />
                    Sandi: <code>PrudentLib2026!</code>
                </div>
            </div>
        </div>
    </section>
@endsection
