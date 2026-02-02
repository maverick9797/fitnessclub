<?php
include '../config/db.php';
include '../includes/header.php';

if (isset($_POST['save'])) {
    $member_id = $_POST['member_id'];
    $name = $_POST['workout_name'];
    $duration = $_POST['duration'];
    $date = $_POST['workout_date'];
    $notes = $_POST['notes'];

    $sql = "INSERT INTO workout_plans (member_id, workout_name, duration, workout_date, notes)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "issss", $member_id, $name, $duration, $date, $notes);
    mysqli_stmt_execute($stmt);

    header("Location: workouts.php");
}
?>

<div class="main-container">
<h2>Add Workout Plan</h2>

<form method="POST">
    <label>Member ID</label>
    <input type="number" name="member_id" required>

    <label>Workout Name</label>
    <input type="text" name="workout_name" required>

    <label>Duration</label>
    <input type="text" name="duration" placeholder="e.g. 45 minutes">

    <label>Date</label>
    <input type="date" name="workout_date">

    <label>Notes</label>
    <textarea name="notes"></textarea>

    <button type="submit" name="save">Save Workout</button>
</form>
</div>

<?php include '../includes/footer.php'; ?>
