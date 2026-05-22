@extends('layouts.app')
@section('title', __('messages.dashboard'))

@section('breadcrumb')
<li class="breadcrumb-item active">{{ __('messages.dashboard') }}</li>
@endsection

@section('content')
<!-- Stat cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ $stats['sessions'] }}</div>
                    <div class="stat-label">{{ __('messages.total_sessions') }}</div>
                </div>
                <div class="stat-icon" style="background:rgba(29,78,216,.15);color:#3b82f6">
                    <i class="bi bi-check2-circle"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ $stats['alternatives'] }}</div>
                    <div class="stat-label">{{ __('messages.total_alternatives') }}</div>
                </div>
                <div class="stat-icon" style="background:rgba(22,101,52,.15);color:#22c55e">
                    <i class="bi bi-list-ul"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ $stats['criteria'] }}</div>
                    <div class="stat-label">{{ __('messages.total_criteria') }}</div>
                </div>
                <div class="stat-icon" style="background:rgba(21,128,61,.15);color:#4ade80">
                    <i class="bi bi-sliders"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ $stats['pending'] }}</div>
                    <div class="stat-label">{{ __('messages.pending_review') }}</div>
                </div>
                <div class="stat-icon" style="background:rgba(133,77,14,.15);color:#f59e0b">
                    <i class="bi bi-clock-history"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Recent sessions -->
    <div class="col-xl-8">
        <div class="data-table">
            <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-semibold">{{ __('messages.recent_sessions') }}</h6>
                <a href="{{ route('decisions.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg me-1"></i>{{ __('messages.add_new') }}
                </a>
            </div>
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>{{ __('messages.decisions') }}</th>
                        <th>{{ __("messages.method") }}</th>
                        <th>{{ __("messages.status") }}</th>
                        <th>{{ __("messages.date") }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentSessions as $session)
                    <tr>
                        <td>
                            <div class="fw-medium">{{ $session->getLocalizedTitle() }}</div>
                            <div style="font-size:12px;color:var(--tx-2)">{{ $session->creator->name }}</div>
                        </td>
                        <td>
                            <span style="font-size:11px;font-weight:700;padding:3px 8px;border-radius:6px;border:1.5px solid var(--bd);color:var(--tx-2);background:transparent;letter-spacing:.5px">
                                {{ strtoupper($session->method) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $session->getStatusBadgeClass() }}" style="font-size:11px">
                                {{ __('messages.' . $session->status) }}
                            </span>
                        </td>
                        <td style="font-size:12px;color:var(--tx-2)">{{ $session->created_at->format('d.m.Y') }}</td>
                        <td>
                            <a href="{{ route('decisions.show', $session) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">{{ __('messages.no_sessions') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Method distribution chart -->
    <div class="col-xl-4">
        <div class="chart-card h-100">
            <h6 class="fw-semibold mb-3">{{ __('messages.method_distribution') }}</h6>
            <canvas id="methodChart" height="200"></canvas>
        </div>
    </div>

    <!-- Alternatives by type -->
    <div class="col-xl-6">
        <div class="chart-card">
            <h6 class="fw-semibold mb-3">{{ __('messages.comparison_summary') }}</h6>
            <canvas id="comparisonChart" height="200"></canvas>
        </div>
    </div>

    <!-- Top ranked alternatives -->
    <div class="col-xl-6">
        <div class="data-table">
            <div class="p-3 border-bottom">
                <h6 class="mb-0 fw-semibold">{{ __('messages.top_ranked') }}</h6>
            </div>
            <div class="p-3">
                @foreach($topRanked ?? [] as $i => $item)
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold"
                         style="width:32px;height:32px;min-width:32px;
                         background:{{ $i === 0 ? '#ffd700' : ($i === 1 ? '#c0c0c0' : '#cd7f32') }};
                         color:#fff;font-size:14px">
                        {{ $i + 1 }}
                    </div>
                    <div class="flex-grow-1">
                        <div style="font-size:13px;font-weight:500">{{ $item['title'] }}</div>
                        <div class="score-bar mt-1">
                            <div class="score-fill" style="width:{{ ($item['score'] * 100) }}%"></div>
                        </div>
                    </div>
                    <div style="font-size:13px;font-weight:600;color:#1a56db">
                        {{ number_format($item['score'], 3) }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Method distribution pie chart
const isDark = () => document.documentElement.getAttribute('data-theme') === 'dark';
const methodChart = new Chart(document.getElementById('methodChart'), {
    type: 'doughnut',
    data: {
        labels: ['AHP', 'TOPSIS', 'Combined'],
        datasets: [{
            data: @json($methodCounts ?? [0,0,0]),
            backgroundColor: ['#3b82f6', '#06b6d4', '#8b5cf6'],
            borderColor: isDark() ? '#1c1f26' : '#ffffff',
            borderWidth: 3,
            hoverOffset: 6,
        }]
    },
    options: {
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    font: { size: 12 },
                    color: isDark() ? '#a8adc4' : '#64748b',
                    padding: 16,
                    usePointStyle: true,
                    pointStyleWidth: 10,
                }
            }
        },
        cutout: '68%'
    }
});

// Dark mode tugmasi bosilganda chart ni yangilash
document.getElementById('darkToggle').addEventListener('click', function() {
    setTimeout(() => {
        const dark = isDark();
        const gridColor = dark ? '#2e3140' : '#e2e8f0';
        const textColor = dark ? '#a8adc4' : '#64748b';

        // Method chart
        methodChart.data.datasets[0].borderColor = dark ? '#1c1f26' : '#ffffff';
        methodChart.options.plugins.legend.labels.color = textColor;
        methodChart.update();

        // Comparison chart
        if (window.compChart) {
            window.compChart.options.scales.x.grid.color = gridColor;
            window.compChart.options.scales.y.grid.color = gridColor;
            window.compChart.options.scales.x.ticks.color = textColor;
            window.compChart.options.scales.y.ticks.color = textColor;
            window.compChart.update();
        }
    }, 50);
});

// Comparison bar chart
window.compChart = new Chart(document.getElementById('comparisonChart'), {
    type: 'bar',
    data: {
        labels: @json($comparisonLabels ?? []),
        datasets: [
            {
                label: "{{ __('messages.local') }}",
                data: @json($localScores ?? []),
                backgroundColor: '#1a56db',
                borderRadius: 4,
            },
            {
                label: "{{ __('messages.foreign') }}",
                data: @json($foreignScores ?? []),
                backgroundColor: '#0891b2',
                borderRadius: 4,
            }
        ]
    },
    options: {
        plugins: { legend: { position: 'top', labels: { font: { size: 12 } } } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
            x: { grid: { display: false } }
        }
    }
});
</script>
@endpush