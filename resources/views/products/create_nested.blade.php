@extends('template')
@section('title', 'Tambah Produk')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Tambah Produk ke: <strong>{{ $category->name }}</strong></h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('categories.products.store', $category->id) }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="fw-bold">Nama Produk</label>
                            <input type="text" name="name" class="form-control" placeholder="Contoh: Laptop Gaming" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Harga (Rp)</label>
                                <input type="number" name="price" class="form-control" placeholder="10000000" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Stok</label>
                                <input type="number" name="stock" class="form-control" placeholder="10" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="fw-bold">Deskripsi</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Masukkan deskripsi produk..."></textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <button class="btn btn-success">Simpan Produk</button>
                            <a href="{{ route('categories.show', $category->id) }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection