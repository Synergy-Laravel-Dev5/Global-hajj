    <style>
        /* ── VIP Executive Arched Hajj Lanyard ID Card (86mm x 126mm) — Global Hajj Emerald & Royal Gold ── */
        .badge-card {
            width: 86mm;
            height: 126mm;
            background: #fcfaf3;
            border-radius: 12px;
            border: 2px solid #042d0f;
            box-shadow: 0 22px 48px rgba(1, 21, 7, 0.55), 0 0 0 1px rgba(212, 160, 23, 0.6);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            page-break-inside: avoid;
        }

        /* Fine embossed inner gold border over ivory area */
        .badge-inner-frame {
            position: absolute;
            inset: 1.4mm;
            border: 0.6px solid rgba(212, 160, 23, 0.45);
            border-radius: 9px;
            pointer-events: none;
            z-index: 2;
        }

        /* Subtle warm Islamic lattice watermark */
        .badge-watermark {
            position: absolute;
            inset: 0;
            background-image:
                radial-gradient(circle at 50% 56%, rgba(11, 93, 34, 0.045) 0%, transparent 58%),
                radial-gradient(circle at 85% 92%, rgba(212, 160, 23, 0.08) 0%, transparent 40%),
                repeating-linear-gradient(45deg, rgba(6, 59, 20, 0.015) 0px, rgba(6, 59, 20, 0.015) 1px, transparent 1px, transparent 10px),
                repeating-linear-gradient(-45deg, rgba(212, 160, 23, 0.02) 0px, rgba(212, 160, 23, 0.02) 1px, transparent 1px, transparent 10px);
            pointer-events: none;
            z-index: 1;
        }

        /* ══ Executive Curved Emerald Hero ══ */
        .badge-hero {
            background: linear-gradient(160deg, #011507 0%, #053311 46%, #0b5d22 100%);
            padding: 6.2mm 3.5mm 9.5mm;
            position: relative;
            z-index: 3;
            text-align: center;
        }

        /* Geometric star overlay encoded as lightweight inline SVG data URI */
        .hero-geo-overlay {
            position: absolute;
            inset: 0;
            opacity: 0.14;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='36' height='36' viewBox='0 0 36 36'%3E%3Cpath d='M18 1 L22 14 L35 18 L22 22 L18 35 L14 22 L1 18 L14 14 Z' fill='none' stroke='%23f7e1a3' stroke-width='0.9'/%3E%3Ccircle cx='18' cy='18' r='2.2' fill='%23d4a017'/%3E%3C/svg%3E");
            background-size: 24px 24px;
            pointer-events: none;
        }

        .lanyard-hole-collar {
            position: absolute;
            top: 1.5mm;
            left: 50%;
            transform: translateX(-50%);
            width: 15mm;
            height: 3.4mm;
            border-radius: 999px;
            background: rgba(212, 160, 23, 0.18);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 5;
        }

        .lanyard-hole-guide {
            width: 12.6mm;
            height: 2.3mm;
            border: 1px dashed rgba(247, 225, 163, 0.85);
            border-radius: 999px;
            background: #011105;
        }

        .hero-mission {
            position: relative;
            z-index: 4;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            font-size: 5px;
            font-weight: 800;
            letter-spacing: 0.75px;
            text-transform: uppercase;
            color: #f7e1a3;
            margin-bottom: 1.7mm;
        }

        .mission-line {
            flex: 1;
            max-width: 11mm;
            height: 0.7px;
            background: linear-gradient(90deg, transparent, #d4a017, transparent);
        }

        .hero-brand-stack {
            position: relative;
            z-index: 4;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .hero-logo-crest {
            width: 11.2mm;
            height: 11.2mm;
            border-radius: 50%;
            background: #ffffff;
            border: 1.8px solid #d4a017;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.4), 0 0 0 2px rgba(247, 225, 163, 0.28);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.2mm;
            margin-bottom: 1.3mm;
        }

        .hero-logo-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .hero-brand-title {
            font-family: 'Cinzel', serif;
            font-size: 8.6px;
            font-weight: 900;
            color: #ffffff;
            letter-spacing: 0.45px;
            line-height: 1.12;
            text-transform: uppercase;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.5);
        }

        .hero-brand-sub {
            font-size: 4.9px;
            font-weight: 700;
            color: #f7e1a3;
            letter-spacing: 0.65px;
            text-transform: uppercase;
            margin-top: 1px;
            opacity: 0.94;
        }

        .hero-arch-svg {
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 6.5mm;
            display: block;
            z-index: 4;
        }

        /* ══ Arched Mihrab Portrait Frame ══ */
        .portrait-stage {
            display: flex;
            justify-content: center;
            margin-top: -7.8mm;
            position: relative;
            z-index: 6;
        }

        .portrait-arch-wrap {
            position: relative;
            width: 23.5mm;
            height: 26.8mm;
            padding: 2.2px;
            background: linear-gradient(180deg, #fae8ad 0%, #d4a017 48%, #063b14 100%);
            border-radius: 999px 999px 9px 9px;
            box-shadow: 0 6px 15px rgba(4, 45, 15, 0.3), 0 0 0 2px #fcfaf3;
        }

        .portrait-arch-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 999px 999px 7px 7px;
            background: #eef5f0;
            border: 1.2px solid #ffffff;
            display: block;
        }

        .portrait-initial {
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Cinzel', serif;
            font-size: 26px;
            font-weight: 900;
            color: #063b14;
            background: radial-gradient(circle at 50% 35%, #ffffff 0%, #e4f0e8 100%);
        }

        .portrait-verified {
            position: absolute;
            bottom: -2px;
            right: -3px;
            width: 15px;
            height: 15px;
            border-radius: 50%;
            background: linear-gradient(135deg, #118032 0%, #053311 100%);
            color: #f7e1a3;
            border: 1.5px solid #ffffff;
            box-shadow: 0 2px 5px rgba(4, 45, 15, 0.35), 0 0 0 0.8px #d4a017;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 9px;
        }

        /* ══ Main Body ══ */
        .badge-body {
            padding: 1.5mm 3.4mm 2mm;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 1.6mm;
            position: relative;
            z-index: 5;
        }

        /* Identity Block */
        .identity-block {
            text-align: center;
        }

        .pax-name {
            font-size: 11.8px;
            font-weight: 900;
            color: #042d0f;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            line-height: 1.12;
            word-break: break-word;
        }

        .pax-parent {
            font-size: 6.4px;
            font-weight: 700;
            color: #637569;
            margin-top: 1px;
            text-transform: uppercase;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .gold-ornament {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            margin: 1mm auto 1.2mm;
            width: 34mm;
        }

        .gold-ornament span {
            flex: 1;
            height: 0.8px;
            background: linear-gradient(90deg, transparent, #d4a017);
        }

        .gold-ornament span:last-child {
            background: linear-gradient(90deg, #d4a017, transparent);
        }

        .gold-ornament i {
            font-size: 6px;
            color: #d4a017;
        }

        .id-strip {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            flex-wrap: nowrap;
        }

        .id-chip {
            font-size: 6.9px;
            font-weight: 900;
            padding: 1.4px 6.5px;
            border-radius: 999px;
            letter-spacing: 0.45px;
            white-space: nowrap;
        }

        .id-chip-primary {
            background: linear-gradient(135deg, #042d0f 0%, #0b5d22 100%);
            color: #f7e1a3;
            border: 1px solid #d4a017;
            box-shadow: 0 1px 3px rgba(4, 45, 15, 0.22);
        }

        .id-chip-gold {
            background: linear-gradient(135deg, #fdf3cf 0%, #efda94 100%);
            color: #6f5102;
            border: 1px solid #c99612;
        }

        .id-chip-soft {
            background: #eef5f0;
            color: #063b14;
            border: 1px solid #b5d1bd;
        }

        /* Mini Credential Grid */
        .info-grid {
            display: grid;
            gap: 1.4mm;
        }

        .info-grid-3 { grid-template-columns: repeat(3, 1fr); }
        .info-grid-4 { grid-template-columns: repeat(4, 1fr); }

        .info-cell {
            background: #ffffff;
            border: 1px solid #d8e4db;
            border-bottom: 2px solid #0b5d22;
            border-radius: 6px;
            padding: 1.2mm 1.3mm;
            text-align: center;
            min-width: 0;
            box-shadow: 0 1px 3px rgba(4, 45, 15, 0.04);
        }

        .info-cell-blood {
            border-bottom-color: #b91c1c;
            background: #fef6f6;
        }

        .info-label {
            display: block;
            font-size: 4.9px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.45px;
            color: #7c8d81;
            line-height: 1.1;
            margin-bottom: 1px;
        }

        .info-value {
            display: block;
            font-size: 7.2px;
            font-weight: 900;
            color: #042d0f;
            line-height: 1.15;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .info-mono {
            letter-spacing: 0.2px;
        }

        .info-cell-blood .info-value {
            color: #991b1b;
        }

        /* Accommodation Timeline Card */
        .stay-card {
            background: #ffffff;
            border: 1px solid #cce0d2;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(4, 45, 15, 0.05);
        }

        .stay-card-head {
            background: linear-gradient(90deg, #042d0f 0%, #0b5d22 100%);
            padding: 1.25mm 2.3mm;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1.5px solid #d4a017;
        }

        .stay-head-title {
            font-size: 6.2px;
            font-weight: 900;
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-flex;
            align-items: center;
            gap: 3px;
        }

        .stay-head-title i {
            color: #f7e1a3;
        }

        .stay-head-camp {
            font-size: 5.5px;
            font-weight: 800;
            color: #f7e1a3;
            background: rgba(1, 21, 7, 0.5);
            border: 1px solid rgba(247, 225, 163, 0.38);
            padding: 0.8px 5px;
            border-radius: 999px;
            letter-spacing: 0.25px;
        }

        .stay-list {
            padding: 1.2mm 2mm;
        }

        .stay-item {
            display: flex;
            align-items: center;
            gap: 4px;
            padding: 2px 0;
            border-bottom: 1px dashed #dde7e0;
            position: relative;
        }

        .stay-item:last-child {
            border-bottom: none;
        }

        .stay-dot {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .dot-makkah { background: #042d0f; box-shadow: 0 0 0 1.5px #d4a017; }
        .dot-azizia { background: #d4a017; box-shadow: 0 0 0 1.5px #f7e1a3; }
        .dot-madinah { background: #118032; box-shadow: 0 0 0 1.5px #cce0d2; }

        .stay-item-empty {
            justify-content: center;
            color: #6f7f74;
            font-size: 6.5px;
            font-weight: 600;
            padding: 3px 0;
        }

        .stay-loc {
            font-size: 5.4px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.2px;
            width: 12.6mm;
            text-align: center;
            padding: 1.2px 2.5px;
            border-radius: 3.5px;
            flex-shrink: 0;
        }

        .stay-loc-makkah { background: #042d0f; color: #f7e1a3; border: 1px solid #d4a017; }
        .stay-loc-azizia { background: #fbf3d6; color: #755602; border: 1px solid #d4a017; }
        .stay-loc-madinah { background: #0b5d22; color: #ffffff; border: 1px solid #063b14; }

        .stay-hotel {
            flex: 1;
            font-size: 6.8px;
            font-weight: 800;
            color: #042d0f;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .stay-rm {
            background: #063b14;
            color: #f7e1a3;
            border: 1px solid #d4a017;
            font-size: 6px;
            font-weight: 900;
            padding: 1px 4.5px;
            border-radius: 3.5px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .stay-rm-pending {
            background: #fbf8ee;
            color: #9a7008;
            border: 1px solid #dec16a;
            font-size: 5.7px;
            font-weight: 800;
            padding: 1px 4px;
            border-radius: 3.5px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        /* Foil QR + Emergency Dock */
        .qr-strip {
            display: flex;
            align-items: center;
            gap: 2.2mm;
            background: linear-gradient(135deg, #edf5ef 0%, #fcf6e4 100%);
            border: 1px solid #cde0d3;
            border-radius: 8px;
            padding: 1.6mm 2mm;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.9);
        }

        .qr-corners {
            position: relative;
            padding: 1.3mm;
            background: #ffffff;
            border-radius: 5px;
            flex-shrink: 0;
            box-shadow: 0 2px 5px rgba(4, 45, 15, 0.12);
        }

        .qr-c {
            position: absolute;
            width: 5px;
            height: 5px;
            border-color: #d4a017;
            border-style: solid;
        }

        .qr-c.tl { top: 0; left: 0; border-width: 1.8px 0 0 1.8px; border-top-left-radius: 3px; }
        .qr-c.tr { top: 0; right: 0; border-width: 1.8px 1.8px 0 0; border-top-right-radius: 3px; }
        .qr-c.bl { bottom: 0; left: 0; border-width: 0 0 1.8px 1.8px; border-bottom-left-radius: 3px; }
        .qr-c.br { bottom: 0; right: 0; border-width: 0 1.8px 1.8px 0; border-bottom-right-radius: 3px; }

        .qr-img {
            width: 13.5mm;
            height: 13.5mm;
            display: block;
            border-radius: 2px;
        }

        .qr-info {
            flex: 1;
            min-width: 0;
            line-height: 1.24;
        }

        .qr-title {
            font-size: 7.2px;
            font-weight: 900;
            color: #042d0f;
            text-transform: uppercase;
            letter-spacing: 0.25px;
        }

        .qr-desc {
            font-size: 5.9px;
            font-weight: 600;
            color: #55675b;
            margin-top: 1px;
        }

        .qr-verified {
            display: inline-flex;
            align-items: center;
            gap: 2.5px;
            margin-top: 2px;
            background: linear-gradient(135deg, #042d0f 0%, #0b5d22 100%);
            color: #f7e1a3;
            border: 1px solid #d4a017;
            font-size: 5.5px;
            font-weight: 800;
            padding: 1px 5px;
            border-radius: 999px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .qr-helpline {
            background: #fff7f7;
            border: 1px solid #f0c9c9;
            border-radius: 6px;
            padding: 1.2mm 1.6mm;
            text-align: center;
            flex-shrink: 0;
            line-height: 1.15;
        }

        .help-badge {
            display: inline-block;
            background: #b91c1c;
            color: #ffffff;
            font-size: 4.9px;
            font-weight: 900;
            letter-spacing: 0.5px;
            padding: 0.8px 4px;
            border-radius: 999px;
        }

        .help-num {
            display: block;
            font-size: 6.7px;
            font-weight: 900;
            color: #7f1d1d;
            margin-top: 1.5px;
            white-space: nowrap;
        }

        .help-sub {
            display: block;
            font-size: 4.6px;
            font-weight: 700;
            color: #9b5151;
            letter-spacing: 0.2px;
        }

        /* ══ Footer Ribbon ══ */
        .badge-footer {
            background: linear-gradient(135deg, #011507 0%, #053311 55%, #0b5d22 100%);
            border-top: 2px solid #d4a017;
            color: #e6f0e9;
            padding: 1.6mm 3.2mm;
            font-size: 6.2px;
            font-weight: 700;
            letter-spacing: 0.45px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            position: relative;
            z-index: 5;
        }

        .badge-footer strong {
            color: #f7e1a3;
            font-weight: 900;
        }

        .footer-dot {
            color: #d4a017;
            font-size: 5.5px;
        }
    </style>
