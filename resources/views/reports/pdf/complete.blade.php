<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Lengkap Dashboard</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10pt;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #4472C4;
            padding-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            color: #4472C4;
            font-size: 20pt;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .section {
            margin-bottom: 25px;
            page-break-inside: avoid;
        }
        .section-title {
            background-color: #4472C4;
            color: white;
            padding: 8px 12px;
            font-size: 12pt;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .stats-grid {
            display: table;
            width: 100%;
            margin-bottom: 15px;
        }
        .stats-row {
            display: table-row;
        }
        .stats-cell {
            display: table-cell;
            padding: 8px;
            border: 1px solid #ddd;
            width: 50%;
        }
        .stats-label {
            font-weight: bold;
            color: #333;
        }
        .stats-value {
            color: #4472C4;
            font-size: 14pt;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background-color: #4472C4;
            color: white;
            padding: 8px;
            text-align: left;
            font-weight: bold;
        }
        td {
            padding: 6px 8px;
            border: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .chart-bar {
            background-color: #4472C4;
            height: 20px;
            margin: 5px 0;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 8pt;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN LENGKAP DASHBOARD</h1>
        <p><strong>DPMPTSP Kabupaten Madiun</strong></p>
        <p>Periode: {{ $period_label }}</p>
        <p>Digenerate pada: {{ $generated_at }}</p>
    </div>

    <!-- Statistik Permohonan -->
    <div class="section">
        <div class="section-title">STATISTIK PERMOHONAN</div>
        <div class="stats-grid">
            <div class="stats-row">
                <div class="stats-cell">
                    <div class="stats-label">Total Permohonan</div>
                    <div class="stats-value">{{ $submissions['total'] }}</div>
                </div>
                <div class="stats-cell">
                    <div class="stats-label">Tingkat Persetujuan</div>
                    <div class="stats-value">{{ $submissions['approval_rate'] }}%</div>
                </div>
            </div>
            <div class="stats-row">
                <div class="stats-cell">
                    <div class="stats-label">Disetujui</div>
                    <div class="stats-value" style="color: #28a745;">{{ $submissions['approved'] }}</div>
                </div>
                <div class="stats-cell">
                    <div class="stats-label">Ditolak</div>
                    <div class="stats-value" style="color: #dc3545;">{{ $submissions['rejected'] }}</div>
                </div>
            </div>
            <div class="stats-row">
                <div class="stats-cell">
                    <div class="stats-label">Pending</div>
                    <div class="stats-value" style="color: #ffc107;">{{ $submissions['pending'] }}</div>
                </div>
                <div class="stats-cell">
                    <div class="stats-label">Tingkat Penolakan</div>
                    <div class="stats-value">{{ $submissions['rejection_rate'] }}%</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kinerja Pemrosesan -->
    <div class="section">
        <div class="section-title">KINERJA PEMROSESAN</div>
        <div class="stats-grid">
            <div class="stats-row">
                <div class="stats-cell">
                    <div class="stats-label">Waktu Verifikasi Rata-rata</div>
                    <div class="stats-value">{{ $performance['avg_verification_time'] }} hari</div>
                </div>
                <div class="stats-cell">
                    <div class="stats-label">Waktu Persetujuan Rata-rata</div>
                    <div class="stats-value">{{ $performance['avg_approval_time'] }} hari</div>
                </div>
            </div>
            <div class="stats-row">
                <div class="stats-cell">
                    <div class="stats-label">Waktu Total Rata-rata</div>
                    <div class="stats-value">{{ $performance['avg_total_time'] }} hari</div>
                </div>
                <div class="stats-cell">
                    <div class="stats-label">Proses Tercepat</div>
                    <div class="stats-value" style="color: #28a745;">{{ $performance['fastest_process'] }} hari</div>
                </div>
            </div>
            <div class="stats-row">
                <div class="stats-cell" colspan="2">
                    <div class="stats-label">Proses Terlama</div>
                    <div class="stats-value" style="color: #dc3545;">{{ $performance['slowest_process'] }} hari</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Pengguna -->
    <div class="section">
        <div class="section-title">STATISTIK PENGGUNA</div>
        <div class="stats-grid">
            <div class="stats-row">
                <div class="stats-cell">
                    <div class="stats-label">Total Pengguna</div>
                    <div class="stats-value">{{ $users['total_users'] }}</div>
                </div>
                <div class="stats-cell">
                    <div class="stats-label">Pengguna Terverifikasi</div>
                    <div class="stats-value">{{ $users['verified_users'] }}</div>
                </div>
            </div>
            <div class="stats-row">
                <div class="stats-cell">
                    <div class="stats-label">Pengguna Baru Bulan Ini</div>
                    <div class="stats-value">{{ $users['new_users_this_month'] }}</div>
                </div>
                <div class="stats-cell">
                    <div class="stats-label">Pengguna Aktif</div>
                    <div class="stats-value">{{ $users['active_users'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Permohonan per Dinas -->
    @if(count($by_dinas) > 0)
    <div class="section">
        <div class="section-title">PERMOHONAN PER DINAS</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 40%;">Dinas</th>
                    <th style="width: 15%;">Total</th>
                    <th style="width: 15%;">Disetujui</th>
                    <th style="width: 15%;">Ditolak</th>
                    <th style="width: 10%;">Pending</th>
                </tr>
            </thead>
            <tbody>
                @foreach($by_dinas as $index => $dinas)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ $dinas->dinas_name }}</td>
                    <td style="text-align: center;">{{ $dinas->total }}</td>
                    <td style="text-align: center;">{{ $dinas->approved }}</td>
                    <td style="text-align: center;">{{ $dinas->rejected }}</td>
                    <td style="text-align: center;">{{ $dinas->pending }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Permohonan per Template -->
    @if(count($by_template) > 0)
    <div class="section">
        <div class="section-title">PERMOHONAN PER JENIS PERIZINAN</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 50%;">Jenis Perizinan</th>
                    <th style="width: 15%;">Total</th>
                    <th style="width: 15%;">Disetujui</th>
                    <th style="width: 15%;">Waktu Rata-rata</th>
                </tr>
            </thead>
            <tbody>
                @foreach($by_template as $index => $template)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ $template->template_name }}</td>
                    <td style="text-align: center;">{{ $template->total }}</td>
                    <td style="text-align: center;">{{ $template->approved }}</td>
                    <td style="text-align: center;">{{ $template->avg_time }} hari</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Tren Bulanan -->
    @if(count($monthly_trend) > 0)
    <div class="section">
        <div class="section-title">TREN BULANAN</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 30%;">Bulan</th>
                    <th style="width: 20%;">Total</th>
                    <th style="width: 20%;">Disetujui</th>
                    <th style="width: 20%;">Ditolak</th>
                    <th style="width: 10%;">Rate</th>
                </tr>
            </thead>
            <tbody>
                @foreach($monthly_trend as $month)
                <tr>
                    <td>{{ $month['month'] }}</td>
                    <td style="text-align: center;">{{ $month['total'] }}</td>
                    <td style="text-align: center;">{{ $month['approved'] }}</td>
                    <td style="text-align: center;">{{ $month['rejected'] }}</td>
                    <td style="text-align: center;">
                        {{ $month['total'] > 0 ? round(($month['approved'] / $month['total']) * 100, 1) : 0 }}%
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <div class="footer">
        <p>Dokumen ini digenerate secara otomatis oleh Sistem DPMPTSP Kabupaten Madiun</p>
        <p>© {{ date('Y') }} DPMPTSP Kabupaten Madiun. All rights reserved.</p>
    </div>
</body>
</html>
