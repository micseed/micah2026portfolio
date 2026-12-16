<?php
/**
 * Global Admin Top Navigation Bar
 * ADS 133 - Content Management System
 * 
 * Provides top-level navigation, active section indicators, quick live site preview,
 * icon-based theme toggle (no emojis), and admin session controls.
 * Starts to the right of the full-height side panel (does not sit above it).
 */
$active_admin_tab = $active_admin_tab ?? 'projects';
?>
<header class="admin-top-navbar">
  <div class="admin-navbar-inner">
    
    <!-- Left: Mobile Menu Toggle & Brand -->
    <div class="admin-navbar-brand-group">
      <button type="button" class="admin-mobile-toggle" id="adminMobileToggle" aria-label="Toggle Navigation Menu">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <line x1="3" y1="12" x2="21" y2="12"></line>
          <line x1="3" y1="6" x2="21" y2="6"></line>
          <line x1="3" y1="18" x2="21" y2="18"></line>
        </svg>
      </button>

      <!-- Mobile Brand (shown when sidebar is hidden in drawer on mobile) -->
      <a href="index.php" class="admin-nav-brand admin-mobile-brand">
        <span class="brand-text">Micah<span class="brand-dot">.dev</span></span>
        <span class="admin-badge-pill">CMS</span>
      </a>
    </div>

    <!-- Center: Primary Horizontal Navigation Bar -->
    <nav class="admin-navbar-links" id="adminNavbarLinks">
      <a href="index.php" class="navbar-link <?php echo $active_admin_tab === 'projects' ? 'active' : ''; ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <rect x="3" y="3" width="7" height="7"></rect>
          <rect x="14" y="3" width="7" height="7"></rect>
          <rect x="14" y="14" width="7" height="7"></rect>
          <rect x="3" y="14" width="7" height="7"></rect>
        </svg>
        <span>Projects</span>
      </a>

      <a href="add-project.php" class="navbar-link <?php echo $active_admin_tab === 'add_project' ? 'active' : ''; ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="12" r="10"></circle>
          <line x1="12" y1="8" x2="12" y2="16"></line>
          <line x1="8" y1="12" x2="16" y2="12"></line>
        </svg>
        <span>Add Project</span>
      </a>

      <a href="edit-about.php" class="navbar-link <?php echo $active_admin_tab === 'about' ? 'active' : ''; ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
          <circle cx="12" cy="7" r="4"></circle>
        </svg>
        <span>Hero &amp; About</span>
      </a>

      <a href="edit-skills.php" class="navbar-link <?php echo $active_admin_tab === 'skills' ? 'active' : ''; ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
        </svg>
        <span>Skills</span>
      </a>

      <a href="edit-experience.php" class="navbar-link <?php echo $active_admin_tab === 'experience' ? 'active' : ''; ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
          <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
        </svg>
        <span>Experience</span>
      </a>

      <a href="edit-education.php" class="navbar-link <?php echo $active_admin_tab === 'education' ? 'active' : ''; ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
          <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
        </svg>
        <span>Education</span>
      </a>
    </nav>

    <!-- Right: Actions, Theme Switcher (Icons, No Emojis), Live Site, Logout -->
    <div class="admin-navbar-actions">
      
      <!-- Live Site Button with SVG Icon -->
      <a href="../index.php" target="_blank" class="btn btn-glass btn-sm navbar-action-btn" title="Open Public Portfolio in New Tab">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
          <polyline points="15 3 21 3 21 9"></polyline>
          <line x1="10" y1="14" x2="21" y2="3"></line>
        </svg>
        <span class="btn-text-desktop">View Live Site</span>
      </a>

      <!-- Theme Switcher with SVG Icons (Zero Emojis) -->
      <div class="theme-switcher-segmented navbar-theme-switcher" role="radiogroup" aria-label="Theme mode switcher">
        <button type="button" class="theme-choice-btn" data-theme-choice="light" title="Light Theme Mode" aria-label="Light Theme">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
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
        </button>
        <button type="button" class="theme-choice-btn" data-theme-choice="system" title="System Preference Mode" aria-label="System Theme">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
            <line x1="8" y1="21" x2="16" y2="21"></line>
            <line x1="12" y1="17" x2="12" y2="21"></line>
          </svg>
        </button>
        <button type="button" class="theme-choice-btn" data-theme-choice="dark" title="Dark Theme Mode" aria-label="Dark Theme">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
          </svg>
        </button>
      </div>

      <!-- Logout Button with SVG Icon -->
      <a href="logout.php" class="btn btn-secondary btn-sm navbar-logout-btn" title="Sign Out of Admin CMS">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
          <polyline points="16 17 21 12 16 7"></polyline>
          <line x1="21" y1="12" x2="9" y2="12"></line>
        </svg>
        <span class="btn-text-desktop">Logout</span>
      </a>

    </div>

  </div>
</header>

<!-- Bottom-Right Bubble Success Notification (Runs 6 Seconds) -->
<?php include __DIR__ . '/toast.php'; ?>

<script>
  (function () {
    document.addEventListener('click', function (e) {
      var toggle = e.target.closest('#adminMobileToggle');
      var sidebar = document.getElementById('adminSidebar');
      if (!sidebar) return;

      if (toggle) {
        e.preventDefault();
        e.stopPropagation();
        var isOpen = sidebar.classList.toggle('open');
        toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        return;
      }

      if (sidebar.classList.contains('open') && !sidebar.contains(e.target)) {
        sidebar.classList.remove('open');
        var btn = document.getElementById('adminMobileToggle');
        if (btn) btn.setAttribute('aria-expanded', 'false');
      }
    });
  })();
</script>
