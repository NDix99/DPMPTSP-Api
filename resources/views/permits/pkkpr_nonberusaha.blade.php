<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>PKKPR Non-Berusaha - {{ $data['nomor_surat'] ?? '' }}</title>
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
            padding-top: 24pt;
            padding-bottom: 12pt;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
            font-size: 12pt;
        }
        table.data td {
            padding: 0;
            vertical-align: top;
            line-height: 1.35;
        }
        .num { width: 27.5pt; }
        .label { width: 213.5pt; }
        .colon { width: 14.2pt; text-align: center; }
        .value { }
        .indent { padding-left: 13.4pt; }
        .section-title {
            font-weight: 400;
            margin-top: 10pt;
            margin-bottom: 2pt;
            text-align: justify;
        }
        .intro-text {
            text-indent: 28.4pt;
            text-align: justify;
            margin-top: 10pt;
            margin-bottom: 2pt;
            line-height: 1.33;
        }
        .approval-text {
            margin-top: 10pt;
            margin-bottom: 2pt;
            text-align: justify;
        }
        ol { 
            margin: 5pt 0 10pt 19.6pt; 
            padding-left: -3.8pt;
            font-size: 12pt;
            line-height: 1.33;
        }
        ol li { 
            margin: 0;
            padding-left: 0;
        }
        .date-text {
            margin-top: 10pt;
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
    </style>
</head>
<body>
    <div class="header">
        @if(file_exists(public_path('images/permits/logo.png')))
        <img src="{{ public_path('images/permits/logo.png') }}" class="logo" alt="Logo">
        @endif
        <div class="header-title large">PEMERINTAH DAERAH KABUPATEN MADIUN</div>
        <div class="header-title">PERSETUJUAN KESESUAIAN KEGIATAN PEMANFAATAN RUANG</div>
        <div class="header-title">UNTUK KEGIATAN NONBERUSAHA</div>
        <div class="header-title">NOMOR: {{ $data['nomor_surat'] ?? '-' }}</div>
    </div>

    <p class="intro-text">
        Berdasarkan Undang-Undang Nomor 6 Tahun 2023 tentang Penetapan Peraturan Pemerintah Pengganti Undang-Undang Nomor 2 Tahun 2022 tentang Cipta Kerja menjadi Undang-Undang, atas permohonan pelaku usaha, Bupati Madiun menerbitkan Persetujuan Kesesuaian Kegiatan Pemanfaatan Ruang untuk Kegiatan Nonberusaha kepada:
    </p>

    <table class="data">
        <tr>
            <td class="num">1.</td>
            <td class="label">Nama Pemohon</td>
            <td class="colon">:</td>
            <td class="value">{{ $data['nama_pemohon'] ?? '-' }}</td>
        </tr>
        <tr>
            <td class="num">2.</td>
            <td class="label">NPWP</td>
            <td class="colon">:</td>
            <td class="value">{{ $data['nomor_npwp'] ?? '-' }}</td>
        </tr>
        <tr>
            <td class="num">3.</td>
            <td class="label">Alamat</td>
            <td class="colon">:</td>
            <td class="value">{{ $data['alamat_pemohon_lengkap'] ?? $data['alamat_pemohon'] ?? '-' }}</td>
        </tr>
        <tr>
            <td class="num">4.</td>
            <td class="label">No. Telepon</td>
            <td class="colon">:</td>
            <td class="value">{{ $data['nomor_telepon'] ?? '-' }}</td>
        </tr>
        <tr>
            <td class="num">5.</td>
            <td class="label">E-mail</td>
            <td class="colon">:</td>
            <td class="value">{{ $data['email'] ?? '-' }}</td>
        </tr>
        <tr>
            <td class="num">6.</td>
            <td class="label">Jenis Kegiatan</td>
            <td class="colon">:</td>
            <td class="value">{{ $data['jenis_kegiatan'] ?? $data['jenis_bangunan'] ?? '-' }}</td>
        </tr>
        <tr>
            <td class="num">7.</td>
            <td class="label">Lokasi Kegiatan</td>
            <td class="colon">:</td>
            <td class="value"></td>
        </tr>
        <tr>
            <td class="num"></td>
            <td class="label indent">a. Alamat</td>
            <td class="colon">:</td>
            <td class="value">{{ $data['alamat_detail'] ?? $data['alamat'] ?? '-' }}</td>
        </tr>
        <tr>
            <td class="num"></td>
            <td class="label indent">b. Desa/Kelurahan</td>
            <td class="colon">:</td>
            <td class="value">{{ $data['alamat_kelurahan'] ?? $data['kelurahan'] ?? '-' }}</td>
        </tr>
        <tr>
            <td class="num"></td>
            <td class="label indent">c. Kecamatan</td>
            <td class="colon">:</td>
            <td class="value">{{ $data['alamat_kecamatan'] ?? $data['kecamatan'] ?? '-' }}</td>
        </tr>
        <tr>
            <td class="num"></td>
            <td class="label indent">d. Kabupaten</td>
            <td class="colon">:</td>
            <td class="value">{{ $data['alamat_kabupaten'] ?? $data['kabupaten'] ?? 'Madiun' }}</td>
        </tr>
        <tr>
            <td class="num"></td>
            <td class="label indent">e. Provinsi</td>
            <td class="colon">:</td>
            <td class="value">{{ $data['alamat_provinsi'] ?? $data['provinsi'] ?? 'Jawa Timur' }}</td>
        </tr>
        <tr>
            <td class="num"></td>
            <td class="label indent">f. Koordinat geografis yang dimohon</td>
            <td class="colon">:</td>
            <td class="value">{{ $data['koordinat_geografis'] ?? '-' }}</td>
        </tr>
        <tr>
            <td class="num">8.</td>
            <td class="label">Luas tanah yang dimohon</td>
            <td class="colon">:</td>
            <td class="value">± {{ $data['luas_tanah'] ?? '-' }} m²</td>
        </tr>
        <tr>
            <td class="num">9.</td>
            <td class="label">Rencana teknis bangunan dan/atau rencana induk kawasan</td>
            <td class="colon">:</td>
            <td class="value">{{ $data['rencana_teknis'] ?? '-' }} (terlampir)</td>
        </tr>
    </table>

    <p class="approval-text">
        dinyatakan <strong>disetujui seluruhnya</strong> dengan ketentuan:
    </p>

    <table class="data">
        <tr>
            <td class="num">1.</td>
            <td class="label">Koordinat geografis yang disetujui</td>
            <td class="colon">:</td>
            <td class="value">Terlampir</td>
        </tr>
        <tr>
            <td class="num">2.</td>
            <td class="label">Luas tanah yang disetujui</td>
            <td class="colon">:</td>
            <td class="value">± {{ $data['luas_tanah_disetujui'] ?? $data['luas_tanah'] ?? '-' }} m²</td>
        </tr>
        <tr>
            <td class="num">3.</td>
            <td class="label">Jenis peruntukan pemanfaatan ruang</td>
            <td class="colon">:</td>
            <td class="value">{{ $data['jenis_peruntukan'] ?? 'Perumahan' }}</td>
        </tr>
        <tr>
            <td class="num">4.</td>
            <td class="label">Jenis Kegiatan</td>
            <td class="colon">:</td>
            <td class="value">{{ $data['jenis_kegiatan'] ?? $data['jenis_bangunan'] ?? '-' }}</td>
        </tr>
        <tr>
            <td class="num">5.</td>
            <td class="label">Koefisien dasar bangunan maksimum</td>
            <td class="colon">:</td>
            <td class="value">{{ $data['koefisien_dasar_bangunan'] ?? '60' }}%</td>
        </tr>
        <tr>
            <td class="num">6.</td>
            <td class="label">Koefisien lantai bangunan maksimum</td>
            <td class="colon">:</td>
            <td class="value">{{ $data['koefisien_lantai_bangunan'] ?? '120' }}%</td>
        </tr>
    </table>

    <p class="section-title">Dengan mempertimbangkan:</p>
    <ol>
        <li>Peraturan Pemerintah Republik Indonesia Nomor 34 Tahun 2006 tentang Jalan;</li>
        <li>Peraturan Menteri Pekerjaan Umum dan Perumahan Rakyat Republik Indonesia Nomor 5 Tahun 2023 tentang Persyaratan Teknis Jalan dan Perencanaan Teknis Jalan;</li>
        <li>Keputusan Menteri Agraria dan Tata Ruang/Kepala Badan Pertanahan Nasional Nomor 1589/SK-HK.02.01/XII/2021 tentang Penetapan Peta Lahan Sawah yang Dilindungi pada Kabupaten/Kota di Provinsi Sumatra Barat, Provinsi Banten, Provinsi Jawa Barat, Provinsi Jawa Tengah, Provinsi Daerah Istimewa Yogyakarta, Provinsi Jawa Timur, Provinsi Bali, dan Provinsi Nusa Tenggara Barat;</li>
        <li>Peraturan Daerah Kabupaten Madiun Nomor 9 Tahun 2011 tentang Rencana Tata Ruang Wilayah Kabupaten Madiun Tahun 2009-2029;</li>
        <li>Peraturan Daerah Kabupaten Madiun Nomor 3 Tahun 2020 tentang Perlindungan Lahan Pertanian Pangan Berkelanjutan (LP2B);</li>
        <li>Peraturan Bupati Madiun Nomor 37 Tahun 2023 tentang Perubahan atas Peraturan 36 Tahun 2021 tentang Sebaran Luas Lahan Pertanian Pangan Berkelanjutan.</li>
    </ol>

    <p class="section-title">Ketentuan lainnya:</p>
    <ol>
        <li>PKKPR diberikan dengan pertimbangan sebagaimana tercantum dalam lampiran;</li>
        <li>PKKPR ini sebagai dokumen yang menyatakan kesesuaian antara rencana kegiatan pemanfaatan ruang dengan RTR selain RDTR, sesuai ketentuan peraturan perundang-undangan;</li>
        <li>Dalam hal pemohon PKKPR telah menguasai/memiliki tanah untuk kegiatannya, masa berlaku PKKPR mengikuti jangka waktu penguasaan atas tanah yang telah diperoleh oleh pemohon serta sesuai dengan luas tanah yang telah diperoleh dan disetujui dalam PKKPR;</li>
        <li>Pemegang PKKPR hanya dapat melakukan kegiatan sesuai dengan lokasi yang disetujui;</li>
        <li>PKKPR merupakan dasar perolehan tanah yang diperlukan untuk kegiatan, dan berlaku pula sebagai izin pemindahan hak atas tanah, serta untuk mengurus perizinan selanjutnya pada instansi yang berwenang;</li>
        <li>Terhadap kegiatan ini akan dilakukan pengawasan oleh Pemerintah Pusat atau Pemerintah Daerah sesuai ketentuan peraturan perundang-undangan; dan</li>
        <li>Pemegang PKKPR wajib mematuhi peraturan perundang-undangan yang berlaku.</li>
    </ol>

    <p class="date-text">Diterbitkan tanggal: {{ $data['tanggal_terbit'] ?? date('d F Y') }}</p>

    <div class="tte-section">
        <div class="title-line">a.n. BUPATI MADIUN</div>
        <div>KEPALA DINAS PENANAMAN MODAL DAN PELAYANAN TERPADU SATU PINTU</div>
        
        @if(file_exists(public_path('images/permits/tte.png')))
        <div class="tte-img">
            <img src="{{ public_path('images/permits/tte.png') }}" style="width: 94.5px; height: 94.5px; object-fit: contain;" alt="TTE QR Code">
        </div>
        @else
        <div style="height: 94.5px; padding: 6pt 0 0 0;"></div>
        @endif
        
        <div class="name">ANANG SULISTIJONO, S.Sos., M.Si.</div>
        <div>Pembina Utama Muda</div>
        <div>NIP. 19700326 199101 1 001</div>
    </div>
</body>
</html>
