@extends('layout.master')

@section('content')
<div class="content-page">
    <div class="content">
        <div class="container-fluid">

            <div class="d-flex align-items-center justify-content-between mb-3 mt-2">
                <div>
                    <h4 class="mb-0 fw-bold" style="color:#063B14;font-family:'Playfair Display',serif;">Create New Season</h4>
                    <p class="text-muted small mb-0">Each season holds completely isolated bookings, clients, packages, sales &amp; accounts.</p>
                </div>
                <a href="{{ route('season.index') }}" class="btn btn-secondary btn-sm px-3">
                    <i class="mdi mdi-arrow-left me-1"></i> Back to Seasons
                </a>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger rounded-3">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card border-0 rounded-4 shadow-sm" style="border-top:3px solid #D4A017 !important;">
                <div class="card-body p-4">
                    <form action="{{ route('season.store') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Season Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                                    placeholder="e.g. Hajj 2028 (1449 AH)" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Season Code</label>
                                <input type="text" name="code" class="form-control" value="{{ old('code') }}"
                                    placeholder="e.g. HAJJ-2028 (auto-generated if blank)">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Gregorian Year</label>
                                <input type="number" name="gregorian_year" class="form-control"
                                    value="{{ old('gregorian_year', date('Y') + 1) }}" min="2000" max="2100">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Hijri Year</label>
                                <input type="text" name="hijri_year" class="form-control" value="{{ old('hijri_year') }}"
                                    placeholder="e.g. 1449">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Start Date</label>
                                <input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">End Date</label>
                                <input type="date" name="end_date" class="form-control" value="{{ old('end_date') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Description / Notes</label>
                                <textarea name="description" class="form-control" rows="2"
                                    placeholder="Optional notes about this season">{{ old('description') }}</textarea>
                            </div>
                            <div class="col-12">
                                <div class="form-check form-switch p-3 rounded-3" style="background:#F0F9F2;border:1px solid #C8E6CE;padding-left:3.2rem !important;">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                                        {{ old('is_active') ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold" for="is_active" style="color:#063B14;">
                                        Activate this season immediately after creation
                                    </label>
                                    <div class="small text-muted">If checked, all other seasons become inactive and the whole portal switches to this new clean season.</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('season.index') }}" class="btn btn-secondary px-4">Cancel</a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="mdi mdi-content-save-outline me-1"></i> Save Season
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
