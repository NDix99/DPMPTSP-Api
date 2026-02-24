<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Log Aktivitas</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 10px;
            line-height: 1.4;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 3px solid #22c55e;
        }

        .header h1 {
            font-size: 18px;
            font-weight: bold;
            color: #15803d;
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
            border-left: 4px solid #22c55e;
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
            grid-template-columns: repeat(6, 1fr);
            gap: 8px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 10px;
            text-align: center;
        }

        .stat-card .label {
            font-size: 9px;
            color: #64748b;
            margin-bottom: 4px;
            text-transform: uppercase;
            font-weight: 600;
        }

        .stat-card .value {
            font-size: 18px;
            font-weight: bold;
            color: #1e293b;
        }

        .stat-card.primary {
            background: #eff6ff;
            border-color: #22c55e;
        }

        .stat-card.primary .value {
            color: #15803d;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 9px;
        }

        table thead {
            background: #22c55e;
            color: white;
        }

        table th {
            padding: 8px 6px;
            text-align: left;
            font-weight: 600;
            border: 1px solid #16a34a;
        }

        table td {
            padding: 6px;
            border: 1px solid #e2e8f0;
        }

        table tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .type-badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 10px;
            font-size: 8px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .type-login { background: #dbeafe; color: #1e40af; }
        .type-logout { background: #f1f5f9; color: #475569; }
        .type-create { background: #d1fae5; color: #065f46; }
        .type-update { background: #fef3c7; color: #92400e; }
        .type-delete { background: #fee2e2; color: #991b1b; }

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
            color: #15803d;
            margin-bottom: 12px;
            padding-bottom: 6px;
            border-bottom: 2px solid #e2e8f0;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>Laporan Log Aktivitas</h1>
        <div class="subtitle">Sistem Informasi Perizinan DPMPTSP</div>
    </div>

    <!-- Info Section -->
    <div class="info-section">
        <div class="info-row">
            <div class="info-label">Periode:</div>
            <div class="info-value">
                @if($date_from && $date_to)
                    {{ \Carbon\Carbon::parse($date_from)->format('d F Y') }} - {{ \Carbon\Carbon::parse($date_to)->format('d F Y') }}
                @else
                    Semua Data
                @endif
            </div>
        </div>
        <div class="info-row">
            <div class="info-label">Tipe:</div>
            <div class="info-value">{{ $type && $type !== 'all' ? ucfirst($type) : 'Semua Tipe' }}</div>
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
            <div class="label">Total</div>
            <div class="value">{{ $stats['total'] }}</div>
        </div>
        <div class="stat-card">
            <div class="label">Login</div>
            <div class="value">{{ $stats['login'] }}</div>
        </div>
        <div class="stat-card">
            <div class="label">Logout</div>
            <div class="value">{{ $stats['logout'] }}</div>
        </div>
        <div class="stat-card">
            <div class="label">Create</div>
            <div class="value">{{ $stats['create'] }}</div>
        </div>
        <div class="stat-card">
            <div class="label">Update</div>
            <div class="value">{{ $stats['update'] }}</div>
        </div>
        <div class="stat-card">
            <div class="label">Delete</div>
            <div class="value">{{ $stats['delete'] }}</div>
        </div>
    </div>

    <!-- Activity Log List -->
    <div class="section-title">Daftar Aktivitas</div>
    <table>
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 13%;">Waktu</th>
                <th style="width: 15%;">Pengguna</th>
                <th style="width: 8%;">Tipe</th>
                <th style="width: 25%;">Aksi</th>
                <th style="width: 25%;">Deskripsi</th>
                <th style="width: 10%;">IP Address</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $index => $log)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td style="font-size: 8px;">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                <td>{{ $log->user ? $log->user->name : 'System' }}</td>
                <td style="text-align: center;">
                    <span class="type-badge type-{{ strtolower($log->type) }}">
                        {{ $log->type }}
                    </span>
                </td>
                <td>{{ $log->action }}</td>
                <td style="font-size: 8px;">{{ $log->description ?? '-' }}</td>
                <td style="text-align: center; font-size: 8px;">{{ $log->ip_address ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Footer -->
    <div class="footer">
        <p>Dokumen ini dibuat secara otomatis oleh sistem</p>
        <p>DPMPTSP - Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu</p>
    </div>
</body>
</html>
