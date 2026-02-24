<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dinas;

class DinasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dinasData = [
            [
                'code' => 'DPMPTSP',
                'name' => 'Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu',
                'description' => 'Pelayanan perizinan terpadu satu pintu dan penanaman modal'
            ],
            [
                'code' => 'STTP',
                'name' => 'Surat Tanda Terima Pemberitahuan',
                'description' => 'Pemberitahuan kegiatan dan keramaian masyarakat'
            ],
            [
                'code' => 'SIUP',
                'name' => 'Surat Izin Usaha Perdagangan',
                'description' => 'Perizinan usaha perdagangan dan komersial'
            ],
            [
                'code' => 'IUI',
                'name' => 'Izin Usaha Industri',
                'description' => 'Perizinan untuk kegiatan industri manufaktur'
            ],
            [
                'code' => 'AMDAL',
                'name' => 'Analisis Mengenai Dampak Lingkungan',
                'description' => 'Perizinan lingkungan hidup dan dampak lingkungan'
            ],
            [
                'code' => 'TDUP',
                'name' => 'Tanda Daftar Usaha Pariwisata',
                'description' => 'Perizinan usaha sektor pariwisata'
            ],
            [
                'code' => 'HO',
                'name' => 'Hinderordonnantie (Izin Gangguan)',
                'description' => 'Izin gangguan untuk kegiatan usaha'
            ],
            [
                'code' => 'IMB',
                'name' => 'Izin Mendirikan Bangunan',
                'description' => 'Perizinan pembangunan dan konstruksi'
            ],
            [
                'code' => 'TDG',
                'name' => 'Tanda Daftar Gudang',
                'description' => 'Perizinan pergudangan dan logistik'
            ],
            [
                'code' => 'K3',
                'name' => 'Keselamatan dan Kesehatan Kerja',
                'description' => 'Perizinan ketenagakerjaan dan K3'
            ],
            [
                'code' => 'KESEHATAN',
                'name' => 'Dinas Kesehatan',
                'description' => 'Perizinan fasilitas kesehatan dan praktik medis'
            ],
            [
                'code' => 'PENDIDIKAN',
                'name' => 'Dinas Pendidikan',
                'description' => 'Perizinan satuan pendidikan dan kursus'
            ],
            [
                'code' => 'PERTANIAN',
                'name' => 'Dinas Pertanian',
                'description' => 'Perizinan usaha pertanian, perkebunan, dan peternakan'
            ],
            [
                'code' => 'PERHUBUNGAN',
                'name' => 'Dinas Perhubungan',
                'description' => 'Perizinan transportasi dan lalu lintas'
            ],
            [
                'code' => 'PUPR',
                'name' => 'Dinas Pekerjaan Umum dan Penataan Ruang',
                'description' => 'Perizinan infrastruktur, pekerjaan umum, dan PKKPR'
            ],
            [
                'code' => 'ESDM',
                'name' => 'Dinas Energi dan Sumber Daya Mineral',
                'description' => 'Perizinan pertambangan, migas, dan energi'
            ],
            [
                'code' => 'KELAUTAN',
                'name' => 'Dinas Kelautan dan Perikanan',
                'description' => 'Perizinan usaha kelautan dan perikanan'
            ],
            [
                'code' => 'KEHUTANAN',
                'name' => 'Dinas Kehutanan',
                'description' => 'Perizinan kehutanan dan hasil hutan'
            ],
            [
                'code' => 'KOPERASI',
                'name' => 'Dinas Koperasi dan UKM',
                'description' => 'Perizinan koperasi dan usaha kecil menengah'
            ],
        ];

        foreach ($dinasData as $dinas) {
            Dinas::updateOrCreate(
                ['code' => $dinas['code']],
                $dinas
            );
        }

        $this->command->info('✅ Created ' . count($dinasData) . ' Dinas');
    }
}
