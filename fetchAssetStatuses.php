<?php

require_once 'Classes/Dbh.php';
require_once 'Classes/Report.php';

$dbh = new Dbh();
$report = new Report($dbh);

header('Content-Type: application/json');
echo json_encode($report->getAssetStatuses());