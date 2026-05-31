@extends('layouts.app')

@section('content')
<div class="row g-4">
    <div class="col-lg-5">
        <h1 class="h2">{{ __('lang.submit_news_idea') }}</h1>
        <p class="text-muted">{{ __('lang.idea_hint') }}</p>
    </div>
    <div class="col-lg-7">
        <div class="soft-panel p-4">
            <form method="post" action="{{ route('contact.store') }}" class="d-grid gap-3">
                @csrf
                <div class="form-section">
                    <div>
                        <label class="form-label">{{ __('lang.name') }}</label>
                        <input class="form-control" type="text" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" required>
                    </div>
                    <div>
                        <label class="form-label">{{ __('lang.email') }}</label>
                        <input class="form-control" type="text" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" required>
                    </div>
                </div>
                <div>
                    <label class="form-label">{{ __('lang.subject') }}</label>
                    <input class="form-control" type="text" name="subject" value="{{ old('subject') }}" required>
                </div>
                <div>
                    <label class="form-label">{{ __('lang.message') }}</label>
                    <textarea class="form-control" name="message" rows="6" required>{{ old('message') }}</textarea>
                </div>
                <button class="btn btn-success">{{ __('lang.send_idea') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
