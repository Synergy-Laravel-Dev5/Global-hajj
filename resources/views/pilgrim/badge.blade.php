<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hajji ID Badge — {{ $person->full_name }} ({{ $person->hajj_id ?? 'Badge' }}) | Global Hajj & Umrah Services</title>
    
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
        $hajjId = \App\Models\BookingPerson::formatHajjId($person->hajj_id) ?? ('GH27' . str_pad($person->id, 3, '0', STR_PAD_LEFT));
        $hbNumber = \App\Models\BookingPerson::formatHbNumber($person->hb_number) ?? 'HB0001';
        $safeFileName = 'Hajji_ID_' . trim(preg_replace('/[^A-Za-z0-9]+/', '_', $person->full_name), '_') . '_' . $hajjId;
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
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 24px 16px;
            color: #042d0f;
        }

        /* ── Top Bar (Screen Only) ── */
        .no-print-bar {
            display: flex;
            gap: 10px;
            margin-bottom: 24px;
            flex-wrap: wrap;
            justify-content: center;
            background: #ffffff;
            padding: 12px 20px;
            border-radius: 12px;
            border: 1.5px solid #d4a017;
            box-shadow: 0 10px 30px rgba(2, 26, 8, 0.2);
        }

        .btn-action {
            background: linear-gradient(135deg, #063b14 0%, #0e6f2a 100%);
            color: #f9e8b3;
            border: 1px solid #d4a017;
            padding: 9px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            text-decoration: none;
            box-shadow: 0 4px 14px rgba(6, 59, 20, 0.28);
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

        .btn-pdf {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            color: #ffffff;
            border: 1px solid #f87171;
            box-shadow: 0 4px 14px rgba(220, 38, 38, 0.32);
        }

        .btn-pdf:hover:not(:disabled) {
            filter: brightness(1.12);
            color: #ffffff;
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
                padding: 0;
                margin: 0;
            }
            .no-print-bar,
            .export-toast {
                display: none !important;
            }
            .badge-card {
                box-shadow: none !important;
                border: 1.5px solid #063b14;
                page-break-inside: avoid;
                margin: auto;
            }
            @page {
                size: 86mm 126mm;
                margin: 0;
            }
        }
    </style>
    @include('pilgrim._badge_card_styles')
</head>
<body>

    <!-- ── Top Actions ── -->
    <div class="no-print-bar">
        <button type="button" class="btn-action btn-pdf" id="btnDownloadPdf" onclick="downloadBadgePdf()">
            <i class="mdi mdi-file-pdf-box"></i> Download PDF
        </button>
        <a href="{{ route('pilgrim.epass', $person->id) }}" target="_blank" class="btn-action btn-secondary">
            <i class="mdi mdi-cellphone-link"></i> Live E-Pass
        </a>
        <a href="{{ route('pilgrim.bulk-badges', $booking->id) }}" class="btn-action btn-secondary">
            <i class="mdi mdi-badge-account-horizontal"></i> All Badges Sheet
        </a>
        <a href="{{ route('booking.show', $booking->id) }}" class="btn-action btn-secondary">
            <i class="mdi mdi-arrow-left"></i> Back to Booking
        </a>
    </div>

    <!-- ── Standard Lanyard Badge ── -->
    @include('pilgrim._badge_card', [
        'person' => $person,
        'booking' => $booking,
        'makkahHotel' => $makkahHotel,
        'aziziaHotel' => $aziziaHotel,
        'madinahHotel' => $madinahHotel,
        'appName' => $appName,
        'saudiHelpline' => $saudiHelpline,
        'packageYear' => $packageYear,
        'cardId' => 'printableBadgeCard',
    ])

    <div class="export-toast" id="exportToast"></div>

    <script>
        const BADGE_FILE_BASE = @json($safeFileName);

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

        async function prepareCardClone(cardEl) {
            const wrap = document.createElement('div');
            wrap.setAttribute('data-export-wrap', '1');
            wrap.style.cssText = 'position:fixed;left:-9999px;top:0;pointer-events:none;background:transparent;padding:0;margin:0;width:86mm;height:126mm;overflow:visible;';

            const clone = cardEl.cloneNode(true);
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

            return { wrap, clone };
        }

        async function downloadBadgePdf() {
            const btnPdf = document.getElementById('btnDownloadPdf');
            const origHtml = btnPdf.innerHTML;

            btnPdf.disabled = true;
            btnPdf.innerHTML = '<i class="mdi mdi-loading mdi-spin"></i> Saving PDF...';

            let wrap = null;
            try {
                const card = document.getElementById('printableBadgeCard');
                const prepared = await prepareCardClone(card);
                wrap = prepared.wrap;

                if (typeof html2canvas !== 'function' || !window.jspdf || !window.jspdf.jsPDF) {
                    throw new Error('PDF library failed to load. Please refresh.');
                }

                const canvas = await html2canvas(prepared.clone, {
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
                pdf.save(BADGE_FILE_BASE + '.pdf');
                showToast('ID Card PDF downloaded!');
            } catch (err) {
                console.error('ID Card download error:', err);
                showToast('Download failed: ' + (err && err.message ? err.message : 'Please try again'), 'err');
            } finally {
                if (wrap && wrap.parentNode) wrap.parentNode.removeChild(wrap);
                btnPdf.innerHTML = origHtml;
                btnPdf.disabled = false;
            }
        }
    </script>
</body>
</html>