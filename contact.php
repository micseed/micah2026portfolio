<?php
/**
 * Dedicated Contact Page Template
 * ADS 133 - Web Content Management System (WCMS)
 */

$page_title = "Contact | Micah Sedigo";
$active_page = "contact";

$message_sent = false;
$error_message = "";

$request_method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($request_method === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($message)) {
        $error_message = "Please complete all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Please provide a valid email address.";
    } else {
        // In a live production environment, mail() or PHPMailer can be used here.
        // For the template, we demonstrate a clean feedback response.
        $message_sent = true;
    }
}

include __DIR__ . '/includes/header.php';
?>

<main>
  <section class="contact-section" style="padding-top: calc(var(--header-height) + 3rem);">
    <div class="container">
      
      <div class="section-header">
        <span class="section-tag">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
          Direct Connection
        </span>
        <h1 class="section-title">Let's discuss your next <span class="gradient-text">project.</span></h1>
        <p class="section-subtitle">
          Have a question, proposal, or want to collaborate? Fill out the form or reach out directly.
        </p>
      </div>

      <div class="contact-grid">
        
        <!-- Contact Information & Quick FAQs -->
        <div>
          
          <div class="contact-card-info" style="margin-bottom: 2rem;">
            <h3>Direct Inquiries</h3>
            <p>
              I am based in Zamboanga City, Philippines and open to web development opportunities, UI/UX design projects, and team collaborations.
            </p>

            <div class="contact-method-item">
              <div class="contact-method-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
              </div>
              <div class="contact-method-text">
                <h5>Email Address</h5>
                <a href="mailto:micahsedigo200615@gmail.com">micahsedigo200615@gmail.com</a>
              </div>
            </div>

            <div class="contact-method-item">
              <div class="contact-method-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
              </div>
              <div class="contact-method-text">
                <h5>Location</h5>
                <span>Zamboanga City, Philippines</span>
              </div>
            </div>

            <div style="margin-top: 1.5rem; display: flex; gap: 0.75rem;">
              <button type="button" class="btn btn-secondary btn-sm copy-email-btn" data-email="micahsedigo200615@gmail.com">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                <span>Copy Email</span>
              </button>
            </div>
          </div>

          <!-- FAQ Card -->
          <div class="bento-card">
            <h4 style="font-size: var(--text-lg); margin-bottom: 1rem;">Frequently Asked Questions</h4>
            
            <div style="margin-bottom: 1.25rem;">
              <strong style="font-size: var(--text-sm); color: var(--text-primary); display: block; margin-bottom: 0.25rem;">What services do you provide?</strong>
              <p style="font-size: var(--text-xs); color: var(--text-secondary);">Full-stack web engineering, custom content management systems (WCMS), UI/UX redesigns, and API integrations.</p>
            </div>

            <div style="margin-bottom: 1.25rem;">
              <strong style="font-size: var(--text-sm); color: var(--text-primary); display: block; margin-bottom: 0.25rem;">Are you open to full-time or contract work?</strong>
              <p style="font-size: var(--text-xs); color: var(--text-secondary);">Yes, I am currently considering both full-time software engineering roles and selected freelance engagements.</p>
            </div>

            <div>
              <strong style="font-size: var(--text-sm); color: var(--text-primary); display: block; margin-bottom: 0.25rem;">What is your typical turnaround?</strong>
              <p style="font-size: var(--text-xs); color: var(--text-secondary);">Inquiries are typically answered within 24 hours.</p>
            </div>
          </div>

        </div>

        <!-- Contact Form -->
        <div class="contact-form-card">
          
          <?php if ($message_sent): ?>
            <div class="alert-box alert-success" style="display: block;">
              <div class="alert-content">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="alert-icon"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                <span>Thank you! Your message has been received. I will reply to <strong><?php echo htmlspecialchars($email); ?></strong> promptly.</span>
              </div>
            </div>
          <?php elseif (!empty($error_message)): ?>
            <div class="alert-box alert-error" style="display: block;">
              <div class="alert-content">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="alert-icon"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                <span><?php echo htmlspecialchars($error_message); ?></span>
              </div>
            </div>
          <?php endif; ?>

          <form action="contact.php" method="POST" id="portfolioContactForm">
            <div class="form-group">
              <label for="contact-name" class="form-label">Your Full Name</label>
              <input type="text" id="contact-name" name="name" class="form-control" placeholder="e.g. Micah Sedigo" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
              <label for="contact-email" class="form-label">Email Address</label>
              <input type="email" id="contact-email" name="email" class="form-control" placeholder="your.name@company.com" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
              <label for="contact-subject" class="form-label">Subject</label>
              <input type="text" id="contact-subject" name="subject" class="form-control" placeholder="Project Inquiry / Job Opportunity" value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
              <label for="contact-message" class="form-label">Message Details</label>
              <textarea id="contact-message" name="message" class="form-control" placeholder="Tell me about your goals, timeline, and requirements..." required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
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
