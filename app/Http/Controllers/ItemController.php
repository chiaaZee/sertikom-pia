<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        // Ambil data barang beserta kategorinya
        $query = Item::with('category');

        // Jika ada pencarian
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Jika ada filter kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Ambil data (10 data per halaman)
        $items = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::all();

        // Hitung total untuk Card di atas
        $totalItems = Item::count();
        $lowStock = Item::where('stock', '<', 20)->where('stock', '>', 0)->count();
        $outOfStock = Item::where('stock', 0)->count();

        // Kirim semua data ke tampilan dashboard
        return view('dashboard.index', compact('items', 'categories', 'totalItems', 'lowStock', 'outOfStock'));
    }

    public function create()
    {
        // Ambil semua data kategori untuk ditampilkan di dropdown form
        $categories = Category::all();
        
        // Arahkan ke file view form tambah barang
        return view('items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // 1. Validasi semua data yang masuk
        $request->validate([
            'name'          => 'required|string|max:255',
            'category_id'   => 'required|exists:categories,id',
            'unit'          => 'required|string|max:50',
            'stock'         => 'required|integer|min:0',
            'min_stock'     => 'nullable|integer|min:0',
            'selling_price' => 'required|numeric|min:0',
            'buying_price'  => 'nullable|numeric|min:0',
            'weight'        => 'nullable|string|max:100',
            'location'      => 'nullable|string|max:255',
            'description'   => 'nullable|string',
            'photo'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Maksimal 2MB
        ]);

        // 2. Proses upload foto (jika ada)
        $photoPath = null;
        if ($request->hasFile('photo')) {
            // Simpan foto ke folder storage/app/public/items
            $photoPath = $request->file('photo')->store('items', 'public');
        }

        // 3. Simpan data ke database
        Item::create([
            'name'          => $request->name,
            'category_id'   => $request->category_id,
            'unit'          => $request->unit,
            'stock'         => $request->stock,
            'min_stock'     => $request->min_stock ?? 20, // Default 20 jika kosong
            'selling_price' => $request->selling_price,
            'buying_price'  => $request->buying_price,
            'weight'        => $request->weight,
            'location'      => $request->location,
            'description'   => $request->description,
            'photo'         => $photoPath,
        ]);

        // 4. Kembali ke halaman utama (dashboard) dengan pesan sukses
        return redirect('/')->with('success', 'Barang berhasil ditambahkan!');
    }

    /**
     * Tampilkan Detail Barang
     */
    public function show($id)
    {
        $item = Item::with('category')->findOrFail($id);
        return view('items.show', compact('item'));
    }

    /**
     * Form Edit Barang
     */
    public function edit($id)
    {
        $item = Item::findOrFail($id);
        $categories = Category::all();
        return view('items.edit', compact('item', 'categories'));
    }

    /**
     * Proses Update Data Barang
     */
    public function update(Request $request, $id)
    {
        $item = Item::findOrFail($id);

        $request->validate([
            'name'          => 'required|string|max:255',
            'category_id'   => 'required|exists:categories,id',
            'unit'          => 'required|string|max:50',
            'stock'         => 'required|integer|min:0',
            'min_stock'     => 'nullable|integer|min:0',
            'selling_price' => 'required|numeric|min:0',
            'buying_price'  => 'nullable|numeric|min:0',
            'weight'        => 'nullable|string|max:100',
            'location'      => 'nullable|string|max:255',
            'description'   => 'nullable|string',
            'photo'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $photoPath = $item->photo;
        if ($request->hasFile('photo')) {
            // Hapus foto lama jika ada
            if ($item->photo && \Storage::disk('public')->exists($item->photo)) {
                \Storage::disk('public')->delete($item->photo);
            }
            // Simpan foto baru
            $photoPath = $request->file('photo')->store('items', 'public');
        }

        $item->update([
            'name'          => $request->name,
            'category_id'   => $request->category_id,
            'unit'          => $request->unit,
            'stock'         => $request->stock,
            'min_stock'     => $request->min_stock ?? 20,
            'selling_price' => $request->selling_price,
            'buying_price'  => $request->buying_price,
            'weight'        => $request->weight,
            'location'      => $request->location,
            'description'   => $request->description,
            'photo'         => $photoPath,
        ]);

        return redirect('/')->with('success', 'Barang berhasil diperbarui!');
    }

    /**
     * Hapus Data Barang
     */
    public function destroy($id)
    {
        $item = Item::findOrFail($id);
        
        // Hapus file foto dari storage jika ada
        if ($item->photo && \Storage::disk('public')->exists($item->photo)) {
            \Storage::disk('public')->delete($item->photo);
        }

        $item->delete();

        return redirect('/')->with('deleted', 'Barang berhasil dihapus!');
    }
    
}