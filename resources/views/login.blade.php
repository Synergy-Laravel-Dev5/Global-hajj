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
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

    <style>
        :root {
            /* Global Hajj & Umrah Services logo palette */
            --emerald-abyss: #031B09;
            --emerald-deep: #04280D;
            --emerald-main: #063B14;     /* Logo text green */
            --emerald-dome: #118032;     /* Green dome accent */

            --gold: #D4A017;             /* Globe & GLOBAL gold */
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

        /* ════ Cinema & Craft Keyframes ════ */
        @keyframes shutterOut {
            0%   { transform: scaleY(1); }
            100% { transform: scaleY(0); }
        }

        @keyframes videoZoom {
            0%   { transform: scale(1.02) translate3d(0, 0, 0); }
            50%  { transform: scale(1.09) translate3d(-1.1%, -0.7%, 0); }
            100% { transform: scale(1.02) translate3d(0, 0, 0); }
        }

        @keyframes maskUp {
            from {
                opacity: 0;
                transform: translateY(112%);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes dockEnter {
            from {
                opacity: 0;
                transform: translateX(38px) scale(0.968);
            }
            to {
                opacity: 1;
                transform: translateX(0) scale(1);
            }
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
            from {
                opacity: 0;
                transform: translateY(-6px) scale(0.93);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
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
            14%  { opacity: 0.56; }
            72%  { opacity: 0.45; }
            100% { stroke-dashoffset: 0; opacity: 0; }
        }

        @keyframes planeFade {
            0%   { opacity: 0; }
            10%  { opacity: 0.9; }
            76%  { opacity: 0.85; }
            95%, 100% { opacity: 0; }
        }

        @keyframes moteRise {
            0%   { transform: translateY(0) translateX(0); opacity: 0; }
            22%  { opacity: 0.62; }
            80%  { opacity: 0.36; }
            100% { transform: translateY(-170px) translateX(20px); opacity: 0; }
        }

        @keyframes sunWash {
            0%, 100% { opacity: 0.16; transform: translate3d(-4%, -2%, 0) scale(1); }
            50%      { opacity: 0.29; transform: translate3d(4%, 2%, 0) scale(1.06); }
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

        /* ════ Opening Emerald Cinema Shutter ════ */
        .cinema-shutter {
            position: fixed;
            inset: 0;
            background: var(--emerald-abyss);
            z-index: 50;
            transform-origin: top center;
            pointer-events: none;
            animation: shutterOut 0.8s cubic-bezier(0.76, 0, 0.24, 1) 0.1s forwards;
        }

        /* ════ Full-Viewport Crystal-Clear Masjid Video Backdrop ════ */
        .video-backdrop {
            position: fixed;
            inset: 0;
            z-index: 0;
            overflow: hidden;
            background: var(--emerald-abyss);
        }

        .video-parallax {
            position: absolute;
            inset: -2.4%;
            transition: transform 0.95s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: transform;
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

        .bg-video.is-ready {
            opacity: 1;
        }

        /* Targeted contrast scrim — bright vivid Kaaba center, rich readable lower-left corner */
        .video-grade {
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 68% 58% at 18% 88%, rgba(2, 20, 7, 0.84) 0%, rgba(2, 20, 7, 0.36) 52%, transparent 78%),
                linear-gradient(180deg, rgba(3, 24, 9, 0.22) 0%, rgba(3, 24, 9, 0.0) 36%, rgba(3, 24, 9, 0.2) 68%, rgba(3, 24, 9, 0.78) 100%),
                linear-gradient(95deg, rgba(3, 24, 9, 0.42) 0%, rgba(3, 24, 9, 0.0) 48%, rgba(3, 24, 9, 0.36) 100%);
        }

        /* Subtle warm sunlight breathing across courtyard */
        .sunlight-wash {
            position: absolute;
            inset: -8%;
            pointer-events: none;
            background: radial-gradient(ellipse 40% 36% at 50% 34%, rgba(247, 225, 163, 0.28), transparent 70%);
            animation: sunWash 16s ease-in-out infinite;
        }

        /* Bespoke minimalist golden flight arc with gliding plane silhouette (homage to logo) */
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
            animation: arcDraw 9s cubic-bezier(0.37, 0, 0.63, 1) 1s infinite;
        }

        .flight-arc-secondary {
            fill: none;
            stroke: url(#goldArcGrad2);
            stroke-width: 1.1;
            stroke-dasharray: 1000;
            stroke-dashoffset: 1000;
            stroke-linecap: round;
            opacity: 0;
            animation: arcDraw 11s cubic-bezier(0.37, 0, 0.63, 1) 3.8s infinite;
        }

        .flight-plane-group {
            opacity: 0;
            animation: planeFade 9s linear 1s infinite;
        }

        /* Whisper-subtle warm golden dust motes */
        .dust-layer {
            position: absolute;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
            z-index: 1;
        }

        .dust-mote {
            position: absolute;
            bottom: -10px;
            border-radius: 50%;
            background: rgba(247, 225, 163, 0.85);
            filter: blur(0.6px);
            opacity: 0;
            animation: moteRise 12s ease-in infinite;
        }

        .dust-mote:nth-child(1) { left: 9%;  width: 3px;   height: 3px;   animation-duration: 11s; animation-delay: 0.4s; }
        .dust-mote:nth-child(2) { left: 21%; width: 2px;   height: 2px;   animation-duration: 14s; animation-delay: 3.1s; }
        .dust-mote:nth-child(3) { left: 35%; width: 3px;   height: 3px;   animation-duration: 12s; animation-delay: 1.4s; }
        .dust-mote:nth-child(4) { left: 49%; width: 2px;   height: 2px;   animation-duration: 15s; animation-delay: 4.5s; }
        .dust-mote:nth-child(5) { left: 61%; width: 3px;   height: 3px;   animation-duration: 13s; animation-delay: 2.2s; }
        .dust-mote:nth-child(6) { left: 73%; width: 2px;   height: 2px;   animation-duration: 11s; animation-delay: 5.4s; }
        .dust-mote:nth-child(7) { left: 15%; width: 2px;   height: 2px;   animation-duration: 16s; animation-delay: 6.6s; }
        .dust-mote:nth-child(8) { left: 43%; width: 2.5px; height: 2.5px; animation-duration: 13s; animation-delay: 7.4s; }

        /* ════ Main Scene (Clean Open Sky — Fits 100vh Zero Scroll) ════ */
        .scene {
            position: relative;
            z-index: 2;
            height: 100vh;
            width: 100%;
            padding: 32px 46px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 44px;
            overflow: hidden;
        }

        /* ════ Left Open-Air Editorial Statement ════ */
        .hero-story {
            max-width: 600px;
            align-self: flex-end;
            padding-bottom: 6px;
        }

        .arabic-tag {
            font-family: 'Amiri', serif;
            font-size: clamp(22px, 2.3vw, 29px);
            color: var(--gold-soft);
            margin-bottom: 10px;
            line-height: 1.45;
            text-shadow: 0 2px 16px rgba(0, 0, 0, 0.78);
            opacity: 0;
            animation: fadeUp 0.75s cubic-bezier(0.16, 1, 0.3, 1) 0.42s forwards;
        }

        .gold-rule-short {
            width: 56px;
            height: 2px;
            border-radius: 2px;
            background: linear-gradient(90deg, var(--gold-soft), var(--gold));
            margin-bottom: 14px;
            transform-origin: left center;
            transform: scaleX(0);
            animation: barExpand 0.75s cubic-bezier(0.16, 1, 0.3, 1) 0.52s forwards;
        }

        .display-heading {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(36px, 4.3vw, 56px);
            font-weight: 700;
            line-height: 1.02;
            letter-spacing: -1.2px;
            color: #FFFFFF;
            text-shadow: 0 8px 30px rgba(0, 0, 0, 0.5);
            margin-bottom: 16px;
        }

        .display-heading em {
            font-family: 'Instrument Serif', Georgia, serif;
            font-style: italic;
            font-weight: 400;
            font-size: 1.13em;
            letter-spacing: 0;
            background: linear-gradient(100deg, var(--gold-soft) 10%, #FFFFFF 44%, var(--gold-bright) 72%, var(--gold-soft) 95%);
            background-size: 260% 100%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: goldGlint 9s ease-in-out infinite 1.4s;
        }

        .clip-line {
            display: block;
            overflow: hidden;
            padding-bottom: 5px;
        }

        .clip-line > span {
            display: inline-block;
            opacity: 0;
            animation: maskUp 0.85s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .clip-line.l1 > span { animation-delay: 0.54s; }
        .clip-line.l2 > span { animation-delay: 0.66s; }

        .hero-caption {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            font-size: 12.5px;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.9);
            opacity: 0;
            animation: fadeUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) 0.8s forwards;
        }

        /* Smooth rotating operational subtitle */
        .rotating-note {
            height: 20px;
            position: relative;
            margin: -6px 0 14px;
            overflow: hidden;
            font-size: 13.5px;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.84);
            text-shadow: 0 2px 12px rgba(0, 0, 0, 0.6);
            opacity: 0;
            animation: fadeUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) 0.74s forwards;
        }

        .rotating-note span {
            position: absolute;
            left: 0;
            top: 0;
            white-space: nowrap;
            opacity: 0;
            transform: translateY(10px);
            transition: opacity 0.55s ease, transform 0.55s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .rotating-note span.is-active {
            opacity: 1;
            transform: translateY(0);
        }

        .rotating-note span.is-exit {
            opacity: 0;
            transform: translateY(-10px);
        }

        .cap-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 13px;
            border-radius: 999px;
            background: rgba(3, 27, 9, 0.48);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.25s ease, background-color 0.25s ease;
        }

        .cap-item:hover {
            transform: translateY(-2px);
            border-color: rgba(247, 225, 163, 0.56);
            background: rgba(6, 59, 20, 0.68);
        }

        .cap-item i {
            color: var(--gold-soft);
            font-size: 13.5px;
        }

        /* ════ Right Floating Frosted-Ivory Architectural Login Dock ════ */
        .login-dock {
            width: 100%;
            max-width: 398px;
            background: var(--glass-ivory);
            backdrop-filter: blur(28px) saturate(145%);
            -webkit-backdrop-filter: blur(28px) saturate(145%);
            border-radius: 24px;
            padding: 28px 34px 24px;
            color: var(--ink);
            box-shadow:
                0 34px 82px rgba(0, 0, 0, 0.52),
                0 0 0 1px rgba(247, 225, 163, 0.36),
                inset 0 1px 0 rgba(255, 255, 255, 0.98);
            position: relative;
            overflow: hidden;
            flex-shrink: 0;
            opacity: 0;
            animation: dockEnter 0.85s cubic-bezier(0.16, 1, 0.3, 1) 0.4s forwards;
        }

        /* Flowing metallic emerald & gold top edge */
        .login-dock::before {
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

        /* Ultra-subtle cursor glass reflection sheen */
        .dock-sheen {
            position: absolute;
            inset: 0;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.35s ease;
            background: radial-gradient(
                320px circle at var(--sx, 50%) var(--sy, 20%),
                rgba(212, 160, 23, 0.085),
                transparent 65%
            );
            z-index: 0;
        }

        .login-dock:hover .dock-sheen {
            opacity: 1;
        }

        .dock-content {
            position: relative;
            z-index: 2;
        }

        .dock-logo {
            text-align: center;
            margin-bottom: 10px;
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
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.86), transparent);
            pointer-events: none;
            opacity: 0;
            animation: foilSweep 1.15s cubic-bezier(0.16, 1, 0.3, 1) 0.96s forwards;
        }

        .dock-logo img {
            height: 112px;
            width: auto;
            max-width: 100%;
            object-fit: contain;
            display: inline-block;
            opacity: 0;
            animation: logoSettle 0.75s cubic-bezier(0.16, 1, 0.3, 1) 0.56s forwards;
            transition: transform 0.32s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .dock-logo img:hover {
            transform: scale(1.04) translateY(-2px);
        }

        /* Clean hairline kicker */
        .kicker-line {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            color: #7D641C;
            margin: 0 auto 10px;
            max-width: 240px;
            opacity: 0;
            animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) 0.62s forwards;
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
            margin-bottom: 18px;
            opacity: 0;
            animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) 0.66s forwards;
        }

        .dock-head h1 {
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -0.45px;
            color: var(--emerald-main);
            margin-bottom: 2px;
        }

        .dock-head p {
            font-size: 12px;
            color: var(--muted);
        }

        .dock-step {
            opacity: 0;
            animation: fadeUp 0.58s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .ds-1 { animation-delay: 0.72s; }
        .ds-2 { animation-delay: 0.79s; }
        .ds-3 { animation-delay: 0.86s; }
        .ds-4 { animation-delay: 0.93s; }

        /* Alerts */
        .alert-msg {
            border-radius: 10px;
            padding: 8px 12px;
            font-size: 12px;
            margin-bottom: 13px;
            line-height: 1.4;
            animation: fadeUp 0.32s ease forwards;
        }

        .alert-ok {
            background: #EAF7EE;
            border: 1px solid #B6DFC2;
            color: var(--emerald-main);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            transition: opacity 0.25s ease, transform 0.25s ease;
        }

        .alert-ok-text {
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .alert-close {
            background: transparent;
            border: none;
            color: var(--emerald-main);
            opacity: 0.65;
            cursor: pointer;
            font-size: 15px;
            line-height: 1;
            padding: 2px;
            transition: opacity 0.2s ease, transform 0.2s ease;
        }

        .alert-close:hover {
            opacity: 1;
            transform: scale(1.1);
        }

        .alert-err {
            background: #FEF2F2;
            border: 1px solid #FECACA;
            color: #991B1B;
            animation: fadeUp 0.28s ease forwards, shake 0.42s ease 0.08s;
        }

        .alert-err ul {
            margin: 3px 0 0 16px;
        }

        /* ════ Modern Floating-Label Inputs ════ */
        .float-field {
            position: relative;
            margin-bottom: 14px;
        }

        .float-field input {
            width: 100%;
            height: 50px;
            padding: 17px 40px 5px 40px;
            border-radius: 12px;
            border: 1.3px solid var(--line);
            background: #FFFFFF;
            color: var(--ink);
            caret-color: var(--emerald-dome);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13.5px;
            font-weight: 500;
            outline: none;
            transition: border-color 0.22s ease, box-shadow 0.22s ease;
        }

        .valid-check {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%) scale(0.6);
            font-size: 17px;
            color: var(--emerald-dome);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.24s ease, transform 0.28s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .valid-check.show {
            opacity: 1;
            transform: translateY(-50%) scale(1);
        }

        .float-field input:hover {
            border-color: #B4C4B8;
        }

        .float-field input:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3.5px rgba(212, 160, 23, 0.16);
        }

        .float-field input.is-invalid {
            border-color: #DC2626;
        }

        /* Override Chrome/Edge blue autofill background */
        .float-field input:-webkit-autofill,
        .float-field input:-webkit-autofill:hover,
        .float-field input:-webkit-autofill:focus {
            -webkit-text-fill-color: var(--ink) !important;
            -webkit-box-shadow: 0 0 0 1000px #FFFFFF inset !important;
            box-shadow: 0 0 0 1000px #FFFFFF inset !important;
            transition: background-color 5000s ease-in-out 0s;
        }

        .float-label {
            position: absolute;
            left: 40px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 13px;
            font-weight: 500;
            color: #77877C;
            pointer-events: none;
            transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
            transform-origin: left top;
        }

        .float-field input:focus + .float-label,
        .float-field input:not(:placeholder-shown) + .float-label,
        .float-field input:-webkit-autofill + .float-label {
            top: 7px;
            transform: translateY(0) scale(0.8);
            color: var(--emerald-main);
            font-weight: 700;
        }

        .float-field input:focus + .float-label {
            color: var(--emerald-dome);
        }

        .in-icon {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 17px;
            color: #75877A;
            pointer-events: none;
            transition: color 0.22s ease, transform 0.22s ease;
        }

        .float-field input:focus ~ .in-icon {
            color: var(--emerald-dome);
            transform: translateY(-50%) scale(1.08);
        }

        .in-bar {
            position: absolute;
            bottom: 0;
            left: 12px;
            right: 12px;
            height: 2px;
            border-radius: 2px;
            background: linear-gradient(90deg, var(--emerald-dome), var(--gold));
            transform-origin: left center;
            transform: scaleX(0);
            transition: transform 0.34s cubic-bezier(0.16, 1, 0.3, 1);
            pointer-events: none;
        }

        .float-field input:focus ~ .in-bar {
            transform: scaleX(1);
        }

        .pw-btn {
            position: absolute;
            right: 7px;
            top: 50%;
            transform: translateY(-50%);
            width: 30px;
            height: 30px;
            border: none;
            background: transparent;
            color: #75877A;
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

        .pw-btn i.pop {
            animation: iconPop 0.22s ease;
        }

        /* Subtle Caps Lock Hint */
        .caps-hint {
            display: none;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 600;
            color: #A16207;
            margin: -8px 0 10px 4px;
        }

        .caps-hint.show {
            display: flex;
            animation: fadeUp 0.2s ease forwards;
        }

        /* Custom Animated Checkbox */
        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 2px 0 16px;
        }

        .remember-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            color: var(--muted);
            cursor: pointer;
            user-select: none;
            position: relative;
        }

        .remember-label input {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .custom-box {
            width: 16px;
            height: 16px;
            border-radius: 5px;
            background: #FFFFFF;
            border: 1.5px solid #BFCBC2;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
            flex-shrink: 0;
        }

        .custom-box::after {
            content: '';
            width: 4.5px;
            height: 8px;
            border: solid #FFFFFF;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg) scale(0);
            margin-top: -1.5px;
            transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .remember-label:hover .custom-box {
            border-color: var(--gold);
        }

        .remember-label input:checked + .custom-box {
            background: var(--emerald-main);
            border-color: var(--emerald-main);
            box-shadow: 0 0 0 3px rgba(17, 128, 50, 0.14);
        }

        .remember-label input:checked + .custom-box::after {
            transform: rotate(45deg) scale(1);
        }

        .sec-tag {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 11px;
            font-weight: 600;
            color: var(--emerald-dome);
        }

        /* ════ Liquid Horizontal Wipe Emerald-to-Gold Button ════ */
        .btn-enter {
            width: 100%;
            height: 47px;
            border: none;
            border-radius: 12px;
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
            box-shadow:
                0 10px 24px rgba(6, 59, 20, 0.28),
                inset 0 1px 0 rgba(255, 255, 255, 0.22);
            transition: transform 0.22s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.22s ease, color 0.28s ease;
        }

        .btn-enter::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(120deg, var(--gold) 0%, var(--gold-bright) 55%, var(--gold-soft) 100%);
            transform: translateX(-101%);
            transition: transform 0.42s cubic-bezier(0.16, 1, 0.3, 1);
            z-index: 0;
        }

        .btn-enter > * {
            position: relative;
            z-index: 1;
        }

        .btn-enter .arrow {
            font-size: 16px;
            color: var(--gold-soft);
            transition: transform 0.25s ease, color 0.28s ease;
        }

        .btn-enter:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 30px rgba(212, 160, 23, 0.42);
            color: var(--emerald-abyss);
        }

        .btn-enter:hover::before {
            transform: translateX(0);
        }

        .btn-enter:hover .arrow {
            transform: translateX(5px);
            color: var(--emerald-abyss);
        }

        .btn-enter:active {
            transform: translateY(0) scale(0.985);
        }

        .btn-enter.is-loading {
            pointer-events: none;
            opacity: 0.92;
        }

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
        .btn-enter.is-loading .arrow { display: none; }

        @keyframes rippleExpand {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }

        .btn-ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(247, 225, 163, 0.52);
            transform: scale(0);
            animation: rippleExpand 0.6s ease-out forwards;
            pointer-events: none;
            z-index: 2;
        }

        .dock-footer {
            margin-top: 15px;
            padding-top: 11px;
            border-top: 1px solid rgba(6, 59, 20, 0.09);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 10.5px;
            color: var(--muted);
        }

        .dock-footer .foot-gem {
            width: 4px;
            height: 4px;
            background: var(--gold);
            transform: rotate(45deg);
            flex-shrink: 0;
        }

        /* ════ Bottom Cinema Film Progress Line ════ */
        .film-progress {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: rgba(255, 255, 255, 0.14);
            z-index: 6;
            pointer-events: none;
        }

        .film-progress-fill {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, var(--emerald-dome), var(--gold), var(--gold-soft));
            transition: width 0.25s linear;
        }

        /* ════ Responsive ════ */
        @media (max-width: 920px) {
            .scene {
                height: auto;
                min-height: 100vh;
                flex-direction: column;
                justify-content: center;
                padding: 28px 16px;
                gap: 24px;
                overflow-y: auto;
            }
            .hero-story {
                align-self: center;
                text-align: center;
                max-width: 440px;
                padding-bottom: 0;
            }
            .gold-rule-short {
                margin-left: auto;
                margin-right: auto;
            }
            .hero-caption {
                justify-content: center;
            }
            .rotating-note span {
                left: 50%;
                transform: translate(-50%, 10px);
            }
            .rotating-note span.is-active {
                transform: translate(-50%, 0);
            }
            .rotating-note span.is-exit {
                transform: translate(-50%, -10px);
            }
            .login-dock {
                max-width: 410px;
            }
            .flight-arc-svg {
                display: none;
            }
        }

        @media (max-height: 550px) {
            .scene {
                height: auto;
                min-height: 100vh;
                overflow-y: auto;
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
            .cinema-shutter { display: none; }
        }
    </style>
</head>

<body>

    <!-- Opening Emerald Cinema Curtain -->
    <div class="cinema-shutter" aria-hidden="true"></div>

    <!-- Full-Viewport Clear Masjid al-Haram Video Backdrop -->
    <div class="video-backdrop" aria-hidden="true">
        <div class="video-parallax" id="videoParallax">
            <div class="video-poster"></div>
            <video id="bgVideo" class="bg-video" autoplay muted loop playsinline preload="auto"
                poster="{{ asset('assets/images/logo/omer-f-arslan-W0FhhtnMd8k-unsplash.jpg') }}">
                <!-- Optional fast offline video: public/assets/videos/hajj-bg.mp4 -->
                <source src="{{ asset('assets/videos/hajj-bg.mp4') }}" type="video/mp4">
                <source src="https://upload.wikimedia.org/wikipedia/commons/c/c2/Great_Mosque_of_Mecca_%284k_video%29_-_May_27%2C_2014.webm" type="video/webm">
            </video>
        </div>

        <div class="video-grade"></div>
        <div class="sunlight-wash"></div>

        <!-- Minimal golden flight arc + gliding plane silhouette (logo homage) -->
        <svg class="flight-arc-svg" viewBox="0 0 1440 800" preserveAspectRatio="xMidYMid slice">
            <defs>
                <linearGradient id="goldArcGrad" x1="0%" y1="100%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#F7E1A3" stop-opacity="0" />
                    <stop offset="45%" stop-color="#F7E1A3" stop-opacity="0.92" />
                    <stop offset="100%" stop-color="#D4A017" stop-opacity="0" />
                </linearGradient>
                <linearGradient id="goldArcGrad2" x1="0%" y1="100%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#E5C158" stop-opacity="0" />
                    <stop offset="50%" stop-color="#F7E1A3" stop-opacity="0.6" />
                    <stop offset="100%" stop-color="#D4A017" stop-opacity="0" />
                </linearGradient>
            </defs>
            <path id="flightArc" class="flight-arc-path" d="M 60 390 Q 430 48 920 245" />
            <path class="flight-arc-secondary" d="M 140 520 Q 520 140 960 320" />
            <g class="flight-plane-group">
                <path d="M 10 0 L -7 -6 L -3 0 L -7 6 Z" fill="#F7E1A3">
                    <animateMotion dur="9s" begin="1s" repeatCount="indefinite" rotate="auto">
                        <mpath href="#flightArc" />
                    </animateMotion>
                </path>
            </g>
        </svg>

        <!-- Whisper-subtle warm golden dust motes -->
        <div class="dust-layer">
            <span class="dust-mote"></span>
            <span class="dust-mote"></span>
            <span class="dust-mote"></span>
            <span class="dust-mote"></span>
            <span class="dust-mote"></span>
            <span class="dust-mote"></span>
            <span class="dust-mote"></span>
            <span class="dust-mote"></span>
        </div>
    </div>

    <!-- Main Open-Air Scene -->
    <main class="scene">

        <section class="hero-story">
            <div class="arabic-tag">لَبَّيْكَ اللَّهُمَّ لَبَّيْكَ &nbsp;&bull;&nbsp; بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ</div>
            <div class="gold-rule-short" aria-hidden="true"></div>
            <h2 class="display-heading">
                <span class="clip-line l1"><span>Where Sacred Journeys</span></span>
                <span class="clip-line l2"><span><em>Begin with Precision.</em></span></span>
            </h2>
            <div class="rotating-note" aria-live="polite">
                <span class="is-active">Pilgrim contracts, groups &amp; complete Hajj management</span>
                <span>Seamless flight logistics, hotels &amp; room allocations</span>
                <span>Live pilgrim E-passes, vouchers &amp; financial ledgers</span>
            </div>
            <div class="hero-caption">
                <span class="cap-item"><i class="ri-compass-3-line"></i> Hajj &amp; Umrah</span>
                <span class="cap-item"><i class="ri-flight-takeoff-line"></i> Flights &amp; Transfers</span>
                <span class="cap-item"><i class="ri-hotel-line"></i> Hotels &amp; Accounts</span>
            </div>
        </section>

        <section class="login-dock" id="loginDock" aria-label="Portal sign in">
            <div class="dock-sheen" id="dockSheen" aria-hidden="true"></div>

            <div class="dock-content">

                <div class="dock-logo">
                    <img src="{{ asset('assets/images/Global Hajj.png') }}" alt="Global Hajj & Umrah Services Pvt Ltd">
                </div>

                <div class="kicker-line">Management Portal</div>

                <div class="dock-head">
                    <h1>Welcome Back</h1>
                    <p>Sign in with your account credentials</p>
                </div>

                @if (session('success'))
                    <div class="alert-msg alert-ok" id="successAlert">
                        <span class="alert-ok-text">
                            <i class="ri-checkbox-circle-fill"></i>
                            <span>{{ session('success') }}</span>
                        </span>
                        <button type="button" class="alert-close" onclick="dismissSuccessAlert()" aria-label="Dismiss message">
                            <i class="ri-close-line"></i>
                        </button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert-msg alert-err">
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

                    <div class="float-field dock-step ds-1">
                        <input type="email" id="email" name="email"
                            class="@error('email') is-invalid @enderror"
                            value="{{ old('email') }}" required autofocus
                            autocomplete="email"
                            placeholder=" ">
                        <label class="float-label" for="email">Email Address</label>
                        <i class="ri-mail-line in-icon"></i>
                        <i class="ri-checkbox-circle-line valid-check" id="emailValidIcon" aria-hidden="true"></i>
                        <span class="in-bar" aria-hidden="true"></span>
                    </div>

                    <div class="float-field dock-step ds-2">
                        <input type="password" id="password" name="password"
                            class="@error('password') is-invalid @enderror"
                            required autocomplete="current-password"
                            placeholder=" ">
                        <label class="float-label" for="password">Password</label>
                        <i class="ri-lock-line in-icon"></i>
                        <button type="button" class="pw-btn" onclick="togglePassword()" aria-label="Show or hide password">
                            <i id="pwIcon" class="ri-eye-line"></i>
                        </button>
                        <span class="in-bar" aria-hidden="true"></span>
                    </div>

                    <div class="caps-hint" id="capsHint">
                        <i class="ri-error-warning-line"></i> Caps Lock is on
                    </div>

                    <div class="remember-row dock-step ds-3">
                        <label class="remember-label">
                            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                            <span class="custom-box" aria-hidden="true"></span>
                            <span>Remember me</span>
                        </label>
                        <span class="sec-tag"><i class="ri-shield-check-line"></i> Secured</span>
                    </div>

                    <button type="submit" class="btn-enter dock-step ds-4" id="submitBtn">
                        <span class="spinner" aria-hidden="true"></span>
                        <span id="submitText">Enter Management Portal</span>
                        <i class="ri-arrow-right-line arrow"></i>
                    </button>
                </form>

                <div class="dock-footer">
                    <span>&copy; {{ date('Y') }}</span>
                    <span class="foot-gem" aria-hidden="true"></span>
                    <span>Global Hajj &amp; Umrah Services Pvt Ltd</span>
                </div>

            </div>
        </section>

    </main>

    <!-- Subtle bottom video timeline progress -->
    <div class="film-progress" aria-hidden="true">
        <div class="film-progress-fill" id="filmProgress"></div>
    </div>

    <script>
        /* Password visibility toggle */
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

        /* Helpful Caps Lock indicator */
        const pwInput = document.getElementById('password');
        const capsHint = document.getElementById('capsHint');
        if (pwInput && capsHint) {
            ['keyup', 'keydown'].forEach(evt => {
                pwInput.addEventListener(evt, function (e) {
                    if (e.getModifierState && e.getModifierState('CapsLock')) {
                        capsHint.classList.add('show');
                    } else {
                        capsHint.classList.remove('show');
                    }
                });
            });
            pwInput.addEventListener('blur', () => capsHint.classList.remove('show'));
        }

        /* Dismissible success alert */
        function dismissSuccessAlert() {
            const el = document.getElementById('successAlert');
            if (!el) return;
            el.style.opacity = '0';
            el.style.transform = 'translateY(-6px)';
            setTimeout(() => el.remove(), 260);
        }

        /* Live email valid checkmark */
        const emailField = document.getElementById('email');
        const emailValidIcon = document.getElementById('emailValidIcon');
        function checkEmailValid() {
            if (!emailField || !emailValidIcon) return;
            const ok = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailField.value.trim());
            emailValidIcon.classList.toggle('show', ok);
        }
        if (emailField) {
            emailField.addEventListener('input', checkEmailValid);
            setTimeout(checkEmailValid, 150);
        }

        /* Subtle rotating editorial note */
        const noteItems = document.querySelectorAll('.rotating-note span');
        let noteIdx = 0;
        if (noteItems.length > 1 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            setInterval(() => {
                const curr = noteItems[noteIdx];
                curr.classList.remove('is-active');
                curr.classList.add('is-exit');
                setTimeout(() => curr.classList.remove('is-exit'), 600);
                noteIdx = (noteIdx + 1) % noteItems.length;
                noteItems[noteIdx].classList.add('is-active');
            }, 4200);
        }

        /* Button tactile ripple */
        const form = document.getElementById('loginForm');
        const submitBtn = document.getElementById('submitBtn');
        const submitText = document.getElementById('submitText');
        if (submitBtn) {
            submitBtn.addEventListener('click', function (e) {
                const rect = submitBtn.getBoundingClientRect();
                const r = document.createElement('span');
                const size = Math.max(rect.width, rect.height);
                r.className = 'btn-ripple';
                r.style.width = r.style.height = size + 'px';
                r.style.left = (e.clientX - rect.left - size / 2) + 'px';
                r.style.top = (e.clientY - rect.top - size / 2) + 'px';
                submitBtn.appendChild(r);
                setTimeout(() => r.remove(), 650);
            });
        }
        if (form && submitBtn) {
            form.addEventListener('submit', function () {
                if (form.checkValidity()) {
                    submitBtn.classList.add('is-loading');
                    submitText.textContent = 'Signing in...';
                }
            });
        }

        /* Background video fade-in & timeline progress bar */
        const bgVideo = document.getElementById('bgVideo');
        const filmProgress = document.getElementById('filmProgress');

        if (bgVideo) {
            bgVideo.addEventListener('canplay', function () {
                bgVideo.classList.add('is-ready');
            });
            bgVideo.addEventListener('timeupdate', function () {
                if (filmProgress && bgVideo.duration) {
                    filmProgress.style.width = ((bgVideo.currentTime / bgVideo.duration) * 100) + '%';
                }
            });
            const p = bgVideo.play();
            if (p !== undefined) {
                p.then(() => {
                    if (bgVideo.readyState >= 2) bgVideo.classList.add('is-ready');
                }).catch(() => {});
            }
        }

        /* Subtle lens-like parallax + gentle dock glass reflection on desktop */
        const parallax = document.getElementById('videoParallax');
        const dock = document.getElementById('loginDock');
        const dockSheen = document.getElementById('dockSheen');
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const canHover = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

        if (!reducedMotion && canHover) {
            if (parallax) {
                document.addEventListener('mousemove', function (e) {
                    const dx = ((e.clientX / window.innerWidth) - 0.5) * -15;
                    const dy = ((e.clientY / window.innerHeight) - 0.5) * -10;
                    parallax.style.transform = `translate3d(${dx}px, ${dy}px, 0)`;
                });
            }
            if (dock && dockSheen) {
                dock.addEventListener('mousemove', function (e) {
                    const r = dock.getBoundingClientRect();
                    dockSheen.style.setProperty('--sx', `${e.clientX - r.left}px`);
                    dockSheen.style.setProperty('--sy', `${e.clientY - r.top}px`);
                });
            }
        }
    </script>

</body>

</html>
