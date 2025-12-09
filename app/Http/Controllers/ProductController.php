<?php
namespace App\Http\Controllers;
use App\Models\Product; //  import Model
use Illuminate\Http\Request;
// import Request
class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index', ['products' => $products]);
    }
//menampilkan form tambah data
    public function create()
    {
        return view('products.form', [
            'title' => 'Tambah',
            'product' => new Product(),
            'route' => route('products.store'),
            'method' => 'POST',
        ]);
    }
//menyimpan data baru
   public function store(Request $request)
{
   
    $request->merge(['price' => str_replace('.', '', $request->price)]);

    
    $validated = $request->validate([
        'name' => 'required|min:4',
        'price' => 'required|integer|min:1000000',
    ]);

    Product::create($validated);
    return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan');
}
//menampilkan form edit data
    public function edit(Product $product)
    {
        return view('products.form', [
            'title' => 'Edit',
            'product' => $product,
            'route' => route('products.update', $product),
            'method' => 'PUT',
        ]);
    }
//memperbarui data
  public function update(Request $request, Product $product)
{
   
    $request->merge(['price' => str_replace('.', '', $request->price)]);

    $validated = $request->validate([
        'name' => 'required|min:4',
        'price' => 'required|integer|min:1000000',
    ]);

    $product->update($validated);
    return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui');
}
//menghapus data
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus');
    }
}