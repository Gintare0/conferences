<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | {{ __('messages.app_name') }}</title>
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">{{ __('messages.app_name') }}</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main-navbar"
                aria-controls="main-navbar" aria-expanded="false">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="main-navbar">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                       href="{{ route('home') }}">{{ __('messages.nav.home') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('client.*') ? 'active' : '' }}"
                       href="{{ route('client.conferences.index') }}">{{ __('messages.nav.client') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('employee.*') ? 'active' : '' }}"
                       href="{{ route('employee.conferences.index') }}">{{ __('messages.nav.employee') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}"
                       href="{{ route('admin.index') }}">{{ __('messages.nav.admin') }}</a>
                </li>
            </ul>
            <span class="navbar-text text-white me-3">
                {{ config('student.first_name') }} {{ config('student.last_name') }}
            </span>
            {{-- Authentication will be added in SD2 --}}
            <button type="button" class="btn btn-outline-light btn-sm" disabled>{{ __('messages.nav.logout') }}</button>
        </div>
    </div>
</nav>

<main class="container py-4">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>
</body>
</html>
