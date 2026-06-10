@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    
    <div class="bg-white p-6 md:p-8 rounded-2xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-bold text-slate-900 mb-6">📖 Panduan Penggunaan Sistem</h2>
        
        <div class="space-y-6">
            <div>
                <h4 class="font-semibold text-slate-800 mb-2">1. Cara Menambah Barang Baru</h4>
                <ul class="list-disc pl-5 text-sm text-slate-600 space-y-1">
                    <li>Buka halaman Dashboard, klik tombol <strong>+ Tambah Barang</strong> di pojok kanan atas[cite: 199].</li>
                    <li>Isi formulir dengan lengkap (Kategori, Nama, Stok, Harga, Lokasi, dsb)[cite: 202].</li>
                    <li>Klik <strong>Simpan Barang</strong> untuk mendaftarkannya ke sistem[cite: 203].</li>
                </ul>
            </div>

            <div>
                <h4 class="font-semibold text-slate-800 mb-2">2. Cara Update Stok Barang Masuk</h4>
                <ul class="list-disc pl-5 text-sm text-slate-600 space-y-1">
                    <li>Cari barang yang ingin diubah melalui bilah pencarian di Dashboard[cite: 206].</li>
                    <li>Klik tombol <strong>Edit</strong> pada baris barang tersebut[cite: 208].</li>
                    <li>Ubah nilai jumlah stok sesuai kondisi terbaru lalu klik <strong>Simpan</strong>[cite: 209].</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="bg-slate-900 text-slate-100 p-6 md:p-8 rounded-2xl shadow-md">
        <h3 class="text-lg font-bold text-emerald-400 mb-4 border-b border-slate-800 pb-2">📦 Identitas Pengembang Aplikasi</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-slate-300">
            <div>
                <p class="text-xs text-slate-500 uppercase tracking-wider">Nama Lengkap</p>
                <p class="font-medium text-white text-base mt-0.5">[Nama Anda]</p>
            </div>
            <div>
                <p class="text-xs text-slate-500 uppercase tracking-wider">NIM</p>
                <p class="font-medium text-white text-base mt-0.5">[NIM Anda]</p>
            </div>
            <div>
                <p class="text-xs text-slate-500 uppercase tracking-wider">Kelas / Jurusan</p>
                <p class="font-medium text-slate-200 mt-0.5">TI - Jurusan Teknologi Informasi [cite: 7]</p>
            </div>
            <div>
                <p class="text-xs text-slate-500 uppercase tracking-wider">Kontak & Email</p>
                <p class="font-medium text-slate-200 mt-0.5">youremail@student.polinema.ac.id</p>
            </div>
        </div>
    </div>

</div>
@endsection