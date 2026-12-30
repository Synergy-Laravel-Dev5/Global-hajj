@extends('layout.master')

@section('content')
<div class="content-page">
    <div class="content">
        <div class="container-fluid">

            <div class="d-flex align-items-center justify-content-between mb-3 mt-2">
                <div>
                    <h4 class="mb-0 fw-bold" style="color:#063B14;font-family:'Playfair Display',serif;">Edit Season</h4>
                    <p class="text-muted small mb-0">Updating: <strong>{{ $season->name }}</strong></p>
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
                    <form action="{{ route('season.update', $season->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Season Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $season->name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Season Code</label>
                                <input type="text" name="code" class="form-control" value="{{ old('code', $season->code) }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Gregorian Year</label>
                                <input type="number" name="gregorian_year" class="form-control"
                                    value="{{ old('gregorian_year', $season->gregorian_year) }}" min="2000" max="2100">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Hijri Year</label>
                                <input type="text" name="hijri_year" class="form-control"
                                    value="{{ old('hijri_year', $season->hijri_year) }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Start Date</label>
                                <input type="date" name="start_date" class="form-control"
                                    value="{{ old('start_date', $season->start_date?->format('Y-m-d')) }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">End Date</label>
                                <input type="date" name="end_date" class="form-control"
                                    value="{{ old('end_date', $season->end_date?->format('Y-m-d')) }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Description / Notes</label>
                                <textarea name="description" class="form-control" rows="2">{{ old('description', $season->description) }}</textarea>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('season.index') }}" class="btn btn-secondary px-4">Cancel</a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="mdi mdi-content-save-outline me-1"></i> Update Season
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
