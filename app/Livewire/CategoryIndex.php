<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Category;

class CategoryIndex extends Component
{
    use WithPagination;

    public $search = '';
    
    // Properti Form
    public $name = '';
    public $description = '';
    public $categoryId = null; // Menyimpan ID jika sedang Edit

    protected $rules = [
        'name' => 'required|min:3',
        'description' => 'nullable',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    // Mengosongkan form sebelum tambah data baru
    public function resetForm()
    {
        $this->name = '';
        $this->description = '';
        $this->categoryId = null;
        $this->resetValidation();
    }

    // Mengambil data lama untuk dilempar ke dalam form edit modal
    public function editCategory($id)
    {
        $this->resetForm();
        $category = Category::findOrFail($id);
        
        $this->categoryId = $category->id;
        $this->name = $category->name;
        $this->description = $category->description;
    }

    public function saveCategory()
    {
        $this->validate();

        if ($this->categoryId) {
            // Proses Update data lama
            $category = Category::findOrFail($this->categoryId);
            $category->update([
                'name' => $this->name,
                'description' => $this->description,
            ]);
            $this->dispatch('category-saved', text: 'Kategori berhasil diperbarui!');
        } else {
            // Proses Simpan data baru
            Category::create([
                'name' => $this->name,
                'description' => $this->description,
            ]);
            $this->dispatch('category-saved', text: 'Kategori baru berhasil ditambahkan!');
        }

        $this->resetForm();
    }

    public function deleteCategory($id)
    {
        Category::findOrFail($id)->delete();
        $this->dispatch('category-deleted');
    }

    public function render()
    {
        $categories = Category::where('name', 'like', '%' . $this->search . '%')
            ->orWhere('description', 'like', '%' . $this->search . '%')
            ->latest()
            ->paginate(10);

        return view('livewire.category-index', [
            'categories' => $categories
        ])->extends('layouts.app')->section('content');
    }
}