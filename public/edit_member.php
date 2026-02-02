<?php
include '../config/db.php';

$id = $_GET['id'];
$errors = [];

/* FETCH MEMBER */
$stmt = $pdo->prepare("SELECT * FROM members WHERE id = ?");
$stmt->execute([$id]);
$member = $stmt->fetch();

if (!$member) {
    die("Member not found");
}

/* UPDATE MEMBER */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);

    /* 1. EMAIL FORMAT CHECK */
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }

    /* 2. CHECK DUPLICATE NAME OR EMAIL (EXCEPT CURRENT MEMBER) */
    $check = $pdo->prepare(
        "SELECT COUNT(*) FROM members 
         WHERE (email = ? OR name = ?) AND id != ?"
    );
    $check->execute([$email, $name, $id]);

    if ($check->fetchColumn() > 0) {
        $errors[] = "Name or Email already exists";
    }

    /* 3. UPDATE IF NO ERRORS */
    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "UPDATE members 
             SET name = ?, email = ?, membership_type = ?, expiry_date = ?
             WHERE id = ?"
        );

        $stmt->execute([
            $name,
            $email,
            $_POST['membership'],
            $_POST['expiry_date'],
            $id
        ]);

        header("Location: index.php");
        exit;
    }
}

include '../includes/header.php';
?>

<!-- ERROR MESSAGE -->
<?php if (!empty($errors)): ?>
<div style="background:#fff; color:#000; border:1px solid #000; padding:10px; margin-bottom:15px;">
    <?php foreach ($errors as $e): ?>
        <p><?= htmlspecialchars($e) ?></p>
    <?php endforeach; ?>
</div>
<?php endif; ?>
<a href="../public/index.php" class="back-btn">⬅ Back </a>


<!-- EDIT MEMBER FORM -->
<form method="post">
    <input type="text" name="name"
           value="<?= htmlspecialchars($member['name']) ?>" required><br><br>

    <input type="text" name="email"
           value="<?= htmlspecialchars($member['email']) ?>" required><br><br>

    <!-- MEMBERSHIP DROPDOWN -->
    <select name="membership" required>
        <option value="normal"
            <?= $member['membership_type'] == 'normal' ? 'selected' : '' ?>>
            Normal
        </option>
        <option value="premium"
            <?= $member['membership_type'] == 'premium' ? 'selected' : '' ?>>
            Premium
        </option>
        <option value="vip"
            <?= $member['membership_type'] == 'vip' ? 'selected' : '' ?>>
            VIP
        </option>
    </select><br><br>

    <input type="date" name="expiry_date"
           value="<?= $member['expiry_date'] ?>"><br><br>

    <button type="submit">Update Member</button>
</form>

<?php include '../includes/footer.php'; ?>
