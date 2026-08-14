<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | iTrak</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Bricolage+Grotesque:opsz,wght@12..96,700;12..96,800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --blue:       #003A8F;
            --blue-dk:    #0040CC;
            --blue-glow:  rgba(0, 87, 255, 0.25);
            --yellow:     #FFD200;
            --yellow-lt:  #FFF9D6;
            --ink:        #0A0E1A;
            --ink-soft:   #3A4160;
            --ink-muted:  #7B84A3;
            --surface:    #F4F6FB;
            --white:      #FFFFFF;
            --border:     rgba(0,0,0,0.07);
            --input-bg:   #F0F2F9;
            --error:      #E53E3E;
        }

        html, body {
            height: 100%;
            font-family: 'Inter', sans-serif;
            color: var(--ink);
            background: var(--surface);
        }

        /* ── Layout ── */
        .layout {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 520px 1fr;
        }

        /* ════════════════════════════
           LEFT PANEL — Login Form
        ════════════════════════════ */
        .left-panel {
            background: var(--white);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 56px 60px;
            position: relative;
            z-index: 2;
            box-shadow: 4px 0 40px rgba(0,0,0,0.06);
        }

        /* Top accent stripe */
        .left-panel::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--blue) 0%, #38BEFF 100%);
        }

        /* ── Logo (Bigger & Centered) ── */
        .logo-wrap {
            display: flex;
            flex-direction: column;      /* Stack logo vertically for centered look */
            align-items: center;
            justify-content: center;
            gap: 16px;
            margin-bottom: 48px;
            width: 100%;
        }

        .logo-icon {
            width: 100px;                /* Significantly larger */
            height: 100px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 28px;
            transition: transform 0.2s ease;
        }

        .logo-icon:hover {
            transform: scale(1.02);
        }

        .logo-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .logo-name {
            font-family: 'Bricolage Grotesque', sans-serif;
            font-size: 2rem;
            font-weight: 800;
            color: var(--blue);
            letter-spacing: -0.8px;
            text-align: center;
            margin-top: 4px;
        }

        /* ── Card Header ── */
        .form-heading {
            margin-bottom: 36px;
            text-align: center;
        }

        .form-heading h1 {
            font-family: 'Bricolage Grotesque', sans-serif;
            font-size: 1.85rem;
            font-weight: 800;
            color: var(--ink);
            letter-spacing: -0.8px;
            line-height: 1.15;
            margin-bottom: 8px;
        }

        .form-heading p {
            font-size: 0.88rem;
            color: var(--ink-muted);
            font-weight: 400;
            line-height: 1.6;
        }

        /* ── Alert ── */
        .alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            background: #FFF1F1;
            border: 1px solid #FECACA;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 0.83rem;
            color: var(--error);
            font-weight: 500;
            margin-bottom: 24px;
        }

        .alert svg {
            width: 15px;
            height: 15px;
            flex-shrink: 0;
            stroke: var(--error);
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            margin-top: 1px;
        }

        /* ── Form Groups ── */
        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 0.73rem;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: var(--ink-soft);
            margin-bottom: 8px;
        }

        .input-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            color: #BCC4D8;
            pointer-events: none;
        }

        .input-icon svg {
            width: 17px;
            height: 17px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .form-control {
            width: 100%;
            padding: 13px 14px 13px 44px;
            background: var(--input-bg);
            border: 1.5px solid transparent;
            border-radius: 10px;
            font-family: 'Inter', sans-serif;
            font-size: 0.92rem;
            font-weight: 400;
            color: var(--ink);
            transition: border-color 0.18s, background 0.18s, box-shadow 0.18s;
            outline: none;
        }

        .form-control::placeholder {
            color: #C0C7DA;
        }

        .form-control:focus {
            background: var(--white);
            border-color: var(--blue);
            box-shadow: 0 0 0 4px var(--blue-glow);
        }

        /* Password toggle */
        .toggle-pass {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            padding: 4px;
            color: #BCC4D8;
            display: flex;
            transition: color 0.15s;
        }

        .toggle-pass:hover {
            color: var(--blue);
        }

        .toggle-pass svg {
            width: 17px;
            height: 17px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* ── Submit ── */
        .btn-submit {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 14px 24px;
            margin-top: 28px;
            background: var(--blue);
            color: var(--white);
            font-family: 'Inter', sans-serif;
            font-size: 0.94rem;
            font-weight: 700;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            letter-spacing: 0.2px;
            transition: background 0.18s, transform 0.14s, box-shadow 0.2s;
        }

        .btn-submit:hover {
            background: var(--blue-dk);
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(0, 87, 255, 0.35);
        }

        .btn-submit:active {
            transform: translateY(0);
            box-shadow: none;
        }

        .btn-submit svg {
            width: 16px;
            height: 16px;
            stroke: white;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
            transition: transform 0.18s;
        }

        .btn-submit:hover svg {
            transform: translateX(3px);
        }

        /* ── Access Badge ── */
        .access-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-top: 20px;
            font-size: 0.73rem;
            color: #B0BACE;
            letter-spacing: 0.4px;
        }

        .access-badge svg {
            width: 12px;
            height: 12px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* ── Footer ── */
        .panel-footer {
            margin-top: 44px;
            padding-top: 20px;
            border-top: 1px solid #ECEEF5;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-text {
            font-size: 0.71rem;
            color: #C0C7DA;
            letter-spacing: 0.3px;
        }

        .footer-text strong {
            color: #9199B2;
            font-weight: 600;
        }


        /* ════════════════════════════
           RIGHT PANEL — Branding Hero
        ════════════════════════════ */
        .right-panel {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 0 72px 72px;
        }

        /* Background image - local path */
        .right-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: url('/uploads/bg.jpg');
            background-size: cover;
            background-position: center 40%;
            z-index: 0;
        }

        /* Dark gradient overlay */
        .right-panel::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(
                160deg,
                rgba(0, 20, 70, 0.55) 0%,
                rgba(0, 10, 40, 0.78) 60%,
                rgba(0, 5, 20, 0.92) 100%
            );
            z-index: 1;
        }

        /* Subtle dot grid */
        .grid-overlay {
            position: absolute;
            inset: 0;
            z-index: 2;
            background-image:
                radial-gradient(rgba(255,255,255,0.06) 1px, transparent 1px);
            background-size: 32px 32px;
        }

        /* Floating yellow accent bar */
        .accent-bar {
            position: absolute;
            top: 56px;
            left: 72px;
            right: 72px;
            height: 3px;
            background: var(--yellow);
            border-radius: 2px;
            z-index: 3;
            opacity: 0.9;
        }

        .hero-content {
            position: relative;
            z-index: 3;
        }

        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--yellow);
            margin-bottom: 18px;
        }

        .hero-eyebrow span {
            display: block;
            width: 24px;
            height: 2px;
            background: var(--yellow);
            opacity: 0.7;
        }

        .hero-name {
            font-family: 'Bricolage Grotesque', sans-serif;
            font-size: clamp(4rem, 7vw, 6.5rem);
            font-weight: 800;
            color: var(--white);
            letter-spacing: -3px;
            line-height: 0.95;
            margin-bottom: 10px;
        }

        .hero-name .dot-accent {
            color: var(--yellow);
        }

        .hero-tagline {
            font-size: clamp(1rem, 1.6vw, 1.18rem);
            font-weight: 400;
            color: rgba(255,255,255,0.65);
            line-height: 1.6;
            max-width: 400px;
            margin-bottom: 40px;
        }

        .hero-tagline strong {
            color: rgba(255,255,255,0.9);
            font-weight: 600;
        }

        /* Feature pills */
        .feature-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .feature-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.18);
            backdrop-filter: blur(8px);
            border-radius: 50px;
            padding: 7px 14px 7px 10px;
            font-size: 0.78rem;
            font-weight: 500;
            color: rgba(255,255,255,0.85);
            letter-spacing: 0.2px;
        }

        .pill-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--yellow);
            flex-shrink: 0;
        }


        /* ── Animations ── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .logo-wrap      { animation: fadeUp 0.5s ease both; }
        .form-heading   { animation: fadeUp 0.5s 0.08s ease both; }
        .form-group:nth-child(1) { animation: fadeUp 0.5s 0.15s ease both; }
        .form-group:nth-child(2) { animation: fadeUp 0.5s 0.22s ease both; }
        .btn-submit     { animation: fadeUp 0.5s 0.28s ease both; }

        .hero-eyebrow   { animation: fadeUp 0.6s 0.2s ease both; }
        .hero-name      { animation: fadeUp 0.6s 0.3s ease both; }
        .hero-tagline   { animation: fadeUp 0.6s 0.4s ease both; }
        .feature-row    { animation: fadeUp 0.6s 0.5s ease both; }


        /* ── Responsive ── */
        @media (max-width: 960px) {
            .layout {
                grid-template-columns: 1fr;
            }
            .right-panel {
                display: none;
            }
            .left-panel {
                min-height: 100vh;
                padding: 48px 36px;
            }
            .left-panel::before {
                width: 100%;
            }
            .logo-icon {
                width: 88px;
                height: 88px;
            }
            .logo-name {
                font-size: 1.8rem;
            }
        }

        @media (max-width: 480px) {
            .left-panel {
                padding: 40px 24px;
            }
            .logo-icon {
                width: 80px;
                height: 80px;
            }
            .logo-name {
                font-size: 1.6rem;
            }
        }
    </style>
</head>
<body>

<div class="layout">

    <!-- ══ LEFT: Login Form (Logo Bigger + Centered) ══ -->
    <div class="left-panel">

        <!-- Logo with image — bigger, centered vertically and horizontally -->
        <div class="logo-wrap">
            <div class="logo-icon">
                <img src="/uploads/logo.png" alt="iTrak Logo">
            </div>
        </div>

        <!-- Heading -->
        <div class="form-heading">
            <h1>Welcome back</h1>
            <p>Sign in to access your dashboard and manage terminal operations.</p>
        </div>

        <!-- PHP Flash Message -->
        <?php if(session()->getFlashdata('msg')): ?>
        <div class="alert">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <?= session()->getFlashdata('msg') ?>
        </div>
        <?php endif; ?>

        <!-- Form -->
        <form action="<?= base_url('auth/loginProcess') ?>" method="post" autocomplete="off">

            <div class="form-group">
                <label class="form-label" for="username">Username</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </span>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="form-control"
                        placeholder="Enter your username"
                        required
                        autofocus
                        autocomplete="username"
                    >
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    </span>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter your password"
                        required
                        autocomplete="current-password"
                    >
                    <button type="button" class="toggle-pass" onclick="togglePwd()" aria-label="Toggle password">
                        <svg id="eye-icon" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                Sign In to Dashboard
                <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </button>

        </form>

        <div class="access-badge">
            <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            Authorized Personnel Access Only
        </div>

        <div class="panel-footer">
            <p class="footer-text">Powered by <strong>internix</strong></p>
            <p class="footer-text">&copy; <?= date('Y') ?> iTrak</p>
        </div>

    </div>

    <!-- ══ RIGHT: Branding Hero ══ -->
    <div class="right-panel">
        <div class="grid-overlay"></div>
        <div class="accent-bar"></div>

        <div class="hero-content">
            <p class="hero-eyebrow"><span></span>Terminal Management System</p>

            <h2 class="hero-name">iTrak<span class="dot-accent">.</span></h2>

            <p class="hero-tagline">
                <strong>Tap, I'll Track & Go.</strong><br>
                Your all-in-one platform for real-time Terminal tracking, route management, and seamless transit operations — built for the modern commuter.
            </p>

            <div class="feature-row">
                <div class="feature-pill"><span class="pill-dot"></span>Real-time Tracking</div>
                <div class="feature-pill"><span class="pill-dot"></span>Route Management</div>
                <div class="feature-pill"><span class="pill-dot"></span>Terminal Analytics</div>
                <div class="feature-pill"><span class="pill-dot"></span>Secure Access</div>
            </div>
        </div>
    </div>

</div>

<script>
    function togglePwd() {
        const input = document.getElementById('password');
        const icon  = document.getElementById('eye-icon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>';
        } else {
            input.type = 'password';
            icon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
        }
    }
</script>

</body>
</html>