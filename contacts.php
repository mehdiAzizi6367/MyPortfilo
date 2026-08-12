<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | Sami ullah Azizi</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Poppins', sans-serif;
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

        .page-progress {
            position: fixed; top:0; left:0;
            height: 3px;
            background: linear-gradient(90deg,#6366f1,#8b5cf6,#a855f7);
            z-index: 9999; width:0%;
        }

        /* ── Hero ── */
        .contact-hero {
            min-height: 40vh;
            display: flex; align-items: center; justify-content: center;
            position: relative; overflow: hidden;
            padding-top: 90px;
        }

        .bg-blob {
            position: absolute; border-radius: 50%;
            filter: blur(110px);
            animation: blobFloat 8s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes blobFloat {
            0%,100% { transform:translate(0,0) scale(1); }
            33%  { transform:translate(30px,-20px) scale(1.05); }
            66%  { transform:translate(-20px,15px) scale(0.95); }
        }

        /* ── Cards ── */
        .glass-card {
            border-radius: 20px; padding: 2rem;
            transition: all 0.4s ease;
            position: relative; overflow: hidden;
        }

        body.light-mode .glass-card {
            background: white; border: 1px solid #f1f5f9;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        }

        body.dark-mode .glass-card {
            background: #1e293b; border: 1px solid #334155;
            box-shadow: 0 4px 20px rgba(0,0,0,0.25);
        }

        .glass-card-top {
            position:absolute; top:0; left:0; right:0; height:3px;
            background: linear-gradient(90deg,#6366f1,#8b5cf6);
        }

        /* ── Form inputs ── */
        .form-label {
            display: block; font-size: 0.8rem; font-weight: 600;
            color: #6366f1; margin-bottom: 0.45rem;
        }

        .input-wrap { position: relative; }

        .input-icon {
            position: absolute; left: 1rem; top: 50%;
            transform: translateY(-50%);
            color: #94a3b8; font-size: 0.85rem;
            pointer-events: none; transition: color 0.3s;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 0.85rem 1rem 0.85rem 2.75rem;
            border-radius: 14px; font-size: 0.88rem;
            font-family: 'Poppins', sans-serif;
            outline: none; transition: all 0.3s ease;
        }

        body.light-mode .form-input,
        body.light-mode .form-select,
        body.light-mode .form-textarea {
            background: #f8fafc; border: 1.5px solid #e2e8f0; color: #1e293b;
        }

        body.dark-mode .form-input,
        body.dark-mode .form-select,
        body.dark-mode .form-textarea {
            background: #0f172a; border: 1.5px solid #334155; color: #e2e8f0;
        }

        .form-input::placeholder,
        .form-textarea::placeholder { color: #94a3b8; }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99,102,241,0.12);
        }

        .form-select { appearance: none; cursor: pointer; }

        .form-textarea {
            resize: vertical; min-height: 140px;
            padding-left: 2.75rem; line-height: 1.6;
        }

        .input-icon-textarea { top: 1rem; transform: none; }

        .input-wrap:focus-within .input-icon { color: #6366f1; }

        /* Input states */
        .form-input.is-error  { border-color: #ef4444 !important; }
        .form-input.is-success{ border-color: #22c55e !important; }

        .field-error {
            font-size: 0.72rem; color: #ef4444;
            margin-top: 0.25rem;
            display: none; align-items: center; gap: 0.3rem;
        }
        .field-error.show { display: flex; }

        /* ── Budget buttons ── */
        .budget-btn {
            padding: 0.55rem 0.75rem; border-radius: 10px;
            font-size: 0.78rem; font-weight: 600;
            cursor: pointer; transition: all 0.25s ease;
            font-family: 'Poppins', sans-serif;
        }

        body.light-mode .budget-btn {
            background: #f8fafc; border: 1.5px solid #e2e8f0; color: #64748b;
        }

        body.dark-mode .budget-btn {
            background: #0f172a; border: 1.5px solid #334155; color: #94a3b8;
        }

        .budget-btn.active {
            background: linear-gradient(135deg,#6366f1,#8b5cf6) !important;
            border-color: transparent !important; color: white !important;
            box-shadow: 0 4px 14px rgba(99,102,241,0.4);
        }

        /* ── Quick chips ── */
        .quick-chip {
            display: inline-flex; align-items: center; gap: 0.35rem;
            padding: 0.4rem 0.85rem; border-radius: 50px;
            font-size: 0.75rem; font-weight: 500;
            cursor: pointer; transition: all 0.25s ease;
            border: none; font-family: 'Poppins', sans-serif;
        }

        body.light-mode .quick-chip {
            background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0;
        }

        body.dark-mode .quick-chip {
            background: #334155; color: #94a3b8; border: 1px solid #475569;
        }

        .quick-chip:hover {
            background: linear-gradient(135deg,#6366f1,#8b5cf6) !important;
            color: white !important; border-color: transparent !important;
        }

        /* ── Submit button ── */
        .submit-btn {
            width: 100%; padding: 1rem;
            background: linear-gradient(135deg,#6366f1,#8b5cf6);
            color: white; border: none; border-radius: 14px;
            font-size: 0.95rem; font-weight: 700;
            font-family: 'Poppins', sans-serif; cursor: pointer;
            transition: all 0.3s ease;
            display: flex; align-items: center; justify-content: center; gap: 0.5rem;
            position: relative; overflow: hidden;
        }

        .submit-btn::before {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(135deg,#8b5cf6,#a855f7);
            opacity: 0; transition: opacity 0.3s;
        }

        .submit-btn:hover::before { opacity: 1; }
        .submit-btn:hover { transform: translateY(-2px); box-shadow: 0 10px 28px rgba(99,102,241,0.5); }
        .submit-btn:disabled { opacity: 0.7; cursor: not-allowed; transform: none; }
        .submit-btn span, .submit-btn i { position: relative; z-index: 1; }

        /* ── Success state ── */
        .success-box {
            display: none; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 2rem; text-align: center; gap: 1rem;
        }

        .success-box.show { display: flex; }

        .success-icon {
            width: 70px; height: 70px; border-radius: 50%;
            background: linear-gradient(135deg,rgba(34,197,94,0.15),rgba(16,185,129,0.1));
            border: 2px solid rgba(34,197,94,0.3);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem; color: #22c55e;
            animation: popIn 0.5s cubic-bezier(0.34,1.56,0.64,1);
        }

        @keyframes popIn {
            from { transform: scale(0); opacity: 0; }
            to   { transform: scale(1); opacity: 1; }
        }

        /* ── Contact info card ── */
        .contact-info-item {
            display: flex; align-items: center; gap: 1rem;
            padding: 1rem; border-radius: 14px;
            text-decoration: none; margin-bottom: 0.6rem;
            transition: all 0.3s ease;
        }

        body.light-mode .contact-info-item {
            background: #f8fafc; border: 1px solid #f1f5f9; color: #1e293b;
        }

        body.dark-mode .contact-info-item {
            background: #0f172a; border: 1px solid #1e293b; color: #e2e8f0;
        }

        .contact-info-item:hover {
            border-color: #6366f1;
            transform: translateX(5px);
            box-shadow: 0 4px 16px rgba(99,102,241,0.15);
        }

        .contact-icon {
            width: 42px; height: 42px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem; flex-shrink: 0;
        }

        /* ── Section label ── */
        .section-label {
            display: inline-flex; align-items: center; gap: 0.5rem;
            font-size: 0.72rem; font-weight: 600;
            letter-spacing: 0.12em; text-transform: uppercase; color: #6366f1;
        }

        .section-label::before,
        .section-label::after {
            content: ''; display: inline-block; width: 20px; height: 2px;
            background: linear-gradient(90deg,#6366f1,#8b5cf6); border-radius: 2px;
        }

        /* ── Scrollbar ── */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg,#6366f1,#8b5cf6); border-radius: 50px;
        }
    </style>
</head>
<body class="light-mode">

<?php include 'includes/navbar.php'; ?>

<div class="page-progress" id="pageProgress"></div>

<!-- ══ HERO ══ -->
<section class="contact-hero">
    <div class="bg-blob" style="width:500px;height:500px;background:rgba(99,102,241,0.18);top:-150px;right:-80px;"></div>
    <div class="bg-blob" style="width:350px;height:350px;background:rgba(168,85,247,0.14);bottom:-80px;left:-60px;animation-delay:3s;"></div>

    <div style="text-align:center; position:relative; z-index:1; padding:0 1.5rem;">
        <div class="section-label" style="justify-content:center; margin-bottom:0.75rem;">
            Get In Touch
        </div>
        <h1 style="font-size:2.8rem; font-weight:800; line-height:1.15; margin-bottom:1rem;">
            Let's <span class="gradient-text">Work Together</span>
        </h1>
        <p style="font-size:0.95rem; max-width:480px; margin:0 auto; line-height:1.8; color:#94a3b8;">
            Have a project in mind? Send me a message and I'll get back to you within 2 hours!
        </p>
    </div>
</section>

<!-- ══ MAIN ══ -->
<main style="max-width:1100px; margin:0 auto; padding:3rem 1.5rem 5rem;">
    <div style="display:grid; grid-template-columns:1fr 380px; gap:2rem; align-items:start;">

        <!-- ══ CONTACT FORM ══ -->
        <div class="glass-card">
            <div class="glass-card-top"></div>

            <div style="margin-bottom:1.5rem;">
                <div class="section-label">Send Message</div>
                <h2 style="font-size:1.4rem; font-weight:800; margin-top:0.4rem;">
                    Drop Me a <span class="gradient-text">Message 💬</span>
                </h2>
            </div>

            <!-- Quick chips -->
            <div style="margin-bottom:1.5rem;">
                <p style="font-size:0.75rem; color:#94a3b8; font-weight:500; margin-bottom:0.5rem;">
                    Quick message:
                </p>
                <div style="display:flex; flex-wrap:wrap; gap:0.4rem;">
                    <?php
                    $chips = [
                        '👋 Just saying hi!',
                        '💼 I have a project',
                        '🤝 Let\'s collaborate',
                        '💰 What are your rates?',
                        '⚡ Urgent project',
                    ];
                    foreach ($chips as $chip): ?>
                        <button type="button"
                                class="quick-chip"
                                onclick="useChip(this, '<?= addslashes($chip) ?>')">
                            <?= $chip ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Success Box (hidden by default) -->
            <div class="success-box" id="successBox">
                <div class="success-icon">
                    <i class="fas fa-check"></i>
                </div>
                <h3 style="font-size:1.2rem; font-weight:700; color:#22c55e;">
                    Message Sent! 🎉
                </h3>
                <p style="font-size:0.85rem; color:#94a3b8; max-width:300px; line-height:1.7;">
                    Thank you! I'll review your message and get back to you within 2 hours.
                </p>
                <button onclick="resetForm()" style="
                    padding:0.7rem 2rem;
                    background:linear-gradient(135deg,#6366f1,#8b5cf6);
                    color:white; border:none; border-radius:50px;
                    font-weight:600; font-size:0.88rem;
                    cursor:pointer; font-family:'Poppins',sans-serif;
                    transition:all 0.3s ease;
                "
                onmouseover="this.style.transform='translateY(-2px)'"
                onmouseout="this.style.transform=''">
                    <i class="fas fa-paper-plane"></i> Send Another
                </button>
            </div>

            <!-- ══ THE FORM ══ -->
            <form id="contactForm" novalidate>

                <!-- Honeypot -->
                <input type="text"
                       name="website"
                       style="display:none;"
                       tabindex="-1"
                       autocomplete="off">

                <!-- Row 1: Name + Email -->
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:1rem;">

                    <!-- Name -->
                    <div>
                        <label class="form-label" for="name">
                            <i class="fas fa-user" style="margin-right:0.3rem;"></i>
                            Full Name *
                        </label>
                        <div class="input-wrap">
                            <i class="fas fa-user input-icon"></i>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   class="form-input"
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
                    <div>
                        <label class="form-label" for="email">
                            <i class="fas fa-envelope" style="margin-right:0.3rem;"></i>
                            Email Address *
                        </label>
                        <div class="input-wrap">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   class="form-input"
                                   placeholder="your@email.com"
                                   autocomplete="email">
                        </div>
                        <div class="field-error" id="emailError">
                            <i class="fas fa-exclamation-circle"></i>
                            Valid email is required.
                        </div>
                    </div>
                </div>

                <!-- Row 2: Phone + Subject -->
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:1rem;">

                    <!-- Phone -->
                    <div>
                        <label class="form-label" for="phone">
                            <i class="fab fa-whatsapp" style="margin-right:0.3rem;"></i>
                            Phone / WhatsApp
                        </label>
                        <div class="input-wrap">
                            <i class="fas fa-phone input-icon"></i>
                            <input type="tel"
                                   id="phone"
                                   name="phone"
                                   class="form-input"
                                   placeholder="+93 xxx xxx xxxx"
                                   maxlength="30"
                                   autocomplete="tel">
                        </div>
                    </div>

                    <!-- Subject -->
                    <div>
                        <label class="form-label" for="subject">
                            <i class="fas fa-tag" style="margin-right:0.3rem;"></i>
                            Subject *
                        </label>
                        <div class="input-wrap">
                            <i class="fas fa-tag input-icon"></i>
                            <select id="subject" name="subject" class="form-select">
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
                    <label class="form-label">
                        <i class="fas fa-dollar-sign" style="margin-right:0.3rem;"></i>
                        Project Budget
                    </label>
                    <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:0.5rem;">
                        <?php
                        $budgets = ['< $500', '$500–1K', '$1K–5K', '$5K+'];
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
                <div style="margin-bottom:1rem;">
                    <label class="form-label" for="message">
                        <i class="fas fa-comment-dots" style="margin-right:0.3rem;"></i>
                        Your Message *
                    </label>
                    <div class="input-wrap">
                        <i class="fas fa-comment-dots input-icon input-icon-textarea"></i>
                        <textarea id="message"
                                  name="message"
                                  class="form-textarea"
                                  placeholder="Tell me about your project, goals, timeline, budget..."
                                  maxlength="1000"
                                  oninput="updateCharCount(this)"></textarea>
                    </div>
                    <div style="
                        display:flex; justify-content:space-between;
                        align-items:center; margin-top:0.25rem;
                    ">
                        <div class="field-error" id="messageError">
                            <i class="fas fa-exclamation-circle"></i>
                            Message is required (min 10 characters).
                        </div>
                        <span id="charCount"
                              style="font-size:0.72rem; color:#94a3b8; margin-left:auto;">
                            0 / 1000
                        </span>
                    </div>
                </div>

                <!-- Submit -->
                <button type="submit"
                        class="submit-btn"
                        id="submitBtn">
                    <i class="fas fa-paper-plane"></i>
                    <span>Send Message</span>
                </button>

                <p style="
                    text-align:center; font-size:0.72rem;
                    color:#94a3b8; margin-top:0.75rem;
                    display:flex; align-items:center;
                    justify-content:center; gap:0.4rem;
                ">
                    <i class="fas fa-lock" style="color:#6366f1; font-size:0.65rem;"></i>
                    Your info is private and never shared.
                </p>
            </form>
        </div>

        <!-- ══ CONTACT INFO SIDEBAR ══ -->
        <div style="display:flex; flex-direction:column; gap:1.25rem;">

            <!-- Direct Contact -->
            <div class="glass-card">
                <div class="glass-card-top"></div>
                <div class="section-label" style="margin-bottom:1.25rem;">Direct Contact</div>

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
                       class="contact-info-item">
                        <div class="contact-icon"
                             style="background:<?= $c['bg'] ?>; color:<?= $c['color'] ?>;">
                            <i class="<?= $c['icon'] ?>"></i>
                        </div>
                        <div style="min-width:0; overflow:hidden;">
                            <p style="font-size:0.7rem; color:#94a3b8; font-weight:500;">
                                <?= $c['label'] ?>
                            </p>
                            <p style="font-size:0.82rem; font-weight:600;
                                      overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                <?= $c['value'] ?>
                            </p>
                        </div>
                        <i class="fas fa-arrow-right"
                           style="color:#94a3b8; font-size:0.72rem; flex-shrink:0; margin-left:auto;"></i>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- Social Media -->
            <div class="glass-card">
                <div class="glass-card-top"></div>
                <div class="section-label" style="margin-bottom:1.25rem;">Social Media</div>

                <?php
                $socials = [
                    [
                        'href'  => 'https://github.com/mehdiAzizi6367',
                        'icon'  => 'fab fa-github',
                        'name'  => 'GitHub',
                        'user'  => '@mehdiAzizi6367',
                        'bg'    => 'linear-gradient(135deg,#24292e,#40484f)',
                    ],
                    [
                        'href'  => 'https://www.facebook.com/profile.php?id=100088910771928',
                        'icon'  => 'fab fa-facebook-f',
                        'name'  => 'Facebook',
                        'user'  => 'Sami ullah Azizi',
                        'bg'    => 'linear-gradient(135deg,#1877f2,#0c5fcb)',
                    ],
                ];
                foreach ($socials as $s): ?>
                    <a href="<?= $s['href'] ?>"
                       target="_blank"
                       class="contact-info-item">
                        <div class="contact-icon"
                             style="background:<?= $s['bg'] ?>; color:white;">
                            <i class="<?= $s['icon'] ?>"></i>
                        </div>
                        <div>
                            <p style="font-size:0.85rem; font-weight:700;">
                                <?= $s['name'] ?>
                            </p>
                            <p style="font-size:0.75rem; color:#6366f1; font-weight:500;">
                                <?= $s['user'] ?>
                            </p>
                        </div>
                        <i class="fas fa-external-link-alt"
                           style="color:#94a3b8; font-size:0.7rem; margin-left:auto;"></i>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- Response time -->
            <div style="
                padding:1.1rem 1.25rem; border-radius:16px;
                background:rgba(99,102,241,0.08);
                border:1px solid rgba(99,102,241,0.2);
                display:flex; align-items:center; gap:0.75rem;
            ">
                <i class="fas fa-clock" style="color:#6366f1;"></i>
                <div>
                    <p style="font-size:0.78rem; font-weight:600; color:#6366f1;">
                        Response Time
                    </p>
                    <p style="font-size:0.75rem; color:#94a3b8; margin-top:0.1rem;">
                        Usually within <strong style="color:#e2e8f0;">2 hours</strong>
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="assets/js/app.js"></script>
<script>
/* ===== THEME SYNC ===== */
const saved = localStorage.getItem('theme') || 'light';
document.body.className = saved + '-mode';

/* ===== PAGE PROGRESS ===== */
window.addEventListener('scroll', () => {
    const s = window.scrollY;
    const h = document.documentElement.scrollHeight - window.innerHeight;
    document.getElementById('pageProgress').style.width = (s/h*100) + '%';
});

/* ===== CHAR COUNTER ===== */
function updateCharCount(el) {
    const len = el.value.length;
    const el2 = document.getElementById('charCount');
    el2.textContent = len + ' / 1000';
    el2.style.color = len > 800 ? '#f59e0b' : len > 950 ? '#ef4444' : '#94a3b8';
}

/* ===== BUDGET SELECT ===== */
function selectBudget(btn) {
    document.querySelectorAll('.budget-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('budgetInput').value = btn.dataset.budget;
}

/* ===== QUICK CHIP ===== */
function useChip(btn, text) {
    document.getElementById('message').value = text + ' ';
    document.querySelectorAll('.quick-chip').forEach(c => {
        c.style.background = ''; c.style.color = '';
    });
    btn.style.background = 'linear-gradient(135deg,#6366f1,#8b5cf6)';
    btn.style.color = 'white';
    document.getElementById('message').focus();
}

/* ===== VALIDATION HELPER ===== */
function setError(inputId, errorId, show) {
    const input = document.getElementById(inputId);
    const error = document.getElementById(errorId);
    if (show) {
        input.classList.add('is-error');
        input.classList.remove('is-success');
        error.classList.add('show');
    } else {
        input.classList.remove('is-error');
        input.classList.add('is-success');
        error.classList.remove('show');
    }
}

/* ===== FORM SUBMIT ===== */

    /* ===== FORM SUBMIT ===== */
document.getElementById('contactForm')
    .addEventListener('submit', async function(e) {
        e.preventDefault();

        // ── Honeypot ──
        if (this.querySelector('[name="website"]').value) return;

        // ── Get values ──
        const name    = document.getElementById('name').value.trim();
        const email   = document.getElementById('email').value.trim();
        const subject = document.getElementById('subject').value;
        const message = document.getElementById('message').value.trim();
        const emailReg = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        // ── Validate ──
        let valid = true;

        if (name.length < 2) {
            setError('name', 'nameError', true);
            valid = false;
        } else {
            setError('name', 'nameError', false);
        }

        if (!emailReg.test(email)) {
            setError('email', 'emailError', true);
            valid = false;
        } else {
            setError('email', 'emailError', false);
        }

        if (!subject) {
            setError('subject', 'subjectError', true);
            valid = false;
        } else {
            setError('subject', 'subjectError', false);
        }

        if (message.length < 10) {
            setError('message', 'messageError', true);
            valid = false;
        } else {
            setError('message', 'messageError', false);
        }

        if (!valid) return;

        // ── Loading state ──
        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.innerHTML = `
            <i class="fas fa-spinner fa-spin"></i>
            <span>Sending...</span>
        `;

        try {
            const formData = new FormData(this);

            // ✅ RELATIVE URL - always works no matter folder name
            const response = await fetch('includes/send_mail.php', {
                method: 'POST',
                body: formData
            });

            const rawText = await response.text();

            let result;
            try {
                result = JSON.parse(rawText);
            } catch (err) {
                btn.disabled = false;
                btn.innerHTML = `
                    <i class="fas fa-paper-plane"></i>
                    <span>Send Message</span>
                `;
                console.error('Server response:', rawText);
                alert('Server error. Check console for details.');
                return;
            }

            if (result.success) {
                // ── Show success ──
                document.getElementById('contactForm').style.display = 'none';
                document.getElementById('successBox').classList.add('show');
            } else {
                btn.disabled = false;
                btn.innerHTML = `
                    <i class="fas fa-paper-plane"></i>
                    <span>Send Message</span>
                `;
                alert('Error: ' + (result.message || 'Something went wrong.'));
            }

        } catch (err) {
            btn.disabled = false;
            btn.innerHTML = `
                <i class="fas fa-paper-plane"></i>
                <span>Send Message</span>
            `;
            console.error('Fetch error:', err);
            alert('Connection error: ' + err.message);
        }
    });
</script>
</body>
</html>