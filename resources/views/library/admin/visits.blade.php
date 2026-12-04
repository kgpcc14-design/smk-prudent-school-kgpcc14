@extends('library.admin.layout')

@section('title', 'Data Kunjungan – ADMIN PRUDENT LIBRARY')

@section('content')
    <div style="margin-bottom:22px;">
        <span class="lib-kicker">BUKU TAMU DIGITAL</span>
        <h1>Data Kunjungan Pengunjung ({{ $visits->total() }})</h1>
    </div>

    <div class="card" style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;font-size:0.9rem;">
            <thead>
                <tr style="border-bottom:2px solid var(--border);text-align:left;">
                    <th style="padding:10px 8px;">Waktu</th>
                    <th style="padding:10px 8px;">Nama Pengunjung</th>
                    <th style="padding:10px 8px;">Kelas / Status</th>
                    <th style="padding:10px 8px;">Keperluan</th>
                    <th style="padding:10px 8px;">Catatan</th>
                    <th style="padding:10px 8px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($visits as $visit)
                    <tr style="border-bottom:1px solid var(--border);">
                        <td style="padding:10px 8px;white-space:nowrap;">{{ $visit->visited_at->format('d M Y H:i') }}</td>
                        <td style="padding:10px 8px;"><strong>{{ $visit->visitor_name }}</strong></td>
                        <td style="padding:10px 8px;">{{ $visit->visitor_class_or_role }}</td>
                        <td style="padding:10px 8px;">{{ $visit->purpose }}</td>
                        <td style="padding:10px 8px;color:var(--text-muted);">{{ $visit->notes ?: '-' }}</td>
                        <td style="padding:10px 8px;">
                            <form action="{{ route('library.admin.visits.destroy', $visit) }}" method="POST" onsubmit="return confirm('Hapus catatan kunjungan ini?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding:20px;text-align:center;color:var(--text-muted);">Belum ada data kunjungan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div style="margin-top:16px;">{{ $visits->links() }}</div>
    </div>
@endsection
