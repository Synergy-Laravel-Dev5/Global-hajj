    <style>
        /* ── VIP Executive Hajj ID Card (86mm x 126mm) — Custom Emerald, Gold Foil & Haramain Watercolor Art ── */
        @keyframes foilSweep {
            0%   { transform: translateX(-140%) skewX(-22deg); opacity: 0; }
            12%  { opacity: 0.9; }
            45%  { transform: translateX(220%) skewX(-22deg); opacity: 0.85; }
            46%  { opacity: 0; }
            100% { transform: translateX(220%) skewX(-22deg); opacity: 0; }
        }

        @keyframes pillShimmer {
            0%   { background-position: 0% 50%; }
            50%  { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes sosPulse {
            0%, 100% { transform: scale(1); opacity: 0.95; }
            50%      { transform: scale(1.75); opacity: 0; }
        }

        @keyframes crestGlow {
            0%, 100% {
                box-shadow:
                    0 5px 14px rgba(0, 0, 0, 0.48),
                    0 0 0 2px rgba(247, 225, 163, 0.45),
                    0 0 14px rgba(240, 202, 89, 0.28);
            }
            50% {
                box-shadow:
                    0 6px 16px rgba(0, 0, 0, 0.5),
                    0 0 0 2.5px rgba(255, 240, 184, 0.7),
                    0 0 22px rgba(240, 202, 89, 0.52);
            }
        }

        .badge-card {
            width: 86mm;
            height: 126mm;
            flex-shrink: 0;
            background-color: #faf8f2;
            border-radius: 13px;
            border: 1.5px solid #063b14;
            box-shadow:
                0 28px 60px rgba(1, 24, 8, 0.34),
                0 10px 22px rgba(1, 24, 8, 0.18),
                0 0 0 1.2px rgba(212, 160, 23, 0.78),
                0 0 28px rgba(212, 160, 23, 0.14);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            page-break-inside: avoid;
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s ease;
        }

        .badge-card:hover {
            transform: translateY(-4px);
            box-shadow:
                0 34px 70px rgba(1, 24, 8, 0.4),
                0 14px 28px rgba(1, 24, 8, 0.2),
                0 0 0 1.5px rgba(243, 210, 111, 0.92),
                0 0 36px rgba(212, 160, 23, 0.24);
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

        /* Subtle glossy laminated PVC sheen across upper card (screen only) */
        .card-gloss {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                135deg,
                rgba(255, 255, 255, 0.14) 0%,
                rgba(255, 255, 255, 0.03) 34%,
                transparent 52%,
                rgba(247, 225, 163, 0.05) 100%
            );
            pointer-events: none;
            z-index: 7;
        }

        /* Animated holographic gold foil sweep (screen only) */
        .card-shimmer {
            position: absolute;
            top: 0;
            left: 0;
            width: 55%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent 0%,
                rgba(255, 244, 198, 0.08) 30%,
                rgba(255, 255, 255, 0.22) 50%,
                rgba(243, 210, 111, 0.1) 70%,
                transparent 100%
            );
            transform: translateX(-140%) skewX(-22deg);
            animation: foilSweep 6.5s ease-in-out infinite;
            pointer-events: none;
            z-index: 8;
        }

        /* Ultra-fine inner metallic gold foil trim */
        .card-foil-trim {
            position: absolute;
            inset: 1.35mm;
            border: 0.75px solid rgba(236, 196, 86, 0.62);
            border-radius: 10.5px;
            box-shadow: inset 0 0 0 0.5px rgba(255, 244, 198, 0.25);
            pointer-events: none;
            z-index: 3;
        }

        /* Lanyard Slot */
        .lanyard-hole-collar {
            position: absolute;
            top: 1.7mm;
            left: 50%;
            transform: translateX(-50%);
            width: 15.2mm;
            height: 3.1mm;
            border-radius: 999px;
            background: linear-gradient(180deg, rgba(247, 225, 163, 0.34) 0%, rgba(184, 134, 11, 0.26) 100%);
            box-shadow:
                inset 0 1px 2px rgba(0, 0, 0, 0.4),
                0 1px 0 rgba(255, 240, 184, 0.35);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 6;
        }

        .lanyard-hole-guide {
            width: 12.6mm;
            height: 2.0mm;
            border: 0.9px dashed rgba(247, 225, 163, 0.92);
            border-radius: 999px;
            background: linear-gradient(180deg, #010f04 0%, #05260e 100%);
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.85);
        }

        /* ══ Transparent Hero Over Artwork Arabesque Top ══ */
        .art-hero {
            padding: 6.1mm 3.5mm 0;
            position: relative;
            z-index: 5;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            height: 37.2mm;
            flex-shrink: 0;
        }

        .hero-mission {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            width: 100%;
            font-size: 4.9px;
            font-weight: 800;
            letter-spacing: 0.9px;
            text-transform: uppercase;
            color: #f9e8b3;
            margin-bottom: 1.4mm;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.55);
            white-space: nowrap;
        }

        .mission-line {
            flex: 1;
            max-width: 13mm;
            height: 1px;
            background: linear-gradient(90deg, transparent, #f3d26f, transparent);
        }

        .hero-logo-crest {
            width: 14.8mm;
            height: 14.8mm;
            border-radius: 50%;
            background: radial-gradient(circle at 50% 38%, #ffffff 68%, #f4eddb 100%);
            border: 2px solid #d4a017;
            box-shadow:
                0 5px 14px rgba(0, 0, 0, 0.48),
                0 0 0 2px rgba(247, 225, 163, 0.45),
                0 0 16px rgba(240, 202, 89, 0.34);
            animation: crestGlow 4.2s ease-in-out infinite;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0.75mm;
            margin-bottom: 1.25mm;
            overflow: hidden;
            flex-shrink: 0;
        }

        .hero-logo-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .hero-brand-title {
            font-family: 'Cinzel', serif;
            font-size: 8.6px;
            font-weight: 900;
            color: #ffffff;
            letter-spacing: 0.45px;
            line-height: 1.15;
            text-transform: uppercase;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100%;
            text-shadow:
                0 1px 2px rgba(0, 0, 0, 0.7),
                0 2px 6px rgba(0, 0, 0, 0.45);
        }

        .hero-card-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            margin-top: 1.4mm;
            background: linear-gradient(100deg, #b8840a 0%, #e6bc43 26%, #f8e296 50%, #e6bc43 74%, #b8840a 100%);
            background-size: 220% 100%;
            animation: pillShimmer 5.5s ease-in-out infinite;
            color: #021a08;
            font-size: 5.8px;
            font-weight: 900;
            letter-spacing: 0.8px;
            line-height: 1;
            padding: 2.3px 9px;
            border-radius: 999px;
            border: 0.9px solid #fff3c2;
            text-transform: uppercase;
            white-space: nowrap;
            box-shadow:
                0 3px 9px rgba(0, 0, 0, 0.42),
                0 0 11px rgba(243, 210, 111, 0.38),
                inset 0 1px 0 rgba(255, 255, 255, 0.72);
        }

        .pill-gem {
            font-size: 4.4px;
            color: #063b14;
            opacity: 0.85;
            line-height: 1;
        }

        /* ══ Arched Mihrab Portrait Frame Sitting Gracefully Across Gold Wave ══ */
        .portrait-stage {
            display: flex;
            justify-content: center;
            margin-top: 0;
            position: relative;
            z-index: 6;
            flex-shrink: 0;
        }

        .portrait-arch-wrap {
            position: relative;
            width: 21.4mm;
            height: 23.6mm;
            padding: 2.3px;
            background: linear-gradient(160deg, #fff3c4 0%, #d4a017 36%, #0b5d22 72%, #d4a017 100%);
            border-radius: 999px 999px 9px 9px;
            box-shadow:
                0 10px 22px rgba(3, 38, 12, 0.34),
                0 3px 8px rgba(3, 38, 12, 0.2),
                0 0 0 2px rgba(255, 255, 255, 0.96),
                0 0 18px rgba(212, 160, 23, 0.28);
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
            font-size: 25px;
            font-weight: 900;
            color: #063b14;
            background: radial-gradient(circle at 50% 28%, #ffffff 0%, #eef5ef 62%, #dcebe0 100%);
            box-shadow: inset 0 2px 6px rgba(6, 59, 20, 0.08);
            text-shadow:
                0 1px 0 rgba(255, 255, 255, 0.95),
                0 3px 8px rgba(6, 59, 20, 0.22);
        }

        .portrait-verified {
            position: absolute;
            bottom: -2.5px;
            right: -3.5px;
            width: 15.5px;
            height: 15.5px;
            border-radius: 50%;
            background: linear-gradient(135deg, #169c3e 0%, #063b14 100%);
            color: #f9e8b3;
            border: 1.6px solid #ffffff;
            box-shadow:
                0 3px 7px rgba(4, 45, 15, 0.4),
                0 0 0 0.9px #d4a017,
                0 0 8px rgba(22, 156, 62, 0.35);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 9px;
        }

        /* ══ Main Body Over Pearl Marble & Haramain Watercolor ══ */
        .badge-body {
            padding: 1.35mm 3.6mm 1.4mm;
            flex: 1;
            min-height: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 0.9mm;
            position: relative;
            z-index: 5;
        }

        /* Identity Block */
        .identity-block {
            text-align: center;
            flex-shrink: 0;
        }

        .pax-name {
            font-size: 12px;
            font-weight: 900;
            color: #03260c;
            letter-spacing: 0.55px;
            text-transform: uppercase;
            line-height: 1.12;
            word-break: break-word;
            text-shadow:
                0 1px 0 rgba(255, 255, 255, 0.98),
                0 2px 4px rgba(4, 45, 15, 0.1);
        }

        .pax-parent {
            font-size: 6.1px;
            font-weight: 700;
            color: #516457;
            margin-top: 0.8px;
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
            margin: 0.6mm auto 0.75mm;
            width: 36mm;
        }

        .gold-ornament span {
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, #c99714);
        }

        .gold-ornament span:last-child {
            background: linear-gradient(90deg, #c99714, transparent);
        }

        .gold-ornament i {
            font-size: 6px;
            color: #c99714;
            text-shadow: 0 0 4px rgba(212, 160, 23, 0.4);
        }

        .id-strip {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4.5px;
            flex-wrap: nowrap;
        }

        .id-chip {
            font-size: 6.8px;
            font-weight: 900;
            padding: 1.6px 7px;
            border-radius: 999px;
            letter-spacing: 0.48px;
            white-space: nowrap;
        }

        .id-chip-primary {
            background: linear-gradient(135deg, #03260c 0%, #0e6f2a 100%);
            color: #f9e8b3;
            border: 1px solid #d4a017;
            box-shadow:
                0 2px 6px rgba(4, 45, 15, 0.28),
                inset 0 1px 0 rgba(255, 240, 184, 0.22);
        }

        .id-chip-gold {
            background: linear-gradient(135deg, #fff6d6 0%, #ecd078 100%);
            color: #664901;
            border: 1px solid #c99612;
            box-shadow:
                0 2px 5px rgba(184, 134, 11, 0.2),
                inset 0 1px 0 rgba(255, 255, 255, 0.85);
        }

        .id-chip-soft {
            background: linear-gradient(180deg, #ffffff 0%, #f1f6f2 100%);
            color: #063b14;
            border: 1px solid #96b9a0;
            box-shadow: 0 2px 4px rgba(4, 45, 15, 0.08);
        }

        /* Frosted Mini Credential Grid */
        .info-grid {
            display: grid;
            gap: 1.4mm;
            flex-shrink: 0;
        }

        .info-grid-3 { grid-template-columns: repeat(3, 1fr); }
        .info-grid-4 { grid-template-columns: repeat(4, 1fr); }

        .info-cell {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.92) 0%, rgba(248, 250, 247, 0.82) 100%);
            backdrop-filter: blur(3px);
            border: 1px solid rgba(201, 151, 20, 0.48);
            border-bottom: 2px solid #0b5d22;
            border-radius: 6.5px;
            padding: 1mm 1.3mm;
            text-align: center;
            min-width: 0;
            box-shadow:
                0 3px 8px rgba(4, 45, 15, 0.08),
                inset 0 1px 0 rgba(255, 255, 255, 0.98);
        }

        .info-cell-blood {
            border-bottom-color: #b91c1c;
            background: linear-gradient(180deg, rgba(255, 248, 248, 0.94) 0%, rgba(254, 240, 240, 0.86) 100%);
        }

        .info-label {
            display: block;
            font-size: 4.8px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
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
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.9) 0%, rgba(250, 252, 249, 0.8) 100%);
            backdrop-filter: blur(3px);
            border: 1px solid rgba(201, 151, 20, 0.5);
            border-radius: 8.5px;
            overflow: hidden;
            flex-shrink: 0;
            box-shadow:
                0 4px 12px rgba(4, 45, 15, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.96);
        }

        .stay-card-head {
            background: linear-gradient(90deg, rgba(3, 38, 12, 0.97) 0%, rgba(11, 93, 34, 0.94) 65%, rgba(6, 59, 20, 0.96) 100%);
            padding: 1mm 2.3mm;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1.5px solid #d4a017;
            box-shadow: 0 2px 5px rgba(4, 45, 15, 0.18);
        }

        .stay-head-title {
            font-size: 6px;
            font-weight: 900;
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: 0.55px;
            display: inline-flex;
            align-items: center;
            gap: 3px;
        }

        .stay-head-title i {
            color: #f7e1a3;
        }

        .stay-head-camp {
            font-size: 5.3px;
            font-weight: 800;
            color: #f9e8b3;
            background: rgba(1, 21, 7, 0.52);
            border: 1px solid rgba(247, 225, 163, 0.48);
            padding: 0.8px 5.5px;
            border-radius: 999px;
            letter-spacing: 0.3px;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.12);
        }

        .stay-list {
            padding: 0.75mm 2mm;
        }

        .stay-item {
            display: flex;
            align-items: center;
            gap: 4px;
            padding: 1.5px 0;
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

        .dot-makkah { background: #042d0f; box-shadow: 0 0 0 1.4px #d4a017, 0 0 4px rgba(212, 160, 23, 0.45); }
        .dot-azizia { background: #d4a017; box-shadow: 0 0 0 1.4px #f7e1a3, 0 0 4px rgba(212, 160, 23, 0.5); }
        .dot-madinah { background: #14963b; box-shadow: 0 0 0 1.4px #b8dfc4, 0 0 4px rgba(20, 150, 59, 0.4); }

        .stay-item-empty {
            justify-content: center;
            color: #55665a;
            font-size: 6.3px;
            font-weight: 600;
            padding: 3px 0;
        }

        .stay-loc {
            font-size: 5.2px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.25px;
            width: 12.6mm;
            text-align: center;
            padding: 1.2px 2.5px;
            border-radius: 3.5px;
            flex-shrink: 0;
        }

        .stay-loc-makkah { background: linear-gradient(135deg, #03260c 0%, #094a1b 100%); color: #f7e1a3; border: 1px solid #d4a017; }
        .stay-loc-azizia { background: linear-gradient(135deg, #fdf5da 0%, #f1d98c 100%); color: #6c4f02; border: 1px solid #d4a017; }
        .stay-loc-madinah { background: linear-gradient(135deg, #0b5d22 0%, #148636 100%); color: #ffffff; border: 1px solid #063b14; }

        .stay-hotel {
            flex: 1;
            font-size: 6.7px;
            font-weight: 800;
            color: #042d0f;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .stay-rm {
            background: linear-gradient(135deg, #042d0f 0%, #0b5d22 100%);
            color: #f9e8b3;
            border: 1px solid #d4a017;
            font-size: 5.8px;
            font-weight: 900;
            padding: 1px 4.8px;
            border-radius: 3.5px;
            white-space: nowrap;
            flex-shrink: 0;
            box-shadow: 0 1px 4px rgba(4, 45, 15, 0.2);
        }

        .stay-rm-pending {
            background: linear-gradient(180deg, #fffdf4 0%, #fbf3dc 100%);
            color: #8a6204;
            border: 1px solid #d8b44c;
            font-size: 5.5px;
            font-weight: 800;
            padding: 1px 4.2px;
            border-radius: 3.5px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        /* Frosted QR + Emergency Dock */
        .qr-strip {
            display: flex;
            align-items: center;
            gap: 2.2mm;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.9) 0%, rgba(250, 252, 249, 0.8) 100%);
            backdrop-filter: blur(3px);
            border: 1px solid rgba(201, 151, 20, 0.56);
            border-radius: 8.5px;
            padding: 1.2mm 2mm;
            flex-shrink: 0;
            box-shadow:
                0 4px 11px rgba(4, 45, 15, 0.09),
                inset 0 1px 0 rgba(255, 255, 255, 0.98);
        }

        .qr-corners {
            position: relative;
            padding: 1.15mm;
            background: #ffffff;
            border-radius: 5.5px;
            flex-shrink: 0;
            box-shadow:
                0 3px 7px rgba(4, 45, 15, 0.16),
                0 0 0 0.8px rgba(212, 160, 23, 0.35);
        }

        .qr-c {
            position: absolute;
            width: 5.5px;
            height: 5.5px;
            border-color: #c99714;
            border-style: solid;
        }

        .qr-c.tl { top: 0; left: 0; border-width: 1.9px 0 0 1.9px; border-top-left-radius: 3.5px; }
        .qr-c.tr { top: 0; right: 0; border-width: 1.9px 1.9px 0 0; border-top-right-radius: 3.5px; }
        .qr-c.bl { bottom: 0; left: 0; border-width: 0 0 1.9px 1.9px; border-bottom-left-radius: 3.5px; }
        .qr-c.br { bottom: 0; right: 0; border-width: 0 1.9px 1.9px 0; border-bottom-right-radius: 3.5px; }

        .qr-img {
            width: 11.8mm;
            height: 11.8mm;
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
            letter-spacing: 0.3px;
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
            margin-top: 2.2px;
            background: linear-gradient(135deg, #03260c 0%, #0e6f2a 100%);
            color: #f9e8b3;
            border: 1px solid #d4a017;
            font-size: 5.3px;
            font-weight: 800;
            padding: 1.2px 5.5px;
            border-radius: 999px;
            text-transform: uppercase;
            letter-spacing: 0.32px;
            box-shadow: 0 2px 5px rgba(4, 45, 15, 0.22);
        }

        .qr-helpline {
            background: linear-gradient(180deg, rgba(255, 248, 248, 0.96) 0%, rgba(254, 236, 236, 0.9) 100%);
            border: 1px solid #ebb8b8;
            border-radius: 6.5px;
            padding: 1.2mm 1.6mm;
            text-align: center;
            flex-shrink: 0;
            line-height: 1.15;
            box-shadow:
                0 2px 6px rgba(185, 28, 28, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.85);
        }

        .help-badge {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 3px;
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            color: #ffffff;
            font-size: 4.8px;
            font-weight: 900;
            letter-spacing: 0.55px;
            padding: 1px 5px;
            border-radius: 999px;
            box-shadow: 0 1px 4px rgba(185, 28, 28, 0.35);
        }

        .help-pulse {
            position: relative;
            width: 3px;
            height: 3px;
            border-radius: 50%;
            background: #fecaca;
            display: inline-block;
            flex-shrink: 0;
        }

        .help-pulse::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 50%;
            background: #ffffff;
            animation: sosPulse 1.8s ease-out infinite;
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
            letter-spacing: 0.25px;
        }

        /* ══ Footer Aligned Precisely Inside Artwork Bottom Emerald Strip ══ */
        .art-footer {
            height: 3.45mm;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 0.45mm 3mm 0;
            line-height: 1;
            font-size: 5.2px;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #ecf3ee;
            position: relative;
            z-index: 5;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.45);
        }

        .art-footer strong {
            color: #f9e8b3;
            font-weight: 900;
        }

        .footer-dot {
            color: #e5b83b;
            font-size: 4.8px;
        }

        .badge-card.is-exporting {
            animation: none !important;
            transform: none !important;
            transition: none !important;
            box-shadow: none !important;
        }

        .badge-card.is-exporting .card-shimmer,
        .badge-card.is-exporting .card-gloss,
        .badge-card.is-exporting .help-pulse {
            display: none !important;
        }

        .badge-card.is-exporting .card-foil-trim {
            box-shadow: none !important;
        }

        .badge-card.is-exporting .lanyard-hole-collar {
            box-shadow: none !important;
        }

        .badge-card.is-exporting .lanyard-hole-guide {
            box-shadow: none !important;
        }

        .badge-card.is-exporting .mission-line,
        .badge-card.is-exporting .gold-ornament span {
            height: 1.5px !important;
            background: #d8ae3a !important;
            background-image: none !important;
            opacity: 0.72 !important;
        }

        .badge-card.is-exporting .hero-logo-crest {
            animation: none !important;
            background: #ffffff !important;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.35), 0 0 0 2px rgba(247, 225, 163, 0.55) !important;
        }

        .badge-card.is-exporting .hero-card-pill {
            animation: none !important;
            background: linear-gradient(90deg, #c79210 0%, #f5da7d 50%, #c79210 100%) !important;
            background-size: 100% 100% !important;
            background-position: 0 0 !important;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.32) !important;
        }

        .badge-card.is-exporting .portrait-initial {
            background: linear-gradient(180deg, #ffffff 0%, #edf4ee 68%, #dcebe0 100%) !important;
            box-shadow: none !important;
        }

        .badge-card.is-exporting .info-cell,
        .badge-card.is-exporting .stay-card,
        .badge-card.is-exporting .qr-strip,
        .badge-card.is-exporting .qr-helpline,
        .badge-card.is-exporting .id-chip-primary,
        .badge-card.is-exporting .id-chip-gold,
        .badge-card.is-exporting .stay-head-camp {
            box-shadow: 0 2px 6px rgba(4, 45, 15, 0.1) !important;
        }

        .badge-card.is-exporting .id-chip-primary {
            background: linear-gradient(135deg, #042d0f 0%, #0d6627 100%) !important;
        }

        .badge-card.is-exporting .id-chip-gold {
            background: linear-gradient(135deg, #fff5d0 0%, #e9cb6e 100%) !important;
        }

        .badge-card.is-exporting .stay-card-head {
            background: linear-gradient(90deg, #042d0f 0%, #0b5d22 70%, #063b14 100%) !important;
        }

        @media print {
            .card-shimmer,
            .card-gloss,
            .help-pulse {
                display: none !important;
            }
            .badge-card,
            .hero-logo-crest,
            .hero-card-pill {
                animation: none !important;
                transform: none !important;
            }
        }
    </style>