<?php
require_once 'Classes/Dbh.php';
require_once 'Classes/User.php';


// Create a new Dbh instance
$dbh = new Dbh();
// Create a new User instance
$user = new User($dbh);


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $userName = $_POST['userName'];
    $name = $_POST['name'];
    $location = $_POST['location'];
    $role = $_POST['role'];
    $password = $_POST['password'];

    $errors = [];

    // Validate name
    if (strlen($name) > 50) {
        $errors[] = "Name should not be longer than 50 characters.";
    }
    if (!preg_match("/^[a-zA-Z\s]+$/", $name)) {
        $errors[] = "Name should only contain letters and spaces.";
    }

    // Validate userName
    if (strlen($userName) < 4 || strlen($userName) > 10) {
        $errors[] = "Username should be between 4 and 10 characters.";
    }
    if (str_contains($userName, ' ')) {
        $errors[] = "Username cannot contain spaces.";
    }
    if (!preg_match("/^[a-zA-Z0-9]+$/", $userName)) {
        $errors[] = "Username should only contain letters and numbers.";
    }

    // Validate password
    if (strlen($password) < 6 || strlen($password) > 18) {
        $errors[] = "Password should be between 6 and 18 characters.";
    }
    if (!preg_match("/[A-Z]/", $password) || !preg_match("/[0-9]/", $password)) {
        $errors[] = "Password should contain at least one uppercase letter and one number.";
    }

    if (count($errors) > 0) {
        echo json_encode([
            'status' => 'error',
            'message' => implode("<br>", $errors)
        ]);
        exit;
    }

    date_default_timezone_set('Asia/Colombo');
    $created_on = date('Y-m-d H:i:s');

    // Add the user
    $result = $user->addUser($userName, $name, $location, $password, $role, $created_on);

    // Prepare the response
    if ($result === "Successful") {
        echo json_encode([
            'status' => 'success',
            'message' => 'User added successfully'
        ]);
    } elseif ($result === 'already exists') {
        echo json_encode([
            'status' => 'error',
            'message' => 'User already exists'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to add User'
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method'
    ]);
    exit;
}