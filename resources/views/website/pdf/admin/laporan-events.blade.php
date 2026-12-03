<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Event - ZZ Toys</title>
    <style>
        @page {
            margin: 18mm 15mm;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            color: #111111;
            margin: 0;
            padding: 0;
        }
        .header-box {
            border: 2px solid #111111;
            padding: 12px 16px;
            margin-bottom: 14px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .brand-badge {
            display: inline-block;
            background: #111111;
            color: #ffffff;
            font-size: 9px;
            font-weight: bold;
            letter-spacing: 1.5px;
            padding: 3px 8px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .report-title {
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 2px 0;
        }
        .report-sub {
            font-size: 9.5px;
            color: #444444;
            margin: 0;
        }
        .meta-box {
            text-align: right;
            font-size: 9px;
            line-height: 1.5;
        }
        .stats-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px 0;
            margin: 0 -8px 14px -8px;
        }
        .stat-card {
            border: 1.5px solid #111111;
            padding: 10px 12px;
            width: 33.33%;
        }
        .stat-label {
            font-size: 8.5px;
            text-transform: uppercase;
            color: #555555;
            font-weight: bold;
            margin-bottom: 4px;
        }
        .stat-value {
            font-size: 17px;
            font-weight: bold;
            color: #111111;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        .data-table th {
            background-color: #111111;
            color: #ffffff;
            text-transform: uppercase;
            font-size: 9px;
            padding: 8px;
            border: 1px solid #111111;
            text-align: left;
        }
        .data-table td {
            border: 1px solid #111111;
            padding: 7px 8px;
            vertical-align: top;
            font-size: 9.5px;
        }
        .data-table tr:nth-child(even) td {
            background-color: #f8f8f8;
        }
        .text-center {
            text-align: center !important;
        }
        .badge-status {
            display: inline-block;
            border: 1px solid #111111;
            padding: 2px 6px;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .footer {
            margin-top: 14px;
            border-top: 1.5px solid #111111;
            padding-top: 8px;
            font-size: 8.5px;
            color: #444444;
        }
    </style>
</head>
<body>
    <div class="header-box">
        <table class="header-table">
            <tr>
                <td>
                    <span class="brand-badge">ZAKA ZAKY TOYS &bull; MANAGEMENT SYSTEM</span>
                    <div class="report-title">LAPORAN TOTAL DATA EVENT &amp; ANNOUNCEMENT</div>
                    <p class="report-sub">Rekapitulasi pengumuman, promo, dan status penayangan pada sistem ZZ Toys.</p>
                </td>
                <td class="meta-box">
                    <strong>Dicetak Oleh:</strong> {{ $printedBy }}<br>
                    <strong>Waktu Cetak:</strong> {{ $printedAt }}<br>
                    <strong>Tabel Database:</strong> events
                </td>
            </tr>
        </table>
    </div>

    <table class="stats-table">
        <tr>
            <td class="stat-card">
                <div class="stat-label">Total Pengumuman</div>
                <div class="stat-value">{{ number_format($stats['total'], 0, ',', '.') }} Event</div>
            </td>
            <td class="stat-card">
                <div class="stat-label">Status Aktif (ON)</div>
                <div class="stat-value">{{ number_format($stats['active'], 0, ',', '.') }} Aktif</div>
            </td>
            <td class="stat-card">
                <div class="stat-label">Status Nonaktif (OFF)</div>
                <div class="stat-value">{{ number_format($stats['inactive'], 0, ',', '.') }} Nonaktif</div>
            </td>
        </tr>
    </table>

    <table class="data-table">
       <thead>
    <tr>
        <th class="text-center" style="width: 30px;">No</th>
        <th class="text-center" style="width: 60px;">Banner</th>
        <th class="text-center" style="width: 90px;">Badge</th>
        <th style="width: 155px;">Judul Pesan</th>
        <th>Deskripsi Pengumuman</th>
        <th style="width: 110px;">Tombol &amp; Link</th>
        <th class="text-center" style="width: 75px;">Status</th>
    </tr>
</thead>
<tbody>
    @forelse($events as $index => $ev)
        @php
            $pdfImgPath = null;
            if ($ev->image) {
                $publicCandidate = public_path(ltrim($ev->image, '/'));
                $storageCandidate = storage_path('app/public/' . ltrim($ev->image, '/'));
                if (file_exists($publicCandidate)) {
                    $pdfImgPath = $publicCandidate;
                } elseif (file_exists($storageCandidate)) {
                    $pdfImgPath = $storageCandidate;
                }
            }
        @endphp
        <tr>
            <td class="text-center"><strong>{{ $index + 1 }}</strong></td>
            <td class="text-center">
                @if($pdfImgPath)
                    <img src="{{ $pdfImgPath }}" style="width: 48px; height: 34px; object-fit: cover; border: 1px solid #111111;">
                @else
                    -
                @endif
            </td>
            <td class="text-center"><span class="badge-status">{{ $ev->badge }}</span></td>
            <td><strong>{{ $ev->title }}</strong></td>
            <td>{{ $ev->description }}</td>
            <td>
                @if($ev->button_text)
                    {{ $ev->button_text }}<br>
                    <span style="font-size: 8px; color: #666666;">{{ $ev->button_link ?: '#' }}</span>
                @else
                    -
                @endif
            </td>
            <td class="text-center">
                <span class="badge-status">{{ $ev->is_active ? 'AKTIF (ON)' : 'MATI (OFF)' }}</span>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7" class="text-center" style="padding: 16px;">Belum ada data event di database.</td>
        </tr>
    @endforelse
</tbody>
    </table>

    <div class="footer">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td>&copy; {{ date('Y') }} ZAKA ZAKY TOYS — ADMIN CONTROL PANEL</td>
                <td style="text-align: right;">DEVELOPED BY ARZU SEPTA FIRDAUS</td>
            </tr>
        </table>
    </div>
</body>
</html>