<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Clothing Store Catalogue</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">

            <a class="navbar-brand" href="{{ route('products.index') }}">
                StyleShop
            </a>

            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('products.index') }}">
                    Products
                </a>

                <a class="nav-link" href="{{ route('brands.index') }}">
                    Brands
                </a>

                <a class="nav-link" href="{{ route('categories.index') }}">
                    Categories
                </a>

                <a class="nav-link" href="{{ route('wishlist.index') }}">
                    Wishlist ({{ count(session('wishlist', [])) }})
                </a>
            </div>

        </div>
    </nav>

    <!-- Page Content -->
    <div class="container mt-5">

        @if(session('message'))
            <div class="alert alert-success">
                {{ session('message') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
