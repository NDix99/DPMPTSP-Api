<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Izin Mendirikan Bangunan - {{ $submission->submission_number }}</title>
    <style>
        @page {
            size: A4;
            margin: 72pt 72pt 72pt 72pt;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 12pt;
            line-height: 1.35;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 12pt;
        }
        .logo {
            width: 92.33px;
            height: 105.83px;
            margin-bottom: 6pt;
        }
        .header-title {
            font-size: 12pt;
            font-weight: 400;
            line-height: 1.15;
            margin: 2pt 0;
        }
        .header-title.large {
            font-size: 12pt;
            font-weight: 400;
            padding-top: 12pt;
            padding-bottom: 14pt;
        }
        .nomor-surat {
            text-align: center;
            font-size: 12pt;
            font-weight: 400;
            margin: 12pt 0;
        }
        .content {
            text-align: justify;
            margin: 20pt 0;
        }
        .content p {
            margin: 10pt 0;
            line-height: 1.35;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin: 12pt 0;
            font-size: 12pt;
        }
        table.data td {
            padding: 3pt 0;
            vertical-align: top;
            line-height: 1.35;
        }
        table.data td:first-child {
            width: 200pt;
        }
        table.data td:nth-child(2) {
            width: 14.2pt;
            text-align: center;
        }
        .date-text {
            margin-top: 20pt;
            margin-bottom: 0;
        }
        .tte-section {
            text-align: center;
            margin-top: 0;
            margin-left: 212.7pt;
            page-break-inside: avoid;
        }
        .tte-section div {
            line-height: 1.15;
            margin: 0;
            padding: 6pt 0 0 0;
        }
        .tte-section .title-line {
            padding-top: 0;
        }
        .tte-section .name {
            font-weight: 700;
            text-decoration: underline;
            padding-top: 0;
        }
        .tte-img {
            margin: 0;
            padding: 6pt 0 0 0;
        }
        .bold {
            font-weight: 700;
        }
    </style>
</head>
<body>
    <div class="header">
        @if(file_exists(public_path('images/permits/logo.png')))
        <img src="{{ public_path('images/permits/logo.png') }}" class="logo" alt="Logo">
        @endif
        <div class="header-title large">PEMERINTAH DAERAH KABUPATEN MADIUN</div>
        <div class="header-title">{{ strtoupper($dinas->name) }}</div>
        <div class="header-title">IZIN MENDIRIKAN BANGUNAN (IMB)</div>
    </div>

    <div class="nomor-surat">
        <div>NOMOR: {{ $submission->submission_number }}</div>
    </div>

    <div class="content">
        <p>Yang bertanda tangan di bawah ini, Kepala {{ $dinas->name }}, dengan ini menerangkan bahwa:</p>
        
        <table class="data">
            <tr>
                <td>Nama</td>
                <td>:</td>
                <td class="bold">{{ $form_data['nama_pemohon'] ?? $form_data['applicant_name'] ?? '-' }}</td>
            </tr>
            <tr>
                <td>NIK</td>
                <td>:</td>
                <td>{{ $form_data['nomor_ktp'] ?? $form_data['id_number'] ?? '-' }}</td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td>{{ $form_data['alamat_pemohon'] ?? $form_data['address'] ?? '-' }}</td>
            </tr>
        </table>

        <p>Telah mengajukan permohonan Izin Mendirikan Bangunan dengan data sebagai berikut:</p>

        <table class="data">
            <tr>
                <td>Jenis Bangunan</td>
                <td>:</td>
                <td>{{ $form_data['jenis_bangunan'] ?? '-' }}</td>
            </tr>
            <tr>
                <td>Lokasi Bangunan</td>
                <td>:</td>
                <td>{{ $form_data['alamat_bangunan'] ?? $form_data['building_location'] ?? '-' }}</td>
            </tr>
            <tr>
                <td>Luas Tanah</td>
                <td>:</td>
                <td>{{ $form_data['luas_tanah'] ?? $form_data['land_area'] ?? '-' }} m²</td>
            </tr>
            <tr>
                <td>Luas Bangunan</td>
                <td>:</td>
                <td>{{ $form_data['luas_bangunan'] ?? $form_data['building_area'] ?? '-' }} m²</td>
            </tr>
        </table>

        <p>Setelah dilakukan pemeriksaan dan verifikasi dokumen, dengan ini <span class="bold">DIBERIKAN IZIN</span> untuk mendirikan bangunan sesuai dengan peraturan yang berlaku.</p>

        @if($submission->expired_at)
        <p>Izin ini berlaku sejak tanggal diterbitkan sampai dengan <span class="bold">{{ $submission->expired_at->format('d F Y') }}</span>.</p>
        @endif

        @if($submission->approval_notes)
        <p><span class="bold">Catatan:</span> {{ $submission->approval_notes }}</p>
        @endif

        <p>Demikian surat izin ini dibuat untuk dapat dipergunakan sebagaimana mestinya.</p>
    </div>

    <p class="date-text">Diterbitkan tanggal: {{ $submission->completed_at ? $submission->completed_at->format('d F Y') : now()->format('d F Y') }}</p>

    <div class="tte-section">
        <div class="title-line">a.n. BUPATI MADIUN</div>
        <div>KEPALA DINAS PENANAMAN MODAL DAN PELAYANAN TERPADU SATU PINTU</div>
        
        @if(file_exists(public_path('images/permits/tte.png')))
        <div class="tte-img">
            <img src="{{ public_path('images/permits/tte.png') }}" style="width: 150px; height: 150px; object-fit: contain;" alt="TTE">
        </div>
        @else
        <div style="height: 150px; padding: 6pt 0 0 0;"></div>
        @endif
        
        <div class="name">ANANG SULISTIJONO, S.Sos., M.Si.</div>
        <div>Pembina Utama Muda</div>
        <div>NIP. 19700326 199101 1 001</div>
    </div>
</body>
</html>
