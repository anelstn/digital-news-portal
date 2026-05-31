@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card p-4 top-card">
            <h1 class="h3 mb-3">{{ __('lang.email_demo') }}</h1>
            <form method="POST" action="{{ route('mail.demo.send') }}">
                @csrf
                <div class="mb-3">
                    <label>{{ __('lang.recipient_email') }}</label>
                    <input type="email" name="receiver_email" class="form-control" required value="{{ old('receiver_email') }}">
                    <div class="form-text">{{ __('lang.recipient_help', ['email' => 'teacher@example.com']) }}</div>
                </div>
                <div class="mb-3">
                    <label>{{ __('lang.subject') }}</label>
                    <input type="text" name="subject" class="form-control" maxlength="255" required value="{{ old('subject') }}">
                </div>
                <div class="mb-3">
                    <label>{{ __('lang.message') }}</label>
                    <textarea name="message" class="form-control" rows="7" maxlength="5000" required>{{ old('message') }}</textarea>
                </div>
                <div class="d-flex gap-2 flex-wrap mobile-stack">
                    <button class="btn btn-success">{{ __('lang.send_email') }}</button>
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary">{{ __('lang.back') }}</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
