<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: DejaVu Sans;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
        }

        .company-name {
            font-size: 22px;
            font-weight: bold;
            color: red;
        }

        .company-details {
            font-size: 11px;
            color: #333;
            line-height: 1.4;
        }

        .divider {
            border-top: 2px solid #000;
            margin: 10px 0 15px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px;
        }

        th {
            background-color: #f48484ff;;
            text-align: left;
        }

        .section-title th {
            background-color: #f1dedeff;
            text-align: center;
            font-weight: bold;
        }

        .total-row th,
        .total-row td {
            font-weight: bold;
            background-color: #d4edda;
        }
        .form_bar{
             background-color:black;
            text-align: center;
            color:whitesmoke;
        }
    </style>
</head>
<body>

<!-- HEADER -->
<div class="header">
    <div class="company-name">GoelGanga</div>
    <div class="company-details">
        Goel Ganga Developments Pvt. Ltd.<br>
        5th Floor, Ganga Skies, Airport Road, Pune – 411006<br>
        Website: www.goelganga.com | Email: info@goelganga.com | Phone: +91 20 1234 5678
    </div>
</div>

<div class="divider"></div>


<div class="form_bar">
    <h3">Cost Sheet Calculator</h3>
</div>

<table>
    <tr>
        <th>Customer Name</th>
        <td>{{ $costSheet->full_name }}</td>
    </tr>
    <tr>
        <th>Mobile</th>
        <td>{{ $costSheet->mobile_number }}</td>
    </tr>
    <tr>
        <th>Email</th>
        <td>{{ $costSheet->email }}</td>
    </tr>
    <tr>
        <th>Flat No</th>
        <td>{{ $costSheet->flat_num }}</td>
    </tr>

    <tr class="section-title">
        <th colspan="2">Flat Details</th>
    </tr>
    <tr>
        <th>Type</th>
        <td>{{ $costSheet->type }}</td>
    </tr>
    <tr>
        <th>Area</th>
        <td>{{ $costSheet->area }} sq.ft</td>
    </tr>
    <tr>
        <th>Rate</th>
        <td>₹ {{ number_format($costSheet->rate, 2) }}</td>
    </tr>

    <tr class="section-title">
        <th colspan="2">Charges</th>
    </tr>
    <tr>
        <th>Agreement Cost</th>
        <td>₹ {{ number_format($costSheet->agreement_cost, 2) }}</td>
    </tr>
    <tr>
        <th>MSEB</th>
        <td>₹ {{ number_format($costSheet->mseb, 2) }}</td>
    </tr>
    <tr>
        <th>GST</th>
        <td>₹ {{ number_format($costSheet->gst, 2) }}</td>
    </tr>

    <tr class="total-row">
        <th>Total Cost</th>
        <td>₹ {{ number_format($costSheet->total_cost, 2) }}</td>
    </tr>
</table>

</body>
</html>
