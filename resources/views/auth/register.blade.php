<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('lang.register') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/responsive.css') }}" rel="stylesheet">
</head>
<body>
<div class="auth-page">
    <div class="card p-4 auth-card">
        @include('partials.language-switcher')
        <h3 class="text-center mb-3 auth-title">{{ __('lang.register') }}</h3>
        @if(session('message'))
            <div class="alert alert-info">{{ session('message') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <div class="mb-3">
                <label>{{ __('lang.name') }}</label>
                <input type="text" name="name" class="form-control" required maxlength="255" value="{{ old('name') }}">
            </div>
            <div class="mb-3">
                <label>{{ __('lang.email') }}</label>
                <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
            </div>
            <div class="mb-3">
                <label>{{ __('lang.password') }}</label>
                <input type="password" name="password" class="form-control" pattern=".{5,}" title="{{ __('lang.password_min_title') }}" required>
            </div>
            <div class="mb-3">
                <label>{{ __('lang.confirm_password') }}</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="d-block">{{ __('lang.roles') }}</label>
                <label class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="role" value="reader" @checked(old('role', 'reader') === 'reader')>
                    <span class="form-check-label">{{ __('lang.role_reader') }}</span>
                </label>
                <label class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="role" value="editor" @checked(old('role') === 'editor')>
                    <span class="form-check-label">{{ __('lang.role_editor') }}</span>
                </label>
            </div>
            <button type="submit" class="btn btn-primary w-100">{{ __('lang.register') }}</button>
        </form>
        <div class="text-center mt-3">
            <a href="{{ route('login') }}">{{ __('lang.back_to_login') }}</a>
        </div>
    </div>
</div>
</body>
</html>
