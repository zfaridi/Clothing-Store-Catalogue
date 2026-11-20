
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Clothing Store Catalogue</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('products.index') }}">
                Clothing Store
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
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <div class="container mt-5">
        @yield('content')
    </div>

</body>
</html>
