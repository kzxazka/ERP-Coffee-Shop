<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Category;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.admin')]
class CategoryManager extends Component
{
    public $name;
    public $editingId = null; // Penanda lagi ngedit atau enggak

    // Rules validasi dinamis
    protected function rules()
    {
        return [
            // Kalau create, nama harus unik. Kalau edit, boleh sama dengan diri sendiri.
            'name' => 'required|string|max:255|unique:categories,name,' . $this->editingId
        ];
    }

    // Fungsi Simpan (Bisa buat Baru atau Update)
    public function save()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'slug' => Str::slug($this->name) // Slug ngikut update
        ];

        if ($this->editingId) {
            // MODE UPDATE
            $category = Category::find($this->editingId);
            $category->update($data);
            session()->flash('success', 'Kategori berhasil diperbarui!');
        } else {
            // MODE CREATE
            Category::create($data);
            session()->flash('success', 'Kategori berhasil ditambah!');
        }

        $this->cancelEdit(); // Reset form
    }

    // Fungsi pas tombol Edit diklik
    public function edit($id)
    {
        $category = Category::find($id);
        $this->editingId = $id;
        $this->name = $category->name;
    }

    // Fungsi Batal Edit
    public function cancelEdit()
    {
        $this->editingId = null;
        $this->name = '';
        $this->resetValidation();
    }

    public function delete($id)
    {
        Category::find($id)->delete();
        session()->flash('success', 'Kategori dihapus.');
    }

    public function render()
    {
        return view('livewire.admin.category-manager', [
            'categories' => Category::latest()->get()
        ]);
    }
}