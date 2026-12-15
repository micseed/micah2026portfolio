<?php
/**
 * Admin - Edit Work Experience & Internships (Add Modal, Delete Modal, Edit Each or Save All)
 * ADS 133 - Content Management System
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/content.php';

require_login();

$site_content = get_site_content();
$active_admin_tab = 'experience';
$success = "";
$error = "";

$request_method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($request_method === 'POST') {
    $action = $_POST['action'] ?? 'save_all';

    // 1. ADD VIA MODAL
    if ($action === 'add_single') {
        $newTitle = trim($_POST['new_exp_title'] ?? '');
        $newTag = trim($_POST['new_exp_tag'] ?? 'Internship');
        $newOrg = trim($_POST['new_exp_org'] ?? '');
        $newLocation = trim($_POST['new_exp_location'] ?? 'Zamboanga City, Philippines');
        $newYear = trim($_POST['new_exp_year'] ?? date('Y'));
        $newDutiesRaw = trim($_POST['new_exp_duties'] ?? '');

        if (empty($newTitle) || empty($newOrg)) {
            $error = "Position title and organization name are required.";
        } else {
            $dutiesArray = array_values(array_filter(array_map('trim', explode("\n", $newDutiesRaw))));
            $newExp = [
                'id' => count($site_content['experience'] ?? []) + 1,
                'tag' => $newTag,
                'title' => $newTitle,
                'org' => $newOrg,
                'location' => $newLocation,
                'year' => $newYear,
                'duties' => $dutiesArray
            ];
            $site_content['experience'][] = $newExp;
            if (save_site_content($site_content)) {
                $success = "Position '{$newTitle}' added successfully!";
                $site_content = get_site_content();
            } else {
                $error = "Failed to add position. Please check permissions.";
            }
        }
    }
    // 2. DELETE VIA MODAL
    elseif ($action === 'delete_single') {
        $deleteIdx = isset($_POST['delete_index']) ? intval($_POST['delete_index']) : -1;
        if ($deleteIdx >= 0 && isset($site_content['experience'][$deleteIdx])) {
            $deletedTitle = $site_content['experience'][$deleteIdx]['title'] ?? 'Position';
            array_splice($site_content['experience'], $deleteIdx, 1);
            if (save_site_content($site_content)) {
                $success = "Position '{$deletedTitle}' was deleted successfully.";
                $site_content = get_site_content();
            } else {
                $error = "Failed to delete position.";
            }
        } else {
            $error = "Invalid position selected for deletion.";
        }
    }
    // 3. EDIT EACH (SAVE SINGLE EXPERIENCE)
    elseif ($action === 'save_single') {
        $singleIdx = isset($_POST['single_index']) ? intval($_POST['single_index']) : -1;
        $singleTitle = trim($_POST['single_title'] ?? '');
        $singleTag = trim($_POST['single_tag'] ?? 'Internship');
        $singleOrg = trim($_POST['single_org'] ?? '');
        $singleLocation = trim($_POST['single_location'] ?? '');
        $singleYear = trim($_POST['single_year'] ?? '');
        $singleDutiesRaw = trim($_POST['single_duties'] ?? '');

        if ($singleIdx >= 0 && isset($site_content['experience'][$singleIdx])) {
            if (empty($singleTitle) || empty($singleOrg)) {
                $error = "Position title and organization cannot be empty.";
            } else {
                $dutiesArray = array_values(array_filter(array_map('trim', explode("\n", $singleDutiesRaw))));
                $site_content['experience'][$singleIdx]['title'] = $singleTitle;
                $site_content['experience'][$singleIdx]['tag'] = $singleTag;
                $site_content['experience'][$singleIdx]['org'] = $singleOrg;
                $site_content['experience'][$singleIdx]['location'] = $singleLocation;
                $site_content['experience'][$singleIdx]['year'] = $singleYear;
                $site_content['experience'][$singleIdx]['duties'] = $dutiesArray;

                if (save_site_content($site_content)) {
                    $success = "Position '{$singleTitle}' updated successfully!";
                    $site_content = get_site_content();
                } else {
                    $error = "Failed to update position.";
                }
            }
        } else {
            $error = "Invalid position selected.";
        }
    }
    // 4. SAVE ALL CHANGES
    else {
        $experiences = [];
        $titles = $_POST['exp_title'] ?? [];
        $tags = $_POST['exp_tag'] ?? [];
        $orgs = $_POST['exp_org'] ?? [];
        $locations = $_POST['exp_location'] ?? [];
        $years = $_POST['exp_year'] ?? [];
        $dutiesList = $_POST['exp_duties'] ?? [];

        foreach ($titles as $idx => $title) {
            $trimmedTitle = trim($title);
            if (!empty($trimmedTitle)) {
                $rawDuties = $dutiesList[$idx] ?? '';
                $dutiesArray = array_values(array_filter(array_map('trim', explode("\n", $rawDuties))));

                $experiences[] = [
                    'id' => $idx + 1,
                    'tag' => trim($tags[$idx] ?? 'Internship'),
                    'title' => $trimmedTitle,
                    'org' => trim($orgs[$idx] ?? 'DICT'),
                    'location' => trim($locations[$idx] ?? 'Zamboanga City, Philippines'),
                    'year' => trim($years[$idx] ?? '2026'),
                    'duties' => $dutiesArray
                ];
            }
        }

        if (!empty($experiences)) {
            $site_content['experience'] = $experiences;
            if (save_site_content($site_content)) {
                $success = "All work experience & internship records successfully saved!";
                $site_content = get_site_content();
            } else {
                $error = "Failed to save experience. Please check permissions.";
            }
        } else {
            $error = "At least one experience entry is required.";
        }
    }
}

$experienceList = $site_content['experience'] ?? [];
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark" data-theme-preference="system">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Experience | Micah.dev CMS</title>
  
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
        <h1 style="font-weight: 800; letter-spacing: -0.02em;">Work Experience &amp; Internships</h1>
        <p style="color: var(--text-muted); font-size: var(--text-sm); margin-top: 0.25rem;">
          Add milestones via modal, edit each position individually or save all changes at once.
        </p>
      </div>
      <div style="display: flex; gap: 0.75rem;">
        <button type="button" class="btn btn-primary" onclick="openAddModal()">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
          <span>Add New Position</span>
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
    <form action="edit-experience.php" method="POST" id="allExperienceForm">
      <input type="hidden" name="action" value="save_all">
      
      <div id="experience-container" style="display: flex; flex-direction: column; gap: 2rem; margin-bottom: 2rem;">
        <?php foreach ($experienceList as $idx => $exp): ?>
          <div class="bento-card exp-card-item" id="exp-card-<?php echo $idx; ?>" style="padding: 2.25rem;">
            
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; border-bottom: 1px solid var(--border-subtle); padding-bottom: 1rem;">
              <h3 style="font-size: var(--text-lg); font-weight: 700; display: flex; align-items: center; gap: 0.65rem; margin: 0;">
                <span class="card-icon-badge cyan" style="width: 28px; height: 28px;">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
                </span>
                <span class="admin-pill"><?php echo htmlspecialchars($exp['tag'] ?? 'Internship'); ?></span>
                <span class="exp-label-title"><?php echo htmlspecialchars($exp['title']); ?></span>
              </h3>

              <div class="card-header-actions">
                <!-- Save Single Position Button -->
                <button type="button" class="btn btn-secondary btn-sm" onclick="saveSingleExperience(<?php echo $idx; ?>)" title="Save changes to this position only">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  <span>Save</span>
                </button>

                <!-- Delete Position Modal Trigger -->
                <button type="button" class="btn btn-glass btn-sm" style="color: #ef4444;" onclick="openDeleteModal(<?php echo $idx; ?>, '<?php echo htmlspecialchars(addslashes($exp['title'])); ?>', '<?php echo htmlspecialchars(addslashes($exp['org'])); ?>')" title="Delete this position">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                  <span>Delete</span>
                </button>
              </div>
            </div>

            <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 1.5rem; margin-bottom: 1.25rem;">
              <div class="form-group">
                <label class="form-label">Position / Job Title *</label>
                <input type="text" name="exp_title[]" id="exp_title_<?php echo $idx; ?>" class="form-control" value="<?php echo htmlspecialchars($exp['title']); ?>" placeholder="e.g. Full-Stack Developer" required oninput="updateExpTitle(this)">
              </div>

              <div class="form-group">
                <label class="form-label">Type Badge</label>
                <input type="text" name="exp_tag[]" id="exp_tag_<?php echo $idx; ?>" class="form-control" value="<?php echo htmlspecialchars($exp['tag'] ?? 'Internship'); ?>" placeholder="e.g. Internship / Full-Time">
              </div>

              <div class="form-group">
                <label class="form-label">Year Duration</label>
                <input type="text" name="exp_year[]" id="exp_year_<?php echo $idx; ?>" class="form-control" value="<?php echo htmlspecialchars($exp['year']); ?>" placeholder="e.g. 2026">
              </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.25rem;">
              <div class="form-group">
                <label class="form-label">Organization / Employer *</label>
                <input type="text" name="exp_org[]" id="exp_org_<?php echo $idx; ?>" class="form-control" value="<?php echo htmlspecialchars($exp['org']); ?>" placeholder="e.g. Department of Information and Communications Technology" required>
              </div>

              <div class="form-group">
                <label class="form-label">Location</label>
                <input type="text" name="exp_location[]" id="exp_location_<?php echo $idx; ?>" class="form-control" value="<?php echo htmlspecialchars($exp['location']); ?>" placeholder="e.g. Zamboanga City, Philippines">
              </div>
            </div>

            <div class="form-group">
              <label class="form-label">Key Duties &amp; Responsibilities (one bullet point per line)</label>
              <textarea name="exp_duties[]" id="exp_duties_<?php echo $idx; ?>" class="form-control" rows="4" placeholder="Built responsive user interfaces&#10;Contributed to API architecture and database queries"><?php echo htmlspecialchars(implode("\n", (array)($exp['duties'] ?? []))); ?></textarea>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Action Footer for "Save All Changes" -->
      <div style="display: flex; gap: 1rem; align-items: center; padding-bottom: 3rem;">
        <button type="submit" class="btn btn-primary btn-lg">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
          <span>Save All Experience</span>
        </button>

        <button type="button" class="btn btn-secondary btn-lg" onclick="openAddModal()">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width: 16px; height: 16px;"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
          <span>Add New Position</span>
        </button>

        <a href="index.php" class="btn btn-glass btn-lg" style="margin-left: auto;">Cancel</a>
      </div>

    </form>
  </main>

  <!-- ========================================================================
       MODAL 1: ADD NEW POSITION
       ======================================================================== -->
  <div class="admin-modal-backdrop" id="addExperienceModal">
    <div class="admin-modal">
      <div class="admin-modal-header">
        <h3>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 20px; height: 20px; color: var(--accent-primary);"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
          <span>Add New Work Experience</span>
        </h3>
        <button type="button" class="admin-modal-close" onclick="closeModal('addExperienceModal')" aria-label="Close modal">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px;"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>

      <form action="edit-experience.php" method="POST">
        <input type="hidden" name="action" value="add_single">
        
        <div class="admin-modal-body">
          <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 1.25rem; margin-bottom: 1.25rem;">
            <div class="form-group">
              <label class="form-label" for="new_exp_title">Job Title / Role *</label>
              <input type="text" id="new_exp_title" name="new_exp_title" class="form-control" placeholder="e.g. Frontend Engineer" required>
            </div>

            <div class="form-group">
              <label class="form-label" for="new_exp_tag">Type Badge</label>
              <input type="text" id="new_exp_tag" name="new_exp_tag" class="form-control" value="Internship" placeholder="e.g. Full-Time / Internship">
            </div>

            <div class="form-group">
              <label class="form-label" for="new_exp_year">Year</label>
              <input type="text" id="new_exp_year" name="new_exp_year" class="form-control" value="<?php echo date('Y'); ?>" placeholder="e.g. 2026">
            </div>
          </div>

          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; margin-bottom: 1.25rem;">
            <div class="form-group">
              <label class="form-label" for="new_exp_org">Organization / Employer *</label>
              <input type="text" id="new_exp_org" name="new_exp_org" class="form-control" placeholder="e.g. DICT Region IX" required>
            </div>

            <div class="form-group">
              <label class="form-label" for="new_exp_location">Location</label>
              <input type="text" id="new_exp_location" name="new_exp_location" class="form-control" value="Zamboanga City, Philippines">
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="new_exp_duties">Duties &amp; Highlights (one bullet point per line)</label>
            <textarea id="new_exp_duties" name="new_exp_duties" class="form-control" rows="4" placeholder="Engineered responsive frontends using HTML5, CSS3, JavaScript&#10;Contributed to API integration and database optimizations"></textarea>
          </div>
        </div>

        <div class="admin-modal-footer">
          <button type="button" class="btn btn-glass" onclick="closeModal('addExperienceModal')">Cancel</button>
          <button type="submit" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width: 16px; height: 16px;"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            <span>Add Position</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- ========================================================================
       MODAL 2: CONFIRM DELETE MODAL
       ======================================================================== -->
  <div class="admin-modal-backdrop" id="deleteExperienceModal">
    <div class="admin-modal admin-modal-sm">
      <div class="admin-modal-header">
        <h3 style="color: #ef4444;">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 20px; height: 20px;"><polygon points="7.86 2 16.14 2 22 7.86 22 16.14 16.14 22 7.86 22 2 16.14 2 7.86 7.86 2"></polygon><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
          <span>Confirm Deletion</span>
        </h3>
        <button type="button" class="admin-modal-close" onclick="closeModal('deleteExperienceModal')" aria-label="Close modal">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px;"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>

      <form action="edit-experience.php" method="POST" id="deleteExperienceForm">
        <input type="hidden" name="action" value="delete_single">
        <input type="hidden" name="delete_index" id="deleteExpIndex" value="-1">

        <div class="admin-modal-body" style="text-align: center; padding: 2rem 1.5rem;">
          <div class="delete-warning-icon" style="margin: 0 auto 1rem auto;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
          </div>
          <h4 style="font-size: var(--text-base); margin-bottom: 0.5rem; font-weight: 700;">Delete Position?</h4>
          <p style="font-size: var(--text-sm); color: var(--text-muted); line-height: 1.5;">
            Are you sure you want to remove <strong id="deleteExpTitle" style="color: var(--text-primary);">this position</strong>? This action cannot be undone.
          </p>
        </div>

        <div class="admin-modal-footer" style="justify-content: center;">
          <button type="button" class="btn btn-glass" onclick="closeModal('deleteExperienceModal')">Cancel</button>
          <button type="submit" class="btn btn-primary" style="background-color: #ef4444; border-color: #ef4444;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
            <span>Yes, Delete Position</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Hidden Form for "Edit Each" (Single Position Save) -->
  <form action="edit-experience.php" method="POST" id="singleExpForm" style="display: none;">
    <input type="hidden" name="action" value="save_single">
    <input type="hidden" name="single_index" id="singleExpIndex">
    <input type="hidden" name="single_title" id="singleExpTitle">
    <input type="hidden" name="single_tag" id="singleExpTag">
    <input type="hidden" name="single_year" id="singleExpYear">
    <input type="hidden" name="single_org" id="singleExpOrg">
    <input type="hidden" name="single_location" id="singleExpLocation">
    <input type="hidden" name="single_duties" id="singleExpDuties">
  </form>

  <script src="../assets/js/theme.js"></script>
  <script>
    function updateExpTitle(input) {
      var card = input.closest('.exp-card-item');
      var label = card.querySelector('.exp-label-title');
      label.textContent = input.value || 'New Position';
    }

    function openAddModal() {
      document.getElementById('new_exp_title').value = '';
      document.getElementById('new_exp_tag').value = 'Internship';
      document.getElementById('new_exp_year').value = new Date().getFullYear();
      document.getElementById('new_exp_org').value = '';
      document.getElementById('new_exp_location').value = 'Zamboanga City, Philippines';
      document.getElementById('new_exp_duties').value = '';
      document.getElementById('addExperienceModal').classList.add('active');
      setTimeout(function() {
        document.getElementById('new_exp_title').focus();
      }, 100);
    }

    function openDeleteModal(idx, title, org) {
      var totalCards = document.querySelectorAll('.exp-card-item').length;
      if (totalCards <= 1) {
        alert('You must have at least one experience position in your portfolio.');
        return;
      }
      document.getElementById('deleteExpIndex').value = idx;
      document.getElementById('deleteExpTitle').textContent = '"' + title + '" at ' + org;
      document.getElementById('deleteExperienceModal').classList.add('active');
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

    // Save individual position
    function saveSingleExperience(idx) {
      var titleInput = document.getElementById('exp_title_' + idx);
      var tagInput = document.getElementById('exp_tag_' + idx);
      var yearInput = document.getElementById('exp_year_' + idx);
      var orgInput = document.getElementById('exp_org_' + idx);
      var locInput = document.getElementById('exp_location_' + idx);
      var dutiesInput = document.getElementById('exp_duties_' + idx);

      if (!titleInput.value.trim() || !orgInput.value.trim()) {
        alert('Position title and organization are required.');
        titleInput.focus();
        return;
      }

      document.getElementById('singleExpIndex').value = idx;
      document.getElementById('singleExpTitle').value = titleInput.value;
      document.getElementById('singleExpTag').value = tagInput.value;
      document.getElementById('singleExpYear').value = yearInput.value;
      document.getElementById('singleExpOrg').value = orgInput.value;
      document.getElementById('singleExpLocation').value = locInput.value;
      document.getElementById('singleExpDuties').value = dutiesInput.value;
      document.getElementById('singleExpForm').submit();
    }
  </script>
</body>
</html>
