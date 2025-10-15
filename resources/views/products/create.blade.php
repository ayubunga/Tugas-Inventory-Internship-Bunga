@extends('layouts.app')

@section('content')
<h2>Tambah Barang</h2>
<form action="{{ route('products.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Nama Barang</label>
        <input type="text" name="nama_barang" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Stok</label>
        <input type="number" name="stok" class="form-control" required>
    </div>

    {{-- Dropdown kategori --}}
    <div class="mb-3">
        <label for="category_id">Kategori</label>
        <select name="category_id" id="category_id" class="form-control" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->nama_kategori }}</option>
            @endforeach
        </select>
    </div>

    <div class="d-flex">
    <a href="{{ route('products.index') }}" class="btn btn-secondary me-2">Back</a>
    <button type="submit" class="btn btn-success">Simpan</button>
    </div>
</form>
@endsection
