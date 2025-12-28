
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
    <h4 class="mb-3 text-danger">Flat Cost Details</h4>

    <table class="table table-bordered">
        <tr><th>Customer Name</th><td>{{ $costSheet->full_name }}</td></tr>
        <tr><th>Mobile</th><td>{{ $costSheet->mobile_number }}</td></tr>
        <tr><th>Email</th><td>{{ $costSheet->email }}</td></tr>
        <tr><th>Flat No</th><td>{{ $costSheet->flat_num }}</td></tr>

        <tr class="table-secondary"><th colspan="2">Flat Details</th></tr>
        <tr><th>Type</th><td>{{ $costSheet->type }}</td></tr>
        <tr><th>Area</th><td>{{ $costSheet->area }} sq.ft</td></tr>
        <tr><th>Rate</th><td>₹ {{ number_format($costSheet->rate, 2) }}</td></tr>

        <tr class="table-secondary"><th colspan="2">Charges</th></tr>
        <tr><th>Agreement Cost</th><td>₹ {{ number_format($costSheet->agreement_cost, 2) }}</td></tr>
        <tr><th>MSEB</th><td>₹ {{ number_format($costSheet->mseb, 2) }}</td></tr>
        <tr><th>GST</th><td>₹ {{ number_format($costSheet->gst, 2) }}</td></tr>

        <tr class="table-success fw-bold">
            <th>Total Cost</th>
            <td>₹ {{ number_format($costSheet->total_cost, 2) }}</td>
        </tr>

        <tr>
            <a href="{{ route('details.pdf', $costSheet->id) }}"
   target="_blank"
   class="btn btn-danger">
    View PDF
</a>

        </tr>
    </table>


   
</div>


