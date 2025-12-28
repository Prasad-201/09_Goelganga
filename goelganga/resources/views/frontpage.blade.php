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

<div class="mb-3">
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

</div>

    <h3 class="mb-4 text-danger" >Enrollment Form</h3>

    <form id="multiStepForm" method="POST" action="/submit">
        @csrf

        <!-- STEP 1 -->
        <div class="form-step active col-md-10 offset-md-2">
            <div class="mb-3">
                <label class="form-label">Customer Name:</label>
                <input type="text" name="full_name" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Mobile Number:</label>
                <input type="text" name="mobile_number" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Flat No</label>
                <input type="text" name="flat_num" class="form-control">
            </div>

            <button type="button" class="btn btn-primary next-step">
                Next
            </button>
        </div>

        <!-- STEP 2 -->
        <div class="form-step col-md-10 offset-md-2">
            
    <h5 class="mb-3 text-danger">Flat Details</h5>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label>Type</label>
            <input type="text" name="type" class="form-control" placeholder="1 BHK">
        </div>

        <div class="col-md-4 mb-3">
            <label>Area (sq.ft)</label>
            <input type="number" name="area" class="form-control">
        </div>

        <div class="col-md-4 mb-3">
            <label>Rate</label>
            <input type="number" name="rate" class="form-control">
        </div>
    </div>

    <div class="mb-2 col-md-6">
        <label>Carpet Area</label>
        <input type="number" step="0.01" name="carpet_area" class="form-control">
    </div>

    <button type="button" class="mt-3 btn btn-secondary prev-step">Back</button>
    <button type="button" class="mt-3 btn btn-primary next-step">Next</button>
</div>

        

        <!-- STEP 3 -->
        <div class="form-step">
    <h5 class="mb-3 text-danger">Developer Charges</h5>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Agreement Cost</label>
            <input type="number" name="agreement_cost" class="form-control">
        </div>

        <div class="col-md-6 mb-3">
            <label>MSEB Charges</label>
            <input type="number" name="mseb" class="form-control">
        </div>

        <div class="col-md-6 mb-3">
            <label>Society Formation</label>
            <input type="number" name="society" class="form-control">
        </div>

        <div class="col-md-6 mb-3">
            <label>Club House Charges</label>
            <input type="number" name="club_house" class="form-control">
        </div>
    </div>

    <button type="button" class="mt-3 btn btn-secondary prev-step">Back</button>
    <button type="button" class="mt-3 btn btn-primary next-step">Next</button>
</div>

<!-- //step 4 -->

<div class="form-step">
    <h5 class="mb-3 text-danger">Government & Other Charges</h5>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Stamp Duty</label>
            <input type="number" name="stamp_duty" class="form-control">
        </div>

        <div class="col-md-6 mb-3">
            <label>Registration</label>
            <input type="number" name="registration" class="form-control">
        </div>

        <div class="col-md-6 mb-3">
            <label>Maintenance</label>
            <input type="number" name="maintenance" class="form-control">
        </div>

        <div class="col-md-6 mb-3">
            <label>GST</label>
            <input type="number" name="gst" class="form-control">
        </div>

        <div class="col-md-12 mb-3">
            <label>Total Cost</label>
            <input type="number" name="total_cost" class="form-control fw-bold">
        </div>
    </div>

    <button type="button" class="mt-3 btn btn-secondary prev-step">Back</button>
    <button type="submit" class="mt-3 btn btn-success">Submit</button>
</div>

    </form>

</div>
</body>

<script>
$(document).ready(function () {

    let currentStep = 0;
    const steps = $('.form-step');

    steps.eq(currentStep).addClass('active');

    $('.next-step').click(function () {
        steps.eq(currentStep).removeClass('active');
        currentStep++;
        steps.eq(currentStep).addClass('active');
    });

    $('.prev-step').click(function () {
        steps.eq(currentStep).removeClass('active');
        currentStep--;
        steps.eq(currentStep).addClass('active');
    });

});
</script>


</html>




    

