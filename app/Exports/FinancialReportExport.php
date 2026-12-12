<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FinancialReportExport implements FromArray, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(
        private readonly Collection $transactions,
        private readonly string $periodLabel,
        private readonly float $totalIncome,
        private readonly float $totalExpense,
        private readonly float $totalTransfer,
        private readonly float $balance,
    ) {}

    public function array(): array
    {
        $rows = [];

        foreach ($this->transactions as $index => $transaction) {
            $rows[] = [
                $index + 1,
                $transaction->transaction_date?->format('d-m-Y') ?? '-',
                $transaction->title,
                $transaction->category?->name ?? ($transaction->type === 'transfer' ? 'Transfer' : 'Tanpa Kategori'),
                $transaction->wallet?->name ?? '-',
                $transaction->type === 'transfer' ? ($transaction->destinationWallet?->name ?? '-') : '-',
                ucfirst($transaction->type),
                (float) $transaction->amount,
                $transaction->note ?? '-',
            ];
        }

        $rows[] = [];
        $rows[] = ['', '', 'Ringkasan Periode: ' . $this->periodLabel, '', '', '', 'Total Pemasukan', $this->totalIncome, ''];
        $rows[] = ['', '', '', '', '', '', 'Total Pengeluaran', $this->totalExpense, ''];
        $rows[] = ['', '', '', '', '', '', 'Total Transfer', $this->totalTransfer, ''];
        $rows[] = ['', '', '', '', '', '', 'Selisih Bersih', $this->balance, ''];

        return $rows;
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Judul',
            'Kategori',
            'Wallet Sumber',
            'Wallet Tujuan',
            'Jenis',
            'Nominal (Rp)',
            'Catatan',
        ];
    }

    public function title(): string
    {
        return 'Laporan SakuKu';
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
