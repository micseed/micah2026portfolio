<?php
/**
 * Shared Header Template with Theme System Integration
 * ADS 133 - Web Content Management System (WCMS)
 */

if (!isset($page_title)) {
    $page_title = "Micah Sedigo | Web Developer & UI/UX Designer";
}

if (!isset($active_page)) {
    $active_page = "home";
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark" data-theme-preference="system">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  
  <title><?php echo htmlspecialchars($page_title); ?></title>
  <meta name="description" content="Professional portfolio and software engineering showcase featuring modern full-stack development, UI/UX architecture, and WCMS design.">
  <meta name="author" content="Micah Sedigo">

  <!-- Open Graph Meta -->
  <meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?>">
  <meta property="og:description" content="Professional portfolio featuring modern full-stack development, UI/UX architecture, and WCMS design.">
  <meta property="og:type" content="website">

  <!-- Typography: Plus Jakarta Sans, Outfit, and JetBrains Mono -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Primary Stylesheet with dynamic versioning to prevent browser caching -->
  <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">

  <!-- Zero-Flash Theme Initialization Script (Runs synchronously before page render) -->
  <script>
    (function () {
      try {
        var preference = localStorage.getItem('theme-preference') || 'system';
        var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        var effectiveTheme = preference === 'system' ? (prefersDark ? 'dark' : 'light') : preference;
        
        document.documentElement.setAttribute('data-theme', effectiveTheme);
        document.documentElement.setAttribute('data-theme-preference', preference);
      } catch (e) {
        // Fallback for sandboxed or restricted storage environments
        document.documentElement.setAttribute('data-theme', 'dark');
      }
    })();
  </script>
</head>
<body>

  <!-- Top Navigation Header with Dynamic Scroll Progress Bar -->
  <header class="site-header">
    <div class="scroll-progress-bar" id="scrollProgressBar" aria-hidden="true"></div>
    <div class="container nav-wrapper">
      
      <!-- Brand Identity -->
      <a href="index.php" class="brand-logo" aria-label="Micah Sedigo Portfolio Home">
        <span class="brand-name">Micah<span class="gradient-text">.dev</span></span>
      </a>

      <!-- Desktop Navigation Menu -->
      <nav class="nav-desktop" aria-label="Main Navigation">
        <div class="nav-links">
          <a href="index.php#about" class="<?php echo ($active_page === 'about') ? 'active' : ''; ?>">About</a>
          <a href="index.php#skills" class="<?php echo ($active_page === 'skills') ? 'active' : ''; ?>">Skills</a>
          <a href="index.php#projects" class="<?php echo ($active_page === 'projects') ? 'active' : ''; ?>">Projects</a>
          <a href="index.php#timeline" class="<?php echo ($active_page === 'timeline') ? 'active' : ''; ?>">Experience</a>
          <a href="contact.php" class="<?php echo ($active_page === 'contact') ? 'active' : ''; ?>">Contact</a>
        </div>
      </nav>

      <!-- Action Items & Theme Switcher -->
      <div class="header-actions">
        
        <!-- Segmented 3-Way Theme Switcher (Light / System / Dark) -->
        <div class="theme-switcher-segmented" role="group" aria-label="Theme Selection">
          <div class="theme-slider-indicator" aria-hidden="true"></div>
          
          <button type="button" class="theme-choice-btn" data-theme-choice="light" title="Switch to Light Theme" aria-label="Light Theme">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="5"></circle>
              <line x1="12" y1="1" x2="12" y2="3"></line>
              <line x1="12" y1="21" x2="12" y2="23"></line>
              <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
              <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
              <line x1="1" y1="12" x2="3" y2="12"></line>
              <line x1="21" y1="12" x2="23" y2="12"></line>
              <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
              <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
            </svg>
            <span class="d-none-sm">Light</span>
          </button>

          <button type="button" class="theme-choice-btn" data-theme-choice="system" title="Follow System Preference" aria-label="System Theme">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
              <line x1="8" y1="21" x2="16" y2="21"></line>
              <line x1="12" y1="17" x2="12" y2="21"></line>
            </svg>
            <span class="d-none-sm">Auto</span>
          </button>

          <button type="button" class="theme-choice-btn" data-theme-choice="dark" title="Switch to Dark Theme" aria-label="Dark Theme">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
            </svg>
            <span class="d-none-sm">Dark</span>
          </button>
        </div>

        <!-- Primary CTA Button -->
        <a href="contact.php" class="btn btn-primary btn-sm d-none-xs">
          <span>Get in Touch</span>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="5" y1="12" x2="19" y2="12"></line>
            <polyline points="12 5 19 12 12 19"></polyline>
          </svg>
        </a>

        <!-- Mobile Menu Hamburger Button -->
        <button type="button" class="mobile-nav-toggle" aria-label="Toggle Navigation Menu" aria-expanded="false">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="3" y1="12" x2="21" y2="12"></line>
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <line x1="3" y1="18" x2="21" y2="18"></line>
          </svg>
        </button>

      </div>
    </div>
  </header>

  <!-- Mobile Backdrop & Drawer -->
  <div class="mobile-nav-overlay" aria-hidden="true"></div>
  <aside class="mobile-nav-drawer" aria-label="Mobile Navigation">
    <div>
      <div style="display:flex; justify-content:space-between; align-items:center;">
        <a href="index.php" class="brand-logo">
          <span>Micah<span class="gradient-text">.dev</span></span>
        </a>
      </div>

      <nav class="mobile-nav-links">
        <a href="index.php#about">About</a>
        <a href="index.php#skills">Skills</a>
        <a href="index.php#projects">Projects</a>
        <a href="index.php#timeline">Experience</a>
        <a href="contact.php">Contact</a>
        <a href="admin/index.php" style="color: var(--accent-primary);">CMS Admin Portal &rarr;</a>
      </nav>
    </div>

    <div>
      <p style="font-size: var(--text-xs); color: var(--text-muted); margin-bottom: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em;">Color Theme</p>
      <div class="theme-switcher-segmented" style="width: 100%; justify-content: space-around;">
        <button type="button" class="theme-choice-btn" data-theme-choice="light" style="flex:1; display:flex; align-items:center; justify-content:center; gap:0.4rem;">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>
          <span>Light</span>
        </button>
        <button type="button" class="theme-choice-btn" data-theme-choice="system" style="flex:1; display:flex; align-items:center; justify-content:center; gap:0.4rem;">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>
          <span>Auto</span>
        </button>
        <button type="button" class="theme-choice-btn" data-theme-choice="dark" style="flex:1; display:flex; align-items:center; justify-content:center; gap:0.4rem;">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
          <span>Dark</span>
        </button>
      </div>
      <a href="contact.php" class="btn btn-primary" style="width: 100%; margin-top: 1.25rem;">Let's Talk</a>
    </div>
  </aside>

