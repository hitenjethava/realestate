<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Luxe Estates')</title>
    <meta name="description" content="@yield('meta_description', 'Premium real estate platform. Find, buy, rent and invest in extraordinary properties worldwide.')">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    @stack('styles')
</head>
<body class="@yield('body_class')">

    <x-header />

    <main>
        @yield('content')
    </main>

    <x-footer />

    <div class="toast-container"></div>

    @php($authenticatedUser = auth()->user())
    @stack('pre-scripts')
    <script>
        window.APP_AUTH = {
            isAuthenticated: {{ $authenticatedUser ? 'true' : 'false' }},
            favorites: @json($authenticatedUser?->favoriteProperties()->pluck('properties.id')->map(fn ($id) => (int) $id)->all() ?? []),
            loginUrl: @json(route('login')),
            csrfToken: @json(csrf_token()),
        };
    </script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    @stack('scripts')
</body>
</html>
