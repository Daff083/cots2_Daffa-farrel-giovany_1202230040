@extends('template')
@section('title', 'Daftar Produk')

@section('content')
<body class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-12"> @if(session('success'))
                <div class="alert alert-success border-0 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif
            
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Daftar Produk</h5>
                       <a href="{{ route('categories.index') }}" class="btn btn-light btn-sm text-primary fw-bold">
    Kelola Kategori & Produk
</a>
                </div>

                <div class="card-body">
                    <form action="{{ route('products.index') }}" method="GET" class="mb-4">
                        <div class="input-group">
                            <input type="text" name="q" class="form-control" placeholder="Cari nama produk..." value="{{ $q ?? '' }}">
                            <button class="btn btn-primary" type="submit">Cari</button>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-hover table-bordered">
                            <thead class="table-primary">
                                <tr>
                                    <th>Nama</th>
                                    <th>Harga</th>
                                    <th>Stok</th>      <th>Deskripsi</th> <th style="width: 150px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($products as $product)
                                <tr>
                                    <td class="align-middle">{{ $product->name }}</td>
                                    <td class="align-middle fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                    
                                    <td class="align-middle text-center">{{ $product->stock }}</td>
                                    <td class="align-middle">{{ $product->description }}</td>
                                    
                                    <td class="align-middle">
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-warning text-white">Edit</a>
                                            
                                            <form method="POST" action="{{ route('products.destroy', $product->id) }}" onsubmit="return confirm('Yakin hapus?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div> 
        </div>
    </div>
</body>
@endsection