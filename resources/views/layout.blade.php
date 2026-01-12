<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

    <link rel="stylesheet" href="{{ asset('css/mystyle.css') }}">
</head>

<body>

    <div class="container-fluid">

        <!-- Header -->
        <div class="row">
            <div class="col-12 bg-primary text-white p-4">
                <h1 class="text-center">Admin Dashboard Perfume</h1>
            </div>
        </div>

        <!-- Body -->
        <div class="row min-vh-100">

            <!-- Sidebar -->
            <div class="col-lg-2 bg-info text-white p-3">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('allorder') }}">ALL ORDERS</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('addcustomer') }}">ADD CUSTOMER</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('showcustomer') }}">SHOW CUSTOMER</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('products.create') }}">ADD PRODUCT</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('products.index') }}">SHOW PRODUCT</a>
                    </li>
                </ul>
            </div>

            <!-- Content -->
            <div class="col-lg-10 bg-light p-4">
                @yield('content')
            </div>

        </div>

        <!-- Footer -->
        <div class="row">
            <div class="col-12 bg-dark text-white p-2 text-center">
                <h5 class="mb-0">Footer</h5>
            </div>
        </div>

    </div>

</body>

</html>