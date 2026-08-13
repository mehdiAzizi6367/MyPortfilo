<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About | Sami ullh Azizi - Web Developer</title>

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

        /* ===== GRADIENT TEXT ===== */
        .gradient-text {
            background: linear-gradient(135deg, #6366f1, #8b5cf6, #a855f7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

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
      
        /* ===== HERO BANNER ===== */
        .about-hero {
            min-height: 45vh;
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
            filter: blur(100px);
            animation: blobFloat 8s ease-in-out infinite;
            pointer-events: none;
        }

        .bg-blob-1 {
            width: 500px; height: 500px;
            background: rgba(99, 102, 241, 0.2);
            top: -150px; right: -80px;
        }

        .bg-blob-2 {
            width: 350px; height: 350px;
            background: rgba(139, 92, 246, 0.15);
            bottom: -80px; left: -60px;
            animation-delay: 3s;
        }

        @keyframes blobFloat {
            0%,100% { transform: translate(0,0) scale(1); }
            33%  { transform: translate(30px,-20px) scale(1.05); }
            66%  { transform: translate(-20px,15px) scale(0.95); }
        }

        body.light-mode .about-hero::before {
            content: '';
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(99,102,241,0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(99,102,241,0.05) 1px, transparent 1px);
            background-size: 60px 60px;
        }

        body.dark-mode .about-hero::before {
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
            margin-bottom: 1rem;
            justify-content: center;
        }

        body.light-mode .breadcrumb a { color: #94a3b8; }
        body.dark-mode  .breadcrumb a { color: #64748b; }

        .breadcrumb a { text-decoration: none; transition: color 0.2s; }
        .breadcrumb a:hover { color: #6366f1; }
        body.light-mode .breadcrumb span { color: #cbd5e1; }
        body.dark-mode  .breadcrumb span { color: #475569; }
        .breadcrumb .current { color: #6366f1; font-weight: 500; }

        /* ===== PROFILE CARD ===== */
        .profile-card {
            border-radius: 28px;
            overflow: hidden;
            position: relative;
            transition: all 0.4s cubic-bezier(0.4,0,0.2,1);
        }

        body.light-mode .profile-card {
            background: white;
            border: 1px solid #f1f5f9;
            box-shadow: 0 8px 40px rgba(0,0,0,0.08);
        }

        body.dark-mode .profile-card {
            background: #1e293b;
            border: 1px solid #334155;
            box-shadow: 0 8px 40px rgba(0,0,0,0.3);
        }

        .profile-card-banner {
            height: 130px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6, #a855f7);
            position: relative;
            overflow: hidden;
        }

        .profile-card-banner::before {
            content: '';
            position: absolute; inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.1'%3E%3Ccircle cx='30' cy='30' r='4'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .profile-avatar-wrap {
            position: absolute;
            bottom: -50px;
            left: 50%;
            transform: translateX(-50%);
        }

        .profile-avatar {
            width: 100px; height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            transition: transform 0.4s ease;
        }

        body.dark-mode .profile-avatar { border-color: #1e293b; }

        .profile-avatar:hover { transform: scale(1.08); }

        .online-badge {
            position: absolute;
            bottom: 4px; right: 4px;
            width: 18px; height: 18px;
            background: #22c55e;
            border-radius: 50%;
            border: 3px solid white;
            animation: pulse 2s ease infinite;
        }

        body.dark-mode .online-badge { border-color: #1e293b; }

        @keyframes pulse {
            0%,100% { box-shadow: 0 0 0 0 rgba(34,197,94,0.5); }
            50%      { box-shadow: 0 0 0 6px rgba(34,197,94,0); }
        }

        /* ===== GLASS CARDS ===== */
        .glass-card {
            border-radius: 20px;
            padding: 1.75rem;
            transition: all 0.4s cubic-bezier(0.4,0,0.2,1);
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

        .glass-card::before {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(135deg,
                rgba(99,102,241,0.04),
                rgba(139,92,246,0.04));
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .glass-card:hover::before { opacity: 1; }

        .glass-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 50px rgba(99,102,241,0.15);
        }

        .glass-card-top {
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, #6366f1, #8b5cf6);
            border-radius: 20px 20px 0 0;
        }

        /* ===== TIMELINE ===== */
        .timeline {
            position: relative;
            padding-left: 2rem;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 10px; top: 0; bottom: 0;
            width: 2px;
            background: linear-gradient(180deg,
                #6366f1, #8b5cf6, rgba(139,92,246,0.1));
            border-radius: 2px;
        }

        .timeline-item {
            position: relative;
            padding: 0 0 2rem 1.5rem;
            opacity: 0;
            transform: translateX(-20px);
            transition: all 0.6s cubic-bezier(0.4,0,0.2,1);
        }

        .timeline-item.visible {
            opacity: 1;
            transform: translateX(0);
        }

        .timeline-dot {
            position: absolute;
            left: -2rem;
            top: 4px;
            width: 20px; height: 20px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border: 3px solid white;
            box-shadow: 0 0 0 3px rgba(99,102,241,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.5rem;
            color: white;
            transition: all 0.3s ease;
        }

        body.dark-mode .timeline-dot { border-color: #0f172a; }
        .timeline-item:hover .timeline-dot { transform: scale(1.3); }

        .timeline-date {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            background: linear-gradient(135deg,
                rgba(99,102,241,0.1),
                rgba(139,92,246,0.1));
            color: #6366f1;
            border: 1px solid rgba(99,102,241,0.2);
            margin-bottom: 0.6rem;
        }

        .timeline-title {
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 0.25rem;
        }

        .timeline-company {
            font-size: 0.85rem;
            color: #6366f1;
            font-weight: 500;
            margin-bottom: 0.6rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .timeline-desc {
            font-size: 0.85rem;
            line-height: 1.7;
        }

        body.light-mode .timeline-desc { color: #64748b; }
        body.dark-mode  .timeline-desc { color: #94a3b8; }

        .timeline-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
            margin-top: 0.75rem;
        }

        .timeline-tag {
            font-size: 0.7rem;
            font-weight: 500;
            padding: 0.2rem 0.6rem;
            border-radius: 50px;
            background: rgba(99,102,241,0.1);
            color: #6366f1;
            border: 1px solid rgba(99,102,241,0.15);
        }

    /* ================================================
       BASE / RESET
    ================================================ */

    main {
        max-width: 1200px;
        margin: 0 auto;
        padding: 4rem 1.5rem;
    }

    /* ================================================
       ROW 1: PROFILE + BIO GRID
    ================================================ */
    .row-1 {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 2rem;
        margin-bottom: 2rem;
        align-items: start;
    }

    .left-col {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .right-col {
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }

    /* ================================================
       ROW 2: EDUCATION + SKILLS
    ================================================ */
    .row-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        margin-bottom: 2rem;
    }

    /* ================================================
       ROW 3: CERTIFICATIONS + INTERESTS
    ================================================ */
    .row-3 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .interests-col {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    /* ================================================
       TOOLS GRID
    ================================================ */
    .tools-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 0.75rem;
    }

    /* ================================================
       BIO HIGHLIGHTS GRID
    ================================================ */
    .highlights-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.75rem;
        margin-top: 1.5rem;
    }

    /* ================================================
       MINI STATS
    ================================================ */
    .mini-stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.5rem;
        padding: 1rem 0;
        border-top: 1px solid;
        border-bottom: 1px solid;
        margin-bottom: 1.25rem;
    }

    /* ================================================
       CTA BANNER
    ================================================ */
    .cta-banner {
        border-radius: 28px;
        padding: 3rem 2.5rem;
        background: linear-gradient(135deg, #6366f1, #8b5cf6, #a855f7);
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .cta-buttons {
        display: flex;
        justify-content: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .cta-btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.85rem 2rem;
        background: white;
        color: #6366f1;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.9rem;
        text-decoration: none;
        transition: all 0.3s ease;
        font-family: 'Poppins', sans-serif;
    }

    .cta-btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.2);
    }

    .cta-btn-secondary {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.85rem 2rem;
        background: rgba(255,255,255,0.15);
        color: white;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        border: 2px solid rgba(255,255,255,0.3);
        transition: all 0.3s ease;
        font-family: 'Poppins', sans-serif;
    }

    .cta-btn-secondary:hover {
        background: rgba(255,255,255,0.25);
        transform: translateY(-3px);
    }

    /* ================================================
       PROFILE CARD - Download btn full width
    ================================================ */
    .cv-btn {
        width: 100%;
        justify-content: center;
    }

    /* ================================================
       TIMELINE TAGS WRAP
    ================================================ */
    .timeline-tags {
        flex-wrap: wrap;
    }

    /* ================================================
       💻 LARGE TABLET (max 1024px)
    ================================================ */
    @media (max-width: 1024px) {

        .row-1 {
            grid-template-columns: 260px 1fr;
            gap: 1.5rem;
        }

        .tools-grid {
            grid-template-columns: repeat(4, 1fr);
        }

        .row-2,
        .row-3 {
            gap: 1.5rem;
        }
    }

    /* ================================================
       📱 TABLET (max 900px)
    ================================================ */
    @media (max-width: 900px) {

        /* Row 1: stack left col on top */
        .row-1 {
            grid-template-columns: 1fr;
        }

        /* Make left col horizontal on tablet */
        .left-col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            align-items: start;
        }

        .right-col {
            gap: 1.5rem;
        }

        /* Row 2 & 3: stay 2 col but smaller gap */
        .row-2,
        .row-3 {
            grid-template-columns: 1fr 1fr;
            gap: 1.25rem;
        }

        .tools-grid {
            grid-template-columns: repeat(4, 1fr);
        }

        /* CTA Banner */
        .cta-banner {
            padding: 2.5rem 1.5rem;
        }

        .cta-banner h3 {
            font-size: 1.6rem !important;
        }
    }

    /* ================================================
       📱 MOBILE (max 768px)
    ================================================ */
    @media (max-width: 768px) {

        main {
            padding: 2.5rem 1rem;
        }

        /* Row 1 */
        .row-1 {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        /* Left col: single column again on mobile */
        .left-col {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        /* Row 2: stack */
        .row-2 {
            grid-template-columns: 1fr;
            gap: 1.25rem;
        }

        /* Row 3: stack */
        .row-3 {
            grid-template-columns: 1fr;
            gap: 1.25rem;
        }

        .interests-col {
            gap: 1.25rem;
        }

        /* Tools: 4 col still fine on mobile */
        .tools-grid {
            grid-template-columns: repeat(4, 1fr);
            gap: 0.5rem;
        }

        /* Highlights: 1 col */
        .highlights-grid {
            grid-template-columns: 1fr;
        }

        /* Mini stats stay 3 col */
        .mini-stats-grid {
            grid-template-columns: repeat(3, 1fr);
        }

        /* CTA Banner */
        .cta-banner {
            padding: 2rem 1.25rem;
            border-radius: 20px;
        }

        .cta-banner h3 {
            font-size: 1.4rem !important;
        }

        .cta-banner p:last-of-type {
            font-size: 0.85rem !important;
        }

        .cta-buttons {
            flex-direction: column;
            align-items: center;
        }

        .cta-btn-primary,
        .cta-btn-secondary {
            width: 100%;
            max-width: 280px;
            justify-content: center;
        }

        /* Bio heading */
        .bio-heading {
            font-size: 1.4rem !important;
        }

        /* Timeline */
        .timeline-item {
            padding-left: 1.5rem !important;
        }
    }

    /* ================================================
       📱 SMALL MOBILE (max 480px)
    ================================================ */
    @media (max-width: 480px) {

        main {
            padding: 2rem 0.75rem;
        }

        /* Tools: 4 col shrink */
        .tools-grid {
            grid-template-columns: repeat(4, 1fr);
            gap: 0.4rem;
        }

        .tool-item {
            padding: 0.6rem 0.25rem !important;
        }

        .tool-item i {
            font-size: 1.2rem !important;
        }

        .tool-item span {
            font-size: 0.62rem !important;
        }

        /* Profile card */
        .profile-card .profile-avatar {
            width: 80px !important;
            height: 80px !important;
        }

        /* Mini stats */
        .mini-stat-num {
            font-size: 1.1rem !important;
        }

        /* Bio heading */
        .bio-heading {
            font-size: 1.2rem !important;
        }

        /* CTA Banner */
        .cta-banner {
            padding: 1.75rem 1rem;
            border-radius: 16px;
        }

        .cta-banner h3 {
            font-size: 1.2rem !important;
        }

        /* Timeline tags */
        .timeline-tag {
            font-size: 0.62rem !important;
            padding: 0.15rem 0.45rem !important;
        }

        /* Cert card */
        .cert-card {
            gap: 0.6rem !important;
            padding: 0.75rem !important;
        }

        /* Interest chips */
        .interest-chip {
            font-size: 0.75rem !important;
            padding: 0.3rem 0.65rem !important;
        }
    }

    /* ================================================
       📱 EXTRA SMALL (max 360px)
    ================================================ */
    @media (max-width: 360px) {
        .tools-grid {
            grid-template-columns: repeat(4, 1fr);
        }

        .mini-stats-grid {
            gap: 0.25rem;
        }

        .cta-btn-primary,
        .cta-btn-secondary {
            font-size: 0.8rem !important;
            padding: 0.75rem 1.25rem !important;
        }
    }

        /* ===== SKILL BARS ===== */
        .skill-bar-track {
            height: 8px;
            border-radius: 50px;
            overflow: hidden;
            margin-top: 0.4rem;
        }

        body.light-mode .skill-bar-track { background: #f1f5f9; }
        body.dark-mode  .skill-bar-track { background: #334155; }

        .skill-bar-fill {
            height: 100%;
            border-radius: 50px;
            width: 0%;
            transition: width 1.5s cubic-bezier(0.4,0,0.2,1);
            position: relative;
            overflow: hidden;
        }

        .skill-bar-fill::after {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(90deg,
                transparent, rgba(255,255,255,0.35), transparent);
            animation: shimmer 2s ease infinite;
        }

        @keyframes shimmer {
            0%   { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        /* ===== INFO ITEM ===== */
        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 0.85rem;
            padding: 0.85rem 0;
            border-bottom: 1px solid;
            transition: all 0.2s ease;
        }

        body.light-mode .info-item { border-color: #f1f5f9; }
        body.dark-mode  .info-item { border-color: #334155; }

        .info-item:last-child { border-bottom: none; }

        .info-item:hover { padding-left: 0.5rem; }

        .info-icon {
            width: 36px; height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg,
                rgba(99,102,241,0.1), rgba(139,92,246,0.1));
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6366f1;
            font-size: 0.85rem;
            flex-shrink: 0;
            transition: all 0.3s ease;
        }

        .info-item:hover .info-icon {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
        }

        /* ===== CERT CARD ===== */
        .cert-card {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 1.25rem;
            border-radius: 16px;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
        }

        body.light-mode .cert-card {
            background: #f8fafc;
            border: 1px solid #f1f5f9;
        }

        body.dark-mode .cert-card {
            background: #0f172a;
            border: 1px solid #1e293b;
        }

        .cert-card:hover {
            border-color: #6366f1;
            transform: translateX(6px);
            box-shadow: 0 4px 20px rgba(99,102,241,0.15);
        }

        /* ===== INTEREST CHIP ===== */
        .interest-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.55rem 1.1rem;
            border-radius: 50px;
            font-size: 0.82rem;
            font-weight: 500;
            transition: all 0.3s ease;
            cursor: default;
        }

        body.light-mode .interest-chip {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
        }

        body.dark-mode .interest-chip {
            background: #334155;
            color: #94a3b8;
            border: 1px solid #475569;
        }

        .interest-chip:hover {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            border-color: transparent;
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(99,102,241,0.35);
        }

        /* ===== REVEAL ANIMATIONS ===== */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.8s cubic-bezier(0.4,0,0.2,1);
        }

        .reveal-left {
            opacity: 0;
            transform: translateX(-40px);
            transition: all 0.8s cubic-bezier(0.4,0,0.2,1);
        }

        .reveal-right {
            opacity: 0;
            transform: translateX(40px);
            transition: all 0.8s cubic-bezier(0.4,0,0.2,1);
        }

        .reveal.visible,
        .reveal-left.visible,
        .reveal-right.visible { opacity: 1; transform: none; }

        /* ===== DOWNLOAD BTN ===== */
        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.8rem 1.8rem;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
            border: none;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(135deg, #8b5cf6, #a855f7);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .btn-primary:hover::before { opacity: 1; }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 28px rgba(99,102,241,0.5);
        }

        .btn-primary span,
        .btn-primary i { position: relative; z-index: 1; }

        /* ===== CUSTOM SCROLLBAR ===== */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #6366f1, #8b5cf6);
            border-radius: 50px;
        }

        ::selection { background: rgba(99,102,241,0.25); }

        /* ===== COUNTER ===== */
        .mini-stat {
            text-align: center;
            padding: 1rem;
        }

        .mini-stat-num {
            font-size: 1.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
        }

        /* ===== EDUCATION BADGE ===== */
        .edu-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            background: linear-gradient(135deg,
                rgba(99,102,241,0.15), rgba(139,92,246,0.15));
            color: #6366f1;
            border: 1px solid rgba(99,102,241,0.25);
        }
    </style>
</head>

<body class="light-mode">

    <!-- Progress Bar -->
    <div class="page-progress" id="pageProgress"></div>

    <!-- Navbar -->
    <?php include 'includes/navbar.php'; ?>

    <!-- ===================== ABOUT HERO BANNER ===================== -->
    <section class="about-hero">
        <div class="bg-blob bg-blob-1"></div>
        <div class="bg-blob bg-blob-2"></div>

        <div style="text-align: center; position: relative; z-index: 1; padding: 0 1.5rem;">

            <!-- Breadcrumb -->
            <nav class="breadcrumb">
                <a href="index.php"><i class="fas fa-home" style="font-size: 0.75rem;"></i> Home</a>
                <span>/</span>
                <span class="current">About Me</span>
            </nav>

            <!-- Title -->
            <div class="section-label" style="justify-content: center;">
                Get To Know Me
            </div>

            <h1 style="font-size: 3rem; font-weight: 800; line-height: 1.15; margin-bottom: 1rem;">
                About <span class="gradient-text">Sami ullh Azizi</span>
            </h1>

            <p style="font-size: 1rem; max-width: 520px; margin: 0 auto; line-height: 1.8;"
               id="heroSubtitle">
                Passionate Software Engineer & Web Developer with 3+ years of experience 
                building modern, user-centric digital solutions.
            </p>
        </div>
    </section>

    <!-- ===================== MAIN CONTENT ===================== -->

    <main>
        <!-- ===== ROW 1: PROFILE CARD + BIO + MINI STATS ===== -->
        <div class="row-1">
            <!-- LEFT: Profile Card -->
            <div class="left-col">

             <!-- Profile Card -->
                <div class="profile-card reveal-left">
                    <div class="profile-card-banner">
                        <div style="position:absolute; top:-30px; right:-30px; width:120px;
                                    height:120px; border-radius:50%;
                                    background:rgba(255,255,255,0.1);"></div>
                        <div style="position:absolute; bottom:-20px; left:-20px; width:80px;
                                    height:80px; border-radius:50%;
                                    background:rgba(255,255,255,0.08);"></div>

                        <div class="profile-avatar-wrap">
                            <div style="position: relative; display: inline-block;">
                                <img src="assets/images/samiullahAzizi.png"
                                    class="profile-avatar"
                                    alt="Sami ullh Azizi"
                                    onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><rect fill=%22%236366f1%22 width=%22100%22 height=%22100%22 rx=%2250%22/><text x=%2250%25%22 y=%2255%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22white%22 font-family=%22Poppins%22 font-size=%2240%22 font-weight=%22700%22>A</text></svg>'">
                                <div class="online-badge"></div>
                            </div>
                        </div>
                    </div>

                    <div style="padding: 4rem 1.5rem 1.5rem; text-align: center;">
                        <h3 style="font-size: 1.2rem; font-weight: 700; margin-bottom: 0.25rem;">
                            Sami ullh Azizi
                        </h3>
                        <p style="font-size: 0.82rem; color: #6366f1; font-weight: 500;
                                margin-bottom: 1rem;">
                            Software Engineer & Web Developer
                        </p>

                        <div style="margin-bottom: 1.25rem; display: flex;
                                    justify-content: center;">
                            <div class="edu-badge">
                                <i class="fas fa-graduation-cap"></i>
                                BSc Software Engineering
                            </div>
                        </div>

                        <!-- Mini stats -->
                        <div class="mini-stats-grid" id="profileStatsDivider">
                            <?php
                            $miniStats = [
                                ['val' => '3+',  'label' => 'Years'],
                                ['val' => '10+', 'label' => 'Projects'],
                                ['val' => '30+', 'label' => 'Clients'],
                            ];
                            foreach ($miniStats as $ms): ?>
                                <div class="mini-stat">
                                    <div class="mini-stat-num"><?= $ms['val'] ?></div>
                                    <div style="font-size: 0.7rem; color: #94a3b8;
                                                margin-top: 0.2rem; font-weight: 500;">
                                        <?= $ms['label'] ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <a href="assets/cv/SAMI CV.pdf"
                        download
                        class="btn-primary cv-btn">
                            <i class="fas fa-download"></i>
                            <span>Download CV</span>
                        </a>
                    </div>
                </div>

                <!-- Personal Info Card -->
                <div class="glass-card reveal-left" style="transition-delay: 0.15s;">
                    <div class="glass-card-top"></div>
                    <h4 style="font-weight: 700; font-size: 0.95rem; margin-bottom: 0.25rem;
                                display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-id-card" style="color: #6366f1;"></i>
                        Personal Info
                    </h4>
                    <p style="font-size: 0.75rem; color: #94a3b8; margin-bottom: 1.25rem;">
                        Quick facts about me
                    </p>
                    <?php
                    $infos = [
                        ['icon' => 'fas fa-map-marker-alt','label' => 'Location', 'value' => 'Nangarhar, Afghanistan'],
                        ['icon' => 'fas fa-envelope',       'label' => 'Email',    'value' => 'samiaziziazizi6367@email.com'],
                        ['icon' => 'fas fa-envelope',       'label' => 'Email',    'value' => 'ahmadaziziazizi6367@email.com'],
                        ['icon' => 'fas fa-phone',          'label' => 'Phone',    'value' => '+93 770 213 67'],
                        ['icon' => 'fas fa-phone',          'label' => 'Phone',    'value' => '+93 73 177 77 395'],
                        ['icon' => 'fas fa-language',       'label' => 'Languages','value' => 'Pashto, Dari, English'],
                        ['icon' => 'fas fa-heart',          'label' => 'Status',   'value' => 'Available for work'],
                    ];
                    foreach ($infos as $info): ?>
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="<?= $info['icon'] ?>"></i>
                            </div>
                            <div>
                                <p style="font-size: 0.7rem; color: #94a3b8; font-weight: 500;
                                        text-transform: uppercase; letter-spacing: 0.05em;">
                                    <?= $info['label'] ?>
                                </p>
                                <p style="font-size: 0.85rem; font-weight: 600; margin-top: 0.1rem;"
                                id="infoVal-<?= $info['label'] ?>">
                                    <?= $info['value'] ?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- RIGHT: Bio + Experience Timeline + Education -->
            <div class="right-col">

                <!-- Bio Card -->
                <div class="glass-card reveal-right">
                    <div class="glass-card-top"></div>
                    <div class="section-label">Who I Am</div>

                    <h2 class="bio-heading"
                        style="font-size: 1.75rem; font-weight: 800; line-height: 1.25;
                            margin-bottom: 1.25rem;">
                        Passionate Developer &
                        <span class="gradient-text">Creative Thinker</span>
                    </h2>

                    <?php
                    $bios = [
                        "Hi! I'm <strong>Sami ullh Azizi</strong>, a dedicated Software Engineer and Web Developer
                        with over <strong>3 years of hands-on experience</strong> crafting modern,
                        high-performance web applications. I graduated from
                        <strong>Nangarhar University</strong>, Faculty of Computer Science,
                        with a degree in <strong>Software Engineering</strong>.",

                        "Throughout my career, I've worked on diverse projects — from responsive
                        front-end interfaces to robust back-end systems. I specialize in
                        <strong>PHP, JavaScript, React.js, and MySQL</strong>, always focusing
                        on clean code, performance, and outstanding user experience.",

                        "I'm deeply passionate about transforming complex problems into elegant
                        digital solutions. Whether it's a startup MVP or an enterprise-level
                        platform, I bring the same dedication and attention to detail to every
                        single project.",
                    ];
                    foreach ($bios as $bio): ?>
                        <p style="font-size: 0.9rem; line-height: 1.85; margin-bottom: 1rem;
                                color: #64748b;" class="bio-para">
                            <?= $bio ?>
                        </p>
                    <?php endforeach; ?>

                    <!-- Quick highlights -->
                    <div class="highlights-grid">
                        <?php
                        $highlights = [
                            ['icon' => 'fas fa-check-circle', 'text' => 'Clean & Maintainable Code'],
                            ['icon' => 'fas fa-check-circle', 'text' => 'Responsive UI/UX Design'],
                            ['icon' => 'fas fa-check-circle', 'text' => 'REST API Development'],
                            ['icon' => 'fas fa-check-circle', 'text' => 'Database Optimization'],
                            ['icon' => 'fas fa-check-circle', 'text' => 'Agile / Scrum Workflow'],
                            ['icon' => 'fas fa-check-circle', 'text' => 'On-Time Delivery'],
                        ];
                        foreach ($highlights as $h): ?>
                            <div style="display: flex; align-items: center; gap: 0.5rem;
                                        font-size: 0.83rem; font-weight: 500;"
                                class="highlight-item">
                                <i class="<?= $h['icon'] ?>"
                                style="color: #22c55e; font-size: 0.85rem; flex-shrink: 0;"></i>
                                <?= $h['text'] ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Experience Timeline -->
                <div class="glass-card reveal-right" style="transition-delay: 0.1s;">
                    <div class="glass-card-top"></div>
                    <div class="section-label">Experience</div>
                    <h3 style="font-size: 1.3rem; font-weight: 700; margin-bottom: 1.75rem;">
                        My Professional Journey
                    </h3>

                    <div class="timeline">
                        <?php
                        $experiences = [
                            [
                                'period'  => '2020 – Present',
                                'title'   => 'Senior Web Developer',
                                'company' => 'Freelance / Remote',
                                'type'    => 'Full-Time',
                                'desc'    => 'Building full-stack web applications for clients across various industries. Delivering responsive, SEO-optimized, and high-performance solutions using modern technologies.',
                                'tags'    => ['PHP','Laravel','MySQL','Tailwind CSS','REST API'],
                                'icon'    => 'fas fa-laptop-code',
                                'current' => true,
                            ],
                            [
                                'period'  => '2021 – 2022',
                                'title'   => 'Junior Web Developer',
                                'company' => 'Local Tech Agency',
                                'type'    => 'Part-Time',
                                'desc'    => 'Developed and maintained client websites, collaborated with design teams to implement pixel-perfect UI components, and integrated third-party APIs.',
                                'tags'    => ['HTML','CSS','JavaScript','PHP','Bootstrap'],
                                'icon'    => 'fas fa-code',
                                'current' => false,
                            ],
                            [
                                'period'  => '2020 – 2021',
                                'title'   => 'Web Development Intern',
                                'company' => 'Startup Project',
                                'type'    => 'Internship',
                                'desc'    => 'Assisted senior developers in building web interfaces, learned industry best practices, and contributed to real-world projects during final university year.',
                                'tags'    => ['HTML','CSS','jQuery','PHP Basics'],
                                'icon'    => 'fas fa-seedling',
                                'current' => false,
                            ],
                        ];

                        foreach ($experiences as $i => $exp): ?>
                            <div class="timeline-item"
                                style="transition-delay: <?= $i * 0.15 ?>s;">
                                <div class="timeline-dot">
                                    <i class="<?= $exp['icon'] ?>" style="font-size: 0.6rem;"></i>
                                </div>

                                <div class="timeline-date">
                                    <i class="fas fa-calendar-alt" style="font-size: 0.65rem;"></i>
                                    <?= $exp['period'] ?>
                                    <?php if ($exp['current']): ?>
                                        <span style="background: #22c55e; color: white;
                                                    font-size: 0.6rem; padding: 0.1rem 0.5rem;
                                                    border-radius: 50px; margin-left: 0.25rem;">
                                            ● Current
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <div style="display: flex; align-items: flex-start;
                                            justify-content: space-between;
                                            flex-wrap: wrap; gap: 0.5rem;">
                                    <div>
                                        <div class="timeline-title"><?= $exp['title'] ?></div>
                                        <div class="timeline-company">
                                            <i class="fas fa-building"
                                            style="font-size: 0.75rem;"></i>
                                            <?= $exp['company'] ?>
                                        </div>
                                    </div>
                                    <span style="font-size: 0.68rem; font-weight: 600;
                                                padding: 0.2rem 0.65rem; border-radius: 50px;
                                                background: rgba(99,102,241,0.1);
                                                color: #6366f1; height: fit-content;
                                                white-space: nowrap;">
                                        <?= $exp['type'] ?>
                                    </span>
                                </div>

                                <p class="timeline-desc"><?= $exp['desc'] ?></p>

                                <div class="timeline-tags">
                                    <?php foreach ($exp['tags'] as $tag): ?>
                                        <span class="timeline-tag"><?= $tag ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== ROW 2: EDUCATION + SKILLS ===== -->
        <div class="row-2">

            <!-- Education -->
            <div class="glass-card reveal-left">
                <div class="glass-card-top"></div>
                <div class="section-label">Education</div>
                <h3 style="font-size: 1.3rem; font-weight: 700; margin-bottom: 1.75rem;">
                    Academic Background
                </h3>

                <div class="timeline">
                    <?php
                    $educations = [
                        [
                            'period'  => '2022 – 2026',
                            'degree'  => 'Bachelor of Science',
                            'major'   => 'Software Engineering',
                            'school'  => 'Nangarhar University',
                            'faculty' => 'Faculty of Computer Science',
                            'grade'   => 'Grade: Distinction',
                            'icon'    => 'fas fa-university',
                            'desc'    => 'Studied core computer science fundamentals including algorithms, data structures, software architecture, database systems, and web development. Graduated with honors.',
                            'current' => false,
                        ],
                        [
                            'period'  => '2008 – 2020',
                            'degree'  => 'High School Diploma',
                            'major'   => 'Mathematics & Sciences',
                            'school'  => 'Charg-e-Safa High School (Graduated 2020)',
                            'faculty' => '',
                            'grade'   => 'Top of Class',
                            'icon'    => 'fas fa-school',
                            'desc'    => 'Focused on mathematics, physics, and computer science fundamentals, which laid the groundwork for my engineering career.',
                            'current' => false,
                        ],
                    ];

                    foreach ($educations as $i => $edu): ?>
                        <div class="timeline-item"
                            style="transition-delay: <?= $i * 0.15 ?>s;">
                            <div class="timeline-dot">
                                <i class="<?= $edu['icon'] ?>" style="font-size: 0.6rem;"></i>
                            </div>

                            <div class="timeline-date">
                                <i class="fas fa-calendar-alt" style="font-size: 0.65rem;"></i>
                                <?= $edu['period'] ?>
                            </div>

                            <div style="display: flex; align-items: center;
                                        gap: 0.75rem; margin-bottom: 0.6rem;
                                        flex-wrap: wrap;">
                                <div style="width: 44px; height: 44px; border-radius: 12px;
                                            background: linear-gradient(135deg,#6366f1,#8b5cf6);
                                            display: flex; align-items: center;
                                            justify-content: center; color: white;
                                            font-size: 1rem; flex-shrink: 0;">
                                    <i class="<?= $edu['icon'] ?>"></i>
                                </div>
                                <div>
                                    <div class="timeline-title" style="margin-bottom: 0;">
                                        <?= $edu['degree'] ?>
                                    </div>
                                    <div style="font-size: 0.8rem; color: #6366f1;
                                                font-weight: 600;">
                                        <?= $edu['major'] ?>
                                    </div>
                                </div>
                            </div>

                            <div class="timeline-company">
                                <i class="fas fa-map-pin" style="font-size: 0.75rem;"></i>
                                <?= $edu['school'] ?>
                                <?php if ($edu['faculty']): ?>
                                    — <?= $edu['faculty'] ?>
                                <?php endif; ?>
                            </div>

                            <p class="timeline-desc"><?= $edu['desc'] ?></p>

                            <div style="margin-top: 0.6rem;">
                                <span style="display: inline-flex; align-items: center;
                                            gap: 0.35rem; font-size: 0.72rem;
                                            font-weight: 600; color: #f59e0b;
                                            background: rgba(245,158,11,0.1);
                                            border: 1px solid rgba(245,158,11,0.2);
                                            padding: 0.2rem 0.65rem;
                                            border-radius: 50px;">
                                    <i class="fas fa-medal"></i>
                                    <?= $edu['grade'] ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Skills -->
            <div class="glass-card reveal-right">
                <div class="glass-card-top"></div>
                <div class="section-label">Skills</div>
                <h3 style="font-size: 1.3rem; font-weight: 700; margin-bottom: 1.75rem;">
                    Technical Expertise
                </h3>

                <?php
                $skillGroups = [
                    [
                        'group'  => 'Frontend Development',
                        'icon'   => '🎨',
                        'skills' => [
                            ['name' => 'HTML5 & CSS3',     'level' => 95, 'color' => 'linear-gradient(90deg,#f97316,#ea580c)'],
                            ['name' => 'JavaScript (ES6+)', 'level' => 85, 'color' => 'linear-gradient(90deg,#eab308,#ca8a04)'],
                            ['name' => 'Tailwind CSS',      'level' => 90, 'color' => 'linear-gradient(90deg,#14b8a6,#0d9488)'],
                        ]
                    ],
                    [
                        'group'  => 'Backend & Database',
                        'icon'   => '⚙️',
                        'skills' => [
                            ['name' => 'PHP',      'level' => 88, 'color' => 'linear-gradient(90deg,#6366f1,#8b5cf6)'],
                            ['name' => 'MySQL',    'level' => 82, 'color' => 'linear-gradient(90deg,#f59e0b,#d97706)'],
                            ['name' => 'REST API', 'level' => 80, 'color' => 'linear-gradient(90deg,#10b981,#059669)'],
                            ['name' => 'Laravel',  'level' => 70, 'color' => 'linear-gradient(90deg,#ef4444,#dc2626)'],
                        ]
                    ],
                ];

                foreach ($skillGroups as $group): ?>
                    <div style="margin-bottom: 1.5rem;">
                        <h4 style="font-size: 0.85rem; font-weight: 700; margin-bottom: 1rem;
                                    display: flex; align-items: center; gap: 0.5rem;">
                            <?= $group['icon'] ?> <?= $group['group'] ?>
                        </h4>

                        <?php foreach ($group['skills'] as $j => $skill): ?>
                            <div style="margin-bottom: <?= $j < count($group['skills'])-1 ? '1rem' : '0' ?>;">
                                <div style="display: flex; justify-content: space-between;
                                            align-items: center; margin-bottom: 0.4rem;">
                                    <span style="font-size: 0.82rem; font-weight: 600;">
                                        <?= $skill['name'] ?>
                                    </span>
                                    <span style="font-size: 0.78rem; font-weight: 700;
                                                color: #6366f1;">
                                        <?= $skill['level'] ?>%
                                    </span>
                                </div>
                                <div class="skill-bar-track">
                                    <div class="skill-bar-fill"
                                        data-width="<?= $skill['level'] ?>"
                                        style="background: <?= $skill['color'] ?>;"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- ===== ROW 3: CERTIFICATIONS + INTERESTS ===== -->
        <div class="row-3">

            <!-- Certifications -->
            <div class="glass-card reveal-left">
                <div class="glass-card-top"></div>
                <div class="section-label">Certifications</div>
                <h3 style="font-size: 1.2rem; font-weight: 700; margin-bottom: 1.5rem;">
                    Courses & Certificates
                </h3>

                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    <?php
                    $certs = [
                        ['title' => 'Full-Stack Web Development', 'org' => 'Aimal yar Sajid',    'year' => '2023', 'icon' => 'fab fa-react',  'color' => '#06b6d4'],
                        ['title' => 'PHP & MySQL Masterclass',    'org' => 'Udemy & Aimal yar', 'year' => '2023', 'icon' => 'fab fa-php',    'color' => '#8892be'],
                        ['title' => 'JavaScript Algorithms',      'org' => 'freeCodeCamp',      'year' => '2022', 'icon' => 'fab fa-js',     'color' => '#eab308'],
                        ['title' => 'Responsive Web Design',      'org' => 'freeCodeCamp',      'year' => '2022', 'icon' => 'fas fa-mobile', 'color' => '#10b981'],
                        ['title' => 'Git & GitHub Essentials',    'org' => 'YouTube',           'year' => '2022', 'icon' => 'fab fa-github', 'color' => '#6366f1'],
                    ];

                    foreach ($certs as $cert): ?>
                        <div class="cert-card" id="certCard">
                            <div style="width: 42px; height: 42px; border-radius: 12px;
                                        background: linear-gradient(135deg,
                                            rgba(99,102,241,0.1),
                                            rgba(139,92,246,0.1));
                                        display: flex; align-items: center;
                                        justify-content: center;
                                        color: <?= $cert['color'] ?>;
                                        font-size: 1.1rem; flex-shrink: 0;">
                                <i class="<?= $cert['icon'] ?>"></i>
                            </div>
                            <div style="flex: 1; min-width: 0;">
                                <p style="font-size: 0.85rem; font-weight: 600;
                                        margin-bottom: 0.2rem;
                                        white-space: nowrap; overflow: hidden;
                                        text-overflow: ellipsis;">
                                    <?= $cert['title'] ?>
                                </p>
                                <p style="font-size: 0.75rem; color: #94a3b8;">
                                    <?= $cert['org'] ?> · <?= $cert['year'] ?>
                                </p>
                            </div>
                            <i class="fas fa-external-link-alt"
                            style="color: #94a3b8; font-size: 0.75rem;
                                    flex-shrink: 0;"></i>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Interests & Tools -->
            <div class="interests-col">

                <!-- Interests -->
                <div class="glass-card reveal-right">
                    <div class="glass-card-top"></div>
                    <div class="section-label">Interests</div>
                    <h3 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 1.25rem;">
                        What I'm Passionate About
                    </h3>
                    <div style="display: flex; flex-wrap: wrap; gap: 0.6rem;">
                        <?php
                        $interests = [
                            ['emoji' => '💻', 'text' => 'Web Development'],
                            ['emoji' => '🎨', 'text' => 'UI/UX Design'],
                            ['emoji' => '📱', 'text' => 'Mobile Apps'],
                            ['emoji' => '🤖', 'text' => 'AI & Machine Learning'],
                            ['emoji' => '☁️', 'text' => 'Cloud Computing'],
                            ['emoji' => '📖', 'text' => 'Tech Reading'],
                            ['emoji' => '🚀', 'text' => 'Open Source'],
                            ['emoji' => '🎯', 'text' => 'Problem Solving'],
                        ];
                        foreach ($interests as $interest): ?>
                            <div class="interest-chip">
                                <span><?= $interest['emoji'] ?></span>
                                <span><?= $interest['text'] ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Tools -->
                <div class="glass-card reveal-right" style="transition-delay: 0.1s;">
                    <div class="glass-card-top"></div>
                    <div class="section-label">Tools</div>
                    <h3 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 1.25rem;">
                        Tools I Use Daily
                    </h3>
                    <div class="tools-grid">
                        <?php
                        $tools = [
                            ['icon' => 'fab fa-git-alt',  'name' => 'Git',    'color' => '#f97316'],
                            ['icon' => 'fab fa-github',   'name' => 'GitHub', 'color' => '#6366f1'],
                            ['icon' => 'fas fa-database', 'name' => 'MySQL',  'color' => '#f59e0b'],
                            ['icon' => 'fas fa-terminal', 'name' => 'VS Code','color' => '#06b6d4'],
                            ['icon' => 'fab fa-figma',    'name' => 'Figma',  'color' => '#a855f7'],
                            ['icon' => 'fab fa-npm',      'name' => 'NPM',    'color' => '#ef4444'],
                            ['icon' => 'fas fa-server',   'name' => 'Apache', 'color' => '#8b5cf6'],
                            ['icon' => 'fab fa-docker',   'name' => 'Docker', 'color' => '#0ea5e9'],
                        ];
                        foreach ($tools as $tool): ?>
                            <div class="tool-item" style="
                                display: flex; flex-direction: column;
                                align-items: center; gap: 0.4rem;
                                padding: 0.85rem 0.5rem;
                                border-radius: 14px;
                                transition: all 0.3s ease;
                                cursor: default;
                                border: 1px solid transparent;">
                                <i class="<?= $tool['icon'] ?>"
                                style="font-size: 1.5rem; color: <?= $tool['color'] ?>;
                                        transition: transform 0.3s ease;"></i>
                                <span style="font-size: 0.7rem; font-weight: 600;
                                            color: #94a3b8;">
                                    <?= $tool['name'] ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== CTA BANNER ===== -->
        <div class="cta-banner reveal">
            <div style="position:absolute; top:-60px; right:-60px; width:200px; height:200px;
                        border-radius:50%; background:rgba(255,255,255,0.08);"></div>
            <div style="position:absolute; bottom:-40px; left:-40px; width:150px; height:150px;
                        border-radius:50%; background:rgba(255,255,255,0.06);"></div>

            <div style="position: relative; z-index: 1;">
                <p style="font-size: 0.8rem; font-weight: 600; letter-spacing: 0.15em;
                        text-transform: uppercase; color: rgba(255,255,255,0.7);
                        margin-bottom: 0.75rem;">
                    Let's Work Together
                </p>
                <h3 style="font-size: clamp(1.2rem, 4vw, 2rem); font-weight: 800;
                            color: white; margin-bottom: 1rem; line-height: 1.2;">
                    Have a Project in Mind? 🚀
                </h3>
                <p style="font-size: clamp(0.82rem, 2vw, 0.95rem);
                        color: rgba(255,255,255,0.8);
                        max-width: 480px; margin: 0 auto 2rem; line-height: 1.7;">
                    I'm always excited to work on new challenges.
                    Let's discuss how I can help bring your vision to life.
                </p>
                <div class="cta-buttons">
                    <a href="contacts.php" class="cta-btn-primary">
                        <i class="fas fa-paper-plane"></i>
                        <span>Get In Touch</span>
                    </a>
                    <a href="project.php" class="cta-btn-secondary">
                        <i class="fas fa-eye"></i>
                        <span>View Projects</span>
                    </a>
                </div>
            </div>
        </div>

    </main>

    <script src="assets/js/app.js"></script>
    <script>
        /* ===== THEME SYNC ===== */
        const saved = localStorage.getItem('theme') || 'light';
        document.body.className = saved + '-mode';
        applyThemeStyles();

        function applyThemeStyles() {
            const dark = document.body.classList.contains('dark-mode');

            // hero subtitle
            const sub = document.getElementById('heroSubtitle');
            if (sub) sub.style.color = dark ? '#94a3b8' : '#64748b';

            // bio paragraphs
            document.querySelectorAll('.bio-para').forEach(p => {
                p.style.color = dark ? '#94a3b8' : '#64748b';
            });

            // profile stats divider
            const d = document.getElementById('profileStatsDivider');
            if (d) d.style.borderColor = dark ? '#334155' : '#f1f5f9';

            // tool items hover bg
            document.querySelectorAll('.tool-item').forEach(t => {
                t.style.background = dark ? '#0f172a' : '#f8fafc';
            });

            // cert cards
            document.querySelectorAll('#certCard').forEach(c => {
                c.style.background = dark ? '#0f172a' : '#f8fafc';
                c.style.border     = dark ? '1px solid #1e293b' : '1px solid #f1f5f9';
            });
        }

        const observer = new MutationObserver(applyThemeStyles);
        observer.observe(document.body, { attributes: true, attributeFilter: ['class'] });

        /* ===== PAGE PROGRESS ===== */
        window.addEventListener('scroll', () => {
            const scrollTop = window.scrollY;
            const docH      = document.documentElement.scrollHeight - window.innerHeight;
            document.getElementById('pageProgress').style.width = (scrollTop / docH * 100) + '%';
        });

        /* ===== SCROLL REVEAL ===== */
        const allReveal = document.querySelectorAll(
            '.reveal, .reveal-left, .reveal-right, .timeline-item'
        );

        const revealObs = new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.classList.add('visible');
                }
            });
        }, { threshold: 0.12 });

        allReveal.forEach(el => revealObs.observe(el));

        /* ===== SKILL BAR ANIMATION ===== */
        const bars = document.querySelectorAll('.skill-bar-fill');
        const barObs = new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.style.width = e.target.dataset.width + '%';
                    barObs.unobserve(e.target);
                }
            });
        }, { threshold: 0.5 });

        bars.forEach(b => barObs.observe(b));

        /* ===== TOOL ITEM HOVER ===== */
        document.querySelectorAll('.tool-item').forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.borderColor = '#6366f1';
                this.style.transform   = 'translateY(-5px)';
                this.style.boxShadow   = '0 8px 20px rgba(99,102,241,0.2)';
                const icon = this.querySelector('i');
                if (icon) icon.style.transform = 'scale(1.2)';
            });
            item.addEventListener('mouseleave', function() {
                this.style.borderColor = 'transparent';
                this.style.transform   = '';
                this.style.boxShadow   = '';
                const icon = this.querySelector('i');
                if (icon) icon.style.transform = '';
            });
        });

        /* ===== SMOOTH SCROLL ===== */
        document.querySelectorAll('a[href^="#"]').forEach(a => {
            a.addEventListener('click', e => {
                e.preventDefault();
                const t = document.querySelector(a.getAttribute('href'));
                if (t) t.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });
    </script>
</body>
</html>