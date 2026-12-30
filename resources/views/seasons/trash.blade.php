@extends('layout.master')

@section('content')
<div class="content-page">
    <div class="content">
        <div class="container-fluid">

            <div class="d-flex align-items-center justify-content-between mb-3 mt-2">
                <div>
                    <h4 class="mb-0 fw-bold" style="color:#063B14;font-family:'Playfair Display',serif;">Trashed Seasons</h4>
                    <p class="text-muted small mb-0">Restore previously deleted seasons anytime.</p>
                </div>
                <a href="{{ route('season.index') }}" class="btn btn-secondary btn-sm px-3">
                    <i class="mdi mdi-arrow-left me-1"></i> Back to Seasons
                </a>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card border-0 rounded-4 shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead style="background:#F7FAF8;">
                                <tr style="font-size:11.5px;text-transform:uppercase;color:#4F6355;">
                                    <th class="ps-3">Season</th>
                                    <th>Code</th>
                                    <th>Years</th>
                                    <th>Deleted At</th>
                                    <th class="text-end pe-3">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($seasons as $season)
                                    <tr>
                                        <td class="ps-3 fw-bold">{{ $season->name }}</td>
                                        <td>{{ $season->code ?? '—' }}</td>
                                        <td>{{ $season->gregorian_year ?? '—' }} {{ $season->hijri_year ? "({$season->hijri_year} AH)" : '' }}</td>
                                        <td class="small text-muted">{{ $season->deleted_at?->format('d M Y, h:i A') }}</td>
                                        <td class="text-end pe-3">
                                            <form action="{{ route('season.restore', $season->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-sm btn-success px-3">
                                                    <i class="mdi mdi-restore me-1"></i> Restore
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">No trashed seasons found.</td>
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
