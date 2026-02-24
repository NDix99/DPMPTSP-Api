<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class UsersReportExport implements FromCollection, WithHeadings, WithStyles, WithTitle, WithColumnWidths
{
    protected $users;
    protected $stats;
    protected $period;

    public function __construct($users, $stats, $period)
    {
        $this->users = $users;
        $this->stats = $stats;
        $this->period = $period;
    }

    public function collection()
    {
        return $this->users->map(function ($user, $index) {
            return [
                'no' => $index + 1,
                'nama' => $user->name,
                'email' => $user->email,
                'role' => $this->getRoleLabel($user->role),
                'dinas' => $user->dinas ? $user->dinas->name : '-',
                'status_email' => $user->email_verified_at ? 'Terverifikasi' : 'Belum Verifikasi',
                'tanggal_daftar' => \Carbon\Carbon::parse($user->created_at)->format('d/m/Y H:i'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama',
            'Email',
            'Role',
            'Dinas',
            'Status Email',
            'Tanggal Daftar',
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
        return 'Laporan Pengguna';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'B' => 25,
            'C' => 30,
            'D' => 15,
            'E' => 25,
            'F' => 18,
            'G' => 18,
        ];
    }

    private function getRoleLabel($role)
    {
        $labels = [
            'SUPERADMIN' => 'Superadmin',
            'ADMIN' => 'Admin',
            'VERIFIKATOR' => 'Verifikator',
            'USER' => 'User',
        ];

        return $labels[$role] ?? $role;
    }
}
