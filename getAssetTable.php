<?php
require_once 'Classes/Dbh.php';
require_once 'Classes/Asset.php';

$dbh = new Dbh();
$asset = new Asset($dbh);

$assets = $asset->getAllAssets();

echo json_encode($assets);