<?php
include '../config/db.php';
include '../includes/footer.php'; 

$id = $_GET['id'];

/* FETCH WORKOUT */
$stmt = $pdo->prepare("SELECT * FROM workout_plans WHERE id=?");
$stmt->execute([$id]);
$workout = $stmt->fetch();

/* UPDATE */
if (isset($_POST['update'])) {
    $sql = "UPDATE workout_plans
            SET workout_name=?, duration=?, workout_date=?, notes=?
            WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['workout_name'],
        $_POST['duration'],
        $_POST['workout_date'],
        $_POST['notes'],
        $id
    ]);
    header("Location: workouts.php");
}
?>
<a href="../public/workouts.php" class="back-btn">⬅ Back </a>


<form method="post">
    <label>Workout Name</label>
    <input type="text" name="workout_name" value="<?= $workout['workout_name'] ?>" required>

    <label>Duration</label>
    <input type="text" name="duration" value="<?= $workout['duration'] ?>" required>

    <label>Date</label>
    <input type="date" name="workout_date" value="<?= $workout['workout_date'] ?>" required>

    <label>Notes</label>
    <textarea name="notes"><?= $workout['notes'] ?></textarea>

    <button type="submit" name="update">Update Workout</button>
</form>
<?php include '../includes/header.php'; ?>