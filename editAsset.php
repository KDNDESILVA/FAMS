<?php
require_once 'Classes/Dbh.php';
require_once 'Classes/Asset.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $assetNumber = $_POST['assetNumber'];
    $description = $_POST['description'];
    $assetType = $_POST['assetType'];
    $acquisitionDate = $_POST['acquisitionDate'];
    $warrantyEndDate = $_POST['warrantyEndDate'];
    $status = $_POST['status'];
    $purchasePrice = $_POST['purchasePrice'];
    $grnNumber = $_POST['grnNumber'];
    $primaryLocationId = $_POST['editPrimaryLocation'];
    $subLocationId = $_POST['subLocation'];
    $additionalDetails = $_POST['additionalDetails'];

    // Create a new Dbh instance
    $dbh = new Dbh();
    // Create a new Asset instance
    $asset = new Asset($dbh);

    // Update the asset
    $result = $asset->updateAsset($id, $assetNumber, $description, $assetType, $acquisitionDate, $warrantyEndDate, $status, $purchasePrice, $grnNumber, $primaryLocationId, $subLocationId, $additionalDetails);

    // Return a JSON response
    echo json_encode($result);
} else {
    echo json_encode('Invalid request method');
}