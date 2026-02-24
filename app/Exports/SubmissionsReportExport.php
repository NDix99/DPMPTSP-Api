<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class SubmissionsReportExport implements FromCollection, WithHeadings, WithStyles, WithTitle, WithColumnWidths
{
    protected $submissions;
    protected $period;

    public function __construct($submissions, $period)
    {
        $this->submissions = $submissions;
        $this->period = $period;
    }

    public function collection()
    {
        return $this->submissions->map(function ($submission, $index) {
            return [
                'no' => $index + 1,
                'nomor_permohonan' => $submission->submission_number,
                'pemohon' => $submission->user->name,
                'email' => $submission->user->email,
                'template' => $submission->template->name,
                'dinas' => $submission->dinas->name,
                'status' => $this->getStatusLabel($submission->status),
                'tanggal_pengajuan' => \Carbon\Carbon::parse($submission->created_at)->format('d/m/Y H:i'),
                'tanggal_verifikasi' => $submission->verified_at ? \Carbon\Carbon::parse($submission->verified_at)->format('d/m/Y H:i') : '-',
                'tanggal_persetujuan' => $submission->approved_at ? \Carbon\Carbon::parse($submission->approved_at)->format('d/m/Y H:i') : '-',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'No',
            'Nomor Permohonan',
            'Pemohon',
            'Email',
            'Jenis Perizinan',
            'Dinas',
            'Status',
            'Tanggal Pengajuan',
            'Tanggal Verifikasi',
            'Tanggal Persetujuan',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'size' => 12],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4472C4']
                ],
                'font' => ['color' => ['rgb' => 'FFFFFF'], 'bold' => true],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ],
        ];
    }

    public function title(): string
    {
        return 'Laporan Permohonan';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'B' => 20,
            'C' => 25,
            'D' => 30,
            'E' => 35,
            'F' => 25,
            'G' => 15,
            'H' => 18,
            'I' => 18,
            'J' => 18,
        ];
    }

    private function getStatusLabel($status)
    {
        $labels = [
            'DRAFT' => 'Draft',
            'SUBMITTED' => 'Diajukan',
            'VERIFIED' => 'Terverifikasi',
            'APPROVED' => 'Disetujui',
            'REJECTED' => 'Ditolak',
            'REVISION' => 'Revisi',
        ];

        return $labels[$status] ?? $status;
    }
}
