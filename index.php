<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MIS Laboratory Access Control</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header class="topbar">
    <a class="brand" href="index.php"><span class="brand-mark"><img src="https://cdn.dribbble.com/userupload/31367731/file/original-d451d80c70c2e50bf187264e0822f523.png" alt="Codeanik logo"></span><span>Codeanik<span class="brand-sub">ACCESS CONTROL SYSTEM</span></span></a>
    <a class="admin-link" href="admin/login.php">Admin Login</a>
  </header>
  <main class="hero">
    <div class="hero-copy">
      <span class="eyebrow">FEDERAL POLYTECHNIC BIDA</span>
      <h1>Welcome to the <span>MIS Laboratory</span></h1>
      <p>A simple and secure way to manage laboratory access. Enter your student matriculation number to verify your access.</p>
      <a class="primary-btn" href="student/access.php">Verify Student Access <span aria-hidden="true">→</span></a>
      <div class="secure-note"><span class="status-dot"></span> Student access verification portal</div>
    </div>
    <div class="hero-panel">
      <div class="panel-icon">⌁</div>
      <h2>Laboratory Access</h2>
      <p>Only registered and authorised students can access the laboratory.</p>
      <div class="panel-line"><span>Student verification</span><strong>Required</strong></div>
      <div class="panel-line"><span>Access records</span><strong>Tracked</strong></div>
      <div class="panel-line"><span>System status</span><strong class="online">Online</strong></div>
    </div>
  </main>
  <footer>© <?php echo date('Y'); ?> MIS Laboratory Access Control System</footer>
  <script src="assets/js/script.js"></script>
</body>
</html>