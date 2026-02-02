<?php
session_start();
include '../config/db.php';

$email    = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';


$stmt = $pdo->prepare(
    "SELECT * FROM admin_users WHERE email = ?"
);
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);


if ($user && password_verify($password, $user['password'])) {

    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_email'] = $user['email'];

    header("Location: ../public/index.php");
    exit;

} else {
    header("Location: login.php?error=1");
    exit;
}
