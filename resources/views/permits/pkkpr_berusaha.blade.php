<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>PKKPR Berusaha - {{ $data['nomor_surat'] ?? '' }}</title>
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
            margin-top: 12pt;
            margin-bottom: 2pt;
            line-height: 1.35;
        }
        .approval-text {
            margin-top: 10pt;
            margin-bottom: 2pt;
            text-align: justify;
        }
        ol { 
            margin: 5pt 0 10pt 18pt; 
            padding-left: 3.3pt;
            font-size: 12pt;
            line-height: 1.35;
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
        .peta-title {
            text-align: center;
            font-weight: 400;
            padding-top: 0;
            padding-bottom: 6pt;
            line-height: 1.15;
            margin: 0;
        }
        .peta-text {
            text-align: justify;
            padding-top: 0;
            padding-bottom: 10pt;
            line-height: 1.15;
            margin: 0;
        }
        .koordinat-section {
            margin: 10pt 0;
            padding: 10pt;
            background-color: #f5f5f5;
            border: 1pt solid #ddd;
        }
        .koordinat-title {
            font-weight: 700;
            margin-bottom: 5pt;
        }
        table.peta-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10pt 0;
        }
        table.peta-table td {
            border: 1pt solid #000000;
            padding: 5.4pt;
            vertical-align: middle;
        }
        table.koordinat-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10pt auto;
        }
        table.koordinat-table td {
            border: 1pt solid #000000;
            padding: 5.8pt;
            text-align: center;
            vertical-align: bottom;
            font-size: 10pt;
        }
        .image-placeholder {
            border: 2pt dashed #ccc;
            background-color: #f9f9f9;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #999;
            font-style: italic;
            padding: 20pt;
        }
        .apz-section {
            margin-top: 20pt;
            page-break-before: always;
        }
        .apz-title {
            text-indent: 36pt;
            padding-top: 102pt;
            padding-bottom: 0;
            line-height: 1.15;
            text-align: left;
        }
        .apz-subtitle {
            padding-top: 0;
            padding-bottom: 6pt;
            line-height: 1.15;
            text-align: left;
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
        <div class="header-title">UNTUK KEGIATAN BERUSAHA UMK</div>
        <div class="header-title">NOMOR: {{ $data['nomor_surat'] ?? '-' }}</div>
    </div>

    <p class="intro-text">
        Berdasarkan Undang-Undang Nomor 6 Tahun 2023 tentang Penetapan Peraturan Pemerintah Pengganti Undang-Undang Nomor 2 Tahun 2022 tentang Cipta Kerja menjadi Undang-Undang, atas permohonan pelaku usaha, Bupati Madiun menerbitkan Persetujuan Kesesuaian Kegiatan Pemanfaatan Ruang untuk Kegiatan Berusaha kepada:
    </p>

    <table class="data">
        <tr>
            <td class="num">1.</td>
            <td class="label">Nama Pelaku Usaha</td>
            <td class="colon">:</td>
            <td class="value">{{ $data['nama_pelaku_usaha'] ?? '-' }}</td>
        </tr>
        <tr>
            <td class="num">2.</td>
            <td class="label">NPWP</td>
            <td class="colon">:</td>
            <td class="value">{{ $data['nomor_npwp'] ?? '-' }}</td>
        </tr>
        <tr>
            <td class="num">3.</td>
            <td class="label">Alamat Kantor</td>
            <td class="colon">:</td>
            <td class="value">{{ $data['alamat_usaha_lengkap'] ?? $data['alamat_usaha'] ?? '-' }}</td>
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
            <td class="label">Status Penanaman Modal</td>
            <td class="colon">:</td>
            <td class="value">{{ $data['status_penanaman_modal'] ?? '-' }}</td>
        </tr>
        <tr>
            <td class="num">7.</td>
            <td class="label">Kode Klasifikasi Baku Lapangan Usaha Indonesia (KBLI)</td>
            <td class="colon">:</td>
            <td class="value">{{ $data['kode_klasifikasi'] ?? '-' }}</td>
        </tr>
        <tr>
            <td class="num">8.</td>
            <td class="label">Judul KBLI</td>
            <td class="colon">:</td>
            <td class="value">{{ $data['judul_kbli'] ?? '-' }}</td>
        </tr>
        <tr>
            <td class="num">9.</td>
            <td class="label">Skala Usaha</td>
            <td class="colon">:</td>
            <td class="value">{{ $data['skala_usaha'] ?? '-' }}</td>
        </tr>
        <tr>
            <td class="num">10.</td>
            <td class="label">Lokasi Usaha</td>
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
            <td class="num">11.</td>
            <td class="label">Luas tanah yang dimohon</td>
            <td class="colon">:</td>
            <td class="value">± {{ $data['luas_tanah'] ?? '-' }} m²</td>
        </tr>
        <tr>
            <td class="num">12.</td>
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
            <td class="value">{{ $data['jenis_peruntukan'] ?? 'Perdagangan dan Jasa' }}</td>
        </tr>
        <tr>
            <td class="num">4.</td>
            <td class="label">Kode KBLI yang disetujui</td>
            <td class="colon">:</td>
            <td class="value">{{ $data['kode_klasifikasi_disetujui'] ?? $data['kode_klasifikasi'] ?? '-' }}</td>
        </tr>
        <tr>
            <td class="num">5.</td>
            <td class="label">Judul KBLI yang disetujui</td>
            <td class="colon">:</td>
            <td class="value">{{ $data['judul_kbli_disetujui'] ?? $data['judul_kbli'] ?? '-' }}</td>
        </tr>
        <tr>
            <td class="num">6.</td>
            <td class="label">Koefisien dasar bangunan maksimum</td>
            <td class="colon">:</td>
            <td class="value">{{ $data['koefisien_dasar_bangunan'] ?? '60' }}%</td>
        </tr>
        <tr>
            <td class="num">7.</td>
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

    <p class="date-text">Diterbitkan tanggal: {{ $data['tanggal_terbit'] ?? date('d F Y') }}</p>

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

    <div style="page-break-before: always;"></div>

    <p class="peta-title">PETA PERSETUJUAN KESESUAIAN KEGIATAN PEMANFAATAN RUANG</p>
    
    <p class="peta-text">
        PKKPR berusaha (UMK) dinyatakan <strong>disetujui seluruhnya</strong> dengan pertimbangan:
    </p>
    
    <p class="peta-text">
        Peraturan Daerah Kabupaten Madiun Nomor 9 Tahun 2011 tentang Rencana Tata Ruang Wilayah Kabupaten Madiun Tahun 2009-2029.
    </p>

    <table class="peta-table">
        <tr>
            <td style="width: 297.7pt;">
                @if(isset($data['peta_lokasi_1']) && !empty($data['peta_lokasi_1']))
                    <p style="text-align: center; margin: 0;">
                        <img src="{{ $data['peta_lokasi_1'] }}" style="width: 285.7px; height: 269px; object-fit: contain;" alt="Peta Lokasi 1">
                    </p>
                @else
                    <div class="image-placeholder" style="width: 285.7px; height: 269px; margin: 0 auto;">
                        Gambar Peta Lokasi 1
                    </div>
                @endif
            </td>
            <td style="width: 156.7pt;">
                @if(isset($data['peta_lokasi_2']) && !empty($data['peta_lokasi_2']))
                    <p style="text-align: center; margin: 0;">
                        <img src="{{ $data['peta_lokasi_2'] }}" style="width: 170.26px; height: 262.21px; object-fit: contain;" alt="Peta Lokasi 2">
                    </p>
                @else
                    <div class="image-placeholder" style="width: 170.26px; height: 262.21px; margin: 0 auto;">
                        Gambar Peta Lokasi 2
                    </div>
                @endif
            </td>
        </tr>
        <tr>
            <td colspan="2" style="text-align: center;">
                <p style="text-decoration: underline; font-weight: 400; padding: 6pt 0 0 0; margin: 0;">Keterangan Letak Bidang</p>
                <p style="margin: 0; padding: 14pt 0 0 0;">&nbsp;</p>
                @if(isset($data['peta_keterangan_letak']) && !empty($data['peta_keterangan_letak']))
                    <p style="text-align: center; margin: 0;">
                        <img src="{{ $data['peta_keterangan_letak'] }}" style="width: 225.89px; height: 173.35px; object-fit: contain;" alt="Keterangan Letak Bidang">
                    </p>
                @else
                    <div class="image-placeholder" style="width: 225.89px; height: 173.35px; margin: 0 auto;">
                        Gambar Keterangan Letak Bidang
                    </div>
                @endif
                <p style="margin: 0; padding: 6pt 0;">&nbsp;</p>
            </td>
        </tr>
    </table>

    <div class="apz-section">
        <p class="apz-title">Arahan Peraturan Zonasi/Ketentuan Umum Peraturan Zonasi (APZ/KUPZ)</p>
        <p class="apz-subtitle">Pemanfaatan Ruang (PR):</p>
        
        <table class="peta-table">
            <tr>
                <td style="width: 91.9pt;">
                    <p style="margin: 0;">Rencana (PR)</p>
                </td>
                <td style="width: 361.4pt;">
                    <p style="margin: 0;">{{ $data['judul_kbli_disetujui'] ?? $data['judul_kbli'] ?? '-' }}</p>
                </td>
            </tr>
            <tr>
                <td style="width: 91.9pt;">
                    <p style="margin: 0;">Lokasi (PR)</p>
                </td>
                <td style="width: 361.4pt;">
                    <p style="margin: 0;">{{ $data['jenis_peruntukan'] ?? 'Perdagangan dan Jasa' }}</p>
                </td>
            </tr>
            <tr>
                <td style="width: 91.9pt; vertical-align: top;">
                    <p style="margin: 0;">Arahan PZ/KUPZ</p>
                </td>
                <td style="width: 361.4pt;">
                    <p style="margin: 0 0 5pt 0;">Peraturan zonasi untuk kawasan peruntukan permukiman disusun dengan memperhatikan:</p>
                    <ol style="margin: 0; padding-left: 18pt;">
                        <li>kawasan permukiman perkotaan dan perdesaan harus dapat menjadikan sebagai tempat hunian yang aman, nyaman, dan produktif, serta didukung oleh sarana dan prasarana permukiman;</li>
                        <li>setiap kawasan permukiman dilengkapi dengan sarana dan prasarana permukiman sesuai hierarki dan tingkat pelayanan masing-masing;</li>
                        <li>setiap pengembangan kawasan permukiman harus memegang kaidah lingkungan hidup dan bersesuaian dengan rencana tata ruang wilayah.</li>
                    </ol>
                </td>
            </tr>
        </table>

        <p style="margin: 6pt 0;">Koordinat Batas Bidang Rencana Lokasi Kegiatan:</p>
        
        <table class="peta-table">
            <tr>
                <td style="width: 212.4pt; vertical-align: middle;">
                    @if(isset($data['peta_koordinat_batas']) && !empty($data['peta_koordinat_batas']))
                        <p style="text-align: center; margin: 0;">
                            <img src="{{ $data['peta_koordinat_batas'] }}" style="width: 229.3px; height: 223.22px; object-fit: contain;" alt="Peta Koordinat Batas">
                        </p>
                    @else
                        <div class="image-placeholder" style="width: 229.3px; height: 223.22px; margin: 0 auto;">
                            Gambar Peta Koordinat Batas
                        </div>
                    @endif
                </td>
                <td style="width: 240.7pt;">
                    <p style="margin: 0 0 6pt 0;">Koordinat yang Disetujui:</p>
                    <table class="koordinat-table">
                        <tr>
                            <td style="width: 20pt;">No.</td>
                            <td style="width: 94.8pt;">X</td>
                            <td style="width: 99.2pt;">Y</td>
                        </tr>
                        @if(isset($data['koordinat_batas']) && !empty($data['koordinat_batas']))
                            @php
                                $koordinat = is_array($data['koordinat_batas']) ? $data['koordinat_batas'] : json_decode($data['koordinat_batas'], true);
                                if (!is_array($koordinat)) {
                                    $koordinat = [];
                                }
                            @endphp
                            @foreach($koordinat as $index => $coord)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $coord['x'] ?? $coord['lat'] ?? '-' }}</td>
                                    <td>{{ $coord['y'] ?? $coord['lng'] ?? '-' }}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="3" style="font-style: italic; color: #999;">Koordinat belum tersedia</td>
                            </tr>
                        @endif
                    </table>
                    <p style="margin: 12pt 0 6pt 0; text-align: center;">&nbsp;</p>
                </td>
            </tr>
        </table>

        <p style="margin: 6pt 0;">&nbsp;</p>
        
        <table class="peta-table">
            <tr>
                <td style="width: 453.4pt;">
                    <p style="margin: 0 0 6pt 0;">Keterangan lain yang dianggap perlu:</p>
                    <p style="margin: 0;">Apabila dalam PKKPR ini terjadi kekeliruan dalam penulisan, maka akan dilakukan perbaikan sesuai dengan ketentuan yang berlaku.</p>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
