<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // 1. MENAMPILKAN DAFTAR PRODUK (+ SEARCH)
    public function index(Request $request)
    {
        $query = Product::query();

        // Logika pencarian
        if ($request->has('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }

        $products = $query->get();

        return view('products.index', [
            'products' => $products,
            'q' => $request->q
        ]);
    }

    // 2. MENAMPILKAN FORM TAMBAH (INI YANG TADI ERROR)
    public function create()
    {
        return view('products.form', [
            'title' => 'Tambah',
            'product' => new Product(), // Kirim objek kosong
            'route' => route('products.store'),
            'method' => 'POST',
        ]);
    }

    // 3. MENYIMPAN DATA BARU
    public function store(Request $request)
    {
        // Hapus titik pada harga (misal: "10.000" jadi "10000") agar bisa disimpan sebagai angka
        if($request->has('price')){
             $request->merge(['price' => str_replace('.', '', $request->price)]);
        }

        // Validasi sesuai Soal 1
        $validated = $request->validate([
            'name' => 'required|min:3|unique:products',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string'
        ]);

        Product::create($validated);
        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan');
    }

    // 4. MENAMPILKAN FORM EDIT
    public function edit(Product $product)
    {
        return view('products.form', [
            'title' => 'Edit',
            'product' => $product, // Kirim data produk yang mau diedit
            'route' => route('products.update', $product),
            'method' => 'PUT',
        ]);
    }

    // 5. UPDATE DATA
    public function update(Request $request, Product $product)
    {
        // Hapus titik pada harga
        if($request->has('price')){
             $request->merge(['price' => str_replace('.', '', $request->price)]);
        }

        $validated = $request->validate([
            // Validasi name unik, tapi abaikan untuk produk ini sendiri
            'name' => 'required|min:3|unique:products,name,' . $product->id,
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string'
        ]);

        $product->update($validated);
        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui');
    }

    // 6. HAPUS DATA
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus');
    }
}