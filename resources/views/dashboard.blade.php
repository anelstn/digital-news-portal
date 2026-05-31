@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <div>
        <h1 class="h2 mb-1">{{ __('lang.editorial_dashboard') }}</h1>
        <p class="text-muted mb-0">{{ __('lang.permissions_active', ['role' => __('lang.role_'.auth()->user()->role)]) }}</p>
    </div>
    <a class="btn btn-success" href="{{ route('news.create') }}">{{ __('lang.add_news') }}</a>
</div>

<section class="soft-panel p-3">
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>{{ __('lang.title') }}</th>
                    <th>{{ __('lang.topic') }}</th>
                    <th>{{ __('lang.author') }}</th>
                    <th>{{ __('lang.status') }}</th>
                    <th>{{ __('lang.published_date') }}</th>
                    <th>{{ __('lang.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($news as $item)
                    <tr>
                        <td>{{ $item->titleFor(app()->getLocale()) }}</td>
                        <td>{{ $item->topicLabel() }}</td>
                        <td>{{ $item->author }}</td>
                        <td><span class="badge text-bg-{{ $item->status === 'published' ? 'success' : 'secondary' }}">{{ $item->status === 'published' ? __('lang.published_status') : __('lang.draft') }}</span></td>
                        <td>{{ $item->published_date->format('Y-m-d') }}</td>
                        <td>
                            <div class="d-flex flex-wrap gap-2">
                                <a class="btn btn-outline-primary btn-sm" href="{{ route('news.show', $item) }}">{{ __('lang.view') }}</a>
                                <a class="btn btn-primary btn-sm" href="{{ route('news.edit', $item) }}">{{ __('lang.edit') }}</a>
                                <form method="post" action="{{ route('news.destroy', $item) }}" onsubmit="return confirm(@js(__('lang.delete_confirm')))">
                                    @csrf
                                    @method('delete')
                                    <button class="btn btn-danger btn-sm">{{ __('lang.delete') }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">{{ __('lang.no_news') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
