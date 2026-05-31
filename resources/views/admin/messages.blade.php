@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <h1 class="h2 mb-0">{{ __('lang.ideas_inbox') }}</h1>
    @if(auth()->user()->hasRole('admin'))
        <a class="btn btn-outline-secondary" href="{{ route('admin.users') }}">{{ __('lang.users') }}</a>
    @endif
</div>

<section class="soft-panel p-3">
    <div class="table-responsive">
        <table class="table table-bordered table-sm align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>{{ __('lang.date') }}</th>
                    <th>{{ __('lang.name') }}</th>
                    <th>{{ __('lang.email') }}</th>
                    <th>{{ __('lang.subject') }}</th>
                    <th>{{ __('lang.roles') }}</th>
                    <th>{{ __('lang.message') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($messages as $message)
                    <tr>
                        <td>{{ $message->created_at->format('Y-m-d H:i') }}</td>
                        <td>{{ $message->name }}</td>
                        <td>{{ $message->email }}</td>
                        <td>{{ $message->subject }}</td>
                        <td>{{ __('lang.role_'.$message->role_context) }}</td>
                        <td>{{ Str::limit($message->message, 90) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">{{ __('lang.no_messages') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
