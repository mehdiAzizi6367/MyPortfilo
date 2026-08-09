<?php
/* ============================================================
   ADMIN PROJECTS MANAGEMENT
   admin/projects.php
============================================================ */
require_once __DIR__ . '/includes/auth.php';

// ── Handle Delete ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delId = (int)$_POST['delete_id'];
    db()->execute("DELETE FROM projects WHERE id = ?", [$delId]);
    header('Location: projects.php?deleted=1');
    exit;
}

// ── Handle Add/Edit ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_project'])) {
    $id       = (int)($_POST['project_id'] ?? 0);
    $title    = sanitize($_POST['title'] ?? '');
    $subtitle = sanitize($_POST['subtitle'] ?? '');
    $slug     = strtolower(trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($title)), '-'));
    $desc     = sanitize($_POST['description'] ?? '');
    $longDesc = sanitize($_POST['long_desc'] ?? '');
    $emoji    = $_POST['emoji'] ?? '🚀';
    $gradient = sanitize($_POST['gradient'] ?? '');
    $liveUrl  = sanitize($_POST['live_url'] ?? '');
    $githubUrl= sanitize($_POST['github_url'] ?? '');
    $status   = $_POST['status'] ?? 'completed';
    $featured = isset($_POST['is_featured']) ? 1 : 0;
    $year     = (int)($_POST['year'] ?? date('Y'));
    $duration = sanitize($_POST['duration'] ?? '');
    $role     = sanitize($_POST['role'] ?? '');
    $sortOrder= (int)($_POST['sort_order'] ?? 0);

    if ($id > 0) {
        // Update
        db()->execute(
            "UPDATE projects SET
                title=?, subtitle=?, slug=?, description=?, long_desc=?,
                emoji=?, gradient=?, live_url=?, github_url=?,
                status=?, is_featured=?, year=?, duration=?, role=?, sort_order=?
             WHERE id=?",
            [$title,$subtitle,$slug,$desc,$longDesc,
             $emoji,$gradient,$liveUrl,$githubUrl,
             $status,$featured,$year,$duration,$role,$sortOrder,$id]
        );
        header('Location: projects.php?updated=1');
    } else {
        // Insert
        db()->insert(
            "INSERT INTO projects
                (title,subtitle,slug,description,long_desc,
                 emoji,gradient,live_url,github_url,
                 status,is_featured,year,duration,role,sort_order)
             VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
            [$title,$subtitle,$slug,$desc,$longDesc,
             $emoji,$gradient,$liveUrl,$githubUrl,
             $status,$featured,$year,$duration,$role,$sortOrder]
        );
        $newId = db()->getConnection()->lastInsertId();

        // Save technologies
        if (!empty($_POST['tech_names'])) {
            $techNames  = $_POST['tech_names'];
            $techIcons  = $_POST['tech_icons']  ?? [];
            $techColors = $_POST['tech_colors'] ?? [];
            foreach ($techNames as $i => $name) {
                if (trim($name)) {
                    db()->insert(
                        "INSERT INTO project_technologies (project_id,name,icon,color)
                         VALUES (?,?,?,?)",
                        [$newId, sanitize($name),
                         sanitize($techIcons[$i] ?? ''),
                         sanitize($techColors[$i] ?? '#6366f1')]
                    );
                }
            }
        }

        // Save features
        if (!empty($_POST['features'])) {
            foreach ($_POST['features'] as $i => $feat) {
                if (trim($feat)) {
                    db()->insert(
                        "INSERT INTO project_features (project_id,feature,sort_order)
                         VALUES (?,?,?)",
                        [$newId, sanitize($feat), $i+1]
                    );
                }
            }
        }

        header('Location: projects.php?added=1');
    }
    exit;
}

// ── Handle technology & feature updates for existing projects ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_tech'])) {
    $pid = (int)$_POST['project_id'];

    // Delete old → re-insert
    db()->execute("DELETE FROM project_technologies WHERE project_id=?", [$pid]);
    db()->execute("DELETE FROM project_features WHERE project_id=?", [$pid]);

    if (!empty($_POST['tech_names'])) {
        $techNames  = $_POST['tech_names'];
        $techIcons  = $_POST['tech_icons']  ?? [];
        $techColors = $_POST['tech_colors'] ?? [];
        foreach ($techNames as $i => $name) {
            if (trim($name)) {
                db()->insert(
                    "INSERT INTO project_technologies (project_id,name,icon,color)
                     VALUES (?,?,?,?)",
                    [$pid, sanitize($name),
                     sanitize($techIcons[$i] ?? ''),
                     sanitize($techColors[$i] ?? '#6366f1')]
                );
            }
        }
    }

    if (!empty($_POST['features'])) {
        foreach ($_POST['features'] as $i => $feat) {
            if (trim($feat)) {
                db()->insert(
                    "INSERT INTO project_features (project_id,feature,sort_order)
                     VALUES (?,?,?)",
                    [$pid, sanitize($feat), $i+1]
                );
            }
        }
    }

    header("Location: projects.php?updated=1");
    exit;
}

// ── Fetch all projects ──
$projects = getAllProjects();
$totalProjects  = count($projects);
$featuredCount  = count(array_filter($projects, fn($p) => $p['is_featured']));
$liveCount      = count(array_filter($projects, fn($p) => $p['status'] === 'live'));

// ── Edit mode ──
$editProject = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    foreach ($projects as $p) {
        if ($p['id'] === $editId) {
            $editProject = $p;
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects | Azizi Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Poppins',sans-serif; background:#0f172a; color:#e2e8f0; }
        .admin-layout { display:flex; min-height:100vh; }
        .main-content { margin-left:260px; flex:1; padding:2rem; }

        .gradient-text {
            background:linear-gradient(135deg,#6366f1,#8b5cf6);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
            background-clip:text;
        }

        /* ── Topbar ── */
        .topbar {
            display:flex; justify-content:space-between; align-items:center;
            margin-bottom:1.75rem; padding-bottom:1.25rem;
            border-bottom:1px solid #334155; flex-wrap:wrap; gap:1rem;
        }

        /* ── Stats ── */
        .stats-row {
            display:grid; grid-template-columns:repeat(3,1fr);
            gap:1rem; margin-bottom:2rem;
        }

        .mini-stat {
            background:#1e293b; border:1px solid #334155;
            border-radius:16px; padding:1.25rem;
            position:relative; overflow:hidden;
            transition:all 0.3s ease;
        }

        .mini-stat::before {
            content:'';
            position:absolute; top:0; left:0; right:0;
            height:3px;
        }

        .mini-stat:nth-child(1)::before { background:linear-gradient(90deg,#6366f1,#8b5cf6); }
        .mini-stat:nth-child(2)::before { background:linear-gradient(90deg,#22c55e,#10b981); }
        .mini-stat:nth-child(3)::before { background:linear-gradient(90deg,#f59e0b,#eab308); }

        .mini-stat:hover { transform:translateY(-3px); box-shadow:0 8px 24px rgba(0,0,0,0.3); }

        .mini-stat-icon {
            width:42px; height:42px; border-radius:12px;
            display:flex; align-items:center; justify-content:center;
            font-size:1rem; margin-bottom:0.75rem;
        }

        .mini-stat-num {
            font-size:1.8rem; font-weight:800;
            background:linear-gradient(135deg,#6366f1,#8b5cf6);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
            line-height:1;
        }

        .mini-stat-label { font-size:0.78rem; color:#64748b; margin-top:0.25rem; font-weight:500; }

        /* ── Project Cards Grid ── */
        .projects-grid {
            display:grid;
            grid-template-columns:repeat(auto-fill, minmax(360px, 1fr));
            gap:1.5rem;
            margin-bottom:2rem;
        }

        .project-admin-card {
            background:#1e293b;
            border:1px solid #334155;
            border-radius:22px;
            overflow:hidden;
            transition:all 0.35s cubic-bezier(0.4,0,0.2,1);
            position:relative;
        }

        .project-admin-card::before {
            content:'';
            position:absolute; top:0; left:0; right:0;
            height:3px;
            background:linear-gradient(90deg,#6366f1,#8b5cf6);
            opacity:0;
            transition:opacity 0.3s ease;
        }

        .project-admin-card:hover::before { opacity:1; }

        .project-admin-card:hover {
            transform:translateY(-6px);
            box-shadow:0 20px 50px rgba(99,102,241,0.15);
            border-color:rgba(99,102,241,0.3);
        }

        /* Card header/banner */
        .card-banner {
            height:140px;
            position:relative;
            overflow:hidden;
            display:flex;
            align-items:center;
            justify-content:center;
        }

        .card-banner::after {
            content:'';
            position:absolute; inset:0;
            background-image:
                linear-gradient(rgba(255,255,255,0.06) 1px,transparent 1px),
                linear-gradient(90deg,rgba(255,255,255,0.06) 1px,transparent 1px);
            background-size:20px 20px;
        }

        .card-banner-emoji {
            font-size:3.5rem;
            position:relative; z-index:1;
            filter:drop-shadow(0 8px 16px rgba(0,0,0,0.3));
            animation:floatEmoji 3s ease-in-out infinite;
        }

        @keyframes floatEmoji {
            0%,100% { transform:translateY(0) rotate(-3deg); }
            50%      { transform:translateY(-10px) rotate(3deg); }
        }

        .card-badges {
            position:absolute; top:0.75rem; left:0.75rem; right:0.75rem;
            display:flex; justify-content:space-between; align-items:flex-start;
            z-index:2;
        }

        .badge-pill {
            font-size:0.62rem; font-weight:700; padding:0.2rem 0.6rem;
            border-radius:50px; text-transform:uppercase; letter-spacing:0.04em;
            backdrop-filter:blur(8px);
        }

        .badge-live       { background:rgba(34,197,94,0.85); color:white; }
        .badge-dev        { background:rgba(251,191,36,0.85); color:#1e293b; }
        .badge-completed  { background:rgba(99,102,241,0.85); color:white; }
        .badge-archived   { background:rgba(100,116,139,0.7); color:white; }
        .badge-featured   { background:linear-gradient(135deg,#6366f1,#8b5cf6); color:white; }

        .card-body-admin { padding:1.5rem; }

        .card-title-admin {
            font-size:1.15rem; font-weight:700; margin-bottom:0.2rem;
            display:flex; align-items:center; gap:0.5rem;
        }

        .card-subtitle-admin {
            font-size:0.8rem; color:#6366f1; font-weight:500; margin-bottom:0.75rem;
        }

        .card-desc-admin {
            font-size:0.82rem; line-height:1.7; color:#94a3b8;
            margin-bottom:1rem;
            display:-webkit-box; -webkit-line-clamp:3;
            -webkit-box-orient:vertical; overflow:hidden;
        }

        /* Card meta */
        .card-meta {
            display:flex; flex-wrap:wrap; gap:0.5rem; margin-bottom:1rem;
        }

        .meta-pill {
            font-size:0.7rem; font-weight:600;
            padding:0.2rem 0.65rem; border-radius:50px;
            display:flex; align-items:center; gap:0.3rem;
            background:#0f172a; border:1px solid #334155; color:#94a3b8;
        }

        /* Tech tags in card */
        .card-tech-tags {
            display:flex; flex-wrap:wrap; gap:0.4rem; margin-bottom:1.25rem;
        }

        .tech-tag-mini {
            font-size:0.65rem; font-weight:600;
            padding:0.18rem 0.55rem; border-radius:50px;
            background:rgba(99,102,241,0.1); color:#a5b4fc;
            border:1px solid rgba(99,102,241,0.2);
        }

        /* Features mini-list */
        .features-mini {
            margin-bottom:1.25rem;
            padding:0.85rem;
            background:#0f172a;
            border:1px solid #334155;
            border-radius:12px;
        }

        .feature-mini-item {
            display:flex; align-items:flex-start; gap:0.4rem;
            font-size:0.78rem; color:#94a3b8; margin-bottom:0.3rem;
        }

        .feature-mini-item:last-child { margin-bottom:0; }

        .feature-mini-item i { color:#22c55e; margin-top:0.15rem; font-size:0.7rem; flex-shrink:0; }

        /* Card actions */
        .card-actions {
            display:flex; gap:0.5rem; padding-top:1rem;
            border-top:1px solid #334155;
        }

        .card-action-btn {
            flex:1; padding:0.65rem;
            border-radius:10px; border:none;
            font-size:0.8rem; font-weight:600;
            cursor:pointer; font-family:'Poppins',sans-serif;
            transition:all 0.25s ease;
            display:flex; align-items:center; justify-content:center; gap:0.4rem;
            text-decoration:none;
        }

        .btn-edit {
            background:rgba(99,102,241,0.12); color:#a5b4fc;
            border:1px solid rgba(99,102,241,0.2);
        }

        .btn-edit:hover { background:#6366f1; color:white; }

        .btn-view-live {
            background:rgba(34,197,94,0.1); color:#86efac;
            border:1px solid rgba(34,197,94,0.2);
        }

        .btn-view-live:hover { background:#22c55e; color:white; }

        .btn-delete {
            background:rgba(239,68,68,0.1); color:#fca5a5;
            border:1px solid rgba(239,68,68,0.2);
        }

        .btn-delete:hover { background:#ef4444; color:white; }

        .btn-tech {
            background:rgba(168,85,247,0.1); color:#c4b5fd;
            border:1px solid rgba(168,85,247,0.2);
        }

        .btn-tech:hover { background:#a855f7; color:white; }

        /* ── Add/Edit Button ── */
        .add-btn {
            display:inline-flex; align-items:center; gap:0.5rem;
            padding:0.7rem 1.5rem;
            background:linear-gradient(135deg,#6366f1,#8b5cf6);
            color:white; border-radius:50px; text-decoration:none;
            font-weight:600; font-size:0.88rem;
            transition:all 0.3s ease; border:none;
            cursor:pointer; font-family:'Poppins',sans-serif;
        }

        .add-btn:hover {
            transform:translateY(-2px);
            box-shadow:0 8px 24px rgba(99,102,241,0.5);
        }

        /* ── Modal Overlay ── */
        .modal-overlay {
            position:fixed; inset:0; z-index:9998;
            background:rgba(0,0,0,0.75);
            backdrop-filter:blur(6px);
            display:none; align-items:center; justify-content:center;
            padding:2rem;
        }

        .modal-overlay.open { display:flex; }

        .modal-card {
            width:100%; max-width:750px;
            max-height:90vh; overflow-y:auto;
            background:#1e293b; border:1px solid #334155;
            border-radius:24px; box-shadow:0 25px 80px rgba(0,0,0,0.5);
            animation:modalIn 0.35s cubic-bezier(0.34,1.56,0.64,1);
        }

        @keyframes modalIn {
            from { opacity:0; transform:scale(0.9) translateY(20px); }
            to   { opacity:1; transform:scale(1) translateY(0); }
        }

        .modal-header {
            padding:1.5rem 2rem;
            border-bottom:1px solid #334155;
            display:flex; align-items:center; justify-content:space-between;
        }

        .modal-close {
            width:36px; height:36px; border-radius:50%;
            background:rgba(239,68,68,0.12); border:none;
            color:#fca5a5; font-size:0.9rem; cursor:pointer;
            transition:all 0.2s ease;
            display:flex; align-items:center; justify-content:center;
        }

        .modal-close:hover { background:#ef4444; color:white; transform:scale(1.1); }

        .modal-body { padding:2rem; }

        /* ── Form styles ── */
        .form-row { display:grid; grid-template-columns:1fr 1fr; gap:1rem; }
        .form-row-3 { display:grid; grid-template-columns:1fr 1fr 1fr; gap:1rem; }

        .form-group { margin-bottom:1.25rem; }

        .form-label {
            display:block; font-size:0.78rem; font-weight:600;
            color:#6366f1; margin-bottom:0.4rem; letter-spacing:0.03em;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width:100%; padding:0.75rem 1rem;
            background:#0f172a; border:1.5px solid #334155;
            border-radius:12px; color:#e2e8f0;
            font-size:0.85rem; font-family:'Poppins',sans-serif;
            outline:none; transition:all 0.3s ease;
        }

        .form-input::placeholder,
        .form-textarea::placeholder { color:#475569; }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            border-color:#6366f1;
            box-shadow:0 0 0 3px rgba(99,102,241,0.15);
        }

        .form-textarea { resize:vertical; min-height:100px; }
        .form-select { cursor:pointer; appearance:none; }

        .form-checkbox {
            display:flex; align-items:center; gap:0.5rem;
            font-size:0.85rem; cursor:pointer; color:#94a3b8;
        }

        .form-checkbox input { accent-color:#6366f1; width:16px; height:16px; cursor:pointer; }

        /* Dynamic fields container */
        .dynamic-fields {
            background:#0f172a; border:1px solid #334155;
            border-radius:14px; padding:1rem; margin-bottom:1rem;
        }

        .dynamic-field-row {
            display:flex; gap:0.5rem; margin-bottom:0.5rem;
            align-items:center;
        }

        .dynamic-field-row input {
            flex:1; padding:0.6rem 0.85rem;
            background:#1e293b; border:1px solid #334155;
            border-radius:10px; color:#e2e8f0;
            font-size:0.82rem; font-family:'Poppins',sans-serif;
            outline:none; transition:border 0.2s;
        }

        .dynamic-field-row input:focus { border-color:#6366f1; }

        .remove-field-btn {
            width:30px; height:30px; border-radius:8px;
            background:rgba(239,68,68,0.12); color:#ef4444;
            border:none; cursor:pointer; font-size:0.75rem;
            display:flex; align-items:center; justify-content:center;
            transition:all 0.2s ease; flex-shrink:0;
        }

        .remove-field-btn:hover { background:#ef4444; color:white; }

        .add-field-btn {
            display:inline-flex; align-items:center; gap:0.4rem;
            padding:0.45rem 0.9rem; border-radius:50px;
            background:rgba(99,102,241,0.1); color:#a5b4fc;
            border:1px solid rgba(99,102,241,0.2);
            font-size:0.78rem; font-weight:600;
            cursor:pointer; font-family:'Poppins',sans-serif;
            transition:all 0.2s ease; margin-top:0.5rem;
        }

        .add-field-btn:hover { background:#6366f1; color:white; border-color:transparent; }

        /* Submit */
        .submit-project-btn {
            width:100%; padding:1rem;
            background:linear-gradient(135deg,#6366f1,#8b5cf6);
            color:white; border:none; border-radius:14px;
            font-size:0.95rem; font-weight:700;
            font-family:'Poppins',sans-serif;
            cursor:pointer; transition:all 0.3s ease;
            display:flex; align-items:center; justify-content:center; gap:0.5rem;
        }

        .submit-project-btn:hover {
            transform:translateY(-2px);
            box-shadow:0 10px 28px rgba(99,102,241,0.5);
        }

        /* ── Toast ── */
        .toast {
            position:fixed; top:1.5rem; right:1.5rem; z-index:9999;
            padding:0.85rem 1.25rem; border-radius:14px;
            font-size:0.85rem; font-weight:500;
            display:flex; align-items:center; gap:0.65rem;
            animation:toastIn 0.4s cubic-bezier(0.34,1.56,0.64,1);
            box-shadow:0 8px 24px rgba(0,0,0,0.3);
        }

        @keyframes toastIn {
            from { opacity:0; transform:translateX(30px); }
            to   { opacity:1; transform:translateX(0); }
        }

        .toast-success { background:#1a2e1a; border:1px solid rgba(34,197,94,0.3); color:#86efac; }
        .toast-error   { background:#2e1a1a; border:1px solid rgba(239,68,68,0.3); color:#fca5a5; }

        /* ── Empty state ── */
        .empty-state {
            text-align:center; padding:4rem 2rem;
            background:#1e293b; border:1px solid #334155;
            border-radius:20px;
        }

        /* ── Gradient preview ── */
        .gradient-preview {
            width:100%; height:40px;
            border-radius:10px; margin-top:0.5rem;
            border:1px solid #334155;
        }

        /* ── Scrollbar ── */
        ::-webkit-scrollbar { width:6px; }
        ::-webkit-scrollbar-track { background:transparent; }
        ::-webkit-scrollbar-thumb {
            background:linear-gradient(180deg,#6366f1,#8b5cf6);
            border-radius:50px;
        }
    </style>
</head>
<body>
<div class="admin-layout">

    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">

        <!-- Toasts -->
        <?php if (isset($_GET['deleted'])): ?>
            <div class="toast toast-success" id="toast">
                <i class="fas fa-trash-alt"></i> Project deleted successfully.
            </div>
        <?php elseif (isset($_GET['updated'])): ?>
            <div class="toast toast-success" id="toast">
                <i class="fas fa-check-circle"></i> Project updated successfully.
            </div>
        <?php elseif (isset($_GET['added'])): ?>
            <div class="toast toast-success" id="toast">
                <i class="fas fa-plus-circle"></i> New project added successfully!
            </div>
        <?php endif; ?>

        <!-- Topbar -->
        <div class="topbar">
            <div>
                <p style="font-size:0.78rem;color:#64748b;margin-bottom:0.2rem;">
                    Manage Portfolio
                </p>
                <h1 style="font-size:1.5rem;font-weight:800;">
                    <span class="gradient-text">Projects</span>
                    <span style="font-size:1rem;color:#64748b;font-weight:400;margin-left:0.5rem;">
                        (<?= $totalProjects ?>)
                    </span>
                </h1>
            </div>
            <button class="add-btn" onclick="openModal()">
                <i class="fas fa-plus"></i>
                Add New Project
            </button>
        </div>

        <!-- Stats Row -->
        <div class="stats-row">
            <div class="mini-stat">
                <div class="mini-stat-icon"
                     style="background:linear-gradient(135deg,rgba(99,102,241,0.2),rgba(139,92,246,0.2));color:#6366f1;">
                    <i class="fas fa-code"></i>
                </div>
                <div class="mini-stat-num"><?= $totalProjects ?></div>
                <div class="mini-stat-label">Total Projects</div>
            </div>
            <div class="mini-stat">
                <div class="mini-stat-icon"
                     style="background:rgba(34,197,94,0.15);color:#22c55e;">
                    <i class="fas fa-globe"></i>
                </div>
                <div class="mini-stat-num" style="background:linear-gradient(135deg,#22c55e,#10b981);-webkit-background-clip:text;">
                    <?= $liveCount ?>
                </div>
                <div class="mini-stat-label">Live Projects</div>
            </div>
            <div class="mini-stat">
                <div class="mini-stat-icon"
                     style="background:rgba(245,158,11,0.15);color:#f59e0b;">
                    <i class="fas fa-star"></i>
                </div>
                <div class="mini-stat-num" style="background:linear-gradient(135deg,#f59e0b,#eab308);-webkit-background-clip:text;">
                    <?= $featuredCount ?>
                </div>
                <div class="mini-stat-label">Featured</div>
            </div>
        </div>

        <!-- Projects Grid -->
        <?php if (empty($projects)): ?>
            <div class="empty-state">
                <div style="font-size:3rem;margin-bottom:1rem;opacity:0.4;">📁</div>
                <p style="font-size:1.1rem;font-weight:600;margin-bottom:0.5rem;">
                    No projects yet
                </p>
                <p style="font-size:0.85rem;color:#64748b;margin-bottom:1.5rem;">
                    Add your first project to display on your portfolio.
                </p>
                <button class="add-btn" onclick="openModal()">
                    <i class="fas fa-plus"></i> Add Project
                </button>
            </div>
        <?php else: ?>
            <div class="projects-grid">
                <?php foreach ($projects as $p): ?>
                    <div class="project-admin-card">

                        <!-- Banner -->
                        <div class="card-banner"
                             style="background:<?= $p['gradient'] ?: 'linear-gradient(135deg,#6366f1,#8b5cf6)' ?>;">

                            <!-- Badges -->
                            <div class="card-badges">
                                <span class="badge-pill badge-<?= $p['status'] ?>">
                                    ● <?= ucfirst($p['status']) ?>
                                </span>
                                <?php if ($p['is_featured']): ?>
                                    <span class="badge-pill badge-featured">
                                        <i class="fas fa-star" style="font-size:0.55rem;margin-right:2px;"></i>
                                        Featured
                                    </span>
                                <?php endif; ?>
                            </div>

                            <!-- Decorative circles -->
                            <div style="position:absolute;top:-30px;right:-30px;width:100px;height:100px;border-radius:50%;background:rgba(255,255,255,0.08);"></div>
                            <div style="position:absolute;bottom:-20px;left:-20px;width:70px;height:70px;border-radius:50%;background:rgba(255,255,255,0.06);"></div>

                            <!-- Emoji -->
                            <div class="card-banner-emoji"><?= $p['emoji'] ?></div>
                        </div>

                        <!-- Body -->
                        <div class="card-body-admin">

                            <div class="card-title-admin"><?= htmlspecialchars($p['title']) ?></div>
                            <div class="card-subtitle-admin"><?= htmlspecialchars($p['subtitle'] ?? '') ?></div>

                            <div class="card-desc-admin"><?= htmlspecialchars($p['description']) ?></div>

                            <!-- Meta -->
                            <div class="card-meta">
                                <?php if ($p['year']): ?>
                                    <span class="meta-pill">
                                        <i class="fas fa-calendar" style="font-size:0.6rem;color:#6366f1;"></i>
                                        <?= $p['year'] ?>
                                    </span>
                                <?php endif; ?>
                                <?php if ($p['duration']): ?>
                                    <span class="meta-pill">
                                        <i class="fas fa-clock" style="font-size:0.6rem;color:#f59e0b;"></i>
                                        <?= htmlspecialchars($p['duration']) ?>
                                    </span>
                                <?php endif; ?>
                                <?php if ($p['role']): ?>
                                    <span class="meta-pill">
                                        <i class="fas fa-user" style="font-size:0.6rem;color:#22c55e;"></i>
                                        <?= htmlspecialchars($p['role']) ?>
                                    </span>
                                <?php endif; ?>
                                <span class="meta-pill">
                                    <i class="fas fa-sort" style="font-size:0.6rem;color:#a855f7;"></i>
                                    Order: <?= $p['sort_order'] ?>
                                </span>
                            </div>

                            <!-- Technologies -->
                            <?php if (!empty($p['technologies'])): ?>
                                <div class="card-tech-tags">
                                    <?php foreach ($p['technologies'] as $t): ?>
                                        <span class="tech-tag-mini" style="color:<?= $t['color'] ?>; border-color:<?= $t['color'] ?>33;">
                                            <i class="<?= $t['icon'] ?>" style="margin-right:2px;"></i>
                                            <?= htmlspecialchars($t['name']) ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <!-- Features -->
                            <?php if (!empty($p['features'])): ?>
                                <div class="features-mini">
                                    <p style="font-size:0.68rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:0.5rem;">
                                        Features (<?= count($p['features']) ?>)
                                    </p>
                                    <?php foreach (array_slice($p['features'], 0, 4) as $feat): ?>
                                        <div class="feature-mini-item">
                                            <i class="fas fa-check-circle"></i>
                                            <?= htmlspecialchars($feat['feature']) ?>
                                        </div>
                                    <?php endforeach; ?>
                                    <?php if (count($p['features']) > 4): ?>
                                        <p style="font-size:0.72rem;color:#6366f1;margin-top:0.4rem;">
                                            +<?= count($p['features'])-4 ?> more features
                                        </p>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <!-- Actions -->
                            <div class="card-actions">
                                <a href="?edit=<?= $p['id'] ?>#editSection"
                                   class="card-action-btn btn-edit">
                                    <i class="fas fa-pen"></i> Edit
                                </a>

                                <button class="card-action-btn btn-tech"
                                        onclick="openTechModal(<?= $p['id'] ?>)">
                                    <i class="fas fa-cogs"></i> Tech
                                </button>

                                <?php if ($p['github_url']): ?>
                                    <a href="<?= $p['github_url'] ?>" target="_blank"
                                       class="card-action-btn btn-view-live">
                                        <i class="fab fa-github"></i>
                                    </a>
                                <?php endif; ?>

                                <form method="POST" style="flex:1;display:contents;"
                                      onsubmit="return confirm('Delete &quot;<?= htmlspecialchars($p['title']) ?>&quot;? This cannot be undone!')">
                                    <input type="hidden" name="delete_id" value="<?= $p['id'] ?>">
                                    <button type="submit" class="card-action-btn btn-delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- ===== EDIT FORM (inline, visible when ?edit=ID) ===== -->
        <?php if ($editProject): ?>
            <div id="editSection" style="
                background:#1e293b; border:1px solid #334155;
                border-radius:24px; padding:2rem; margin-bottom:2rem;
                scroll-margin-top:2rem;
            ">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;">
                    <h2 style="font-size:1.2rem;font-weight:700;">
                        <i class="fas fa-pen" style="color:#6366f1;margin-right:0.4rem;"></i>
                        Edit: <span class="gradient-text"><?= htmlspecialchars($editProject['title']) ?></span>
                    </h2>
                    <a href="projects.php"
                       style="color:#fca5a5;font-size:0.85rem;text-decoration:none;font-weight:600;">
                        ✕ Cancel
                    </a>
                </div>

                <form method="POST">
                    <input type="hidden" name="save_project" value="1">
                    <input type="hidden" name="project_id" value="<?= $editProject['id'] ?>">

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Title *</label>
                            <input type="text" name="title" class="form-input"
                                   value="<?= htmlspecialchars($editProject['title']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Subtitle</label>
                            <input type="text" name="subtitle" class="form-input"
                                   value="<?= htmlspecialchars($editProject['subtitle'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Description *</label>
                        <textarea name="description" class="form-textarea" required
                        ><?= htmlspecialchars($editProject['description']) ?></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Long Description</label>
                        <textarea name="long_desc" class="form-textarea"
                        ><?= htmlspecialchars($editProject['long_desc'] ?? '') ?></textarea>
                    </div>

                    <div class="form-row-3">
                        <div class="form-group">
                            <label class="form-label">Emoji</label>
                            <input type="text" name="emoji" class="form-input"
                                   value="<?= $editProject['emoji'] ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Year</label>
                            <input type="number" name="year" class="form-input"
                                   value="<?= $editProject['year'] ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Duration</label>
                            <input type="text" name="duration" class="form-input"
                                   value="<?= htmlspecialchars($editProject['duration'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="form-row-3">
                        <div class="form-group">
                            <label class="form-label">Role</label>
                            <input type="text" name="role" class="form-input"
                                   value="<?= htmlspecialchars($editProject['role'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <?php foreach (['live','development','completed','archived'] as $s): ?>
                                    <option value="<?= $s ?>"
                                        <?= $editProject['status']===$s ? 'selected' : '' ?>>
                                        <?= ucfirst($s) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Sort Order</label>
                            <input type="number" name="sort_order" class="form-input"
                                   value="<?= $editProject['sort_order'] ?>">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Live URL</label>
                            <input type="url" name="live_url" class="form-input"
                                   value="<?= htmlspecialchars($editProject['live_url'] ?? '') ?>"
                                   placeholder="https://...">
                        </div>
                        <div class="form-group">
                            <label class="form-label">GitHub URL</label>
                            <input type="url" name="github_url" class="form-input"
                                   value="<?= htmlspecialchars($editProject['github_url'] ?? '') ?>"
                                   placeholder="https://github.com/...">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">CSS Gradient</label>
                        <input type="text" name="gradient" class="form-input" id="gradientEditInput"
                               value="<?= htmlspecialchars($editProject['gradient'] ?? '') ?>"
                               placeholder="linear-gradient(135deg, #667eea, #764ba2)"
                               oninput="updateGradientPreview('gradientEditInput','gradientEditPreview')">
                        <div class="gradient-preview" id="gradientEditPreview"
                             style="background:<?= $editProject['gradient'] ?: '#334155' ?>;"></div>
                    </div>

                    <div class="form-group">
                        <label class="form-checkbox">
                            <input type="checkbox" name="is_featured" value="1"
                                   <?= $editProject['is_featured'] ? 'checked' : '' ?>>
                            ⭐ Mark as Featured Project
                        </label>
                    </div>

                    <button type="submit" class="submit-project-btn">
                        <i class="fas fa-save"></i>
                        Update Project
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </main>
</div>

<!-- ===== ADD PROJECT MODAL ===== -->
<div class="modal-overlay" id="addModal">
    <div class="modal-card">
        <div class="modal-header">
            <h2 style="font-size:1.15rem;font-weight:700;display:flex;align-items:center;gap:0.5rem;">
                <i class="fas fa-plus-circle" style="color:#6366f1;"></i>
                Add New Project
            </h2>
            <button class="modal-close" onclick="closeModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="modal-body">
            <form method="POST">
                <input type="hidden" name="save_project" value="1">
                <input type="hidden" name="project_id" value="0">

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Project Title *</label>
                        <input type="text" name="title" class="form-input"
                               placeholder="e.g., Ketabtoon" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Subtitle</label>
                        <input type="text" name="subtitle" class="form-input"
                               placeholder="e.g., Online Book Platform">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Description *</label>
                    <textarea name="description" class="form-textarea"
                              placeholder="What does this project do?" required></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Long Description</label>
                    <textarea name="long_desc" class="form-textarea"
                              placeholder="Detailed technical description..."></textarea>
                </div>

                <div class="form-row-3">
                    <div class="form-group">
                        <label class="form-label">Emoji</label>
                        <input type="text" name="emoji" class="form-input" value="🚀" placeholder="📚">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Year</label>
                        <input type="number" name="year" class="form-input" value="<?= date('Y') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Duration</label>
                        <input type="text" name="duration" class="form-input" placeholder="e.g., 3 months">
                    </div>
                </div>

                <div class="form-row-3">
                    <div class="form-group">
                        <label class="form-label">Role</label>
                        <input type="text" name="role" class="form-input" value="Full-Stack Developer">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="live">Live</option>
                            <option value="development">Development</option>
                            <option value="completed" selected>Completed</option>
                            <option value="archived">Archived</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sort_order" class="form-input" value="0">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Live URL</label>
                        <input type="url" name="live_url" class="form-input" placeholder="https://...">
                    </div>
                    <div class="form-group">
                        <label class="form-label">GitHub URL</label>
                        <input type="url" name="github_url" class="form-input"
                               value="https://github.com/mehdiAzizi6367"
                               placeholder="https://github.com/...">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">CSS Gradient</label>
                    <input type="text" name="gradient" class="form-input" id="gradientAddInput"
                           placeholder="linear-gradient(135deg, #667eea, #764ba2)"
                           oninput="updateGradientPreview('gradientAddInput','gradientAddPreview')">
                    <div class="gradient-preview" id="gradientAddPreview" style="background:#334155;"></div>

                    <!-- Preset gradients -->
                    <div style="display:flex;gap:0.4rem;flex-wrap:wrap;margin-top:0.5rem;">
                        <?php
                        $presets = [
                            'linear-gradient(135deg,#667eea,#764ba2)',
                            'linear-gradient(135deg,#f093fb,#f5576c)',
                            'linear-gradient(135deg,#4facfe,#00f2fe)',
                            'linear-gradient(135deg,#43e97b,#38f9d7)',
                            'linear-gradient(135deg,#fa709a,#fee140)',
                            'linear-gradient(135deg,#a18cd1,#fbc2eb)',
                        ];
                        foreach ($presets as $g): ?>
                            <div onclick="
                                document.getElementById('gradientAddInput').value='<?= $g ?>';
                                document.getElementById('gradientAddPreview').style.background='<?= $g ?>';
                            "
                                 style="
                                     width:32px;height:32px;border-radius:8px;
                                     background:<?= $g ?>;cursor:pointer;
                                     border:2px solid transparent;
                                     transition:all 0.2s ease;
                                 "
                                 onmouseover="this.style.borderColor='white';this.style.transform='scale(1.15)'"
                                 onmouseout="this.style.borderColor='transparent';this.style.transform=''">
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-checkbox">
                        <input type="checkbox" name="is_featured" value="1" checked>
                        ⭐ Mark as Featured Project
                    </label>
                </div>

                <!-- Technologies -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-cogs" style="margin-right:0.3rem;"></i>
                        Technologies
                    </label>
                    <div class="dynamic-fields" id="techFieldsAdd">
                        <div class="dynamic-field-row">
                            <input type="text" name="tech_names[]" placeholder="Name (e.g. PHP)">
                            <input type="text" name="tech_icons[]" placeholder="Icon (e.g. fab fa-php)" style="max-width:180px;">
                            <input type="text" name="tech_colors[]" placeholder="#8892be" style="max-width:100px;">
                            <button type="button" class="remove-field-btn" onclick="this.parentElement.remove()">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <button type="button" class="add-field-btn"
                            onclick="addTechField('techFieldsAdd')">
                        <i class="fas fa-plus"></i> Add Technology
                    </button>
                </div>

                <!-- Features -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-list-check" style="margin-right:0.3rem;"></i>
                        Key Features
                    </label>
                    <div class="dynamic-fields" id="featFieldsAdd">
                        <div class="dynamic-field-row">
                            <input type="text" name="features[]" placeholder="Feature description...">
                            <button type="button" class="remove-field-btn" onclick="this.parentElement.remove()">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <button type="button" class="add-field-btn"
                            onclick="addFeatureField('featFieldsAdd')">
                        <i class="fas fa-plus"></i> Add Feature
                    </button>
                </div>

                <button type="submit" class="submit-project-btn">
                    <i class="fas fa-plus-circle"></i>
                    Add Project
                </button>
            </form>
        </div>
    </div>
</div>

<!-- ===== TECH/FEATURES EDIT MODAL ===== -->
<div class="modal-overlay" id="techModal">
    <div class="modal-card" style="max-width:600px;">
        <div class="modal-header">
            <h2 style="font-size:1.1rem;font-weight:700;display:flex;align-items:center;gap:0.5rem;">
                <i class="fas fa-cogs" style="color:#a855f7;"></i>
                Update Tech & Features
            </h2>
            <button class="modal-close" onclick="closeTechModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="modal-body">
            <form method="POST" id="techForm">
                <input type="hidden" name="update_tech" value="1">
                <input type="hidden" name="project_id" value="" id="techProjectId">

                <!-- Technologies -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-code" style="margin-right:0.3rem;"></i>
                        Technologies
                    </label>
                    <div class="dynamic-fields" id="techFieldsEdit"></div>
                    <button type="button" class="add-field-btn"
                            onclick="addTechField('techFieldsEdit')">
                        <i class="fas fa-plus"></i> Add Technology
                    </button>
                </div>

                <!-- Features -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-list-check" style="margin-right:0.3rem;"></i>
                        Features
                    </label>
                    <div class="dynamic-fields" id="featFieldsEdit"></div>
                    <button type="button" class="add-field-btn"
                            onclick="addFeatureField('featFieldsEdit')">
                        <i class="fas fa-plus"></i> Add Feature
                    </button>
                </div>

                <button type="submit" class="submit-project-btn" style="background:linear-gradient(135deg,#a855f7,#8b5cf6);">
                    <i class="fas fa-save"></i>
                    Update Tech & Features
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    // ===== Projects data for tech modal =====
    const projectsData = <?= json_encode(
        array_map(fn($p) => [
            'id'           => $p['id'],
            'title'        => $p['title'],
            'technologies' => $p['technologies'],
            'features'     => $p['features'],
        ], $projects)
    ) ?>;

    // ===== MODAL: Add Project =====
    function openModal() {
        document.getElementById('addModal').classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        document.getElementById('addModal').classList.remove('open');
        document.body.style.overflow = '';
    }

    // ===== MODAL: Tech & Features =====
    function openTechModal(projectId) {
        const project = projectsData.find(p => p.id === projectId);
        if (!project) return;

        document.getElementById('techProjectId').value = projectId;

        // Populate technologies
        const techContainer = document.getElementById('techFieldsEdit');
        techContainer.innerHTML = '';
        if (project.technologies.length > 0) {
            project.technologies.forEach(t => {
                addTechField('techFieldsEdit', t.name, t.icon, t.color);
            });
        } else {
            addTechField('techFieldsEdit');
        }

        // Populate features
        const featContainer = document.getElementById('featFieldsEdit');
        featContainer.innerHTML = '';
        if (project.features.length > 0) {
            project.features.forEach(f => {
                addFeatureField('featFieldsEdit', f.feature);
            });
        } else {
            addFeatureField('featFieldsEdit');
        }

        document.getElementById('techModal').classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeTechModal() {
        document.getElementById('techModal').classList.remove('open');
        document.body.style.overflow = '';
    }

    // ===== ADD DYNAMIC FIELDS =====
    function addTechField(containerId, name='', icon='', color='') {
        const container = document.getElementById(containerId);
        const row = document.createElement('div');
        row.className = 'dynamic-field-row';
        row.innerHTML = `
            <input type="text" name="tech_names[]" placeholder="Name (e.g. PHP)" value="${escHTML(name)}">
            <input type="text" name="tech_icons[]" placeholder="Icon class" value="${escHTML(icon)}" style="max-width:180px;">
            <input type="text" name="tech_colors[]" placeholder="#color" value="${escHTML(color)}" style="max-width:100px;">
            <button type="button" class="remove-field-btn" onclick="this.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        `;
        container.appendChild(row);
    }

    function addFeatureField(containerId, value='') {
        const container = document.getElementById(containerId);
        const row = document.createElement('div');
        row.className = 'dynamic-field-row';
        row.innerHTML = `
            <input type="text" name="features[]" placeholder="Feature description..." value="${escHTML(value)}">
            <button type="button" class="remove-field-btn" onclick="this.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        `;
        container.appendChild(row);
    }

    function escHTML(str) {
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    // ===== GRADIENT PREVIEW =====
    function updateGradientPreview(inputId, previewId) {
        const val = document.getElementById(inputId).value;
        document.getElementById(previewId).style.background = val || '#334155';
    }

    // ===== CLOSE MODAL ON BACKDROP CLICK =====
    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.remove('open');
                document.body.style.overflow = '';
            }
        });
    });

    // ===== CLOSE ON ESCAPE =====
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
            closeModal();
            closeTechModal();
        }
    });

    // ===== AUTO-HIDE TOAST =====
    setTimeout(() => {
        const t = document.getElementById('toast');
        if (t) {
            t.style.opacity = '0';
            t.style.transition = 'opacity 0.4s ease';
            setTimeout(() => t.remove(), 400);
        }
    }, 3500);

    // ===== SCROLL TO EDIT SECTION =====
    <?php if ($editProject): ?>
        document.getElementById('editSection')?.scrollIntoView({ behavior:'smooth', block:'start' });
    <?php endif; ?>
</script>
</body>
</html>