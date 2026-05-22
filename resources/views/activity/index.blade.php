@extends('layouts.app')
@section('title', __('messages.activity_log'))
@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('messages.activity_log') }}</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">{{ __('messages.activity_log') }}</h5>
</div>

<form method="GET" action="{{ route('activity.index') }}" class="mb-3">
    <div class="d-flex gap-2 flex-wrap align-items-center">
        <select name="user_id" class="form-select form-select-sm" style="max-width:180px;border-radius:8px">
            <option value="">{{ __('messages.all_users') }}</option>
            @foreach($users as $u)
            <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
            @endforeach
        </select>
        <select name="from_status" class="form-select form-select-sm" style="max-width:160px;border-radius:8px">
            <option value="">{{ __('messages.all_statuses') }}</option>
            @foreach(['draft','in_progress','expert_review','approved','rejected'] as $st)
            <option value="{{ $st }}" {{ request('from_status') === $st ? 'selected' : '' }}>{{ __('messages.'.$st) }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-sm btn-outline-primary" style="border-radius:8px">
            <i class="bi bi-funnel me-1"></i>{{ __('messages.filter') }}
        </button>
        @if(request()->hasAny(['user_id','from_status']))
        <a href="{{ route('activity.index') }}" class="btn btn-sm btn-outline-secondary" style="border-radius:8px">
            <i class="bi bi-x me-1"></i>{{ __('messages.clear') }}
        </a>
        @endif
    </div>
</form>

<div class="card-base">
    <div class="d-none d-md-block table-responsive">
        <table class="table tbl mb-0">
            <thead>
                <tr>
                    <th>{{ __('messages.date') }}</th>
                    <th>{{ __('messages.full_name') }}</th>
                    <th>{{ __('messages.session_name') }}</th>
                    <th>{{ __('messages.status') }}</th>
                    <th>{{ __('messages.comment') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr>
                    <td style="font-size:12px;color:var(--tx-3);white-space:nowrap">{{ $log->created_at->format('d.m.Y H:i') }}</td>
                    <td>
                        <div class="fw-medium" style="font-size:13px">{{ $log->user?->name ?? '—' }}</div>
                        @if($log->user)
                        <span class="badge bg-secondary bg-opacity-10 text-secondary" style="font-size:10px">{{ __('messages.role_'.$log->user->role) }}</span>
                        @endif
                    </td>
                    <td>
                        @if($log->session)
                        <a href="{{ route('decisions.show', $log->session) }}" class="text-decoration-none text-dark fw-medium" style="font-size:13px">
                            {{ Str::limit($log->session->getLocalizedTitle(), 45) }}
                        </a>
                        @else
                        <span class="text-muted" style="font-size:13px">—</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-1">
                            <span style="font-size:11px;padding:3px 8px;border-radius:6px;border:1px solid var(--bd);color:var(--tx-2);background:transparent">{{ __('messages.'.($log->from_status ?? 'new')) }}</span>
                            <i class="bi bi-arrow-right" style="font-size:10px;color:var(--tx-3)"></i>
                            @php
                                $cls = match($log->to_status) {
                                    'approved' => 'bg-success', 'rejected' => 'bg-danger',
                                    'expert_review' => 'bg-warning text-dark', default => 'bg-secondary'
                                };
                            @endphp
                            <span class="badge {{ $cls }} bg-opacity-15" style="font-size:11px">{{ __('messages.'.$log->to_status) }}</span>
                        </div>
                    </td>
                    <td style="font-size:12.5px;color:var(--tx-2)">{{ $log->comment ? Str::limit($log->comment, 60) : '—' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-5">
                        <i class="bi bi-inbox" style="font-size:32px;opacity:.3;display:block;margin-bottom:8px"></i>
                        {{ __('messages.no_activity') }}
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobil --}}
    <div class="d-md-none">
        @forelse($logs as $log)
        <div class="p-3" style="border-bottom:1px solid var(--bd-row)">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                <span class="fw-medium" style="font-size:13px">{{ $log->user?->name ?? '—' }}</span>
                <span style="font-size:11px;color:var(--tx-3)">{{ $log->created_at->format('d.m.Y H:i') }}</span>
            </div>
            @php $cls = match($log->to_status) { 'approved'=>'bg-success','rejected'=>'bg-danger','expert_review'=>'bg-warning text-dark',default=>'bg-secondary' }; @endphp
            <div class="d-flex gap-1 align-items-center mb-1">
                <span style="font-size:11.5px;padding:3px 8px;border-radius:6px;border:1px solid var(--bd);color:var(--tx-2);background:transparent" style="font-size:10px">{{ __('messages.'.($log->from_status ?? 'new')) }}</span>
                <i class="bi bi-arrow-right" style="font-size:9px;color:var(--tx-3)"></i>
                <span class="badge {{ $cls }} bg-opacity-15" style="font-size:10px">{{ __('messages.'.$log->to_status) }}</span>
            </div>
            @if($log->session)
            <a href="{{ route('decisions.show', $log->session) }}" class="text-decoration-none d-block text-truncate" style="font-size:12px;color:#1a56db">
                {{ $log->session->getLocalizedTitle() }}
            </a>
            @endif
            @if($log->comment)
            <div style="font-size:12px;color:var(--tx-2);margin-top:3px">{{ Str::limit($log->comment, 80) }}</div>
            @endif
        </div>
        @empty
        <div class="text-center text-muted py-5">
            <i class="bi bi-inbox" style="font-size:32px;opacity:.3;display:block;margin-bottom:8px"></i>
            {{ __('messages.no_activity') }}
        </div>
        @endforelse
    </div>

    @if($logs->hasPages())
        <div class="p-3 border-top">{{ $logs->links() }}</div>
    @endif
</div>
@endsection