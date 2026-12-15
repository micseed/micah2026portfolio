<?php
/**
 * Main Portfolio Template
 * ADS 133 - Web Content Management System (WCMS)
 * Micah Sedigo - Professional Portfolio Showcase
 */

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/content.php';

$site_content = get_site_content();

// Configurable Profile Metadata synced with CMS
$profile = [
    'name' => $site_content['hero']['name'] ?? 'Micah Sedigo',
    'title' => $site_content['hero']['role_headline'] ?? 'Web Developer & UI/UX Designer',
    'tagline' => $site_content['hero']['bio'] ?? 'I bridge the gap between robust server-side architecture and refined, human-centric user interfaces.',
    'email' => $site_content['hero']['email'] ?? 'micahsedigo200615@gmail.com',
    'location' => $site_content['hero']['location'] ?? 'Zamboanga City, Philippines',
    'status' => 'Available for new projects & opportunities',
    'avatar' => $site_content['hero']['avatar'] ?? 'assets/images/MicahSedigo_Photo.jpg',
    'resume_link' => '#resume',
    'github' => $site_content['hero']['github'] ?? 'https://github.com/micseed',
    'linkedin' => $site_content['hero']['linkedin'] ?? 'https://www.linkedin.com/in/micah-sedigo-6b2926383?utm_source=share_via&utm_content=profile&utm_medium=member_android'
];

$page_title = $profile['name'] . " | " . $profile['title'];
$active_page = "home";

// Retrieve projects from database or mock fallback (5 Projects: 3 Web Applications & 2 UI/UX Mobile)
$projects = get_all_projects();

include __DIR__ . '/includes/header.php';
?>

<main>

  <!-- ========================================================================
       1. HERO SECTION
       ======================================================================== -->
  <section class="hero-section" id="hero">
    <div class="container">
      <div class="hero-grid">
        
        <!-- Hero Information Column -->
        <div class="hero-content">
          
          <div class="hero-badge-available">
            <span class="pulse-beacon" aria-hidden="true"></span>
            <span><?php echo htmlspecialchars($profile['status']); ?></span>
          </div>

          <h1 class="hero-title">
            Engineering elegant software with <span class="gradient-text">modern precision.</span>
          </h1>

          <p class="hero-description">
            <?php echo htmlspecialchars($site_content['hero']['intro'] ?? "Hello! I'm Micah Sedigo, a Web Developer & UI/UX Designer."); ?> 
            <?php echo htmlspecialchars($site_content['hero']['bio'] ?? "I bridge the gap between robust server-side architecture and refined, human-centric user interfaces."); ?>
          </p>

          <div class="hero-actions">
            <a href="#projects" class="btn btn-primary btn-lg">
              <span>Explore My Work</span>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <polyline points="19 12 12 19 5 12"></polyline>
              </svg>
            </a>

            <button type="button" class="btn btn-secondary btn-lg copy-email-btn" data-email="<?php echo htmlspecialchars($profile['email']); ?>">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
              </svg>
              <span>Copy Email</span>
            </button>

            <a href="contact.php" class="btn btn-glass btn-lg">
              <span>Let's Talk</span>
            </a>
          </div>

          <!-- Quick Stats Row (CMS Managed) -->
          <div class="hero-stats-row">
            <div class="stat-item">
              <h3><?php echo htmlspecialchars($site_content['hero']['years_exp'] ?? '3+'); ?></h3>
              <p><?php echo htmlspecialchars($site_content['hero']['years_label'] ?? 'Years Experience'); ?></p>
            </div>
            <div class="stat-item">
              <h3><?php echo htmlspecialchars($site_content['hero']['projects_count'] ?? count($projects)); ?></h3>
              <p><?php echo htmlspecialchars($site_content['hero']['projects_label'] ?? 'Projects Developed'); ?></p>
            </div>
          </div>

        </div>

        <!-- Hero Avatar Column without floating chips -->
        <div class="hero-visual-card">
          <div class="avatar-glow" aria-hidden="true"></div>
          
          <div class="avatar-frame">
            <img 
              src="<?php echo htmlspecialchars($profile['avatar']); ?>" 
              alt="Portrait of <?php echo htmlspecialchars($profile['name']); ?>"
              onerror="this.src='assets/images/MicahSedigo_Photo.jpg';"
            >
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ========================================================================
       2. BENTO GRID: ABOUT ME & PRINCIPLES
       ======================================================================== -->
  <section class="bento-section" id="about">
    <div class="container">
      
      <div class="section-header">
        <span class="section-tag">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
          About &amp; Overview
        </span>
        <h2 class="section-title">A look behind the <span class="gradient-text">code and craft.</span></h2>
        <p class="section-subtitle">Combining thoughtful product design with clean, dependable engineering standards.</p>
      </div>

      <div class="bento-grid">
        
        <!-- Bento Card 1: Bio Story -->
        <article class="bento-card bento-card-bio">
          <div class="card-icon-badge">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
          </div>
          <h3><?php echo htmlspecialchars($site_content['about']['bio_title'] ?? 'Driven by Craftsmanship & Precision'); ?></h3>
          <p>
            <?php echo htmlspecialchars($site_content['about']['bio_p1'] ?? "I specialize in building full-stack web applications that don't compromise on speed, accessibility, or visual elegance."); ?>
          </p>
          <p style="margin-top: 1rem;">
            <?php echo htmlspecialchars($site_content['about']['bio_p2'] ?? "Currently expanding my expertise in progressive UI frameworks to deliver digital experiences that delight users and scale seamlessly."); ?>
          </p>
        </article>

        <!-- Bento Card 2: Interactive Real-Time Hub -->
        <article class="bento-card bento-card-time">
          <div class="card-icon-badge">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
          </div>
          <h3>Local Time &amp; Location</h3>
          <p><?php echo htmlspecialchars($site_content['hero']['availability'] ?? ('Direct availability from ' . $profile['location'])); ?>.</p>

          <div class="live-clock-box">
            <div>
              <div class="clock-digits" id="local-live-time">--:--:--</div>
              <span style="font-size: var(--text-xs); color: var(--text-muted); font-family: var(--font-mono);">GMT+8 (PHT)</span>
            </div>
            <div class="clock-meta">
              <span style="color: var(--accent-emerald); font-weight: 700;">● Online</span>
              <div>Fast Response Time</div>
            </div>
          </div>
        </article>

        <!-- Bento Card 3: Core Development Principles -->
        <article class="bento-card bento-card-values">
          <div class="card-icon-badge">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
          </div>
          <h3>Core Development Principles</h3>
          <p>Every line of code is written with intentionality, longevity, and user empathy.</p>
          
          <div class="values-list">
            <?php foreach (($site_content['about']['principles'] ?? ['Clean Architecture', 'High Performance First', 'Accessible & Responsive', 'Secure by Design']) as $principle): ?>
              <div class="value-pill">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                <span><?php echo htmlspecialchars($principle); ?></span>
              </div>
            <?php endforeach; ?>
          </div>
        </article>

        <!-- Bento Card 4: Key Technologies -->
        <article class="bento-card bento-card-stack">
          <div class="card-icon-badge">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline></svg>
          </div>
          <h3>Key Technologies</h3>
          <p>My primary tech stack for building modern, responsive full-stack applications:</p>
          
          <div class="skill-tags-group" style="margin-top: 1.25rem;">
            <?php foreach (($site_content['about']['key_tech'] ?? ['PHP', 'MySQL', 'JavaScript', 'HTML5 & CSS3', 'Tailwind CSS', 'Git & GitHub']) as $tech): ?>
              <span class="skill-chip"><?php echo htmlspecialchars($tech); ?></span>
            <?php endforeach; ?>
          </div>
        </article>

      </div>
    </div>
  </section>

  <!-- ========================================================================
       3. SKILLS & TECHNICAL MASTERY
       ======================================================================== -->
  <section class="skills-section" id="skills">
    <div class="container">
      
      <div class="section-header">
        <span class="section-tag">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
          Skills &amp; Toolkit
        </span>
        <h2 class="section-title">Technical capabilities &amp; <span class="gradient-text">tooling.</span></h2>
        <p class="section-subtitle">A balanced toolkit spanning interface engineering, server logic, and digital product design.</p>
      </div>

      <div class="skills-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
        
        <?php foreach (($site_content['skills'] ?? []) as $cat): ?>
          <div class="skill-category-card">
            <div class="skill-category-header">
              <div class="card-icon-badge" style="margin-bottom:0;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg>
              </div>
              <div>
                <h4><?php echo htmlspecialchars($cat['title']); ?></h4>
                <p style="font-size: var(--text-xs); color: var(--text-muted);"><?php echo htmlspecialchars($cat['subtitle'] ?? ''); ?></p>
              </div>
            </div>
            <div class="skill-tags-group">
              <?php foreach (($cat['skills'] ?? []) as $s): ?>
                <span class="skill-chip"><?php echo htmlspecialchars($s); ?></span>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>

      </div>
    </div>
  </section>

  <!-- ========================================================================
       4. FEATURED PROJECTS SHOWCASE (3 Web Apps, 2 UI/UX Mobile)
       ======================================================================== -->
  <section class="projects-section" id="projects">
    <div class="container">
      
      <div class="section-header">
        <span class="section-tag">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path></svg>
          Portfolio Gallery
        </span>
        <h2 class="section-title">Selected projects &amp; <span class="gradient-text">case studies.</span></h2>
        <p class="section-subtitle">A showcase of 5 developed projects across Web Applications and UI/UX Mobile design.</p>
      </div>

      <!-- Category Filter Tabs: All, Web Applications, UI/UX Mobile -->
      <div class="project-filter-bar">
        <button type="button" class="filter-tab-btn active" data-filter="all">All Projects</button>
        <button type="button" class="filter-tab-btn" data-filter="webapp">Web Applications</button>
        <button type="button" class="filter-tab-btn" data-filter="uiux">UI/UX Mobile</button>
      </div>

      <!-- Project Cards Grid -->
      <div class="projects-grid">
        <?php foreach ($projects as $project): ?>
          <article class="project-card" data-category="<?php echo htmlspecialchars($project['category_slug'] ?? 'webapp'); ?>">
            
            <div class="project-cover-wrap">
              <?php if (!empty($project['image']) && file_exists(__DIR__ . '/' . $project['image'])): ?>
                <img src="<?php echo htmlspecialchars($project['image']); ?>" alt="<?php echo htmlspecialchars($project['title']); ?>" class="project-cover-img" loading="lazy">
                <div class="project-cover-overlay"></div>
              <?php else: ?>
                <div class="project-cover-pattern"></div>
                <span class="project-cover-monogram"><?php echo strtoupper(substr($project['title'], 0, 2)); ?></span>
              <?php endif; ?>
              <span class="project-category-badge"><?php echo htmlspecialchars($project['category']); ?></span>
              <span class="project-year-badge"><?php echo htmlspecialchars($project['year']); ?></span>
            </div>

            <div class="project-card-body">
              <h3><?php echo htmlspecialchars($project['title']); ?></h3>

              <p><?php echo htmlspecialchars($project['summary']); ?></p>

              <!-- Technologies List -->
              <div class="project-tech-tags">
                <?php foreach ($project['technologies'] as $tech): ?>
                  <span><?php echo htmlspecialchars($tech); ?></span>
                <?php endforeach; ?>
              </div>

              <!-- Footer with link -->
              <div class="project-card-footer">
                <a href="project-detail.php?id=<?php echo urlencode($project['id']); ?>" class="btn btn-secondary btn-sm" style="width: 100%; justify-content: center;">
                  <span>View Case Study</span>
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
              </div>

            </div>

          </article>
        <?php endforeach; ?>
      </div>

    </div>
  </section>

  <!-- ========================================================================
       5. EXPERIENCE & ACADEMIC TIMELINE
       ======================================================================== -->
  <section class="timeline-section" id="timeline">
    <div class="container">
      
      <div class="section-header">
        <span class="section-tag">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 14 14"></polyline></svg>
          Journey &amp; Milestones
        </span>
        <h2 class="section-title">Experience &amp; <span class="gradient-text">education.</span></h2>
        <p class="section-subtitle">Internships, hackathon achievements, and academic foundations.</p>
      </div>

      <!-- Segmented Panel Switcher -->
      <div class="timeline-nav-pills">
        <button type="button" class="timeline-tab-btn active" data-target="panel-experience">Work Experience</button>
        <button type="button" class="timeline-tab-btn" data-target="panel-education">Education &amp; Credentials</button>
      </div>

      <!-- Experience Panel (DICT Internships) -->
      <div class="timeline-panel active" id="panel-experience">
        <div class="timeline-spine">
          
          <?php foreach (($site_content['experience'] ?? []) as $exp): ?>
            <div class="timeline-item">
              <div class="timeline-node" aria-hidden="true"></div>
              <div class="timeline-content-card">
                <div class="timeline-header-meta">
                  <div>
                    <span class="section-tag" style="margin-bottom: 0.4rem; font-size: 0.65rem;"><?php echo htmlspecialchars($exp['tag'] ?? 'Internship'); ?></span>
                    <h4><?php echo htmlspecialchars($exp['title']); ?></h4>
                  </div>
                  <span class="timeline-duration-badge"><?php echo htmlspecialchars($exp['year']); ?></span>
                </div>
                <p class="timeline-org"><?php echo htmlspecialchars($exp['org']); ?></p>
                <?php if (!empty($exp['location'])): ?>
                  <p style="font-size: var(--text-xs); color: var(--text-muted); margin-bottom: 0.75rem;">
                    <?php echo htmlspecialchars($exp['location']); ?>
                  </p>
                <?php endif; ?>
                <?php if (!empty($exp['duties'])): ?>
                  <ul class="timeline-duties">
                    <?php foreach ($exp['duties'] as $duty): ?>
                      <li><?php echo htmlspecialchars($duty); ?></li>
                    <?php endforeach; ?>
                  </ul>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>

        </div>
      </div>

      <!-- Education & Credentials Panel -->
      <div class="timeline-panel" id="panel-education" style="display: none;">
        <div class="timeline-spine">
          
          <?php 
            $eduItems = [];
            if (isset($site_content['education']) && is_array($site_content['education'])) {
                if (isset($site_content['education']['degree']) || isset($site_content['education']['achievement'])) {
                    if (!empty($site_content['education']['degree'])) $eduItems[] = $site_content['education']['degree'];
                    if (!empty($site_content['education']['achievement'])) $eduItems[] = $site_content['education']['achievement'];
                    if (!empty($site_content['education']['extra']) && is_array($site_content['education']['extra'])) {
                        foreach ($site_content['education']['extra'] as $ex) $eduItems[] = $ex;
                    }
                } else {
                    $eduItems = $site_content['education'];
                }
            }
          ?>

          <?php foreach ($eduItems as $item): ?>
            <?php 
              $isAchievement = !empty($item['badge']) || ($item['tag'] ?? '') === 'Hackathon Achievement';
            ?>
            <div class="timeline-item">
              <div class="timeline-node" aria-hidden="true"></div>
              <div class="timeline-content-card" style="<?php echo $isAchievement ? 'border-color: var(--accent-primary);' : ''; ?>">
                <div class="timeline-header-meta">
                  <div>
                    <?php if (!empty($item['badge'])): ?>
                      <span class="section-tag" style="background: rgba(245, 158, 11, 0.15); color: #f59e0b; border-color: rgba(245, 158, 11, 0.3); margin-bottom: 0.4rem; font-size: 0.65rem;">
                        <?php echo htmlspecialchars($item['badge']); ?>
                      </span>
                    <?php else: ?>
                      <span class="section-tag" style="margin-bottom: 0.4rem; font-size: 0.65rem;"><?php echo htmlspecialchars($item['tag'] ?? 'Education'); ?></span>
                    <?php endif; ?>
                    <h4 style="<?php echo $isAchievement ? 'color: var(--text-primary);' : ''; ?>"><?php echo htmlspecialchars($item['title']); ?></h4>
                  </div>
                  <span class="timeline-duration-badge" style="<?php echo $isAchievement ? 'background: rgba(245, 158, 11, 0.15); color: #f59e0b;' : ''; ?>">
                    <?php echo htmlspecialchars($item['year'] ?? ''); ?>
                  </span>
                </div>
                <p class="timeline-org"><?php echo htmlspecialchars($item['org']); ?></p>
                <?php if (!empty($item['location'])): ?>
                  <p style="font-size: var(--text-xs); color: var(--text-muted); margin-bottom: 0.75rem;">
                    <?php echo htmlspecialchars($item['location']); ?>
                  </p>
                <?php endif; ?>
                <?php if (!empty($item['points'])): ?>
                  <ul class="timeline-duties">
                    <?php foreach ($item['points'] as $pt): ?>
                      <li><?php echo htmlspecialchars($pt); ?></li>
                    <?php endforeach; ?>
                  </ul>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>

        </div>
      </div>

    </div>
  </section>

  <!-- ========================================================================
       6. INTERACTIVE CONTACT SECTION
       ======================================================================== -->
  <section class="contact-section" id="contact">
    <div class="container">
      
      <div class="section-header">
        <span class="section-tag">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
          Get in Touch
        </span>
        <h2 class="section-title">Let's build something <span class="gradient-text">exceptional.</span></h2>
        <p class="section-subtitle">Whether you have an upcoming project, an opportunity, or just want to connect, my inbox is open.</p>
      </div>

      <div class="contact-grid">
        
        <!-- Contact Information Card -->
        <div class="contact-card-info">
          <h3>Contact Details</h3>
          <p>
            I am always interested in discussing new web development opportunities, UI/UX collaborations, or software projects.
          </p>

          <div class="contact-method-item">
            <div class="contact-method-icon">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
            </div>
            <div class="contact-method-text">
              <h5>Email Address</h5>
              <a href="mailto:<?php echo htmlspecialchars($profile['email']); ?>"><?php echo htmlspecialchars($profile['email']); ?></a>
            </div>
          </div>

          <div class="contact-method-item">
            <div class="contact-method-icon">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
            </div>
            <div class="contact-method-text">
              <h5>Location</h5>
              <span><?php echo htmlspecialchars($profile['location']); ?></span>
            </div>
          </div>

          <div class="contact-method-item">
            <div class="contact-method-icon">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            </div>
            <div class="contact-method-text">
              <h5>Availability</h5>
              <span><?php echo htmlspecialchars($profile['status']); ?></span>
            </div>
          </div>

          <!-- Social Links (GitHub & LinkedIn only; Twitter removed) -->
          <div class="social-links-row">
            <a href="<?php echo htmlspecialchars($profile['github']); ?>" target="_blank" rel="noopener noreferrer" class="social-link-btn" title="GitHub Profile (micseed)">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"></path></svg>
            </a>

            <a href="<?php echo htmlspecialchars($profile['linkedin']); ?>" target="_blank" rel="noopener noreferrer" class="social-link-btn" title="LinkedIn Profile">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg>
            </a>
          </div>

        </div>

        <!-- Contact Form Card -->
        <div class="contact-form-card">
          <div id="formStatusAlert" class="alert-box"></div>

          <form id="portfolioContactForm" action="contact.php" method="POST" novalidate>
            <div class="form-group">
              <label for="contact-name" class="form-label">Your Name</label>
              <input type="text" id="contact-name" name="name" class="form-control" placeholder="e.g. Alex Johnson" required>
            </div>

            <div class="form-group">
              <label for="contact-email" class="form-label">Email Address</label>
              <input type="email" id="contact-email" name="email" class="form-control" placeholder="alex@example.com" required>
            </div>

            <div class="form-group">
              <label for="contact-subject" class="form-label">Subject</label>
              <input type="text" id="contact-subject" name="subject" class="form-control" placeholder="Project Inquiry / Opportunity" required>
            </div>

            <div class="form-group">
              <label for="contact-message" class="form-label">Message</label>
              <textarea id="contact-message" name="message" class="form-control" placeholder="Tell me about your project, timeline, and goals..." required></textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
              <span>Send Message</span>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
            </button>
          </form>
        </div>

      </div>

    </div>
  </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
