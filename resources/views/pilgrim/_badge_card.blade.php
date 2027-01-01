@php
    $hajjId = \App\Models\BookingPerson::formatHajjId($person->hajj_id) ?? ('GH27' . str_pad($person->id, 3, '0', STR_PAD_LEFT));
    $hbNumber = \App\Models\BookingPerson::formatHbNumber($person->hb_number) ?? 'HB0001';
    $epassUrl = url('/pilgrim/e-pass/' . $person->id);
    $qrCodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=' . urlencode($epassUrl);

    $pilgrimPhoto = null;
    if (!empty($person->photo) && file_exists(public_path($person->photo))) {
        $pilgrimPhoto = asset($person->photo);
    } elseif (!empty($person->passport_image) && file_exists(public_path($person->passport_image))) {
        $pilgrimPhoto = asset($person->passport_image);
    }

    $genderRaw = ucfirst(strtolower(trim((string) ($person->gender ?: 'Male'))));
    $isFemale = strtolower($genderRaw) === 'female';
    $bloodGroup = !empty($person->blood_group) ? strtoupper(trim((string) $person->blood_group)) : null;

    $allocs = $person->relationLoaded('roomAllocations') ? $person->roomAllocations : collect();
    $resolveStageRoom = function (string $locKey, $bookingHotel) use ($allocs, $person): array {
        $alloc = $allocs->first(function ($ra) use ($locKey) {
            return strtolower(trim((string) ($ra->location ?? ''))) === $locKey;
        });
        $hotelName = $alloc?->hotel_name ?: ($bookingHotel?->hotel_name ?? null);
        $rawRoom = $alloc?->room_number ?: ($bookingHotel?->room_number ?? null);

        if (empty($rawRoom) && strtolower(trim((string) ($person->location ?? ''))) === $locKey) {
            $rawRoom = $person->room_number;
        }

        $cleanRoom = trim((string) ($rawRoom ?? ''));
        $isPending = empty($cleanRoom) || in_array(strtoupper($cleanRoom), ['PENDING', 'UNASSIGNED', '—', '-'], true);

        return [
            'hotel' => $hotelName,
            'room' => $isPending ? 'PENDING' : $cleanRoom,
            'is_pending' => $isPending,
        ];
    };

    $makkahInfo = $makkahHotel ? $resolveStageRoom('makkah', $makkahHotel) : null;
    $aziziaInfo = $aziziaHotel ? $resolveStageRoom('azizia', $aziziaHotel) : null;
    $madinahInfo = $madinahHotel ? $resolveStageRoom('madinah', $madinahHotel) : null;

    $voucherNo = $booking->voucher_number ?? $booking->id;

    $brandCompany = $booking->company ?? null;
    $brandLogo = asset('assets/images/Global Hajj.png');
    if ($brandCompany && !empty($brandCompany->company_logo)) {
        if (file_exists(public_path($brandCompany->company_logo))) {
            $brandLogo = asset($brandCompany->company_logo);
        } elseif (file_exists(public_path('storage/' . $brandCompany->company_logo))) {
            $brandLogo = asset('storage/' . $brandCompany->company_logo);
        }
    }

    $regParts = [];
    if (!empty($brandCompany?->mohra_enrollment_no)) {
        $regParts[] = 'MOHRA #' . $brandCompany->mohra_enrollment_no;
    }
    if (!empty($brandCompany?->dts_no)) {
        $regParts[] = 'DTS #' . $brandCompany->dts_no;
    }
    if (!empty($brandCompany?->munazzam_no)) {
        $regParts[] = 'MUNAZZAM #' . $brandCompany->munazzam_no;
    }
    if (!empty($brandCompany?->iata_no)) {
        $regParts[] = 'IATA #' . $brandCompany->iata_no;
    }
    $brandRegLine = !empty($regParts)
        ? implode(' · ', $regParts)
        : 'OFFICIAL PILGRIM IDENTITY PASS';

    $hijriYear = $booking->package?->hijri_year ?: '1448';

    $stays = [];
    if ($makkahInfo) $stays[] = ['label' => 'MAKKAH', 'class' => 'stay-loc-makkah', 'dot' => 'dot-makkah', 'info' => $makkahInfo];
    if ($aziziaInfo) $stays[] = ['label' => 'AZIZIA', 'class' => 'stay-loc-azizia', 'dot' => 'dot-azizia', 'info' => $aziziaInfo];
    if ($madinahInfo) $stays[] = ['label' => 'MADINAH', 'class' => 'stay-loc-madinah', 'dot' => 'dot-madinah', 'info' => $madinahInfo];
@endphp

<div class="badge-card" @if(!empty($cardId)) id="{{ $cardId }}" @endif>
    <!-- Print- & PDF-safe full-bleed background artwork layer -->
    <img src="{{ asset('assets/images/hajj_card_bg.jpg') }}" alt="" aria-hidden="true" class="card-bg-art">

    <!-- Subtle inner hairline gold foil trim -->
    <div class="card-foil-trim"></div>

    <!-- Animated holographic foil sheen (screen only, ignored in PDF/print) -->
    <div class="card-shimmer" data-html2canvas-ignore="true" aria-hidden="true"></div>
    <div class="card-gloss" data-html2canvas-ignore="true" aria-hidden="true"></div>

    <!-- Top Lanyard Hole -->
    <div class="lanyard-hole-collar">
        <div class="lanyard-hole-guide"></div>
    </div>

    <!-- ══ Transparent Hero Header Over Real Emerald Arabesque Art ══ -->
    <header class="art-hero">
        <div class="hero-mission">
            <span class="mission-line"></span>
            <span>◆ PAKISTAN HAJJ MISSION ◆</span>
            <span class="mission-line"></span>
        </div>

        <div class="hero-logo-crest">
            <img src="{{ $brandLogo }}" alt="{{ $appName }}" class="hero-logo-img" onerror="this.onerror=null;this.src='{{ asset('assets/images/Global Hajj.png') }}';">
        </div>

        <div class="hero-brand-title">{{ $appName }}</div>
        <div class="hero-card-pill">
            <span class="pill-gem">◆</span>
            <span>HAJJ ID CARD · {{ $packageYear }} / {{ $hijriYear }}H</span>
            <span class="pill-gem">◆</span>
        </div>
    </header>

    <!-- ══ Arched Mihrab Portrait Frame Sitting on Gold Foil Wave ══ -->
    <div class="portrait-stage">
        <div class="portrait-arch-wrap">
            @if($pilgrimPhoto)
                <img src="{{ $pilgrimPhoto }}" alt="{{ $person->full_name }}" class="portrait-arch-img">
            @else
                <div class="portrait-arch-img portrait-initial">
                    {{ strtoupper(substr($person->full_name, 0, 1) ?: 'P') }}
                </div>
            @endif
            <div class="portrait-verified" title="Verified Pilgrim">
                <i class="mdi mdi-check"></i>
            </div>
        </div>
    </div>

    <!-- ══ Card Body Floating Over Pearl Marble & Kaaba / Nabawi Watercolor ══ -->
    <div class="badge-body">
        <!-- Pilgrim Identity -->
        <div class="identity-block">
            <div class="pax-name" title="{{ $person->full_name }}">{{ $person->full_name }}</div>
            @if($person->father_name)
                <div class="pax-parent" title="{{ $person->father_name }}">
                    {{ $isFemale ? 'D/O · W/O' : 'S/O' }} {{ $person->father_name }}
                </div>
            @endif
            <div class="gold-ornament">
                <span></span><i class="mdi mdi-rhombus"></i><span></span>
            </div>
            <div class="id-strip">
                <span class="id-chip id-chip-primary">{{ $hajjId }}</span>
                <span class="id-chip id-chip-gold">{{ $hbNumber }}</span>
                <span class="id-chip id-chip-soft">{{ $packageYear }}</span>
            </div>
        </div>

        <!-- Frosted Credential Grid -->
        <div class="info-grid {{ $bloodGroup ? 'info-grid-4' : 'info-grid-3' }}">
            <div class="info-cell">
                <span class="info-label">Passport</span>
                <span class="info-value">{{ $person->passport_number ?? ($booking->passport_number ?? '—') }}</span>
            </div>
            <div class="info-cell">
                <span class="info-label">Gender</span>
                <span class="info-value">{{ $genderRaw }}</span>
            </div>
            <div class="info-cell">
                <span class="info-label">Origin</span>
                <span class="info-value">{{ $person->city ?? 'Pakistan' }}</span>
            </div>
            @if($bloodGroup)
                <div class="info-cell info-cell-blood">
                    <span class="info-label">Blood</span>
                    <span class="info-value">{{ $bloodGroup }}</span>
                </div>
            @endif
        </div>

        <!-- Translucent Accommodation Card -->
        <div class="stay-card">
            <div class="stay-card-head">
                <span class="stay-head-title"><i class="mdi mdi-mosque"></i> Accommodation</span>
                <span class="stay-head-camp">{{ $booking->camp ? strtoupper($booking->camp) : 'KSA STAY' }}</span>
            </div>
            <div class="stay-list">
                @if(count($stays) > 0)
                    @foreach($stays as $st)
                        <div class="stay-item">
                            <span class="stay-dot {{ $st['dot'] }}"></span>
                            <span class="stay-loc {{ $st['class'] }}">{{ $st['label'] }}</span>
                            <span class="stay-hotel" title="{{ $st['info']['hotel'] }}">{{ $st['info']['hotel'] ?? 'Designated Hotel' }}</span>
                            <span class="{{ $st['info']['is_pending'] ? 'stay-rm-pending' : 'stay-rm' }}">
                                {{ $st['info']['is_pending'] ? 'PENDING' : 'Rm ' . $st['info']['room'] }}
                            </span>
                        </div>
                    @endforeach
                @else
                    <div class="stay-item stay-item-empty">
                        Accommodation &amp; room details available via Live E-Pass
                    </div>
                @endif
            </div>
        </div>

        <!-- Frosted QR + Emergency Dock -->
        <div class="qr-strip">
            <div class="qr-corners">
                <span class="qr-c tl"></span><span class="qr-c tr"></span>
                <span class="qr-c bl"></span><span class="qr-c br"></span>
                <img src="{{ $qrCodeUrl }}" alt="Scan Live Pass" class="qr-img" crossorigin="anonymous">
            </div>
            <div class="qr-info">
                <div class="qr-title">Scan Live E-Pass</div>
                <div class="qr-desc">Flights · Hotel Maps · Support</div>
                <span class="qr-verified">
                    <i class="mdi mdi-shield-check"></i> Verified Pilgrim
                </span>
            </div>
            <div class="qr-helpline">
                <span class="help-badge"><span class="help-pulse" data-html2canvas-ignore="true"></span>SOS</span>
                <span class="help-num">{{ $saudiHelpline }}</span>
                <span class="help-sub">KSA 24/7</span>
            </div>
        </div>
    </div>

    <!-- Footer Text Aligned Over Artwork Bottom Emerald Bar -->
    <div class="art-footer">
        <span>VOUCHER <strong>#{{ $voucherNo }}</strong></span>
        <span class="footer-dot">◆</span>
        <span>{{ $brandRegLine }}</span>
    </div>
</div>
