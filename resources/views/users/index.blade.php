@extends('layouts.app')
@section('title', __('messages.users'))
@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('messages.users') }}</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">{{ __('messages.users') }}</h5>
    <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>
        <span class="d-none d-sm-inline">{{ __('messages.add_new') }}</span>
    </a>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible py-2 mb-3" style="font-size:13.5px">
    <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
    <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
</div>
@endif
@if($errors->any())
<div class="alert alert-danger alert-dismissible py-2 mb-3" style="font-size:13.5px">
    <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
    <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
</div>
@endif

<form method="GET" action="{{ route('users.index') }}" class="mb-3">
    <div class="d-flex gap-2 flex-wrap align-items-center">
        <div class="input-group" style="max-width:220px">
            <span class="input-group-text" style="background:var(--bg-th);border-radius:8px 0 0 8px"><i class="bi bi-search text-muted" style="font-size:13px"></i></span>
            <input type="text" name="q" class="form-control" style="border-radius:0 8px 8px 0;font-size:13px" placeholder="{{ __('messages.search') }}..." value="{{ request('q') }}">
        </div>
        <select name="role" class="form-select form-select-sm" style="max-width:140px;border-radius:8px">
            <option value="">{{ __('messages.all_roles') }}</option>
            <option value="expert" {{ request('role')==='expert' ? 'selected' : '' }}>{{ __('messages.role_expert') }}</option>
            <option value="viewer" {{ request('role')==='viewer' ? 'selected' : '' }}>{{ __('messages.role_viewer') }}</option>
        </select>
        <button type="submit" class="btn btn-sm btn-outline-primary" style="border-radius:8px"><i class="bi bi-funnel me-1"></i>{{ __('messages.filter') }}</button>
        @if(request()->hasAny(['q','role']))
        <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-secondary" style="border-radius:8px"><i class="bi bi-x me-1"></i>{{ __('messages.clear') }}</a>
        @endif
    </div>
</form>
<div class="card-base">
    {{-- Desktop --}}
    <div class="d-none d-md-block table-responsive">
        <table class="table tbl mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('messages.full_name') }}</th>
                    <th>{{ __('messages.email') }}</th>
                    <th>{{ __('messages.role') }}</th>
                    <th>{{ __('messages.language') }}</th>
                    <th class="text-center">{{ __('messages.status') }}</th>
                    <th class="text-end">{{ __('messages.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                <tr>
                    <td style="color:var(--tx-3);font-size:12px">{{ $u->id }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:32px;height:32px;border-radius:50%;flex-shrink:0;
                                 background:{{ $u->isAdmin() ? '#dbeafe' : ($u->isExpert() ? '#dcfce7' : 'var(--bd-row)') }};
                                 display:flex;align-items:center;justify-content:center;
                                 font-weight:600;font-size:13px;
                                 color:{{ $u->isAdmin() ? '#1d4ed8' : ($u->isExpert() ? '#166534' : 'var(--tx-2)') }}">
                                {{ strtoupper(mb_substr($u->name, 0, 1)) }}
                            </div>
                            <span style="font-size:13.5px;font-weight:500">{{ $u->name }}</span>
                        </div>
                    </td>
                    <td style="font-size:13px;color:var(--tx-2)">{{ $u->email }}</td>
                    <td>
                        <span class="badge {{ $u->isAdmin() ? 'bg-primary' : ($u->isExpert() ? 'bg-success' : 'bg-secondary') }} bg-opacity-10 text-{{ $u->isAdmin() ? 'primary' : ($u->isExpert() ? 'success' : 'secondary') }}" style="font-size:11px">
                            {{ __('messages.role_'.$u->role) }}
                        </span>
                    </td>
                    <td style="font-size:13px">{{ strtoupper($u->locale) }}</td>
                    <td class="text-center">
                        <span class="badge {{ $u->is_active ? 'bg-success' : 'bg-secondary' }} bg-opacity-10 text-{{ $u->is_active ? 'success' : 'secondary' }}" style="font-size:11px">
                            {{ $u->is_active ? __('messages.active') : __('messages.inactive') }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('users.edit', $u) }}" class="btn btn-sm btn-outline-primary" style="padding:3px 8px"><i class="bi bi-pencil"></i></a>
                            @if($u->id !== auth()->id() && !$u->isAdmin())
                            <form method="POST" action="{{ route('users.toggle', $u) }}">
                                @csrf
                                <button class="btn btn-sm btn-outline-{{ $u->is_active ? 'warning' : 'success' }}" style="padding:3px 8px" title="{{ $u->is_active ? __('messages.block') : __('messages.activate') }}">
                                    <i class="bi bi-{{ $u->is_active ? 'pause' : 'play' }}"></i>
                                </button>
                            </form>
                            <form method="POST" action="{{ route('users.destroy', $u) }}" onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" style="padding:3px 8px"><i class="bi bi-trash"></i></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">{{ __('messages.no_users') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobil kartalar --}}
    <div class="d-md-none">
        @forelse($users as $u)
        <div class="p-3" style="border-bottom:1px solid var(--bd-row)">
            <div class="d-flex align-items-center gap-3">
                <div style="width:38px;height:38px;border-radius:50%;flex-shrink:0;
                     background:{{ $u->isAdmin() ? '#dbeafe' : ($u->isExpert() ? '#dcfce7' : 'var(--bd-row)') }};
                     display:flex;align-items:center;justify-content:center;
                     font-weight:700;font-size:15px;
                     color:{{ $u->isAdmin() ? '#1d4ed8' : ($u->isExpert() ? '#166534' : 'var(--tx-2)') }}">
                    {{ strtoupper(mb_substr($u->name, 0, 1)) }}
                </div>
                <div style="min-width:0;flex:1">
                    <div class="fw-medium text-truncate" style="font-size:14px">{{ $u->name }}</div>
                    <div style="font-size:12px;color:var(--tx-2);overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $u->email }}</div>
                    <div class="d-flex gap-2 mt-1 flex-wrap">
                        <span class="badge {{ $u->isAdmin() ? 'bg-primary' : ($u->isExpert() ? 'bg-success' : 'bg-secondary') }} bg-opacity-10 text-{{ $u->isAdmin() ? 'primary' : ($u->isExpert() ? 'success' : 'secondary') }}" style="font-size:11px">
                            {{ __('messages.role_'.$u->role) }}
                        </span>
                        <span class="badge {{ $u->is_active ? 'bg-success' : 'bg-secondary' }} bg-opacity-10 text-{{ $u->is_active ? 'success' : 'secondary' }}" style="font-size:11px">
                            {{ $u->is_active ? __('messages.active') : __('messages.inactive') }}
                        </span>
                    </div>
                </div>
                <div class="d-flex gap-1 flex-shrink-0">
                    <a href="{{ route('users.edit', $u) }}" class="btn btn-sm btn-outline-primary" style="padding:4px 9px"><i class="bi bi-pencil"></i></a>
                    @if($u->id !== auth()->id() && !$u->isAdmin())
                    <form method="POST" action="{{ route('users.toggle', $u) }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-{{ $u->is_active ? 'warning' : 'success' }}" style="padding:4px 9px">
                            <i class="bi bi-{{ $u->is_active ? 'pause' : 'play' }}"></i>
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="text-center text-muted py-5">
            <i class="bi bi-inbox" style="font-size:32px;opacity:.3;display:block;margin-bottom:8px"></i>
            {{ __('messages.no_users') }}
        </div>
        @endforelse
    </div>

    @if($users->hasPages())
        <div class="p-3 border-top">{{ $users->links() }}</div>
    @endif
</div>
@endsection