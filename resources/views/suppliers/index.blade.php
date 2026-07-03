@extends('layouts.app')

@section('content')

<div class="container">

<div class="card shadow">

<div class="card-header d-flex justify-content-between">

<h4>Data Supplier</h4>

<a href="{{ route('dashboard') }}" class="btn btn-secondary">
← Dashboard
</a>
<a href="{{ route('suppliers.create') }}" class="btn btn-primary">
Tambah Supplier
</a>

</div>

<div class="card-body">

<table class="table table-bordered table-striped">

<thead>

<tr>

<th>No</th>

<th>Nama</th>

<th>Email</th>

<th>Telepon</th>

<th>Alamat</th>

<th width="170">Aksi</th>

</tr>

</thead>

<tbody>

@foreach($suppliers as $supplier)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $supplier->nama }}</td>

<td>{{ $supplier->email }}</td>

<td>{{ $supplier->telepon }}</td>

<td>{{ $supplier->alamat }}</td>

<td>

<a href="{{ route('suppliers.edit',$supplier) }}" class="btn btn-warning btn-sm">
Edit
</a>

<form action="{{ route('suppliers.destroy',$supplier) }}" method="POST" class="d-inline">

@csrf

@method('DELETE')

<button class="btn btn-danger btn-sm">
Hapus
</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>

</div>

@endsection