
<!DOCTYPE html>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Fitness Club</title>
    <link rel="stylesheet" href="../assets/fitness.css">
</head>
<body>

<div class="login-container">
    <h2>Fitness Login</h2>

    <?php if (isset($_GET['error'])): ?>
        <div class="error">Invalid Email or Password</div>
    <?php endif; ?>

    <form method="post" action="login_process.php">
        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>

