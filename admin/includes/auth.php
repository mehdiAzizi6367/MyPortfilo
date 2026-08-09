<?php
/* ============================================================
   ADMIN AUTH GUARD
   Myportfilo/admin/includes/auth.php
============================================================ */

// ── Start session first ──
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ── Load files ──
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/functions.php';

// ── Not logged in → redirect ──
if (!isset($_SESSION['admin_logged_in']) ||
    $_SESSION['admin_logged_in'] !== true) {

    header('Location: login.php');
    exit;
}

// ── Session timeout 2 hours ──
if (isset($_SESSION['admin_last_activity'])) {
    if (time() - $_SESSION['admin_last_activity'] > 7200) {
        session_destroy();
        header('Location: login.php?timeout=1');
        exit;
    }
}

$_SESSION['admin_last_activity'] = time();
$adminUser = $_SESSION['admin_user'] ?? [];