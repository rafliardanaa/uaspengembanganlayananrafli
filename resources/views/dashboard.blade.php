@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Dashboard E-Commerce</h2>
            <p class="text-muted mb-0">
                Selamat Datang, {{ Auth::user()->name }}
            </p>
        </div>

        <div>
            <span class="badge bg-primary fs-6">
                {{ date('d F Y') }}
            </span>
        </div>
    </div>

    {{-- Statistik --}}
    <div class="row">

        <div class="col-lg-2 col-md-4 mb-3">
            <div class="card bg-primary text-white shadow">
                <div class="card-body text-center">
                    <h6>Total User</h6>
                    <h2>{{ $totalUsers }}</h2>
                </div>
            </div>
        </div>

        <div class="col-lg-2 col-md-4 mb-3">
            <div class="card bg-success text-white shadow">
                <div class="card-body text-center">
                    <h6>Kategori</h6>
                    <h2>{{ $totalCategories }}</h2>
                </div>
            </div>
        </div>

        <div class="col-lg-2 col-md-4 mb-3">
            <div class="card bg-warning text-dark shadow">
                <div class="card-body text-center">
                    <h6>Produk</h6>
                    <h2>{{ $totalProducts }}</h2>
                </div>
            </div>
        </div>

        <div class="col-lg-2 col-md-4 mb-3">
            <div class="card bg-danger text-white shadow">
                <div class="card-body text-center">
                    <h6>Supplier</h6>
                    <h2>{{ $totalSuppliers }}</h2>
                </div>
            </div>
        </div>

        <div class="col-lg-2 col-md-4 mb-3">
            <div class="card bg-dark text-white shadow">
                <div class="card-body text-center">
                    <h6>Transaksi</h6>
                    <h2>{{ $totalTransactions }}</h2>
                </div>
            </div>
        </div>

    </div>

    {{-- Menu --}}
    <div class="row mt-4">

        <div class="col-md-3 mb-3">

            <div class="card shadow h-100">

                <div class="card-body text-center">

                    <h5>Kategori</h5>

                    <p class="text-muted">
                        Kelola data kategori produk.
                    </p>

                    <a href="{{ route('categories.index') }}"
                       class="btn btn-primary w-100">
                        Kelola
                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="card shadow h-100">

                <div class="card-body text-center">

                    <h5>Produk</h5>

                    <p class="text-muted">
                        Kelola seluruh produk.
                    </p>

                    <a href="{{ route('products.index') }}"
                       class="btn btn-success w-100">
                        Kelola
                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="card shadow h-100">

                <div class="card-body text-center">

                    <h5>Supplier</h5>

                    <p class="text-muted">
                        Kelola data supplier.
                    </p>

                    <a href="{{ route('suppliers.index') }}"
                       class="btn btn-warning w-100">
                        Kelola
                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="card shadow h-100">

                <div class="card-body text-center">

                    <h5>Transaksi</h5>

                    <p class="text-muted">
                        Kelola transaksi penjualan.
                    </p>

                    <a href="{{ route('transactions.index') }}"
                       class="btn btn-danger w-100">
                        Kelola
                    </a>

                </div>

            </div>

        </div>

    </div>

    <div class="row mt-4">

        {{-- Produk Terbaru --}}
        <div class="col-lg-6">

            <div class="card shadow">

                <div class="card-header bg-success text-white">
                    Produk Terbaru
                </div>

                <div class="card-body">

                    <table class="table table-striped">

                        <thead>

                        <tr>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                        </tr>

                        </thead>

                        <tbody>

                        @forelse($products as $product)

                        <tr>

                            <td>{{ $product->name }}</td>

                            <td>{{ $product->category->name ?? '-' }}</td>

                            <td>
                                Rp {{ number_format($product->price,0,',','.') }}
                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="3" class="text-center">
                                Tidak ada data.
                            </td>

                        </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        {{-- Transaksi --}}
        <div class="col-lg-6">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">
                    Transaksi Terbaru
                </div>

                <div class="card-body">

                    <table class="table table-striped">

                        <thead>

                        <tr>

                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th>Total</th>

                        </tr>

                        </thead>

                        <tbody>

                        @forelse($transactions as $trx)

                        <tr>

                            <td>{{ $trx->product->name ?? '-' }}</td>

                            <td>{{ $trx->jumlah }}</td>

                            <td>

                                Rp {{ number_format($trx->total,0,',','.') }}

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="3" class="text-center">

                                Belum ada transaksi.

                            </td>

                        </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

    {{-- Informasi --}}
    <div class="card shadow mt-4">

        <div class="card-header bg-dark text-white">

            Informasi Sistem

        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th width="250">Nama Aplikasi</th>
                    <td>Sistem E-Commerce</td>
                </tr>

                <tr>
                    <th>Framework</th>
                    <td>Laravel 13</td>
                </tr>

                <tr>
                    <th>Database</th>
                    <td>MySQL (Laragon)</td>
                </tr>

                <tr>
                    <th>Authentication</th>
                    <td>Laravel Breeze</td>
                </tr>

                <tr>
                    <th>Fitur</th>
                    <td>
                        Dashboard, Login, CRUD Kategori,
                        CRUD Produk, CRUD Supplier,
                        CRUD Transaksi
                    </td>
                </tr>

            </table>

        </div>

    </div>

</div>

@endsection