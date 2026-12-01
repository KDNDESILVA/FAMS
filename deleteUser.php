<?php
require_once 'Classes\Dbh.php';
require_once 'Classes\User.php';

$dbh = new Dbh();
$user = new User($dbh);

$id = $_POST['id'];

$response = $user->deleteUser($id);

echo json_encode($response);
