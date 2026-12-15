<?php
/**
 * Admin Login Page
 * ADS 133 - Web Content Management System (WCMS)
 */

require_once __DIR__ . '/../includes/auth.php';

// If already logged in, redirect to dashboard
if (is_logged_in()) {
    header("Location: index.php");
    exit;
}

$error = "";

$request_method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($request_method === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (authenticate_admin($username, $password)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid administrator credentials. (Default: admin / admin123)";
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark" data-theme-preference="system">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CMS Admin Login | Micah.dev</title>
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">
  
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/admin.css">

  <script>
    (function () {
      try {
        var preference = localStorage.getItem('theme-preference') || 'system';
        var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        var effectiveTheme = preference === 'system' ? (prefersDark ? 'dark' : 'light') : preference;
        document.documentElement.setAttribute('data-theme', effectiveTheme);
        document.documentElement.setAttribute('data-theme-preference', preference);
      } catch (e) {}
    })();
  </script>
</head>
<body style="background: var(--bg-body);">

  <div class="admin-login-wrapper">
    <div class="admin-login-card">
      
      <div style="text-align: center; margin-bottom: 2rem;">
        <h2 style="font-size: var(--text-3xl); font-weight: 800; letter-spacing: -0.02em; margin-bottom: 0.25rem;">
          Micah<span style="color: var(--accent-primary);">.dev</span>
        </h2>
        <span class="admin-pill" style="display: inline-block; margin-bottom: 0.75rem;">Content Management System</span>
        <p style="color: var(--text-muted); font-size: var(--text-xs);">Administrative Control Dashboard</p>
      </div>

      <?php if (!empty($error)): ?>
        <div class="alert-box alert-error" style="display: block; margin-bottom: 1.5rem;">
          <div class="alert-content">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
            <span><?php echo htmlspecialchars($error); ?></span>
          </div>
        </div>
      <?php endif; ?>

      <form action="login.php" method="POST">
        <div class="form-group">
          <label for="username" class="form-label">Username</label>
          <input type="text" id="username" name="username" class="form-control" placeholder="admin" required autofocus>
        </div>

        <div class="form-group">
          <label for="password" class="form-label">Password</label>
          <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
          <p style="font-size: 0.7rem; color: var(--text-muted); margin-top: 0.35rem;">Default Demo Password: <code>admin123</code></p>
        </div>

        <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; margin-top: 1rem;">
          <span>Authenticate &amp; Enter</span>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
        </button>
      </form>

      <div style="text-align: center; margin-top: 1.75rem;">
        <a href="../index.php" style="font-size: var(--text-xs); color: var(--text-muted); text-decoration: underline;">
          &larr; Return to Public Portfolio
        </a>
      </div>

    </div>
  </div>

  <script src="../assets/js/theme.js"></script>
</body>
</html>
