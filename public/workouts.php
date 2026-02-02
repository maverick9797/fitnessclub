<?php
include '../config/db.php';
include '../includes/header.php';

/* =========================
   SAVE WORKOUT PLAN (FIX)
========================= */
if (isset($_POST['save'])) {

    $stmt = $pdo->prepare(
        "INSERT INTO workout_plans 
        (member_id, workout_name, duration, workout_date, notes)
        VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->execute([
        $_POST['member_id'],
        $_POST['workout_name'],
        $_POST['duration'],
        $_POST['workout_date'],
        $_POST['notes']
    ]);

    header("Location: workouts.php");
    exit;
}

/* FETCH MEMBERS */
$members = $pdo->query("SELECT id, name FROM members")->fetchAll(PDO::FETCH_ASSOC);

/* FETCH WORKOUT PLANS */
$sql = "SELECT wp.*, m.name 
        FROM workout_plans wp
        JOIN members m ON wp.member_id = m.id
        ORDER BY wp.workout_date DESC";
$workouts = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Record Workout Plan</h2>
<a href="../public/index.php" class="back-btn">⬅ Back to Dashboard</a>


<form method="POST">

    <label>Member</label>
    <select name="member_id" required>
        <option value="">Select Member</option>
        <?php foreach ($members as $m): ?>
            <option value="<?= $m['id'] ?>">
                <?= htmlspecialchars($m['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Workout Name</label>
    <input type="text" name="workout_name" required>

    <label>Duration</label>
    <input type="text" name="duration" placeholder="e.g. 45 minutes">

    <label>Workout Date</label>
    <input type="date" name="workout_date" required>

    <label>Notes</label>
    <textarea name="notes"></textarea>

    <button type="submit" name="save">Save Workout</button>
</form>

<h3>Workout Plans</h3>

<table border="1" cellpadding="8">
<tr>
    <th>Member</th>
    <th>Workout</th>
    <th>Duration</th>
    <th>Date</th>
    <th>Notes</th>
    <th>Action</th>
</tr>

<?php foreach ($workouts as $w): ?>
<tr>
    <td><?= htmlspecialchars($w['name']) ?></td>
    <td><?= htmlspecialchars($w['workout_name']) ?></td>
    <td><?= htmlspecialchars($w['duration']) ?></td>
    <td><?= htmlspecialchars($w['workout_date']) ?></td>
    <td><?= htmlspecialchars($w['notes']) ?></td>
    <td>
        <a href="edit_workout.php?id=<?= $w['id'] ?>">Edit</a> |
        <a href="delete_workout.php?id=<?= $w['id'] ?>"
           onclick="return confirm('Delete workout?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

<?php include '../includes/footer.php'; ?>
