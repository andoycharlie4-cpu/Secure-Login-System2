
<?php
require_once 'config/database.php';
require_once 'includes/csrf.php';

$message = "";

if (isset($_GET['registered'])) {
    $message = "Registration successful. You can now log in.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && $user['locked_until'] !== null) {
        if (strtotime($user['locked_until']) > time()) {
            $message = "Account locked. Try again after 15 minutes.";
        } else {
            $reset = $pdo->prepare(
                "UPDATE users SET failed_attempts = 0, locked_until = NULL WHERE id = ?"
            );
            $reset->execute([$user['id']]);
            $user['failed_attempts'] = 0;
        }
    }

    if ($message === "") {
        if ($user && password_verify($password, $user['password'])) {
            $reset = $pdo->prepare(
                "UPDATE users SET failed_attempts = 0, locked_until = NULL WHERE id = ?"
            );
            $reset->execute([$user['id']]);

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['email'] = $user['email'];

            $history = $pdo->prepare(
                "INSERT INTO login_history (user_id, email, ip_address, status)
                 VALUES (?, ?, ?, 'Success')"
            );
            $history->execute([$user['id'], $email, $ip]);

            header("Location: dashboard.php");
            exit;
        } else {
            if ($user) {
                $attempts = (int)$user['failed_attempts'] + 1;

                if ($attempts >= 5) {
                    $lock = $pdo->prepare(
                        "UPDATE users
                         SET failed_attempts = ?,
                             locked_until = DATE_ADD(NOW(), INTERVAL 15 MINUTE)
                         WHERE id = ?"
                    );
                    $lock->execute([$attempts, $user['id']]);

                    $message = "Too many failed attempts. Locked for 15 minutes.";
                } else {
                    $update = $pdo->prepare(
                        "UPDATE users SET failed_attempts = ? WHERE id = ?"
                    );
                    $update->execute([$attempts, $user['id']]);

                    $message = "Invalid email or password. Attempts: $attempts of 5.";
                }
            } else {
                $message = "Invalid email or password.";
            }

            $history = $pdo->prepare(
                "INSERT INTO login_history (user_id, email, ip_address, status)
                 VALUES (?, ?, ?, 'Failed')"
            );
            $history->execute([$user['id'] ?? null, $email, $ip]);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Login</title>
    <link rel="stylesheet" href="assets/css/style.css?v=3">
</head>
<body>

<div class="container">
    <div class="card">
        <h1>Secure Login</h1>
        <p>Login to access your account.</p>

        <?php if ($message): ?>
            <div class="alert">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars(csrf_token()) ?>">

            <label for="email">Email Address</label>
            <input type="email" id="email" name="email"
                   placeholder="Enter your email" required>

            <label for="loginPassword">Password</label>

            <div class="password-box">
                <input type="password" name="password"
                       id="loginPassword"
                       placeholder="Enter your password" required>

                <button type="button" class="toggle"
                        onclick="togglePassword('loginPassword')">
                    Show
                </button>
            </div>

            <button type="submit">Login</button>
        </form>

        <p>Don't have an account?
            <a href="register.php">Register here</a>
        </p>
    </div>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>
