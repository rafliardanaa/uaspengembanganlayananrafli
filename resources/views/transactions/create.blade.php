@extends('layouts.app')

@section('content')

<div class="container">

<div class="card shadow">

<div class="card-header">
Tambah Transaksi
</div>

<div class="card-body">

<form action="{{ route('transactions.store') }}" method="POST">

@csrf

<div class="mb-3">
<label>Produk</label>

<select name="product_id" class="form-select">

@foreach($products as $product)

<option value="{{ $product->id }}">

{{ $product->name }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Jumlah</label>

<input type="number"
name="jumlah"
id="jumlah"
class="form-control">

</div>

<div class="mb-3">

<label>Harga</label>

<input type="number"
name="harga"
id="harga"
class="form-control">

</div>

<div class="mb-3">

<label>Tanggal</label>

<input type="date"
name="tanggal"
value="{{ date('Y-m-d') }}"
class="form-control">

</div>

<button class="btn btn-primary">

Simpan

</button>

<a href="{{ route('transactions.index') }}"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

@endsection