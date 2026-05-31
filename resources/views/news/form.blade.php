@extends('layouts.app')

@section('content')
@php
    $isEditing = $newsItem->exists;
    $selectedCategories = old('categories', $newsItem->categories ?? []);
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h2 mb-0">{{ $isEditing ? __('lang.edit_news') : __('lang.create_news') }}</h1>
    <a class="btn btn-outline-secondary" href="{{ route('dashboard') }}">{{ __('lang.dashboard') }}</a>
</div>

<form method="post" action="{{ $isEditing ? route('news.update', $newsItem) : route('news.store') }}" enctype="multipart/form-data" class="soft-panel p-4 d-grid gap-4">
    @csrf
    @if($isEditing)
        @method('put')
    @endif

    <section>
        <h2 class="h5">{{ __('lang.main_information') }}</h2>
        <div class="form-section">
            <div>
                <label class="form-label">{{ __('lang.topic') }}</label>
                <select class="form-select" name="topic" required>
                    @foreach(['Science', 'Sport', 'Art'] as $topic)
                        <option value="{{ $topic }}" @selected(old('topic', $newsItem->topic) === $topic)>{{ __('lang.'.strtolower($topic)) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">{{ __('lang.published_date') }}</label>
                <input class="form-control" type="date" name="published_date" value="{{ old('published_date', optional($newsItem->published_date)->format('Y-m-d')) }}" required>
            </div>
            <div>
                <label class="form-label">{{ __('lang.author') }}</label>
                <input class="form-control" type="text" name="author" value="{{ old('author', $newsItem->author ?? auth()->user()->name) }}" required>
            </div>
            <div>
                <label class="form-label">{{ __('lang.reading_time') }}</label>
                <input class="form-control" type="number" name="reading_time" min="1" max="60" value="{{ old('reading_time', $newsItem->reading_time ?? 3) }}" required>
            </div>
        </div>
    </section>

    <section>
        <h2 class="h5">{{ __('lang.status_options') }}</h2>
        <div class="d-flex flex-wrap gap-4">
            <div>
                <label class="form-label d-block">{{ __('lang.featured') }}</label>
                <label class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="is_featured" value="1" @checked(old('is_featured', $newsItem->is_featured ? '1' : '0') === '1')>
                    <span class="form-check-label">{{ __('lang.yes') }}</span>
                </label>
                <label class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="is_featured" value="0" @checked(old('is_featured', $newsItem->is_featured ? '1' : '0') === '0')>
                    <span class="form-check-label">{{ __('lang.no') }}</span>
                </label>
            </div>
            <div>
                <label class="form-label d-block">{{ __('lang.categories') }}</label>
                @foreach(['Research', 'Match', 'Gallery', 'Interview'] as $category)
                    <label class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="categories[]" value="{{ $category }}" @checked(in_array($category, $selectedCategories, true))>
                        <span class="form-check-label">{{ __('lang.cat_'.strtolower($category)) }}</span>
                    </label>
                @endforeach
            </div>
            <label class="form-check align-self-end">
                <input class="form-check-input" type="checkbox" name="allow_comments" value="1" @checked(old('allow_comments', $newsItem->allow_comments ?? true))>
                <span class="form-check-label">{{ __('lang.allow_comments') }}</span>
            </label>
            <div>
                <label class="form-label">{{ __('lang.publication_status') }}</label>
                <select class="form-select" name="status">
                    <option value="draft" @selected(old('status', $newsItem->status) === 'draft')>{{ __('lang.draft') }}</option>
                    <option value="published" @selected(old('status', $newsItem->status) === 'published')>{{ __('lang.published_status') }}</option>
                </select>
            </div>
        </div>
    </section>

    <section>
        <h2 class="h5">{{ __('lang.news_content') }}</h2>
        <div class="mb-3">
            <label class="form-label">{{ __('lang.original_language') }}</label>
            <select class="form-select" name="source_locale" required>
                <option value="en" @selected(old('source_locale', 'en') === 'en')>{{ __('lang.english') }}</option>
                <option value="ru" @selected(old('source_locale') === 'ru')>{{ __('lang.russian') }}</option>
                <option value="kz" @selected(old('source_locale') === 'kz')>{{ __('lang.kazakh') }}</option>
            </select>
            <div class="form-text">{{ __('lang.auto_translate_hint') }}</div>
        </div>
        <div class="mb-3">
            <label class="form-label">{{ __('lang.title') }}</label>
            <input class="form-control" type="text" name="source_title" value="{{ old('source_title', $newsItem->title_en) }}" required>
        </div>
        <div>
            <label class="form-label">{{ __('lang.body') }}</label>
            <textarea class="form-control" name="source_body" rows="8" required>{{ old('source_body', $newsItem->body_en) }}</textarea>
        </div>
    </section>

    <section>
        <h2 class="h5">{{ __('lang.videos') }}</h2>
        <div class="form-section">
            <div>
                <label class="form-label">{{ __('lang.local_video_upload') }}</label>
                <input class="form-control" type="file" name="local_video" accept="video/mp4,video/webm,video/ogg,video/quicktime,.mp4,.mov,.webm">
                <small class="form-text text-muted">{{ __('lang.local_video_upload_hint') }}</small>
                @if($newsItem->local_video_path)
                    <small class="text-muted d-block">{{ __('lang.current_file') }}: {{ $newsItem->local_video_path }}</small>
                @endif
            </div>
            <div>
                <label class="form-label">{{ __('lang.youtube_url') }}</label>
                <input class="form-control" type="text" name="youtube_url" value="{{ old('youtube_url', $newsItem->youtube_url) }}" placeholder="https://www.youtube.com/watch?v=...">
            </div>
        </div>
    </section>

    <div class="d-flex flex-wrap gap-2">
        <button class="btn btn-success">{{ $isEditing ? __('lang.update_news') : __('lang.save_news') }}</button>
        <a class="btn btn-outline-secondary" href="{{ route('dashboard') }}">{{ __('lang.cancel') }}</a>
    </div>
</form>
@endsection
