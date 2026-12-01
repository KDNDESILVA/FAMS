<?php
require_once 'Classes\Dbh.php';
require_once 'Classes\Location.php';

$dbh = new Dbh();
$location = new Location($dbh);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];

    $result = $location->deleteLocation($id);

    // Prepare the response
    $response = [];

    if ($result === "Successful") {
        $response['status'] = 'success';
        $response['message'] = 'Location deleted successfully';
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Failed to delete location';
    }

    echo json_encode($response);
}