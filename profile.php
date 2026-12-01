
<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/csrf.php';

require_login();
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $fullname = trim($_POST['fullname'] ?? '');

    if ($fullname !== '' && strlen($fullname) <= 100) {
        $stmt = $pdo->prepare(
            "UPDATE users SET fullname = ? WHERE id = ?"
        );
        $stmt->execute([$fullname, $_SESSION['user_id']]);
        $_SESSION['fullname'] = $fullname;
        $message = "Profile updated successfully.";
    } else {
        $message = "Please enter a valid name.";
    }
}

$stmt = $pdo->prepare(
    "SELECT fullname, email, created_at FROM users WHERE id = ?"
);
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
    <div class="card">
        <h1>My Profile</h1>

        <?php if ($message): ?>
            <div class="alert"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars(csrf_token()) ?>">

            <label>Full Name</label>
            <input type="text" name="fullname"
                   value="<?= htmlspecialchars($user['fullname']) ?>"
                   maxlength="100" required>

            <label>Email Address</label>
            <input type="email"
                   value="<?= htmlspecialchars($user['email']) ?>" disabled>

            <label>Account Created</label>
            <input type="text"
                   value="<?= htmlspecialchars($user['created_at']) ?>" disabled>

            <button type="submit">Update Profile</button>
        </form>

        <a href="dashboard.php">Back to Dashboard</a>
    </div>
</div>
</body>
</html>
