<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | Sami ullah Azizi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* ================================================
           BASE
        ================================================ */
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            transition: background 0.4s, color 0.4s;
        }

        body.light-mode { background: #f1f5f9; color: #1e293b; }
        body.dark-mode  { background: #0a0f1e; color: #e2e8f0; }

        /* ================================================
           SCROLLBAR
        ================================================ */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(#6366f1, #a855f7);
            border-radius: 99px;
        }

        /* ================================================
           PROGRESS BAR
        ================================================ */
        .page-progress {
            position: fixed;
            top: 0; left: 0;
            height: 3px; width: 0%;
            background: linear-gradient(90deg, #6366f1, #a855f7, #06b6d4);
            z-index: 9999;
            transition: width 0.1s;
            pointer-events: none;
        }

        /* ================================================
           GRADIENT TEXT
        ================================================ */
        .gradient-text {
            background: linear-gradient(135deg, #6366f1, #8b5cf6, #a855f7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* ================================================
           HERO
        ================================================ */
        .hero {
            position: relative;
            overflow: hidden;
            padding: 130px 1.5rem 60px;
            text-align: center;
        }

        .hero-bg {
            position: absolute;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .hero-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            animation: orbFloat 8s ease-in-out infinite;
        }

        @keyframes orbFloat {
            0%,100% { transform: translate(0,0) scale(1); }
            33% { transform: translate(20px,-15px) scale(1.05); }
            66% { transform: translate(-15px,10px) scale(0.95); }
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.4rem 1.1rem;
            border-radius: 99px;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 1.25rem;
            background: rgba(99,102,241,0.12);
            border: 1px solid rgba(99,102,241,0.25);
            color: #6366f1;
        }

        .hero-badge-dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            background: #22c55e;
            box-shadow: 0 0 6px #22c55e;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%,100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.6; transform: scale(0.85); }
        }

        .hero h1 {
            font-size: clamp(2rem, 6vw, 3.5rem);
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 1rem;
        }

        .hero p {
            font-size: clamp(0.875rem, 2vw, 1rem);
            color: #94a3b8;
            max-width: 500px;
            margin: 0 auto 2rem;
            line-height: 1.8;
        }

        /* Stats row */
        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 2rem;
            flex-wrap: wrap;
        }

        .hero-stat {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .hero-stat-num {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg,#6366f1,#a855f7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-stat-label {
            font-size: 0.72rem;
            color: #94a3b8;
            font-weight: 500;
        }

        /* ================================================
           MAIN LAYOUT
        ================================================ */
        .contact-main {
            max-width: 1150px;
            margin: 0 auto;
            padding: 0 1.5rem 5rem;
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 2rem;
            align-items: start;
        }

        /* ================================================
           CARDS
        ================================================ */
        .card {
            border-radius: 24px;
            padding: 2rem;
            position: relative;
            overflow: hidden;
            isolation: isolate;
            transition: box-shadow 0.3s;
        }

        body.light-mode .card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 16px rgba(0,0,0,0.05);
        }

        body.dark-mode .card {
            background: #111827;
            border: 1px solid #1f2937;
            box-shadow: 0 2px 16px rgba(0,0,0,0.3);
        }

        .card-accent {
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg,#6366f1,#8b5cf6,#a855f7);
            pointer-events: none;
        }

        /* ================================================
           SECTION LABEL
        ================================================ */
        .label {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #6366f1;
            margin-bottom: 0.6rem;
        }

        .label::before, .label::after {
            content: '';
            width: 18px; height: 2px;
            background: linear-gradient(90deg,#6366f1,#a855f7);
            border-radius: 2px;
        }

        /* ================================================
           QUICK CHIPS
        ================================================ */
        .chips {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .chip {
            padding: 0.35rem 0.85rem;
            border-radius: 99px;
            font-size: 0.75rem;
            font-weight: 500;
            cursor: pointer;
            border: 1.5px solid transparent;
            font-family: 'Poppins', sans-serif;
            transition: all 0.2s;
            touch-action: manipulation;
            -webkit-tap-highlight-color: transparent;
            /* Mobile fix */
            min-height: 36px;
            display: inline-flex;
            align-items: center;
        }

        body.light-mode .chip {
            background: #f1f5f9;
            color: #475569;
            border-color: #e2e8f0;
        }

        body.dark-mode .chip {
            background: #1e293b;
            color: #94a3b8;
            border-color: #334155;
        }

        .chip:hover, .chip.active {
            background: linear-gradient(135deg,#6366f1,#8b5cf6);
            color: white;
            border-color: transparent;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(99,102,241,0.3);
        }

        /* ================================================
           FORM FIELDS
        ================================================ */
        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .field { display: flex; flex-direction: column; }

        .field-label {
            font-size: 0.78rem;
            font-weight: 600;
            color: #6366f1;
            margin-bottom: 0.4rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .field-wrap {
            position: relative;
            z-index: 1;
        }

        .field-icon {
            position: absolute;
            left: 0.9rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 0.85rem;
            pointer-events: none;
            z-index: 2;
            transition: color 0.3s;
        }

        .field-icon-top {
            top: 1rem;
            transform: none;
        }

        .field-wrap:focus-within .field-icon {
            color: #6366f1;
        }

        /* THE KEY FIX - font-size: 16px prevents iOS zoom */
        .field-input,
        .field-select,
        .field-textarea {
            width: 100%;
            padding: 0.875rem 1rem 0.875rem 2.6rem;
            border-radius: 14px;
            font-size: 16px; /* ← iOS zoom fix */
            font-family: 'Poppins', sans-serif;
            outline: none;
            border: 2px solid transparent;
            transition: all 0.25s;
            /* Mobile tap fix */
            -webkit-tap-highlight-color: rgba(99,102,241,0.08);
            touch-action: manipulation;
            pointer-events: auto;
            position: relative;
            z-index: 2;
            min-height: 50px;
            appearance: none;
            -webkit-appearance: none;
        }

        body.light-mode .field-input,
        body.light-mode .field-select,
        body.light-mode .field-textarea {
            background: #f8fafc;
            border-color: #e2e8f0;
            color: #1e293b;
        }

        body.dark-mode .field-input,
        body.dark-mode .field-select,
        body.dark-mode .field-textarea {
            background: #0f172a;
            border-color: #1e293b;
            color: #e2e8f0;
        }

        .field-input::placeholder,
        .field-textarea::placeholder { color: #94a3b8; }

        .field-input:focus,
        .field-select:focus,
        .field-textarea:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99,102,241,0.1);
        }

        .field-input.error  { border-color: #ef4444; }
        .field-input.success{ border-color: #22c55e; }

        /* Select arrow */
        .field-select {
            cursor: pointer;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath fill='%2394a3b8' d='M1 1l5 5 5-5'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            padding-right: 2.5rem;
        }

        /* Textarea */
        .field-textarea {
            resize: vertical;
            min-height: 150px;
            line-height: 1.7;
            padding-top: 0.875rem;
        }

        /* Field error */
        .field-error {
            display: none;
            align-items: center;
            gap: 0.3rem;
            font-size: 0.72rem;
            color: #ef4444;
            margin-top: 0.3rem;
        }

        .field-error.show { display: flex; }

        /* ================================================
           BUDGET BUTTONS
        ================================================ */
        .budget-wrap {
            display: grid;
            grid-template-columns: repeat(4,1fr);
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .budget-btn {
            padding: 0.6rem 0.5rem;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            transition: all 0.2s;
            touch-action: manipulation;
            -webkit-tap-highlight-color: transparent;
            min-height: 46px;
            pointer-events: auto;
            position: relative;
            z-index: 2;
        }

        body.light-mode .budget-btn {
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            color: #64748b;
        }

        body.dark-mode .budget-btn {
            background: #0f172a;
            border: 2px solid #1e293b;
            color: #94a3b8;
        }

        .budget-btn:hover {
            border-color: #6366f1;
            color: #6366f1;
            transform: translateY(-2px);
        }

        .budget-btn.active {
            background: linear-gradient(135deg,#6366f1,#8b5cf6);
            border-color: transparent;
            color: white;
            box-shadow: 0 4px 14px rgba(99,102,241,0.4);
            transform: translateY(-2px);
        }

        /* ================================================
           CHAR COUNT
        ================================================ */
        .char-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 0.3rem;
        }

        #charCount {
            font-size: 0.7rem;
            color: #94a3b8;
            margin-left: auto;
        }

        /* ================================================
           SUBMIT BUTTON
        ================================================ */
        .submit-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg,#6366f1,#8b5cf6);
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 1rem;
            font-weight: 700;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            position: relative;
            overflow: hidden;
            z-index: 2;
            pointer-events: auto;
            touch-action: manipulation;
            min-height: 54px;
            transition: all 0.3s;
        }

        .submit-btn::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg,#8b5cf6,#a855f7);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .submit-btn:hover::after { opacity: 1; }
        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 32px rgba(99,102,241,0.5);
        }

        .submit-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        .submit-btn span,
        .submit-btn i { position: relative; z-index: 1; }

        /* ================================================
           SUCCESS BOX
        ================================================ */
        .success-box {
            display: none;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 2.5rem 1.5rem;
            gap: 1rem;
        }

        .success-box.show { display: flex; }

        .success-ring {
            width: 80px; height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg,
                rgba(34,197,94,0.15), rgba(16,185,129,0.08));
            border: 2px solid rgba(34,197,94,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: #22c55e;
            animation: popIn 0.5s cubic-bezier(0.34,1.56,0.64,1);
        }

        @keyframes popIn {
            from { transform: scale(0); opacity: 0; }
            to   { transform: scale(1); opacity: 1; }
        }

        .send-again-btn {
            padding: 0.75rem 2rem;
            background: linear-gradient(135deg,#6366f1,#8b5cf6);
            color: white;
            border: none;
            border-radius: 99px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s;
            touch-action: manipulation;
            min-height: 46px;
        }

        .send-again-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(99,102,241,0.4);
        }

        /* ================================================
           PRIVACY NOTE
        ================================================ */
        .privacy-note {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            font-size: 0.72rem;
            color: #94a3b8;
            margin-top: 0.75rem;
            text-align: center;
        }

        /* ================================================
           SIDEBAR CONTACT ITEMS
        ================================================ */
        .contact-item {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            padding: 0.875rem;
            border-radius: 14px;
            text-decoration: none;
            margin-bottom: 0.6rem;
            transition: all 0.25s;
            touch-action: manipulation;
        }

        body.light-mode .contact-item {
            background: #f8fafc;
            border: 1.5px solid #f1f5f9;
            color: #1e293b;
        }

        body.dark-mode .contact-item {
            background: #0f172a;
            border: 1.5px solid #1e293b;
            color: #e2e8f0;
        }

        .contact-item:hover {
            border-color: #6366f1;
            transform: translateX(5px);
            box-shadow: 0 4px 16px rgba(99,102,241,0.15);
        }

        .contact-item-icon {
            width: 42px; height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .contact-item-info { flex: 1; min-width: 0; }

        .contact-item-label {
            font-size: 0.68rem;
            color: #94a3b8;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .contact-item-value {
            font-size: 0.82rem;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .contact-item-arrow {
            color: #94a3b8;
            font-size: 0.72rem;
            flex-shrink: 0;
            transition: transform 0.2s;
        }

        .contact-item:hover .contact-item-arrow {
            transform: translateX(3px);
            color: #6366f1;
        }

        /* ================================================
           SOCIAL CARD
        ================================================ */
        .social-item {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            padding: 0.875rem;
            border-radius: 14px;
            text-decoration: none;
            margin-bottom: 0.6rem;
            transition: all 0.25s;
        }

        body.light-mode .social-item {
            background: #f8fafc;
            border: 1.5px solid #f1f5f9;
            color: #1e293b;
        }

        body.dark-mode .social-item {
            background: #0f172a;
            border: 1.5px solid #1e293b;
            color: #e2e8f0;
        }

        .social-item:hover {
            border-color: #6366f1;
            transform: translateX(5px);
            box-shadow: 0 4px 16px rgba(99,102,241,0.15);
        }

        .social-icon {
            width: 42px; height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            color: white;
            flex-shrink: 0;
        }

        /* ================================================
           RESPONSE BOX
        ================================================ */
        .response-box {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.1rem 1.25rem;
            border-radius: 16px;
            background: linear-gradient(135deg,
                rgba(99,102,241,0.08),
                rgba(168,85,247,0.06));
            border: 1px solid rgba(99,102,241,0.2);
        }

        .response-icon {
            width: 40px; height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg,#6366f1,#8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1rem;
            flex-shrink: 0;
        }

        /* ================================================
           SIDEBAR COLUMN
        ================================================ */
        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        /* ================================================
           💻 TABLET  ≤ 1024px
        ================================================ */
        @media (max-width: 1024px) {
            .contact-main {
                grid-template-columns: 1fr 340px;
                gap: 1.5rem;
            }
        }

        /* ================================================
           📱 TABLET  ≤ 900px
        ================================================ */
        @media (max-width: 900px) {
            .contact-main {
                grid-template-columns: 1fr;
                padding-bottom: 3rem;
            }

            .sidebar {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 1.25rem;
            }

            .response-box {
                grid-column: 1 / -1;
            }
        }

        /* ================================================
           📱 MOBILE  ≤ 768px
        ================================================ */
        @media (max-width: 768px) {

            .hero { padding: 110px 1rem 40px; }

            .hero-stats { gap: 1.25rem; }

            .contact-main {
                padding: 0 1rem 2.5rem;
                gap: 1.25rem;
            }

            .card { padding: 1.5rem; }

            .form-grid-2 {
                grid-template-columns: 1fr;
                gap: 0.75rem;
            }

            .budget-wrap {
                grid-template-columns: repeat(2,1fr);
            }

            .sidebar {
                display: flex;
                flex-direction: column;
                gap: 1rem;
            }

            .chips { gap: 0.35rem; }

            .chip {
                font-size: 0.72rem;
                padding: 0.3rem 0.7rem;
            }
        }

        /* ================================================
           📱 SMALL  ≤ 480px
        ================================================ */
        @media (max-width: 480px) {

            .hero { padding: 100px 0.75rem 35px; }

            .hero h1 { font-size: 1.8rem; }

            .contact-main { padding: 0 0.75rem 2rem; }

            .card {
                padding: 1.25rem;
                border-radius: 18px;
            }

            .form-grid-2 { grid-template-columns: 1fr; }

            .budget-wrap { grid-template-columns: repeat(2,1fr); }

            .budget-btn { font-size: 0.75rem; }

            .chip {
                font-size: 0.7rem;
                padding: 0.28rem 0.6rem;
            }

            .contact-item-arrow,
            .social-item i.fa-external-link-alt {
                display: none;
            }

            .contact-item-icon,
            .social-icon {
                width: 36px;
                height: 36px;
                font-size: 0.9rem;
            }

            .submit-btn { font-size: 0.9rem; }

            #charCount { font-size: 0.68rem; }
        }

        /* ================================================
           📱 EXTRA SMALL  ≤ 360px
        ================================================ */
        @media (max-width: 360px) {

            .hero h1 { font-size: 1.6rem; }

            .card { padding: 1rem; }

            .budget-wrap { grid-template-columns: repeat(2,1fr); }

            .chip { font-size: 0.68rem; }

            .hero-stats { gap: 1rem; }

            .hero-stat-num { font-size: 1.2rem; }
        }
    </style>
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<div class="page-progress" id="pageProgress"></div>

<!-- ══════════════════════════════════════
     HERO
══════════════════════════════════════ -->
<section class="hero">
    <div class="hero-bg">
        <div class="hero-orb" style="
            width:500px; height:500px;
            background:rgba(99,102,241,0.15);
            top:-200px; right:-100px;"></div>
        <div class="hero-orb" style="
            width:350px; height:350px;
            background:rgba(168,85,247,0.12);
            bottom:-100px; left:-80px;
            animation-delay:4s;"></div>
        <div class="hero-orb" style="
            width:200px; height:200px;
            background:rgba(6,182,212,0.08);
            top:50%; left:50%;
            animation-delay:2s;"></div>
    </div>

    <div style="position:relative; z-index:1;">
        <div class="hero-badge">
            <div class="hero-badge-dot"></div>
            Available for Projects
        </div>

        <h1>
            Let's Build Something
            <span class="gradient-text">Amazing</span> 🚀
        </h1>

        <p>
            Have a project in mind? I'd love to hear about it.
            Send me a message and I'll get back to you within 2 hours!
        </p>

        <div class="hero-stats">
            <div class="hero-stat">
                <span class="hero-stat-num">2hrs</span>
                <span class="hero-stat-label">Response Time</span>
            </div>
            <div class="hero-stat">
                <span class="hero-stat-num">50+</span>
                <span class="hero-stat-label">Projects Done</span>
            </div>
            <div class="hero-stat">
                <span class="hero-stat-num">100%</span>
                <span class="hero-stat-label">Satisfaction</span>
            </div>
            <div class="hero-stat">
                <span class="hero-stat-num">3+</span>
                <span class="hero-stat-label">Years Exp.</span>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════
     MAIN GRID
══════════════════════════════════════ -->
<div class="contact-main">

    <!-- ══ FORM CARD ══ -->
    <div class="card">
        <div class="card-accent"></div>

        <!-- Header -->
        <div style="margin-bottom:1.5rem;">
            <div class="label">Send Message</div>
            <h2 style="font-size:clamp(1.2rem,3vw,1.5rem);
                        font-weight:800; margin-top:0.35rem;">
                Drop Me a
                <span class="gradient-text">Message 💬</span>
            </h2>
            <p style="font-size:0.82rem; color:#94a3b8;
                       margin-top:0.4rem; line-height:1.6;">
                Fill out the form below and I'll respond within 2 hours.
            </p>
        </div>

        <!-- Quick Chips -->
        <p style="font-size:0.72rem; color:#94a3b8;
                   font-weight:600; margin-bottom:0.5rem;
                   text-transform:uppercase; letter-spacing:0.08em;">
            Quick Start:
        </p>
        <div class="chips">
            <?php
            $chips = [
                '👋 Just saying hi!',
                '💼 I have a project',
                '🤝 Let\'s collaborate',
                '💰 Rates?',
                '⚡ Urgent',
            ];
            foreach ($chips as $chip): ?>
                <button type="button"
                        class="chip"
                        onclick="useChip(this,'<?= addslashes($chip) ?>')">
                    <?= $chip ?>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Success State -->
        <div class="success-box" id="successBox">
            <div class="success-ring">
                <i class="fas fa-check"></i>
            </div>
            <h3 style="font-size:1.3rem; font-weight:800;
                        color:#22c55e;">
                Message Sent! 🎉
            </h3>
            <p style="font-size:0.85rem; color:#94a3b8;
                       max-width:300px; line-height:1.7;">
                Thank you! I'll review your message and reply
                within 2 hours.
            </p>
            <button class="send-again-btn" onclick="resetForm()">
                <i class="fas fa-redo" style="margin-right:0.4rem;"></i>
                Send Another Message
            </button>
        </div>

        <!-- ══ FORM ══ -->
        <form id="contactForm" novalidate>

            <!-- Honeypot -->
            <input type="text" name="website"
                   style="display:none;" tabindex="-1"
                   autocomplete="off">

            <!-- Row 1: Name + Email -->
            <div class="form-grid-2">

                <!-- Name -->
                <div class="field">
                    <label class="field-label" for="name">
                        <i class="fas fa-user"></i> Full Name *
                    </label>
                    <div class="field-wrap">
                        <i class="fas fa-user field-icon"></i>
                        <input type="text"
                               id="name" name="name"
                               class="field-input"
                               placeholder="Your full name"
                               maxlength="100"
                               autocomplete="name">
                    </div>
                    <div class="field-error" id="nameError">
                        <i class="fas fa-exclamation-circle"></i>
                        Name is required.
                    </div>
                </div>

                <!-- Email -->
                <div class="field">
                    <label class="field-label" for="email">
                        <i class="fas fa-envelope"></i> Email *
                    </label>
                    <div class="field-wrap">
                        <i class="fas fa-envelope field-icon"></i>
                        <input type="email"
                               id="email" name="email"
                               class="field-input"
                               placeholder="your@email.com"
                               autocomplete="email">
                    </div>
                    <div class="field-error" id="emailError">
                        <i class="fas fa-exclamation-circle"></i>
                        Valid email required.
                    </div>
                </div>
            </div>

            <!-- Row 2: Phone + Subject -->
            <div class="form-grid-2">

                <!-- Phone -->
                <div class="field">
                    <label class="field-label" for="phone">
                        <i class="fab fa-whatsapp"></i>
                        Phone / WhatsApp
                    </label>
                    <div class="field-wrap">
                        <i class="fas fa-phone field-icon"></i>
                        <input type="tel"
                               id="phone" name="phone"
                               class="field-input"
                               placeholder="+93 xxx xxx xxxx"
                               maxlength="30"
                               autocomplete="tel">
                    </div>
                </div>

                <!-- Subject -->
                <div class="field">
                    <label class="field-label" for="subject">
                        <i class="fas fa-tag"></i> Subject *
                    </label>
                    <div class="field-wrap">
                        <i class="fas fa-tag field-icon"></i>
                        <select id="subject" name="subject"
                                class="field-select">
                            <option value="">Select a topic...</option>
                            <option value="Web Development">🌐 Web Development</option>
                            <option value="UI/UX Design">🎨 UI/UX Design</option>
                            <option value="PHP Backend">⚙️ PHP / Backend</option>
                            <option value="React.js">⚛️ React.js</option>
                            <option value="Freelance Project">💼 Freelance Project</option>
                            <option value="Collaboration">🤝 Collaboration</option>
                            <option value="Other">💬 Other</option>
                        </select>
                    </div>
                    <div class="field-error" id="subjectError">
                        <i class="fas fa-exclamation-circle"></i>
                        Please select a subject.
                    </div>
                </div>
            </div>

            <!-- Budget -->
            <div style="margin-bottom:1rem;">
                <label class="field-label">
                    <i class="fas fa-dollar-sign"></i>
                    Project Budget
                </label>
                <div class="budget-wrap">
                    <?php
                    $budgets = ['< $500','$500–1K','$1K–5K','$5K+'];
                    foreach ($budgets as $b): ?>
                        <button type="button"
                                class="budget-btn"
                                data-budget="<?= $b ?>"
                                onclick="selectBudget(this)">
                            <?= $b ?>
                        </button>
                    <?php endforeach; ?>
                </div>
                <input type="hidden" name="budget" id="budgetInput">
            </div>

            <!-- Message -->
            <div style="margin-bottom:1.25rem;">
                <label class="field-label" for="message">
                    <i class="fas fa-comment-dots"></i>
                    Your Message *
                </label>
                <div class="field-wrap">
                    <i class="fas fa-comment-dots field-icon
                               field-icon-top"></i>
                    <textarea id="message" name="message"
                              class="field-textarea"
                              placeholder="Tell me about your project, goals, timeline..."
                              maxlength="1000"
                              oninput="updateCharCount(this)">
                    </textarea>
                </div>
                <div class="char-row">
                    <div class="field-error" id="messageError">
                        <i class="fas fa-exclamation-circle"></i>
                        Message required (min 10 chars).
                    </div>
                    <span id="charCount">0 / 1000</span>
                </div>
            </div>

            <!-- Submit -->
            <button type="submit"
                    class="submit-btn"
                    id="submitBtn">
                <i class="fas fa-paper-plane"></i>
                <span>Send Message</span>
            </button>

            <p class="privacy-note">
                <i class="fas fa-lock"
                   style="color:#6366f1; font-size:0.65rem;"></i>
                Your info is private and never shared.
            </p>
        </form>
    </div>

    <!-- ══ SIDEBAR ══ -->
    <div class="sidebar">

        <!-- Direct Contact -->
        <div class="card">
            <div class="card-accent"></div>
            <div class="label" style="margin-bottom:1.25rem;">
                Direct Contact
            </div>

            <?php
            $contacts = [
                [
                    'href'  => 'mailto:samiaziziazizi6367@gmail.com',
                    'icon'  => 'fas fa-envelope',
                    'label' => 'Primary Email',
                    'value' => 'samiaziziazizi6367@gmail.com',
                    'bg'    => 'rgba(99,102,241,0.12)',
                    'color' => '#6366f1',
                ],
                [
                    'href'  => 'mailto:ahmadaziziazizi6367@gmail.com',
                    'icon'  => 'fas fa-envelope-open',
                    'label' => 'Secondary Email',
                    'value' => 'ahmadaziziazizi6367@gmail.com',
                    'bg'    => 'rgba(168,85,247,0.12)',
                    'color' => '#a855f7',
                ],
                [
                    'href'  => 'https://wa.me/93770216367',
                    'icon'  => 'fab fa-whatsapp',
                    'label' => 'WhatsApp',
                    'value' => '+93 770 216 367',
                    'bg'    => 'rgba(34,197,94,0.12)',
                    'color' => '#22c55e',
                ],
                [
                    'href'  => 'https://wa.me/93731777395',
                    'icon'  => 'fab fa-whatsapp',
                    'label' => 'WhatsApp Alt',
                    'value' => '+93 731 777 395',
                    'bg'    => 'rgba(16,185,129,0.12)',
                    'color' => '#10b981',
                ],
            ];
            foreach ($contacts as $c): ?>
                <a href="<?= $c['href'] ?>"
                   target="_blank"
                   class="contact-item">
                    <div class="contact-item-icon"
                         style="background:<?= $c['bg'] ?>;
                                color:<?= $c['color'] ?>;">
                        <i class="<?= $c['icon'] ?>"></i>
                    </div>
                    <div class="contact-item-info">
                        <div class="contact-item-label">
                            <?= $c['label'] ?>
                        </div>
                        <div class="contact-item-value">
                            <?= $c['value'] ?>
                        </div>
                    </div>
                    <i class="fas fa-arrow-right contact-item-arrow"></i>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Social Media -->
        <div class="card">
            <div class="card-accent"></div>
            <div class="label" style="margin-bottom:1.25rem;">
                Social Media
            </div>

            <?php
            $socials = [
                [
                    'href' => 'https://github.com/mehdiAzizi6367',
                    'icon' => 'fab fa-github',
                    'name' => 'GitHub',
                    'user' => '@mehdiAzizi6367',
                    'bg'   => 'linear-gradient(135deg,#24292e,#40484f)',
                ],
                [
                    'href' => 'https://www.facebook.com/profile.php?id=100088910771928',
                    'icon' => 'fab fa-facebook-f',
                    'name' => 'Facebook',
                    'user' => 'Sami ullah Azizi',
                    'bg'   => 'linear-gradient(135deg,#1877f2,#0c5fcb)',
                ],
            ];
            foreach ($socials as $s): ?>
                <a href="<?= $s['href'] ?>"
                   target="_blank"
                   class="social-item">
                    <div class="social-icon"
                         style="background:<?= $s['bg'] ?>;">
                        <i class="<?= $s['icon'] ?>"></i>
                    </div>
                    <div>
                        <div style="font-size:0.9rem; font-weight:700;">
                            <?= $s['name'] ?>
                        </div>
                        <div style="font-size:0.75rem; color:#6366f1;
                                    font-weight:500;">
                            <?= $s['user'] ?>
                        </div>
                    </div>
                    <i class="fas fa-external-link-alt"
                       style="color:#94a3b8; font-size:0.72rem;
                               margin-left:auto;"></i>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Response Time -->
        <div class="response-box">
            <div class="response-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div>
                <p style="font-size:0.82rem; font-weight:700;
                           color:#6366f1; margin-bottom:0.2rem;">
                    Fast Response Time
                </p>
                <p style="font-size:0.75rem; color:#94a3b8;">
                    Usually within
                    <strong style="color:#e2e8f0;">2 hours</strong>
                    ⚡
                </p>
            </div>
        </div>

    </div>
</div>

<script src="assets/js/app.js"></script>
<script>
    /* ── Theme ── */
    const saved = localStorage.getItem('theme') || 'light';
    document.body.className = saved + '-mode';

    /* ── Progress bar ── */
    window.addEventListener('scroll', () => {
        const s = window.scrollY;
        const h = document.documentElement.scrollHeight - window.innerHeight;
        document.getElementById('pageProgress').style.width =
            (h > 0 ? (s / h * 100) : 0) + '%';
    });

    /* ── Char counter ── */
    function updateCharCount(el) {
        const len = el.value.length;
        const counter = document.getElementById('charCount');
        counter.textContent = len + ' / 1000';
        counter.style.color = len > 950
            ? '#ef4444'
            : len > 800
                ? '#f59e0b'
                : '#94a3b8';
    }

    /* ── Budget select ── */
    function selectBudget(btn) {
        document.querySelectorAll('.budget-btn')
            .forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('budgetInput').value = btn.dataset.budget;
    }

    /* ── Quick chip ── */
    function useChip(btn, text) {
        const msg = document.getElementById('message');
        msg.value = text + ' ';
        updateCharCount(msg);
        document.querySelectorAll('.chip')
            .forEach(c => c.classList.remove('active'));
        btn.classList.add('active');
        msg.focus();
    }

    /* ── Reset form ── */
    function resetForm() {
        const form = document.getElementById('contactForm');
        form.reset();
        form.style.display = '';
        document.getElementById('successBox').classList.remove('show');
        document.querySelectorAll('.budget-btn')
            .forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.chip')
            .forEach(c => c.classList.remove('active'));
        document.getElementById('budgetInput').value = '';
        document.getElementById('charCount').textContent = '0 / 1000';
    }

    /* ── Validation ── */
    function setError(inputId, errorId, hasError) {
        const input = document.getElementById(inputId);
        const error = document.getElementById(errorId);
        if (hasError) {
            input.classList.add('error');
            input.classList.remove('success');
            error.classList.add('show');
        } else {
            input.classList.remove('error');
            input.classList.add('success');
            error.classList.remove('show');
        }
    }

    /* ── Form submit ── */
    document.getElementById('contactForm')
        .addEventListener('submit', async function(e) {
            e.preventDefault();

            /* Honeypot */
            if (this.querySelector('[name="website"]').value) return;

            /* Values */
            const name    = document.getElementById('name').value.trim();
            const email   = document.getElementById('email').value.trim();
            const subject = document.getElementById('subject').value;
            const message = document.getElementById('message').value.trim();
            const emailReg = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            /* Validate */
            let valid = true;

            setError('name',    'nameError',    name.length < 2);
            if (name.length < 2) valid = false;

            setError('email',   'emailError',   !emailReg.test(email));
            if (!emailReg.test(email)) valid = false;

            setError('subject', 'subjectError', !subject);
            if (!subject) valid = false;

            setError('message', 'messageError', message.length < 10);
            if (message.length < 10) valid = false;

            if (!valid) return;

            /* Loading */
            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.innerHTML = `
                <i class="fas fa-spinner fa-spin"></i>
                <span>Sending...</span>`;

            try {
                const res = await fetch('includes/send_mail.php', {
                    method: 'POST',
                    body: new FormData(this)
                });

                const raw = await res.text();
                let result;

                try {
                    result = JSON.parse(raw);
                } catch {
                    throw new Error('Invalid server response');
                }

                if (result.success) {
                    this.style.display = 'none';
                    document.getElementById('successBox')
                        .classList.add('show');
                } else {
                    throw new Error(result.message || 'Something went wrong');
                }

            } catch (err) {
                alert('Error: ' + err.message);
            } finally {
                if (!document.getElementById('successBox')
                        .classList.contains('show')) {
                    btn.disabled = false;
                    btn.innerHTML = `
                        <i class="fas fa-paper-plane"></i>
                        <span>Send Message</span>`;
                }
            }
        });
</script>
</body>
</html>