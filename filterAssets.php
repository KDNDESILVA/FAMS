<?php

require_once 'Classes/Dbh.php';
require_once 'Classes/Report.php';

$dbh = new Dbh();
$report = new Report($dbh);

$location = isset($_GET['location']) ? $_GET['location'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';
$type = isset($_GET['type']) ? $_GET['type'] : '';
$warranty = isset($_GET['warranty']) ? $_GET['warranty'] : '';

$result = $report->getAllAssets($location, $status, $type, $warranty);

$data = array(
    'data' => array_values($result),
    'recordsTotal' => count($result),
    'recordsFiltered' => count($result)
);

echo json_encode($data);
