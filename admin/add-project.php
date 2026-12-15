<?php
/**
 * Admin - Add New Project with Photo Upload
 * ADS 133 - Content Management System
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

require_login();

$active_admin_tab = 'add_project';
$success = "";
$error = "";

$request_method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($request_method === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $category_slug = trim($_POST['category_slug'] ?? 'webapp');
    $category = $category_slug === 'uiux' ? 'UI/UX Mobile' : 'Web Applications';
    $year = trim($_POST['year'] ?? date('Y'));
    $client = trim($_POST['client'] ?? '');
    $role = trim($_POST['role'] ?? '');
    $summary = trim($_POST['summary'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $challenge = trim($_POST['challenge'] ?? '');
    $solution = trim($_POST['solution'] ?? '');
    $technologies = trim($_POST['technologies'] ?? '');
    $features = trim($_POST['features'] ?? '');
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;

    if (empty($title) || empty($summary)) {
        $error = "Project title and summary headline are required fields.";
    } else {
        // Handle photo upload
        $imagePath = handle_project_image_upload('project_image', '');

        // Fallback: If user entered manual image path
        if (empty($imagePath) && !empty($_POST['manual_image_path'])) {
            $imagePath = trim($_POST['manual_image_path']);
        }

        $projectData = [
            'title' => $title,
            'category' => $category,
            'category_slug' => $category_slug,
            'year' => $year,
            'client' => $client,
            'role' => $role,
            'image' => $imagePath,
            'summary' => $summary,
            'description' => $description,
            'challenge' => $challenge,
            'solution' => $solution,
            'technologies' => $technologies,
            'features' => $features,
            'is_featured' => $is_featured
        ];

        $newId = save_project($projectData);
        if ($newId) {
            $success = "Project '{$title}' created successfully with photo and saved to portfolio showcase!";
        } else {
            $error = "Failed to save project. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark" data-theme-preference="system">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Project | Micah.dev CMS</title>
  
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
        <h1 style="font-weight: 800; letter-spacing: -0.02em;">Add New Project</h1>
        <p style="color: var(--text-muted); font-size: var(--text-sm); margin-top: 0.25rem;">
          Publish a new case study to your portfolio showcase with custom photo upload.
        </p>
      </div>
      <a href="index.php" class="btn btn-secondary">
        &larr; Back to Projects
      </a>
    </div>

    <?php if (!empty($success)): ?>
      <div class="alert-box alert-success" style="display: block; margin-bottom: 2rem;">
        <div class="alert-content">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
          <div>
            <strong>Success!</strong> <?php echo htmlspecialchars($success); ?>
            <div style="margin-top: 0.5rem;">
              <a href="index.php" class="btn btn-primary btn-sm">View in Projects Table</a>
              <a href="../index.php" target="_blank" class="btn btn-secondary btn-sm" style="margin-left: 0.5rem;">View Public Site</a>
            </div>
          </div>
        </div>
      </div>
    <?php elseif (!empty($error)): ?>
      <div class="alert-box alert-error" style="display: block; margin-bottom: 2rem;">
        <div class="alert-content">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
          <span><?php echo htmlspecialchars($error); ?></span>
        </div>
      </div>
    <?php endif; ?>

    <div class="bento-card" style="padding: 2.5rem;">
      <form action="add-project.php" method="POST" enctype="multipart/form-data">
        
        <!-- Project Photo Upload Zone -->
        <div class="form-group" style="margin-bottom: 2rem;">
          <label class="form-label" style="font-size: var(--text-base); font-weight: 700; margin-bottom: 0.5rem;">
            Project Photo / Screenshot *
          </label>
          <div class="file-upload-card" id="drop-zone">
            <input type="file" id="project_image" name="project_image" accept="image/*" class="file-upload-input" onchange="previewImage(this)">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="margin: 0 auto 0.75rem auto; color: var(--accent-primary); display: block;"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
            <strong style="display: block; font-size: var(--text-sm); color: var(--text-primary); margin-bottom: 0.25rem;">
              Click to choose a photo or drag and drop image here
            </strong>
            <p style="font-size: var(--text-xs); color: var(--text-muted); margin: 0;">
              Supports PNG, JPG, JPEG, WEBP or GIF. Shows whole without cropping.
            </p>
          </div>

          <!-- Live Image Preview Container -->
          <div id="image-preview-wrapper" style="display: none; margin-top: 1rem;" class="file-upload-preview">
            <img id="preview-img-el" src="" alt="Preview" class="preview-thumb">
            <div>
              <strong id="preview-filename" style="display: block; font-size: var(--text-xs); color: var(--text-primary);">Selected File</strong>
              <span style="font-size: 0.7rem; color: var(--accent-emerald);">Ready to upload upon saving</span>
            </div>
          </div>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
          <div class="form-group">
            <label class="form-label" for="title">Project Title *</label>
            <input type="text" id="title" name="title" class="form-control" placeholder="e.g. Smart Barangay Information Portal" required>
          </div>

          <div class="form-group">
            <label class="form-label" for="category_slug">Category Filter *</label>
            <select id="category_slug" name="category_slug" class="form-control">
              <option value="webapp" selected>Web Applications</option>
              <option value="uiux">UI/UX Mobile</option>
            </select>
          </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.5rem;">
          <div class="form-group">
            <label class="form-label" for="year">Year</label>
            <input type="text" id="year" name="year" class="form-control" value="<?php echo date('Y'); ?>">
          </div>
          <div class="form-group">
            <label class="form-label" for="role">My Role</label>
            <input type="text" id="role" name="role" class="form-control" placeholder="e.g. Web Developer & UI Designer" value="Web Developer">
          </div>
          <div class="form-group">
            <label class="form-label" for="client">Client / Context</label>
            <input type="text" id="client" name="client" class="form-control" placeholder="e.g. Department of ICT / Academic Project">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="summary">Summary Headline *</label>
          <input type="text" id="summary" name="summary" class="form-control" placeholder="A concise 1-2 sentence overview shown on portfolio cards..." required>
        </div>

        <div class="form-group">
          <label class="form-label" for="description">Detailed Description (Case Study)</label>
          <textarea id="description" name="description" class="form-control" rows="4" placeholder="In-depth narrative of project background, system scope, and user objectives..."></textarea>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
          <div class="form-group">
            <label class="form-label" for="challenge">The Challenge</label>
            <textarea id="challenge" name="challenge" class="form-control" rows="3" placeholder="What pain point, manual bottleneck, or design challenge did this address?"></textarea>
          </div>
          <div class="form-group">
            <label class="form-label" for="solution">The Solution</label>
            <textarea id="solution" name="solution" class="form-control" rows="3" placeholder="How did you engineer the application or design the interface to resolve it?"></textarea>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="technologies">Technologies Used (comma-separated)</label>
          <input type="text" id="technologies" name="technologies" class="form-control" placeholder="PHP, MySQL, JavaScript, Tailwind CSS, HTML5">
        </div>

        <div class="form-group">
          <label class="form-label" for="features">Key Features (one per line)</label>
          <textarea id="features" name="features" class="form-control" rows="4" placeholder="Secure role-based dashboard for staff&#10;Real-time progress progression indicators&#10;Responsive UI tailored for desktop and mobile devices"></textarea>
        </div>

        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 2rem;">
          <input type="checkbox" id="is_featured" name="is_featured" value="1" checked style="width: 18px; height: 18px; accent-color: var(--accent-primary);">
          <label for="is_featured" style="font-size: var(--text-sm); font-weight: 600; cursor: pointer;">
            Mark as Featured Project in Portfolio Gallery
          </label>
        </div>

        <div style="display: flex; gap: 1rem; border-top: 1px solid var(--border-subtle); padding-top: 1.5rem;">
          <button type="submit" class="btn btn-primary btn-lg">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            <span>Publish Project</span>
          </button>
          <a href="index.php" class="btn btn-secondary btn-lg">Cancel</a>
        </div>

      </form>
    </div>
  </main>

  <script src="../assets/js/theme.js"></script>
  <script>
    function previewImage(input) {
      if (input.files && input.files[0]) {
        var file = input.files[0];
        var reader = new FileReader();
        reader.onload = function(e) {
          document.getElementById('preview-img-el').src = e.target.result;
          document.getElementById('preview-filename').textContent = file.name;
          document.getElementById('image-preview-wrapper').style.display = 'flex';
        };
        reader.readAsDataURL(file);
      }
    }
  </script>
</body>
</html>
