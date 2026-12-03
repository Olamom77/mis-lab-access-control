<?php
require_once __DIR__ . '/../config/database.php';
$count = (int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $count === 0) {
    $name = trim($_POST['full_name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $message = 'Enter your name, a valid email, and a password of at least 8 characters.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO admins (full_name, email, password) VALUES (?, ?, ?)');
        $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
        $message = 'Administrator account created. Delete admin/setup.php from your server now, then sign in.';
        $count = 1;
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Initial Admin Setup</title><link rel="stylesheet" href="../assets/css/style.css"></head><body><main class="page-wrap"><section class="form-card"><span class="eyebrow">ONE-TIME SETUP</span><h1>Create administrator</h1><?php if ($count > 0): ?><div class="notice"><?php echo htmlspecialchars($message ?: 'An administrator account already exists. Use the login page.'); ?></div><a class="back-link" href="login.php">Go to Admin Login →</a><?php else: ?><p>Create the first administrator account for this system.</p><?php if ($message): ?><div class="notice"><?php echo htmlspecialchars($message); ?></div><?php endif; ?><form method="post"><label>Full Name</label><input name="full_name" required><label>Email Address</label><input type="email" name="email" required><label>Password (minimum 8 characters)</label><input type="password" name="password" minlength="8" required><button type="submit">Create Admin Account</button></form><?php endif; ?></section></main></body></html>