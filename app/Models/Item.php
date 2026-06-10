<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    // Kolom-kolom yang boleh diisi datanya
    protected $fillable = [
        'name', 'category_id', 'unit', 'stock', 'min_stock', 
        'selling_price', 'buying_price', 'weight', 'location', 
        'description', 'photo'
    ];
    
    // Relasi: Setiap Barang (Item) dimiliki oleh satu Kategori
    public function category() {
        return $this->belongsTo(Category::class);
    }
}