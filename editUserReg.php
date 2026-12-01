<?php

require_once 'Classes/User.php';
require_once 'Classes/Dbh.php';

$dbh = new Dbh();
$user = new User($dbh);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userName = $_POST['userName'];
    $oldPassword = $_POST['oldPassword'];
    $newPassword = $_POST['newPassword'];

    if ($user->checkPassword($userName, $oldPassword)) {

        $result = $user->updatePassword($userName, $newPassword);


    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid request method'
        ]);
        exit;
    }
}