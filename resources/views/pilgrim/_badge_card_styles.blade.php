    <style>
        /* ── VIP Executive Hajj ID Card (86mm x 126mm) — Custom Emerald, Gold Foil & Haramain Watercolor Art ── */
        .badge-card {
            width: 86mm;
            height: 126mm;
            background-color: #faf8f2;
            border-radius: 12px;
            border: 1.5px solid #063b14;
            box-shadow: 0 24px 54px rgba(1, 21, 7, 0.3), 0 0 0 1px rgba(212, 160, 23, 0.7);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            page-break-inside: avoid;
        }

        /* Print- & html2pdf-safe full-bleed background image */
        .card-bg-art {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: fill;
            display: block;
            pointer-events: none;
            z-index: 0;
        }

        /* Ultra-fine inner metallic gold foil trim */
        .card-foil-trim {
            position: absolute;
            inset: 1.4mm;
            border: 0.65px solid rgba(212, 160, 23, 0.5);
            border-radius: 9.5px;
            pointer-events: none;
            z-index: 2;
        }

        /* Lanyard Slot */
        .lanyard-hole-collar {
            position: absolute;
            top: 1.6mm;
            left: 50%;
            transform: translateX(-50%);
            width: 15mm;
            height: 3.3mm;
            border-radius: 999px;
            background: rgba(212, 160, 23, 0.22);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 6;
        }

        .lanyard-hole-guide {
            width: 12.6mm;
            height: 2.2mm;
            border: 1px dashed rgba(247, 225, 163, 0.9);
            border-radius: 999px;
            background: rgba(1, 17, 5, 0.88);
        }

        /* ══ Transparent Hero Over Artwork Arabesque Top (0–33%) ══ */
        .art-hero {
            padding: 6.4mm 3.5mm 1.5mm;
            position: relative;
            z-index: 4;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            height: 39.5mm;
        }

        .hero-mission {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            width: 100%;
            font-size: 5px;
            font-weight: 800;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: #f7e1a3;
            margin-bottom: 1.6mm;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.45);
        }

        .mission-line {
            flex: 1;
            max-width: 12mm;
            height: 0.7px;
            background: linear-gradient(90deg, transparent, #f0ca59, transparent);
        }

        .hero-logo-crest {
            width: 16.8mm;
            height: 16.8mm;
            border-radius: 50%;
            background: radial-gradient(circle at 50% 45%, #ffffff 72%, #f7f3e8 100%);
            border: 2px solid #d4a017;
            box-shadow: 0 5px 14px rgba(0, 0, 0, 0.44), 0 0 0 2.5px rgba(247, 225, 163, 0.38), 0 0 18px rgba(240, 202, 89, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0.85mm;
            margin-bottom: 1.4mm;
            overflow: hidden;
        }

        .hero-logo-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .hero-brand-title {
            font-family: 'Cinzel', serif;
            font-size: 8.9px;
            font-weight: 900;
            color: #ffffff;
            letter-spacing: 0.45px;
            line-height: 1.15;
            text-transform: uppercase;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.58);
        }

        .hero-card-pill {
            display: inline-block;
            margin-top: 1.4mm;
            background: linear-gradient(90deg, #b8860b 0%, #f3d26f 50%, #b8860b 100%);
            color: #031c0a;
            font-size: 5.8px;
            font-weight: 900;
            letter-spacing: 0.85px;
            padding: 1px 8px;
            border-radius: 999px;
            border: 0.8px solid #fff0b8;
            text-transform: uppercase;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
        }

        /* ══ Arched Mihrab Portrait Frame Sitting on Real Gold Wave ══ */
        .portrait-stage {
            display: flex;
            justify-content: center;
            margin-top: -5.2mm;
            position: relative;
            z-index: 6;
        }

        .portrait-arch-wrap {
            position: relative;
            width: 23mm;
            height: 26.2mm;
            padding: 2.3px;
            background: linear-gradient(180deg, #fff1be 0%, #d4a017 45%, #063b14 100%);
            border-radius: 999px 999px 9px 9px;
            box-shadow: 0 8px 20px rgba(4, 45, 15, 0.32), 0 0 0 2.2px rgba(255, 255, 255, 0.95), 0 0 14px rgba(212, 160, 23, 0.22);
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
            font-size: 27px;
            font-weight: 900;
            color: #063b14;
            background: radial-gradient(circle at 50% 35%, #ffffff 0%, #e7f2ea 100%);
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

        /* ══ Main Body Over Pearl Marble & Haramain Watercolor ══ */
        .badge-body {
            padding: 1.6mm 3.6mm 2mm;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 1.5mm;
            position: relative;
            z-index: 5;
        }

        /* Identity Block */
        .identity-block {
            text-align: center;
        }

        .pax-name {
            font-size: 12.2px;
            font-weight: 900;
            color: #03260c;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            line-height: 1.12;
            word-break: break-word;
            text-shadow: 0 1px 0 rgba(255, 255, 255, 0.95);
        }

        .pax-parent {
            font-size: 6.3px;
            font-weight: 700;
            color: #54665a;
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
            margin: 0.9mm auto 1.1mm;
            width: 34mm;
        }

        .gold-ornament span {
            flex: 1;
            height: 0.8px;
            background: linear-gradient(90deg, transparent, #c99714);
        }

        .gold-ornament span:last-child {
            background: linear-gradient(90deg, #c99714, transparent);
        }

        .gold-ornament i {
            font-size: 6px;
            color: #c99714;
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
            box-shadow: 0 2px 5px rgba(4, 45, 15, 0.2);
        }

        .id-chip-gold {
            background: linear-gradient(135deg, #fdf3cf 0%, #efda94 100%);
            color: #6f5102;
            border: 1px solid #c99612;
        }

        .id-chip-soft {
            background: rgba(255, 255, 255, 0.82);
            color: #063b14;
            border: 1px solid #9fc0a8;
        }

        /* Frosted Mini Credential Grid */
        .info-grid {
            display: grid;
            gap: 1.4mm;
        }

        .info-grid-3 { grid-template-columns: repeat(3, 1fr); }
        .info-grid-4 { grid-template-columns: repeat(4, 1fr); }

        .info-cell {
            background: rgba(255, 255, 255, 0.82);
            backdrop-filter: blur(2.5px);
            border: 1px solid rgba(201, 151, 20, 0.45);
            border-bottom: 2px solid #0b5d22;
            border-radius: 6px;
            padding: 1.15mm 1.3mm;
            text-align: center;
            min-width: 0;
            box-shadow: 0 2px 6px rgba(4, 45, 15, 0.07), inset 0 1px 0 rgba(255, 255, 255, 0.95);
        }

        .info-cell-blood {
            border-bottom-color: #b91c1c;
            background: rgba(254, 244, 244, 0.86);
        }

        .info-label {
            display: block;
            font-size: 4.8px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.45px;
            color: #6b7d70;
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

        .info-cell-blood .info-value {
            color: #991b1b;
        }

        /* Frosted Accommodation Card */
        .stay-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(2.5px);
            border: 1px solid rgba(201, 151, 20, 0.45);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(4, 45, 15, 0.09), inset 0 1px 0 rgba(255, 255, 255, 0.9);
        }

        .stay-card-head {
            background: linear-gradient(90deg, rgba(4, 45, 15, 0.94) 0%, rgba(11, 93, 34, 0.92) 100%);
            padding: 1.2mm 2.3mm;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1.5px solid #d4a017;
        }

        .stay-head-title {
            font-size: 6.1px;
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
            font-size: 5.4px;
            font-weight: 800;
            color: #f7e1a3;
            background: rgba(1, 21, 7, 0.45);
            border: 1px solid rgba(247, 225, 163, 0.38);
            padding: 0.7px 5px;
            border-radius: 999px;
            letter-spacing: 0.25px;
        }

        .stay-list {
            padding: 1.15mm 2mm;
        }

        .stay-item {
            display: flex;
            align-items: center;
            gap: 4px;
            padding: 2px 0;
            border-bottom: 1px dashed rgba(6, 59, 20, 0.16);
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

        .dot-makkah { background: #042d0f; box-shadow: 0 0 0 1.4px #d4a017; }
        .dot-azizia { background: #d4a017; box-shadow: 0 0 0 1.4px #f7e1a3; }
        .dot-madinah { background: #118032; box-shadow: 0 0 0 1.4px #b8d8c2; }

        .stay-item-empty {
            justify-content: center;
            color: #55665a;
            font-size: 6.4px;
            font-weight: 600;
            padding: 3px 0;
        }

        .stay-loc {
            font-size: 5.3px;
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
            font-size: 5.9px;
            font-weight: 900;
            padding: 1px 4.5px;
            border-radius: 3.5px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .stay-rm-pending {
            background: rgba(251, 248, 238, 0.92);
            color: #8f6706;
            border: 1px solid #d8b85b;
            font-size: 5.6px;
            font-weight: 800;
            padding: 1px 4px;
            border-radius: 3.5px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        /* Frosted QR + Emergency Dock */
        .qr-strip {
            display: flex;
            align-items: center;
            gap: 2.2mm;
            background: rgba(255, 255, 255, 0.78);
            backdrop-filter: blur(3px);
            border: 1px solid rgba(201, 151, 20, 0.52);
            border-radius: 8px;
            padding: 1.5mm 2mm;
            box-shadow: 0 3px 9px rgba(4, 45, 15, 0.08), inset 0 1px 0 rgba(255, 255, 255, 0.95);
        }

        .qr-corners {
            position: relative;
            padding: 1.2mm;
            background: #ffffff;
            border-radius: 5px;
            flex-shrink: 0;
            box-shadow: 0 2px 5px rgba(4, 45, 15, 0.14);
        }

        .qr-c {
            position: absolute;
            width: 5px;
            height: 5px;
            border-color: #c99714;
            border-style: solid;
        }

        .qr-c.tl { top: 0; left: 0; border-width: 1.8px 0 0 1.8px; border-top-left-radius: 3px; }
        .qr-c.tr { top: 0; right: 0; border-width: 1.8px 1.8px 0 0; border-top-right-radius: 3px; }
        .qr-c.bl { bottom: 0; left: 0; border-width: 0 0 1.8px 1.8px; border-bottom-left-radius: 3px; }
        .qr-c.br { bottom: 0; right: 0; border-width: 0 1.8px 1.8px 0; border-bottom-right-radius: 3px; }

        .qr-img {
            width: 13mm;
            height: 13mm;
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
            font-size: 5.8px;
            font-weight: 700;
            color: #46584c;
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
            font-size: 5.4px;
            font-weight: 800;
            padding: 1px 5px;
            border-radius: 999px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .qr-helpline {
            background: rgba(255, 245, 245, 0.9);
            border: 1px solid #efc2c2;
            border-radius: 6px;
            padding: 1.1mm 1.5mm;
            text-align: center;
            flex-shrink: 0;
            line-height: 1.15;
        }

        .help-badge {
            display: inline-block;
            background: #b91c1c;
            color: #ffffff;
            font-size: 4.8px;
            font-weight: 900;
            letter-spacing: 0.5px;
            padding: 0.7px 4px;
            border-radius: 999px;
        }

        .help-num {
            display: block;
            font-size: 6.6px;
            font-weight: 900;
            color: #7f1d1d;
            margin-top: 1.5px;
            white-space: nowrap;
        }

        .help-sub {
            display: block;
            font-size: 4.5px;
            font-weight: 700;
            color: #9b5151;
            letter-spacing: 0.2px;
        }

        /* ══ Footer Aligned Over Artwork Bottom Emerald Strip ══ */
        .art-footer {
            height: 4.7mm;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 0 3mm;
            font-size: 5.6px;
            font-weight: 700;
            letter-spacing: 0.45px;
            color: #e6f0e9;
            position: relative;
            z-index: 5;
            flex-shrink: 0;
        }

        .art-footer strong {
            color: #f7e1a3;
            font-weight: 900;
        }

        .footer-dot {
            color: #d4a017;
            font-size: 5px;
        }
    </style>
