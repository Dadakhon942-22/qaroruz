@extends('layouts.app')
@section('title', $alternative->getLocalizedTitle())
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('alternatives.index') }}">{{ __('messages.alternatives') }}</a></li>
    <li class="breadcrumb-item active">{{ Str::limit($alternative->getLocalizedTitle(), 40) }}</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-1">{{ $alternative->getLocalizedTitle() }}</h5>
        <span class="badge {{ $alternative->type === 'local' ? 'bg-success' : 'bg-info' }}
              bg-opacity-10 text-{{ $alternative->type === 'local' ? 'success' : 'info' }}">
            {{ __('messages.'.$alternative->type) }}
        </span>
        @if($alternative->country ?? $alternative->region)
        <span class="badge text-bg-light ms-1">{{ $alternative->country ?? $alternative->region }}</span>
        @endif
        @if($alternative->year)
        <span class="badge text-bg-light ms-1">{{ $alternative->year }}</span>
        @endif
    </div>
    @if(auth()->user()->canEdit())
    <a href="{{ route('alternatives.edit', $alternative) }}" class="btn btn-warning btn-sm text-dark">
        <i class="bi bi-pencil me-1"></i>{{ __('messages.edit') }}
    </a>
    @endif
</div>

<div class="row g-3">
    <div class="col-md-5">
        <div class="card-base">
            <div class="card-header-bar"><h6>{{ __('messages.information') }}</h6></div>
            <div class="p-3">
                @if($alternative->getLocalizedDescription())
                <p style="font-size:13.5px;color:var(--tx-2)">{{ $alternative->getLocalizedDescription() }}</p>
                @endif
                @if($alternative->source_url)
                <a href="{{ $alternative->source_url }}" target="_blank" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-link-45deg me-1"></i>{{ __('messages.source') }}
                </a>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card-base">
            <div class="card-header-bar">
                <h6><i class="bi bi-star me-2 text-warning"></i>{{ __('messages.scores_by_criteria') }}</h6>
                @if(auth()->user()->canEdit())
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#scoresModal">
                    <i class="bi bi-pencil me-1"></i>{{ __('messages.edit_scores') }}
                </button>
                @endif
            </div>
            <div class="p-3">
                @forelse($criteria as $crit)
                @php $score = $alternative->scores->firstWhere('criteria_id', $crit->id); @endphp
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div style="font-size:13px;flex:1;min-width:0" class="text-truncate">
                        {{ $crit->getLocalizedName() }}
                    </div>
                    <div class="score-bar" style="width:100px;flex-shrink:0">
                        <div class="score-fill"
                             style="width:{{ ($score?->score ?? 0) * 10 }}%;
                             background:{{ $crit->type === 'benefit' ? '#1a56db' : '#f59e0b' }}">
                        </div>
                    </div>
                    <span style="font-size:13px;font-weight:600;min-width:32px;text-align:right;
                          color:{{ $score ? '#1a56db' : 'var(--tx-3)' }}">
                        {{ $score ? number_format($score->score, 1) : '—' }}
                    </span>
                </div>
                @empty
                <p class="text-muted" style="font-size:13px">{{ __('messages.no_criteria_yet') }}</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

@if(auth()->user()->canEdit())
<div class="modal fade" id="scoresModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('alternatives.scores', $alternative) }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('messages.edit_scores') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2">
                        @foreach($criteria as $crit)
                        @php $score = $alternative->scores->firstWhere('criteria_id', $crit->id); @endphp
                        <div class="col-md-4">
                            <label class="form-label" style="font-size:12.5px">
                                {{ $crit->getLocalizedName() }}
                                <span class="badge {{ $crit->type === 'benefit' ? 'bg-success' : 'bg-warning text-dark' }}
                                      bg-opacity-10 text-{{ $crit->type === 'benefit' ? 'success' : 'warning' }}"
                                      style="font-size:10px">{{ $crit->type }}</span>
                            </label>
                            <input type="number" name="scores[{{ $crit->id }}]"
                                   class="form-control form-control-sm"
                                   value="{{ $score?->score }}"
                                   min="0" max="10" step="0.1" placeholder="0–10">
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('messages.cancel') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('messages.save') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection