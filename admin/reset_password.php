<?php
/* ============================================================
   PASSWORD RESET UTILITY
   http://localhost/portfolio/admin/reset_password.php
   ⚠️ DELETE THIS FILE AFTER USING!
============================================================ */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

$message = '';
$type    = '';

// ── Handle form submit ──
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';

    // ── CREATE / RESET PASSWORD ──
    if ($action === 'reset') {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $confirm  = trim($_POST['confirm']  ?? '');

        if (empty($username) || empty($password)) {
            $message = 'Username and password are required.';
            $type    = 'error';

        } elseif ($password !== $confirm) {
            $message = 'Passwords do not match.';
            $type    = 'error';

        } elseif (strlen($password) < 6) {
            $message = 'Password must be at least 6 characters.';
            $type    = 'error';

        } else {
            $hashed = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

            // Check if user exists
            $exists = db()->fetchOne(
                "SELECT id FROM admin_users WHERE username = ?",
                [$username]
            );

            if ($exists) {
                // Update existing
                db()->execute(
                    "UPDATE admin_users SET password = ? WHERE username = ?",
                    [$hashed, $username]
                );
                $message = "✅ Password updated for <strong>$username</strong>!";
                $type    = 'success';
            } else {
                // Create new admin
                db()->insert(
                    "INSERT INTO admin_users (username, email, password, full_name, role)
                     VALUES (?, ?, ?, ?, 'admin')",
                    [
                        $username,
                        $_POST['email'] ?? $username . '@portfolio.com',
                        $hashed,
                        $_POST['full_name'] ?? $username,
                    ]
                );
                $message = "✅ New admin <strong>$username</strong> created!";
                $type    = 'success';
            }
        }
    }
}

// ── Fetch all admin users ──
$admins = db()->fetchAll(
    "SELECT id, username, email, full_name, role, last_login, created_at
     FROM admin_users ORDER BY id ASC"
);

// ── Check current password hash ──
$hashCheck = '';
if (!empty($_POST['check_pass']) && !empty($_POST['check_user'])) {
    $user = db()->fetchOne(
        "SELECT username, password FROM admin_users WHERE username = ?",
        [$_POST['check_user']]
    );
    if ($user) {
        $valid = password_verify($_POST['check_pass'], $user['password']);
        $hashCheck = $valid ? 'valid' : 'invalid';
    } else {
        $hashCheck = 'notfound';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🔐 Admin Password Setup</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: #0f172a;
            color: #e2e8f0;
            min-height: 100vh;
            padding: 2rem;
        }

        .container { max-width: 800px; margin: 0 auto; }

        /* ── Header ── */
        .page-header {
            text-align: center;
            margin-bottom: 2rem;
            padding: 2rem;
            background: #1e293b;
            border-radius: 24px;
            border: 1px solid #334155;
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, #6366f1, #8b5cf6, #a855f7);
        }

        .page-header h1 {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
        }

        .gradient-text {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .page-header p { color: #94a3b8; font-size: 0.88rem; }

        .warning-box {
            background: rgba(245,158,11,0.1);
            border: 1px solid rgba(245,158,11,0.3);
            border-radius: 14px;
            padding: 1rem 1.25rem;
            margin-top: 1rem;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
        }

        .warning-box i { color: #f59e0b; margin-top: 0.1rem; flex-shrink: 0; }

        .warning-box p {
            font-size: 0.82rem;
            color: #fcd34d;
            line-height: 1.6;
        }

        /* ── Cards ── */
        .card {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 20px;
            padding: 1.75rem;
            margin-bottom: 1.5rem;
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, #6366f1, #8b5cf6);
        }

        .card h3 {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* ── Form ── */
        .form-group { margin-bottom: 1rem; }

        .form-label {
            display: block;
            font-size: 0.78rem;
            font-weight: 600;
            color: #6366f1;
            margin-bottom: 0.4rem;
        }

        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

        .form-input {
            width: 100%;
            padding: 0.8rem 1rem;
            background: #0f172a;
            border: 1.5px solid #334155;
            border-radius: 12px;
            color: #e2e8f0;
            font-size: 0.88rem;
            font-family: 'Poppins', sans-serif;
            outline: none;
            transition: all 0.3s ease;
        }

        .form-input::placeholder { color: #475569; }

        .form-input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99,102,241,0.15);
        }

        /* ── Buttons ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.8rem 1.75rem;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.88rem;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            width: 100%;
            justify-content: center;
            margin-top: 0.5rem;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(99,102,241,0.5);
        }

        .btn-check {
            background: rgba(99,102,241,0.12);
            color: #a5b4fc;
            border: 1px solid rgba(99,102,241,0.2);
        }

        .btn-check:hover {
            background: #6366f1;
            color: white;
        }

        /* ── Alerts ── */
        .alert {
            padding: 1rem 1.25rem;
            border-radius: 14px;
            font-size: 0.85rem;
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

        .alert-success {
            background: rgba(34,197,94,0.12);
            border: 1px solid rgba(34,197,94,0.3);
            color: #86efac;
        }

        .alert-error {
            background: rgba(239,68,68,0.12);
            border: 1px solid rgba(239,68,68,0.3);
            color: #fca5a5;
        }

        /* ── Admin users table ── */
        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }

        .admin-table th {
            text-align: left;
            font-size: 0.7rem;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: 0.65rem 0.85rem;
            border-bottom: 1px solid #334155;
        }

        .admin-table td {
            padding: 0.85rem;
            font-size: 0.83rem;
            border-bottom: 1px solid rgba(51,65,85,0.4);
            vertical-align: middle;
        }

        .admin-table tr:last-child td { border: none; }

        .role-badge {
            font-size: 0.65rem;
            font-weight: 700;
            padding: 0.18rem 0.55rem;
            border-radius: 50px;
            text-transform: uppercase;
            background: rgba(99,102,241,0.15);
            color: #a5b4fc;
            border: 1px solid rgba(99,102,241,0.2);
        }

        /* ── Hash check result ── */
        .hash-result {
            margin-top: 0.75rem;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            font-size: 0.83rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .hash-valid {
            background: rgba(34,197,94,0.12);
            border: 1px solid rgba(34,197,94,0.25);
            color: #86efac;
        }

        .hash-invalid {
            background: rgba(239,68,68,0.12);
            border: 1px solid rgba(239,68,68,0.25);
            color: #fca5a5;
        }

        .hash-notfound {
            background: rgba(245,158,11,0.12);
            border: 1px solid rgba(245,158,11,0.25);
            color: #fcd34d;
        }

        /* ── Password strength ── */
        .strength-bar {
            height: 4px;
            border-radius: 50px;
            background: #334155;
            margin-top: 0.4rem;
            overflow: hidden;
        }

        .strength-fill {
            height: 100%;
            border-radius: 50px;
            width: 0%;
            transition: all 0.3s ease;
        }

        .strength-label {
            font-size: 0.72rem;
            margin-top: 0.25rem;
            font-weight: 500;
        }

        code {
            background: #0f172a;
            padding: 0.15rem 0.5rem;
            border-radius: 6px;
            font-family: monospace;
            font-size: 0.82rem;
            color: #a5b4fc;
        }

        /* ── Info steps ── */
        .info-steps {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .info-step {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            padding: 0.75rem;
            background: #0f172a;
            border-radius: 12px;
            border: 1px solid #334155;
        }

        .step-num {
            width: 28px; height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.72rem; font-weight: 700; color: white;
            flex-shrink: 0;
        }

        .info-step p {
            font-size: 0.83rem;
            line-height: 1.6;
            color: #94a3b8;
        }

        .info-step strong { color: #e2e8f0; }
    </style>
</head>
<body>
<div class="container">

    <!-- Header -->
    <div class="page-header">
        <h1>🔐 Admin <span class="gradient-text">Password Setup</span></h1>
        <p>Create or reset your admin password securely</p>

        <div class="warning-box">
            <i class="fas fa-exclamation-triangle"></i>
            <p>
                <strong>⚠️ Security Warning:</strong>
                Delete <code>admin/reset_password.php</code> immediately after setting your password!
                This file should NOT exist on a live server.
            </p>
        </div>
    </div>

    <!-- Alert messages -->
    <?php if ($message): ?>
        <div class="alert alert-<?= $type ?>">
            <i class="fas fa-<?= $type==='success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
            <div><?= $message ?></div>
        </div>
    <?php endif; ?>

    <!-- ===== Current Admin Users ===== -->
    <div class="card">
        <h3>
            <i class="fas fa-users" style="color:#6366f1;"></i>
            Current Admin Users
        </h3>

        <?php if (empty($admins)): ?>
            <p style="color:#64748b;font-size:0.85rem;">No admin users found. Create one below.</p>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Full Name</th>
                        <th>Role</th>
                        <th>Last Login</th>
                        <th>Password Hash</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($admins as $admin): ?>
                        <tr>
                            <td style="color:#64748b;">#<?= $admin['id'] ?></td>
                            <td style="font-weight:600; color:#a5b4fc;">
                                <?= htmlspecialchars($admin['username']) ?>
                            </td>
                            <td style="color:#94a3b8; font-size:0.8rem;">
                                <?= htmlspecialchars($admin['email']) ?>
                            </td>
                            <td><?= htmlspecialchars($admin['full_name'] ?? '—') ?></td>
                            <td><span class="role-badge"><?= $admin['role'] ?></span></td>
                            <td style="color:#64748b;font-size:0.78rem;">
                                <?= $admin['last_login']
                                    ? date('M d, Y H:i', strtotime($admin['last_login']))
                                    : 'Never' ?>
                            </td>
                            <td>
                                <?php
                                $hash = db()->fetchOne(
                                    "SELECT password FROM admin_users WHERE id=?",
                                    [$admin['id']]
                                );
                                $pw = $hash['password'] ?? '';
                                $isRealHash = str_starts_with($pw, '$2y$');
                                ?>
                                <?php if ($isRealHash): ?>
                                    <span style="color:#22c55e;font-size:0.75rem;font-weight:600;">
                                        <i class="fas fa-check-circle"></i> Real Hash ✅
                                    </span>
                                <?php else: ?>
                                    <span style="color:#ef4444;font-size:0.75rem;font-weight:600;">
                                        <i class="fas fa-exclamation-circle"></i> Placeholder ❌
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <!-- ===== Set / Reset Password ===== -->
    <div class="card">
        <h3>
            <i class="fas fa-key" style="color:#f59e0b;"></i>
            Set / Reset Password
        </h3>

        <form method="POST">
            <input type="hidden" name="action" value="reset">

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-user" style="margin-right:0.3rem;"></i>
                        Username *
                    </label>
                    <input type="text"
                           name="username"
                           class="form-input"
                           placeholder="azizi_admin"
                           value="azizi_admin">
                </div>
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-envelope" style="margin-right:0.3rem;"></i>
                        Email (for new users)
                    </label>
                    <input type="email"
                           name="email"
                           class="form-input"
                           placeholder="samiaziziazizi6367@gmail.com"
                           value="samiaziziazizi6367@gmail.com">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-id-badge" style="margin-right:0.3rem;"></i>
                    Full Name (for new users)
                </label>
                <input type="text"
                       name="full_name"
                       class="form-input"
                       placeholder="Azizi Samim"
                       value="Azizi Samim">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-lock" style="margin-right:0.3rem;"></i>
                        New Password *
                    </label>
                    <input type="password"
                           name="password"
                           id="newPassword"
                           class="form-input"
                           placeholder="Min 6 characters"
                           oninput="checkStrength(this.value)">
                    <!-- Strength bar -->
                    <div class="strength-bar">
                        <div class="strength-fill" id="strengthFill"></div>
                    </div>
                    <div class="strength-label" id="strengthLabel" style="color:#64748b;">
                        Enter a password
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-lock" style="margin-right:0.3rem;"></i>
                        Confirm Password *
                    </label>
                    <input type="password"
                           name="confirm"
                           id="confirmPassword"
                           class="form-input"
                           placeholder="Repeat password"
                           oninput="checkMatch()">
                    <div id="matchResult" style="font-size:0.72rem;margin-top:0.3rem;"></div>
                </div>
            </div>

            <!-- Suggested strong password -->
            <div style="
                background:#0f172a; border:1px solid #334155;
                border-radius:12px; padding:0.85rem 1rem;
                margin-bottom:1rem; display:flex;
                align-items:center; justify-content:space-between; gap:0.5rem;
            ">
                <div>
                    <p style="font-size:0.72rem;color:#64748b;font-weight:600;margin-bottom:0.2rem;">
                        💡 Suggested strong password:
                    </p>
                    <code id="suggestedPass" style="font-size:0.85rem;">
                        <?= generateStrongPassword() ?>
                    </code>
                </div>
                <button type="button"
                        onclick="useSuggested()"
                        style="
                            padding:0.45rem 0.85rem;
                            background:rgba(99,102,241,0.12);
                            color:#a5b4fc; border:1px solid rgba(99,102,241,0.2);
                            border-radius:8px; font-size:0.75rem; font-weight:600;
                            cursor:pointer; font-family:'Poppins',sans-serif;
                            white-space:nowrap; transition:all 0.2s ease;
                        "
                        onmouseover="this.style.background='#6366f1';this.style.color='white'"
                        onmouseout="this.style.background='rgba(99,102,241,0.12)';this.style.color='#a5b4fc'">
                    <i class="fas fa-magic"></i> Use This
                </button>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i>
                Save Password
            </button>
        </form>
    </div>

    <!-- ===== Test / Verify Password ===== -->
    <div class="card">
        <h3>
            <i class="fas fa-shield-check" style="color:#22c55e;"></i>
            Test Your Password
        </h3>

        <p style="font-size:0.83rem;color:#94a3b8;margin-bottom:1.25rem;">
            Verify your password works correctly before logging in.
        </p>

        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Username</label>
                    <input type="text"
                           name="check_user"
                           class="form-input"
                           placeholder="azizi_admin"
                           value="azizi_admin">
                </div>
                <div class="form-group">
                    <label class="form-label">Password to Test</label>
                    <input type="text"
                           name="check_pass"
                           class="form-input"
                           placeholder="Enter your password">
                </div>
            </div>
            <button type="submit" class="btn btn-check">
                <i class="fas fa-check"></i>
                Test Password
            </button>

            <?php if ($hashCheck): ?>
                <div class="hash-result hash-<?= $hashCheck ?>">
                    <?php if ($hashCheck === 'valid'): ?>
                        <i class="fas fa-check-circle"></i>
                        ✅ Password is CORRECT! You can login now.
                    <?php elseif ($hashCheck === 'invalid'): ?>
                        <i class="fas fa-times-circle"></i>
                        ❌ Password is WRONG! Please reset it above.
                    <?php else: ?>
                        <i class="fas fa-exclamation-circle"></i>
                        ⚠️ Username not found in database.
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </form>
    </div>

    <!-- ===== How to Login ===== -->
    <div class="card">
        <h3>
            <i class="fas fa-sign-in-alt" style="color:#a855f7;"></i>
            How To Login — Step by Step
        </h3>

        <div class="info-steps">
            <div class="info-step">
                <div class="step-num">1</div>
                <p>
                    <strong>Set your password</strong> using the form above.
                    Use the suggested strong password or create your own (min 6 chars).
                </p>
            </div>
            <div class="info-step">
                <div class="step-num">2</div>
                <p>
                    <strong>Test your password</strong> using the "Test Your Password" section.
                    You should see ✅ Password is CORRECT!
                </p>
            </div>
            <div class="info-step">
                <div class="step-num">3</div>
                <p>
                    <strong>Delete this file</strong> for security:
                    Remove <code>admin/reset_password.php</code> from your project!
                </p>
            </div>
            <div class="info-step">
                <div class="step-num">4</div>
                <p>
                    <strong>Go to login page:</strong>
                    <a href="login.php"
                       style="color:#6366f1;font-weight:600;">
                        http://localhost/Myportfolio/admin/login.php
                    </a>
                    <br>
                    Username: <code>azizi_admin</code> &nbsp;|&nbsp;
                    Password: <em>your chosen password</em>
                </p>
            </div>
        </div>

        <div style="margin-top:1.25rem; text-align:center;">
            <a href="login.php" style="
                display:inline-flex; align-items:center; gap:0.5rem;
                padding:0.85rem 2rem;
                background:linear-gradient(135deg,#6366f1,#8b5cf6);
                color:white; border-radius:50px;
                font-weight:700; font-size:0.9rem;
                text-decoration:none;
                transition:all 0.3s ease;
            "
            onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 10px 28px rgba(99,102,241,0.5)'"
            onmouseout="this.style.transform='';this.style.boxShadow=''">
                <i class="fas fa-sign-in-alt"></i>
                Go to Admin Login
            </a>
        </div>
    </div>

</div>

<script>
    // ── Password Strength Checker ──
    function checkStrength(pass) {
        const fill  = document.getElementById('strengthFill');
        const label = document.getElementById('strengthLabel');

        let score = 0;
        if (pass.length >= 6)  score++;
        if (pass.length >= 10) score++;
        if (/[A-Z]/.test(pass)) score++;
        if (/[0-9]/.test(pass)) score++;
        if (/[^A-Za-z0-9]/.test(pass)) score++;

        const levels = [
            { pct:'0%',   color:'#334155',  text:'',           tcolor:'#64748b'  },
            { pct:'20%',  color:'#ef4444',  text:'Very Weak',  tcolor:'#fca5a5'  },
            { pct:'40%',  color:'#f97316',  text:'Weak',       tcolor:'#fdba74'  },
            { pct:'60%',  color:'#f59e0b',  text:'Fair',       tcolor:'#fcd34d'  },
            { pct:'80%',  color:'#22c55e',  text:'Strong',     tcolor:'#86efac'  },
            { pct:'100%', color:'#6366f1',  text:'Very Strong 🔒', tcolor:'#a5b4fc' },
        ];

        const level = levels[Math.min(score, 5)];
        fill.style.width      = level.pct;
        fill.style.background = level.color;
        label.textContent     = level.text;
        label.style.color     = level.tcolor;

        checkMatch();
    }

    // ── Password Match Checker ──
    function checkMatch() {
        const pass    = document.getElementById('newPassword').value;
        const confirm = document.getElementById('confirmPassword').value;
        const result  = document.getElementById('matchResult');

        if (!confirm) { result.textContent = ''; return; }

        if (pass === confirm) {
            result.textContent = '✅ Passwords match';
            result.style.color = '#22c55e';
        } else {
            result.textContent = '❌ Passwords do not match';
            result.style.color = '#ef4444';
        }
    }

    // ── Use Suggested Password ──
    function useSuggested() {
        const suggested = document.getElementById('suggestedPass').textContent.trim();
        const pass      = document.getElementById('newPassword');
        const conf      = document.getElementById('confirmPassword');

        pass.value = suggested;
        conf.value = suggested;
        pass.type  = 'text';
        conf.type  = 'text';

        checkStrength(suggested);
        checkMatch();

        // Copy to clipboard
        navigator.clipboard?.writeText(suggested).then(() => {
            const btn = event.target.closest('button');
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => {
                btn.innerHTML = '<i class="fas fa-magic"></i> Use This';
            }, 2000);
        });
    }
</script>
</body>
</html>

<?php
// ── Generate strong random password ──
function generateStrongPassword(int $length = 14): string {
    $chars = 'abcdefghijklmnopqrstuvwxyz'
           . 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'
           . '0123456789'
           . '@#$!%*?&';
    $pass  = '';
    for ($i = 0; $i < $length; $i++) {
        $pass .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return $pass;
}
?>