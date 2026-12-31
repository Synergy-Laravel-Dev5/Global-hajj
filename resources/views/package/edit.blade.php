@extends('layout.master')

@section('title', 'Edit Package')

@section('content')
    <style>
        .accommodation-row {
            position: relative;
        }
        .accommodation-row:not(:first-child) {
            margin-top: 25px !important;
        }
        .section-subhead {
            font-size: 14px;
            font-weight: 700;
            color: #071527;
            border-bottom: 2px solid #C59A27;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }
    </style>

    <div class="content-page">
        <div class="content">
            <div class="container-fluid">

                <div class="py-3 d-flex align-items-center justify-content-between">
                    <h4 class="fs-18 fw-semibold m-0">Package / <strong>Edit #{{ $package->id }}</strong></h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('package.show', $package->id) }}" class="btn btn-info btn-sm text-white">
                            <i class="mdi mdi-eye me-1"></i> View Brochure
                        </a>
                        <a href="{{ route('package.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="mdi mdi-arrow-left me-1"></i> Back to List
                        </a>
                    </div>
                </div>

                @if (isset($errors) && $errors->any())
                    <div class="alert alert-danger">
                        <ul class="m-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('package.update', $package->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <ul class="nav nav-pills mb-3" id="packageTab" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active fw-bold" data-bs-toggle="pill" data-bs-target="#tab-package" type="button">
                                📋 PACKAGE & DURATION
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link fw-bold" data-bs-toggle="pill" data-bs-target="#tab-camp" type="button">
                                ⛺ CAMP & PRICING
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link fw-bold" data-bs-toggle="pill" data-bs-target="#tab-qurbani" type="button">
                                🐑 QURBANI
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link fw-bold" data-bs-toggle="pill" data-bs-target="#tab-accommodation" type="button">
                                🏨 ACCOMMODATION & ITINERARY
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link fw-bold" data-bs-toggle="pill" data-bs-target="#tab-terms" type="button">
                                📜 INCLUSIONS & INSTRUCTIONS
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link fw-bold" data-bs-toggle="pill" data-bs-target="#tab-transport" type="button">
                                🚌 TRANSPORT & FLIGHTS
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link fw-bold" data-bs-toggle="pill" data-bs-target="#tab-training" type="button">
                                🎁 TRAINING & GIFTS
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content card">

                        {{-- ═════════════════════════════════════════
                             TAB 1: PACKAGE & DURATION
                        ═════════════════════════════════════════ --}}
                        <div class="tab-pane fade show active card-body" id="tab-package">
                            <h5 class="section-subhead">📋 Package Basic Info & Duration</h5>
                            <div class="row g-3 mb-4">
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">Company</label>
                                    <select name="company_id" class="form-select">
                                        <option value="">-- Select Company --</option>
                                        @foreach ($companies as $company)
                                            <option value="{{ $company->id }}" {{ old('company_id', $package->company_id) == $company->id ? 'selected' : '' }}>
                                                {{ $company->company_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">Package #</label>
                                    <input type="text" name="package_number" class="form-control" placeholder="e.g. PKG-2027-01" value="{{ old('package_number', $package->package_number) }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">Package Title</label>
                                    <input type="text" name="package_title" class="form-control" placeholder="e.g. HAJJ PACKAGE 1448 - 2027" value="{{ old('package_title', $package->package_title ?? 'HAJJ PACKAGE 1448 - 2027') }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">Package Code</label>
                                    <input type="text" name="code" class="form-control" placeholder="e.g. HJ-27-LS" value="{{ old('code', $package->code) }}">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label fw-bold">Stay Type</label>
                                    <select name="stay_type" class="form-select">
                                        <option value="LONG STAY" {{ old('stay_type', $package->stay_type) == 'LONG STAY' ? 'selected' : '' }}>LONG STAY</option>
                                        <option value="SHORT STAY" {{ old('stay_type', $package->stay_type) == 'SHORT STAY' ? 'selected' : '' }}>SHORT STAY</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">Stay Duration</label>
                                    <input type="text" name="stay_duration" class="form-control" placeholder="e.g. 29 - 30 DAYS" value="{{ old('stay_duration', $package->stay_duration ?? ($package->days ? $package->days . ' DAYS' : '29 - 30 DAYS')) }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label fw-bold">Total Days</label>
                                    <input type="number" min="1" name="days" class="form-control" placeholder="30" value="{{ old('days', $package->days ?? 30) }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label fw-bold">Hijri Year</label>
                                    <input type="text" name="hijri_year" class="form-control" placeholder="1448" value="{{ old('hijri_year', $package->hijri_year ?? '1448') }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label fw-bold">Gregorian Year</label>
                                    <input type="text" name="gregorian_year" class="form-control" placeholder="2027" value="{{ old('gregorian_year', $package->gregorian_year ?? ($package->year ?? '2027')) }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Package Image / Design Image (For App)</label>
                                    <input type="file" name="package_image" class="form-control" accept="image/*">
                                    @if($package->package_image_url)
                                        <div class="mt-2">
                                            <img src="{{ $package->package_image_url }}" alt="Package Image" style="max-height: 80px; border-radius: 6px; border: 1px solid #ddd;">
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <h5 class="section-subhead">✈️ Flight Route & Dates (For Brochure Header)</h5>
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">Departure Date & Hijri</label>
                                    <input type="text" name="departure_date_str" class="form-control" placeholder="e.g. 28-29 Apr / 21-22 Zil Qadh" value="{{ old('departure_date_str', $package->departure_date_str ?? '28-29 Apr / 21-22 Zil Qadh') }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">Departure Sector</label>
                                    <input type="text" name="departure_sector" class="form-control" placeholder="e.g. Karachi to Jeddah" value="{{ old('departure_sector', $package->departure_sector ?? 'Karachi to Jeddah') }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">Arrival Date & Hijri</label>
                                    <input type="text" name="arrival_date_str" class="form-control" placeholder="e.g. 28 May / 22 Zil Hajj" value="{{ old('arrival_date_str', $package->arrival_date_str ?? '28 May / 22 Zil Hajj') }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">Arrival Sector</label>
                                    <input type="text" name="arrival_sector" class="form-control" placeholder="e.g. Jeddah/Madinah to Karachi" value="{{ old('arrival_sector', $package->arrival_sector ?? 'Jeddah/Madinah to Karachi') }}">
                                </div>
                            </div>

                            <div class="d-flex justify-content-end mt-4">
                                <button type="button" class="btn btn-primary" onclick="bootstrap.Tab.getOrCreateInstance(document.querySelector('button[data-bs-target=\'#tab-camp\']')).show()">
                                    Next: Camp & Pricing <i class="mdi mdi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>

                        {{-- ═════════════════════════════════════════
                             TAB 2: CAMP & MAKTAB PRICING
                        ═════════════════════════════════════════ --}}
                        <div class="tab-pane fade card-body" id="tab-camp">
                            <h5 class="section-subhead">⛺ Maktab / Camp Category & Zone</h5>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Maktab Category</label>
                                    <input type="text" name="camp_category" class="form-control" placeholder="e.g. C, A, A & C" value="{{ old('camp_category', $package->camp_category ?? ($package->maktab ?? 'C')) }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Camp Zone</label>
                                    <input type="text" name="camp_zone" class="form-control" placeholder="e.g. ZONE 5 or ZONE 1 OR 2" value="{{ old('camp_zone', $package->camp_zone ?? ($package->zone ?? 'ZONE 5')) }}">
                                </div>
                            </div>

                            <div class="row g-4 mb-4">
                                {{-- Maktab C Rates --}}
                                <div class="col-md-6">
                                    <div class="p-3 border rounded bg-light">
                                        <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">📍 MAKTAB C (ZONE 5) RATES</h6>
                                        <div class="row g-2 mb-2">
                                            <div class="col-6">
                                                <label class="form-label small fw-bold">Quad / Sharing (PKR)</label>
                                                <input type="number" name="maktab_c_quad_pkr" class="form-control" placeholder="0" value="{{ old('maktab_c_quad_pkr', $package->maktab_c_quad_pkr ?? ($package->adult_pkr ?? '')) }}">
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label small fw-bold">Quad / Sharing (USD $)</label>
                                                <input type="number" name="maktab_c_quad_usd" class="form-control" placeholder="0" value="{{ old('maktab_c_quad_usd', $package->maktab_c_quad_usd ?? ($package->adult_usd ?? '')) }}">
                                            </div>
                                        </div>
                                        <div class="row g-2 mb-2">
                                            <div class="col-6">
                                                <label class="form-label small fw-bold">Triple (PKR)</label>
                                                <input type="number" name="maktab_c_triple_pkr" class="form-control" placeholder="0" value="{{ old('maktab_c_triple_pkr', $package->maktab_c_triple_pkr ?? '') }}">
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label small fw-bold">Triple (USD $)</label>
                                                <input type="number" name="maktab_c_triple_usd" class="form-control" placeholder="0" value="{{ old('maktab_c_triple_usd', $package->maktab_c_triple_usd ?? '') }}">
                                            </div>
                                        </div>
                                        <div class="row g-2">
                                            <div class="col-6">
                                                <label class="form-label small fw-bold">Double (PKR)</label>
                                                <input type="number" name="maktab_c_double_pkr" class="form-control" placeholder="0" value="{{ old('maktab_c_double_pkr', $package->maktab_c_double_pkr ?? '') }}">
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label small fw-bold">Double (USD $)</label>
                                                <input type="number" name="maktab_c_double_usd" class="form-control" placeholder="0" value="{{ old('maktab_c_double_usd', $package->maktab_c_double_usd ?? '') }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Maktab A Rates (Optional Comparison) --}}
                                <div class="col-md-6">
                                    <div class="p-3 border rounded bg-light">
                                        <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">📍 MAKTAB A (ZONE 1 OR 2) RATES (Optional)</h6>
                                        <div class="row g-2 mb-2">
                                            <div class="col-6">
                                                <label class="form-label small fw-bold">Quad / Sharing (PKR)</label>
                                                <input type="number" name="maktab_a_quad_pkr" class="form-control" placeholder="0" value="{{ old('maktab_a_quad_pkr', $package->maktab_a_quad_pkr ?? '') }}">
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label small fw-bold">Quad / Sharing (USD $)</label>
                                                <input type="number" name="maktab_a_quad_usd" class="form-control" placeholder="0" value="{{ old('maktab_a_quad_usd', $package->maktab_a_quad_usd ?? '') }}">
                                            </div>
                                        </div>
                                        <div class="row g-2 mb-2">
                                            <div class="col-6">
                                                <label class="form-label small fw-bold">Triple (PKR)</label>
                                                <input type="number" name="maktab_a_triple_pkr" class="form-control" placeholder="0" value="{{ old('maktab_a_triple_pkr', $package->maktab_a_triple_pkr ?? '') }}">
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label small fw-bold">Triple (USD $)</label>
                                                <input type="number" name="maktab_a_triple_usd" class="form-control" placeholder="0" value="{{ old('maktab_a_triple_usd', $package->maktab_a_triple_usd ?? '') }}">
                                            </div>
                                        </div>
                                        <div class="row g-2">
                                            <div class="col-6">
                                                <label class="form-label small fw-bold">Double (PKR)</label>
                                                <input type="number" name="maktab_a_double_pkr" class="form-control" placeholder="0" value="{{ old('maktab_a_double_pkr', $package->maktab_a_double_pkr ?? '') }}">
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label small fw-bold">Double (USD $)</label>
                                                <input type="number" name="maktab_a_double_usd" class="form-control" placeholder="0" value="{{ old('maktab_a_double_usd', $package->maktab_a_double_usd ?? '') }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Room Types from Room Type CRUD --}}
                            <h5 class="section-subhead">🛏️ Room Types (From Room Type CRUD)</h5>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Package Room Type</label>
                                    <select name="room_type" class="form-select">
                                        <option value="">-- Select Room Type --</option>
                                        @php $curRoomType = old('room_type', $package->room_type); @endphp
                                        @foreach ($roomTypes as $rt)
                                            <option value="{{ $rt->name }}" {{ $curRoomType == $rt->name ? 'selected' : '' }}>
                                                {{ $rt->name }} ({{ $rt->capacity }} {{ $rt->capacity > 1 ? 'Beds/Pax' : 'Bed/Pax' }})
                                            </option>
                                        @endforeach
                                        @if ($curRoomType && !$roomTypes->contains('name', $curRoomType))
                                            <option value="{{ $curRoomType }}" selected>{{ $curRoomType }}</option>
                                        @endif
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Azizia Room Type</label>
                                    <select name="azizia_room_type" class="form-select">
                                        <option value="">-- Select Azizia Room Type --</option>
                                        @php $curAzRoomType = old('azizia_room_type', $package->azizia_room_type); @endphp
                                        @foreach ($roomTypes as $rt)
                                            <option value="{{ $rt->name }}" {{ $curAzRoomType == $rt->name ? 'selected' : '' }}>
                                                {{ $rt->name }} ({{ $rt->capacity }} {{ $rt->capacity > 1 ? 'Beds/Pax' : 'Bed/Pax' }})
                                            </option>
                                        @endforeach
                                        @if ($curAzRoomType && !$roomTypes->contains('name', $curAzRoomType))
                                            <option value="{{ $curAzRoomType }}" selected>{{ $curAzRoomType }}</option>
                                        @endif
                                    </select>
                                </div>
                            </div>

                            {{-- Azizia Separate Room Addon --}}
                            <h5 class="section-subhead">🏢 Azizia Separate Room Add-On Rates</h5>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Quad / Sharing (PKR / USD)</label>
                                    <div class="input-group">
                                        <input type="number" name="azizia_quad_pkr" class="form-control" placeholder="PKR" value="{{ old('azizia_quad_pkr', $package->azizia_quad_pkr ?? '') }}">
                                        <span class="input-group-text">$</span>
                                        <input type="number" name="azizia_quad_usd" class="form-control" placeholder="USD" value="{{ old('azizia_quad_usd', $package->azizia_quad_usd ?? '') }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Triple (PKR / USD)</label>
                                    <div class="input-group">
                                        <input type="number" name="azizia_triple_pkr" class="form-control" placeholder="PKR" value="{{ old('azizia_triple_pkr', $package->azizia_triple_pkr ?? '') }}">
                                        <span class="input-group-text">$</span>
                                        <input type="number" name="azizia_triple_usd" class="form-control" placeholder="USD" value="{{ old('azizia_triple_usd', $package->azizia_triple_usd ?? '') }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Double (PKR / USD)</label>
                                    <div class="input-group">
                                        <input type="number" name="azizia_double_pkr" class="form-control" placeholder="PKR" value="{{ old('azizia_double_pkr', $package->azizia_double_pkr ?? '') }}">
                                        <span class="input-group-text">$</span>
                                        <input type="number" name="azizia_double_usd" class="form-control" placeholder="USD" value="{{ old('azizia_double_usd', $package->azizia_double_usd ?? '') }}">
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-outline-secondary" onclick="bootstrap.Tab.getOrCreateInstance(document.querySelector('button[data-bs-target=\'#tab-package\']')).show()">
                                    <i class="mdi mdi-arrow-left me-1"></i> Prev
                                </button>
                                <button type="button" class="btn btn-primary" onclick="bootstrap.Tab.getOrCreateInstance(document.querySelector('button[data-bs-target=\'#tab-qurbani\']')).show()">
                                    Next: Qurbani <i class="mdi mdi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>

                        {{-- ═════════════════════════════════════════
                             TAB 3: QURBANI
                        ═════════════════════════════════════════ --}}
                        <div class="tab-pane fade card-body" id="tab-qurbani">
                            <h5 class="section-subhead">🐑 Qurbani Policy & Charges</h5>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Qurbani Status in Package</label>
                                    <select name="qurbani_status" class="form-select">
                                        <option value="Not Included (Nusuk Masar System)" {{ old('qurbani_status', $package->qurbani_status) == 'Not Included (Nusuk Masar System)' ? 'selected' : '' }}>
                                            Not Included (Nusuk Masar System)
                                        </option>
                                        <option value="Included in Package" {{ old('qurbani_status', $package->qurbani_status) == 'Included in Package' ? 'selected' : '' }}>
                                            Included in Package
                                        </option>
                                        <option value="Separate Optional Add-on" {{ old('qurbani_status', $package->qurbani_status) == 'Separate Optional Add-on' ? 'selected' : '' }}>
                                            Separate Optional Add-on
                                        </option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Estimated Qurbani Charges (Per Person SAR / PKR)</label>
                                    <input type="number" name="qurbani_charges" class="form-control" placeholder="e.g. 750" value="{{ old('qurbani_charges', $package->qurbani_charges ?? 0) }}">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">Qurbani Notice Text (Appears in Brochure)</label>
                                    <textarea name="qurbani_note" class="form-control" rows="3">{{ old('qurbani_note', $package->qurbani_note ?? 'Qurbani is not included in the package. Qurbani charges will be added separately as per the applicable charges in the Nusuk Masar system.') }}</textarea>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-outline-secondary" onclick="bootstrap.Tab.getOrCreateInstance(document.querySelector('button[data-bs-target=\'#tab-camp\']')).show()">
                                    <i class="mdi mdi-arrow-left me-1"></i> Prev
                                </button>
                                <button type="button" class="btn btn-primary" onclick="bootstrap.Tab.getOrCreateInstance(document.querySelector('button[data-bs-target=\'#tab-accommodation\']')).show()">
                                    Next: Accommodation <i class="mdi mdi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>

                        {{-- ═════════════════════════════════════════
                             TAB 4: ACCOMMODATION & ITINERARY
                        ═════════════════════════════════════════ --}}
                        {{-- ═════════════════════════════════════════
                             TAB 4: ACCOMMODATION & ITINERARY
                        ═════════════════════════════════════════ --}}
                        <div class="tab-pane fade card-body" id="tab-accommodation">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h5 class="section-subhead m-0">🏨 Stay Schedule (Makkah, Azizia, Hajj Days, Madinah)</h5>
                                    <small class="text-muted">Select place/city to automatically filter hotels from Hotel CRUD</small>
                                </div>
                                <button type="button" class="btn btn-primary btn-sm" id="add-accommodation-btn">
                                    <i class="mdi mdi-plus me-1"></i> Add Stay Row
                                </button>
                            </div>

                            <div id="accommodations-container">
                                @php
                                    if (old('accommodations') !== null) {
                                        $accs = collect(old('accommodations'))->map(fn($item) => (object) [
                                            'place' => $item['place'] ?? '',
                                            'package_a_hotel' => $item['package_a']['hotel'] ?? '',
                                            'hotel' => $item['package_a']['hotel'] ?? '',
                                            'check_in' => $item['check_in'] ?? '',
                                            'check_out' => $item['check_out'] ?? '',
                                            'note' => $item['note'] ?? '',
                                            'sharing' => $item['sharing'] ?? '',
                                            'food_package' => $item['food_package'] ?? '',
                                            'package_a_food_package' => $item['food_package'] ?? '',
                                            'sharing_type' => $item['sharing_type'] ?? '',
                                        ]);
                                    } else {
                                        $accs = $package->accommodations ?? collect();
                                    }
                                @endphp

                                <div id="accommodations-empty-state" class="text-center text-muted border border-dashed rounded p-4 bg-light {{ $accs->count() > 0 ? 'd-none' : '' }}">
                                    <i class="mdi mdi-bed-outline fs-2 d-block mb-1"></i>
                                    <div class="fw-semibold">No stay rows added yet.</div>
                                    <small>Click <strong>"Add Stay Row"</strong> above to add accommodation details.</small>
                                </div>

                                @foreach ($accs as $idx => $acc)
                                    @php
                                        $curPlace = $acc->place ?? '';
                                        $curHotel = $acc->package_a_hotel ?? ($acc->hotel ?? '');
                                    @endphp
                                    <div class="accommodation-row border rounded p-3 mb-3 bg-light" data-row-index="{{ $idx }}">
                                        <div class="d-flex justify-content-between align-items-center mb-2 pb-1 border-bottom">
                                            <span class="badge bg-dark stay-segment-badge">Stay Segment #{{ $loop->iteration }}</span>
                                            <button type="button" class="btn btn-outline-danger btn-sm remove-acc-btn py-0 px-2" style="font-size:12px;">
                                                <i class="mdi mdi-delete-outline"></i> Remove
                                            </button>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-md-3">
                                                <label class="form-label fw-bold small">Segment / Place</label>
                                                <div class="input-group input-group-sm">
                                                    <select class="form-select acc-place-select" style="max-width:110px;">
                                                        <option value="">Place...</option>
                                                        <option value="MAKKAH" {{ str_contains(strtoupper($curPlace), 'MAKKAH') || str_contains(strtoupper($curPlace), 'MECCA') ? 'selected' : '' }}>Makkah</option>
                                                        <option value="AZIZIA" {{ str_contains(strtoupper($curPlace), 'AZIZIA') || str_contains(strtoupper($curPlace), 'AZIZIYA') ? 'selected' : '' }}>Azizia</option>
                                                        <option value="HAJJ - DAYS (MINA / ARAFAT)" {{ str_contains(strtoupper($curPlace), 'MINA') || str_contains(strtoupper($curPlace), 'ARAFAT') ? 'selected' : '' }}>Mina/Arafat</option>
                                                        <option value="MADINAH" {{ str_contains(strtoupper($curPlace), 'MADINAH') || str_contains(strtoupper($curPlace), 'MEDINA') ? 'selected' : '' }}>Madinah</option>
                                                        <option value="OTHER">Other</option>
                                                    </select>
                                                    <input type="text" name="accommodations[{{ $idx }}][place]" class="form-control acc-place-input" placeholder="e.g. MAKKAH - HOTEL NAME" value="{{ $curPlace }}">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label fw-bold small">Hotel / Building</label>
                                                <select class="form-select form-select-sm acc-hotel-select mb-1" data-selected="{{ $curHotel }}">
                                                    <option value="">-- Select Place First --</option>
                                                </select>
                                                <input type="text" name="accommodations[{{ $idx }}][package_a][hotel]" class="form-control form-control-sm acc-hotel-input" placeholder="Hotel / Building Name" value="{{ $curHotel }}">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label fw-bold small">Arrival Date & Hijri</label>
                                                <input type="date" name="accommodations[{{ $idx }}][check_in]" class="form-control form-control-sm mb-1 acc-check-in" value="{{ $acc->check_in ? \Carbon\Carbon::parse($acc->check_in)->format('Y-m-d') : '' }}">
                                                <input type="text" name="accommodations[{{ $idx }}][note]" class="form-control form-control-sm acc-check-in-hijri" placeholder="Hijri (auto from date)" value="{{ $acc->note ?? '' }}">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label fw-bold small">Departure Date & Hijri</label>
                                                <input type="date" name="accommodations[{{ $idx }}][check_out]" class="form-control form-control-sm mb-1 acc-check-out" value="{{ $acc->check_out ? \Carbon\Carbon::parse($acc->check_out)->format('Y-m-d') : '' }}">
                                                <input type="text" name="accommodations[{{ $idx }}][sharing]" class="form-control form-control-sm acc-check-out-hijri" placeholder="Hijri (auto from date)" value="{{ $acc->sharing ?? '' }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold small">Meal Plan</label>
                                                <input type="text" name="accommodations[{{ $idx }}][food_package]" class="form-control form-control-sm" placeholder="e.g. FULL BOARD" value="{{ $acc->food_package ?? ($acc->package_a_food_package ?? '') }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold small">Meal Detail Note</label>
                                                <input type="text" name="accommodations[{{ $idx }}][sharing_type]" class="form-control form-control-sm" placeholder="e.g. Breakfast, Lunch, Dinner Asian Meal" value="{{ $acc->sharing_type ?? '' }}">
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-outline-secondary" onclick="bootstrap.Tab.getOrCreateInstance(document.querySelector('button[data-bs-target=\'#tab-qurbani\']')).show()">
                                    <i class="mdi mdi-arrow-left me-1"></i> Prev
                                </button>
                                <button type="button" class="btn btn-primary" onclick="bootstrap.Tab.getOrCreateInstance(document.querySelector('button[data-bs-target=\'#tab-terms\']')).show()">
                                    Next: Inclusions & Terms <i class="mdi mdi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>

                        {{-- ═════════════════════════════════════════
                             TAB 5: INCLUSIONS & INSTRUCTIONS
                        ═════════════════════════════════════════ --}}
                        <div class="tab-pane fade card-body" id="tab-terms">
                            <h5 class="section-subhead">📜 Package Inclusions, Instructions & Notes</h5>

                            @php
                                $inclContent = $package->terms->content ?? (is_array($package->package_included_points) ? implode("\n", $package->package_included_points) : ($package->package_included_points ?? ''));
                                $instContent = is_array($package->instructions_points) ? implode("\n", $package->instructions_points) : ($package->instructions_points ?? '');
                                $docContent = $package->documents_required ?? '';
                                $noteContent = $package->notes ?? ($package->important_note ?? '');
                            @endphp

                            <div class="row g-4 mb-4">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Package Included (One per line)</label>
                                    <textarea name="terms_content" class="form-control" rows="8">{{ old('terms_content', $inclContent) }}</textarea>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Instructions & Guidelines (One per line)</label>
                                    <textarea name="instructions_content" class="form-control" rows="8">{{ old('instructions_content', $instContent) }}</textarea>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Documents Required (One per line)</label>
                                    <textarea name="documents_required" class="form-control" rows="8">{{ old('documents_required', $docContent) }}</textarea>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold">Important Notes & Disclaimer</label>
                                <textarea name="notes" class="form-control" rows="4">{{ old('notes', $noteContent) }}</textarea>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-outline-secondary" onclick="bootstrap.Tab.getOrCreateInstance(document.querySelector('button[data-bs-target=\'#tab-accommodation\']')).show()">
                                    <i class="mdi mdi-arrow-left me-1"></i> Prev
                                </button>
                                <button type="button" class="btn btn-primary" onclick="bootstrap.Tab.getOrCreateInstance(document.querySelector('button[data-bs-target=\'#tab-transport\']')).show()">
                                    Next: Transport <i class="mdi mdi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>

                        {{-- ═════════════════════════════════════════
                             TAB 6: TRANSPORT & FLIGHTS
                        ═════════════════════════════════════════ --}}
                        <div class="tab-pane fade card-body" id="tab-transport">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h5 class="section-subhead m-0">🚌 Transport & Flight Routes</h5>
                                    <small class="text-muted">Select Transport Sector & Vehicle from Routes / Travel Routes / Vehicles CRUD</small>
                                </div>
                                <button type="button" class="btn btn-primary btn-sm" id="add-transport-btn">
                                    <i class="mdi mdi-plus me-1"></i> Add Transport Row
                                </button>
                            </div>

                            @php
                                if (old('transports') !== null) {
                                    $savedTransports = collect(old('transports'))->map(fn($item) => (object) [
                                        'route' => $item['route'] ?? '',
                                        'vehicle' => $item['vehicle'] ?? '',
                                        'type' => $item['type'] ?? '',
                                    ]);
                                } else {
                                    $savedTransports = $package->transports ?? collect();
                                }
                                if ($savedTransports->count() === 0) {
                                    $savedTransports = collect([(object) [
                                        'route' => '',
                                        'vehicle' => '',
                                        'type' => '',
                                    ]]);
                                }
                                $transportServiceOptions = [
                                    'Full Complete Hajj Transport',
                                    'Group',
                                    'Private',
                                    'Economy',
                                    'Shuttle Service',
                                    'VIP Transport',
                                ];
                                $allKnownRoutes = $travelRoutes->pluck('name')->merge($routes->pluck('formatted_route'));
                                $allKnownVehicles = $vehicles->pluck('vehicle_type');
                            @endphp

                            <div id="transports-container">
                                <div id="transports-empty-state" class="text-center text-muted border border-dashed rounded p-4 bg-light d-none">
                                    <i class="mdi mdi-bus-outline fs-2 d-block mb-1"></i>
                                    <div class="fw-semibold">No transport sectors added yet.</div>
                                    <small>Click <strong>"Add Transport Row"</strong> above to select from Route / Travel Route CRUD.</small>
                                </div>

                                @foreach ($savedTransports as $tIdx => $tr)
                                    @php
                                        $trRoute = $tr->route ?? '';
                                        $trVehicle = $tr->vehicle ?? '';
                                        $trType = $tr->type ?? '';
                                    @endphp
                                    <div class="transport-row border rounded p-3 mb-3 bg-light" data-row-index="{{ $tIdx }}">
                                        <div class="d-flex justify-content-between align-items-center mb-2 pb-1 border-bottom">
                                            <span class="badge bg-dark transport-segment-badge">Transport #{{ $loop->iteration }}</span>
                                            <button type="button" class="btn btn-outline-danger btn-sm remove-tr-btn py-0 px-2" style="font-size:12px;">
                                                <i class="mdi mdi-delete-outline"></i> Remove
                                            </button>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label class="form-label fw-bold small">Transport Sector (Route CRUD)</label>
                                                <select name="transports[{{ $tIdx }}][route]" class="form-select form-select-sm tr-route-select">
                                                    <option value="">-- Select Transport Sector --</option>
                                                    @if ($travelRoutes->count())
                                                        <optgroup label="Travel Routes (Sectors)">
                                                            @foreach ($travelRoutes as $trm)
                                                                <option value="{{ $trm->name }}"
                                                                    data-vehicle="{{ $trm->vehicle->vehicle_type ?? '' }}"
                                                                    data-service="{{ $trm->sharing_type ?? '' }}"
                                                                    {{ $trRoute == $trm->name ? 'selected' : '' }}>
                                                                    {{ $trm->name }}
                                                                </option>
                                                            @endforeach
                                                        </optgroup>
                                                    @endif
                                                    @if ($routes->count())
                                                        <optgroup label="Individual Routes">
                                                            @foreach ($routes as $rtItem)
                                                                @php $rFormatted = $rtItem->formatted_route; @endphp
                                                                <option value="{{ $rFormatted }}" {{ $trRoute == $rFormatted ? 'selected' : '' }}>
                                                                    {{ $rFormatted }}
                                                                </option>
                                                            @endforeach
                                                        </optgroup>
                                                    @endif
                                                    @if ($trRoute && !$allKnownRoutes->contains($trRoute))
                                                        <option value="{{ $trRoute }}" selected>{{ $trRoute }}</option>
                                                    @endif
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label fw-bold small">Vehicle Type (Vehicle CRUD)</label>
                                                <select name="transports[{{ $tIdx }}][vehicle]" class="form-select form-select-sm tr-vehicle-select">
                                                    <option value="">-- Select Vehicle --</option>
                                                    @foreach ($vehicles as $veh)
                                                        <option value="{{ $veh->vehicle_type }}" {{ $trVehicle == $veh->vehicle_type ? 'selected' : '' }}>
                                                            {{ $veh->vehicle_type }}{{ $veh->brand_name ? ' (' . $veh->brand_name . ')' : '' }}
                                                        </option>
                                                    @endforeach
                                                    @if ($trVehicle && !$allKnownVehicles->contains($trVehicle))
                                                        <option value="{{ $trVehicle }}" selected>{{ $trVehicle }}</option>
                                                    @endif
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label fw-bold small">Transport Service</label>
                                                <select name="transports[{{ $tIdx }}][type]" class="form-select form-select-sm tr-service-select">
                                                    <option value="">-- Select Service --</option>
                                                    @foreach ($transportServiceOptions as $srv)
                                                        <option value="{{ $srv }}" {{ $trType == $srv ? 'selected' : '' }}>{{ $srv }}</option>
                                                    @endforeach
                                                    @if ($trType && !in_array($trType, $transportServiceOptions, true))
                                                        <option value="{{ $trType }}" selected>{{ $trType }}</option>
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-outline-secondary" onclick="bootstrap.Tab.getOrCreateInstance(document.querySelector('button[data-bs-target=\'#tab-terms\']')).show()">
                                    <i class="mdi mdi-arrow-left me-1"></i> Prev
                                </button>
                                <button type="button" class="btn btn-primary" onclick="bootstrap.Tab.getOrCreateInstance(document.querySelector('button[data-bs-target=\'#tab-training\']')).show()">
                                    Next: Training & Gifts <i class="mdi mdi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>

                        {{-- ═════════════════════════════════════════
                             TAB 7: TRAINING & GIFTS
                        ═════════════════════════════════════════ --}}
                        <div class="tab-pane fade card-body" id="tab-training">
                            <h5 class="section-subhead">🎁 Hajj Training Sessions & Gifts</h5>

                            @php
                                $selectedSessions = $package->trainingSessions->pluck('id')->toArray();
                                $selectedGiveaways = $package->giveaways->pluck('id')->toArray();
                            @endphp

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Select Training Sessions</label>
                                    <select name="training_sessions[]" class="form-select" multiple size="4">
                                        @foreach ($trainingSessions as $session)
                                            <option value="{{ $session->id }}" {{ in_array($session->id, $selectedSessions) ? 'selected' : '' }}>
                                                {{ $session->title ?? $session->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">Hold Ctrl to select multiple sessions</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Select Giveaways & Gifts</label>
                                    <select name="giveaways[]" class="form-select" multiple size="4">
                                        @foreach ($giveaways as $giveaway)
                                            <option value="{{ $giveaway->id }}" {{ in_array($giveaway->id, $selectedGiveaways) ? 'selected' : '' }}>
                                                {{ $giveaway->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">Hold Ctrl to select multiple gifts</small>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-outline-secondary" onclick="bootstrap.Tab.getOrCreateInstance(document.querySelector('button[data-bs-target=\'#tab-transport\']')).show()">
                                    <i class="mdi mdi-arrow-left me-1"></i> Prev
                                </button>
                                <button type="submit" class="btn btn-success px-5 fw-bold">
                                    <i class="mdi mdi-check-circle me-1"></i> UPDATE PACKAGE
                                </button>
                            </div>
                        </div>

                    </div>
                </form>

            </div>
        </div>
    </div>

    <script>
        const allHotels = @json($hotels ?? []);

        const HIJRI_MONTH_NAMES = {
            1: 'Muharram', 2: 'Safar', 3: 'Rabi-I', 4: 'Rabi-II',
            5: 'Jamadi-I', 6: 'Jamadi-II', 7: 'Rajab', 8: 'Shaban',
            9: 'Ramadan', 10: 'Shawwal', 11: 'Zilqaida', 12: 'Zilhajj'
        };

        // Umm Al-Qura month start dates (synchronized with HotelSale::ummAlQuraMonthStarts)
        const UMM_AL_QURA_MONTH_STARTS = {
            '1447-09': '2026-02-18', '1447-10': '2026-03-20', '1447-11': '2026-04-18', '1447-12': '2026-05-18',
            '1448-01': '2026-06-16', '1448-02': '2026-07-16', '1448-03': '2026-08-14', '1448-04': '2026-09-13',
            '1448-05': '2026-10-12', '1448-06': '2026-11-11', '1448-07': '2026-12-10', '1448-08': '2027-01-09',
            '1448-09': '2027-02-08', '1448-10': '2027-03-10',
            '1448-11': '2027-04-08',
            '1448-12': '2027-05-07',
            '1449-01': '2027-06-06', '1449-11': '2028-03-28', '1449-12': '2028-04-26',
            '1450-01': '2028-05-26', '1450-11': '2029-04-16', '1450-12': '2029-05-15'
        };

        function kuwaitiHijri(year, month, day) {
            let jd;
            const y = year, m = month, d = day;
            if ((y > 1582) || ((y === 1582) && (m > 10)) || ((y === 1582) && (m === 10) && (d > 14))) {
                jd = Math.trunc((1461 * (y + 4800 + Math.trunc((m - 14) / 12))) / 4) +
                     Math.trunc((367 * (m - 2 - 12 * Math.trunc((m - 14) / 12))) / 12) -
                     Math.trunc((3 * Math.trunc((y + 4900 + Math.trunc((m - 14) / 12)) / 100)) / 4) +
                     d - 32075;
            } else {
                jd = 367 * y - Math.trunc((7 * (y + 5001 + Math.trunc((m - 9) / 7))) / 4) +
                     Math.trunc((275 * m) / 9) + d + 1729777;
            }

            let l = jd - 1948440 + 10632;
            const n = Math.trunc((l - 1) / 10631);
            l = l - 10631 * n + 354;
            const j = Math.trunc((10985 - l) / 5316) * Math.trunc((50 * l) / 17719) +
                      Math.trunc(l / 5670) * Math.trunc((43 * l) / 15238);
            l = l - Math.trunc((30 - j) / 15) * Math.trunc((17719 * j) / 50) -
                Math.trunc(j / 16) * Math.trunc((15238 * j) / 43) + 29;
            const hm = Math.trunc((24 * l) / 709);
            const hd = l - Math.trunc((709 * hm) / 24);
            const hy = 30 * n + j - 30;

            return `${String(hd).padStart(2, '0')} ${HIJRI_MONTH_NAMES[hm] || ('M' + hm)} ${hy}`;
        }

        function gregorianToHijri(dateStr) {
            if (!dateStr) return '';
            try {
                const parts = dateStr.trim().split('-');
                if (parts.length !== 3) return '';
                const y = parseInt(parts[0], 10);
                const m = parseInt(parts[1], 10);
                const d = parseInt(parts[2], 10);
                if (isNaN(y) || isNaN(m) || isNaN(d)) return '';

                const targetDate = `${String(y).padStart(4, '0')}-${String(m).padStart(2, '0')}-${String(d).padStart(2, '0')}`;

                // 1. Check Umm Al-Qura month start table
                const keys = Object.keys(UMM_AL_QURA_MONTH_STARTS).sort();
                for (let i = 0; i < keys.length; i++) {
                    const currKey = keys[i];
                    const currDate = UMM_AL_QURA_MONTH_STARTS[currKey];
                    const nextDate = keys[i + 1] ? UMM_AL_QURA_MONTH_STARTS[keys[i + 1]] : null;

                    if (targetDate >= currDate && (!nextDate || targetDate < nextDate)) {
                        const d1 = new Date(currDate + 'T00:00:00Z');
                        const d2 = new Date(targetDate + 'T00:00:00Z');
                        const diffDays = Math.round((d2 - d1) / (1000 * 60 * 60 * 24));
                        const hDay = diffDays + 1;
                        if (hDay >= 1 && hDay <= 30) {
                            const [hYear, hMonthStr] = currKey.split('-');
                            const hMonth = parseInt(hMonthStr, 10);
                            return `${String(hDay).padStart(2, '0')} ${HIJRI_MONTH_NAMES[hMonth] || ('M' + hMonth)} ${hYear}`;
                        }
                        break;
                    }
                }

                // 2. Try modern browser Intl API (Saudi Umm Al-Qura)
                if (typeof Intl !== 'undefined' && Intl.DateTimeFormat) {
                    try {
                        const dateObj = new Date(Date.UTC(y, m - 1, d, 12, 0, 0));
                        const formatter = new Intl.DateTimeFormat('en-u-ca-islamic-umalqura-nu-latn', {
                            day: 'numeric',
                            month: 'numeric',
                            year: 'numeric',
                            timeZone: 'UTC'
                        });
                        const fParts = formatter.formatToParts(dateObj);
                        let hDay = null, hMonth = null, hYear = null;
                        for (const p of fParts) {
                            if (p.type === 'day') hDay = parseInt(p.value, 10);
                            if (p.type === 'month') hMonth = parseInt(p.value, 10);
                            if (p.type === 'year') hYear = parseInt(p.value, 10);
                        }
                        if (hDay && hMonth && hYear && HIJRI_MONTH_NAMES[hMonth]) {
                            return `${String(hDay).padStart(2, '0')} ${HIJRI_MONTH_NAMES[hMonth]} ${hYear}`;
                        }
                    } catch (err) {}
                }

                // 3. Fallback to Kuwaiti mathematical formula
                return kuwaitiHijri(y, m, d);
            } catch (e) {
                return '';
            }
        }

        function hotelMatchesPlace(hotelPlace, placeVal) {
            const hp = (hotelPlace || '').trim().toLowerCase();
            const pc = (placeVal || '').trim().toLowerCase();
            if (!pc) return false;

            if (pc.includes('makkah') || pc.includes('mecca')) {
                return hp.includes('makkah') || hp.includes('mecca');
            }
            if (pc.includes('madinah') || pc.includes('medina')) {
                return hp.includes('madinah') || hp.includes('medina');
            }
            if (pc.includes('azizia') || pc.includes('aziziya')) {
                return hp.includes('azizia') || hp.includes('aziziya');
            }
            if (pc.includes('mina') || pc.includes('arafat') || pc.includes('hajj')) {
                return hp.includes('mina') || hp.includes('arafat') || hp.includes('hajj');
            }
            return hp !== '' && hp.includes(pc);
        }

        function filterHotelsForSelect(selectEl, placeVal, preferredVal) {
            if (!selectEl) return;
            const currentVal = preferredVal !== undefined ? preferredVal : selectEl.value;
            const placeClean = (placeVal || '').trim();

            selectEl.innerHTML = '';

            if (!placeClean) {
                const emptyOpt = document.createElement('option');
                emptyOpt.value = '';
                emptyOpt.textContent = '-- Select Place First --';
                selectEl.appendChild(emptyOpt);
                return;
            }

            const matchedHotels = allHotels.filter(h => hotelMatchesPlace(h.place, placeClean));

            const placeholderOpt = document.createElement('option');
            placeholderOpt.value = '';
            placeholderOpt.textContent = matchedHotels.length > 0
                ? '-- Select Hotel --'
                : `-- No hotels found for "${placeClean}" --`;
            selectEl.appendChild(placeholderOpt);

            matchedHotels.forEach(h => {
                const opt = document.createElement('option');
                opt.value = h.name;
                opt.textContent = `${h.name} (${h.place || 'Hotel'})`;
                opt.dataset.place = (h.place || '').toLowerCase();
                if (h.name === currentVal) {
                    opt.selected = true;
                }
                selectEl.appendChild(opt);
            });
        }

        function updateEmptyState() {
            const emptyState = document.getElementById('accommodations-empty-state');
            if (!emptyState) return;
            const rowCount = document.querySelectorAll('#accommodations-container .accommodation-row').length;
            emptyState.classList.toggle('d-none', rowCount > 0);
        }

        function bindAccommodationRowEvents(rowEl) {
            const placeSel = rowEl.querySelector('.acc-place-select');
            const placeInput = rowEl.querySelector('.acc-place-input');
            const hotelSel = rowEl.querySelector('.acc-hotel-select');
            const hotelInput = rowEl.querySelector('.acc-hotel-input');
            const checkInInput = rowEl.querySelector('.acc-check-in');
            const checkInHijri = rowEl.querySelector('.acc-check-in-hijri');
            const checkOutInput = rowEl.querySelector('.acc-check-out');
            const checkOutHijri = rowEl.querySelector('.acc-check-out-hijri');

            const handlePlaceChange = (newPlace) => {
                const prevHotel = hotelInput ? hotelInput.value : '';
                filterHotelsForSelect(hotelSel, newPlace, prevHotel);

                // Clear hotel input if it belonged to a different place's hotel
                if (hotelInput && prevHotel) {
                    const existingHotel = allHotels.find(h => h.name === prevHotel);
                    if (existingHotel && !hotelMatchesPlace(existingHotel.place, newPlace)) {
                        hotelInput.value = '';
                        if (hotelSel) hotelSel.value = '';
                    }
                }
            };

            if (placeSel && placeInput) {
                placeSel.addEventListener('change', function() {
                    if (this.value === 'OTHER') {
                        placeInput.value = '';
                        placeInput.focus();
                    } else {
                        placeInput.value = this.value;
                    }
                    handlePlaceChange(placeInput.value);
                });

                placeInput.addEventListener('input', function() {
                    handlePlaceChange(this.value);
                });
            }

            if (hotelSel && hotelInput) {
                hotelSel.addEventListener('change', function() {
                    hotelInput.value = this.value || '';
                });
            }

            const bindHijriAuto = (dateEl, hijriEl) => {
                if (!dateEl || !hijriEl) return;
                const syncHijri = () => {
                    hijriEl.value = dateEl.value ? gregorianToHijri(dateEl.value) : '';
                };
                dateEl.addEventListener('change', syncHijri);
                dateEl.addEventListener('input', syncHijri);

                if (dateEl.value && !hijriEl.value) {
                    syncHijri();
                }
            };

            bindHijriAuto(checkInInput, checkInHijri);
            bindHijriAuto(checkOutInput, checkOutHijri);

            // Initial filter based on current place value
            if (hotelSel) {
                const preferred = hotelSel.dataset.selected || (hotelInput ? hotelInput.value : '');
                filterHotelsForSelect(hotelSel, placeInput ? placeInput.value : '', preferred);
            }
        }

        let accCounter = Array.from(document.querySelectorAll('#accommodations-container .accommodation-row'))
            .reduce((max, el) => Math.max(max, (parseInt(el.dataset.rowIndex, 10) || 0) + 1), 0);

        document.getElementById('add-accommodation-btn')?.addEventListener('click', function() {
            const container = document.getElementById('accommodations-container');
            const idx = accCounter++;
            const newIndexNumber = container.querySelectorAll('.accommodation-row').length + 1;

            const html = `
            <div class="accommodation-row border rounded p-3 mb-3 bg-light" data-row-index="${idx}">
                <div class="d-flex justify-content-between align-items-center mb-2 pb-1 border-bottom">
                    <span class="badge bg-dark stay-segment-badge">Stay Segment #${newIndexNumber}</span>
                    <button type="button" class="btn btn-outline-danger btn-sm remove-acc-btn py-0 px-2" style="font-size:12px;">
                        <i class="mdi mdi-delete-outline"></i> Remove
                    </button>
                </div>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-bold small">Segment / Place</label>
                        <div class="input-group input-group-sm">
                            <select class="form-select acc-place-select" style="max-width:110px;">
                                <option value="">Place...</option>
                                <option value="MAKKAH">Makkah</option>
                                <option value="AZIZIA">Azizia</option>
                                <option value="HAJJ - DAYS (MINA / ARAFAT)">Mina/Arafat</option>
                                <option value="MADINAH">Madinah</option>
                                <option value="OTHER">Other</option>
                            </select>
                            <input type="text" name="accommodations[${idx}][place]" class="form-control acc-place-input" placeholder="e.g. MAKKAH - HOTEL NAME">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold small">Hotel / Building</label>
                        <select class="form-select form-select-sm acc-hotel-select mb-1">
                            <option value="">-- Select Place First --</option>
                        </select>
                        <input type="text" name="accommodations[${idx}][package_a][hotel]" class="form-control form-control-sm acc-hotel-input" placeholder="Hotel / Building Name">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold small">Arrival Date & Hijri</label>
                        <input type="date" name="accommodations[${idx}][check_in]" class="form-control form-control-sm mb-1 acc-check-in">
                        <input type="text" name="accommodations[${idx}][note]" class="form-control form-control-sm acc-check-in-hijri" placeholder="Hijri (auto from date)">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold small">Departure Date & Hijri</label>
                        <input type="date" name="accommodations[${idx}][check_out]" class="form-control form-control-sm mb-1 acc-check-out">
                        <input type="text" name="accommodations[${idx}][sharing]" class="form-control form-control-sm acc-check-out-hijri" placeholder="Hijri (auto from date)">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Meal Plan</label>
                        <input type="text" name="accommodations[${idx}][food_package]" class="form-control form-control-sm" placeholder="e.g. FULL BOARD">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Meal Detail Note</label>
                        <input type="text" name="accommodations[${idx}][sharing_type]" class="form-control form-control-sm" placeholder="e.g. Breakfast, Lunch, Dinner Asian Meal">
                    </div>
                </div>
            </div>`;

            container.insertAdjacentHTML('beforeend', html);
            const addedRow = container.lastElementChild;
            bindAccommodationRowEvents(addedRow);
            updateEmptyState();
        });

        document.getElementById('accommodations-container')?.addEventListener('click', function(e) {
            const btn = e.target.closest('.remove-acc-btn');
            if (btn) {
                const row = btn.closest('.accommodation-row');
                if (row) {
                    row.remove();
                    // Renumber stay segment badges
                    document.querySelectorAll('.stay-segment-badge').forEach((badge, i) => {
                        badge.textContent = `Stay Segment #${i + 1}`;
                    });
                    updateEmptyState();
                }
            }
        });

        // Initialize existing rows
        document.querySelectorAll('#accommodations-container .accommodation-row').forEach(row => {
            bindAccommodationRowEvents(row);
        });
        updateEmptyState();

        // ─────────────────────────────────────────
        // TRANSPORT & ROUTES (From CRUD)
        // ─────────────────────────────────────────
        @php
            $travelRoutesJson = ($travelRoutes ?? collect())->map(function ($tr) {
                return [
                    'name' => $tr->name,
                    'vehicle' => $tr->vehicle->vehicle_type ?? '',
                    'service' => $tr->sharing_type ?? '',
                ];
            })->values();
            $routesJson = ($routes ?? collect())->map(function ($r) {
                return $r->formatted_route;
            })->values();
            $vehiclesJson = ($vehicles ?? collect())->map(function ($v) {
                return [
                    'type' => $v->vehicle_type,
                    'label' => $v->vehicle_type . ($v->brand_name ? ' (' . $v->brand_name . ')' : ''),
                ];
            })->values();
        @endphp
        const allTravelRoutes = @json($travelRoutesJson);
        const allRoutes = @json($routesJson);
        const allVehicles = @json($vehiclesJson);
        const transportServices = [
            'Full Complete Hajj Transport',
            'Group',
            'Private',
            'Economy',
            'Shuttle Service',
            'VIP Transport',
        ];

        function escapeAttr(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/"/g, '&quot;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');
        }

        function updateTransportsEmptyState() {
            const emptyState = document.getElementById('transports-empty-state');
            if (!emptyState) return;
            const rowCount = document.querySelectorAll('#transports-container .transport-row').length;
            emptyState.classList.toggle('d-none', rowCount > 0);
        }

        function bindTransportRowEvents(rowEl) {
            const routeSel = rowEl.querySelector('.tr-route-select');
            const vehicleSel = rowEl.querySelector('.tr-vehicle-select');
            const serviceSel = rowEl.querySelector('.tr-service-select');

            if (routeSel) {
                routeSel.addEventListener('change', function() {
                    const opt = this.options[this.selectedIndex];
                    if (!opt) return;
                    const linkedVeh = opt.dataset.vehicle || '';
                    const linkedSrv = opt.dataset.service || '';
                    if (linkedVeh && vehicleSel) {
                        vehicleSel.value = linkedVeh;
                    }
                    if (linkedSrv && serviceSel) {
                        serviceSel.value = linkedSrv;
                    }
                });
            }
        }

        let trCounter = Array.from(document.querySelectorAll('#transports-container .transport-row'))
            .reduce((max, el) => Math.max(max, (parseInt(el.dataset.rowIndex, 10) || 0) + 1), 0);

        document.getElementById('add-transport-btn')?.addEventListener('click', function() {
            const container = document.getElementById('transports-container');
            const idx = trCounter++;
            const newIndexNumber = container.querySelectorAll('.transport-row').length + 1;

            let routeOptionsHtml = '<option value="">-- Select Transport Sector --</option>';
            if (allTravelRoutes.length > 0) {
                routeOptionsHtml += '<optgroup label="Travel Routes (Sectors)">';
                allTravelRoutes.forEach(tr => {
                    routeOptionsHtml += `<option value="${escapeAttr(tr.name)}" data-vehicle="${escapeAttr(tr.vehicle)}" data-service="${escapeAttr(tr.service)}">${escapeAttr(tr.name)}</option>`;
                });
                routeOptionsHtml += '</optgroup>';
            }
            if (allRoutes.length > 0) {
                routeOptionsHtml += '<optgroup label="Individual Routes">';
                allRoutes.forEach(r => {
                    routeOptionsHtml += `<option value="${escapeAttr(r)}">${escapeAttr(r)}</option>`;
                });
                routeOptionsHtml += '</optgroup>';
            }

            let vehicleOptionsHtml = '<option value="">-- Select Vehicle --</option>';
            allVehicles.forEach(v => {
                vehicleOptionsHtml += `<option value="${escapeAttr(v.type)}">${escapeAttr(v.label)}</option>`;
            });

            let serviceOptionsHtml = '<option value="">-- Select Service --</option>';
            transportServices.forEach(s => {
                serviceOptionsHtml += `<option value="${escapeAttr(s)}">${escapeAttr(s)}</option>`;
            });

            const html = `
            <div class="transport-row border rounded p-3 mb-3 bg-light" data-row-index="${idx}">
                <div class="d-flex justify-content-between align-items-center mb-2 pb-1 border-bottom">
                    <span class="badge bg-dark transport-segment-badge">Transport #${newIndexNumber}</span>
                    <button type="button" class="btn btn-outline-danger btn-sm remove-tr-btn py-0 px-2" style="font-size:12px;">
                        <i class="mdi mdi-delete-outline"></i> Remove
                    </button>
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold small">Transport Sector (Route CRUD)</label>
                        <select name="transports[${idx}][route]" class="form-select form-select-sm tr-route-select">
                            ${routeOptionsHtml}
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small">Vehicle Type (Vehicle CRUD)</label>
                        <select name="transports[${idx}][vehicle]" class="form-select form-select-sm tr-vehicle-select">
                            ${vehicleOptionsHtml}
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small">Transport Service</label>
                        <select name="transports[${idx}][type]" class="form-select form-select-sm tr-service-select">
                            ${serviceOptionsHtml}
                        </select>
                    </div>
                </div>
            </div>`;

            container.insertAdjacentHTML('beforeend', html);
            bindTransportRowEvents(container.lastElementChild);
            updateTransportsEmptyState();
        });

        document.getElementById('transports-container')?.addEventListener('click', function(e) {
            const btn = e.target.closest('.remove-tr-btn');
            if (btn) {
                const row = btn.closest('.transport-row');
                if (row) {
                    row.remove();
                    document.querySelectorAll('.transport-segment-badge').forEach((badge, i) => {
                        badge.textContent = `Transport #${i + 1}`;
                    });
                    updateTransportsEmptyState();
                }
            }
        });

        document.querySelectorAll('#transports-container .transport-row').forEach(row => {
            bindTransportRowEvents(row);
        });
        updateTransportsEmptyState();
    </script>
@endsection
