@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h3>Data Kategori</h3>

        <div>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                ← Dashboard
            </a>

            <a href="{{ route('categories.create') }}" class="btn btn-primary">
                + Tambah Kategori
            </a>
        </div>

    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th width="180">Aksi</th>
            </tr>
        </thead>

        <tbody>

        @forelse($categories as $category)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>{{ $category->name }}</td>

            <td>{{ $category->description }}</td>

            <td>

                <a href="{{ route('categories.edit',$category->id) }}" class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('categories.destroy',$category->id) }}" method="POST" style="display:inline">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin ingin menghapus kategori?')">

                        Hapus

                    </button>

                </form>

            </td>

        </tr>

        @empty

        <tr>

            <td colspan="4" class="text-center">

                Belum ada data kategori

            </td>

        </tr>

        @endforelse

        </tbody>

    </table>

</div>

@endsection