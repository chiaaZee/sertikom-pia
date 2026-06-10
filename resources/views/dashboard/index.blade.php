@extends('layouts.app')

@section('content')
    <div x-data="{ openDeleteModal: false, deleteActionUrl: '', itemName: '' }">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Stok Dashboard</h1>
                <p class="text-sm text-slate-500">Manajemen stok makanan beku Frozeria.</p>
            </div>
            <a href="{{ route('items.create') }}"
                class="inline-flex items-center justify-center px-4 py-2.5 bg-emerald-600 text-white font-medium text-sm rounded-xl shadow-sm hover:bg-emerald-700 transition">
                + Tambah Barang
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="p-5 bg-white rounded-xl border border-slate-200/60 shadow-sm flex flex-col">
                <span class="text-sm font-medium text-slate-500 mb-2">Total barang</span>
                <span class="text-3xl font-bold text-slate-800">{{ $totalItems }}</span>
            </div>

            <div class="p-5 bg-white rounded-xl border border-slate-200/60 shadow-sm flex flex-col">
                <span class="text-sm font-medium text-slate-500 mb-2">Total kategori</span>
                <span class="text-3xl font-bold text-slate-800">{{ $categories->count() }}</span>
            </div>

            <div class="p-5 bg-white rounded-xl border border-slate-200/60 shadow-sm flex flex-col">
                <span class="text-sm font-medium text-slate-500 mb-2">Stok menipis</span>
                <span class="text-3xl font-bold text-amber-600">{{ $lowStock }}</span>
            </div>

            <div class="p-5 bg-white rounded-xl border border-slate-200/60 shadow-sm flex flex-col">
                <span class="text-sm font-medium text-slate-500 mb-2">Stok habis</span>
                <span class="text-3xl font-bold text-red-600">{{ $outOfStock }}</span>
            </div>
        </div>

        <div>
            <form id="filter-form" action="{{ url('/') }}" method="GET" class="mb-6 flex flex-col sm:flex-row gap-4 p-4 bg-white rounded-xl border border-slate-200/60 shadow-sm">
                <div class="flex-1">
                    <input type="text" name="search" id="search-input" value="{{ request('search') }}" placeholder="Cari nama barang..." class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all outline-none">
                </div>
                <div class="sm:w-64">
                    <select name="category_id" id="category-select" onchange="document.getElementById('filter-form').submit();" class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all outline-none bg-white">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600 uppercase tracking-wider">
                            <th class="px-6 py-4">Nama Barang</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4">Stok</th>
                            <th class="px-6 py-4">Harga Jual</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-sm">
                        @forelse($items as $item)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-4 font-medium text-slate-900">{{ $item->name }}</td>
                                <td class="px-6 py-4 text-slate-500">{{ $item->category->name ?? 'Tanpa Kategori' }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 rounded-md text-xs font-semibold 
                                        {{ $item->stock == 0 ? 'bg-rose-50 text-rose-700' : ($item->stock < ($item->min_stock ?? 20) ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700') }}">
                                        {{ $item->stock }} {{ $item->unit }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-600">Rp {{ number_format($item->selling_price, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <a href="{{ route('items.show', $item->id) }}" class="text-emerald-600 hover:text-emerald-800 font-medium">Detail</a>
                                    <a href="{{ route('items.edit', $item->id) }}" class="text-amber-600 hover:text-amber-800 font-medium">Edit</a>
                                    
                                    <button type="button" 
                                            @click="itemName = '{{ $item->name }}'; deleteActionUrl = '{{ route('items.destroy', $item->id) }}'; openDeleteModal = true"
                                            class="text-rose-600 hover:text-rose-800 font-medium">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-slate-400">Data barang tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4 flex flex-col md:flex-row justify-between items-center text-sm text-slate-500 px-2">
            <div class="mb-4 md:mb-0">
                Menampilkan {{ $items->firstItem() ?? 0 }}-{{ $items->lastItem() ?? 0 }} dari {{ $items->total() }} barang
            </div>
            <div class="pagination-container">
                {{ $items->links() }}
            </div>
        </div>

        <div x-show="openDeleteModal" style="display: none;" class="fixed inset-0 z-50">
            <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" x-transition.opacity @click="openDeleteModal = false"></div>

            <div class="flex items-center justify-center min-h-screen px-4 relative pointer-events-none">
                <div x-show="openDeleteModal" x-transition 
                     class="bg-white rounded-xl shadow-xl max-w-sm w-full p-6 text-center pointer-events-auto">
                    
                    <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-rose-50 text-rose-600 mb-4">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>

                    <h3 class="text-lg font-bold text-slate-800 mb-2">Hapus Barang?</h3>
                    <p class="text-sm text-slate-500 mb-6">Apakah Anda yakin ingin menghapus <span class="font-bold text-slate-800" x-text="itemName"></span>? Data akan terhapus secara permanen.</p>

                    <form :action="deleteActionUrl" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="flex justify-center gap-3">
                            <button type="button" @click="openDeleteModal = false" 
                                    class="w-full px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-medium transition-colors">
                                Batal
                            </button>
                            <button type="submit" 
                                    class="w-full px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-lg text-sm font-medium transition-colors shadow-sm">
                                Ya, Hapus!
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>

    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({ icon: 'success', title: 'Berhasil!', text: "{{ session('success') }}", timer: 2000, showConfirmButton: false });
            });
        </script>
    @endif

    @if(session('deleted'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({ icon: 'success', title: 'Dihapus!', text: "{{ session('deleted') }}", timer: 2000, showConfirmButton: false });
            });
        </script>
    @endif
@endsection