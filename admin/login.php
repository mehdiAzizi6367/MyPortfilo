<?php
/* ============================================================
   ADMIN LOGIN
   Myportfilo/admin/login.php
============================================================ */
// ── Start session first ──
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ── Load files ──
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

// ── Already logged in → go to dashboard ──
if (isset($_SESSION['admin_logged_in']) &&
    $_SESSION['admin_logged_in'] === true) {
    header('Location: index.php');
    exit;
}

$error   = '';
$success = '';

// ── Timeout message ──
if (isset($_GET['timeout'])) {
    $error = 'Session expired. Please login again.';
}

// ── Handle POST ──
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Rate limiting
    if (!isset($_SESSION['login_attempts'])) {
        $_SESSION['login_attempts'] = 0;
        $_SESSION['login_time']     = time();
    }

    // Reset after 15 min
    if (time() - $_SESSION['login_time'] > 900) {
        $_SESSION['login_attempts'] = 0;
        $_SESSION['login_time']     = time();
    }

    if ($_SESSION['login_attempts'] >= 5) {
        $remaining = 900 - (time() - $_SESSION['login_time']);
        $error = "Too many attempts. Try again in "
               . ceil($remaining / 60) . " minute(s).";
    } else {
        $username = sanitize($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            $error = 'Please enter username and password.';
        } else {
            $admin = db()->fetchOne(
                "SELECT * FROM admin_users
                 WHERE username = :u OR email = :e
                 LIMIT 1",
                [':u' => $username, ':e' => $username]
            );

            if ($admin && password_verify($password, $admin['password'])) {

                // ✅ Login success
                $_SESSION['admin_logged_in']     = true;
                $_SESSION['admin_last_activity']  = time();
                $_SESSION['admin_user']           = [
                    'id'        => $admin['id'],
                    'username'  => $admin['username'],
                    'full_name' => $admin['full_name'],
                    'email'     => $admin['email'],
                    'role'      => $admin['role'],
                ];
                $_SESSION['login_attempts'] = 0;

                // Update last login time
                db()->execute(
                    "UPDATE admin_users SET last_login = NOW() WHERE id = :id",
                    [':id' => $admin['id']]
                );

                // ✅ Redirect using relative path
                header('Location: index.php');
                exit;

            } else {
                $_SESSION['login_attempts']++;
                $left  = 5 - $_SESSION['login_attempts'];
                $error = "Invalid username or password."
                       . ($left > 0 ? " ($left attempts left)" : "");
            }
        }
    }
}

$attempts = $_SESSION['login_attempts'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Azizi Portfolio</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: #0f172a;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            padding: 1.5rem;
        }

        /* ── Background blobs ── */
        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(100px);
            pointer-events: none;
            animation: blobFloat 8s ease-in-out infinite;
        }

        .blob-1 {
            width: 500px; height: 500px;
            background: rgba(99,102,241,0.15);
            top: -150px; right: -100px;
        }

        .blob-2 {
            width: 350px; height: 350px;
            background: rgba(139,92,246,0.12);
            bottom: -100px; left: -80px;
            animation-delay: 3s;
        }

        @keyframes blobFloat {
            0%,100% { transform: translate(0,0) scale(1); }
            33%  { transform: translate(30px,-20px) scale(1.05); }
            66%  { transform: translate(-20px,15px) scale(0.95); }
        }

        /* Grid pattern */
        body::before {
            content: '';
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(99,102,241,0.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(99,102,241,0.06) 1px, transparent 1px);
            background-size: 50px 50px;
            pointer-events: none;
        }

        /* ── Card ── */
        .login-card {
            width: 100%;
            max-width: 420px;
            position: relative;
            z-index: 1;
        }

        .card-inner {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 25px 80px rgba(0,0,0,0.5);
        }

        .card-top {
            height: 4px;
            background: linear-gradient(90deg, #6366f1, #8b5cf6, #a855f7);
        }

        .card-body { padding: 2.5rem; }

        /* ── Header ── */
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo-circle {
            width: 72px; height: 72px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin: 0 auto 1rem;
            box-shadow: 0 8px 24px rgba(99,102,241,0.4);
            animation: logoPulse 3s ease-in-out infinite;
        }

        @keyframes logoPulse {
            0%,100% { box-shadow: 0 8px 24px rgba(99,102,241,0.4); }
            50%      { box-shadow: 0 8px 40px rgba(99,102,241,0.7); }
        }

        .login-header h1 {
            font-size: 1.5rem;
            font-weight: 800;
            color: #e2e8f0;
            margin-bottom: 0.3rem;
        }

        .gradient-text {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .login-header p {
            font-size: 0.83rem;
            color: #64748b;
        }

        /* ── Alert ── */
        .alert {
            padding: 0.9rem 1.1rem;
            border-radius: 14px;
            font-size: 0.83rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: flex-start;
            gap: 0.65rem;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from { opacity:0; transform:translateY(-10px); }
            to   { opacity:1; transform:translateY(0); }
        }

        .alert-error {
            background: rgba(239,68,68,0.12);
            border: 1px solid rgba(239,68,68,0.25);
            color: #fca5a5;
        }

        /* ── Form ── */
        .form-group { margin-bottom: 1.25rem; }

        .form-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            color: #6366f1;
            margin-bottom: 0.5rem;
        }

        .input-wrapper { position: relative; }

        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #475569;
            font-size: 0.85rem;
            transition: color 0.3s;
            pointer-events: none;
        }

        .form-input {
            width: 100%;
            padding: 0.875rem 1rem 0.875rem 2.75rem;
            background: #0f172a;
            border: 1.5px solid #334155;
            border-radius: 14px;
            color: #e2e8f0;
            font-size: 0.9rem;
            font-family: 'Poppins', sans-serif;
            outline: none;
            transition: all 0.3s ease;
        }

        .form-input::placeholder { color: #475569; }

        .form-input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99,102,241,0.15);
        }

        .input-wrapper:focus-within .input-icon { color: #6366f1; }

        /* Password toggle */
        .pass-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #475569;
            cursor: pointer;
            font-size: 0.85rem;
            padding: 0.25rem;
            transition: color 0.3s;
        }

        .pass-toggle:hover { color: #6366f1; }

        /* Remember row */
        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            font-size: 0.82rem;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            color: #94a3b8;
        }

        .checkbox-label input {
            accent-color: #6366f1;
            width: 15px; height: 15px;
            cursor: pointer;
        }

        /* Attempt dots */
        .attempts-bar {
            display: flex;
            gap: 0.35rem;
            justify-content: center;
            margin-bottom: 1.25rem;
        }

        .dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: #334155;
            transition: background 0.3s;
        }

        .dot.used { background: #ef4444; }

        /* Submit */
        .submit-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 0.95rem;
            font-weight: 700;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            position: relative;
            overflow: hidden;
        }

        .submit-btn::before {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(135deg, #8b5cf6, #a855f7);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .submit-btn:hover::before { opacity: 1; }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(99,102,241,0.5);
        }

        .submit-btn span,
        .submit-btn i { position: relative; z-index: 1; }

        /* Footer */
        .card-footer {
            text-align: center;
            padding: 1.25rem;
            border-top: 1px solid #334155;
        }

        .card-footer p {
            font-size: 0.78rem;
            color: #475569;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
        }

        /* Back link */
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.82rem;
            color: #64748b;
            text-decoration: none;
            margin-bottom: 1.25rem;
            transition: color 0.2s;
        }

        .back-link:hover { color: #6366f1; }
    </style>
</head>
<body>

    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>

    <div class="login-card">

        <!-- Back to site -->
        <a href="../index.php" class="back-link">
            <i class="fas fa-arrow-left"></i>
            Back to Portfolio
        </a>

        <div class="card-inner" 
             data-aos="fade-up"
             data-aos-duration="800"
             data-aos-easing="ease-in-out">
            <div class="card-top"></div>

            <div class="card-body">

                <!-- Header -->
                <div class="login-header">
                    <div class="logo-circle">🔐</div>
                    <h1>Admin <span class="gradient-text">Panel</span></h1>
                    <p>Sign in to manage your portfolio</p>
                </div>

                <!-- Error alert -->
                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"
                           style="flex-shrink:0; margin-top:0.1rem;"></i>
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <!-- Form -->
                <form method="POST" action="" id="loginForm" novalidate>

                    <!-- Username -->
                    <div class="form-group">
                        <label class="form-label" for="username">
                            <i class="fas fa-user" style="margin-right:0.3rem;"></i>
                            Username or Email
                        </label>
                        <div class="input-wrapper">
                            <i class="fas fa-user input-icon"></i>
                            <input type="text"
                                   id="username"
                                   name="username"
                                   class="form-input"
                                   placeholder="azizi_admin"
                                   value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                                   autocomplete="username"
                                   required>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label class="form-label" for="password">
                            <i class="fas fa-lock" style="margin-right:0.3rem;"></i>
                            Password
                        </label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password"
                                   id="password"
                                   name="password"
                                   class="form-input"
                                   placeholder="Your password"
                                   autocomplete="current-password"
                                   required>
                            <button type="button"
                                    class="pass-toggle"
                                    onclick="togglePass()"
                                    aria-label="Show/hide password">
                                <i class="fas fa-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Remember me -->
                    <div class="remember-row">
                        <label class="checkbox-label">
                            <input type="checkbox" name="remember" value="1">
                            Remember me
                        </label>
                        <span style="color:#64748b;">
                            <?= $attempts ?>/5 attempts
                        </span>
                    </div>

                    <!-- Attempt dots -->
                    <div class="attempts-bar">
                        <?php for ($i = 0; $i < 5; $i++): ?>
                            <div class="dot <?= $i < $attempts ? 'used' : '' ?>"></div>
                        <?php endfor; ?>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="submit-btn" id="submitBtn">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Sign In to Dashboard</span>
                    </button>
                </form>
            </div>

            <!-- Footer -->
            <div class="card-footer">
                <p>
                    <i class="fas fa-shield-alt" style="color:#6366f1;"></i>
                    Secured admin · Azizi Portfolio
                </p>
            </div>
        </div>
    </div>

    <script>
        // ── Toggle password ──
        function togglePass() {
            const input = document.getElementById('password');
            const icon  = document.getElementById('eyeIcon');
            if (input.type === 'password') {
                input.type   = 'text';
                icon.className = 'fas fa-eye-slash';
            } else {
                input.type   = 'password';
                icon.className = 'fas fa-eye';
            }
        }

        // ── Loading state on submit ──
        document.getElementById('loginForm')
            .addEventListener('submit', function() {
                const btn = document.getElementById('submitBtn');
                btn.innerHTML = `
                    <i class="fas fa-spinner fa-spin"></i>
                    <span>Signing in...</span>
                `;
                btn.style.opacity       = '0.85';
                btn.style.pointerEvents = 'none';
            });

        // ── Auto focus ──
        document.getElementById('username').focus();
    </script>
</body>
</html>