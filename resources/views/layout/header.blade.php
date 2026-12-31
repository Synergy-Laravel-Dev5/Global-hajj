    <!-- Topbar Start -->
    <div class="topbar-custom">
        <div class="container-fluid px-3 h-100">
            <div class="d-flex justify-content-between align-items-center h-100">
                <!-- Left: Sidebar Toggle & Brand Title -->
                <ul class="list-unstyled topnav-menu mb-0 d-flex align-items-center">
                    <li>
                        <button class="button-toggle-menu nav-link" aria-label="Toggle Sidebar">
                            <i data-feather="menu" class="noti-icon"></i>
                        </button>
                    </li>
                    <li class="ms-2">
                        <a href="{{ session('active_module') === 'hotel_sale' ? route('hotel-sales.index') : route('dashboard') }}"
                            class="topbar-collapsed-logo" aria-label="Global Hajj Home">
                            <img src="{{ asset('assets/images/Global Hajj.png') }}" alt="Global Hajj & Umrah Services">
                        </a>
                    </li>
                    <li class="d-none d-md-block ms-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge topbar-brand-badge">
                                GLOBAL HAJJ &amp; UMRAH SERVICES
                            </span>
                        </div>
                    </li>
                </ul>

                <!-- Right Action Navigation & User Profile -->
                @php
                    $__activeSeason = \App\Models\Season::active();
                    $__allSeasons = \Illuminate\Support\Facades\Schema::hasTable('seasons')
                        ? \App\Models\Season::orderByDesc('is_active')->orderByDesc('gregorian_year')->get()
                        : collect();
                @endphp
                <ul class="list-unstyled topnav-menu mb-0 d-flex align-items-center gap-2">
                    {{-- Active Season Quick Switcher --}}
                    @if ($__allSeasons->count() > 0)
                    <li class="dropdown d-none d-sm-block">
                        <a href="#" class="topbar-nav-pill dropdown-toggle" data-bs-toggle="dropdown"
                            style="background:rgba(17,128,50,0.38) !important;color:#FFFFFF !important;border:1px solid rgba(247,225,163,0.48) !important;"
                            title="Active Season — click to switch">
                            <i class="mdi mdi-calendar-star" style="color:#F7E1A3;"></i>
                            <span>{{ $__activeSeason->name ?? 'Select Season' }}</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end shadow-lg"
                            style="background:#04280D;border:1px solid rgba(212,160,23,0.45);border-radius:12px;min-width:240px;padding:6px;">
                            <div class="px-3 py-1 text-uppercase fw-bold" style="font-size:10px;letter-spacing:0.8px;color:#EAC14B;">
                                Switch Active Season
                            </div>
                            @foreach ($__allSeasons as $__s)
                                @if ($__s->is_active)
                                    <div class="dropdown-item d-flex align-items-center justify-content-between rounded-2"
                                        style="background:rgba(212,160,23,0.18);color:#F7E1A3;font-size:12.5px;font-weight:700;">
                                        <span>{{ $__s->name }}</span>
                                        <i class="mdi mdi-check-circle text-warning"></i>
                                    </div>
                                @else
                                    @can('season_activate')
                                    <form action="{{ route('season.activate', $__s->id) }}" method="POST" class="m-0">
                                        @csrf
                                        <button type="submit" class="dropdown-item d-flex align-items-center justify-content-between rounded-2"
                                            style="color:#E2EFE6;font-size:12.5px;">
                                            <span>{{ $__s->name }}</span>
                                            <span class="badge bg-success-subtle text-success" style="font-size:9.5px;">Activate</span>
                                        </button>
                                    </form>
                                    @endcan
                                @endif
                            @endforeach
                            @can('season_view')
                            <div class="dropdown-divider" style="border-color:rgba(212,160,23,0.22);"></div>
                            <a href="{{ route('season.index') }}" class="dropdown-item text-center rounded-2 fw-semibold"
                                style="color:#F7E1A3;font-size:12px;">
                                <i class="mdi mdi-cog-outline me-1"></i> Manage Seasons
                            </a>
                            @endcan
                        </div>
                    </li>
                    @endif

                    @if (session('active_module') === 'hotel_sale')
                        {{-- <li class="d-none d-sm-block">
                            <span class="badge topbar-module-badge">
                                🏨 Hotel Sale
                            </span>
                        </li> --}}
                        <li class="d-none d-sm-block">
                            <a href="{{ route('module.switch', 'main') }}"
                                class="topbar-nav-pill topbar-nav-pill-gold">
                                <i class="mdi mdi-view-dashboard-outline"></i>
                                <span>Main Dashboard</span>
                            </a>
                        </li>
                    @else
                        {{-- <li class="d-none d-sm-block">
                            <a href="{{ route('module.switch', 'hotel_sale') }}"
                                class="topbar-nav-pill topbar-nav-pill-gold">
                                <i class="mdi mdi-domain"></i>
                                <span>Hotel Sale</span>
                            </a>
                        </li> --}}
                    @endif

                    <li class="d-none d-sm-block">
                        {{-- <a href="{{ route('welcome') }}"
                            class="topbar-nav-pill topbar-nav-pill-portal"
                            title="Switch Portal / Module">
                            <i class="mdi mdi-apps"></i>
                            <span>Portal</span>
                        </a> --}}
                    </li>

                    @canany(['mobile_ops_dashboard_view', 'umrah_package_view', 'domestic_package_view', 'international_package_view', 'mobile_ops_inquiry_view', 'gallery_view', 'book_view', 'guideline_view', 'video_view', 'visa_country_view', 'visa_inquiry_view'])
                    {{-- <li class="d-none d-lg-block">
                        <a href="{{ route('mobile-ops.dashboard') }}" class="mobile-ops-btn">
                            <i class="mdi mdi-cellphone-cog"></i>
                            <span>Mobile App Portal</span>
                        </a>
                    </li> --}}
                    @endcanany

                    <!-- Admin User Dropdown -->
                    <li class="dropdown notification-list topbar-dropdown ms-1">
                        <a class="nav-link dropdown-toggle nav-user me-0" data-bs-toggle="dropdown" href="#"
                            role="button" aria-haspopup="false" aria-expanded="false">
                            <div class="user-avatar-wrap">
                                <span class="user-initials">{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}</span>
                            </div>
                            <div class="d-none d-md-flex flex-column text-start ms-2 lh-1">
                                <span class="pro-user-name">
                                    {{ Auth::user()->name ?? 'Admin User' }}
                                </span>
                                <span class="pro-user-role">
                                    {{ Auth::user()->roles->first()->name ?? 'Administrator' }}
                                </span>
                            </div>
                            <i class="mdi mdi-chevron-down ms-1 chevron-icon"></i>
                        </a>

                        <div class="dropdown-menu dropdown-menu-end profile-dropdown shadow-lg animate-fade-in">
                            <!-- Dropdown Header Card -->
                            <div class="profile-dropdown-header">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="user-avatar-wrap-lg">
                                        <span>{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}</span>
                                    </div>
                                    <div class="overflow-hidden">
                                        <h6 class="mb-0 text-white fw-bold text-truncate" style="font-size: 13.5px;">
                                            {{ Auth::user()->name ?? 'Admin User' }}
                                        </h6>
                                        <small class="text-white-50 text-truncate d-block" style="font-size: 11px;">
                                            {{ Auth::user()->email ?? 'admin@globalhajj.com' }}
                                        </small>
                                        <span class="badge mt-1 profile-role-badge">
                                            {{ Auth::user()->roles->first()->name ?? 'Administrator' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="dropdown-body-items py-1">
                                {{-- <a href="{{ route('welcome') }}"
                                    class="dropdown-item notify-item d-flex align-items-center gap-2">
                                    <div class="icon-bubble icon-bubble-warning">
                                        <i class="mdi mdi-apps fs-15"></i>
                                    </div>
                                    <div>
                                        <span class="d-block fw-semibold">Switch Portal / Module</span>
                                        <small class="text-muted d-block" style="font-size: 11px; margin-top: -2px;">All applications & portals</small>
                                    </div>
                                </a> --}}

                                <a href="{{ route('change.password') }}"
                                    class="dropdown-item notify-item d-flex align-items-center gap-2">
                                    <div class="icon-bubble icon-bubble-primary">
                                        <i class="mdi mdi-shield-key-outline fs-15"></i>
                                    </div>
                                    <div>
                                        <span class="d-block fw-semibold">Change Password</span>
                                        <small class="text-muted d-block" style="font-size: 11px; margin-top: -2px;">Update your credentials</small>
                                    </div>
                                </a>
                            </div>

                            <div class="dropdown-divider my-1"></div>

                            <form action="{{ route('logout') }}" method="POST" class="m-0 p-0">
                                @csrf
                                <button type="submit"
                                    class="dropdown-item notify-item logout-menu-btn d-flex align-items-center gap-2">
                                    <div class="icon-bubble icon-bubble-danger">
                                        <i class="mdi mdi-logout-variant fs-15"></i>
                                    </div>
                                    <span class="fw-semibold">Sign Out</span>
                                </button>
                            </form>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="app-sidebar-menu">
        <div class="h-100" data-simplebar>
            <div id="sidebar-menu">
                <div class="logo-box text-center">
                    <a class="logo logo-dark"
                        href="{{ session('active_module') === 'hotel_sale' ? route('hotel-sales.index') : route('dashboard') }}">
                        <span class="logo-lg">
                            <img src="{{ asset('assets/images/global.jpg.jpeg') }}?v={{ time() }}"
                                alt="Global Hajj & Umrah Services" class="sidebar-logo-full"
                                style="height: 84px; width: auto; max-width: 220px; object-fit: contain;">
                        </span>
                        <span class="logo-sm">
                            <img src="{{ asset('assets/images/global.jpg.jpeg') }}?v={{ time() }}"
                                alt="Global Hajj & Umrah Services" class="sidebar-logo-small"
                                style="height: 40px; width: auto; object-fit: contain;">
                        </span>
                    </a>
                </div>
                <ul id="side-menu">
                    @php
                        $isUserMgmt = request()->routeIs('role.*', 'user.*', 'user_activity.*');
                        $isLeadMgmt = request()->routeIs('lead.*');
                        $isPkgMgmt = request()->routeIs('package.*', 'hotel.*', 'room-type.*', 'flight.*', 'route.*', 'travel-route.*', 'train.*', 'vehicle.*', 'training-session.*');
                        $isOpsMgmt = request()->routeIs('haji-group.*', 'arrival-group.*', 'departure-group.*', 'transport.*', 'room-inventory.*');
                        $isReportsMgmt = request()->routeIs('report.*');
                        $isAccountsMgmt = request()->routeIs('expense.*', 'transaction.*');
                    @endphp

                    {{-- ════ MAIN ════ --}}
                    <li class="menu-title">Main</li>

                    <li class="{{ request()->routeIs('dashboard') ? 'menuitem-active' : '' }}">
                        <a href="{{ route('dashboard') }}">
                            <span class="sb-icon"><i data-feather="home"></i></span>
                            <span class="sb-label">Dashboard</span>
                        </a>
                    </li>

                    @can('season_view')
                    <li class="{{ request()->routeIs('season.*') ? 'menuitem-active' : '' }}">
                        <a href="{{ route('season.index') }}">
                            <span class="sb-icon"><i data-feather="sun"></i></span>
                            <span class="sb-label">Hajj Seasons</span>
                        </a>
                    </li>
                    @endcan

                    {{-- ════ MANAGEMENT ════ --}}
                    <li class="menu-title">Management</li>

                    @canany(['role_view', 'user_view', 'user_activity_view'])
                    <li class="{{ $isUserMgmt ? 'menuitem-active' : '' }}">
                        <a href="#sidebarUserManagement" data-bs-toggle="collapse"
                            aria-expanded="{{ $isUserMgmt ? 'true' : 'false' }}"
                            class="{{ $isUserMgmt ? '' : 'collapsed' }}">
                            <span class="sb-icon"><i data-feather="users"></i></span>
                            <span class="sb-label">User Management</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse {{ $isUserMgmt ? 'show' : '' }}" id="sidebarUserManagement">
                            <ul class="nav-second-level">
                                @can('role_view')
                                    <li><a class="tp-link {{ request()->routeIs('role.*') ? 'active' : '' }}" href="{{ route('role.index') }}">Roles</a></li>
                                @endcan
                                @can('user_view')
                                    <li><a class="tp-link {{ request()->routeIs('user.*') ? 'active' : '' }}" href="{{ route('user.index') }}">Users</a></li>
                                @endcan
                                @can('user_activity_view')
                                    <li><a class="tp-link {{ request()->routeIs('user_activity.*') ? 'active' : '' }}" href="{{ route('user_activity.index') }}">User Activity</a></li>
                                @endcan
                            </ul>
                        </div>
                    </li>
                    @endcanany

                    @canany(['lead_view', 'lead_create'])
                    <li class="{{ $isLeadMgmt ? 'menuitem-active' : '' }}">
                        <a href="#sidebarLeadManagement" data-bs-toggle="collapse"
                            aria-expanded="{{ $isLeadMgmt ? 'true' : 'false' }}"
                            class="{{ $isLeadMgmt ? '' : 'collapsed' }}">
                            <span class="sb-icon"><i data-feather="user-plus"></i></span>
                            <span class="sb-label">Lead Management</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse {{ $isLeadMgmt ? 'show' : '' }}" id="sidebarLeadManagement">
                            <ul class="nav-second-level">
                                @can('lead_view')
                                    <li><a class="tp-link {{ request()->routeIs('lead.index', 'lead.show', 'lead.edit') ? 'active' : '' }}" href="{{ route('lead.index') }}">All Leads</a></li>
                                @endcan
                                {{-- @can('lead_create')
                                    <li><a class="tp-link {{ request()->routeIs('lead.create') ? 'active' : '' }}" href="{{ route('lead.create') }}">Add Lead</a></li>
                                @endcan --}}
                            </ul>
                        </div>
                    </li>
                    @endcanany

                    @can('client_view')
                    <li class="{{ request()->routeIs('client.*') ? 'menuitem-active' : '' }}">
                        <a href="{{ route('client.index') }}">
                            <span class="sb-icon"><i data-feather="user-check"></i></span>
                            <span class="sb-label">Clients</span>
                        </a>
                    </li>
                    @endcan

                    @can('company_view')
                    <li class="{{ request()->routeIs('company.*') ? 'menuitem-active' : '' }}">
                        <a href="{{ route('company.index') }}">
                            <span class="sb-icon"><i data-feather="briefcase"></i></span>
                            <span class="sb-label">Companies</span>
                        </a>
                    </li>
                    @endcan

                    @can('supplier_view')
                    <li class="{{ request()->routeIs('supplier.*') ? 'menuitem-active' : '' }}">
                        <a href="{{ route('supplier.index') }}">
                            <span class="sb-icon"><i data-feather="truck"></i></span>
                            <span class="sb-label">Suppliers</span>
                        </a>
                    </li>
                    @endcan

                    @canany(['package_view', 'hotel_view', 'room_type_view', 'flight_view', 'route_view', 'travel_route_view', 'train_view', 'vehicle_view', 'training_session_view'])
                    <li class="{{ $isPkgMgmt ? 'menuitem-active' : '' }}">
                        <a href="#sidebarPackageManagement" data-bs-toggle="collapse"
                            aria-expanded="{{ $isPkgMgmt ? 'true' : 'false' }}"
                            class="{{ $isPkgMgmt ? '' : 'collapsed' }}">
                            <span class="sb-icon"><i data-feather="package"></i></span>
                            <span class="sb-label">Packages &amp; Setup</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse {{ $isPkgMgmt ? 'show' : '' }}" id="sidebarPackageManagement">
                            <ul class="nav-second-level">
                                @can('package_view')
                                    <li><a class="tp-link {{ request()->routeIs('package.*') ? 'active' : '' }}" href="{{ route('package.index') }}">Packages</a></li>
                                @endcan
                                @can('hotel_view')
                                    <li><a class="tp-link {{ request()->routeIs('hotel.*') ? 'active' : '' }}" href="{{ route('hotel.index') }}">Hotels</a></li>
                                @endcan
                                @can('room_type_view')
                                    <li><a class="tp-link {{ request()->routeIs('room-type.*') ? 'active' : '' }}" href="{{ route('room-type.index') }}">Room Types</a></li>
                                @endcan
                                @can('flight_view')
                                    <li><a class="tp-link {{ request()->routeIs('flight.*') ? 'active' : '' }}" href="{{ route('flight.index') }}">Flights</a></li>
                                @endcan
                                @can('route_view')
                                    <li><a class="tp-link {{ request()->routeIs('route.*') ? 'active' : '' }}" href="{{ route('route.index') }}">Routes</a></li>
                                @endcan
                                @can('travel_route_view')
                                    <li><a class="tp-link {{ request()->routeIs('travel-route.*') ? 'active' : '' }}" href="{{ route('travel-route.index') }}">Travel Routes</a></li>
                                @endcan
                                @can('train_view')
                                    <li><a class="tp-link {{ request()->routeIs('train.*') ? 'active' : '' }}" href="{{ route('train.index') }}">Trains</a></li>
                                @endcan
                                @can('vehicle_view')
                                    <li><a class="tp-link {{ request()->routeIs('vehicle.*') ? 'active' : '' }}" href="{{ route('vehicle.index') }}">Vehicles</a></li>
                                @endcan
                                @can('training_session_view')
                                    <li><a class="tp-link {{ request()->routeIs('training-session.*') ? 'active' : '' }}" href="{{ route('training-session.index') }}">Training Sessions</a></li>
                                @endcan
                            </ul>
                        </div>
                    </li>
                    @endcanany

                    @can('booking_view')
                    <li class="{{ request()->routeIs('booking.*') ? 'menuitem-active' : '' }}">
                        <a href="{{ route('booking.index') }}">
                            <span class="sb-icon"><i data-feather="calendar"></i></span>
                            <span class="sb-label">Bookings</span>
                        </a>
                    </li>
                    @endcan

                    @can('hajj_application_view')
                    <li class="{{ request()->routeIs('hajj-application.*') ? 'menuitem-active' : '' }}">
                        <a href="{{ route('hajj-application.index') }}">
                            <span class="sb-icon"><i data-feather="file-text"></i></span>
                            <span class="sb-label">Hajj Applications</span>
                        </a>
                    </li>
                    @endcan

                    {{-- ════ OPERATIONS & REPORTS ════ --}}
                    @canany(['haji_group_view', 'arrival_group_view', 'departure_group_view', 'bus_assignment_view', 'room_inventory_view', 'care_of_report_view', 'person_report_view', 'flight_report_view', 'rooming_list_report_view', 'check_in_report_view', 'hotel_person_report_view', 'maktab_report_view'])
                    <li class="menu-title">Operations &amp; Reports</li>
                    @endcanany

                    @canany(['haji_group_view', 'arrival_group_view', 'departure_group_view', 'bus_assignment_view', 'room_inventory_view'])
                    <li class="{{ $isOpsMgmt ? 'menuitem-active' : '' }}">
                        <a href="#sidebarGroupsTransport" data-bs-toggle="collapse"
                            aria-expanded="{{ $isOpsMgmt ? 'true' : 'false' }}"
                            class="{{ $isOpsMgmt ? '' : 'collapsed' }}">
                            <span class="sb-icon"><i data-feather="compass"></i></span>
                            <span class="sb-label">Groups &amp; Transport</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse {{ $isOpsMgmt ? 'show' : '' }}" id="sidebarGroupsTransport">
                            <ul class="nav-second-level">
                                @can('haji_group_view')
                                    <li><a class="tp-link {{ request()->routeIs('haji-group.*') ? 'active' : '' }}" href="{{ route('haji-group.index') }}">Haji Pilgrim Groups</a></li>
                                @endcan
                                @can('arrival_group_view')
                                    <li><a class="tp-link {{ request()->routeIs('arrival-group.*') ? 'active' : '' }}" href="{{ route('arrival-group.index') }}">Arrival Groups</a></li>
                                @endcan
                                @can('departure_group_view')
                                    <li><a class="tp-link {{ request()->routeIs('departure-group.*') ? 'active' : '' }}" href="{{ route('departure-group.index') }}">Departure Groups</a></li>
                                @endcan
                                @can('bus_assignment_view')
                                    <li><a class="tp-link {{ request()->routeIs('transport.bus-assignment*') ? 'active' : '' }}" href="{{ route('transport.bus-assignment') }}">Bus Assignment</a></li>
                                @endcan
                                @can('room_inventory_view')
                                    <li><a class="tp-link {{ request()->routeIs('room-inventory.*') ? 'active' : '' }}" href="{{ route('room-inventory.index') }}">Rooming List &amp; Stock</a></li>
                                @endcan
                            </ul>
                        </div>
                    </li>
                    @endcanany

                    @canany(['care_of_report_view', 'person_report_view', 'flight_report_view', 'rooming_list_report_view', 'check_in_report_view', 'hotel_person_report_view', 'maktab_report_view'])
                    <li class="{{ $isReportsMgmt ? 'menuitem-active' : '' }}">
                        <a href="#sidebarReports" data-bs-toggle="collapse"
                            aria-expanded="{{ $isReportsMgmt ? 'true' : 'false' }}"
                            class="{{ $isReportsMgmt ? '' : 'collapsed' }}">
                            <span class="sb-icon"><i data-feather="bar-chart-2"></i></span>
                            <span class="sb-label">Reports &amp; Manifests</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse {{ $isReportsMgmt ? 'show' : '' }}" id="sidebarReports">
                            <ul class="nav-second-level">
                                @can('care_of_report_view')
                                    <li><a class="tp-link {{ request()->routeIs('report.care-of-person*') ? 'active' : '' }}" href="{{ route('report.care-of-person') }}">Care of Persons</a></li>
                                @endcan
                                @can('person_report_view')
                                    <li><a class="tp-link {{ request()->routeIs('report.person*') ? 'active' : '' }}" href="{{ route('report.person') }}">Person Report</a></li>
                                @endcan
                                @can('flight_report_view')
                                    <li><a class="tp-link {{ request()->routeIs('report.flight*') ? 'active' : '' }}" href="{{ route('report.flight') }}">Flight Report</a></li>
                                @endcan
                                @can('rooming_list_report_view')
                                    <li><a class="tp-link {{ request()->routeIs('report.rooming-list*') ? 'active' : '' }}" href="{{ route('report.rooming-list') }}">Room Allocation</a></li>
                                @endcan
                                @can('check_in_report_view')
                                    <li><a class="tp-link {{ request()->routeIs('report.check-in*') ? 'active' : '' }}" href="{{ route('report.check-in') }}">Check-In Report</a></li>
                                @endcan
                                @can('hotel_person_report_view')
                                    <li><a class="tp-link {{ request()->routeIs('report.hotel-person*') ? 'active' : '' }}" href="{{ route('report.hotel-person') }}">Hotel Person Report</a></li>
                                @endcan
                                @can('maktab_report_view')
                                    <li><a class="tp-link {{ request()->routeIs('report.maktab*') ? 'active' : '' }}" href="{{ route('report.maktab') }}">Maktab Report</a></li>
                                @endcan
                            </ul>
                        </div>
                    </li>
                    @endcanany

                    {{-- ════ ACCOUNTS ════ --}}
                    @canany(['expense_view', 'expense_transaction_view', 'client_Transactions_view', 'Ledger_Filter_view', 'expense_filter_view', 'company_ledger_filter_view'])
                    <li class="menu-title">Accounts</li>

                    <li class="{{ $isAccountsMgmt ? 'menuitem-active' : '' }}">
                        <a href="#sidebarAccounts" data-bs-toggle="collapse"
                            aria-expanded="{{ $isAccountsMgmt ? 'true' : 'false' }}"
                            class="{{ $isAccountsMgmt ? '' : 'collapsed' }}">
                            <span class="sb-icon"><i data-feather="dollar-sign"></i></span>
                            <span class="sb-label">Expenses &amp; Ledgers</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse {{ $isAccountsMgmt ? 'show' : '' }}" id="sidebarAccounts">
                            <ul class="nav-second-level">
                                @can('expense_view')
                                    <li><a class="tp-link {{ request()->routeIs('expense.index', 'expense.create', 'expense.edit', 'expense.trash') ? 'active' : '' }}" href="{{ route('expense.index') }}">Add Expense</a></li>
                                @endcan
                                @can('expense_transaction_view')
                                    <li><a class="tp-link {{ request()->routeIs('expense.transaction.index', 'expense.transaction.create', 'expense.transaction.edit') ? 'active' : '' }}" href="{{ route('expense.transaction.index') }}">Expense Transactions</a></li>
                                @endcan
                                @can('client_Transactions_view')
                                    <li><a class="tp-link {{ request()->routeIs('transaction.index', 'transaction.create', 'transaction.edit', 'transaction.show') ? 'active' : '' }}" href="{{ route('transaction.index') }}">Transactions</a></li>
                                @endcan
                                @can('Ledger_Filter_view')
                                    <li><a class="tp-link {{ request()->routeIs('transaction.ledger.*') ? 'active' : '' }}" href="{{ route('transaction.ledger.filter') }}">Ledger Filter</a></li>
                                @endcan
                                @can('expense_filter_view')
                                    <li><a class="tp-link {{ request()->routeIs('expense.transaction.report.*') ? 'active' : '' }}" href="{{ route('expense.transaction.report.filter') }}">Expense Filter</a></li>
                                @endcan
                                @can('company_ledger_filter_view')
                                    <li><a class="tp-link {{ request()->routeIs('transaction.company-ledger.*') ? 'active' : '' }}" href="{{ route('transaction.company-ledger.filter') }}">Company Filter</a></li>
                                @endcan
                            </ul>
                        </div>
                    </li>
                    @endcanany
                </ul>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
