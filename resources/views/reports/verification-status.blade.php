<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Status Verifikasi</title>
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
            border-bottom: 3px solid #f59e0b;
        }

        .header h1 {
            font-size: 18px;
            font-weight: bold;
            color: #d97706;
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
            border-left: 4px solid #f59e0b;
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

        .stat-card.primary {
            background: #fffbeb;
            border-color: #f59e0b;
        }

        .stat-card.primary .value {
            color: #d97706;
        }

        .stat-card.success {
            background: #f0fdf4;
            border-color: #22c55e;
        }

        .stat-card.success .value {
            color: #15803d;
        }

        .stat-card.warning {
            background: #fef2f2;
            border-color: #ef4444;
        }

        .stat-card.warning .value {
            color: #b91c1c;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 10px;
        }

        table thead {
            background: #f59e0b;
            color: white;
        }

        table th {
            padding: 10px 8px;
            text-align: left;
            font-weight: 600;
            border: 1px solid #d97706;
        }

        table td {
            padding: 8px;
            border: 1px solid #e2e8f0;
        }

        table tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-verified { background: #d1fae5; color: #065f46; }
        .status-unverified { background: #fee2e2; color: #991b1b; }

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
            color: #d97706;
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
        <h1>Laporan Status Verifikasi Pengguna</h1>
        <div class="subtitle">Sistem Informasi Perizinan DPMPTSP</div>
    </div>

    <!-- Info Section -->
    <div class="info-section">
        <div class="info-row">
            <div class="info-label">Tanggal Cetak:</div>
            <div class="info-value">{{ $generated_at }}</div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="section-title">Ringkasan Statistik</div>
    <div class="stats-grid">
        <div class="stat-card primary">
            <div class="label">Total Pengguna</div>
            <div class="value">{{ $stats['total'] }}</div>
        </div>
        <div class="stat-card success">
            <div class="label">Terverifikasi</div>
            <div class="value">{{ $stats['verified'] }}</div>
        </div>
        <div class="stat-card warning">
            <div class="label">Belum Verifikasi</div>
            <div class="value">{{ $stats['unverified'] }}</div>
        </div>
        <div class="stat-card">
            <div class="label">Tingkat Verifikasi</div>
            <div class="value">{{ number_format($stats['verification_rate'], 1) }}%</div>
        </div>
    </div>

    <!-- Verified Users -->
    <div class="section-title">Pengguna Terverifikasi ({{ $stats['verified'] }})</div>
    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 20%;">Nama</th>
                <th style="width: 25%;">Email</th>
                <th style="width: 12%;">Role</th>
                <th style="width: 18%;">Dinas</th>
                <th style="width: 10%;">Status</th>
                <th style="width: 10%;">Verifikasi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($verified as $index => $user)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td>{{ $user->name }}</td>
                <td style="font-size: 9px;">{{ $user->email }}</td>
                <td style="text-align: center;">{{ $user->role }}</td>
                <td>{{ $user->dinas ? $user->dinas->name : '-' }}</td>
                <td style="text-align: center;">
                    <span class="status-badge status-verified">Verified</span>
                </td>
                <td style="text-align: center; font-size: 9px;">
                    {{ $user->email_verified_at ? $user->email_verified_at->format('d/m/Y') : '-' }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if(count($unverified) > 0)
    <div class="page-break"></div>

    <!-- Unverified Users -->
    <div class="section-title">Pengguna Belum Terverifikasi ({{ $stats['unverified'] }})</div>
    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 20%;">Nama</th>
                <th style="width: 25%;">Email</th>
                <th style="width: 12%;">Role</th>
                <th style="width: 18%;">Dinas</th>
                <th style="width: 10%;">Status</th>
                <th style="width: 10%;">Terdaftar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($unverified as $index => $user)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td>{{ $user->name }}</td>
                <td style="font-size: 9px;">{{ $user->email }}</td>
                <td style="text-align: center;">{{ $user->role }}</td>
                <td>{{ $user->dinas ? $user->dinas->name : '-' }}</td>
                <td style="text-align: center;">
                    <span class="status-badge status-unverified">Unverified</span>
                </td>
                <td style="text-align: center; font-size: 9px;">{{ $user->created_at->format('d/m/Y') }}</td>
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
