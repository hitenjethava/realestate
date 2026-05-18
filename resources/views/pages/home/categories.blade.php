<section class="section categories-bg">
    <div class="container">
        <div class="section-header centered">
            <p class="section-label" style="color: rgba(201,168,76,0.8);">✦ Browse By Category</p>
            <h2 class="section-title" style="color: var(--white);">Explore Properties</h2>
            <p class="section-subtitle" style="color: rgba(255,255,255,0.55); margin: 0 auto;">Whether you're looking to buy your forever home, find the perfect rental, or grow your investment portfolio.</p>
        </div>
        <div class="categories-grid">
            <a href="{{ route('listing', ['status' => 'For Sale']) }}" class="category-card fade-in">
                <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=800&q=80" alt="Buy">
                <div class="category-overlay">
                    <div class="category-icon">🏡</div>
                    <div class="category-name">Buy</div>
                    <div class="category-count">1,248 listings available</div>
                </div>
                <div class="category-arrow">→</div>
            </a>
            <a href="{{ route('listing', ['status' => 'For Rent']) }}" class="category-card fade-in delay-2">
                <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=800&q=80" alt="Rent">
                <div class="category-overlay">
                    <div class="category-icon">🔑</div>
                    <div class="category-name">Rent</div>
                    <div class="category-count">892 listings available</div>
                </div>
                <div class="category-arrow">→</div>
            </a>
            <a href="{{ route('listing', ['type' => 'Commercial']) }}" class="category-card fade-in delay-3">
                <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=800&q=80" alt="Commercial">
                <div class="category-overlay">
                    <div class="category-icon">🏢</div>
                    <div class="category-name">Commercial</div>
                    <div class="category-count">315 listings available</div>
                </div>
                <div class="category-arrow">→</div>
            </a>
        </div>
    </div>
</section>
