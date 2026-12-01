
<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_login();

$stmt = $pdo->prepare(
    "SELECT email, ip_address, status, attempted_at
     FROM login_history
     WHERE user_id = ?
     ORDER BY attempted_at DESC
     LIMIT 50"
);
$stmt->execute([$_SESSION['user_id']]);
$history = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login History</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
    <div class="card">
        <h1>Login History</h1>

        <div class="table-wrap">
            <table>
                <tr>
                    <th>Email</th>
                    <th>IP Address</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>

                <?php foreach ($history as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['ip_address'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['status']) ?></td>
                    <td><?= htmlspecialchars($row['attempted_at']) ?></td>
                </tr>
                <?php endforeach; ?>

                <?php if (!$history): ?>
                <tr><td colspan="4">No login history found.</td></tr>
                <?php endif; ?>
            </table>
        </div>

        <a href="dashboard.php">Back to Dashboard</a>
    </div>
</div>
</body>
</html>
