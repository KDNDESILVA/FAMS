<?php
require_once 'Classes/Dbh.php';
require_once 'Classes/Location.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $newLocation = $_POST['location'];
    $description = $_POST['description'];

    // Create a new Dbh instance
    $dbh = new Dbh();
    // Create a new Location instance
    $location = new Location($dbh);

    // Update the location
    $result = $location->updateLocation($id, $newLocation, $description);

    // Prepare the response
    $response = [];

    if ($result === "Successful") {
        $response['status'] = 'success';
        $response['message'] = 'Location updated successfully';
    } elseif ($result === 'already exists') {
        $response['status'] = 'error';
        $response['message'] = 'Primary location already exists';
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Failed to update location';
    }

    // Return a JSON response
    echo json_encode($response);
} else {
    echo json_encode('Invalid request method');
}
