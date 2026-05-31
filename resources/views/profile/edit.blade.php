@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card p-4 top-card">
            <h1 class="h3 mb-2">{{ __('lang.profile_settings') }}</h1>
            <p class="text-muted">{{ __('lang.profile_settings_hint') }}</p>
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label>{{ __('lang.name') }}</label>
                    <input type="text" name="name" class="form-control" required maxlength="255" value="{{ old('name', $user->name) }}">
                </div>
                <div class="mb-3">
                    <label>{{ __('lang.email') }}</label>
                    <input type="email" name="email" class="form-control" required maxlength="255" value="{{ old('email', $user->email) }}">
                </div>
                <div class="mb-3">
                    <label>{{ __('lang.new_password') }}</label>
                    <input type="password" name="password" class="form-control" minlength="5">
                    <div class="form-text">{{ __('lang.password_optional_hint') }}</div>
                </div>
                <div class="mb-3">
                    <label>{{ __('lang.confirm_password') }}</label>
                    <input type="password" name="password_confirmation" class="form-control" minlength="5">
                </div>
                <div class="d-flex gap-2 flex-wrap mobile-stack">
                    <button class="btn btn-primary">{{ __('lang.save_changes') }}</button>
                    <a class="btn btn-outline-secondary" href="{{ route('home') }}">{{ __('lang.back') }}</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
