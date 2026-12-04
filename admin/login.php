<?php
session_start();
require_once __DIR__ . '/../config/database.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT id, full_name, email, password FROM admins WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['full_name'];
        header('Location: dashboard.php');
        exit;
    }
    $error = 'Incorrect email or password.';
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Admin Login</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
<header class="topbar"><a class="brand" href="../index.php"><span class="brand-mark"><img src="https://cdn.dribbble.com/userupload/31367731/file/original-d451d80c70c2e50bf187264e0822f523.png" alt="Codeanik logo"></span><span>Codeanik<span class="brand-sub">ACCESS CONTROL SYSTEM</span></span></a><a class="admin-link" href="../index.php">Home</a></header>
<main class="page-wrap"><section class="form-card"><span class="eyebrow">ADMINISTRATION</span><h1>Administrator login</h1><p>Sign in to manage student registration and laboratory access records.</p>
<?php if ($error): ?><div class="notice"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
<form method="post" data-confirm><label for="email">Email Address</label><input id="email" name="email" type="email" placeholder="admin@example.com" required><label for="password">Password</label><input id="password" name="password" type="password" placeholder="Enter your password" required><button type="submit">Sign In</button></form>
<a class="back-link" href="../index.php">← Back to homepage</a></section></main><footer>© <?php echo date('Y'); ?> MIS Laboratory Access Control System</footer><script src="../assets/js/script.js"></script></body></html>