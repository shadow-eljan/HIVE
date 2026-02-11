<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to HIVE - HMS Platform</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Be Vietnam Pro', 'ui-sans-serif', 'system-ui'],
                    },
                    colors: {
                        'crimson': '#DC142C',
                        'amber': '#FFC007',
                        'charcoal': '#333333',
                        'jack-grey': '#EFEFEF',
                    }
                }
            }
        }
    </script>
    
    <style>
        /* ═══════════════════════════════════════════
           DESIGN SYSTEM — Apple/Google Inspired
           ═══════════════════════════════════════════ */
        :root {
            /* HMS Palette */
            --accent:       #DC143C;
            --accent-08:    rgba(220, 20, 60, 0.08);
            --accent-12:    rgba(220, 20, 60, 0.12);
            --amber:        #FFC107;
            --ink:          #1d1d1f;
            --ink-80:       rgba(29, 29, 31, 0.80);
            --ink-60:       rgba(29, 29, 31, 0.60);
            --ink-40:       rgba(29, 29, 31, 0.40);
            --surface:      #FFFFFF;
            --bg:           #FBFBFD;
            
            /* Typography */
            --font-body:    'Be Vietnam Pro', -apple-system, BlinkMacSystemFont, sans-serif;
            
            /* Motion */
            --ease-out:     cubic-bezier(0.16, 1, 0.3, 1);
            --ease-in-out:  cubic-bezier(0.65, 0, 0.35, 1);
        }
        
        /* ═══════════════════════════════════════════
           BASE RESET
           ═══════════════════════════════════════════ */
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html, body {
            width: 100%;
            height: 100%;
            overflow: hidden;
            font-family: var(--font-body);
            background: var(--bg);
            color: var(--ink);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        /* ═══════════════════════════════════════════
           LAYOUT — Fixed Single Viewport
           ═══════════════════════════════════════════ */
        .welcome-viewport {
            width: 100%;
            height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
            background: 
                radial-gradient(ellipse 80% 50% at 50% -20%, var(--accent-08), transparent),
                radial-gradient(ellipse 60% 40% at 80% 100%, rgba(255, 193, 7, 0.04), transparent),
                var(--bg);
        }
        
        /* Noise texture overlay (subtle grain) */
        .welcome-viewport::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='3.5' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)' opacity='0.015'/%3E%3C/svg%3E");
            pointer-events: none;
            opacity: 0.6;
        }
        
        /* ═══════════════════════════════════════════
           HEADER — Minimal Top Nav
           ═══════════════════════════════════════════ */
        .header {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            padding: 20px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 100;
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            background: rgba(251, 251, 253, 0.72);
            border-bottom: 0.5px solid rgba(29, 29, 31, 0.06);
            animation: slideDown 0.6s var(--ease-out);
        }
        
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.35rem;
            font-weight: 600;
            color: var(--ink);
            letter-spacing: -0.01em;
        }
        
        .logo__image {
            height: 40px;
            width: auto;
            object-fit: contain;
        }
        
        .header__actions {
            display: flex;
            gap: 12px;
        }
        
        /* ═══════════════════════════════════════════
           MAIN CONTENT — Centered
           ═══════════════════════════════════════════ */
        .content {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 0 32px;
            text-align: center;
            position: relative;
            z-index: 1;
        }
        
        /* Brand Mark */
        .brand-mark {
            width: 120px;
            height: 120px;
            margin: 0 auto 32px;
            position: relative;
            animation: fadeIn 0.8s 0.2s var(--ease-out) backwards;
        }
        
        .brand-mark__image {
            width: 100%;
            height: 100%;
            object-fit: contain;
            filter: drop-shadow(0 8px 24px rgba(220, 20, 60, 0.15));
            transition: transform 0.6s var(--ease-out);
        }
        
        .brand-mark:hover .brand-mark__image {
            transform: scale(1.05);
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to   { opacity: 1; }
        }
        
        /* Typography Hierarchy */
        .headline {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 600;
            line-height: 1.1;
            letter-spacing: -0.03em;
            color: var(--ink);
            margin-bottom: 20px;
            animation: fadeInUp 0.8s 0.4s var(--ease-out) backwards;
        }
        
        .headline em {
            font-style: normal;
            font-weight: 400;
            color: var(--accent);
        }
        
        .subheadline {
            font-size: clamp(1.05rem, 2vw, 1.25rem);
            font-weight: 400;
            line-height: 1.6;
            color: var(--ink-60);
            max-width: 560px;
            margin: 0 auto 48px;
            animation: fadeInUp 0.8s 0.6s var(--ease-out) backwards;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* CTA Buttons */
        .cta-group {
            display: flex;
            gap: 16px;
            justify-content: center;
            animation: fadeInUp 0.8s 0.8s var(--ease-out) backwards;
        }
        
        .btn {
            position: relative;
            padding: 15px 32px;
            font-family: var(--font-body);
            font-size: 0.95rem;
            font-weight: 500;
            border-radius: 980px;
            border: none;
            cursor: pointer;
            transition: all 0.4s var(--ease-out);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            overflow: hidden;
            letter-spacing: -0.01em;
        }
        
        /* Primary Button */
        .btn--primary {
            background: var(--ink);
            color: var(--surface);
            box-shadow: 
                0 1px 2px rgba(0, 0, 0, 0.06),
                0 4px 12px rgba(29, 29, 31, 0.12);
        }
        
        .btn--primary::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, var(--accent) 0%, #a01028 100%);
            opacity: 0;
            transition: opacity 0.4s var(--ease-out);
        }
        
        .btn--primary:hover::before {
            opacity: 1;
        }
        
        .btn--primary:hover {
            transform: translateY(-2px);
            box-shadow: 
                0 4px 8px rgba(0, 0, 0, 0.08),
                0 12px 32px rgba(220, 20, 60, 0.24);
        }
        
        .btn--primary span {
            position: relative;
            z-index: 1;
        }
        
        .btn--primary svg {
            position: relative;
            z-index: 1;
            width: 18px;
            height: 18px;
            transition: transform 0.4s var(--ease-out);
        }
        
        .btn--primary:hover svg {
            transform: translateX(4px);
        }
        
        /* Google Sign-In Button */
        .btn--google {
            background: var(--surface);
            color: var(--ink);
            border: 0.5px solid rgba(29, 29, 31, 0.10);
            padding: 15px 28px;
        }
        
        .btn--google:hover {
            background: var(--surface);
            border-color: rgba(29, 29, 31, 0.18);
            transform: translateY(-2px);
            box-shadow: 
                0 2px 8px rgba(0, 0, 0, 0.06),
                0 12px 32px rgba(0, 0, 0, 0.10);
        }
        
        .google-icon {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }
        
        /* ═══════════════════════════════════════════
           FOOTER — Minimal Bottom Info
           ═══════════════════════════════════════════ */
        .footer {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 24px 32px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 32px;
            font-size: 0.8rem;
            color: var(--ink-40);
            border-top: 0.5px solid rgba(29, 29, 31, 0.06);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            background: rgba(251, 251, 253, 0.72);
            z-index: 100;
            animation: slideUp 0.6s 1s var(--ease-out) backwards;
        }
        
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        
        .footer__link {
            color: var(--ink-60);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease;
            letter-spacing: -0.01em;
        }
        
        .footer__link:hover {
            color: var(--accent);
        }
        
        /* ═══════════════════════════════════════════
           RESPONSIVE
           ═══════════════════════════════════════════ */
        @media (max-width: 768px) {
            .header {
                padding: 16px 20px;
            }
            
            .content {
                padding: 0 20px;
            }
            
            .brand-mark {
                width: 90px;
                height: 90px;
                margin-bottom: 24px;
            }
            
            .headline {
                margin-bottom: 16px;
            }
            
            .subheadline {
                margin-bottom: 40px;
            }
            
            .cta-group {
                flex-direction: column;
                width: 100%;
                max-width: 320px;
                gap: 12px;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
            
            .footer {
                padding: 20px;
                gap: 20px;
                flex-wrap: wrap;
            }
        }
        
        @media (max-width: 480px) {
            .footer {
                font-size: 0.75rem;
                gap: 16px;
            }
        }
        
        /* ═══════════════════════════════════════════
           MICRO-INTERACTIONS
           ═══════════════════════════════════════════ */
        
        /* Accessibility */
        .btn:focus-visible {
            outline: 2px solid var(--accent);
            outline-offset: 4px;
        }
        
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
        
        /* ═══════════════════════════════════════════
           LOGIN PANEL — Slide-in from right
           ═══════════════════════════════════════════ */
        .login-panel {
            position: fixed;
            top: 0;
            right: 0;
            width: 100%;
            max-width: 480px;
            height: 100vh;
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(40px) saturate(180%);
            -webkit-backdrop-filter: blur(40px) saturate(180%);
            border-left: 0.5px solid rgba(29, 29, 31, 0.10);
            box-shadow: -8px 0 40px rgba(0, 0, 0, 0.08);
            transform: translateX(100%);
            transition: transform 0.6s var(--ease-out);
            z-index: 200;
            overflow-y: auto;
        }
        
        .login-panel.active {
            transform: translateX(0);
        }
        
        .login-panel__header {
            padding: 24px 32px;
            border-bottom: 0.5px solid rgba(29, 29, 31, 0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .login-panel__title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--ink);
            letter-spacing: -0.02em;
        }
        
        .close-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(29, 29, 31, 0.06);
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .close-btn:hover {
            background: rgba(29, 29, 31, 0.10);
            transform: scale(1.05);
        }
        
        .close-btn svg {
            width: 18px;
            height: 18px;
            stroke: var(--ink-60);
            stroke-width: 2;
            stroke-linecap: round;
        }
        
        .login-panel__content {
            padding: 48px 32px;
        }
        
        /* Auth Header */
        .auth-header {
            text-align: center;
            margin-bottom: 36px;
        }
        
        .auth-header__title {
            font-size: 2rem;
            font-weight: 600;
            color: var(--ink);
            margin-bottom: 10px;
            letter-spacing: -0.02em;
        }
        
        .auth-header__subtitle {
            font-size: 0.95rem;
            color: var(--ink-60);
            line-height: 1.6;
        }
        
        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 16px;
            margin: 28px 0;
        }
        
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 0.5px;
            background: rgba(29, 29, 31, 0.12);
        }
        
        .divider__text {
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--ink-40);
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }
        
        /* Form Elements */
        .form-group {
            margin-bottom: 18px;
        }
        
        .form-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--ink-60);
            margin-bottom: 8px;
            letter-spacing: -0.01em;
        }
        
        .form-input {
            width: 100%;
            padding: 14px 16px;
            font-family: var(--font-body);
            font-size: 0.95rem;
            color: var(--ink);
            background: rgba(255, 255, 255, 0.8);
            border: 1px solid rgba(29, 29, 31, 0.12);
            border-radius: 10px;
            outline: none;
            transition: all 0.2s ease;
        }
        
        .form-input::placeholder {
            color: var(--ink-40);
        }
        
        .form-input:focus {
            background: rgba(255, 255, 255, 1);
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-08);
        }
        
        /* Auth Button */
        .auth-btn {
            width: 100%;
            padding: 14px 24px;
            font-family: var(--font-body);
            font-size: 0.95rem;
            font-weight: 600;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: all 0.3s var(--ease-out);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 8px;
        }
        
        .auth-btn--primary {
            background: var(--accent);
            color: var(--surface);
            box-shadow: 0 2px 8px rgba(220, 20, 60, 0.20);
        }
        
        .auth-btn--primary:hover {
            background: #c01236;
            transform: translateY(-1px);
            box-shadow: 0 4px 16px rgba(220, 20, 60, 0.32);
        }
        
        .auth-btn--secondary {
            background: rgba(255, 255, 255, 0.9);
            color: var(--ink);
            border: 1px solid rgba(29, 29, 31, 0.12);
        }
        
        .auth-btn--secondary:hover {
            background: rgba(255, 255, 255, 1);
            border-color: rgba(29, 29, 31, 0.20);
            transform: translateY(-1px);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        }
        
        /* Footer Note */
        .auth-footer {
            margin-top: 32px;
            padding-top: 24px;
            border-top: 0.5px solid rgba(29, 29, 31, 0.08);
            text-align: center;
            font-size: 0.75rem;
            color: var(--ink-40);
        }
        
        /* Amber accent highlight */
        .auth-footer__highlight {
            color: var(--amber);
            font-weight: 600;
        }
        
        /* Overlay Backdrop */
        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(29, 29, 31, 0.20);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            opacity: 0;
            visibility: hidden;
            transition: all 0.4s var(--ease-out);
            z-index: 150;
        }
        
        .overlay.active {
            opacity: 1;
            visibility: visible;
        }
        
        /* ═══════════════════════════════════════════
           RESPONSIVE — Login Panel
           ═══════════════════════════════════════════ */
        @media (max-width: 768px) {
            .login-panel {
                max-width: 100%;
            }
            
            .login-panel__content {
                padding: 40px 24px;
            }
        }
    </style>
</head>
<body>

    <div class="welcome-viewport">
        
        <!-- ═══════════════════════════════════════════
             HEADER
             ═══════════════════════════════════════════ -->
        <header class="header">
            <div class="logo">
                <img src="{{ asset('images/hive.png') }}" alt="HIVE Logo" class="logo__image">
            </div>
            <div class="header__actions">
                <!-- Could add language selector, help, etc. -->
            </div>
        </header>
        
        <!-- ═══════════════════════════════════════════
             MAIN CONTENT
             ═══════════════════════════════════════════ -->
        <main class="content">
            
            <!-- Brand Mark -->
            <div class="brand-mark">
                <img src="{{ asset('images/hive_logo.png') }}" alt="HIVE" class="brand-mark__image">
            </div>
            
            <!-- Headline -->
            <h1 class="headline">
                Your workspace,<br>
                <em>simplified</em>
            </h1>
            
            <!-- Subheadline -->
            <p class="subheadline">
                Reserve co-working spaces, browse library resources, and manage your academic workflow — all in one seamless platform.
            </p>
            
            <!-- CTA Buttons -->
            <div class="cta-group">
                <!-- Google Sign-In (Primary Action) -->
                <button class="btn btn--google" onclick="openLoginPanel()">
                    <!-- Official Google G Logo -->
                    <svg class="google-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                    <span>Continue with Google</span>
                </button>
                
                <!-- Or traditional sign in -->
                <button class="btn btn--primary" onclick="openLoginPanel()">
                    <span>Sign in</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"/>
                        <polyline points="12 5 19 12 12 19"/>
                    </svg>
                </button>
            </div>
            
        </main>
        
        <!-- ═══════════════════════════════════════════
             FOOTER
             ═══════════════════════════════════════════ -->
        <footer class="footer">
            <a href="#" class="footer__link">About</a>
            <span style="color: var(--ink-40);">•</span>
            <a href="#" class="footer__link">Privacy</a>
            <span style="color: var(--ink-40);">•</span>
            <a href="#" class="footer__link">Terms</a>
            <span style="color: var(--ink-40);">•</span>
            <a href="#" class="footer__link">Support</a>
        </footer>
        
    </div>

    <!-- ═══════════════════════════════════════════
         OVERLAY (Backdrop)
         ═══════════════════════════════════════════ -->
    <div class="overlay" id="overlay" onclick="closeLoginPanel()"></div>

    <!-- ═══════════════════════════════════════════
         LOGIN PANEL (Slide-in from right)
         ═══════════════════════════════════════════ -->
    <aside class="login-panel" id="loginPanel">
        
        <!-- Header -->
        <div class="login-panel__header">
            <h2 class="login-panel__title">Sign in to HIVE</h2>
            <button class="close-btn" onclick="closeLoginPanel()" aria-label="Close">
                <svg viewBox="0 0 24 24">
                    <line x1="18" y1="6" x2="6" y2="18"/>
                    <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>
        
        <!-- Content -->
        <div class="login-panel__content">
            
            <!-- Auth Header -->
            <div class="auth-header">
                <h3 class="auth-header__title">Welcome back</h3>
                <p class="auth-header__subtitle">Sign in to access your workspace and library resources</p>
            </div>
            
            <!-- Google Sign-In Button (Primary) -->
            <a href="{{ route('google.login') }}" class="auth-btn auth-btn--secondary">
                <svg class="google-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" style="width: 20px;">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                </svg>
                Continue with Google
            </a>
            
            <!-- Divider -->
            <div class="divider">
                <span class="divider__text">or</span>
            </div>
            
            <!-- Email Form -->
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="email">Email address</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email"
                        class="form-input" 
                        placeholder="you@university.edu"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password"
                        class="form-input" 
                        placeholder="Enter your password"
                        required
                    >
                </div>
                
                <button type="submit" class="auth-btn auth-btn--primary">
                    Sign In
                </button>
            </form>
            
            <!-- Footer Note -->
            <div class="auth-footer">
                Secured by <span class="auth-footer__highlight">Google OAuth 2.0</span>
            </div>
            
        </div>
        
    </aside>

    <script>
        // ═══════════════════════════════════════════
        // LOGIN PANEL CONTROLLER
        // ═══════════════════════════════════════════
        (function() {
            'use strict';
            
            // Elements
            const overlay = document.getElementById('overlay');
            const loginPanel = document.getElementById('loginPanel');
            
            // ── Open login panel ──
            window.openLoginPanel = function() {
                overlay.classList.add('active');
                loginPanel.classList.add('active');
                document.body.style.overflow = 'hidden';
            };
            
            // ── Close login panel ──
            window.closeLoginPanel = function() {
                overlay.classList.remove('active');
                loginPanel.classList.remove('active');
                document.body.style.overflow = '';
            };
            
            // ── Close on Escape key ──
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && loginPanel.classList.contains('active')) {
                    closeLoginPanel();
                }
            });
            
        })();
        
        // ═══════════════════════════════════════════
        // BRAND MARK INTERACTION
        // ═══════════════════════════════════════════
        (function() {
            const brandMark = document.querySelector('.brand-mark__image');
            const container = document.querySelector('.welcome-viewport');
            
            if (brandMark && container) {
                container.addEventListener('mousemove', function(e) {
                    const rect = brandMark.getBoundingClientRect();
                    const centerX = rect.left + rect.width / 2;
                    const centerY = rect.top + rect.height / 2;
                    
                    const deltaX = (e.clientX - centerX) / 80;
                    const deltaY = (e.clientY - centerY) / 80;
                    
                    brandMark.style.transform = `translate(${deltaX}px, ${deltaY}px) scale(1)`;
                });
                
                container.addEventListener('mouseleave', function() {
                    brandMark.style.transform = 'translate(0, 0) scale(1)';
                });
            }
        })();
    </script>

</body>
</html>
