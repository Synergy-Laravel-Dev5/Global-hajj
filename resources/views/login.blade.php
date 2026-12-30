<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Sign In — Global Hajj &amp; Umrah Services</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Global Hajj & Umrah Services Pvt Ltd — Management Portal Login" />
    <meta name="author" content="Global Hajj & Umrah Services Pvt Ltd" />

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/Global Hajj.png') }}">

    <!-- Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cormorant+Garamond:wght@600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

    <style>
        :root {
            /* Global Hajj & Umrah Services logo palette */
            --brand-green: #063B14;       /* Deep Masjid text green */
            --brand-green-hover: #0B5D22; /* Masjid dome emerald */
            --brand-green-deep: #04240C;
            --brand-gold: #C89615;        /* Metallic globe gold */
            --brand-gold-soft: #E5C158;
            --brand-gold-tint: #FBF6E8;

            --surface: #FFFFFF;
            --input-bg: #F7F8F7;
            --border: #D9E0DB;
            --ink: #111F15;
            --muted: #5C6B60;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html,
        body {
            width: 100%;
            height: 100%;
            background: var(--brand-green-deep);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            color: var(--ink);
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        /* ════ Refined Editorial Motion ════ */
        @keyframes slowZoom {
            0%   { transform: scale(1.02) translate3d(0, 0, 0); }
            50%  { transform: scale(1.09) translate3d(-1%, -0.8%, 0); }
            100% { transform: scale(1.02) translate3d(0, 0, 0); }
        }

        @keyframes lightDrift {
            0%   { transform: translate3d(-8%, -4%, 0) scale(1); opacity: 0.24; }
            50%  { transform: translate3d(8%, 4%, 0) scale(1.08); opacity: 0.36; }
            100% { transform: translate3d(-8%, -4%, 0) scale(1); opacity: 0.24; }
        }

        @keyframes maskReveal {
            from {
                opacity: 0;
                transform: translateY(108%);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes enterUp {
            from {
                opacity: 0;
                transform: translateY(16px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes lineDraw {
            from { transform: scaleX(0); }
            to   { transform: scaleX(1); }
        }

        @keyframes cardIn {
            from {
                opacity: 0;
                transform: translateY(24px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes logoSettle {
            from {
                opacity: 0;
                transform: scale(0.93) translateY(6px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        @keyframes foilSweep {
            0%   { transform: translateX(-140%) skewX(-18deg); opacity: 0; }
            25%  { opacity: 0.7; }
            100% { transform: translateX(240%) skewX(-18deg); opacity: 0; }
        }

        @keyframes errorShake {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-5px); }
            40%, 80% { transform: translateX(5px); }
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        @keyframes iconPop {
            0%   { transform: scale(0.72); opacity: 0.4; }
            100% { transform: scale(1); opacity: 1; }
        }

        /* ════ Full-Screen Video Background ════ */
        .bg-layer {
            position: fixed;
            inset: 0;
            z-index: 0;
            overflow: hidden;
            background: #07190C;
        }

        /* Subtle lens-parallax wrapper controlled gently by cursor on desktop */
        .bg-parallax {
            position: absolute;
            inset: -2%;
            transition: transform 0.9s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: transform;
        }

        .bg-photo {
            position: absolute;
            inset: 0;
            background: url("{{ asset('assets/images/logo/omer-f-arslan-W0FhhtnMd8k-unsplash.jpg') }}") center center / cover no-repeat;
            animation: slowZoom 34s ease-in-out infinite;
        }

        .bg-video {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0;
            transition: opacity 1.1s ease;
        }

        .bg-video.is-ready {
            opacity: 1;
        }

        /* Natural cinematic dark green-charcoal scrim for clean editorial contrast */
        .bg-scrim {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                105deg,
                rgba(4, 28, 10, 0.84) 0%,
                rgba(5, 34, 13, 0.62) 48%,
                rgba(4, 20, 8, 0.56) 100%
            );
        }

        /* Very soft warm sunlight wash drifting naturally over background */
        .bg-sunlight {
            position: absolute;
            inset: -10%;
            pointer-events: none;
            background: radial-gradient(ellipse 46% 42% at 68% 36%, rgba(229, 193, 88, 0.22), transparent 68%);
            animation: lightDrift 18s ease-in-out infinite;
        }

        /* ════ Main Layout (Fits 100vh cleanly at 100% zoom) ════ */
        .page-shell {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            height: 100vh;
            max-width: 1240px;
            margin: 0 auto;
            padding: 28px 48px;
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(350px, 410px);
            align-items: center;
            gap: 56px;
        }

        /* ════ Left Editorial Brand Panel ════ */
        .hero-copy {
            color: #FFFFFF;
            max-width: 540px;
        }

        .arabic-line {
            font-family: 'Amiri', serif;
            font-size: 24px;
            color: var(--brand-gold-soft);
            margin-bottom: 18px;
            line-height: 1.5;
            opacity: 0;
            animation: enterUp 0.65s ease 0.05s forwards;
        }

        .eyebrow-rule {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.82);
            margin-bottom: 14px;
            opacity: 0;
            animation: enterUp 0.65s ease 0.14s forwards;
        }

        .eyebrow-rule::before {
            content: '';
            width: 30px;
            height: 1.5px;
            background: var(--brand-gold-soft);
            transform-origin: left center;
            transform: scaleX(0);
            animation: lineDraw 0.7s cubic-bezier(0.16, 1, 0.3, 1) 0.25s forwards;
        }

        .reveal-mask {
            display: block;
            overflow: hidden;
        }

        .reveal-mask > span {
            display: inline-block;
            opacity: 0;
            animation: maskReveal 0.85s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .reveal-mask.r-1 > span { animation-delay: 0.22s; }
        .reveal-mask.r-2 > span { animation-delay: 0.34s; }

        .hero-heading {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: clamp(38px, 4.4vw, 56px);
            font-weight: 700;
            line-height: 1.06;
            letter-spacing: -0.3px;
            color: #FFFFFF;
            margin-bottom: 16px;
        }

        .hero-heading .accent {
            color: var(--brand-gold-soft);
        }

        .hero-text {
            font-size: 15px;
            line-height: 1.65;
            color: rgba(255, 255, 255, 0.8);
            max-width: 440px;
            font-weight: 400;
            margin-bottom: 30px;
            opacity: 0;
            animation: enterUp 0.7s ease 0.3s forwards;
        }

        .hero-meta-row {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.18);
            font-size: 12.5px;
            color: rgba(255, 255, 255, 0.78);
            opacity: 0;
            animation: enterUp 0.7s ease 0.38s forwards;
        }

        .hero-meta-item {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-weight: 500;
        }

        .hero-meta-item i {
            color: var(--brand-gold-soft);
            font-size: 15px;
        }

        .meta-sep {
            width: 1px;
            height: 14px;
            background: rgba(255, 255, 255, 0.26);
        }

        /* ════ Right Clean White Architectural Card ════ */
        .login-card {
            width: 100%;
            background: var(--surface);
            border-radius: 14px;
            padding: 26px 32px 22px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.42);
            position: relative;
            overflow: hidden;
            opacity: 0;
            animation: cardIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.1s forwards;
        }

        /* Drawn metallic gold top hairline rule */
        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--brand-gold), var(--brand-gold-soft), var(--brand-gold));
            transform-origin: center;
            transform: scaleX(0);
            animation: lineDraw 0.85s cubic-bezier(0.16, 1, 0.3, 1) 0.32s forwards;
        }

        .logo-wrap {
            text-align: center;
            margin-bottom: 14px;
            position: relative;
            overflow: hidden;
        }

        /* Single subtle foil light sweep across logo on load */
        .logo-wrap::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 42%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.78), transparent);
            pointer-events: none;
            opacity: 0;
            animation: foilSweep 1.15s cubic-bezier(0.16, 1, 0.3, 1) 0.65s forwards;
        }

        .logo-wrap img {
            height: 98px;
            width: auto;
            max-width: 100%;
            object-fit: contain;
            display: inline-block;
            opacity: 0;
            animation: logoSettle 0.75s cubic-bezier(0.16, 1, 0.3, 1) 0.28s forwards;
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .logo-wrap img:hover {
            transform: scale(1.03);
        }

        .brand-rule {
            height: 1px;
            background: linear-gradient(90deg, transparent, #DDE3DF 20%, #DDE3DF 80%, transparent);
            margin-bottom: 16px;
            transform-origin: center;
            transform: scaleX(0);
            animation: lineDraw 0.7s cubic-bezier(0.16, 1, 0.3, 1) 0.42s forwards;
        }

        .form-head {
            margin-bottom: 16px;
            opacity: 0;
            animation: enterUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) 0.38s forwards;
        }

        .card-anim {
            opacity: 0;
            animation: enterUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .ca-1 { animation-delay: 0.44s; }
        .ca-2 { animation-delay: 0.50s; }
        .ca-3 { animation-delay: 0.56s; }
        .ca-4 { animation-delay: 0.62s; }
        .ca-5 { animation-delay: 0.68s; }

        .form-head h1 {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: 27px;
            font-weight: 700;
            color: var(--brand-green);
            line-height: 1.1;
            margin-bottom: 4px;
        }

        .form-head p {
            font-size: 13px;
            color: var(--muted);
            line-height: 1.4;
        }

        /* Alerts */
        .alert-box {
            border-radius: 8px;
            padding: 9px 12px;
            font-size: 12.5px;
            margin-bottom: 14px;
            line-height: 1.45;
        }

        .alert-success {
            background: #EDF7F0;
            border: 1px solid #B7DEC2;
            color: var(--brand-green);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .alert-danger {
            background: #FEF2F2;
            border: 1px solid #FECACA;
            color: #991B1B;
            animation: enterUp 0.3s ease forwards, errorShake 0.42s ease 0.08s;
        }

        .alert-danger ul {
            margin: 4px 0 0 18px;
        }

        /* Inputs */
        .field {
            margin-bottom: 13px;
        }

        .field label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--ink);
            margin-bottom: 5px;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap input {
            width: 100%;
            height: 42px;
            padding: 0 38px 0 38px;
            font-family: 'Inter', sans-serif;
            font-size: 13.5px;
            color: var(--ink);
            background: var(--input-bg);
            border: 1px solid var(--border);
            border-radius: 8px;
            outline: none;
            transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
        }

        .input-wrap input::placeholder {
            color: #8A968E;
        }

        .input-wrap input:hover {
            border-color: #B6C2BA;
        }

        .input-wrap input:focus {
            background: #FFFFFF;
            border-color: var(--brand-gold);
            box-shadow: 0 0 0 3px rgba(200, 150, 21, 0.16);
        }

        .input-wrap input.is-invalid {
            border-color: #DC2626;
        }

        .input-lead-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 16px;
            color: #718075;
            pointer-events: none;
            transition: color 0.2s ease;
        }

        .input-wrap input:focus ~ .input-lead-icon {
            color: var(--brand-green);
            transform: translateY(-50%) scale(1.08);
        }

        .input-line {
            position: absolute;
            bottom: 0;
            left: 8px;
            right: 8px;
            height: 2px;
            border-radius: 2px;
            background: linear-gradient(90deg, var(--brand-green), var(--brand-gold));
            transform-origin: left center;
            transform: scaleX(0);
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            pointer-events: none;
        }

        .input-wrap input:focus ~ .input-line {
            transform: scaleX(1);
        }

        .pw-toggle i.pop {
            animation: iconPop 0.22s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .pw-toggle {
            position: absolute;
            right: 6px;
            top: 50%;
            transform: translateY(-50%);
            width: 30px;
            height: 30px;
            border: none;
            background: transparent;
            color: #6B786F;
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            transition: color 0.18s ease, background-color 0.18s ease;
        }

        .pw-toggle:hover {
            color: var(--brand-green);
            background: #EDF1EE;
        }

        /* Remember Row */
        .remember-row {
            display: flex;
            align-items: center;
            margin: 2px 0 16px;
        }

        .remember-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            color: var(--muted);
            cursor: pointer;
            user-select: none;
        }

        .remember-label input {
            width: 15px;
            height: 15px;
            accent-color: var(--brand-green);
            cursor: pointer;
        }

        /* Submit Button — Deep Masjid Green + subtle gold bottom highlight */
        .submit-btn {
            width: 100%;
            height: 44px;
            border: none;
            border-radius: 8px;
            background: var(--brand-green);
            color: #FFFFFF;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 0.2px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            position: relative;
            overflow: hidden;
            transition: background-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 6px 16px rgba(6, 59, 20, 0.22);
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 38%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(229, 193, 88, 0.28), transparent);
            transform: translateX(-160%) skewX(-18deg);
            transition: transform 0.65s cubic-bezier(0.16, 1, 0.3, 1);
            pointer-events: none;
        }

        .submit-btn::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 2.5px;
            background: var(--brand-gold-soft);
        }

        .submit-btn:hover {
            background: var(--brand-green-hover);
            transform: translateY(-1px);
            box-shadow: 0 10px 22px rgba(6, 59, 20, 0.28);
        }

        .submit-btn:hover::before {
            transform: translateX(360%) skewX(-18deg);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .submit-btn .btn-arrow {
            color: var(--brand-gold-soft);
            font-size: 16px;
            transition: transform 0.2s ease;
        }

        .submit-btn:hover .btn-arrow {
            transform: translateX(3px);
        }

        .submit-btn.is-loading {
            pointer-events: none;
            opacity: 0.9;
        }

        .spinner {
            display: none;
            width: 15px;
            height: 15px;
            border: 2px solid rgba(255, 255, 255, 0.35);
            border-top-color: var(--brand-gold-soft);
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
        }

        .submit-btn.is-loading .spinner { display: inline-block; }
        .submit-btn.is-loading .btn-arrow { display: none; }

        .card-footer {
            text-align: center;
            margin-top: 16px;
            padding-top: 12px;
            border-top: 1px solid #EAEEEB;
            font-size: 11px;
            color: #6B786F;
        }

        /* ════ Subtle Bottom-Left Video Control ════ */
        .video-btn {
            position: fixed;
            bottom: 20px;
            left: 28px;
            z-index: 5;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 6px;
            background: rgba(4, 24, 9, 0.52);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: rgba(255, 255, 255, 0.85);
            font-family: 'Inter', sans-serif;
            font-size: 11.5px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }

        .video-btn:hover {
            background: rgba(6, 59, 20, 0.78);
            border-color: var(--brand-gold-soft);
            color: #FFFFFF;
        }

        /* ════ Responsive ════ */
        @media (max-width: 960px) {
            .page-shell {
                height: auto;
                min-height: 100vh;
                grid-template-columns: 1fr;
                justify-items: center;
                padding: 32px 20px 64px;
                gap: 28px;
            }
            .hero-copy {
                text-align: center;
                max-width: 480px;
            }
            .eyebrow-rule,
            .hero-meta-row {
                justify-content: center;
            }
            .eyebrow-rule::before {
                display: none;
            }
            .hero-text {
                margin-left: auto;
                margin-right: auto;
                margin-bottom: 18px;
            }
            .login-card {
                max-width: 410px;
            }
            .video-btn {
                left: 50%;
                transform: translateX(-50%);
                bottom: 14px;
            }
        }

        @media (max-height: 560px) {
            .page-shell {
                height: auto;
                min-height: 100vh;
                padding: 20px 24px 56px;
            }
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
    </style>
</head>

<body>

    <!-- Full-screen Masjid al-Haram Background Video + Natural Photo Fallback -->
    <div class="bg-layer" aria-hidden="true">
        <div class="bg-parallax" id="bgParallax">
            <div class="bg-photo"></div>
            <video id="bgVideo" class="bg-video" autoplay muted loop playsinline preload="auto"
                poster="{{ asset('assets/images/logo/omer-f-arslan-W0FhhtnMd8k-unsplash.jpg') }}">
                <!-- Place a local HD clip at public/assets/videos/hajj-bg.mp4 for instant offline playback -->
                <source src="{{ asset('assets/videos/hajj-bg.mp4') }}" type="video/mp4">
                <source src="https://upload.wikimedia.org/wikipedia/commons/c/c2/Great_Mosque_of_Mecca_%284k_video%29_-_May_27%2C_2014.webm" type="video/webm">
            </video>
        </div>
        <div class="bg-scrim"></div>
        <div class="bg-sunlight"></div>
    </div>

    <!-- Main Two-Column Editorial Scene -->
    <main class="page-shell">

        <!-- Left Brand Message -->
        <section class="hero-copy">
            <div class="arabic-line">لَبَّيْكَ اللَّهُمَّ لَبَّيْكَ &nbsp;&bull;&nbsp; بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ</div>
            <div class="eyebrow-rule">Official Management Portal</div>
            <h2 class="hero-heading">
                <span class="reveal-mask r-1"><span>Global <span class="accent">Hajj &amp; Umrah</span></span></span>
                <span class="reveal-mask r-2"><span>Services Pvt Ltd</span></span>
            </h2>
            <p class="hero-text">
                Central workspace for pilgrim registrations, flight schedules, hotel allocations, vouchers, and financial operations.
            </p>
            <div class="hero-meta-row">
                <span class="hero-meta-item"><i class="ri-compass-3-line"></i> Hajj &amp; Umrah</span>
                <span class="meta-sep" aria-hidden="true"></span>
                <span class="hero-meta-item"><i class="ri-hotel-line"></i> Hotels &amp; Flights</span>
                <span class="meta-sep" aria-hidden="true"></span>
                <span class="hero-meta-item"><i class="ri-file-list-3-line"></i> Accounts &amp; Reports</span>
            </div>
        </section>

        <!-- Right Clean White Login Card (Matches Native Logo Background) -->
        <section class="login-card" aria-label="Portal sign in">

            <div class="logo-wrap">
                <img src="{{ asset('assets/images/Global Hajj.png') }}" alt="Global Hajj & Umrah Services Pvt Ltd">
            </div>

            <div class="brand-rule" aria-hidden="true"></div>

            <div class="form-head">
                <h1>Sign in</h1>
                <p>Enter your account credentials to access the portal.</p>
            </div>

            @if (session('success'))
                <div class="alert-box alert-success">
                    <i class="ri-checkbox-circle-fill"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-box alert-danger">
                    <strong>Unable to sign in</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" id="loginForm">
                @csrf

                <div class="field card-anim ca-1">
                    <label for="email">Email Address</label>
                    <div class="input-wrap">
                        <input type="email" id="email" name="email"
                            class="@error('email') is-invalid @enderror"
                            value="{{ old('email') }}" required autofocus
                            autocomplete="email"
                            placeholder="name@globalhajj.com">
                        <i class="ri-mail-line input-lead-icon"></i>
                        <span class="input-line" aria-hidden="true"></span>
                    </div>
                </div>

                <div class="field card-anim ca-2">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <input type="password" id="password" name="password"
                            class="@error('password') is-invalid @enderror"
                            required autocomplete="current-password"
                            placeholder="Enter your password">
                        <i class="ri-lock-line input-lead-icon"></i>
                        <button type="button" class="pw-toggle" onclick="togglePassword()" aria-label="Show or hide password">
                            <i id="pwIcon" class="ri-eye-line"></i>
                        </button>
                        <span class="input-line" aria-hidden="true"></span>
                    </div>
                </div>

                <div class="remember-row card-anim ca-3">
                    <label class="remember-label">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span>Keep me signed in</span>
                    </label>
                </div>

                <button type="submit" class="submit-btn card-anim ca-4" id="submitBtn">
                    <span class="spinner" aria-hidden="true"></span>
                    <span id="submitText">Sign In</span>
                    <i class="ri-arrow-right-line btn-arrow"></i>
                </button>
            </form>

            <div class="card-footer card-anim ca-5">
                &copy; {{ date('Y') }} Global Hajj &amp; Umrah Services Pvt Ltd
            </div>

        </section>

    </main>

    <!-- Subtle Video Play/Pause Control -->
    {{-- <button type="button" class="video-btn" id="videoToggleBtn" aria-label="Pause or play background video">
        <i class="ri-pause-line" id="videoToggleIcon"></i>
        <span id="videoToggleLabel">Pause Video</span>
    </button> --}}

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('pwIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'ri-eye-off-line pop';
            } else {
                input.type = 'password';
                icon.className = 'ri-eye-line pop';
            }
            setTimeout(() => icon.classList.remove('pop'), 240);
        }

        // Subtle lens-like background parallax on desktop hover
        const bgParallax = document.getElementById('bgParallax');
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const canHover = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

        if (bgParallax && !reducedMotion && canHover) {
            document.addEventListener('mousemove', function (e) {
                const offsetX = ((e.clientX / window.innerWidth) - 0.5) * -14;
                const offsetY = ((e.clientY / window.innerHeight) - 0.5) * -10;
                bgParallax.style.transform = `translate3d(${offsetX}px, ${offsetY}px, 0)`;
            });
        }

        const form = document.getElementById('loginForm');
        const submitBtn = document.getElementById('submitBtn');
        const submitText = document.getElementById('submitText');
        if (form && submitBtn) {
            form.addEventListener('submit', function () {
                if (form.checkValidity()) {
                    submitBtn.classList.add('is-loading');
                    submitText.textContent = 'Signing in...';
                }
            });
        }

        const bgVideo = document.getElementById('bgVideo');
        const videoBtn = document.getElementById('videoToggleBtn');
        const videoIcon = document.getElementById('videoToggleIcon');
        const videoLabel = document.getElementById('videoToggleLabel');
        let paused = false;

        if (bgVideo) {
            bgVideo.addEventListener('canplay', function () {
                bgVideo.classList.add('is-ready');
            });
            const p = bgVideo.play();
            if (p !== undefined) {
                p.then(() => {
                    if (bgVideo.readyState >= 2) bgVideo.classList.add('is-ready');
                }).catch(() => {});
            }
        }

        if (videoBtn && bgVideo) {
            videoBtn.addEventListener('click', function () {
                paused = !paused;
                if (paused) {
                    bgVideo.pause();
                    videoIcon.className = 'ri-play-line';
                    videoLabel.textContent = 'Play Video';
                } else {
                    bgVideo.play().catch(() => {});
                    videoIcon.className = 'ri-pause-line';
                    videoLabel.textContent = 'Pause Video';
                }
            });
        }
    </script>

</body>

</html>
