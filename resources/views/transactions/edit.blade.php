@extends('layouts.app')

@section('content')

<div class="container">

<div class="card shadow">

<div class="card-header">
Edit Transaksi
</div>

<div class="card-body">

<form action="{{ route('transactions.update',$transaction) }}"
method="POST">

@csrf
@method('PUT')

<div class="mb-3">

<label>Produk</label>

<select name="product_id"
class="form-select">

@foreach($products as $product)

<option
value="{{ $product->id }}"
{{ $transaction->product_id==$product->id?'selected':'' }}>

{{ $product->name }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Jumlah</label>

<input type="number"
name="jumlah"
value="{{ $transaction->jumlah }}"
class="form-control">

</div>

<div class="mb-3">

<label>Harga</label>

<input type="number"
name="harga"
value="{{ $transaction->harga }}"
class="form-control">

</div>

<div class="mb-3">

<label>Tanggal</label>

<input type="date"
name="tanggal"
value="{{ $transaction->tanggal->format('Y-m-d') }}"
class="form-control">

</div>

<button class="btn btn-success">
Update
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