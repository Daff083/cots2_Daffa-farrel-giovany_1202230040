@extends('template')
@section('title', 'Detail Kategori')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Kategori: {{ $category->name }}</h3>
        <a href="{{ route('categories.products.create', $category->id) }}" class="btn btn-success shadow-sm">
            + Tambah Produk ke Kategori Ini
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-header bg-secondary text-white">Daftar Produk di {{ $category->name }}</div>
        <div class="card-body">
            @if($category->products->isEmpty())
                <p class="text-center text-muted my-3">Belum ada produk di kategori ini.</p>
            @else
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($category->products as $product)
                        <tr>
                            <td>{{ $product->name }}</td>
                            <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td>{{ $product->stock }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
    <a href="{{ route('categories.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection