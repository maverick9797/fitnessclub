<?php
include '../config/db.php';


$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);

    /* 1. EMAIL FORMAT VALIDATION */
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }

    /* 2. CHECK DUPLICATE NAME OR EMAIL */
    $check = $pdo->prepare(
        "SELECT COUNT(*) FROM members WHERE email = ? OR name = ?"
    );
    $check->execute([$email, $name]);

    if ($check->fetchColumn() > 0) {
        $errors[] = "Name or Email already exists";
    }

    /* 3. INSERT IF NO ERRORS */
    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "INSERT INTO members 
            (name, email, membership_type, start_date, expiry_date)
            VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $name,
            $email,
            $_POST['membership'],
            $_POST['start_date'],
            $_POST['expiry_date']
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
<a href="../public/index.php" class="back-btn">⬅ Back to Dashboard</a>


<!-- ADD MEMBER FORM -->
<form method="post">
    <input type="text" name="name" placeholder="Full Name" required><br><br>

    <input type="text" name="email" placeholder="Email" required><br><br>

    <!-- MEMBERSHIP DROPDOWN -->
    <select name="membership" required>
        <option value="">Select Membership Type</option>
        <option value="normal">Normal</option>
        <option value="premium">Premium</option>
        <option value="vip">VIP</option>
    </select><br><br>

    <input type="date" name="start_date"><br><br>

    <input type="date" name="expiry_date"><br><br>

    <button type="submit">Add Member</button>
</form>

<?php include '../includes/footer.php'; ?>
