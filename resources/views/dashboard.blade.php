@extends('layout.master')

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        :root {
            --gh-abyss: #031B09;
            --gh-deep: #04280D;
            --gh-green: #063B14;
            --gh-mid: #0B5D22;
            --gh-dome: #118032;
            --gh-soft: #EAF6EE;

            --gh-gold: #D4A017;
            --gh-gold-bright: #EAC14B;
            --gh-gold-pale: #F7E1A3;
            --gh-gold-subtle: #FBF6E6;

            --gh-canvas: #F8F7F2;
            --gh-surface: #FFFFFF;
            --gh-border: #E4E6E0;
            --gh-ink: #0F2315;
            --gh-muted: #5C6E61;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--gh-canvas) !important;
            color: var(--gh-ink);
        }

        /* ════ Clean Executive Page Header (No Heavy Duplicate Green Box!) ════ */
        .gh-page-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            padding: 4px 2px 14px;
            margin-bottom: 14px;
            border-bottom: 1px solid #E4E6E0;
        }

        .gh-page-title {
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -0.45px;
            color: var(--gh-green);
            line-height: 1.15;
            margin: 0;
        }

        .gh-page-meta {
            font-size: 12.5px;
            color: var(--gh-muted);
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 3px;
            flex-wrap: wrap;
        }

        .gh-season-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--gh-dome);
            box-shadow: 0 0 0 3px rgba(17, 128, 50, 0.16);
        }

        .gh-toolbar {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: nowrap;
        }

        .gh-year-select {
            height: 36px;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--gh-green);
            background: #FFFFFF;
            border: 1px solid #D5DDD6;
            border-radius: 9px;
            padding: 0 28px 0 11px;
            cursor: pointer;
            outline: none;
            transition: border-color 0.2s ease;
        }

        .gh-year-select:hover,
        .gh-year-select:focus {
            border-color: var(--gh-gold);
        }

        .gh-btn-primary {
            height: 36px;
            background: linear-gradient(135deg, var(--gh-deep) 0%, var(--gh-green) 58%, var(--gh-mid) 100%);
            color: #FFFFFF !important;
            border: 1px solid rgba(212, 160, 23, 0.45);
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 700;
            padding: 0 14px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            white-space: nowrap;
            box-shadow: 0 4px 12px rgba(6, 59, 20, 0.18);
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .gh-btn-primary i {
            color: var(--gh-gold-pale);
        }

        .gh-btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 7px 16px rgba(6, 59, 20, 0.26);
        }

        .gh-btn-outline {
            height: 36px;
            background: #FFFFFF;
            color: var(--gh-green) !important;
            border: 1px solid #D5DDD6;
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 600;
            padding: 0 13px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            white-space: nowrap;
            transition: all 0.18s ease;
        }

        .gh-btn-outline:hover {
            border-color: var(--gh-gold);
            background: var(--gh-gold-subtle);
            color: var(--gh-deep) !important;
        }

        .gh-date-chip {
            height: 36px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 0 12px;
            border-radius: 9px;
            background: var(--gh-gold-subtle);
            border: 1px solid #EBDCA8;
            color: #8A650B;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        @media (max-width: 768px) {
            .gh-toolbar {
                flex-wrap: wrap;
            }
        }

        /* ════ Executive KPI Cards ════ */
        .kpi-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
            text-decoration: none;
            color: inherit;
            background: var(--gh-surface);
            border: 1px solid var(--gh-border);
            border-radius: 14px;
            padding: 15px 18px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(6, 59, 20, 0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(6, 59, 20, 0.09);
            border-color: rgba(212, 160, 23, 0.55);
            color: inherit;
        }

        .kpi-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--gh-green);
            opacity: 0.9;
        }

        .kpi-card.is-gold::before { background: linear-gradient(90deg, var(--gh-gold), var(--gh-gold-bright)); }
        .kpi-card.is-emerald::before { background: linear-gradient(90deg, var(--gh-green), var(--gh-dome)); }
        .kpi-card.is-danger::before { background: linear-gradient(90deg, #DC2626, #F87171); }

        .kpi-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
        }

        .kpi-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: var(--gh-muted);
        }

        .kpi-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .kpi-icon.green { background: var(--gh-soft); color: var(--gh-green); }
        .kpi-icon.gold { background: var(--gh-gold-subtle); color: #9B710D; }
        .kpi-icon.solid { background: linear-gradient(135deg, var(--gh-deep), var(--gh-mid)); color: var(--gh-gold-pale); }
        .kpi-icon.red { background: #FEF2F2; color: #DC2626; }

        .kpi-num {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.6px;
            color: var(--gh-ink);
            line-height: 1.1;
            font-variant-numeric: tabular-nums;
            margin-bottom: 8px;
        }

        .kpi-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-size: 11.5px;
            color: var(--gh-muted);
        }

        .kpi-pill {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
        }

        .kpi-pill.up { background: #EAF6EE; color: var(--gh-dome); }
        .kpi-pill.down { background: #FEF2F2; color: #DC2626; }
        .kpi-pill.gold { background: var(--gh-gold-subtle); color: #9B710D; }

        /* Mini Operational Strip */
        .mini-stat {
            display: flex;
            align-items: center;
            gap: 12px;
            background: var(--gh-surface);
            border: 1px solid var(--gh-border);
            border-radius: 14px;
            padding: 13px 16px;
            text-decoration: none;
            color: inherit;
            transition: border-color 0.2s ease, transform 0.2s ease;
        }

        .mini-stat:hover {
            border-color: var(--gh-gold);
            transform: translateY(-2px);
            color: inherit;
        }

        .mini-stat-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .mini-stat-label {
            font-size: 11px;
            font-weight: 600;
            color: var(--gh-muted);
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .mini-stat-val {
            font-size: 16px;
            font-weight: 800;
            color: var(--gh-ink);
            font-variant-numeric: tabular-nums;
            line-height: 1.2;
        }

        /* ════ Modern Panel Cards ════ */
        .gh-panel {
            background: var(--gh-surface);
            border: 1px solid var(--gh-border);
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(6, 59, 20, 0.05);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .gh-panel-head {
            padding: 15px 20px;
            border-bottom: 1px solid #EEF0EB;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .gh-panel-title {
            font-size: 14.5px;
            font-weight: 700;
            color: var(--gh-green);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .gh-panel-title i {
            color: var(--gh-gold);
            font-size: 17px;
        }

        .gh-panel-sub {
            font-size: 11.5px;
            color: var(--gh-muted);
            font-weight: 500;
        }

        .gh-panel-body {
            padding: 18px 20px;
            flex: 1;
        }

        /* Legend chips */
        .chart-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--gh-ink);
        }

        .chart-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }

        /* Progress bars */
        .metric-bar-row {
            margin-bottom: 15px;
        }
        .metric-bar-row:last-child { margin-bottom: 0; }

        .metric-bar-top {
            display: flex;
            justify-content: space-between;
            font-size: 12.5px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .metric-track {
            height: 8px;
            border-radius: 999px;
            background: #EDF1ED;
            overflow: hidden;
        }

        .metric-fill {
            height: 100%;
            border-radius: 999px;
            transition: width 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        /* Modern Table */
        .gh-table th {
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: var(--gh-muted);
            background: #F7FAF8;
            border-bottom: 1px solid var(--gh-border) !important;
            padding: 11px 16px;
        }

        .gh-table td {
            font-size: 13px;
            padding: 12px 16px;
            vertical-align: middle;
            border-bottom: 1px solid #F1F3EE !important;
        }

        .gh-table tbody tr:hover td {
            background: #FBF9F2;
        }

        .gh-table tbody tr:last-child td {
            border-bottom: none !important;
        }

        .agent-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 11px 0;
            border-bottom: 1px solid #F1F3EE;
        }
        .agent-item:last-child { border-bottom: none; padding-bottom: 0; }
        .agent-item:first-child { padding-top: 0; }

        .agent-rank {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: var(--gh-gold-subtle);
            color: #9B710D;
            font-size: 12px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .agent-rank.top-1 {
            background: linear-gradient(135deg, var(--gh-gold-bright), var(--gh-gold));
            color: var(--gh-abyss);
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .gh-anim { animation: fadeUp 0.45s cubic-bezier(0.16, 1, 0.3, 1) both; }
        .d1 { animation-delay: 0.04s; }
        .d2 { animation-delay: 0.08s; }
        .d3 { animation-delay: 0.12s; }
        .d4 { animation-delay: 0.16s; }
        .d5 { animation-delay: 0.22s; }
    </style>

    <div class="content-page">
        <div class="content">
            <div class="container-fluid py-3">

                {{-- ════ CLEAN EXECUTIVE PAGE HEADER ════ --}}
                <div class="gh-page-head gh-anim d1">
                    <div>
                        <h4 class="gh-page-title">Dashboard Overview</h4>
                        <div class="gh-page-meta">
                            <span class="gh-season-dot" aria-hidden="true"></span>
                            <span>Active Season: <strong style="color:#063B14;">{{ $activeSeason?->name ?? "Season {$year}" }}</strong></span>
                            <span>&bull;</span>
                            <span>Year {{ $year }}</span>
                        </div>
                    </div>

                    <div class="gh-toolbar">
                        <form method="GET" action="{{ route('dashboard') }}" id="yearForm" class="m-0">
                            <input type="hidden" name="package" value="hajj">
                            <select name="year" class="gh-year-select" onchange="document.getElementById('yearForm').submit()" aria-label="Select Year">
                                @foreach ($availableYears as $yr)
                                    <option value="{{ $yr }}" {{ (int)$yr === (int)$year ? 'selected' : '' }}>
                                        {{ $yr }}
                                    </option>
                                @endforeach
                            </select>
                        </form>

                        @can('booking_create')
                        <a href="{{ route('booking.create') }}" class="gh-btn-primary">
                            <i class="mdi mdi-plus-circle-outline"></i> New Booking
                        </a>
                        @endcan

                        <span class="gh-date-chip d-none d-md-inline-flex">
                            <i class="mdi mdi-calendar-month"></i> {{ now()->format('d M Y') }}
                        </span>
                    </div>
                </div>

                {{-- ════ ROW 1 — PRIMARY EXECUTIVE KPIs ════ --}}
                <div class="row g-3 mb-3">
                    <div class="col-12 col-sm-6 col-xl-3 gh-anim d1">
                        <a href="{{ route('booking.index') }}" class="kpi-card is-emerald">
                            <div class="kpi-top">
                                <span class="kpi-label">Hajj Bookings</span>
                                <div class="kpi-icon solid"><i class="mdi mdi-calendar-check"></i></div>
                            </div>
                            <div class="kpi-num d-flex align-items-center gap-2 flex-wrap">
                                <span>{{ number_format($totalBookings) }}</span>
                                <span class="badge rounded-pill px-2 py-1" style="background:#EAF6EE;color:#063B14;border:1px solid #C6E4CE;font-size:11px;font-weight:700;">
                                    {{ number_format($totalPax) }}&nbsp;Pax
                                </span>
                            </div>
                            <div class="kpi-foot">
                                <span class="kpi-pill {{ $bookingsTrend >= 0 ? 'up' : 'down' }}">
                                    <i class="mdi mdi-trending-{{ $bookingsTrend >= 0 ? 'up' : 'down' }}"></i> {{ abs($bookingsTrend) }}%
                                </span>
                                <span>Avg {{ $avgPaxPerBooking }} pax / booking</span>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 col-sm-6 col-xl-3 gh-anim d2">
                        <a href="{{ route('booking.index') }}" class="kpi-card is-gold">
                            <div class="kpi-top">
                                <span class="kpi-label">Total Revenue</span>
                                <div class="kpi-icon gold"><i class="mdi mdi-cash-multiple"></i></div>
                            </div>
                            <div class="kpi-num">{{ number_format($totalRevenue) }}</div>
                            <div class="kpi-foot">
                                <span class="kpi-pill {{ $revenueTrend >= 0 ? 'up' : 'down' }}">
                                    <i class="mdi mdi-trending-{{ $revenueTrend >= 0 ? 'up' : 'down' }}"></i> {{ abs($revenueTrend) }}%
                                </span>
                                <span>Season {{ $year }} value</span>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 col-sm-6 col-xl-3 gh-anim d3">
                        <a href="{{ route('transaction.index') }}" class="kpi-card is-emerald">
                            <div class="kpi-top">
                                <span class="kpi-label">Payments Received</span>
                                <div class="kpi-icon green"><i class="mdi mdi-credit-card-check-outline"></i></div>
                            </div>
                            <div class="kpi-num">{{ number_format($totalReceived) }}</div>
                            <div class="kpi-foot">
                                <span class="kpi-pill gold">{{ $collectionRate }}% collected</span>
                                <span>Bal: {{ number_format($pendingBalance) }}</span>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 col-sm-6 col-xl-3 gh-anim d4">
                        <a href="{{ route('expense.transaction.index') }}" class="kpi-card {{ $isProfit ? 'is-emerald' : 'is-danger' }}">
                            <div class="kpi-top">
                                <span class="kpi-label">{{ $isProfit ? 'Net Profit' : 'Net Loss' }}</span>
                                <div class="kpi-icon {{ $isProfit ? 'green' : 'red' }}">
                                    <i class="mdi mdi-{{ $isProfit ? 'trending-up' : 'trending-down' }}"></i>
                                </div>
                            </div>
                            <div class="kpi-num" style="color:{{ $isProfit ? '#0B5D22' : '#DC2626' }};">
                                {{ $isProfit ? '' : '-' }}{{ number_format(abs($profit)) }}
                            </div>
                            <div class="kpi-foot">
                                <span class="kpi-pill {{ $isProfit ? 'up' : 'down' }}">{{ $profitMargin }}% margin</span>
                                <span>Revenue − Expenses</span>
                            </div>
                        </a>
                    </div>
                </div>

                {{-- ════ ROW 2 — COMPACT OPERATIONAL STRIP ════ --}}
                <div class="row g-3 mb-3 gh-anim d2">
                    <div class="col-12 col-md-4">
                        <a href="{{ route('expense.transaction.index') }}" class="mini-stat">
                            <div class="mini-stat-icon" style="background:#FEF3C7;color:#B45309;"><i class="mdi mdi-wallet-outline"></i></div>
                            <div>
                                <div class="mini-stat-label">Expenses (PKR)</div>
                                <div class="mini-stat-val">{{ number_format($totalExpensesPkr) }}</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-12 col-md-4">
                        <a href="{{ route('expense.transaction.index') }}" class="mini-stat">
                            <div class="mini-stat-icon" style="background:#FBF6E6;color:#9B710D;"><i class="mdi mdi-currency-usd"></i></div>
                            <div>
                                <div class="mini-stat-label">Expenses (SAR)</div>
                                <div class="mini-stat-val">{{ number_format($totalExpensesSar) }} SAR</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-12 col-md-4">
                        <a href="{{ route('client.index') }}" class="mini-stat">
                            <div class="mini-stat-icon" style="background:#EEF2F0;color:#0B5D22;"><i class="mdi mdi-account-group-outline"></i></div>
                            <div>
                                <div class="mini-stat-label">Clients / Leads</div>
                                <div class="mini-stat-val">{{ number_format($totalClients) }} <span class="text-muted fw-semibold" style="font-size:12px;">/ {{ number_format($totalLeads) }}</span></div>
                            </div>
                        </a>
                    </div>
                </div>

                {{-- ════ ROW 3 — NEW DUAL-SERIES AREA CHART + FINANCIAL DONUT ════ --}}
                <div class="row g-3 mb-3 gh-anim d3">
                    <div class="col-xl-8">
                        <div class="gh-panel">
                            <div class="gh-panel-head flex-wrap">
                                <div>
                                    <h5 class="gh-panel-title"><i class="mdi mdi-chart-areaspline"></i> Cashflow Overview — {{ $year }}</h5>
                                    <div class="gh-panel-sub">Monthly payments collected vs total expenses</div>
                                </div>
                                <div class="d-flex align-items-center gap-3">
                                    <span class="chart-chip"><span class="chart-dot" style="background:#0B5D22;"></span> Received</span>
                                    <span class="chart-chip"><span class="chart-dot" style="background:#D4A017;"></span> Expenses</span>
                                </div>
                            </div>
                            <div class="gh-panel-body">
                                <div id="cashflow-chart" style="min-height:290px;"></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4">
                        <div class="gh-panel">
                            <div class="gh-panel-head">
                                <div>
                                    <h5 class="gh-panel-title"><i class="mdi mdi-chart-donut"></i> Financial Mix</h5>
                                    <div class="gh-panel-sub">Received, pending &amp; expenses</div>
                                </div>
                            </div>
                            <div class="gh-panel-body d-flex flex-column justify-content-center">
                                <div id="finance-donut" style="min-height:245px;"></div>
                                <div class="row g-2 mt-1 text-center" style="font-size:11.5px;">
                                    <div class="col-4">
                                        <div class="p-2 rounded-3" style="background:#EAF6EE;">
                                            <div class="fw-bold" style="color:#0B5D22;">{{ number_format($totalReceived) }}</div>
                                            <div class="text-muted">Received</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="p-2 rounded-3" style="background:#FBF6E6;">
                                            <div class="fw-bold" style="color:#9B710D;">{{ number_format($pendingBalance) }}</div>
                                            <div class="text-muted">Pending</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="p-2 rounded-3" style="background:#FEF2F2;">
                                            <div class="fw-bold" style="color:#B91C1C;">{{ number_format($totalExpenses) }}</div>
                                            <div class="text-muted">Expenses</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ════ ROW 4 — BOOKINGS TREND + OPERATIONAL READINESS GAUGES ════ --}}
                <div class="row g-3 mb-3 gh-anim d4">
                    <div class="col-xl-7">
                        <div class="gh-panel">
                            <div class="gh-panel-head">
                                <div>
                                    <h5 class="gh-panel-title"><i class="mdi mdi-chart-bar"></i> Monthly Bookings Trend — {{ $year }}</h5>
                                    <div class="gh-panel-sub">Bookings volume across the active season</div>
                                </div>
                                <span class="badge rounded-pill px-3 py-1" style="background:#EAF6EE;color:#063B14;font-weight:700;">
                                    {{ number_format($totalBookings) }} Total
                                </span>
                            </div>
                            <div class="gh-panel-body">
                                <div id="bookings-trend-chart" style="min-height:250px;"></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-5">
                        <div class="gh-panel">
                            <div class="gh-panel-head">
                                <div>
                                    <h5 class="gh-panel-title"><i class="mdi mdi-shield-check-outline"></i> Season Readiness</h5>
                                    <div class="gh-panel-sub">Operations &amp; collection health</div>
                                </div>
                            </div>
                            <div class="gh-panel-body">
                                <div id="readiness-radial" style="min-height:165px;"></div>

                                @php
                                    $flightPct = $totalBookings > 0 ? min(100, round(($flightsTotal / $totalBookings) * 100)) : 0;
                                    $hotelPct = $totalBookings > 0 ? min(100, round(($hotelsTotal / $totalBookings) * 100)) : 0;
                                    $visaPct = $totalBookings > 0 ? min(100, round(($visasApproved / $totalBookings) * 100)) : 0;
                                @endphp

                                <div class="metric-bar-row">
                                    <div class="metric-bar-top">
                                        <span><i class="mdi mdi-airplane me-1" style="color:#0B5D22;"></i> Flights Assigned</span>
                                        <span style="color:#063B14;">{{ $flightsTotal }} / {{ $totalBookings }} ({{ $flightPct }}%)</span>
                                    </div>
                                    <div class="metric-track">
                                        <div class="metric-fill" style="width:{{ $flightPct }}%;background:linear-gradient(90deg,#063B14,#118032);"></div>
                                    </div>
                                </div>

                                <div class="metric-bar-row">
                                    <div class="metric-bar-top">
                                        <span><i class="mdi mdi-hotel me-1" style="color:#D4A017;"></i> Hotels Booked</span>
                                        <span style="color:#9B710D;">{{ $hotelsTotal }} / {{ $totalBookings }} ({{ $hotelPct }}%)</span>
                                    </div>
                                    <div class="metric-track">
                                        <div class="metric-fill" style="width:{{ $hotelPct }}%;background:linear-gradient(90deg,#C89615,#EAC14B);"></div>
                                    </div>
                                </div>

                                <div class="metric-bar-row">
                                    <div class="metric-bar-top">
                                        <span><i class="mdi mdi-passport me-1" style="color:#0B5D22;"></i> Visa Charges Applied</span>
                                        <span style="color:#063B14;">{{ $visasApproved }} / {{ $totalBookings }} ({{ $visaPct }}%)</span>
                                    </div>
                                    <div class="metric-track">
                                        <div class="metric-fill" style="width:{{ $visaPct }}%;background:linear-gradient(90deg,#0B5D22,#D4A017);"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ════ ROW 5 — RECENT BOOKINGS + REAL AGENT LEADERBOARD ════ --}}
                <div class="row g-3 mb-4 gh-anim d5">
                    <div class="col-xl-8">
                        <div class="gh-panel">
                            <div class="gh-panel-head">
                                <div>
                                    <h5 class="gh-panel-title"><i class="mdi mdi-clock-outline"></i> Recent Bookings</h5>
                                    <div class="gh-panel-sub">Latest activity in {{ $activeSeason?->name ?? $year }}</div>
                                </div>
                                <a href="{{ route('booking.index') }}" class="fw-bold text-decoration-none" style="font-size:12.5px;color:#0B5D22;">
                                    View All <i class="mdi mdi-arrow-right"></i>
                                </a>
                            </div>
                            <div class="gh-panel-body p-0">
                                <div class="table-responsive">
                                    <table class="table gh-table mb-0">
                                        <thead>
                                            <tr>
                                                <th>Customer</th>
                                                <th>Pax</th>
                                                <th>Total Amount</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($recentBookings as $booking)
                                                @php
                                                    $isCompany = $booking->booking_for === 'company';
                                                    $name = $isCompany
                                                        ? (optional($booking->company)->company_name ?? optional($booking->company)->name ?? 'Company')
                                                        : (optional($booking->client)->name ?? 'Client');
                                                    $sub = $isCompany ? 'Company Booking' : (optional($booking->client)->phone ?? optional($booking->client)->email ?? '');
                                                    $parts = explode(' ', trim($name));
                                                    $initials = strtoupper(substr($parts[0] ?? 'P', 0, 1) . substr($parts[1] ?? '', 0, 1));
                                                    $bal = (float) ($booking->balance ?? 0);
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center gap-2">
                                                            <div style="width:34px;height:34px;border-radius:10px;background:{{ $isCompany ? 'linear-gradient(135deg,#04280D,#0B5D22)' : 'linear-gradient(135deg,#C89615,#EAC14B)' }};color:{{ $isCompany ? '#F7E1A3' : '#04280D' }};display:flex;align-items:center;justify-content:center;font-size:11.5px;font-weight:800;flex-shrink:0;">
                                                                {{ $initials }}
                                                            </div>
                                                            <div>
                                                                <div class="fw-bold" style="font-size:13px;">{{ $name }}</div>
                                                                <div class="text-muted" style="font-size:11px;">{{ $sub }}</div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="fw-semibold">{{ $booking->no_of_pax ?? '—' }}</td>
                                                    <td class="fw-bold" style="font-variant-numeric:tabular-nums;">{{ number_format($booking->total_amount) }}</td>
                                                    <td>
                                                        @if ($bal <= 0)
                                                            <span class="badge rounded-pill px-2 py-1" style="background:#EAF6EE;color:#0B5D22;font-size:11px;">Paid</span>
                                                        @else
                                                            <span class="badge rounded-pill px-2 py-1" style="background:#FEF2F2;color:#B91C1C;font-size:11px;">
                                                                Due {{ number_format($bal) }}
                                                            </span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center py-5 text-muted">
                                                        <i class="mdi mdi-calendar-blank-outline fs-24 d-block mb-1" style="color:#D4A017;"></i>
                                                        No bookings yet in <strong>{{ $activeSeason?->name ?? $year }}</strong>.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4">
                        <div class="gh-panel">
                            <div class="gh-panel-head">
                                <div>
                                    <h5 class="gh-panel-title"><i class="mdi mdi-trophy-outline"></i> Top Care-Of / Agents</h5>
                                    <div class="gh-panel-sub">Live season sales ranking</div>
                                </div>
                            </div>
                            <div class="gh-panel-body">
                                @forelse($topAgents as $idx => $agent)
                                    <div class="agent-item">
                                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                                            <span class="agent-rank {{ $idx === 0 ? 'top-1' : '' }}">{{ $idx + 1 }}</span>
                                            <div class="overflow-hidden">
                                                <div class="fw-bold text-truncate" style="font-size:13px;">{{ $agent->agent_name }}</div>
                                                <div class="text-muted" style="font-size:11px;">
                                                    {{ number_format($agent->total_bookings) }} bookings &bull; {{ number_format($agent->total_pax) }} pax
                                                </div>
                                            </div>
                                        </div>
                                        <div class="fw-bold text-end" style="font-size:13px;color:#063B14;font-variant-numeric:tabular-nums;">
                                            {{ number_format($agent->total_sales) }}
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-4 text-muted" style="font-size:12.5px;">
                                        <i class="mdi mdi-account-star-outline fs-24 d-block mb-1" style="color:#D4A017;"></i>
                                        Top agents will appear automatically once bookings are added.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- ════ APEXCHARTS SUITE ════ --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            const receivedSeries = {!! json_encode($monthlyReceived) !!};
            const expensesSeries = {!! json_encode($monthlyExpenses) !!};
            const bookingsSeries = {!! json_encode($monthlyData) !!};

            const totalReceived = {{ (float) $totalReceived }};
            const pendingBalance = {{ (float) $pendingBalance }};
            const totalExpenses = {{ (float) $totalExpenses }};
            const totalRevenue = {{ (float) $totalRevenue }};
            const collectionRate = {{ (float) $collectionRate }};

            // 1. Dual-Series Smooth Area Spline Chart (Cashflow)
            new ApexCharts(document.querySelector('#cashflow-chart'), {
                series: [
                    { name: 'Payments Received', data: receivedSeries },
                    { name: 'Expenses', data: expensesSeries }
                ],
                chart: {
                    type: 'area',
                    height: 290,
                    toolbar: { show: false },
                    fontFamily: 'Plus Jakarta Sans, sans-serif',
                    animations: { enabled: true, speed: 650 }
                },
                colors: ['#0B5D22', '#D4A017'],
                stroke: { curve: 'smooth', width: [2.8, 2.5] },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.34,
                        opacityTo: 0.03,
                        stops: [0, 95, 100]
                    }
                },
                dataLabels: { enabled: false },
                xaxis: {
                    categories: months,
                    axisBorder: { show: false },
                    axisTicks: { show: false },
                    labels: { style: { colors: '#6B7C70', fontSize: '11.5px', fontWeight: 600 } }
                },
                yaxis: {
                    min: 0,
                    forceNiceScale: true,
                    decimalsInFloat: 0,
                    labels: {
                        style: { colors: '#6B7C70', fontSize: '11px' },
                        formatter: val => val >= 1000000 ? (val / 1000000).toFixed(1) + 'M' : (val >= 1000 ? (val / 1000).toFixed(0) + 'k' : Math.round(val))
                    }
                },
                grid: { borderColor: '#EEF0EB', strokeDashArray: 4, xaxis: { lines: { show: false } } },
                legend: { show: false },
                tooltip: {
                    theme: 'dark',
                    y: { formatter: val => Number(val).toLocaleString() }
                }
            }).render();

            // 2. Financial Mix Donut Chart (clean muted ring when empty — no fake red/green slices)
            const hasFinanceData = (totalReceived + pendingBalance + totalExpenses) > 0;
            new ApexCharts(document.querySelector('#finance-donut'), {
                series: hasFinanceData ? [totalReceived, pendingBalance, totalExpenses] : [1],
                labels: hasFinanceData ? ['Received', 'Pending Balance', 'Expenses'] : ['No transactions yet'],
                chart: {
                    type: 'donut',
                    height: 235,
                    fontFamily: 'Plus Jakarta Sans, sans-serif'
                },
                colors: hasFinanceData ? ['#0B5D22', '#D4A017', '#DC2626'] : ['#E6EBE7'],
                stroke: { width: hasFinanceData ? 3 : 0, colors: ['#FFFFFF'] },
                dataLabels: { enabled: false },
                legend: { show: false },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '74%',
                            labels: {
                                show: true,
                                name: { fontSize: '11px', color: '#6B7C70', offsetY: -4 },
                                value: {
                                    fontSize: '18px',
                                    fontWeight: 800,
                                    color: '#063B14',
                                    offsetY: 4,
                                    formatter: () => totalRevenue.toLocaleString()
                                },
                                total: {
                                    show: true,
                                    label: hasFinanceData ? 'Total Revenue' : 'No Data Yet',
                                    color: '#6B7C70',
                                    fontSize: '11px',
                                    formatter: () => totalRevenue.toLocaleString()
                                }
                            }
                        }
                    }
                },
                tooltip: {
                    enabled: hasFinanceData,
                    y: { formatter: val => Number(val).toLocaleString() }
                }
            }).render();

            // 3. Monthly Bookings Column Chart with Emerald -> Gold Gradient
            new ApexCharts(document.querySelector('#bookings-trend-chart'), {
                series: [{ name: 'Bookings', data: bookingsSeries }],
                chart: {
                    type: 'bar',
                    height: 250,
                    toolbar: { show: false },
                    fontFamily: 'Plus Jakarta Sans, sans-serif'
                },
                plotOptions: {
                    bar: {
                        borderRadius: 8,
                        borderRadiusApplication: 'end',
                        columnWidth: '48%'
                    }
                },
                colors: ['#063B14'],
                fill: {
                    type: 'gradient',
                    gradient: {
                        shade: 'light',
                        type: 'vertical',
                        gradientToColors: ['#D4A017'],
                        stops: [0, 100]
                    }
                },
                dataLabels: { enabled: false },
                xaxis: {
                    categories: months,
                    axisBorder: { show: false },
                    axisTicks: { show: false },
                    labels: { style: { colors: '#6B7C70', fontSize: '11.5px', fontWeight: 600 } }
                },
                yaxis: {
                    labels: {
                        style: { colors: '#6B7C70', fontSize: '11px' },
                        formatter: val => Math.round(val)
                    }
                },
                grid: { borderColor: '#EEF0EB', strokeDashArray: 4, xaxis: { lines: { show: false } } },
                tooltip: { theme: 'dark' }
            }).render();

            // 4. Collection Rate Radial Gauge
            new ApexCharts(document.querySelector('#readiness-radial'), {
                series: [collectionRate],
                chart: {
                    type: 'radialBar',
                    height: 175,
                    offsetY: -8,
                    fontFamily: 'Plus Jakarta Sans, sans-serif'
                },
                plotOptions: {
                    radialBar: {
                        startAngle: -100,
                        endAngle: 100,
                        hollow: { size: '64%' },
                        track: { background: '#EDF1ED', strokeWidth: '100%' },
                        dataLabels: {
                            name: { fontSize: '11px', color: '#6B7C70', offsetY: -6 },
                            value: {
                                fontSize: '22px',
                                fontWeight: 800,
                                color: '#063B14',
                                offsetY: 2,
                                formatter: val => val + '%'
                            }
                        }
                    }
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shade: 'dark',
                        type: 'horizontal',
                        colorStops: [
                            { offset: 0, color: '#063B14', opacity: 1 },
                            { offset: 100, color: '#D4A017', opacity: 1 }
                        ]
                    }
                },
                stroke: { lineCap: 'round' },
                labels: ['Collected']
            }).render();
        });
    </script>
@endsection
