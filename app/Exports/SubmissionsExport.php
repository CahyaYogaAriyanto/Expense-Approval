<?php

namespace App\Exports;

use App\Models\Submission;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SubmissionsExport implements FromQuery, WithHeadings, WithMapping, WithStyles, WithTitle, ShouldAutoSize
{
    public function __construct(
        private readonly ?string $status = null,
        private readonly ?string $startDate = null,
        private readonly ?string $endDate = null,
    ) {}

    public function query()
    {
        $query = Submission::with(['user', 'category', 'payment'])
            ->orderByDesc('created_at');

        if ($this->status) {
            $query->where('status', $this->status);
        }
        if ($this->startDate) {
            $query->whereDate('created_at', '>=', $this->startDate);
        }
        if ($this->endDate) {
            $query->whereDate('created_at', '<=', $this->endDate);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'No. Pengajuan',
            'Nama Pengaju',
            'Kategori',
            'Nilai (Rp)',
            'Deskripsi',
            'Status',
            'Tanggal Dibuat',
            'Tanggal Submit',
            'No. Pembayaran',
            'Tanggal Bayar',
        ];
    }

    public function map($submission): array
    {
        return [
            $submission->submission_number,
            $submission->user->name ?? '-',
            $submission->category->name ?? '-',
            (float) $submission->amount,
            $submission->description,
            $submission->status,
            $submission->created_at->format('d/m/Y H:i'),
            $submission->submitted_at ? $submission->submitted_at->format('d/m/Y H:i') : '-',
            $submission->payment->payment_number ?? '-',
            $submission->payment && $submission->payment->payment_date
                ? $submission->payment->payment_date->format('d/m/Y')
                : '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['argb' => 'FF0d6efd']],
            ],
        ];
    }

    public function title(): string
    {
        return 'Data Pengajuan';
    }
}
