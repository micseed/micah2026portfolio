<?php
/**
 * Admin - Edit Existing Project with Photo Upload
 * ADS 133 - Content Management System
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

require_login();

$projectId = $_GET['id'] ?? 1;
$project = get_project_by_id($projectId);

if (!$project) {
    header("Location: index.php");
    exit;
}

$active_admin_tab = 'projects';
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
        // Handle photo upload (falls back to existing photo if no new file selected)
        $existingImage = $project['image'] ?? '';
        $newImagePath = handle_project_image_upload('project_image', $existingImage);

        // Fallback: If user entered manual image path
        if (empty($newImagePath) && !empty($_POST['manual_image_path'])) {
            $newImagePath = trim($_POST['manual_image_path']);
        }

        $projectData = [
            'id' => $projectId,
            'title' => $title,
            'category' => $category,
            'category_slug' => $category_slug,
            'year' => $year,
            'client' => $client,
            'role' => $role,
            'image' => $newImagePath,
            'summary' => $summary,
            'description' => $description,
            'challenge' => $challenge,
            'solution' => $solution,
            'technologies' => $technologies,
            'features' => $features,
            'is_featured' => $is_featured
        ];

        save_project($projectData, $projectId);
        $project = get_project_by_id($projectId);
        $success = "Project '{$title}' successfully updated!";
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark" data-theme-preference="system">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Project #<?php echo htmlspecialchars($project['id']); ?> | Micah.dev CMS</title>
  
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
        <h1 style="font-weight: 800; letter-spacing: -0.02em;">Edit Project: <?php echo htmlspecialchars($project['title']); ?></h1>
        <p style="color: var(--text-muted); font-size: var(--text-sm); margin-top: 0.25rem;">
          Update details, replace or upload photos, and manage case study narratives.
        </p>
      </div>
      <div style="display: flex; gap: 0.75rem;">
        <a href="../project-detail.php?id=<?php echo urlencode($project['id']); ?>" target="_blank" class="btn btn-glass">
          <span>Preview Live Page &rarr;</span>
        </a>
        <a href="index.php" class="btn btn-secondary">
          &larr; Back to Projects
        </a>
      </div>
    </div>

    <?php if (!empty($success)): ?>
      <div class="alert-box alert-success" style="display: block; margin-bottom: 2rem;">
        <div class="alert-content">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
          <div>
            <strong>Success!</strong> <?php echo htmlspecialchars($success); ?>
            <div style="margin-top: 0.5rem;">
              <a href="../project-detail.php?id=<?php echo urlencode($project['id']); ?>" target="_blank" class="btn btn-primary btn-sm">View Public Case Study</a>
              <a href="index.php" class="btn btn-secondary btn-sm" style="margin-left: 0.5rem;">Return to Dashboard</a>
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
      <form action="edit-project.php?id=<?php echo urlencode($projectId); ?>" method="POST" enctype="multipart/form-data">
        
        <!-- Project Photo Upload / Replace Zone -->
        <div class="form-group" style="margin-bottom: 2rem;">
          <label class="form-label" style="font-size: var(--text-base); font-weight: 700; margin-bottom: 0.5rem;">
            Project Photo / Screenshot
          </label>

          <!-- Current Image Display -->
          <?php if (!empty($project['image']) && file_exists(__DIR__ . '/../' . $project['image'])): ?>
            <div style="display: flex; align-items: center; gap: 1.25rem; margin-bottom: 1rem; padding: 1rem; background: var(--bg-subtle); border-radius: var(--radius-md); border: 1px solid var(--border-subtle);">
              <img src="../<?php echo htmlspecialchars($project['image']); ?>" alt="Current Cover" style="width: 140px; height: 90px; object-fit: contain; background: var(--bg-surface-elevated); border-radius: var(--radius-sm); border: 1px solid var(--border-subtle);">
              <div>
                <strong style="display: block; font-size: var(--text-sm); color: var(--text-primary); margin-bottom: 0.25rem;">Current Photo</strong>
                <span style="font-size: var(--text-xs); color: var(--text-muted); font-family: var(--font-mono); display: block; margin-bottom: 0.35rem;"><?php echo htmlspecialchars($project['image']); ?></span>
                <span style="font-size: 0.72rem; color: var(--accent-emerald);">● Active image in gallery &amp; case study</span>
              </div>
            </div>
          <?php endif; ?>

          <div class="file-upload-card" id="drop-zone">
            <input type="file" id="project_image" name="project_image" accept="image/*" class="file-upload-input" onchange="previewImage(this)">
            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="margin: 0 auto 0.75rem auto; color: var(--accent-primary); display: block;"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
            <strong style="display: block; font-size: var(--text-sm); color: var(--text-primary); margin-bottom: 0.25rem;">
              Click here to upload a new replacement photo
            </strong>
            <p style="font-size: var(--text-xs); color: var(--text-muted); margin: 0;">
              Leave empty if you wish to keep the current image. Supports PNG, JPG, JPEG, WEBP or GIF.
            </p>
          </div>

          <!-- Live Image Preview Container -->
          <div id="image-preview-wrapper" style="display: none; margin-top: 1rem;" class="file-upload-preview">
            <img id="preview-img-el" src="" alt="New Preview" class="preview-thumb">
            <div>
              <strong id="preview-filename" style="display: block; font-size: var(--text-xs); color: var(--text-primary);">Selected Replacement</strong>
              <span style="font-size: 0.7rem; color: var(--accent-emerald);">Will replace the current photo upon saving</span>
            </div>
          </div>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
          <div class="form-group">
            <label class="form-label" for="title">Project Title *</label>
            <input type="text" id="title" name="title" class="form-control" value="<?php echo htmlspecialchars($project['title']); ?>" required>
          </div>

          <div class="form-group">
            <label class="form-label" for="category_slug">Category Filter *</label>
            <select id="category_slug" name="category_slug" class="form-control">
              <option value="webapp" <?php echo ($project['category_slug'] ?? '') === 'webapp' ? 'selected' : ''; ?>>Web Applications</option>
              <option value="uiux" <?php echo ($project['category_slug'] ?? '') === 'uiux' ? 'selected' : ''; ?>>UI/UX Mobile</option>
            </select>
          </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.5rem;">
          <div class="form-group">
            <label class="form-label" for="year">Year</label>
            <input type="text" id="year" name="year" class="form-control" value="<?php echo htmlspecialchars($project['year']); ?>">
          </div>
          <div class="form-group">
            <label class="form-label" for="role">My Role</label>
            <input type="text" id="role" name="role" class="form-control" value="<?php echo htmlspecialchars($project['role'] ?? ''); ?>">
          </div>
          <div class="form-group">
            <label class="form-label" for="client">Client / Context</label>
            <input type="text" id="client" name="client" class="form-control" value="<?php echo htmlspecialchars($project['client'] ?? ''); ?>">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="summary">Summary Headline *</label>
          <input type="text" id="summary" name="summary" class="form-control" value="<?php echo htmlspecialchars($project['summary']); ?>" required>
        </div>

        <div class="form-group">
          <label class="form-label" for="description">Detailed Description (Case Study)</label>
          <textarea id="description" name="description" class="form-control" rows="4"><?php echo htmlspecialchars($project['description'] ?? ''); ?></textarea>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
          <div class="form-group">
            <label class="form-label" for="challenge">The Challenge</label>
            <textarea id="challenge" name="challenge" class="form-control" rows="3"><?php echo htmlspecialchars($project['challenge'] ?? ''); ?></textarea>
          </div>
          <div class="form-group">
            <label class="form-label" for="solution">The Solution</label>
            <textarea id="solution" name="solution" class="form-control" rows="3"><?php echo htmlspecialchars($project['solution'] ?? ''); ?></textarea>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="technologies">Technologies Used (comma-separated)</label>
          <input type="text" id="technologies" name="technologies" class="form-control" value="<?php echo htmlspecialchars(implode(', ', (array)($project['technologies'] ?? []))); ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="features">Key Features (one per line)</label>
          <textarea id="features" name="features" class="form-control" rows="4"><?php echo htmlspecialchars(implode("\n", (array)($project['features'] ?? []))); ?></textarea>
        </div>

        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 2rem;">
          <input type="checkbox" id="is_featured" name="is_featured" value="1" <?php echo !empty($project['is_featured']) ? 'checked' : ''; ?> style="width: 18px; height: 18px; accent-color: var(--accent-primary);">
          <label for="is_featured" style="font-size: var(--text-sm); font-weight: 600; cursor: pointer;">
            Mark as Featured Project in Portfolio Gallery
          </label>
        </div>

        <div style="display: flex; gap: 1rem; border-top: 1px solid var(--border-subtle); padding-top: 1.5rem;">
          <button type="submit" class="btn btn-primary btn-lg">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
            <span>Update Project</span>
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
