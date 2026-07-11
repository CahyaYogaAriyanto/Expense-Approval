<?php

namespace App\Exports;

use App\Models\Payment;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PaymentsExport implements FromQuery, WithHeadings, WithMapping, WithStyles, WithTitle, ShouldAutoSize
{
    public function __construct(
        private readonly ?string $startDate = null,
        private readonly ?string $endDate = null,
    ) {}

    public function query()
    {
        $query = Payment::with(['submission.user', 'submission.category', 'finance'])
            ->orderByDesc('payment_date');

        if ($this->startDate) {
            $query->whereDate('payment_date', '>=', $this->startDate);
        }
        if ($this->endDate) {
            $query->whereDate('payment_date', '<=', $this->endDate);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'No. Pembayaran',
            'No. Pengajuan',
            'Nama Pengaju',
            'Kategori',
            'Jumlah (Rp)',
            'Status',
            'Diproses Oleh',
            'Tanggal Bayar',
        ];
    }

    public function map($payment): array
    {
        return [
            $payment->payment_number,
            $payment->submission->submission_number ?? '-',
            $payment->submission->user->name ?? '-',
            $payment->submission->category->name ?? '-',
            (float) $payment->paid_amount,
            $payment->status,
            $payment->finance->name ?? '-',
            $payment->payment_date->format('d/m/Y'),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['argb' => 'FF198754']],
            ],
        ];
    }

    public function title(): string
    {
        return 'Riwayat Pembayaran';
    }
}
