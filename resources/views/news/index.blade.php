@extends('layouts.app')

@section('content')
<section class="row align-items-center g-4 mb-4">
    <div class="col-lg-7">
        <p class="text-uppercase text-success fw-bold mb-2">{{ __('lang.topics_line') }}</p>
        <h1 class="display-5 fw-bold mb-3">{{ __('lang.app_name') }}</h1>
        <p class="lead mb-0">{{ __('lang.lead_text') }}</p>
        @auth
            <div class="alert alert-light border mt-3 mb-0">
                <p class="mb-1"><strong>{{ __('lang.logged_in_as') }}:</strong> {{ auth()->user()->name }}</p>
                <p class="mb-0">
                    <strong>{{ __('lang.roles') }}:</strong>
                    @foreach(auth()->user()->getRoleNames() as $roleName)
                        <span class="badge rounded-pill text-bg-secondary me-1">{{ __('lang.role_'.$roleName) }}</span>
                    @endforeach
                </p>
            </div>
        @endauth
    </div>
    <div class="col-lg-5">
        <div class="soft-panel p-3">
            <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between mb-3">
                <span class="fw-semibold">{{ __('lang.current_language') }}</span>
                <span class="badge text-bg-success">{{ strtoupper($locale) }}</span>
            </div>
            <form class="d-flex gap-2" method="get" action="{{ route('home') }}">
                <select class="form-select" name="topic">
                    <option value="">{{ __('lang.all_topics') }}</option>
                    @foreach($topics as $topicName)
                        <option value="{{ $topicName }}" @selected($topicName === $topic)>{{ __('lang.'.strtolower($topicName)) }}</option>
                    @endforeach
                </select>
                <button class="btn btn-success">{{ __('lang.filter') }}</button>
            </form>
        </div>
    </div>
</section>

<section class="article-grid mb-4">
    @forelse($news as $item)
        <article class="soft-panel p-3 d-flex flex-column gap-3">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <span class="badge text-bg-primary topic-pill">{{ $item->topicLabel() }}</span>
                @if($item->is_featured)
                    <span class="badge text-bg-warning">{{ __('lang.featured') }}</span>
                @endif
            </div>
            <h2 class="h4 mb-0">{{ $item->titleFor($locale) }}</h2>
            <p class="text-secondary mb-0">{{ Str::limit($item->bodyFor($locale), 150) }}</p>
            <div class="mt-auto d-flex flex-wrap justify-content-between align-items-center gap-2">
                <small class="text-muted">{{ $item->published_date->format('d.m.Y') }} · {{ __('lang.by_author', ['author' => $item->author]) }}</small>
                <a class="btn btn-outline-success btn-sm" href="{{ route('news.show', $item) }}">{{ __('lang.read') }}</a>
            </div>
        </article>
    @empty
        <div class="soft-panel p-4">
            <p class="mb-0">{{ __('lang.no_news') }}</p>
        </div>
    @endforelse
</section>

<section class="soft-panel p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 mb-0">{{ __('lang.published_news_table') }}</h2>
        @can('submit_news_ideas')
            <a class="btn btn-outline-primary btn-sm" href="{{ route('contact.create') }}">{{ __('lang.submit_idea') }}</a>
        @endcan
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>{{ __('lang.topic') }}</th>
                    <th>{{ __('lang.title') }}</th>
                    <th>{{ __('lang.published') }}</th>
                    <th>{{ __('lang.author') }}</th>
                    <th>{{ __('lang.minutes') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($news as $item)
                    <tr>
                        <td>{{ $item->topicLabel() }}</td>
                        <td>{{ $item->titleFor($locale) }}</td>
                        <td>{{ $item->published_date->format('Y-m-d') }}</td>
                        <td>{{ $item->author }}</td>
                        <td>{{ $item->reading_time }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
