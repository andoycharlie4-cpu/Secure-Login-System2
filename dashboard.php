
<?php
require_once 'includes/auth.php';
require_once 'includes/csrf.php';
require_login();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
    <div class="card">
        <h1>Welcome, <?= htmlspecialchars($_SESSION['fullname']) ?>!</h1>
        <p>You have successfully logged in.</p>

        <div class="menu">
            <a href="profile.php">My Profile</a>
            <a href="login_history.php">Login History</a>
        </div>

        <form method="POST" action="logout.php">
            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars(csrf_token()) ?>">
            <button type="submit" class="logout">Logout</button>
        </form>
    </div>
</div>
</body>
</html>
