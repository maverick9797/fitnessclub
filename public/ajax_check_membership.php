<?php
include '../config/db.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT expiry_date FROM members WHERE id=?");
$stmt->execute([$id]);
$data = $stmt->fetch();

echo (strtotime($data['expiry_date']) >= time()) ? "VALID" : "EXPIRED";
