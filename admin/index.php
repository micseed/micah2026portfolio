<?php
/**
 * Admin Dashboard - Content & Project Manager
 * ADS 133 - Content Management System
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/content.php';

require_login();

$projects = get_all_projects();
$site_content = get_site_content();
$isDbConnected = get_db_connection() !== null;
$active_admin_tab = 'projects';

$success = "";
if (isset($_GET['msg']) && $_GET['msg'] === 'deleted') {
    $success = "Project was successfully removed from your showcase.";
}

// Calculate total skills
$totalSkills = 0;
foreach ($site_content['skills'] ?? [] as $cat) {
    $totalSkills += count($cat['skills'] ?? []);
}

// Extract unique categories for filter
$uniqueCategories = [];
foreach ($projects as $p) {
    if (!empty($p['category']) && !in_array($p['category'], $uniqueCategories)) {
        $uniqueCategories[] = $p['category'];
    }
}
sort($uniqueCategories);
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark" data-theme-preference="system">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard | Micah.dev CMS</title>
  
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

  <!-- Main Content Area -->
  <main class="admin-main">
    
    <div class="admin-topbar">
      <div>
        <h1 style="font-weight: 800; letter-spacing: -0.02em;">Content Management Dashboard</h1>
        <p style="color: var(--text-muted); font-size: var(--text-sm); margin-top: 0.25rem;">
          Full administrative control over portfolio showcase, hero bio, skills, internships, and credentials.
        </p>
      </div>

      <div style="display: flex; gap: 0.75rem;">
        <a href="add-project.php" class="btn btn-primary">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
          <span>Add Project</span>
        </a>
      </div>
    </div>

    <!-- Quick Status Cards -->
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.25rem; margin-bottom: 2rem;">
      <div class="bento-card" style="padding: 1.25rem;">
        <span style="font-size: var(--text-xs); color: var(--text-muted); text-transform: uppercase; font-weight: 700;">Showcase Projects</span>
        <h3 style="font-size: var(--text-3xl); margin-top: 0.5rem; font-weight: 800;"><?php echo count($projects); ?></h3>
        <span style="font-size: 0.72rem; color: var(--accent-emerald);">● Live in gallery</span>
      </div>

      <div class="bento-card" style="padding: 1.25rem;">
        <span style="font-size: var(--text-xs); color: var(--text-muted); text-transform: uppercase; font-weight: 700;">Technical Skills</span>
        <h3 style="font-size: var(--text-3xl); margin-top: 0.5rem; color: var(--accent-primary); font-weight: 800;">
          <?php echo $totalSkills; ?>
        </h3>
        <span style="font-size: 0.72rem; color: var(--text-muted);">Across 3 Categories</span>
      </div>

      <div class="bento-card" style="padding: 1.25rem;">
        <span style="font-size: var(--text-xs); color: var(--text-muted); text-transform: uppercase; font-weight: 700;">Work Experience</span>
        <h3 style="font-size: var(--text-3xl); margin-top: 0.5rem; font-weight: 800;">
          <?php echo count($site_content['experience'] ?? []); ?>
        </h3>
        <span style="font-size: 0.72rem; color: var(--text-muted);">DICT Internships</span>
      </div>
    </div>

    <!-- Projects Table Card -->
    <div class="table-card">
      <div style="padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--border-subtle); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
        <div>
          <h3 style="font-size: var(--text-lg); font-weight: 700;">Showcase Projects</h3>
          <p style="font-size: var(--text-xs); color: var(--text-muted);">Manage portfolio gallery cards, case study narratives, and uploaded photos (Chronological Order)</p>
        </div>
        <a href="add-project.php" class="btn btn-secondary btn-sm">
          <span>+ Add New Project</span>
        </a>
      </div>

      <!-- Interactive Table Controls: Search Bar, Filter by Category, and Show (Limit) in One Row -->
      <div class="table-toolbar">
        <div class="table-controls-row">
          
          <!-- Search Bar -->
          <div class="table-search-wrap">
            <span class="table-search-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
              </svg>
            </span>
            <input type="text" id="projectSearchInput" class="form-control table-search-input" placeholder="Search projects..." aria-label="Search projects">
          </div>

          <!-- Filter by: Category -->
          <div class="table-filter-group">
            <span class="table-filter-label">Filter by:</span>
            <select id="projectCategoryFilter" class="form-control table-filter-select" aria-label="Filter by category">
              <option value="all">Category (All)</option>
              <?php foreach ($uniqueCategories as $cat): ?>
                <option value="<?php echo htmlspecialchars($cat); ?>"><?php echo htmlspecialchars($cat); ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Show Limit -->
          <div class="table-limit-inline">
            <span class="table-limit-label">Show:</span>
            <select id="projectLimitSelect" class="form-control table-filter-select" aria-label="Projects per page">
              <option value="5" selected>5 per page</option>
              <option value="10">10 per page</option>
              <option value="25">25 per page</option>
              <option value="all">All projects</option>
            </select>
          </div>

        </div>
      </div>

      <table class="admin-table">
        <thead>
          <tr>
            <th style="width: 70px;">Cover</th>
            <th>Title &amp; Category</th>
            <th>Year</th>
            <th>Technologies</th>
            <th>Status</th>
            <th style="text-align: right;">Actions</th>
          </tr>
        </thead>
        <tbody id="projectsTableBody">
          <?php foreach ($projects as $proj): ?>
            <?php 
              $techs = is_array($proj['technologies']) ? $proj['technologies'] : [];
              $searchString = strtolower($proj['title'] . ' ' . ($proj['category'] ?? '') . ' ' . ($proj['client'] ?? '') . ' ' . implode(' ', $techs));
            ?>
            <tr class="project-table-row" 
                data-category="<?php echo htmlspecialchars($proj['category'] ?? ''); ?>"
                data-year="<?php echo htmlspecialchars($proj['year'] ?? ''); ?>"
                data-search="<?php echo htmlspecialchars($searchString); ?>">
              <td>
                <?php if (!empty($proj['image']) && file_exists(__DIR__ . '/../' . $proj['image'])): ?>
                  <img src="../<?php echo htmlspecialchars($proj['image']); ?>" alt="Cover" style="width: 56px; height: 38px; object-fit: contain; background: var(--bg-surface-elevated); border-radius: var(--radius-xs); border: 1px solid var(--border-subtle); display: block;">
                <?php else: ?>
                  <div style="width: 56px; height: 38px; background: var(--bg-subtle); border-radius: var(--radius-xs); display: flex; align-items: center; justify-content: center; font-size: 0.75rem; color: var(--text-muted); font-weight: 700;">
                    <?php echo strtoupper(substr($proj['title'] ?? 'PR', 0, 2)); ?>
                  </div>
                <?php endif; ?>
              </td>
              <td>
                <strong style="display: block; color: var(--text-primary); font-size: var(--text-sm);">
                  <?php echo htmlspecialchars($proj['title']); ?>
                </strong>
                <span style="font-size: var(--text-xs); color: var(--text-muted);">
                  <?php echo htmlspecialchars($proj['category'] ?? 'Web Applications'); ?>
                </span>
              </td>
              <td style="font-family: var(--font-mono); font-size: var(--text-xs); font-weight: 700;">
                <?php echo htmlspecialchars($proj['year'] ?? ''); ?>
              </td>
              <td>
                <div style="display: flex; flex-wrap: wrap; gap: 0.3rem; max-width: 280px;">
                  <?php foreach (array_slice($techs, 0, 3) as $t): ?>
                    <span style="font-size: 0.68rem; padding: 0.15rem 0.45rem; background: var(--bg-subtle); border-radius: var(--radius-xs); border: 1px solid var(--border-subtle); color: var(--text-muted);">
                      <?php echo htmlspecialchars($t); ?>
                    </span>
                  <?php endforeach; ?>
                  <?php if (count($techs) > 3): ?>
                    <span style="font-size: 0.68rem; color: var(--text-muted);">+<?php echo count($techs) - 3; ?></span>
                  <?php endif; ?>
                </div>
              </td>
              <td>
                <?php if (!empty($proj['is_featured'])): ?>
                  <span class="status-pill featured">
                    <svg viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                    Featured
                  </span>
                <?php else: ?>
                  <span class="status-pill standard">Standard</span>
                <?php endif; ?>
              </td>
              <td style="text-align: right;">
                <div style="display: inline-flex; gap: 0.4rem; align-items: center;">
                  <!-- Preview Eye Icon Button -->
                  <a href="../project-detail.php?id=<?php echo urlencode($proj['id']); ?>" target="_blank" class="btn btn-glass action-icon-btn" title="Preview Public Page">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                      <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                  </a>

                  <!-- Edit Pencil Icon Button -->
                  <a href="edit-project.php?id=<?php echo urlencode($proj['id']); ?>" class="btn btn-secondary action-icon-btn" title="Edit Project &amp; Photo">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <path d="M12 20h9"></path>
                      <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                    </svg>
                  </a>

                  <!-- Delete Trash Icon Button (Opens Custom Modal, No Browser Alert!) -->
                  <button type="button" class="btn btn-glass action-icon-btn" style="color: #ef4444;" onclick="openDeleteProjectModal('<?php echo htmlspecialchars(addslashes($proj['id'])); ?>', '<?php echo htmlspecialchars(addslashes($proj['title'])); ?>')" title="Delete Project">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <polyline points="3 6 5 6 21 6"></polyline>
                      <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                    </svg>
                  </button>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <!-- Empty Filter State (Shown when search/filter has zero matches) -->
      <div id="noResultsRow" style="display: none; padding: 3rem 1.5rem; text-align: center; color: var(--text-muted);">
        <p style="font-size: var(--text-sm); font-weight: 600; margin-bottom: 0.25rem;">No matching projects found</p>
        <span style="font-size: var(--text-xs);">Try adjusting your search keywords, category, or year filters.</span>
      </div>

      <!-- Table Limitations & Pagination Footer (Default limit: 5) -->
      <div class="table-pagination-footer">
        <div class="table-pagination-info" id="paginationInfo">
          Showing 1 to <?php echo min(5, count($projects)); ?> of <?php echo count($projects); ?> projects
        </div>

        <div class="table-pagination-nav">
          <button type="button" class="btn btn-glass pagination-btn" id="btnPrevPage" onclick="changePage(-1)">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"></polyline></svg>
            <span>Previous</span>
          </button>

          <div class="pagination-page-pills" id="paginationPageNumbers"></div>

          <button type="button" class="btn btn-glass pagination-btn" id="btnNextPage" onclick="changePage(1)">
            <span>Next</span>
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
          </button>
        </div>
      </div>
    </div>

  </main>

  <!-- ========================================================================
       MODAL: CONFIRM PROJECT DELETION (Custom in-app modal, NO "localhost says")
       ======================================================================== -->
  <div class="admin-modal-backdrop" id="deleteProjectModal">
    <div class="admin-modal admin-modal-sm">
      <div class="admin-modal-header">
        <h3 style="color: #ef4444;">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 20px; height: 20px;"><polygon points="7.86 2 16.14 2 22 7.86 22 16.14 16.14 22 7.86 22 2 16.14 2 7.86 7.86 2"></polygon><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
          <span>Confirm Project Deletion</span>
        </h3>
        <button type="button" class="admin-modal-close" onclick="closeDeleteProjectModal()" aria-label="Close modal">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px;"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>

      <div class="admin-modal-body" style="text-align: center; padding: 2rem 1.5rem;">
        <div class="delete-warning-icon" style="margin: 0 auto 1rem auto;">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
        </div>
        <h4 style="font-size: var(--text-base); margin-bottom: 0.5rem; font-weight: 700;">Delete Project?</h4>
        <p style="font-size: var(--text-sm); color: var(--text-muted); line-height: 1.5;">
          Are you sure you want to permanently delete <strong id="deleteProjectTitleDisplay" style="color: var(--text-primary);">this project</strong>? All gallery entries and case study narratives will be removed.
        </p>
      </div>

      <div class="admin-modal-footer" style="justify-content: center;">
        <button type="button" class="btn btn-glass" onclick="closeDeleteProjectModal()">Cancel</button>
        <a href="#" id="confirmDeleteProjectBtn" class="btn btn-primary" style="background-color: #ef4444; border-color: #ef4444; text-decoration: none;">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
          <span>Yes, Delete Project</span>
        </a>
      </div>
    </div>
  </div>

  <script src="../assets/js/theme.js"></script>
  <script>
    // Delete Project Modal Handlers
    function openDeleteProjectModal(id, title) {
      document.getElementById('deleteProjectTitleDisplay').textContent = '"' + title + '"';
      document.getElementById('confirmDeleteProjectBtn').setAttribute('href', 'delete-project.php?id=' + encodeURIComponent(id));
      document.getElementById('deleteProjectModal').classList.add('active');
    }

    function closeDeleteProjectModal() {
      document.getElementById('deleteProjectModal').classList.remove('active');
    }

    // Close on backdrop or Escape key
    var deleteModal = document.getElementById('deleteProjectModal');
    if (deleteModal) {
      deleteModal.addEventListener('click', function(e) {
        if (e.target === deleteModal) closeDeleteProjectModal();
      });
      document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeDeleteProjectModal();
      });
    }

    // =========================================================================
    // Real-Time Table Filter, Search, and Pagination (Default: 5 per page)
    // =========================================================================
    (function () {
      var searchInput = document.getElementById('projectSearchInput');
      var categoryFilter = document.getElementById('projectCategoryFilter');
      var limitSelect = document.getElementById('projectLimitSelect');
      var rows = Array.from(document.querySelectorAll('.project-table-row'));
      var noResultsRow = document.getElementById('noResultsRow');
      var paginationInfo = document.getElementById('paginationInfo');
      var paginationPills = document.getElementById('paginationPageNumbers');
      var btnPrev = document.getElementById('btnPrevPage');
      var btnNext = document.getElementById('btnNextPage');

      var currentPage = 1;

      function getFilteredRows() {
        var searchTerm = (searchInput.value || '').trim().toLowerCase();
        var selectedCat = categoryFilter.value;

        return rows.filter(function(row) {
          var rowCat = row.getAttribute('data-category');
          var rowSearch = row.getAttribute('data-search') || '';

          var matchesSearch = !searchTerm || rowSearch.indexOf(searchTerm) !== -1;
          var matchesCat = selectedCat === 'all' || rowCat === selectedCat;

          return matchesSearch && matchesCat;
        });
      }

      function renderTable() {
        var filtered = getFilteredRows();
        var totalFiltered = filtered.length;
        var limitVal = limitSelect.value;
        var limit = limitVal === 'all' ? totalFiltered : parseInt(limitVal, 10);
        if (isNaN(limit) || limit < 1) limit = 5;

        var totalPages = Math.max(1, Math.ceil(totalFiltered / limit));
        if (currentPage > totalPages) currentPage = totalPages;
        if (currentPage < 1) currentPage = 1;

        var startIndex = (currentPage - 1) * limit;
        var endIndex = startIndex + limit;

        // Hide all rows first
        rows.forEach(function(row) {
          row.style.display = 'none';
        });

        // Show rows matching the current page
        filtered.forEach(function(row, idx) {
          if (idx >= startIndex && idx < endIndex) {
            row.style.display = '';
          }
        });

        // Toggle Empty state
        if (totalFiltered === 0) {
          noResultsRow.style.display = 'block';
        } else {
          noResultsRow.style.display = 'none';
        }

        // Update Info Text
        if (totalFiltered === 0) {
          paginationInfo.textContent = 'Showing 0 of 0 projects';
        } else {
          var displayedEnd = Math.min(endIndex, totalFiltered);
          var displayedStart = startIndex + 1;
          if (totalFiltered === rows.length) {
            paginationInfo.textContent = 'Showing ' + displayedStart + ' to ' + displayedEnd + ' of ' + totalFiltered + ' projects';
          } else {
            paginationInfo.textContent = 'Showing ' + displayedStart + ' to ' + displayedEnd + ' of ' + totalFiltered + ' projects (filtered from ' + rows.length + ' total)';
          }
        }

        // Render Page Numbers
        paginationPills.innerHTML = '';
        for (var p = 1; p <= totalPages; p++) {
          (function(pageNumber) {
            var pill = document.createElement('button');
            pill.type = 'button';
            pill.className = 'pagination-page-pill' + (pageNumber === currentPage ? ' active' : '');
            pill.textContent = pageNumber;
            pill.addEventListener('click', function() {
              currentPage = pageNumber;
              renderTable();
            });
            paginationPills.appendChild(pill);
          })(p);
        }

        // Update Prev / Next Buttons State
        btnPrev.disabled = currentPage <= 1;
        btnNext.disabled = currentPage >= totalPages;
      }

      window.changePage = function(delta) {
        currentPage += delta;
        renderTable();
      };

      // Event Listeners for Filters
      searchInput.addEventListener('input', function() {
        currentPage = 1;
        renderTable();
      });

      categoryFilter.addEventListener('change', function() {
        currentPage = 1;
        renderTable();
      });

      limitSelect.addEventListener('change', function() {
        currentPage = 1;
        renderTable();
      });

      // Initial Render
      renderTable();
    })();
  </script>
</body>
</html>
