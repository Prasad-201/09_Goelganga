
<html>
<head>
    
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<style>
    .btn-secondary{
        background-color: rgba(0,0,0,0.4);
    }
    
</style>
</head>

<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container-fluid">

        <a class="navbar-brand" href="#">
            GoelGanga
        </a>

        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#mainNavbar" aria-controls="mainNavbar"
                aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar Links -->
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="/">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/contact">Contact</a>
                </li>
            </ul>
        </div>

    </div>
</nav>


<div class="container">
    <h4 class="mb-3">Flat Cost Sheets</h4>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Customer</th>
                <th>Mobile</th>
                <th>Flat No</th>
                <th>Total Cost</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($costSheets as $sheet)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $sheet->full_name }}</td>
                    <td>{{ $sheet->mobile_number }}</td>
                    <td>{{ $sheet->flat_num }}</td>
                    <td>₹ {{ number_format($sheet->total_cost, 2) }}</td>
                    <td>
                        <a href="{{ url('/details', $sheet->id) }}"
                           class="btn btn-sm btn-primary">
                           View
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No records found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>


