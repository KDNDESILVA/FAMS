<?php
require_once 'Classes/User.php';
require_once 'Classes/Dbh.php';

//Create new instances
$dbh = new Dbh();
$user = new User($dbh);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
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
    if ($user->checkPassword($userName, $password)) {
        $errors[] = "New Password cannot be same as current password.";
    }

    if (count($errors) > 0) {
        echo json_encode([
            'status' => 'error',
            'message' => implode("<br>", $errors)
        ]);
        exit;
    }

    //Update user
    $result = $user->updateUser($id, $userName, $name, $location, $password, $role);

    // Prepare the response
    if ($result === "Successful") {
        echo json_encode(['status' => 'success', 'message' => 'User updated successfully']);
    } elseif ($result === "already exists") {
        echo json_encode(['status' => 'error', 'message' => 'Username already exists']);

    }else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to update User'
        ]);
    }

} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method'
    ]);
    exit;
}