@extends('layout.master')

@section('title', 'Packages')

@section('content')
    <style>
        :root {
            --pk-maroon: #5B1222;
            --pk-maroon-dark: #430C18;
            --pk-gold: #C59A3F;
            --pk-gold-soft: #E5C878;
            --pk-cream: #FBF9F4;
            --pk-charcoal: #2D3134;
        }

        .pk-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 6px 2px 14px;
            margin-bottom: 16px;
            border-bottom: 1px solid #E4E6E0;
        }

        .pk-view-switch {
            display: inline-flex;
            background: #FFFFFF;
            border: 1px solid #D9DFD9;
            border-radius: 10px;
            padding: 3px;
            gap: 2px;
        }

        .pk-view-btn {
            border: none;
            background: transparent;
            color: #4D5E52;
            font-size: 12.5px;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 7px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            transition: all 0.18s ease;
        }

        .pk-view-btn.active {
            background: var(--pk-maroon);
            color: #FFFFFF;
        }

        /* ════ Brochure Flyer Card (Matches Official Global Hajj PDF) ════ */
        .pk-card {
            background: var(--pk-cream);
            border: 1.5px solid var(--pk-gold);
            border-radius: 14px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 100%;
            box-shadow: 0 6px 20px rgba(67, 12, 24, 0.08);
            transition: transform 0.24s ease, box-shadow 0.24s ease;
            position: relative;
        }

        .pk-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 32px rgba(67, 12, 24, 0.16);
        }

        .pk-card-corners::before,
        .pk-card-corners::after {
            content: '';
            position: absolute;
            top: -18px;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--pk-maroon);
            pointer-events: none;
            z-index: 1;
        }
        .pk-card-corners::before { left: -20px; }
        .pk-card-corners::after { right: -20px; }

        .pk-card-head {
            position: relative;
            z-index: 2;
            text-align: center;
            padding: 16px 18px 10px;
        }

        .pk-card-meta-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .pk-card-logo {
            height: 44px;
            width: auto;
            object-fit: contain;
            background: #FFFFFF;
            padding: 3px 6px;
            border-radius: 8px;
            border: 1px solid #EAE2CE;
        }

        .pk-est-badge {
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.7px;
            color: var(--pk-maroon);
            text-transform: uppercase;
        }

        .pk-year-tag {
            font-size: 12px;
            font-weight: 800;
            color: var(--pk-charcoal);
            letter-spacing: 0.8px;
            margin-bottom: 2px;
        }

        .pk-title {
            font-family: Georgia, 'Playfair Display', serif;
            font-size: 17px;
            font-weight: 800;
            color: var(--pk-maroon);
            text-transform: uppercase;
            line-height: 1.22;
            margin: 0 0 8px;
            letter-spacing: 0.2px;
        }

        .pk-duration-pill {
            display: inline-block;
            background: var(--pk-maroon);
            color: #FFFFFF;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.7px;
            text-transform: uppercase;
            padding: 4px 14px;
            border-radius: 999px;
            border: 1px solid var(--pk-gold);
        }

        /* Hotels Mini Split */
        .pk-hotels-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            border-top: 1px solid rgba(197, 154, 63, 0.35);
            border-bottom: 1px solid rgba(197, 154, 63, 0.35);
            background: rgba(255, 255, 255, 0.6);
            margin: 4px 14px 10px;
            border-radius: 8px;
        }

        .pk-hotel-col {
            padding: 9px 10px;
            text-align: center;
        }

        .pk-hotel-col:first-child {
            border-right: 1px solid rgba(197, 154, 63, 0.4);
        }

        .pk-hotel-lbl {
            font-size: 9.5px;
            font-weight: 800;
            letter-spacing: 0.6px;
            color: var(--pk-maroon);
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        .pk-hotel-name {
            font-size: 11px;
            font-weight: 700;
            color: #1F2326;
            line-height: 1.25;
            min-height: 27px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pk-stars {
            color: var(--pk-gold);
            font-size: 10px;
            letter-spacing: 1px;
            margin-top: 2px;
        }

        /* Charcoal Maktab Strip */
        .pk-maktab-bar {
            background: var(--pk-charcoal);
            color: #FFFFFF;
            margin: 0 14px;
            padding: 5px 12px;
            border-radius: 6px 6px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .pk-maktab-bar .zone-val {
            color: var(--pk-gold-soft);
        }

        /* Mini Pricing Matrix */
        .pk-price-table {
            width: calc(100% - 28px);
            margin: 0 14px 12px;
            border-collapse: collapse;
            background: #FFFFFF;
            font-size: 11px;
            border: 1px solid var(--pk-gold);
        }

        .pk-price-table th {
            background: var(--pk-maroon);
            color: #FFFFFF;
            font-size: 9.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 5px 4px;
            text-align: center;
            border: 1px solid var(--pk-maroon-dark);
        }

        .pk-price-table td {
            padding: 7px 4px;
            text-align: center;
            border: 1px solid rgba(197, 154, 63, 0.45);
            vertical-align: middle;
        }

        .pk-pkr {
            font-weight: 800;
            color: #1A1E21;
            font-size: 10.5px;
            display: block;
            font-variant-numeric: tabular-nums;
        }

        .pk-usd {
            font-size: 9.5px;
            color: var(--pk-maroon);
            font-weight: 700;
            display: block;
        }

        /* Footer Actions Strip */
        .pk-card-footer {
            margin-top: auto;
            background: var(--pk-charcoal);
            padding: 9px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .pk-btn-brochure {
            background: linear-gradient(135deg, #D9B45A, #C59A3F);
            color: #231808 !important;
            border: none;
            font-size: 11.5px;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 7px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: opacity 0.2s ease, transform 0.2s ease;
        }

        .pk-btn-brochure:hover {
            opacity: 0.94;
            transform: translateY(-1px);
        }

        .pk-icon-btn {
            width: 28px;
            height: 28px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: #FFFFFF;
            background: rgba(255, 255, 255, 0.08);
            text-decoration: none;
            cursor: pointer;
            transition: all 0.18s ease;
        }

        .pk-icon-btn:hover {
            background: #FFFFFF;
            color: var(--pk-maroon);
        }

        .pk-icon-btn.del:hover {
            background: #DC2626;
            border-color: #DC2626;
            color: #FFFFFF;
        }
    </style>

    <div class="content-page">
        <div class="content">
            <div class="container-fluid py-3">

                {{-- Page Toolbar --}}
                <div class="pk-toolbar">
                    <div>
                        <h4 class="fw-bold m-0" style="color:#5B1222;font-family:Georgia,'Playfair Display',serif;">
                            Hajj Packages
                        </h4>
                        <div class="text-muted small">
                            Global Hajj &amp; Umrah Services &bull; {{ $packages->total() }} packages in active season
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <div class="pk-view-switch">
                            <button type="button" class="pk-view-btn active" id="btnCardView" onclick="switchPkgView('cards')">
                                <i class="mdi mdi-view-grid-outline"></i> Flyers
                            </button>
                            <button type="button" class="pk-view-btn" id="btnTableView" onclick="switchPkgView('table')">
                                <i class="mdi mdi-table"></i> Table
                            </button>
                        </div>

                        @can('package_create')
                            <a href="{{ route('package.create') }}" class="btn btn-sm px-3 fw-bold"
                                style="background:#5B1222;color:#FFFFFF;border:1px solid #C59A3F;border-radius:9px;">
                                <i class="mdi mdi-plus-circle-outline me-1"></i> Add Package
                            </a>
                        @endcan
                        @can('package_trash_view')
                            <a href="{{ route('package.trash') }}" class="btn btn-danger btn-sm" style="border-radius:9px;">
                                <i class="mdi mdi-delete-outline"></i> Trash
                                <span class="badge bg-white text-danger ms-1">{{ $trashCount }}</span>
                            </a>
                        @endcan
                    </div>
                </div>

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-3">
                        <i class="mdi mdi-check-circle-outline me-1"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- ════ BROCHURE FLYER CARDS VIEW (Default — Matches PDF Design) ════ --}}
                <div id="pkgCardsView">
                    <div class="row g-3">
                        @forelse ($packages as $package)
                            @php
                                $accoms = $package->accommodations ?? collect();
                                $makkahAcc = $accoms->first(fn($a) => str_contains(strtolower($a->place ?? ''), 'makkah') || str_contains(strtolower($a->place ?? ''), 'azizi'));
                                $madinahAcc = $accoms->first(fn($a) => str_contains(strtolower($a->place ?? ''), 'madinah') || str_contains(strtolower($a->place ?? ''), 'medina'));
                                $makkahHotel = $makkahAcc?->package_a_hotel ?: ($makkahAcc?->package_b_hotel ?: 'To be announced');
                                $madinahHotel = $madinahAcc?->package_a_hotel ?: ($madinahAcc?->package_b_hotel ?: 'To be announced');
                                $makkahStars = $makkahAcc?->package_a_saudi_star_rating ?: '';
                                $madinahStars = $madinahAcc?->package_a_saudi_star_rating ?: '';

                                $durationText = $package->stay_duration
                                    ?: ($package->days ? $package->days . ' DAYS' : 'CUSTOM');
                                $pkgYear = $package->gregorian_year ?: ($package->year ?: '2027');
                                $pkgTitle = $package->package_title ?: ($package->name ?: 'HAJJ PACKAGE');
                                $maktabLabel = trim(($package->camp_category ?: $package->category ?: $package->maktab ?: 'CATEGORY A') . ' ' . ($package->camp_zone ?: $package->zone ?: ''));

                                // Pick primary available pricing set (Maktab A -> Maktab C -> Azizia)
                                if (($package->maktab_a_quad_pkr ?? 0) > 0 || ($package->maktab_a_triple_pkr ?? 0) > 0 || ($package->maktab_a_double_pkr ?? 0) > 0) {
                                    $qPkr = $package->maktab_a_quad_pkr; $qUsd = $package->maktab_a_quad_usd;
                                    $tPkr = $package->maktab_a_triple_pkr; $tUsd = $package->maktab_a_triple_usd;
                                    $dPkr = $package->maktab_a_double_pkr; $dUsd = $package->maktab_a_double_usd;
                                } elseif (($package->maktab_c_quad_pkr ?? 0) > 0 || ($package->maktab_c_triple_pkr ?? 0) > 0 || ($package->maktab_c_double_pkr ?? 0) > 0) {
                                    $qPkr = $package->maktab_c_quad_pkr; $qUsd = $package->maktab_c_quad_usd;
                                    $tPkr = $package->maktab_c_triple_pkr; $tUsd = $package->maktab_c_triple_usd;
                                    $dPkr = $package->maktab_c_double_pkr; $dUsd = $package->maktab_c_double_usd;
                                } else {
                                    $qPkr = $package->azizia_quad_pkr; $qUsd = $package->azizia_quad_usd;
                                    $tPkr = $package->azizia_triple_pkr; $tUsd = $package->azizia_triple_usd;
                                    $dPkr = $package->azizia_double_pkr; $dUsd = $package->azizia_double_usd;
                                }
                            @endphp
                            <div class="col-12 col-md-6 col-xl-4">
                                <div class="pk-card pk-card-corners">
                                    <div class="pk-card-head">
                                        <div class="pk-card-meta-row">
                                            <img src="{{ asset('assets/images/Global Hajj.png') }}" alt="Global Hajj" class="pk-card-logo">
                                            <span class="pk-est-badge">EST. 2004</span>
                                        </div>
                                        <div class="pk-year-tag">HAJJ {{ $pkgYear }}</div>
                                        <h5 class="pk-title">{{ $pkgTitle }}</h5>
                                        <span class="pk-duration-pill">DURATION: {{ strtoupper($durationText) }}</span>
                                    </div>

                                    <div class="pk-hotels-row">
                                        <div class="pk-hotel-col">
                                            <div class="pk-hotel-lbl">Makkah Hotel</div>
                                            <div class="pk-hotel-name">{{ $makkahHotel }}</div>
                                            @if ($makkahStars)
                                                <div class="pk-stars">{{ str_repeat('★', min(5, max(1, (int) $makkahStars))) }}</div>
                                            @endif
                                        </div>
                                        <div class="pk-hotel-col">
                                            <div class="pk-hotel-lbl">Madinah Hotel</div>
                                            <div class="pk-hotel-name">{{ $madinahHotel }}</div>
                                            @if ($madinahStars)
                                                <div class="pk-stars">{{ str_repeat('★', min(5, max(1, (int) $madinahStars))) }}</div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="pk-maktab-bar">
                                        <span>Maktab (Mina + Arafat)</span>
                                        <span class="zone-val">{{ strtoupper($maktabLabel) }}</span>
                                    </div>

                                    <table class="pk-price-table">
                                        <thead>
                                            <tr>
                                                <th>Quad Bed</th>
                                                <th>Triple Bed</th>
                                                <th>Double Bed</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <span class="pk-pkr">{{ $qPkr ? 'Rs. ' . number_format($qPkr) : '—' }}</span>
                                                    @if ($qUsd)<span class="pk-usd">${{ number_format($qUsd) }}</span>@endif
                                                </td>
                                                <td>
                                                    <span class="pk-pkr">{{ $tPkr ? 'Rs. ' . number_format($tPkr) : '—' }}</span>
                                                    @if ($tUsd)<span class="pk-usd">${{ number_format($tUsd) }}</span>@endif
                                                </td>
                                                <td>
                                                    <span class="pk-pkr">{{ $dPkr ? 'Rs. ' . number_format($dPkr) : '—' }}</span>
                                                    @if ($dUsd)<span class="pk-usd">${{ number_format($dUsd) }}</span>@endif
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    <div class="pk-card-footer">
                                        @can('package_show')
                                            <a href="{{ route('package.show', $package->id) }}" class="pk-btn-brochure">
                                                <i class="mdi mdi-file-document-outline"></i> View Flyer
                                            </a>
                                        @else
                                            <span></span>
                                        @endcan

                                        <div class="d-flex align-items-center gap-1">
                                            @can('package_edit')
                                                <a href="{{ route('package.edit', $package->id) }}" class="pk-icon-btn" title="Edit">
                                                    <i class="mdi mdi-pencil"></i>
                                                </a>
                                            @endcan
                                            @can('package_trash')
                                                <form action="{{ route('package.delete', $package->id) }}" method="POST"
                                                    onsubmit="return confirm('Move this package to trash?')" class="m-0">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="pk-icon-btn del" title="Delete">
                                                        <i class="mdi mdi-delete"></i>
                                                    </button>
                                                </form>
                                            @endcan
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="card border-0 rounded-4 shadow-sm text-center py-5" style="background:#FBF9F4;border:1.5px dashed #C59A3F !important;">
                                    <i class="mdi mdi-package-variant-closed fs-1 mb-2" style="color:#5B1222;"></i>
                                    <h5 class="fw-bold mb-1" style="color:#5B1222;">No Packages Added Yet</h5>
                                    <p class="text-muted small mb-3">Create your first Hajj package flyer matching the official Global Hajj brochure style.</p>
                                    @can('package_create')
                                        <a href="{{ route('package.create') }}" class="btn btn-sm px-4 fw-bold"
                                            style="background:#5B1222;color:#FFFFFF;border:1px solid #C59A3F;border-radius:9px;">
                                            <i class="mdi mdi-plus me-1"></i> Create First Package
                                        </a>
                                    @endcan
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- ════ CLASSIC TABLE VIEW (Toggle) ════ --}}
                <div id="pkgTableView" class="d-none">
                    <div class="card border-0 rounded-4 shadow-sm">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="datatable" class="table table-bordered dt-responsive nowrap align-middle">
                                    <thead style="background:#5B1222;color:#FFFFFF;">
                                        <tr>
                                            <th>#</th>
                                            <th>Package Name</th>
                                            <th>Code</th>
                                            <th>Maktab</th>
                                            <th>Days</th>
                                            <th>Created At</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($packages as $package)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    <strong>{{ $package->package_title ? $package->package_title . ($package->name ? ' - ' . $package->name : '') : $package->name }}</strong>
                                                </td>
                                                <td>{{ $package->code }}</td>
                                                <td>{{ $package->maktab ?: $package->camp_category }}</td>
                                                <td>{{ $package->stay_duration ?: $package->days }}</td>
                                                <td>{{ $package->created_at->format('d M, Y') }}</td>
                                                <td>
                                                    <div class="d-flex gap-1">
                                                        @can('package_show')
                                                            <a href="{{ route('package.show', $package->id) }}" class="btn btn-sm btn-outline-primary" title="View Flyer">
                                                                <i class="mdi mdi-eye"></i>
                                                            </a>
                                                        @endcan
                                                        @can('package_edit')
                                                            <a href="{{ route('package.edit', $package->id) }}" class="btn btn-sm btn-outline-success" title="Edit">
                                                                <i class="mdi mdi-pencil"></i>
                                                            </a>
                                                        @endcan
                                                        @can('package_trash')
                                                            <form action="{{ route('package.delete', $package->id) }}" method="POST" onsubmit="return confirm('Move to trash?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button class="btn btn-sm btn-outline-danger" title="Delete">
                                                                    <i class="mdi mdi-delete"></i>
                                                                </button>
                                                            </form>
                                                        @endcan
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-3">
                    {{ $packages->links() }}
                </div>

            </div>
        </div>
    </div>

    <script>
        function switchPkgView(mode) {
            const cards = document.getElementById('pkgCardsView');
            const table = document.getElementById('pkgTableView');
            const btnC = document.getElementById('btnCardView');
            const btnT = document.getElementById('btnTableView');
            if (mode === 'table') {
                cards.classList.add('d-none');
                table.classList.remove('d-none');
                btnC.classList.remove('active');
                btnT.classList.add('active');
            } else {
                table.classList.add('d-none');
                cards.classList.remove('d-none');
                btnT.classList.remove('active');
                btnC.classList.add('active');
            }
        }
    </script>
@endsection
