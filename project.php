<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects | Sami ullh Azizi - Web Developer</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
            transition: background-color 0.5s ease, color 0.5s ease;
        }

        body.light-mode { background-color: #f8fafc; color: #1e293b; }
        body.dark-mode  { background-color: #0f172a; color: #e2e8f0; }

        /* ===== PAGE PROGRESS ===== */
        .page-progress {
            position: fixed;
            top: 0; left: 0;
            height: 3px;
            background: linear-gradient(90deg, #6366f1, #8b5cf6, #a855f7);
            z-index: 9999;
            width: 0%;
            transition: width 0.1s ease;
        }

        /* ===== GRADIENT TEXT ===== */
        .gradient-text {
            background: linear-gradient(135deg, #6366f1, #8b5cf6, #a855f7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* ===== SECTION LABEL ===== */
        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: #6366f1;
            margin-bottom: 0.75rem;
        }

        .section-label::before,
        .section-label::after {
            content: '';
            display: inline-block;
            width: 24px; height: 2px;
            background: linear-gradient(90deg, #6366f1, #8b5cf6);
            border-radius: 2px;
        }

        /* ===== HERO ===== */
        .projects-hero {
            min-height: 42vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            padding-top: 90px;
        }

        .bg-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(110px);
            animation: blobFloat 8s ease-in-out infinite;
            pointer-events: none;
        }

        .bg-blob-1 {
            width: 500px; height: 500px;
            background: rgba(99,102,241,0.2);
            top: -150px; right: -80px;
        }

        .bg-blob-2 {
            width: 350px; height: 350px;
            background: rgba(168,85,247,0.15);
            bottom: -80px; left: -60px;
            animation-delay: 3s;
        }

        .bg-blob-3 {
            width: 250px; height: 250px;
            background: rgba(139,92,246,0.12);
            top: 40%; left: 45%;
            animation-delay: 5s;
        }

        @keyframes blobFloat {
            0%,100% { transform: translate(0,0) scale(1); }
            33%  { transform: translate(30px,-20px) scale(1.05); }
            66%  { transform: translate(-20px,15px) scale(0.95); }
        }

        body.light-mode .projects-hero::before {
            content: '';
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(99,102,241,0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(99,102,241,0.05) 1px, transparent 1px);
            background-size: 60px 60px;
        }

        body.dark-mode .projects-hero::before {
            content: '';
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(99,102,241,0.08) 1px, transparent 1px),
                linear-gradient(90deg, rgba(99,102,241,0.08) 1px, transparent 1px);
            background-size: 60px 60px;
        }

        /* ===== BREADCRUMB ===== */
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            justify-content: center;
            margin-bottom: 1rem;
        }

        body.light-mode .breadcrumb a { color: #94a3b8; }
        body.dark-mode  .breadcrumb a { color: #64748b; }
        .breadcrumb a { text-decoration: none; transition: color 0.2s; }
        .breadcrumb a:hover { color: #6366f1; }
        body.light-mode .breadcrumb span { color: #cbd5e1; }
        body.dark-mode  .breadcrumb span { color: #475569; }
        .breadcrumb .current { color: #6366f1; font-weight: 500; }

        /* ===== FILTER TABS ===== */
        .filter-tabs {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-bottom: 2.5rem;
        }

        .filter-btn {
            padding: 0.55rem 1.4rem;
            border-radius: 50px;
            font-size: 0.83rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
            border: none;
            font-family: 'Poppins', sans-serif;
            position: relative;
            overflow: hidden;
        }

        body.light-mode .filter-btn {
            background: white;
            color: #64748b;
            border: 1.5px solid #e2e8f0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        body.dark-mode .filter-btn {
            background: #1e293b;
            color: #94a3b8;
            border: 1.5px solid #334155;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            border-color: transparent;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(99,102,241,0.38);
        }

        /* ===== FEATURED PROJECT CARD ===== */
        .featured-card {
            border-radius: 28px;
            overflow: hidden;
            position: relative;
            transition: all 0.5s cubic-bezier(0.4,0,0.2,1);
            margin-bottom: 2rem;
        }

        body.light-mode .featured-card {
            background: white;
            border: 1px solid #f1f5f9;
            box-shadow: 0 8px 40px rgba(0,0,0,0.08);
        }

        body.dark-mode .featured-card {
            background: #1e293b;
            border: 1px solid #334155;
            box-shadow: 0 8px 40px rgba(0,0,0,0.3);
        }

        .featured-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 24px 60px rgba(99,102,241,0.2);
        }

        /* ===== FEATURED CARD INNER ===== */
        .featured-inner {
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            min-height: 460px;
        }

        /* ===== MOCK BROWSER ===== */
        .mock-browser {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(0,0,0,0.2);
            transition: transform 0.4s ease;
        }

        .featured-card:hover .mock-browser {
            transform: scale(1.02) rotate(-1deg);
        }

        .mock-browser-bar {
            padding: 0.65rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            background: #1e293b;
        }

        .browser-dots {
            display: flex;
            gap: 0.4rem;
        }

        .browser-dot {
            width: 10px; height: 10px;
            border-radius: 50%;
        }

        .browser-url {
            flex: 1;
            background: #0f172a;
            border-radius: 6px;
            padding: 0.3rem 0.75rem;
            font-size: 0.72rem;
            color: #64748b;
            font-family: monospace;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .mock-browser-screen {
            width: 100%;
            aspect-ratio: 16/9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            position: relative;
            overflow: hidden;
        }

        /* ===== PROJECT CARD (grid) ===== */
        .project-card {
            border-radius: 22px;
            overflow: hidden;
            position: relative;
            transition: all 0.45s cubic-bezier(0.4,0,0.2,1);
            display: flex;
            flex-direction: column;
        }

        body.light-mode .project-card {
            background: white;
            border: 1px solid #f1f5f9;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        }

        body.dark-mode .project-card {
            background: #1e293b;
            border: 1px solid #334155;
            box-shadow: 0 4px 20px rgba(0,0,0,0.25);
        }

        .project-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, #6366f1, #8b5cf6);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .project-card:hover::before { opacity: 1; }

        .project-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(99,102,241,0.18);
            border-color: rgba(99,102,241,0.2);
        }

        /* ===== CARD THUMBNAIL ===== */
        .card-thumb {
            position: relative;
            overflow: hidden;
            aspect-ratio: 16/9;
        }

        .card-thumb-inner {
            width: 100%; height: 100%;
            transition: transform 0.5s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            position: relative;
        }

        .project-card:hover .card-thumb-inner { transform: scale(1.06); }

        /* Overlay on hover */
        .card-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg,
                rgba(99,102,241,0.92), rgba(139,92,246,0.92));
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            opacity: 0;
            transition: opacity 0.35s ease;
        }

        .project-card:hover .card-overlay { opacity: 1; }

        .overlay-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.6rem 1.2rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
            font-family: 'Poppins', sans-serif;
        }

        .overlay-btn-primary {
            background: white;
            color: #6366f1;
        }

        .overlay-btn-secondary {
            background: rgba(255,255,255,0.15);
            color: white;
            border: 1.5px solid rgba(255,255,255,0.4);
        }

        .overlay-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.2);
        }

        /* Status badge on card */
        .card-status {
            position: absolute;
            top: 0.85rem;
            right: 0.85rem;
            font-size: 0.68rem;
            font-weight: 700;
            padding: 0.25rem 0.65rem;
            border-radius: 50px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            backdrop-filter: blur(8px);
        }

        .status-live {
            background: rgba(34,197,94,0.9);
            color: white;
        }

        .status-dev {
            background: rgba(251,191,36,0.9);
            color: #1e293b;
        }

        .status-featured {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
        }

        /* ===== CARD BODY ===== */
        .card-body {
            padding: 1.5rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* ===== TECH TAG ===== */
        .tech-tag {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            font-size: 0.7rem;
            font-weight: 600;
            padding: 0.2rem 0.6rem;
            border-radius: 50px;
            transition: all 0.2s ease;
        }

        body.light-mode .tech-tag {
            background: rgba(99,102,241,0.08);
            color: #6366f1;
            border: 1px solid rgba(99,102,241,0.15);
        }

        body.dark-mode .tech-tag {
            background: rgba(99,102,241,0.12);
            color: #a5b4fc;
            border: 1px solid rgba(99,102,241,0.2);
        }

        .tech-tag:hover {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            border-color: transparent;
            transform: translateY(-1px);
        }

        /* ===== METRIC PILL ===== */
        .metric-pill {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.5rem 0.85rem;
            border-radius: 12px;
            font-size: 0.78rem;
            font-weight: 600;
        }

        body.light-mode .metric-pill { background: #f8fafc; border: 1px solid #f1f5f9; }
        body.dark-mode  .metric-pill { background: #0f172a; border: 1px solid #1e293b; }

        /* ===== PROGRESS RING ===== */
        .progress-ring { transform: rotate(-90deg); }
        .progress-ring-circle {
            transition: stroke-dashoffset 1.5s cubic-bezier(0.4,0,0.2,1);
            stroke-linecap: round;
        }

        /* ===== GLASS CARD ===== */
        .glass-card {
            border-radius: 20px;
            padding: 1.75rem;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        body.light-mode .glass-card {
            background: white;
            border: 1px solid #f1f5f9;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        }

        body.dark-mode .glass-card {
            background: #1e293b;
            border: 1px solid #334155;
            box-shadow: 0 4px 20px rgba(0,0,0,0.25);
        }

        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 16px 40px rgba(99,102,241,0.15);
        }

        .glass-card-top {
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, #6366f1, #8b5cf6);
            border-radius: 20px 20px 0 0;
        }

        /* ===== REVEAL ANIMATIONS ===== */
        .reveal {
            opacity: 0;
            transform: translateY(35px);
            transition: all 0.8s cubic-bezier(0.4,0,0.2,1);
        }

        .reveal-left {
            opacity: 0;
            transform: translateX(-35px);
            transition: all 0.8s cubic-bezier(0.4,0,0.2,1);
        }

        .reveal-right {
            opacity: 0;
            transform: translateX(35px);
            transition: all 0.8s cubic-bezier(0.4,0,0.2,1);
        }

        .reveal.visible,
        .reveal-left.visible,
        .reveal-right.visible { opacity: 1; transform: none; }

        /* ===== STEP ITEM ===== */
        .step-item {
            display: flex;
            gap: 1rem;
            padding-bottom: 1.5rem;
            position: relative;
        }

        .step-item:not(:last-child)::before {
            content: '';
            position: absolute;
            left: 19px;
            top: 40px;
            bottom: 0;
            width: 2px;
            background: linear-gradient(180deg, rgba(99,102,241,0.4), transparent);
        }

        .step-num {
            width: 40px; height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 0.8rem;
            font-weight: 700;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(99,102,241,0.35);
        }

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #6366f1, #8b5cf6);
            border-radius: 50px;
        }

        ::selection { background: rgba(99,102,241,0.25); }

        /* ===== LIGHTBOX ===== */
        .lightbox {
            position: fixed;
            inset: 0;
            z-index: 9998;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        .lightbox.open {
            opacity: 1;
            pointer-events: all;
        }

        .lightbox-backdrop {
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.85);
            backdrop-filter: blur(8px);
        }

        .lightbox-content {
            position: relative;
            z-index: 1;
            border-radius: 24px;
            overflow: hidden;
            max-width: 90vw;
            width: 800px;
            transform: scale(0.9);
            transition: transform 0.3s cubic-bezier(0.34,1.56,0.64,1);
        }

        .lightbox.open .lightbox-content { transform: scale(1); }

        .lightbox-close {
            position: absolute;
            top: 1rem; right: 1rem;
            width: 36px; height: 36px;
            border-radius: 50%;
            background: rgba(0,0,0,0.5);
            border: none;
            color: white;
            font-size: 0.9rem;
            cursor: pointer;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .lightbox-close:hover {
            background: #ef4444;
            transform: scale(1.1);
        }

        /* ===== ANIMATED COUNTER ===== */
        .counter { display: inline-block; }

        /* ===== TOOLTIP ===== */
        [data-tip] { position: relative; }
        [data-tip]::after {
            content: attr(data-tip);
            position: absolute;
            bottom: 115%;
            left: 50%;
            transform: translateX(-50%);
            background: #1e293b;
            color: white;
            font-size: 0.72rem;
            padding: 0.35rem 0.8rem;
            border-radius: 8px;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s;
            font-family: 'Poppins', sans-serif;
        }

        [data-tip]:hover::after { opacity: 1; }

        /* ===== CARD SHINE EFFECT ===== */
        .shine {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                105deg,
                transparent 40%,
                rgba(255,255,255,0.07) 50%,
                transparent 60%
            );
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }

        .project-card:hover .shine,
        .featured-card:hover .shine { transform: translateX(100%); }
    </style>
</head>

<body class="light-mode">

    <!-- Progress Bar -->
    <div class="page-progress" id="pageProgress"></div>

    <?php include 'includes/navbar.php'; ?>

    <!-- =================== HERO =================== -->
    <section class="projects-hero">
        <div class="bg-blob bg-blob-1"></div>
        <div class="bg-blob bg-blob-2"></div>
        <div class="bg-blob bg-blob-3"></div>

        <div style="text-align:center; position:relative; z-index:1; padding:0 1.5rem;">
            <nav class="breadcrumb">
                <a href="index.php">
                    <i class="fas fa-home" style="font-size:0.75rem;"></i> Home
                </a>
                <span>/</span>
                <span class="current">Projects</span>
            </nav>

            <div class="section-label" style="justify-content:center;">
                My Portfolio
            </div>

            <h1 style="font-size:3rem; font-weight:800; line-height:1.15; margin-bottom:1rem;">
                Projects I've <span class="gradient-text">Built 🛠️</span>
            </h1>

            <p style="font-size:1rem; max-width:520px; margin:0 auto 1.75rem; line-height:1.8;"
               id="heroSub">
                Real-world web applications I've designed and developed from scratch —
                each one solving a unique problem with clean code and great UX.
            </p>

            <!-- Stats row -->
            <div style="
                display:inline-flex; gap:2.5rem;
                padding:1rem 2.5rem;
                border-radius:60px;
                backdrop-filter:blur(12px);
            " id="heroStats">
                <?php
                $heroStats = [
                    ['num'=>'10',   'label'=>'Projects Built'],
                    ['num'=>'3+',  'label'=>'Years Coding'],
                    ['num'=>'100%','label'=>'Self-Made'],
                ];
                foreach ($heroStats as $hs): ?>
                    <div style="text-align:center;">
                        <div style="
                            font-size:1.5rem; font-weight:800;
                            background:linear-gradient(135deg,#6366f1,#8b5cf6);
                            -webkit-background-clip:text;
                            -webkit-text-fill-color:transparent;
                            background-clip:text;
                        "><?= $hs['num'] ?></div>
                        <div style="font-size:0.72rem; color:#94a3b8; font-weight:500; margin-top:0.1rem;">
                            <?= $hs['label'] ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- =================== MAIN =================== -->
  <style>
    /* ================================================
       BASE
    ================================================ */
    * { box-sizing: border-box; }

    main {
        max-width: 1200px;
        margin: 0 auto;
        padding: 3rem 1.5rem 5rem;
    }

    /* ================================================
       FILTER TABS
    ================================================ */
    .filter-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 2rem;
        justify-content: center;
    }

    .filter-btn {
        white-space: nowrap;
        font-size: clamp(0.75rem, 2vw, 0.88rem);
    }

    /* ================================================
       FEATURED CARD INNER LAYOUT
    ================================================ */
    .featured-card {
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }

    .featured-inner {
        display: grid;
        grid-template-columns: 1fr 1fr;
    }

    /* Features grid inside card */
    .feat-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.4rem;
    }

    /* Action buttons row */
    .action-btns {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
        margin-top: 0.25rem;
    }

    /* ================================================
       PROJECT DETAILS GRID (Deep Dive)
    ================================================ */
    .details-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        margin-bottom: 2rem;
    }

    /* ================================================
       TECH GRID
    ================================================ */
    .tech-all-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 1rem;
    }

    /* ================================================
       CTA BANNER
    ================================================ */
    .cta-section {
        border-radius: 28px;
        padding: 3rem 2.5rem;
        background: linear-gradient(135deg, #6366f1, #8b5cf6, #a855f7);
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .cta-btns {
        display: flex;
        justify-content: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    /* ================================================
       METRICS PILLS
    ================================================ */
    .metrics-row {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
        justify-content: center;
        position: relative;
        z-index: 1;
    }

    /* ================================================
       MOCK BROWSER
    ================================================ */
    .mock-browser {
        width: 100%;
        max-width: 380px;
        position: relative;
        z-index: 1;
    }

    /* ================================================
       💻 LARGE TABLET  ≤ 1024px
    ================================================ */
    @media (max-width: 1024px) {

        .tech-all-grid {
            grid-template-columns: repeat(4, 1fr);
        }

        .featured-inner {
            grid-template-columns: 1fr 1fr;
        }

        .details-grid {
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }
    }

    /* ================================================
       📱 TABLET  ≤ 900px
    ================================================ */
    @media (max-width: 900px) {

        /* Featured card: stack visual on top */
        .featured-inner {
            grid-template-columns: 1fr !important;
            direction: ltr !important;
        }

        /* Reset RTL trick for even cards */
        .featured-inner > div {
            direction: ltr !important;
        }

        /* Visual side full width */
        .featured-inner > div:first-child {
            min-height: 280px;
        }

        /* Features grid: 1 col on tablet */
        .feat-grid {
            grid-template-columns: 1fr 1fr;
        }

        .details-grid {
            grid-template-columns: 1fr 1fr;
        }

        .tech-all-grid {
            grid-template-columns: repeat(4, 1fr);
        }

        .cta-section {
            padding: 2.5rem 1.5rem;
        }
    }

    /* ================================================
       📱 MOBILE  ≤ 768px
    ================================================ */
    @media (max-width: 768px) {

        main {
            padding: 2rem 1rem 3rem;
        }

        /* Filter tabs scroll on mobile */
        .filter-tabs {
            display: flex;
            flex-wrap: nowrap;
            overflow-x: auto;
            justify-content: flex-start;
            gap: 0.5rem;
            padding-bottom: 0.5rem;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }

        .filter-tabs::-webkit-scrollbar {
            display: none;
        }

        .filter-btn {
            flex-shrink: 0;
        }

        /* Featured card full stack */
        .featured-inner {
            grid-template-columns: 1fr !important;
        }

        /* Content padding reduce */
        .featured-inner > div {
            padding: 1.5rem !important;
            direction: ltr !important;
        }

        /* Featured badge position */
        .featured-card > div[style*="position:absolute"] {
            font-size: 0.6rem !important;
        }

        /* Title size */
        .featured-inner h2 {
            font-size: clamp(1.4rem, 5vw, 2rem) !important;
        }

        /* Features: 1 col on mobile */
        .feat-grid {
            grid-template-columns: 1fr !important;
        }

        /* Action buttons: wrap nicely */
        .action-btns {
            gap: 0.5rem;
        }

        .action-btns a,
        .action-btns span,
        .action-btns button {
            padding: 0.65rem 1.2rem !important;
            font-size: 0.82rem !important;
        }

        /* Details grid: stack */
        .details-grid {
            grid-template-columns: 1fr !important;
            gap: 1.25rem;
        }

        /* Tech grid: 3 col */
        .tech-all-grid {
            grid-template-columns: repeat(3, 1fr) !important;
            gap: 0.75rem;
        }

        /* CTA */
        .cta-section {
            padding: 2rem 1.25rem;
            border-radius: 20px;
        }

        .cta-section h3 {
            font-size: clamp(1.2rem, 5vw, 1.8rem) !important;
        }

        .cta-btns {
            flex-direction: column;
            align-items: center;
        }

        .cta-btns a {
            width: 100%;
            max-width: 280px;
            justify-content: center;
        }

        /* Glass card padding */
        .glass-card {
            padding: 1.25rem !important;
        }

        /* Mock browser shrink */
        .mock-browser {
            max-width: 100% !important;
        }

        /* Metrics pills wrap */
        .metrics-row {
            gap: 0.5rem;
        }

        .metrics-row > div {
            font-size: 0.72rem !important;
            padding: 0.4rem 0.75rem !important;
        }
    }

    /* ================================================
       📱 SMALL MOBILE  ≤ 480px
    ================================================ */
    @media (max-width: 480px) {

        main {
            padding: 1.5rem 0.75rem 2.5rem;
        }

        /* Featured card padding */
        .featured-inner > div {
            padding: 1.25rem !important;
        }

        /* Visual side height */
        .featured-inner > div:first-child {
            min-height: 220px !important;
            padding: 1.5rem !important;
        }

        /* Emoji in mock browser */
        .mock-browser-screen > div[style*="font-size:4.5rem"] {
            font-size: 3rem !important;
        }

        /* Tech tags */
        .tech-tag {
            font-size: 0.72rem !important;
            padding: 0.2rem 0.5rem !important;
        }

        /* Tech all grid: 3 col */
        .tech-all-grid {
            grid-template-columns: repeat(3, 1fr) !important;
            gap: 0.5rem;
        }

        .tech-item {
            padding: 0.75rem 0.25rem !important;
        }

        .tech-item i {
            font-size: 1.5rem !important;
        }

        /* Action buttons: full width stack */
        .action-btns {
            flex-direction: column;
            width: 100%;
        }

        .action-btns a,
        .action-btns span,
        .action-btns button {
            width: 100% !important;
            justify-content: center !important;
        }

        /* Year/role badges wrap */
        .badge-row {
            flex-wrap: wrap;
            gap: 0.4rem;
        }

        /* Step items */
        .step-item {
            gap: 0.5rem !important;
        }

        .step-num {
            width: 24px !important;
            height: 24px !important;
            font-size: 0.7rem !important;
            flex-shrink: 0;
        }

        /* CTA */
        .cta-section {
            padding: 1.75rem 1rem;
            border-radius: 16px;
        }

        .cta-section h3 {
            font-size: 1.2rem !important;
        }

        .cta-btns a {
            font-size: 0.85rem !important;
            padding: 0.75rem 1.25rem !important;
        }
    }

    /* ================================================
       📱 EXTRA SMALL  ≤ 360px
    ================================================ */
    @media (max-width: 360px) {

        .tech-all-grid {
            grid-template-columns: repeat(3, 1fr) !important;
        }

        .filter-btn {
            font-size: 0.72rem !important;
            padding: 0.4rem 0.75rem !important;
        }

        .featured-inner h2 {
            font-size: 1.3rem !important;
        }
    }
</style>

<main style="max-width:1200px; margin:0 auto; padding:3rem 1.5rem 5rem;">

    <!-- ===== FILTER TABS ===== -->
    <div class="filter-tabs reveal">
        <button class="filter-btn active" data-filter="all"
                onclick="filterProjects(this,'all')">
            <i class="fas fa-th" style="margin-right:0.4rem;"></i>All Projects
        </button>
        <button class="filter-btn" data-filter="web"
                onclick="filterProjects(this,'web')">
            <i class="fas fa-globe" style="margin-right:0.4rem;"></i>Web App
        </button>
        <button class="filter-btn" data-filter="news"
                onclick="filterProjects(this,'news')">
            <i class="fas fa-newspaper" style="margin-right:0.4rem;"></i>News Portal
        </button>
        <button class="filter-btn" data-filter="php"
                onclick="filterProjects(this,'php')">
            <i class="fab fa-php" style="margin-right:0.4rem;"></i>PHP
        </button>
        <button class="filter-btn" data-filter="featured"
                onclick="filterProjects(this,'featured')">
            <i class="fas fa-star" style="margin-right:0.4rem;"></i>Featured
        </button>
    </div>

    <?php
    $projects = [
        [
            'id'          => 'ketabtoon',
            'title'       => 'Ketabtoon',
            'subtitle'    => 'Online Book Platform',
            'emoji'       => '📚',
            'categories'  => ['all','web','php','featured'],
            'status'      => 'Live',
            'status_cls'  => 'status-live',
            'featured'    => true,
            'description' => 'Ketabtoon is a full-featured online book platform built entirely from scratch. Users can browse, search, and read books across multiple categories. The platform features a clean reading interface, user authentication, an admin dashboard for managing books and users, and a powerful search system.',
            'long_desc'   => 'Built with PHP & MySQL on the backend, featuring dynamic filtering, pagination, a custom CMS for adding/editing books, and a responsive front-end. The reading experience is optimized for both desktop and mobile devices.',
            'url'         => '#',
            'github'      => 'https://github.com/mehdiAzizi6367',
            'year'        => '2023',
            'duration'    => '4 months',
            'role'        => 'Full-Stack Developer',
            'thumb_gradient' => 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
            'thumb_pattern'  => '#6366f1',
            'features'    => [
                'User registration & login system',
                'Book browsing by category & genre',
                'Full-text search with filters',
                'Online reading interface',
                'Admin dashboard (CRUD)',
                'Responsive mobile design',
                'Book rating & reviews',
                'Pagination & lazy loading',
            ],
            'tech'        => [
                ['name'=>'PHP',       'icon'=>'fab fa-php',       'color'=>'#8892be'],
                ['name'=>'MySQL',     'icon'=>'fas fa-database',  'color'=>'#f59e0b'],
                ['name'=>'HTML5',     'icon'=>'fab fa-html5',     'color'=>'#e34f26'],
                ['name'=>'CSS3',      'icon'=>'fab fa-css3-alt',  'color'=>'#264de4'],
                ['name'=>'JavaScript','icon'=>'fab fa-js',        'color'=>'#eab308'],
                ['name'=>'Bootstrap', 'icon'=>'fab fa-bootstrap', 'color'=>'#7952b3'],
            ],
            'metrics'     => [
                ['label'=>'Books','value'=>'200+','icon'=>'fas fa-book', 'color'=>'#6366f1'],
                ['label'=>'Users','value'=>'50+', 'icon'=>'fas fa-users','color'=>'#8b5cf6'],
                ['label'=>'Pages','value'=>'15+', 'icon'=>'fas fa-file', 'color'=>'#a855f7'],
            ],
            'challenges'  => [
                'Building a smooth online reading experience',
                'Implementing efficient full-text search',
                'Designing a scalable database structure',
                'Creating a user-friendly admin panel',
            ],
        ],
        [
            'id'          => 'arazkhat',
            'title'       => 'Arazkhat Radio',
            'subtitle'    => 'News Portal & Radio Website',
            'emoji'       => '📻',
            'categories'  => ['all','web','news','php','featured'],
            'status'      => 'Live',
            'status_cls'  => 'status-live',
            'featured'    => true,
            'description' => 'Arazkhat Radio is a professional news portal and radio station website. It delivers breaking news, political, social, and cultural articles to readers in Afghanistan. Features include a live radio stream player, news categories, breaking news ticker, and a full admin CMS to manage all content.',
            'long_desc'   => 'The platform is built with PHP & MySQL and includes a real-time news ticker, category-based article management, featured news slider, and a built-in audio player for live radio streaming. SEO-optimized and fully responsive for mobile users.',
            'url'         => '#',
            'github'      => 'https://github.com/mehdiAzizi6367',
            'year'        => '2024',
            'duration'    => '3 months',
            'role'        => 'Full-Stack Developer & Designer',
            'thumb_gradient' => 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
            'thumb_pattern'  => '#a855f7',
            'features'    => [
                'Live radio stream player',
                'Breaking news ticker',
                'Category-based news system',
                'Featured news slider',
                'Full admin CMS panel',
                'SEO-optimized articles',
                'Image gallery & media',
                'Comment system',
            ],
            'tech'        => [
                ['name'=>'PHP',       'icon'=>'fab fa-php',       'color'=>'#8892be'],
                ['name'=>'MySQL',     'icon'=>'fas fa-database',  'color'=>'#f59e0b'],
                ['name'=>'HTML5',     'icon'=>'fab fa-html5',     'color'=>'#e34f26'],
                ['name'=>'CSS3',      'icon'=>'fab fa-css3-alt',  'color'=>'#264de4'],
                ['name'=>'JavaScript','icon'=>'fab fa-js',        'color'=>'#eab308'],
                ['name'=>'jQuery',    'icon'=>'fas fa-code',      'color'=>'#0769ad'],
                ['name'=>'laravel',   'icon'=>'fas fa-laravel',   'color'=>'#c33541'],
            ],
            'metrics'     => [
                ['label'=>'Articles',  'value'=>'100+','icon'=>'fas fa-newspaper','color'=>'#f43f5e'],
                ['label'=>'Categories','value'=>'8',   'icon'=>'fas fa-tags',     'color'=>'#8b5cf6'],
                ['label'=>'Readers',   'value'=>'Daily','icon'=>'fas fa-eye',     'color'=>'#6366f1'],
            ],
            'challenges'  => [
                'Integrating a live audio streaming player',
                'Building a real-time breaking news ticker',
                'Designing an intuitive CMS for editors',
                'Optimizing performance for low-bandwidth users',
            ],
        ],
    ];
    ?>

    <!-- ===== FEATURED PROJECTS ===== -->
    <?php foreach ($projects as $idx => $p):
        $isEven = $idx % 2 === 0;
    ?>
    <div class="featured-card reveal project-item"
         data-categories='<?= json_encode($p["categories"]) ?>'
         style="transition-delay: <?= $idx * 0.1 ?>s;">

        <div class="shine"></div>

        <!-- Featured badge -->
        <div style="
            position:absolute; top:1.25rem; left:1.25rem; z-index:10;
            background:linear-gradient(135deg,#6366f1,#8b5cf6);
            color:white; font-size:0.65rem; font-weight:700;
            padding:0.25rem 0.7rem; border-radius:50px;
            letter-spacing:0.06em; text-transform:uppercase;
            display:flex; align-items:center; gap:0.35rem;
            box-shadow:0 4px 12px rgba(99,102,241,0.4);
        ">
            <i class="fas fa-star" style="font-size:0.55rem;"></i>
            Featured Project #<?= $idx+1 ?>
        </div>

        <div class="featured-inner" style="<?= $isEven ? '' : 'direction:rtl;' ?>">

            <!-- VISUAL SIDE -->
            <div style="
                padding:2.5rem;
                background:<?= $p['thumb_gradient'] ?>;
                display:flex; flex-direction:column;
                align-items:center; justify-content:center;
                gap:1.5rem; position:relative; overflow:hidden;
                <?= $isEven ? '' : 'direction:ltr;' ?>
            ">
                <div style="position:absolute;top:-60px;right:-60px;width:200px;height:200px;border-radius:50%;background:rgba(255,255,255,0.08);"></div>
                <div style="position:absolute;bottom:-40px;left:-40px;width:150px;height:150px;border-radius:50%;background:rgba(255,255,255,0.06);"></div>
                <div style="position:absolute;top:40%;left:60%;width:80px;height:80px;border-radius:50%;background:rgba(255,255,255,0.05);"></div>

                <!-- Mock Browser -->
                <div class="mock-browser" style="width:100%; max-width:380px; position:relative; z-index:1;">
                    <div class="mock-browser-bar">
                        <div class="browser-dots">
                            <div class="browser-dot" style="background:#ef4444;"></div>
                            <div class="browser-dot" style="background:#f59e0b;"></div>
                            <div class="browser-dot" style="background:#22c55e;"></div>
                        </div>
                        <div class="browser-url">
                            <?= $p['url'] === '#' ? 'www.'.strtolower($p['id']).'.com' : $p['url'] ?>
                        </div>
                    </div>
                    <div class="mock-browser-screen" style="
                        background:linear-gradient(135deg, <?= $p['thumb_gradient'] ?>);
                    ">
                        <div style="
                            position:absolute; inset:0;
                            background-image:
                                linear-gradient(rgba(255,255,255,0.06) 1px,transparent 1px),
                                linear-gradient(90deg,rgba(255,255,255,0.06) 1px,transparent 1px);
                            background-size:20px 20px;
                        "></div>
                        <div style="
                            font-size:4.5rem; position:relative; z-index:1;
                            filter:drop-shadow(0 8px 16px rgba(0,0,0,0.3));
                            animation:floatIcon 3s ease-in-out infinite;
                        "><?= $p['emoji'] ?></div>
                        <div style="position:absolute;bottom:0;left:0;right:0;padding:0.75rem;">
                            <div style="height:6px;background:rgba(255,255,255,0.2);border-radius:3px;margin-bottom:0.4rem;width:80%;"></div>
                            <div style="height:4px;background:rgba(255,255,255,0.12);border-radius:3px;width:60%;"></div>
                        </div>
                        <div style="position:absolute;top:0.75rem;right:0.75rem;">
                            <div class="card-status <?= $p['status_cls'] ?>" style="backdrop-filter:none;">
                                ● <?= $p['status'] ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Metrics -->
                <div class="metrics-row">
                    <?php foreach ($p['metrics'] as $m): ?>
                        <div style="
                            display:flex; align-items:center; gap:0.5rem;
                            padding:0.5rem 1rem; border-radius:50px;
                            background:rgba(255,255,255,0.15);
                            border:1px solid rgba(255,255,255,0.25);
                            color:white; font-size:0.8rem; font-weight:600;
                            backdrop-filter:blur(8px);
                        ">
                            <i class="<?= $m['icon'] ?>" style="font-size:0.75rem;"></i>
                            <span><?= $m['value'] ?> <?= $m['label'] ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- CONTENT SIDE -->
            <div style="
                padding:2.5rem;
                display:flex; flex-direction:column;
                gap:1.25rem; justify-content:center;
                <?= $isEven ? '' : 'direction:ltr;' ?>
            ">
                <!-- Badges row -->
                <div class="badge-row" style="display:flex; gap:0.75rem; flex-wrap:wrap;">
                    <span style="
                        font-size:0.72rem; font-weight:600;
                        padding:0.25rem 0.75rem; border-radius:50px;
                        background:rgba(99,102,241,0.1); color:#6366f1;
                        border:1px solid rgba(99,102,241,0.2);
                        display:flex; align-items:center; gap:0.35rem;
                    ">
                        <i class="fas fa-calendar" style="font-size:0.65rem;"></i>
                        <?= $p['year'] ?>
                    </span>
                    <span style="
                        font-size:0.72rem; font-weight:600;
                        padding:0.25rem 0.75rem; border-radius:50px;
                        background:rgba(34,197,94,0.1); color:#16a34a;
                        border:1px solid rgba(34,197,94,0.2);
                        display:flex; align-items:center; gap:0.35rem;
                    ">
                        <i class="fas fa-clock" style="font-size:0.65rem;"></i>
                        <?= $p['duration'] ?>
                    </span>
                    <span style="
                        font-size:0.72rem; font-weight:600;
                        padding:0.25rem 0.75rem; border-radius:50px;
                        background:rgba(245,158,11,0.1); color:#d97706;
                        border:1px solid rgba(245,158,11,0.2);
                        display:flex; align-items:center; gap:0.35rem;
                        flex-shrink:0;
                    ">
                        <i class="fas fa-user-cog" style="font-size:0.65rem;"></i>
                        <?= $p['role'] ?>
                    </span>
                </div>

                <!-- Title -->
                <div>
                    <div style="font-size:0.75rem; color:#94a3b8; font-weight:500; margin-bottom:0.3rem;">
                        <?= $p['subtitle'] ?>
                    </div>
                    <h2 style="font-size:clamp(1.4rem,3vw,2rem); font-weight:800; line-height:1.15; margin-bottom:0.75rem;">
                        <?= $p['emoji'] ?> <span class="gradient-text"><?= $p['title'] ?></span>
                    </h2>
                    <p style="font-size:0.88rem; line-height:1.8;" class="proj-desc">
                        <?= $p['description'] ?>
                    </p>
                </div>

                <!-- Features -->
                <div>
                    <p style="font-size:0.78rem; font-weight:700; text-transform:uppercase; letter-spacing:0.08em; color:#6366f1; margin-bottom:0.6rem;">
                        Key Features
                    </p>
                    <div class="feat-grid">
                        <?php foreach (array_slice($p['features'],0,6) as $feat): ?>
                            <div style="display:flex; align-items:flex-start; gap:0.45rem; font-size:0.82rem; font-weight:500;"
                                 class="feat-item">
                                <i class="fas fa-check-circle"
                                   style="color:#22c55e; margin-top:0.15rem; font-size:0.78rem; flex-shrink:0;"></i>
                                <?= $feat ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Tech stack -->
                <div>
                    <p style="font-size:0.78rem; font-weight:700; text-transform:uppercase; letter-spacing:0.08em; color:#6366f1; margin-bottom:0.6rem;">
                        Tech Stack
                    </p>
                    <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
                        <?php foreach ($p['tech'] as $t): ?>
                            <div class="tech-tag" data-tip="<?= $t['name'] ?>">
                                <i class="<?= $t['icon'] ?>" style="color:<?= $t['color'] ?>;"></i>
                                <?= $t['name'] ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="action-btns">
                    <?php if ($p['url'] !== '#'): ?>
                        <a href="<?= $p['url'] ?>"
                           target="_blank" rel="noopener noreferrer"
                           style="
                               display:inline-flex; align-items:center; gap:0.5rem;
                               padding:0.75rem 1.6rem;
                               background:linear-gradient(135deg,#6366f1,#8b5cf6);
                               color:white; border-radius:50px;
                               font-weight:600; font-size:0.88rem;
                               text-decoration:none; transition:all 0.3s ease;
                               font-family:'Poppins',sans-serif;
                           "
                           onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 10px 26px rgba(99,102,241,0.5)'"
                           onmouseout="this.style.transform=''; this.style.boxShadow=''">
                            <i class="fas fa-external-link-alt"></i>
                            <span>Live Demo</span>
                        </a>
                    <?php else: ?>
                        <span style="
                            display:inline-flex; align-items:center; gap:0.5rem;
                            padding:0.75rem 1.6rem;
                            background:linear-gradient(135deg,#6366f1,#8b5cf6);
                            color:white; border-radius:50px;
                            font-weight:600; font-size:0.88rem;
                            opacity:0.7; cursor:not-allowed;
                        ">
                            <i class="fas fa-lock"></i>
                            <span>Private Project</span>
                        </span>
                    <?php endif; ?>

                    <a href="<?= $p['github'] ?>"
                       target="_blank" rel="noopener noreferrer"
                       style="
                           display:inline-flex; align-items:center; gap:0.5rem;
                           padding:0.75rem 1.6rem; border-radius:50px;
                           font-weight:600; font-size:0.88rem;
                           text-decoration:none; transition:all 0.3s ease;
                           font-family:'Poppins',sans-serif; border:2px solid;
                       " class="github-btn"
                       onmouseover="this.style.transform='translateY(-3px)'; this.style.borderColor='#6366f1'; this.style.color='#6366f1'"
                       onmouseout="this.style.transform=''; this.style.borderColor=''; this.style.color=''">
                        <i class="fab fa-github"></i>
                        <span>GitHub</span>
                    </a>

                    <button onclick="openDetails('<?= $p['id'] ?>')"
                            style="
                                display:inline-flex; align-items:center; gap:0.5rem;
                                padding:0.75rem 1.6rem; border-radius:50px;
                                font-weight:600; font-size:0.88rem;
                                cursor:pointer; font-family:'Poppins',sans-serif;
                                border:2px solid rgba(99,102,241,0.3);
                                background:rgba(99,102,241,0.08); color:#6366f1;
                                transition:all 0.3s ease;
                            "
                            onmouseover="this.style.background='rgba(99,102,241,0.15)'; this.style.transform='translateY(-3px)'"
                            onmouseout="this.style.background='rgba(99,102,241,0.08)'; this.style.transform=''">
                        <i class="fas fa-info-circle"></i>
                        <span>Details</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <!-- ===== PROJECT DETAILS SECTION ===== -->
    <div class="details-grid">

        <!-- Ketabtoon Deep Dive -->
        <div class="glass-card reveal-left" id="details-ketabtoon">
            <div class="glass-card-top" style="background:linear-gradient(90deg,#667eea,#764ba2);"></div>

            <div style="display:flex; align-items:center; gap:0.75rem; margin-bottom:1.5rem; flex-wrap:wrap;">
                <div style="
                    width:50px; height:50px; border-radius:16px;
                    background:linear-gradient(135deg,#667eea,#764ba2);
                    display:flex; align-items:center; justify-content:center;
                    font-size:1.5rem; flex-shrink:0;
                ">📚</div>
                <div>
                    <h3 style="font-size:1.1rem; font-weight:700;">Ketabtoon</h3>
                    <p style="font-size:0.78rem; color:#6366f1; font-weight:500;">Development Journey</p>
                </div>
            </div>

            <p style="font-size:0.85rem; line-height:1.8; margin-bottom:1.25rem;" class="card-desc">
                Ketabtoon started as a personal challenge — to build a full book platform
                without any tutorials or templates. Every line of code was written by me,
                from the database schema to the reading interface.
            </p>

            <div style="margin-bottom:1.25rem;">
                <p style="font-size:0.78rem; font-weight:700; color:#6366f1; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:0.75rem;">
                    Challenges Solved
                </p>
                <?php
                $ketabtoonChallenges = [
                    ['c'=>'Smooth online reading experience','sol'=>'Custom JS page-flip with CSS transforms'],
                    ['c'=>'Efficient full-text search',      'sol'=>'MySQL FULLTEXT index with MATCH/AGAINST'],
                    ['c'=>'Scalable database structure',     'sol'=>'Normalized schema with 8 related tables'],
                    ['c'=>'Admin panel usability',           'sol'=>'Built custom CRUD with role-based access'],
                ];
                foreach ($ketabtoonChallenges as $i => $ch): ?>
                    <div class="step-item">
                        <div class="step-num"><?= $i+1 ?></div>
                        <div>
                            <p style="font-size:0.83rem; font-weight:600; margin-bottom:0.2rem;">
                                <?= $ch['c'] ?>
                            </p>
                            <p style="font-size:0.78rem;" class="step-sol">
                                ✅ <?= $ch['sol'] ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div>
                <p style="font-size:0.78rem; font-weight:700; color:#6366f1; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:0.75rem;">
                    Project Completion
                </p>
                <?php
                $ketabtoonProgress = [
                    ['label'=>'Frontend UI', 'pct'=>95],
                    ['label'=>'Backend/PHP', 'pct'=>90],
                    ['label'=>'Admin Panel', 'pct'=>88],
                    ['label'=>'Performance', 'pct'=>80],
                ];
                foreach ($ketabtoonProgress as $pr): ?>
                    <div style="margin-bottom:0.75rem;">
                        <div style="display:flex; justify-content:space-between; margin-bottom:0.3rem;">
                            <span style="font-size:0.8rem; font-weight:600;"><?= $pr['label'] ?></span>
                            <span style="font-size:0.78rem; color:#6366f1; font-weight:700;"><?= $pr['pct'] ?>%</span>
                        </div>
                        <div style="height:7px; border-radius:50px; overflow:hidden;" class="bar-track">
                            <div style="
                                height:100%; width:0%;
                                background:linear-gradient(90deg,#667eea,#764ba2);
                                border-radius:50px;
                                transition:width 1.5s cubic-bezier(0.4,0,0.2,1);
                                position:relative; overflow:hidden;
                            " class="skill-bar-fill" data-width="<?= $pr['pct'] ?>">
                                <div style="
                                    position:absolute; inset:0;
                                    background:linear-gradient(90deg,transparent,rgba(255,255,255,0.3),transparent);
                                    animation:shimmer 2s ease infinite;
                                "></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Arazkhat Deep Dive -->
        <div class="glass-card reveal-right" id="details-arazkhat">
            <div class="glass-card-top" style="background:linear-gradient(90deg,#f093fb,#f5576c);"></div>

            <div style="display:flex; align-items:center; gap:0.75rem; margin-bottom:1.5rem; flex-wrap:wrap;">
                <div style="
                    width:50px; height:50px; border-radius:16px;
                    background:linear-gradient(135deg,#f093fb,#f5576c);
                    display:flex; align-items:center; justify-content:center;
                    font-size:1.5rem; flex-shrink:0;
                ">📻</div>
                <div>
                    <h3 style="font-size:1.1rem; font-weight:700;">Arazkhat Radio</h3>
                    <p style="font-size:0.78rem; color:#f43f5e; font-weight:500;">Development Journey</p>
                </div>
            </div>

            <p style="font-size:0.85rem; line-height:1.8; margin-bottom:1.25rem;" class="card-desc">
                Arazkhat Radio was a complex project combining a news platform with a
                live radio streaming website. The biggest challenge was integrating audio
                streaming with a content-heavy news portal while keeping performance high.
            </p>

            <div style="margin-bottom:1.25rem;">
                <p style="font-size:0.78rem; font-weight:700; color:#f43f5e; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:0.75rem;">
                    Challenges Solved
                </p>
                <?php
                $arazkhatChallenges = [
                    ['c'=>'Live audio streaming',      'sol'=>'HTML5 audio API with custom controls'],
                    ['c'=>'Real-time news ticker',     'sol'=>'CSS animations + PHP data injection'],
                    ['c'=>'Editor-friendly CMS',       'sol'=>'WYSIWYG editor with media uploader'],
                    ['c'=>'Low-bandwidth performance', 'sol'=>'Image lazy loading + minified assets'],
                ];
                foreach ($arazkhatChallenges as $i => $ch): ?>
                    <div class="step-item">
                        <div class="step-num"
                             style="background:linear-gradient(135deg,#f093fb,#f5576c);">
                            <?= $i+1 ?>
                        </div>
                        <div>
                            <p style="font-size:0.83rem; font-weight:600; margin-bottom:0.2rem;">
                                <?= $ch['c'] ?>
                            </p>
                            <p style="font-size:0.78rem;" class="step-sol">
                                ✅ <?= $ch['sol'] ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div>
                <p style="font-size:0.78rem; font-weight:700; color:#f43f5e; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:0.75rem;">
                    Project Completion
                </p>
                <?php
                $arazkhatProgress = [
                    ['label'=>'News Portal',    'pct'=>95],
                    ['label'=>'Radio Player',   'pct'=>85],
                    ['label'=>'CMS Panel',      'pct'=>90],
                    ['label'=>'Mobile Friendly','pct'=>88],
                ];
                foreach ($arazkhatProgress as $pr): ?>
                    <div style="margin-bottom:0.75rem;">
                        <div style="display:flex; justify-content:space-between; margin-bottom:0.3rem;">
                            <span style="font-size:0.8rem; font-weight:600;"><?= $pr['label'] ?></span>
                            <span style="font-size:0.78rem; color:#f43f5e; font-weight:700;"><?= $pr['pct'] ?>%</span>
                        </div>
                        <div style="height:7px; border-radius:50px; overflow:hidden;" class="bar-track">
                            <div style="
                                height:100%; width:0%;
                                background:linear-gradient(90deg,#f093fb,#f5576c);
                                border-radius:50px;
                                transition:width 1.5s cubic-bezier(0.4,0,0.2,1);
                                position:relative; overflow:hidden;
                            " class="skill-bar-fill" data-width="<?= $pr['pct'] ?>">
                                <div style="
                                    position:absolute; inset:0;
                                    background:linear-gradient(90deg,transparent,rgba(255,255,255,0.3),transparent);
                                    animation:shimmer 2s ease infinite;
                                "></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- ===== TECH USED ACROSS ALL PROJECTS ===== -->
    <div class="glass-card reveal" style="margin-bottom:2rem; padding:2.5rem;">
        <div class="glass-card-top"></div>

        <div style="text-align:center; margin-bottom:2rem;">
            <div class="section-label" style="justify-content:center;">Technologies</div>
            <h3 style="font-size:1.4rem; font-weight:800;">
                Tools & Tech Used in My Projects
            </h3>
        </div>

        <div class="tech-all-grid">
            <?php
            $allTech = [
                ['name'=>'PHP',       'icon'=>'fab fa-php',       'color'=>'#8892be','level'=>88],
                ['name'=>'MySQL',     'icon'=>'fas fa-database',  'color'=>'#f59e0b','level'=>82],
                ['name'=>'HTML5',     'icon'=>'fab fa-html5',     'color'=>'#e34f26','level'=>95],
                ['name'=>'CSS3',      'icon'=>'fab fa-css3-alt',  'color'=>'#264de4','level'=>90],
                ['name'=>'JavaScript','icon'=>'fab fa-js-square', 'color'=>'#eab308','level'=>85],
                ['name'=>'Bootstrap', 'icon'=>'fab fa-bootstrap', 'color'=>'#7952b3','level'=>80],
                ['name'=>'jQuery',    'icon'=>'fas fa-code',      'color'=>'#0769ad','level'=>78],
                ['name'=>'Git',       'icon'=>'fab fa-git-alt',   'color'=>'#f97316','level'=>75],
                ['name'=>'GitHub',    'icon'=>'fab fa-github',    'color'=>'#6366f1','level'=>80],
                ['name'=>'VS Code',   'icon'=>'fas fa-terminal',  'color'=>'#06b6d4','level'=>92],
                ['name'=>'Figma',     'icon'=>'fab fa-figma',     'color'=>'#a855f7','level'=>70],
                ['name'=>'React',     'icon'=>'fab fa-react',     'color'=>'#61dafb','level'=>75],
            ];
            foreach ($allTech as $t): ?>
                <div style="
                    text-align:center; padding:1.25rem 0.5rem;
                    border-radius:16px; cursor:default;
                    transition:all 0.3s ease;
                    border:1px solid transparent;
                " class="tech-item" data-tip="<?= $t['name'] ?>: <?= $t['level'] ?>%">
                    <i class="<?= $t['icon'] ?>"
                       style="font-size:2rem; color:<?= $t['color'] ?>; margin-bottom:0.5rem; display:block; transition:transform 0.3s ease;"></i>
                    <span style="font-size:0.72rem; font-weight:600; display:block; color:#94a3b8;">
                        <?= $t['name'] ?>
                    </span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- ===== CTA BANNER ===== -->
    <div class="cta-section reveal">
        <div style="position:absolute;top:-60px;right:-60px;width:200px;height:200px;border-radius:50%;background:rgba(255,255,255,0.07);"></div>
        <div style="position:absolute;bottom:-40px;left:-40px;width:150px;height:150px;border-radius:50%;background:rgba(255,255,255,0.05);"></div>

        <div style="position:relative; z-index:1;">
            <p style="font-size:0.8rem; font-weight:600; letter-spacing:0.15em; text-transform:uppercase; color:rgba(255,255,255,0.7); margin-bottom:0.75rem;">
                Like What You See?
            </p>
            <h3 style="font-size:clamp(1.2rem,4vw,2rem); font-weight:800; color:white; margin-bottom:1rem; line-height:1.2;">
                Want Me to Build Your Project? 🚀
            </h3>
            <p style="font-size:clamp(0.82rem,2vw,0.92rem); color:rgba(255,255,255,0.8); max-width:460px; margin:0 auto 2rem; line-height:1.7;">
                I'm currently available for freelance projects.
                Let's discuss your idea and bring it to life!
            </p>
            <div class="cta-btns">
                <a href="contact.php" style="
                    display:inline-flex; align-items:center; gap:0.6rem;
                    padding:0.85rem 2rem;
                    background:white; color:#6366f1;
                    border-radius:50px; font-weight:700;
                    font-size:0.9rem; text-decoration:none;
                    transition:all 0.3s ease; font-family:'Poppins',sans-serif;
                "
                onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 12px 30px rgba(0,0,0,0.2)'"
                onmouseout="this.style.transform=''; this.style.boxShadow=''">
                    <i class="fas fa-paper-plane"></i>
                    <span>Start a Project</span>
                </a>
                <a href="about.php" style="
                    display:inline-flex; align-items:center; gap:0.6rem;
                    padding:0.85rem 2rem;
                    background:rgba(255,255,255,0.15); color:white;
                    border-radius:50px; font-weight:600;
                    font-size:0.9rem; text-decoration:none;
                    border:2px solid rgba(255,255,255,0.3);
                    transition:all 0.3s ease; font-family:'Poppins',sans-serif;
                "
                onmouseover="this.style.background='rgba(255,255,255,0.25)'; this.style.transform='translateY(-3px)'"
                onmouseout="this.style.background='rgba(255,255,255,0.15)'; this.style.transform=''">
                    <i class="fas fa-user"></i>
                    <span>About Me</span>
                </a>
            </div>
        </div>
    </div>

</main>
    <!-- ===== PROJECT DETAILS LIGHTBOX ===== -->
    <div class="lightbox" id="lightbox">
        <div class="lightbox-backdrop" onclick="closeLightbox()"></div>
        <div class="lightbox-content" id="lightboxContent">
            <button class="lightbox-close" onclick="closeLightbox()">
                <i class="fas fa-times"></i>
            </button>
            <div id="lightboxBody"></div>
        </div>
    </div>

    <script src="assets/js/app.js"></script>
    <script>
        /* ===== THEME SYNC ===== */
        const saved = localStorage.getItem('theme') || 'light';
        document.body.className = saved + '-mode';
        applyTheme();

        function applyTheme() {
            const dark = document.body.classList.contains('dark-mode');
            const sub  = document.getElementById('heroSub');
            if (sub) sub.style.color = dark ? '#94a3b8' : '#64748b';

            const hs = document.getElementById('heroStats');
            if (hs) {
                hs.style.background = dark
                    ? 'rgba(30,41,59,0.6)'
                    : 'rgba(255,255,255,0.7)';
                hs.style.border = dark
                    ? '1px solid #334155'
                    : '1px solid rgba(99,102,241,0.1)';
            }

            document.querySelectorAll('.proj-desc, .card-desc').forEach(el => {
                el.style.color = dark ? '#94a3b8' : '#64748b';
            });

            document.querySelectorAll('.step-sol').forEach(el => {
                el.style.color = dark ? '#94a3b8' : '#64748b';
            });

            document.querySelectorAll('.feat-item').forEach(el => {
                el.style.color = dark ? '#cbd5e1' : '#475569';
            });

            document.querySelectorAll('.github-btn').forEach(btn => {
                btn.style.borderColor = dark ? '#334155' : '#e2e8f0';
                btn.style.color       = dark ? '#94a3b8' : '#475569';
            });

            document.querySelectorAll('.bar-track').forEach(tr => {
                tr.style.background = dark ? '#334155' : '#f1f5f9';
            });

            document.querySelectorAll('.tech-item').forEach(t => {
                t.style.background = dark ? '#0f172a' : '#f8fafc';
            });
        }

        const themeObs = new MutationObserver(applyTheme);
        themeObs.observe(document.body, { attributes:true, attributeFilter:['class'] });

        /* ===== PAGE PROGRESS ===== */
        window.addEventListener('scroll', () => {
            const s = window.scrollY;
            const h = document.documentElement.scrollHeight - window.innerHeight;
            document.getElementById('pageProgress').style.width = (s/h*100) + '%';
        });

        /* ===== SCROLL REVEAL ===== */
        const allReveal = document.querySelectorAll('.reveal,.reveal-left,.reveal-right');
        const ro = new IntersectionObserver(entries => {
            entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
        }, { threshold: 0.1 });
        allReveal.forEach(el => ro.observe(el));

        /* ===== SKILL BAR ANIMATION ===== */
        const bars = document.querySelectorAll('.skill-bar-fill');
        const barObs = new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.style.width = e.target.dataset.width + '%';
                    barObs.unobserve(e.target);
                }
            });
        }, { threshold: 0.4 });
        bars.forEach(b => barObs.observe(b));

        /* ===== FILTER ===== */
        function filterProjects(btn, filter) {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            document.querySelectorAll('.project-item').forEach(item => {
                const cats = JSON.parse(item.dataset.categories || '[]');
                if (filter === 'all' || cats.includes(filter)) {
                    item.style.display = '';
                    setTimeout(() => { item.style.opacity = '1'; item.style.transform = ''; }, 10);
                } else {
                    item.style.opacity = '0';
                    item.style.transform = 'scale(0.95)';
                    setTimeout(() => { item.style.display = 'none'; }, 350);
                }
            });
        }

        /* ===== TECH ITEM HOVER ===== */
        document.querySelectorAll('.tech-item').forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.borderColor = '#6366f1';
                this.style.transform   = 'translateY(-5px)';
                this.style.boxShadow   = '0 8px 20px rgba(99,102,241,0.15)';
                const icon = this.querySelector('i');
                if (icon) icon.style.transform = 'scale(1.25) rotate(-5deg)';
            });
            item.addEventListener('mouseleave', function() {
                this.style.borderColor = 'transparent';
                this.style.transform   = '';
                this.style.boxShadow   = '';
                const icon = this.querySelector('i');
                if (icon) icon.style.transform = '';
            });
        });

        /* ===== LIGHTBOX ===== */
        const projectDetails = <?php
            $detailMap = [];
            foreach ($projects as $p) {
                $detailMap[$p['id']] = [
                    'title'     => $p['title'],
                    'subtitle'  => $p['subtitle'],
                    'emoji'     => $p['emoji'],
                    'desc'      => $p['long_desc'],
                    'features'  => $p['features'],
                    'challenges'=> $p['challenges'],
                    'tech'      => array_map(fn($t) => $t['name'], $p['tech']),
                    'year'      => $p['year'],
                    'duration'  => $p['duration'],
                    'role'      => $p['role'],
                    'gradient'  => $p['thumb_gradient'],
                ];
            }
            echo json_encode($detailMap);
        ?>;

        function openDetails(id) {
            const p    = projectDetails[id];
            const dark = document.body.classList.contains('dark-mode');
            const bg   = dark ? '#1e293b' : 'white';
            const txt  = dark ? '#e2e8f0' : '#1e293b';
            const sub  = dark ? '#94a3b8' : '#64748b';

            document.getElementById('lightboxBody').innerHTML = `
                <div style="background:${bg}; color:${txt}; border-radius:24px; overflow:hidden;">
                    <!-- Header -->
                    <div style="
                        padding:2rem;
                        background:${p.gradient};
                        display:flex; align-items:center; gap:1rem;
                    ">
                        <div style="font-size:3rem;">${p.emoji}</div>
                        <div style="color:white;">
                            <p style="font-size:0.75rem; opacity:0.8; margin-bottom:0.2rem;">${p.subtitle}</p>
                            <h2 style="font-size:1.5rem; font-weight:800;">${p.title}</h2>
                            <div style="display:flex; gap:0.6rem; margin-top:0.5rem; flex-wrap:wrap;">
                                <span style="font-size:0.7rem; background:rgba(255,255,255,0.2); padding:0.2rem 0.65rem; border-radius:50px;">${p.year}</span>
                                <span style="font-size:0.7rem; background:rgba(255,255,255,0.2); padding:0.2rem 0.65rem; border-radius:50px;">${p.duration}</span>
                                <span style="font-size:0.7rem; background:rgba(255,255,255,0.2); padding:0.2rem 0.65rem; border-radius:50px;">${p.role}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Body -->
                    <div style="padding:2rem;">
                        <p style="font-size:0.88rem; line-height:1.8; color:${sub}; margin-bottom:1.5rem;">${p.desc}</p>

                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">
                            <div>
                                <p style="font-size:0.75rem; font-weight:700; color:#6366f1; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:0.75rem;">All Features</p>
                                ${p.features.map(f => `
                                    <div style="display:flex; align-items:flex-start; gap:0.5rem; margin-bottom:0.5rem; font-size:0.83rem;">
                                        <i class="fas fa-check-circle" style="color:#22c55e; margin-top:0.1rem; flex-shrink:0;"></i>
                                        <span>${f}</span>
                                    </div>
                                `).join('')}
                            </div>
                            <div>
                                <p style="font-size:0.75rem; font-weight:700; color:#6366f1; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:0.75rem;">Tech Stack</p>
                                <div style="display:flex; flex-wrap:wrap; gap:0.5rem; margin-bottom:1.5rem;">
                                    ${p.tech.map(t => `
                                        <span style="
                                            font-size:0.72rem; font-weight:600;
                                            padding:0.25rem 0.65rem; border-radius:50px;
                                            background:rgba(99,102,241,0.1); color:#6366f1;
                                            border:1px solid rgba(99,102,241,0.2);
                                        ">${t}</span>
                                    `).join('')}
                                </div>
                                <p style="font-size:0.75rem; font-weight:700; color:#6366f1; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:0.75rem;">Key Challenges</p>
                                ${p.challenges.map((c,i) => `
                                    <div style="display:flex; align-items:flex-start; gap:0.5rem; margin-bottom:0.5rem; font-size:0.83rem;">
                                        <span style="
                                            width:20px; height:20px; border-radius:50%;
                                            background:linear-gradient(135deg,#6366f1,#8b5cf6);
                                            color:white; font-size:0.65rem; font-weight:700;
                                            display:flex; align-items:center; justify-content:center;
                                            flex-shrink:0;
                                        ">${i+1}</span>
                                        <span style="color:${sub};">${c}</span>
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                    </div>
                </div>
            `;

            document.getElementById('lightbox').classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            document.getElementById('lightbox').classList.remove('open');
            document.body.style.overflow = '';
        }

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') closeLightbox();
        });

        /* ===== SMOOTH SCROLL ===== */
        document.querySelectorAll('a[href^="#"]').forEach(a => {
            a.addEventListener('click', e => {
                e.preventDefault();
                const t = document.querySelector(a.getAttribute('href'));
                if (t) t.scrollIntoView({ behavior:'smooth' });
            });
        });

        /* ===== CSS ANIMATIONS ===== */
        const style = document.createElement('style');
        style.textContent = `
            @keyframes floatIcon {
                0%,100% { transform: translateY(0) rotate(-3deg); }
                50%      { transform: translateY(-14px) rotate(3deg); }
            }
            @keyframes shimmer {
                0%   { transform: translateX(-100%); }
                100% { transform: translateX(100%); }
            }
        `;
        document.head.appendChild(style);

        function openDetails(id) {
            const p    = projectDetails[id];
            const dark = document.body.classList.contains('dark-mode');
            const bg   = dark ? '#1e293b' : 'white';
            const txt  = dark ? '#e2e8f0' : '#1e293b';
            const sub  = dark ? '#94a3b8' : '#64748b';

            document.getElementById('lightboxBody').innerHTML = `
                <div style="background:${bg}; color:${txt}; border-radius:24px; overflow:hidden;">
                    <div style="padding:2rem; background:${p.gradient}; display:flex; align-items:center; gap:1rem;">
                        <div style="font-size:3rem;">${p.emoji}</div>
                        <div style="color:white;">
                            <p style="font-size:0.75rem; opacity:0.8; margin-bottom:0.2rem;">${p.subtitle}</p>
                            <h2 style="font-size:1.5rem; font-weight:800;">${p.title}</h2>
                            <div style="display:flex; gap:0.6rem; margin-top:0.5rem; flex-wrap:wrap;">
                                <span style="font-size:0.7rem; background:rgba(255,255,255,0.2); padding:0.2rem 0.65rem; border-radius:50px;">${p.year}</span>
                                <span style="font-size:0.7rem; background:rgba(255,255,255,0.2); padding:0.2rem 0.65rem; border-radius:50px;">${p.duration}</span>
                                <span style="font-size:0.7rem; background:rgba(255,255,255,0.2); padding:0.2rem 0.65rem; border-radius:50px;">${p.role}</span>
                            </div>
                        </div>
                    </div>
                    <div style="padding:2rem;">
                        <p style="font-size:0.88rem; line-height:1.8; color:${sub}; margin-bottom:1.5rem;">${p.desc}</p>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">
                            <div>
                                <p style="font-size:0.75rem; font-weight:700; color:#6366f1; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:0.75rem;">All Features</p>
                                ${p.features.map(f => `<div style="display:flex;align-items:flex-start;gap:0.5rem;margin-bottom:0.5rem;font-size:0.83rem;"><i class="fas fa-check-circle" style="color:#22c55e;margin-top:0.1rem;flex-shrink:0;"></i><span>${f}</span></div>`).join('')}
                            </div>
                            <div>
                                <p style="font-size:0.75rem; font-weight:700; color:#6366f1; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:0.75rem;">Tech Stack</p>
                                <div style="display:flex;flex-wrap:wrap;gap:0.5rem;margin-bottom:1.5rem;">${p.tech.map(t => `<span style="font-size:0.72rem;font-weight:600;padding:0.25rem 0.65rem;border-radius:50px;background:rgba(99,102,241,0.1);color:#6366f1;border:1px solid rgba(99,102,241,0.2);">${t}</span>`).join('')}</div>
                                <p style="font-size:0.75rem; font-weight:700; color:#6366f1; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:0.75rem;">Key Challenges</p>
                                ${p.challenges.map((c,i) => `<div style="display:flex;align-items:flex-start;gap:0.5rem;margin-bottom:0.5rem;font-size:0.83rem;"><span style="width:20px;height:20px;border-radius:50%;background:linear-gradient(135deg,#6366f1,#8b5cf6);color:white;font-size:0.65rem;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;">${i+1}</span><span style="color:${sub};">${c}</span></div>`).join('')}
                            </div>
                        </div>
                    </div>
                </div>
            `;
            document.getElementById('lightbox').classList.add('open');
            document.body.style.overflow = 'hidden';
        }
    </script>
</body>
</html>