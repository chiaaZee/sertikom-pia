<div x-data="{ showModal: false, showDeleteModal: false, deleteId: null }" 
     @category-saved.window="showModal = false; Swal.fire({icon: 'success', title: 'Berhasil!', text: $event.detail.text, timer: 2000, showConfirmButton: false})"
     @category-deleted.window="showDeleteModal = false; Swal.fire({icon: 'success', title: 'Dihapus!', text: 'Kategori berhasil dihapus.', timer: 2000, showConfirmButton: false})">
    
    <div class="max-w-6xl mx-auto">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Kelola Kategori</h1>
                <p class="text-sm text-slate-500 mt-1">Uruskan kategori produk makanan sejuk beku anda</p>
            </div>
            
            <button wire:click="resetForm" @click="showModal = true" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg flex items-center gap-2 transition-colors shadow-sm">
                + Tambah Kategori
            </button>
        </div>

        <div class="mb-6 p-4 bg-white rounded-xl border border-slate-200/60 shadow-sm">
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>

                <input
                    type="text"
                    wire:model.live="search"
                    placeholder="Cari nama atau deskripsi kategori..."
                    class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all outline-none"
                >
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200/60 shadow-sm overflow-hidden relative">
            <div wire:loading.class="opacity-50" class="transition-opacity duration-200">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase">
                                <th class="px-6 py-4 w-16 text-center">No</th>
                                <th class="px-6 py-4">Nama Kategori</th>
                                <th class="px-6 py-4">Deskripsi</th>
                                <th class="px-6 py-4 w-32 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                            @forelse($categories as $index => $category)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4 text-center font-medium">{{ $categories->firstItem() + $index }}</td>
                                <td class="px-6 py-4 font-semibold">{{ $category->name }}</td>
                                <td class="px-6 py-4 text-slate-500">{{ $category->description ?? '-' }}</td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        <button wire:click="editCategory({{ $category->id }})" @click="showModal = true" class="px-2.5 py-1.5 bg-amber-50 text-amber-700 rounded-md text-xs font-medium border border-amber-200/40 hover:bg-amber-100 transition-colors">
                                            Edit
                                        </button>
                                        
                                        <button type="button" 
                                                @click="deleteId = {{ $category->id }}; showDeleteModal = true"
                                                class="px-2.5 py-1.5 bg-rose-50 text-rose-700 rounded-md text-xs font-medium border border-rose-200/40 hover:bg-rose-100 transition-colors">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-slate-400">Tidak ada kategori yang ditemukan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-4">
            {{ $categories->links() }}
        </div>
    </div>

    <div x-show="showModal" style="display: none;" class="fixed inset-0 z-50">
        <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" x-transition.opacity @click="showModal = false"></div>

        <div class="flex items-center justify-center min-h-screen px-4">
            <div x-show="showModal" x-transition class="relative bg-white rounded-xl shadow-xl max-w-md w-full p-6">
                <div class="flex justify-between items-center mb-4 pb-3 border-b border-slate-100">
                    <h3 class="text-lg font-bold text-slate-800">
                        {{ $categoryId ? 'Edit Kategori' : 'Tambah Kategori Baru' }}
                    </h3>
                    <button @click="showModal = false" class="text-slate-400 hover:text-rose-500">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <form wire:submit.prevent="saveCategory">
                    <div class="space-y-4 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Kategori *</label>
                            <input type="text" wire:model="name" required class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-emerald-500 outline-none text-sm">
                            @error('name') <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi (Opsional)</label>
                            <textarea wire:model="description" rows="3" class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-emerald-500 outline-none text-sm"></textarea>
                            @error('description') <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button" @click="showModal = false" class="px-4 py-2 bg-white border border-slate-200 rounded-lg text-slate-700 text-sm">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium text-sm disabled:opacity-50" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="saveCategory">Simpan Kategori</span>
                            <span wire:loading wire:target="saveCategory">Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div x-show="showDeleteModal" style="display: none;" class="fixed inset-0 z-50">
        <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" x-transition.opacity @click="showDeleteModal = false"></div>

        <div class="flex items-center justify-center min-h-screen px-4 relative pointer-events-none">
            <div x-show="showDeleteModal" x-transition 
                 class="bg-white rounded-xl shadow-xl max-w-sm w-full p-6 text-center pointer-events-auto">
                
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-rose-50 text-rose-600 mb-4">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>

                <h3 class="text-lg font-bold text-slate-800 mb-2">Apakah Anda yakin?</h3>
                <p class="text-sm text-slate-500 mb-6">Data barang dengan kategori ini akan dikosongkan. Tindakan ini tidak dapat dibatalkan.</p>

                <div class="flex justify-center gap-3">
                    <button type="button" @click="showDeleteModal = false" 
                            class="w-full px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-medium transition-colors">
                        Batal
                    </button>
                    <button type="button" @click="$wire.deleteCategory(deleteId)" 
                            class="w-full px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-lg text-sm font-medium transition-colors shadow-sm">
                        Ya, Hapus!
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>