@extends('layouts.app')
@section('title', $session->getLocalizedTitle())
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('reports.index') }}">{{ __('messages.reports') }}</a></li>
    <li class="breadcrumb-item active">{{ __('messages.report') }}</li>
@endsection

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div style="min-width:0;flex:1">
        <h5 class="fw-bold mb-2" style="color:var(--tx)">{{ $session->getLocalizedTitle() }}</h5>
        <div class="d-flex gap-2 flex-wrap">
            <span class="badge badge-approved" style="font-size:11.5px">{{ __('messages.approved') }}</span>
            <span style="font-size:11.5px;font-weight:700;padding:3px 8px;border-radius:6px;border:1.5px solid var(--bd);color:var(--tx-2);background:transparent">
                {{ strtoupper($session->method) }}
            </span>
            @if($session->consistency_ratio)
            <span class="badge bg-success bg-opacity-10 text-success" style="font-size:11px">
                CR = {{ $session->consistency_ratio }} ✓
            </span>
            @endif
        </div>
    </div>
    {{-- PDF/Excel faqat paket bo'lsa --}}
    @if(class_exists(\Barryvdh\DomPDF\Facade\Pdf::class) || class_exists(\Maatwebsite\Excel\Facades\Excel::class))
    <div class="d-flex gap-2 flex-shrink-0">
        @if(class_exists(\Barryvdh\DomPDF\Facade\Pdf::class))
        <a href="{{ route('reports.pdf', $session) }}" class="btn btn-danger btn-sm">
            <i class="bi bi-file-pdf me-1"></i>PDF
        </a>
        @endif
        @if(class_exists(\Maatwebsite\Excel\Facades\Excel::class))
        <a href="{{ route('reports.excel', $session) }}" class="btn btn-success btn-sm">
            <i class="bi bi-file-excel me-1"></i>Excel
        </a>
        @endif
    </div>
    @endif
</div>

<div class="row g-3">

    {{-- Reyting natijalari --}}
    <div class="col-lg-4">
        <div class="card-base">
            <div class="card-header-bar">
                <h6><i class="bi bi-trophy me-2 text-warning"></i>{{ __('messages.ranking_results') }}</h6>
            </div>
            <div class="p-3">
                @php $medals = ['#f59e0b','#94a3b8','#b45309']; @endphp
                @forelse($session->final_rankings ?? [] as $r)
                @php
                    $alt = $session->alternatives->find($r['alternative_id']);
                    $cc  = $r['closeness_coefficient'] ?? $r['score'] ?? 0;
                @endphp
                <div class="d-flex align-items-center gap-3 mb-3 p-2 rounded"
                     style="background:{{ $r['rank'] <= 3 ? 'var(--bg-hover)' : 'transparent' }}">
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                         style="width:32px;height:32px;font-size:13px;
                                background:{{ $medals[($r['rank']-1)] ?? 'var(--bd)' }};
                                color:{{ $r['rank'] <= 3 ? '#fff' : 'var(--tx-2)' }}">
                        {{ $r['rank'] }}
                    </div>
                    <div class="flex-grow-1" style="min-width:0">
                        <div class="text-truncate fw-medium" style="font-size:13px;color:var(--tx)">
                            {{ $alt?->getLocalizedTitle() ?? '—' }}
                        </div>
                        <span class="badge {{ ($alt?->type === 'local') ? 'bg-success' : 'bg-info' }} bg-opacity-10
                              text-{{ ($alt?->type === 'local') ? 'success' : 'info' }}" style="font-size:10px">
                            {{ __('messages.'.($alt?->type ?? 'local')) }}
                        </span>
                    </div>
                    <div class="fw-bold flex-shrink-0" style="font-size:14px;color:#1a56db;min-width:52px;text-align:right">
                        {{ number_format($cc, 4) }}
                    </div>
                </div>
                @empty
                <p class="text-center" style="color:var(--tx-3);font-size:13px">—</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Bar chart --}}
    <div class="col-lg-8">
        <div class="card-base">
            <div class="card-header-bar">
                <h6>{{ __('messages.ranking_chart') }}</h6>
            </div>
            <div class="p-3" style="position:relative;height:220px">
                <canvas id="resultsChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Gap tahlil --}}
    @if(!empty($comparisonData['criteria_comparison']))
    <div class="col-lg-6">
        <div class="card-base">
            <div class="card-header-bar">
                <h6><i class="bi bi-bar-chart me-2 text-warning"></i>{{ __('messages.gap_analysis') }}</h6>
            </div>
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
                        @foreach($comparisonData['criteria_comparison'] as $row)
                        <tr>
                            <td style="font-size:13px;color:var(--tx)">{{ $row['criteria'] }}</td>
                            <td class="text-center">
                                <span class="badge bg-primary bg-opacity-10 text-primary" style="font-size:11px">{{ $row['local_avg'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info bg-opacity-10 text-info" style="font-size:11px">{{ $row['foreign_avg'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $row['gap'] > 0 ? 'bg-success' : 'bg-danger' }} bg-opacity-10
                                      text-{{ $row['gap'] > 0 ? 'success' : 'danger' }}" style="font-size:11px">
                                    {{ $row['gap'] > 0 ? '+' : '' }}{{ $row['gap'] }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    {{-- Radar --}}
    @if(isset($comparisonData['radar_data']))
    <div class="col-lg-6">
        <div class="card-base">
            <div class="card-header-bar">
                <h6><i class="bi bi-broadcast me-2 text-primary"></i>{{ __('messages.radar_chart') }}</h6>
            </div>
            <div class="p-3" style="position:relative;height:260px">
                <canvas id="radarChart"></canvas>
            </div>
        </div>
    </div>
    @endif

    {{-- Sessiya ma'lumotlari --}}
    <div class="col-12">
        <div class="card-base">
            <div class="card-header-bar">
                <h6><i class="bi bi-info-circle me-2"></i>{{ __('messages.session_info') }}</h6>
            </div>
            <div class="p-3 row g-3">
                <div class="col-6 col-md-3">
                    <div style="font-size:11px;color:var(--tx-3);margin-bottom:4px">{{ __('messages.creator') }}</div>
                    <div style="font-size:13.5px;font-weight:500;color:var(--tx)">{{ $session->creator->name }}</div>
                </div>
                <div class="col-6 col-md-3">
                    <div style="font-size:11px;color:var(--tx-3);margin-bottom:4px">{{ __('messages.approved_by') }}</div>
                    <div style="font-size:13.5px;font-weight:500;color:var(--tx)">{{ $session->approver?->name ?? '—' }}</div>
                </div>
                <div class="col-6 col-md-3">
                    <div style="font-size:11px;color:var(--tx-3);margin-bottom:4px">{{ __('messages.date') }}</div>
                    <div style="font-size:13.5px;font-weight:500;color:var(--tx)">
                        {{ $session->approved_at?->format('d.m.Y H:i') ?? '—' }}
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div style="font-size:11px;color:var(--tx-3);margin-bottom:4px">{{ __('messages.alternatives_count') }}</div>
                    <div style="font-size:13.5px;font-weight:500;color:var(--tx)">
                        {{ $comparisonData['local_count'] ?? 0 }} {{ __('messages.local') }} +
                        {{ $comparisonData['foreign_count'] ?? 0 }} {{ __('messages.foreign') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
const isDark = () => document.documentElement.getAttribute('data-theme') === 'dark';
const gridColor = () => isDark() ? 'rgba(255,255,255,.07)' : 'rgba(0,0,0,.06)';
const textColor = () => isDark() ? '#a8adc4' : '#64748b';

@if($session->final_rankings)
const _alts  = @json($session->alternatives->mapWithKeys(fn($a) => [$a->id => $a->getLocalizedTitle()]));
const _rank  = @json($session->final_rankings);
const _medal = ['#f59e0b','#94a3b8','#b45309','#1a56db','#059669','#7c3aed'];

new Chart(document.getElementById('resultsChart'), {
    type: 'bar',
    data: {
        labels: _rank.map(r => _alts[r.alternative_id] || '#'+r.alternative_id),
        datasets: [{
            label: 'Closeness Coefficient',
            data:  _rank.map(r => +(r.closeness_coefficient ?? r.score ?? 0).toFixed(4)),
            backgroundColor: _rank.map((_,i) => _medal[i] ?? '#1a56db'),
            borderRadius: 6,
            maxBarThickness: 40,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: { callbacks: { label: ctx => ' CC: ' + ctx.parsed.y.toFixed(4) } }
        },
        scales: {
            x: { grid: { display: false }, ticks: { color: textColor(), font: { size: 11 }, maxRotation: 30 } },
            y: { beginAtZero: true, max: 1, grid: { color: gridColor() }, ticks: { color: textColor(), font: { size: 11 } } },
        }
    }
});
@endif

@if(isset($comparisonData['radar_data']))
const _rd = @json($comparisonData['radar_data']);
const _clrs = ['#1a56db','#0891b2','#7c3aed','#059669','#dc2626','#d97706'];

new Chart(document.getElementById('radarChart'), {
    type: 'radar',
    data: {
        labels: _rd.labels,
        datasets: _rd.datasets.map((ds,i) => ({
            label: ds.label,
            data: ds.data,
            borderColor: _clrs[i % _clrs.length],
            backgroundColor: _clrs[i % _clrs.length] + '18',
            borderWidth: 2,
            pointRadius: 3,
            pointBackgroundColor: _clrs[i % _clrs.length],
        }))
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'bottom', labels: { font: { size: 11 }, boxWidth: 12, padding: 10, color: textColor() } }
        },
        scales: {
            r: {
                beginAtZero: true, max: 10,
                grid:        { color: gridColor() },
                angleLines:  { color: gridColor() },
                ticks:       { backdropColor: 'transparent', color: textColor(), font: { size: 10 }, stepSize: 2 },
                pointLabels: { color: textColor(), font: { size: 11 } }
            }
        }
    }
});
@endif
</script>
@endpush