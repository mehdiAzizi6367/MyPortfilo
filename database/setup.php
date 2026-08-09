<?php
/* ============================================================
   ONE-CLICK DATABASE SETUP FOR LARAGON
   http://localhost/portfolio/database/setup.php
   ⚠️ DELETE THIS FILE AFTER RUNNING!
============================================================ */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio DB Setup | Laragon</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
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

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 2.5rem;
            padding: 2.5rem;
            background: #1e293b;
            border-radius: 24px;
            border: 1px solid #334155;
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, #6366f1, #8b5cf6, #a855f7);
        }

        .header h1 {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
        }

        .gradient {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header p { color: #94a3b8; font-size: 0.9rem; }

        .laragon-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.4rem 1rem;
            background: rgba(99,102,241,0.15);
            border: 1px solid rgba(99,102,241,0.3);
            border-radius: 50px;
            color: #a5b4fc;
            font-size: 0.78rem;
            font-weight: 600;
            margin-top: 0.75rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 16px;
            padding: 1.25rem;
            text-align: center;
        }

        .stat-num {
            font-size: 2rem;
            font-weight: 800;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: block;
        }

        .stat-label {
            font-size: 0.75rem;
            color: #94a3b8;
            margin-top: 0.25rem;
            font-weight: 500;
        }

        .log-card {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 1.5rem;
        }

        .log-header {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #334155;
            font-weight: 600;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #94a3b8;
        }

        .log-item {
            padding: 0.7rem 1.5rem;
            border-bottom: 1px solid rgba(51,65,85,0.5);
            font-size: 0.8rem;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            transition: background 0.2s;
        }

        .log-item:last-child { border: none; }
        .log-item:hover { background: rgba(99,102,241,0.05); }

        .badge {
            font-size: 0.65rem;
            font-weight: 700;
            padding: 0.2rem 0.55rem;
            border-radius: 50px;
            flex-shrink: 0;
            text-transform: uppercase;
        }

        .badge-ok   { background: #dcfce7; color: #166534; }
        .badge-skip { background: #fef9c3; color: #854d0e; }
        .badge-err  { background: #fee2e2; color: #991b1b; }

        .log-sql {
            font-family: monospace;
            color: #94a3b8;
            flex: 1;
            word-break: break-all;
            line-height: 1.5;
        }

        .log-err {
            color: #fca5a5;
            font-size: 0.75rem;
            margin-top: 0.25rem;
            font-family: monospace;
        }

        .result-banner {
            padding: 2rem;
            border-radius: 20px;
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .result-success {
            background: linear-gradient(135deg,
                rgba(34,197,94,0.15), rgba(16,185,129,0.15));
            border: 1px solid rgba(34,197,94,0.3);
        }

        .result-error {
            background: linear-gradient(135deg,
                rgba(239,68,68,0.15), rgba(220,38,38,0.15));
            border: 1px solid rgba(239,68,68,0.3);
        }

        .result-icon {
            font-size: 3rem;
            display: block;
            margin-bottom: 0.75rem;
        }

        .result-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .result-msg {
            font-size: 0.88rem;
            color: #94a3b8;
            margin-bottom: 1.25rem;
            line-height: 1.7;
        }

        .action-btns {
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.75rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.88rem;
            text-decoration: none;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(99,102,241,0.4);
        }

        .btn-secondary {
            background: rgba(99,102,241,0.1);
            color: #a5b4fc;
            border: 1px solid rgba(99,102,241,0.2);
        }

        .btn-danger {
            background: rgba(239,68,68,0.15);
            color: #fca5a5;
            border: 1px solid rgba(239,68,68,0.2);
        }

        .btn-danger:hover {
            background: #ef4444;
            color: white;
            transform: translateY(-2px);
        }

        .warn-box {
            background: rgba(245,158,11,0.1);
            border: 1px solid rgba(245,158,11,0.3);
            border-radius: 14px;
            padding: 1.25rem 1.5rem;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            margin-top: 1rem;
        }

        .warn-box i { color: #f59e0b; margin-top: 0.1rem; flex-shrink: 0; }

        .warn-box p {
            font-size: 0.84rem;
            color: #fcd34d;
            line-height: 1.6;
        }

        code {
            background: #334155;
            color: #a5b4fc;
            padding: 0.15rem 0.5rem;
            border-radius: 6px;
            font-family: monospace;
            font-size: 0.8rem;
        }

        .cred-box {
            background: #0f172a;
            border: 1px solid #334155;
            border-radius: 14px;
            padding: 1.25rem 1.5rem;
            margin-bottom: 2rem;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
        }

        .cred-item { text-align: center; }
        .cred-label { font-size: 0.68rem; color: #64748b; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 0.3rem; }
        .cred-val { font-size: 0.9rem; font-weight: 700; color: #a5b4fc; font-family: monospace; }
    </style>
</head>
<body>
<div class="container">

    <!-- Header -->
    <div class="header">
        <h1>🗄️ Portfolio <span class="gradient">Database Setup</span></h1>
        <p>Automatically creates all tables and seeds your data</p>
        <div class="laragon-badge">
            <i class="fas fa-server"></i>
            Laragon Local Server
        </div>
    </div>

    <!-- Laragon Credentials Info -->
    <div class="cred-box">
        <div class="cred-item">
            <div class="cred-label">Host</div>
            <div class="cred-val">localhost</div>
        </div>
        <div class="cred-item">
            <div class="cred-label">Database</div>
            <div class="cred-val">portfolio_db</div>
        </div>
        <div class="cred-item">
            <div class="cred-label">Username</div>
            <div class="cred-val">root</div>
        </div>
        <div class="cred-item">
            <div class="cred-label">Password</div>
            <div class="cred-val">(empty)</div>
        </div>
    </div>

    <?php
    // ── Connect to MySQL (no DB selected yet) ──
    try {
        $pdo = new PDO(
            "mysql:host=localhost;port=3306;charset=utf8mb4",
            'root',
            '',
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    } catch (PDOException $e) {
        echo "
        <div class='result-banner result-error'>
            <span class='result-icon'>❌</span>
            <div class='result-title'>Cannot Connect to MySQL</div>
            <div class='result-msg'>" . $e->getMessage() . "</div>
            <div class='action-btns'>
                <a href='javascript:location.reload()' class='btn btn-primary'>
                    <i class='fas fa-sync'></i> Try Again
                </a>
            </div>
        </div>
        <div class='warn-box'>
            <i class='fas fa-exclamation-triangle'></i>
            <p>
                Make sure <strong>Laragon is running</strong> and 
                <strong>MySQL is started</strong>.<br>
                Open Laragon → click <code>Start All</code> → 
                make sure MySQL shows <span style='color:#22c55e;'>green</span>.
            </p>
        </div>
        ";
        echo "</div></body></html>";
        exit;
    }

    // ── SQL to run ──
    $statements = [

        // 1. Create database
        "CREATE DATABASE IF NOT EXISTS `portfolio_db`
         CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci",

        // 2. Use database
        "USE `portfolio_db`",

        // 3. contacts table
        "CREATE TABLE IF NOT EXISTS `contacts` (
            `id`         INT AUTO_INCREMENT PRIMARY KEY,
            `name`       VARCHAR(100)  NOT NULL,
            `email`      VARCHAR(150)  NOT NULL,
            `phone`      VARCHAR(30)   DEFAULT NULL,
            `subject`    VARCHAR(200)  NOT NULL,
            `budget`     VARCHAR(50)   DEFAULT NULL,
            `message`    TEXT          NOT NULL,
            `status`     ENUM('unread','read','replied','archived')
                         DEFAULT 'unread',
            `ip_address` VARCHAR(45)   DEFAULT NULL,
            `created_at` TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
                         ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        // 4. projects table
        "CREATE TABLE IF NOT EXISTS `projects` (
            `id`          INT AUTO_INCREMENT PRIMARY KEY,
            `title`       VARCHAR(150)  NOT NULL,
            `subtitle`    VARCHAR(200)  DEFAULT NULL,
            `slug`        VARCHAR(150)  NOT NULL UNIQUE,
            `description` TEXT          NOT NULL,
            `long_desc`   TEXT          DEFAULT NULL,
            `emoji`       VARCHAR(10)   DEFAULT '🚀',
            `gradient`    VARCHAR(200)  DEFAULT NULL,
            `live_url`    VARCHAR(300)  DEFAULT NULL,
            `github_url`  VARCHAR(300)  DEFAULT NULL,
            `status`      ENUM('live','development','completed','archived')
                          DEFAULT 'completed',
            `is_featured` TINYINT(1)    DEFAULT 0,
            `year`        YEAR          DEFAULT NULL,
            `duration`    VARCHAR(50)   DEFAULT NULL,
            `role`        VARCHAR(100)  DEFAULT NULL,
            `sort_order`  INT           DEFAULT 0,
            `created_at`  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
            `updated_at`  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
                          ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        // 5. project_technologies
        "CREATE TABLE IF NOT EXISTS `project_technologies` (
            `id`         INT AUTO_INCREMENT PRIMARY KEY,
            `project_id` INT          NOT NULL,
            `name`       VARCHAR(80)  NOT NULL,
            `icon`       VARCHAR(100) DEFAULT NULL,
            `color`      VARCHAR(20)  DEFAULT '#6366f1',
            FOREIGN KEY (`project_id`)
                REFERENCES `projects`(`id`)
                ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        // 6. project_features
        "CREATE TABLE IF NOT EXISTS `project_features` (
            `id`         INT AUTO_INCREMENT PRIMARY KEY,
            `project_id` INT          NOT NULL,
            `feature`    VARCHAR(200) NOT NULL,
            `sort_order` INT          DEFAULT 0,
            FOREIGN KEY (`project_id`)
                REFERENCES `projects`(`id`)
                ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        // 7. skills
        "CREATE TABLE IF NOT EXISTS `skills` (
            `id`         INT AUTO_INCREMENT PRIMARY KEY,
            `name`       VARCHAR(100)  NOT NULL,
            `level`      TINYINT       NOT NULL DEFAULT 80,
            `icon`       VARCHAR(100)  DEFAULT NULL,
            `color`      VARCHAR(20)   DEFAULT '#6366f1',
            `category`   ENUM('frontend','backend','tools','other')
                         DEFAULT 'frontend',
            `sort_order` INT           DEFAULT 0,
            `is_active`  TINYINT(1)    DEFAULT 1,
            `created_at` TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        // 8. experiences
        "CREATE TABLE IF NOT EXISTS `experiences` (
            `id`          INT AUTO_INCREMENT PRIMARY KEY,
            `title`       VARCHAR(150)  NOT NULL,
            `company`     VARCHAR(150)  NOT NULL,
            `type`        ENUM('full-time','part-time','freelance','internship')
                          DEFAULT 'freelance',
            `start_date`  DATE          NOT NULL,
            `end_date`    DATE          DEFAULT NULL,
            `is_current`  TINYINT(1)    DEFAULT 0,
            `description` TEXT          DEFAULT NULL,
            `sort_order`  INT           DEFAULT 0,
            `created_at`  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        // 9. site_settings
        "CREATE TABLE IF NOT EXISTS `site_settings` (
            `id`          INT AUTO_INCREMENT PRIMARY KEY,
            `setting_key` VARCHAR(100)  NOT NULL UNIQUE,
            `setting_val` TEXT          DEFAULT NULL,
            `updated_at`  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
                          ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        // 10. admin_users
        "CREATE TABLE IF NOT EXISTS `admin_users` (
            `id`         INT AUTO_INCREMENT PRIMARY KEY,
            `username`   VARCHAR(80)   NOT NULL UNIQUE,
            `email`      VARCHAR(150)  NOT NULL UNIQUE,
            `password`   VARCHAR(255)  NOT NULL,
            `full_name`  VARCHAR(150)  DEFAULT NULL,
            `role`       ENUM('admin','editor') DEFAULT 'admin',
            `last_login` TIMESTAMP     DEFAULT NULL,
            `created_at` TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        // ── SEED: projects ──
        "INSERT IGNORE INTO `projects`
            (title,subtitle,slug,description,long_desc,emoji,
             gradient,live_url,github_url,status,is_featured,
             year,duration,role,sort_order)
         VALUES
         (
            'Ketabtoon','Online Book Platform','ketabtoon',
            'A full-featured online book platform where users can browse, search, and read books across multiple categories.',
            'Built with PHP and MySQL featuring dynamic filtering, pagination, custom CMS, and a responsive front-end.',
            '📚',
            'linear-gradient(135deg,#667eea 0%,#764ba2 100%)',
            NULL,'https://github.com/mehdiAzizi6367',
            'live',1,2023,'4 months','Full-Stack Developer',1
         ),
         (
            'Arazkhat Radio','News Portal and Radio Website','arazkhat-radio',
            'A professional news portal and radio station website delivering breaking news to readers in Afghanistan.',
            'Built with PHP and MySQL with real-time news ticker, category-based articles, featured slider, and audio player.',
            '📻',
            'linear-gradient(135deg,#f093fb 0%,#f5576c 100%)',
            NULL,'https://github.com/mehdiAzizi6367',
            'live',1,2024,'3 months','Full-Stack Developer and Designer',2
         )",

        // ── SEED: technologies ──
        "INSERT IGNORE INTO `project_technologies`
            (project_id,name,icon,color)
         VALUES
         (1,'PHP','fab fa-php','#8892be'),
         (1,'MySQL','fas fa-database','#f59e0b'),
         (1,'HTML5','fab fa-html5','#e34f26'),
         (1,'CSS3','fab fa-css3-alt','#264de4'),
         (1,'JavaScript','fab fa-js','#eab308'),
         (1,'Bootstrap','fab fa-bootstrap','#7952b3'),
         (2,'PHP','fab fa-php','#8892be'),
         (2,'MySQL','fas fa-database','#f59e0b'),
         (2,'HTML5','fab fa-html5','#e34f26'),
         (2,'CSS3','fab fa-css3-alt','#264de4'),
         (2,'JavaScript','fab fa-js','#eab308'),
         (2,'jQuery','fas fa-code','#0769ad')",

        // ── SEED: features ──
        "INSERT IGNORE INTO `project_features` (project_id,feature,sort_order)
         VALUES
         (1,'User registration and login system',1),
         (1,'Book browsing by category and genre',2),
         (1,'Full-text search with filters',3),
         (1,'Online reading interface',4),
         (1,'Admin dashboard CRUD',5),
         (1,'Responsive mobile design',6),
         (2,'Live radio stream player',1),
         (2,'Breaking news ticker',2),
         (2,'Category-based news system',3),
         (2,'Featured news slider',4),
         (2,'Full admin CMS panel',5),
         (2,'SEO-optimized articles',6)",

        // ── SEED: skills ──
        "INSERT IGNORE INTO `skills`
            (name,level,icon,color,category,sort_order)
         VALUES
         ('HTML5 and CSS3',95,'fab fa-html5','#e34f26','frontend',1),
         ('JavaScript ES6',85,'fab fa-js','#eab308','frontend',2),
         ('React.js',75,'fab fa-react','#61dafb','frontend',3),
         ('Tailwind CSS',90,'fas fa-wind','#14b8a6','frontend',4),
         ('PHP',88,'fab fa-php','#8892be','backend',1),
         ('MySQL',82,'fas fa-database','#f59e0b','backend',2),
         ('REST API',80,'fas fa-plug','#10b981','backend',3),
         ('Git and GitHub',80,'fab fa-git-alt','#f97316','tools',1),
         ('VS Code',92,'fas fa-terminal','#06b6d4','tools',2),
         ('Figma',70,'fab fa-figma','#a855f7','tools',3)",

        // ── SEED: experiences ──
        "INSERT IGNORE INTO `experiences`
            (title,company,type,start_date,end_date,is_current,description,sort_order)
         VALUES
         ('Senior Web Developer','Freelance Remote','freelance',
          '2022-01-01',NULL,1,
          'Building full-stack web applications for clients worldwide.',1),
         ('Junior Web Developer','Local Tech Agency','part-time',
          '2021-01-01','2021-12-31',0,
          'Developed and maintained client websites and APIs.',2),
         ('Web Development Intern','Startup Project','internship',
          '2020-01-01','2020-12-31',0,
          'Assisted senior developers in building web interfaces.',3)",

        // ── SEED: site_settings ──
        "INSERT IGNORE INTO `site_settings` (setting_key,setting_val)
         VALUES
         ('site_name',      'Azizi Samim'),
         ('site_tagline',   'Full-Stack Web Developer'),
         ('contact_email',  'samiaziziazizi6367@gmail.com'),
         ('whatsapp',       '+93770216367'),
         ('github_url',     'https://github.com/mehdiAzizi6367'),
         ('facebook_url',   'https://www.facebook.com/profile.php?id=100088910771928'),
         ('maintenance',    '0')",

        // ── SEED: admin user ──
        "INSERT IGNORE INTO `admin_users`
            (username,email,password,full_name,role)
         VALUES (
            'azizi_admin',
            'samiaziziazizi6367@gmail.com',
            '" . password_hash('Admin@1234', PASSWORD_BCRYPT) . "',
            'Azizi Samim',
            'admin'
         )",
    ];

    // ── Execute all statements ──
    $success = 0;
    $skipped = 0;
    $failed  = 0;
    $log     = [];

    foreach ($statements as $sql) {
        try {
            $pdo->exec($sql);
            $success++;
            $short = substr(trim(preg_replace('/\s+/', ' ', $sql)), 0, 70);
            $log[] = ['status' => 'ok', 'sql' => $short . '...'];
        } catch (PDOException $e) {
            $msg = $e->getMessage();
            // "already exists" errors are OK
            if (
                strpos($msg, 'already exists') !== false ||
                strpos($msg, 'Duplicate entry') !== false
            ) {
                $skipped++;
                $short = substr(trim(preg_replace('/\s+/', ' ', $sql)), 0, 70);
                $log[] = ['status' => 'skip', 'sql' => $short . '...', 'msg' => 'Already exists (OK)'];
            } else {
                $failed++;
                $short = substr(trim(preg_replace('/\s+/', ' ', $sql)), 0, 70);
                $log[] = ['status' => 'err', 'sql' => $short . '...', 'msg' => $msg];
            }
        }
    }

    $totalTables = 7;
    $totalSeeds  = count($statements) - $totalTables - 2; // minus CREATE DB + USE
    ?>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-num"><?= $success ?></span>
            <span class="stat-label">✅ Successful</span>
        </div>
        <div class="stat-card">
            <span class="stat-num"><?= $skipped ?></span>
            <span class="stat-label">⏭️ Skipped</span>
        </div>
        <div class="stat-card">
            <span class="stat-num"><?= $failed ?></span>
            <span class="stat-label">❌ Failed</span>
        </div>
        <div class="stat-card">
            <span class="stat-num"><?= $totalTables ?></span>
            <span class="stat-label">🗄️ Tables</span>
        </div>
    </div>

    <!-- Result Banner -->
    <?php if ($failed === 0): ?>
        <div class="result-banner result-success">
            <span class="result-icon">🎉</span>
            <div class="result-title" style="color:#22c55e;">
                Database Setup Complete!
            </div>
            <div class="result-msg">
                All tables created and data seeded successfully.<br>
                Your portfolio database is ready on Laragon!
            </div>
            <div class="action-btns">
                <a href="http://localhost/portfolio" class="btn btn-primary">
                    <i class="fas fa-home"></i> View Portfolio
                </a>
                <a href="http://localhost/phpmyadmin/index.php?db=portfolio_db"
                   target="_blank" class="btn btn-secondary">
                    <i class="fas fa-database"></i> Open phpMyAdmin
                </a>
            </div>
        </div>

        <div class="warn-box">
            <i class="fas fa-exclamation-triangle"></i>
            <p>
                <strong>⚠️ SECURITY WARNING:</strong>
                Delete this file immediately!<br>
                Remove <code>database/setup.php</code> from your project.<br>
                Admin login → Username: <code>azizi_admin</code>
                Password: <code>Admin@1234</code> — <strong>Change it!</strong>
            </p>
        </div>

    <?php else: ?>
        <div class="result-banner result-error">
            <span class="result-icon">⚠️</span>
            <div class="result-title" style="color:#ef4444;">
                <?= $failed ?> Error(s) Occurred
            </div>
            <div class="result-msg">
                Some statements failed. Check the log below.
            </div>
            <div class="action-btns">
                <a href="javascript:location.reload()" class="btn btn-primary">
                    <i class="fas fa-sync"></i> Try Again
                </a>
            </div>
        </div>
    <?php endif; ?>

    <!-- Log -->
    <div class="log-card">
        <div class="log-header">
            <i class="fas fa-list-ul"></i>
            Execution Log (<?= count($log) ?> statements)
        </div>
        <?php foreach ($log as $entry): ?>
            <div class="log-item">
                <span class="badge badge-<?= $entry['status'] ?>">
                    <?= $entry['status'] === 'ok'
                        ? 'OK'
                        : ($entry['status'] === 'skip' ? 'SKIP' : 'ERR') ?>
                </span>
                <div style="flex:1;">
                    <div class="log-sql"><?= htmlspecialchars($entry['sql']) ?></div>
                    <?php if (isset($entry['msg'])): ?>
                        <div class="log-err">
                            <?= htmlspecialchars($entry['msg']) ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</div>
</body>
</html>