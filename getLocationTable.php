<?php
require_once 'Classes\Dbh.php';
require_once 'Classes\Location.php';

$dbh = new Dbh();
$location = new Location($dbh);

$locations = $location->getAllLocation();

echo json_encode($locations);