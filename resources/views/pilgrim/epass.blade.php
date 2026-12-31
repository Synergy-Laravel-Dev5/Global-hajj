<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Official Hajj E-Pass | {{ $person->full_name ?? ($booking->client->name ?? 'Pilgrim') }} | Global Hajj & Umrah Services</title>

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Cinzel:wght@700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/MaterialDesign-Webfont/7.2.96/css/materialdesignicons.min.css">

    @php
        $pkgType = strtolower($booking->package_type ?? 'hajj');
        $appName = strtoupper($booking->company?->company_name ?? 'GLOBAL HAJJ & UMRAH SERVICES');
        $brandCompany = $booking->company ?? null;
        $brandLogo = asset('assets/images/Global Hajj.png');
        if ($brandCompany && !empty($brandCompany->company_logo)) {
            if (file_exists(public_path($brandCompany->company_logo))) {
                $brandLogo = asset($brandCompany->company_logo);
            } elseif (file_exists(public_path('storage/' . $brandCompany->company_logo))) {
                $brandLogo = asset('storage/' . $brandCompany->company_logo);
            }
        }
        $agencyPhone = $booking->emergency_phone ?? ($booking->phone ?? '+92 300 0000000');
        $pilgrimName = $person->full_name ?? ($booking->client->name ?? 'Hajj Pilgrim');
        $hajjId = \App\Models\BookingPerson::formatHajjId($person->hajj_id) ?? ('GH27' . str_pad($person->id ?? 1, 3, '0', STR_PAD_LEFT));
        $hbNumber = \App\Models\BookingPerson::formatHbNumber($person->hb_number) ?? 'HB0001';
        $passport = $person->passport_number ?? ($booking->passport_number ?? '—');
        $roomNo = $person->room_number ?? ($booking->room_number ?? 'PENDING');
        $packageYear = $booking->package_year ?? date('Y');
        $voucherNo = $booking->voucher_number ?? $booking->id;

        $pilgrimPhoto = null;
        if (!empty($person->photo) && file_exists(public_path($person->photo))) {
            $pilgrimPhoto = asset($person->photo);
        } elseif (!empty($person->passport_image) && file_exists(public_path($person->passport_image))) {
            $pilgrimPhoto = asset($person->passport_image);
        }

        $genderRaw = ucfirst(strtolower(trim((string) ($person->gender ?? 'Male'))));
        $isFemale = strtolower($genderRaw) === 'female';
    @endphp

    <style>
        :root {
            --emerald-deep: #011507;
            --emerald-dark: #042d0f;
            --emerald: #063b14;
            --emerald-mid: #0b5d22;
            --emerald-soft: #eef5f0;
            --gold: #d4a017;
            --gold-deep: #9a7008;
            --gold-light: #f7e1a3;
            --gold-cream: #fcf6e4;
            --ivory: #faf8f1;
            --ink: #042d0f;
            --muted: #5a6d60;
            --border: #d4e3d8;
            --danger: #b91c1c;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            -webkit-tap-highlight-color: transparent;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: radial-gradient(circle at top center, #0d3c1a 0%, #04200c 52%, #021106 100%);
            color: var(--ink);
            font-size: 13.5px;
            line-height: 1.5;
            min-height: 100vh;
            padding: 18px 12px 42px;
        }

        .pass-shell {
            max-width: 480px;
            margin: 0 auto;
            background: var(--ivory);
            border-radius: 26px;
            border: 2px solid var(--gold);
            box-shadow: 0 28px 65px rgba(0, 0, 0, 0.52), 0 0 0 4px rgba(212, 160, 23, 0.14);
            overflow: hidden;
            position: relative;
        }

        /* ══ VIP Hero Banner ══ */
        .pass-hero {
            background: linear-gradient(155deg, var(--emerald-deep) 0%, var(--emerald) 48%, var(--emerald-mid) 100%);
            padding: 18px 20px 44px;
            color: #ffffff;
            position: relative;
            overflow: hidden;
        }

        .hero-geo {
            position: absolute;
            inset: 0;
            opacity: 0.14;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'%3E%3Cpath d='M20 2 L24 16 L38 20 L24 24 L20 38 L16 24 L2 20 L16 16 Z' fill='none' stroke='%23f7e1a3' stroke-width='0.9'/%3E%3Ccircle cx='20' cy='20' r='2.3' fill='%23d4a017'/%3E%3C/svg%3E");
            background-size: 32px 32px;
            pointer-events: none;
        }

        .hero-glow {
            position: absolute;
            right: -38px;
            top: -38px;
            width: 170px;
            height: 170px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(212, 160, 23, 0.28) 0%, transparent 68%);
            pointer-events: none;
        }

        .hero-topbar {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding-bottom: 14px;
            border-bottom: 1px solid rgba(247, 225, 163, 0.22);
        }

        .brand-lockup {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .brand-logo-wrap {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #ffffff;
            border: 2px solid var(--gold);
            padding: 3px;
            flex-shrink: 0;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.35);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-logo-wrap img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .brand-name {
            font-family: 'Cinzel', serif;
            font-size: 11.5px;
            font-weight: 900;
            letter-spacing: 0.4px;
            color: #ffffff;
            line-height: 1.2;
        }

        .brand-sub {
            font-size: 9.5px;
            font-weight: 700;
            color: var(--gold-light);
            letter-spacing: 0.6px;
            text-transform: uppercase;
            margin-top: 1px;
        }

        .live-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(17, 128, 50, 0.32);
            border: 1px solid rgba(110, 231, 183, 0.55);
            color: #a7f3d0;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            flex-shrink: 0;
        }

        .live-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #34d399;
            box-shadow: 0 0 0 0 rgba(52, 211, 153, 0.7);
            animation: livePulse 1.7s infinite;
        }

        @keyframes livePulse {
            0% { box-shadow: 0 0 0 0 rgba(52, 211, 153, 0.7); }
            70% { box-shadow: 0 0 0 7px rgba(52, 211, 153, 0); }
            100% { box-shadow: 0 0 0 0 rgba(52, 211, 153, 0); }
        }

        /* Hero Pilgrim Profile */
        .hero-profile {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 16px;
            margin-top: 16px;
        }

        .hero-avatar-arch {
            width: 78px;
            height: 92px;
            padding: 3px;
            border-radius: 999px 999px 14px 14px;
            background: linear-gradient(180deg, var(--gold-light) 0%, var(--gold) 65%, var(--emerald-deep) 100%);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35);
            flex-shrink: 0;
            position: relative;
        }

        .hero-avatar-inner {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 999px 999px 11px 11px;
            background: linear-gradient(180deg, #ffffff 0%, #e6f2ea 100%);
            border: 1.5px solid #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Cinzel', serif;
            font-size: 32px;
            font-weight: 900;
            color: var(--emerald);
        }

        .hero-avatar-check {
            position: absolute;
            bottom: -3px;
            right: -3px;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #118032;
            color: var(--gold-light);
            border: 2px solid #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.35);
        }

        .hero-meta {
            flex: 1;
            min-width: 0;
        }

        .hero-id-row {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 6px;
        }

        .pill-hajj {
            background: linear-gradient(135deg, #fae8ad 0%, var(--gold) 100%);
            color: var(--emerald-dark);
            font-size: 11px;
            font-weight: 900;
            padding: 2px 9px;
            border-radius: 999px;
            letter-spacing: 0.45px;
        }

        .pill-hb {
            background: rgba(255, 255, 255, 0.14);
            color: var(--gold-light);
            border: 1px solid rgba(247, 225, 163, 0.55);
            font-size: 11px;
            font-weight: 800;
            padding: 2px 9px;
            border-radius: 999px;
            letter-spacing: 0.4px;
        }

        .hero-meta h1 {
            font-size: 19px;
            font-weight: 900;
            line-height: 1.18;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            color: #ffffff;
            margin-bottom: 4px;
        }

        .hero-pkg {
            font-size: 11.5px;
            font-weight: 600;
            color: #d7e8dc;
            display: flex;
            align-items: center;
            gap: 5px;
            flex-wrap: wrap;
        }

        .hero-pkg i {
            color: var(--gold-light);
        }

        .hero-wave {
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 22px;
            display: block;
            z-index: 2;
        }

        /* ══ Main Content ══ */
        .pass-content {
            padding: 0 16px 20px;
            position: relative;
            z-index: 3;
        }

        /* Floating Quick Action Grid */
        .action-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-top: -18px;
            margin-bottom: 18px;
        }

        .action-btn {
            background: #ffffff;
            border: 1px solid var(--border);
            border-bottom: 2.5px solid var(--gold);
            border-radius: 14px;
            padding: 12px 8px;
            text-align: center;
            text-decoration: none;
            color: var(--emerald-dark);
            box-shadow: 0 8px 18px rgba(4, 45, 15, 0.1);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 800;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(4, 45, 15, 0.16);
            color: var(--emerald);
        }

        .action-icon {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }

        .icon-call { background: linear-gradient(135deg, #042d0f 0%, #0b5d22 100%); color: var(--gold-light); }
        .icon-wa { background: linear-gradient(135deg, #16a34a 0%, #15803d 100%); color: #ffffff; }
        .icon-print { background: linear-gradient(135deg, #fbf3d6 0%, #eed78d 100%); color: var(--emerald-dark); border: 1px solid var(--gold); }

        /* Section Card */
        .section-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 18px;
            overflow: hidden;
            margin-bottom: 14px;
            box-shadow: 0 4px 14px rgba(4, 45, 15, 0.05);
        }

        .section-head {
            background: linear-gradient(90deg, var(--emerald-soft) 0%, #fbf7e8 100%);
            border-bottom: 1px solid var(--border);
            padding: 11px 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .section-title {
            font-size: 12px;
            font-weight: 900;
            color: var(--emerald);
            display: inline-flex;
            align-items: center;
            gap: 7px;
            text-transform: uppercase;
            letter-spacing: 0.45px;
        }

        .section-title i {
            font-size: 16px;
            color: var(--gold-deep);
        }

        .section-chip {
            background: var(--emerald);
            color: var(--gold-light);
            border: 1px solid var(--gold);
            padding: 2px 9px;
            border-radius: 999px;
            font-size: 9.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .section-body {
            padding: 14px;
        }

        /* Info Mini Cards Grid */
        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 9px;
        }

        .detail-tile {
            background: var(--ivory);
            border: 1px solid #e1eadf;
            border-left: 3px solid var(--gold);
            border-radius: 10px;
            padding: 9px 11px;
        }

        .detail-tile-blood {
            background: #fef6f6;
            border-color: #f4d1d1;
            border-left-color: var(--danger);
        }

        .detail-label {
            display: block;
            font-size: 9.5px;
            font-weight: 800;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 2px;
        }

        .detail-val {
            display: block;
            font-size: 13px;
            font-weight: 800;
            color: var(--emerald-dark);
            word-break: break-word;
        }

        .detail-val a {
            color: var(--emerald-dark);
            text-decoration: none;
        }

        /* Hotel Cards */
        .hotel-card {
            background: var(--ivory);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 13px;
            margin-bottom: 10px;
            position: relative;
        }

        .hotel-card:last-child {
            margin-bottom: 0;
        }

        .hotel-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 6px;
        }

        .hotel-tag {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.35px;
        }

        .tag-makkah { background: var(--emerald-dark); color: var(--gold-light); border: 1px solid var(--gold); }
        .tag-azizia { background: var(--gold-cream); color: #755602; border: 1px solid var(--gold); }
        .tag-madinah { background: var(--emerald-mid); color: #ffffff; border: 1px solid var(--emerald); }

        .room-pill {
            background: var(--emerald);
            color: var(--gold-light);
            border: 1px solid var(--gold);
            font-size: 10.5px;
            font-weight: 900;
            padding: 2px 9px;
            border-radius: 999px;
            white-space: nowrap;
        }

        .hotel-name {
            font-size: 14.5px;
            font-weight: 900;
            color: var(--emerald-dark);
            margin-bottom: 9px;
            line-height: 1.25;
        }

        .hotel-meta-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 7px;
        }

        .hotel-meta-box {
            background: #ffffff;
            border: 1px solid #e1eadf;
            border-radius: 8px;
            padding: 7px 9px;
        }

        .hotel-hijri {
            display: block;
            font-size: 10px;
            font-weight: 700;
            color: var(--gold-deep);
            margin-top: 1px;
        }

        .btn-maps {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: 100%;
            background: linear-gradient(135deg, var(--emerald-dark) 0%, var(--emerald-mid) 100%);
            border: 1px solid var(--gold);
            padding: 8px 14px;
            border-radius: 10px;
            color: var(--gold-light);
            font-size: 11.5px;
            font-weight: 800;
            text-decoration: none;
            margin-top: 10px;
            transition: opacity 0.15s ease;
        }

        .btn-maps:hover {
            opacity: 0.92;
            color: #ffffff;
        }

        /* Boarding Pass Flight Card */
        .flight-card {
            background: var(--ivory);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 10px;
        }

        .flight-card:last-child {
            margin-bottom: 0;
        }

        .flight-head {
            background: var(--emerald);
            color: var(--gold-light);
            padding: 7px 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 10.5px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .flight-head-return {
            background: var(--emerald-mid);
            color: #ffffff;
        }

        .flight-body {
            padding: 11px 12px;
        }

        .pnr-badge {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(247, 225, 163, 0.5);
            padding: 1px 8px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 800;
            color: #ffffff;
        }

        /* Transport Row */
        .transport-row {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            background: var(--ivory);
            border: 1px solid var(--border);
            border-left: 3px solid var(--emerald-mid);
            border-radius: 11px;
            padding: 10px 12px;
            margin-bottom: 8px;
        }

        .transport-row:last-child {
            margin-bottom: 0;
        }

        .transport-icon {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            background: var(--emerald-soft);
            color: var(--emerald);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            flex-shrink: 0;
            border: 1px solid var(--border);
        }

        /* Emergency Banner */
        .emergency-card {
            background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
            border: 1.5px solid #f5b5b5;
            border-radius: 16px;
            padding: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .emergency-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
            box-shadow: 0 4px 10px rgba(185, 28, 28, 0.28);
        }

        .emergency-numbers {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 5px;
        }

        .sos-pill {
            background: #ffffff;
            border: 1px solid #f3b8b8;
            color: #991b1b;
            font-size: 11px;
            font-weight: 800;
            padding: 2px 8px;
            border-radius: 999px;
            text-decoration: none;
        }

        /* Footer */
        .pass-footer {
            background: linear-gradient(135deg, var(--emerald-deep) 0%, var(--emerald) 60%, var(--emerald-mid) 100%);
            border-top: 2px solid var(--gold);
            color: #d7e8dc;
            text-align: center;
            padding: 14px 18px;
            font-size: 10.5px;
            line-height: 1.5;
        }

        .pass-footer strong {
            color: var(--gold-light);
            letter-spacing: 0.35px;
        }

        @media (max-width: 420px) {
            body { padding: 0; background: var(--ivory); }
            .pass-shell { border-radius: 0; border-left: none; border-right: none; box-shadow: none; }
        }

        @media print {
            body { background: #ffffff !important; padding: 0; }
            .pass-shell { border-radius: 0; box-shadow: none; border: 1.5px solid var(--emerald); max-width: 100%; }
            .action-grid, .btn-maps { display: none !important; }
            .pass-hero { padding-bottom: 26px; }
        }
    </style>
</head>
<body>

    <div class="pass-shell">
        <!-- ══ VIP Hero Header ══ -->
        <div class="pass-hero">
            <div class="hero-geo"></div>
            <div class="hero-glow"></div>

            <div class="hero-topbar">
                <div class="brand-lockup">
                    <div class="brand-logo-wrap">
                        <img src="{{ $brandLogo }}" alt="{{ $appName }}" onerror="this.onerror=null;this.src='{{ asset('assets/images/Global Hajj.png') }}';">
                    </div>
                    <div>
                        <div class="brand-name">{{ $appName }}</div>
                        <div class="brand-sub">Official Hajj E-Pass · {{ $packageYear }}</div>
                    </div>
                </div>
                <div class="live-badge">
                    <span class="live-dot"></span>
                    Verified
                </div>
            </div>

            <div class="hero-profile">
                <div class="hero-avatar-arch">
                    @if($pilgrimPhoto)
                        <img src="{{ $pilgrimPhoto }}" alt="{{ $pilgrimName }}" class="hero-avatar-inner">
                    @else
                        <div class="hero-avatar-inner">
                            {{ strtoupper(substr($pilgrimName, 0, 1) ?: 'P') }}
                        </div>
                    @endif
                    <div class="hero-avatar-check"><i class="mdi mdi-check"></i></div>
                </div>
                <div class="hero-meta">
                    <div class="hero-id-row">
                        <span class="pill-hajj">{{ $hajjId }}</span>
                        <span class="pill-hb">{{ $hbNumber }}</span>
                    </div>
                    <h1>{{ $pilgrimName }}</h1>
                    <div class="hero-pkg">
                        <i class="mdi mdi-mosque"></i>
                        <span>Voucher #{{ $voucherNo }}</span>
                        @if($booking->camp)
                            <span>· {{ $booking->camp }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <svg class="hero-wave" viewBox="0 0 480 26" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0,26 L0,6 Q240,34 480,6 L480,26 Z" fill="#d4a017"/>
                <path d="M0,26 L0,10 Q240,38 480,10 L480,26 Z" fill="#faf8f1"/>
            </svg>
        </div>

        <!-- ══ Body Content ══ -->
        <div class="pass-content">
            <!-- Quick Action Grid -->
            <div class="action-grid">
                <a href="tel:{{ $agencyPhone }}" class="action-btn">
                    <div class="action-icon icon-call"><i class="mdi mdi-phone-in-talk"></i></div>
                    <span>Call Agency</span>
                </a>
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $agencyPhone) }}?text={{ urlencode('Assalam-o-Alaikum, I am Pilgrim '.$pilgrimName.' (Hajj ID: '.$hajjId.'). I need assistance in Saudi Arabia.') }}" target="_blank" class="action-btn">
                    <div class="action-icon icon-wa"><i class="mdi mdi-whatsapp"></i></div>
                    <span>WhatsApp</span>
                </a>
                <a href="javascript:window.print()" class="action-btn">
                    <div class="action-icon icon-print"><i class="mdi mdi-printer"></i></div>
                    <span>Print Pass</span>
                </a>
            </div>

            <!-- 1. Pilgrim Identity -->
            <div class="section-card">
                <div class="section-head">
                    <span class="section-title"><i class="mdi mdi-card-account-details"></i> Pilgrim Identity</span>
                    <span class="section-chip">Active Pilgrim</span>
                </div>
                <div class="section-body">
                    <div class="details-grid">
                        <div class="detail-tile">
                            <span class="detail-label">Full Name</span>
                            <span class="detail-val">{{ $pilgrimName }}</span>
                        </div>
                        @if($person && $person->father_name)
                        <div class="detail-tile">
                            <span class="detail-label">{{ $isFemale ? 'Father / Husband' : 'Father Name' }}</span>
                            <span class="detail-val">{{ $person->father_name }}</span>
                        </div>
                        @endif
                        <div class="detail-tile">
                            <span class="detail-label">Passport Number</span>
                            <span class="detail-val">{{ $passport }}</span>
                        </div>
                        <div class="detail-tile">
                            <span class="detail-label">CNIC / ID Card</span>
                            <span class="detail-val">{{ $person->cnic ?? ($booking->cnic ?? '—') }}</span>
                        </div>
                        <div class="detail-tile {{ !empty($person?->blood_group) ? 'detail-tile-blood' : '' }}">
                            <span class="detail-label">Blood Group</span>
                            <span class="detail-val" style="{{ !empty($person?->blood_group) ? 'color:#b91c1c;' : '' }}">{{ $person->blood_group ?? '—' }}</span>
                        </div>
                        <div class="detail-tile">
                            <span class="detail-label">Gender</span>
                            <span class="detail-val">{{ $genderRaw }}</span>
                        </div>
                        <div class="detail-tile">
                            <span class="detail-label">Mobile Contact</span>
                            <span class="detail-val">
                                @if($person && $person->phone)
                                    <a href="tel:{{ $person->phone }}">{{ $person->phone }}</a>
                                @else
                                    {{ $booking->phone ?? '—' }}
                                @endif
                            </span>
                        </div>
                        <div class="detail-tile">
                            <span class="detail-label">Camp / Maktab</span>
                            <span class="detail-val" style="color:var(--gold-deep);">{{ $booking->camp ?? 'Designated Camp' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Hotel Accommodations & Maps -->
            <div class="section-card">
                <div class="section-head">
                    <span class="section-title"><i class="mdi mdi-mosque"></i> Hotel Stays &amp; Maps</span>
                    <span style="font-size:10.5px;font-weight:700;color:var(--muted);">{{ $booking->hotels->count() }} Stay(s)</span>
                </div>
                <div class="section-body">
                    @if($booking->hotels && $booking->hotels->count() > 0)
                        @foreach($booking->hotels as $hotel)
                            @php
                                $loc = strtolower($hotel->location ?? '');
                                $hName = strtolower($hotel->hotel_name ?? '');
                                $isMakkah = str_contains($loc, 'makkah') || str_contains($hName, 'makkah');
                                $isAzizia = str_contains($loc, 'azizia') || str_contains($loc, 'aziziya') || str_contains($hName, 'azizia') || str_contains($hName, 'aziziya');
                                $isMadinah = str_contains($loc, 'madinah') || str_contains($loc, 'medina') || str_contains($hName, 'madinah') || str_contains($hName, 'medina');

                                $tagClass = $isMakkah ? 'tag-makkah' : ($isAzizia ? 'tag-azizia' : ($isMadinah ? 'tag-madinah' : 'tag-makkah'));
                                $tagIcon = $isMakkah ? 'mdi-kaaba' : ($isAzizia ? 'mdi-home-city' : ($isMadinah ? 'mdi-mosque' : 'mdi-hotel'));
                                $locTitle = $isMakkah ? 'Makkah Mukarramah' : ($isAzizia ? 'Azizia Building' : ($isMadinah ? 'Madinah Munawwarah' : ucfirst($hotel->location ?: 'Hotel')));

                                $mapQuery = urlencode(($hotel->hotel_name ?? '') . ' ' . $locTitle . ' Saudi Arabia');
                                $dispRoom = $hotel->room_number ?: $roomNo;
                            @endphp
                            <div class="hotel-card">
                                <div class="hotel-card-top">
                                    <span class="hotel-tag {{ $tagClass }}">
                                        <i class="mdi {{ $tagIcon }}"></i> {{ $locTitle }}
                                    </span>
                                    <span class="room-pill">
                                        {{ strtoupper($dispRoom) === 'PENDING' || $dispRoom === '—' ? 'ROOM PENDING' : 'ROOM ' . $dispRoom }}
                                    </span>
                                </div>

                                <div class="hotel-name">{{ $hotel->hotel_name }}</div>

                                <div class="hotel-meta-grid">
                                    <div class="hotel-meta-box">
                                        <span class="detail-label">Check-in</span>
                                        <span class="detail-val" style="font-size:12px;">{{ $hotel->check_in ? date('d M Y', strtotime($hotel->check_in)) : '—' }}</span>
                                        @if(!empty($hotel->hijri_check_in))
                                            <span class="hotel-hijri">{{ $hotel->hijri_check_in }}</span>
                                        @endif
                                    </div>
                                    <div class="hotel-meta-box">
                                        <span class="detail-label">Check-out</span>
                                        <span class="detail-val" style="font-size:12px;">{{ $hotel->check_out ? date('d M Y', strtotime($hotel->check_out)) : '—' }}</span>
                                        @if(!empty($hotel->hijri_check_out))
                                            <span class="hotel-hijri">{{ $hotel->hijri_check_out }}</span>
                                        @endif
                                    </div>
                                    <div class="hotel-meta-box">
                                        <span class="detail-label">Duration &amp; Room</span>
                                        <span class="detail-val" style="font-size:12px;">{{ $hotel->no_of_nights ?? 1 }} Nights · {{ ucfirst($hotel->room_type ?? 'Sharing') }}</span>
                                    </div>
                                    <div class="hotel-meta-box">
                                        <span class="detail-label">Meal Plan</span>
                                        <span class="detail-val" style="font-size:12px;">{{ $hotel->meal_plan ?? '—' }}</span>
                                    </div>
                                </div>

                                <a href="https://www.google.com/maps/search/?api=1&query={{ $mapQuery }}" target="_blank" class="btn-maps">
                                    <i class="mdi mdi-map-marker-radius"></i> Open in Google Maps
                                </a>
                            </div>
                        @endforeach
                    @else
                        <p style="font-size:12px;color:var(--muted);margin:0;">No hotel accommodation details uploaded yet.</p>
                    @endif
                </div>
            </div>

            <!-- 3. Flight Schedule -->
            @if($booking->departure_date || $booking->arrival_date)
            <div class="section-card">
                <div class="section-head">
                    <span class="section-title"><i class="mdi mdi-airplane"></i> Flight Schedule</span>
                </div>
                <div class="section-body">
                    @if($booking->departure_date)
                        <div class="flight-card">
                            <div class="flight-head">
                                <span><i class="mdi mdi-airplane-takeoff"></i> Departure Flight</span>
                                <span class="pnr-badge">PNR: {{ $booking->departure_pnr ?? '—' }}</span>
                            </div>
                            <div class="flight-body">
                                <div class="details-grid">
                                    <div class="detail-tile">
                                        <span class="detail-label">Airline &amp; Flight #</span>
                                        <span class="detail-val">{{ $booking->departure_airline ?? '—' }} {{ $booking->departure_flight ?? '' }}</span>
                                    </div>
                                    <div class="detail-tile">
                                        <span class="detail-label">Date &amp; Time</span>
                                        <span class="detail-val">{{ date('d M Y', strtotime($booking->departure_date)) }} {{ $booking->departure_time ? '('.date('h:i A', strtotime($booking->departure_time)).')' : '' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($booking->arrival_date)
                        <div class="flight-card">
                            <div class="flight-head flight-head-return">
                                <span><i class="mdi mdi-airplane-landing"></i> Return Flight</span>
                                <span class="pnr-badge">PNR: {{ $booking->arrival_pnr ?? '—' }}</span>
                            </div>
                            <div class="flight-body">
                                <div class="details-grid">
                                    <div class="detail-tile">
                                        <span class="detail-label">Airline &amp; Flight #</span>
                                        <span class="detail-val">{{ $booking->arrival_airline ?? '—' }} {{ $booking->arrival_flight ?? '' }}</span>
                                    </div>
                                    <div class="detail-tile">
                                        <span class="detail-label">Date &amp; Time</span>
                                        <span class="detail-val">{{ date('d M Y', strtotime($booking->arrival_date)) }} {{ $booking->arrival_time ? '('.date('h:i A', strtotime($booking->arrival_time)).')' : '' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- 4. Transport & Transfers -->
            @if($booking->transports && $booking->transports->count() > 0)
            <div class="section-card">
                <div class="section-head">
                    <span class="section-title"><i class="mdi mdi-bus"></i> Transport &amp; Transfers</span>
                </div>
                <div class="section-body">
                    @foreach($booking->transports as $tr)
                        <div class="transport-row">
                            <div class="transport-icon"><i class="mdi mdi-routes"></i></div>
                            <div style="min-width:0;">
                                <div style="font-size:12.5px;font-weight:800;color:var(--emerald-dark);">{{ $tr->route }}</div>
                                @if($tr->transport_type)
                                    <div style="font-size:11px;color:var(--muted);margin-top:1px;">Vehicle: <strong>{{ ucfirst(str_replace('_', ' ', $tr->transport_type)) }}</strong></div>
                                @endif
                                @if($tr->notes)
                                    <div style="font-size:11px;color:var(--gold-deep);margin-top:1px;"><i class="mdi mdi-information-outline"></i> {{ $tr->notes }}</div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- 5. Emergency Helpline -->
            <div class="emergency-card">
                <div class="emergency-icon">
                    <i class="mdi mdi-phone-alert"></i>
                </div>
                <div>
                    <strong style="color:#991b1b;font-size:13px;display:block;">24/7 Emergency Helpline</strong>
                    <div class="emergency-numbers">
                        <a href="tel:{{ $agencyPhone }}" class="sos-pill">Agency: {{ $agencyPhone }}</a>
                        <a href="tel:911" class="sos-pill">KSA Police: 911</a>
                        <a href="tel:1966" class="sos-pill">Hajj: 1966</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ══ VIP Emerald Footer ══ -->
        <div class="pass-footer">
            <div><strong>{{ $appName }}</strong> · Official Hajj Pilgrim E-Pass</div>
            <div style="opacity:0.82;font-size:9.5px;margin-top:2px;">Ministry of Religious Affairs &amp; Interfaith Harmony · Verified Digital Pass</div>
        </div>
    </div>

</body>
</html>
