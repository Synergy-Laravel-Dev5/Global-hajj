@extends('layout.master')

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap');

        :root {
            --gold: #D4A017;
            --gold-light: #EAC14B;
            --gold-subtle: #FBF6E6;
            --emerald: #0B5D22;
            --emerald-light: #118032;
            --emerald-subtle: #EAF6EE;
            --navy: #063B14;
            --navy-light: #0B5D22;
            --cream: #FAF8F3;
            --text-dark: #122116;
            --text-muted: #5C6B60;
            --border: #E5E3DA;
            --card-shadow: 0 2px 14px rgba(6, 59, 20, .06);
            --card-shadow-hover: 0 10px 28px rgba(6, 59, 20, .12);

            /* Dynamic accent based on package */
            --accent: {{ $package === 'hajj' ? '#D4A017' : '#0B5D22' }};
            --accent-light: {{ $package === 'hajj' ? '#EAC14B' : '#118032' }};
            --accent-subtle: {{ $package === 'hajj' ? '#FBF6E6' : '#EAF6EE' }};
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--cream) !important;
        }

        .page-title-font {
            font-family: 'Playfair Display', serif;
            color: var(--navy);
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.3px;
        }

        .page-subtitle {
            font-size: 13px;
            color: var(--text-muted);
            font-weight: 400;
        }

        /* ── Package Toggle Tabs ── */
        .pkg-tabs {
            display: inline-flex;
            background: #F0EBE0;
            border-radius: 12px;
            padding: 4px;
            gap: 4px;
        }

        .pkg-tab {
            padding: 6px 18px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            color: var(--text-muted);
            transition: all .2s ease;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .pkg-tab.active-hajj {
            background: linear-gradient(135deg, var(--gold), var(--gold-light));
            color: #fff;
            box-shadow: 0 2px 8px rgba(201, 168, 76, .35);
        }

        .pkg-tab.active-umrah {
            background: linear-gradient(135deg, var(--emerald), #4CAF82);
            color: #fff;
            box-shadow: 0 2px 8px rgba(26, 107, 74, .30);
        }

        /* ── Year Dropdown ── */
        .year-select {
            font-size: 13px;
            font-weight: 600;
            color: var(--navy);
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 6px 14px;
            cursor: pointer;
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24'%3E%3Cpath fill='%236B7280' d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            padding-right: 30px;
            outline: none;
        }

        .year-select:focus {
            border-color: var(--accent);
        }

        /* ── Stat Cards ── */
        .stat-card {
            display: block;
            text-decoration: none;
            color: inherit;
            cursor: pointer;
            background: #fff;
            border-radius: 16px;
            border: 1px solid var(--border);
            box-shadow: var(--card-shadow);
            padding: 20px;
            transition: transform .25s ease, box-shadow .25s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            border-radius: 16px 16px 0 0;
        }

        .stat-card.gold::before {
            background: linear-gradient(90deg, var(--gold), var(--gold-light));
        }

        .stat-card.emerald::before {
            background: linear-gradient(90deg, var(--emerald), #4CAF82);
        }

        .stat-card.navy::before {
            background: linear-gradient(90deg, var(--navy), var(--navy-light));
        }

        .stat-card.teal::before {
            background: linear-gradient(90deg, #0D7A8A, #28C4D4);
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--card-shadow-hover);
        }

        .stat-icon-wrap {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .stat-icon-wrap.gold {
            background: linear-gradient(135deg, var(--gold), var(--gold-light));
        }

        .stat-icon-wrap.emerald {
            background: linear-gradient(135deg, var(--emerald), #4CAF82);
        }

        .stat-icon-wrap.navy {
            background: linear-gradient(135deg, var(--navy), var(--navy-light));
        }

        .stat-icon-wrap.teal {
            background: linear-gradient(135deg, #0D7A8A, #28C4D4);
        }

        .stat-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: 6px;
        }

        .stat-value {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            font-weight: 700;
            color: var(--text-dark);
            line-height: 1;
            margin-bottom: 8px;
        }

        .badge-trend {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            font-size: 12px;
            font-weight: 600;
            padding: 3px 8px;
            border-radius: 20px;
        }

        .badge-trend.up {
            background: #EDFBF4;
            color: #1A6B4A;
        }

        .badge-trend.down {
            background: #FEF0F0;
            color: #D94040;
        }

        /* ── Panel Cards ── */
        .panel-card {
            background: #fff;
            border-radius: 16px;
            border: 1px solid var(--border);
            box-shadow: var(--card-shadow);
        }

        .panel-card .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
        }

        .panel-card .panel-header h5 {
            font-family: 'Playfair Display', serif;
            font-size: 15px;
            font-weight: 600;
            color: var(--navy);
            margin: 0;
        }

        .panel-card .panel-body {
            padding: 18px 20px;
        }

        .panel-card .panel-body.p-0 {
            padding: 0;
        }

        /* ── Table ── */
        .bookings-table th {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .6px;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border) !important;
            padding: 10px 14px;
            background: #FAFAF8;
        }

        .bookings-table td {
            font-size: 13px;
            color: var(--text-dark);
            padding: 11px 14px;
            vertical-align: middle;
            border-bottom: 1px solid #F4F0E8 !important;
        }

        .bookings-table tr:last-child td {
            border-bottom: none !important;
        }

        .bookings-table tr:hover td {
            background: var(--gold-subtle);
        }

        .pkg-badge {
            font-size: 11px;
            font-weight: 600;
            padding: 3px 9px;
            border-radius: 20px;
            letter-spacing: .3px;
        }

        .pkg-badge.hajj {
            background: #FBF5E6;
            color: #9A6F1A;
            border: 1px solid #E8D4A0;
        }

        .pkg-badge.umrah {
            background: #E8F5EE;
            color: #1A6B4A;
            border: 1px solid #A8D5BC;
        }

        .pkg-badge.other {
            background: #EEF2FF;
            color: #3D5CCC;
            border: 1px solid #BCC8F5;
        }

        .status-dot {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-dot::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .status-dot.confirmed::before {
            background: #1A6B4A;
        }

        .status-dot.pending::before {
            background: #C9A84C;
        }

        .status-dot.cancelled::before {
            background: #D94040;
        }

        /* ── Booking-for tag (client / company) ── */
        .for-tag {
            display: inline-block;
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: .3px;
            padding: 1px 6px;
            border-radius: 8px;
            margin-left: 4px;
            vertical-align: middle;
        }

        .for-tag.company {
            background: #EEF2FF;
            color: #3D5CCC;
        }

        .for-tag.client {
            background: #FFF8E8;
            color: #9A6F1A;
        }

        /* ── Distribution Bars ── */
        .dest-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #F4F0E8;
        }

        .dest-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .dest-item:first-child {
            padding-top: 0;
        }

        .dest-flag {
            font-size: 20px;
            width: 32px;
            text-align: center;
        }

        .dest-bar-bg {
            flex: 1;
            height: 5px;
            background: #EDE8DC;
            border-radius: 4px;
            overflow: hidden;
        }

        .dest-bar-fill {
            height: 100%;
            border-radius: 4px;
            background: linear-gradient(90deg, var(--gold), var(--gold-light));
        }

        /* ── Quick Stats ── */
        .qs-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 0;
            border-bottom: 1px solid #F4F0E8;
        }

        .qs-row:first-child {
            padding-top: 0;
        }

        .qs-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .qs-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .qs-label {
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 500;
        }

        .qs-value {
            font-size: 14.5px;
            font-weight: 700;
            color: var(--text-dark);
            line-height: 1.1;
        }

        /* ── Animations ── */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .anim {
            animation: fadeUp .45s ease both;
        }

        .anim-1 {
            animation-delay: .05s;
        }

        .anim-2 {
            animation-delay: .10s;
        }

        .anim-3 {
            animation-delay: .15s;
        }

        .anim-4 {
            animation-delay: .20s;
        }

        .anim-9 {
            animation-delay: .45s;
        }
    </style>

    <div class="content-page">
        <div class="content">
            <div class="container-fluid">

                {{-- ════ Page Header (Global Hajj Branded Banner) ════ --}}
                <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-3 mt-2 p-3 rounded-4"
                    style="background:linear-gradient(135deg,#04280D 0%,#063B14 55%,#0B5D22 100%);border-bottom:3px solid #D4A017;box-shadow:0 8px 24px rgba(4,40,13,0.16);">

                    {{-- Logo + Title --}}
                    <div class="d-flex align-items-center gap-3 flex-grow-1">
                        <div style="background:#FFFFFF;padding:5px 10px;border-radius:12px;border:1.5px solid rgba(247,225,163,0.65);box-shadow:0 4px 12px rgba(0,0,0,0.2);flex-shrink:0;">
                            <img src="{{ asset('assets/images/Global Hajj.png') }}" alt="Global Hajj & Umrah Services"
                                style="height:44px;width:auto;object-fit:contain;display:block;">
                        </div>
                        <div>
                            <h4 class="page-title-font mb-0 text-white" style="letter-spacing:0.2px;">
                                Hajj Dashboard
                            </h4>
                            <p class="page-subtitle mb-0" style="color:#F7E1A3;opacity:0.9;">
                                Global Hajj &amp; Umrah Services &mdash; {{ $year }}
                            </p>
                        </div>
                    </div>

                    {{-- Quick Actions + Year + Date --}}
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        @can('booking_create')
                        <a href="{{ route('booking.create') }}" class="btn btn-sm px-3 py-2 fw-semibold"
                            style="background:linear-gradient(135deg,#EAC14B 0%,#C89615 100%);color:#04280D;border:none;border-radius:10px;font-size:12px;">
                            <i class="mdi mdi-plus-circle-outline me-1"></i> New Booking
                        </a>
                        @endcan

                        <form method="GET" action="{{ route('dashboard') }}" id="yearForm" class="m-0">
                            <input type="hidden" name="package" value="hajj">
                            <select name="year" class="year-select" onchange="document.getElementById('yearForm').submit()"
                                style="border-color:rgba(247,225,163,0.5);border-radius:10px;">
                                @foreach ($availableYears as $yr)
                                    <option value="{{ $yr }}" {{ $yr == $year ? 'selected' : '' }}>
                                        {{ $yr }}</option>
                                @endforeach
                            </select>
                        </form>

                        <span class="badge rounded-pill px-3 py-2"
                            style="background:rgba(255,255,255,0.12);color:#F7E1A3;border:1px solid rgba(247,225,163,0.38);font-size:12px;font-weight:600;">
                            <i class="mdi mdi-calendar-month me-1"></i> {{ now()->format('d M Y') }}
                        </span>
                    </div>
                </div>

                {{-- ════ ROW 1 — STAT CARDS ════ --}}
                <div class="row g-3 mb-3">

                    {{-- Total Users --}}
                    <div class="col-6 col-md-4 anim anim-1">
                        <a href="{{ route('user.index') }}" class="stat-card gold">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="stat-icon-wrap gold">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                        viewBox="0 0 24 24">
                                        <path fill="#fff"
                                            d="M12 4a4 4 0 0 1 4 4a4 4 0 0 1-4 4a4 4 0 0 1-4-4a4 4 0 0 1 4-4m0 10c4.42 0 8 1.79 8 4v2H4v-2c0-2.21 3.58-4 8-4" />
                                    </svg>
                                </div>
                                <p class="stat-label mb-0">Total Users</p>
                            </div>
                            <div class="stat-value">{{ number_format($totalUsers) }}</div>
                            <span class="badge-trend {{ $usersTrend >= 0 ? 'up' : 'down' }}">
                                <i class="mdi mdi-trending-{{ $usersTrend >= 0 ? 'up' : 'down' }}"></i>
                                {{ abs($usersTrend) }}%
                            </span>
                            <span class="ms-2" style="font-size:11.5px;color:var(--text-muted);">Last 7 days</span>
                        </a>
                    </div>

                    {{-- Expenses PKR --}}
                    <div class="col-6 col-md-4 anim anim-2">
                        <a href="{{ route('expense.transaction.index') }}" class="stat-card emerald">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="stat-icon-wrap emerald">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                        viewBox="0 0 24 24">
                                        <path fill="#fff"
                                            d="M5 3h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2m7 3a1 1 0 0 0-1 1v.27A3 3 0 0 0 9 10a3 3 0 0 0 3 3a1 1 0 0 1 0 2a1 1 0 0 1-1-1H9a3 3 0 0 0 2 2.72V17a1 1 0 0 0 2 0v-.27A3 3 0 0 0 15 14a3 3 0 0 0-3-3a1 1 0 0 1 0-2a1 1 0 0 1 1 1h2a3 3 0 0 0-2-2.72V6a1 1 0 0 0-1-1z" />
                                    </svg>
                                </div>
                                <p class="stat-label mb-0">Expenses (PKR)</p>
                            </div>
                            <div class="stat-value">{{ number_format($totalExpensesPkr) }}</div>
                            <span class="badge-trend {{ $expensesTrend >= 0 ? 'up' : 'down' }}">
                                <i class="mdi mdi-trending-{{ $expensesTrend >= 0 ? 'up' : 'down' }}"></i>
                                {{ abs($expensesTrend) }}%
                            </span>
                            <span class="ms-2" style="font-size:11.5px;color:var(--text-muted);">Last 7 days</span>
                        </a>
                    </div>

                    {{-- Expenses SAR --}}
                    <div class="col-6 col-md-4 anim anim-3">
                        <a href="{{ route('expense.transaction.index') }}" class="stat-card" style="border-color:var(--border);">
                            <div
                                style="position:absolute;top:0;left:0;right:0;height:3px;border-radius:16px 16px 0 0;background:linear-gradient(90deg,#B45309,#F59E0B);">
                            </div>
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="stat-icon-wrap" style="background:linear-gradient(135deg,#B45309,#F59E0B);">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                        viewBox="0 0 24 24">
                                        <path fill="#fff"
                                            d="M5 3h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2m7 3a1 1 0 0 0-1 1v.27A3 3 0 0 0 9 10a3 3 0 0 0 3 3a1 1 0 0 1 0 2a1 1 0 0 1-1-1H9a3 3 0 0 0 2 2.72V17a1 1 0 0 0 2 0v-.27A3 3 0 0 0 15 14a3 3 0 0 0-3-3a1 1 0 0 1 0-2a1 1 0 0 1 1 1h2a3 3 0 0 0-2-2.72V6a1 1 0 0 0-1-1z" />
                                    </svg>
                                </div>
                                <p class="stat-label mb-0">Expenses (SAR)</p>
                            </div>
                            {{-- SAR amount bada --}}
                            <div class="stat-value">
                                <span style="font-size:18px;font-weight:600;">{{ number_format($totalExpensesSar) }} SAR ≈
                                    {{ number_format($totalExpensesSarInPkr) }} PKR</span>
                            </div>
                            {{-- PKR equivalent chota --}}
                            {{-- <div style="font-size:12.5px;font-weight:600;color:#B45309;margin-bottom:6px;">
                            </div> --}}
                            <span class="badge-trend {{ $expensesTrend >= 0 ? 'up' : 'down' }}">
                                <i class="mdi mdi-trending-{{ $expensesTrend >= 0 ? 'up' : 'down' }}"></i>
                                {{ abs($expensesTrend) }}%
                            </span>
                            <span class="ms-2" style="font-size:11.5px;color:var(--text-muted);">Last 7 days</span>
                        </a>
                    </div>

                </div>
                {{-- End Row 1 --}}

                {{-- ════ ROW 2 — BOOKINGS + REVENUE + RECEIVED + PROFIT ════ --}}
                <div class="row g-3 mb-3">

                    {{-- Total Bookings --}}
                    <div class="col-6 col-md-3 anim anim-1">
                        <a href="{{ route('booking.index') }}" class="stat-card navy">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="stat-icon-wrap navy">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                        viewBox="0 0 24 24">
                                        <path fill="#fff"
                                            d="M19 4h-1V2h-2v2H8V2H6v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2m0 16H5V10h14zm0-12H5V6h14z" />
                                    </svg>
                                </div>
                                <p class="stat-label mb-0">{{ ucfirst($package) }} Bookings</p>
                            </div>
                            <div class="stat-value d-flex align-items-baseline gap-2">
                                <span>{{ number_format($totalBookings) }}</span>
                                <span class="badge fw-bold px-2 py-1" style="background:#063B14;color:#F7E1A3;font-size:12px;letter-spacing:0.4px;border:1px solid rgba(212,160,23,0.45);" title="Total Pilgrims (Pax)">
                                    <i class="mdi mdi-account-group me-1"></i>{{ number_format($totalPax ?? 0) }} Pax
                                </span>
                            </div>
                            <span class="badge-trend {{ $bookingsTrend >= 0 ? 'up' : 'down' }}">
                                <i class="mdi mdi-trending-{{ $bookingsTrend >= 0 ? 'up' : 'down' }}"></i>
                                {{ abs($bookingsTrend) }}%
                            </span>
                            <span class="ms-2" style="font-size:11.5px;color:var(--text-muted);">Last 7 days</span>
                        </a>
                    </div>

                    {{-- Total Revenue --}}
                    <div class="col-6 col-md-3 anim anim-2">
                        <a href="{{ route('booking.index') }}" class="stat-card teal">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="stat-icon-wrap teal">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                        viewBox="0 0 24 24">
                                        <path fill="#fff"
                                            d="M7 15h2c0 1.08 1.37 2 3 2s3-.92 3-2c0-1.1-1.04-1.5-3.24-2.03C9.64 12.44 7 11.78 7 9c0-1.79 1.47-3.31 3.5-3.82V3h3v2.18C15.53 5.69 17 7.21 17 9h-2c0-1.08-1.37-2-3-2s-3 .92-3 2c0 1.1 1.04 1.5 3.24 2.03C14.36 11.56 17 12.22 17 15c0 1.79-1.47 3.31-3.5 3.82V21h-3v-2.18C8.47 18.31 7 16.79 7 15" />
                                    </svg>
                                </div>
                                <p class="stat-label mb-0">{{ ucfirst($package) }} Revenue</p>
                            </div>
                            <div class="stat-value">{{ number_format($totalRevenue) }}</div>
                            <span class="badge-trend {{ $revenueTrend >= 0 ? 'up' : 'down' }}">
                                <i class="mdi mdi-trending-{{ $revenueTrend >= 0 ? 'up' : 'down' }}"></i>
                                {{ abs($revenueTrend) }}%
                            </span>
                            <span class="ms-2" style="font-size:11.5px;color:var(--text-muted);">Last 7 days</span>
                        </a>
                    </div>

                    {{-- Total Received (Payments) --}}
                    <div class="col-6 col-md-3 anim anim-3">
                        <a href="{{ route('transaction.index') }}" class="stat-card" style="border-color:var(--border);">
                            <div
                                style="position:absolute;top:0;left:0;right:0;height:3px;border-radius:16px 16px 0 0;background:linear-gradient(90deg,#7C3AED,#A78BFA);">
                            </div>
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="stat-icon-wrap" style="background:linear-gradient(135deg,#7C3AED,#A78BFA);">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                        viewBox="0 0 24 24">
                                        <path fill="#fff"
                                            d="M20 4H4c-1.11 0-2 .89-2 2v12c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2m0 14H4v-6h16zm0-10H4V6h16z" />
                                    </svg>
                                </div>
                                <p class="stat-label mb-0">Total Received</p>
                            </div>
                            <div class="stat-value">{{ number_format($totalReceived) }}</div>
                            <span class="badge-trend {{ $receivedTrend >= 0 ? 'up' : 'down' }}">
                                <i class="mdi mdi-trending-{{ $receivedTrend >= 0 ? 'up' : 'down' }}"></i>
                                {{ abs($receivedTrend) }}%
                            </span>
                            <span class="ms-2" style="font-size:11.5px;color:var(--text-muted);">Last 7 days</span>
                        </a>
                    </div>

                    {{-- Profit / Loss --}}
                    <div class="col-6 col-md-3 anim anim-4">
                        <a href="{{ route('booking.index') }}" class="stat-card" style="border-color:var(--border);">
                            <div
                                style="position:absolute;top:0;left:0;right:0;height:3px;border-radius:16px 16px 0 0;background:{{ $isProfit ? 'linear-gradient(90deg,#1A6B4A,#4CAF82)' : 'linear-gradient(90deg,#D94040,#F87171)' }};">
                            </div>
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="stat-icon-wrap"
                                    style="background:{{ $isProfit ? 'linear-gradient(135deg,#1A6B4A,#4CAF82)' : 'linear-gradient(135deg,#D94040,#F87171)' }};">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                        viewBox="0 0 24 24">
                                        <path fill="#fff"
                                            d="{{ $isProfit ? 'M16 6l2.29 2.29-4.88 4.88-4-4L2 16.59 3.41 18l6-6 4 4 6.3-6.29L22 12V6z' : 'M16 18l2.29-2.29-4.88-4.88-4 4L2 7.41 3.41 6l6 6 4-4 6.3 6.29L22 12v6z' }}" />
                                    </svg>
                                </div>
                                <p class="stat-label mb-0">{{ $isProfit ? 'Net Profit' : 'Net Loss' }}</p>
                            </div>
                            <div class="stat-value" style="color:{{ $isProfit ? '#1A6B4A' : '#D94040' }};">
                                {{ $isProfit ? '' : '-' }}{{ number_format(abs($profit)) }}
                            </div>
                            <span class="badge-trend {{ $isProfit ? 'up' : 'down' }}">
                                <i class="mdi mdi-{{ $isProfit ? 'check-circle' : 'alert-circle' }}"></i>
                                {{ $isProfit ? 'Profit' : 'Loss' }}
                            </span>
                            <span class="ms-2" style="font-size:11.5px;color:var(--text-muted);">Revenue −
                                Expenses</span>
                        </a>
                    </div>

                </div>
                {{-- End Row 2 --}}

                {{-- ════ ROW 3 — CHART ════ --}}
                <div class="row g-3 mb-3">

                    {{-- Monthly Bar Chart --}}
                    <div class="col-12 anim anim-9">
                        <div class="panel-card">
                            <div class="panel-header">
                                <h5>{{ ucfirst($package) }} Bookings — {{ $year }}</h5>
                                <span style="font-size:12px;color:var(--text-muted);">Monthly breakdown</span>
                            </div>
                            <div class="panel-body">
                                <div id="bookings-chart" style="min-height:280px;"></div>
                            </div>
                        </div>
                    </div>

                </div>{{-- End Row 3 --}}

                {{-- ════ ROW 4 — TABLE + SIDE PANELS ════ --}}
                <div class="row g-3 mb-4">

                    {{-- Recent Bookings Table --}}
                    <div class="col-md-12 col-xl-8">
                        <div class="panel-card">
                            <div class="panel-header">
                                <h5>Recent {{ ucfirst($package) }} Bookings</h5>
                                <a href="{{ route('booking.index') }}"
                                    style="font-size:12.5px;font-weight:600;color:var(--gold);text-decoration:none;">
                                    View All <i class="mdi mdi-arrow-right"></i>
                                </a>
                            </div>
                            <div class="panel-body p-0">
                                <div class="table-responsive">
                                    <table class="table bookings-table mb-0">
                                        <thead>
                                            <tr>
                                                <th>Customer</th>
                                                <th>Package</th>
                                                <th>Pax</th>
                                                <th>Amount</th>
                                                <th>Balance</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($recentBookings as $booking)
                                                @php
                                                    // ── FIX: booking_for ke hisab se client ya company
                                                    // ka naam/email dikhao, warna company bookings
                                                    // mein "N/A" show hota tha ──
                                                    $isCompanyBooking = $booking->booking_for === 'company';

                                                    $clientName = $isCompanyBooking
                                                        ? optional($booking->company)->name ?? 'N/A'
                                                        : optional($booking->client)->name ?? 'N/A';

                                                    $clientEmail = $isCompanyBooking
                                                        ? optional($booking->company)->email ?? ''
                                                        : optional($booking->client)->email ?? '';

                                                    $words = explode(' ', trim($clientName));
                                                    $initials = strtoupper(
                                                        substr($words[0] ?? '', 0, 1) . substr($words[1] ?? '', 0, 1),
                                                    );
                                                    $gradMap = [
                                                        'hajj' => 'var(--gold), var(--gold-light)',
                                                        'umrah' => 'var(--emerald), #4CAF82',
                                                        'other' => '#3D5CCC, #6B7FF0',
                                                    ];
                                                    $grad =
                                                        $gradMap[$booking->package_type] ??
                                                        'var(--navy), var(--navy-light)';
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center gap-2">
                                                            <div
                                                                style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,{{ $grad }});display:flex;align-items:center;justify-content:center;font-weight:700;color:#fff;font-size:11px;flex-shrink:0;">
                                                                {{ $initials }}
                                                            </div>
                                                            <div>
                                                                <div style="font-weight:600;font-size:13px;">
                                                                    {{ $clientName }}
                                                                    @if ($isCompanyBooking)
                                                                        <span class="for-tag company">CO</span>
                                                                    @else
                                                                        <span class="for-tag client">CL</span>
                                                                    @endif
                                                                </div>
                                                                <div style="font-size:11.5px;color:var(--text-muted);">
                                                                    {{ $clientEmail }}</div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="pkg-badge {{ $booking->package_type }}">
                                                            {{ ucfirst($booking->package_type) }}
                                                        </span>
                                                    </td>
                                                    <td style="font-size:13px;">{{ $booking->no_of_pax ?? '—' }}</td>
                                                    <td style="font-weight:600;">
                                                        {{ number_format($booking->total_amount) }}</td>
                                                    <td>
                                                        @if (($booking->balance ?? 0) <= 0)
                                                            <span class="status-dot confirmed">Paid</span>
                                                        @else
                                                            <span style="font-size:12px;color:#D94040;font-weight:600;">
                                                                {{ number_format($booking->balance) }}
                                                            </span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center py-4"
                                                        style="color:var(--text-muted);font-size:13px;">
                                                        No {{ $package }} bookings found.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Side: Quick Stats --}}
                    <div class="col-md-12 col-xl-4">
                        <div class="panel-card">
                            <div class="panel-header">
                                <h5>Quick Stats — {{ ucfirst($package) }}</h5>
                            </div>
                            <div class="panel-body">
                                <div class="qs-row">
                                    <div class="qs-icon" style="background:#FBF5E6;">✈️</div>
                                    <div>
                                        <div class="qs-label">With Flight Charges</div>
                                        <div class="qs-value">{{ number_format($flightsThisMonth) }} this month</div>
                                    </div>
                                </div>
                                <div class="qs-row">
                                    <div class="qs-icon" style="background:#E8F5EE;">🏨</div>
                                    <div>
                                        <div class="qs-label">With Hotel Charges</div>
                                        <div class="qs-value">{{ number_format($hotelsThisMonth) }} this month</div>
                                    </div>
                                </div>
                                <div class="qs-row">
                                    <div class="qs-icon" style="background:#EEF2FF;">📄</div>
                                    <div>
                                        <div class="qs-label">With Visa Charges</div>
                                        <div class="qs-value">{{ number_format($visasApproved) }} total</div>
                                    </div>
                                </div>
                                <div class="qs-row">
                                    <div class="qs-icon" style="background:#FFF8E8;">👥</div>
                                    <div>
                                        <div class="qs-label">Total {{ ucfirst($package) }} Bookings</div>
                                        <div class="qs-value">{{ number_format($totalBookings) }} total ({{ number_format($totalPax ?? 0) }} Pax)</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 col-xl-12">
                        <div class="panel-card">
                            <div class="panel-header">
                                <h5>Agent wise Sales Report</h5>
                                <a href="{{ route('booking.index') }}"
                                    style="font-size:12.5px;font-weight:600;color:var(--gold);text-decoration:none;">
                                    View All <i class="mdi mdi-arrow-right"></i>
                                </a>
                            </div>
                            <div class="panel-body p-0">
                                <div class="table-responsive">
                                    <table class="table bookings-table mb-0">
                                        <thead>
                                            <tr>
                                                <th>Agent</th>
                                                <th>Hajj</th>
                                                <th>Umrah</th>
                                                <th>Other</th>
                                                <th>Total Bookings</th>
                                                <th>Total Sales</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="6" class="text-center py-4" style="color:var(--text-muted);font-size:13px;">
                                                    <i class="mdi mdi-chart-bar me-1" style="color:var(--gold);"></i>
                                                    Agent-wise sales data will appear here once bookings are assigned to agents.
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>{{-- End Row 4 --}}

            </div>{{-- container-fluid --}}
        </div>{{-- content --}}
    </div>
    {{-- content-page --}}

    {{-- ApexCharts --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const isHajj = '{{ $package }}' === 'hajj';
            const barColor = isHajj ? '#063B14' : '#0B5D22';
            const barLight = isHajj ? '#D4A017' : '#118032';

            new ApexCharts(document.querySelector("#bookings-chart"), {
                series: [{
                    name: '{{ ucfirst($package) }} Bookings',
                    data: {!! json_encode($monthlyData) !!}
                }],
                chart: {
                    type: 'bar',
                    height: 280,
                    toolbar: {
                        show: false
                    },
                    fontFamily: 'DM Sans, sans-serif'
                },
                plotOptions: {
                    bar: {
                        borderRadius: 6,
                        columnWidth: '48%'
                    }
                },
                colors: [barColor],
                fill: {
                    type: 'gradient',
                    gradient: {
                        shade: 'light',
                        type: 'vertical',
                        gradientToColors: [barLight],
                        stops: [0, 100]
                    }
                },
                dataLabels: {
                    enabled: false
                },
                xaxis: {
                    categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct',
                        'Nov', 'Dec'
                    ],
                    axisBorder: {
                        show: false
                    },
                    axisTicks: {
                        show: false
                    },
                    labels: {
                        style: {
                            colors: '#9CA3AF',
                            fontSize: '11px'
                        }
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: '#9CA3AF',
                            fontSize: '11px'
                        }
                    }
                },
                grid: {
                    borderColor: '#F4F0E8',
                    strokeDashArray: 4,
                    xaxis: {
                        lines: {
                            show: false
                        }
                    }
                },
                tooltip: {
                    theme: 'light',
                    style: {
                        fontFamily: 'DM Sans, sans-serif'
                    }
                }
            }).render();
        });
    </script>
@endsection
