<?php
/* ============================================================
   ADD NEW PROJECT - DYNAMIC FORM
   Myportfilo/admin/add-project.php
============================================================ */
require_once __DIR__ . '/includes/auth.php';

$errors  = [];
$success = '';

// ── Handle Form Submit ──
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ── Get all fields ──
    $title      = trim($_POST['title']      ?? '');
    $subtitle   = trim($_POST['subtitle']   ?? '');
    $description= trim($_POST['description']?? '');
    $long_desc  = trim($_POST['long_desc']  ?? '');
    $emoji      = trim($_POST['emoji']      ?? '🚀');
    $gradient   = trim($_POST['gradient']   ?? '');
    $live_url   = trim($_POST['live_url']   ?? '');
    $github_url = trim($_POST['github_url'] ?? '');
    $status     = trim($_POST['status']     ?? 'completed');
    $is_featured= isset($_POST['is_featured']) ? 1 : 0;
    $year       = (int)($_POST['year']      ?? date('Y'));
    $duration   = trim($_POST['duration']   ?? '');
    $role       = trim($_POST['role']       ?? '');
    $sort_order = (int)($_POST['sort_order']?? 0);

    // ── Auto generate slug from title ──
    $slug = strtolower(trim($title));
    $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
    $slug = preg_replace('/[\s-]+/', '-', $slug);
    $slug = trim($slug, '-');

    // ── Validation ──
    if (empty($title)) {
        $errors[] = 'Project title is required.';
    }

    if (empty($description)) {
        $errors[] = 'Description is required.';
    }

    if (empty($slug)) {
        $errors[] = 'Could not generate slug from title.';
    }

    // ── Check slug is unique ──
    if (empty($errors)) {
        $existing = db()->fetchOne(
            "SELECT id FROM projects WHERE slug = ?",
            [$slug]
        );
        if ($existing) {
            $slug = $slug . '-' . time(); // make unique
        }
    }

    // ── Validate status ──
    $validStatuses = ['live', 'development', 'completed', 'archived'];
    if (!in_array($status, $validStatuses)) {
        $status = 'completed';
    }

    // ── Validate year ──
    if ($year < 2000 || $year > 2100) {
        $year = (int)date('Y');
    }

    // ── Insert if no errors ──
    if (empty($errors)) {
        try {
            $newId = db()->insert(
                "INSERT INTO projects (
                    title, subtitle, slug, description, long_desc,
                    emoji, gradient, live_url, github_url,
                    status, is_featured, year, duration, role, sort_order
                ) VALUES (
                    ?, ?, ?, ?, ?,
                    ?, ?, ?, ?,
                    ?, ?, ?, ?, ?, ?
                )",
                [
                    $title, $subtitle, $slug, $description, $long_desc,
                    $emoji, $gradient, $live_url, $github_url,
                    $status, $is_featured, $year, $duration, $role, $sort_order
                ]
            );

            // ── Save Technologies ──
            $techNames  = $_POST['tech_names']  ?? [];
            $techIcons  = $_POST['tech_icons']  ?? [];
            $techColors = $_POST['tech_colors'] ?? [];

            foreach ($techNames as $i => $name) {
                $name = trim($name);
                if (!empty($name)) {
                    db()->insert(
                        "INSERT INTO project_technologies
                            (project_id, name, icon, color)
                         VALUES (?, ?, ?, ?)",
                        [
                            $newId,
                            sanitize($name),
                            sanitize($techIcons[$i]  ?? ''),
                            sanitize($techColors[$i] ?? '#6366f1'),
                        ]
                    );
                }
            }

            // ── Save Features ──
            $features = $_POST['features'] ?? [];
            foreach ($features as $i => $feat) {
                $feat = trim($feat);
                if (!empty($feat)) {
                    db()->insert(
                        "INSERT INTO project_features
                            (project_id, feature, sort_order)
                         VALUES (?, ?, ?)",
                        [$newId, sanitize($feat), $i + 1]
                    );
                }
            }

            $success = "Project <strong>{$title}</strong> added successfully!";

        } catch (Exception $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Project | Azizi Admin</title>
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

        /* ── Gradient text ── */
        .gradient-text {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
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

        /* ── Back button ── */
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1.2rem;
            background: rgba(99,102,241,0.1);
            border: 1px solid rgba(99,102,241,0.2);
            border-radius: 50px;
            color: #a5b4fc;
            text-decoration: none;
            font-size: 0.83rem;
            font-weight: 600;
            transition: all 0.25s ease;
        }

        .back-btn:hover {
            background: rgba(99,102,241,0.2);
            transform: translateX(-3px);
        }

        /* ── Form Card ── */
        .form-card {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0,0,0,0.3);
        }

        .form-card-top {
            height: 4px;
            background: linear-gradient(90deg, #6366f1, #8b5cf6, #a855f7);
        }

        .form-card-body { padding: 2rem; }

        /* ── Section titles ── */
        .section-title {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: #6366f1;
            margin-bottom: 1.25rem;
            padding-bottom: 0.6rem;
            border-bottom: 1px solid #334155;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* ── Grid layouts ── */
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }
        .grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.25rem; }
        .grid-4 { display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 1rem; }

        /* ── Form Group ── */
        .form-group { margin-bottom: 1.25rem; }

        .form-label {
            display: block;
            font-size: 0.78rem;
            font-weight: 600;
            color: #6366f1;
            margin-bottom: 0.45rem;
            letter-spacing: 0.03em;
        }

        .form-label .required {
            color: #ef4444;
            margin-left: 2px;
        }

        .form-label .hint {
            color: #475569;
            font-weight: 400;
            font-size: 0.72rem;
            margin-left: 0.35rem;
        }

        /* ── Inputs ── */
        .form-input,
        .form-select,
        .form-textarea {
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

        .form-input::placeholder,
        .form-textarea::placeholder { color: #475569; }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99,102,241,0.15);
            background: #0f172a;
        }

        .form-input.error,
        .form-select.error,
        .form-textarea.error {
            border-color: #ef4444;
            box-shadow: 0 0 0 3px rgba(239,68,68,0.1);
        }

        .form-input.success {
            border-color: #22c55e;
        }

        .form-textarea {
            resize: vertical;
            min-height: 110px;
            line-height: 1.6;
        }

        .form-select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2364748b' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            padding-right: 2.5rem;
        }

        /* ── Input with icon ── */
        .input-wrap {
            position: relative;
        }

        .input-wrap .input-icon {
            position: absolute;
            left: 0.85rem;
            top: 50%;
            transform: translateY(-50%);
            color: #475569;
            font-size: 0.82rem;
            pointer-events: none;
            transition: color 0.3s;
        }

        .input-wrap .form-input,
        .input-wrap .form-select {
            padding-left: 2.5rem;
        }

        .input-wrap:focus-within .input-icon { color: #6366f1; }

        /* ── Char counter ── */
        .char-count {
            font-size: 0.7rem;
            text-align: right;
            margin-top: 0.25rem;
            color: #475569;
            transition: color 0.3s;
        }

        .char-count.warn  { color: #f59e0b; }
        .char-count.limit { color: #ef4444; }

        /* ── Slug preview ── */
        .slug-preview {
            font-size: 0.75rem;
            margin-top: 0.35rem;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .slug-value {
            color: #6366f1;
            font-weight: 600;
            font-family: monospace;
        }

        /* ── Gradient preview ── */
        .gradient-preview-box {
            height: 44px;
            border-radius: 10px;
            margin-top: 0.5rem;
            border: 1px solid #334155;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.72rem;
            color: rgba(255,255,255,0.7);
            font-weight: 500;
        }

        /* ── Gradient presets ── */
        .gradient-presets {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-top: 0.6rem;
        }

        .gradient-dot {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }

        .gradient-dot:hover {
            transform: scale(1.2);
            border-color: white;
        }

        .gradient-dot.selected {
            border-color: white;
            transform: scale(1.15);
            box-shadow: 0 0 0 2px #6366f1;
        }

        /* ── Emoji picker ── */
        .emoji-options {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
            margin-top: 0.5rem;
        }

        .emoji-btn {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #0f172a;
            border: 1.5px solid #334155;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .emoji-btn:hover {
            border-color: #6366f1;
            transform: scale(1.15);
        }

        .emoji-btn.selected {
            border-color: #6366f1;
            background: rgba(99,102,241,0.15);
            box-shadow: 0 0 0 2px rgba(99,102,241,0.3);
        }

        /* ── Checkbox toggle ── */
        .toggle-wrap {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.85rem 1rem;
            background: #0f172a;
            border: 1.5px solid #334155;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .toggle-wrap:hover { border-color: #6366f1; }
        .toggle-wrap.checked { border-color: #6366f1; background: rgba(99,102,241,0.08); }

        .toggle-switch {
            width: 42px;
            height: 22px;
            border-radius: 50px;
            background: #334155;
            position: relative;
            flex-shrink: 0;
            transition: all 0.3s ease;
        }

        .toggle-switch.on { background: linear-gradient(135deg, #6366f1, #8b5cf6); }

        .toggle-thumb {
            position: absolute;
            top: 3px;
            left: 3px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: white;
            transition: all 0.3s ease;
        }

        .toggle-switch.on .toggle-thumb { left: 23px; }

        .toggle-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #94a3b8;
            flex: 1;
        }

        /* ── Dynamic field rows ── */
        .dynamic-section {
            background: #0f172a;
            border: 1px solid #334155;
            border-radius: 14px;
            padding: 1.25rem;
        }

        .dynamic-row {
            display: flex;
            gap: 0.6rem;
            margin-bottom: 0.6rem;
            align-items: center;
            animation: rowIn 0.3s ease;
        }

        @keyframes rowIn {
            from { opacity:0; transform:translateY(-8px); }
            to   { opacity:1; transform:translateY(0); }
        }

        .dynamic-input {
            flex: 1;
            padding: 0.65rem 0.9rem;
            background: #1e293b;
            border: 1.5px solid #334155;
            border-radius: 10px;
            color: #e2e8f0;
            font-size: 0.83rem;
            font-family: 'Poppins', sans-serif;
            outline: none;
            transition: all 0.3s ease;
        }

        .dynamic-input::placeholder { color: #475569; }
        .dynamic-input:focus { border-color: #6366f1; }

        .remove-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: rgba(239,68,68,0.12);
            border: 1px solid rgba(239,68,68,0.2);
            color: #ef4444;
            cursor: pointer;
            font-size: 0.78rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }

        .remove-btn:hover { background: #ef4444; color: white; }

        .add-row-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            background: rgba(99,102,241,0.1);
            border: 1px solid rgba(99,102,241,0.2);
            color: #a5b4fc;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            transition: all 0.25s ease;
            margin-top: 0.5rem;
        }

        .add-row-btn:hover {
            background: #6366f1;
            color: white;
            border-color: transparent;
        }

        /* ── Section divider ── */
        .divider {
            height: 1px;
            background: #334155;
            margin: 2rem 0;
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
            animation: alertIn 0.3s ease;
        }

        @keyframes alertIn {
            from { opacity:0; transform:translateY(-10px); }
            to   { opacity:1; transform:translateY(0); }
        }

        .alert-success {
            background: rgba(34,197,94,0.1);
            border: 1px solid rgba(34,197,94,0.25);
            color: #86efac;
        }

        .alert-error {
            background: rgba(239,68,68,0.1);
            border: 1px solid rgba(239,68,68,0.25);
            color: #fca5a5;
        }

        .alert ul { padding-left: 1.25rem; margin-top: 0.4rem; }
        .alert ul li { margin-bottom: 0.25rem; }

        /* ── Submit button ── */
        .submit-btn {
            width: 100%;
            padding: 1.1rem;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 1rem;
            font-weight: 700;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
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
            box-shadow: 0 12px 30px rgba(99,102,241,0.5);
        }

        .submit-btn span,
        .submit-btn i { position: relative; z-index: 1; }

        /* ── Preview card ── */
        .preview-card {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 20px;
            overflow: hidden;
            margin-top: 2rem;
            transition: all 0.3s ease;
        }

        .preview-banner {
            height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5rem;
            position: relative;
            overflow: hidden;
        }

        .preview-banner::before {
            content: '';
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.06) 1px,transparent 1px),
                linear-gradient(90deg,rgba(255,255,255,0.06) 1px,transparent 1px);
            background-size: 20px 20px;
        }

        .preview-body { padding: 1.25rem; }

        /* ── Scrollbar ── */
        ::-webkit-scrollbar { width:6px; }
        ::-webkit-scrollbar-track { background:transparent; }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg,#6366f1,#8b5cf6);
            border-radius: 50px;
        }
    </style>
</head>
<body>

<div class="admin-layout">

    <?php include __DIR__ . '/includes/sidebar.php'; ?>

    <main class="main-content">

        <!-- Topbar -->
        <div class="topbar">
            <div>
                <p style="font-size:0.78rem; color:#64748b; margin-bottom:0.2rem;">
                    Projects Management
                </p>
                <h1 style="font-size:1.5rem; font-weight:800;">
                    Add <span class="gradient-text">New Project</span>
                </h1>
            </div>
            <a href="projects.php" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                Back to Projects
            </a>
        </div>

        <!-- Success Alert -->
        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle" style="flex-shrink:0; margin-top:0.1rem; font-size:1rem;"></i>
                <div>
                    <?= $success ?>
                    <br>
                    <div style="margin-top:0.6rem; display:flex; gap:0.75rem;">
                        <a href="projects.php"
                           style="color:#86efac; font-weight:600; font-size:0.83rem;">
                            → View All Projects
                        </a>
                        <a href="add-project.php"
                           style="color:#86efac; font-weight:600; font-size:0.83rem;">
                            → Add Another
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Error Alert -->
        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"
                   style="flex-shrink:0; margin-top:0.1rem; font-size:1rem;"></i>
                <div>
                    <strong>Please fix these errors:</strong>
                    <ul>
                        <?php foreach ($errors as $e): ?>
                            <li><?= htmlspecialchars($e) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php endif; ?>

        <div style="display:grid; grid-template-columns:1fr 340px; gap:1.5rem; align-items:start;">

            <!-- ===== MAIN FORM ===== -->
            <div class="form-card">
                <div class="form-card-top"></div>
                <div class="form-card-body">

                    <form method="POST" action="" id="projectForm" novalidate>

                        <!-- ── SECTION 1: Basic Info ── -->
                        <div class="section-title">
                            <i class="fas fa-info-circle"></i>
                            Basic Information
                        </div>

                        <!-- Title -->
                        <div class="form-group">
                            <label class="form-label" for="title">
                                Project Title <span class="required">*</span>
                            </label>
                            <div class="input-wrap">
                                <i class="fas fa-heading input-icon"></i>
                                <input type="text"
                                       id="title"
                                       name="title"
                                       class="form-input"
                                       placeholder="e.g. Ketabtoon"
                                       maxlength="150"
                                       value="<?= htmlspecialchars($_POST['title'] ?? '') ?>"
                                       oninput="generateSlug(this.value); updatePreview()"
                                       required>
                            </div>
                            <div class="slug-preview">
                                <i class="fas fa-link" style="font-size:0.65rem;"></i>
                                Slug:
                                <span class="slug-value" id="slugPreview">
                                    <?= htmlspecialchars($_POST['title'] ?? 'your-project-title') ?>
                                </span>
                            </div>
                        </div>

                        <!-- Subtitle -->
                        <div class="form-group">
                            <label class="form-label" for="subtitle">
                                Subtitle
                                <span class="hint">(short tagline)</span>
                            </label>
                            <div class="input-wrap">
                                <i class="fas fa-text-width input-icon"></i>
                                <input type="text"
                                       id="subtitle"
                                       name="subtitle"
                                       class="form-input"
                                       placeholder="e.g. Online Book Platform"
                                       maxlength="200"
                                       value="<?= htmlspecialchars($_POST['subtitle'] ?? '') ?>"
                                       oninput="updatePreview()">
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="form-group">
                            <label class="form-label" for="description">
                                Description <span class="required">*</span>
                                <span class="hint">(shown on cards)</span>
                            </label>
                            <textarea id="description"
                                      name="description"
                                      class="form-textarea"
                                      placeholder="Describe what this project does, who it's for, and what problems it solves..."
                                      maxlength="500"
                                      oninput="countChars(this, 'descCount', 500)"
                                      required><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                            <div class="char-count" id="descCount">0 / 500</div>
                        </div>

                        <!-- Long Description -->
                        <div class="form-group">
                            <label class="form-label" for="long_desc">
                                Long Description
                                <span class="hint">(technical details)</span>
                            </label>
                            <textarea id="long_desc"
                                      name="long_desc"
                                      class="form-textarea"
                                      style="min-height:130px;"
                                      placeholder="Detailed technical description: technologies used, architecture decisions, challenges solved..."
                                      maxlength="1000"
                                      oninput="countChars(this, 'longCount', 1000)"><?= htmlspecialchars($_POST['long_desc'] ?? '') ?></textarea>
                            <div class="char-count" id="longCount">0 / 1000</div>
                        </div>

                        <div class="divider"></div>

                        <!-- ── SECTION 2: Visual ── -->
                        <div class="section-title">
                            <i class="fas fa-palette"></i>
                            Visual & Appearance
                        </div>

                        <!-- Emoji -->
                        <div class="form-group">
                            <label class="form-label">
                                Project Emoji
                                <span class="hint">(click to select)</span>
                            </label>
                            <div class="input-wrap" style="margin-bottom:0.5rem;">
                                <i class="fas fa-smile input-icon"></i>
                                <input type="text"
                                       id="emoji"
                                       name="emoji"
                                       class="form-input"
                                       placeholder="🚀"
                                       maxlength="10"
                                       value="<?= htmlspecialchars($_POST['emoji'] ?? '🚀') ?>"
                                       oninput="updatePreview()">
                            </div>
                            <!-- Emoji quick picks -->
                            <div class="emoji-options" id="emojiOptions">
                                <?php
                                $emojis = [
                                    '🚀','💻','📱','🎨','🌐','📚',
                                    '📻','🎵','🛒','💼','🏥','🎓',
                                    '⚡','🔧','🛡️','📊','🤖','🌍',
                                ];
                                foreach ($emojis as $em): ?>
                                    <button type="button"
                                            class="emoji-btn"
                                            onclick="selectEmoji('<?= $em ?>')"
                                            title="<?= $em ?>">
                                        <?= $em ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Gradient -->
                        <div class="form-group">
                            <label class="form-label" for="gradient">
                                Card Gradient
                                <span class="hint">(CSS gradient)</span>
                            </label>
                            <div class="input-wrap">
                                <i class="fas fa-fill-drip input-icon"></i>
                                <input type="text"
                                       id="gradient"
                                       name="gradient"
                                       class="form-input"
                                       placeholder="linear-gradient(135deg, #667eea, #764ba2)"
                                       value="<?= htmlspecialchars($_POST['gradient'] ?? '') ?>"
                                       oninput="updateGradientPreview(); updatePreview()">
                            </div>

                            <!-- Live preview -->
                            <div class="gradient-preview-box"
                                 id="gradientPreview"
                                 style="background: #334155;">
                                Gradient Preview
                            </div>

                            <!-- Preset dots -->
                            <div class="gradient-presets" id="gradientPresets">
                                <?php
                                $gradients = [
                                    ['css'=>'linear-gradient(135deg,#667eea,#764ba2)', 'name'=>'Purple'],
                                    ['css'=>'linear-gradient(135deg,#f093fb,#f5576c)', 'name'=>'Pink'],
                                    ['css'=>'linear-gradient(135deg,#4facfe,#00f2fe)', 'name'=>'Blue'],
                                    ['css'=>'linear-gradient(135deg,#43e97b,#38f9d7)', 'name'=>'Green'],
                                    ['css'=>'linear-gradient(135deg,#fa709a,#fee140)', 'name'=>'Sunset'],
                                    ['css'=>'linear-gradient(135deg,#6366f1,#8b5cf6)', 'name'=>'Indigo'],
                                    ['css'=>'linear-gradient(135deg,#f7971e,#ffd200)', 'name'=>'Gold'],
                                    ['css'=>'linear-gradient(135deg,#a18cd1,#fbc2eb)', 'name'=>'Lavender'],
                                    ['css'=>'linear-gradient(135deg,#0f2027,#2c5364)', 'name'=>'Dark'],
                                    ['css'=>'linear-gradient(135deg,#e96c4c,#ff9a44)', 'name'=>'Orange'],
                                ];
                                foreach ($gradients as $g): ?>
                                    <div class="gradient-dot"
                                         style="background:<?= $g['css'] ?>;"
                                         title="<?= $g['name'] ?>"
                                         onclick="selectGradient('<?= addslashes($g['css']) ?>', this)">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="divider"></div>

                        <!-- ── SECTION 3: Details ── -->
                        <div class="section-title">
                            <i class="fas fa-list-alt"></i>
                            Project Details
                        </div>

                        <div class="grid-3">
                            <!-- Year -->
                            <div class="form-group">
                                <label class="form-label" for="year">
                                    Year Built
                                </label>
                                <div class="input-wrap">
                                    <i class="fas fa-calendar input-icon"></i>
                                    <input type="number"
                                           id="year"
                                           name="year"
                                           class="form-input"
                                           min="2000"
                                           max="2100"
                                           value="<?= htmlspecialchars($_POST['year'] ?? date('Y')) ?>">
                                </div>
                            </div>

                            <!-- Duration -->
                            <div class="form-group">
                                <label class="form-label" for="duration">
                                    Duration
                                </label>
                                <div class="input-wrap">
                                    <i class="fas fa-hourglass input-icon"></i>
                                    <input type="text"
                                           id="duration"
                                           name="duration"
                                           class="form-input"
                                           placeholder="e.g. 3 months"
                                           maxlength="50"
                                           value="<?= htmlspecialchars($_POST['duration'] ?? '') ?>">
                                </div>
                            </div>

                            <!-- Sort Order -->
                            <div class="form-group">
                                <label class="form-label" for="sort_order">
                                    Sort Order
                                    <span class="hint">(1=first)</span>
                                </label>
                                <div class="input-wrap">
                                    <i class="fas fa-sort input-icon"></i>
                                    <input type="number"
                                           id="sort_order"
                                           name="sort_order"
                                           class="form-input"
                                           min="0"
                                           value="<?= htmlspecialchars($_POST['sort_order'] ?? '0') ?>">
                                </div>
                            </div>
                        </div>

                        <!-- Role -->
                        <div class="form-group">
                            <label class="form-label" for="role">
                                Your Role
                            </label>
                            <div class="input-wrap">
                                <i class="fas fa-user-cog input-icon"></i>
                                <input type="text"
                                       id="role"
                                       name="role"
                                       class="form-input"
                                       placeholder="e.g. Full-Stack Developer"
                                       maxlength="100"
                                       value="<?= htmlspecialchars($_POST['role'] ?? 'Full-Stack Developer') ?>">
                            </div>
                        </div>

                        <div class="grid-2">
                            <!-- Status -->
                            <div class="form-group">
                                <label class="form-label" for="status">
                                    Project Status
                                </label>
                                <div class="input-wrap">
                                    <i class="fas fa-signal input-icon"></i>
                                    <select id="status" name="status" class="form-select">
                                        <?php
                                        $statuses = ['live','development','completed','archived'];
                                        $current  = $_POST['status'] ?? 'completed';
                                        foreach ($statuses as $s): ?>
                                            <option value="<?= $s ?>"
                                                <?= $current===$s ? 'selected' : '' ?>>
                                                <?= ucfirst($s) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Featured Toggle -->
                            <div class="form-group">
                                <label class="form-label">Featured Project</label>
                                <div class="toggle-wrap <?= isset($_POST['is_featured']) ? 'checked' : '' ?>"
                                     id="toggleWrap"
                                     onclick="toggleFeatured()">
                                    <div class="toggle-switch <?= isset($_POST['is_featured']) ? 'on' : '' ?>"
                                         id="toggleSwitch">
                                        <div class="toggle-thumb"></div>
                                    </div>
                                    <span class="toggle-label" id="toggleLabel">
                                        <?= isset($_POST['is_featured'])
                                            ? '⭐ Featured on Homepage'
                                            : 'Not Featured' ?>
                                    </span>
                                    <input type="hidden" name="is_featured" id="featuredInput"
                                           value="<?= isset($_POST['is_featured']) ? '1' : '' ?>">
                                </div>
                            </div>
                        </div>

                        <div class="divider"></div>

                        <!-- ── SECTION 4: URLs ── -->
                        <div class="section-title">
                            <i class="fas fa-link"></i>
                            Project Links
                        </div>

                        <div class="grid-2">
                            <!-- Live URL -->
                            <div class="form-group">
                                <label class="form-label" for="live_url">
                                    Live URL
                                    <span class="hint">(optional)</span>
                                </label>
                                <div class="input-wrap">
                                    <i class="fas fa-globe input-icon"></i>
                                    <input type="url"
                                           id="live_url"
                                           name="live_url"
                                           class="form-input"
                                           placeholder="https://yourproject.com"
                                           value="<?= htmlspecialchars($_POST['live_url'] ?? '') ?>">
                                </div>
                            </div>

                            <!-- GitHub URL -->
                            <div class="form-group">
                                <label class="form-label" for="github_url">
                                    GitHub URL
                                    <span class="hint">(optional)</span>
                                </label>
                                <div class="input-wrap">
                                    <i class="fab fa-github input-icon"></i>
                                    <input type="url"
                                           id="github_url"
                                           name="github_url"
                                           class="form-input"
                                           placeholder="https://github.com/..."
                                           value="<?= htmlspecialchars($_POST['github_url'] ?? 'https://github.com/mehdiAzizi6367') ?>">
                                </div>
                            </div>
                        </div>

                        <div class="divider"></div>

                        <!-- ── SECTION 5: Technologies ── -->
                        <div class="section-title">
                            <i class="fas fa-cogs"></i>
                            Technologies Used
                        </div>

                        <div class="dynamic-section" id="techContainer">

                            <!-- Header labels -->
                            <div style="
                                display:grid;
                                grid-template-columns:1.5fr 1.5fr 0.8fr 32px;
                                gap:0.6rem;
                                margin-bottom:0.4rem;
                                padding:0 0.1rem;
                            ">
                                <span style="font-size:0.68rem;font-weight:600;color:#475569;text-transform:uppercase;letter-spacing:0.06em;">Name</span>
                                <span style="font-size:0.68rem;font-weight:600;color:#475569;text-transform:uppercase;letter-spacing:0.06em;">Icon Class</span>
                                <span style="font-size:0.68rem;font-weight:600;color:#475569;text-transform:uppercase;letter-spacing:0.06em;">Color</span>
                                <span></span>
                            </div>

                            <div id="techRows">
                                <!-- Default rows -->
                            </div>
                        </div>

                        <button type="button"
                                class="add-row-btn"
                                onclick="addTechRow()">
                            <i class="fas fa-plus"></i>
                            Add Technology
                        </button>

                        <div style="
                            margin-top:0.6rem; padding:0.75rem 0.9rem;
                            background:#0f172a; border:1px solid #334155;
                            border-radius:10px; font-size:0.75rem; color:#64748b;
                        ">
                            💡 <strong style="color:#94a3b8;">Icon examples:</strong>
                            fab fa-php · fab fa-html5 · fab fa-css3-alt ·
                            fab fa-js · fab fa-react · fab fa-github ·
                            fas fa-database · fas fa-code
                        </div>

                        <div class="divider"></div>

                        <!-- ── SECTION 6: Features ── -->
                        <div class="section-title">
                            <i class="fas fa-list-check"></i>
                            Key Features
                        </div>

                        <div class="dynamic-section" id="featContainer">
                            <div id="featRows">
                                <!-- Default rows -->
                            </div>
                        </div>

                        <button type="button"
                                class="add-row-btn"
                                onclick="addFeatRow()">
                            <i class="fas fa-plus"></i>
                            Add Feature
                        </button>

                        <div class="divider"></div>

                        <!-- ── Submit ── -->
                        <button type="submit"
                                class="submit-btn"
                                id="submitBtn">
                            <i class="fas fa-plus-circle"></i>
                            <span>Add Project to Portfolio</span>
                        </button>

                    </form>
                </div>
            </div>

            <!-- ===== LIVE PREVIEW ===== -->
            <div style="position:sticky; top:2rem;">
                <div style="
                    font-size:0.75rem; font-weight:700;
                    text-transform:uppercase; letter-spacing:0.1em;
                    color:#64748b; margin-bottom:0.75rem;
                    display:flex; align-items:center; gap:0.4rem;
                ">
                    <i class="fas fa-eye" style="color:#6366f1;"></i>
                    Live Preview
                </div>

                <div class="preview-card" id="previewCard">
                    <!-- Banner -->
                    <div class="preview-banner"
                         id="previewBanner"
                         style="background:linear-gradient(135deg,#6366f1,#8b5cf6);">
                        <div style="
                            position:absolute; top:0.6rem; left:0.6rem;
                            font-size:0.6rem; font-weight:700;
                            background:rgba(34,197,94,0.85); color:white;
                            padding:0.15rem 0.5rem; border-radius:50px;
                            text-transform:uppercase; letter-spacing:0.04em;
                        " id="previewStatus">● Live</div>

                        <span id="previewEmoji"
                              style="position:relative; z-index:1; font-size:3rem;">
                            🚀
                        </span>
                    </div>

                    <!-- Body -->
                    <div style="padding:1.25rem;">
                        <p style="
                            font-size:0.7rem; color:#6366f1;
                            font-weight:500; margin-bottom:0.15rem;
                        " id="previewSubtitle">Subtitle here</p>

                        <h3 style="
                            font-size:1.05rem; font-weight:700;
                            margin-bottom:0.5rem;
                            background:linear-gradient(135deg,#6366f1,#8b5cf6);
                            -webkit-background-clip:text;
                            -webkit-text-fill-color:transparent;
                        " id="previewTitle">Project Title</h3>

                        <p style="
                            font-size:0.78rem; color:#94a3b8;
                            line-height:1.6; margin-bottom:0.85rem;
                        " id="previewDesc">
                            Description will appear here...
                        </p>

                        <!-- Meta -->
                        <div style="display:flex;flex-wrap:wrap;gap:0.4rem;margin-bottom:0.85rem;">
                            <span id="previewYear" style="
                                font-size:0.65rem;font-weight:600;
                                padding:0.15rem 0.55rem;border-radius:50px;
                                background:#0f172a;border:1px solid #334155;color:#94a3b8;
                            "></span>
                            <span id="previewDuration" style="
                                font-size:0.65rem;font-weight:600;
                                padding:0.15rem 0.55rem;border-radius:50px;
                                background:#0f172a;border:1px solid #334155;color:#94a3b8;
                            "></span>
                        </div>

                        <!-- Action buttons preview -->
                        <div style="
                            display:flex; gap:0.5rem;
                            padding-top:0.85rem;
                            border-top:1px solid #334155;
                        ">
                            <div style="
                                flex:1;padding:0.5rem;border-radius:8px;
                                background:linear-gradient(135deg,#6366f1,#8b5cf6);
                                color:white;font-size:0.72rem;font-weight:600;
                                text-align:center;
                            ">Edit</div>
                            <div style="
                                padding:0.5rem 0.75rem;border-radius:8px;
                                background:rgba(239,68,68,0.1);
                                color:#fca5a5;font-size:0.72rem;font-weight:600;
                            ">Delete</div>
                        </div>
                    </div>
                </div>

                <!-- Tips -->
                <div style="
                    margin-top:1.25rem;
                    background:#1e293b;
                    border:1px solid #334155;
                    border-radius:16px;
                    padding:1.25rem;
                ">
                    <p style="
                        font-size:0.72rem;font-weight:700;color:#6366f1;
                        text-transform:uppercase;letter-spacing:0.08em;
                        margin-bottom:0.85rem;
                    ">
                        <i class="fas fa-lightbulb"></i> Tips
                    </p>
                    <?php
                    $tips = [
                        '📝 Title should be short and memorable',
                        '🎨 Pick a gradient that matches the project',
                        '⭐ Mark as Featured to show on homepage',
                        '🔗 Add GitHub URL to show source code',
                        '📋 Add at least 4-6 key features',
                        '💻 Add all technologies you used',
                    ];
                    foreach ($tips as $tip): ?>
                        <p style="
                            font-size:0.78rem; color:#94a3b8;
                            margin-bottom:0.4rem; display:flex;
                            align-items:flex-start; gap:0.4rem;
                            line-height:1.5;
                        "><?= $tip ?></p>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
    // ===== SLUG GENERATOR =====
    function generateSlug(title) {
        let slug = title.toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/[\s]+/g, '-')
            .replace(/-+/g, '-')
            .replace(/^-|-$/g, '');
        document.getElementById('slugPreview').textContent = slug || 'your-project-slug';
    }

    // ===== CHAR COUNTER =====
    function countChars(el, counterId, max) {
        const len     = el.value.length;
        const counter = document.getElementById(counterId);
        counter.textContent = len + ' / ' + max;
        counter.className   = 'char-count';
        if (len > max * 0.8)  counter.classList.add('warn');
        if (len > max * 0.95) counter.classList.add('limit');
        updatePreview();
    }

    // ===== GRADIENT PREVIEW =====
    function updateGradientPreview() {
        const val     = document.getElementById('gradient').value.trim();
        const preview = document.getElementById('gradientPreview');
        if (val) {
            preview.style.background = val;
            preview.textContent      = '';
        } else {
            preview.style.background = '#334155';
            preview.textContent      = 'Gradient Preview';
        }
    }

    function selectGradient(css, el) {
        document.getElementById('gradient').value = css;
        document.querySelectorAll('.gradient-dot').forEach(d => d.classList.remove('selected'));
        el.classList.add('selected');
        updateGradientPreview();
        updatePreview();
    }

    // ===== EMOJI SELECT =====
    function selectEmoji(em) {
        document.getElementById('emoji').value = em;
        document.querySelectorAll('.emoji-btn').forEach(b => b.classList.remove('selected'));
        event.target.classList.add('selected');
        updatePreview();
    }

    // ===== FEATURED TOGGLE =====
    function toggleFeatured() {
        const wrap   = document.getElementById('toggleWrap');
        const sw     = document.getElementById('toggleSwitch');
        const label  = document.getElementById('toggleLabel');
        const input  = document.getElementById('featuredInput');
        const isOn   = sw.classList.contains('on');

        sw.classList.toggle('on');
        wrap.classList.toggle('checked');

        if (!isOn) {
            label.textContent = '⭐ Featured on Homepage';
            input.value       = '1';
        } else {
            label.textContent = 'Not Featured';
            input.value       = '';
        }
    }

    // ===== LIVE PREVIEW UPDATE =====
    function updatePreview() {
        const title    = document.getElementById('title').value    || 'Project Title';
        const subtitle = document.getElementById('subtitle').value || 'Subtitle here';
        const desc     = document.getElementById('description').value || 'Description will appear here...';
        const emoji    = document.getElementById('emoji').value    || '🚀';
        const gradient = document.getElementById('gradient').value || 'linear-gradient(135deg,#6366f1,#8b5cf6)';
        const year     = document.getElementById('year').value;
        const duration = document.getElementById('duration').value;
        const status   = document.getElementById('status').value;

        document.getElementById('previewTitle').textContent    = title;
        document.getElementById('previewSubtitle').textContent = subtitle;
        document.getElementById('previewDesc').textContent     =
            desc.length > 100 ? desc.substring(0, 100) + '...' : desc;
        document.getElementById('previewEmoji').textContent    = emoji;
        document.getElementById('previewBanner').style.background = gradient;
        document.getElementById('previewYear').textContent     = year ? '📅 ' + year : '';
        document.getElementById('previewDuration').textContent = duration ? '⏱️ ' + duration : '';

        const statusEl = document.getElementById('previewStatus');
        const statusColors = {
            live:        'rgba(34,197,94,0.85)',
            development: 'rgba(251,191,36,0.85)',
            completed:   'rgba(99,102,241,0.85)',
            archived:    'rgba(100,116,139,0.7)',
        };
        statusEl.textContent         = '● ' + status.charAt(0).toUpperCase() + status.slice(1);
        statusEl.style.background    = statusColors[status] || statusColors.completed;
    }

    // ===== ADD TECH ROW =====
    function addTechRow(name='', icon='', color='#6366f1') {
        const container = document.getElementById('techRows');
        const row       = document.createElement('div');
        row.className   = 'dynamic-row';
        row.innerHTML   = `
            <input type="text"
                   name="tech_names[]"
                   class="dynamic-input"
                   placeholder="e.g. PHP"
                   value="${escHtml(name)}">
            <input type="text"
                   name="tech_icons[]"
                   class="dynamic-input"
                   placeholder="fab fa-php"
                   value="${escHtml(icon)}">
            <input type="color"
                   name="tech_colors[]"
                   value="${escHtml(color)}"
                   style="
                       width:50px; height:36px;
                       border-radius:8px; border:1.5px solid #334155;
                       background:#1e293b; cursor:pointer; padding:2px;
                   ">
            <button type="button" class="remove-btn" onclick="this.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        `;
        container.appendChild(row);
    }

    // ===== ADD FEATURE ROW =====
    function addFeatRow(value='') {
        const container = document.getElementById('featRows');
        const row       = document.createElement('div');
        row.className   = 'dynamic-row';
        const num       = container.children.length + 1;
        row.innerHTML   = `
            <span style="
                width:24px; height:24px; border-radius:50%;
                background:linear-gradient(135deg,#6366f1,#8b5cf6);
                color:white; font-size:0.65rem; font-weight:700;
                display:flex; align-items:center; justify-content:center;
                flex-shrink:0;
            ">${num}</span>
            <input type="text"
                   name="features[]"
                   class="dynamic-input"
                   placeholder="e.g. User registration and login system"
                   value="${escHtml(value)}">
            <button type="button" class="remove-btn" onclick="this.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        `;
        container.appendChild(row);
    }

    // ===== HTML ESCAPE =====
    function escHtml(str) {
        const d = document.createElement('div');
        d.textContent = str;
        return d.innerHTML;
    }

    // ===== FORM SUBMIT LOADER =====
    document.getElementById('projectForm')
        .addEventListener('submit', function(e) {
            const title = document.getElementById('title').value.trim();
            const desc  = document.getElementById('description').value.trim();

            if (!title || !desc) {
                e.preventDefault();
                alert('Please fill in Title and Description!');
                return;
            }

            const btn = document.getElementById('submitBtn');
            btn.innerHTML = `
                <i class="fas fa-spinner fa-spin"></i>
                <span>Adding Project...</span>
            `;
            btn.style.opacity       = '0.85';
            btn.style.pointerEvents = 'none';
        });

    // ===== INIT =====
    document.addEventListener('DOMContentLoaded', function() {

        // Add default tech rows
        const defaultTech = [
            ['PHP',        'fab fa-php',       '#8892be'],
            ['MySQL',      'fas fa-database',   '#f59e0b'],
            ['HTML5',      'fab fa-html5',      '#e34f26'],
            ['JavaScript', 'fab fa-js',         '#eab308'],
        ];
        defaultTech.forEach(([n,i,c]) => addTechRow(n, i, c));

        // Add default feature rows
        const defaultFeats = [
            'User authentication system',
            'Responsive mobile design',
            'Admin dashboard',
        ];
        defaultFeats.forEach(f => addFeatRow(f));

        // Init preview & char counters
        updatePreview();
        updateGradientPreview();

        const desc = document.getElementById('description');
        if (desc.value) countChars(desc, 'descCount', 500);

        const long = document.getElementById('long_desc');
        if (long.value) countChars(long, 'longCount', 1000);
    });

    // Update preview on status change
    document.getElementById('status')
        .addEventListener('change', updatePreview);
</script>

</body>
</html>