<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Surat Pencabutan Izin Praktek SIP SIPA - {{ $nomor_surat ?? '' }}</title>
    <style>
        @page {
            size: A4;
            margin: 40pt 50pt 40pt 50pt;
        }
        body {
            font-family: Cambria, serif;
            font-size: 11.5pt;
            line-height: 1.35;
            margin: 0;
            padding: 0;
            position: relative;
        }
        
        /* Watermark background */
        .watermark {
            position: fixed;
            top: 50%;
            left: 47%;
            transform: translate(-50%, -50%);
            opacity: 1.0;
            z-index: -1;
            width: 880px;
            height: auto;
        }
        
        .header {
            display: table;
            width: 100%;
            margin-bottom: 12pt;
        }
        .header-logo {
            display: table-cell;
            vertical-align: middle;
            width: 100px;
            padding-right: 15pt;
        }
        .logo {
            width: 175px;
            height: auto;
        }
        .header-text {
            display: table-cell;
            vertical-align: middle;
            text-align: center;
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
        
        .title-section {
            text-align: center;
            margin: 20pt 0 10pt 0;
        }
        .title-section .title {
            font-weight: 700;
            font-size: 11.5pt;
            margin-bottom: 5pt;
        }
        .title-section .nomor {
            font-weight: 400;
            font-size: 11.5pt;
        }
        
        .intro-text {
            text-align: justify;
            margin: 15pt 0;
            line-height: 1.5;
            font-family: Cambria, serif;
        }
        
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin: 15pt 0;
            font-size: 11.5pt;
        }
        table.data td {
            padding: 3pt 0;
            vertical-align: top;
            line-height: 1.35;
        }
        .label { width: 180pt; }
        .colon { width: 20pt; text-align: left; }
        .value { }
        
        .closing-text {
            text-align: justify;
            margin: 15pt 0;
            line-height: 1.35;
        }
        
        .tte-section {
            text-align: center;
            margin-top: 0;
            margin-left: 0;
            page-break-inside: avoid;
            font-size: 11.5pt;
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
        }
        
        .footer-tte {
            position: fixed;
            bottom: 20pt;
            left: 0;
            right: 0;
            text-align: center;
        }
        .footer-tte img {
            width: 100%;
            height: auto;
        }
    </style>
</head>
<body>
    <!-- Watermark Background -->
    @if(file_exists(public_path('images/dinkes/image3.png')))
    <img src="{{ public_path('images/dinkes/image3.png') }}" class="watermark" alt="">
    @endif
    
    <!-- Header -->
    <div class="header">
        <div class="header-logo">
            @if(file_exists(public_path('images/dinkes/image1.png')))
            <img src="{{ public_path('images/dinkes/image1.png') }}" class="logo" alt="Logo">
            @endif
        </div>
        <div class="header-text">
            <div class="header-title">PEMERINTAH KABUPATEN MADIUN</div>
            <div class="header-title" style="font-weight: 700; font-size: 14pt;">DINAS PENANAMAN MODAL DAN</div>
            <div class="header-title" style="font-weight: 700; font-size: 14pt;">PELAYANAN TERPADU SATU PINTU</div>
            <div class="header-title">Jl. Alun – Alun Utara No. 4 Telp./ Fax. (0351) 4773980</div>
            <div class="header-title">Website : www.dpmptspmadiunkab.go.id Email : dpmptsp@madiunkab.go.id</div>
            <div class="header-title large" style="text-decoration: underline; font-weight: 700;">MADIUN 63121</div>
        </div>
    </div>
    
    <!-- Title -->
    <div class="title-section">
        <div class="title">SURAT PENCABUTAN IZIN PRAKTEK SIP SIPA</div>
        <div class="nomor">Nomor : {{ $nomor_surat ?? '441.7/        /402.106/' . date('Y') }}</div>
    </div>
    
    <!-- Opening Paragraph -->
    <div class="intro-text">
        Berdasarkan Rekomendasi Pencabutan Surat Izin Praktek SIP SIPA dari Dinas Kesehatan Kabupaten Madiun 
        Nomor : {{ $nomor_rekomendasi_dinkes ?? '441.7/9656/402.102/' . date('Y') }} 
        Tanggal {{ $tanggal_rekomendasi_dinkes ?? date('d F Y') }} yang bertanda tangan dibawah ini, 
        Kepala Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu Kabupaten Madiun menyetujui 
        Surat Pencabutan Izin Praktek tersebut:
    </div>
    
    <!-- Data Table -->
    <table class="data">
        <tr>
            <td class="label">Nama</td>
            <td class="colon">:</td>
            <td class="value">{{ $nama_pemohon ?? '' }}</td>
        </tr>
        <tr>
            <td class="label">Alamat</td>
            <td class="colon">:</td>
            <td class="value">{{ $alamat_pemohon ?? '' }}</td>
        </tr>
        <tr>
            <td class="label">Nomor SIPA</td>
            <td class="colon">:</td>
            <td class="value">{{ $nomor_sipa ?? '' }}</td>
        </tr>
        <tr>
            <td class="label">Tempat Praktek</td>
            <td class="colon">:</td>
            <td class="value">{{ $tempat_praktek ?? '' }}</td>
        </tr>
        <tr>
            <td class="label">Alamat Tempat Praktek</td>
            <td class="colon">:</td>
            <td class="value">{{ $alamat_tempat_praktek ?? '' }}</td>
        </tr>
    </table>
    
    <!-- Closing Paragraph -->
    <div class="closing-text">
        Demikian untuk menjadi perhatian dan menjadi periksa.
    </div>
    
    <!-- Signature Section -->
    <table style="width: 100%; margin-top: 30pt; margin-left:15px; border-collapse: collapse;">
        <tr>
            <td style="width: 50%;"></td>
            <td style="width: 50%; vertical-align: top;">
                <div style="margin-bottom: 5pt;">Dikeluarkan di : Madiun</div>
                <div style="margin-bottom: 10pt;">Pada Tanggal : 
                @php
                    $months = [
                        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                    ];
                    $date = isset($tanggal_terbit) ? strtotime($tanggal_terbit) : time();
                    echo date('d', $date) . ' ' . $months[(int)date('n', $date)] . ' ' . date('Y', $date);
                @endphp
                </div>
                
                <div class="tte-section">
                    <div>KEPALA DINAS PENANAMAN MODAL DAN</div>
                    <div>PELAYANAN TERPADU SATU PINTU</div>
                    <div>KABUPATEN MADIUN</div>
                    
                    <div style="height: 200px;"></div>
                </div>
            </td>
        </tr>
    </table>
    
    <!-- Footer TTE -->
    <div class="footer-tte">
        @if(file_exists(public_path('images/dinkes/image2.png')))
        <img src="{{ public_path('images/dinkes/image2.png') }}" alt="Footer TTE">
        @endif
    </div>
</body>
</html>
