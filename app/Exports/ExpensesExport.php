<?php

namespace App\Exports;

use App\Models\Expense;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ExpensesExport implements FromCollection, WithHeadings, WithMapping
{
    protected $month;
    protected $year;

    // Terima parameter Bulan & Tahun dari Controller
    public function __construct($month, $year)
    {
        $this->month = $month;
        $this->year = $year;
    }

    // 1. Ambil Datanya
    public function collection()
    {
        return Expense::whereMonth('transaction_date', $this->month)
            ->whereYear('transaction_date', $this->year)
            ->orderBy('transaction_date', 'asc')
            ->get();
    }

    // 2. Judul Kolom di Excel (Header)
    public function headings(): array
    {
        return [
            'Tanggal',
            'Keterangan',
            'Kategori',
            'Nominal (Rp)',
            'Waktu Input',
        ];
    }

    // 3. Mapping Data (Biar rapi)
    public function map($expense): array
    {
        return [
            $expense->transaction_date->format('d/m/Y'),
            $expense->description,
            ucfirst($expense->category),
            $expense->amount, // Nanti di Excel bisa diformat currency
            $expense->created_at->format('d/m/Y H:i'),
        ];
    }
}