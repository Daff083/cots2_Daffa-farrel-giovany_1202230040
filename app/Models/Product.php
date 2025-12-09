<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Isi atribut yang dapat diisi secara massal   
    protected $fillable = ['category_id', 'name', 'price', 'stock', 'description'];

    // Relasi many-to-one dengan Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}