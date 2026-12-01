<?php require_once 'includes/config_session.inc.php';
if(!$_SESSION["isLoggedIn"]== "true"){
    header("location:login.php");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.css">
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.14.0/build/css/themes/bootstrap.min.css"/>
</head>

<body>
    <div class="container my-5">
        <div id="alertDiv" class="alert alert-dismissible fade d-none" role="alert">
        </div>
        <div class="d-flex justify-content-end mb-3">
            <button id="addNewBtn" type="button" class="btn btn-primary addAssetModal" data-toggle="modal"
                data-target="#addAssetModal">
                Add New
            </button>
        </div>
        <div class="container my-5">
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
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- will load dynamically here -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Asset Modal -->
    <div class="modal container" id="addAssetModal" tabindex="-1" aria-labelledby="addAssetModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addAssetModalLabel">Add New Asset</h5>
                </div>
                <div class="modal-body">
                    <form id="addAssetForm">
                        <div class="form-group">
                            <label for="assetNumber">Asset Number</label>
                            <input type="text" class="form-control" id="assetNumber" name="assetNumber" required>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="description">Description</label>
                                <input type="text" class="form-control" id="description" name="description" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="assetType">Asset Type</label>
                                <select class="form-control" id="assetType" name="assetType" required>
                                    <option value="">Choose...</option>
                                    <option value="1">Furniture & Fixtures</option>
                                    <option value="2">Appliances</option>
                                    <option value="3">IT Equipment</option>
                                    <option value="4">Lab Equipment</option>
                                    <option value="5">Farming Equipment</option>
                                    <option value="6">Manufacturing Equipment</option>
                                    <option value="7">Machinery & Equipment</option>
                                    <option value="8">Measuring instruments</option>
                                    <option value="9">Vehicles</option>
                                    <option value="10">other</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group  col-md-6">
                                <label for="acquisitionDate">Acquisition Date</label>
                                <input type="date" class="form-control" id="acquisitionDate" name="acquisitionDate"
                                    required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="warrantyEndDate">Warranty End Date</label>
                                <input type="date" class="form-control" id="warrantyEndDate" name="warrantyEndDate"
                                    required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select class="form-control" id="status" name="status" required>
                                <option value="">Choose...</option>
                                <option value="Operational">Operational</option>
                                <option value="Minor repairs">Minor repairs</option>
                                <option value="Major repairs">Major repairs</option>
                                <option value="Non-functional">Non-functional</option>
                                <option value="To Be Condemned">To Be Condemned</option>
                                <option value="Under Inspection">Under Inspection</option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="purchasePrice">Purchase Price</label>
                                <input type="number" class="form-control" id="purchasePrice" name="purchasePrice"
                                    required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="grnNumber">GRN Number</label>
                                <input type="text" class="form-control" id="grnNumber" name="grnNumber" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="primaryLocation">Primary Location</label>
                                <select class="form-control" id="primaryLocation" name="primaryLocation" required>
                                    <option value="">Choose...</option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="subLocation">Sub Location</label>
                                <input type="text" class="form-control" id="subLocation" name="subLocation" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="additionalDetails">Additional Details</label>
                            <textarea class="form-control" id="additionalDetails" name="additionalDetails"
                                rows="2"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" form="addAssetForm">Add Asset</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Asset Modal -->
    <div class="modal fade" id="editAssetModal" tabindex="-1" aria-labelledby="editAssetModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editAssetModalLabel">Edit Asset</h5>
                </div>
                <div class="modal-body">
                    <form id="editAssetForm">
                        <input type="hidden" id="editAssetId" name="id">
                        <div class="form-group">
                            <label for="editAssetNumber">Asset Number</label>
                            <input type="text" class="form-control" id="editAssetNumber" name="assetNumber" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="editDescription">Description</label>
                                <input type="text" class="form-control" id="editDescription" name="description"
                                    required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="editAssetType">Asset Type</label>
                                <select class="form-control" id="editAssetType" name="assetType" required>
                                    <option value="">Choose...</option>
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
                        </div>
                        <div class="form-row">
                            <div class="form-group  col-md-6">
                                <label for="editAcquisitionDate">Acquisition Date</label>
                                <input type="date" class="form-control" id="editAcquisitionDate" name="acquisitionDate"
                                    required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="editWarrantyEndDate">Warranty End Date</label>
                                <input type="date" class="form-control" id="editWarrantyEndDate" name="warrantyEndDate"
                                    required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="editStatus">Status</label>
                            <select class="form-control" id="editStatus" name="status" required>
                                <option value="">Choose...</option>
                                <option value="Operational">Operational</option>
                                <option value="Minor repairs">Minor repairs</option>
                                <option value="Major repairs">Major repairs</option>
                                <option value="Non-functional">Non-functional</option>
                                <option value="To Be Condemned">To Be Condemned</option>
                                <option value="Under Inspection">Under Inspection</option>
                            </select>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="editPurchasePrice">Purchase Price</label>
                                <input type="number" class="form-control" id="editPurchasePrice" name="purchasePrice"
                                    required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="editGrnNumber">GRN Number</label>
                                <input type="text" class="form-control" id="editGrnNumber" name="grnNumber" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="editPrimaryLocation">Primary Location</label>
                                <select class="form-control" id="editPrimaryLocation" name="editPrimaryLocation"
                                    required>
                                    <option value="">Choose...</option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="editSubLocation">Sub Location</label>
                                <input type="text" class="form-control" id="editSubLocation" name="subLocation"
                                    required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="editAdditionalDetails">Additional Details</label>
                            <textarea class="form-control" id="editAdditionalDetails" name="additionalDetails"
                                rows="2"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="saveEditBtn">Save Changes</button>
                </div>
            </div>
        </div>
    </div>

    <!--Required JavaScript files -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


    <!-- form control and table loading js -->
    <script src="Javascript/manageAssets.js"></script>
</body>

</html>