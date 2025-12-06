<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Ingredient;
use App\Models\StockMovement;
use App\Models\Expense; // Kita sekalian catat pengeluaran uang!
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

#[Layout('components.layouts.admin')]
class RestockForm extends Component
{
    public $ingredient_id;
    public $pack_size = 1; // Isi per kemasan (Misal 1000 ml)
    public $buy_qty = 1;   // Beli berapa biji (Misal 2 botol)
    public $total_price = 0; // Total bayar duitnya

    // Computed Property: Biar otomatis update di layar
    public function getTotalAddedProperty()
    {
        return (float)$this->pack_size * (float)$this->buy_qty;
    }

    public function save()
    {
        $this->validate([
            'ingredient_id' => 'required',
            'pack_size' => 'required|numeric|min:0.1',
            'buy_qty' => 'required|numeric|min:1',
            'total_price' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () {
            $ingredient = Ingredient::find($this->ingredient_id);
            $totalAdded = $this->getTotalAddedProperty(); // Total ml/gr yang masuk gudang

            // 1. Update Stok di Gudang Utama
            $ingredient->increment('stock', $totalAdded);

            // 2. Update Harga Modal Baru (Average Cost)
            // Logic: (Total Modal Lama + Belanja Baru) / Total Stok Baru
            // Tapi buat simplenya kita update harga modal terakhir aja dulu
            if ($totalAdded > 0) {
                $newCostPerUnit = $this->total_price / $totalAdded;
                $ingredient->update(['cost_per_unit' => $newCostPerUnit]);
            }

            // 3. Catat Riwayat (Log)
            StockMovement::create([
                'ingredient_id' => $ingredient->id,
                'type' => 'in',
                'quantity' => $totalAdded,
                'user_id' => Auth::id(),
                'notes' => "Restock: {$this->buy_qty} pax @ {$this->pack_size} {$ingredient->unit}. Total: {$totalAdded} {$ingredient->unit}",
            ]);

            // 4. Catat Pengeluaran Keuangan (Otomatis masuk Laporan Finance!)
            Expense::create([
                'description' => "Restock Stok: {$ingredient->name}",
                'amount' => $this->total_price,
                'transaction_date' => now(),
                'category' => 'bahan_baku'
            ]);
        });

        session()->flash('success', 'Stok berhasil ditambahkan & Pengeluaran tercatat!');
        return redirect()->route('admin.inventory');
    }

    public function render()
    {
        return view('livewire.admin.restock-form', [
            'ingredients' => Ingredient::orderBy('name')->get()
        ]);
    }
}