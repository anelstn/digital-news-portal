@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <h1 class="h2 mb-0">{{ __('lang.users_roles') }}</h1>
    <a class="btn btn-outline-primary" href="{{ route('admin.messages') }}">{{ __('lang.ideas_inbox') }}</a>
</div>

<section class="soft-panel p-3">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>{{ __('lang.name') }}</th>
                    <th>{{ __('lang.email') }}</th>
                    <th>{{ __('lang.current_role') }}</th>
                    <th>{{ __('lang.permission') }}</th>
                    <th>{{ __('lang.change_role') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge text-bg-dark">{{ __('lang.role_'.$user->role) }}</span></td>
                        <td>
                            @if($user->role === 'admin')
                                {{ __('lang.admin_permission') }}
                            @elseif($user->role === 'editor')
                                {{ __('lang.editor_permission') }}
                            @else
                                {{ __('lang.reader_permission') }}
                            @endif
                        </td>
                        <td>
                            <form method="post" action="{{ route('admin.users.role', $user) }}" class="d-flex gap-2">
                                @csrf
                                @method('patch')
                                <select class="form-select form-select-sm" name="role">
                                    @foreach(['admin', 'editor', 'reader'] as $role)
                                        <option value="{{ $role }}" @selected($user->role === $role)>{{ __('lang.role_'.$role) }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-warning btn-sm">{{ __('lang.save_changes') }}</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
