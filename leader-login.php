<?php
session_start();

$validEmail = "leader@active.com";
$validPassword = "leader123";

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if ($email === $validEmail && $password === $validPassword) {
    $_SESSION['loggedIn'] = true;
    $_SESSION['name'] = "Cycling Leader";
    $_SESSION['email'] = $email;
    $_SESSION['role'] = "leader";

    header("Location: leader.php");
    exit;
} else {
    echo "Invalid login credentials.";
}
?>
