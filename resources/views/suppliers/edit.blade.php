@extends('layouts.app')

@section('content')

<div class="container">

<div class="card shadow">

<div class="card-header">
<h4>Edit Supplier</h4>
</div>

<div class="card-body">

<form action="{{ route('suppliers.update',$supplier) }}" method="POST">

@csrf
@method('PUT')

<div class="mb-3">
<label>Nama Supplier</label>
<input type="text" name="nama" class="form-control"
value="{{ $supplier->nama }}">
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control"
value="{{ $supplier->email }}">
</div>

<div class="mb-3">
<label>Telepon</label>
<input type="text" name="telepon" class="form-control"
value="{{ $supplier->telepon }}">
</div>

<div class="mb-3">
<label>Alamat</label>
<textarea name="alamat" class="form-control">{{ $supplier->alamat }}</textarea>
</div>

<button class="btn btn-success">
Update
</button>

<a href="{{ route('suppliers.index') }}" class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</div>

</div>

@endsection