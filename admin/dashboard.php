<?php
session_start();
if (empty($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
require_once __DIR__ . '/../config/database.php';
$studentCount = (int)$pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
$todayEntries = (int)$pdo->query("SELECT COUNT(*) FROM access_logs WHERE action='ENTRY' AND DATE(recorded_at)=CURDATE()")->fetchColumn();
$todayExits = (int)$pdo->query("SELECT COUNT(*) FROM access_logs WHERE action='EXIT' AND DATE(recorded_at)=CURDATE()")->fetchColumn();
$recentLogs = $pdo->query('SELECT matric_no, action, recorded_at FROM access_logs ORDER BY id DESC LIMIT 8')->fetchAll();
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Admin Dashboard</title><link rel="stylesheet" href="../assets/css/style.css"></head><body>
<header class="topbar"><a class="brand" href="../index.php"><span class="brand-mark"><img src="https://cdn.dribbble.com/userupload/31367731/file/original-d451d80c70c2e50bf187264e0822f523.png" alt="Codeanik logo"></span><span>Codeanik<span class="brand-sub">ADMIN DASHBOARD</span></span></a><a class="admin-link" href="logout.php">Log Out</a></header>
<main class="page-wrap" style="width:min(900px,90%)"><span class="eyebrow">ADMINISTRATION</span><h1 style="font-size:34px">Welcome, <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Administrator'); ?></h1><p style="color:#68798a">Overview of MIS Laboratory access activities.</p>
<div class="stats-grid"><div class="stat-card"><span>Registered students</span><strong><?php echo $studentCount; ?></strong></div><div class="stat-card"><span>Today's entries</span><strong><?php echo $todayEntries; ?></strong></div><div class="stat-card"><span>Today's exits</span><strong><?php echo $todayExits; ?></strong></div></div>
<div class="admin-actions"><a href="students.php">Manage Students →</a><a href="access-logs.php">View Access Logs →</a><a href="reports.php">View Reports →</a></div>
<section class="form-card" style="margin-top:25px"><h2 style="margin-top:0;color:#10243a">Recent access activity</h2><?php if (!$recentLogs): ?><p>No access records have been created yet.</p><?php else: ?><div style="overflow-x:auto"><table class="data-table"><thead><tr><th>Matric Number</th><th>Activity</th><th>Date &amp; Time</th></tr></thead><tbody><?php foreach ($recentLogs as $log): ?><tr><td><?php echo htmlspecialchars($log['matric_no']); ?></td><td><?php echo htmlspecialchars($log['action']); ?></td><td><?php echo htmlspecialchars($log['recorded_at']); ?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></section></main><footer>© <?php echo date('Y'); ?> MIS Laboratory Access Control System</footer></body></html>