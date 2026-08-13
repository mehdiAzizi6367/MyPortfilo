<?php
/* ============================================================
   SITE CONFIGURATION
   Myportfilo/config/config.php
============================================================ */

require_once __DIR__ . '/database.php';

// ===== SITE INFO =====
define('SITE_NAME',     'Azizi Samim');
define('SITE_TITLE',    'Azizi | Web Developer');

// ✅ UPDATED - folder name is Myportfilo
define('SITE_URL',      'http://localhost/Myportfilo');
// define('SITE_URL',      'https://aziziportfolio.kesug.com');
// 
define('SITE_EMAIL',    'samiaziziazizi6367@gmail.com');
define('SITE_PHONE',    '+93770216367');
define('SITE_LOCATION', 'Nangarhar, Afghanistan');

// ===== PATHS =====
define('ROOT_PATH',   dirname(__DIR__));
define('ASSETS_PATH', SITE_URL . '/assets');

// ===== ENVIRONMENT =====
define('ENVIRONMENT', 'development');

// ===== ERROR REPORTING =====
if (ENVIRONMENT === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// ===== SESSION =====
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ===== TIMEZONE =====
date_default_timezone_set('Asia/Kabul');