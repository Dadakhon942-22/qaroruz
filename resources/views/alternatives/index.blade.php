@extends('layouts.app')
@section('title', __('messages.alternatives'))
@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('messages.alternatives') }}</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">{{ __('messages.alternatives') }}</h5>
    @if(auth()->user()->canEdit())
    <a href="{{ route('alternatives.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>
        <span class="d-none d-sm-inline">{{ __('messages.add_new') }}</span>
    </a>
    @endif
</div>

<form method="GET" action="{{ route('alternatives.index') }}" class="mb-3">
    <div class="d-flex gap-2 flex-wrap align-items-center">
        <div class="input-group" style="max-width:220px">
            <span class="input-group-text" style="background:var(--bg-th);border-radius:8px 0 0 8px"><i class="bi bi-search text-muted" style="font-size:13px"></i></span>
            <input type="text" name="q" class="form-control" style="border-radius:0 8px 8px 0;font-size:13px" placeholder="{{ __('messages.search') }}..." value="{{ request('q') }}">
        </div>
        <select name="type" class="form-select form-select-sm" style="max-width:140px;border-radius:8px">
            <option value="">{{ __('messages.all') }}</option>
            <option value="local"   {{ request('type')==='local'   ? 'selected' : '' }}>{{ __('messages.local') }}</option>
            <option value="foreign" {{ request('type')==='foreign' ? 'selected' : '' }}>{{ __('messages.foreign') }}</option>
        </select>
        <button type="submit" class="btn btn-sm btn-outline-primary" style="border-radius:8px"><i class="bi bi-funnel me-1"></i>{{ __('messages.filter') }}</button>
        @if(request()->hasAny(['q','type']))
        <a href="{{ route('alternatives.index') }}" class="btn btn-sm btn-outline-secondary" style="border-radius:8px"><i class="bi bi-x me-1"></i>{{ __('messages.clear') }}</a>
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
                    <th>{{ __('messages.type_col') }}</th>
                    <th>{{ __('messages.country_region') }}</th>
                    <th>{{ __('messages.year') }}</th>
                    <th class="text-center">{{ __('messages.scores_count') }}</th>
                    <th class="text-end">{{ __('messages.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($alternatives as $alt)
                <tr>
                    <td style="color:var(--tx-3);font-size:12px">{{ $alt->id }}</td>
                    <td>
                        <div class="fw-semibold" style="font-size:13.5px">{{ $alt->getLocalizedTitle() }}</div>
                        @if($alt->source_url)
                        <a href="{{ $alt->source_url }}" target="_blank" style="font-size:11px;color:var(--tx-3);text-decoration:none">
                            <i class="bi bi-link-45deg"></i> {{ __('messages.source') }}
                        </a>
                        @endif
                    </td>
                    <td>
                        <span class="badge {{ $alt->type === 'local' ? 'bg-success' : 'bg-info' }}
                              bg-opacity-10 text-{{ $alt->type === 'local' ? 'success' : 'info' }}" style="font-size:11px">
                            <i class="bi bi-{{ $alt->type === 'local' ? 'geo-alt' : 'globe' }} me-1"></i>
                            {{ __('messages.'.$alt->type) }}
                        </span>
                    </td>
                    <td style="font-size:13px">{{ $alt->country ?? $alt->region ?? '—' }}</td>
                    <td style="font-size:13px;color:var(--tx-2)">{{ $alt->year ?? '—' }}</td>
                    <td class="text-center">
                        <span style="font-size:11.5px;padding:3px 8px;border-radius:6px;border:1px solid var(--bd);color:var(--tx-2);background:transparent">{{ $alt->scores->count() }}</span>
                    </td>
                    <td>
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('alternatives.show', $alt) }}" class="btn btn-sm btn-outline-primary" style="padding:3px 8px"><i class="bi bi-eye"></i></a>
                            @if(auth()->user()->canEdit())
                            <a href="{{ route('alternatives.edit', $alt) }}" class="btn btn-sm btn-outline-secondary" style="padding:3px 8px"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('alternatives.destroy', $alt) }}" onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" style="padding:3px 8px"><i class="bi bi-trash"></i></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-5">
                    <i class="bi bi-inbox" style="font-size:32px;opacity:.3;display:block;margin-bottom:8px"></i>
                    {{ __('messages.no_alternatives') }}
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobil kartalar --}}
    <div class="d-md-none">
        @forelse($alternatives as $alt)
        <div class="p-3" style="border-bottom:1px solid var(--bd-row)">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div style="min-width:0;flex:1">
                    <a href="{{ route('alternatives.show', $alt) }}"
                       class="fw-semibold text-decoration-none text-dark d-block text-truncate" style="font-size:14px">
                        {{ $alt->getLocalizedTitle() }}
                    </a>
                    <div class="d-flex gap-2 mt-1 flex-wrap">
                        <span class="badge {{ $alt->type === 'local' ? 'bg-success' : 'bg-info' }} bg-opacity-10 text-{{ $alt->type === 'local' ? 'success' : 'info' }}" style="font-size:11px">
                            <i class="bi bi-{{ $alt->type === 'local' ? 'geo-alt' : 'globe' }} me-1"></i>{{ __('messages.'.$alt->type) }}
                        </span>
                        @if($alt->country ?? $alt->region)
                        <span style="font-size:12px;color:var(--tx-2)">{{ $alt->country ?? $alt->region }}</span>
                        @endif
                        @if($alt->year)
                        <span style="font-size:12px;color:var(--tx-3)">{{ $alt->year }}</span>
                        @endif
                    </div>
                </div>
                @if(auth()->user()->canEdit())
                <div class="d-flex gap-1 flex-shrink-0">
                    <a href="{{ route('alternatives.edit', $alt) }}" class="btn btn-sm btn-outline-secondary" style="padding:4px 9px"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="{{ route('alternatives.destroy', $alt) }}" onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" style="padding:4px 9px"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
                @endif
            </div>
        </div>
        @empty
        <div class="text-center text-muted py-5">
            <i class="bi bi-inbox" style="font-size:32px;opacity:.3;display:block;margin-bottom:8px"></i>
            {{ __('messages.no_alternatives') }}
        </div>
        @endforelse
    </div>

    @if($alternatives->hasPages())
        <div class="p-3 border-top">{{ $alternatives->links() }}</div>
    @endif
</div>
@endsection