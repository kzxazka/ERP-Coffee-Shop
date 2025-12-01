<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Order;
use App\Models\Expense;
use Livewire\Attributes\Layout;
use Carbon\Carbon;
use App\Exports\ExpensesExport;
use Maatwebsite\Excel\Facades\Excel;

#[Layout('components.layouts.admin')]
class FinanceIndex extends Component
{
    // Form Input Pengeluaran
    public $description, $amount, $transaction_date, $category = 'bahan_baku';

    // Filter Tanggal (Default: Bulan Ini)
    public $month;
    public $year;

    public function mount()
    {
        $this->month = Carbon::now()->month;
        $this->year = Carbon::now()->year;
        $this->transaction_date = date('Y-m-d'); // Default hari ini
    }

    public function saveExpense()
    {
        $this->validate([
            'description' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'transaction_date' => 'required|date',
            'category' => 'required'
        ]);

        Expense::create([
            'description' => $this->description,
            'amount' => $this->amount,
            'transaction_date' => $this->transaction_date,
            'category' => $this->category,
        ]);

        // Reset Form
        $this->description = '';
        $this->amount = '';
        session()->flash('success', 'Pengeluaran berhasil dicatat!');
    }

    public function deleteExpense($id)
    {
        Expense::find($id)->delete();
    }

    public function render()
    {
        // 1. Hitung Pemasukan (Income) dari Order Paid bulan ini
        $income = Order::whereIn('status', ['paid', 'processing', 'completed'])
            ->whereMonth('created_at', $this->month)
            ->whereYear('created_at', $this->year)
            ->sum('total_price');

        // 2. Hitung Pengeluaran (Expense) bulan ini
        $expenses = Expense::whereMonth('transaction_date', $this->month)
            ->whereYear('transaction_date', $this->year)
            ->orderBy('transaction_date', 'desc')
            ->get();

        $totalExpense = $expenses->sum('amount');

        // 3. Profit
        $profit = $income - $totalExpense;

        return view('livewire.admin.finance-index', [
            'income' => $income,
            'totalExpense' => $totalExpense,
            'profit' => $profit,
            'expenses' => $expenses
        ]);
    }

    public function downloadReport()
    {
        $filename = 'Laporan_Keuangan_' . $this->month . '_' . $this->year . '.xlsx';

        return Excel::download(new ExpensesExport($this->month, $this->year), $filename);
    }
}