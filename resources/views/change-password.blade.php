<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Change Password — Global Hajj &amp; Umrah Services</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Global Hajj & Umrah Services Pvt Ltd — Update Account Password" />
    <meta name="author" content="Global Hajj & Umrah Services Pvt Ltd" />

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/Global Hajj.png') }}">

    <!-- Typography & Icons (matching login page) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

    <style>
        :root {
            --emerald-abyss: #031B09;
            --emerald-deep: #04280D;
            --emerald-main: #063B14;
            --emerald-dome: #118032;

            --gold: #D4A017;
            --gold-bright: #EAC14B;
            --gold-soft: #F7E1A3;

            --glass-ivory: rgba(255, 255, 252, 0.93);
            --ink: #0E2214;
            --muted: #56685C;
            --line: #D8E1DA;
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
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--emerald-abyss);
            color: #FFFFFF;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        /* ════ Smooth Cinema Animations ════ */
        @keyframes videoZoom {
            0%   { transform: scale(1.02) translate3d(0, 0, 0); }
            50%  { transform: scale(1.09) translate3d(-1.1%, -0.7%, 0); }
            100% { transform: scale(1.02) translate3d(0, 0, 0); }
        }

        @keyframes maskUp {
            from { opacity: 0; transform: translateY(110%); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes dockEnter {
            from { opacity: 0; transform: translateX(34px) scale(0.97); }
            to   { opacity: 1; transform: translateX(0) scale(1); }
        }

        @keyframes ribbonFlow {
            0%   { background-position: 0% 50%; }
            50%  { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes barExpand {
            from { transform: scaleX(0); }
            to   { transform: scaleX(1); }
        }

        @keyframes logoSettle {
            from { opacity: 0; transform: translateY(-5px) scale(0.94); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        @keyframes foilSweep {
            0%   { transform: translateX(-140%) skewX(-18deg); opacity: 0; }
            30%  { opacity: 0.78; }
            100% { transform: translateX(260%) skewX(-18deg); opacity: 0; }
        }

        @keyframes goldGlint {
            0%   { background-position: 200% 50%; }
            100% { background-position: -200% 50%; }
        }

        @keyframes arcDraw {
            0%   { stroke-dashoffset: 1000; opacity: 0; }
            15%  { opacity: 0.5; }
            72%  { opacity: 0.42; }
            100% { stroke-dashoffset: 0; opacity: 0; }
        }

        @keyframes planeFade {
            0%   { opacity: 0; }
            10%  { opacity: 0.9; }
            76%  { opacity: 0.85; }
            95%, 100% { opacity: 0; }
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-5px); }
            40%, 80% { transform: translateX(5px); }
        }

        @keyframes iconPop {
            from { transform: scale(0.74); opacity: 0.45; }
            to   { transform: scale(1); opacity: 1; }
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* ════ Full-Viewport Video Backdrop ════ */
        .video-backdrop {
            position: fixed;
            inset: 0;
            z-index: 0;
            overflow: hidden;
            background: var(--emerald-abyss);
        }

        .video-poster {
            position: absolute;
            inset: 0;
            background: url("{{ asset('assets/images/logo/omer-f-arslan-W0FhhtnMd8k-unsplash.jpg') }}") center center / cover no-repeat;
            animation: videoZoom 32s ease-in-out infinite;
        }

        .bg-video {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0;
            transition: opacity 1.15s ease;
        }

        .bg-video.is-ready { opacity: 1; }

        .video-grade {
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 68% 58% at 18% 88%, rgba(2, 20, 7, 0.84) 0%, rgba(2, 20, 7, 0.36) 52%, transparent 78%),
                linear-gradient(180deg, rgba(3, 24, 9, 0.22) 0%, rgba(3, 24, 9, 0.0) 36%, rgba(3, 24, 9, 0.22) 68%, rgba(3, 24, 9, 0.8) 100%),
                linear-gradient(95deg, rgba(3, 24, 9, 0.44) 0%, rgba(3, 24, 9, 0.0) 48%, rgba(3, 24, 9, 0.36) 100%);
        }

        .flight-arc-svg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }

        .flight-arc-path {
            fill: none;
            stroke: url(#goldArcGrad);
            stroke-width: 1.5;
            stroke-dasharray: 1000;
            stroke-dashoffset: 1000;
            stroke-linecap: round;
            opacity: 0;
            animation: arcDraw 9s cubic-bezier(0.37, 0, 0.63, 1) 0.6s infinite;
        }

        .flight-plane-group {
            opacity: 0;
            animation: planeFade 9s linear 0.6s infinite;
        }

        /* ════ Main Scene (Fits 100vh Zero Scroll) ════ */
        .scene {
            position: relative;
            z-index: 2;
            height: 100vh;
            width: 100%;
            padding: 26px 46px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 44px;
            overflow: hidden;
        }

        /* ════ Left Open-Air Editorial Statement ════ */
        .hero-story {
            max-width: 560px;
            align-self: flex-end;
            padding-bottom: 10px;
        }

        .arabic-tag {
            font-family: 'Amiri', serif;
            font-size: clamp(21px, 2.2vw, 27px);
            color: var(--gold-soft);
            margin-bottom: 10px;
            text-shadow: 0 2px 16px rgba(0, 0, 0, 0.78);
            opacity: 0;
            animation: fadeUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) 0.1s forwards;
        }

        .gold-rule-short {
            width: 52px;
            height: 2px;
            border-radius: 2px;
            background: linear-gradient(90deg, var(--gold-soft), var(--gold));
            margin-bottom: 14px;
            transform-origin: left center;
            transform: scaleX(0);
            animation: barExpand 0.7s cubic-bezier(0.16, 1, 0.3, 1) 0.2s forwards;
        }

        .display-heading {
            font-size: clamp(34px, 4vw, 52px);
            font-weight: 700;
            line-height: 1.04;
            letter-spacing: -1.1px;
            color: #FFFFFF;
            text-shadow: 0 8px 30px rgba(0, 0, 0, 0.5);
            margin-bottom: 14px;
        }

        .display-heading em {
            font-family: 'Instrument Serif', Georgia, serif;
            font-style: italic;
            font-weight: 400;
            font-size: 1.12em;
            letter-spacing: 0;
            background: linear-gradient(100deg, var(--gold-soft) 10%, #FFFFFF 44%, var(--gold-bright) 72%, var(--gold-soft) 95%);
            background-size: 260% 100%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: goldGlint 9s ease-in-out infinite 1s;
        }

        .clip-line {
            display: block;
            overflow: hidden;
            padding-bottom: 4px;
        }

        .clip-line > span {
            display: inline-block;
            opacity: 0;
            animation: maskUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .clip-line.l1 > span { animation-delay: 0.2s; }
        .clip-line.l2 > span { animation-delay: 0.32s; }

        .hero-sub {
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.84);
            max-width: 430px;
            line-height: 1.55;
            opacity: 0;
            animation: fadeUp 0.65s ease 0.45s forwards;
        }

        /* ════ Right Frosted-Ivory Change Password Dock ════ */
        .auth-dock {
            width: 100%;
            max-width: 404px;
            background: var(--glass-ivory);
            backdrop-filter: blur(28px) saturate(145%);
            -webkit-backdrop-filter: blur(28px) saturate(145%);
            border-radius: 22px;
            padding: 22px 30px 18px;
            color: var(--ink);
            box-shadow:
                0 32px 78px rgba(0, 0, 0, 0.52),
                0 0 0 1px rgba(247, 225, 163, 0.36),
                inset 0 1px 0 rgba(255, 255, 255, 0.98);
            position: relative;
            overflow: hidden;
            flex-shrink: 0;
            opacity: 0;
            animation: dockEnter 0.78s cubic-bezier(0.16, 1, 0.3, 1) 0.12s forwards;
        }

        .auth-dock::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--emerald-main), var(--gold), var(--gold-soft), var(--emerald-dome), var(--emerald-main));
            background-size: 220% 100%;
            animation: ribbonFlow 8s ease infinite;
            z-index: 3;
        }

        .dock-logo {
            text-align: center;
            margin-bottom: 6px;
            position: relative;
            overflow: hidden;
        }

        .dock-logo::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 40%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.85), transparent);
            pointer-events: none;
            opacity: 0;
            animation: foilSweep 1.1s cubic-bezier(0.16, 1, 0.3, 1) 0.65s forwards;
        }

        .dock-logo img {
            height: 82px;
            width: auto;
            max-width: 100%;
            object-fit: contain;
            display: inline-block;
            opacity: 0;
            animation: logoSettle 0.7s cubic-bezier(0.16, 1, 0.3, 1) 0.25s forwards;
        }

        .kicker-line {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 1.7px;
            text-transform: uppercase;
            color: #7D641C;
            margin: 0 auto 6px;
            max-width: 220px;
        }

        .kicker-line::before,
        .kicker-line::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(212, 160, 23, 0.55));
        }

        .kicker-line::after {
            background: linear-gradient(90deg, rgba(212, 160, 23, 0.55), transparent);
        }

        .dock-head {
            text-align: center;
            margin-bottom: 14px;
        }

        .dock-head h1 {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -0.4px;
            color: var(--emerald-main);
            margin-bottom: 2px;
        }

        .dock-head p {
            font-size: 11.5px;
            color: var(--muted);
        }

        /* Alerts */
        .alert-msg {
            border-radius: 10px;
            padding: 8px 11px;
            font-size: 12px;
            margin-bottom: 11px;
            line-height: 1.38;
            animation: fadeUp 0.3s ease forwards;
        }

        .alert-ok {
            background: #EAF7EE;
            border: 1px solid #B6DFC2;
            color: var(--emerald-main);
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .alert-err {
            background: #FEF2F2;
            border: 1px solid #FECACA;
            color: #991B1B;
            animation: fadeUp 0.25s ease forwards, shake 0.42s ease 0.08s;
        }

        .alert-err ul { margin: 2px 0 0 16px; }

        /* Floating-label password fields */
        .float-field {
            position: relative;
            margin-bottom: 11px;
        }

        .float-field input {
            width: 100%;
            height: 46px;
            padding: 15px 40px 4px 39px;
            border-radius: 11px;
            border: 1.3px solid var(--line);
            background: #FFFFFF;
            color: var(--ink);
            caret-color: var(--emerald-dome);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px;
            font-weight: 500;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .float-field input:hover { border-color: #B4C4B8; }

        .float-field input:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(212, 160, 23, 0.16);
        }

        .float-field input.is-invalid { border-color: #DC2626; }

        .float-field input:-webkit-autofill,
        .float-field input:-webkit-autofill:hover,
        .float-field input:-webkit-autofill:focus {
            -webkit-text-fill-color: var(--ink) !important;
            -webkit-box-shadow: 0 0 0 1000px #FFFFFF inset !important;
            box-shadow: 0 0 0 1000px #FFFFFF inset !important;
        }

        .float-label {
            position: absolute;
            left: 39px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 12.5px;
            font-weight: 500;
            color: #77877C;
            pointer-events: none;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            transform-origin: left top;
        }

        .float-field input:focus + .float-label,
        .float-field input:not(:placeholder-shown) + .float-label,
        .float-field input:-webkit-autofill + .float-label {
            top: 6px;
            transform: translateY(0) scale(0.79);
            color: var(--emerald-main);
            font-weight: 700;
        }

        .in-icon {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 16px;
            color: #75877A;
            pointer-events: none;
            transition: color 0.2s ease;
        }

        .float-field input:focus ~ .in-icon { color: var(--emerald-dome); }

        .in-bar {
            position: absolute;
            bottom: 0;
            left: 11px;
            right: 11px;
            height: 2px;
            border-radius: 2px;
            background: linear-gradient(90deg, var(--emerald-dome), var(--gold));
            transform-origin: left center;
            transform: scaleX(0);
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            pointer-events: none;
        }

        .float-field input:focus ~ .in-bar { transform: scaleX(1); }

        .pw-btn {
            position: absolute;
            right: 6px;
            top: 50%;
            transform: translateY(-50%);
            width: 30px;
            height: 30px;
            border: none;
            background: transparent;
            color: #6B7D70;
            border-radius: 7px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            transition: color 0.2s ease, background-color 0.2s ease;
        }

        .pw-btn:hover {
            color: var(--emerald-main);
            background: rgba(6, 59, 20, 0.08);
        }

        .pw-btn i.pop { animation: iconPop 0.2s ease; }

        .field-error {
            color: #DC2626;
            font-size: 11px;
            font-weight: 600;
            margin: -6px 0 8px 4px;
        }

        /* Strength meter & match hint */
        .strength-row {
            margin: -4px 0 10px;
        }

        .strength-track {
            height: 4px;
            border-radius: 4px;
            background: #E5EAE6;
            overflow: hidden;
        }

        .strength-bar {
            height: 100%;
            width: 0%;
            border-radius: 4px;
            transition: width 0.32s ease, background-color 0.32s ease;
        }

        .strength-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 10.5px;
            font-weight: 600;
            margin-top: 3px;
            min-height: 14px;
        }

        /* Submit button — Emerald to Gold Liquid Wipe */
        .btn-enter {
            width: 100%;
            height: 45px;
            margin-top: 4px;
            border: none;
            border-radius: 11px;
            background: linear-gradient(135deg, var(--emerald-deep) 0%, var(--emerald-main) 60%, var(--emerald-dome) 100%);
            color: #FFFFFF;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13.5px;
            font-weight: 700;
            letter-spacing: 0.25px;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 10px 22px rgba(6, 59, 20, 0.26);
            transition: transform 0.22s ease, box-shadow 0.22s ease, color 0.28s ease;
        }

        .btn-enter::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(120deg, var(--gold) 0%, var(--gold-bright) 55%, var(--gold-soft) 100%);
            transform: translateX(-101%);
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            z-index: 0;
        }

        .btn-enter > * { position: relative; z-index: 1; }

        .btn-enter:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 14px 28px rgba(212, 160, 23, 0.38);
            color: var(--emerald-abyss);
        }

        .btn-enter:hover::before { transform: translateX(0); }

        .btn-enter.is-loading { pointer-events: none; opacity: 0.92; }

        .spinner {
            display: none;
            width: 15px;
            height: 15px;
            border: 2px solid rgba(255, 255, 255, 0.38);
            border-top-color: var(--gold-soft);
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
        }

        .btn-enter.is-loading .spinner { display: inline-block; }
        .btn-enter.is-loading .btn-icon { display: none; }

        .back-link-row {
            text-align: center;
            margin-top: 12px;
            padding-top: 10px;
            border-top: 1px solid rgba(6, 59, 20, 0.09);
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            font-weight: 600;
            color: var(--emerald-main);
            text-decoration: none;
            transition: color 0.2s ease, transform 0.2s ease;
        }

        .back-link:hover {
            color: var(--gold);
            transform: translateX(-2px);
        }

        /* Responsive */
        @media (max-width: 920px) {
            .scene {
                height: auto;
                min-height: 100vh;
                flex-direction: column;
                justify-content: center;
                padding: 24px 16px;
                gap: 20px;
                overflow-y: auto;
            }
            .hero-story {
                align-self: center;
                text-align: center;
                padding-bottom: 0;
            }
            .gold-rule-short { margin-left: auto; margin-right: auto; }
            .flight-arc-svg { display: none; }
        }

        @media (max-height: 540px) {
            .scene { height: auto; min-height: 100vh; overflow-y: auto; }
        }
    </style>
</head>

<body>

    <!-- Full-Viewport Masjid al-Haram Video Backdrop -->
    <div class="video-backdrop" aria-hidden="true">
        <div class="video-poster"></div>
        <video id="bgVideo" class="bg-video" autoplay muted loop playsinline preload="auto"
            poster="{{ asset('assets/images/logo/omer-f-arslan-W0FhhtnMd8k-unsplash.jpg') }}">
            <source src="{{ asset('assets/videos/hajj-bg.mp4') }}" type="video/mp4">
            <source src="https://upload.wikimedia.org/wikipedia/commons/c/c2/Great_Mosque_of_Mecca_%284k_video%29_-_May_27%2C_2014.webm" type="video/webm">
        </video>
        <div class="video-grade"></div>

        <svg class="flight-arc-svg" viewBox="0 0 1440 800" preserveAspectRatio="xMidYMid slice">
            <defs>
                <linearGradient id="goldArcGrad" x1="0%" y1="100%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#F7E1A3" stop-opacity="0" />
                    <stop offset="50%" stop-color="#F7E1A3" stop-opacity="0.9" />
                    <stop offset="100%" stop-color="#D4A017" stop-opacity="0" />
                </linearGradient>
            </defs>
            <path id="flightArc" class="flight-arc-path" d="M 60 390 Q 430 48 920 245" />
            <g class="flight-plane-group">
                <path d="M 10 0 L -7 -6 L -3 0 L -7 6 Z" fill="#F7E1A3">
                    <animateMotion dur="9s" begin="0.6s" repeatCount="indefinite" rotate="auto">
                        <mpath href="#flightArc" />
                    </animateMotion>
                </path>
            </g>
        </svg>
    </div>

    <main class="scene">

        <!-- Left Editorial Copy -->
        <section class="hero-story">
            <div class="arabic-tag">بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ</div>
            <div class="gold-rule-short" aria-hidden="true"></div>
            <h2 class="display-heading">
                <span class="clip-line l1"><span>Keep Your Account</span></span>
                <span class="clip-line l2"><span><em>Protected &amp; Secure.</em></span></span>
            </h2>
            <p class="hero-sub">
                Update your Global Hajj &amp; Umrah Services portal password regularly to keep pilgrim records, bookings, and financial data safe.
            </p>
        </section>

        <!-- Right Frosted-Ivory Security Dock -->
        <section class="auth-dock" aria-label="Change password form">

            <div class="dock-logo">
                <img src="{{ asset('assets/images/Global Hajj.png') }}" alt="Global Hajj & Umrah Services Pvt Ltd">
            </div>

            <div class="kicker-line">Account Security</div>

            <div class="dock-head">
                <h1>Change Password</h1>
                <p>Enter your current password and choose a new one</p>
            </div>

            @if (session('success'))
                <div class="alert-msg alert-ok">
                    <i class="ri-checkbox-circle-fill"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-msg alert-err">
                    <strong>Please fix the following:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('change.password.post') }}" id="changePwForm">
                @csrf

                <div class="float-field">
                    <input type="password" id="current_password" name="current_password"
                        class="@error('current_password') is-invalid @enderror"
                        placeholder=" " required autocomplete="current-password">
                    <label class="float-label" for="current_password">Current Password</label>
                    <i class="ri-lock-line in-icon"></i>
                    <button type="button" class="pw-btn" onclick="togglePassword('current_password', 'icon_current')" aria-label="Show or hide current password">
                        <i id="icon_current" class="ri-eye-line"></i>
                    </button>
                    <span class="in-bar" aria-hidden="true"></span>
                </div>
                @error('current_password')
                    <div class="field-error">{{ $message }}</div>
                @enderror

                <div class="float-field">
                    <input type="password" id="new_password" name="new_password"
                        class="@error('new_password') is-invalid @enderror"
                        placeholder=" " required autocomplete="new-password"
                        oninput="checkStrength(this.value); checkMatch();">
                    <label class="float-label" for="new_password">New Password</label>
                    <i class="ri-key-2-line in-icon"></i>
                    <button type="button" class="pw-btn" onclick="togglePassword('new_password', 'icon_new')" aria-label="Show or hide new password">
                        <i id="icon_new" class="ri-eye-line"></i>
                    </button>
                    <span class="in-bar" aria-hidden="true"></span>
                </div>

                <div class="strength-row">
                    <div class="strength-track">
                        <div id="strength-bar" class="strength-bar"></div>
                    </div>
                    <div class="strength-meta">
                        <span id="strength-text" style="color:var(--muted);"></span>
                        <span id="match-msg"></span>
                    </div>
                </div>

                <div class="float-field">
                    <input type="password" id="new_password_confirmation" name="new_password_confirmation"
                        placeholder=" " required autocomplete="new-password"
                        oninput="checkMatch();">
                    <label class="float-label" for="new_password_confirmation">Confirm New Password</label>
                    <i class="ri-shield-keyhole-line in-icon"></i>
                    <button type="button" class="pw-btn" onclick="togglePassword('new_password_confirmation', 'icon_confirm')" aria-label="Show or hide confirmation password">
                        <i id="icon_confirm" class="ri-eye-line"></i>
                    </button>
                    <span class="in-bar" aria-hidden="true"></span>
                </div>

                <button type="submit" class="btn-enter" id="submitBtn">
                    <span class="spinner" aria-hidden="true"></span>
                    <i class="ri-shield-check-line btn-icon"></i>
                    <span id="submitText">Update Password</span>
                </button>
            </form>

            <div class="back-link-row">
                <a href="{{ route('dashboard') }}" class="back-link">
                    <i class="ri-arrow-left-line"></i> Back to Dashboard
                </a>
            </div>

        </section>

    </main>

    <script>
        function togglePassword(fieldId, iconId) {
            const field = document.getElementById(fieldId);
            const icon = document.getElementById(iconId);
            if (field.type === 'password') {
                field.type = 'text';
                icon.className = 'ri-eye-off-line pop';
            } else {
                field.type = 'password';
                icon.className = 'ri-eye-line pop';
            }
            setTimeout(() => icon.classList.remove('pop'), 220);
        }

        function checkStrength(value) {
            const bar = document.getElementById('strength-bar');
            const text = document.getElementById('strength-text');
            let score = 0;

            if (value.length >= 8) score++;
            if (/[A-Z]/.test(value)) score++;
            if (/[0-9]/.test(value)) score++;
            if (/[^A-Za-z0-9]/.test(value)) score++;

            const levels = [
                { label: '', color: 'transparent', width: '0%' },
                { label: 'Weak', color: '#DC2626', width: '25%' },
                { label: 'Fair', color: '#D97706', width: '50%' },
                { label: 'Good', color: '#D4A017', width: '75%' },
                { label: 'Strong', color: '#118032', width: '100%' },
            ];

            const level = value.length === 0 ? levels[0] : (levels[score] || levels[1]);
            bar.style.width = level.width;
            bar.style.backgroundColor = level.color;
            text.textContent = level.label ? `Strength: ${level.label}` : '';
            text.style.color = level.color;
        }

        function checkMatch() {
            const newPass = document.getElementById('new_password').value;
            const confirmPass = document.getElementById('new_password_confirmation').value;
            const msg = document.getElementById('match-msg');

            if (!confirmPass) {
                msg.textContent = '';
            } else if (confirmPass === newPass) {
                msg.textContent = '✓ Passwords match';
                msg.style.color = '#118032';
            } else {
                msg.textContent = '✗ Do not match';
                msg.style.color = '#DC2626';
            }
        }

        const form = document.getElementById('changePwForm');
        const submitBtn = document.getElementById('submitBtn');
        const submitText = document.getElementById('submitText');
        if (form && submitBtn) {
            form.addEventListener('submit', function () {
                if (form.checkValidity()) {
                    submitBtn.classList.add('is-loading');
                    submitText.textContent = 'Updating...';
                }
            });
        }

        const bgVideo = document.getElementById('bgVideo');
        if (bgVideo) {
            bgVideo.addEventListener('canplay', () => bgVideo.classList.add('is-ready'));
            bgVideo.play().then(() => {
                if (bgVideo.readyState >= 2) bgVideo.classList.add('is-ready');
            }).catch(() => {});
        }
    </script>

</body>

</html>
