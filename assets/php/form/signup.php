<?php
require_once '../database/User.php';

$user = new User();
$user->createUser($_POST);

header('Location: /signin.php');