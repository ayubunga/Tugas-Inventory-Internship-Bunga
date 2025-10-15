@extends('layouts.app')

@section('content')
<h2>Daftar Barang</h2>

<div class="d-flex justify-content-between mb-3">
    <a href="{{ route('products.create') }}" class="btn btn-primary">Tambah Barang</a>
    
    <form action="{{ route('products.index') }}" method="GET" class="d-flex">
        <input type="text" name="search" class="form-control me-2" 
               placeholder="Cari barang..." value="{{ request('search') }}">
        <button type="submit" class="btn btn-outline-secondary">Search</button>
    </form>
</div>

<table class="table table-bordered">
    <tr>
        <th>No</th> 
        <th>Nama Barang</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Kategori</th>
        <th>Aksi</th>
    </tr>
    @forelse($products as $p)
    <tr>
        {{-- Nomor urut + support pagination --}}
        <td>{{ ($products->currentPage() - 1) * $products->perPage() + $loop->iteration }}</td>

        <td>{{ $p->nama_barang }}</td>
        <td>Rp {{ number_format($p->harga,0,',','.') }}</td>
        <td>{{ $p->stok }}</td>
        <td>{{ $p->category->nama_kategori }}</td>
        <td>
            <a href="{{ route('products.show', $p->id) }}" class="btn btn-info btn-sm">Detail</a>
            <a href="{{ route('products.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('products.destroy', $p->id) }}" method="POST" class="d-inline delete-form">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
            </form>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="6" class="text-center">Data tidak ditemukan</td>
    </tr>
    @endforelse
</table>

{{ $products->links() }}
@endsection
