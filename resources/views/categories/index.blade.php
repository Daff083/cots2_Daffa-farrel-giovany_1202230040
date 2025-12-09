@extends('template')
@section('title', 'Daftar Kategori')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Manajemen Kategori</h3>
        <a href="{{ route('categories.create') }}" class="btn btn-primary shadow-sm">+ Tambah Kategori</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
    @endif
    
    <div class="card shadow-sm border-0">
        <div class="card-body">
            @if($categories->isEmpty())
                <p class="text-center text-muted my-3">Belum ada kategori.</p>
            @else
                <div class="list-group">
                    @foreach($categories as $cat)
                    <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-center p-3">
                        <span class="fw-bold fs-5">{{ $cat->name }}</span>
                        <div class="btn-group">
                            <a href="{{ route('categories.show', $cat->id) }}" class="btn btn-info btn-sm text-white">Lihat Produk</a>
                            <a href="{{ route('categories.edit', $cat->id) }}" class="btn btn-warning btn-sm text-white">Edit</a>
                            <form action="{{ route('categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini beserta isinya?')" style="display:inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm rounded-0 rounded-end">Hapus</button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
    
    <div class="mt-3">
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali ke Daftar Produk</a>
    </div>
</div>
@endsection