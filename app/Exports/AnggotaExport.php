<?php

namespace App\Exports;

use App\Models\Anggota;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Tugas 2: Export data anggota ke file Excel.
 */
class AnggotaExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    public function collection()
    {
        return Anggota::select([
            'kode_anggota',
            'nama',
            'email',
            'telepon',
            'alamat',
            'tanggal_lahir',
            'jenis_kelamin',
            'pekerjaan',
            'status',
            'tanggal_daftar',
        ])->get();
    }

    public function headings(): array
    {
        return [
            'Kode Anggota',
            'Nama',
            'Email',
            'Telepon',
            'Alamat',
            'Tanggal Lahir',
            'Jenis Kelamin',
            'Pekerjaan',
            'Status',
            'Tanggal Daftar',
        ];
    }

    /**
     * Style baris header agar tebal dan berwarna.
     */
    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font'      => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill'      => ['fillType' => 'solid', 'startColor' => ['argb' => 'FF198754']],
                'alignment' => ['horizontal' => 'center'],
            ],
        ];
    }
}
