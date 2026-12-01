<?php
require_once 'Classes/Dbh.php';
require_once 'Classes/Asset.php';

$dbh = new Dbh();
$asset = new Asset($dbh);

$id = $_POST['id'];

$response = $asset->deleteAsset($id);
if($response){
    $_SESSION["delete_success"] = "Asset has been deleted";
} else{
$_SESSION["delete_failed"] = "Unable to delete asset!";
}

echo json_encode($response);
