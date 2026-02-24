<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Checklist Berkas Pencabutan Perijinan</title>
    <style>
        @page {
            margin: 2cm;
        }
        body {
            font-family: 'Calibri', sans-serif;
            font-size: 12pt;
            line-height: 1.5;
            color: #000000;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            font-size: 14pt;
            font-weight: bold;
            margin: 5px 0;
        }
        .info-section {
            margin: 20px 0;
            line-height: 2.0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table th, table td {
            border: 1px solid #000000;
            padding: 8px;
            text-align: left;
        }
        table th {
            text-align: center;
            font-weight: bold;
        }
        .signature {
            margin-top: 30px;
            margin-left: 50px;
        }
        .checkbox {
            width: 20px;
            height: 20px;
            border: 1px solid #000;
            display: inline-block;
            text-align: center;
            vertical-align: middle;
        }
        .checked {
            background-color: #000;
            color: #fff;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>CEK LIST</h1>
        <h1>BERKAS PENCABUTAN PERIJINAN</h1>
    </div>

    <!-- Info Section -->
    <div class="info-section">
        <p>NAMA&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $nama_pemohon ?? '' }}</p>
        <p>ALAMAT&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $alamat_pemohon ?? '' }}</p>
        <p>NO. TELP&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $nomor_telepon ?? '' }}</p>
    </div>

    <!-- Checklist Table -->
    <table>
        <thead>
            <tr>
                <th rowspan="2" style="width: 50px;">NO.</th>
                <th rowspan="2" style="width: 250px;">PERSYARATAN</th>
                <th colspan="2" style="width: 150px;">KELENGKAPAN</th>
                <th rowspan="2" style="width: 150px;">KETERANGAN</th>
            </tr>
            <tr>
                <th style="width: 75px;">ADA</th>
                <th style="width: 75px;">TIDAK</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="text-align: center;">1.</td>
                <td>Surat Permohonan Pencabutan Bermaterai Rp. 10.000</td>
                <td style="text-align: center;">
                    @if(isset($persyaratan_1) && $persyaratan_1 === 'ada')
                    <span class="checkbox checked">✓</span>
                    @else
                    <span class="checkbox"></span>
                    @endif
                </td>
                <td style="text-align: center;">
                    @if(isset($persyaratan_1) && $persyaratan_1 === 'tidak')
                    <span class="checkbox checked">✓</span>
                    @else
                    <span class="checkbox"></span>
                    @endif
                </td>
                <td>{{ $keterangan_1 ?? '' }}</td>
            </tr>
            <tr>
                <td style="text-align: center;">2.</td>
                <td>Surat Pengunduran dari Fasyankes Bermaterai Rp. 10.000</td>
                <td style="text-align: center;">
                    @if(isset($persyaratan_2) && $persyaratan_2 === 'ada')
                    <span class="checkbox checked">✓</span>
                    @else
                    <span class="checkbox"></span>
                    @endif
                </td>
                <td style="text-align: center;">
                    @if(isset($persyaratan_2) && $persyaratan_2 === 'tidak')
                    <span class="checkbox checked">✓</span>
                    @else
                    <span class="checkbox"></span>
                    @endif
                </td>
                <td>{{ $keterangan_2 ?? '' }}</td>
            </tr>
            <tr>
                <td style="text-align: center;">3.</td>
                <td>Melampirkan Izin Asli</td>
                <td style="text-align: center;">
                    @if(isset($persyaratan_3) && $persyaratan_3 === 'ada')
                    <span class="checkbox checked">✓</span>
                    @else
                    <span class="checkbox"></span>
                    @endif
                </td>
                <td style="text-align: center;">
                    @if(isset($persyaratan_3) && $persyaratan_3 === 'tidak')
                    <span class="checkbox checked">✓</span>
                    @else
                    <span class="checkbox"></span>
                    @endif
                </td>
                <td>{{ $keterangan_3 ?? '' }}</td>
            </tr>
            <tr>
                <td style="text-align: center;">4.</td>
                <td>Rekomendasi dari Dinkes</td>
                <td style="text-align: center;">
                    @if(isset($persyaratan_4) && $persyaratan_4 === 'ada')
                    <span class="checkbox checked">✓</span>
                    @else
                    <span class="checkbox"></span>
                    @endif
                </td>
                <td style="text-align: center;">
                    @if(isset($persyaratan_4) && $persyaratan_4 === 'tidak')
                    <span class="checkbox checked">✓</span>
                    @else
                    <span class="checkbox"></span>
                    @endif
                </td>
                <td>{{ $keterangan_4 ?? '' }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Signature -->
    <div class="signature">
        <p>Madiun, {{ $tanggal_pengajuan ?? date('d F Y') }}</p>
        <p>Pemohon</p>
        <br><br><br>
        <p>{{ $nama_pemohon ?? '..............................' }}</p>
    </div>
</body>
</html>
