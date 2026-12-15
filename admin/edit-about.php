<?php
/**
 * Admin - Edit Hero & About Section Content
 * ADS 133 - Content Management System
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/content.php';

require_login();

$site_content = get_site_content();
$active_admin_tab = 'about';
$success = "";
$error = "";

$request_method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($request_method === 'POST') {
    // Hero Section Data
    $site_content['hero']['name'] = trim($_POST['name'] ?? 'Micah Sedigo');
    $site_content['hero']['role_headline'] = trim($_POST['role_headline'] ?? 'Web Developer & UI/UX Designer');
    $site_content['hero']['intro'] = trim($_POST['intro'] ?? '');
    $site_content['hero']['bio'] = trim($_POST['bio'] ?? '');
    $site_content['hero']['years_exp'] = trim($_POST['years_exp'] ?? '3+');
    $site_content['hero']['years_label'] = trim($_POST['years_label'] ?? 'Years Experience');
    $site_content['hero']['projects_count'] = trim($_POST['projects_count'] ?? '5');
    $site_content['hero']['projects_label'] = trim($_POST['projects_label'] ?? 'Projects Developed');
    $site_content['hero']['location'] = trim($_POST['location'] ?? 'Zamboanga City, Philippines');
    $site_content['hero']['availability'] = trim($_POST['availability'] ?? 'Direct availability from Zamboanga City, Philippines');
    $site_content['hero']['email'] = trim($_POST['email'] ?? 'micahsedigo200615@gmail.com');
    $site_content['hero']['github'] = trim($_POST['github'] ?? 'https://github.com/micseed');
    $site_content['hero']['linkedin'] = trim($_POST['linkedin'] ?? '');
    $site_content['hero']['avatar'] = !empty($_POST['avatar']) ? trim($_POST['avatar']) : ($site_content['hero']['avatar'] ?? 'assets/images/MicahSedigo_Photo.jpg');

    // About Section Data
    $site_content['about']['bio_title'] = trim($_POST['bio_title'] ?? 'Driven by Craftsmanship & Precision');
    $site_content['about']['bio_p1'] = trim($_POST['bio_p1'] ?? '');
    $site_content['about']['bio_p2'] = trim($_POST['bio_p2'] ?? '');

    // Principles (one per line)
    $principlesRaw = trim($_POST['principles'] ?? '');
    $site_content['about']['principles'] = array_values(array_filter(array_map('trim', explode("\n", $principlesRaw))));

    // Key Tech (comma-separated)
    $keyTechRaw = trim($_POST['key_tech'] ?? '');
    $site_content['about']['key_tech'] = array_values(array_filter(array_map('trim', explode(',', $keyTechRaw))));

    if (save_site_content($site_content)) {
        $success = "Hero and About section content successfully updated and saved!";
        $site_content = get_site_content();
    } else {
        $error = "Failed to save content. Please check file permissions.";
    }
}

$hero = $site_content['hero'] ?? [];
$about = $site_content['about'] ?? [];
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark" data-theme-preference="system">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Hero &amp; About | Micah.dev CMS</title>
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Outfit:wght@600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
  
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
<body class="admin-body">

  <!-- Global Admin Top Navigation Bar -->
  <?php include __DIR__ . '/navbar.php'; ?>

  <!-- Shared Admin Sidebar -->
  <?php include __DIR__ . '/sidebar.php'; ?>

  <main class="admin-main">
    <div class="admin-topbar">
      <div>
        <h1 style="font-weight: 800; letter-spacing: -0.02em;">Edit Hero &amp; About Sections</h1>
        <p style="color: var(--text-muted); font-size: var(--text-sm); margin-top: 0.25rem;">
          Customize your bio narrative, headline, stat numbers, location, contact, and core principles.
        </p>
      </div>
      <div style="display: flex; gap: 0.75rem;">
        <a href="../index.php#about" target="_blank" class="btn btn-glass">
          <span>View Section Live &rarr;</span>
        </a>
        <a href="index.php" class="btn btn-secondary">
          &larr; Back to Dashboard
        </a>
      </div>
    </div>

    <?php if (!empty($error)): ?>
      <div class="alert-box alert-error" style="display: block; margin-bottom: 2rem;">
        <div class="alert-content">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
          <span><?php echo htmlspecialchars($error); ?></span>
        </div>
      </div>
    <?php endif; ?>

    <form action="edit-about.php" method="POST">
      
      <!-- Card 1: Hero Section Details -->
      <div class="bento-card" style="padding: 2.25rem; margin-bottom: 2rem;">
        <h3 style="font-size: var(--text-xl); font-weight: 700; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
          <span class="section-icon-badge">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
          </span>
          <span>1. Hero Intro &amp; Identification</span>
        </h3>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
          <div class="form-group">
            <label class="form-label" for="name">Full Display Name *</label>
            <input type="text" id="name" name="name" class="form-control" value="<?php echo htmlspecialchars($hero['name'] ?? ''); ?>" required>
          </div>

          <div class="form-group">
            <label class="form-label" for="role_headline">Role Headline *</label>
            <input type="text" id="role_headline" name="role_headline" class="form-control" value="<?php echo htmlspecialchars($hero['role_headline'] ?? ''); ?>" placeholder="e.g. Web Developer & UI/UX Designer" required>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="intro">Hero Intro Sentence</label>
          <input type="text" id="intro" name="intro" class="form-control" value="<?php echo htmlspecialchars($hero['intro'] ?? ''); ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="bio">Hero Philosophy / Value Proposition</label>
          <textarea id="bio" name="bio" class="form-control" rows="2"><?php echo htmlspecialchars($hero['bio'] ?? ''); ?></textarea>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 1.25rem;">
          <div class="form-group">
            <label class="form-label" for="years_exp">Experience Number</label>
            <input type="text" id="years_exp" name="years_exp" class="form-control" value="<?php echo htmlspecialchars($hero['years_exp'] ?? '3+'); ?>">
          </div>
          <div class="form-group">
            <label class="form-label" for="years_label">Experience Label</label>
            <input type="text" id="years_label" name="years_label" class="form-control" value="<?php echo htmlspecialchars($hero['years_label'] ?? 'Years Experience'); ?>">
          </div>
          <div class="form-group">
            <label class="form-label" for="projects_count">Projects Count</label>
            <input type="text" id="projects_count" name="projects_count" class="form-control" value="<?php echo htmlspecialchars($hero['projects_count'] ?? '5'); ?>">
          </div>
          <div class="form-group">
            <label class="form-label" for="projects_label">Projects Label</label>
            <input type="text" id="projects_label" name="projects_label" class="form-control" value="<?php echo htmlspecialchars($hero['projects_label'] ?? 'Projects Developed'); ?>">
          </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
          <div class="form-group">
            <label class="form-label" for="location">Location</label>
            <input type="text" id="location" name="location" class="form-control" value="<?php echo htmlspecialchars($hero['location'] ?? ''); ?>">
          </div>
          <div class="form-group">
            <label class="form-label" for="availability">Availability Notice</label>
            <input type="text" id="availability" name="availability" class="form-control" value="<?php echo htmlspecialchars($hero['availability'] ?? ''); ?>">
          </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.25rem;">
          <div class="form-group">
            <label class="form-label" for="email">Contact Email</label>
            <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($hero['email'] ?? ''); ?>">
          </div>
          <div class="form-group">
            <label class="form-label" for="github">GitHub Profile URL</label>
            <input type="text" id="github" name="github" class="form-control" value="<?php echo htmlspecialchars($hero['github'] ?? ''); ?>">
          </div>
          <div class="form-group">
            <label class="form-label" for="linkedin">LinkedIn Profile URL</label>
            <input type="text" id="linkedin" name="linkedin" class="form-control" value="<?php echo htmlspecialchars($hero['linkedin'] ?? ''); ?>">
          </div>
        </div>
      </div>

      <!-- Card 2: About Me & Bento Story -->
      <div class="bento-card" style="padding: 2.25rem; margin-bottom: 2rem;">
        <h3 style="font-size: var(--text-xl); font-weight: 700; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
          <span class="section-icon-badge">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
          </span>
          <span>2. About Narrative &amp; Principles</span>
        </h3>

        <div class="form-group">
          <label class="form-label" for="bio_title">Bio Story Heading</label>
          <input type="text" id="bio_title" name="bio_title" class="form-control" value="<?php echo htmlspecialchars($about['bio_title'] ?? ''); ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="bio_p1">Bio Paragraph 1 (Craft &amp; Experience)</label>
          <textarea id="bio_p1" name="bio_p1" class="form-control" rows="3"><?php echo htmlspecialchars($about['bio_p1'] ?? ''); ?></textarea>
        </div>

        <div class="form-group">
          <label class="form-label" for="bio_p2">Bio Paragraph 2 (Current Focus &amp; Growth)</label>
          <textarea id="bio_p2" name="bio_p2" class="form-control" rows="3"><?php echo htmlspecialchars($about['bio_p2'] ?? ''); ?></textarea>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
          <div class="form-group">
            <label class="form-label" for="principles">Core Development Principles (one per line)</label>
            <textarea id="principles" name="principles" class="form-control" rows="4"><?php echo htmlspecialchars(implode("\n", (array)($about['principles'] ?? []))); ?></textarea>
          </div>

          <div class="form-group">
            <label class="form-label" for="key_tech">Key Technologies Bento Tags (comma-separated)</label>
            <textarea id="key_tech" name="key_tech" class="form-control" rows="4"><?php echo htmlspecialchars(implode(', ', (array)($about['key_tech'] ?? []))); ?></textarea>
          </div>
        </div>
      </div>

      <!-- Action Footer -->
      <div style="display: flex; gap: 1rem; padding-bottom: 3rem;">
        <button type="submit" class="btn btn-primary btn-lg">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
          <span>Save Changes</span>
        </button>
        <a href="index.php" class="btn btn-secondary btn-lg">Back to Dashboard</a>
      </div>

    </form>
  </main>

  <script src="../assets/js/theme.js"></script>
</body>
</html>

