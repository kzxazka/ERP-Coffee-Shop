<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Ingredient;
use Livewire\Attributes\Layout; // Import ini

#[Layout('components.layouts.admin')] // <--- KUNCI: Pakai layout admin
class IngredientIndex extends Component
{
    public function render()
    {
        return view('livewire.admin.ingredient-index', [
            'ingredients' => Ingredient::orderBy('name')->get()
        ]);
    }

    public function delete($id)
    {
        $ingredient = Ingredient::find($id);

        if ($ingredient) {
            $ingredient->delete();
            session()->flash('success', 'Bahan baku berhasil dihapus!');
        }
    }
}