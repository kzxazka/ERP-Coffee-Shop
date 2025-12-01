<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Ingredient;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.admin')]
class IngredientForm extends Component
{
    public $ingredientId;
    public $name;
    public $unit = 'gram'; // Default
    public $stock = 0;
    public $min_stock = 10;
    public $cost_per_unit = 0;

    // Kalau ada ID dikirim, berarti mode EDIT
    public function mount($id = null)
    {
        if ($id) {
            $this->ingredientId = $id;
            $ingredient = Ingredient::findOrFail($id);
            
            $this->name = $ingredient->name;
            $this->unit = $ingredient->unit;
            $this->stock = $ingredient->stock;
            $this->min_stock = $ingredient->min_stock;
            $this->cost_per_unit = $ingredient->cost_per_unit;
        }
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'unit' => 'required|string',
            'stock' => 'required|numeric|min:0',
            'min_stock' => 'required|numeric|min:0',
            'cost_per_unit' => 'required|numeric|min:0',
        ]);

        if ($this->ingredientId) {
            // Mode Update
            $ingredient = Ingredient::find($this->ingredientId);
            $ingredient->update([
                'name' => $this->name,
                'unit' => $this->unit,
                'stock' => $this->stock,
                'min_stock' => $this->min_stock,
                'cost_per_unit' => $this->cost_per_unit,
            ]);
            session()->flash('success', 'Bahan baku berhasil diperbarui!');
        } else {
            // Mode Create
            Ingredient::create([
                'name' => $this->name,
                'unit' => $this->unit,
                'stock' => $this->stock,
                'min_stock' => $this->min_stock,
                'cost_per_unit' => $this->cost_per_unit,
            ]);
            session()->flash('success', 'Bahan baku baru ditambahkan!');
        }

        return redirect()->route('admin.inventory');
    }

    public function render()
    {
        return view('livewire.admin.ingredient-form');
    }
}