@extends('layouts.app')

@section('content')
<h2>Detail Barang</h2>
<ul class="list-group">
    <li class="list-group-item"><strong>Nama:</strong> {{ $product->nama_barang }}</li>
    <li class="list-group-item"><strong>Harga:</strong> Rp {{ number_format($product->harga,0,',','.') }}</li>
    <li class="list-group-item"><strong>Stok:</strong> {{ $product->stok }}</li>
</ul>
<a href="{{ route('products.index') }}" class="btn btn-secondary mt-3">Kembali</a>
@endsection
