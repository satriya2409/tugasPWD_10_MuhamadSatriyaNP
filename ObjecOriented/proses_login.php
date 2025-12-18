<?php
session_start();
require_once "User.php";

$user = new User();

$data = $user->login($_POST['username'], $_POST['password']);

if ($data) {
    $_SESSION['username'] = $data['username'];
    $_SESSION['level'] = $data['level'];

    if ($data['level'] == 0) {
        header("Location: halamanA.php");
    } else {
        header("Location: halamanB.php");
    }
} else {
    echo "Login gagal";
}
