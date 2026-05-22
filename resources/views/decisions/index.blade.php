@extends('layouts.app')
@section('title', __('messages.decisions'))
@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('messages.decisions') }}</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">{{ __('messages.decisions') }}</h5>
    @if(auth()->user()->canEdit())
    <a href="{{ route('decisions.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>
        <span class="d-none d-sm-inline">{{ __('messages.add_new') }}</span>
    </a>
    @endif
</div>

{{-- Desktop: jadval -- Mobil: kartalar --}}
{{-- Filter panel --}}
<form method="GET" action="{{ route('decisions.index') }}" class="mb-3">
    <div class="d-flex gap-2 flex-wrap align-items-center">
        <div class="input-group" style="max-width:220px">
            <span class="input-group-text" style="background:var(--bg-th);border-radius:8px 0 0 8px">
                <i class="bi bi-search text-muted" style="font-size:13px"></i>
            </span>
            <input type="text" name="q" class="form-control" style="border-radius:0 8px 8px 0;font-size:13px"
                   placeholder="{{ __('messages.search') }}..." value="{{ request('q') }}">
        </div>
        <select name="status" class="form-select form-select-sm" style="max-width:150px;border-radius:8px">
            <option value="">{{ __('messages.all_statuses') }}</option>
            @foreach(['draft','in_progress','expert_review','approved','rejected'] as $st)
            <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>
                {{ __('messages.'.$st) }}
            </option>
            @endforeach
        </select>
        <select name="method" class="form-select form-select-sm" style="max-width:140px;border-radius:8px">
            <option value="">{{ __('messages.all_methods') }}</option>
            <option value="ahp"      {{ request('method') === 'ahp'      ? 'selected' : '' }}>AHP</option>
            <option value="topsis"   {{ request('method') === 'topsis'   ? 'selected' : '' }}>TOPSIS</option>
            <option value="combined" {{ request('method') === 'combined' ? 'selected' : '' }}>Combined</option>
        </select>
        <button type="submit" class="btn btn-sm btn-outline-primary" style="border-radius:8px">
            <i class="bi bi-funnel me-1"></i>{{ __('messages.filter') }}
        </button>
        @if(request()->hasAny(['q','status','method']))
        <a href="{{ route('decisions.index') }}" class="btn btn-sm btn-outline-secondary" style="border-radius:8px">
            <i class="bi bi-x me-1"></i>{{ __('messages.clear') }}
        </a>
        @endif
    </div>
</form>

<div class="card-base">

    {{-- DESKTOP jadval (≥768px) --}}
    <div class="d-none d-md-block table-responsive">
        <table class="table tbl mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('messages.session_name') }}</th>
                    <th>{{ __('messages.method') }}</th>
                    <th class="text-center">{{ __('messages.alternatives') }}</th>
                    <th>{{ __('messages.status') }}</th>
                    <th>{{ __('messages.creator') }}</th>
                    <th>{{ __('messages.date') }}</th>
                    <th class="text-end">{{ __('messages.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sessions as $s)
                <tr>
                    <td style="color:var(--tx-3);font-size:12px">{{ $s->id }}</td>
                    <td>
                        <a href="{{ route('decisions.show', $s) }}"
                           class="fw-semibold text-decoration-none text-dark" style="font-size:13.5px">
                            {{ $s->getLocalizedTitle() }}
                        </a>
                        @if($s->consistency_ratio)
                        <div style="font-size:11px;color:var(--tx-3)">
                            CR = {{ $s->consistency_ratio }} {{ $s->consistency_ratio <= 0.10 ? '✓' : '⚠' }}
                        </div>
                        @endif
                    </td>
                    <td>
                        <span style="font-size:11px;font-weight:700;padding:3px 8px;border-radius:6px;border:1.5px solid var(--bd);color:var(--tx-2);background:transparent;letter-spacing:.3px">
                            {{ strtoupper($s->method) }}
                        </span>
                    </td>
                    <td class="text-center">
                        <span class="badge text-bg-secondary" style="font-size:11.5px">
                            {{ $s->alternatives->count() }}
                        </span>
                    </td>
                    <td>
                        <span class="badge {{ $s->getStatusBadgeClass() }}" style="font-size:11px">
                            {{ __('messages.'.$s->status) }}
                        </span>
                    </td>
                    <td style="font-size:12.5px;color:var(--tx-2)">{{ $s->creator->name }}</td>
                    <td style="font-size:11.5px;color:var(--tx-3);white-space:nowrap">
                        {{ $s->created_at->format('d.m.Y') }}
                    </td>
                    <td>
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('decisions.show', $s) }}"
                               class="btn btn-sm btn-outline-primary" style="padding:3px 9px"
                               title="{{ __('messages.view') }}">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if($s->status === 'approved')
                            <a href="{{ route('reports.session', $s) }}"
                               class="btn btn-sm btn-outline-success" style="padding:3px 9px"
                               title="{{ __('messages.reports') }}">
                                <i class="bi bi-file-earmark-bar-graph"></i>
                            </a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-5">
                        <i class="bi bi-inbox" style="font-size:32px;opacity:.3;display:block;margin-bottom:8px"></i>
                        {{ __('messages.no_sessions') }}
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- MOBIL kartalar (<768px) --}}
    <div class="d-md-none">
        @forelse($sessions as $s)
        <a href="{{ route('decisions.show', $s) }}"
           class="d-block text-decoration-none p-3"
           style="border-bottom:1px solid var(--bd-row);color:inherit">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div style="min-width:0;flex:1">
                    <div class="fw-semibold text-truncate" style="font-size:14px;color:var(--tx)">
                        {{ $s->getLocalizedTitle() }}
                    </div>
                    <div class="d-flex align-items-center gap-2 mt-1 flex-wrap">
                        <span class="badge {{ $s->getStatusBadgeClass() }}" style="font-size:11px">
                            {{ __('messages.'.$s->status) }}
                        </span>
                        <span style="font-size:11px;font-weight:700;padding:3px 8px;border-radius:6px;border:1.5px solid var(--bd);color:var(--tx-2);background:transparent;letter-spacing:.3px">
                            {{ strtoupper($s->method) }}
                        </span>
                        <span style="font-size:11px;color:var(--tx-3)">
                            {{ $s->alternatives->count() }} {{ __('messages.alternatives') }}
                        </span>
                    </div>
                </div>
                <div class="text-end flex-shrink-0">
                    <div style="font-size:11px;color:var(--tx-3)">{{ $s->created_at->format('d.m.Y') }}</div>
                    @if($s->status === 'approved')
                    <span class="badge bg-success bg-opacity-10 text-success mt-1" style="font-size:10px">
                        <i class="bi bi-check-circle me-1"></i>{{ __('messages.approved') }}
                    </span>
                    @endif
                </div>
            </div>
            <div style="font-size:12px;color:var(--tx-3);margin-top:4px">
                <i class="bi bi-person me-1"></i>{{ $s->creator->name }}
            </div>
        </a>
        @empty
        <div class="text-center text-muted py-5">
            <i class="bi bi-inbox" style="font-size:32px;opacity:.3;display:block;margin-bottom:8px"></i>
            {{ __('messages.no_sessions') }}
        </div>
        @endforelse
    </div>

    @if($sessions->hasPages())
        <div class="p-3 border-top">{{ $sessions->links() }}</div>
    @endif
</div>
@endsection