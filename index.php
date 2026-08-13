<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Azizi | Web Developer</title>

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

        /* ============ LIGHT / DARK MODE ============ */
        body.light-mode { background-color: #f8fafc; color: #1e293b; }
        body.dark-mode  { background-color: #0f172a; color: #e2e8f0; }

        /* ============ ANIMATED GRADIENT BG ============ */
        .hero-section {
            min-height: 100vh;
            padding-top: 90px;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
        }

        .bg-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(120px);
            animation: blobFloat 8s ease-in-out infinite;
            pointer-events: none;
        }

        .bg-blob-1 {
            width: 600px; height: 600px;
            background: rgba(99, 102, 241, 0.25);
            top: -150px; right: -100px;
            animation-delay: 0s;
        }

        .bg-blob-2 {
            width: 400px; height: 400px;
            background: rgba(139, 92, 246, 0.2);
            bottom: -100px; left: -80px;
            animation-delay: 3s;
        }

        .bg-blob-3 {
            width: 300px; height: 300px;
            background: rgba(168, 85, 247, 0.15);
            top: 50%; left: 40%;
            animation-delay: 6s;
        }

        @keyframes blobFloat {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33%  { transform: translate(40px, -30px) scale(1.05); }
            66%  { transform: translate(-20px, 20px) scale(0.95); }
        }

        /* ============ GRID PATTERN ============ */
        body.light-mode .hero-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(99,102,241,0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(99,102,241,0.05) 1px, transparent 1px);
            background-size: 60px 60px;
            pointer-events: none;
        }

        body.dark-mode .hero-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(99,102,241,0.08) 1px, transparent 1px),
                linear-gradient(90deg, rgba(99,102,241,0.08) 1px, transparent 1px);
            background-size: 60px 60px;
            pointer-events: none;
        }

        /* ============ GRADIENT TEXT ============ */
        .gradient-text {
            background: linear-gradient(135deg, #6366f1, #8b5cf6, #a855f7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* ============ TYPING CURSOR ============ */
        .typing-cursor {
            display: inline-block;
            width: 3px;
            height: 1em;
            background: #6366f1;
            margin-left: 4px;
            animation: blink 1s step-end infinite;
            vertical-align: text-bottom;
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50%       { opacity: 0; }
        }
/*      hero section */
 /* ===== HERO GRID LAYOUT ===== */
    .hero-grid {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        gap: 3rem;
        align-items: center;
    }

    /* ===== LEFT CONTENT ===== */
    .hero-left {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .hero-heading h1 {
        font-size: clamp(2rem, 5vw, 3.5rem);
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 0.5rem;
    }

    .hero-heading h2 {
        font-size: clamp(1.2rem, 3vw, 1.75rem);
        font-weight: 700;
        line-height: 1.3;
    }

    .hero-heading p {
        font-size: clamp(0.9rem, 2vw, 1.1rem);
        font-weight: 500;
        color: #94a3b8;
        margin-bottom: 0.5rem;
    }

    .hero-desc {
        font-size: clamp(0.875rem, 2vw, 1rem);
        line-height: 1.8;
        max-width: 480px;
    }

    /* ===== CTA BUTTONS ===== */
    .hero-cta {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    /* ===== SOCIAL LINKS ===== */
    .social-links {
        display: flex;
        gap: 0.75rem;
        align-items: center;
        flex-wrap: wrap;
    }

    .social-link {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background: rgba(99, 102, 241, 0.1);
        color: #6366f1;
        border: 1px solid rgba(99, 102, 241, 0.2);
    }

    .social-link:hover {
        background: #6366f1;
        color: white;
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(99, 102, 241, 0.4);
    }

    /* ===== CENTER - PROFILE ===== */
    .hero-center {
        min-width: 280px;
    }

    /* ===== RIGHT CONTENT ===== */
    .hero-right {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    /* ===== SKILLS CARD ===== */
    .skills-card {
        padding: 1.5rem;
        border-radius: 20px;
        transition: all 0.3s ease;
    }

    /* ===== VERIFIED BADGE ===== */
    .verified-badge {
        margin-left: auto;
        background: linear-gradient(135deg,
            rgba(99, 102, 241, 0.1),
            rgba(139, 92, 246, 0.1));
        border: 1px solid rgba(99, 102, 241, 0.2);
        border-radius: 8px;
        padding: 0.25rem 0.6rem;
        font-size: 0.7rem;
        color: #6366f1;
        font-weight: 600;
        white-space: nowrap;
    }

    /* ===== ONLINE DOT ===== */
    .online-dot {
        position: absolute;
        bottom: -2px;
        right: -2px;
        width: 14px;
        height: 14px;
        background: #22c55e;
        border-radius: 50%;
        border: 2px solid white;
    }

    /* ===== CLIENT AVATAR ===== */
    .client-avatar {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #6366f1;
        flex-shrink: 0;
    }

    /* ================================================
       📱 TABLET - 2 columns (center goes full width)
    ================================================ */
    @media (max-width: 1024px) {
        .hero-grid {
            grid-template-columns: 1fr 1fr;
            grid-template-areas:
                "left  center"
                "right right";
            gap: 2rem;
        }

        .hero-left   { grid-area: left;   }
        .hero-center { grid-area: center; justify-self: center; }
        .hero-right  {
            grid-area: right;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }
    }

    /* ================================================
       📱 MOBILE - single column stack
    ================================================ */
    @media (max-width: 768px) {
        .hero-grid {
            grid-template-columns: 1fr;
            grid-template-areas:
                "center"
                "left"
                "right";
            gap: 2rem;
            text-align: center;
        }

        .hero-left {
            align-items: center;
        }

        .hero-center {
            min-width: unset;
            width: 220px;
            margin: 0 auto;
        }

        .hero-right {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .hero-desc {
            max-width: 100%;
            text-align: center;
        }

        .hero-cta {
            justify-content: center;
        }

        .social-links {
            justify-content: center;
        }

        .status-badge {
            margin: 0 auto;
        }
    }

    /* ================================================
       📱 SMALL MOBILE
    ================================================ */
    @media (max-width: 480px) {
        .hero-grid {
            gap: 1.5rem;
        }

        .hero-center {
            width: 180px;
        }

        .hero-cta {
            flex-direction: column;
            width: 100%;
        }

        .hero-cta a {
            width: 100%;
            justify-content: center;
            text-align: center;
        }

        .skills-card {
            padding: 1rem;
        }

        .verified-badge {
            display: none;
        }
    }

        /* ============ HERO BADGE ============ */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.45rem 1.1rem;
            border-radius: 50px;
            font-size: 0.82rem;
            font-weight: 500;
            animation: fadeInUp 0.8s ease forwards;
            opacity: 0;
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
            width: 8px; height: 8px;
            border-radius: 50%;
            background: #22c55e;
            animation: statusPulse 2s ease infinite;
        }

        @keyframes statusPulse {
            0%,100% { box-shadow: 0 0 0 0 rgba(34,197,94,0.5); }
            50%      { box-shadow: 0 0 0 6px rgba(34,197,94,0); }
        }

        /* ============ HERO BUTTONS ============ */
        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.85rem 2rem;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
            position: relative;
            overflow: hidden;
            border: none;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, #8b5cf6, #a855f7);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .btn-primary:hover::before { opacity: 1; }
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(99,102,241,0.5);
        }

        .btn-primary span, .btn-primary i { position: relative; z-index: 1; }
        .btn-primary:hover i { transform: translateX(4px); transition: transform 0.3s ease; }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.85rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            background: transparent;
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
            box-shadow: 0 12px 30px rgba(99,102,241,0.2);
        }

        /* ============ STATS CARD ============ */
             .stat-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(99, 102, 241, 0.15);
            border-radius: 16px;
            padding: 1.5rem 1rem;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: default;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.15);
        }

        .stat-icon-wrapper {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg,
                rgba(99, 102, 241, 0.1),
                rgba(139, 92, 246, 0.1));
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.75rem;
            font-size: 1.1rem;
        }

        .stat-value {
            font-size: clamp(1.5rem, 4vw, 2rem);
            font-weight: 800;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
            margin-bottom: 0.4rem;
        }

        .stat-label {
            font-size: clamp(0.7rem, 2vw, 0.8rem);
            color: #94a3b8;
            font-weight: 500;
            margin: 0;
            line-height: 1.4;
        }

        /* 📱 Mobile: 2 columns */
        @media (max-width: 480px) {
            #stat {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 0.75rem !important;
                margin-top: 2rem !important;
                padding: 0 0.5rem !important;
            }

            .stat-card {
                padding: 1.2rem 0.75rem;
                border-radius: 12px;
            }

            .stat-icon-wrapper {
                width: 38px;
                height: 38px;
                font-size: 1rem;
            }
        }

        /* 📱 Small tablets: 2 columns */
        @media (min-width: 481px) and (max-width: 768px) {
            #stat {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 1rem !important;
            }
        }

        /* 💻 Tablets: 4 columns */
        @media (min-width: 769px) and (max-width: 1024px) {
            #stat {
                grid-template-columns: repeat(4, 1fr) !important;
                gap: 1rem !important;
            }
        }

        /* 🖥️ Desktop: 4 columns */
        @media (min-width: 1025px) {
            #stat {
                grid-template-columns: repeat(4, minmax(160px, auto)) !important;
                gap: 1.25rem !important;
            }
        }
   
        /* ============ PROFILE IMAGE ============ */
        .profile-wrapper {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .profile-ring {
            position: absolute;
            border-radius: 50%;
            border: 2px dashed rgba(99,102,241,0.4);
            animation: ringRotate 15s linear infinite;
        }

        .profile-ring-1 { width: 340px; height: 340px; }
        .profile-ring-2 {
            width: 380px; height: 380px;
            border-color: rgba(139,92,246,0.3);
            animation-direction: reverse;
            animation-duration: 20s;
        }

        @keyframes ringRotate {
            from { transform: rotate(0deg); }
            to   { transform: rotate(360deg); }
        }

        .profile-dot {
            position: absolute;
            width: 12px; height: 12px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            box-shadow: 0 0 10px rgba(99,102,241,0.6);
        }

        .profile-img-container {
            width: 280px; height: 280px;
            border-radius: 40% 60% 60% 40% / 40% 40% 60% 60%;
            overflow: hidden;
            position: relative;
            z-index: 2;
            animation: morphShape 8s ease-in-out infinite;
            border: 4px solid transparent;
            background:
                linear-gradient(white, white) padding-box,
                linear-gradient(135deg, #6366f1, #8b5cf6, #a855f7) border-box;
            box-shadow: 0 20px 60px rgba(99,102,241,0.3);
        }

        body.dark-mode .profile-img-container {
            background:
                linear-gradient(#0f172a, #0f172a) padding-box,
                linear-gradient(135deg, #6366f1, #8b5cf6, #a855f7) border-box;
        }

        @keyframes morphShape {
            0%,100% { border-radius: 40% 60% 60% 40% / 40% 40% 60% 60%; }
            25%      { border-radius: 60% 40% 40% 60% / 60% 60% 40% 40%; }
            50%      { border-radius: 50% 50% 60% 40% / 40% 60% 50% 50%; }
            75%      { border-radius: 40% 60% 40% 60% / 60% 40% 60% 40%; }
        }

        .profile-img-container img {
            width: 100%; height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .profile-img-container:hover img { transform: scale(1.08); }

        /* Floating tech icons */
        .tech-float {
            position: absolute;
            width: 48px; height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            z-index: 3;
            animation: techFloat 4s ease-in-out infinite;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            cursor: default;
            transition: transform 0.3s ease;
        }

        .tech-float:hover { transform: scale(1.2) !important; }

        body.light-mode .tech-float { background: white; }
        body.dark-mode .tech-float  { background: #1e293b; }

        .tech-float-1 { top: 10px;  left: 0;    animation-delay: 0s; }
        .tech-float-2 { top: 10px;  right: 0;   animation-delay: 1s; }
        .tech-float-3 { bottom: 40px; left: -10px; animation-delay: 2s; }
        .tech-float-4 { bottom: 40px; right: -10px; animation-delay: 3s; }

        @keyframes techFloat {
            0%, 100% { transform: translateY(0); }
            50%       { transform: translateY(-12px); }
        }

        /* ============ TESTIMONIAL CARD ============ */
        .testimonial-card {
            border-radius: 24px;
            padding: 1.75rem;
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4,0,0.2,1);
        }

        body.light-mode .testimonial-card {
            background: white;
            border: 1px solid #f1f5f9;
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
        }

        body.dark-mode .testimonial-card {
            background: #1e293b;
            border: 1px solid #334155;
            box-shadow: 0 8px 30px rgba(0,0,0,0.3);
        }

        .testimonial-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(99,102,241,0.05), rgba(139,92,246,0.05));
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .testimonial-card:hover::before { opacity: 1; }

        .testimonial-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 50px rgba(99,102,241,0.2);
        }

        .quote-icon {
            position: absolute;
            top: 1rem; right: 1.25rem;
            font-size: 4rem;
            color: rgba(99,102,241,0.1);
            font-family: Georgia, serif;
            line-height: 1;
        }

        .stars { color: #fbbf24; letter-spacing: 2px; }

        /* ============ SKILL BARS ============ */
        .skill-bar-track {
            height: 8px;
            border-radius: 50px;
            overflow: hidden;
            margin-top: 0.4rem;
        }

        body.light-mode .skill-bar-track { background: #f1f5f9; }
        body.dark-mode .skill-bar-track  { background: #334155; }

        .skill-bar-fill {
            height: 100%;
            border-radius: 50px;
            background: linear-gradient(90deg, #6366f1, #8b5cf6);
            width: 0%;
            transition: width 1.5s cubic-bezier(0.4,0,0.2,1);
            position: relative;
        }

        .skill-bar-fill::after {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: shimmer 2s ease infinite;
        }

        @keyframes shimmer {
            0%   { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        /* ============ SCROLL REVEAL ============ */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.8s cubic-bezier(0.4,0,0.2,1);
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .reveal-left {
            opacity: 0;
            transform: translateX(-40px);
            transition: all 0.8s cubic-bezier(0.4,0,0.2,1);
        }

        .reveal-left.visible {
            opacity: 1;
            transform: translateX(0);
        }

        .reveal-right {
            opacity: 0;
            transform: translateX(40px);
            transition: all 0.8s cubic-bezier(0.4,0,0.2,1);
        }

        .reveal-right.visible {
            opacity: 1;
            transform: translateX(0);
        }

        /* ============ FADE IN UP ============ */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .animate-1 { animation: fadeInUp 0.8s ease 0.1s forwards; opacity: 0; }
        .animate-2 { animation: fadeInUp 0.8s ease 0.3s forwards; opacity: 0; }
        .animate-3 { animation: fadeInUp 0.8s ease 0.5s forwards; opacity: 0; }
        .animate-4 { animation: fadeInUp 0.8s ease 0.7s forwards; opacity: 0; }
        .animate-5 { animation: fadeInUp 0.8s ease 0.9s forwards; opacity: 0; }

        /* ============ SCROLL INDICATOR ============ */
        .scroll-indicator {
            position: absolute;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.4rem;
            animation: fadeInUp 0.8s ease 1.2s forwards;
            opacity: 0;
        }

        .scroll-mouse {
            width: 24px; height: 38px;
            border-radius: 50px;
            position: relative;
        }

        body.light-mode .scroll-mouse { border: 2px solid #cbd5e1; }
        body.dark-mode .scroll-mouse  { border: 2px solid #475569; }

        .scroll-mouse::after {
            content: '';
            position: absolute;
            top: 6px; left: 50%;
            transform: translateX(-50%);
            width: 3px; height: 7px;
            border-radius: 50px;
            background: #6366f1;
            animation: scrollAnim 2s ease infinite;
        }

        @keyframes scrollAnim {
            0%   { opacity: 1; top: 6px; }
            100% { opacity: 0; top: 22px; }
        }

        .scroll-label {
            font-size: 0.65rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            font-weight: 500;
        }

        body.light-mode .scroll-label { color: #94a3b8; }
        body.dark-mode .scroll-label  { color: #64748b; }

        /* ============ SECTION HEADINGS ============ */
        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: #6366f1;
            margin-bottom: 0.75rem;
        }

        .section-label::before, .section-label::after {
            content: '';
            display: inline-block;
            width: 24px; height: 2px;
            background: linear-gradient(90deg, #6366f1, #8b5cf6);
            border-radius: 2px;
        }

        /* ============ PROGRESS BAR (top) ============ */
        .page-progress {
            position: fixed;
            top: 0; left: 0;
            height: 3px;
            background: linear-gradient(90deg, #6366f1, #8b5cf6, #a855f7);
            z-index: 9999;
            transition: width 0.1s ease;
            width: 0%;
        }

        /* ============ TOOLTIP ============ */
        [data-tooltip] {
            position: relative;
        }

        [data-tooltip]::after {
            content: attr(data-tooltip);
            position: absolute;
            bottom: 110%;
            left: 50%;
            transform: translateX(-50%);
            background: #1e293b;
            color: white;
            font-size: 0.75rem;
            padding: 0.35rem 0.75rem;
            border-radius: 8px;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s ease;
        }

        [data-tooltip]:hover::after { opacity: 1; }

        /* ============ CUSTOM SCROLLBAR ============ */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #6366f1, #8b5cf6);
            border-radius: 50px;
        }

        /* ============ SELECTION COLOR ============ */
        ::selection { background: rgba(99,102,241,0.3); color: inherit; }
    </style>
</head>

<body class="light-mode">


    <!-- Page Progress Bar -->
    <div class="page-progress" id="pageProgress"></div>

    <!-- Navbar -->
    <?php include 'includes/navbar.php'; ?>
    <!-- ===================== HERO SECTION ===================== -->
    <section class="hero-section" id="home">
        <!-- Background Blobs -->
        <div class="bg-blob bg-blob-1"></div>
        <div class="bg-blob bg-blob-2"></div>
        <div class="bg-blob bg-blob-3"></div>

        <div style="max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; width: 100%; position: relative; z-index: 1;">
            <!-- ===== HERO SECTION ===== -->
             <div class="hero-grid">
                <!-- ===== LEFT CONTENT ===== -->
                <div class="hero-left">

                    <!-- Status Badge -->
                    <div class="status-badge animate-1" style="width: fit-content;">
                        <div class="status-dot"></div>
                        Available for freelance work
                    </div>

                    <!-- Heading -->
                    <div class="hero-heading animate-2">
                        <p>Hello, I'm 👋</p>
                        <h1><span class="gradient-text">Samiullah</span></h1>
                        <h2>
                            Freelance
                            <span id="typingText" class="gradient-text"></span>
                            <span class="typing-cursor"></span>
                        </h2>
                    </div>

                    <!-- Description -->
                    <p class="hero-desc animate-3" id="heroDesc">
                        I build beautiful, high-performance web experiences that help
                        businesses grow. Turning ideas into elegant digital solutions.
                    </p>

                    <!-- CTA Buttons -->
                    <div class="hero-cta animate-4">
                        <a href="project.php" class="btn-primary">
                            <span>View My Work</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>

                    <!-- Social Links -->
                    <div class="social-links animate-5">
                        <span style="font-size: 0.8rem; color: #94a3b8; font-weight: 500;">
                            Follow me:
                        </span>

                        <?php
                        $socials = [
                            ['icon' => 'fab fa-github',     'url' => 'https://github.com/mehdiAzizi6367', 'label' => 'GitHub'],
                            ['icon' => 'fab fa-linkedin-in', 'url' => 'https://www.facebook.com/profile.php?id=100088910771928', 'label' => 'Facebook'],
                            ['icon' => 'fa-brands fa-whatsapp',    'url' => 'https://wa.me/93770216367', 'label' => 'Whatapp'],
                            ['icon' => 'fa-solid fa-briefcase',    'url' => 'https://www.fiverr.com/samiazizi6367', 'label' => 'Fiverr'],
                        ];

                        foreach ($socials as $s): ?>
                            <a href="<?= $s['url'] ?>" target="_blank"
                            class="social-link"
                            aria-label="<?= $s['label'] ?>"
                            data-tooltip="<?= $s['label'] ?>">
                                <i class="<?= $s['icon'] ?>"></i>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- ===== CENTER - PROFILE IMAGE ===== -->
                <div class="hero-center profile-wrapper">

                    <!-- Rotating Rings -->
                    <div class="profile-ring profile-ring-1">
                        <div class="profile-dot" style="top: -6px; left: 50%; transform: translateX(-50%);"></div>
                        <div class="profile-dot" style="bottom: -6px; left: 50%; transform: translateX(-50%);"></div>
                    </div>
                    <div class="profile-ring profile-ring-2">
                        <div class="profile-dot" style="
                            top: 50%; right: -6px;
                            transform: translateY(-50%);
                            background: linear-gradient(135deg, #a855f7, #8b5cf6);
                        "></div>
                    </div>

                    <!-- Floating Tech Icons -->
                    <div class="tech-float tech-float-1" data-tooltip="HTML5" style="color: #e34f26;">
                        <i class="fab fa-html5"></i>
                    </div>
                    <div class="tech-float tech-float-2" data-tooltip="CSS3" style="color: #264de4;">
                        <i class="fab fa-css3-alt"></i>
                    </div>
                    <div class="tech-float tech-float-3" data-tooltip="JavaScript" style="color: #f7df1e;">
                        <i class="fab fa-js-square"></i>
                    </div>
                    <div class="tech-float tech-float-4" data-tooltip="PHP" style="color: #8892be;">
                        <i class="fab fa-php"></i>
                    </div>

                    <!-- Profile Image -->
                    <div class="profile-img-container">
                        <img src="assets/images/samiullahAzizi.png"
                            alt="Samiullah Azizi - Web Developer"
                            onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 280 280%22><rect fill=%22%23f1f5f9%22 width=%22280%22 height=%22280%22/><circle cx=%22140%22 cy=%22100%22 r=%2260%22 fill=%22%23e2e8f0%22/><ellipse cx=%22140%22 cy=%22260%22 rx=%22100%22 ry=%2280%22 fill=%22%23e2e8f0%22/></svg>'">
                    </div>
                </div>

                <!-- ===== RIGHT CONTENT ===== -->
                <div class="hero-right">

                    <!-- Testimonial Card -->
                    <div class="testimonial-card reveal-right">
                        <div class="quote-icon">"</div>

                        <div class="stars" style="font-size: 0.85rem; margin-bottom: 0.75rem;">
                            ★★★★★
                        </div>

                        <p style="
                            font-size: 0.9rem;
                            line-height: 1.7;
                            margin-bottom: 1.25rem;
                            position: relative;
                            z-index: 1;
                        " id="reviewText">
                            "Exceptional work! Azizi delivered our project on time with
                            outstanding quality. A true professional who understands
                            client needs perfectly."
                        </p>

                        <!-- Client Info -->
                        <div style="display: flex; align-items: center; gap: 0.75rem;
                                    position: relative; z-index: 1; flex-wrap: wrap;">
                            <div style="position: relative; flex-shrink: 0;">
                                <img src="assets/images/Azizi log.png"
                                    class="client-avatar"
                                    alt="Client"
                                    onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 44 44%22><rect fill=%22%236366f1%22 width=%2244%22 height=%2244%22 rx=%2222%22/><text x=%2222%22 y=%2228%22 text-anchor=%22middle%22 fill=%22white%22 font-size=%2218%22 font-family=%22Poppins%22>S</text></svg>'">
                                <div class="online-dot"></div>
                            </div>

                            <div>
                                <p style="font-weight: 700; font-size: 0.9rem;" id="clientName">
                                    Samiullah Azizi
                                </p>
                                <p style="font-size: 0.75rem; color: #94a3b8;" id="clientRole">
                                    CEO, TechStart
                                </p>
                            </div>

                            <div class="verified-badge">Verified ✓</div>
                        </div>
                    </div>

                    <!-- Skills Card -->
                    <div class="reveal-right skills-card" id="skillsCard"
                        style="transition-delay: 0.1s;">
                        <div class="section-label" style="margin-bottom: 1rem;">Top Skills</div>

                        <?php
                        $skills = [
                            ['name' => 'HTML & CSS',  'level' => 95, 'icon' => '🎨'],
                            ['name' => 'JavaScript',  'level' => 85, 'icon' => '⚡'],
                            ['name' => 'PHP & MySQL', 'level' => 80, 'icon' => '🔧'],
                        ];

                        foreach ($skills as $i => $skill): ?>
                            <div style="margin-bottom: <?= $i < count($skills)-1 ? '1rem' : '0' ?>;"
                                class="skill-item">

                                <div style="display: flex; justify-content: space-between;
                                            align-items: center; margin-bottom: 0.35rem;">
                                    <span style="font-size: 0.85rem; font-weight: 600;
                                                display: flex; align-items: center; gap: 0.4rem;">
                                        <?= $skill['icon'] ?> <?= $skill['name'] ?>
                                    </span>
                                    <span style="font-size: 0.8rem; color: #6366f1; font-weight: 700;">
                                        <?= $skill['level'] ?>%
                                    </span>
                                </div>

                                <div class="skill-bar-track">
                                    <div class="skill-bar-fill"
                                        data-width="<?= $skill['level'] ?>">
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>
                
        
            <!-- ===== STATS ROW ===== -->
           <div id='stat' style="
                        display: grid;
                        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
                        gap: 1rem;
                        margin-top: 3.5rem;
                        padding: 0 1rem;
                        width: 100%;
                        box-sizing: border-box;
                    " class="reveal">   
                <?php
                $stats = [
                    ['value' => '3+',   'label' => 'Years Experience',  'icon' => 'fas fa-calendar-alt', 'color' => '#6366f1'],
                    ['value' => '10+',  'label' => 'Projects Completed','icon' => 'fas fa-code',          'color' => '#8b5cf6'],
                    ['value' => '30+',  'label' => 'Happy Clients',     'icon' => 'fas fa-smile',         'color' => '#a855f7'],
                    ['value' => '100%', 'label' => 'Client Satisfaction','icon' => 'fas fa-star',         'color' => '#f59e0b'],
                ];
                foreach ($stats as $stat):
                    $rawValue = rtrim($stat['value'], '+%');
                    $suffix   = str_replace($rawValue, '', $stat['value']);
                ?>
                    <div class="stat-card">

                        <!-- Icon -->
                        <div class="stat-icon-wrapper" style="color: <?= $stat['color'] ?>;">
                            <i class="<?= $stat['icon'] ?>"></i>
                        </div>

                        <!-- Counter Value -->
                        <div class="stat-value counter"
                            data-target="<?= $rawValue ?>"
                            data-suffix="<?= $suffix ?>">
                            0
                        </div>

                        <!-- Label -->
                        <p class="stat-label"><?= $stat['label'] ?></p>

                    </div>
                <?php endforeach; ?>

            </div>
            </div>

        <!-- Scroll Indicator -->
        <div class="scroll-indicator">
            <div class="scroll-mouse"></div>
            <span class="scroll-label">Scroll Down</span>
        </div>
    </section>

    <!-- ===================== SCRIPT ===================== -->
    <script src="assets/js/app.js"></script>

    <script>
        /* ===== THEME SYNC ===== */
        const saved = localStorage.getItem('theme') || 'light';
        document.body.className = saved + '-mode';
        syncSkillsCard();
        syncHeroDesc();

        function syncSkillsCard() {
            const card = document.getElementById('skillsCard');
            if (!card) return;
            if (document.body.classList.contains('dark-mode')) {
                card.style.background = '#1e293b';
                card.style.border = '1px solid #334155';
                card.style.boxShadow = '0 4px 20px rgba(0,0,0,0.3)';
            } else {
                card.style.background = 'white';
                card.style.border = '1px solid #f1f5f9';
                card.style.boxShadow = '0 4px 20px rgba(0,0,0,0.06)';
            }
        }

        function syncHeroDesc() {
            const desc = document.getElementById('heroDesc');
            if (!desc) return;
            desc.style.color = document.body.classList.contains('dark-mode') ? '#94a3b8' : '#64748b';
        }

        // Listen to theme changes from navbar
        const observer = new MutationObserver(() => { syncSkillsCard(); syncHeroDesc(); });
        observer.observe(document.body, { attributes: true, attributeFilter: ['class'] });

        /* ===== PAGE PROGRESS BAR ===== */
        window.addEventListener('scroll', () => {
            const scrollTop    = window.scrollY;
            const docHeight    = document.documentElement.scrollHeight - window.innerHeight;
            const progress     = (scrollTop / docHeight) * 100;
            document.getElementById('pageProgress').style.width = progress + '%';
        });

        /* ===== TYPING ANIMATION ===== */
        const roles   = ['Web Developer', 'UI/UX Designer', 'PHP Expert', 'Problem Solver'];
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
        const revealEls = document.querySelectorAll('.reveal, .reveal-left, .reveal-right');

        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.15 });

        revealEls.forEach(el => revealObserver.observe(el));

        /* ===== SKILL BAR ANIMATION ===== */
        const skillBars = document.querySelectorAll('.skill-bar-fill');

        const barObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const width = entry.target.getAttribute('data-width');
                    entry.target.style.width = width + '%';
                    barObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        skillBars.forEach(bar => barObserver.observe(bar));

        /* ===== COUNTER ANIMATION ===== */
        const counters = document.querySelectorAll('.counter');

        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const target = parseInt(entry.target.getAttribute('data-target'));
                    const suffix = entry.target.getAttribute('data-suffix') || '';
                    let count    = 0;
                    const step   = Math.ceil(target / 60);

                    const timer = setInterval(() => {
                        count += step;
                        if (count >= target) {
                            count = target;
                            clearInterval(timer);
                        }
                        entry.target.textContent = count + suffix;
                    }, 30);

                    counterObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        counters.forEach(c => counterObserver.observe(c));

        /* ===== CURSOR SPARKLE ===== */
        let sparkleThrottle;
        document.addEventListener('mousemove', e => {
            clearTimeout(sparkleThrottle);
            sparkleThrottle = setTimeout(() => createSparkle(e.clientX, e.clientY), 30);
        });

        function createSparkle(x, y) {
            const s    = document.createElement('div');
            const size = Math.random() * 5 + 2;

            s.style.cssText = `
                position: fixed;
                left: ${x}px; top: ${y}px;
                width: ${size}px; height: ${size}px;
                background: radial-gradient(circle, rgba(99,102,241,0.6), transparent);
                border-radius: 50%;
                pointer-events: none;
                z-index: 9998;
                transform: translate(-50%, -50%) scale(1);
                transition: all 0.8s ease;
            `;
            document.body.appendChild(s);
            requestAnimationFrame(() => {
                s.style.transform = `translate(${Math.random()*40-20}px, ${Math.random()*40-20}px) scale(0)`;
                s.style.opacity = '0';
            });
            setTimeout(() => s.remove(), 800);
        }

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