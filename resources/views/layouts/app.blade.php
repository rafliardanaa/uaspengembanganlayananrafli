<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            E-Commerce
        </a>

        <a href="{{ route('categories.index') }}" class="btn btn-light">
            Kategori
        </a>

        <a href="{{ route('products.index') }}" class="btn btn-light">
            produk
        </a>
          <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-danger">
                    Logout
                </button>
            </form>
    </div>
</nav>

<div class="container mt-4">

    @yield('content')

</div>

</body>
</html>