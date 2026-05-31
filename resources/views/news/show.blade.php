@extends('layouts.app')

@section('content')
<article class="soft-panel p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
        <div>
            <span class="badge text-bg-primary">{{ $news->topicLabel() }}</span>
            <h1 class="mt-3">{{ $news->titleFor($locale) }}</h1>
            <p class="text-muted mb-0">{{ $news->published_date->format('d.m.Y') }} · {{ __('lang.by_author', ['author' => $news->author]) }} · {{ __('lang.min_read', ['minutes' => $news->reading_time]) }}</p>
        </div>
        @include('partials.language-switcher')
    </div>

    <p class="fs-5" style="white-space: pre-line">{{ $news->bodyFor($locale) }}</p>

    <div class="row g-3 mt-2">
        @if($news->local_video_path)
            <div class="col-lg-6">
                <h2 class="h5">{{ __('lang.local_video') }}</h2>
                <div class="video-frame">
                    <video controls playsinline preload="metadata" style="width:100%;height:100%;">
                        <source src="{{ $news->localVideoUrl() }}" type="{{ $news->localVideoMimeType() }}">
                    </video>
                </div>
            </div>
        @endif
        @if($news->youtubeEmbedUrl())
            <div class="col-lg-6">
                <h2 class="h5">{{ __('lang.youtube_video') }}</h2>
                <div class="video-frame">
                    <iframe src="{{ $news->youtubeEmbedUrl() }}" title="{{ __('lang.youtube_video') }}" allowfullscreen></iframe>
                </div>
            </div>
        @endif
    </div>

    <div class="d-flex flex-wrap gap-2 mt-4">
        <a class="btn btn-secondary" href="{{ route('home') }}">{{ __('lang.back') }}</a>
        @auth
            @if(auth()->user()->isAdmin() || (auth()->user()->isEditor() && auth()->id() === $news->user_id))
                <a class="btn btn-primary" href="{{ route('news.edit', $news) }}">{{ __('lang.edit') }}</a>
            @endif
        @endauth
    </div>
</article>
@endsection
