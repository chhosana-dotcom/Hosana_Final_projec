<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Hosana Pharmacy System')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            padding-top: 56px;
        }
        .navbar-brand {
            font-weight: bold;
        }
        .card {
            margin-bottom: 20px;
        }
        .btn-action {
            margin-right: 5px;
        }
        .alert {
            margin-top: 20px;
        }
        table {
            font-size: 0.9rem;
        }
        .form-section {
            max-width: 600px;
            margin: 30px auto;
        }
    </style>
    @yield('extra-css')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">Hosana Pharmacy System</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('items.index') }}">Items</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('staff.index') }}">Staff</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('requisitions.index') }}">Requisitions</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('pharmacists.index') }}">Pharmacists</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('prescriptions.index') }}">Prescriptions</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('patients.index') }}">Patients</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container mt-4">
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Validation Errors:</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('extra-js')
</body>
</html>
