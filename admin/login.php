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
        $error = "Invalid administrator credentials.";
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
          <div style="position: relative;">
            <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" style="padding-right: 2.75rem;" required>
            <button type="button" id="togglePasswordBtn" aria-label="Show password" title="Show password" style="position: absolute; right: 0.75rem; top: 50%; transform: translateY(-50%); background: transparent; border: none; color: var(--text-muted); cursor: pointer; padding: 0.25rem; display: inline-flex; align-items: center; justify-content: center;">
              <svg id="eyeIconOpen" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                <circle cx="12" cy="12" r="3"></circle>
              </svg>
              <svg id="eyeIconClosed" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                <line x1="1" y1="1" x2="23" y2="23"></line>
              </svg>
            </button>
          </div>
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
  <script>
    (function () {
      var pwdInput = document.getElementById('password');
      var toggleBtn = document.getElementById('togglePasswordBtn');
      var eyeOpen = document.getElementById('eyeIconOpen');
      var eyeClosed = document.getElementById('eyeIconClosed');
      if (pwdInput && toggleBtn) {
        toggleBtn.addEventListener('click', function () {
          var isPassword = pwdInput.type === 'password';
          pwdInput.type = isPassword ? 'text' : 'password';
          eyeOpen.style.display = isPassword ? 'none' : 'block';
          eyeClosed.style.display = isPassword ? 'block' : 'none';
          toggleBtn.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
          toggleBtn.setAttribute('title', isPassword ? 'Hide password' : 'Show password');
        });
      }
    })();
  </script>
</body>
</html>
