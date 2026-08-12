<?php
/* ============================================================
   ADMIN SITE SETTINGS
   Myportfilo/admin/settings.php
============================================================ */
require_once __DIR__ . '/includes/auth.php';

$success = '';
$error   = '';

// ── Handle Save ──
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';

    // ── Update existing settings ──
    if ($action === 'update_settings') {
        try {
            $settings = $_POST['settings'] ?? [];

            foreach ($settings as $key => $value) {
                $key   = trim($key);
                $value = trim($value);

                // Check if setting exists
                $exists = db()->fetchOne(
                    "SELECT id FROM site_settings WHERE setting_key = ?",
                    [$key]
                );

                if ($exists) {
                    db()->execute(
                        "UPDATE site_settings SET setting_val = ? WHERE setting_key = ?",
                        [$value, $key]
                    );
                } else {
                    db()->insert(
                        "INSERT INTO site_settings (setting_key, setting_val) VALUES (?, ?)",
                        [$key, $value]
                    );
                }
            }

            $success = 'Settings saved successfully!';
        } catch (Exception $e) {
            $error = 'Error saving settings: ' . $e->getMessage();
        }
    }

    // ── Add new setting ──
    if ($action === 'add_setting') {
        $newKey = trim($_POST['new_key'] ?? '');
        $newVal = trim($_POST['new_val'] ?? '');

        if (empty($newKey)) {
            $error = 'Setting key is required.';
        } else {
            // Clean key: lowercase, underscores
            $newKey = strtolower(preg_replace('/[^a-zA-Z0-9_]/', '_', $newKey));

            $exists = db()->fetchOne(
                "SELECT id FROM site_settings WHERE setting_key = ?",
                [$newKey]
            );

            if ($exists) {
                $error = "Setting \"$newKey\" already exists.";
            } else {
                try {
                    db()->insert(
                        "INSERT INTO site_settings (setting_key, setting_val) VALUES (?, ?)",
                        [$newKey, $newVal]
                    );
                    $success = "Setting \"$newKey\" added!";
                } catch (Exception $e) {
                    $error = 'Error: ' . $e->getMessage();
                }
            }
        }
    }

    // ── Delete setting ──
    if ($action === 'delete_setting') {
        $delKey = $_POST['delete_key'] ?? '';
        if ($delKey) {
            db()->execute(
                "DELETE FROM site_settings WHERE setting_key = ?",
                [$delKey]
            );
            $success = "Setting \"$delKey\" deleted.";
        }
    }
}

// ── Fetch all settings ──
$allSettings = db()->fetchAll(
    "SELECT * FROM site_settings ORDER BY setting_key ASC"
);

// ── Group settings by category ──
$groups = [
    'site' => [
        'label'    => 'Site Information',
        'icon'     => 'fas fa-globe',
        'color'    => '#6366f1',
        'keys'     => ['site_name', 'site_tagline', 'site_url', 'site_description'],
    ],
    'hero' => [
        'label'    => 'Hero Section',
        'icon'     => 'fas fa-home',
        'color'    => '#8b5cf6',
        'keys'     => ['hero_title', 'hero_subtitle', 'hero_description'],
    ],
    'about' => [
        'label'    => 'About Section',
        'icon'     => 'fas fa-user',
        'color'    => '#a855f7',
        'keys'     => ['about_text', 'about_years', 'about_projects', 'about_clients'],
    ],
    'contact' => [
        'label'    => 'Contact Information',
        'icon'     => 'fas fa-address-book',
        'color'    => '#22c55e',
        'keys'     => ['contact_email', 'contact_email_2', 'whatsapp', 'whatsapp_2', 'phone'],
    ],
    'social' => [
        'label'    => 'Social Media',
        'icon'     => 'fas fa-share-alt',
        'color'    => '#06b6d4',
        'keys'     => ['github_url', 'facebook_url', 'linkedin_url', 'twitter_url', 'instagram_url'],
    ],
    'files' => [
        'label'    => 'Files & Media',
        'icon'     => 'fas fa-file',
        'color'    => '#f59e0b',
        'keys'     => ['cv_file', 'profile_image', 'logo_image'],
    ],
    'system' => [
        'label'    => 'System Settings',
        'icon'     => 'fas fa-cog',
        'color'    => '#ef4444',
        'keys'     => ['maintenance', 'maintenance_message'],
    ],
];

// Build a key => value map
$settingsMap = [];
foreach ($allSettings as $s) {
    $settingsMap[$s['setting_key']] = $s['setting_val'];
}

// Find ungrouped settings
$allGroupedKeys = [];
foreach ($groups as $g) {
    $allGroupedKeys = array_merge($allGroupedKeys, $g['keys']);
}

$ungrouped = [];
foreach ($allSettings as $s) {
    if (!in_array($s['setting_key'], $allGroupedKeys)) {
        $ungrouped[] = $s;
    }
}

// ── Nice labels for keys ──
$labels = [
    'site_name'           => 'Site Name',
    'site_tagline'        => 'Tagline / Slogan',
    'site_url'            => 'Website URL',
    'site_description'    => 'Site Description (SEO)',
    'hero_title'          => 'Hero Title',
    'hero_subtitle'       => 'Hero Subtitle',
    'hero_description'    => 'Hero Description',
    'about_text'          => 'About Text',
    'about_years'         => 'Years of Experience',
    'about_projects'      => 'Total Projects',
    'about_clients'       => 'Happy Clients',
    'contact_email'       => 'Primary Email',
    'contact_email_2'     => 'Secondary Email',
    'whatsapp'            => 'WhatsApp Number',
    'whatsapp_2'          => 'WhatsApp (Alt)',
    'phone'               => 'Phone Number',
    'github_url'          => 'GitHub URL',
    'facebook_url'        => 'Facebook URL',
    'linkedin_url'        => 'LinkedIn URL',
    'twitter_url'         => 'Twitter / X URL',
    'instagram_url'       => 'Instagram URL',
    'cv_file'             => 'CV File Path',
    'profile_image'       => 'Profile Image Path',
    'logo_image'          => 'Logo Image Path',
    'maintenance'         => 'Maintenance Mode (0=off, 1=on)',
    'maintenance_message' => 'Maintenance Message',
];

// ── Get field type by key ──
function getFieldType(string $key): string {
    if (strpos($key, 'url') !== false)  return 'url';
    if (strpos($key, 'email') !== false) return 'email';
    if (strpos($key, 'text') !== false)  return 'textarea';
    if (strpos($key, 'description') !== false) return 'textarea';
    if (strpos($key, 'message') !== false) return 'textarea';
    if (strpos($key, 'about_text') !== false) return 'textarea';
    return 'text';
}

// ── Get icon for key ──
function getFieldIcon(string $key): string {
    if (strpos($key, 'email') !== false) return 'fas fa-envelope';
    if (strpos($key, 'url') !== false)   return 'fas fa-link';
    if (strpos($key, 'phone') !== false) return 'fas fa-phone';
    if (strpos($key, 'whatsapp') !== false) return 'fab fa-whatsapp';
    if (strpos($key, 'github') !== false)   return 'fab fa-github';
    if (strpos($key, 'facebook') !== false) return 'fab fa-facebook';
    if (strpos($key, 'linkedin') !== false) return 'fab fa-linkedin';
    if (strpos($key, 'twitter') !== false)  return 'fab fa-twitter';
    if (strpos($key, 'instagram') !== false)return 'fab fa-instagram';
    if (strpos($key, 'file') !== false)     return 'fas fa-file';
    if (strpos($key, 'image') !== false)    return 'fas fa-image';
    if (strpos($key, 'maintenance') !== false) return 'fas fa-tools';
    return 'fas fa-cog';
}

$totalSettings = count($allSettings);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings | Azizi Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: #0f172a;
            color: #e2e8f0;
            min-height: 100vh;
        }

        .admin-layout { display:flex; min-height:100vh; }

        .main-content {
            margin-left: 260px;
            flex: 1;
            padding: 2rem;
        }

        .gradient-text {
            background: linear-gradient(135deg,#6366f1,#8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* ── Topbar ── */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1.25rem;
            border-bottom: 1px solid #334155;
            flex-wrap: wrap;
            gap: 1rem;
        }

        /* ── Stats row ── */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .mini-stat {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 16px;
            padding: 1.25rem;
            text-align: center;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .mini-stat::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
        }

        .mini-stat:nth-child(1)::before { background: linear-gradient(90deg,#6366f1,#8b5cf6); }
        .mini-stat:nth-child(2)::before { background: linear-gradient(90deg,#22c55e,#10b981); }
        .mini-stat:nth-child(3)::before { background: linear-gradient(90deg,#f59e0b,#eab308); }

        .mini-stat:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,0.3); }

        .mini-stat-num {
            font-size: 2rem;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 0.25rem;
        }

        .mini-stat-label {
            font-size: 0.75rem;
            color: #64748b;
            font-weight: 500;
        }

        /* ── Toast ── */
        .toast {
            position: fixed;
            top: 1.5rem; right: 1.5rem;
            z-index: 9999;
            padding: 0.85rem 1.25rem;
            border-radius: 14px;
            font-size: 0.85rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            animation: toastIn 0.4s cubic-bezier(0.34,1.56,0.64,1);
            box-shadow: 0 8px 24px rgba(0,0,0,0.3);
        }

        @keyframes toastIn {
            from { opacity:0; transform:translateX(30px); }
            to   { opacity:1; transform:translateX(0); }
        }

        .toast-success {
            background: #1a2e1a;
            border: 1px solid rgba(34,197,94,0.3);
            color: #86efac;
        }

        .toast-error {
            background: #2e1a1a;
            border: 1px solid rgba(239,68,68,0.3);
            color: #fca5a5;
        }

        /* ── Settings Group ── */
        .settings-group {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 22px;
            overflow: hidden;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
        }

        .settings-group:hover {
            box-shadow: 0 8px 24px rgba(0,0,0,0.2);
        }

        .group-header {
            padding: 1.25rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.85rem;
            cursor: pointer;
            transition: background 0.25s ease;
            border-bottom: 1px solid transparent;
            user-select: none;
        }

        .group-header:hover {
            background: rgba(99,102,241,0.05);
        }

        .group-header.open {
            border-bottom-color: #334155;
        }

        .group-icon {
            width: 40px; height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
            transition: all 0.3s ease;
        }

        .group-header:hover .group-icon {
            transform: scale(1.1);
        }

        .group-title {
            font-size: 0.95rem;
            font-weight: 700;
            flex: 1;
        }

        .group-count {
            font-size: 0.7rem;
            font-weight: 600;
            padding: 0.15rem 0.6rem;
            border-radius: 50px;
            background: rgba(99,102,241,0.1);
            color: #a5b4fc;
            border: 1px solid rgba(99,102,241,0.15);
        }

        .group-arrow {
            font-size: 0.75rem;
            color: #64748b;
            transition: transform 0.3s ease;
        }

        .group-header.open .group-arrow {
            transform: rotate(180deg);
            color: #6366f1;
        }

        /* ── Group body ── */
        .group-body {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.5s cubic-bezier(0.4,0,0.2,1);
        }

        .group-body.open {
            max-height: 2000px;
        }

        .group-content {
            padding: 1.5rem;
        }

        /* ── Setting Row ── */
        .setting-row {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.25rem;
            padding-bottom: 1.25rem;
            border-bottom: 1px solid rgba(51,65,85,0.5);
            align-items: flex-start;
        }

        .setting-row:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .setting-icon-wrap {
            width: 36px; height: 36px;
            border-radius: 10px;
            background: rgba(99,102,241,0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            color: #6366f1;
            flex-shrink: 0;
            margin-top: 0.25rem;
        }

        .setting-info {
            flex: 1;
            min-width: 0;
        }

        .setting-label {
            font-size: 0.82rem;
            font-weight: 600;
            color: #e2e8f0;
            margin-bottom: 0.2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .setting-key {
            font-size: 0.68rem;
            font-weight: 500;
            color: #475569;
            font-family: monospace;
            background: #0f172a;
            padding: 0.1rem 0.45rem;
            border-radius: 4px;
        }

        .setting-input {
            width: 100%;
            padding: 0.7rem 0.9rem;
            background: #0f172a;
            border: 1.5px solid #334155;
            border-radius: 10px;
            color: #e2e8f0;
            font-size: 0.85rem;
            font-family: 'Poppins', sans-serif;
            outline: none;
            transition: all 0.3s ease;
            margin-top: 0.35rem;
        }

        .setting-input::placeholder { color: #475569; }

        .setting-input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99,102,241,0.12);
        }

        .setting-textarea {
            resize: vertical;
            min-height: 80px;
            line-height: 1.6;
        }

        /* Delete button per setting */
        .setting-delete {
            width: 32px; height: 32px;
            border-radius: 8px;
            background: rgba(239,68,68,0.08);
            border: 1px solid rgba(239,68,68,0.15);
            color: #ef4444;
            cursor: pointer;
            font-size: 0.72rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            flex-shrink: 0;
            margin-top: 0.6rem;
        }

        .setting-delete:hover {
            background: #ef4444;
            color: white;
        }

        /* ── Save button ── */
        .save-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg,#6366f1,#8b5cf6);
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 0.95rem;
            font-weight: 700;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            margin-top: 0.5rem;
        }

        .save-btn::before {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(135deg,#8b5cf6,#a855f7);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .save-btn:hover::before { opacity: 1; }

        .save-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(99,102,241,0.5);
        }

        .save-btn span, .save-btn i { position: relative; z-index: 1; }

        /* ── Add Setting card ── */
        .add-card {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 22px;
            padding: 1.75rem;
            position: relative;
            overflow: hidden;
        }

        .add-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg,#22c55e,#10b981);
        }

        .add-card-title {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .add-form-row {
            display: grid;
            grid-template-columns: 1fr 1.5fr auto;
            gap: 0.75rem;
            align-items: flex-end;
        }

        .add-input {
            width: 100%;
            padding: 0.75rem 0.9rem;
            background: #0f172a;
            border: 1.5px solid #334155;
            border-radius: 10px;
            color: #e2e8f0;
            font-size: 0.85rem;
            font-family: 'Poppins', sans-serif;
            outline: none;
            transition: all 0.3s ease;
        }

        .add-input::placeholder { color: #475569; }
        .add-input:focus { border-color: #6366f1; }

        .add-label {
            font-size: 0.72rem;
            font-weight: 600;
            color: #22c55e;
            margin-bottom: 0.35rem;
            display: block;
        }

        .add-btn {
            padding: 0.75rem 1.5rem;
            background: linear-gradient(135deg,#22c55e,#10b981);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 700;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            white-space: nowrap;
            height: fit-content;
        }

        .add-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(34,197,94,0.4);
        }

        /* ── Floating save bar ── */
        .floating-save {
            position: fixed;
            bottom: 0; left: 260px; right: 0;
            padding: 1rem 2rem;
            background: rgba(15,23,42,0.95);
            border-top: 1px solid #334155;
            backdrop-filter: blur(12px);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            z-index: 100;
            transform: translateY(100%);
            transition: transform 0.3s cubic-bezier(0.4,0,0.2,1);
        }

        .floating-save.show {
            transform: translateY(0);
        }

        .float-save-btn {
            padding: 0.7rem 2rem;
            background: linear-gradient(135deg,#6366f1,#8b5cf6);
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 0.88rem;
            font-weight: 700;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .float-save-btn:hover {
            box-shadow: 0 8px 20px rgba(99,102,241,0.5);
        }

        /* ── Unsaved dot ── */
        .unsaved-dot {
            display: none;
            width: 8px; height: 8px;
            border-radius: 50%;
            background: #f59e0b;
            animation: pulseDot 2s ease infinite;
        }

        .unsaved-dot.show { display: block; }

        @keyframes pulseDot {
            0%,100% { box-shadow: 0 0 0 0 rgba(245,158,11,0.5); }
            50%      { box-shadow: 0 0 0 4px rgba(245,158,11,0); }
        }

        /* ── Scrollbar ── */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg,#6366f1,#8b5cf6);
            border-radius: 50px;
        }
    </style>
</head>
<body>

<div class="admin-layout">

    <?php include __DIR__ . '/includes/sidebar.php'; ?>

    <main class="main-content" style="padding-bottom: 6rem;">

        <!-- Toast -->
        <?php if ($success): ?>
            <div class="toast toast-success" id="toast">
                <i class="fas fa-check-circle"></i>
                <?= htmlspecialchars($success) ?>
            </div>
        <?php elseif ($error): ?>
            <div class="toast toast-error" id="toast">
                <i class="fas fa-exclamation-circle"></i>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <!-- Topbar -->
        <div class="topbar">
            <div>
                <p style="font-size:0.78rem; color:#64748b; margin-bottom:0.2rem;">
                    Manage Your Website
                </p>
                <h1 style="font-size:1.5rem; font-weight:800;">
                    <span class="gradient-text">Site Settings</span>
                    <span style="font-size:0.9rem; color:#64748b; font-weight:400; margin-left:0.5rem;">
                        (<?= $totalSettings ?> settings)
                    </span>
                </h1>
            </div>

            <div style="display:flex; align-items:center; gap:0.75rem;">
                <span class="unsaved-dot" id="unsavedDot"></span>
                <span id="unsavedText"
                      style="font-size:0.78rem; color:#f59e0b; font-weight:500; display:none;">
                    Unsaved changes
                </span>
                <a href="../index.php" target="_blank"
                   style="
                       display:inline-flex; align-items:center; gap:0.4rem;
                       padding:0.6rem 1.1rem;
                       background:rgba(99,102,241,0.1);
                       border:1px solid rgba(99,102,241,0.2);
                       border-radius:50px; color:#a5b4fc;
                       text-decoration:none; font-size:0.82rem; font-weight:600;
                       transition:all 0.3s ease;
                   "
                   onmouseover="this.style.background='rgba(99,102,241,0.2)'"
                   onmouseout="this.style.background='rgba(99,102,241,0.1)'">
                    <i class="fas fa-eye" style="font-size:0.75rem;"></i>
                    Preview Site
                </a>
            </div>
        </div>

        <!-- Stats -->
        <div class="stats-row">
            <div class="mini-stat">
                <div class="mini-stat-num gradient-text"><?= $totalSettings ?></div>
                <div class="mini-stat-label">Total Settings</div>
            </div>
            <div class="mini-stat">
                <div class="mini-stat-num" style="
                    background:linear-gradient(135deg,#22c55e,#10b981);
                    -webkit-background-clip:text;
                    -webkit-text-fill-color:transparent;">
                    <?= count($groups) ?>
                </div>
                <div class="mini-stat-label">Categories</div>
            </div>
            <div class="mini-stat">
                <div class="mini-stat-num" style="
                    background:linear-gradient(135deg,#f59e0b,#eab308);
                    -webkit-background-clip:text;
                    -webkit-text-fill-color:transparent;">
                    <?= count($ungrouped) ?>
                </div>
                <div class="mini-stat-label">Custom Settings</div>
            </div>
        </div>

        <!-- ══ MAIN FORM ══ -->
        <form method="POST" id="settingsForm">
            <input type="hidden" name="action" value="update_settings">

            <!-- Grouped Settings -->
            <?php foreach ($groups as $gKey => $group):
                $groupSettings = [];
                foreach ($group['keys'] as $key) {
                    $groupSettings[$key] = $settingsMap[$key] ?? '';
                }
                $filledCount = count(array_filter($groupSettings, fn($v) => !empty($v)));
            ?>
                <div class="settings-group">
                    <!-- Group Header (Accordion) -->
                    <div class="group-header"
                         onclick="toggleGroup('<?= $gKey ?>')"
                         id="header-<?= $gKey ?>">

                        <div class="group-icon"
                             style="background:<?= $group['color'] ?>20; color:<?= $group['color'] ?>;">
                            <i class="<?= $group['icon'] ?>"></i>
                        </div>

                        <span class="group-title"><?= $group['label'] ?></span>

                        <span class="group-count">
                            <?= $filledCount ?>/<?= count($group['keys']) ?> filled
                        </span>

                        <i class="fas fa-chevron-down group-arrow" id="arrow-<?= $gKey ?>"></i>
                    </div>

                    <!-- Group Body -->
                    <div class="group-body" id="body-<?= $gKey ?>">
                        <div class="group-content">
                            <?php foreach ($group['keys'] as $key):
                                $value     = $settingsMap[$key] ?? '';
                                $label     = $labels[$key] ?? ucwords(str_replace('_', ' ', $key));
                                $type      = getFieldType($key);
                                $icon      = getFieldIcon($key);
                            ?>
                                <div class="setting-row">

                                    <div class="setting-icon-wrap"
                                         style="color:<?= $group['color'] ?>; background:<?= $group['color'] ?>15;">
                                        <i class="<?= $icon ?>"></i>
                                    </div>

                                    <div class="setting-info">
                                        <div class="setting-label">
                                            <?= $label ?>
                                            <span class="setting-key"><?= $key ?></span>
                                        </div>

                                        <?php if ($type === 'textarea'): ?>
                                            <textarea name="settings[<?= $key ?>]"
                                                      class="setting-input setting-textarea"
                                                      placeholder="Enter <?= strtolower($label) ?>..."
                                                      oninput="markUnsaved()"><?= htmlspecialchars($value) ?></textarea>
                                        <?php else: ?>
                                            <input type="<?= $type ?>"
                                                   name="settings[<?= $key ?>]"
                                                   class="setting-input"
                                                   value="<?= htmlspecialchars($value) ?>"
                                                   placeholder="Enter <?= strtolower($label) ?>..."
                                                   oninput="markUnsaved()">
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>

                            <!-- Save per group -->
                            <button type="submit" class="save-btn">
                                <i class="fas fa-save"></i>
                                <span>Save <?= $group['label'] ?></span>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <!-- ── Ungrouped / Custom Settings ── -->
            <?php if (!empty($ungrouped)): ?>
                <div class="settings-group">
                    <div class="group-header"
                         onclick="toggleGroup('custom')"
                         id="header-custom">
                        <div class="group-icon"
                             style="background:rgba(245,158,11,0.15); color:#f59e0b;">
                            <i class="fas fa-puzzle-piece"></i>
                        </div>
                        <span class="group-title">Custom Settings</span>
                        <span class="group-count"><?= count($ungrouped) ?> items</span>
                        <i class="fas fa-chevron-down group-arrow" id="arrow-custom"></i>
                    </div>

                    <div class="group-body" id="body-custom">
                        <div class="group-content">
                            <?php foreach ($ungrouped as $s):
                                $key   = $s['setting_key'];
                                $value = $s['setting_val'];
                                $label = $labels[$key] ?? ucwords(str_replace('_', ' ', $key));
                                $icon  = getFieldIcon($key);
                            ?>
                                <div class="setting-row">
                                    <div class="setting-icon-wrap">
                                        <i class="<?= $icon ?>"></i>
                                    </div>

                                    <div class="setting-info">
                                        <div class="setting-label">
                                            <?= $label ?>
                                            <span class="setting-key"><?= $key ?></span>
                                        </div>
                                        <input type="text"
                                               name="settings[<?= $key ?>]"
                                               class="setting-input"
                                               value="<?= htmlspecialchars($value) ?>"
                                               placeholder="Enter value..."
                                               oninput="markUnsaved()">
                                    </div>

                                    <!-- Delete custom setting -->
                                    <form method="POST" style="display:contents;"
                                          onsubmit="return confirm('Delete setting: <?= $key ?>?')">
                                        <input type="hidden" name="action" value="delete_setting">
                                        <input type="hidden" name="delete_key" value="<?= $key ?>">
                                        <button type="submit" class="setting-delete" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            <?php endforeach; ?>

                            <button type="submit" class="save-btn">
                                <i class="fas fa-save"></i>
                                <span>Save Custom Settings</span>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </form>

        <!-- ── Add New Setting ── -->
        <div class="add-card">
            <div class="add-card-title">
                <i class="fas fa-plus-circle" style="color:#22c55e;"></i>
                Add New Setting
            </div>

            <form method="POST">
                <input type="hidden" name="action" value="add_setting">
                <div class="add-form-row">
                    <div>
                        <label class="add-label">
                            <i class="fas fa-key" style="margin-right:0.2rem;"></i>
                            Setting Key
                        </label>
                        <input type="text"
                               name="new_key"
                               class="add-input"
                               placeholder="e.g. site_name"
                               required>
                    </div>
                    <div>
                        <label class="add-label">
                            <i class="fas fa-font" style="margin-right:0.2rem;"></i>
                            Setting Value
                        </label>
                        <input type="text"
                               name="new_val"
                               class="add-input"
                               placeholder="e.g. Azizi Samim">
                    </div>
                    <button type="submit" class="add-btn">
                        <i class="fas fa-plus"></i>
                        Add
                    </button>
                </div>
            </form>
        </div>

        <!-- ── Floating Save Bar ── -->
        <div class="floating-save" id="floatingSave">
            <div style="display:flex; align-items:center; gap:0.6rem;">
                <div class="unsaved-dot show"></div>
                <span style="font-size:0.85rem; color:#f59e0b; font-weight:600;">
                    You have unsaved changes
                </span>
            </div>
            <button type="submit"
                    form="settingsForm"
                    class="float-save-btn">
                <i class="fas fa-save"></i>
                Save All Settings
            </button>
        </div>

    </main>
</div>

<script>
    // ===== Accordion Toggle =====
    function toggleGroup(key) {
        const header = document.getElementById('header-' + key);
        const body   = document.getElementById('body-' + key);
        const arrow  = document.getElementById('arrow-' + key);

        header.classList.toggle('open');
        body.classList.toggle('open');
    }

    // ===== Open first group by default =====
    document.addEventListener('DOMContentLoaded', () => {
        toggleGroup('site');
    });

    // ===== Unsaved changes indicator =====
    let hasChanges = false;

    function markUnsaved() {
        if (!hasChanges) {
            hasChanges = true;
            document.getElementById('unsavedDot').classList.add('show');
            document.getElementById('unsavedText').style.display = 'inline';
            document.getElementById('floatingSave').classList.add('show');
        }
    }

    // ===== Warn before leaving with unsaved changes =====
    window.addEventListener('beforeunload', (e) => {
        if (hasChanges) {
            e.preventDefault();
            e.returnValue = '';
        }
    });

    // ===== Reset on form submit =====
    document.getElementById('settingsForm').addEventListener('submit', () => {
        hasChanges = false;
    });

    // ===== Auto-hide toast =====
    setTimeout(() => {
        const t = document.getElementById('toast');
        if (t) {
            t.style.opacity = '0';
            t.style.transition = 'opacity 0.4s ease';
            setTimeout(() => t.remove(), 400);
        }
    }, 3500);
</script>

</body>
</html>