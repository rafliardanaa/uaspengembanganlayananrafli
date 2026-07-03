@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h3>Edit Kategori</h3>

    <form action="{{ route('categories.update', $category->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Kategori</label>

            <input
                type="text"
                name="name"
                class="form-control"
                value="{{ old('name', $category->name) }}"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>

            <textarea
                name="description"
                class="form-control"
                rows="4">{{ old('description', $category->description) }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">
            Update
        </button>

        <a href="{{ route('categories.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection