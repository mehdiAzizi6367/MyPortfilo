<?php
/* ============================================================
   ADMIN DASHBOARD
   Myportfilo/admin/index.php
============================================================ */
require_once __DIR__ . '/includes/auth.php';

// ── Stats ──
$totalMessages   = db()->count("SELECT COUNT(*) FROM contacts");
$unreadMessages  = db()->count("SELECT COUNT(*) FROM contacts WHERE status='unread'");
$readMessages    = db()->count("SELECT COUNT(*) FROM contacts WHERE status='read'");
$repliedMessages = db()->count("SELECT COUNT(*) FROM contacts WHERE status='replied'");
$totalProjects   = db()->count("SELECT COUNT(*) FROM projects");

// ── Recent 5 messages ──
$recentMessages = db()->fetchAll(
    "SELECT * FROM contacts ORDER BY created_at DESC LIMIT 5"
);

// ── Last 7 days stats ──
$dailyStats = db()->fetchAll(
    "SELECT DATE(created_at) as date, COUNT(*) as total
     FROM contacts
     WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
     GROUP BY DATE(created_at)
     ORDER BY date ASC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Azizi Admin</title>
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

        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        .main-content {
            margin-left: 260px;
            flex: 1;
            padding: 2rem;
            min-height: 100vh;
        }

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

        /* ── Stats Grid ── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.25rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 20px;
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            cursor: default;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.3);
        }

        .stat-card-1::before { background: linear-gradient(90deg,#6366f1,#8b5cf6); }
        .stat-card-2::before { background: linear-gradient(90deg,#ef4444,#f97316); }
        .stat-card-3::before { background: linear-gradient(90deg,#22c55e,#10b981); }
        .stat-card-4::before { background: linear-gradient(90deg,#f59e0b,#eab308); }

        .stat-icon {
            width: 48px; height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            margin-bottom: 1rem;
        }

        .stat-num {
            font-size: 2.2rem;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 0.35rem;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-label {
            font-size: 0.8rem;
            color: #64748b;
            font-weight: 500;
        }

        .stat-badge {
            position: absolute;
            top: 1.25rem;
            right: 1.25rem;
            font-size: 0.7rem;
            font-weight: 600;
            padding: 0.2rem 0.6rem;
            border-radius: 50px;
        }

        /* ── Bottom Grid ── */
        .bottom-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr;
            gap: 1.5rem;
        }

        /* ── Glass Card ── */
        .glass-card {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 20px;
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
        }

        .glass-card-top {
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, #6366f1, #8b5cf6);
        }

        .card-title {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* ── Message Rows ── */
        .message-row {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.85rem;
            border-radius: 14px;
            margin-bottom: 0.5rem;
            transition: all 0.2s ease;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
        }

        .message-row:hover {
            background: rgba(99,102,241,0.08);
            transform: translateX(4px);
        }

        .msg-avatar {
            width: 40px; height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            font-weight: 700;
            color: white;
            flex-shrink: 0;
        }

        .msg-info { flex: 1; min-width: 0; }

        .msg-name {
            font-size: 0.88rem;
            font-weight: 600;
            margin-bottom: 0.1rem;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .msg-preview {
            font-size: 0.78rem;
            color: #64748b;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .msg-status {
            font-size: 0.65rem;
            font-weight: 700;
            padding: 0.18rem 0.55rem;
            border-radius: 50px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .status-unread  { background:rgba(239,68,68,0.15);  color:#fca5a5; }
        .status-read    { background:rgba(99,102,241,0.12); color:#a5b4fc; }
        .status-replied { background:rgba(34,197,94,0.12);  color:#86efac; }
        .status-archived{ background:rgba(100,116,139,0.15);color:#94a3b8; }

        /* ── Mini Chart ── */
        .chart-bar-wrap {
            display: flex;
            align-items: flex-end;
            gap: 0.5rem;
            height: 80px;
            margin-top: 1rem;
        }

        .chart-col {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.35rem;
        }

        .chart-bar {
            width: 100%;
            border-radius: 6px 6px 0 0;
            background: linear-gradient(180deg, #6366f1, #8b5cf6);
            min-height: 4px;
            position: relative;
            transition: height 0.3s ease;
        }

        .chart-bar:hover { opacity: 0.75; }

        /* ── Mini bars ── */
        .mini-bar-wrap {
            margin-bottom: 0.75rem;
        }

        .mini-bar-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.3rem;
            font-size: 0.8rem;
        }

        .mini-bar-track {
            height: 6px;
            border-radius: 50px;
            background: #334155;
            overflow: hidden;
        }

        .mini-bar-fill {
            height: 100%;
            border-radius: 50px;
            width: 0%;
            transition: width 1.5s cubic-bezier(0.4,0,0.2,1);
        }

        /* ── Alert badge ── */
        .alert-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1.1rem;
            background: rgba(239,68,68,0.15);
            border: 1px solid rgba(239,68,68,0.25);
            border-radius: 50px;
            color: #fca5a5;
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 600;
            animation: alertPulse 2s ease infinite;
        }

        @keyframes alertPulse {
            0%,100% { box-shadow: 0 0 0 0 rgba(239,68,68,0.3); }
            50%      { box-shadow: 0 0 0 6px rgba(239,68,68,0); }
        }

        /* ── Welcome Card ── */
        .welcome-card {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 20px;
            padding: 1.5rem 2rem;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
            position: relative;
            overflow: hidden;
        }

        .welcome-card::before {
            content: '';
            position: absolute;
            top: -40px; right: -40px;
            width: 150px; height: 150px;
            border-radius: 50%;
            background: rgba(255,255,255,0.08);
        }

        .welcome-card::after {
            content: '';
            position: absolute;
            bottom: -30px; left: 30%;
            width: 100px; height: 100px;
            border-radius: 50%;
            background: rgba(255,255,255,0.06);
        }

        /* ── Quick Links ── */
        .quick-links {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0.75rem;
            margin-bottom: 2rem;
        }

        .quick-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem 1.25rem;
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 16px;
            text-decoration: none;
            color: #94a3b8;
            transition: all 0.3s ease;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .quick-link:hover {
            border-color: #6366f1;
            color: #a5b4fc;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(99,102,241,0.2);
        }

        .quick-link-icon {
            width: 38px; height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            flex-shrink: 0;
            background: rgba(99,102,241,0.1);
            color: #6366f1;
        }

        /* ── Scrollbar ── */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #6366f1, #8b5cf6);
            border-radius: 50px;
        }
    </style>
</head>
<body>

<div class="admin-layout">

    <!-- Sidebar -->
    <?php include __DIR__ . '/includes/sidebar.php'; ?>

    <!-- Main Content -->
    <main class="main-content">

        <!-- Topbar -->
        <div class="topbar">
            <div>
                <p style="font-size:0.78rem; color:#64748b; margin-bottom:0.2rem;">
                    Welcome back 👋
                </p>
                <h1 style="font-size:1.5rem; font-weight:800;">
                    <span class="gradient-text">Dashboard</span>
                </h1>
            </div>
            <div style="display:flex; align-items:center; gap:1rem;">
                <!-- Live Clock -->
                <div style="font-size:0.82rem; color:#64748b; display:flex; align-items:center; gap:0.4rem;">
                    <i class="fas fa-clock" style="color:#6366f1;"></i>
                    <span id="liveTime"></span>
                </div>

                <!-- Unread alert -->
                <?php if ($unreadMessages > 0): ?>
                    <a href="messages.php?filter=unread" class="alert-badge">
                        <i class="fas fa-bell"></i>
                        <?= $unreadMessages ?> New
                    </a>
                <?php endif; ?>

                <!-- View site -->
                <a href="http://localhost/Myportfilo/index.php"
                   target="_blank"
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
                    <i class="fas fa-external-link-alt" style="font-size:0.75rem;"></i>
                    View Site
                </a>
            </div>
        </div>

        <!-- Welcome Banner -->
        <div class="welcome-card">
            <div style="position:relative; z-index:1;">
                <p style="font-size:0.8rem; color:rgba(255,255,255,0.7); margin-bottom:0.3rem;">
                    Good <?= (date('H') < 12) ? 'Morning' : ((date('H') < 17) ? 'Afternoon' : 'Evening') ?> 🌟
                </p>
                <h2 style="font-size:1.3rem; font-weight:800; color:white; margin-bottom:0.25rem;">
                    <?= htmlspecialchars($adminUser['full_name'] ?? 'Azizi Samim') ?>
                </h2>
                <p style="font-size:0.83rem; color:rgba(255,255,255,0.75);">
                    Here's what's happening with your portfolio today.
                </p>
            </div>
            <div style="position:relative; z-index:1; font-size:3rem;">
                🚀
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">

            <!-- Total Messages -->
            <div class="stat-card stat-card-1">
                <div class="stat-badge"
                     style="background:rgba(99,102,241,0.12); color:#a5b4fc;">
                    All Time
                </div>
                <div class="stat-icon"
                     style="background:linear-gradient(135deg,rgba(99,102,241,0.2),rgba(139,92,246,0.2)); color:#6366f1;">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="stat-num"><?= $totalMessages ?></div>
                <div class="stat-label">Total Messages</div>
            </div>

            <!-- Unread -->
            <div class="stat-card stat-card-2">
                <div class="stat-badge"
                     style="background:rgba(239,68,68,0.12); color:#fca5a5;">
                    Pending
                </div>
                <div class="stat-icon"
                     style="background:rgba(239,68,68,0.15); color:#ef4444;">
                    <i class="fas fa-envelope-open"></i>
                </div>
                <div class="stat-num"
                     style="background:linear-gradient(135deg,#ef4444,#f97316);
                            -webkit-background-clip:text;">
                    <?= $unreadMessages ?>
                </div>
                <div class="stat-label">Unread Messages</div>
            </div>

            <!-- Replied -->
            <div class="stat-card stat-card-3">
                <div class="stat-badge"
                     style="background:rgba(34,197,94,0.12); color:#86efac;">
                    Done
                </div>
                <div class="stat-icon"
                     style="background:rgba(34,197,94,0.15); color:#22c55e;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-num"
                     style="background:linear-gradient(135deg,#22c55e,#10b981);
                            -webkit-background-clip:text;">
                    <?= $repliedMessages ?>
                </div>
                <div class="stat-label">Replied</div>
            </div>

            <!-- Projects -->
            <div class="stat-card stat-card-4">
                <div class="stat-badge"
                     style="background:rgba(245,158,11,0.12); color:#fcd34d;">
                    Portfolio
                </div>
                <div class="stat-icon"
                     style="background:rgba(245,158,11,0.15); color:#f59e0b;">
                    <i class="fas fa-code"></i>
                </div>
                <div class="stat-num"
                     style="background:linear-gradient(135deg,#f59e0b,#eab308);
                            -webkit-background-clip:text;">
                    <?= $totalProjects ?>
                </div>
                <div class="stat-label">Total Projects</div>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="quick-links">
            <a href="messages.php" class="quick-link">
                <div class="quick-link-icon">
                    <i class="fas fa-inbox"></i>
                </div>
                <span>View Messages</span>
            </a>
            <a href="projects.php" class="quick-link">
                <div class="quick-link-icon" style="background:rgba(168,85,247,0.1); color:#a855f7;">
                    <i class="fas fa-code"></i>
                </div>
                <span>Manage Projects</span>
            </a>
            <a href="http://localhost/Myportfilo/index.php" target="_blank" class="quick-link">
                <div class="quick-link-icon" style="background:rgba(34,197,94,0.1); color:#22c55e;">
                    <i class="fas fa-globe"></i>
                </div>
                <span>View Portfolio</span>
            </a>
        </div>

        <!-- Bottom Grid -->
        <div class="bottom-grid">

            <!-- Recent Messages -->
            <div class="glass-card">
                <div class="glass-card-top"></div>

                <div class="card-title">
                    <i class="fas fa-inbox" style="color:#6366f1;"></i>
                    Recent Messages
                    <a href="messages.php"
                       style="margin-left:auto; font-size:0.75rem;
                              color:#6366f1; text-decoration:none; font-weight:500;">
                        View All →
                    </a>
                </div>

                <?php if (empty($recentMessages)): ?>
                    <div style="text-align:center; padding:2.5rem; color:#475569;">
                        <i class="fas fa-inbox"
                           style="font-size:2.5rem; margin-bottom:0.75rem; display:block; opacity:0.4;"></i>
                        <p style="font-size:0.88rem;">No messages yet</p>
                        <p style="font-size:0.78rem; margin-top:0.25rem; color:#334155;">
                            Messages from your contact form will appear here
                        </p>
                    </div>
                <?php else: ?>
                    <?php foreach ($recentMessages as $msg):
                        $initial = strtoupper(substr($msg['name'], 0, 1));
                        $preview = truncate($msg['message'], 50);
                        $ago     = timeAgo($msg['created_at']);
                    ?>
                        <a href="message-view.php?id=<?= $msg['id'] ?>"
                           class="message-row">
                            <div class="msg-avatar"><?= $initial ?></div>
                            <div class="msg-info">
                                <div class="msg-name">
                                    <?= htmlspecialchars($msg['name']) ?>
                                    <?php if ($msg['status'] === 'unread'): ?>
                                        <span style="
                                            display:inline-block;
                                            width:6px; height:6px;
                                            border-radius:50%; background:#ef4444;
                                            margin-left:4px; vertical-align:middle;
                                        "></span>
                                    <?php endif; ?>
                                </div>
                                <div class="msg-preview">
                                    <?= htmlspecialchars($preview) ?>
                                </div>
                            </div>
                            <div style="text-align:right; flex-shrink:0;">
                                <div style="font-size:0.72rem; color:#475569; margin-bottom:0.3rem;">
                                    <?= $ago ?>
                                </div>
                                <span class="msg-status status-<?= $msg['status'] ?>">
                                    <?= ucfirst($msg['status']) ?>
                                </span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Right Column -->
            <div style="display:flex; flex-direction:column; gap:1.5rem;">

                <!-- Message Stats -->
                <div class="glass-card">
                    <div class="glass-card-top"></div>
                    <div class="card-title">
                        <i class="fas fa-chart-pie" style="color:#6366f1;"></i>
                        Message Status
                    </div>

                    <?php
                    $breakdown = [
                        ['label'=>'Unread',  'val'=>$unreadMessages,  'color'=>'#ef4444'],
                        ['label'=>'Read',    'val'=>$readMessages,    'color'=>'#6366f1'],
                        ['label'=>'Replied', 'val'=>$repliedMessages, 'color'=>'#22c55e'],
                    ];
                    $total = max($totalMessages, 1);

                    foreach ($breakdown as $b):
                        $pct = round(($b['val'] / $total) * 100);
                    ?>
                        <div class="mini-bar-wrap">
                            <div class="mini-bar-row">
                                <span style="font-weight:500; color:#94a3b8;">
                                    <?= $b['label'] ?>
                                </span>
                                <span style="font-weight:700; color:<?= $b['color'] ?>;">
                                    <?= $b['val'] ?>
                                </span>
                            </div>
                            <div class="mini-bar-track">
                                <div class="mini-bar-fill"
                                     style="background:<?= $b['color'] ?>;"
                                     data-width="<?= $pct ?>">
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- 7-Day Activity -->
                <div class="glass-card">
                    <div class="glass-card-top"></div>
                    <div class="card-title">
                        <i class="fas fa-chart-bar" style="color:#6366f1;"></i>
                        7-Day Activity
                    </div>

                    <?php
                    $dayMap = [];
                    for ($i = 6; $i >= 0; $i--) {
                        $date = date('Y-m-d', strtotime("-$i days"));
                        $dayMap[$date] = 0;
                    }
                    foreach ($dailyStats as $ds) {
                        $dayMap[$ds['date']] = (int)$ds['total'];
                    }
                    $maxVal = max(max(array_values($dayMap)), 1);
                    ?>

                    <div class="chart-bar-wrap">
                        <?php foreach ($dayMap as $date => $val):
                            $heightPct = ($val / $maxVal) * 100;
                            $dayLabel  = date('D', strtotime($date));
                        ?>
                            <div class="chart-col">
                                <div class="chart-bar"
                                     style="
                                         height: <?= max($heightPct, 4) ?>%;
                                         opacity: <?= $val > 0 ? '1' : '0.2' ?>;
                                     "
                                     title="<?= $val ?> message(s) on <?= $date ?>">
                                </div>
                                <span style="font-size:0.6rem; color:#475569;">
                                    <?= $dayLabel ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
    // ── Live Clock ──
    function updateTime() {
        const now = new Date();
        document.getElementById('liveTime').textContent =
            now.toLocaleString('en-US', {
                weekday: 'short',
                month:   'short',
                day:     'numeric',
                hour:    '2-digit',
                minute:  '2-digit',
            });
    }
    updateTime();
    setInterval(updateTime, 1000);

    // ── Animate mini bars ──
    document.querySelectorAll('.mini-bar-fill').forEach(bar => {
        setTimeout(() => {
            bar.style.width = bar.dataset.width + '%';
        }, 400);
    });
</script>

</body>
</html>