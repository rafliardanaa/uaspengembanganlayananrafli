@extends('layouts.app')

@section('content')

<div class="container">

@if(session('success'))
<div class="alert alert-success">
{{ session('success') }}
</div>
@endif

<div class="card shadow">

<div class="card-header d-flex justify-content-between">

<h4>Data Transaksi</h4>

<a href="{{ route('transactions.create') }}" class="btn btn-primary">
Tambah Transaksi
</a>

</div>

<div class="card-body">

<table class="table table-bordered">

<thead>

<tr>
<th>No</th>
<th>Produk</th>
<th>Jumlah</th>
<th>Harga</th>
<th>Total</th>
<th>Tanggal</th>
<th>Aksi</th>
</tr>

</thead>

<tbody>

@forelse($transactions as $trx)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $trx->product->name }}</td>

<td>{{ $trx->jumlah }}</td>

<td>Rp {{ number_format($trx->harga,0,',','.') }}</td>

<td>Rp {{ number_format($trx->total,0,',','.') }}</td>

<td>{{ $trx->tanggal->format('d-m-Y') }}</td>

<td>

<a href="{{ route('transactions.edit',$trx) }}"
class="btn btn-warning btn-sm">
Edit
</a>

<form action="{{ route('transactions.destroy',$trx) }}"
method="POST"
class="d-inline">

@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm"
onclick="return confirm('Yakin?')">
Hapus
</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="7" class="text-center">
Belum ada data
</td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

</div>

@endsection