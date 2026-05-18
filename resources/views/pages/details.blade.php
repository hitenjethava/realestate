@extends('layouts.app')

@section('title', 'Property Details - Luxe Estates')
@section('meta_description', 'Explore property details, amenities, pricing, and connect with our expert agents.')

@section('content')
    <!-- PROPERTY HEADER -->
    <div class="details-header">
        <div class="container">
            <div class="listing-breadcrumb" style="margin-bottom: 16px;">
            <a href="{{ route('home') }}">Home</a>
            <span class="sep">›</span>
            <a href="{{ route('listing') }}">Listings</a>
            <span class="sep">›</span>
            <span id="bread-title">Property</span>
            </div>
            <div style="display: flex; align-items: flex-start; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
            <div>
                <div id="detail-type" style="margin-bottom: 12px;"></div>
                <h1 id="detail-title">Loading...</h1>
            </div>
            <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                <button class="btn btn-ghost btn-sm" id="detail-fav">🤍 Save</button>
                <button class="btn btn-ghost btn-sm" onclick="shareProperty()">↗ Share</button>
            </div>
            </div>
            <div class="details-meta">
            <div class="location">📍 <span id="detail-location">Loading...</span></div>
            <div class="price" id="detail-price">—</div>
            </div>
        </div>
    </div>

    <!-- DETAILS CONTENT -->
    <section class="section-sm" id="details-content">
        <div class="container">
            <div class="details-layout">
            <!-- LEFT MAIN CONTENT -->
            <div>
                <!-- Gallery -->
                <div class="gallery-main">
                <img id="gallery-main-img" src="" alt="Property" style="transition: opacity 0.3s ease;">
                </div>
                <div class="gallery-thumbnails" id="gallery-thumbs"></div>

                <!-- Specs -->
                <div class="details-info">
                <h2 class="details-section-title">Property Details</h2>
                <div class="details-specs" id="detail-specs"></div>

                <!-- Description -->
                <h2 class="details-section-title">About This Property</h2>
                <p class="description-text" id="detail-description">Loading description...</p>

                <!-- Amenities -->
                <h2 class="details-section-title" style="margin-top: 40px;">Amenities & Features</h2>
                <div class="amenities-grid" id="detail-amenities"></div>
                </div>
            </div>

            <!-- RIGHT SIDEBAR -->
            <div>
                <!-- Agent Card -->
                <div class="details-sidebar-card">
                <h3 style="font-family: var(--font-display); font-size: 1.1rem; margin-bottom: 20px; color: var(--text-primary);">Listed by</h3>
                <div id="agent-card">
                    <!-- Rendered by JS -->
                    <div class="skeleton" style="height: 60px; width: 60px; border-radius: 50%; margin-bottom: 16px;"></div>
                    <div class="skeleton" style="height: 16px; width: 70%; margin-bottom: 32px;"></div>
                    <div class="skeleton" style="height: 48px; border-radius: 24px; margin-bottom: 12px;"></div>
                    <div class="skeleton" style="height: 48px; border-radius: 24px;"></div>
                </div>
                </div>

                <!-- EMI Calculator -->
                <div class="emi-calc" id="emi-calc">
                <h3 style="font-family: var(--font-display); font-size: 1.1rem; margin-bottom: 20px; color: var(--text-primary);">📊 EMI Calculator</h3>
                <div class="form-group">
                    <label class="form-label">Loan Amount ($)</label>
                    <input type="number" id="emi-loan" class="form-input" value="2000000" min="0" step="10000">
                </div>
                <div class="form-group">
                    <label class="form-label">Interest Rate (%/yr)</label>
                    <input type="number" id="emi-rate" class="form-input" value="7" min="1" max="30" step="0.1">
                </div>
                <div class="form-group">
                    <label class="form-label">Loan Tenure (years)</label>
                    <input type="number" id="emi-tenure" class="form-input" value="20" min="1" max="30">
                </div>
                <div class="emi-result" id="emi-result">
                    <div class="emi-monthly">Calculating...</div>
                </div>
                </div>
            </div>
            </div>

            <!-- RELATED PROPERTIES -->
            <div style="margin-top: 60px;">
            <div class="section-header">
                <p class="section-label">✦ You May Also Like</p>
                <h2 class="section-title">Similar Properties</h2>
            </div>
            <div class="properties-grid" id="related-grid"></div>
            </div>
        </div>
    </section>

    <!-- CONTACT AGENT MODAL -->
    <div class="modal-overlay" id="contact-modal">
        <div class="modal">
            <div class="modal-header">
            <h3 style="font-family: var(--font-display); font-size: 1.4rem;">Contact Agent</h3>
            <button class="modal-close" onclick="closeModal('contact-modal')">✕</button>
            </div>
            <form id="contact-agent-form">
            <div class="form-group">
                <label class="form-label">Property</label>
                <input type="text" id="contact-property" class="form-input" readonly style="background: var(--light-grey);">
            </div>
            <div class="form-group">
                <label class="form-label">Your Name *</label>
                <input type="text" id="ca-name" class="form-input" placeholder="John Doe" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email Address *</label>
                <input type="email" id="ca-email" class="form-input" placeholder="you@example.com" required>
            </div>
            <div class="form-group">
                <label class="form-label">Phone Number</label>
                <input type="tel" class="form-input" placeholder="+1 (555) 000-0000">
            </div>
            <div class="form-group">
                <label class="form-label">Message</label>
                <textarea class="form-textarea" placeholder="I'm interested in this property and would like to schedule a viewing..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; font-size: 1rem;">Send Message</button>
            </form>
        </div>
    </div>

@endsection

@push('pre-scripts')
    <script>
        window.PROPERTIES = @json($propertyData);
        window.CURRENT_PROPERTY_ID = {{ $property->id }};
    </script>
@endpush

@push('scripts')
    <script src="{{ asset('js/storage.js') }}"></script>
@endpush
