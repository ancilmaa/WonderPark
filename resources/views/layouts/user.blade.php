<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Account') · REKS Amusement</title>
    <link rel="stylesheet" href="{{ asset('css/user-app-theme.css') }}">
    @stack('styles')
</head>
<body>
<div id="userView">
    <div class="app-frame">
        @include('partials.bottomnav')
        <div class="app-main">
            <div class="phone-head">
                <p>@yield('page-subtitle', 'Manage your account')</p>
                <h2>@yield('page-title', 'Account')</h2>
            </div>
            <div class="app-body @yield('body-class')">
                @if (session('success'))
                    <div class="u-alert success">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="u-alert error">{{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <div class="u-alert error">{{ $errors->first() }}</div>
                @endif
                @yield('content')
            </div>
        </div>
    </div>
</div>
@include('partials.chat-widget')
@include('partials.ui-feedback')
@stack('scripts')
</body>
</html>