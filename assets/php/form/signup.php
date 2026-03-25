<?php
session_start();

require_once '../database/User.php';

$namePicture = $_FILES['photo']['name'];
$nameSplitted = explode('.', $namePicture);
$namePicture = $nameSplitted[0] . '_' . time() . '.' . end($nameSplitted);
$tmpPicture = $_FILES['photo']['tmp_name'];
$_POST['photo'] = $namePicture;
move_uploaded_file($tmpPicture, __DIR__ . "/../../img/user/$namePicture");

try {
    $user = new User();
    $user->createUser($_POST);

    header('Location: /signin.php');
} catch (PDOException $e) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => $e->getMessage(),
    ];

    header('Location: /signup.php');
} catch (Exception $e) {
    echo $e->getMessage();
}

//header('Location: /signin.php');