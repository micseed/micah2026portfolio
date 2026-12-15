<?php
/**
 * Admin Logout Action
 * ADS 133 - Web Content Management System (WCMS)
 */

require_once __DIR__ . '/../includes/auth.php';

logout_admin();
header("Location: login.php");
exit;

