<?php
session_start();
require_once __DIR__ . '/../config/database.php';

$message = '';
$messageType = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matricNo = strtoupper(trim($_POST['matric_no'] ?? ''));

    if ($matricNo === '') {
        $message = 'Please enter your matriculation number.';
        $messageType = 'error';
    } else {
        $stmt = $pdo->prepare('SELECT id, full_name, matric_no, is_authorised FROM students WHERE matric_no = ? LIMIT 1');
        $stmt->execute([$matricNo]);
        $student = $stmt->fetch();

        if (!$student || (int)$student['is_authorised'] !== 1) {
            $log = $pdo->prepare("INSERT INTO access_logs (student_id, matric_no, action, details) VALUES (?, ?, 'DENIED', ?)");
            $log->execute([$student['id'] ?? null, $matricNo, 'Student not registered or not authorised']);
            $message = 'Access denied. Your details were not found or you are not authorised. Please contact the laboratory administrator.';
            $messageType = 'error';
        } else {
            $last = $pdo->prepare("SELECT action FROM access_logs WHERE student_id = ? AND action IN ('ENTRY','EXIT') ORDER BY id DESC LIMIT 1");
            $last->execute([$student['id']]);
            $lastAction = $last->fetchColumn();
            $action = ($lastAction === 'ENTRY') ? 'EXIT' : 'ENTRY';

            $log = $pdo->prepare('INSERT INTO access_logs (student_id, matric_no, action, details) VALUES (?, ?, ?, ?)');
            $log->execute([$student['id'], $matricNo, $action, 'Verified student access']);
            $message = 'Access ' . strtolower($action) . ' recorded successfully. Welcome, ' . htmlspecialchars($student['full_name']) . '.';
            $messageType = 'success';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Access Verification</title><link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header class="topbar"><a class="brand" href="../index.php"><span class="brand-mark"><img src="https://cdn.dribbble.com/userupload/31367731/file/original-d451d80c70c2e50bf187264e0822f523.png" alt="Codeanik logo"></span><span>Codeanik<span class="brand-sub">ACCESS CONTROL SYSTEM</span></span></a><a class="admin-link" href="../admin/login.php">Admin Login</a></header>
<main class="page-wrap"><section class="form-card">
<span class="eyebrow">STUDENT PORTAL</span><h1>Verify your access</h1>
<p>Enter your registered matriculation number to verify your permission to use the MIS Laboratory.</p>
<?php if ($message !== ''): ?><div class="notice" role="status" style="<?php echo $messageType === 'success' ? 'background:#e9f8f0;color:#176b45' : ''; ?>"><?php echo $message; ?></div><?php endif; ?>
<form method="post" data-confirm>
<label for="matric_no">Matriculation Number</label>
<input id="matric_no" name="matric_no" type="text" placeholder="e.g. HND/CS/0001" autocomplete="off" required>
<button type="submit">Verify Student Access</button>
</form>
<a class="back-link" href="../index.php">← Back to homepage</a>
</section></main>
<footer>© <?php echo date('Y'); ?> MIS Laboratory Access Control System</footer>
<script src="../assets/js/script.js"></script>
</body></html>