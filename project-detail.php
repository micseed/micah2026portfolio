<?php
/**
 * Project Detail & Case Study Showcase Template
 * ADS 133 - Web Content Management System (WCMS)
 */

require_once __DIR__ . '/includes/db.php';

$projectId = $_GET['id'] ?? 1;
$project = get_project_by_id($projectId);

if (!$project) {
    // Fallback to first project
    $allProjects = get_all_projects();
    $project = $allProjects[0] ?? null;
}

$page_title = ($project ? htmlspecialchars($project['title']) : "Project Case Study") . " | Micah Sedigo";
$active_page = "projects";

include __DIR__ . '/includes/header.php';
?>

<main>
  <!-- Hero / Header for Project -->
  <section class="project-detail-hero">
    <div class="container">
      
      <div style="margin-bottom: 1.5rem;">
        <a href="index.php#projects" class="btn btn-glass btn-sm">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="transform: rotate(180deg);"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
          <span>Back to All Projects</span>
        </a>
      </div>

      <span class="section-tag">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path></svg>
        <?php echo htmlspecialchars($project['category'] ?? 'Case Study'); ?>
      </span>

      <h1 class="hero-title" style="margin-top: 0.5rem; margin-bottom: 1rem;">
        <?php echo htmlspecialchars($project['title']); ?>
      </h1>

      <p class="hero-description" style="max-width: 800px; margin-bottom: 0;">
        <?php echo htmlspecialchars($project['summary']); ?>
      </p>

      <!-- Key Meta Information Strip -->
      <div class="detail-meta-strip">
        <div class="meta-col">
          <h5>Role</h5>
          <p><?php echo htmlspecialchars($project['role'] ?? 'Web Developer & UI/UX Designer'); ?></p>
        </div>
        <div class="meta-col">
          <h5>Timeline / Year</h5>
          <p><?php echo htmlspecialchars($project['year'] ?? date('Y')); ?></p>
        </div>
        <div class="meta-col">
          <h5>Client / Context</h5>
          <p><?php echo htmlspecialchars($project['client'] ?? 'Engineering Showcase'); ?></p>
        </div>

      </div>

      <?php if (!empty($project['image']) && file_exists(__DIR__ . '/' . $project['image'])): ?>
        <div class="detail-banner-card">
          <img src="<?php echo htmlspecialchars($project['image']); ?>" alt="<?php echo htmlspecialchars($project['title']); ?>" class="detail-banner-img">
        </div>
      <?php endif; ?>

    </div>
  </section>

  <!-- Deep Dive Case Study Content -->
  <section class="project-case-section">
    <div class="container">
      <div class="case-grid">
        
        <!-- Left Column: Case Narrative -->
        <div>
          
          <!-- Detailed Description -->
          <div style="margin-bottom: 3rem;">
            <h2 style="font-size: var(--text-2xl); margin-bottom: 1rem;">Project Overview</h2>
            <p style="color: var(--text-secondary); line-height: 1.8; font-size: var(--text-base);">
              <?php echo htmlspecialchars($project['description'] ?? $project['summary']); ?>
            </p>
          </div>

          <!-- The Challenge -->
          <div class="bento-card" style="margin-bottom: 2rem;">
            <div class="card-icon-badge" style="background: rgba(239, 68, 68, 0.12); color: #ef4444;">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
            </div>
            <h3 style="margin-bottom: 0.75rem;">The Engineering Challenge</h3>
            <p>
              <?php echo htmlspecialchars($project['challenge'] ?? 'Building high-performance data architectures with minimal server overhead while delivering intuitive user workflows.'); ?>
            </p>
          </div>

          <!-- The Solution -->
          <div class="bento-card" style="margin-bottom: 3rem;">
            <div class="card-icon-badge" style="background: rgba(16, 185, 129, 0.12); color: #10b981;">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            </div>
            <h3 style="margin-bottom: 0.75rem;">The Architecture &amp; Solution</h3>
            <p>
              <?php echo htmlspecialchars($project['solution'] ?? 'Engineered a modular MVC-inspired stack leveraging PHP 8, normalized MySQL indexing, responsive CSS styling, and zero-flash theme persistence.'); ?>
            </p>
          </div>

          <!-- Key Features Checklist -->
          <?php if (!empty($project['features'])): ?>
            <div style="margin-bottom: 3rem;">
              <h2 style="font-size: var(--text-2xl); margin-bottom: 1.25rem;">Key System Features</h2>
              <div style="display: flex; flex-direction: column; gap: 0.85rem;">
                <?php foreach ($project['features'] as $feat): ?>
                  <div class="value-pill" style="padding: 0.85rem 1.15rem; font-size: var(--text-sm);">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    <span><?php echo htmlspecialchars($feat); ?></span>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endif; ?>

        </div>

        <!-- Right Column: Sidebar / Tech Stack & Metrics -->
        <div>
          


          <!-- Tech Stack -->
          <div class="bento-card" style="margin-bottom: 2rem;">
            <h4 style="font-size: var(--text-lg); margin-bottom: 1.25rem;">Technologies Used</h4>
            <div class="skill-tags-group">
              <?php foreach ($project['technologies'] as $tech): ?>
                <span class="skill-chip"><?php echo htmlspecialchars($tech); ?></span>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Quick Action Card -->
          <div class="bento-card" style="background: var(--bg-surface-elevated); border: 1px solid var(--border-strong);">
            <h4>Interested in a Similar Solution?</h4>
            <p style="margin: 0.75rem 0 1.5rem 0; font-size: var(--text-xs); color: var(--text-muted);">
              Let's connect to discuss how we can build high-performance web systems tailored to your requirements.
            </p>
            <a href="contact.php" class="btn btn-primary" style="width: 100%;">
              <span>Start a Conversation</span>
            </a>
          </div>

        </div>

      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

