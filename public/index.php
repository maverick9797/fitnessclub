<?php
include '../config/db.php';
include '../includes/header.php';
include '../config/db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login/login.php");
    exit;
}

// Fetch members using PDO
$stmt = $pdo->query("
    SELECT *,
    CASE
        WHEN expiry_date IS NULL THEN 'inactive'
        WHEN expiry_date < CURDATE() THEN 'inactive'
        ELSE 'active'
    END AS status
    FROM members
");


$members = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<a href="add_member.php">Add Member</a>
<a href="search.php">Search Member</a>
<a href="workouts.php">Search workouts</a>

<table border="1" cellpadding="8">
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Membership</th>
    <th>Expiry</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php foreach ($members as $m): ?>
<tr>
    <td><?= htmlspecialchars($m['name']) ?></td>
    <td><?= htmlspecialchars($m['email']) ?></td>
    <td><?= htmlspecialchars($m['membership_type']) ?></td>
    <td><?= htmlspecialchars($m['expiry_date']) ?></td>
    <td>
    <span class="status <?= htmlspecialchars($m['status']) ?>">
        <?= strtoupper($m['status']) ?>
    </span>
</td>



    <td>
        <a href="edit_member.php?id=<?= $m['id'] ?>">Edit</a> |
        <a href="delete_member.php?id=<?= $m['id'] ?>" onclick="return confirm('Delete this member?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

<?php include '../includes/footer.php'; ?>
