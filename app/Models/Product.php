<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// import Model
class Product extends Model
{
    use HasFactory;

    // Tambahkan baris ini untuk mengizinkan input data ke kolom name dan price
    protected $fillable = ['name', 'price'];
}