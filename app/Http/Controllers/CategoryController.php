<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return view('categories.index');
    }
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        // Simpan ke database
        $category = Category::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        // CEK: Jika request datang dari JavaScript (AJAX)
        if ($request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil ditambahkan!',
                'category' => $category // Kirim balik data yang baru dibuat
            ]);
        }

        // Jika request normal (fallback)
        return redirect()->route('categories.index')->with('success', 'Kategori berjaya ditambah!');
    }
    
    // (Fungsi lain seperti create, show, edit, update, destroy boleh dibiarkan kosong dahulu)
}