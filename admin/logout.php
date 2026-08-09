<?php
/* ============================================================
   ADMIN LOGOUT
   Myportfilo/admin/logout.php
============================================================ */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Clear session
$_SESSION = [];

// Destroy cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

session_destroy();

// ✅ Relative redirect
header('Location: login.php');
exit;
?>