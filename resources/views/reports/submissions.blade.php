<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 3px solid #2563eb;
        }

        .header h1 {
            font-size: 18px;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 5px;
        }

        .header .subtitle {
            font-size: 12px;
            color: #64748b;
            margin-top: 5px;
        }

        .info-section {
            margin-bottom: 20px;
            background: #f8fafc;
            padding: 12px;
            border-radius: 6px;
            border-left: 4px solid #2563eb;
        }

        .info-row {
            display: flex;
            margin-bottom: 6px;
        }

        .info-label {
            font-weight: bold;
            width: 120px;
            color: #475569;
        }

        .info-value {
            color: #1e293b;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 12px;
            text-align: center;
        }

        .stat-card .label {
            font-size: 10px;
            color: #64748b;
            margin-bottom: 4px;
            text-transform: uppercase;
            font-weight: 600;
        }

        .stat-card .value {
            font-size: 20px;
            font-weight: bold;
            color: #1e293b;
        }

        .stat-card .percentage {
            font-size: 9px;
            color: #64748b;
            margin-top: 2px;
        }

        .stat-card.primary {
            background: #eff6ff;
            border-color: #3b82f6;
        }

        .stat-card.primary .value {
            color: #1e40af;
        }

        .stat-card.success {
            background: #f0fdf4;
            border-color: #22c55e;
        }

        .stat-card.success .value {
            color: #15803d;
        }

        .stat-card.danger {
            background: #fef2f2;
            border-color: #ef4444;
        }

        .stat-card.danger .value {
            color: #b91c1c;
        }

        .stat-card.warning {
            background: #fffbeb;
            border-color: #f59e0b;
        }

        .stat-card.warning .value {
            color: #b45309;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 10px;
        }

        table thead {
            background: #1e40af;
            color: white;
        }

        table th {
            padding: 10px 8px;
            text-align: left;
            font-weight: 600;
            border: 1px solid #1e3a8a;
        }

        table td {
            padding: 8px;
            border: 1px solid #e2e8f0;
        }

        table tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        table tbody tr:hover {
            background: #f1f5f9;
        }

        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-draft { background: #f1f5f9; color: #475569; }
        .status-submitted { background: #dbeafe; color: #1e40af; }
        .status-verified { background: #d1fae5; color: #065f46; }
        .status-revision { background: #fef3c7; color: #92400e; }
        .status-approved { background: #d1fae5; color: #065f46; }
        .status-rejected { background: #fee2e2; color: #991b1b; }
        .status-completed { background: #d1fae5; color: #065f46; }
        .status-cancelled { background: #f1f5f9; color: #475569; }

        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 2px solid #e2e8f0;
            text-align: center;
            font-size: 9px;
            color: #64748b;
        }

        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 12px;
            padding-bottom: 6px;
            border-bottom: 2px solid #e2e8f0;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>{{ $title }}</h1>
        <div class="subtitle">Sistem Informasi Perizinan DPMPTSP</div>
    </div>

    <!-- Info Section -->
    <div class="info-section">
        <div class="info-row">
            <div class="info-label">Periode:</div>
            <div class="info-value">
                @if($start_date && $end_date)
                    {{ \Carbon\Carbon::parse($start_date)->format('d F Y') }} - {{ \Carbon\Carbon::parse($end_date)->format('d F Y') }}
                @else
                    Semua Data
                @endif
            </div>
        </div>
        <div class="info-row">
            <div class="info-label">Dinas:</div>
            <div class="info-value">{{ $dinas_name }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Tanggal Cetak:</div>
            <div class="info-value">{{ $generated_at }}</div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="section-title">Ringkasan Statistik</div>
    <div class="stats-grid">
        <div class="stat-card primary">
            <div class="label">Total Permohonan</div>
            <div class="value">{{ $stats->total }}</div>
        </div>
        <div class="stat-card warning">
            <div class="label">Menunggu</div>
            <div class="value">{{ $stats->pending }}</div>
            <div class="percentage">{{ $stats->total > 0 ? round(($stats->pending / $stats->total) * 100, 1) : 0 }}%</div>
        </div>
        <div class="stat-card success">
            <div class="label">Disetujui</div>
            <div class="value">{{ $stats->approved }}</div>
            <div class="percentage">{{ $stats->approval_rate }}%</div>
        </div>
        <div class="stat-card danger">
            <div class="label">Ditolak</div>
            <div class="value">{{ $stats->rejected }}</div>
            <div class="percentage">{{ $stats->rejection_rate }}%</div>
        </div>
    </div>

    <!-- Detailed Status Breakdown -->
    <div class="section-title">Rincian Status</div>
    <table>
        <thead>
            <tr>
                <th>Status</th>
                <th style="text-align: center;">Jumlah</th>
                <th style="text-align: center;">Persentase</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Draft</td>
                <td style="text-align: center;">{{ $stats->draft }}</td>
                <td style="text-align: center;">{{ $stats->total > 0 ? round(($stats->draft / $stats->total) * 100, 1) : 0 }}%</td>
            </tr>
            <tr>
                <td>Diajukan</td>
                <td style="text-align: center;">{{ $stats->submitted }}</td>
                <td style="text-align: center;">{{ $stats->total > 0 ? round(($stats->submitted / $stats->total) * 100, 1) : 0 }}%</td>
            </tr>
            <tr>
                <td>Terverifikasi</td>
                <td style="text-align: center;">{{ $stats->verified }}</td>
                <td style="text-align: center;">{{ $stats->total > 0 ? round(($stats->verified / $stats->total) * 100, 1) : 0 }}%</td>
            </tr>
            <tr>
                <td>Revisi</td>
                <td style="text-align: center;">{{ $stats->revision }}</td>
                <td style="text-align: center;">{{ $stats->total > 0 ? round(($stats->revision / $stats->total) * 100, 1) : 0 }}%</td>
            </tr>
            <tr>
                <td>Disetujui</td>
                <td style="text-align: center;">{{ $stats->approved }}</td>
                <td style="text-align: center;">{{ $stats->approval_rate }}%</td>
            </tr>
            <tr>
                <td>Ditolak</td>
                <td style="text-align: center;">{{ $stats->rejected }}</td>
                <td style="text-align: center;">{{ $stats->rejection_rate }}%</td>
            </tr>
            <tr>
                <td>Selesai</td>
                <td style="text-align: center;">{{ $stats->completed }}</td>
                <td style="text-align: center;">{{ $stats->completion_rate }}%</td>
            </tr>
            <tr>
                <td>Dibatalkan</td>
                <td style="text-align: center;">{{ $stats->cancelled }}</td>
                <td style="text-align: center;">{{ $stats->total > 0 ? round(($stats->cancelled / $stats->total) * 100, 1) : 0 }}%</td>
            </tr>
        </tbody>
    </table>

    @if($report_type == 'by_dinas' && count($by_dinas) > 0)
        <div class="page-break"></div>
        <div class="section-title">Laporan Per Dinas</div>
        <table>
            <thead>
                <tr>
                    <th>Dinas</th>
                    <th style="text-align: center;">Total</th>
                    <th style="text-align: center;">Diajukan</th>
                    <th style="text-align: center;">Terverifikasi</th>
                    <th style="text-align: center;">Disetujui</th>
                    <th style="text-align: center;">Ditolak</th>
                    <th style="text-align: center;">Selesai</th>
                </tr>
            </thead>
            <tbody>
                @foreach($by_dinas as $dinas)
                <tr>
                    <td>{{ $dinas->dinas_name }}</td>
                    <td style="text-align: center;">{{ $dinas->total }}</td>
                    <td style="text-align: center;">{{ $dinas->submitted }}</td>
                    <td style="text-align: center;">{{ $dinas->verified }}</td>
                    <td style="text-align: center;">{{ $dinas->approved }}</td>
                    <td style="text-align: center;">{{ $dinas->rejected }}</td>
                    <td style="text-align: center;">{{ $dinas->completed }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    @if($report_type == 'detailed' && count($submissions) > 0)
        <div class="page-break"></div>
        <div class="section-title">Data Detail Permohonan</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 15%;">Nomor</th>
                    <th style="width: 20%;">Pemohon</th>
                    <th style="width: 20%;">Jenis</th>
                    <th style="width: 15%;">Dinas</th>
                    <th style="width: 12%;">Status</th>
                    <th style="width: 13%;">Tgl Dibuat</th>
                </tr>
            </thead>
            <tbody>
                @foreach($submissions as $index => $item)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ $item->submission_number }}</td>
                    <td>{{ $item->user_name }}</td>
                    <td>{{ $item->template_name }}</td>
                    <td>{{ $item->dinas_name }}</td>
                    <td>
                        <span class="status-badge status-{{ strtolower($item->status) }}">
                            {{ $item->status }}
                        </span>
                    </td>
                    <td style="font-size: 9px;">{{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <!-- Footer -->
    <div class="footer">
        <p>Dokumen ini dibuat secara otomatis oleh sistem</p>
        <p>DPMPTSP - Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu</p>
    </div>
</body>
</html>
