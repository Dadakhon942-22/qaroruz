@extends('layouts.app')
@section('title', __('messages.compare_sessions'))
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('reports.index') }}">{{ __('messages.reports') }}</a></li>
    <li class="breadcrumb-item active">{{ __('messages.compare_sessions') }}</li>
@endsection

@section('content')

{{-- Sessiya tanlash --}}
<div class="card-base p-4 mb-4">
    <form method="GET" action="{{ route('reports.compare') }}">
        <div class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label fw-medium" style="font-size:13px;color:var(--tx-2)">
                    <i class="bi bi-1-circle me-1" style="color:#3b82f6"></i>{{ __('messages.session_name') }} 1
                </label>
                <select name="s1" class="form-select" style="border-radius:10px">
                    <option value="">— {{ __('messages.select') }} —</option>
                    @foreach($approvedSessions as $s)
                    <option value="{{ $s->id }}" {{ request('s1') == $s->id ? 'selected' : '' }}>
                        {{ Str::limit($s->getLocalizedTitle(), 55) }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1 text-center d-none d-md-block" style="padding-bottom:8px">
                <i class="bi bi-arrow-left-right" style="font-size:20px;color:var(--tx-3)"></i>
            </div>
            <div class="col-md-5">
                <label class="form-label fw-medium" style="font-size:13px;color:var(--tx-2)">
                    <i class="bi bi-2-circle me-1" style="color:#06b6d4"></i>{{ __('messages.session_name') }} 2
                </label>
                <select name="s2" class="form-select" style="border-radius:10px">
                    <option value="">— {{ __('messages.select') }} —</option>
                    @foreach($approvedSessions as $s)
                    <option value="{{ $s->id }}" {{ request('s2') == $s->id ? 'selected' : '' }}>
                        {{ Str::limit($s->getLocalizedTitle(), 55) }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-primary w-100" style="border-radius:10px">
                    <i class="bi bi-arrow-left-right"></i>
                </button>
            </div>
        </div>
    </form>
</div>

@if($session1 && $session2)

{{-- Sarlavhalar --}}
<div class="row g-3 mb-3">
    <div class="col-6">
        <div class="card-base p-3 text-center" style="border-top:3px solid #3b82f6">
            <div class="fw-bold text-truncate" style="font-size:14px;color:#3b82f6">
                {{ $session1->getLocalizedTitle() }}
            </div>
            <div class="d-flex gap-2 justify-content-center mt-1">
                <span style="font-size:11px;font-weight:700;padding:2px 8px;border-radius:6px;border:1.5px solid var(--bd);color:var(--tx-2);background:transparent">
                    {{ strtoupper($session1->method) }}
                </span>
                <span class="badge {{ $session1->getStatusBadgeClass() }}" style="font-size:11px">
                    {{ __('messages.'.$session1->status) }}
                </span>
            </div>
        </div>
    </div>
    <div class="col-6">
        <div class="card-base p-3 text-center" style="border-top:3px solid #06b6d4">
            <div class="fw-bold text-truncate" style="font-size:14px;color:#06b6d4">
                {{ $session2->getLocalizedTitle() }}
            </div>
            <div class="d-flex gap-2 justify-content-center mt-1">
                <span style="font-size:11px;font-weight:700;padding:2px 8px;border-radius:6px;border:1.5px solid var(--bd);color:var(--tx-2);background:transparent">
                    {{ strtoupper($session2->method) }}
                </span>
                <span class="badge {{ $session2->getStatusBadgeClass() }}" style="font-size:11px">
                    {{ __('messages.'.$session2->status) }}
                </span>
            </div>
        </div>
    </div>
</div>

{{-- Reyting natijalari --}}
@if($session1->final_rankings && $session2->final_rankings)
<div class="row g-3 mb-3">
    @foreach([$session1 => '#3b82f6', $session2 => '#06b6d4'] as $sess => $color)
    <div class="col-6">
        <div class="card-base">
            <div class="card-header-bar">
                <h6><i class="bi bi-trophy me-2 text-warning"></i>{{ __('messages.ranking_results') }}</h6>
            </div>
            <div class="p-3">
                @php $medals = ['#f59e0b','#94a3b8','#b45309']; @endphp
                @foreach($sess->final_rankings as $r)
                @php $alt = $sess->alternatives->find($r['alternative_id']); $cc = $r['closeness_coefficient'] ?? $r['score'] ?? 0; @endphp
                <div class="d-flex align-items-center gap-2 mb-2 p-2 rounded"
                     style="background:{{ $r['rank'] <= 3 ? 'var(--bg-hover)' : 'transparent' }}">
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                         style="width:26px;height:26px;font-size:11px;
                         background:{{ $medals[$r['rank']-1] ?? 'var(--bd)' }};
                         color:{{ $r['rank'] <= 3 ? 'white' : 'var(--tx-2)' }}">{{ $r['rank'] }}</div>
                    <div class="flex-grow-1 text-truncate" style="font-size:13px;color:var(--tx)">
                        {{ $alt?->getLocalizedTitle() ?? '—' }}
                    </div>
                    <span style="font-size:13px;font-weight:700;color:{{ $color }}">
                        {{ number_format($cc, 4) }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Grafik --}}
<div class="card-base mb-3">
    <div class="card-header-bar">
        <h6>{{ __('messages.ranking_chart') }}</h6>
    </div>
    <div class="p-3">
        <canvas id="compareChart" height="80"></canvas>
    </div>
</div>
@endif

{{-- Muqobillar --}}
<div class="row g-3">
    @foreach([$session1 => '#3b82f6', $session2 => '#06b6d4'] as $sess => $color)
    <div class="col-6">
        <div class="card-base">
            <div class="card-header-bar">
                <h6><i class="bi bi-list-ul me-2"></i>{{ __('messages.alternatives_count') }} ({{ $sess->alternatives->count() }})</h6>
            </div>
            <div class="p-3">
                @foreach($sess->alternatives as $alt)
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge {{ $alt->type === 'local' ? 'bg-success' : 'bg-info' }} bg-opacity-10
                          text-{{ $alt->type === 'local' ? 'success' : 'info' }}" style="font-size:10px;flex-shrink:0">
                        {{ __('messages.'.$alt->type) }}
                    </span>
                    <span style="font-size:13px;color:var(--tx)">{{ $alt->getLocalizedTitle() }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endforeach
</div>

@elseif($approvedSessions->isEmpty())
<div class="card-base p-5 text-center">
    <i class="bi bi-inbox" style="font-size:40px;opacity:.2;display:block;margin-bottom:12px;color:var(--tx)"></i>
    <p style="color:var(--tx-2);font-size:14px">{{ __('messages.no_approved') }}</p>
</div>

@else
<div class="card-base p-5 text-center">
    <i class="bi bi-arrow-left-right" style="font-size:40px;opacity:.2;display:block;margin-bottom:12px;color:var(--tx)"></i>
    <p style="color:var(--tx-2);font-size:14px">{{ __('messages.select_two_sessions') }}</p>
</div>
@endif

@endsection

@push('scripts')
<script>
@if(isset($session1) && isset($session2) && $session1?->final_rankings && $session2?->final_rankings)
const _a1 = @json($session1->alternatives->mapWithKeys(fn($a) => [$a->id => $a->getLocalizedTitle()]));
const _a2 = @json($session2->alternatives->mapWithKeys(fn($a) => [$a->id => $a->getLocalizedTitle()]));
const _r1 = @json($session1->final_rankings);
const _r2 = @json($session2->final_rankings);

const isDark = () => document.documentElement.getAttribute('data-theme') === 'dark';
const gridColor = () => isDark() ? '#2e3140' : '#e2e8f0';
const textColor = () => isDark() ? '#a8adc4' : '#64748b';

new Chart(document.getElementById('compareChart'), {
    type: 'bar',
    data: {
        labels: _r1.map(r => _a1[r.alternative_id] || '#'+r.alternative_id),
        datasets: [
            {
                label: '{{ Str::limit($session1->getLocalizedTitle(), 30) }}',
                data: _r1.map(r => r.closeness_coefficient ?? r.score ?? 0),
                backgroundColor: '#3b82f6',
                borderRadius: 5,
            },
            {
                label: '{{ Str::limit($session2->getLocalizedTitle(), 30) }}',
                data: _r2.map(r => r.closeness_coefficient ?? r.score ?? 0),
                backgroundColor: '#06b6d4',
                borderRadius: 5,
            }
        ]
    },
    options: {
        scales: {
            x: { grid: { color: gridColor() }, ticks: { color: textColor() } },
            y: { beginAtZero: true, max: 1, grid: { color: gridColor() }, ticks: { color: textColor() } }
        },
        plugins: { legend: { position: 'bottom', labels: { color: textColor() } } }
    }
});
@endif
</script>
@endpush