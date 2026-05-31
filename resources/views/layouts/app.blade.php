<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? __('lang.app_name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/responsive.css') }}" rel="stylesheet">
</head>
<body>
<div class="portal-shell">
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom portal-navbar">
        <div class="container py-2">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <span class="brand-mark">N</span>
                <span class="fw-bold">{{ __('lang.app_name') }}</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#portalNavbar"
                    aria-controls="portalNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="portalNavbar">
                <div class="d-flex flex-column flex-lg-row ms-lg-auto align-items-stretch align-items-lg-center gap-2 pt-3 pt-lg-0 nav-actions">
                    @auth
                        @can('submit_news_ideas')
                            <a class="btn btn-outline-primary btn-sm" href="{{ route('contact.create') }}">{{ __('lang.submit_idea') }}</a>
                        @endcan
                        <a class="btn btn-outline-secondary btn-sm" href="{{ route('profile.edit') }}">{{ __('lang.profile') }}</a>
                        <a class="btn btn-outline-dark btn-sm" href="{{ route('mail.demo') }}">{{ __('lang.email_demo') }}</a>
                        @can('view_contact_messages')
                            <a class="btn btn-outline-success btn-sm" href="{{ route('admin.messages') }}">{{ __('lang.ideas_inbox') }}</a>
                        @endcan
                        @can('view_news_dashboard')
                            <a class="btn btn-primary btn-sm" href="{{ route('dashboard') }}">{{ __('lang.dashboard') }}</a>
                        @endcan
                        @if(auth()->user()->hasRole('admin'))
                            <a class="btn btn-warning btn-sm" href="{{ route('admin.users') }}">{{ __('lang.users') }}</a>
                        @endif
                        <form method="post" action="{{ route('logout') }}" class="nav-logout-form">
                            @csrf
                            <button class="btn btn-dark btn-sm w-100">{{ __('lang.logout') }}</button>
                        </form>
                    @else
                        <a class="btn btn-outline-dark btn-sm" href="{{ route('login') }}">{{ __('lang.login') }}</a>
                        <a class="btn btn-success btn-sm" href="{{ route('register') }}">{{ __('lang.register') }}</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="container flex-grow-1 py-4">
        @include('partials.language-switcher')
        @if(session('message'))
            <div class="alert alert-info">{{ session('message') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <strong>{{ __('lang.form_errors_title') }}</strong>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
