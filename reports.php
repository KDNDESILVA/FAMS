<?php
require_once 'includes/config_session.inc.php';
if (!$_SESSION["isLoggedIn"] == "true") {
    header("location:login.php");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assets Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="CSS/datatables.css" rel="stylesheet">

</head>

<body>
<div class="container my-5">
    <div class="d-flex justify-content-end mb-3">
    </div>
    <div class="row mb-3">
        <div class="col">
            <select id="filterLocation" class="form-select">
                <option value="">Filter by Location</option>
                <!-- Populate with locations -->
            </select>
        </div>
        <div class="col">
            <select id="filterStatus" class="form-select">
                <option value="">Filter by Status</option>
                <option value="Operational">Operational</option>
                <option value="Minor repairs">Minor repairs</option>
                <option value="Major repairs">Major repairs</option>
                <option value="Non-functional">Non-functional</option>
                <option value="To Be Condemned">To Be Condemned</option>
                <option value="Under Inspection">Under Inspection</option>
            </select>
        </div>
        <div class="col">
            <select id="filterType" class="form-select">
                <option value="">Filter by Type</option>
                <option value="Furniture & Fixtures">Furniture & Fixtures</option>
                <option value="Appliances">Appliances</option>
                <option value="IT Equipment">IT Equipment</option>
                <option value="Lab Equipment">Lab Equipment</option>
                <option value="Farming Equipment">Farming Equipment</option>
                <option value="Manufacturing Equipment">Manufacturing Equipment</option>
                <option value="Machinery & Equipment">Machinery & Equipment</option>
                <option value="Measuring instruments">Measuring instruments</option>
                <option value="Vehicles">Vehicles</option>
                <option value="other">other</option>
            </select>
        </div>
        <div class="col">
            <select id="filterWarranty" class="form-select">
                <option value="">Filter by Warranty</option>
                <option value="under">Under Warranty</option>
                <option value="expired">Warranty Expired</option>
            </select>
        </div>
        <div class="col">
            <button id="clearFilters" class="btn btn-info">Clear Filters</button>
        </div>
    </div>
    <div class="container-fluid">
    <table id="assetTable" class="table table-striped table-hover table-bordered border-dark border-3 table-responsive compact"
           style="width: 100%;">
        <thead class="table-dark">
        <tr>
            <th>Asset Number</th>
            <th>Description</th>
            <th>Asset Type</th>
            <th>Acquisition Date</th>
            <th>Warranty End Date</th>
            <th>Status</th>
            <th>Purchase Price</th>
            <th>GRN Number</th>
            <th>Primary Location</th>
            <th>Sub Location</th>
            <th>Additional Details</th>
        </tr>
        </thead>
        <tbody>
        <!-- will load dynamically here -->
        </tbody>
    </table>
    </div>
</div>
<!-- Required JavaScript files -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="Javascript/datatables.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="Javascript/reportAssets.js"></script>
</body>

</html>