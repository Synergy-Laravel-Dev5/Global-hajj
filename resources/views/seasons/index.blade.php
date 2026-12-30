@extends('layout.master')

@section('content')
<div class="content-page">
    <div class="content">
        <div class="container-fluid">

            {{-- Page Header Banner --}}
            <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-3 mt-2 p-3 rounded-4"
                style="background:linear-gradient(135deg,#04280D 0%,#063B14 55%,#0B5D22 100%);border-bottom:3px solid #D4A017;box-shadow:0 8px 24px rgba(4,40,13,0.14);">
                <div class="flex-grow-1">
                    <h4 class="mb-0 text-white fw-bold" style="font-family:'Playfair Display',serif;">
                        <i class="mdi mdi-calendar-star me-1" style="color:#F7E1A3;"></i>
                        Season Management
                    </h4>
                    <p class="mb-0" style="color:#F7E1A3;font-size:12.5px;opacity:0.9;">
                        Active season strictly isolates all bookings, clients, packages, hotel sales, flights &amp; accounts.
                    </p>
                </div>

                <div class="d-flex align-items-center gap-2 flex-wrap">
                    @can('season_trash')
                    <a href="{{ route('season.trash') }}" class="btn btn-sm px-3 py-2"
                        style="background:rgba(255,255,255,0.12);color:#F7E1A3;border:1px solid rgba(247,225,163,0.38);border-radius:10px;font-weight:600;">
                        <i class="mdi mdi-delete-outline me-1"></i> Trash ({{ $trashCount }})
                    </a>
                    @endcan
                    @can('season_create')
                    <a href="{{ route('season.create') }}" class="btn btn-sm px-3 py-2 fw-bold"
                        style="background:linear-gradient(135deg,#EAC14B 0%,#C89615 100%);color:#04280D;border:none;border-radius:10px;">
                        <i class="mdi mdi-plus-circle-outline me-1"></i> Create Season
                    </a>
                    @endcan
                </div>
            </div>

            {{-- Alerts --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
                    <i class="mdi mdi-check-circle-outline me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
                    <i class="mdi mdi-alert-circle-outline me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Active Season Highlight Card --}}
            @if ($activeSeason)
                <div class="card border-0 rounded-4 mb-3 shadow-sm"
                    style="background:linear-gradient(90deg,#EAF6EE 0%,#FBF6E6 100%);border-left:5px solid #D4A017 !important;">
                    <div class="card-body py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:44px;height:44px;border-radius:12px;background:#063B14;color:#F7E1A3;display:flex;align-items:center;justify-content:center;font-size:22px;">
                                <i class="mdi mdi-check-decagram"></i>
                            </div>
                            <div>
                                <div class="text-uppercase fw-bold" style="font-size:10.5px;letter-spacing:0.8px;color:#0B5D22;">
                                    Currently Active Season
                                </div>
                                <div class="fw-bold" style="font-size:17px;color:#04280D;">
                                    {{ $activeSeason->name }}
                                    @if ($activeSeason->code)
                                        <span class="badge ms-1" style="background:#063B14;color:#F7E1A3;font-size:10.5px;">
                                            {{ $activeSeason->code }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="text-muted" style="font-size:12.5px;">
                            @if ($activeSeason->hijri_year)
                                <strong style="color:#063B14;">{{ $activeSeason->hijri_year }} AH</strong> &bull;
                            @endif
                            @if ($activeSeason->start_date && $activeSeason->end_date)
                                {{ $activeSeason->start_date->format('d M Y') }} – {{ $activeSeason->end_date->format('d M Y') }}
                            @else
                                All new entries are saved inside this season automatically.
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            {{-- Seasons Table --}}
            <div class="card border-0 rounded-4 shadow-sm">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold" style="color:#063B14;">All Seasons ({{ $seasons->count() }})</h5>
                    <span class="text-muted small">Only one season can be active at a time</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead style="background:#F7FAF8;">
                                <tr style="font-size:11.5px;text-transform:uppercase;letter-spacing:0.5px;color:#4F6355;">
                                    <th class="ps-3">Season</th>
                                    <th>Years</th>
                                    <th>Dates</th>
                                    <th class="text-center">Data Isolation Summary</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-end pe-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($seasons as $season)
                                    <tr class="{{ $season->is_active ? 'table-success' : '' }}"
                                        style="{{ $season->is_active ? '--bs-table-bg:#F0F9F2;' : '' }}">
                                        <td class="ps-3">
                                            <div class="fw-bold" style="color:#063B14;font-size:14px;">
                                                {{ $season->name }}
                                            </div>
                                            <div class="text-muted small">
                                                Code: <span class="fw-semibold">{{ $season->code ?? '—' }}</span>
                                                @if ($season->description)
                                                    &bull; {{ \Illuminate\Support\Str::limit($season->description, 45) }}
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            @if ($season->gregorian_year)
                                                <div class="fw-semibold">{{ $season->gregorian_year }}</div>
                                            @endif
                                            @if ($season->hijri_year)
                                                <div class="small text-muted">{{ $season->hijri_year }} AH</div>
                                            @endif
                                            @if (!$season->gregorian_year && !$season->hijri_year)
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td class="small">
                                            @if ($season->start_date || $season->end_date)
                                                <div>{{ $season->start_date ? $season->start_date->format('d M Y') : '—' }}</div>
                                                <div class="text-muted">to {{ $season->end_date ? $season->end_date->format('d M Y') : '—' }}</div>
                                            @else
                                                <span class="text-muted">Not set</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex flex-wrap justify-content-center gap-1" style="font-size:11px;">
                                                <span class="badge bg-light text-dark border" title="Bookings">
                                                    <i class="mdi mdi-calendar-check me-1 text-success"></i>{{ $season->bookings_count }}
                                                </span>
                                                <span class="badge bg-light text-dark border" title="Clients">
                                                    <i class="mdi mdi-account-group me-1 text-primary"></i>{{ $season->clients_count }}
                                                </span>
                                                <span class="badge bg-light text-dark border" title="Packages">
                                                    <i class="mdi mdi-package-variant me-1 text-warning"></i>{{ $season->packages_count }}
                                                </span>
                                                <span class="badge bg-light text-dark border" title="Hotel Sales">
                                                    <i class="mdi mdi-domain me-1 text-info"></i>{{ $season->hotel_sales_count }}
                                                </span>
                                                <span class="badge bg-light text-dark border" title="Transactions">
                                                    <i class="mdi mdi-cash-multiple me-1 text-success"></i>{{ $season->transactions_count }}
                                                </span>
                                                <span class="badge bg-light text-dark border" title="Expenses">
                                                    <i class="mdi mdi-credit-card-outline me-1 text-danger"></i>{{ $season->expense_transactions_count }}
                                                </span>
                                                <span class="badge bg-light text-dark border" title="Leads">
                                                    <i class="mdi mdi-account-plus me-1 text-secondary"></i>{{ $season->leads_count }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            @if ($season->is_active)
                                                <span class="badge rounded-pill px-3 py-2"
                                                    style="background:#063B14;color:#F7E1A3;border:1px solid #D4A017;font-size:11px;">
                                                    <i class="mdi mdi-check-circle me-1"></i> ACTIVE
                                                </span>
                                            @else
                                                <span class="badge rounded-pill px-3 py-2 bg-light text-muted border" style="font-size:11px;">
                                                    Inactive
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-3">
                                            <div class="d-inline-flex align-items-center gap-1">
                                                @if (!$season->is_active)
                                                    @can('season_activate')
                                                    <form action="{{ route('season.activate', $season->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-success px-2 py-1"
                                                            title="Activate this season"
                                                            onclick="return confirm('Switch active season to {{ addslashes($season->name) }}? All views will show only this season\'s data.')">
                                                            <i class="mdi mdi-power me-1"></i> Activate
                                                        </button>
                                                    </form>
                                                    @endcan
                                                @endif

                                                @can('season_edit')
                                                <a href="{{ route('season.edit', $season->id) }}" class="btn btn-sm btn-warning px-2 py-1" title="Edit">
                                                    <i class="mdi mdi-pencil"></i>
                                                </a>
                                                @endcan

                                                @if (!$season->is_active)
                                                    @can('season_trash')
                                                    <form action="{{ route('season.delete', $season->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger px-2 py-1" title="Move to Trash"
                                                            onclick="return confirm('Move season {{ addslashes($season->name) }} to trash? Its records will remain safely stored.')">
                                                            <i class="mdi mdi-delete"></i>
                                                        </button>
                                                    </form>
                                                    @endcan
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            No seasons created yet. Click <strong>Create Season</strong> to start.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
