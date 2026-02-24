<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Preview template route for development
Route::get('/preview-template/{template}', function ($template) {
    // Sample data for preview
    $data = [
        'nomor_surat' => '441.7/1234/402.106/2026',
        'nomor_rekomendasi_dinkes' => '441.7/9656/402.102/2026',
        'tanggal_rekomendasi_dinkes' => '03 Februari 2026',
        'tanggal_terbit' => '24 Februari 2026',
        'nama_pemohon' => 'Dr. John Doe, Sp.A',
        'alamat_pemohon' => 'Jl. Contoh No. 123, Madiun',
        'nomor_sipa' => '503/SIPA/2024/001',
        'tempat_praktek' => 'Klinik Sehat Sejahtera',
        'alamat_tempat_praktek' => 'Jl. Kesehatan No. 45, Madiun',
    ];
    
    $viewName = match($template) {
        'dinkes' => 'permits.dinkes_pencabutan_perijinan',
        'pkkpr' => 'permits.pkkpr_berusaha',
        default => abort(404, 'Template not found')
    };
    
    return view($viewName, $data);
});
