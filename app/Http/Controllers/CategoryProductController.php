<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryProductController extends Controller
{
    // Menampilkan form untuk menambahkan Produk ke Kategori tertentu
    public function create(Category $category)
    {
        return view('products.create_nested', compact('category'));
    }

    // Menyimpan Produk ke Kategori tersebut
    public function store(Request $request, Category $category)
    {
            // Hapus format ribuan pada harga jika ada
        if($request->has('price')){
             $request->merge(['price' => str_replace('.', '', $request->price)]);
        }
// Validasi input produk
        $validated = $request->validate([
            'name' => 'required|min:3',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string'
        ]);

       // Gunakan relasi untuk membuat produk baru di kategori ini
        $category->products()->create($validated);

        return redirect()->route('categories.show', $category->id)->with('success', 'Produk berhasil ditambahkan ke kategori ' . $category->name);
    }
}