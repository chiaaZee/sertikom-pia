@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ url('/') }}" class="px-4 py-2 bg-white border border-slate-200 rounded-lg text-slate-600 hover:bg-slate-50 transition-colors text-sm font-medium">
            &laquo; Kembali ke Dashboard
        </a>
        <h1 class="text-2xl font-bold text-slate-800">Detail Rincian Barang</h1>
    </div>

    <div class="bg-white rounded-xl border border-slate-200/60 shadow-sm p-6 sm:p-8 grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="text-center md:text-left">
            <span class="block text-xs font-semibold uppercase text-slate-400 mb-2">Foto Produk</span>
            @if($item->photo)
                <img src="{{ asset('storage/' . $item->photo) }}" class="w-full max-h-64 object-cover rounded-xl border border-slate-200 shadow-sm">
            @else
                <div class="w-full h-48 bg-slate-100 flex items-center justify-center text-slate-400 rounded-xl border-2 border-dashed border-slate-200">
                    Tidak ada foto
                </div>
            @endif  
        </div>

        <div class="md:col-span-2 space-y-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">{{ $item->name }}</h2>
                <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 rounded-md text-xs font-semibold mt-1 inline-block">
                    {{ $item->category->name ?? 'Tanpa Kategori' }}
                </span>
            </div>
            
            <hr class="border-slate-100">

            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="text-slate-400 block">Stok Saat Ini</span>
                    <span class="font-bold text-slate-700 text-base">{{ $item->stock }} {{ $item->unit }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block">Batas Minimum Stok</span>
                    <span class="font-medium text-slate-700 text-base">{{ $item->min_stock }} {{ $item->unit }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block">Harga Jual</span>
                    <span class="font-bold text-emerald-600 text-base">Rp {{ number_format($item->selling_price, 0, ',', '.') }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block">Harga Beli</span>
                    <span class="font-medium text-slate-600 text-base">Rp {{ $item->buying_price ? number_format($item->buying_price, 0, ',', '.') : '-' }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block">Berat / Ukuran</span>
                    <span class="font-medium text-slate-700">{{ $item->weight ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block">Lokasi Penyimpanan</span>
                    <span class="font-medium text-slate-700">{{ $item->location ?? '-' }}</span>
                </div>
            </div>

            <hr class="border-slate-100">

            <div>
                <span class="text-slate-400 text-sm block mb-1">Deskripsi</span>
                <p class="text-sm text-slate-600 bg-slate-50 p-3 rounded-lg border border-slate-100">{{ $item->description ?? 'Tidak ada deskripsi tambahan.' }}</p>
            </div>
            
            <div class="pt-4 flex gap-2">
                <a href="{{ route('items.edit', $item->id) }}" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-lg text-sm font-medium transition-colors">
                    Edit Data Barang
                </a>
            </div>
        </div>
    </div>
</div>
@endsection