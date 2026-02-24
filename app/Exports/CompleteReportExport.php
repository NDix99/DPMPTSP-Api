<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class CompleteReportExport implements WithMultipleSheets
{
    protected $data;
    protected $period;

    public function __construct($data, $period)
    {
        $this->data = $data;
        $this->period = $period;
    }

    public function sheets(): array
    {
        $sheets = [];
        
        // Summary Sheet
        $sheets[] = new class($this->data) implements FromArray, WithHeadings, WithStyles, WithTitle {
            protected $data;
            
            public function __construct($data) {
                $this->data = $data;
            }
            
            public function array(): array {
                return [
                    ['STATISTIK PERMOHONAN'],
                    ['Total Permohonan', $this->data['submissions']['total']],
                    ['Disetujui', $this->data['submissions']['approved']],
                    ['Ditolak', $this->data['submissions']['rejected']],
                    ['Pending', $this->data['submissions']['pending']],
                    ['Tingkat Persetujuan', $this->data['submissions']['approval_rate'] . '%'],
                    [''],
                    ['KINERJA PEMROSESAN'],
                    ['Waktu Verifikasi Rata-rata', $this->data['performance']['avg_verification_time'] . ' hari'],
                    ['Waktu Persetujuan Rata-rata', $this->data['performance']['avg_approval_time'] . ' hari'],
                    ['Waktu Total Rata-rata', $this->data['performance']['avg_total_time'] . ' hari'],
                    ['Proses Tercepat', $this->data['performance']['fastest_process'] . ' hari'],
                    ['Proses Terlama', $this->data['performance']['slowest_process'] . ' hari'],
                    [''],
                    ['STATISTIK PENGGUNA'],
                    ['Total Pengguna', $this->data['users']['total_users']],
                    ['Pengguna Baru Bulan Ini', $this->data['users']['new_users_this_month']],
                    ['Pengguna Aktif', $this->data['users']['active_users']],
                    ['Pengguna Terverifikasi', $this->data['users']['verified_users']],
                ];
            }
            
            public function headings(): array {
                return [];
            }
            
            public function styles(Worksheet $sheet) {
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
                $sheet->getStyle('A8')->getFont()->setBold(true)->setSize(14);
                $sheet->getStyle('A15')->getFont()->setBold(true)->setSize(14);
                
                $sheet->getColumnDimension('A')->setWidth(35);
                $sheet->getColumnDimension('B')->setWidth(20);
                
                return [];
            }
            
            public function title(): string {
                return 'Ringkasan';
            }
        };
        
        // By Dinas Sheet
        if (!empty($this->data['by_dinas'])) {
            $sheets[] = new class($this->data['by_dinas']) implements FromArray, WithHeadings, WithStyles, WithTitle {
                protected $byDinas;
                
                public function __construct($byDinas) {
                    $this->byDinas = $byDinas;
                }
                
                public function array(): array {
                    $data = [];
                    $no = 1;
                    foreach ($this->byDinas as $dinas) {
                        $data[] = [
                            $no++,
                            $dinas->dinas_name,
                            $dinas->total,
                            $dinas->approved,
                            $dinas->rejected,
                            $dinas->pending,
                        ];
                    }
                    return $data;
                }
                
                public function headings(): array {
                    return ['No', 'Dinas', 'Total', 'Disetujui', 'Ditolak', 'Pending'];
                }
                
                public function styles(Worksheet $sheet) {
                    $sheet->getStyle('A1:F1')->getFont()->setBold(true);
                    $sheet->getStyle('A1:F1')->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setRGB('4472C4');
                    $sheet->getStyle('A1:F1')->getFont()->getColor()->setRGB('FFFFFF');
                    
                    foreach (range('A', 'F') as $col) {
                        $sheet->getColumnDimension($col)->setAutoSize(true);
                    }
                    
                    return [];
                }
                
                public function title(): string {
                    return 'Per Dinas';
                }
            };
        }
        
        // By Template Sheet
        if (!empty($this->data['by_template'])) {
            $sheets[] = new class($this->data['by_template']) implements FromArray, WithHeadings, WithStyles, WithTitle {
                protected $byTemplate;
                
                public function __construct($byTemplate) {
                    $this->byTemplate = $byTemplate;
                }
                
                public function array(): array {
                    $data = [];
                    $no = 1;
                    foreach ($this->byTemplate as $template) {
                        $data[] = [
                            $no++,
                            $template->template_name,
                            $template->total,
                            $template->approved,
                            $template->avg_time . ' hari',
                        ];
                    }
                    return $data;
                }
                
                public function headings(): array {
                    return ['No', 'Jenis Perizinan', 'Total', 'Disetujui', 'Waktu Rata-rata'];
                }
                
                public function styles(Worksheet $sheet) {
                    $sheet->getStyle('A1:E1')->getFont()->setBold(true);
                    $sheet->getStyle('A1:E1')->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setRGB('4472C4');
                    $sheet->getStyle('A1:E1')->getFont()->getColor()->setRGB('FFFFFF');
                    
                    foreach (range('A', 'E') as $col) {
                        $sheet->getColumnDimension($col)->setAutoSize(true);
                    }
                    
                    return [];
                }
                
                public function title(): string {
                    return 'Per Template';
                }
            };
        }
        
        return $sheets;
    }
}
