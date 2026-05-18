@props([
    'title',
    'current',
    'subtitle' => null,
    'breadcrumbFirst' => false,
])

<div class="listing-header">
    <div class="container">
        @if ($breadcrumbFirst)
            <div class="listing-breadcrumb" style="margin-bottom: 12px;">
                <a href="{{ route('home') }}">Home</a>
                <span class="sep">›</span>
                <span>{{ $current }}</span>
            </div>
        @endif

        <h1>{{ $title }}</h1>

        @if (! $breadcrumbFirst)
            <div class="listing-breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span class="sep">›</span>
                <span>{{ $current }}</span>
            </div>
        @endif

        @if ($subtitle)
            <p style="color: rgba(255,255,255,0.55); margin-top: 8px;">{{ $subtitle }}</p>
        @endif
    </div>
</div>
