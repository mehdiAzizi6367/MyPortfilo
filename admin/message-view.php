<?php
/* ============================================================
   MESSAGE VIEW
   Myportfilo/admin/message-view.php
============================================================ */

// ── auth.php already loads functions.php ──
// ── timeAgo() comes from includes/functions.php ──
require_once __DIR__ . '/includes/auth.php';

// ── Get message ID ──
$id = (int)($_GET['id'] ?? 0);

if (!$id) {
    header('Location: messages.php');
    exit;
}

// ── Fetch message ──
$msg = db()->fetchOne(
    "SELECT * FROM contacts WHERE id = ?",
    [$id]
);

if (!$msg) {
    header('Location: messages.php');
    exit;
}

// ── Auto mark as read ──
if ($msg['status'] === 'unread') {
    db()->execute(
        "UPDATE contacts SET status = 'read' WHERE id = ?",
        [$id]
    );
    $msg['status'] = 'read';
}

// ── Handle status update ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_status'])) {
    $allowed = ['read', 'replied', 'archived', 'unread'];
    $newStatus = $_POST['new_status'];
    if (in_array($newStatus, $allowed)) {
        db()->execute(
            "UPDATE contacts SET status = ? WHERE id = ?",
            [$newStatus, $id]
        );
        header("Location: message-view.php?id=$id&updated=1");
        exit;
    }
}

// ── WhatsApp message ──
$waMsg = urlencode("Hi {$msg['name']}! Thank you for contacting me through my portfolio. ");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Message from <?= htmlspecialchars($msg['name']) ?> | Admin</title>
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
            max-width: 960px;
        }

        .gradient-text {
            background: linear-gradient(135deg,#6366f1,#8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* ── Back button ── */
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1.25rem;
            background: rgba(99,102,241,0.1);
            border: 1px solid rgba(99,102,241,0.2);
            border-radius: 50px;
            color: #a5b4fc;
            text-decoration: none;
            font-size: 0.83rem;
            font-weight: 600;
            transition: all 0.25s ease;
            margin-bottom: 1.5rem;
            display: inline-flex;
        }

        .back-btn:hover {
            background: rgba(99,102,241,0.2);
            transform: translateX(-3px);
        }

        /* ── Message Card ── */
        .msg-card {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0,0,0,0.3);
            margin-bottom: 1.5rem;
        }

        /* Card header */
        .msg-card-header {
            padding: 2rem;
            background: linear-gradient(135deg,
                rgba(99,102,241,0.12),
                rgba(139,92,246,0.08));
            border-bottom: 1px solid #334155;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 1rem;
        }

        /* Avatar */
        .sender-avatar {
            width: 56px; height: 56px;
            border-radius: 50%;
            background: linear-gradient(135deg,#6366f1,#8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            font-weight: 800;
            color: white;
            box-shadow: 0 4px 16px rgba(99,102,241,0.4);
            flex-shrink: 0;
        }

        /* Info rows */
        .info-row {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-size: 0.83rem;
            margin-bottom: 0.4rem;
        }

        .info-icon {
            width: 28px; height: 28px;
            border-radius: 8px;
            background: rgba(99,102,241,0.1);
            color: #6366f1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.72rem;
            flex-shrink: 0;
        }

        /* Message body */
        .msg-body { padding: 2rem; }

        .msg-content {
            font-size: 0.92rem;
            line-height: 1.85;
            color: #cbd5e1;
            background: #0f172a;
            border: 1px solid #334155;
            border-radius: 16px;
            padding: 1.5rem;
            white-space: pre-wrap;
            word-break: break-word;
        }

        /* Status buttons */
        .status-btn {
            padding: 0.5rem 1rem;
            border-radius: 50px;
            border: none;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            transition: all 0.25s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }

        .status-btn:hover { transform: translateY(-2px); }

        /* Reply section */
        .reply-section {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 20px;
            padding: 1.75rem;
            margin-bottom: 1.5rem;
        }

        /* Reply buttons */
        .reply-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.85rem 1rem;
            border-radius: 14px;
            font-weight: 600;
            font-size: 0.85rem;
            text-decoration: none;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
        }

        .reply-btn:hover {
            transform: translateY(-3px);
        }

        /* Toast */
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

        /* Status badge */
        .status-badge {
            font-size: 0.7rem;
            font-weight: 700;
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
    </style>
</head>
<body>
<div class="admin-layout">

    <?php include __DIR__ . '/includes/sidebar.php'; ?>

    <main class="main-content">

        <!-- Toast -->
        <?php if (isset($_GET['updated'])): ?>
            <div class="toast toast-success" id="toast">
                <i class="fas fa-check-circle"></i>
                Status updated successfully!
            </div>
        <?php endif; ?>

        <!-- Back -->
        <a href="messages.php" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            Back to Messages
        </a>

        <!-- Message Card -->
        <div class="msg-card">

            <!-- Header -->
            <div class="msg-card-header">

                <!-- Sender Info -->
                <div style="display:flex; gap:1rem; align-items:flex-start;">
                    <div class="sender-avatar">
                        <?= strtoupper(substr($msg['name'], 0, 1)) ?>
                    </div>
                    <div>
                        <h2 style="font-size:1.3rem; font-weight:800; margin-bottom:0.6rem;">
                            <?= htmlspecialchars($msg['name']) ?>
                        </h2>

                        <!-- Email -->
                        <div class="info-row">
                            <div class="info-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <a href="mailto:<?= htmlspecialchars($msg['email']) ?>"
                               style="color:#6366f1; text-decoration:none; font-weight:500;">
                                <?= htmlspecialchars($msg['email']) ?>
                            </a>
                        </div>

                        <!-- Phone -->
                        <?php if (!empty($msg['phone'])): ?>
                            <div class="info-row">
                                <div class="info-icon">
                                    <i class="fab fa-whatsapp"></i>
                                </div>
                                <a href="https://wa.me/<?= preg_replace('/\D/', '', $msg['phone']) ?>?text=<?= $waMsg ?>"
                                   target="_blank"
                                   style="color:#22c55e; text-decoration:none; font-weight:500;">
                                    <?= htmlspecialchars($msg['phone']) ?>
                                </a>
                            </div>
                        <?php endif; ?>

                        <!-- Subject -->
                        <div class="info-row">
                            <div class="info-icon">
                                <i class="fas fa-tag"></i>
                            </div>
                            <span style="color:#94a3b8;">
                                <?= htmlspecialchars($msg['subject']) ?>
                            </span>
                        </div>

                        <!-- Budget -->
                        <?php if (!empty($msg['budget'])): ?>
                            <div class="info-row">
                                <div class="info-icon">
                                    <i class="fas fa-dollar-sign"></i>
                                </div>
                                <span style="
                                    background:rgba(245,158,11,0.12);
                                    color:#fcd34d;
                                    padding:0.15rem 0.65rem;
                                    border-radius:50px;
                                    font-size:0.78rem;
                                    font-weight:600;
                                ">
                                    Budget: <?= htmlspecialchars($msg['budget']) ?>
                                </span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Meta Info -->
                <div style="text-align:right; flex-shrink:0;">

                    <!-- Status badge -->
                    <?php
                    $statusColors = [
                        'unread'   => ['bg'=>'rgba(239,68,68,0.15)',  'color'=>'#fca5a5', 'border'=>'rgba(239,68,68,0.25)'],
                        'read'     => ['bg'=>'rgba(99,102,241,0.12)', 'color'=>'#a5b4fc', 'border'=>'rgba(99,102,241,0.25)'],
                        'replied'  => ['bg'=>'rgba(34,197,94,0.12)',  'color'=>'#86efac', 'border'=>'rgba(34,197,94,0.25)'],
                        'archived' => ['bg'=>'rgba(100,116,139,0.15)','color'=>'#94a3b8', 'border'=>'rgba(100,116,139,0.25)'],
                    ];
                    $sc = $statusColors[$msg['status']] ?? $statusColors['read'];
                    ?>
                    <span class="status-badge"
                          style="
                              background:<?= $sc['bg'] ?>;
                              color:<?= $sc['color'] ?>;
                              border:1px solid <?= $sc['border'] ?>;
                              display:inline-block;
                              margin-bottom:0.75rem;
                          ">
                        <?= ucfirst($msg['status']) ?>
                    </span>

                    <!-- Time -->
                    <p style="font-size:0.8rem; color:#64748b;">
                        <i class="fas fa-clock" style="margin-right:0.3rem;"></i>
                        <?= timeAgo($msg['created_at']) ?>
                    </p>
                    <p style="font-size:0.72rem; color:#475569; margin-top:0.2rem;">
                        <?= date('M d, Y \a\t H:i', strtotime($msg['created_at'])) ?>
                    </p>

                    <!-- IP -->
                    <?php if (!empty($msg['ip_address'])): ?>
                        <p style="font-size:0.7rem; color:#334155; margin-top:0.2rem;">
                            IP: <?= htmlspecialchars($msg['ip_address']) ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Message Body -->
            <div class="msg-body">
                <p style="
                    font-size:0.72rem; color:#64748b; font-weight:700;
                    text-transform:uppercase; letter-spacing:0.08em;
                    margin-bottom:0.75rem;
                ">
                    Message
                </p>
                <div class="msg-content">
                    <?= htmlspecialchars($msg['message']) ?>
                </div>
            </div>

            <!-- Status Update Footer -->
            <div style="
                padding:1.25rem 2rem;
                border-top:1px solid #334155;
                display:flex;
                align-items:center;
                justify-content:space-between;
                flex-wrap:wrap;
                gap:1rem;
            ">
                <p style="font-size:0.8rem; color:#64748b; font-weight:500;">
                    Update Status:
                </p>
                <form method="POST"
                      style="display:flex; gap:0.5rem; flex-wrap:wrap;">
                    <?php
                    $statusBtns = [
                        ['val'=>'unread',  'label'=>'Unread',  'bg'=>'rgba(239,68,68,0.12)',    'c'=>'#fca5a5'],
                        ['val'=>'read',    'label'=>'Read',    'bg'=>'rgba(99,102,241,0.12)',   'c'=>'#a5b4fc'],
                        ['val'=>'replied', 'label'=>'Replied', 'bg'=>'rgba(34,197,94,0.12)',    'c'=>'#86efac'],
                        ['val'=>'archived','label'=>'Archive', 'bg'=>'rgba(100,116,139,0.15)',  'c'=>'#94a3b8'],
                    ];
                    foreach ($statusBtns as $sb): ?>
                        <button type="submit"
                                name="new_status"
                                value="<?= $sb['val'] ?>"
                                class="status-btn"
                                style="
                                    background:<?= $sb['bg'] ?>;
                                    color:<?= $sb['c'] ?>;
                                    <?= $msg['status'] === $sb['val']
                                        ? 'outline:2px solid '.$sb['c'].';'
                                        : '' ?>
                                ">
                            <?= $sb['label'] ?>
                        </button>
                    <?php endforeach; ?>
                </form>
            </div>
        </div>

        <!-- Reply Section -->
        <div class="reply-section">
            <h3 style="
                font-size:1rem; font-weight:700; margin-bottom:1.25rem;
                display:flex; align-items:center; gap:0.5rem;
            ">
                <i class="fas fa-reply" style="color:#6366f1;"></i>
                Reply to <?= htmlspecialchars($msg['name']) ?>
            </h3>

            <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:0.75rem;">

                <!-- Email Reply -->
                <a href="mailto:<?= htmlspecialchars($msg['email']) ?>?subject=Re: <?= urlencode($msg['subject']) ?>&body=Hi <?= urlencode($msg['name']) ?>,%0A%0AThank you for your message!%0A%0ABest regards,%0AAzizi Samim"
                   class="reply-btn"
                   style="background:linear-gradient(135deg,#6366f1,#8b5cf6); color:white;">
                    <i class="fas fa-envelope"></i>
                    Reply via Email
                </a>

                <!-- WhatsApp -->
                <?php if (!empty($msg['phone'])): ?>
                    <a href="https://wa.me/<?= preg_replace('/\D/', '', $msg['phone']) ?>?text=<?= $waMsg ?>"
                       target="_blank"
                       class="reply-btn"
                       style="background:linear-gradient(135deg,#25d366,#128c7e); color:white;">
                        <i class="fab fa-whatsapp"></i>
                        WhatsApp
                    </a>
                <?php else: ?>
                    <div class="reply-btn"
                         style="background:rgba(100,116,139,0.15); color:#64748b; cursor:not-allowed;">
                        <i class="fab fa-whatsapp"></i>
                        No Phone
                    </div>
                <?php endif; ?>

                <!-- Delete -->
                <form method="POST" action="messages.php" style="display:contents;">
                    <input type="hidden" name="ids[]" value="<?= $msg['id'] ?>">
                    <button type="submit"
                            name="action"
                            value="delete"
                            class="reply-btn"
                            style="background:rgba(239,68,68,0.12); color:#fca5a5; border:1px solid rgba(239,68,68,0.2);"
                            onclick="return confirm('Delete this message permanently?')">
                        <i class="fas fa-trash"></i>
                        Delete
                    </button>
                </form>
            </div>
        </div>

        <!-- Navigation -->
        <div style="display:flex; justify-content:space-between; gap:1rem;">
            <a href="messages.php"
               style="
                   display:inline-flex; align-items:center; gap:0.5rem;
                   padding:0.7rem 1.4rem;
                   background:#1e293b; border:1px solid #334155;
                   border-radius:50px; color:#94a3b8;
                   text-decoration:none; font-size:0.85rem; font-weight:500;
                   transition:all 0.25s ease;
               "
               onmouseover="this.style.borderColor='#6366f1'; this.style.color='#a5b4fc'"
               onmouseout="this.style.borderColor='#334155'; this.style.color='#94a3b8'">
                <i class="fas fa-list"></i>
                All Messages
            </a>

            <!-- Prev / Next could go here -->
        </div>

    </main>
</div>

<script>
    // Auto-hide toast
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