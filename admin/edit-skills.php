<?php
/**
 * Admin - Edit Technical Skills & Toolkit (Add Modal, Delete Modal, Edit Each or Save All)
 * ADS 133 - Content Management System
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/content.php';

require_login();

$site_content = get_site_content();
$active_admin_tab = 'skills';
$success = "";
$error = "";

$request_method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($request_method === 'POST') {
    $action = $_POST['action'] ?? 'save_all';

    // 1. ADD VIA MODAL
    if ($action === 'add_single') {
        $newTitle = trim($_POST['new_title'] ?? '');
        $newSubtitle = trim($_POST['new_subtitle'] ?? '');
        $newSkillsRaw = trim($_POST['new_skills'] ?? '');

        if (empty($newTitle)) {
            $error = "Category title is required.";
        } else {
            $skillsArray = array_values(array_filter(array_map('trim', explode(',', $newSkillsRaw))));
            $newCat = [
                'id' => count($site_content['skills'] ?? []) + 1,
                'slug' => 'cat_' . (count($site_content['skills'] ?? []) + 1),
                'title' => $newTitle,
                'subtitle' => $newSubtitle,
                'skills' => $skillsArray
            ];
            $site_content['skills'][] = $newCat;
            if (save_site_content($site_content)) {
                $success = "Skill category '{$newTitle}' added successfully!";
                $site_content = get_site_content();
            } else {
                $error = "Failed to add category. Please check permissions.";
            }
        }
    }
    // 2. DELETE VIA MODAL
    elseif ($action === 'delete_single') {
        $deleteIdx = isset($_POST['delete_index']) ? intval($_POST['delete_index']) : -1;
        if ($deleteIdx >= 0 && isset($site_content['skills'][$deleteIdx])) {
            $deletedTitle = $site_content['skills'][$deleteIdx]['title'] ?? 'Category';
            array_splice($site_content['skills'], $deleteIdx, 1);
            if (save_site_content($site_content)) {
                $success = "Category '{$deletedTitle}' was deleted successfully.";
                $site_content = get_site_content();
            } else {
                $error = "Failed to delete category.";
            }
        } else {
            $error = "Invalid category index selected for deletion.";
        }
    }
    // 3. EDIT EACH (SAVE SINGLE CATEGORY)
    elseif ($action === 'save_single') {
        $singleIdx = isset($_POST['single_index']) ? intval($_POST['single_index']) : -1;
        $singleTitle = trim($_POST['single_title'] ?? '');
        $singleSubtitle = trim($_POST['single_subtitle'] ?? '');
        $singleSkillsRaw = trim($_POST['single_skills'] ?? '');

        if ($singleIdx >= 0 && isset($site_content['skills'][$singleIdx])) {
            if (empty($singleTitle)) {
                $error = "Category title cannot be empty.";
            } else {
                $skillsArray = array_values(array_filter(array_map('trim', explode(',', $singleSkillsRaw))));
                $site_content['skills'][$singleIdx]['title'] = $singleTitle;
                $site_content['skills'][$singleIdx]['subtitle'] = $singleSubtitle;
                $site_content['skills'][$singleIdx]['skills'] = $skillsArray;

                if (save_site_content($site_content)) {
                    $success = "Category '{$singleTitle}' updated successfully!";
                    $site_content = get_site_content();
                } else {
                    $error = "Failed to update category.";
                }
            }
        } else {
            $error = "Invalid category selected.";
        }
    }
    // 4. SAVE ALL CHANGES
    else {
        $categories = [];
        $titles = $_POST['cat_title'] ?? [];
        $subtitles = $_POST['cat_subtitle'] ?? [];
        $skillsList = $_POST['cat_skills'] ?? [];

        foreach ($titles as $idx => $t) {
            $trimmedTitle = trim($t);
            if (!empty($trimmedTitle)) {
                $rawSkills = $skillsList[$idx] ?? '';
                $skillsArray = array_values(array_filter(array_map('trim', explode(',', $rawSkills))));
                $categories[] = [
                    'id' => $idx + 1,
                    'slug' => 'cat_' . ($idx + 1),
                    'title' => $trimmedTitle,
                    'subtitle' => trim($subtitles[$idx] ?? ''),
                    'skills' => $skillsArray
                ];
            }
        }

        if (!empty($categories)) {
            $site_content['skills'] = $categories;
            if (save_site_content($site_content)) {
                $success = "All skill categories successfully saved and synced to database!";
                $site_content = get_site_content();
            } else {
                $error = "Failed to save skills. Please check file/database permissions.";
            }
        } else {
            $error = "At least one skill category is required.";
        }
    }
}

$skillCategories = $site_content['skills'] ?? [];
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark" data-theme-preference="system">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Skills &amp; Tooling | Micah.dev CMS</title>
  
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
        <h1 style="font-weight: 800; letter-spacing: -0.02em;">Technical Capabilities &amp; Tooling</h1>
        <p style="color: var(--text-muted); font-size: var(--text-sm); margin-top: 0.25rem;">
          Add categories via modal, edit each category individually or save all changes at once.
        </p>
      </div>
      <div style="display: flex; gap: 0.75rem;">
        <button type="button" class="btn btn-primary" onclick="openAddModal()">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
          <span>Add New Category</span>
        </button>
        <a href="index.php" class="btn btn-secondary">
          &larr; Dashboard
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

    <!-- Main Form for Bulk "Save All Changes" -->
    <form action="edit-skills.php" method="POST" id="allSkillsForm">
      <input type="hidden" name="action" value="save_all">
      
      <div id="skills-container" style="display: flex; flex-direction: column; gap: 1.5rem; margin-bottom: 2rem;">
        <?php foreach ($skillCategories as $idx => $cat): ?>
          <div class="bento-card skill-card-item" id="skill-card-<?php echo $idx; ?>" style="padding: 2rem; position: relative;">
            
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.25rem; border-bottom: 1px solid var(--border-subtle); padding-bottom: 0.85rem;">
              <h3 style="font-size: var(--text-base); font-weight: 700; display: flex; align-items: center; gap: 0.6rem; margin: 0;">
                <span class="card-icon-badge" style="width: 28px; height: 28px;">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                </span>
                <span class="cat-label-title"><?php echo htmlspecialchars($cat['title']); ?></span>
              </h3>

              <div class="card-header-actions">
                <!-- Save Single Category Button -->
                <button type="button" class="btn btn-secondary btn-sm" onclick="saveSingleCategory(<?php echo $idx; ?>)" title="Save changes to this category only">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  <span>Save</span>
                </button>

                <!-- Delete Category Modal Trigger -->
                <button type="button" class="btn btn-glass btn-sm" style="color: #ef4444;" onclick="openDeleteModal(<?php echo $idx; ?>, '<?php echo htmlspecialchars(addslashes($cat['title'])); ?>')" title="Delete this category">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                  <span>Delete</span>
                </button>
              </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.25rem;">
              <div class="form-group">
                <label class="form-label">Category Title *</label>
                <input type="text" name="cat_title[]" id="cat_title_<?php echo $idx; ?>" class="form-control" value="<?php echo htmlspecialchars($cat['title']); ?>" placeholder="e.g. Mobile Development & Frameworks" required oninput="updateCatTitle(this)">
              </div>

              <div class="form-group">
                <label class="form-label">Sub-label / Description</label>
                <input type="text" name="cat_subtitle[]" id="cat_subtitle_<?php echo $idx; ?>" class="form-control" value="<?php echo htmlspecialchars($cat['subtitle'] ?? ''); ?>" placeholder="e.g. Flutter, React Native & Cross-Platform">
              </div>
            </div>

            <div class="form-group">
              <label class="form-label">Skill Chips / Technologies (comma-separated) *</label>
              <textarea name="cat_skills[]" id="cat_skills_<?php echo $idx; ?>" class="form-control" rows="3" placeholder="HTML5, CSS3, JavaScript, etc."><?php echo htmlspecialchars(implode(', ', (array)($cat['skills'] ?? []))); ?></textarea>
              <p style="font-size: 0.72rem; color: var(--text-muted); margin-top: 0.35rem;">
                Enter skills separated by commas. Each item renders as an individual tag chip.
              </p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Action Footer for "Save All Changes" -->
      <div style="display: flex; gap: 1rem; align-items: center; padding-bottom: 3rem;">
        <button type="submit" class="btn btn-primary btn-lg">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
          <span>Save All Changes</span>
        </button>

        <button type="button" class="btn btn-secondary btn-lg" onclick="openAddModal()">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width: 16px; height: 16px;"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
          <span>Add New Category</span>
        </button>

        <a href="index.php" class="btn btn-glass btn-lg" style="margin-left: auto;">Cancel</a>
      </div>

    </form>
  </main>

  <!-- ========================================================================
       MODAL 1: ADD NEW CATEGORY
       ======================================================================== -->
  <div class="admin-modal-backdrop" id="addSkillModal">
    <div class="admin-modal">
      <div class="admin-modal-header">
        <h3>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 20px; height: 20px; color: var(--accent-primary);"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
          <span>Add New Skill Category</span>
        </h3>
        <button type="button" class="admin-modal-close" onclick="closeModal('addSkillModal')" aria-label="Close modal">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px;"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>

      <form action="edit-skills.php" method="POST">
        <input type="hidden" name="action" value="add_single">
        
        <div class="admin-modal-body">
          <div class="form-group" style="margin-bottom: 1.25rem;">
            <label class="form-label" for="new_title">Category Title *</label>
            <input type="text" id="new_title" name="new_title" class="form-control" placeholder="e.g. Cloud &amp; DevOps Architecture" required>
          </div>

          <div class="form-group" style="margin-bottom: 1.25rem;">
            <label class="form-label" for="new_subtitle">Sub-label / Description</label>
            <input type="text" id="new_subtitle" name="new_subtitle" class="form-control" placeholder="e.g. Cloud Infrastructure, CI/CD &amp; Containers">
          </div>

          <div class="form-group">
            <label class="form-label" for="new_skills">Skill Chips / Technologies (comma-separated) *</label>
            <textarea id="new_skills" name="new_skills" class="form-control" rows="3" placeholder="Docker, AWS, GitHub Actions, Nginx, CI/CD" required></textarea>
            <p style="font-size: 0.72rem; color: var(--text-muted); margin-top: 0.35rem;">
              Separate skills by commas. Each skill will render as an individual badge on your live portfolio.
            </p>
          </div>
        </div>

        <div class="admin-modal-footer">
          <button type="button" class="btn btn-glass" onclick="closeModal('addSkillModal')">Cancel</button>
          <button type="submit" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width: 16px; height: 16px;"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            <span>Add Category</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- ========================================================================
       MODAL 2: CONFIRM DELETE MODAL
       ======================================================================== -->
  <div class="admin-modal-backdrop" id="deleteSkillModal">
    <div class="admin-modal admin-modal-sm">
      <div class="admin-modal-header">
        <h3 style="color: #ef4444;">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 20px; height: 20px;"><polygon points="7.86 2 16.14 2 22 7.86 22 16.14 16.14 22 7.86 22 2 16.14 2 7.86 7.86 2"></polygon><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
          <span>Confirm Deletion</span>
        </h3>
        <button type="button" class="admin-modal-close" onclick="closeModal('deleteSkillModal')" aria-label="Close modal">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px;"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>

      <form action="edit-skills.php" method="POST" id="deleteSkillForm">
        <input type="hidden" name="action" value="delete_single">
        <input type="hidden" name="delete_index" id="deleteCategoryIndex" value="-1">

        <div class="admin-modal-body" style="text-align: center; padding: 2rem 1.5rem;">
          <div class="delete-warning-icon" style="margin: 0 auto 1rem auto;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
          </div>
          <h4 style="font-size: var(--text-base); margin-bottom: 0.5rem; font-weight: 700;">Delete Skill Category?</h4>
          <p style="font-size: var(--text-sm); color: var(--text-muted); line-height: 1.5;">
            Are you sure you want to delete <strong id="deleteCategoryTitle" style="color: var(--text-primary);">this category</strong>? This action cannot be undone.
          </p>
        </div>

        <div class="admin-modal-footer" style="justify-content: center;">
          <button type="button" class="btn btn-glass" onclick="closeModal('deleteSkillModal')">Cancel</button>
          <button type="submit" class="btn btn-primary" style="background-color: #ef4444; border-color: #ef4444;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
            <span>Yes, Delete Category</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Hidden Form for "Edit Each" (Single Category Save) -->
  <form action="edit-skills.php" method="POST" id="singleSkillForm" style="display: none;">
    <input type="hidden" name="action" value="save_single">
    <input type="hidden" name="single_index" id="singleSkillIndex">
    <input type="hidden" name="single_title" id="singleSkillTitle">
    <input type="hidden" name="single_subtitle" id="singleSkillSubtitle">
    <input type="hidden" name="single_skills" id="singleSkillSkills">
  </form>

  <script src="../assets/js/theme.js"></script>
  <script>
    function updateCatTitle(input) {
      var card = input.closest('.skill-card-item');
      var label = card.querySelector('.cat-label-title');
      label.textContent = input.value || 'New Category';
    }

    function openAddModal() {
      document.getElementById('new_title').value = '';
      document.getElementById('new_subtitle').value = '';
      document.getElementById('new_skills').value = '';
      document.getElementById('addSkillModal').classList.add('active');
      setTimeout(function() {
        document.getElementById('new_title').focus();
      }, 100);
    }

    function openDeleteModal(idx, title) {
      var totalCards = document.querySelectorAll('.skill-card-item').length;
      if (totalCards <= 1) {
        alert('You must have at least one skill category in your portfolio.');
        return;
      }
      document.getElementById('deleteCategoryIndex').value = idx;
      document.getElementById('deleteCategoryTitle').textContent = '"' + title + '"';
      document.getElementById('deleteSkillModal').classList.add('active');
    }

    function closeModal(modalId) {
      document.getElementById(modalId).classList.remove('active');
    }

    // Close on backdrop click
    document.querySelectorAll('.admin-modal-backdrop').forEach(function(backdrop) {
      backdrop.addEventListener('click', function(e) {
        if (e.target === backdrop) {
          backdrop.classList.remove('active');
        }
      });
    });

    // Close on Escape key
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        document.querySelectorAll('.admin-modal-backdrop.active').forEach(function(modal) {
          modal.classList.remove('active');
        });
      }
    });

    // Save individual category
    function saveSingleCategory(idx) {
      var titleInput = document.getElementById('cat_title_' + idx);
      var subInput = document.getElementById('cat_subtitle_' + idx);
      var skillsInput = document.getElementById('cat_skills_' + idx);

      if (!titleInput.value.trim()) {
        alert('Category title is required.');
        titleInput.focus();
        return;
      }

      document.getElementById('singleSkillIndex').value = idx;
      document.getElementById('singleSkillTitle').value = titleInput.value;
      document.getElementById('singleSkillSubtitle').value = subInput.value;
      document.getElementById('singleSkillSkills').value = skillsInput.value;
      document.getElementById('singleSkillForm').submit();
    }
  </script>
</body>
</html>
