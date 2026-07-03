@extends('layouts.app')

@section('content')

<div class="container">

<div class="card shadow">

<div class="card-header">
<h4>Tambah Supplier</h4>
</div>

<div class="card-body">

<form action="{{ route('suppliers.store') }}" method="POST">

@csrf

<div class="mb-3">
<label>Nama Supplier</label>
<input type="text" name="nama" class="form-control" required>
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Telepon</label>
<input type="text" name="telepon" class="form-control" required>
</div>

<div class="mb-3">
<label>Alamat</label>
<textarea name="alamat" class="form-control" rows="3"></textarea>
</div>

<button class="btn btn-primary">
Simpan
</button>

<a href="{{ route('suppliers.index') }}" class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</div>

</div>

@endsection