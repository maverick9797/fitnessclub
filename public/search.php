<?php
include '../config/db.php';
include '../includes/header.php';

$type = $_GET['type'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM members WHERE membership_type LIKE ?");
$stmt->execute(["%$type%"]);
?>
<a href="../public/index.php" class="back-btn">⬅ Back to Dashboard</a>


<form method="GET" style="margin-bottom:20px;">

    <select name="type" required>
        <option value="">Select Membership Type</option>
        <option value="normal" <?= $type == 'normal' ? 'selected' : '' ?>>Normal</option>
        <option value="premium" <?= $type == 'premium' ? 'selected' : '' ?>>Premium</option>
        <option value="vip" <?= $type == 'vip' ? 'selected' : '' ?>>VIP</option>
    </select>

    <button type="submit">Search</button>
</form>

<?php foreach ($stmt as $m): ?>
    <p>
        <?= htmlspecialchars($m['name']) ?> —
        <?= htmlspecialchars($m['membership_type']) ?>
    </p>
<?php endforeach; ?>

<?php include '../includes/footer.php'; ?>
