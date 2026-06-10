@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ url('/') }}" class="px-4 py-2 bg-white border border-slate-200 rounded-lg text-slate-600 hover:bg-slate-50 transition-colors text-sm font-medium">
            &laquo; Kembali
        </a>
        <h1 class="text-2xl font-bold text-slate-800">Edit Data Barang</h1>
    </div>

    <div class="bg-white rounded-xl border border-slate-200/60 shadow-sm p-6 sm:p-8">
        <form action="{{ route('items.update', $item->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="mb-6" x-data="{ photoName: null, photoPreview: '{{ $item->photo ? asset('storage/' . $item->photo) : '' }}' }">
                <label class="block text-sm font-medium text-slate-700 mb-2">1. Foto barang</label>
                <div class="border-2 border-dashed border-slate-300 rounded-xl p-8 text-center hover:bg-slate-50 transition-colors cursor-pointer relative"
                     @click="$refs.photoInput.click()">
                    
                    <input type="file" name="photo" id="photo" x-ref="photoInput" class="hidden" accept="image/*"
                           @change="
                                const file = $event.target.files[0];
                                if (file) {
                                    photoName = file.name;
                                    const reader = new FileReader();
                                    reader.onload = (e) => { photoPreview = e.target.result; };
                                    reader.readAsDataURL(file);
                                }
                           ">
                    
                    <div x-show="!photoPreview">
                        <svg class="mx-auto h-12 w-12 text-slate-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span class="text-sm text-slate-600 mt-2 block">Klik untuk memilih/mengubah foto</span>
                    </div>

                    <div x-show="photoPreview" style="display: none;">
                        <img :src="photoPreview" class="mx-auto max-h-40 object-contain rounded-lg shadow-sm border border-slate-200">
                        <span x-text="photoName ? photoName : 'Foto saat ini'" class="text-sm text-slate-500 mt-3 block font-medium truncate px-4"></span>
                        <span class="text-xs text-emerald-600 font-semibold mt-1 block">Klik area untuk mengganti foto</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-6">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-2">2. Nama barang *</label>
                    <input type="text" name="name" value="{{ old('name', $item->name) }}" required class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">3. Kategori *</label>
                    <select name="category_id" required class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none bg-white">
                        <option value="">Pilih kategori...</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">4. Satuan *</label>
                    <input type="text" name="unit" value="{{ old('unit', $item->unit) }}" required class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">5. Jumlah stok *</label>
                    <input type="number" name="stock" value="{{ old('stock', $item->stock) }}" required min="0" class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">6. Stok minimum</label>
                    <input type="number" name="min_stock" value="{{ old('min_stock', $item->min_stock) }}" min="0" class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">7. Harga jual (Rp) *</label>
                    <input type="number" name="selling_price" value="{{ old('selling_price', $item->selling_price) }}" required min="0" class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">8. Harga beli (Rp)</label>
                    <input type="number" name="buying_price" value="{{ old('buying_price', $item->buying_price) }}" min="0" class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">9. Berat / ukuran</label>
                    <input type="text" name="weight" value="{{ old('weight', $item->weight) }}" class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">10. Lokasi simpan</label>
                    <input type="text" name="location" value="{{ old('location', $item->location) }}" class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-2">11. Deskripsi (Opsional)</label>
                    <textarea name="description" rows="3" class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none">{{ old('description', $item->description) }}</textarea>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ url('/') }}" class="px-6 py-2.5 bg-white border border-slate-200 rounded-lg text-slate-700 hover:bg-slate-50 font-medium transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition-colors">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection