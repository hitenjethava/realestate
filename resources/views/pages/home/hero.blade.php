<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="hero-label">✦ Discover Your Dream Property</div>
        <h1 class="hero-title">Find Where <em>Life</em><br>Meets Luxury</h1>
        <p class="hero-subtitle">Explore curated properties across the world's most desirable addresses. Your extraordinary home awaits.</p>

        <div class="hero-search">
            <div class="hero-search-tabs">
                <button type="button" class="search-tab active" data-status="For Sale">Buy</button>
                <button type="button" class="search-tab" data-status="For Rent">Rent</button>
            </div>
            <form onsubmit="searchProperties(event)">
                <input type="hidden" name="status" value="For Sale">
                <div class="hero-search-fields">
                    <div class="search-field">
                        <label>Location</label>
                        <input type="text" name="location" placeholder="City, State, or ZIP...">
                    </div>
                    <div class="search-field">
                        <label>Property Type</label>
                        <select name="type">
                            <option value="">Any Type</option>
                            @foreach ($propertyTypes as $propertyType)
                                <option value="{{ $propertyType->name }}">{{ $propertyType->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="search-field">
                        <label>Max Price</label>
                        <select name="price">
                            <option value="">Any Price</option>
                            <option value="500000">$500K</option>
                            <option value="1000000">$1M</option>
                            <option value="2000000">$2M</option>
                            <option value="5000000">$5M+</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary" style="height: 48px; padding: 0 28px;">🔍 Search</button>
                </div>
            </form>
        </div>
    </div>

    <div class="hero-stats">
        <div class="hero-stat">
            <div class="num">12<span>K+</span></div>
            <div class="label">Properties Listed</div>
        </div>
        <div class="hero-stat">
            <div class="num">98<span>%</span></div>
            <div class="label">Client Satisfaction</div>
        </div>
        <div class="hero-stat">
            <div class="num">24<span>+</span></div>
            <div class="label">Cities Covered</div>
        </div>
    </div>

    <div class="hero-scroll">
        <span>SCROLL</span>
        <svg width="16" height="20" viewBox="0 0 16 20" fill="none">
            <path d="M8 1L8 19M8 19L1 12M8 19L15 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>
</section>
