<?php
require_once 'Classes/Dbh.php';
require_once 'Classes/Location.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $locationName = $_POST['location'];
    $description = $_POST['description'];

    // Create a new Dbh instance
    $dbh = new Dbh();
    // Create a new Location instance
    $location = new Location($dbh);

    // Add the location
    $result = $location->addLocation($locationName, $description);

    // Prepare the response
    $response = [];

    if ($result === "Successful") {
        $response['status'] = 'success';
        $response['message'] = 'Location added successfully';
    } elseif ($result === 'already exists') {
        $response['status'] = 'error';
        $response['message'] = 'Primary location already exists';
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Failed to add location';
    }

    // Return a JSON response
    echo json_encode($response);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method'
    ]);
}