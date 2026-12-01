<?php
require_once 'Classes/Dbh.php';
require_once 'Classes/User.php';

$dbh = new Dbh();
$user = new user($dbh);

$users = $user->getUsers();

echo json_encode($users);