<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hajji ID Badges Sheet — Booking #{{ $booking->voucher_number ?? $booking->id }} ({{ $booking->persons->count() }} Pilgrims) | Global Hajj & Umrah Services</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Cinzel:wght@700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/MaterialDesign-Webfont/7.2.96/css/materialdesignicons.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    @php
        $pkgType = strtolower($booking->package_type ?? 'hajj');
        $appName = strtoupper($booking->company?->company_name ?? 'GLOBAL HAJJ & UMRAH SERVICES');
        $agencyPhone = $booking->emergency_phone ?? ($booking->phone ?? '+92 300 0000000');
        $saudiHelpline = '911 / 1966';
        $packageYear = $booking->package_year ?? date('Y');
        $safeVoucher = preg_replace('/[^A-Za-z0-9_-]+/', '_', (string) ($booking->voucher_number ?? $booking->id));
    @endphp

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        body {
            background: radial-gradient(circle at 50% 18%, #ffffff 0%, #eef2ee 58%, #dce4dd 100%);
            font-family: 'Plus Jakarta Sans', sans-serif;
            padding: 24px 16px;
            color: #042d0f;
            min-height: 100vh;
        }

        /* ── Top Bar (Screen Only) ── */
        .no-print-bar {
            max-width: 960px;
            margin: 0 auto 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #ffffff;
            padding: 14px 24px;
            border-radius: 14px;
            border: 1.5px solid #d4a017;
            box-shadow: 0 10px 30px rgba(2, 26, 8, 0.2);
            flex-wrap: wrap;
            gap: 12px;
        }

        .bar-title {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .bar-title .icon-circle {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, #042d0f 0%, #0b5d22 100%);
            color: #f7e1a3;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            border: 1.5px solid #d4a017;
        }

        .bar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-action {
            background: linear-gradient(135deg, #d4a017 0%, #b8860b 100%);
            color: #042d0f;
            border: 1px solid #f7e1a3;
            padding: 9px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            text-decoration: none;
            box-shadow: 0 4px 14px rgba(212, 160, 23, 0.35);
            transition: all 0.2s;
        }

        .btn-action:hover:not(:disabled) {
            filter: brightness(1.1);
            transform: translateY(-1px);
        }

        .btn-action:disabled {
            opacity: 0.72;
            cursor: wait;
        }

        .btn-secondary {
            background: #ffffff;
            color: #0f172a;
            border: 1px solid #cbd5e1;
            box-shadow: none;
        }

        .btn-secondary:hover:not(:disabled) {
            background: #f8fafc;
            border-color: #94a3b8;
        }

        .btn-pdf {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            color: #ffffff;
            border: 1px solid #f87171;
            box-shadow: 0 4px 14px rgba(220, 38, 38, 0.35);
        }

        .btn-pdf:hover:not(:disabled) {
            filter: brightness(1.12);
            color: #ffffff;
        }

        /* ── Sheet Container (A4 2-Column Grid) ── */
        .badges-grid {
            max-width: 190mm;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(2, 86mm);
            gap: 10mm 12mm;
            justify-content: center;
        }

        .badge-slot {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .card-mini-actions {
            display: flex;
            gap: 6px;
            justify-content: center;
        }

        .mini-dl-btn {
            background: #ffffff;
            color: #063b14;
            border: 1px solid #c99714;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            box-shadow: 0 2px 6px rgba(4, 45, 15, 0.1);
            transition: all 0.2s;
        }

        .mini-dl-btn:hover:not(:disabled) {
            background: #063b14;
            color: #f9e8b3;
        }

        .mini-dl-btn.mini-pdf {
            color: #991b1b;
            border-color: #fca5a5;
        }

        .mini-dl-btn.mini-pdf:hover:not(:disabled) {
            background: #b91c1c;
            color: #ffffff;
            border-color: #b91c1c;
        }

        .mini-dl-btn:disabled {
            opacity: 0.65;
            cursor: wait;
        }

        /* ── Export Status Toast ── */
        .export-toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            padding: 10px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            display: none;
            align-items: center;
            gap: 8px;
            z-index: 99999;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.25);
        }
        .export-toast.show { display: inline-flex; }
        .export-toast.ok { background: #063b14; color: #f9e8b3; border: 1px solid #d4a017; }
        .export-toast.err { background: #991b1b; color: #ffffff; border: 1px solid #fca5a5; }

        /* ── Print Styling ── */
        @media print {
            body {
                background: none !important;
                padding: 4mm 2mm;
                margin: 0;
            }
            .no-print-bar,
            .card-mini-actions,
            .export-toast {
                display: none !important;
            }
            .badges-grid {
                max-width: 100%;
                gap: 6mm 10mm;
            }
            .badge-slot {
                gap: 0;
            }
            .badge-card {
                box-shadow: none !important;
                border: 1.5px solid #063b14;
                page-break-inside: avoid;
            }
            @page {
                size: A4 portrait;
                margin: 6mm 6mm;
            }
        }
    </style>
    @include('pilgrim._badge_card_styles')
</head>
<body>

    <!-- ── Screen Control Bar ── -->
    <div class="no-print-bar">
        <div class="bar-title">
            <div class="icon-circle">
                <i class="mdi mdi-badge-account"></i>
            </div>
            <div>
                <strong style="font-size: 15px; color: #042d0f; display: flex; align-items: center; gap: 8px;">
                    Hajji ID Badges Sheet
                    <span style="font-size: 11px; font-weight: 800; background: #063b14; color: #f7e1a3; border: 1px solid #d4a017; padding: 2px 8px; border-radius: 12px;">
                        {{ $booking->persons->count() }} Badges
                    </span>
                </strong>
                <div style="font-size: 12px; color: #64748b; margin-top: 2px;">
                    Voucher: <strong>#{{ $booking->voucher_number ?? $booking->id }}</strong> · {{ $booking->client->name ?? 'Client' }} · Download individually or as full A4 PDF
                </div>
            </div>
        </div>
        <div class="bar-actions">
            <button type="button" class="btn-action btn-pdf" id="btnDownloadPdf" onclick="downloadBadgesPdf()">
                <i class="mdi mdi-file-pdf-box"></i> Download All PDF
            </button>
            <a href="{{ route('booking.show', $booking->id) }}" class="btn-action btn-secondary">
                <i class="mdi mdi-arrow-left"></i> Back to Booking
            </a>
        </div>
    </div>

    <!-- ── 2x2 Printable Badges Grid (A4 Layout) ── -->
    <div class="badges-grid" id="printableBadgesGrid">
        @foreach($booking->persons as $person)
            @php
                $cardDomId = 'badge-card-' . $person->id;
                $personHajjId = \App\Models\BookingPerson::formatHajjId($person->hajj_id) ?? ('GH27' . str_pad($person->id, 3, '0', STR_PAD_LEFT));
                $personFileBase = 'Hajji_ID_' . trim(preg_replace('/[^A-Za-z0-9]+/', '_', $person->full_name), '_') . '_' . $personHajjId;
            @endphp
            <div class="badge-slot">
                @include('pilgrim._badge_card', [
                    'person' => $person,
                    'booking' => $booking,
                    'makkahHotel' => $makkahHotel,
                    'aziziaHotel' => $aziziaHotel,
                    'madinahHotel' => $madinahHotel,
                    'appName' => $appName,
                    'saudiHelpline' => $saudiHelpline,
                    'packageYear' => $packageYear,
                    'cardId' => $cardDomId,
                ])
                <div class="card-mini-actions" data-html2canvas-ignore="true">
                    <button type="button" class="mini-dl-btn mini-pdf" onclick="downloadSingleBadgePdf('{{ $cardDomId }}', @js($personFileBase), this)">
                        <i class="mdi mdi-file-pdf-box"></i> Download PDF
                    </button>
                </div>
            </div>
        @endforeach
    </div>

    <div class="export-toast" id="exportToast"></div>

    <script>
        function showToast(message, type = 'ok') {
            const toast = document.getElementById('exportToast');
            toast.className = 'export-toast show ' + type;
            toast.innerHTML = (type === 'ok'
                ? '<i class="mdi mdi-check-circle"></i> '
                : '<i class="mdi mdi-alert-circle"></i> ') + message;
            clearTimeout(window.__toastTimer);
            window.__toastTimer = setTimeout(() => {
                toast.classList.remove('show');
            }, 3800);
        }

        async function inlineQrImages(root) {
            const qrImgs = Array.from(root.querySelectorAll('img.qr-img'));
            await Promise.all(qrImgs.map(async (img) => {
                const src = img.getAttribute('src');
                if (!src || src.startsWith('data:')) return;
                try {
                    const res = await fetch(src, { mode: 'cors', cache: 'force-cache' });
                    if (!res.ok) return;
                    const blob = await res.blob();
                    const dataUrl = await new Promise((resolve, reject) => {
                        const reader = new FileReader();
                        reader.onloadend = () => resolve(reader.result);
                        reader.onerror = reject;
                        reader.readAsDataURL(blob);
                    });
                    img.removeAttribute('crossorigin');
                    img.src = dataUrl;
                } catch (e) {
                    console.warn('QR inline fetch skipped:', e);
                }
            }));
        }

        async function waitForImages(root) {
            const imgs = Array.from(root.querySelectorAll('img'));
            await Promise.all(imgs.map((img) => {
                if (img.complete && img.naturalWidth > 0) return Promise.resolve();
                return new Promise((resolve) => {
                    const done = () => resolve();
                    img.addEventListener('load', done, { once: true });
                    img.addEventListener('error', done, { once: true });
                    setTimeout(done, 4000);
                });
            }));
        }

        function sanitizeForCanvas(root) {
            root.querySelectorAll('*').forEach((el) => {
                const cs = getComputedStyle(el);
                const r = el.getBoundingClientRect();
                if (cs.backgroundImage && cs.backgroundImage.indexOf('gradient') !== -1) {
                    if (r.width < 4 || r.height < 4) {
                        el.style.backgroundImage = 'none';
                        if (!el.style.backgroundColor || el.style.backgroundColor === 'rgba(0, 0, 0, 0)') {
                            el.style.backgroundColor = '#d8ae3a';
                        }
                    }
                }
            });
        }

        async function downloadSingleBadgePdf(cardId, fileBase, btn) {
            const origHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="mdi mdi-loading mdi-spin"></i> Saving...';

            let wrap = null;
            try {
                if (typeof html2canvas !== 'function' || !window.jspdf || !window.jspdf.jsPDF) {
                    throw new Error('PDF library failed to load. Please refresh.');
                }
                const card = document.getElementById(cardId);
                wrap = document.createElement('div');
                wrap.setAttribute('data-export-wrap', '1');
                wrap.style.cssText = 'position:fixed;left:-9999px;top:0;pointer-events:none;background:transparent;padding:0;margin:0;width:86mm;height:126mm;overflow:visible;';

                const clone = card.cloneNode(true);
                clone.removeAttribute('id');
                clone.classList.add('is-exporting');
                clone.style.margin = '0';
                wrap.appendChild(clone);
                document.body.appendChild(wrap);

                if (document.fonts && document.fonts.ready) {
                    try { await document.fonts.ready; } catch (e) {}
                }
                await inlineQrImages(clone);
                await waitForImages(clone);
                sanitizeForCanvas(clone);

                const canvas = await html2canvas(clone, {
                    scale: 3,
                    useCORS: true,
                    allowTaint: false,
                    backgroundColor: '#faf8f2',
                    scrollX: 0,
                    scrollY: 0,
                    logging: false,
                    onclone: (clonedDoc) => {
                        if (clonedDoc.body) clonedDoc.body.style.zoom = '1';
                        clonedDoc.querySelectorAll('[data-export-wrap] *').forEach((el) => {
                            const cs = clonedDoc.defaultView.getComputedStyle(el);
                            const r = el.getBoundingClientRect();
                            if (cs.backgroundImage && cs.backgroundImage.indexOf('gradient') !== -1 && (r.width < 4 || r.height < 4)) {
                                el.style.backgroundImage = 'none';
                                el.style.backgroundColor = '#d8ae3a';
                            }
                        });
                    }
                });

                const imgData = canvas.toDataURL('image/png', 1.0);
                const pdf = new window.jspdf.jsPDF({
                    unit: 'mm',
                    format: [86, 126],
                    orientation: 'portrait',
                    compress: true
                });
                pdf.addImage(imgData, 'PNG', 0, 0, 86, 126);
                pdf.save(fileBase + '.pdf');
                showToast('ID Card PDF downloaded!');
            } catch (err) {
                console.error('Single badge download error:', err);
                showToast('Download failed: ' + (err && err.message ? err.message : 'Please try again'), 'err');
            } finally {
                if (wrap && wrap.parentNode) wrap.parentNode.removeChild(wrap);
                btn.innerHTML = origHtml;
                btn.disabled = false;
            }
        }

        async function downloadBadgesPdf() {
            const btn = document.getElementById('btnDownloadPdf');
            const origHtml = btn.innerHTML;
            btn.innerHTML = '<i class="mdi mdi-loading mdi-spin"></i> Preparing PDF...';
            btn.disabled = true;

            try {
                if (typeof html2canvas !== 'function' || !window.jspdf || !window.jspdf.jsPDF) {
                    throw new Error('PDF library failed to load. Please refresh.');
                }

                const cards = Array.from(document.querySelectorAll('#printableBadgesGrid .badge-card'));
                if (!cards.length) {
                    throw new Error('No ID cards found to export.');
                }

                if (document.fonts && document.fonts.ready) {
                    try { await document.fonts.ready; } catch (e) {}
                }

                const pdf = new window.jspdf.jsPDF({
                    unit: 'mm',
                    format: 'a4',
                    orientation: 'portrait',
                    compress: true
                });

                const cardW = 86, cardH = 126;
                const marginX = 12, marginY = 14, gapX = 14, gapY = 16;

                for (let i = 0; i < cards.length; i++) {
                    if (i > 0 && i % 4 === 0) pdf.addPage();
                    const slotIdx = i % 4;
                    const col = slotIdx % 2;
                    const row = Math.floor(slotIdx / 2);
                    const x = marginX + col * (cardW + gapX);
                    const y = marginY + row * (cardH + gapY);

                    btn.innerHTML = `<i class="mdi mdi-loading mdi-spin"></i> Card ${i + 1} / ${cards.length}...`;

                    const wrap = document.createElement('div');
                    wrap.setAttribute('data-export-wrap', '1');
                    wrap.style.cssText = 'position:fixed;left:-9999px;top:0;pointer-events:none;background:transparent;padding:0;margin:0;width:86mm;height:126mm;overflow:visible;';
                    const clone = cards[i].cloneNode(true);
                    clone.removeAttribute('id');
                    clone.classList.add('is-exporting');
                    clone.style.margin = '0';
                    wrap.appendChild(clone);
                    document.body.appendChild(wrap);

                    try {
                        await inlineQrImages(clone);
                        await waitForImages(clone);
                        sanitizeForCanvas(clone);
                        const canvas = await html2canvas(clone, {
                            scale: 2.5,
                            useCORS: true,
                            allowTaint: false,
                            backgroundColor: '#faf8f2',
                            scrollX: 0,
                            scrollY: 0,
                            logging: false,
                            onclone: (clonedDoc) => {
                                if (clonedDoc.body) clonedDoc.body.style.zoom = '1';
                                clonedDoc.querySelectorAll('[data-export-wrap] *').forEach((el) => {
                                    const cs = clonedDoc.defaultView.getComputedStyle(el);
                                    const r = el.getBoundingClientRect();
                                    if (cs.backgroundImage && cs.backgroundImage.indexOf('gradient') !== -1 && (r.width < 4 || r.height < 4)) {
                                        el.style.backgroundImage = 'none';
                                        el.style.backgroundColor = '#d8ae3a';
                                    }
                                });
                            }
                        });
                        pdf.addImage(canvas.toDataURL('image/png', 1.0), 'PNG', x, y, cardW, cardH);
                    } finally {
                        wrap.remove();
                    }
                }

                pdf.save('Hajji_ID_Badges_Booking_{{ $safeVoucher }}.pdf');
                showToast('All ID Cards PDF downloaded!');
            } catch (err) {
                console.error('Bulk PDF download error:', err);
                showToast('PDF download failed: ' + (err && err.message ? err.message : 'Please try again'), 'err');
            } finally {
                btn.innerHTML = origHtml;
                btn.disabled = false;
            }
        }
    </script>
</body>
</html>