<?php

namespace App\Exports;

use App\Models\BugReport;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BugReportsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function __construct(private readonly Collection $bugs) {}

    public function collection(): Collection
    {
        return $this->bugs;
    }

    public function headings(): array
    {
        return [
            'Kode Bug',
            'Tanggal Lapor',
            'Proyek / Aplikasi',
            'Klien',
            'Judul Bug',
            'Severity',
            'Status',
            'Pelapor',
            'Deskripsi',
            'Langkah Reproduksi',
        ];
    }

    public function map($bug): array
    {
        return [
            $bug->bug_code,
            $bug->reported_at?->format('Y-m-d'),
            $bug->project?->name,
            $bug->project?->client_name,
            $bug->title,
            BugReport::severityLabel($bug->severity),
            BugReport::statusLabel($bug->status),
            $bug->reporter?->name,
            $bug->description,
            $bug->steps_to_reproduce,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => '0F172A']],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => ['rgb' => 'F1F5F9'],
                ],
            ],
        ];
    }
}
