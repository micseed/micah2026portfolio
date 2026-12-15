<?php
/**
 * Bottom-Right Bubble Success Notification
 * ADS 133 - Content Management System
 * Automatically runs for 6 seconds with visual countdown progress bar
 */
if (!empty($success)):
?>
<div class="admin-toast-container" id="adminToastContainer">
  <div class="admin-toast-bubble" id="adminSuccessToast" role="status" aria-live="polite">
    <div class="admin-toast-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
        <polyline points="20 6 9 17 4 12"></polyline>
      </svg>
    </div>
    <div class="admin-toast-content">
      <div class="admin-toast-title">Success</div>
      <div class="admin-toast-message"><?php echo htmlspecialchars($success); ?></div>
    </div>
    <button type="button" class="admin-toast-close" onclick="closeAdminToast()" aria-label="Dismiss notification">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <line x1="18" y1="6" x2="6" y2="18"></line>
        <line x1="6" y1="6" x2="18" y2="18"></line>
      </svg>
    </button>
    <div class="admin-toast-progress"></div>
  </div>
</div>
<script>
  function closeAdminToast() {
    var toast = document.getElementById('adminSuccessToast');
    if (toast) {
      toast.classList.add('hide');
      setTimeout(function() {
        var container = document.getElementById('adminToastContainer');
        if (container) container.remove();
      }, 400);
    }
  }

  // Run for 6 seconds (6000ms), then auto-dismiss
  setTimeout(function() {
    closeAdminToast();
  }, 6000);
</script>
<?php endif; ?>

