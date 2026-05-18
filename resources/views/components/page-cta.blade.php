@props([
    'title',
    'primaryLabel',
    'primaryRoute',
    'secondaryLabel',
    'secondaryRoute',
])

<section class="cta-section">
    <div class="container">
        <div class="cta-inner">
            <h2 class="cta-title">{{ $title }}</h2>
            <div class="cta-actions">
                <a href="{{ route($primaryRoute) }}" class="btn btn-dark btn-lg">{{ $primaryLabel }}</a>
                <a href="{{ route($secondaryRoute) }}" class="btn btn-ghost btn-lg">{{ $secondaryLabel }}</a>
            </div>
        </div>
    </div>
</section>
