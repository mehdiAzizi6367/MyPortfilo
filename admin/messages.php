<?php
require_once __DIR__ . '/includes/auth.php';

// ── Filter ──
$filter   = $_GET['filter'] ?? 'all';
$search   = sanitize($_GET['search'] ?? '');
$page     = max(1, (int)($_GET['page'] ?? 1));
$perPage  = 10;
$offset   = ($page - 1) * $perPage;

// ── Handle bulk actions ──
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $ids    = $_POST['ids'] ?? [];

    if (!empty($ids) && is_array($ids)) {
        $placeholders = implode(',', array_fill(0, count($ids), '?'));

        if ($action === 'delete') {
            db()->query(
                "DELETE FROM contacts WHERE id IN ($placeholders)",
                $ids
            );
            header('Location: messages.php?deleted=1');
            exit;
        }

        if (in_array($action, ['read','replied','archived','unread'])) {
            db()->query(
                "UPDATE contacts SET status=? WHERE id IN ($placeholders)",
                array_merge([$action], $ids)
            );
            header("Location: messages.php?updated=1");
            exit;
        }
    }
}

// ── Build WHERE ──
$where  = [];
$params = [];

if ($filter !== 'all') {
    $where[]  = "status = ?";
    $params[] = $filter;
}

if ($search) {
    $where[]  = "(name LIKE ? OR email LIKE ? OR message LIKE ?)";
    $s = "%$search%";
    $params[] = $s; $params[] = $s; $params[] = $s;
}

$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// ── Count ──
$total = db()->count(
    "SELECT COUNT(*) FROM contacts $whereSql",
    $params
);
$totalPages = ceil($total / $perPage);

// ── Fetch ──
$messages = db()->fetchAll(
    "SELECT * FROM contacts $whereSql
     ORDER BY created_at DESC
     LIMIT $perPage OFFSET $offset",
    $params
);

// ── Filter counts ──
$counts = [
    'all'      => db()->count("SELECT COUNT(*) FROM contacts"),
    'unread'   => db()->count("SELECT COUNT(*) FROM contacts WHERE status='unread'"),
    'read'     => db()->count("SELECT COUNT(*) FROM contacts WHERE status='read'"),
    'replied'  => db()->count("SELECT COUNT(*) FROM contacts WHERE status='replied'"),
    'archived' => db()->count("SELECT COUNT(*) FROM contacts WHERE status='archived'"),
];


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages | Azizi Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Poppins',sans-serif; background:#0f172a; color:#e2e8f0; }
        .admin-layout { display:flex; min-height:100vh; }
        .main-content { margin-left:260px; flex:1; padding:2rem; }

        .topbar {
            display:flex; justify-content:space-between; align-items:center;
            margin-bottom:1.75rem; padding-bottom:1.25rem;
            border-bottom:1px solid #334155;
        }

        .gradient-text {
            background:linear-gradient(135deg,#6366f1,#8b5cf6);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
            background-clip:text;
        }

        /* Filter pills */
        .filter-pills { display:flex; gap:0.5rem; flex-wrap:wrap; margin-bottom:1.5rem; }

        .filter-pill {
            display:inline-flex; align-items:center; gap:0.4rem;
            padding:0.45rem 1rem; border-radius:50px;
            font-size:0.8rem; font-weight:600;
            text-decoration:none; transition:all 0.25s ease;
            border:1.5px solid #334155; color:#94a3b8;
            background:transparent;
        }

        .filter-pill:hover { border-color:#6366f1; color:#a5b4fc; }
        .filter-pill.active {
            background:linear-gradient(135deg,#6366f1,#8b5cf6);
            border-color:transparent; color:white;
        }

        .filter-count {
            background:rgba(255,255,255,0.2);
            padding:0.05rem 0.45rem;
            border-radius:50px; font-size:0.68rem;
        }

        .filter-pill:not(.active) .filter-count {
            background:#334155; color:#64748b;
        }

        /* Search bar */
        .search-bar {
            display:flex; gap:0.75rem; margin-bottom:1.5rem; align-items:center;
        }

        .search-input-wrap { position:relative; flex:1; }

        .search-input {
            width:100%; padding:0.75rem 1rem 0.75rem 2.75rem;
            background:#1e293b; border:1.5px solid #334155;
            border-radius:14px; color:#e2e8f0;
            font-size:0.88rem; font-family:'Poppins',sans-serif;
            outline:none; transition:all 0.3s ease;
        }

        .search-input::placeholder { color:#475569; }
        .search-input:focus { border-color:#6366f1; box-shadow:0 0 0 3px rgba(99,102,241,0.15); }
        .search-icon { position:absolute; left:1rem; top:50%; transform:translateY(-50%); color:#475569; font-size:0.85rem; }

        /* Table */
        .msg-table { width:100%; border-collapse:collapse; }

        .msg-table th {
            text-align:left; padding:0.75rem 1rem;
            font-size:0.72rem; font-weight:700;
            color:#475569; text-transform:uppercase; letter-spacing:0.08em;
            border-bottom:1px solid #334155; background:#0f172a;
        }

        .msg-table th:first-child { border-radius:12px 0 0 0; padding-left:1.25rem; }
        .msg-table th:last-child  { border-radius:0 12px 0 0; }

        .msg-table td {
            padding:1rem; border-bottom:1px solid rgba(51,65,85,0.5);
            vertical-align:middle; font-size:0.85rem;
        }

        .msg-table tr:last-child td { border-bottom:none; }

        .msg-table tbody tr {
            transition:all 0.2s ease;
            cursor:pointer;
        }

        .msg-table tbody tr:hover { background:rgba(99,102,241,0.06); }

        .msg-table tbody tr.unread-row td:first-child {
            border-left:3px solid #ef4444;
        }

        /* Avatar */
        .table-avatar {
            width:38px; height:38px; border-radius:50%;
            background:linear-gradient(135deg,#6366f1,#8b5cf6);
            display:flex; align-items:center; justify-content:center;
            font-size:0.88rem; font-weight:700; color:white; flex-shrink:0;
        }

        /* Status badge */
        .status-badge {
            font-size:0.68rem; font-weight:700;
            padding:0.22rem 0.6rem; border-radius:50px;
            text-transform:uppercase; letter-spacing:0.04em;
            white-space:nowrap;
        }

        .badge-unread  { background:rgba(239,68,68,0.15); color:#fca5a5; border:1px solid rgba(239,68,68,0.2); }
        .badge-read    { background:rgba(99,102,241,0.12); color:#a5b4fc; border:1px solid rgba(99,102,241,0.2); }
        .badge-replied { background:rgba(34,197,94,0.12);  color:#86efac; border:1px solid rgba(34,197,94,0.2); }
        .badge-archived{ background:rgba(100,116,139,0.15);color:#94a3b8; border:1px solid rgba(100,116,139,0.2); }

        /* Action btn */
        .action-btn {
            display:inline-flex; align-items:center; justify-content:center;
            width:32px; height:32px; border-radius:9px;
            border:none; cursor:pointer; transition:all 0.2s ease;
            text-decoration:none; font-size:0.82rem;
        }

        .btn-view   { background:rgba(99,102,241,0.12); color:#6366f1; }
        .btn-delete { background:rgba(239,68,68,0.12);  color:#ef4444; }
        .action-btn:hover { transform:scale(1.12); }
        .btn-view:hover   { background:#6366f1; color:white; }
        .btn-delete:hover { background:#ef4444; color:white; }

        /* Checkbox */
        input[type="checkbox"] { accent-color:#6366f1; width:15px; height:15px; cursor:pointer; }

        /* Bulk action bar */
        .bulk-bar {
            display:none; /* shown via JS */
            align-items:center; gap:0.75rem;
            padding:0.85rem 1.25rem;
            background:rgba(99,102,241,0.1);
            border:1px solid rgba(99,102,241,0.25);
            border-radius:14px; margin-bottom:1rem;
            font-size:0.85rem;
        }

        .bulk-bar.show { display:flex; }

        .bulk-select {
            padding:0.4rem 0.85rem;
            background:#1e293b; border:1.5px solid #334155;
            border-radius:9px; color:#e2e8f0;
            font-size:0.82rem; font-family:'Poppins',sans-serif;
            outline:none; cursor:pointer;
        }

        .bulk-btn {
            padding:0.4rem 1rem; border-radius:9px;
            border:none; font-size:0.82rem; font-weight:600;
            cursor:pointer; font-family:'Poppins',sans-serif;
            transition:all 0.2s ease;
        }

        .bulk-btn-apply {
            background:linear-gradient(135deg,#6366f1,#8b5cf6); color:white;
        }

        .bulk-btn-delete { background:rgba(239,68,68,0.15); color:#fca5a5; }
        .bulk-btn-delete:hover { background:#ef4444; color:white; }

        /* Pagination */
        .pagination { display:flex; justify-content:center; gap:0.4rem; margin-top:1.5rem; }

        .page-btn {
            display:flex; align-items:center; justify-content:center;
            width:36px; height:36px; border-radius:10px;
            border:1.5px solid #334155; color:#94a3b8;
            text-decoration:none; font-size:0.82rem; font-weight:600;
            transition:all 0.2s ease;
        }

        .page-btn:hover { border-color:#6366f1; color:#6366f1; }

        .page-btn.active {
            background:linear-gradient(135deg,#6366f1,#8b5cf6);
            border-color:transparent; color:white;
        }

        /* Toasts */
        .toast {
            position:fixed; top:1.5rem; right:1.5rem; z-index:9999;
            padding:0.85rem 1.25rem;
            border-radius:14px; font-size:0.85rem; font-weight:500;
            display:flex; align-items:center; gap:0.65rem;
            animation:toastIn 0.4s cubic-bezier(0.34,1.56,0.64,1);
            box-shadow:0 8px 24px rgba(0,0,0,0.3);
        }

        @keyframes toastIn {
            from { opacity:0; transform:translateX(30px) scale(0.9); }
            to   { opacity:1; transform:translateX(0) scale(1); }
        }

        .toast-success { background:#1a2e1a; border:1px solid rgba(34,197,94,0.3); color:#86efac; }
        .toast-error   { background:#2e1a1a; border:1px solid rgba(239,68,68,0.3);  color:#fca5a5; }

        /* Empty state */
        .empty-state {
            text-align:center; padding:4rem 2rem;
        }

        .empty-icon {
            font-size:3rem; display:block; margin-bottom:1rem; opacity:0.4;
        }
    </style>
</head>
<body>
<div class="admin-layout">

    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">

        <!-- Topbar -->
        <div class="topbar">
            <div>
                <p style="font-size:0.78rem; color:#64748b; margin-bottom:0.2rem;">
                    Contact Form Submissions
                </p>
                <h1 style="font-size:1.5rem; font-weight:800;">
                    <span class="gradient-text">Messages</span>
                    <span style="font-size:1rem; color:#64748b; font-weight:400;
                                 margin-left:0.5rem;">
                        (<?= $total ?>)
                    </span>
                </h1>
            </div>
        </div>

        <!-- Toast notifications -->
        <?php if (isset($_GET['deleted'])): ?>
            <div class="toast toast-success" id="toast">
                <i class="fas fa-trash-alt"></i>
                Message(s) deleted successfully.
            </div>
        <?php elseif (isset($_GET['updated'])): ?>
            <div class="toast toast-success" id="toast">
                <i class="fas fa-check-circle"></i>
                Status updated successfully.
            </div>
        <?php endif; ?>

        <!-- Filter Pills -->
        <div class="filter-pills">
            <?php
            $filters = [
                'all'      => ['label'=>'All',      'icon'=>'fas fa-inbox'],
                'unread'   => ['label'=>'Unread',   'icon'=>'fas fa-envelope'],
                'read'     => ['label'=>'Read',     'icon'=>'fas fa-envelope-open'],
                'replied'  => ['label'=>'Replied',  'icon'=>'fas fa-reply'],
                'archived' => ['label'=>'Archived', 'icon'=>'fas fa-archive'],
            ];

            foreach ($filters as $key => $f): ?>
                <a href="?filter=<?= $key ?><?= $search ? '&search='.urlencode($search) : '' ?>"
                   class="filter-pill <?= $filter === $key ? 'active' : '' ?>">
                    <i class="<?= $f['icon'] ?>" style="font-size:0.75rem;"></i>
                    <?= $f['label'] ?>
                    <span class="filter-count"><?= $counts[$key] ?></span>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Search -->
        <form method="GET" action="">
            <input type="hidden" name="filter" value="<?= $filter ?>">
            <div class="search-bar">
                <div class="search-input-wrap">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text"
                           name="search"
                           class="search-input"
                           placeholder="Search by name, email or message..."
                           value="<?= htmlspecialchars($search) ?>">
                </div>
                <button type="submit" style="
                    padding:0.75rem 1.5rem;
                    background:linear-gradient(135deg,#6366f1,#8b5cf6);
                    color:white; border:none; border-radius:14px;
                    font-weight:600; font-size:0.88rem;
                    cursor:pointer; font-family:'Poppins',sans-serif;
                    transition:all 0.3s ease;
                ">
                    <i class="fas fa-search"></i> Search
                </button>
                <?php if ($search): ?>
                    <a href="?filter=<?= $filter ?>" style="
                        padding:0.75rem 1.2rem;
                        background:rgba(239,68,68,0.12);
                        color:#fca5a5; border-radius:14px;
                        text-decoration:none; font-size:0.88rem;
                        font-weight:600; display:flex; align-items:center; gap:0.4rem;
                    ">
                        <i class="fas fa-times"></i> Clear
                    </a>
                <?php endif; ?>
            </div>
        </form>

        <!-- Bulk Action Form -->
        <form method="POST" id="bulkForm">

            <!-- Bulk Bar -->
            <div class="bulk-bar" id="bulkBar">
                <i class="fas fa-check-square" style="color:#6366f1;"></i>
                <span id="selectedCount" style="font-weight:600; color:#a5b4fc;">
                    0 selected
                </span>
                <select name="action" class="bulk-select" id="bulkAction">
                    <option value="">Change status to...</option>
                    <option value="read">Mark as Read</option>
                    <option value="replied">Mark as Replied</option>
                    <option value="archived">Archive</option>
                    <option value="unread">Mark as Unread</option>
                </select>
                <button type="submit" class="bulk-btn bulk-btn-apply"
                        onclick="return confirmBulk()">
                    Apply
                </button>
                <button type="submit" name="action" value="delete"
                        class="bulk-btn bulk-btn-delete"
                        onclick="return confirm('Delete selected messages? This cannot be undone!')">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </div>

            <!-- Table Card -->
            <div style="
                background:#1e293b; border:1px solid #334155;
                border-radius:20px; overflow:hidden;
            ">
                <?php if (empty($messages)): ?>
                    <div class="empty-state">
                        <span class="empty-icon">📭</span>
                        <p style="font-size:1rem; font-weight:600; margin-bottom:0.5rem;">
                            No messages found
                        </p>
                        <p style="font-size:0.85rem; color:#64748b;">
                            <?= $search ? 'Try a different search term.' : 'No messages yet.' ?>
                        </p>
                    </div>
                <?php else: ?>
                    <table class="msg-table">
                        <thead>
                            <tr>
                                <th style="width:40px;">
                                    <input type="checkbox" id="selectAll"
                                           onchange="toggleAll(this)">
                                </th>
                                <th>Sender</th>
                                <th>Subject</th>
                                <th>Budget</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($messages as $msg):
                                $initial = strtoupper(substr($msg['name'], 0, 1));
                            ?>
                                <tr class="<?= $msg['status']==='unread' ? 'unread-row' : '' ?>"
                                    onclick="window.location='message-view.php?id=<?= $msg['id'] ?>'"
                                    style="position:relative;">

                                    <td onclick="event.stopPropagation()">
                                        <input type="checkbox"
                                               name="ids[]"
                                               value="<?= $msg['id'] ?>"
                                               class="row-check"
                                               onchange="updateBulkBar()">
                                    </td>

                                    <td>
                                        <div style="display:flex; align-items:center; gap:0.75rem;">
                                            <div class="table-avatar"><?= $initial ?></div>
                                            <div>
                                                <p style="font-weight:600; font-size:0.87rem; margin-bottom:0.1rem;">
                                                    <?= htmlspecialchars($msg['name']) ?>
                                                    <?php if ($msg['status']==='unread'): ?>
                                                        <span style="
                                                            display:inline-block;width:6px;height:6px;
                                                            border-radius:50%;background:#ef4444;
                                                            margin-left:3px;vertical-align:middle;
                                                        "></span>
                                                    <?php endif; ?>
                                                </p>
                                                <p style="font-size:0.75rem; color:#64748b;">
                                                    <?= htmlspecialchars($msg['email']) ?>
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <p style="font-size:0.85rem; font-weight:500;">
                                            <?= htmlspecialchars($msg['subject']) ?>
                                        </p>
                                        <p style="font-size:0.75rem; color:#64748b;">
                                            <?= htmlspecialchars(truncate($msg['message'], 45)) ?>
                                        </p>
                                    </td>

                                    <td>
                                        <?php if ($msg['budget']): ?>
                                            <span style="
                                                font-size:0.75rem;font-weight:600;
                                                padding:0.2rem 0.65rem;border-radius:50px;
                                                background:rgba(245,158,11,0.12);color:#fcd34d;
                                                border:1px solid rgba(245,158,11,0.2);
                                            "><?= htmlspecialchars($msg['budget']) ?></span>
                                        <?php else: ?>
                                            <span style="color:#475569;font-size:0.8rem;">—</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <span class="status-badge badge-<?= $msg['status'] ?>">
                                            <?= ucfirst($msg['status']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <p style="font-size:0.8rem;font-weight:500;">
                                            <?= timeAgo($msg['created_at']) ?>
                                        </p>
                                        <?php if ($msg['phone']): ?>
                                            <p style="font-size:0.72rem;color:#64748b;">
                                                <?= htmlspecialchars($msg['phone']) ?>
                                            </p>
                                        <?php endif; ?>
                                    </td>

                                    <td onclick="event.stopPropagation()">
                                        <div style="display:flex;gap:0.4rem;">
                                            <a href="message-view.php?id=<?= $msg['id'] ?>"
                                               class="action-btn btn-view"
                                               title="View Message">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <button type="submit"
                                                    name="action" value="delete"
                                                    class="action-btn btn-delete"
                                                    title="Delete"
                                                    onclick="
                                                        event.stopPropagation();
                                                        if(!confirm('Delete this message?')) return false;
                                                        document.querySelectorAll('.row-check').forEach(c=>c.checked=false);
                                                        this.closest('tr').querySelector('.row-check').checked=true;
                                                    ">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </form>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?filter=<?= $filter ?>&page=<?= $page-1 ?>&search=<?= urlencode($search) ?>"
                       class="page-btn">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?filter=<?= $filter ?>&page=<?= $i ?>&search=<?= urlencode($search) ?>"
                       class="page-btn <?= $i === $page ? 'active' : '' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="?filter=<?= $filter ?>&page=<?= $page+1 ?>&search=<?= urlencode($search) ?>"
                       class="page-btn">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>
</div>

<script>
    // Select all checkboxes
    function toggleAll(master) {
        document.querySelectorAll('.row-check').forEach(c => {
            c.checked = master.checked;
        });
        updateBulkBar();
    }

    // Update bulk bar
    function updateBulkBar() {
        const checked = document.querySelectorAll('.row-check:checked').length;
        const bar     = document.getElementById('bulkBar');
        const counter = document.getElementById('selectedCount');
        counter.textContent = checked + ' selected';
        bar.classList.toggle('show', checked > 0);
    }

    // Confirm bulk action
    function confirmBulk() {
        const action = document.getElementById('bulkAction').value;
        if (!action) {
            alert('Please select an action.');
            return false;
        }
        return true;
    }

    // Auto-hide toast
    setTimeout(() => {
        const toast = document.getElementById('toast');
        if (toast) {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(30px)';
            toast.style.transition = 'all 0.4s ease';
            setTimeout(() => toast.remove(), 400);
        }
    }, 3500);
</script>
</body>
</html>