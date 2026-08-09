<?php
/* ============================================================
   SEND MAIL HANDLER
   Myportfilo/includes/send_mail.php
============================================================ */

// ── Show ALL errors for debugging ──
error_reporting(E_ALL);
ini_set('display_errors', 0); // Keep 0 so JSON stays clean

// ── Buffer output to catch any stray HTML ──
ob_start();

// ── Always return JSON ──
header('Content-Type: application/json; charset=utf-8');

// ── Load files ──
$configPath   = __DIR__ . '/../config/config.php';
$databasePath = __DIR__ . '/../config/database.php';
$functionsPath= __DIR__ . '/functions.php';

// Check files exist
if (!file_exists($configPath)) {
    ob_end_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Config file not found: ' . $configPath
    ]);
    exit;
}

if (!file_exists($databasePath)) {
    ob_end_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Database file not found: ' . $databasePath
    ]);
    exit;
}

if (!file_exists($functionsPath)) {
    ob_end_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Functions file not found: ' . $functionsPath
    ]);
    exit;
}

// Load them
require_once $configPath;
require_once $databasePath;
require_once $functionsPath;

// ── Session ──
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ── Only accept POST ──
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ob_end_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed. Use POST.'
    ]);
    exit;
}

// ── Honeypot ──
if (!empty($_POST['website'])) {
    ob_end_clean();
    echo json_encode(['success' => true]);
    exit;
}

// ── Get POST data ──
$name    = trim($_POST['name']    ?? '');
$email   = trim($_POST['email']   ?? '');
$phone   = trim($_POST['phone']   ?? '');
$subject = trim($_POST['subject'] ?? '');
$budget  = trim($_POST['budget']  ?? '');
$message = trim($_POST['message'] ?? '');

// ── Validate ──
$errors = [];

if (strlen($name) < 2) {
    $errors[] = 'Name must be at least 2 characters.';
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}

if (empty($subject)) {
    $errors[] = 'Please select a subject.';
}

if (strlen($message) < 10) {
    $errors[] = 'Message must be at least 10 characters.';
}

if (!empty($errors)) {
    ob_end_clean();
    echo json_encode([
        'success' => false,
        'message' => implode(' ', $errors),
        'errors'  => $errors
    ]);
    exit;
}

// ── Rate limiting ──
$lastSent = $_SESSION['last_contact_sent'] ?? 0;
if (time() - $lastSent < 30) {
    ob_end_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Please wait before sending another message.'
    ]);
    exit;
}

// ── Insert into database ──
try {

    $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

    $insertId = db()->insert(
        "INSERT INTO contacts
            (name, email, phone, subject, budget, message, status, ip_address)
         VALUES
            (?, ?, ?, ?, ?, ?, 'unread', ?)",
        [
            htmlspecialchars(strip_tags(trim($name))),
            htmlspecialchars(strip_tags(trim($email))),
            htmlspecialchars(strip_tags(trim($phone))),
            htmlspecialchars(strip_tags(trim($subject))),
            htmlspecialchars(strip_tags(trim($budget))),
            htmlspecialchars(strip_tags(trim($message))),
            $ip,
        ]
    );

    // ── Success ──
    $_SESSION['last_contact_sent'] = time();

    ob_end_clean();
    echo json_encode([
        'success' => true,
        'message' => 'Message sent successfully! I will reply within 2 hours.',
        'id'      => $insertId
    ]);

} catch (Exception $e) {

    ob_end_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}

exit;