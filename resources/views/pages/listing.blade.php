@extends('layouts.app')

@section('title', 'Luxe Estates - Property Listings')
@section('meta_description', 'Browse available properties and refine your search by location, type, and price.')

@section('content')
    <!-- PAGE HEADER -->
    <x-page-header title="Property Listings" current="Listings" />

    <!-- LISTING LAYOUT -->
    <section class="section-sm">
    <div class="container">
        <div class="listing-layout">

        <!-- SIDEBAR FILTERS -->
        <aside class="filter-sidebar">
            <div class="filter-title">
            <span>Filters</span>
            <button onclick="clearFilters()" style="font-size:0.8rem; color: var(--accent); font-weight:600;">Clear All</button>
            </div>

            <!-- Location -->
            <div class="filter-section">
            <div class="filter-section-title">Location</div>
            <input type="text" id="filter-location" class="form-input" placeholder="Search location..." style="padding: 10px 14px; font-size: 0.88rem;" value="{{ $filters['location'] }}">
            </div>

            <!-- Property Type -->
            <div class="filter-section">
            <div class="filter-section-title">Property Type</div>
            <div class="filter-options">
                @foreach ($types as $propertyType)
                    <label class="filter-option">
                        <input type="checkbox" class="type-check" value="{{ $propertyType->name }}" @checked(in_array($propertyType->name, $filters['types'], true))>
                        {{ $propertyType->name }}
                    </label>
                @endforeach
            </div>
            </div>

            <!-- Status -->
            <div class="filter-section">
            <div class="filter-section-title">Status</div>
            <div class="filter-options">
                <label class="filter-option"><input type="checkbox" class="status-check" value="For Sale" @checked(in_array('For Sale', $filters['statuses'], true))> For Sale</label>
                <label class="filter-option"><input type="checkbox" class="status-check" value="For Rent" @checked(in_array('For Rent', $filters['statuses'], true))> For Rent</label>
            </div>
            </div>

            <!-- Price Range -->
            <div class="filter-section">
            <div class="filter-section-title">Max Price: <strong id="price-display">$5M+</strong></div>
            <div class="price-range">
                <input type="range" id="price-range" min="100000" max="5000000" value="{{ $filters['price'] ?? 5000000 }}" step="100000">
            </div>
            <div class="range-labels">
                <span>$100K</span>
                <span>$5M+</span>
            </div>
            </div>

            <!-- Bedrooms -->
            <div class="filter-section">
            <div class="filter-section-title">Bedrooms</div>
            <div class="filter-options">
                <label class="filter-option"><input type="radio" class="bed-radio" name="beds" value="any" @checked($filters['beds'] === 'any')> Any</label>
                <label class="filter-option"><input type="radio" class="bed-radio" name="beds" value="1" @checked($filters['beds'] === '1')> 1 Bed</label>
                <label class="filter-option"><input type="radio" class="bed-radio" name="beds" value="2" @checked($filters['beds'] === '2')> 2 Beds</label>
                <label class="filter-option"><input type="radio" class="bed-radio" name="beds" value="3" @checked($filters['beds'] === '3')> 3 Beds</label>
                <label class="filter-option"><input type="radio" class="bed-radio" name="beds" value="4+" @checked($filters['beds'] === '4+')> 4+ Beds</label>
            </div>
            </div>

            <button id="apply-filters-btn" class="btn btn-primary" style="width:100%; justify-content: center;" onclick="applyFilters()">Apply Filters</button>
        </aside>

        <!-- MAIN LISTING CONTENT -->
        <div>
            <div class="listing-controls">
            <p class="listing-count" id="listing-count">Loading properties...</p>
            <div style="display: flex; align-items: center; gap: 16px;">
                <div class="view-toggle">
                <button class="view-btn active" id="view-grid" title="Grid View">▦</button>
                <button class="view-btn" id="view-list" title="List View">☰</button>
                </div>
                <div class="listing-sort">
                <select id="sort-select">
                    <option value="default">Sort: Default</option>
                    <option value="price-asc">Price: Low to High</option>
                    <option value="price-desc">Price: High to Low</option>
                    <option value="newest">Newest First</option>
                    <option value="area">Largest Area</option>
                </select>
                </div>
            </div>
            </div>

            <div class="properties-grid listing-grid-4" id="listing-grid">
            <!-- Rendered by JS -->
            <div class="property-card"><div class="card-image skeleton" style="height:200px"></div><div class="card-body"><div class="skeleton" style="height:20px; width:60%; margin-bottom:10px"></div><div class="skeleton" style="height:16px; width:80%"></div></div></div>
            <div class="property-card"><div class="card-image skeleton" style="height:200px"></div><div class="card-body"><div class="skeleton" style="height:20px; width:60%; margin-bottom:10px"></div><div class="skeleton" style="height:16px; width:80%"></div></div></div>
            <div class="property-card"><div class="card-image skeleton" style="height:200px"></div><div class="card-body"><div class="skeleton" style="height:20px; width:60%; margin-bottom:10px"></div><div class="skeleton" style="height:16px; width:80%"></div></div></div>
            <div class="property-card"><div class="card-image skeleton" style="height:200px"></div><div class="card-body"><div class="skeleton" style="height:20px; width:60%; margin-bottom:10px"></div><div class="skeleton" style="height:16px; width:80%"></div></div></div>
            </div>

            <div id="pagination" class="pagination"></div>
        </div>
        </div>
    </div>
    </section>
@endsection

@push('pre-scripts')
    <script>
        window.PROPERTIES = @json($propertyData);
    </script>
@endpush

@push('scripts')
    <script src="{{ asset('js/filter.js') }}"></script>
@endpush
