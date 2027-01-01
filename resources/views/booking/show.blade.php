<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking — {{ $booking->client->name ?? 'N/A' }} | Global Hajj & Umrah Services</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Cinzel:wght@600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/MaterialDesign-Webfont/7.2.96/css/materialdesignicons.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --emerald-deep: #021a08;
            --emerald-dark: #042d0f;
            --emerald: #063b14;
            --emerald-mid: #0b5d22;
            --emerald-light: #138034;
            --emerald-soft: #eef5f0;
            --gold-deep: #8c6306;
            --gold: #c99714;
            --gold-bright: #e5b83b;
            --gold-light: #f9e8b3;
            --gold-soft: #fcf6e1;
            --red: #dc2626;
            --red-dark: #991b1b;
            --bg-page: #f2f5f2;
            --pearl: #faf8f2;
            --card-bg: #ffffff;
            --border-color: #dce4de;
            --border-gold: rgba(201, 151, 20, 0.35);
            --text-main: #06210e;
            --text-muted: #526658;
            --shadow-sm: 0 2px 8px rgba(4, 45, 15, 0.05);
            --shadow-md: 0 8px 24px rgba(4, 45, 15, 0.08);
            --shadow-lg: 0 16px 38px rgba(2, 26, 8, 0.14);
        }

        body {
            background:
                radial-gradient(circle at 12% 0%, rgba(201, 151, 20, 0.06) 0%, transparent 32%),
                radial-gradient(circle at 90% 10%, rgba(11, 93, 34, 0.06) 0%, transparent 36%),
                var(--bg-page);
            color: var(--text-main);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13.5px;
            line-height: 1.5;
            min-height: 100vh;
        }

        /* Lightweight utility classes (standalone view without Bootstrap) */
        .d-flex { display: flex; }
        .d-inline { display: inline; }
        .align-items-center { align-items: center; }
        .flex-column { flex-direction: column; }
        .gap-1 { gap: 4px; }
        .gap-2 { gap: 8px; }
        .me-1 { margin-right: 4px; }
        .ms-1 { margin-left: 4px; }
        .small { font-size: 11px; }
        .text-muted { color: var(--text-muted); }
        .text-danger { color: var(--red); }
        .text-success { color: var(--emerald-light); }
        .text-emerald { color: var(--emerald-mid); }
        .text-gold { color: var(--gold-deep); }

        @keyframes subtleShimmer {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* ══════════════════════════════════════
           PRINT RULES
        ══════════════════════════════════════ */
        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .no-print { display: none !important; }
            .costing-section.costing-hidden { display: none !important; }
            body { background: #ffffff !important; padding: 0 !important; }
            .main-body { padding: 10px 14px !important; max-width: 100% !important; }
            .stats-wrapper { margin-top: 12px !important; }
            @page { size: A4 portrait; margin: 8mm 8mm; }
        }

        /* ══════════════════════════════════════
           TOP NAVIGATION & ACTION BAR
        ══════════════════════════════════════ */
        .top-action-bar {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(10px);
            border-bottom: 1.5px solid var(--border-gold);
            padding: 10px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 20px rgba(4, 45, 15, 0.07);
        }

        .bar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .bar-logo-wrap {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            padding: 3px;
            background: radial-gradient(circle at 50% 40%, #ffffff 70%, #f5eed9 100%);
            border: 1.5px solid var(--gold);
            box-shadow: 0 3px 10px rgba(4, 45, 15, 0.14);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .bar-logo-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .bar-brand-text h2 {
            font-family: 'Cinzel', serif;
            font-size: 14.5px;
            font-weight: 800;
            color: var(--emerald-dark);
            letter-spacing: 0.4px;
            line-height: 1.15;
            white-space: nowrap;
        }

        .bar-brand-text p {
            font-size: 10.5px;
            color: var(--gold-deep);
            font-weight: 700;
            letter-spacing: 0.35px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .bar-btn-group {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 7px;
            flex-wrap: wrap;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            gap: 5.5px;
            padding: 7.5px 12.5px;
            border-radius: 9px;
            font-size: 11.5px;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
            white-space: nowrap;
            font-family: inherit;
        }

        .action-btn i {
            font-size: 14.5px;
            line-height: 1;
        }

        .btn-gold-luxury {
            background: linear-gradient(120deg, #b8840a 0%, #e9be45 50%, #b8840a 100%);
            background-size: 200% 100%;
            color: #031c0a;
            border: 1px solid #fff2be;
            box-shadow: 0 4px 14px rgba(201, 151, 20, 0.36), inset 0 1px 0 rgba(255, 255, 255, 0.65);
        }

        .btn-gold-luxury:hover {
            animation: subtleShimmer 2s ease infinite;
            transform: translateY(-1.5px);
            box-shadow: 0 6px 18px rgba(201, 151, 20, 0.48);
            color: #021406;
        }

        .btn-emerald-outline {
            background: #ffffff;
            color: var(--emerald-dark);
            border-color: #c7d9cc;
            box-shadow: 0 1px 3px rgba(4, 45, 15, 0.04);
        }

        .btn-emerald-outline:hover {
            background: var(--emerald-soft);
            border-color: var(--emerald-mid);
            color: var(--emerald-dark);
            transform: translateY(-1px);
        }

        .btn-secondary-outline {
            background: var(--pearl);
            color: var(--text-muted);
            border-color: #dde3de;
        }

        .btn-secondary-outline:hover {
            background: #ffffff;
            color: var(--emerald-dark);
            border-color: var(--gold);
            transform: translateY(-1px);
        }

        .btn-pdf-export {
            background: linear-gradient(135deg, #042d0f 0%, #0b5d22 100%);
            color: var(--gold-light);
            border-color: var(--gold);
            box-shadow: 0 3px 10px rgba(4, 45, 15, 0.22);
        }

        .btn-pdf-export:hover:not(:disabled) {
            filter: brightness(1.12);
            transform: translateY(-1px);
            color: #ffffff;
        }

        .btn-pdf-export:disabled {
            opacity: 0.72;
            cursor: wait;
        }

        /* Export Toast */
        .export-toast {
            position: fixed;
            bottom: 22px;
            right: 22px;
            padding: 11px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            display: none;
            align-items: center;
            gap: 8px;
            z-index: 99999;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
        }
        .export-toast.show { display: inline-flex; }
        .export-toast.ok { background: #042d0f; color: #f9e8b3; border: 1.5px solid #c99714; }
        .export-toast.err { background: #991b1b; color: #ffffff; border: 1.5px solid #fca5a5; }

        /* Safe PDF Export Overrides */
        .pdf-export-stage {
            position: fixed;
            left: -9999px;
            top: 0;
            width: 1160px;
            background: #f2f5f2;
            z-index: -1;
            pointer-events: none;
        }
        .pdf-export-stage .hero-banner::before,
        .pdf-export-stage .hero-banner::after {
            display: none !important;
        }
        .pdf-export-stage .hero-banner {
            background: linear-gradient(135deg, #021a08 0%, #063b14 55%, #0b5d22 100%) !important;
        }
        .pdf-export-stage .section-header-title::after {
            height: 1.5px !important;
            background: #d4b04a !important;
            background-image: none !important;
            opacity: 0.55 !important;
        }
        .pdf-export-stage .connector-line {
            height: 2px !important;
            background: #c99714 !important;
            background-image: none !important;
        }
        .pdf-export-stage .progress-fill {
            background: #0b5d22 !important;
            background-image: none !important;
        }
        .pdf-export-stage .hero-voucher-seal {
            backdrop-filter: none !important;
            background: #053011 !important;
        }
        .pdf-export-stage .stats-panel,
        .pdf-export-stage .content-card,
        .pdf-export-stage .hotel-stay-card {
            box-shadow: 0 2px 8px rgba(4, 45, 15, 0.08) !important;
        }
        .pdf-export-stage .card-top {
            background: linear-gradient(90deg, #042d0f 0%, #0b5d22 100%) !important;
        }
        .pdf-export-stage .client-avatar-ring {
            background: #c99714 !important;
        }

        /* ══════════════════════════════════════
           ROYAL EMERALD HERO BANNER
        ══════════════════════════════════════ */
        .hero-banner {
            background:
                radial-gradient(ellipse at 18% 0%, rgba(229, 184, 59, 0.2) 0%, transparent 45%),
                radial-gradient(ellipse at 85% 20%, rgba(19, 128, 52, 0.42) 0%, transparent 50%),
                linear-gradient(135deg, #021a08 0%, #063b14 52%, #0b5d22 100%);
            color: #ffffff;
            padding: 26px 28px 54px;
            position: relative;
            overflow: hidden;
            border-bottom: 3px solid var(--gold-bright);
        }

        /* Subtle Islamic diamond lattice overlay */
        .hero-banner::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(45deg, rgba(249, 232, 179, 0.04) 25%, transparent 25%),
                linear-gradient(-45deg, rgba(249, 232, 179, 0.04) 25%, transparent 25%),
                linear-gradient(45deg, transparent 75%, rgba(249, 232, 179, 0.04) 75%),
                linear-gradient(-45deg, transparent 75%, rgba(249, 232, 179, 0.04) 75%);
            background-size: 36px 36px;
            background-position: 0 0, 0 18px, 18px -18px, -18px 0;
            pointer-events: none;
            opacity: 0.7;
        }

        .hero-banner::after {
            content: "";
            position: absolute;
            right: -60px;
            bottom: -70px;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(229, 184, 59, 0.2) 0%, transparent 68%);
            border-radius: 50%;
            pointer-events: none;
        }

        .hero-inner {
            max-width: 1400px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        .hero-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .hero-client {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .client-avatar-ring {
            width: 72px;
            height: 72px;
            padding: 3px;
            border-radius: 20px;
            background: linear-gradient(150deg, #fff3c4 0%, #c99714 48%, #0e6f2a 100%);
            box-shadow: 0 10px 26px rgba(0, 0, 0, 0.36), 0 0 20px rgba(229, 184, 59, 0.22);
            flex-shrink: 0;
        }

        .client-avatar {
            width: 100%;
            height: 100%;
            border-radius: 17px;
            background: linear-gradient(145deg, #063b14 0%, #03210b 100%);
            color: var(--gold-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Cinzel', serif;
            font-size: 31px;
            font-weight: 900;
            text-shadow: 0 2px 6px rgba(0, 0, 0, 0.45);
            border: 1px solid rgba(249, 232, 179, 0.3);
        }

        .client-kicker {
            font-size: 9.5px;
            font-weight: 800;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            color: var(--gold-light);
            opacity: 0.9;
            margin-bottom: 3px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .client-info h1 {
            font-family: 'Cinzel', serif;
            font-size: 25px;
            font-weight: 900;
            line-height: 1.15;
            margin-bottom: 5px;
            letter-spacing: 0.3px;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.35);
        }

        .client-subtitle {
            font-size: 12px;
            color: #d7e6dc;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 9px;
            flex-wrap: wrap;
        }

        .client-subtitle i {
            color: var(--gold-bright);
        }

        .client-subtitle .sub-dot {
            color: rgba(249, 232, 179, 0.45);
        }

        .pill-badge {
            display: inline-flex;
            align-items: center;
            gap: 4.5px;
            padding: 3.5px 10.5px;
            border-radius: 999px;
            font-size: 10.2px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.35px;
            white-space: nowrap;
        }

        .badge-row {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
        }

        /* Hero Right Quick Voucher Seal */
        .hero-voucher-seal {
            background: rgba(2, 26, 8, 0.45);
            border: 1px solid rgba(249, 232, 179, 0.38);
            border-radius: 14px;
            padding: 12px 18px;
            text-align: center;
            min-width: 142px;
            backdrop-filter: blur(6px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.22);
        }

        .hero-voucher-label {
            font-size: 9px;
            font-weight: 800;
            color: #c7ddce;
            letter-spacing: 1.3px;
            text-transform: uppercase;
        }

        .hero-voucher-num {
            font-family: 'Cinzel', serif;
            font-size: 20px;
            font-weight: 900;
            color: var(--gold-light);
            line-height: 1.2;
            margin: 2px 0;
        }

        .hero-voucher-sub {
            font-size: 10px;
            font-weight: 700;
            color: #a7f3d0;
            letter-spacing: 0.4px;
        }

        /* ══════════════════════════════════════
           FLOATING KPI STATS STRIP
        ══════════════════════════════════════ */
        .stats-wrapper {
            max-width: 1400px;
            margin: -34px auto 0;
            padding: 0 28px;
            position: relative;
            z-index: 10;
        }

        .stats-panel {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid var(--border-gold);
            box-shadow: var(--shadow-lg);
            overflow: hidden;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
        }

        @media (max-width: 1050px) {
            .stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            }
        }

        .stat-card {
            padding: 15px 16px 13px;
            border-right: 1px solid #e9efe9;
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
            position: relative;
            transition: background 0.2s ease;
        }

        .stat-card:hover {
            background: var(--pearl);
        }

        .stat-card:last-child {
            border-right: none;
        }

        .stat-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .si-emerald { background: linear-gradient(135deg, #e7f4eb 0%, #d2ebd9 100%); color: var(--emerald); border: 1px solid #b8d8c2; }
        .si-success { background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%); color: #15803d; border: 1px solid #86efac; }
        .si-danger  { background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%); color: #b91c1c; border: 1px solid #fecaca; }
        .si-gold    { background: linear-gradient(135deg, #fcf4d9 0%, #f5e2a3 100%); color: #8c6306; border: 1px solid #e3c25e; }

        .stat-body {
            min-width: 0;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .stat-title {
            display: block;
            font-size: 9.5px;
            font-weight: 800;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.7px;
            margin-bottom: 2px;
            white-space: nowrap;
        }

        .stat-num {
            display: block;
            font-size: 16.8px;
            font-weight: 900;
            line-height: 1.18;
            letter-spacing: -0.2px;
            white-space: nowrap;
        }

        .stat-sub {
            display: block;
            font-size: 10.5px;
            color: var(--text-muted);
            font-weight: 600;
            margin-top: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Progress Bar */
        .progress-container {
            background: linear-gradient(180deg, #fafbf9 0%, #f2f6f3 100%);
            border-top: 1px solid #e6ede8;
            padding: 10px 22px 12px;
        }

        .progress-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11px;
            font-weight: 800;
            color: var(--text-muted);
            margin-bottom: 6px;
        }

        .progress-pct-pill {
            background: var(--emerald-dark);
            color: var(--gold-light);
            border: 1px solid var(--gold);
            font-size: 10px;
            font-weight: 800;
            padding: 1.5px 9px;
            border-radius: 999px;
        }

        .progress-track {
            height: 8px;
            background: #dde6df;
            border-radius: 999px;
            overflow: hidden;
            box-shadow: inset 0 1px 2px rgba(4, 45, 15, 0.12);
        }

        .progress-fill {
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--gold) 0%, var(--emerald-mid) 65%, var(--emerald-light) 100%);
            transition: width 0.5s cubic-bezier(0.22, 1, 0.36, 1);
            box-shadow: 0 0 8px rgba(19, 128, 52, 0.35);
        }

        /* ══════════════════════════════════════
           MAIN CONTENT BODY
        ══════════════════════════════════════ */
        .main-body {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px 28px 60px;
        }

        .section-header-title {
            font-size: 11px;
            font-weight: 900;
            color: var(--emerald-dark);
            text-transform: uppercase;
            letter-spacing: 1.25px;
            margin: 24px 0 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-header-title i {
            font-size: 16px;
            color: var(--gold-deep);
        }

        .section-header-title::after {
            content: "";
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, rgba(201, 151, 20, 0.45), rgba(6, 59, 20, 0.08));
        }

        .grid-2col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-bottom: 18px;
        }

        @media (max-width: 900px) {
            .grid-2col { grid-template-columns: 1fr; }
        }

        /* ══════════════════════════════════════
           CONTENT CARDS
        ══════════════════════════════════════ */
        .content-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-md);
            margin-bottom: 18px;
        }

        .card-top {
            padding: 13px 20px;
            background: linear-gradient(90deg, #042d0f 0%, #0b5d22 72%, #074418 100%);
            border-bottom: 2px solid var(--gold);
            font-size: 11.5px;
            font-weight: 800;
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: 0.65px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .card-top .title-flex {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-top .title-flex i {
            color: var(--gold-light);
            font-size: 17px;
        }

        .count-pill {
            background: rgba(2, 26, 8, 0.5);
            color: var(--gold-light);
            border: 1px solid rgba(249, 232, 179, 0.4);
            font-size: 10.5px;
            font-weight: 800;
            padding: 3px 10px;
            border-radius: 999px;
            white-space: nowrap;
        }

        /* Key-Value Tables */
        .table-kv {
            width: 100%;
            border-collapse: collapse;
        }

        .table-kv tr {
            border-bottom: 1px solid #eff3ef;
            transition: background 0.15s ease;
        }

        .table-kv tr:hover {
            background: #fafbf9;
        }

        .table-kv tr:last-child {
            border-bottom: none;
        }

        .table-kv td {
            padding: 10px 20px;
            font-size: 12.5px;
        }

        .table-kv td:first-child {
            width: 39%;
            color: var(--text-muted);
            font-weight: 700;
        }

        .table-kv td:last-child {
            color: var(--text-main);
            font-weight: 700;
        }

        /* Visual Flight Route */
        .flight-route-box {
            background: linear-gradient(135deg, #f8faf6 0%, #eef5ef 100%);
            border-bottom: 1px solid var(--border-color);
            padding: 18px 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .flight-point {
            display: flex;
            flex-direction: column;
        }

        .flight-point.text-end {
            text-align: right;
        }

        .flight-code {
            font-family: 'Cinzel', serif;
            font-size: 19px;
            font-weight: 900;
            color: var(--emerald-dark);
            line-height: 1.1;
        }

        .flight-datetime {
            font-size: 11px;
            color: var(--text-muted);
            font-weight: 700;
            margin-top: 3px;
        }

        .flight-connector {
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1;
            padding: 0 18px;
        }

        .connector-line {
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, rgba(6, 59, 20, 0.25), var(--gold), rgba(6, 59, 20, 0.25));
            position: relative;
            margin: 5px 0;
            border-radius: 2px;
        }

        /* ══════════════════════════════════════
           HOTEL STAYS CARDS GRID
        ══════════════════════════════════════ */
        .hotel-cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 16px;
            margin-bottom: 18px;
        }

        .hotel-stay-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 18px;
            box-shadow: var(--shadow-md);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            border-top: 4px solid var(--emerald);
            transition: transform 0.22s ease, box-shadow 0.22s ease;
        }

        .hotel-stay-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 30px rgba(4, 45, 15, 0.12);
        }

        .hotel-stay-card.card-makkah { border-top-color: #c99714; }
        .hotel-stay-card.card-azizia { border-top-color: #8c6306; }
        .hotel-stay-card.card-madinah { border-top-color: #0b5d22; }

        .hotel-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
        }

        .hotel-loc-pill {
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            padding: 3.5px 10px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            letter-spacing: 0.3px;
        }

        .pill-makkah { background: #fdf3cf; color: #755302; border: 1px solid #e0be59; }
        .pill-azizia { background: #f5f0e1; color: #5c4308; border: 1px solid #d4be80; }
        .pill-madinah { background: #e3f4e8; color: #063b14; border: 1px solid #9fd0ad; }

        .hotel-room-chip {
            background: linear-gradient(135deg, #042d0f 0%, #0b5d22 100%);
            color: var(--gold-light);
            border: 1px solid var(--gold);
            font-weight: 800;
            padding: 2.5px 9px;
            border-radius: 999px;
            font-size: 10.5px;
            white-space: nowrap;
        }

        .hotel-card-title {
            font-size: 15.5px;
            font-weight: 800;
            color: var(--emerald-dark);
            margin-bottom: 6px;
            line-height: 1.25;
        }

        .hotel-specs-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px 12px;
            margin: 12px 0 14px;
            background: var(--pearl);
            padding: 11px 13px;
            border-radius: 10px;
            border: 1px solid #e6e3d8;
        }

        .hotel-spec-item {
            display: flex;
            flex-direction: column;
        }

        .hotel-spec-label {
            font-size: 9.5px;
            color: var(--text-muted);
            text-transform: uppercase;
            font-weight: 800;
            letter-spacing: 0.35px;
            margin-bottom: 1px;
        }

        .hotel-spec-val {
            font-size: 12px;
            font-weight: 800;
            color: var(--emerald-dark);
        }

        .btn-maps-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: var(--emerald-soft);
            color: var(--emerald-dark);
            border: 1px solid #bdd6c5;
            padding: 8px 12px;
            border-radius: 9px;
            font-size: 11.5px;
            font-weight: 800;
            text-decoration: none;
            transition: all 0.18s ease;
        }

        .btn-maps-link:hover {
            background: linear-gradient(135deg, #042d0f 0%, #0b5d22 100%);
            color: var(--gold-light);
            border-color: var(--gold);
        }

        /* ══════════════════════════════════════
           DATA TABLES
        ══════════════════════════════════════ */
        .table-modern {
            width: 100%;
            border-collapse: collapse;
        }

        .table-modern thead th {
            background: #f3f6f3;
            color: var(--emerald-dark);
            font-size: 10.2px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.65px;
            padding: 11.5px 14px;
            border-bottom: 1.5px solid #d9e4dc;
            text-align: left;
            white-space: nowrap;
        }

        .table-modern tbody td {
            padding: 13px 14px;
            font-size: 12.5px;
            border-bottom: 1px solid #eff3ef;
            vertical-align: middle;
        }

        .table-modern tbody tr:last-child td {
            border-bottom: none;
        }

        .table-modern tbody tr {
            transition: background 0.15s ease;
        }

        .table-modern tbody tr:hover {
            background: #f9fbf8;
        }

        /* Photo Avatars */
        .person-photo-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--gold);
            display: block;
            box-shadow: 0 3px 8px rgba(4, 45, 15, 0.16);
        }

        .person-initial-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(145deg, #063b14 0%, #0d6627 100%);
            color: var(--gold-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Cinzel', serif;
            font-weight: 900;
            font-size: 15px;
            border: 2px solid var(--gold);
            box-shadow: 0 3px 8px rgba(4, 45, 15, 0.18);
        }

        /* Matching ID chips */
        .chip-hajj {
            background: linear-gradient(135deg, #042d0f 0%, #0d6627 100%);
            color: var(--gold-light);
            border: 1px solid var(--gold);
            font-size: 10px;
            font-weight: 800;
            padding: 2px 8px;
            border-radius: 999px;
            display: inline-block;
            white-space: nowrap;
            letter-spacing: 0.35px;
        }

        .chip-hb {
            background: linear-gradient(135deg, #fff5d0 0%, #edd074 100%);
            color: #634601;
            border: 1px solid #c99612;
            font-size: 10px;
            font-weight: 800;
            padding: 2px 8px;
            border-radius: 999px;
            display: inline-block;
            white-space: nowrap;
            letter-spacing: 0.35px;
        }

        .status-chip {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status-chip-ok {
            background: #e3f4e8;
            color: #0b5d22;
            border: 1px solid #a6d6b5;
        }

        .status-chip-warn {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .doc-view-btn {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3.5px 9px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
            color: var(--emerald-dark);
            background: var(--emerald-soft);
            border: 1px solid #b8d5c2;
            text-decoration: none;
            white-space: nowrap;
            transition: all 0.15s;
        }

        .doc-view-btn:hover {
            background: var(--emerald-mid);
            color: #ffffff;
            border-color: var(--emerald-dark);
        }

        .pnr-chip {
            display: inline-block;
            background: var(--gold-soft);
            color: var(--gold-deep);
            border: 1px solid #e5c668;
            font-size: 10.5px;
            font-weight: 800;
            padding: 1.5px 7px;
            border-radius: 6px;
            margin-left: 5px;
        }

        .table-action-btns {
            display: flex;
            gap: 6px;
            align-items: center;
            justify-content: center;
            flex-wrap: nowrap;
        }

        .btn-table-icon {
            padding: 6px 11px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 800;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4.5px;
            border: 1px solid transparent;
            transition: all 0.18s ease;
            white-space: nowrap;
        }

        .btn-table-badge {
            background: linear-gradient(135deg, #042d0f 0%, #0d6627 100%);
            color: var(--gold-light);
            border-color: var(--gold);
            box-shadow: 0 2px 7px rgba(4, 45, 15, 0.2);
        }

        .btn-table-badge:hover {
            filter: brightness(1.14);
            transform: translateY(-1px);
            color: #ffffff;
        }

        .btn-table-gold {
            background: linear-gradient(135deg, #d4a017 0%, #f1d16d 50%, #c99714 100%);
            color: #031c0a;
            border-color: #fff2c2;
            box-shadow: 0 2px 8px rgba(201, 151, 20, 0.35);
        }

        .btn-table-gold:hover {
            filter: brightness(1.06);
            transform: translateY(-1px);
            color: #031c0a;
        }

        .btn-table-epass {
            background: var(--emerald-soft);
            color: var(--emerald-dark);
            border-color: #b7d6c1;
        }

        .btn-table-epass:hover {
            background: #d2ebd9;
            color: var(--emerald-deep);
        }

        .btn-table-del {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            cursor: pointer;
            padding: 6px 8px;
        }

        .btn-table-del:hover {
            background: #fee2e2;
            color: #991b1b;
        }

        /* ══════════════════════════════════════
           COSTING TABLE
        ══════════════════════════════════════ */
        .costing-table {
            width: 100%;
            border-collapse: collapse;
        }

        .costing-table tr {
            border-bottom: 1px solid #eff3ef;
        }

        .costing-table td {
            padding: 11px 22px;
            font-size: 12.5px;
        }

        .costing-table td:nth-child(2) {
            color: var(--text-muted);
            font-size: 11.5px;
        }

        .costing-table td:last-child {
            text-align: right;
            font-weight: 800;
            color: var(--emerald-dark);
        }

        .costing-table tr.total-row {
            background: var(--pearl);
            border-top: 1.5px solid var(--border-gold);
            font-size: 14px;
            font-weight: 900;
        }

        .costing-table tr.total-row td {
            padding: 13.5px 22px;
            color: var(--emerald-dark);
        }

        .cost-hidden-msg {
            display: none;
            padding: 36px;
            text-align: center;
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 600;
        }

        .costing-section.costing-hidden .costing-table {
            display: none;
        }

        .costing-section.costing-hidden .cost-hidden-msg {
            display: block;
        }

        /* ══════════════════════════════════════
           RESPONSIVE
        ══════════════════════════════════════ */
        @media (max-width: 1180px) {
            .top-action-bar {
                flex-direction: column;
                align-items: flex-start;
                padding: 12px 20px;
            }
            .bar-btn-group {
                justify-content: flex-start;
            }
        }

        @media (max-width: 640px) {
            .hero-banner { padding: 20px 16px 46px; }
            .stats-wrapper { padding: 0 14px; }
            .main-body { padding: 16px 14px 48px; }
            .hero-voucher-seal { display: none; }
            .client-info h1 { font-size: 20px; }
        }
    </style>
</head>

<body>

    <!-- ══════════════ TOP ACTION BAR ══════════════ -->
    <header class="top-action-bar no-print">
        <div class="bar-brand">
            <div class="bar-logo-wrap">
                <img src="{{ asset('assets/images/Global Hajj.png') }}" alt="Global Hajj & Umrah Services" class="bar-logo-img" onerror="this.src='{{ asset('assets/images/logo.png') }}'">
            </div>
            <div class="bar-brand-text">
                <h2>Global Hajj &amp; Umrah Services</h2>
                <p>Booking Management &amp; Manifest Portal</p>
            </div>
        </div>

        <div class="bar-btn-group">
            <!-- 1. Bulk Badges Sheet -->
            <a href="{{ route('pilgrim.bulk-badges', $booking->id) }}" target="_blank" class="action-btn btn-gold-luxury" title="Open Hajji ID Cards Sheet (PDF Download)">
                <i class="mdi mdi-badge-account-horizontal"></i> Hajji ID Card
            </a>

            <!-- 2. Hotel Voucher -->
            <a href="{{ route('booking.voucher', $booking->id) }}" target="_blank" class="action-btn btn-emerald-outline">
                <i class="mdi mdi-ticket-confirmation-outline"></i> Hotel Voucher
            </a>

            <!-- 3. Agreement -->
            <a href="{{ URL::signedRoute('booking.agreement', ['booking' => $booking->id]) }}" target="_blank" class="action-btn btn-emerald-outline">
                <i class="mdi mdi-file-sign"></i> Agreement
            </a>

            <!-- 4. Edit Booking -->
            <a href="{{ route('booking.edit', $booking->id) }}" class="action-btn btn-emerald-outline">
                <i class="mdi mdi-pencil-outline"></i> Edit
            </a>

            <!-- 5. Toggle Costing -->
            <button type="button" class="action-btn btn-secondary-outline" id="toggleCostBtn" onclick="toggleCosting()">
                <i class="mdi mdi-eye-off-outline" id="toggleCostIcon"></i>
                <span id="toggleCostText">Hide Costing</span>
            </button>

            <!-- 6. Download PDF -->
            <button type="button" class="action-btn btn-pdf-export" id="btnShowPdf" onclick="downloadPDF()">
                <i class="mdi mdi-file-pdf-box"></i> PDF Export
            </button>

            <!-- 7. Back to Index -->
            <a href="{{ route('booking.index') }}" class="action-btn btn-secondary-outline">
                <i class="mdi mdi-arrow-left"></i> Back
            </a>
        </div>
    </header>

    <!-- ══════════════ ROYAL EMERALD HERO BANNER ══════════════ -->
    <div class="hero-banner" id="page-top">
        <div class="hero-inner">
            <div class="hero-flex">
                <div class="hero-client">
                    <div class="client-avatar-ring">
                        <div class="client-avatar">
                            {{ strtoupper(substr($booking->client->name ?? 'P', 0, 1)) }}
                        </div>
                    </div>
                    <div class="client-info">
                        <div class="client-kicker">
                            <span>◆</span> PAKISTAN HAJJ MISSION · OFFICIAL BOOKING <span>◆</span>
                        </div>
                        <h1>{{ $booking->client->name ?? 'Guest Client' }}</h1>
                        <div class="client-subtitle">
                            @if ($booking->client->company_name ?? false)
                                <span><i class="mdi mdi-office-building me-1"></i>{{ $booking->client->company_name }}</span>
                                <span class="sub-dot">◆</span>
                            @endif
                            <span><i class="mdi mdi-barcode me-1"></i>Voucher #{{ $booking->voucher_number ?? $booking->id }}</span>
                            @if ($booking->phone)
                                <span class="sub-dot">◆</span>
                                <span><i class="mdi mdi-phone me-1"></i>{{ $booking->phone }}</span>
                            @endif
                            @if ($booking->care_of)
                                <span class="sub-dot">◆</span>
                                <span><i class="mdi mdi-account-arrow-right me-1"></i>C/O: {{ $booking->care_of }}</span>
                            @endif
                        </div>

                        <div class="badge-row">
                            <!-- Package Type -->
                            <span class="pill-badge" style="background: rgba(229, 184, 59, 0.22); color: #f9e8b3; border: 1px solid rgba(229, 184, 59, 0.55);">
                                <i class="mdi mdi-kaaba"></i> {{ strtoupper($booking->package_type ?? 'HAJJ') }} {{ $booking->package_year ?? date('Y') }}
                            </span>

                            <!-- Booking Status -->
                            @php
                                $stClass = match(strtolower($booking->status ?? 'pending')) {
                                    'confirmed' => ['bg' => 'rgba(22, 163, 74, 0.28)', 'color' => '#86efac', 'border' => 'rgba(134, 239, 172, 0.5)'],
                                    'cancelled' => ['bg' => 'rgba(239, 68, 68, 0.28)', 'color' => '#fca5a5', 'border' => 'rgba(252, 165, 165, 0.5)'],
                                    default => ['bg' => 'rgba(245, 158, 11, 0.24)', 'color' => '#fde68a', 'border' => 'rgba(253, 230, 138, 0.45)'],
                                };
                            @endphp
                            <span class="pill-badge" style="background: {{ $stClass['bg'] }}; color: {{ $stClass['color'] }}; border: 1px solid {{ $stClass['border'] }};">
                                <i class="mdi mdi-check-decagram"></i> {{ ucfirst($booking->status ?? 'Pending') }}
                            </span>

                            <!-- Camp / Maktab -->
                            @if ($booking->camp)
                                <span class="pill-badge" style="background: rgba(255, 255, 255, 0.12); color: #ffffff; border: 1px solid rgba(255, 255, 255, 0.28);">
                                    <i class="mdi mdi-tent"></i> {{ $booking->camp }}
                                </span>
                            @endif

                            <!-- Qurbani -->
                            @if ($booking->qurbani_charges > 0 || ($booking->qurbani_option && $booking->qurbani_option !== 'not_included'))
                                <span class="pill-badge" style="background: rgba(16, 185, 129, 0.22); color: #a7f3d0; border: 1px solid rgba(110, 231, 183, 0.4);">
                                    <i class="mdi mdi-sheep"></i> Qurbani: {{ ucfirst(str_replace('_', ' ', $booking->qurbani_option)) }} @if($booking->qurbani_qty) ({{ $booking->qurbani_qty }}) @endif
                                </span>
                            @endif

                            <!-- Package Name / Code -->
                            @if ($booking->package && ($booking->package->code || $booking->package->package_number))
                                <span class="pill-badge" style="background: rgba(2, 26, 8, 0.45); color: #e2eee6; border: 1px solid rgba(249, 232, 179, 0.28);">
                                    Code: {{ $booking->package->code ?? $booking->package->package_number }}
                                </span>
                            @endif

                            <!-- Pax Count -->
                            <span class="pill-badge" style="background: linear-gradient(135deg, rgba(229, 184, 59, 0.3), rgba(184, 134, 11, 0.25)); color: #fff3c4; border: 1px solid rgba(249, 232, 179, 0.5);">
                                <i class="mdi mdi-account-group"></i> {{ $booking->persons->count() ?: ($booking->no_of_pax ?? 1) }} Pax
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Right Gold Voucher Seal -->
                <div class="hero-voucher-seal">
                    <div class="hero-voucher-label">Voucher No.</div>
                    <div class="hero-voucher-num">#{{ $booking->voucher_number ?? $booking->id }}</div>
                    <div class="hero-voucher-sub">{{ strtoupper($booking->package_type ?? 'HAJJ') }} · {{ $booking->package_year ?? date('Y') }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ══════════════ FLOATING KPI STATS PANEL ══════════════ -->
    @php
        $paxTotal = $booking->persons->count() ?: ($booking->no_of_pax ?? 1);
        $percentPaid = $booking->total_amount > 0 ? min(100, ($booking->total_received / $booking->total_amount) * 100) : 0;
    @endphp
    <div class="stats-wrapper">
        <div class="stats-panel">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon si-emerald"><i class="mdi mdi-file-document-outline"></i></div>
                    <div class="stat-body">
                        <span class="stat-title">Total Invoice</span>
                        <span class="stat-num" style="color: var(--emerald-dark);">PKR {{ number_format($booking->total_amount, 0) }}</span>
                        <span class="stat-sub">Official Package Total</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon si-success"><i class="mdi mdi-cash-check"></i></div>
                    <div class="stat-body">
                        <span class="stat-title">Total Received</span>
                        <span class="stat-num" style="color: #15803d;">PKR {{ number_format($booking->total_received, 0) }}</span>
                        <span class="stat-sub">{{ number_format($percentPaid, 1) }}% Cleared</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon {{ $booking->balance > 0 ? 'si-danger' : 'si-success' }}">
                        <i class="mdi {{ $booking->balance > 0 ? 'mdi-cash-clock' : 'mdi-check-circle-outline' }}"></i>
                    </div>
                    <div class="stat-body">
                        <span class="stat-title">Outstanding Balance</span>
                        <span class="stat-num" style="color: {{ $booking->balance > 0 ? 'var(--red)' : '#15803d' }};">
                            PKR {{ number_format($booking->balance, 0) }}
                        </span>
                        <span class="stat-sub">{{ $booking->balance > 0 ? 'Pending Collection' : 'Fully Settled' }}</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon si-gold"><i class="mdi mdi-tag-outline"></i></div>
                    <div class="stat-body">
                        <span class="stat-title">Per Pax Cost</span>
                        <span class="stat-num" style="color: var(--gold-deep);">PKR {{ number_format($booking->package_cost, 0) }}</span>
                        <span class="stat-sub">Per person rate</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon si-emerald"><i class="mdi mdi-account-group-outline"></i></div>
                    <div class="stat-body">
                        <span class="stat-title">Registered Pilgrims</span>
                        <span class="stat-num" style="color: var(--emerald-dark);">{{ $paxTotal }} Pax</span>
                        <span class="stat-sub">Booking Manifest</span>
                    </div>
                </div>
            </div>

            <div class="progress-container">
                <div class="progress-header">
                    <span><i class="mdi mdi-progress-check me-1 text-emerald"></i>Payment Clearance Progress</span>
                    <span class="progress-pct-pill">{{ number_format($percentPaid, 0) }}% Paid</span>
                </div>
                <div class="progress-track">
                    <div class="progress-fill" style="width: {{ $percentPaid }}%;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- ══════════════ MAIN CONTENT ══════════════ -->
    <main class="main-body" id="pdf-content">

        <!-- ── SECTION 1: TRAVELLING PERSONS & BADGES ── -->
        @if ($booking->persons->count())
            <div class="section-header-title">
                <i class="mdi mdi-badge-account-horizontal-outline"></i> Registered Travelling Pilgrims ({{ $booking->persons->count() }})
            </div>

            <div class="content-card">
                <div class="card-top">
                    <div class="title-flex">
                        <i class="mdi mdi-badge-account-outline"></i> Pilgrim Identity Manifest &amp; ID Badges
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('pilgrim.bulk-badges', $booking->id) }}" target="_blank" class="btn-table-icon btn-table-gold" title="Download all Hajji ID Cards (PDF)">
                            <i class="mdi mdi-file-pdf-box"></i> Hajji ID Card (All)
                        </a>
                        <span class="count-pill">{{ $booking->persons->count() }} {{ $booking->persons->count() === 1 ? 'Pilgrim' : 'Pilgrims' }}</span>
                    </div>
                </div>

                <div style="overflow-x: auto;">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th style="width: 36px;">#</th>
                                <th style="width: 52px;">Photo</th>
                                <th>Pilgrim Name</th>
                                <th>Hajj ID &amp; HB #</th>
                                <th>Father / Husband</th>
                                <th>Passport #</th>
                                <th>Issue / Expiry</th>
                                <th>CNIC / Phone</th>
                                <th>Ticket</th>
                                <th>Passport Doc</th>
                                <th style="text-align: center; width: 195px;">ID Card Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($booking->persons as $person)
                                @php
                                    $hajjId = \App\Models\BookingPerson::formatHajjId($person->hajj_id) ?? ('GH27' . str_pad($person->id, 3, '0', STR_PAD_LEFT));
                                    $hbNumber = \App\Models\BookingPerson::formatHbNumber($person->hb_number) ?? 'HB0001';

                                    $pilgrimPhoto = null;
                                    if (!empty($person->photo) && file_exists(public_path($person->photo))) {
                                        $pilgrimPhoto = asset($person->photo);
                                    } elseif (!empty($person->passport_image) && file_exists(public_path($person->passport_image))) {
                                        $pilgrimPhoto = asset($person->passport_image);
                                    }
                                @endphp
                                <tr>
                                    <td>
                                        <span style="font-weight: 800; color: var(--emerald-dark); font-size: 11.5px;">{{ $loop->iteration }}</span>
                                    </td>
                                    <td>
                                        @if ($pilgrimPhoto)
                                            <a href="{{ $pilgrimPhoto }}" target="_blank">
                                                <img src="{{ $pilgrimPhoto }}" alt="{{ $person->full_name }}" class="person-photo-circle">
                                            </a>
                                        @else
                                            <div class="person-initial-circle">
                                                {{ strtoupper(substr($person->full_name, 0, 1) ?: 'P') }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div style="font-weight: 800; color: var(--emerald-dark); font-size: 13px; white-space: nowrap;">{{ $person->full_name }}</div>
                                        @if($person->gender)
                                            <span style="font-size: 10.5px; color: var(--text-muted); white-space: nowrap;">
                                                <i class="mdi {{ strtolower($person->gender) === 'female' ? 'mdi-gender-female text-danger' : 'mdi-gender-male text-emerald' }}"></i>
                                                {{ ucfirst($person->gender) }}
                                                @if($person->blood_group) · <strong style="color: #dc2626;">{{ $person->blood_group }}</strong>@endif
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column gap-1" style="align-items: flex-start;">
                                            <span class="chip-hajj">{{ $hajjId }}</span>
                                            <span class="chip-hb">{{ $hbNumber }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span style="font-weight: 600;">{{ $person->father_name ?: '—' }}</span>
                                    </td>
                                    <td>
                                        <strong style="color: var(--gold-deep); font-size: 13px; white-space: nowrap;">{{ $person->passport_number ?: '—' }}</strong>
                                    </td>
                                    <td style="white-space: nowrap;">
                                        <div style="font-size: 11.5px;">
                                            <div>Iss: {{ ($person->date_of_issue ?? $person->passport_issue_date) ? \Carbon\Carbon::parse($person->date_of_issue ?? $person->passport_issue_date)->format('d M Y') : '—' }}</div>
                                            <div class="text-muted">Exp: {{ $person->passport_expiry_date ? \Carbon\Carbon::parse($person->passport_expiry_date)->format('d M Y') : '—' }}</div>
                                        </div>
                                    </td>
                                    <td style="white-space: nowrap;">
                                        <div style="font-size: 11.5px;">
                                            <div>{{ $person->cnic ?: '—' }}</div>
                                            <div class="text-muted">{{ $person->phone ?: '—' }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        @if(($person->ticket_status ?? 'on_ticket') === 'without_ticket')
                                            <span class="status-chip status-chip-warn">Without Ticket</span>
                                        @else
                                            <span class="status-chip status-chip-ok">On Ticket</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if(!empty($person->passport_image) && file_exists(public_path($person->passport_image)))
                                            <a href="{{ asset($person->passport_image) }}" target="_blank" class="doc-view-btn" title="View uploaded passport document">
                                                <i class="mdi mdi-file-document-outline"></i> View
                                            </a>
                                        @else
                                            <span class="text-muted small">—</span>
                                        @endif
                                    </td>
                                    <td style="text-align: center;">
                                        <div class="table-action-btns">
                                            <!-- Single Hajji ID Card -->
                                            <a href="{{ route('pilgrim.badge', $person->id) }}" target="_blank" class="btn-table-icon btn-table-badge" title="Open Hajji ID Card & Download PDF">
                                                <i class="mdi mdi-badge-account"></i> ID Card
                                            </a>

                                            <!-- Live E-Pass -->
                                            <a href="{{ route('pilgrim.epass', $person->id) }}" target="_blank" class="btn-table-icon btn-table-epass" title="Open Mobile Live Pass">
                                                <i class="mdi mdi-cellphone-link"></i> Pass
                                            </a>

                                            <!-- Delete Person Option if > 1 -->
                                            @if ($booking->persons->count() > 1)
                                                <form method="POST" action="{{ route('booking.person.delete', [$booking->id, $person->id]) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to remove pilgrim {{ addslashes($person->full_name) }}?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-table-icon btn-table-del" title="Delete pilgrim">
                                                        <i class="mdi mdi-trash-can-outline"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <!-- ── SECTION 2: HOTEL ACCOMMODATIONS ── -->
        @if ($booking->hotels->count())
            <div class="section-header-title">
                <i class="mdi mdi-office-building-marker-outline"></i> Accommodation &amp; Hotel Manifest ({{ $booking->hotels->count() }})
            </div>

            <div class="hotel-cards-grid">
                @foreach ($booking->hotels as $hotel)
                    @php
                        $loc = strtolower($hotel->location ?? '');
                        $hName = strtolower($hotel->hotel_name ?? '');
                        $isMakkah = str_contains($loc, 'makkah') || str_contains($hName, 'makkah');
                        $isAzizia = str_contains($loc, 'azizia') || str_contains($loc, 'aziziya') || str_contains($hName, 'azizia') || str_contains($hName, 'aziziya');
                        $isMadinah = str_contains($loc, 'madinah') || str_contains($loc, 'medina') || str_contains($hName, 'madinah') || str_contains($hName, 'medina');

                        $cardClass = $isMakkah ? 'card-makkah' : ($isAzizia ? 'card-azizia' : ($isMadinah ? 'card-madinah' : ''));
                        $pillClass = $isMakkah ? 'pill-makkah' : ($isAzizia ? 'pill-azizia' : ($isMadinah ? 'pill-madinah' : 'pill-makkah'));
                        $locIcon = $isMakkah ? 'mdi-kaaba' : ($isAzizia ? 'mdi-home-city' : ($isMadinah ? 'mdi-mosque' : 'mdi-hotel'));
                        $locTitle = $isMakkah ? 'Makkah Mukarramah' : ($isAzizia ? 'Azizia Building' : ($isMadinah ? 'Madinah Munawwarah' : ucfirst($hotel->location ?: 'Hotel')));

                        $mapQuery = urlencode(($hotel->hotel_name ?? '') . ' ' . $locTitle . ' Saudi Arabia');
                    @endphp
                    <div class="hotel-stay-card {{ $cardClass }}">
                        <div>
                            <div class="hotel-card-header">
                                <span class="hotel-loc-pill {{ $pillClass }}">
                                    <i class="mdi {{ $locIcon }}"></i> {{ $locTitle }}
                                </span>
                                <span class="hotel-room-chip">
                                    Room: {{ $hotel->room_number ?: 'Pending' }}
                                </span>
                            </div>

                            <h3 class="hotel-card-title">{{ $hotel->hotel_name }}</h3>

                            <div class="hotel-specs-grid">
                                <div class="hotel-spec-item">
                                    <span class="hotel-spec-label">Nights &amp; Type</span>
                                    <span class="hotel-spec-val">{{ $hotel->no_of_nights ?? 1 }} Nights · {{ ucfirst($hotel->room_type ?? 'Sharing') }}</span>
                                </div>
                                <div class="hotel-spec-item">
                                    <span class="hotel-spec-label">Room Gender</span>
                                    <span class="hotel-spec-val">{{ $hotel->gender ? ucfirst($hotel->gender) : 'Any / Mixed' }}</span>
                                </div>
                                <div class="hotel-spec-item">
                                    <span class="hotel-spec-label">Check-In</span>
                                    <span class="hotel-spec-val">{{ $hotel->check_in ? \Carbon\Carbon::parse($hotel->check_in)->format('d M Y') : '—' }}</span>
                                </div>
                                <div class="hotel-spec-item">
                                    <span class="hotel-spec-label">Check-Out</span>
                                    <span class="hotel-spec-val">{{ $hotel->check_out ? \Carbon\Carbon::parse($hotel->check_out)->format('d M Y') : '—' }}</span>
                                </div>
                            </div>
                        </div>

                        <a href="https://www.google.com/maps/search/?api=1&query={{ $mapQuery }}" target="_blank" class="btn-maps-link">
                            <i class="mdi mdi-map-marker-radius"></i> Open in Google Maps
                        </a>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- ── SECTION 3: FLIGHTS & BOOKING PROFILE ── -->
        <div class="section-header-title">
            <i class="mdi mdi-airplane-takeoff"></i> Flight Schedule &amp; Booking Details
        </div>

        <div class="grid-2col">
            <!-- Card 1: Booking Details -->
            <div class="content-card">
                <div class="card-top">
                    <div class="title-flex">
                        <i class="mdi mdi-card-account-details-outline"></i> Booking Overview
                    </div>
                    <span class="count-pill">ID #{{ $booking->id }}</span>
                </div>
                <table class="table-kv">
                    <tr>
                        <td>Voucher Number</td>
                        <td><strong style="color: var(--emerald-dark);"><i class="mdi mdi-barcode me-1 text-gold"></i>{{ $booking->voucher_number ?? '—' }}</strong></td>
                    </tr>
                    <tr>
                        <td>Passport Number</td>
                        <td><strong style="color: var(--gold-deep);">{{ $booking->passport_number ?? '—' }}</strong></td>
                    </tr>
                    <tr>
                        <td>CNIC Number</td>
                        <td>{{ $booking->cnic ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td>Care Of</td>
                        <td>{{ $booking->care_of ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td>Contact Mobile</td>
                        <td>{{ $booking->phone ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td>Emergency Contact</td>
                        <td><span style="color: #b91c1c; font-weight: 800;">{{ $booking->emergency_phone ?? '—' }}</span></td>
                    </tr>
                    @if ($booking->camp)
                    <tr>
                        <td>Camp / Maktab</td>
                        <td><strong style="color: var(--emerald-mid);">{{ $booking->camp }}</strong></td>
                    </tr>
                    @endif
                    <tr>
                        <td>Qurbani Details</td>
                        <td>
                            {{ ucfirst(str_replace('_', ' ', $booking->qurbani_option ?? 'Not Included')) }}
                            @if($booking->qurbani_qty) ({{ $booking->qurbani_qty }} Pax) @endif
                            @if($booking->qurbani_charges > 0) · <span class="text-success">PKR {{ number_format($booking->qurbani_charges, 0) }}</span>@endif
                        </td>
                    </tr>
                    @if (!empty($booking->remarks))
                    <tr>
                        <td>Remarks</td>
                        <td><span>{{ $booking->remarks }}</span></td>
                    </tr>
                    @endif
                </table>
            </div>

            <!-- Card 2: Flight Schedule -->
            <div class="content-card">
                <div class="card-top">
                    <div class="title-flex">
                        <i class="mdi mdi-airplane-clock"></i> Flight Itinerary
                    </div>
                    <span class="count-pill">{{ ($booking->departure_date || $booking->arrival_date) ? 'Scheduled' : 'Pending' }}</span>
                </div>

                @if ($booking->departure_date || $booking->arrival_date)
                    <div class="flight-route-box">
                        <div class="flight-point">
                            <span class="flight-code">{{ $booking->departure_flight ?? 'DEP' }}</span>
                            <span class="flight-datetime">
                                {{ $booking->departure_date ? \Carbon\Carbon::parse($booking->departure_date)->format('d M Y') : '—' }}
                                {{ $booking->departure_time ? '· ' . $booking->departure_time : '' }}
                            </span>
                        </div>
                        <div class="flight-connector">
                            <i class="mdi mdi-airplane-takeoff" style="color: var(--gold-deep); font-size: 19px;"></i>
                            <div class="connector-line"></div>
                            <span style="font-size: 10px; color: var(--emerald-mid); font-weight: 800; text-transform: uppercase; letter-spacing: 0.4px;">{{ $booking->departure_airline ?? ($booking->arrival_airline ?? 'Flight') }}</span>
                        </div>
                        <div class="flight-point text-end">
                            <span class="flight-code">{{ $booking->arrival_flight ?? 'ARR' }}</span>
                            <span class="flight-datetime">
                                {{ $booking->arrival_date ? \Carbon\Carbon::parse($booking->arrival_date)->format('d M Y') : '—' }}
                                {{ $booking->arrival_time ? '· ' . $booking->arrival_time : '' }}
                            </span>
                        </div>
                    </div>
                @endif

                <table class="table-kv">
                    <tr>
                        <td>Departure Airline</td>
                        <td>{{ $booking->departure_airline ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td>Dep. Flight # / PNR</td>
                        <td>
                            <strong>{{ $booking->departure_flight ?? '—' }}</strong>
                            @if($booking->departure_pnr)
                                <span class="pnr-chip">{{ $booking->departure_pnr }}</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td>Departure Date</td>
                        <td>{{ $booking->departure_date ? \Carbon\Carbon::parse($booking->departure_date)->format('d M Y') : '—' }} {{ $booking->departure_time ? '@ ' . $booking->departure_time : '' }}</td>
                    </tr>
                    <tr>
                        <td>Return Airline</td>
                        <td>{{ $booking->arrival_airline ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td>Return Flight # / PNR</td>
                        <td>
                            <strong>{{ $booking->arrival_flight ?? '—' }}</strong>
                            @if($booking->arrival_pnr)
                                <span class="pnr-chip">{{ $booking->arrival_pnr }}</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td>Return Date</td>
                        <td>{{ $booking->arrival_date ? \Carbon\Carbon::parse($booking->arrival_date)->format('d M Y') : '—' }} {{ $booking->arrival_time ? '@ ' . $booking->arrival_time : '' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- ── SECTION 4: GROUND TRANSFERS & VISAS ── -->
        @if ($booking->transports->count() || $booking->visas->count())
            <div class="section-header-title">
                <i class="mdi mdi-bus-clock"></i> Ground Logistics &amp; Visas
            </div>

            <div class="grid-2col">
                <!-- Transport Routes -->
                @if ($booking->transports->count())
                    <div class="content-card">
                        <div class="card-top">
                            <div class="title-flex">
                                <i class="mdi mdi-bus"></i> Transport Transfers
                            </div>
                            <span class="count-pill">{{ $booking->transports->count() }}</span>
                        </div>
                        <table class="table-modern">
                            <thead>
                                <tr>
                                    <th>Route</th>
                                    <th>Vehicle</th>
                                    <th>Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($booking->transports as $tr)
                                    <tr>
                                        <td><strong style="color: var(--emerald-dark);">{{ $tr->route }}</strong></td>
                                        <td>
                                            <span class="pill-badge" style="background: var(--emerald-soft); color: var(--emerald-dark); border: 1px solid #bcd6c4;">
                                                {{ ucfirst(str_replace('_', ' ', $tr->transport_type ?? 'bus')) }}
                                            </span>
                                        </td>
                                        <td><span class="text-muted">{{ $tr->notes ?: '—' }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <!-- Visas -->
                @if ($booking->visas->count())
                    <div class="content-card">
                        <div class="card-top">
                            <div class="title-flex">
                                <i class="mdi mdi-passport"></i> Visa Processing
                            </div>
                            <span class="count-pill">{{ $booking->visas->count() }}</span>
                        </div>
                        <table class="table-modern">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Passport #</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($booking->visas as $visa)
                                    @php
                                        $vSt = match(strtolower($visa->status ?? 'pending')) {
                                            'approved' => 'background: #e3f4e8; color: #0b5d22; border: 1px solid #a6d6b5;',
                                            'submitted' => 'background: #fdf3cf; color: #755302; border: 1px solid #e0be59;',
                                            'rejected' => 'background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca;',
                                            default => 'background: #f1f4f2; color: #526658; border: 1px solid #cfd9d2;',
                                        };
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><strong style="color: var(--emerald-dark);">{{ $visa->given_name ?: '—' }}</strong></td>
                                        <td>{{ $visa->passport_number ?: '—' }}</td>
                                        <td>
                                            <span class="pill-badge" style="{{ $vSt }}">
                                                {{ ucfirst($visa->status ?? 'pending') }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        @endif

        <!-- ── SECTION 5: FINANCIAL & COSTING SUMMARY ── -->
        <div class="section-header-title">
            <i class="mdi mdi-cash-multiple"></i> Financial Ledger &amp; Costing Breakdown
        </div>

        <div class="content-card costing-section" id="costingSection">
            <div class="card-top">
                <div class="title-flex">
                    <i class="mdi mdi-calculator-variant-outline"></i> Costing Breakdown
                </div>
                <span class="count-pill">Official Account Ledger</span>
            </div>

            <table class="costing-table">
                <tr>
                    <td>Package Cost</td>
                    <td>PKR {{ number_format($booking->package_cost, 0) }} × {{ $booking->no_of_pax }} Pax</td>
                    <td>PKR {{ number_format($booking->package_cost * $booking->no_of_pax, 0) }}</td>
                </tr>
                @if ($booking->visa_charges > 0)
                <tr>
                    <td>Visa Charges</td>
                    <td>Consular &amp; Service Fees</td>
                    <td>PKR {{ number_format($booking->visa_charges, 0) }}</td>
                </tr>
                @endif
                @if ($booking->flight_charges > 0)
                <tr>
                    <td>Flight Charges</td>
                    <td>Air Ticket Fares</td>
                    <td>PKR {{ number_format($booking->flight_charges, 0) }}</td>
                </tr>
                @endif
                @if ($booking->qurbani_charges > 0)
                <tr>
                    <td>Qurbani Charges</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $booking->qurbani_option ?? 'Qurbani')) }} @if($booking->qurbani_qty) ({{ $booking->qurbani_qty }} heads) @endif</td>
                    <td>PKR {{ number_format($booking->qurbani_charges, 0) }}</td>
                </tr>
                @endif
                @if ($booking->other_charges > 0)
                <tr>
                    <td>Other Charges</td>
                    <td>Additional Services</td>
                    <td>PKR {{ number_format($booking->other_charges, 0) }}</td>
                </tr>
                @endif
                @if (($booking->discount ?? 0) > 0)
                <tr style="color: var(--red);">
                    <td><strong><i class="mdi mdi-tag-minus me-1"></i>Discount Applied</strong></td>
                    <td>Concession / Special Rebate</td>
                    <td style="color: var(--red);"><strong>- PKR {{ number_format($booking->discount, 0) }}</strong></td>
                </tr>
                @endif
                <tr class="total-row">
                    <td>Total Amount</td>
                    <td>Net Booking Amount</td>
                    <td style="color: var(--emerald-dark); font-size: 15.5px;">PKR {{ number_format($booking->total_amount, 0) }}</td>
                </tr>
                <tr>
                    <td style="color: #15803d; font-weight: 800;">Total Received</td>
                    <td style="color: #15803d;">Payments Credited</td>
                    <td style="color: #15803d; font-size: 14px;">PKR {{ number_format($booking->total_received, 0) }}</td>
                </tr>
                <tr class="total-row" style="background: {{ $booking->balance > 0 ? '#fef2f2' : '#eaf7ee' }}; border-top: 2px solid {{ $booking->balance > 0 ? '#fecaca' : '#9ed4ae' }};">
                    <td style="color: {{ $booking->balance > 0 ? 'var(--red-dark)' : 'var(--emerald-dark)' }};">Balance Due</td>
                    <td style="color: {{ $booking->balance > 0 ? 'var(--red-dark)' : 'var(--emerald-mid)' }};">
                        {{ $booking->balance > 0 ? 'Outstanding Dues' : 'Zero Balance — Fully Settled' }}
                    </td>
                    <td style="color: {{ $booking->balance > 0 ? 'var(--red-dark)' : 'var(--emerald-dark)' }}; font-size: 16.5px; font-weight: 900;">
                        PKR {{ number_format($booking->balance, 0) }}
                    </td>
                </tr>
            </table>

            <div class="cost-hidden-msg">
                <i class="mdi mdi-eye-off-outline" style="font-size: 34px; color: var(--gold); display: block; margin-bottom: 8px;"></i>
                Financial costing summary is hidden for client presentation.
            </div>
        </div>

    </main>

    <div class="export-toast no-print" id="exportToast"></div>

    <!-- ══════════════ SCRIPTS ══════════════ -->
    <script>
        function showToast(message, type = 'ok') {
            var toast = document.getElementById('exportToast');
            toast.className = 'export-toast no-print show ' + type;
            toast.innerHTML = (type === 'ok'
                ? '<i class="mdi mdi-check-circle"></i> '
                : '<i class="mdi mdi-alert-circle"></i> ') + message;
            clearTimeout(window.__showToastTimer);
            window.__showToastTimer = setTimeout(function() {
                toast.classList.remove('show');
            }, 4000);
        }

        /* ── Costing Toggle ── */
        var costingVisible = true;
        function toggleCosting() {
            var s = document.getElementById('costingSection');
            var i = document.getElementById('toggleCostIcon');
            var t = document.getElementById('toggleCostText');
            if (costingVisible) {
                s.classList.add('costing-hidden');
                i.className = 'mdi mdi-eye-outline';
                t.textContent = 'Show Costing';
            } else {
                s.classList.remove('costing-hidden');
                i.className = 'mdi mdi-eye-off-outline';
                t.textContent = 'Hide Costing';
            }
            costingVisible = !costingVisible;
        }

        function sanitizeForCanvas(root, win) {
            var gcs = (win || window).getComputedStyle;
            root.querySelectorAll('*').forEach(function(el) {
                var cs = gcs(el);
                var r = el.getBoundingClientRect();
                if (cs.backgroundImage && cs.backgroundImage.indexOf('gradient') !== -1) {
                    if (r.width < 4 || r.height < 4) {
                        el.style.backgroundImage = 'none';
                        if (!el.style.backgroundColor || el.style.backgroundColor === 'rgba(0, 0, 0, 0)') {
                            el.style.backgroundColor = '#c99714';
                        }
                    }
                }
            });
        }

        /* ── PDF Download (html2canvas + jsPDF, multi-page A4) ── */
        async function downloadPDF() {
            var btn = document.getElementById('btnShowPdf');
            var origHtml = btn ? btn.innerHTML : '';
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<i class="mdi mdi-loading mdi-spin"></i> Saving PDF...';
            }

            var stage = null;
            try {
                if (typeof html2canvas !== 'function' || !window.jspdf || !window.jspdf.jsPDF) {
                    throw new Error('PDF library failed to load. Please refresh the page.');
                }

                if (document.fonts && document.fonts.ready) {
                    try { await document.fonts.ready; } catch (e) {}
                }

                stage = document.createElement('div');
                stage.className = 'pdf-export-stage';
                stage.setAttribute('data-pdf-stage', '1');

                // Clone hero banner, floating KPI stats, and main content
                var heroEl = document.getElementById('page-top');
                var statsEl = document.querySelector('.stats-wrapper');
                var mainEl = document.getElementById('pdf-content');

                if (heroEl) stage.appendChild(heroEl.cloneNode(true));
                if (statsEl) stage.appendChild(statsEl.cloneNode(true));
                if (mainEl) {
                    var mainClone = mainEl.cloneNode(true);
                    mainClone.style.paddingBottom = '28px';
                    // Keep overflow tables fully visible in PDF
                    mainClone.querySelectorAll('[style*="overflow-x"]').forEach(function(el) {
                        el.style.overflowX = 'visible';
                    });
                    stage.appendChild(mainClone);
                }

                // Hide action buttons inside table rows if desired? Keep clean but avoid hover transforms
                document.body.appendChild(stage);

                var imgs = Array.from(stage.querySelectorAll('img'));
                await Promise.all(imgs.map(function(img) {
                    if (img.complete && img.naturalWidth > 0) return Promise.resolve();
                    return new Promise(function(resolve) {
                        img.addEventListener('load', resolve, { once: true });
                        img.addEventListener('error', resolve, { once: true });
                        setTimeout(resolve, 3500);
                    });
                }));

                sanitizeForCanvas(stage, window);

                var canvas = await html2canvas(stage, {
                    scale: 2,
                    useCORS: true,
                    allowTaint: false,
                    backgroundColor: '#f2f5f2',
                    scrollX: 0,
                    scrollY: 0,
                    width: stage.scrollWidth,
                    height: stage.scrollHeight,
                    logging: false,
                    onclone: function(clonedDoc) {
                        if (clonedDoc.body) clonedDoc.body.style.zoom = '1';
                        var st = clonedDoc.querySelector('[data-pdf-stage]');
                        if (st) sanitizeForCanvas(st, clonedDoc.defaultView);
                    }
                });

                var pdf = new window.jspdf.jsPDF({
                    unit: 'mm',
                    format: 'a4',
                    orientation: 'portrait',
                    compress: true
                });

                var pageW = 210, pageH = 297;
                var margin = 6;
                var usableW = pageW - margin * 2;
                var usableH = pageH - margin * 2;

                // Slice tall canvas cleanly into A4 portrait pages
                var pxPerMm = canvas.width / usableW;
                var slicePxH = Math.floor(usableH * pxPerMm);
                var yOffset = 0;
                var pageIdx = 0;

                while (yOffset < canvas.height) {
                    var currentH = Math.min(slicePxH, canvas.height - yOffset);
                    var pageCanvas = document.createElement('canvas');
                    pageCanvas.width = canvas.width;
                    pageCanvas.height = currentH;
                    var ctx = pageCanvas.getContext('2d');
                    ctx.fillStyle = '#f2f5f2';
                    ctx.fillRect(0, 0, pageCanvas.width, pageCanvas.height);
                    ctx.drawImage(canvas, 0, yOffset, canvas.width, currentH, 0, 0, canvas.width, currentH);

                    if (pageIdx > 0) pdf.addPage();
                    var imgData = pageCanvas.toDataURL('image/jpeg', 0.95);
                    var drawH = currentH / pxPerMm;
                    pdf.addImage(imgData, 'JPEG', margin, margin, usableW, drawH);

                    yOffset += currentH;
                    pageIdx++;
                }

                var clientName = @json($booking->client->name ?? 'Booking');
                var voucherNo = @json((string) ($booking->voucher_number ?? $booking->id));
                var safeName = String(clientName).replace(/[^A-Za-z0-9]+/g, '-').replace(/^-|-$/g, '') || 'Booking';
                pdf.save('Global-Hajj-' + safeName + '-Voucher-' + voucherNo + '.pdf');
                showToast('Booking PDF downloaded!');
            } catch (err) {
                console.error('Show PDF export error:', err);
                showToast('PDF download failed: ' + (err && err.message ? err.message : 'Please try again'), 'err');
            } finally {
                if (stage && stage.parentNode) stage.parentNode.removeChild(stage);
                if (btn) {
                    btn.innerHTML = origHtml;
                    btn.disabled = false;
                }
            }
        }
    </script>

</body>

</html>