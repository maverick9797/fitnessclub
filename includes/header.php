<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Fitness Club</title>
    <link rel="stylesheet" href="../assets/fitness.css">
</head>
<body>

<?php if (isset($_SESSION['admin_logged_in'])): ?>
    <div class="logout-box">
        <a href="../login/logout.php"
           onclick="return confirm('Logout now?')">
           Logout
        </a>
    </div>
<?php endif; ?>

<h2>Fitness Club Membership Management</h2>
<hr>
