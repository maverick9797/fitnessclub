<?php
include '../config/db.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM workout_plans WHERE id=?");
$stmt->execute([$id]);

header("Location: workouts.php");
