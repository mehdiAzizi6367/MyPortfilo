<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Azizi | Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
            transition: background-color 0.5s ease, color 0.5s ease;
        }

        /* ===== LIGHT MODE (Default) ===== */
        body.light-mode {
            background-color: #f8fafc;
            color: #1e293b;
        }

        /* ===== DARK MODE ===== */
        body.dark-mode {
            background-color: #0f172a;
            color: #e2e8f0;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 0.75rem 0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }

        body.light-mode .navbar {
            background: rgba(255, 255, 255, 0.85);
            border-bottom: 1px solid rgba(99, 102, 241, 0.1);
        }

        body.dark-mode .navbar {
            background: rgba(15, 23, 42, 0.85);
            border-bottom: 1px solid rgba(99, 102, 241, 0.2);
        }

        .navbar.scrolled {
            padding: 0.5rem 0;
            box-shadow: 0 10px 40px rgba(99, 102, 241, 0.15);
        }

        body.dark-mode .navbar.scrolled {
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4);
        }

        /* ===== LOGO ===== */
        .logo-container {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            cursor: pointer;
            text-decoration: none;
        }

        .logo-img-wrapper {
            position: relative;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .logo-img-wrapper::before {
            content: '';
            position: absolute;
            inset: -3px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #8b5cf6, #a855f7, #6366f1);
            background-size: 300% 300%;
            animation: gradientSpin 3s ease infinite;
            z-index: -1;
        }

        @keyframes gradientSpin {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .logo-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid white;
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body.dark-mode .logo-img-wrapper img {
            border-color: #1e293b;
        }

        .logo-container:hover .logo-img-wrapper img {
            transform: scale(1.1) rotate(5deg);
        }

        .logo-container:hover .logo-img-wrapper {
            box-shadow: 0 0 20px rgba(99, 102, 241, 0.5);
        }

        .logo-text {
            font-weight: 800;
            font-size: 1.5rem;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.02em;
            transition: all 0.3s ease;
        }

        .logo-text span {
            font-weight: 400;
            font-size: 0.7rem;
            display: block;
            background: none;
            -webkit-text-fill-color: #94a3b8;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            margin-top: -4px;
        }

        .logo-container:hover .logo-text {
            background: linear-gradient(135deg, #8b5cf6, #6366f1);
            -webkit-background-clip: text;
            background-clip: text;
        }

        /* ===== NAV LINKS ===== */
        .nav-links {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-link {
            position: relative;
            padding: 0.5rem 1.25rem;
            font-weight: 500;
            font-size: 0.9rem;
            text-decoration: none;
            border-radius: 50px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
        }

        body.light-mode .nav-link {
            color: #475569;
        }

        body.dark-mode .nav-link {
            color: #94a3b8;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 50px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            opacity: 0;
            transform: scale(0.8);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .nav-link:hover::before,
        .nav-link.active::before {
            opacity: 1;
            transform: scale(1);
        }

        .nav-link span {
            position: relative;
            z-index: 1;
            transition: color 0.3s ease;
        }

        .nav-link:hover span,
        .nav-link.active span {
            color: white;
        }

        .nav-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
        }

        /* Active indicator dot */
        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: 4px;
            left: 50%;
            transform: translateX(-50%);
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background: white;
            z-index: 2;
            animation: pulse 2s ease infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: translateX(-50%) scale(1); }
            50% { opacity: 0.5; transform: translateX(-50%) scale(1.5); }
        }

        /* ===== RIGHT SECTION ===== */
        .nav-right {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        /* ===== DARK MODE TOGGLE ===== */
        .theme-toggle {
            position: relative;
            width: 56px;
            height: 30px;
            border-radius: 50px;
            border: none;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
        }

        body.light-mode .theme-toggle {
            background: linear-gradient(135deg, #bfdbfe, #93c5fd);
            box-shadow: 0 2px 10px rgba(147, 197, 253, 0.5);
        }

        body.dark-mode .theme-toggle {
            background: linear-gradient(135deg, #1e1b4b, #312e81);
            box-shadow: 0 2px 10px rgba(99, 102, 241, 0.3);
        }

        .theme-toggle:hover {
            transform: scale(1.1);
        }

        .toggle-thumb {
            position: absolute;
            top: 3px;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
        }

        body.light-mode .toggle-thumb {
            left: 3px;
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            box-shadow: 0 0 10px rgba(251, 191, 36, 0.5);
        }

        body.dark-mode .toggle-thumb {
            left: 29px;
            background: linear-gradient(135deg, #c4b5fd, #8b5cf6);
            box-shadow: 0 0 10px rgba(139, 92, 246, 0.5);
        }

        /* Stars in dark mode toggle */
        .toggle-stars {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        body.dark-mode .toggle-stars {
            opacity: 1;
        }

        .toggle-star {
            position: absolute;
            width: 2px;
            height: 2px;
            background: white;
            border-radius: 50%;
            animation: twinkle 1.5s ease infinite;
        }

        .toggle-star:nth-child(1) { top: 6px; left: 8px; animation-delay: 0s; }
        .toggle-star:nth-child(2) { top: 14px; left: 14px; animation-delay: 0.5s; }
        .toggle-star:nth-child(3) { top: 8px; left: 20px; animation-delay: 1s; }

        @keyframes twinkle {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.3; transform: scale(0.5); }
        }

        /* Clouds in light mode */
        .toggle-clouds {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        body.light-mode .toggle-clouds {
            opacity: 1;
        }

        .toggle-cloud {
            position: absolute;
            background: rgba(255, 255, 255, 0.7);
            border-radius: 50px;
            height: 4px;
        }

        .toggle-cloud:nth-child(1) { width: 10px; top: 10px; right: 6px; }
        .toggle-cloud:nth-child(2) { width: 6px; top: 18px; right: 12px; }

        /* ===== CTA BUTTON ===== */
        .cta-btn {
            position: relative;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            font-size: 0.85rem;
            font-family: 'Poppins', sans-serif;
            color: white;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border: none;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .cta-btn::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, #8b5cf6, #a855f7);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .cta-btn:hover::before {
            opacity: 1;
        }

        .cta-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.5);
        }

        .cta-btn:active {
            transform: translateY(0);
        }

        .cta-btn span,
        .cta-btn i {
            position: relative;
            z-index: 1;
        }

        .cta-btn i {
            transition: transform 0.3s ease;
        }

        .cta-btn:hover i {
            transform: translateX(3px);
        }

        /* ===== MOBILE MENU BUTTON ===== */
        .mobile-toggle {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 8px;
            border: none;
            background: transparent;
            z-index: 1001;
        }

        .mobile-toggle .bar {
            width: 25px;
            height: 2.5px;
            border-radius: 50px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body.light-mode .mobile-toggle .bar {
            background: #475569;
        }

        body.dark-mode .mobile-toggle .bar {
            background: #e2e8f0;
        }

        .mobile-toggle.active .bar:nth-child(1) {
            transform: rotate(45deg) translate(5px, 5px);
        }

        .mobile-toggle.active .bar:nth-child(2) {
            opacity: 0;
            transform: translateX(-10px);
        }

        .mobile-toggle.active .bar:nth-child(3) {
            transform: rotate(-45deg) translate(5px, -5px);
        }

        /* ===== MOBILE OVERLAY ===== */
        .mobile-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            z-index: 998;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .mobile-overlay.active {
            opacity: 1;
        }

        /* ===== MOBILE MENU ===== */
        .mobile-menu {
            display: none;
            position: fixed;
            top: 0;
            right: -100%;
            width: 300px;
            height: 100vh;
            padding: 6rem 2rem 2rem;
            z-index: 999;
            transition: right 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            overflow-y: auto;
        }

        body.light-mode .mobile-menu {
            background: rgba(255, 255, 255, 0.98);
            box-shadow: -10px 0 40px rgba(0, 0, 0, 0.1);
        }

        body.dark-mode .mobile-menu {
            background: rgba(15, 23, 42, 0.98);
            box-shadow: -10px 0 40px rgba(0, 0, 0, 0.5);
        }

        .mobile-menu.active {
            right: 0;
        }

        .mobile-menu .mobile-nav-link {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 1.25rem;
            margin-bottom: 0.5rem;
            font-weight: 500;
            font-size: 1rem;
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s ease;
            opacity: 0;
            transform: translateX(30px);
        }

        body.light-mode .mobile-nav-link {
            color: #475569;
        }

        body.dark-mode .mobile-nav-link {
            color: #94a3b8;
        }

        .mobile-menu.active .mobile-nav-link {
            opacity: 1;
            transform: translateX(0);
        }

        .mobile-nav-link:nth-child(1) { transition-delay: 0.1s; }
        .mobile-nav-link:nth-child(2) { transition-delay: 0.15s; }
        .mobile-nav-link:nth-child(3) { transition-delay: 0.2s; }
        .mobile-nav-link:nth-child(4) { transition-delay: 0.25s; }

        .mobile-nav-link:hover,
        .mobile-nav-link.active {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            transform: translateX(5px);
        }

        .mobile-nav-link i {
            width: 20px;
            text-align: center;
            font-size: 0.9rem;
        }

        .mobile-menu .mobile-cta {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            width: 100%;
            padding: 0.9rem;
            margin-top: 1.5rem;
            font-weight: 600;
            font-size: 0.95rem;
            font-family: 'Poppins', sans-serif;
            color: white;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border: none;
            border-radius: 12px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
            opacity: 0;
            transform: translateY(20px);
        }

        .mobile-menu.active .mobile-cta {
            opacity: 1;
            transform: translateY(0);
            transition-delay: 0.3s;
        }

        .mobile-cta:hover {
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.5);
            transform: translateY(-2px) !important;
        }

        /* Mobile menu divider */
        .mobile-divider {
            height: 1px;
            margin: 1.5rem 0;
            opacity: 0;
            transform: scaleX(0);
            transition: all 0.4s ease 0.3s;
        }

        body.light-mode .mobile-divider {
            background: linear-gradient(90deg, transparent, #e2e8f0, transparent);
        }

        body.dark-mode .mobile-divider {
            background: linear-gradient(90deg, transparent, #334155, transparent);
        }

        .mobile-menu.active .mobile-divider {
            opacity: 1;
            transform: scaleX(1);
        }

        /* Mobile social links */
        .mobile-socials {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 1.5rem;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.4s ease 0.35s;
        }

        .mobile-menu.active .mobile-socials {
            opacity: 1;
            transform: translateY(0);
        }

        .mobile-social-link {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        body.light-mode .mobile-social-link {
            background: #f1f5f9;
            color: #64748b;
        }

        body.dark-mode .mobile-social-link {
            background: #1e293b;
            color: #94a3b8;
        }

        .mobile-social-link:hover {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(99, 102, 241, 0.4);
        }

        /* ===== HERO SECTION ===== */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding-top: 80px;
            position: relative;
            overflow: hidden;
        }

        .hero-bg-gradient {
            position: absolute;
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.3;
            animation: float 6s ease-in-out infinite;
        }

        .hero-bg-gradient:nth-child(1) {
            width: 500px;
            height: 500px;
            background: #6366f1;
            top: -100px;
            right: -100px;
        }

        .hero-bg-gradient:nth-child(2) {
            width: 400px;
            height: 400px;
            background: #8b5cf6;
            bottom: -50px;
            left: -50px;
            animation-delay: 2s;
        }

        .hero-bg-gradient:nth-child(3) {
            width: 300px;
            height: 300px;
            background: #a855f7;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation-delay: 4s;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0); }
            33% { transform: translate(30px, -30px); }
            66% { transform: translate(-20px, 20px); }
        }

        .hero-content {
            text-align: center;
            position: relative;
            z-index: 1;
            max-width: 800px;
            padding: 0 2rem;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1.25rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 2rem;
            animation: fadeInUp 0.8s ease forwards;
            opacity: 0;
        }

        body.light-mode .hero-badge {
            background: rgba(99, 102, 241, 0.1);
            color: #6366f1;
            border: 1px solid rgba(99, 102, 241, 0.2);
        }

        body.dark-mode .hero-badge {
            background: rgba(99, 102, 241, 0.15);
            color: #a5b4fc;
            border: 1px solid rgba(99, 102, 241, 0.3);
        }

        .hero-badge .status-dot {
            width: 8px;
            height: 8px;
            background: #22c55e;
            border-radius: 50%;
            animation: statusPulse 2s ease infinite;
        }

        @keyframes statusPulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.5); }
            50% { box-shadow: 0 0 0 6px rgba(34, 197, 94, 0); }
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 1.5rem;
            animation: fadeInUp 0.8s ease 0.2s forwards;
            opacity: 0;
        }

        .hero-title .gradient-text {
            background: linear-gradient(135deg, #6366f1, #8b5cf6, #a855f7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-subtitle {
            font-size: 1.15rem;
            line-height: 1.7;
            margin-bottom: 2.5rem;
            animation: fadeInUp 0.8s ease 0.4s forwards;
            opacity: 0;
        }

        body.light-mode .hero-subtitle {
            color: #64748b;
        }

        body.dark-mode .hero-subtitle {
            color: #94a3b8;
        }

        .hero-buttons {
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
            animation: fadeInUp 0.8s ease 0.6s forwards;
            opacity: 0;
        }

        .hero-btn {
            padding: 0.85rem 2rem;
            font-weight: 600;
            font-size: 0.95rem;
            font-family: 'Poppins', sans-serif;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .hero-btn-primary {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            border: none;
        }

        .hero-btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.5);
        }

        .hero-btn-secondary {
            background: transparent;
            border: 2px solid;
        }

        body.light-mode .hero-btn-secondary {
            border-color: #e2e8f0;
            color: #475569;
        }

        body.dark-mode .hero-btn-secondary {
            border-color: #334155;
            color: #94a3b8;
        }

        .hero-btn-secondary:hover {
            transform: translateY(-3px);
            border-color: #6366f1;
            color: #6366f1;
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.2);
        }

        .hero-btn i {
            transition: transform 0.3s ease;
        }

        .hero-btn-primary:hover i {
            transform: translateX(3px);
        }

        .hero-btn-secondary:hover i {
            animation: bounceDown 1s ease infinite;
        }

        @keyframes bounceDown {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(4px); }
        }

        /* Scroll indicator */
        .scroll-indicator {
            position: absolute;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
            animation: fadeInUp 0.8s ease 0.8s forwards;
            opacity: 0;
        }

        .scroll-mouse {
            width: 26px;
            height: 40px;
            border-radius: 50px;
            position: relative;
        }

        body.light-mode .scroll-mouse {
            border: 2px solid #cbd5e1;
        }

        body.dark-mode .scroll-mouse {
            border: 2px solid #475569;
        }

        .scroll-mouse::after {
            content: '';
            position: absolute;
            top: 8px;
            left: 50%;
            transform: translateX(-50%);
            width: 3px;
            height: 8px;
            border-radius: 50px;
            background: #6366f1;
            animation: scrollDown 2s ease infinite;
        }

        @keyframes scrollDown {
            0% { opacity: 1; top: 8px; }
            100% { opacity: 0; top: 24px; }
        }

        .scroll-text {
            font-size: 0.7rem;
            font-weight: 500;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        body.light-mode .scroll-text {
            color: #94a3b8;
        }

        body.dark-mode .scroll-text {
            color: #64748b;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1024px) {
            .nav-links {
                display: none;
            }

            .cta-btn {
                display: none;
            }

            .mobile-toggle {
                display: flex;
            }

            .mobile-menu,
            .mobile-overlay {
                display: block;
            }

            .hero-title {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 640px) {
            .hero-title {
                font-size: 2rem;
            }

            .hero-subtitle {
                font-size: 1rem;
            }

            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }

            .hero-btn {
                width: 100%;
                max-width: 280px;
                justify-content: center;
            }

            .mobile-menu {
                width: 100%;
            }
        }

        /* ===== Particles ===== */
        .particle {
            position: fixed;
            pointer-events: none;
            border-radius: 50%;
            opacity: 0;
        }

        body.dark-mode .particle {
            background: rgba(99, 102, 241, 0.3);
        }

        body.light-mode .particle {
            background: rgba(99, 102, 241, 0.15);
        }
    </style>
</head>
<body class="light-mode">

    <!-- ===== NAVBAR ===== -->
    <nav class="navbar" id="navbar">
        <div style="max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; display: flex; justify-content: space-between; align-items: center;">
            
            <!-- Logo -->
            <a href="#" class="logo-container" id="logo">
                <div class="logo-img-wrapper">
                    <img src="assets/images/Azizi log.png" alt="Azizi Logo" onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><rect fill=%22%236366f1%22 width=%22100%22 height=%22100%22 rx=%2250%22/><text x=%2250%25%22 y=%2255%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22white%22 font-family=%22Poppins%22 font-size=%2240%22 font-weight=%22700%22>A</text></svg>'">
                </div>
                <div class="logo-text">
                    Azizi
                    <span>Portfolio</span>
                </div>
            </a>

            <!-- Nav Links (Desktop) -->
            <div class="nav-links" id="navLinks">
                <a href="index.php" class="nav-link active"><span>Home</span></a>
                <a href="about.php" class="nav-link"><span>About</span></a>
                <a href="project.php" class="nav-link"><span>Projects</span></a>
                <a href="contacts.php" class="nav-link"><span>Contact</span></a>
            </div>

            <!-- Right Section -->
            <div class="nav-right">
                <!-- Theme Toggle -->
                <button class="theme-toggle" id="themeToggle" aria-label="Toggle dark mode">
                    <div class="toggle-stars">
                        <div class="toggle-star"></div>
                        <div class="toggle-star"></div>
                        <div class="toggle-star"></div>
                    </div>
                    <div class="toggle-clouds">
                        <div class="toggle-cloud"></div>
                        <div class="toggle-cloud"></div>
                    </div>
                    <div class="toggle-thumb">
                        <i class="fas fa-sun" id="toggleIconSun" style="font-size: 0.65rem; color: white;"></i>
                        <i class="fas fa-moon" id="toggleIconMoon" style="font-size: 0.65rem; color: white; display: none;"></i>
                    </div>
                </button>

                <!-- CTA Button -->
                <a href="#contact" class="cta-btn">
                    <span>Hire Me</span>
                    <i class="fas fa-arrow-right"></i>
                </a>

                <!-- Mobile Toggle -->
                <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle menu">
                    <div class="bar"></div>
                    <div class="bar"></div>
                    <div class="bar"></div>
                </button>
            </div>
        </div>
    </nav>

    <!-- Mobile Overlay -->
    <div class="mobile-overlay" id="mobileOverlay"></div>

    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobileMenu">
        <a href="#home" class="mobile-nav-link active">
            <i class="fas fa-home"></i>
            <span>Home</span>
        </a>
        <a href="#about" class="mobile-nav-link">
            <i class="fas fa-user"></i>
            <span>About</span>
        </a>
        <a href="#projects" class="mobile-nav-link">
            <i class="fas fa-code"></i>
            <span>Projects</span>
        </a>
        <a href="#contact" class="mobile-nav-link">
            <i class="fas fa-envelope"></i>
            <span>Contact</span>
        </a>

        <div class="mobile-divider"></div>

        <a href="#contact" class="mobile-cta">
            <i class="fas fa-paper-plane"></i>
            <span>Hire Me</span>
        </a>

        <div class="mobile-socials">
            <a href="#" class="mobile-social-link" aria-label="GitHub">
                <i class="fab fa-github"></i>
            </a>
            <a href="#" class="mobile-social-link" aria-label="LinkedIn">
                <i class="fab fa-linkedin-in"></i>
            </a>
            <a href="#" class="mobile-social-link" aria-label="Twitter">
                <i class="fab fa-twitter"></i>
            </a>
            <a href="#" class="mobile-social-link" aria-label="Dribbble">
                <i class="fab fa-dribbble"></i>
            </a>
        </div>
    </div>

    <!-- ===== HERO SECTION ===== -->
    <section class="hero" id="home">
        <div class="hero-bg-gradient"></div>
        <div class="hero-bg-gradient"></div>
        <div class="hero-bg-gradient"></div>

        <div class="hero-content">
            <div class="hero-badge">
                <div class="status-dot"></div>
                Available for freelance work
            </div>

            <h1 class="hero-title">
                Hi, I'm <span class="gradient-text">Azizi</span><br>
                Creative Developer &<br>
                <span class="gradient-text">UI/UX Designer</span>
            </h1>

            <p class="hero-subtitle">
                I craft beautiful, high-performance digital experiences that leave 
                lasting impressions. Let's build something extraordinary together.
            </p>

            <div class="hero-buttons">
                <a href="#projects" class="hero-btn hero-btn-primary">
                    <span>View My Work</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
                <a href="#" class="hero-btn hero-btn-secondary">
                    <i class="fas fa-download"></i>
                    <span>Download CV</span>
                </a>
            </div>
        </div>

        <div class="scroll-indicator">
            <div class="scroll-mouse"></div>
            <span class="scroll-text">Scroll Down</span>
        </div>
    </section>

    <!-- ===== Spacer for scroll testing ===== -->
    <div style="height: 200vh;"></div>

    <script>
        // ===== THEME TOGGLE =====
        const themeToggle = document.getElementById('themeToggle');
        const body = document.body;
        const sunIcon = document.getElementById('toggleIconSun');
        const moonIcon = document.getElementById('toggleIconMoon');

        // Check saved theme
        const savedTheme = localStorage.getItem('theme') || 'light';
        body.className = savedTheme + '-mode';
        updateThemeIcons(savedTheme);

        themeToggle.addEventListener('click', () => {
            const isLight = body.classList.contains('light-mode');
            const newTheme = isLight ? 'dark' : 'light';
            
            body.classList.remove('light-mode', 'dark-mode');
            body.classList.add(newTheme + '-mode');
            localStorage.setItem('theme', newTheme);
            updateThemeIcons(newTheme);

            // Create ripple effect
            createThemeRipple();
        });

        function updateThemeIcons(theme) {
            if (theme === 'dark') {
                sunIcon.style.display = 'none';
                moonIcon.style.display = 'inline';
            } else {
                sunIcon.style.display = 'inline';
                moonIcon.style.display = 'none';
            }
        }

        function createThemeRipple() {
            const btn = themeToggle;
            const rect = btn.getBoundingClientRect();
            const ripple = document.createElement('div');
            
            ripple.style.cssText = `
                position: fixed;
                left: ${rect.left + rect.width / 2}px;
                top: ${rect.top + rect.height / 2}px;
                width: 10px;
                height: 10px;
                border-radius: 50%;
                background: ${body.classList.contains('dark-mode') ? 'rgba(15, 23, 42, 0.3)' : 'rgba(248, 250, 252, 0.3)'};
                transform: translate(-50%, -50%) scale(0);
                transition: transform 0.6s ease, opacity 0.6s ease;
                pointer-events: none;
                z-index: 9999;
            `;
            
            document.body.appendChild(ripple);
            
            requestAnimationFrame(() => {
                ripple.style.transform = 'translate(-50%, -50%) scale(300)';
                ripple.style.opacity = '0';
            });
            
            setTimeout(() => ripple.remove(), 700);
        }

        // ===== NAVBAR SCROLL EFFECT =====
        const navbar = document.getElementById('navbar');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // ===== NAV LINK ACTIVE STATE =====
        const navLinks = document.querySelectorAll('.nav-link');

        navLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                navLinks.forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Intersection Observer for active nav
        const sections = document.querySelectorAll('section[id]');

        const observerOptions = {
            threshold: 0.3,
            rootMargin: '-80px 0px 0px 0px'
        };

        const sectionObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const id = entry.target.getAttribute('id');
                    
                    // Desktop
                    navLinks.forEach(link => {
                        link.classList.remove('active');
                        if (link.getAttribute('href') === `#${id}`) {
                            link.classList.add('active');
                        }
                    });

                    // Mobile
                    document.querySelectorAll('.mobile-nav-link').forEach(link => {
                        link.classList.remove('active');
                        if (link.getAttribute('href') === `#${id}`) {
                            link.classList.add('active');
                        }
                    });
                }
            });
        }, observerOptions);

        sections.forEach(section => sectionObserver.observe(section));

        // ===== MOBILE MENU =====
        const mobileToggle = document.getElementById('mobileToggle');
        const mobileMenu = document.getElementById('mobileMenu');
        const mobileOverlay = document.getElementById('mobileOverlay');
        const mobileNavLinks = document.querySelectorAll('.mobile-nav-link, .mobile-cta');

        function openMobileMenu() {
            mobileToggle.classList.add('active');
            mobileMenu.classList.add('active');
            mobileOverlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeMobileMenu() {
            mobileToggle.classList.remove('active');
            mobileMenu.classList.remove('active');
            mobileOverlay.classList.remove('active');
            document.body.style.overflow = '';
        }

        mobileToggle.addEventListener('click', () => {
            if (mobileMenu.classList.contains('active')) {
                closeMobileMenu();
            } else {
                openMobileMenu();
            }
        });

        mobileOverlay.addEventListener('click', closeMobileMenu);

        mobileNavLinks.forEach(link => {
            link.addEventListener('click', () => {
                closeMobileMenu();
                
                // Update active state
                document.querySelectorAll('.mobile-nav-link').forEach(l => l.classList.remove('active'));
                if (link.classList.contains('mobile-nav-link')) {
                    link.classList.add('active');
                }
            });
        });

        // Close on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeMobileMenu();
            }
        });

        // ===== SMOOTH SCROLL =====
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // ===== CURSOR PARTICLES =====
        let particleTimeout;
        
        document.addEventListener('mousemove', (e) => {
            clearTimeout(particleTimeout);
            particleTimeout = setTimeout(() => {
                createParticle(e.clientX, e.clientY);
            }, 50);
        });

        function createParticle(x, y) {
            const particle = document.createElement('div');
            particle.classList.add('particle');
            
            const size = Math.random() * 6 + 2;
            
            particle.style.cssText = `
                position: fixed;
                left: ${x}px;
                top: ${y}px;
                width: ${size}px;
                height: ${size}px;
                pointer-events: none;
                border-radius: 50%;
                z-index: 9998;
                opacity: 0.6;
                transition: all ${Math.random() * 1 + 0.5}s ease;
            `;
            
            if (body.classList.contains('dark-mode')) {
                particle.style.background = `rgba(${99 + Math.random() * 40}, ${102 + Math.random() * 40}, 241, 0.4)`;
            } else {
                particle.style.background = `rgba(${99 + Math.random() * 40}, ${102 + Math.random() * 40}, 241, 0.2)`;
            }
            
            document.body.appendChild(particle);
            
            requestAnimationFrame(() => {
                particle.style.opacity = '0';
                particle.style.transform = `translate(${Math.random() * 40 - 20}px, ${Math.random() * 40 - 20}px) scale(0)`;
            });
            
            setTimeout(() => particle.remove(), 1500);
        }

        // ===== LOGO ANIMATION =====
        const logo = document.getElementById('logo');
        
        logo.addEventListener('click', (e) => {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        // ===== TYPE EFFECT ON LOAD =====
        console.log('%c🚀 Azizi Portfolio', 'font-size: 24px; font-weight: bold; color: #6366f1;');
        console.log('%cDesigned & Developed with ❤️', 'font-size: 14px; color: #8b5cf6;');
    </script>
</body>
</html>