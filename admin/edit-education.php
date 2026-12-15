<?php
/**
 * Admin - Edit Education & Credentials (Add Modal, Delete Modal, Edit Each or Save All)
 * ADS 133 - Content Management System
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/content.php';

require_login();

$site_content = get_site_content();
$active_admin_tab = 'education';
$success = "";
$error = "";

$request_method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($request_method === 'POST') {
    $action = $_POST['action'] ?? 'save_all';

    // 1. ADD CREDENTIAL VIA MODAL
    if ($action === 'add_credential') {
        $newTitle = trim($_POST['new_cred_title'] ?? '');
        $newTag = trim($_POST['new_cred_tag'] ?? 'Professional Certification');
        $newBadge = trim($_POST['new_cred_badge'] ?? '');
        $newOrg = trim($_POST['new_cred_org'] ?? '');
        $newLocation = trim($_POST['new_cred_location'] ?? 'Online Credential');
        $newYear = trim($_POST['new_cred_year'] ?? date('Y'));
        $newPointsRaw = trim($_POST['new_cred_points'] ?? '');

        if (empty($newTitle)) {
            $error = "Credential title is required.";
        } else {
            $pointsArray = array_values(array_filter(array_map('trim', explode("\n", $newPointsRaw))));
            if (!isset($site_content['education']['extra']) || !is_array($site_content['education']['extra'])) {
                $site_content['education']['extra'] = [];
            }
            $site_content['education']['extra'][] = [
                'tag' => $newTag,
                'badge' => $newBadge,
                'title' => $newTitle,
                'org' => $newOrg,
                'location' => $newLocation,
                'year' => $newYear,
                'points' => $pointsArray
            ];

            if (save_site_content($site_content)) {
                $success = "Credential '{$newTitle}' added successfully!";
                $site_content = get_site_content();
            } else {
                $error = "Failed to add credential. Please check permissions.";
            }
        }
    }
    // 2. DELETE CREDENTIAL VIA MODAL
    elseif ($action === 'delete_credential') {
        $deleteIdx = isset($_POST['delete_index']) ? intval($_POST['delete_index']) : -1;
        if ($deleteIdx >= 0 && isset($site_content['education']['extra'][$deleteIdx])) {
            $deletedTitle = $site_content['education']['extra'][$deleteIdx]['title'] ?? 'Credential';
            array_splice($site_content['education']['extra'], $deleteIdx, 1);
            if (save_site_content($site_content)) {
                $success = "Credential '{$deletedTitle}' was deleted successfully.";
                $site_content = get_site_content();
            } else {
                $error = "Failed to delete credential.";
            }
        } else {
            $error = "Invalid credential selected for deletion.";
        }
    }
    // 3. EDIT EACH: SAVE DEGREE ONLY
    elseif ($action === 'save_degree') {
        $degTitle = trim($_POST['deg_title'] ?? '');
        if (empty($degTitle)) {
            $error = "Degree title cannot be empty.";
        } else {
            $site_content['education']['degree'] = [
                'tag' => trim($_POST['deg_tag'] ?? 'Degree Program'),
                'title' => $degTitle,
                'org' => trim($_POST['deg_org'] ?? 'Western Mindanao State University'),
                'location' => trim($_POST['deg_location'] ?? 'Normal Road, Barangay Baliwasan, Zamboanga City'),
                'year' => trim($_POST['deg_year'] ?? 'Undergraduate'),
                'points' => array_values(array_filter(array_map('trim', explode("\n", $_POST['deg_points'] ?? ''))))
            ];
            if (save_site_content($site_content)) {
                $success = "Degree program '{$degTitle}' updated successfully!";
                $site_content = get_site_content();
            } else {
                $error = "Failed to update degree program.";
            }
        }
    }
    // 4. EDIT EACH: SAVE ACHIEVEMENT ONLY
    elseif ($action === 'save_achievement') {
        $achTitle = trim($_POST['ach_title'] ?? '');
        if (empty($achTitle)) {
            $error = "Award title cannot be empty.";
        } else {
            $site_content['education']['achievement'] = [
                'tag' => 'Hackathon Achievement',
                'badge' => trim($_POST['ach_badge'] ?? 'Hackathon Champion'),
                'title' => $achTitle,
                'org' => trim($_POST['ach_org'] ?? 'Google Developer Groups Zamboanga'),
                'location' => trim($_POST['ach_location'] ?? 'KCC Mall de Zamboanga, Zamboanga City'),
                'year' => trim($_POST['ach_year'] ?? '2026'),
                'points' => array_values(array_filter(array_map('trim', explode("\n", $_POST['ach_points'] ?? ''))))
            ];
            if (save_site_content($site_content)) {
                $success = "Achievement '{$achTitle}' updated successfully!";
                $site_content = get_site_content();
            } else {
                $error = "Failed to update achievement.";
            }
        }
    }
    // 5. EDIT EACH: SAVE SINGLE EXTRA CREDENTIAL
    elseif ($action === 'save_extra') {
        $extraIdx = isset($_POST['extra_index']) ? intval($_POST['extra_index']) : -1;
        $extraTitle = trim($_POST['single_extra_title'] ?? '');

        if ($extraIdx >= 0 && isset($site_content['education']['extra'][$extraIdx])) {
            if (empty($extraTitle)) {
                $error = "Credential title cannot be empty.";
            } else {
                $pointsArray = array_values(array_filter(array_map('trim', explode("\n", $_POST['single_extra_points'] ?? ''))));
                $site_content['education']['extra'][$extraIdx] = [
                    'tag' => trim($_POST['single_extra_tag'] ?? 'Certification'),
                    'badge' => trim($_POST['single_extra_badge'] ?? ''),
                    'title' => $extraTitle,
                    'org' => trim($_POST['single_extra_org'] ?? ''),
                    'location' => trim($_POST['single_extra_location'] ?? 'Online Credential'),
                    'year' => trim($_POST['single_extra_year'] ?? date('Y')),
                    'points' => $pointsArray
                ];
                if (save_site_content($site_content)) {
                    $success = "Credential '{$extraTitle}' updated successfully!";
                    $site_content = get_site_content();
                } else {
                    $error = "Failed to update credential.";
                }
            }
        } else {
            $error = "Invalid credential selected.";
        }
    }
    // 6. SAVE ALL CREDENTIALS AT ONCE
    else {
        // Degree Program
        $site_content['education']['degree'] = [
            'tag' => trim($_POST['deg_tag'] ?? 'Degree Program'),
            'title' => trim($_POST['deg_title'] ?? 'Bachelor of Science in Computer Science'),
            'org' => trim($_POST['deg_org'] ?? 'Western Mindanao State University'),
            'location' => trim($_POST['deg_location'] ?? 'Normal Road, Barangay Baliwasan, Zamboanga City'),
            'year' => trim($_POST['deg_year'] ?? 'Undergraduate'),
            'points' => array_values(array_filter(array_map('trim', explode("\n", $_POST['deg_points'] ?? ''))))
        ];

        // Hackathon Achievement
        $site_content['education']['achievement'] = [
            'tag' => 'Hackathon Achievement',
            'badge' => trim($_POST['ach_badge'] ?? 'Hackathon Champion'),
            'title' => trim($_POST['ach_title'] ?? 'Champion — "Build With A.I Hackathon"'),
            'org' => trim($_POST['ach_org'] ?? 'Google Developer Groups Zamboanga'),
            'location' => trim($_POST['ach_location'] ?? 'KCC Mall de Zamboanga, Zamboanga City'),
            'year' => trim($_POST['ach_year'] ?? '2026'),
            'points' => array_values(array_filter(array_map('trim', explode("\n", $_POST['ach_points'] ?? ''))))
        ];

        // Extra Credentials
        $extraList = [];
        $extraTitles = $_POST['extra_title'] ?? [];
        $extraTags = $_POST['extra_tag'] ?? [];
        $extraBadges = $_POST['extra_badge'] ?? [];
        $extraOrgs = $_POST['extra_org'] ?? [];
        $extraLocations = $_POST['extra_location'] ?? [];
        $extraYears = $_POST['extra_year'] ?? [];
        $extraPoints = $_POST['extra_points'] ?? [];

        foreach ($extraTitles as $idx => $t) {
            $trimmedT = trim($t);
            if (!empty($trimmedT)) {
                $rawPts = $extraPoints[$idx] ?? '';
                $ptsArray = array_values(array_filter(array_map('trim', explode("\n", $rawPts))));
                $extraList[] = [
                    'tag' => trim($extraTags[$idx] ?? 'Certification'),
                    'badge' => trim($extraBadges[$idx] ?? ''),
                    'title' => $trimmedT,
                    'org' => trim($extraOrgs[$idx] ?? ''),
                    'location' => trim($extraLocations[$idx] ?? ''),
                    'year' => trim($extraYears[$idx] ?? date('Y')),
                    'points' => $ptsArray
                ];
            }
        }
        $site_content['education']['extra'] = $extraList;

        if (save_site_content($site_content)) {
            $success = "All education, degrees, and credential records successfully saved!";
            $site_content = get_site_content();
        } else {
            $error = "Failed to save education data. Please check permissions.";
        }
    }
}

$degree = $site_content['education']['degree'] ?? [];
$achievement = $site_content['education']['achievement'] ?? [];
$extraCredentials = $site_content['education']['extra'] ?? [];
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark" data-theme-preference="system">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Education | Micah.dev CMS</title>
  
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
        <h1 style="font-weight: 800; letter-spacing: -0.02em;">Education &amp; Credentials</h1>
        <p style="color: var(--text-muted); font-size: var(--text-sm); margin-top: 0.25rem;">
          Add credentials via modal, edit each credential individually or save all changes at once.
        </p>
      </div>
      <div style="display: flex; gap: 0.75rem;">
        <button type="button" class="btn btn-primary" onclick="openAddModal()">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
          <span>Add New Credential</span>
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
    <form action="edit-education.php" method="POST" id="allEducationForm">
      <input type="hidden" name="action" value="save_all">
      
      <!-- Card 1: Degree Program -->
      <div class="bento-card" style="padding: 2.25rem; margin-bottom: 2rem;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; border-bottom: 1px solid var(--border-subtle); padding-bottom: 1rem;">
          <h3 style="font-size: var(--text-xl); font-weight: 700; display: flex; align-items: center; gap: 0.75rem; margin: 0;">
            <span class="section-icon-badge">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
            </span>
            <span>1. Degree Program &amp; Alma Mater</span>
          </h3>
          
          <div class="card-header-actions">
            <span class="admin-pill">Academic Foundation</span>
            <button type="button" class="btn btn-secondary btn-sm" onclick="saveDegreeOnly()" title="Save changes to Degree only">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;"><polyline points="20 6 9 17 4 12"></polyline></svg>
              <span>Save Degree</span>
            </button>
          </div>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 1.5rem; margin-bottom: 1.25rem;">
          <div class="form-group">
            <label class="form-label">Degree Title *</label>
            <input type="text" name="deg_title" id="deg_title" class="form-control" value="<?php echo htmlspecialchars($degree['title'] ?? ''); ?>" required>
          </div>

          <div class="form-group">
            <label class="form-label">Classification Tag</label>
            <input type="text" name="deg_tag" id="deg_tag" class="form-control" value="<?php echo htmlspecialchars($degree['tag'] ?? 'Degree Program'); ?>">
          </div>

          <div class="form-group">
            <label class="form-label">Status / Year</label>
            <input type="text" name="deg_year" id="deg_year" class="form-control" value="<?php echo htmlspecialchars($degree['year'] ?? 'Undergraduate'); ?>">
          </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.25rem;">
          <div class="form-group">
            <label class="form-label">Institution / Alma Mater</label>
            <input type="text" name="deg_org" id="deg_org" class="form-control" value="<?php echo htmlspecialchars($degree['org'] ?? ''); ?>">
          </div>

          <div class="form-group">
            <label class="form-label">Campus Location</label>
            <input type="text" name="deg_location" id="deg_location" class="form-control" value="<?php echo htmlspecialchars($degree['location'] ?? ''); ?>">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Program Scope &amp; Study Highlights (one bullet per line)</label>
          <textarea name="deg_points" id="deg_points" class="form-control" rows="3"><?php echo htmlspecialchars(implode("\n", (array)($degree['points'] ?? []))); ?></textarea>
        </div>
      </div>

      <!-- Card 2: Hackathon Achievement -->
      <div class="bento-card" style="padding: 2.25rem; margin-bottom: 2rem; border-color: var(--accent-primary);">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; border-bottom: 1px solid var(--border-subtle); padding-bottom: 1rem;">
          <h3 style="font-size: var(--text-xl); font-weight: 700; display: flex; align-items: center; gap: 0.75rem; margin: 0;">
            <span class="section-icon-badge amber">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>
            </span>
            <span>2. Hackathon &amp; Industry Honors</span>
          </h3>

          <div class="card-header-actions">
            <span class="admin-pill" style="background: rgba(245, 158, 11, 0.15); color: #f59e0b; border-color: rgba(245, 158, 11, 0.3);">Champion</span>
            <button type="button" class="btn btn-secondary btn-sm" onclick="saveAchievementOnly()" title="Save changes to Achievement only">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;"><polyline points="20 6 9 17 4 12"></polyline></svg>
              <span>Save Honor</span>
            </button>
          </div>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 1.5rem; margin-bottom: 1.25rem;">
          <div class="form-group">
            <label class="form-label">Award Title *</label>
            <input type="text" name="ach_title" id="ach_title" class="form-control" value="<?php echo htmlspecialchars($achievement['title'] ?? ''); ?>" required>
          </div>

          <div class="form-group">
            <label class="form-label">Badge Label</label>
            <input type="text" name="ach_badge" id="ach_badge" class="form-control" value="<?php echo htmlspecialchars(trim(preg_replace('/[\x{1F000}-\x{1FFFF}]/u', '', $achievement['badge'] ?? 'Hackathon Champion'))); ?>">
          </div>

          <div class="form-group">
            <label class="form-label">Year</label>
            <input type="text" name="ach_year" id="ach_year" class="form-control" value="<?php echo htmlspecialchars($achievement['year'] ?? '2026'); ?>">
          </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.25rem;">
          <div class="form-group">
            <label class="form-label">Organizer / Community</label>
            <input type="text" name="ach_org" id="ach_org" class="form-control" value="<?php echo htmlspecialchars($achievement['org'] ?? ''); ?>">
          </div>

          <div class="form-group">
            <label class="form-label">Venue / Location</label>
            <input type="text" name="ach_location" id="ach_location" class="form-control" value="<?php echo htmlspecialchars($achievement['location'] ?? ''); ?>">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Achievement Highlights (one bullet per line)</label>
          <textarea name="ach_points" id="ach_points" class="form-control" rows="3"><?php echo htmlspecialchars(implode("\n", (array)($achievement['points'] ?? []))); ?></textarea>
        </div>
      </div>

      <!-- Card 3: Additional Added Credentials -->
      <div id="extra-credentials-container" style="display: flex; flex-direction: column; gap: 2rem; margin-bottom: 2rem;">
        <?php foreach ($extraCredentials as $idx => $extra): ?>
          <div class="bento-card extra-card-item" id="extra-card-<?php echo $idx; ?>" style="padding: 2.25rem;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; border-bottom: 1px solid var(--border-subtle); padding-bottom: 1rem;">
              <h3 style="font-size: var(--text-lg); font-weight: 700; display: flex; align-items: center; gap: 0.65rem; margin: 0;">
                <span class="card-icon-badge emerald" style="width: 28px; height: 28px;">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>
                </span>
                <span class="admin-pill"><?php echo htmlspecialchars($extra['tag'] ?? 'Certification'); ?></span>
                <span class="extra-label-title"><?php echo htmlspecialchars($extra['title']); ?></span>
              </h3>

              <div class="card-header-actions">
                <!-- Save Single Extra Credential Button -->
                <button type="button" class="btn btn-secondary btn-sm" onclick="saveSingleExtra(<?php echo $idx; ?>)" title="Save changes to this credential only">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  <span>Save</span>
                </button>

                <!-- Delete Extra Credential Modal Trigger -->
                <button type="button" class="btn btn-glass btn-sm" style="color: #ef4444;" onclick="openDeleteCredentialModal(<?php echo $idx; ?>, '<?php echo htmlspecialchars(addslashes($extra['title'])); ?>')" title="Delete Credential">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                  <span>Delete</span>
                </button>
              </div>
            </div>

            <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 1.5rem; margin-bottom: 1.25rem;">
              <div class="form-group">
                <label class="form-label">Credential Title *</label>
                <input type="text" name="extra_title[]" id="extra_title_<?php echo $idx; ?>" class="form-control" value="<?php echo htmlspecialchars($extra['title']); ?>" required oninput="updateExtraTitle(this)">
              </div>
              <div class="form-group">
                <label class="form-label">Tag / Type</label>
                <input type="text" name="extra_tag[]" id="extra_tag_<?php echo $idx; ?>" class="form-control" value="<?php echo htmlspecialchars($extra['tag'] ?? 'Certification'); ?>">
              </div>
              <div class="form-group">
                <label class="form-label">Year</label>
                <input type="text" name="extra_year[]" id="extra_year_<?php echo $idx; ?>" class="form-control" value="<?php echo htmlspecialchars($extra['year'] ?? date('Y')); ?>">
              </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.5rem; margin-bottom: 1.25rem;">
              <div class="form-group">
                <label class="form-label">Badge Label (Optional)</label>
                <input type="text" name="extra_badge[]" id="extra_badge_<?php echo $idx; ?>" class="form-control" value="<?php echo htmlspecialchars($extra['badge'] ?? ''); ?>" placeholder="e.g. Certified Specialist">
              </div>
              <div class="form-group">
                <label class="form-label">Issuing Org / Institution</label>
                <input type="text" name="extra_org[]" id="extra_org_<?php echo $idx; ?>" class="form-control" value="<?php echo htmlspecialchars($extra['org'] ?? ''); ?>">
              </div>
              <div class="form-group">
                <label class="form-label">Location / Online</label>
                <input type="text" name="extra_location[]" id="extra_location_<?php echo $idx; ?>" class="form-control" value="<?php echo htmlspecialchars($extra['location'] ?? 'Online Credential'); ?>">
              </div>
            </div>

            <div class="form-group">
              <label class="form-label">Key Highlights / Scope (one bullet per line)</label>
              <textarea name="extra_points[]" id="extra_points_<?php echo $idx; ?>" class="form-control" rows="3"><?php echo htmlspecialchars(implode("\n", (array)($extra['points'] ?? []))); ?></textarea>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Action Footer for "Save All Changes" -->
      <div style="display: flex; gap: 1rem; align-items: center; padding-bottom: 3rem;">
        <button type="submit" class="btn btn-primary btn-lg">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
          <span>Save All Credentials</span>
        </button>

        <button type="button" class="btn btn-secondary btn-lg" onclick="openAddModal()">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width: 16px; height: 16px;"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
          <span>Add New Credential</span>
        </button>

        <a href="index.php" class="btn btn-glass btn-lg" style="margin-left: auto;">Cancel</a>
      </div>

    </form>
  </main>

  <!-- ========================================================================
       MODAL 1: ADD NEW CREDENTIAL
       ======================================================================== -->
  <div class="admin-modal-backdrop" id="addCredentialModal">
    <div class="admin-modal">
      <div class="admin-modal-header">
        <h3>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 20px; height: 20px; color: var(--accent-primary);"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
          <span>Add New Credential / Award</span>
        </h3>
        <button type="button" class="admin-modal-close" onclick="closeModal('addCredentialModal')" aria-label="Close modal">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px;"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>

      <form action="edit-education.php" method="POST">
        <input type="hidden" name="action" value="add_credential">
        
        <div class="admin-modal-body">
          <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 1.25rem; margin-bottom: 1.25rem;">
            <div class="form-group">
              <label class="form-label" for="new_cred_title">Credential Title *</label>
              <input type="text" id="new_cred_title" name="new_cred_title" class="form-control" placeholder="e.g. AWS Certified Cloud Practitioner" required>
            </div>

            <div class="form-group">
              <label class="form-label" for="new_cred_tag">Tag / Type</label>
              <input type="text" id="new_cred_tag" name="new_cred_tag" class="form-control" value="Professional Certification">
            </div>

            <div class="form-group">
              <label class="form-label" for="new_cred_year">Year</label>
              <input type="text" id="new_cred_year" name="new_cred_year" class="form-control" value="<?php echo date('Y'); ?>">
            </div>
          </div>

          <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.25rem; margin-bottom: 1.25rem;">
            <div class="form-group">
              <label class="form-label" for="new_cred_badge">Badge Label (Optional)</label>
              <input type="text" id="new_cred_badge" name="new_cred_badge" class="form-control" placeholder="e.g. Verified Certificate">
            </div>

            <div class="form-group">
              <label class="form-label" for="new_cred_org">Issuing Org / Institution</label>
              <input type="text" id="new_cred_org" name="new_cred_org" class="form-control" placeholder="e.g. Amazon Web Services / Coursera">
            </div>

            <div class="form-group">
              <label class="form-label" for="new_cred_location">Location / Online</label>
              <input type="text" id="new_cred_location" name="new_cred_location" class="form-control" value="Online Credential">
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="new_cred_points">Key Highlights / Scope (one bullet per line)</label>
            <textarea id="new_cred_points" name="new_cred_points" class="form-control" rows="3" placeholder="Validated core competencies in cloud architecture&#10;Completed rigorous hands-on assessments"></textarea>
          </div>
        </div>

        <div class="admin-modal-footer">
          <button type="button" class="btn btn-glass" onclick="closeModal('addCredentialModal')">Cancel</button>
          <button type="submit" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width: 16px; height: 16px;"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            <span>Add Credential</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- ========================================================================
       MODAL 2: CONFIRM DELETE MODAL
       ======================================================================== -->
  <div class="admin-modal-backdrop" id="deleteCredentialModal">
    <div class="admin-modal admin-modal-sm">
      <div class="admin-modal-header">
        <h3 style="color: #ef4444;">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 20px; height: 20px;"><polygon points="7.86 2 16.14 2 22 7.86 22 16.14 16.14 22 7.86 22 2 16.14 2 7.86 7.86 2"></polygon><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
          <span>Confirm Deletion</span>
        </h3>
        <button type="button" class="admin-modal-close" onclick="closeModal('deleteCredentialModal')" aria-label="Close modal">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px;"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>

      <form action="edit-education.php" method="POST" id="deleteCredentialForm">
        <input type="hidden" name="action" value="delete_credential">
        <input type="hidden" name="delete_index" id="deleteCredIndex" value="-1">

        <div class="admin-modal-body" style="text-align: center; padding: 2rem 1.5rem;">
          <div class="delete-warning-icon" style="margin: 0 auto 1rem auto;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
          </div>
          <h4 style="font-size: var(--text-base); margin-bottom: 0.5rem; font-weight: 700;">Delete Credential?</h4>
          <p style="font-size: var(--text-sm); color: var(--text-muted); line-height: 1.5;">
            Are you sure you want to remove <strong id="deleteCredTitle" style="color: var(--text-primary);">this credential</strong>? This action cannot be undone.
          </p>
        </div>

        <div class="admin-modal-footer" style="justify-content: center;">
          <button type="button" class="btn btn-glass" onclick="closeModal('deleteCredentialModal')">Cancel</button>
          <button type="submit" class="btn btn-primary" style="background-color: #ef4444; border-color: #ef4444;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
            <span>Yes, Delete Credential</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Hidden Form for "Edit Each": Degree Only -->
  <form action="edit-education.php" method="POST" id="singleDegreeForm" style="display: none;">
    <input type="hidden" name="action" value="save_degree">
    <input type="hidden" name="deg_title" id="form_deg_title">
    <input type="hidden" name="deg_tag" id="form_deg_tag">
    <input type="hidden" name="deg_year" id="form_deg_year">
    <input type="hidden" name="deg_org" id="form_deg_org">
    <input type="hidden" name="deg_location" id="form_deg_location">
    <input type="hidden" name="deg_points" id="form_deg_points">
  </form>

  <!-- Hidden Form for "Edit Each": Achievement Only -->
  <form action="edit-education.php" method="POST" id="singleAchievementForm" style="display: none;">
    <input type="hidden" name="action" value="save_achievement">
    <input type="hidden" name="ach_title" id="form_ach_title">
    <input type="hidden" name="ach_badge" id="form_ach_badge">
    <input type="hidden" name="ach_year" id="form_ach_year">
    <input type="hidden" name="ach_org" id="form_ach_org">
    <input type="hidden" name="ach_location" id="form_ach_location">
    <input type="hidden" name="ach_points" id="form_ach_points">
  </form>

  <!-- Hidden Form for "Edit Each": Single Extra Credential -->
  <form action="edit-education.php" method="POST" id="singleExtraForm" style="display: none;">
    <input type="hidden" name="action" value="save_extra">
    <input type="hidden" name="extra_index" id="form_extra_index">
    <input type="hidden" name="single_extra_title" id="form_extra_title">
    <input type="hidden" name="single_extra_tag" id="form_extra_tag">
    <input type="hidden" name="single_extra_year" id="form_extra_year">
    <input type="hidden" name="single_extra_badge" id="form_extra_badge">
    <input type="hidden" name="single_extra_org" id="form_extra_org">
    <input type="hidden" name="single_extra_location" id="form_extra_location">
    <input type="hidden" name="single_extra_points" id="form_extra_points">
  </form>

  <script src="../assets/js/theme.js"></script>
  <script>
    function updateExtraTitle(input) {
      var card = input.closest('.extra-card-item');
      var label = card.querySelector('.extra-label-title');
      label.textContent = input.value || 'New Credential';
    }

    function openAddModal() {
      document.getElementById('new_cred_title').value = '';
      document.getElementById('new_cred_tag').value = 'Professional Certification';
      document.getElementById('new_cred_year').value = new Date().getFullYear();
      document.getElementById('new_cred_badge').value = '';
      document.getElementById('new_cred_org').value = '';
      document.getElementById('new_cred_location').value = 'Online Credential';
      document.getElementById('new_cred_points').value = '';
      document.getElementById('addCredentialModal').classList.add('active');
      setTimeout(function() {
        document.getElementById('new_cred_title').focus();
      }, 100);
    }

    function openDeleteCredentialModal(idx, title) {
      document.getElementById('deleteCredIndex').value = idx;
      document.getElementById('deleteCredTitle').textContent = '"' + title + '"';
      document.getElementById('deleteCredentialModal').classList.add('active');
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

    // Save Degree Only
    function saveDegreeOnly() {
      var title = document.getElementById('deg_title').value.trim();
      if (!title) {
        alert('Degree title is required.');
        document.getElementById('deg_title').focus();
        return;
      }
      document.getElementById('form_deg_title').value = title;
      document.getElementById('form_deg_tag').value = document.getElementById('deg_tag').value;
      document.getElementById('form_deg_year').value = document.getElementById('deg_year').value;
      document.getElementById('form_deg_org').value = document.getElementById('deg_org').value;
      document.getElementById('form_deg_location').value = document.getElementById('deg_location').value;
      document.getElementById('form_deg_points').value = document.getElementById('deg_points').value;
      document.getElementById('singleDegreeForm').submit();
    }

    // Save Achievement Only
    function saveAchievementOnly() {
      var title = document.getElementById('ach_title').value.trim();
      if (!title) {
        alert('Award title is required.');
        document.getElementById('ach_title').focus();
        return;
      }
      document.getElementById('form_ach_title').value = title;
      document.getElementById('form_ach_badge').value = document.getElementById('ach_badge').value;
      document.getElementById('form_ach_year').value = document.getElementById('ach_year').value;
      document.getElementById('form_ach_org').value = document.getElementById('ach_org').value;
      document.getElementById('form_ach_location').value = document.getElementById('ach_location').value;
      document.getElementById('form_ach_points').value = document.getElementById('ach_points').value;
      document.getElementById('singleAchievementForm').submit();
    }

    // Save Single Extra Credential
    function saveSingleExtra(idx) {
      var titleInput = document.getElementById('extra_title_' + idx);
      if (!titleInput.value.trim()) {
        alert('Credential title is required.');
        titleInput.focus();
        return;
      }
      document.getElementById('form_extra_index').value = idx;
      document.getElementById('form_extra_title').value = titleInput.value;
      document.getElementById('form_extra_tag').value = document.getElementById('extra_tag_' + idx).value;
      document.getElementById('form_extra_year').value = document.getElementById('extra_year_' + idx).value;
      document.getElementById('form_extra_badge').value = document.getElementById('extra_badge_' + idx).value;
      document.getElementById('form_extra_org').value = document.getElementById('extra_org_' + idx).value;
      document.getElementById('form_extra_location').value = document.getElementById('extra_location_' + idx).value;
      document.getElementById('form_extra_points').value = document.getElementById('extra_points_' + idx).value;
      document.getElementById('singleExtraForm').submit();
    }
  </script>
</body>
</html>
