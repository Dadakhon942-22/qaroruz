@extends('layouts.app')
@section('title', __('messages.criteria'))
@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('messages.criteria') }}</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0">{{ __('messages.criteria') }}</h5>
        <p class="text-muted mb-0 d-none d-sm-block" style="font-size:13px">{{ __('messages.criteria_description') }}</p>
    </div>
    <a href="{{ route('criteria.create') }}" class="btn btn-primary btn-sm">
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

<form method="GET" action="{{ route('criteria.index') }}" class="mb-3">
    <div class="d-flex gap-2 flex-wrap align-items-center">
        <div class="input-group" style="max-width:220px">
            <span class="input-group-text" style="background:var(--bg-th);border-radius:8px 0 0 8px"><i class="bi bi-search text-muted" style="font-size:13px"></i></span>
            <input type="text" name="q" class="form-control" style="border-radius:0 8px 8px 0;font-size:13px" placeholder="{{ __('messages.search') }}..." value="{{ request('q') }}">
        </div>
        <select name="type" class="form-select form-select-sm" style="max-width:140px;border-radius:8px">
            <option value="">{{ __('messages.all_types') }}</option>
            <option value="benefit" {{ request('type')==='benefit' ? 'selected' : '' }}>{{ __('messages.benefit_type') }}</option>
            <option value="cost"    {{ request('type')==='cost'    ? 'selected' : '' }}>{{ __('messages.cost_type') }}</option>
        </select>
        <button type="submit" class="btn btn-sm btn-outline-primary" style="border-radius:8px"><i class="bi bi-funnel me-1"></i>{{ __('messages.filter') }}</button>
        @if(request()->hasAny(['q','type','category']))
        <a href="{{ route('criteria.index') }}" class="btn btn-sm btn-outline-secondary" style="border-radius:8px"><i class="bi bi-x me-1"></i>{{ __('messages.clear') }}</a>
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
                    <th>{{ __('messages.name') }}</th>
                    <th>{{ __('messages.category') }}</th>
                    <th>{{ __('messages.type_col') }}</th>
                    <th class="text-center">{{ __('messages.weight') }}</th>
                    <th class="text-center">{{ __('messages.status') }}</th>
                    <th class="text-end">{{ __('messages.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($criteria as $c)
                <tr>
                    <td class="text-muted" style="font-size:12px">{{ $c->id }}</td>
                    <td>
                        <div class="fw-medium" style="font-size:13px">{{ $c->getLocalizedName() }}</div>
                        @if($c->getLocalizedDescription())
                        <div class="text-muted" style="font-size:11px">{{ Str::limit($c->getLocalizedDescription(), 55) }}</div>
                        @endif
                    </td>
                    <td><span style="font-size:11px;padding:3px 8px;border-radius:6px;border:1px solid var(--bd);color:var(--tx-2);background:transparent">{{ __('messages.cat_'.$c->category) }}</span></td>
                    <td>
                        <span class="badge {{ $c->type === 'benefit' ? 'bg-success' : 'bg-warning text-dark' }} bg-opacity-10 text-{{ $c->type === 'benefit' ? 'success' : 'warning' }}" style="font-size:11px">
                            {{ $c->type === 'benefit' ? __('messages.benefit_type') : __('messages.cost_type') }}
                        </span>
                    </td>
                    <td class="text-center"><span class="fw-bold" style="font-size:13px;color:#1a56db">{{ $c->weight > 0 ? number_format($c->weight, 3) : '—' }}</span></td>
                    <td class="text-center">
                        <form method="POST" action="{{ route('criteria.toggle', $c) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm {{ $c->is_active ? 'btn-success' : 'btn-outline-secondary' }}" style="font-size:11px;padding:2px 8px">
                                {{ $c->is_active ? __('messages.active') : __('messages.inactive') }}
                            </button>
                        </form>
                    </td>
                    <td class="text-end">
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('criteria.edit', $c) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil" style="font-size:12px"></i></a>
                            <form method="POST" action="{{ route('criteria.destroy', $c) }}" class="d-inline" onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash" style="font-size:12px"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-5 text-muted">
                    <i class="bi bi-inbox" style="font-size:32px;display:block;margin-bottom:8px"></i>
                    {{ __('messages.no_criteria') }}
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobil kartalar --}}
    <div class="d-md-none">
        @forelse($criteria as $c)
        <div class="p-3" style="border-bottom:1px solid var(--bd-row)">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div style="min-width:0;flex:1">
                    <div class="fw-medium" style="font-size:14px">{{ $c->getLocalizedName() }}</div>
                    <div class="d-flex gap-2 mt-1 flex-wrap align-items-center">
                        <span style="font-size:11px;padding:3px 8px;border-radius:6px;border:1px solid var(--bd);color:var(--tx-2);background:transparent">{{ __('messages.cat_'.$c->category) }}</span>
                        <span class="badge {{ $c->type === 'benefit' ? 'bg-success' : 'bg-warning text-dark' }} bg-opacity-10 text-{{ $c->type === 'benefit' ? 'success' : 'warning' }}" style="font-size:11px">
                            {{ $c->type === 'benefit' ? __('messages.benefit_type') : __('messages.cost_type') }}
                        </span>
                        @if($c->weight > 0)
                        <span style="font-size:12px;font-weight:600;color:#1a56db">{{ number_format($c->weight, 3) }}</span>
                        @endif
                    </div>
                </div>
                <div class="d-flex gap-1 flex-shrink-0 align-items-center">
                    <form method="POST" action="{{ route('criteria.toggle', $c) }}">
                        @csrf
                        <button type="submit" class="btn btn-sm {{ $c->is_active ? 'btn-success' : 'btn-outline-secondary' }}" style="font-size:11px;padding:3px 8px">
                            {{ $c->is_active ? __('messages.active') : __('messages.inactive') }}
                        </button>
                    </form>
                    <a href="{{ route('criteria.edit', $c) }}" class="btn btn-sm btn-outline-warning" style="padding:4px 9px"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="{{ route('criteria.destroy', $c) }}" onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" style="padding:4px 9px"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-5 text-muted">
            <i class="bi bi-inbox" style="font-size:32px;opacity:.3;display:block;margin-bottom:8px"></i>
            {{ __('messages.no_criteria') }}
        </div>
        @endforelse
    </div>

    @if($criteria->hasPages())
    <div class="p-3 border-top">{{ $criteria->links() }}</div>
    @endif
</div>
@endsection