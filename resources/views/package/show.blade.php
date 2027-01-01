<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $package->package_title ?? ($package->name ?? 'Hajj Package') }} — Global Hajj &amp; Umrah Services</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/Global Hajj.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&family=Playfair+Display:wght@700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.2.96/css/materialdesignicons.min.css">

    <!-- High-Resolution PDF Libraries -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <style>
        :root {
            --maroon: #5B1222;
            --maroon-dark: #430C18;
            --gold: #C59A3F;
            --gold-light: #E8CF84;
            --charcoal: #2D3134;
            --cream: #FBF9F4;
            --ink: #1B1F22;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        @page {
            size: A4 portrait;
            margin: 0;
        }

        body {
            font-family: 'Montserrat', Arial, sans-serif;
            background: #23272B;
            color: var(--ink);
            padding: 18px 0 36px;
        }

        /* ── Top Action Toolbar (Hidden in Print) ── */
        .action-bar {
            max-width: 794px;
            margin: 0 auto 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-bar {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 15px;
            border-radius: 8px;
            font-family: 'Montserrat', sans-serif;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: transform 0.16s ease, opacity 0.16s ease;
        }

        .btn-bar:hover {
            transform: translateY(-1px);
            opacity: 0.94;
        }

        .btn-back {
            background: #3A3F44;
            color: #FFFFFF;
            border: 1px solid rgba(197, 154, 63, 0.55);
        }

        .btn-pdf {
            background: var(--maroon);
            color: #FFFFFF;
            border: 1px solid var(--gold);
        }

        .btn-print {
            background: #FFFFFF;
            color: var(--maroon);
            border: 1px solid var(--gold);
        }

        .btn-save-img {
            background: var(--gold);
            color: #1F1607;
        }

        /* ── Exact A4 Brochure Canvas (Matches Official Global Hajj PDF) ── */
        .brochure-sheet {
            width: 794px;
            max-width: 794px;
            margin: 0 auto;
            background: var(--cream);
            position: relative;
            box-shadow: 0 18px 50px rgba(0, 0, 0, 0.5);
            overflow: hidden;
        }

        /* Outer thin gold frame inside margins */
        .brochure-frame {
            margin: 14px 16px 0;
            padding: 16px 18px 18px;
            border-top: 1.5px solid var(--gold);
            border-left: 1.5px solid var(--gold);
            border-right: 1.5px solid var(--gold);
            position: relative;
        }

        .est-corner {
            position: absolute;
            top: -10px;
            right: 12px;
            background: var(--cream);
            padding: 0 8px;
            font-size: 11px;
            font-weight: 800;
            color: var(--maroon);
            letter-spacing: 0.6px;
        }

        /* ── 1. Top Leadership Header Row ── */
        .top-row {
            display: grid;
            grid-template-columns: 150px 1fr 1fr;
            gap: 14px;
            align-items: center;
            margin-bottom: 14px;
        }

        .logo-card {
            background: #FFFFFF;
            padding: 6px 8px;
            border-radius: 6px;
            text-align: center;
        }

        .logo-card img {
            height: 96px;
            width: auto;
            max-width: 100%;
            object-fit: contain;
            display: inline-block;
        }

        .leader-box {
            border: 1.4px solid var(--gold);
            border-radius: 10px;
            padding: 10px 14px;
            text-align: center;
            background: rgba(255, 255, 255, 0.65);
        }

        .leader-role {
            font-size: 11px;
            font-weight: 800;
            color: var(--maroon);
            letter-spacing: 0.7px;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .leader-name {
            font-size: 13px;
            font-weight: 800;
            color: var(--ink);
            margin-bottom: 2px;
        }

        .leader-phone {
            font-size: 13.5px;
            font-weight: 800;
            color: var(--ink);
            letter-spacing: 0.3px;
        }

        /* ── 2. Center Title Block ── */
        .title-block {
            text-align: center;
            margin-bottom: 16px;
        }

        .year-line {
            font-family: Georgia, 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 800;
            color: var(--charcoal);
            letter-spacing: 1px;
            margin-bottom: 4px;
        }

        .package-main-title {
            font-family: Georgia, 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 900;
            color: var(--maroon);
            text-transform: uppercase;
            letter-spacing: 0.8px;
            line-height: 1.12;
            margin-bottom: 10px;
        }

        .duration-pill {
            display: inline-block;
            background: var(--maroon);
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            padding: 7px 26px;
            border-radius: 999px;
        }

        /* ── 3. Two-Column Hotels Row ── */
        .hotels-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            margin: 14px 0 16px;
            position: relative;
        }

        .hotel-col {
            text-align: center;
            padding: 6px 18px;
        }

        .hotel-col:first-child {
            border-right: 1.4px solid var(--gold);
        }

        .hotel-heading {
            font-family: Georgia, 'Playfair Display', serif;
            font-size: 16.5px;
            font-weight: 800;
            color: var(--charcoal);
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 6px;
        }

        .hotel-name {
            font-size: 13px;
            font-weight: 800;
            color: var(--ink);
            line-height: 1.35;
        }

        .hotel-stars {
            color: #C22B2B;
            font-size: 12px;
            letter-spacing: 2px;
            margin: 2px 0;
        }

        .hotel-sub {
            font-size: 12px;
            font-weight: 700;
            color: var(--charcoal);
        }

        /* ── 4. Charcoal Maktab Bar ── */
        .maktab-bar {
            background: var(--charcoal);
            color: #FFFFFF;
            border-radius: 10px 10px 0 0;
            margin: 0 14px;
            padding: 9px 26px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13.5px;
            font-weight: 800;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        /* ── 5. Pricing Matrix Table ── */
        .brochure-table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255, 255, 255, 0.72);
        }

        .brochure-table th {
            background: var(--maroon);
            color: #FFFFFF;
            font-size: 12.5px;
            font-weight: 800;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            padding: 10px 8px;
            text-align: center;
            border: 1px solid var(--maroon-dark);
        }

        .brochure-table td {
            border: 1.2px solid var(--gold);
            padding: 12px 10px;
            text-align: center;
            vertical-align: middle;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--ink);
        }

        .price-pkr {
            display: block;
            font-size: 15px;
            font-weight: 800;
            color: #1A1D1F;
            margin: 0;
        }

        .price-usd {
            display: block;
            font-size: 14.5px;
            font-weight: 800;
            color: var(--maroon);
            margin: 0;
        }

        .pricing-matrix td {
            padding: 9.5px 10px;
        }

        .price-row-pkr td {
            background: #FFFFFF;
        }

        .price-row-usd td {
            background: #F6EFE2;
        }

        .pkg-label-cell {
            text-align: center;
        }

        .pkg-main-label {
            font-size: 12.5px;
            font-weight: 800;
            color: var(--ink);
            line-height: 1.25;
        }

        .price-cur-tag {
            display: inline-block;
            margin-top: 3px;
            padding: 1.5px 8px;
            border-radius: 999px;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 0.4px;
            text-transform: uppercase;
        }

        .tag-pkr {
            background: #EFEAE0;
            color: var(--charcoal);
            border: 1px solid rgba(197, 154, 63, 0.55);
        }

        .tag-usd {
            background: var(--maroon);
            color: #FFFFFF;
            border: 1px solid var(--gold);
        }

        .air-ticket-note {
            text-align: center;
            font-size: 11.5px;
            font-weight: 700;
            color: var(--ink);
            margin: 12px 0 14px;
        }

        /* ── 6. Itinerary Table ── */
        .itinerary-table th {
            font-size: 11px;
            padding: 9px 6px;
        }

        .itinerary-table td {
            font-size: 11px;
            padding: 9px 6px;
            font-weight: 700;
        }

        .train-note-pill {
            margin: 12px auto 18px;
            max-width: 560px;
            border: 1.2px solid var(--gold);
            background: rgba(255, 255, 255, 0.72);
            border-radius: 10px;
            padding: 8px 16px;
            text-align: center;
            font-size: 11.5px;
            font-weight: 700;
            color: var(--ink);
        }

        /* ── 7. Bottom 3-Column Pill-Tab Cards ── */
        .bottom-grid {
            display: grid;
            grid-template-columns: 1fr 1.15fr 1fr;
            gap: 12px;
            align-items: stretch;
        }

        .info-card {
            border: 1.3px solid var(--gold);
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.55);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .info-card-tab {
            background: var(--maroon);
            color: #FFFFFF;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            text-align: center;
            padding: 8px 10px;
            border-radius: 0 0 14px 14px;
            margin: 0 10px 8px;
        }

        .info-card-body {
            padding: 4px 12px 12px;
            font-size: 9.8px;
            line-height: 1.48;
            font-weight: 600;
            color: #1F2428;
            flex: 1;
        }

        .info-list {
            padding-left: 14px;
            margin: 0;
        }

        .info-list li {
            margin-bottom: 4.5px;
        }

        .upgrade-table {
            width: 100%;
            border-collapse: collapse;
            margin: 6px 0 8px;
            font-size: 9px;
        }

        .upgrade-table td {
            padding: 4px 5px;
            border-top: 1px solid rgba(197, 154, 63, 0.45);
            border-bottom: 1px solid rgba(197, 154, 63, 0.45);
            font-weight: 700;
        }

        .upgrade-table td:last-child {
            text-align: right;
            color: var(--maroon);
            white-space: nowrap;
        }

        .gmc-note {
            font-size: 9.2px;
            font-weight: 700;
            color: var(--maroon);
            margin-top: 6px;
        }

        /* ── 8. Bottom Charcoal Footer Strip ── */
        .brochure-footer {
            background: var(--charcoal);
            color: #FFFFFF;
            text-align: center;
            padding: 11px 16px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.4px;
            margin-top: 14px;
        }

        .brochure-footer span {
            margin: 0 10px;
            color: var(--gold-light);
        }

        @media print {
            body {
                background: #FFFFFF !important;
                padding: 0 !important;
            }
            .action-bar {
                display: none !important;
            }
            .brochure-sheet {
                box-shadow: none !important;
                width: 100% !important;
                max-width: 100% !important;
            }
        }
    </style>
</head>

<body>

    @php
        $company = $package->company ?? null;
        $compWeb = $company && !empty($company->website) ? $company->website : 'www.globalhajj.com';
        $compEmail = ($company && $company->emails && $company->emails->count())
            ? $company->emails->first()->email
            : ($company->email ?? 'globalhajj@yahoo.com');

        $pkgYear = $package->gregorian_year ?: ($package->year ?: '2027');
        $pkgTitle = $package->package_title ?: ($package->name ?: 'HAJJ PACKAGE');
        $durationLabel = $package->stay_duration ?: ($package->days ? $package->days . ' DAYS' : '8-9 DAYS');
        $maktabCategory = trim(($package->camp_category ?: $package->category ?: $package->maktab ?: 'CATEGORY A') . ' ' . ($package->camp_zone ?: $package->zone ?: 'ZONE 1'));

        $accoms = $package->accommodations ?? collect();
        $makkahAcc = $accoms->first(fn($a) => str_contains(strtolower($a->place ?? ''), 'makkah'))
            ?: $accoms->first(fn($a) => str_contains(strtolower($a->place ?? ''), 'azizi'));
        $madinahAcc = $accoms->first(fn($a) => str_contains(strtolower($a->place ?? ''), 'madinah') || str_contains(strtolower($a->place ?? ''), 'medina'));

        $makkahName = $makkahAcc?->package_a_hotel ?: ($makkahAcc?->package_b_hotel ?: 'Rowaa Al Makarem Hotel Azizia');
        $makkahStars = $makkahAcc?->package_a_saudi_star_rating ?: '';
        $makkahSub = $makkahAcc?->distance ? "(Distance {$makkahAcc->distance} Meter)" : ($makkahAcc?->place ?: 'Aziziyah');

        $madinahName = $madinahAcc?->package_a_hotel ?: ($madinahAcc?->package_b_hotel ?: 'Dar Al Iman Intercontinental Hotel');
        $madinahStars = $madinahAcc?->package_a_saudi_star_rating ?: '5';
        $madinahSub = $madinahAcc?->distance ? "(Distance {$madinahAcc->distance} Meter)" : '(Distance 0 Meter)';

        // Determine pricing row (Maktab A > Azizia)
        $priceSets = [];
        if (($package->maktab_a_quad_pkr ?? 0) > 0 || ($package->maktab_a_triple_pkr ?? 0) > 0 || ($package->maktab_a_double_pkr ?? 0) > 0) {
            $priceSets[] = [
                'label' => 'Without Air Ticket',
                'q_pkr' => $package->maktab_a_quad_pkr, 'q_usd' => $package->maktab_a_quad_usd,
                't_pkr' => $package->maktab_a_triple_pkr, 't_usd' => $package->maktab_a_triple_usd,
                'd_pkr' => $package->maktab_a_double_pkr, 'd_usd' => $package->maktab_a_double_usd,
            ];
        }
        // Extra Azizia Package row commented out as requested (code preserved safely)
        /*
        if (($package->azizia_quad_pkr ?? 0) > 0 || ($package->azizia_triple_pkr ?? 0) > 0 || ($package->azizia_double_pkr ?? 0) > 0) {
            $priceSets[] = [
                'label' => count($priceSets) ? 'Azizia Package' : 'Without Air Ticket',
                'q_pkr' => $package->azizia_quad_pkr, 'q_usd' => $package->azizia_quad_usd,
                't_pkr' => $package->azizia_triple_pkr, 't_usd' => $package->azizia_triple_usd,
                'd_pkr' => $package->azizia_double_pkr, 'd_usd' => $package->azizia_double_usd,
            ];
        }
        */
        // Fallback: if Maktab A prices are empty, use Azizia prices in the main row (same pricing format)
        if (empty($priceSets) && (($package->azizia_quad_pkr ?? 0) > 0 || ($package->azizia_triple_pkr ?? 0) > 0 || ($package->azizia_double_pkr ?? 0) > 0)) {
            $priceSets[] = [
                'label' => 'Without Air Ticket',
                'q_pkr' => $package->azizia_quad_pkr, 'q_usd' => $package->azizia_quad_usd,
                't_pkr' => $package->azizia_triple_pkr, 't_usd' => $package->azizia_triple_usd,
                'd_pkr' => $package->azizia_double_pkr, 'd_usd' => $package->azizia_double_usd,
            ];
        }
        if (empty($priceSets)) {
            $priceSets[] = ['label' => 'Without Air Ticket', 'q_pkr' => 0, 'q_usd' => 0, 't_pkr' => 0, 't_usd' => 0, 'd_pkr' => 0, 'd_usd' => 0];
        }

        // Terms list
        $termsList = [];
        if (is_array($package->package_included_points) && count($package->package_included_points)) {
            $termsList = $package->package_included_points;
        } elseif ($package->terms && !empty($package->terms->content)) {
            $termsList = array_values(array_filter(array_map('trim', explode("\n", $package->terms->content))));
        } else {
            $termsList = [
                'Qurbani is not included in above packages. It may be added @750/- Riyal.',
                'In Azizia 4-5 Persons will be in 1 Room.',
                'Azizia accommodation may be upgraded to Double or Triple bed on extra charges.',
                'Air Ticket is by Saudia Airlines (Economy Class).',
                'Luxury Transportation by VIP Private Bus (Seat by Seat).',
                'Complete Hajj Kit & Training Sessions will be provided.',
                'Ziarat of Historical Places in Makkah & Madinah are included.',
                'If any new tax is imposed by PAK / KSA Government, it will be paid by Pilgrim.',
                'All Hujaj-e-Kram will have to fill & sign Hajj Contract at time of booking.',
            ];
        }

        // Documents list
        $docsList = [];
        if (!empty($package->documents_required)) {
            $docsList = array_values(array_filter(array_map('trim', explode("\n", $package->documents_required))));
        } else {
            $docsList = [
                'Machine Readable Passport Valid till 16 Nov. ' . $pkgYear,
                'NADRA Valid CNIC Copy',
                '8 Photographs (3*4CM) Blue Background',
                'Blood Group of Hajj Applicant',
                'Next of Kin CNIC copy + Contact Number',
            ];
        }

        // Departure / Train note
        $trainNote = $package->notes ?: $package->important_note;
        if (empty($trainNote) && $package->transportTrains && $package->transportTrains->count()) {
            $tr = $package->transportTrains->first();
            $trainNote = "Departure from {$tr->origin} to {$tr->destination} by Train" . ($tr->departure_date ? ' on ' . date('d M', strtotime($tr->departure_date)) : '') . '.';
        }
        if (empty($trainNote)) {
            $trainNote = 'Departure from Azizia to Madinah will be on 18th May by Train.';
        }
    @endphp

    <!-- Top Action Bar -->
    <div class="action-bar">
        <a href="{{ route('package.index') }}" class="btn-bar btn-back">
            <i class="mdi mdi-arrow-left"></i> Back to Packages
        </a>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <button type="button" id="btn-save-design-img" class="btn-bar btn-save-img" onclick="saveDesignImage(false)">
                <i class="mdi mdi-image-outline"></i> Save Flyer Image
            </button>
            <button type="button" class="btn-bar btn-print" onclick="window.print()">
                <i class="mdi mdi-printer"></i> Print
            </button>
            <button type="button" id="btn-download-pdf" class="btn-bar btn-pdf" onclick="downloadPdf()">
                <i class="mdi mdi-file-pdf-box"></i> Download PDF
            </button>
        </div>
    </div>

    <!-- Official Global Hajj A4 Brochure Sheet -->
    <div id="brochure-container" class="brochure-sheet">
        <div class="brochure-frame">
            <span class="est-corner">EST. 2004</span>

            <!-- 1. Top Leadership Header Row -->
            <div class="top-row">
                <div class="logo-card">
                    <img src="{{ asset('assets/images/Global Hajj.png') }}" alt="Global Hajj & Umrah Services Pvt Ltd">
                </div>
                <div class="leader-box">
                    <div class="leader-role">Group Leader</div>
                    <div class="leader-name">Dr. Tahir Mahmood MBBS</div>
                    <div class="leader-phone">+92-300-8652839</div>
                </div>
                <div class="leader-box">
                    <div class="leader-role">Chief Director</div>
                    <div class="leader-name">Dr. Ahmad Abdur Rehman MBBS</div>
                    <div class="leader-phone">+92-300-9071808</div>
                </div>
            </div>

            <!-- 2. Title Block -->
            <div class="title-block">
                <div class="year-line">HAJJ {{ $pkgYear }}</div>
                <h1 class="package-main-title">{{ strtoupper($pkgTitle) }}</h1>
                <span class="duration-pill">DURATION: {{ strtoupper($durationLabel) }}</span>
            </div>

            <!-- 3. Hotels Row -->
            <div class="hotels-grid">
                <div class="hotel-col">
                    <div class="hotel-heading">Makkah Hotel</div>
                    <div class="hotel-name">{{ $makkahName }}</div>
                    @if ($makkahStars && is_numeric($makkahStars))
                        <div class="hotel-stars">{{ str_repeat('★', min(5, max(1, (int) $makkahStars))) }}</div>
                    @else
                        <div class="hotel-sub">(Star Category)</div>
                    @endif
                    <div class="hotel-sub">{{ $makkahSub }}</div>
                </div>
                <div class="hotel-col">
                    <div class="hotel-heading">Madinah Hotel</div>
                    <div class="hotel-name">{{ $madinahName }}</div>
                    @if ($madinahStars && is_numeric($madinahStars))
                        <div class="hotel-stars">{{ str_repeat('★', min(5, max(1, (int) $madinahStars))) }}</div>
                    @endif
                    <div class="hotel-sub">{{ $madinahSub }}</div>
                </div>
            </div>

            <!-- 4. Charcoal Maktab Strip -->
            <div class="maktab-bar">
                <span>Maktab (Mina + Arafat)</span>
                <span>{{ strtoupper($maktabCategory) }}</span>
            </div>

            <!-- 5. Pricing Matrix Table (Separate PKR & USD Rows) -->
            <table class="brochure-table pricing-matrix">
                <thead>
                    <tr>
                        <th style="width:28%;">Package</th>
                        <th>Quad Bed</th>
                        <th>Triple Bed</th>
                        <th>Double Bed</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($priceSets as $ps)
                        @php
                            $hasUsd = ($ps['q_usd'] ?? 0) > 0 || ($ps['t_usd'] ?? 0) > 0 || ($ps['d_usd'] ?? 0) > 0;
                        @endphp
                        <!-- Prices in PKR Row -->
                        <tr class="price-row-pkr">
                            <td class="pkg-label-cell">
                                <div class="pkg-main-label">{{ $ps['label'] }}</div>
                                <span class="price-cur-tag tag-pkr">Prices in PKR</span>
                            </td>
                            <td>
                                <span class="price-pkr">{{ $ps['q_pkr'] ? 'Rs. ' . number_format($ps['q_pkr']) . '/-' : '—' }}</span>
                            </td>
                            <td>
                                <span class="price-pkr">{{ $ps['t_pkr'] ? 'Rs. ' . number_format($ps['t_pkr']) . '/-' : '—' }}</span>
                            </td>
                            <td>
                                <span class="price-pkr">{{ $ps['d_pkr'] ? 'Rs. ' . number_format($ps['d_pkr']) . '/-' : '—' }}</span>
                            </td>
                        </tr>
                        <!-- Prices in USD Row (Separate Row & Boxes) -->
                        @if ($hasUsd)
                        <tr class="price-row-usd">
                            <td class="pkg-label-cell">
                                <div class="pkg-main-label">{{ $ps['label'] }}</div>
                                <span class="price-cur-tag tag-usd">Prices in USD</span>
                            </td>
                            <td>
                                <span class="price-usd">{{ ($ps['q_usd'] ?? 0) > 0 ? '$' . number_format($ps['q_usd']) . '/-' : '—' }}</span>
                            </td>
                            <td>
                                <span class="price-usd">{{ ($ps['t_usd'] ?? 0) > 0 ? '$' . number_format($ps['t_usd']) . '/-' : '—' }}</span>
                            </td>
                            <td>
                                <span class="price-usd">{{ ($ps['d_usd'] ?? 0) > 0 ? '$' . number_format($ps['d_usd']) . '/-' : '—' }}</span>
                            </td>
                        </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>

            <div class="air-ticket-note">
                {{ $package->price_disclaimer ?: 'For Air Ticket Rs. 375,000/- will be deposited by Hujaj-e-Kram. Actual fare will be charged.' }}
            </div>

            <!-- 6. Itinerary Table -->
            <table class="brochure-table itinerary-table">
                <thead>
                    <tr>
                        <th style="width:17%;">Itinerary</th>
                        <th style="width:16%;">Location</th>
                        <th style="width:41%;">Stay</th>
                        <th style="width:14%;">Board</th>
                        <th style="width:12%;">Duration</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($accoms as $acc)
                        @php
                            $ci = $acc->check_in ? date('d', strtotime($acc->check_in)) : '';
                            $co = $acc->check_out ? date('d M', strtotime($acc->check_out)) : '';
                            $dateRange = ($ci && $co) ? "{$ci} to {$co}" : ($co ?: 'TBA');
                            $stayText = $acc->package_a_hotel ?: ($acc->package_b_hotel ?: ($acc->camp ?: 'TBA'));
                            $starsNum = is_numeric($acc->package_a_saudi_star_rating) ? (int) $acc->package_a_saudi_star_rating : 0;
                            $boardText = $acc->package_a_food_package ?: ($acc->food_package ?: 'Half Board');
                            $durDays = '—';
                            if (!empty($acc->days)) {
                                $durDays = $acc->days . ' ' . ((int) $acc->days === 1 ? 'Day' : 'Days');
                            } elseif (!empty($acc->nights)) {
                                $durDays = $acc->nights . ' ' . ((int) $acc->nights === 1 ? 'Night' : 'Nights');
                            } elseif ($acc->check_in && $acc->check_out) {
                                $diff = (int) round(abs(\Carbon\Carbon::parse($acc->check_in)->startOfDay()->diffInDays(\Carbon\Carbon::parse($acc->check_out)->startOfDay())));
                                $placeLow = strtolower($acc->place ?? '');
                                if (str_contains($placeLow, 'hajj') || str_contains($placeLow, 'mina') || str_contains($placeLow, 'arafat')) {
                                    $diff += 1;
                                }
                                if ($diff > 0) {
                                    $durDays = $diff . ' ' . ($diff === 1 ? 'Day' : 'Days');
                                }
                            }
                        @endphp
                        <tr>
                            <td>{{ $dateRange }}</td>
                            <td>{{ strtoupper($acc->place ?: '—') }}</td>
                            <td>
                                {{ $stayText }}
                                @if ($starsNum > 0)
                                    <span style="color:#C22B2B;">{{ str_repeat('★', min(5, $starsNum)) }}</span>
                                @endif
                            </td>
                            <td>{{ $boardText }}</td>
                            <td>{{ $durDays }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="color:#666;font-weight:600;padding:12px;">
                                Itinerary details will appear here once accommodations are added.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="train-note-pill">{{ $trainNote }}</div>

            <!-- 7. Bottom 3-Column Pill-Tab Cards -->
            <div class="bottom-grid">
                <!-- UP GRADATION -->
                <div class="info-card">
                    <div class="info-card-tab">Up Gradation</div>
                    <div class="info-card-body">
                        @if (!empty($package->services_content))
                            {!! nl2br(e($package->services_content)) !!}
                        @else
                            <div>Hujaj Kram may get 5Star Hotel Near Haram instead of Azizia with additional Payment</div>
                            <table class="upgrade-table">
                                <tr><td>Sheraton Hotel</td><td>SAR 60,000</td></tr>
                                <tr><td>Hilton Convention</td><td>SAR 70,000</td></tr>
                                <tr><td>Pullman ZamZam</td><td>SAR 80,000</td></tr>
                                <tr><td>Swissotel</td><td>SAR 90,000</td></tr>
                                <tr><td>Fairmont Hotel Clock Royal Tower</td><td>SAR 110,000</td></tr>
                            </table>
                            <div class="gmc-note">GMC instead of BUS during 5 days of HAJJ<br>SAR 30,000 per GMC</div>
                        @endif
                    </div>
                </div>

                <!-- TERMS & CONDITIONS -->
                <div class="info-card">
                    <div class="info-card-tab">Terms &amp; Conditions</div>
                    <div class="info-card-body">
                        <ul class="info-list">
                            @foreach ($termsList as $t)
                                <li>{{ ltrim($t, "•-* \t") }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- DOCUMENTS REQUIRED -->
                <div class="info-card">
                    <div class="info-card-tab">Documents Required</div>
                    <div class="info-card-body">
                        <ul class="info-list">
                            @foreach ($docsList as $d)
                                <li>{{ ltrim($d, "•-* \t") }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- 8. Charcoal Footer Strip -->
        <div class="brochure-footer">
            {{ $compWeb }} <span>|</span> E-mail: {{ $compEmail }}
        </div>
    </div>

    <script>
        async function downloadPdf() {
            const btn = document.getElementById('btn-download-pdf');
            const originalContent = btn ? btn.innerHTML : '';
            if (btn) {
                btn.innerHTML = '<i class="mdi mdi-loading mdi-spin"></i> Generating PDF...';
                btn.disabled = true;
            }

            const element = document.getElementById('brochure-container');

            try {
                if (document.fonts && document.fonts.ready) {
                    await document.fonts.ready;
                }
                const canvas = await html2canvas(element, {
                    scale: 3,
                    useCORS: true,
                    allowTaint: true,
                    scrollY: 0,
                    scrollX: 0,
                    backgroundColor: '#FBF9F4',
                    logging: false
                });

                const imgData = canvas.toDataURL('image/jpeg', 1.0);
                const { jsPDF } = window.jspdf;
                const pdfWidth = 210;
                const pdfHeight = (canvas.height * pdfWidth) / canvas.width;

                const pdf = new jsPDF({
                    orientation: 'portrait',
                    unit: 'mm',
                    format: [pdfWidth, pdfHeight]
                });

                pdf.addImage(imgData, 'JPEG', 0, 0, pdfWidth, pdfHeight, undefined, 'FAST');
                const fileName = 'Global-Hajj-Package-{{ $package->id ?? "brochure" }}-{{ $package->gregorian_year ?? "2027" }}.pdf';
                pdf.save(fileName);
            } catch (err) {
                console.error('Direct PDF error, fallback to html2pdf:', err);
                const opt = {
                    margin: 0,
                    filename: 'Global-Hajj-Package-{{ $package->id ?? "brochure" }}.pdf',
                    image: { type: 'jpeg', quality: 0.98 },
                    html2canvas: { scale: 2.5, useCORS: true, scrollY: 0 },
                    jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
                };
                html2pdf().set(opt).from(element).save().catch(() => window.print());
            } finally {
                if (btn) {
                    btn.innerHTML = originalContent;
                    btn.disabled = false;
                }
            }
        }

        async function saveDesignImage(isAuto = false) {
            const btn = document.getElementById('btn-save-design-img');
            const originalContent = btn ? btn.innerHTML : '';
            if (btn && !isAuto) {
                btn.innerHTML = '<i class="mdi mdi-loading mdi-spin"></i> Saving Image...';
                btn.disabled = true;
            }

            const element = document.getElementById('brochure-container');
            if (!element || typeof html2canvas === 'undefined') {
                if (btn && !isAuto) {
                    btn.innerHTML = originalContent;
                    btn.disabled = false;
                }
                return;
            }

            try {
                if (document.fonts && document.fonts.ready) {
                    await document.fonts.ready;
                }
                const canvas = await html2canvas(element, {
                    scale: 2,
                    useCORS: true,
                    allowTaint: true,
                    scrollY: 0,
                    scrollX: 0,
                    backgroundColor: '#FBF9F4',
                    logging: false
                });

                const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', 0.92));
                if (!blob) return;

                const formData = new FormData();
                formData.append('design_image', blob, 'hajj-package-{{ $package->id }}.jpg');
                formData.append('_token', '{{ csrf_token() }}');

                const res = await fetch('{{ route("package.uploadDesignImage", $package->id) }}', {
                    method: 'POST',
                    body: formData,
                    headers: { 'Accept': 'application/json' }
                });

                if (res.ok && btn) {
                    btn.innerHTML = '<i class="mdi mdi-check-circle"></i> Flyer Image Saved';
                    setTimeout(() => {
                        btn.innerHTML = originalContent;
                        btn.disabled = false;
                    }, 2500);
                }
            } catch (err) {
                console.error('Auto design image capture failed:', err);
                if (btn) {
                    btn.innerHTML = originalContent;
                    btn.disabled = false;
                }
            }
        }

        @if(empty($package->package_image) || session('auto_capture_design'))
        window.addEventListener('load', () => {
            setTimeout(() => saveDesignImage(true), 600);
        });
        @endif
    </script>

</body>
</html>
