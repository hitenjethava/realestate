<nav class="navbar transparent">
    <div class="navbar-inner">
        <a href="{{ route('home') }}" class="navbar-logo">
            <div class="logo-mark">L</div>
            <span class="logo-text">Luxe<span>Estates</span></span>
        </a>
        <ul class="navbar-nav">
            <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
            <li><a href="{{ route('listing') }}">Listings</a></li>
            <li><a href="{{ route('about') }}">About</a></li>
            <li><a href="{{ route('contact') }}">Contact</a></li>
        </ul>
        <div class="navbar-actions">
            @auth
                @if (auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost btn-sm">Dashboard</a>
                @else
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-ghost btn-sm">Sign Out</button>
                    </form>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Sign In</a>
                <a href="{{ route('admin.login') }}" class="btn btn-ghost btn-sm">Admin Sign In</a>
            @endauth
        </div>
        <button class="hamburger" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>

<div class="mobile-menu">
    <a href="{{ route('home') }}">Home</a>
    <a href="{{ route('listing') }}">Listings</a>
    <a href="{{ route('about') }}">About</a>
    <a href="{{ route('contact') }}">Contact</a>
    @auth
        @if (auth()->user()->is_admin)
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        @else
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="background:none; border:none; padding:0; color:inherit; font:inherit; cursor:pointer;">Sign Out</button>
            </form>
        @endif
    @else
        <a href="{{ route('login') }}">Sign In</a>
        <a href="{{ route('admin.login') }}">Admin Sign In</a>
    @endauth
</div>
