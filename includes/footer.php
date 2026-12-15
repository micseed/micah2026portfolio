<?php
/**
 * Shared Footer Template
 * ADS 133 - Web Content Management System (WCMS)
 */
?>
  <!-- Footer -->
  <footer class="site-footer">
    <div class="container footer-inner">
      <div>
        <p class="footer-copy">
          &copy; <?php echo date('Y'); ?> <strong>Micah Sedigo</strong>. All rights reserved.
        </p>
        <p style="font-size: var(--text-xs); color: var(--text-muted); margin-top: 0.35rem;">
          ADS 133 - Web Content Management System Portfolio Project
        </p>
      </div>

      <div style="display:flex; align-items:center; gap: 1.5rem;">
        <a href="admin/index.php" style="font-size: var(--text-xs); color: var(--text-muted); text-decoration: underline;">
          CMS Administration
        </a>
        <a href="index.php#about" style="font-size: var(--text-xs); color: var(--text-secondary);">Back to Top &uarr;</a>
      </div>
    </div>
  </footer>

  <!-- Floating Back to Top Button -->
  <button type="button" class="back-to-top" aria-label="Scroll to top of page">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
      <polyline points="18 15 12 9 6 15"></polyline>
    </svg>
  </button>

  <!-- Core JavaScript Modules with dynamic versioning -->
  <script src="assets/js/theme.js?v=<?php echo time(); ?>"></script>
  <script src="assets/js/main.js?v=<?php echo time(); ?>"></script>

</body>
</html>

