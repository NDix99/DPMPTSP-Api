<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pertumbuhan Pengguna</title>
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
            border-bottom: 3px solid #9333ea;
        }

        .header h1 {
            font-size: 18px;
            font-weight: bold;
            color: #7e22ce;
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
            border-left: 4px solid #9333ea;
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 11px;
        }

        table thead {
            background: #9333ea;
            color: white;
        }

        table th {
            padding: 10px 8px;
            text-align: left;
            font-weight: 600;
            border: 1px solid #7e22ce;
        }

        table td {
            padding: 8px;
            border: 1px solid #e2e8f0;
        }

        table tbody tr:nth-child(even) {
            background: #f8fafc;
        }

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
            color: #7e22ce;
            margin-bottom: 12px;
            padding-bottom: 6px;
            border-bottom: 2px solid #e2e8f0;
        }

        .summary-box {
            background: #faf5ff;
            border: 2px solid #9333ea;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .summary-box h3 {
            color: #7e22ce;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }

        .summary-item {
            text-align: center;
            padding: 10px;
            background: white;
            border-radius: 6px;
            border: 1px solid #e9d5ff;
        }

        .summary-item .label {
            font-size: 10px;
            color: #64748b;
            margin-bottom: 4px;
            text-transform: uppercase;
            font-weight: 600;
        }

        .summary-item .value {
            font-size: 20px;
            font-weight: bold;
            color: #7e22ce;
        }

        .growth-indicator {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 10px;
            font-size: 9px;
            font-weight: 600;
        }

        .growth-positive {
            background: #d1fae5;
            color: #065f46;
        }

        .growth-negative {
            background: #fee2e2;
            color: #991b1b;
        }

        .growth-neutral {
            background: #f1f5f9;
            color: #475569;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>Laporan Pertumbuhan Pengguna</h1>
        <div class="subtitle">Sistem Informasi Perizinan DPMPTSP</div>
    </div>

    <!-- Info Section -->
    <div class="info-section">
        <div class="info-row">
            <div class="info-label">Periode:</div>
            <div class="info-value">{{ $months }} Bulan Terakhir</div>
        </div>
        <div class="info-row">
            <div class="info-label">Tanggal Cetak:</div>
            <div class="info-value">{{ $generated_at }}</div>
        </div>
    </div>

    <!-- Summary -->
    <div class="summary-box">
        <h3>Ringkasan Pertumbuhan</h3>
        <div class="summary-grid">
            <div class="summary-item">
                <div class="label">Total Pengguna</div>
                <div class="value">{{ end($growth_data)['total'] }}</div>
            </div>
            <div class="summary-item">
                <div class="label">Pengguna Baru (Bulan Ini)</div>
                <div class="value">{{ end($growth_data)['new'] }}</div>
            </div>
            <div class="summary-item">
                <div class="label">Rata-rata Pertumbuhan</div>
                <div class="value">
                    {{ count($growth_data) > 0 ? round(array_sum(array_column($growth_data, 'new')) / count($growth_data)) : 0 }}
                </div>
            </div>
        </div>
    </div>

    <!-- Growth Data Table -->
    <div class="section-title">Data Pertumbuhan Per Bulan</div>
    <table>
        <thead>
            <tr>
                <th style="width: 10%;">No</th>
                <th style="width: 30%;">Bulan</th>
                <th style="width: 20%; text-align: center;">Total Pengguna</th>
                <th style="width: 20%; text-align: center;">Pengguna Baru</th>
                <th style="width: 20%; text-align: center;">Pertumbuhan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($growth_data as $index => $data)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td>{{ $data['month'] }}</td>
                <td style="text-align: center; font-weight: bold;">{{ $data['total'] }}</td>
                <td style="text-align: center; font-weight: bold; color: #7e22ce;">{{ $data['new'] }}</td>
                <td style="text-align: center;">
                    @if($index > 0)
                        @php
                            $prevNew = $growth_data[$index - 1]['new'];
                            $currentNew = $data['new'];
                            $growth = $prevNew > 0 ? (($currentNew - $prevNew) / $prevNew) * 100 : 0;
                        @endphp
                        @if($growth > 0)
                            <span class="growth-indicator growth-positive">+{{ number_format($growth, 1) }}%</span>
                        @elseif($growth < 0)
                            <span class="growth-indicator growth-negative">{{ number_format($growth, 1) }}%</span>
                        @else
                            <span class="growth-indicator growth-neutral">0%</span>
                        @endif
                    @else
                        <span class="growth-indicator growth-neutral">-</span>
                    @endif
                </td>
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
