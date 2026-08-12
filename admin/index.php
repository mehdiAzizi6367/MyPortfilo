<?php
/* ============================================================
   HOME PAGE - index.php
   All content comes from database!
============================================================ */
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

// ── Load ALL settings at once ──
$s = getAllSettings();

// ── Helper: get setting with fallback ──
function setting(array $settings, string $key, string $default = ''): string {
    return htmlspecialchars($settings[$key] ?? $default);
}

// ── Get featured projects from DB ──
$projects = getAllProjects(featuredOnly: true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- ✅ Dynamic Title from DB -->
    <title><?= setting($s, 'site_name', 'Azizi Samim') ?> | Web Developer</title>

    <!-- ✅ Dynamic Meta Description -->
    <meta name="description"
          content="<?= setting($s, 'site_description', 'Professional Web Developer') ?>">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
            transition: background-color 0.5s ease, color 0.5s ease;
        }
        body.light-mode { background:#f8fafc; color:#1e293b; }
        body.dark-mode  { background:#0f172a; color:#e2e8f0; }

        .gradient-text {
            background: linear-gradient(135deg,#6366f1,#8b5cf6,#a855f7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding-top: 90px;
            position: relative;
            overflow: hidden;
        }

        .bg-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(120px);
            animation: blobFloat 8s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes blobFloat {
            0%,100% { transform:translate(0,0) scale(1); }
            33%  { transform:translate(30px,-30px) scale(1.05); }
            66%  { transform:translate(-20px,20px) scale(0.95); }
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.45rem 1.1rem;
            border-radius: 50px;
            font-size: 0.82rem;
            font-weight: 500;
            margin-bottom: 1.5rem;
        }

        body.light-mode .status-badge {
            background: rgba(99,102,241,0.1);
            border: 1px solid rgba(99,102,241,0.2);
            color: #6366f1;
        }

        body.dark-mode .status-badge {
            background: rgba(99,102,241,0.15);
            border: 1px solid rgba(99,102,241,0.3);
            color: #a5b4fc;
        }

        .status-dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            background: #22c55e;
            animation: pulseDot 2s ease infinite;
        }

        @keyframes pulseDot {
            0%,100% { box-shadow:0 0 0 0 rgba(34,197,94,0.5); }
            50%      { box-shadow:0 0 0 6px rgba(34,197,94,0); }
        }

        .typing-cursor {
            display: inline-block;
            width: 3px; height: 1em;
            background: #6366f1;
            margin-left: 4px;
            animation: blink 1s step-end infinite;
            vertical-align: text-bottom;
        }

        @keyframes blink {
            0%,100% { opacity:1; }
            50%      { opacity:0; }
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.85rem 2rem;
            background: linear-gradient(135deg,#6366f1,#8b5cf6);
            color: white;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(99,102,241,0.5);
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.85rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            transition: all 0.3s ease;
            background: transparent;
            font-family: 'Poppins', sans-serif;
        }

        body.light-mode .btn-secondary {
            border: 2px solid #e2e8f0;
            color: #475569;
        }

        body.dark-mode .btn-secondary {
            border: 2px solid #334155;
            color: #94a3b8;
        }

        .btn-secondary:hover {
            border-color: #6366f1;
            color: #6366f1;
            transform: translateY(-3px);
        }

        /* Stats */
        .stat-card {
            text-align: center;
            padding: 1.25rem;
            border-radius: 16px;
            transition: all 0.3s ease;
        }

        body.light-mode .stat-card {
            background: white;
            border: 1px solid #f1f5f9;
            box-shadow: 0 4px 16px rgba(0,0,0,0.06);
        }

        body.dark-mode .stat-card {
            background: #1e293b;
            border: 1px solid #334155;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(99,102,241,0.15);
        }

        .stat-num {
            font-size: 2rem;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 0.3rem;
        }

        /* Project cards */
        .project-card {
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s ease;
            text-decoration: none;
            color: inherit;
            display: block;
        }

        body.light-mode .project-card {
            background: white;
            border: 1px solid #f1f5f9;
            box-shadow: 0 4px 16px rgba(0,0,0,0.06);
        }

        body.dark-mode .project-card {
            background: #1e293b;
            border: 1px solid #334155;
        }

        .project-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 50px rgba(99,102,241,0.2);
        }

        .project-banner {
            height: 160px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5rem;
            position: relative;
            overflow: hidden;
        }

        .project-banner::before {
            content: '';
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.06) 1px,transparent 1px),
                linear-gradient(90deg,rgba(255,255,255,0.06) 1px,transparent 1px);
            background-size: 20px 20px;
        }

        .project-body { padding: 1.25rem; }

        .tech-tag {
            display: inline-flex;
            font-size: 0.68rem;
            font-weight: 600;
            padding: 0.18rem 0.55rem;
            border-radius: 50px;
            background: rgba(99,102,241,0.1);
            color: #6366f1;
            border: 1px solid rgba(99,102,241,0.15);
            margin: 0.15rem;
        }

        /* Social links */
        .social-btn {
            width: 42px; height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        body.light-mode .social-btn {
            background: rgba(99,102,241,0.08);
            color: #6366f1;
            border: 1px solid rgba(99,102,241,0.15);
        }

        body.dark-mode .social-btn {
            background: rgba(99,102,241,0.1);
            color: #a5b4fc;
            border: 1px solid rgba(99,102,241,0.2);
        }

        .social-btn:hover {
            background: linear-gradient(135deg,#6366f1,#8b5cf6);
            color: white;
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(99,102,241,0.4);
        }

        /* Section */
        .section { padding: 5rem 0; }

        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #6366f1;
            margin-bottom: 0.75rem;
        }

        .section-label::before,
        .section-label::after {
            content: '';
            display: inline-block;
            width: 20px; height: 2px;
            background: linear-gradient(90deg,#6366f1,#8b5cf6);
            border-radius: 2px;
        }

        /* Reveal animations */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.4,0,0.2,1);
        }
        .reveal.visible { opacity:1; transform:none; }

        ::-webkit-scrollbar { width:6px; }
        ::-webkit-scrollbar-thumb {
            background:linear-gradient(180deg,#6366f1,#8b5cf6);
            border-radius:50px;
        }
    </style>
</head>
<body class="light-mode">

<?php include '../includes/navbar.php'; ?>

<!-- ══════════════════════════════════════
     HERO SECTION
══════════════════════════════════════ -->
<section class="hero-section" id="home">

    <div class="bg-blob" style="width:500px;height:500px;background:rgba(99,102,241,0.2);top:-150px;right:-80px;"></div>
    <div class="bg-blob" style="width:350px;height:350px;background:rgba(139,92,246,0.15);bottom:-80px;left:-60px;animation-delay:3s;"></div>

    <div style="max-width:1100px; margin:0 auto; padding:0 1.5rem; text-align:center; position:relative; z-index:1;">

        <!-- ✅ Status Badge from DB -->
        <div class="status-badge" style="margin:0 auto 1.5rem; width:fit-content;">
            <div class="status-dot"></div>
            Available for freelance work
        </div>

        <!-- ✅ Hero Title from DB -->
        <h1 style="font-size:clamp(2rem,5vw,3.8rem); font-weight:800; line-height:1.1; margin-bottom:1rem;">
            <?= setting($s, 'hero_title', 'Hi, I\'m') ?>
            <span class="gradient-text">
                <?= setting($s, 'site_name', 'Azizi Samim') ?>
            </span>
        </h1>
          
        <!-- ✅ Typing subtitle -->
        <h2 style="font-size:clamp(1.2rem,3vw,1.8rem); font-weight:600; margin-bottom:1.25rem; color:#94a3b8;">
            <?= setting($s, 'hero_subtitle', 'Freelance') ?>
            <span id="typingText" class="gradient-text"></span>
            <span class="typing-cursor"></span>
        </h2>

        <!-- ✅ Hero Description from DB -->
        <p style="font-size:1rem; max-width:580px; margin:0 auto 2.5rem; line-height:1.85; color:#64748b;">
            <?= setting($s, 'hero_description',
                'I build beautiful, high-performance web experiences that help businesses grow.') ?>
        </p>

        <!-- CTA Buttons -->
        <div style="display:flex; justify-content:center; gap:1rem; flex-wrap:wrap; margin-bottom:3rem;">
            <a href="projects.php" class="btn-primary">
                <span>View My Work</span>
                <i class="fas fa-arrow-right"></i>
            </a>
            <a href="contacts.php" class="btn-secondary">
                <i class="fas fa-paper-plane"></i>
                <span>Hire Me</span>
            </a>
            <?php if (!empty($s['cv_file'])): ?>
                <a href="<?= setting($s, 'cv_file') ?>"
                   download
                   class="btn-secondary">
                    <i class="fas fa-download"></i>
                    <span>Download CV</span>
                </a>
            <?php endif; ?>
        </div>

        <!-- ✅ Social Links from DB -->
        <div style="display:flex; justify-content:center; gap:0.75rem; margin-bottom:1rem;">
            <?php
            $socials = [
                ['key'=>'github_url',    'icon'=>'fab fa-github',     'label'=>'GitHub'],
                ['key'=>'facebook_url',  'icon'=>'fab fa-facebook-f', 'label'=>'Facebook'],
                ['key'=>'linkedin_url',  'icon'=>'fab fa-linkedin-in','label'=>'LinkedIn'],
                ['key'=>'twitter_url',   'icon'=>'fab fa-twitter',    'label'=>'Twitter'],
                ['key'=>'instagram_url', 'icon'=>'fab fa-instagram',  'label'=>'Instagram'],
            ];
            foreach ($socials as $social):
                $url = $s[$social['key']] ?? '';
                if (empty($url)) continue;
            ?>
                <a href="<?= htmlspecialchars($url) ?>"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="social-btn"
                   title="<?= $social['label'] ?>">
                    <i class="<?= $social['icon'] ?>"></i>
                </a>
            <?php endforeach; ?>

            <!-- WhatsApp direct -->
            <?php if (!empty($s['whatsapp'])): ?>
                <a href="https://wa.me/<?= preg_replace('/\D','',$s['whatsapp']) ?>"
                   target="_blank"
                   class="social-btn"
                   title="WhatsApp">
                    <i class="fab fa-whatsapp"></i>
                </a>
            <?php endif; ?>
        </div>

        <!-- ✅ Stats from DB -->
        <div style="
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:1rem;
            margin-top:3rem;
            max-width:700px;
            margin-left:auto;
            margin-right:auto;
        " class="reveal">
            <?php
            $stats = [
                [
                    'num'   => setting($s, 'about_years',    '3+'),
                    'label' => 'Years Experience',
                    'icon'  => 'fas fa-calendar',
                    'color' => '#6366f1',
                ],
                [
                    'num'   => setting($s, 'about_projects', '50+'),
                    'label' => 'Projects Done',
                    'icon'  => 'fas fa-code',
                    'color' => '#8b5cf6',
                ],
                [
                    'num'   => setting($s, 'about_clients',  '30+'),
                    'label' => 'Happy Clients',
                    'icon'  => 'fas fa-smile',
                    'color' => '#a855f7',
                ],
                [
                    'num'   => '100%',
                    'label' => 'Satisfaction',
                    'icon'  => 'fas fa-star',
                    'color' => '#f59e0b',
                ],
            ];
            foreach ($stats as $stat): ?>
                <div class="stat-card">
                    <i class="<?= $stat['icon'] ?>"
                       style="font-size:1.2rem; color:<?= $stat['color'] ?>; margin-bottom:0.5rem; display:block;"></i>
                    <div class="stat-num gradient-text"><?= $stat['num'] ?></div>
                    <div style="font-size:0.72rem; color:#94a3b8; font-weight:500; margin-top:0.2rem;">
                        <?= $stat['label'] ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════
     FEATURED PROJECTS
══════════════════════════════════════ -->
<section class="section" style="background:transparent;" id="projects">
    <div style="max-width:1100px; margin:0 auto; padding:0 1.5rem;">

        <div style="text-align:center; margin-bottom:3rem;" class="reveal">
            <div class="section-label" style="justify-content:center;">
                My Work
            </div>
            <h2 style="font-size:2.2rem; font-weight:800; margin-bottom:0.75rem;">
                Featured <span class="gradient-text">Projects</span>
            </h2>
            <p style="font-size:0.95rem; color:#94a3b8; max-width:480px; margin:0 auto; line-height:1.8;">
                Real-world applications I built from scratch
            </p>
        </div>

        <!-- ✅ Projects from Database -->
        <?php if (!empty($projects)): ?>
            <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(320px,1fr)); gap:1.5rem; margin-bottom:2.5rem;">
                <?php foreach ($projects as $p): ?>
                    <div class="project-card reveal">

                        <!-- Banner -->
                        <div class="project-banner"
                             style="background:<?= htmlspecialchars($p['gradient'] ?: 'linear-gradient(135deg,#6366f1,#8b5cf6)') ?>;">

                            <!-- Status badge -->
                            <div style="
                                position:absolute; top:0.75rem; right:0.75rem;
                                font-size:0.62rem; font-weight:700;
                                padding:0.2rem 0.55rem; border-radius:50px;
                                text-transform:uppercase; letter-spacing:0.04em;
                                backdrop-filter:blur(8px);
                                background:rgba(34,197,94,0.85); color:white;
                            ">
                                ● <?= ucfirst(htmlspecialchars($p['status'])) ?>
                            </div>

                            <?php if ($p['is_featured']): ?>
                                <div style="
                                    position:absolute; top:0.75rem; left:0.75rem;
                                    font-size:0.62rem; font-weight:700;
                                    padding:0.2rem 0.55rem; border-radius:50px;
                                    background:linear-gradient(135deg,#6366f1,#8b5cf6);
                                    color:white;
                                ">
                                    ⭐ Featured
                                </div>
                            <?php endif; ?>

                            <span style="position:relative;z-index:1;filter:drop-shadow(0 4px 8px rgba(0,0,0,0.2));">
                                <?= $p['emoji'] ?>
                            </span>
                        </div>

                        <!-- Body -->
                        <div class="project-body">

                            <p style="font-size:0.72rem; color:#6366f1; font-weight:500; margin-bottom:0.25rem;">
                                <?= htmlspecialchars($p['subtitle'] ?? '') ?>
                            </p>

                            <h3 style="font-size:1.15rem; font-weight:700; margin-bottom:0.5rem;
                                       background:linear-gradient(135deg,#6366f1,#8b5cf6);
                                       -webkit-background-clip:text; -webkit-text-fill-color:transparent;">
                                <?= htmlspecialchars($p['title']) ?>
                            </h3>

                            <p style="font-size:0.82rem; line-height:1.7; color:#94a3b8; margin-bottom:0.85rem;">
                                <?= htmlspecialchars(substr($p['description'], 0, 120)) ?>...
                            </p>

                            <!-- Meta -->
                            <div style="display:flex; gap:0.5rem; flex-wrap:wrap; margin-bottom:0.85rem;">
                                <?php if ($p['year']): ?>
                                    <span style="
                                        font-size:0.68rem; font-weight:600;
                                        padding:0.18rem 0.55rem; border-radius:50px;
                                        background:#0f172a; border:1px solid #334155; color:#94a3b8;
                                    ">📅 <?= $p['year'] ?></span>
                                <?php endif; ?>
                                <?php if ($p['duration']): ?>
                                    <span style="
                                        font-size:0.68rem; font-weight:600;
                                        padding:0.18rem 0.55rem; border-radius:50px;
                                        background:#0f172a; border:1px solid #334155; color:#94a3b8;
                                    ">⏱️ <?= htmlspecialchars($p['duration']) ?></span>
                                <?php endif; ?>
                            </div>

                            <!-- Tech tags -->
                            <?php if (!empty($p['technologies'])): ?>
                                <div style="margin-bottom:1rem;">
                                    <?php foreach (array_slice($p['technologies'], 0, 4) as $tech): ?>
                                        <span class="tech-tag">
                                            <i class="<?= $tech['icon'] ?>"
                                               style="color:<?= $tech['color'] ?>; margin-right:2px;"></i>
                                            <?= htmlspecialchars($tech['name']) ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <!-- Buttons -->
                            <div style="
                                display:flex; gap:0.5rem;
                                padding-top:0.85rem;
                                border-top:1px solid #334155;
                            ">
                                <?php if (!empty($p['github_url'])): ?>
                                    <a href="<?= htmlspecialchars($p['github_url']) ?>"
                                       target="_blank"
                                       style="
                                           flex:1; display:flex; align-items:center; justify-content:center; gap:0.4rem;
                                           padding:0.55rem; border-radius:10px;
                                           background:rgba(99,102,241,0.08); color:#6366f1;
                                           text-decoration:none; font-size:0.78rem; font-weight:600;
                                           border:1px solid rgba(99,102,241,0.15);
                                           transition:all 0.3s ease;
                                       "
                                       onmouseover="this.style.background='#6366f1';this.style.color='white'"
                                       onmouseout="this.style.background='rgba(99,102,241,0.08)';this.style.color='#6366f1'">
                                        <i class="fab fa-github"></i> GitHub
                                    </a>
                                <?php endif; ?>

                                <?php if (!empty($p['live_url'])): ?>
                                    <a href="<?= htmlspecialchars($p['live_url']) ?>"
                                       target="_blank"
                                       style="
                                           flex:1; display:flex; align-items:center; justify-content:center; gap:0.4rem;
                                           padding:0.55rem; border-radius:10px;
                                           background:linear-gradient(135deg,#6366f1,#8b5cf6); color:white;
                                           text-decoration:none; font-size:0.78rem; font-weight:600;
                                           transition:all 0.3s ease;
                                       "
                                       onmouseover="this.style.transform='translateY(-2px)'"
                                       onmouseout="this.style.transform=''">
                                        <i class="fas fa-external-link-alt"></i> Live Demo
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div style="text-align:center;" class="reveal">
                <a href="projects.php" class="btn-primary">
                    <span>View All Projects</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        <?php else: ?>
            <div style="text-align:center; padding:3rem; color:#64748b;">
                <i class="fas fa-code" style="font-size:2rem; margin-bottom:0.75rem; display:block;"></i>
                <p>Projects coming soon...</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- ══════════════════════════════════════
     CONTACT SECTION
══════════════════════════════════════ -->
<section class="section" id="contact">
    <div style="max-width:700px; margin:0 auto; padding:0 1.5rem; text-align:center;">

        <div class="reveal" style="
            border-radius:28px;
            padding:3rem 2.5rem;
            background:linear-gradient(135deg,#6366f1,#8b5cf6,#a855f7);
            position:relative; overflow:hidden;
        ">
            <div style="position:absolute;top:-60px;right:-60px;width:200px;height:200px;border-radius:50%;background:rgba(255,255,255,0.07);"></div>

            <h2 style="font-size:2rem; font-weight:800; color:white; margin-bottom:1rem;">
                Let's Work Together 🚀
            </h2>

            <p style="font-size:0.92rem; color:rgba(255,255,255,0.8); margin-bottom:2rem; line-height:1.7;">
                <?= setting($s, 'about_text', 'I\'m available for freelance projects. Let\'s build something great!') ?>
            </p>

            <div style="display:flex; justify-content:center; gap:1rem; flex-wrap:wrap;">

                <!-- ✅ WhatsApp from DB -->
                <?php if (!empty($s['whatsapp'])): ?>
                    <a href="https://wa.me/<?= preg_replace('/\D','',$s['whatsapp']) ?>?text=Hi%20Azizi!%20I%20want%20to%20hire%20you."
                       target="_blank"
                       style="
                           display:inline-flex; align-items:center; gap:0.5rem;
                           padding:0.85rem 1.75rem;
                           background:white; color:#25d366;
                           border-radius:50px; font-weight:700;
                           font-size:0.9rem; text-decoration:none;
                           transition:all 0.3s ease;
                       "
                       onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 12px 28px rgba(0,0,0,0.2)'"
                       onmouseout="this.style.transform='';this.style.boxShadow=''">
                        <i class="fab fa-whatsapp" style="font-size:1.1rem;"></i>
                        WhatsApp Me
                    </a>
                <?php endif; ?>

                <!-- ✅ Email from DB -->
                <a href="mailto:<?= setting($s, 'contact_email', 'samiaziziazizi6367@gmail.com') ?>"
                   style="
                       display:inline-flex; align-items:center; gap:0.5rem;
                       padding:0.85rem 1.75rem;
                       background:rgba(255,255,255,0.15); color:white;
                       border:2px solid rgba(255,255,255,0.3);
                       border-radius:50px; font-weight:600;
                       font-size:0.9rem; text-decoration:none;
                       transition:all 0.3s ease;
                   "
                   onmouseover="this.style.background='rgba(255,255,255,0.25)';this.style.transform='translateY(-3px)'"
                   onmouseout="this.style.background='rgba(255,255,255,0.15)';this.style.transform=''">
                    <i class="fas fa-envelope"></i>
                    Email Me
                </a>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>

<script src="assets/js/app.js"></script>
<script>
    /* ===== THEME SYNC ===== */
    const saved = localStorage.getItem('theme') || 'light';
    document.body.className = saved + '-mode';

    const themeObs = new MutationObserver(() => {
        const dark = document.body.classList.contains('dark-mode');
        document.querySelectorAll('[data-theme-text]').forEach(el => {
            el.style.color = dark ? '#94a3b8' : '#64748b';
        });
    });
    themeObs.observe(document.body, { attributes:true, attributeFilter:['class'] });

    /* ===== TYPING ANIMATION ===== */
    const roles = [
        'Web Developer',
        'UI/UX Designer',
        'PHP Expert',
        'React Developer',
        'Problem Solver',
    ];
    let roleIndex = 0, charIndex = 0, deleting = false;

    function typeEffect() {
        const el   = document.getElementById('typingText');
        const word = roles[roleIndex];

        if (!deleting) {
            el.textContent = word.slice(0, ++charIndex);
            if (charIndex === word.length) {
                deleting = true;
                setTimeout(typeEffect, 1800);
                return;
            }
        } else {
            el.textContent = word.slice(0, --charIndex);
            if (charIndex === 0) {
                deleting   = false;
                roleIndex  = (roleIndex + 1) % roles.length;
            }
        }
        setTimeout(typeEffect, deleting ? 60 : 100);
    }
    typeEffect();

    /* ===== SCROLL REVEAL ===== */
    const reveals = document.querySelectorAll('.reveal');
    const revealObs = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (e.isIntersecting) e.target.classList.add('visible');
        });
    }, { threshold: 0.1 });
    reveals.forEach(el => revealObs.observe(el));

    /* ===== SMOOTH SCROLL ===== */
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', e => {
            e.preventDefault();
            const t = document.querySelector(a.getAttribute('href'));
            if (t) t.scrollIntoView({ behavior:'smooth' });
        });
    });
</script>
</body>
</html>