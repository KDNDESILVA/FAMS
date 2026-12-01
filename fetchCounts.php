<?php

require_once 'Classes/Dbh.php';
require_once 'Classes/Report.php';

    $dbh = new Dbh();
    $report = new Report($dbh);

    $assetsCount = $report->getCount('asset');
    $locationsCount = $report->getCount('location');
    $usersCount = $report->getCount('users');

    $data = [
        'assets' => $assetsCount,
        'locations' => $locationsCount,
        'users' => $usersCount
    ];

header('Content-Type: application/json');
echo json_encode($data);