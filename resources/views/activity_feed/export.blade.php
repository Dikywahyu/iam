<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $reportTitle }}</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; color: #1e293b; font-size: 12px; margin: 24px; }
        h2 { margin: 0 0 4px 0; font-size: 18px; }
        .meta { color: #475569; margin-bottom: 16px; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px 10px; text-align: left; vertical-align: top; }
        th { background-color: #f1f5f9; font-weight: 700; }
        .badge { display: inline-block; padding: 2px 6px; border-radius: 4px; background: #e0e7ff; color: #3730a3; font-size: 11px; margin-right: 4px; }
        .print-bar { margin-bottom: 16px; }
        .btn-print { background: #4f46e5; color: #fff; border: none; padding: 8px 14px; border-radius: 6px; cursor: pointer; font-weight: 600; }
        @media print { .print-bar { display: none; } body { margin: 8px; } }
    </style>
</head>
<body>
    @if(!empty($isPrint))
        <div class="print-bar">
            <button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan sebagai PDF</button>
        </div>
    @endif

    <h2>{{ $reportTitle }}</h2>
    <div class="meta">
        Periode Aktivitas: <strong>{{ \Carbon\Carbon::parse($dateFrom)->translatedFormat('d M Y') }}</strong> s/d
        <strong>{{ \Carbon\Carbon::parse($dateTo)->translatedFormat('d M Y') }}</strong> &bull;
        Total Aktivitas: <strong>{{ $rows->count() }}</strong> &bull;
        Dicetak pada: {{ now()->format('d/m/Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 14%;">Tgl. Kegiatan &amp; Posting</th>
                <th style="width: 15%;">Pegawai</th>
                <th style="width: 14%;">Unit / Fakultas</th>
                <th style="width: 33%;">Uraian Kegiatan &amp; Hashtag</th>
                <th style="width: 12%;">Kolaborator</th>
                <th style="width: 8%;">Interaksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $idx => $post)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>
                        <strong>Keg:</strong> {{ optional($post->activity_date ?? $post->created_at)->format('d/m/Y') }}<br>
                        <small><strong>Post:</strong> {{ $post->created_at->format('d/m/Y H:i') }}</small>
                    </td>
                    <td>
                        <strong>{{ $post->author?->name ?? '-' }}</strong><br>
                        <small>{{ $post->author?->getRoleNames()->first() ?? '-' }}</small>
                    </td>
                    <td>{{ $post->unitKerja?->nama_unit ?? ($post->author?->karyawan?->unit_kerja ?? '-') }}</td>
                    <td>
                        {!! nl2br(e($post->content)) !!}
                        @if(!empty($post->hashtags))
                            <div style="margin-top: 4px;">
                                @foreach($post->hashtags as $tag)
                                    <span class="badge">#{{ $tag }}</span>
                                @endforeach
                            </div>
                        @endif
                    </td>
                    <td>
                        @if($post->mentions->isNotEmpty())
                            {{ $post->mentions->map(fn($m) => $m->mentionedUser?->name)->filter()->implode(', ') }}
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        Reaksi: {{ $post->reactions->count() }}<br>
                        Komentar: {{ $post->comments->count() }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 18px;">Tidak ada data aktivitas pada rentang tanggal ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
