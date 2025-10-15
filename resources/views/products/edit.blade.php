@extends('layouts.app')

@section('content')
<h2>Edit Barang</h2>
<form action="{{ route('products.update', $product->id) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3">
        <label>Nama Barang</label>
        <input type="text" name="nama_barang" value="{{ $product->nama_barang }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" value="{{ $product->harga }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Stok</label>
        <input type="number" name="stok" value="{{ $product->stok }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Kategori</label>
        <select name="category_id" class="form-control" required>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" {{ $c->id == $product->category_id ? 'selected' : '' }}>
                    {{ $c->nama_kategori }}
                </option>
            @endforeach
        </select>
    </div>
    

    <div class="d-flex">
        <a href="{{ route('products.index') }}" class="btn btn-secondary me-2">Back</a>
        <button type="submit" class="btn btn-success">Update</button>
    </div>


</form>
@endsection
