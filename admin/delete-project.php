<?php
/**
 * Admin - Delete Project Action
 * ADS 133 - Content Management System
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

require_login();

$projectId = $_GET['id'] ?? null;

if ($projectId) {
    delete_project($projectId);
    header("Location: index.php?msg=deleted");
    exit;
}

header("Location: index.php");
exit;
