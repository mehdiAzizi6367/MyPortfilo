<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | Azizi Samim - Web Developer</title>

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
        .contact-hero {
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
            top: 50%; left: 50%;
            animation-delay: 5s;
        }

        @keyframes blobFloat {
            0%,100% { transform: translate(0,0) scale(1); }
            33%  { transform: translate(30px,-20px) scale(1.05); }
            66%  { transform: translate(-20px,15px) scale(0.95); }
        }

        body.light-mode .contact-hero::before {
            content: '';
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(99,102,241,0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(99,102,241,0.05) 1px, transparent 1px);
            background-size: 60px 60px;
        }

        body.dark-mode .contact-hero::before {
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

        /* ===== GLASS CARD ===== */
        .glass-card {
            border-radius: 24px;
            padding: 2rem;
            transition: all 0.4s cubic-bezier(0.4,0,0.2,1);
            position: relative;
            overflow: hidden;
        }

        body.light-mode .glass-card {
            background: white;
            border: 1px solid #f1f5f9;
            box-shadow: 0 4px 24px rgba(0,0,0,0.07);
        }

        body.dark-mode .glass-card {
            background: #1e293b;
            border: 1px solid #334155;
            box-shadow: 0 4px 24px rgba(0,0,0,0.28);
        }

        .glass-card-top {
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, #6366f1, #8b5cf6);
            border-radius: 24px 24px 0 0;
        }

        /* ===== CONTACT INFO CARD ===== */
        .contact-info-card {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.1rem 1.25rem;
            border-radius: 16px;
            transition: all 0.35s cubic-bezier(0.4,0,0.2,1);
            text-decoration: none;
            margin-bottom: 0.75rem;
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        body.light-mode .contact-info-card {
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            color: #1e293b;
        }

        body.dark-mode .contact-info-card {
            background: #0f172a;
            border: 1px solid #1e293b;
            color: #e2e8f0;
        }

        .contact-info-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg,
                rgba(99,102,241,0.08), rgba(139,92,246,0.08));
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .contact-info-card:hover::before { opacity: 1; }

        .contact-info-card:hover {
            border-color: #6366f1;
            transform: translateX(6px);
            box-shadow: 0 6px 24px rgba(99,102,241,0.18);
        }

        .contact-icon-wrap {
            width: 48px; height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
        }

        .contact-info-card:hover .contact-icon-wrap {
            transform: scale(1.12) rotate(-5deg);
        }

        /* ===== SOCIAL CARD ===== */
        .social-card {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 1.25rem;
            border-radius: 16px;
            text-decoration: none;
            transition: all 0.35s cubic-bezier(0.4,0,0.2,1);
            margin-bottom: 0.75rem;
            position: relative;
            overflow: hidden;
        }

        body.light-mode .social-card {
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            color: #1e293b;
        }

        body.dark-mode .social-card {
            background: #0f172a;
            border: 1px solid #1e293b;
            color: #e2e8f0;
        }

        .social-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 28px rgba(99,102,241,0.2);
        }

        /* ===== FORM INPUTS ===== */
        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #6366f1;
            letter-spacing: 0.03em;
        }

        .form-input {
            width: 100%;
            padding: 0.85rem 1.1rem;
            border-radius: 14px;
            font-size: 0.9rem;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
            outline: none;
        }

        body.light-mode .form-input {
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            color: #1e293b;
        }

        body.dark-mode .form-input {
            background: #0f172a;
            border: 1.5px solid #334155;
            color: #e2e8f0;
        }

        .form-input::placeholder {
            color: #94a3b8;
            font-family: 'Poppins', sans-serif;
        }

        .form-input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99,102,241,0.12);
        }

        body.light-mode .form-input:focus { background: white; }
        body.dark-mode  .form-input:focus { background: #1e293b; }

        .form-input.error { border-color: #ef4444; box-shadow: 0 0 0 4px rgba(239,68,68,0.1); }
        .form-input.success { border-color: #22c55e; box-shadow: 0 0 0 4px rgba(34,197,94,0.1); }

        textarea.form-input {
            resize: vertical;
            min-height: 140px;
        }

        .form-error {
            font-size: 0.75rem;
            color: #ef4444;
            margin-top: 0.3rem;
            display: none;
            align-items: center;
            gap: 0.3rem;
        }

        .form-error.show { display: flex; }

        /* ===== INPUT WITH ICON ===== */
        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 0.85rem;
            transition: color 0.3s ease;
            pointer-events: none;
        }

        .input-icon-textarea {
            top: 1rem;
            transform: none;
        }

        .form-input.has-icon { padding-left: 2.75rem; }

        .input-wrapper:focus-within .input-icon { color: #6366f1; }

        /* ===== SUBMIT BUTTON ===== */
        .submit-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 0.95rem;
            font-weight: 700;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            position: relative;
            overflow: hidden;
        }

        .submit-btn::before {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(135deg, #8b5cf6, #a855f7);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .submit-btn:hover::before { opacity: 1; }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 32px rgba(99,102,241,0.5);
        }

        .submit-btn:active { transform: translateY(0); }
        .submit-btn span, .submit-btn i { position: relative; z-index: 1; }

        .submit-btn.loading {
            pointer-events: none;
            opacity: 0.85;
        }

        /* ===== STATUS BADGE ===== */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.45rem 1.1rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        body.light-mode .status-badge {
            background: rgba(34,197,94,0.1);
            border: 1px solid rgba(34,197,94,0.2);
            color: #16a34a;
        }

        body.dark-mode .status-badge {
            background: rgba(34,197,94,0.12);
            border: 1px solid rgba(34,197,94,0.25);
            color: #4ade80;
        }

        .status-dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            background: #22c55e;
            animation: pulseDot 2s ease infinite;
        }

        @keyframes pulseDot {
            0%,100% { box-shadow: 0 0 0 0 rgba(34,197,94,0.5); }
            50%      { box-shadow: 0 0 0 5px rgba(34,197,94,0); }
        }

        /* ===== SUCCESS MESSAGE ===== */
        .success-msg {
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2.5rem;
            text-align: center;
            gap: 1rem;
        }

        .success-msg.show { display: flex; }

        .success-icon {
            width: 70px; height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg,
                rgba(34,197,94,0.15), rgba(16,185,129,0.15));
            border: 2px solid rgba(34,197,94,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: #22c55e;
            animation: successPop 0.5s cubic-bezier(0.34,1.56,0.64,1) forwards;
        }

        @keyframes successPop {
            from { transform: scale(0); opacity: 0; }
            to   { transform: scale(1); opacity: 1; }
        }

        /* ===== QUICK REPLY CHIP ===== */
        .quick-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.45rem 0.9rem;
            border-radius: 50px;
            font-size: 0.78rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            font-family: 'Poppins', sans-serif;
        }

        body.light-mode .quick-chip {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
        }

        body.dark-mode .quick-chip {
            background: #334155;
            color: #94a3b8;
            border: 1px solid #475569;
        }

        .quick-chip:hover {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            border-color: transparent;
            transform: translateY(-2px);
            box-shadow: 0 4px 14px rgba(99,102,241,0.35);
        }

        /* ===== MAP CARD ===== */
        .map-card {
            border-radius: 20px;
            overflow: hidden;
            position: relative;
            aspect-ratio: 16/7;
            transition: all 0.3s ease;
        }

        .map-card:hover {
            box-shadow: 0 12px 35px rgba(99,102,241,0.2);
            transform: translateY(-4px);
        }

        .map-placeholder {
            width: 100%; height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 1rem;
            position: relative;
            overflow: hidden;
        }

        body.light-mode .map-placeholder {
            background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
        }

        body.dark-mode .map-placeholder {
            background: linear-gradient(135deg, #1e293b, #0f172a);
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

        /* ===== FAQ ACCORDION ===== */
        .faq-item {
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 0.75rem;
            transition: all 0.3s ease;
        }

        body.light-mode .faq-item {
            border: 1px solid #f1f5f9;
            background: #f8fafc;
        }

        body.dark-mode .faq-item {
            border: 1px solid #334155;
            background: #0f172a;
        }

        .faq-item.open {
            border-color: #6366f1;
            box-shadow: 0 4px 16px rgba(99,102,241,0.12);
        }

        .faq-header {
            padding: 1rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            font-size: 0.88rem;
            font-weight: 600;
            transition: color 0.3s ease;
            gap: 1rem;
        }

        .faq-item.open .faq-header { color: #6366f1; }

        .faq-icon {
            width: 28px; height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: all 0.4s ease;
            font-size: 0.75rem;
        }

        body.light-mode .faq-icon {
            background: #e2e8f0;
            color: #475569;
        }

        body.dark-mode .faq-icon {
            background: #334155;
            color: #94a3b8;
        }

        .faq-item.open .faq-icon {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            transform: rotate(45deg);
        }

        .faq-body {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s cubic-bezier(0.4,0,0.2,1);
        }

        .faq-body.open { max-height: 200px; }

        .faq-content {
            padding: 0 1.25rem 1rem;
            font-size: 0.84rem;
            line-height: 1.75;
        }

        body.light-mode .faq-content { color: #64748b; }
        body.dark-mode  .faq-content { color: #94a3b8; }

        /* ===== CUSTOM SCROLLBAR ===== */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #6366f1, #8b5cf6);
            border-radius: 50px;
        }

        ::selection { background: rgba(99,102,241,0.25); }

        /* ===== FLOATING ELEMENTS ===== */
        @keyframes floatUpDown {
            0%,100% { transform: translateY(0); }
            50%      { transform: translateY(-10px); }
        }

        /* ===== CHAR COUNTER ===== */
        .char-counter {
            font-size: 0.72rem;
            text-align: right;
            margin-top: 0.3rem;
            transition: color 0.3s ease;
        }

        body.light-mode .char-counter { color: #94a3b8; }
        body.dark-mode  .char-counter { color: #64748b; }
        .char-counter.warn { color: #f59e0b; }
        .char-counter.limit { color: #ef4444; }

        /* ===== RESPONSE TIME BADGE ===== */
        .response-badge {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1rem;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        body.light-mode .response-badge {
            background: rgba(99,102,241,0.08);
            border: 1px solid rgba(99,102,241,0.15);
            color: #6366f1;
        }

        body.dark-mode .response-badge {
            background: rgba(99,102,241,0.12);
            border: 1px solid rgba(99,102,241,0.2);
            color: #a5b4fc;
        }
    </style>
</head>

<body class="light-mode">

    <!-- Progress Bar -->
    <div class="page-progress" id="pageProgress"></div>

    <!-- Navbar -->
    <?php include 'includes/navbar.php'; ?>

    <!-- =================== HERO BANNER =================== -->
    <section class="contact-hero">
        <div class="bg-blob bg-blob-1"></div>
        <div class="bg-blob bg-blob-2"></div>
        <div class="bg-blob bg-blob-3"></div>

        <div style="text-align: center; position: relative; z-index: 1; padding: 0 1.5rem;">
            <nav class="breadcrumb">
                <a href="index.php">
                    <i class="fas fa-home" style="font-size:0.75rem;"></i> Home
                </a>
                <span>/</span>
                <span class="current">Contact</span>
            </nav>

            <div class="section-label" style="justify-content: center;">
                Get In Touch
            </div>

            <h1 style="font-size: 3rem; font-weight: 800; line-height: 1.15; margin-bottom: 1rem;">
                Let's <span class="gradient-text">Work Together</span>
            </h1>

            <p style="font-size: 1rem; max-width: 500px; margin: 0 auto 1.5rem; line-height: 1.8;"
               id="heroSub">
                Have a project in mind or want to collaborate? I'd love to hear 
                from you. Send me a message and I'll get back to you ASAP!
            </p>

            <div class="status-badge" style="margin: 0 auto; width: fit-content;">
                <div class="status-dot"></div>
                Available for new projects
            </div>
        </div>
    </section>

    <!-- =================== MAIN CONTENT =================== -->
    <main style="max-width: 1200px; margin: 0 auto; padding: 3.5rem 1.5rem 5rem;">

        <!-- ===== ROW 1: CONTACT INFO + FORM ===== -->
        <div style="display: grid; grid-template-columns: 380px 1fr; gap: 2rem; margin-bottom: 2rem; align-items: start;">

            <!-- LEFT COLUMN -->
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">

                <!-- Contact Info Card -->
                <div class="glass-card reveal-left">
                    <div class="glass-card-top"></div>

                    <div class="section-label">Contact Info</div>
                    <h3 style="font-size: 1.2rem; font-weight: 700; margin-bottom: 0.35rem;">
                        Direct Contact
                    </h3>
                    <p style="font-size: 0.82rem; margin-bottom: 1.5rem;" id="contactSubLabel">
                        Reach out through any channel below.
                    </p>

                    <?php
                    $contacts = [
                        [
                            'type'    => 'a',
                            'href'    => 'mailto:samiaziziazizi6367@gmail.com',
                            'icon'    => 'fas fa-envelope',
                            'label'   => 'Primary Email',
                            'value'   => 'samiaziziazizi6367@gmail.com',
                            'badge'   => 'Main',
                            'bg'      => 'linear-gradient(135deg,rgba(99,102,241,0.15),rgba(139,92,246,0.15))',
                            'iconClr' => '#6366f1',
                        ],
                        [
                            'type'    => 'a',
                            'href'    => 'mailto:ahmadaziziazizi6367@gmail.com',
                            'icon'    => 'fas fa-envelope-open',
                            'label'   => 'Secondary Email',
                            'value'   => 'ahmadaziziazizi6367@gmail.com',
                            'badge'   => 'Alt',
                            'bg'      => 'linear-gradient(135deg,rgba(168,85,247,0.12),rgba(139,92,246,0.12))',
                            'iconClr' => '#a855f7',
                        ],
                        [
                            'type'    => 'a',
                            'href'    => 'https://wa.me/93770216367',
                            'icon'    => 'fab fa-whatsapp',
                            'label'   => 'WhatsApp',
                            'value'   => '+93 770 216 367',
                            'badge'   => 'WhatsApp',
                            'bg'      => 'linear-gradient(135deg,rgba(34,197,94,0.12),rgba(16,185,129,0.12))',
                            'iconClr' => '#22c55e',
                        ],
                        [
                            'type'    => 'a',
                            'href'    => 'https://wa.me/93731777395',
                            'icon'    => 'fab fa-whatsapp',
                            'label'   => 'WhatsApp Alt',
                            'value'   => '+93 731 777 395',
                            'badge'   => 'WhatsApp',
                            'bg'      => 'linear-gradient(135deg,rgba(34,197,94,0.1),rgba(16,185,129,0.1))',
                            'iconClr' => '#10b981',
                        ],
                    ];

                    foreach ($contacts as $c):
                        $tag = $c['type'];
                    ?>
                        <<?= $tag ?>
                            <?= isset($c['href']) ? 'href="'.$c['href'].'"' : '' ?>
                            target="_blank"
                            rel="noopener noreferrer"
                            class="contact-info-card"
                            style="display: flex;">
                            <div class="contact-icon-wrap"
                                 style="background: <?= $c['bg'] ?>; color: <?= $c['iconClr'] ?>;">
                                <i class="<?= $c['icon'] ?>"></i>
                            </div>
                            <div style="flex:1; min-width:0; position: relative; z-index:1;">
                                <div style="display:flex; align-items:center; gap:0.5rem; margin-bottom:0.15rem;">
                                    <span style="font-size:0.72rem; color:#94a3b8; font-weight:500; text-transform:uppercase; letter-spacing:0.05em;">
                                        <?= $c['label'] ?>
                                    </span>
                                    <span style="
                                        font-size:0.62rem; font-weight:700;
                                        padding:0.1rem 0.45rem; border-radius:50px;
                                        background:<?= $c['bg'] ?>; color:<?= $c['iconClr'] ?>;
                                    "><?= $c['badge'] ?></span>
                                </div>
                                <p style="font-size:0.84rem; font-weight:600; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                    <?= $c['value'] ?>
                                </p>
                            </div>
                            <i class="fas fa-arrow-right"
                               style="color:#94a3b8; font-size:0.75rem; flex-shrink:0; position:relative; z-index:1;
                                      transition:transform 0.3s ease, color 0.3s ease;"
                               onmouseover="this.parentElement.style.color='#6366f1'"
                            ></i>
                        </<?= $tag ?>>
                    <?php endforeach; ?>

                    <!-- Response Time -->
                    <div class="response-badge" style="margin-top:0.5rem;">
                        <i class="fas fa-clock" style="font-size:0.85rem;"></i>
                        <span>Average response time: <strong>within 2 hours</strong></span>
                    </div>
                </div>

                <!-- Social Links Card -->
                <div class="glass-card reveal-left" style="transition-delay:0.12s;">
                    <div class="glass-card-top"></div>

                    <div class="section-label">Social Media</div>
                    <h3 style="font-size:1.1rem; font-weight:700; margin-bottom:1.25rem;">
                        Find Me Online
                    </h3>

                    <?php
                    $socials = [
                        [
                            'href'  => 'https://github.com/mehdiAzizi6367',
                            'icon'  => 'fab fa-github',
                            'name'  => 'GitHub',
                            'user'  => '@mehdiAzizi6367',
                            'desc'  => 'Check out my open-source projects',
                            'bg'    => 'linear-gradient(135deg,#24292e,#40484f)',
                            'hover' => '#6366f1',
                        ],
                        [
                            'href'  => 'https://www.facebook.com/profile.php?id=100088910771928',
                            'icon'  => 'fab fa-facebook-f',
                            'name'  => 'Facebook',
                            'user'  => 'Azizi Samim',
                            'desc'  => 'Connect with me on Facebook',
                            'bg'    => 'linear-gradient(135deg,#1877f2,#0c5fcb)',
                            'hover' => '#1877f2',
                        ],
                        [
                            'href'  => 'https://wa.me/93770216367',
                            'icon'  => 'fab fa-whatsapp',
                            'name'  => 'WhatsApp',
                            'user'  => '+93 770 216 367',
                            'desc'  => 'Send me a quick message',
                            'bg'    => 'linear-gradient(135deg,#25d366,#128c7e)',
                            'hover' => '#25d366',
                        ],
                    ];

                    foreach ($socials as $s): ?>
                        <a href="<?= $s['href'] ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="social-card"
                           style="text-decoration:none;"
                           onmouseover="
                               this.style.borderColor='<?= $s['hover'] ?>';
                               this.querySelector('.sicon').style.transform='rotate(-10deg) scale(1.1)';
                           "
                           onmouseout="
                               this.style.borderColor='';
                               this.querySelector('.sicon').style.transform='';
                           ">
                            <!-- Icon -->
                            <div class="sicon"
                                 style="
                                     width:46px; height:46px;
                                     border-radius:14px;
                                     background: <?= $s['bg'] ?>;
                                     display:flex; align-items:center; justify-content:center;
                                     color:white; font-size:1.15rem; flex-shrink:0;
                                     transition: transform 0.3s ease;
                                     box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                                 ">
                                <i class="<?= $s['icon'] ?>"></i>
                            </div>
                            <!-- Info -->
                            <div style="flex:1; min-width:0;">
                                <p style="font-size:0.88rem; font-weight:700; margin-bottom:0.1rem;">
                                    <?= $s['name'] ?>
                                </p>
                                <p style="font-size:0.77rem; color:#6366f1; font-weight:500; margin-bottom:0.1rem;">
                                    <?= $s['user'] ?>
                                </p>
                                <p style="font-size:0.75rem; color:#94a3b8;">
                                    <?= $s['desc'] ?>
                                </p>
                            </div>
                            <i class="fas fa-external-link-alt"
                               style="color:#94a3b8; font-size:0.72rem; flex-shrink:0;"></i>
                        </a>
                    <?php endforeach; ?>
                </div>

                <!-- Working Hours Card -->
                <div class="glass-card reveal-left" style="transition-delay:0.22s;">
                    <div class="glass-card-top"></div>

                    <div style="display:flex; align-items:center; gap:0.75rem; margin-bottom:1.25rem;">
                        <div style="
                            width:40px; height:40px;
                            border-radius:12px;
                            background:linear-gradient(135deg,rgba(99,102,241,0.15),rgba(139,92,246,0.15));
                            display:flex; align-items:center; justify-content:center;
                            color:#6366f1; font-size:1rem;
                        ">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <h4 style="font-size:0.95rem; font-weight:700;">Working Hours</h4>
                            <p style="font-size:0.75rem; color:#94a3b8;">Nangarhar, Afghanistan (AFT)</p>
                        </div>
                    </div>

                    <?php
                    $hours = [
                        ['day' => 'Saturday – Wednesday', 'time' => '8:00 AM – 8:00 PM', 'open' => true],
                        ['day' => 'Thursday',             'time' => '8:00 AM – 2:00 PM', 'open' => true],
                        ['day' => 'Friday',               'time' => 'Closed',             'open' => false],
                    ];

                    foreach ($hours as $h): ?>
                        <div style="
                            display:flex; justify-content:space-between; align-items:center;
                            padding:0.65rem 0;
                            border-bottom:1px solid;
                            border-color: inherit;
                        " class="hour-row">
                            <span style="font-size:0.82rem; font-weight:500;"><?= $h['day'] ?></span>
                            <span style="
                                font-size:0.78rem; font-weight:600;
                                color: <?= $h['open'] ? '#6366f1' : '#ef4444' ?>;
                                background: <?= $h['open'] ? 'rgba(99,102,241,0.1)' : 'rgba(239,68,68,0.1)' ?>;
                                padding:0.2rem 0.65rem; border-radius:50px;
                            "><?= $h['time'] ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- RIGHT COLUMN: FORM -->
            <div class="glass-card reveal-right">
                <div class="glass-card-top"></div>

                <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:1rem; margin-bottom:1.75rem;">
                    <div>
                        <div class="section-label">Send Message</div>
                        <h2 style="font-size:1.5rem; font-weight:800; line-height:1.25;">
                            Drop Me a <span class="gradient-text">Message 💬</span>
                        </h2>
                    </div>
                    <div class="status-badge">
                        <div class="status-dot"></div>
                        Online Now
                    </div>
                </div>

                <!-- Quick Reply Chips -->
                <div style="margin-bottom:1.5rem;">
                    <p style="font-size:0.78rem; color:#94a3b8; font-weight:500; margin-bottom:0.6rem;">
                        Quick message:
                    </p>
                    <div style="display:flex; flex-wrap:wrap; gap:0.5rem;">
                        <?php
                        $quickReplies = [
                            '👋 Just saying hi!',
                            '💼 I have a project',
                            '🤝 Let\'s collaborate',
                            '💰 What are your rates?',
                            '⚡ Urgent project',
                        ];
                        foreach ($quickReplies as $qr): ?>
                            <button class="quick-chip"
                                    onclick="insertQuickReply(this, '<?= addslashes($qr) ?>')">
                                <?= $qr ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Success Message (hidden by default) -->
                <div class="success-msg" id="successMsg">
                    <div class="success-icon">
                        <i class="fas fa-check"></i>
                    </div>
                    <h3 style="font-size:1.2rem; font-weight:700; color:#22c55e;">
                        Message Sent! 🎉
                    </h3>
                    <p style="font-size:0.88rem; color:#94a3b8; max-width:320px; line-height:1.7;">
                        Thank you for reaching out! I'll review your message 
                        and get back to you within 2 hours.
                    </p>
                    <button onclick="resetForm()"
                            style="
                                padding:0.7rem 2rem;
                                background:linear-gradient(135deg,#6366f1,#8b5cf6);
                                color:white; border:none; border-radius:50px;
                                font-weight:600; font-size:0.88rem;
                                cursor:pointer; font-family:'Poppins',sans-serif;
                                transition:all 0.3s ease;
                            "
                            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(99,102,241,0.4)'"
                            onmouseout="this.style.transform=''; this.style.boxShadow=''">
                        <i class="fas fa-paper-plane"></i> Send Another
                    </button>
                </div>

                <!-- Contact Form -->
                <form id="contactForm" action="includes/send_mail.php" method="POST" novalidate>

                    <!-- Name + Email row -->
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">

                        <!-- Full Name -->
                        <div class="form-group">
                            <label class="form-label" for="name">
                                <i class="fas fa-user" style="margin-right:0.3rem;"></i>Full Name *
                            </label>
                            <div class="input-wrapper">
                                <i class="fas fa-user input-icon"></i>
                                <input type="text"
                                       id="name"
                                       name="name"
                                       class="form-input has-icon"
                                       placeholder="Your full name"
                                       maxlength="60"
                                       autocomplete="name">
                            </div>
                            <div class="form-error" id="nameError">
                                <i class="fas fa-exclamation-circle"></i>
                                Please enter your full name.
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <label class="form-label" for="email">
                                <i class="fas fa-envelope" style="margin-right:0.3rem;"></i>Email Address *
                            </label>
                            <div class="input-wrapper">
                                <i class="fas fa-envelope input-icon"></i>
                                <input type="email"
                                       id="email"
                                       name="email"
                                       class="form-input has-icon"
                                       placeholder="your@email.com"
                                       autocomplete="email">
                            </div>
                            <div class="form-error" id="emailError">
                                <i class="fas fa-exclamation-circle"></i>
                                Please enter a valid email.
                            </div>
                        </div>
                    </div>

                    <!-- Phone + Subject row -->
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">

                        <!-- Phone -->
                        <div class="form-group">
                            <label class="form-label" for="phone">
                                <i class="fas fa-phone" style="margin-right:0.3rem;"></i>Phone / WhatsApp
                            </label>
                            <div class="input-wrapper">
                                <i class="fas fa-phone input-icon"></i>
                                <input type="tel"
                                       id="phone"
                                       name="phone"
                                       class="form-input has-icon"
                                       placeholder="+93 xxx xxx xxxx"
                                       autocomplete="tel">
                            </div>
                        </div>

                        <!-- Subject -->
                        <div class="form-group">
                            <label class="form-label" for="subject">
                                <i class="fas fa-tag" style="margin-right:0.3rem;"></i>Subject *
                            </label>
                            <div class="input-wrapper">
                                <i class="fas fa-tag input-icon"></i>
                                <select id="subject"
                                        name="subject"
                                        class="form-input has-icon"
                                        style="cursor:pointer; appearance:none;">
                                    <option value="">Select a topic...</option>
                                    <option value="web-dev">🌐 Web Development</option>
                                    <option value="ui-ux">🎨 UI/UX Design</option>
                                    <option value="php">⚙️ PHP / Backend</option>
                                    <option value="react">⚛️ React.js</option>
                                    <option value="freelance">💼 Freelance Project</option>
                                    <option value="collab">🤝 Collaboration</option>
                                    <option value="other">💬 Other</option>
                                </select>
                            </div>
                            <div class="form-error" id="subjectError">
                                <i class="fas fa-exclamation-circle"></i>
                                Please select a subject.
                            </div>
                        </div>
                    </div>

                    <!-- Budget -->
                    <div class="form-group">
                        <label class="form-label" for="budget">
                            <i class="fas fa-dollar-sign" style="margin-right:0.3rem;"></i>Project Budget
                        </label>
                        <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:0.6rem;" id="budgetGroup">
                            <?php
                            $budgets = ['< $500', '$500-1K', '$1K-5K', '$5K+'];
                            foreach ($budgets as $i => $b): ?>
                                <button type="button"
                                        class="budget-btn"
                                        data-value="<?= $b ?>"
                                        onclick="selectBudget(this)"
                                        style="
                                            padding:0.6rem 0.5rem;
                                            border-radius:10px;
                                            font-size:0.78rem;
                                            font-weight:600;
                                            cursor:pointer;
                                            transition:all 0.3s ease;
                                            font-family:'Poppins',sans-serif;
                                            border:1.5px solid #e2e8f0;
                                            background:transparent;
                                        " id="budgetBtn">
                                    <?= $b ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                        <input type="hidden" id="budgetInput" name="budget">
                    </div>

                    <!-- Message -->
                    <div class="form-group">
                        <label class="form-label" for="message">
                            <i class="fas fa-comment-dots" style="margin-right:0.3rem;"></i>Your Message *
                        </label>
                        <div class="input-wrapper">
                            <i class="fas fa-comment-dots input-icon input-icon-textarea"></i>
                            <textarea id="message"
                                      name="message"
                                      class="form-input has-icon"
                                      placeholder="Tell me about your project, goals, timeline..."
                                      maxlength="1000"
                                      oninput="updateCharCount(this)"></textarea>
                        </div>
                        <div class="char-counter" id="charCounter">0 / 1000</div>
                        <div class="form-error" id="messageError">
                            <i class="fas fa-exclamation-circle"></i>
                            Please enter your message (min 20 characters).
                        </div>
                    </div>

                    <!-- Honeypot anti-spam -->
                    <input type="text" name="website" style="display:none;" tabindex="-1">

                    <!-- Submit -->
                    <button type="submit" class="submit-btn" id="submitBtn">
                        <i class="fas fa-paper-plane"></i>
                        <span id="submitText">Send Message</span>
                    </button>

                    <p style="
                        text-align:center; font-size:0.75rem;
                        color:#94a3b8; margin-top:0.85rem;
                        display:flex; align-items:center; justify-content:center; gap:0.4rem;
                    ">
                        <i class="fas fa-lock" style="font-size:0.7rem;"></i>
                        Your information is safe and will never be shared.
                    </p>
                </form>
            </div>
        </div>

        <!-- ===== ROW 2: MAP + FAQ ===== -->
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:2rem; margin-bottom:2rem;">

            <!-- Map / Location -->
            <div class="glass-card reveal-left">
                <div class="glass-card-top"></div>
                <div class="section-label">Location</div>
                <h3 style="font-size:1.1rem; font-weight:700; margin-bottom:1.25rem;">
                    Where I'm Based 📍
                </h3>

                <!-- Map Embed Placeholder -->
                <div class="map-card" style="margin-bottom:1.25rem;">
                    <div class="map-placeholder">
                        <!-- Grid lines -->
                        <div style="
                            position:absolute; inset:0;
                            background-image:
                                linear-gradient(rgba(99,102,241,0.08) 1px,transparent 1px),
                                linear-gradient(90deg,rgba(99,102,241,0.08) 1px,transparent 1px);
                            background-size:30px 30px;
                        "></div>

                        <!-- Pin Icon -->
                        <div style="
                            width:60px; height:60px;
                            border-radius:50%;
                            background:linear-gradient(135deg,#6366f1,#8b5cf6);
                            display:flex; align-items:center; justify-content:center;
                            font-size:1.5rem; color:white;
                            box-shadow:0 8px 24px rgba(99,102,241,0.4);
                            animation:floatUpDown 3s ease-in-out infinite;
                            position:relative; z-index:1;
                        ">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>

                        <!-- Pin shadow -->
                        <div style="
                            width:30px; height:8px;
                            background:rgba(99,102,241,0.2);
                            border-radius:50%;
                            margin-top:-0.5rem;
                            animation:shadowPulse 3s ease-in-out infinite;
                        "></div>

                        <div style="text-align:center; position:relative; z-index:1;">
                            <p style="font-weight:700; font-size:0.95rem;">Nangarhar, Afghanistan</p>
                            <p style="font-size:0.78rem; color:#94a3b8; margin-top:0.25rem;">
                                Available for remote work worldwide 🌍
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Location details -->
                <div style="display:flex; flex-direction:column; gap:0.65rem;">
                    <?php
                    $locationDetails = [
                        ['icon' => 'fas fa-map-marker-alt', 'label' => 'City',     'val' => 'Jalalabad, Nangarhar'],
                        ['icon' => 'fas fa-globe-asia',     'label' => 'Country',  'val' => 'Afghanistan 🇦🇫'],
                        ['icon' => 'fas fa-clock',          'label' => 'Timezone', 'val' => 'AFT (UTC+4:30)'],
                        ['icon' => 'fas fa-laptop',         'label' => 'Remote',   'val' => 'Available worldwide'],
                    ];
                    foreach ($locationDetails as $ld): ?>
                        <div style="
                            display:flex; align-items:center; gap:0.75rem;
                            padding:0.65rem 0.85rem; border-radius:12px;
                            transition:all 0.3s ease;
                        " class="loc-row">
                            <div style="
                                width:34px; height:34px; border-radius:10px;
                                background:linear-gradient(135deg,rgba(99,102,241,0.1),rgba(139,92,246,0.1));
                                display:flex; align-items:center; justify-content:center;
                                color:#6366f1; font-size:0.82rem; flex-shrink:0;
                            ">
                                <i class="<?= $ld['icon'] ?>"></i>
                            </div>
                            <div>
                                <p style="font-size:0.68rem; color:#94a3b8; font-weight:500; text-transform:uppercase; letter-spacing:0.05em;">
                                    <?= $ld['label'] ?>
                                </p>
                                <p style="font-size:0.84rem; font-weight:600;">
                                    <?= $ld['val'] ?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- FAQ Accordion -->
            <div class="glass-card reveal-right">
                <div class="glass-card-top"></div>
                <div class="section-label">FAQ</div>
                <h3 style="font-size:1.1rem; font-weight:700; margin-bottom:1.5rem;">
                    Frequently Asked Questions
                </h3>

                <?php
                $faqs = [
                    [
                        'q' => 'What is your typical project timeline?',
                        'a' => 'It depends on the project scope. A simple website takes 1-2 weeks, while complex web applications can take 4-8 weeks. I always provide a clear timeline before starting.'
                    ],
                    [
                        'q' => 'Do you work with international clients?',
                        'a' => 'Absolutely! I work remotely with clients from all over the world. Communication is done via email, WhatsApp, or video calls at a mutually convenient time.'
                    ],
                    [
                        'q' => 'What technologies do you specialize in?',
                        'a' => 'I specialize in PHP, MySQL, JavaScript, React.js, Tailwind CSS, and HTML/CSS. I also have experience with Laravel, REST APIs, and responsive UI/UX design.'
                    ],
                    [
                        'q' => 'How do payments work for freelance projects?',
                        'a' => 'Typically I require a 50% upfront payment to start the project, with the remaining 50% upon completion. For smaller projects, full payment may be requested upfront.'
                    ],
                    [
                        'q' => 'Do you provide post-launch support?',
                        'a' => 'Yes! I offer 30 days of free bug-fix support after project delivery. Extended maintenance packages are also available at affordable rates.'
                    ],
                    [
                        'q' => 'Can I see examples of your previous work?',
                        'a' => 'Of course! Visit my Projects page to see a portfolio of completed work. You can also contact me directly and I\'ll share relevant samples based on your needs.'
                    ],
                ];
                foreach ($faqs as $i => $faq): ?>
                    <div class="faq-item" id="faq<?= $i ?>">
                        <div class="faq-header" onclick="toggleFAQ(<?= $i ?>)">
                            <span><?= $faq['q'] ?></span>
                            <div class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-body" id="faqBody<?= $i ?>">
                            <div class="faq-content"><?= $faq['a'] ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- ===== CTA BANNER ===== -->
        <div class="reveal" style="
            border-radius:28px;
            padding:3rem 2.5rem;
            background:linear-gradient(135deg,#6366f1,#8b5cf6,#a855f7);
            text-align:center;
            position:relative; overflow:hidden;
        ">
            <div style="position:absolute;top:-60px;right:-60px;width:200px;height:200px;border-radius:50%;background:rgba(255,255,255,0.07);"></div>
            <div style="position:absolute;bottom:-40px;left:-40px;width:150px;height:150px;border-radius:50%;background:rgba(255,255,255,0.05);"></div>
            <div style="position:absolute;top:50%;left:20%;width:80px;height:80px;border-radius:50%;background:rgba(255,255,255,0.05);"></div>

            <div style="position:relative;z-index:1;">
                <p style="font-size:0.78rem;font-weight:600;letter-spacing:0.15em;text-transform:uppercase;color:rgba(255,255,255,0.7);margin-bottom:0.75rem;">
                    Let's Build Something Great
                </p>
                <h3 style="font-size:2rem;font-weight:800;color:white;margin-bottom:1rem;line-height:1.2;">
                    Ready to Start Your Project? 🚀
                </h3>
                <p style="font-size:0.92rem;color:rgba(255,255,255,0.8);max-width:460px;margin:0 auto 2rem;line-height:1.7;">
                    Don't hesitate! Whether it's a small tweak or a full 
                    web application — I'm here to help you succeed.
                </p>

                <div style="display:flex;justify-content:center;gap:1rem;flex-wrap:wrap;">
                    <!-- WhatsApp Direct -->
                    <a href="https://wa.me/93770216367?text=Hi%20Azizi!%20I%20found%20your%20portfolio%20and%20would%20like%20to%20discuss%20a%20project."
                       target="_blank"
                       rel="noopener noreferrer"
                       style="
                           display:inline-flex;align-items:center;gap:0.6rem;
                           padding:0.85rem 2rem;
                           background:white;color:#25d366;
                           border-radius:50px;font-weight:700;
                           font-size:0.9rem;text-decoration:none;
                           transition:all 0.3s ease;font-family:'Poppins',sans-serif;
                       "
                       onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 12px 30px rgba(0,0,0,0.2)'"
                       onmouseout="this.style.transform='';this.style.boxShadow=''">
                        <i class="fab fa-whatsapp" style="font-size:1.1rem;"></i>
                        <span>Chat on WhatsApp</span>
                    </a>

                    <!-- Email Direct -->
                    <a href="mailto:samiaziziazizi6367@gmail.com?subject=Project%20Inquiry&body=Hi%20Azizi,%20I%20would%20like%20to%20discuss..."
                       style="
                           display:inline-flex;align-items:center;gap:0.6rem;
                           padding:0.85rem 2rem;
                           background:rgba(255,255,255,0.15);color:white;
                           border-radius:50px;font-weight:600;
                           font-size:0.9rem;text-decoration:none;
                           border:2px solid rgba(255,255,255,0.3);
                           transition:all 0.3s ease;font-family:'Poppins',sans-serif;
                       "
                       onmouseover="this.style.background='rgba(255,255,255,0.25)';this.style.transform='translateY(-3px)'"
                       onmouseout="this.style.background='rgba(255,255,255,0.15)';this.style.transform=''">
                        <i class="fas fa-envelope"></i>
                        <span>Send Email</span>
                    </a>

                    <!-- GitHub -->
                    <a href="https://github.com/mehdiAzizi6367"
                       target="_blank"
                       rel="noopener noreferrer"
                       style="
                           display:inline-flex;align-items:center;gap:0.6rem;
                           padding:0.85rem 2rem;
                           background:rgba(255,255,255,0.12);color:white;
                           border-radius:50px;font-weight:600;
                           font-size:0.9rem;text-decoration:none;
                           border:2px solid rgba(255,255,255,0.2);
                           transition:all 0.3s ease;font-family:'Poppins',sans-serif;
                       "
                       onmouseover="this.style.background='rgba(255,255,255,0.2)';this.style.transform='translateY(-3px)'"
                       onmouseout="this.style.background='rgba(255,255,255,0.12)';this.style.transform=''">
                        <i class="fab fa-github"></i>
                        <span>View GitHub</span>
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
        applyTheme();

        function applyTheme() {
            const dark = document.body.classList.contains('dark-mode');

            const sub = document.getElementById('heroSub');
            if (sub) sub.style.color = dark ? '#94a3b8' : '#64748b';

            const subLabel = document.getElementById('contactSubLabel');
            if (subLabel) subLabel.style.color = dark ? '#94a3b8' : '#64748b';

            // Hour row borders
            document.querySelectorAll('.hour-row').forEach(r => {
                r.style.borderColor = dark ? '#334155' : '#f1f5f9';
            });

            // Location rows hover bg
            document.querySelectorAll('.loc-row').forEach(r => {
                r.onmouseenter = () => {
                    r.style.background = dark
                        ? 'rgba(99,102,241,0.08)'
                        : 'rgba(99,102,241,0.06)';
                };
                r.onmouseleave = () => { r.style.background = ''; };
            });

            // Budget buttons
            document.querySelectorAll('#budgetBtn').forEach(b => {
                if (!b.classList.contains('selected')) {
                    b.style.borderColor = dark ? '#334155' : '#e2e8f0';
                    b.style.color       = dark ? '#94a3b8' : '#475569';
                }
            });
        }

        const themeObserver = new MutationObserver(applyTheme);
        themeObserver.observe(document.body, { attributes: true, attributeFilter: ['class'] });

        /* ===== PAGE PROGRESS ===== */
        window.addEventListener('scroll', () => {
            const s = window.scrollY;
            const h = document.documentElement.scrollHeight - window.innerHeight;
            document.getElementById('pageProgress').style.width = (s / h * 100) + '%';
        });

        /* ===== SCROLL REVEAL ===== */
        const allReveal = document.querySelectorAll('.reveal, .reveal-left, .reveal-right');
        const ro = new IntersectionObserver(entries => {
            entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
        }, { threshold: 0.1 });
        allReveal.forEach(el => ro.observe(el));

        /* ===== FAQ TOGGLE ===== */
        function toggleFAQ(i) {
            const item = document.getElementById('faq' + i);
            const body = document.getElementById('faqBody' + i);
            const allItems = document.querySelectorAll('.faq-item');
            const allBodies = document.querySelectorAll('.faq-body');

            allItems.forEach((it, idx) => {
                if (idx !== i) {
                    it.classList.remove('open');
                    allBodies[idx].classList.remove('open');
                }
            });

            item.classList.toggle('open');
            body.classList.toggle('open');
        }

        /* ===== QUICK REPLY ===== */
        function insertQuickReply(btn, text) {
            const msg = document.getElementById('message');
            msg.value = text + ' ';
            msg.focus();
            updateCharCount(msg);
            // highlight chip
            document.querySelectorAll('.quick-chip').forEach(c => {
                c.style.background = '';
                c.style.color      = '';
            });
            btn.style.background = 'linear-gradient(135deg,#6366f1,#8b5cf6)';
            btn.style.color      = 'white';
        }

        /* ===== CHAR COUNTER ===== */
        function updateCharCount(el) {
            const len = el.value.length;
            const counter = document.getElementById('charCounter');
            counter.textContent = len + ' / 1000';
            counter.className = 'char-counter';
            if (len > 800) counter.classList.add('warn');
            if (len > 950) counter.classList.add('limit');
        }

        /* ===== BUDGET SELECT ===== */
        function selectBudget(btn) {
            const dark = document.body.classList.contains('dark-mode');
            document.querySelectorAll('#budgetBtn').forEach(b => {
                b.style.background   = 'transparent';
                b.style.borderColor  = dark ? '#334155' : '#e2e8f0';
                b.style.color        = dark ? '#94a3b8' : '#475569';
                b.style.boxShadow    = '';
                b.classList.remove('selected');
            });
            btn.style.background  = 'linear-gradient(135deg,#6366f1,#8b5cf6)';
            btn.style.borderColor = 'transparent';
            btn.style.color       = 'white';
            btn.style.boxShadow   = '0 4px 14px rgba(99,102,241,0.4)';
            btn.classList.add('selected');
            document.getElementById('budgetInput').value = btn.dataset.value;
        }

        /* ===== FORM VALIDATION + SUBMIT ===== */
        document.getElementById('contactForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            // Honeypot check
            if (this.querySelector('[name="website"]').value) return;

            let valid = true;

            // Name
            const name = document.getElementById('name');
            const nameErr = document.getElementById('nameError');
            if (!name.value.trim() || name.value.trim().length < 2) {
                name.classList.add('error');
                nameErr.classList.add('show');
                valid = false;
            } else {
                name.classList.remove('error');
                name.classList.add('success');
                nameErr.classList.remove('show');
            }

            // Email
            const email = document.getElementById('email');
            const emailErr = document.getElementById('emailError');
            const emailReg = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailReg.test(email.value)) {
                email.classList.add('error');
                emailErr.classList.add('show');
                valid = false;
            } else {
                email.classList.remove('error');
                email.classList.add('success');
                emailErr.classList.remove('show');
            }

            // Subject
            const subject = document.getElementById('subject');
            const subjectErr = document.getElementById('subjectError');
            if (!subject.value) {
                subject.classList.add('error');
                subjectErr.classList.add('show');
                valid = false;
            } else {
                subject.classList.remove('error');
                subject.classList.add('success');
                subjectErr.classList.remove('show');
            }

            // Message
            const message = document.getElementById('message');
            const messageErr = document.getElementById('messageError');
            if (!message.value.trim() || message.value.trim().length < 20) {
                message.classList.add('error');
                messageErr.classList.add('show');
                valid = false;
            } else {
                message.classList.remove('error');
                message.classList.add('success');
                messageErr.classList.remove('show');
            }

            if (!valid) return;

            // Simulate sending (replace with real fetch to send_mail.php)
            const btn  = document.getElementById('submitBtn');
            const txt  = document.getElementById('submitText');

            btn.classList.add('loading');
            txt.textContent = 'Sending...';
            btn.querySelector('i').className = 'fas fa-spinner fa-spin';

            // Simulated delay — replace with real fetch:
            // const res = await fetch('includes/send_mail.php', { method:'POST', body: new FormData(this) });
            await new Promise(r => setTimeout(r, 2000));

            // Show success
            this.style.display = 'none';
            document.getElementById('successMsg').classList.add('show');
        });

        function resetForm() {
            const form = document.getElementById('contactForm');
            form.reset();
            form.style.display = '';
            document.getElementById('successMsg').classList.remove('show');

            // reset styles
            document.querySelectorAll('.form-input').forEach(i => {
                i.classList.remove('error','success');
            });
            document.querySelectorAll('.form-error').forEach(e => {
                e.classList.remove('show');
            });
            document.querySelectorAll('#budgetBtn').forEach(b => {
                b.classList.remove('selected');
                b.style.background = 'transparent';
                b.style.borderColor = '';
                b.style.color = '';
                b.style.boxShadow = '';
            });
            document.getElementById('charCounter').textContent = '0 / 1000';

            const btn = document.getElementById('submitBtn');
            btn.classList.remove('loading');
            document.getElementById('submitText').textContent = 'Send Message';
            btn.querySelector('i').className = 'fas fa-paper-plane';
        }

        /* ===== SMOOTH SCROLL ===== */
        document.querySelectorAll('a[href^="#"]').forEach(a => {
            a.addEventListener('click', e => {
                e.preventDefault();
                const t = document.querySelector(a.getAttribute('href'));
                if (t) t.scrollIntoView({ behavior:'smooth', block:'start' });
            });
        });

        /* ===== FLOATING ANIMATION (CSS keyframe) ===== */
        const styleSheet = document.createElement('style');
        styleSheet.textContent = `
            @keyframes floatUpDown {
                0%,100% { transform: translateY(0); }
                50%      { transform: translateY(-12px); }
            }
            @keyframes shadowPulse {
                0%,100% { transform: scale(1); opacity:0.3; }
                50%      { transform: scale(0.7); opacity:0.15; }
            }
        `;
        document.head.appendChild(styleSheet);
    </script>
</body>
</html>