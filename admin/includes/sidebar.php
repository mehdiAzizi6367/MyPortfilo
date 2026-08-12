<?php
/* ============================================================
   ADMIN SIDEBAR
   Myportfilo/admin/includes/sidebar.php
============================================================ */

// ── Make sure functions loaded ──
if (!function_exists('countUnread')) {
    require_once __DIR__ . '/../../includes/functions.php';
}

$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$unreadCount = countUnread();
?>
<aside style="
    width: 260px;
    min-height: 100vh;
    background: #1e293b;
    border-right: 1px solid #334155;
    display: flex;
    flex-direction: column;
    position: fixed;
    left: 0; top: 0; bottom: 0;
    z-index: 100;
    overflow-y: auto;
">
    <!-- Logo -->
    <div style="
        padding: 1.5rem;
        border-bottom: 1px solid #334155;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    ">
        <div style="
            width: 42px; height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem; color: white;
            box-shadow: 0 4px 12px rgba(99,102,241,0.4);
            flex-shrink: 0;
        ">⚡</div>
        <div>
            <p style="font-size:0.9rem; font-weight:700; color:#e2e8f0;">
                Azizi Admin
            </p>
            <p style="font-size:0.7rem; color:#64748b;">Portfolio Manager</p>
        </div>
    </div>

    <!-- Admin Info -->
    <div style="
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #334155;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    ">
        <div style="
            width: 38px; height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.9rem; color: white; font-weight: 700;
            flex-shrink: 0;
        ">
            <?= strtoupper(substr($adminUser['full_name'] ?? 'A', 0, 1)) ?>
        </div>
        <div style="min-width:0; overflow:hidden;">
            <p style="
                font-size:0.82rem; font-weight:600; color:#e2e8f0;
                overflow:hidden; text-overflow:ellipsis; white-space:nowrap;
            ">
                <?= htmlspecialchars($adminUser['full_name'] ?? 'Admin') ?>
            </p>
            <span style="
                font-size:0.62rem; font-weight:700;
                background:linear-gradient(135deg,#6366f1,#8b5cf6);
                color:white; padding:0.1rem 0.5rem; border-radius:50px;
            ">
                <?= ucfirst($adminUser['role'] ?? 'admin') ?>
            </span>
        </div>
    </div>

    <!-- Nav -->
    <nav style="padding: 1rem 0.75rem; flex:1;">

        <p style="
            font-size:0.62rem; font-weight:700;
            color:#475569; text-transform:uppercase;
            letter-spacing:0.12em; padding:0 0.75rem;
            margin-bottom:0.5rem;
        ">Menu</p>

        <?php
        $navItems = [
            [
                'href'  => 'index.php',
                'icon'  => 'fas fa-chart-pie',
                'label' => 'Dashboard',
                'page'  => 'index',
                'badge' => null,
            ],
            [
                'href'  => 'messages.php',
                'icon'  => 'fas fa-envelope',
                'label' => 'Messages',
                'page'  => 'messages',
                'badge' => $unreadCount > 0 ? $unreadCount : null,
            ],
            [
                'href'  => 'projects.php',
                'icon'  => 'fas fa-code',
                'label' => 'Projects',
                'page'  => 'projects',
                'badge' => null,
            ],
            // ── ADD THIS ──
            [
                'href'  => 'add-project.php',
                'icon'  => 'fas fa-plus-circle',
                'label' => 'Add Project',
                'page'  => 'add-project',
                'badge' => null,
            ],
              // ── ADD THIS ──
            [
                'href'  => 'settings.php',
                'icon'  => 'fas fa-cog',
                'label' => 'Settings',
                'page'  => 'settings',
                'badge' => null,
             ],
        ];

        foreach ($navItems as $item):
            $isActive = $currentPage === $item['page'];
        ?>
            <a href="<?= $item['href'] ?>" style="
                display:flex; align-items:center; gap:0.75rem;
                padding:0.75rem 0.85rem; border-radius:12px;
                text-decoration:none; margin-bottom:0.25rem;
                transition:all 0.25s ease;
                <?= $isActive
                    ? 'background:linear-gradient(135deg,rgba(99,102,241,0.2),rgba(139,92,246,0.2));
                       border:1px solid rgba(99,102,241,0.25); color:#a5b4fc;'
                    : 'color:#94a3b8; border:1px solid transparent;' ?>
            ">
                <div style="
                    width:34px; height:34px; border-radius:10px;
                    display:flex; align-items:center; justify-content:center;
                    font-size:0.88rem; flex-shrink:0;
                    <?= $isActive
                        ? 'background:linear-gradient(135deg,#6366f1,#8b5cf6); color:white;'
                        : 'background:rgba(99,102,241,0.08); color:#6366f1;' ?>
                ">
                    <i class="<?= $item['icon'] ?>"></i>
                </div>
                <span style="font-size:0.88rem; font-weight:600; flex:1;">
                    <?= $item['label'] ?>
                </span>
                <?php if ($item['badge']): ?>
                    <span style="
                        background:#ef4444; color:white;
                        font-size:0.65rem; font-weight:700;
                        padding:0.1rem 0.5rem; border-radius:50px;
                        min-width:20px; text-align:center;
                    "><?= $item['badge'] ?></span>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>

        <!-- Divider -->
        <div style="height:1px; background:#334155; margin:1rem 0.75rem;"></div>

        <!-- View Portfolio -->
        <a href="http://localhost/MyPortfilo/admin/index.php" target="_blank" style="
            display:flex; align-items:center; gap:0.75rem;
            padding:0.75rem 0.85rem; border-radius:12px;
            text-decoration:none; color:#94a3b8;
            border:1px solid transparent;
            transition:all 0.25s ease;
        "
        onmouseover="this.style.background='rgba(99,102,241,0.1)';this.style.color='#a5b4fc'"
        onmouseout="this.style.background='';this.style.color='#94a3b8'">
            <div style="
                width:34px; height:34px; border-radius:10px;
                background:rgba(34,197,94,0.08); color:#22c55e;
                display:flex; align-items:center; justify-content:center;
                font-size:0.88rem;
            ">
                <i class="fas fa-globe"></i>
            </div>
            <span style="font-size:0.88rem; font-weight:600; flex:1;">
                View Portfolio
            </span>
            <i class="fas fa-external-link-alt"
               style="font-size:0.7rem; color:#64748b;"></i>
        </a>
    </nav>

    <!-- Logout -->
    <div style="padding:1rem 0.75rem; border-top:1px solid #334155;">
        <a href="logout.php"
           style="
               display:flex; align-items:center; gap:0.75rem;
               padding:0.85rem; border-radius:12px;
               text-decoration:none; color:#fca5a5;
               background:rgba(239,68,68,0.08);
               border:1px solid rgba(239,68,68,0.15);
               transition:all 0.3s ease;
               font-size:0.88rem; font-weight:600;
           "
           onmouseover="this.style.background='rgba(239,68,68,0.18)'"
           onmouseout="this.style.background='rgba(239,68,68,0.08)'"
           onclick="return confirm('Are you sure you want to logout?')">
            <i class="fas fa-sign-out-alt"></i>
            Logout
        </a>
    </div>
</aside>