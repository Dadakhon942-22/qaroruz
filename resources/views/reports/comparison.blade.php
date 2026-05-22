@extends('layouts.app')
@section('title', __('messages.comparison_report'))
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('reports.index') }}">{{ __('messages.reports') }}</a></li>
    <li class="breadcrumb-item active">{{ __('messages.comparison_short') }}</li>
@endsection

@section('content')
@php
    $criteria      = $criteria      ?? collect();
    $locals        = $locals        ?? collect();
    $foreign       = $foreign       ?? collect();
    $radarLabels   = $radarLabels   ?? [];
    $radarDatasets = $radarDatasets ?? [];
@endphp

{{-- Page header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-1" style="color:var(--tx)">{{ __('messages.comparison_title') }}</h5>
        <p class="mb-0" style="font-size:13px;color:var(--tx-2)">
            {{ $locals->count() }} {{ __('messages.local_cases') }} &nbsp;·&nbsp;
            {{ $foreign->count() }} {{ __('messages.foreign_cases') }}
        </p>
    </div>
</div>

@if($criteria->isEmpty())
<div class="card-base p-5 text-center">
    <i class="bi bi-inbox" style="font-size:40px;opacity:.2;display:block;margin-bottom:12px;color:var(--tx)"></i>
    <p style="color:var(--tx-2);font-size:14px">{{ __('messages.no_criteria') }}</p>
</div>
@else

<div class="row g-3">

    {{-- Radar Chart --}}
    <div class="col-lg-7">
        <div class="card-base h-100">
            <div class="card-header-bar">
                <h6><i class="bi bi-broadcast me-2 text-primary"></i>{{ __('messages.radar_chart') }}</h6>
                <span style="font-size:11px;color:var(--tx-3)">{{ count($radarDatasets) }} {{ __('messages.alternatives_count') }}</span>
            </div>
            <div class="p-4">
                @if(empty($radarDatasets))
                <div class="text-center py-4" style="color:var(--tx-3)">
                    <i class="bi bi-bar-chart" style="font-size:32px;opacity:.3;display:block;margin-bottom:8px"></i>
                    <span style="font-size:13px">{{ __('messages.no_alternatives') }}</span>
                </div>
                @else
                <canvas id="radarChart" style="max-height:340px"></canvas>
                @endif
            </div>
        </div>
    </div>

    {{-- Gap tahlil --}}
    <div class="col-lg-5">
        <div class="card-base h-100">
            <div class="card-header-bar">
                <h6><i class="bi bi-bar-chart me-2 text-warning"></i>{{ __('messages.gap_analysis') }}</h6>
            </div>
            @if($criteria->isEmpty())
            <div class="p-4 text-center" style="color:var(--tx-3);font-size:13px">—</div>
            @else
            <div class="table-responsive">
                <table class="table tbl mb-0">
                    <thead>
                        <tr>
                            <th>{{ __('messages.criteria_col') }}</th>
                            <th class="text-center">{{ __('messages.local_col') }}</th>
                            <th class="text-center">{{ __('messages.foreign_col') }}</th>
                            <th class="text-center">{{ __('messages.gap_col') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($criteria as $crit)
                        @php
                            $la  = round($locals->avg(fn($a)  => (float)($a->scores->firstWhere('criteria_id',$crit->id)?->score  ?? 0)) ?? 0, 2);
                            $fa  = round($foreign->avg(fn($a) => (float)($a->scores->firstWhere('criteria_id',$crit->id)?->score  ?? 0)) ?? 0, 2);
                            $gap = round($fa - $la, 2);
                        @endphp
                        <tr>
                            <td style="font-size:13px;color:var(--tx)">{{ $crit->getLocalizedName() }}</td>
                            <td class="text-center">
                                <span class="badge bg-primary bg-opacity-10 text-primary" style="font-size:11.5px">{{ $la }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info bg-opacity-10 text-info" style="font-size:11.5px">{{ $fa }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $gap > 0 ? 'bg-success' : ($gap < 0 ? 'bg-danger' : 'bg-secondary') }} bg-opacity-10
                                      text-{{ $gap > 0 ? 'success' : ($gap < 0 ? 'danger' : 'secondary') }}" style="font-size:11.5px">
                                    {{ $gap > 0 ? '+' : '' }}{{ $gap }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>

    {{-- Mahalliy holatlar --}}
    <div class="col-lg-6">
        <div class="card-base">
            <div class="card-header-bar">
                <h6><i class="bi bi-geo-alt me-2 text-success"></i>{{ __('messages.local_cases') }}</h6>
                <span class="badge bg-success bg-opacity-10 text-success" style="font-size:11px">{{ $locals->count() }}</span>
            </div>
            @if($locals->isEmpty())
            <div class="p-4 text-center" style="color:var(--tx-3);font-size:13px">{{ __('messages.no_alternatives') }}</div>
            @else
            <div class="table-responsive">
                <table class="table tbl mb-0">
                    <thead>
                        <tr>
                            <th>{{ __('messages.name') }}</th>
                            @foreach($criteria->take(3) as $c)
                            <th class="text-center" style="font-size:11px">{{ Str::limit($c->getLocalizedName(), 10) }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($locals as $alt)
                        <tr>
                            <td style="font-size:13px;color:var(--tx)">{{ Str::limit($alt->getLocalizedTitle(), 25) }}</td>
                            @foreach($criteria->take(3) as $c)
                            @php $sc = $alt->scores->firstWhere('criteria_id', $c->id); @endphp
                            <td class="text-center" style="font-size:13px;font-weight:600;color:#3b82f6">
                                {{ $sc ? number_format($sc->score, 1) : '—' }}
                            </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>

    {{-- Xorijiy holatlar --}}
    <div class="col-lg-6">
        <div class="card-base">
            <div class="card-header-bar">
                <h6><i class="bi bi-globe me-2 text-info"></i>{{ __('messages.foreign_cases') }}</h6>
                <span class="badge bg-info bg-opacity-10 text-info" style="font-size:11px">{{ $foreign->count() }}</span>
            </div>
            @if($foreign->isEmpty())
            <div class="p-4 text-center" style="color:var(--tx-3);font-size:13px">{{ __('messages.no_alternatives') }}</div>
            @else
            <div class="table-responsive">
                <table class="table tbl mb-0">
                    <thead>
                        <tr>
                            <th>{{ __('messages.name') }}</th>
                            @foreach($criteria->take(3) as $c)
                            <th class="text-center" style="font-size:11px">{{ Str::limit($c->getLocalizedName(), 10) }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($foreign as $alt)
                        <tr>
                            <td style="font-size:13px;color:var(--tx)">{{ Str::limit($alt->getLocalizedTitle(), 25) }}</td>
                            @foreach($criteria->take(3) as $c)
                            @php $sc = $alt->scores->firstWhere('criteria_id', $c->id); @endphp
                            <td class="text-center" style="font-size:13px;font-weight:600;color:#06b6d4">
                                {{ $sc ? number_format($sc->score, 1) : '—' }}
                            </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>

</div>
@endif
@endsection

@push('scripts')
<script>
@if(!empty($radarDatasets))
const _labels  = @json($radarLabels);
const _colors  = ['#3b82f6','#06b6d4','#8b5cf6','#22c55e','#ef4444','#f59e0b','#ec4899','#14b8a6'];
const isDark   = () => document.documentElement.getAttribute('data-theme') === 'dark';
const gridCol  = () => isDark() ? 'rgba(255,255,255,.08)' : 'rgba(0,0,0,.06)';
const textCol  = () => isDark() ? '#a8adc4' : '#64748b';

new Chart(document.getElementById('radarChart'), {
    type: 'radar',
    data: {
        labels: _labels,
        datasets: @json($radarDatasets).map((ds, i) => ({
            label: ds.label,
            data: ds.data,
            borderColor: _colors[i % _colors.length],
            backgroundColor: _colors[i % _colors.length] + '18',
            borderWidth: 2,
            pointRadius: 3,
            pointBackgroundColor: _colors[i % _colors.length],
        }))
    },
    options: {
        plugins: {
            legend: {
                position: 'bottom',
                labels: { font: { size: 11 }, boxWidth: 12, padding: 12, color: textCol() }
            }
        },
        scales: {
            r: {
                beginAtZero: true,
                max: 10,
                grid:        { color: gridCol() },
                angleLines:  { color: gridCol() },
                ticks:       { font: { size: 10 }, color: textCol(), backdropColor: 'transparent', stepSize: 2 },
                pointLabels: { font: { size: 11 }, color: textCol() }
            }
        }
    }
});
@endif
</script>
@endpush