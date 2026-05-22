@extends('layouts.app')
@section('title', $session->getLocalizedTitle())
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('decisions.index') }}">{{ __('messages.session_decisions') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ Str::limit($session->getLocalizedTitle(), 35) }}</li>
@endsection

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div style="min-width:0;flex:1">
        <h5 class="fw-bold mb-1" style="font-size:16px">{{ $session->getLocalizedTitle() }}</h5>
        <div class="d-flex gap-2 flex-wrap">
            <span class="badge {{ $session->getStatusBadgeClass() }}">{{ __('messages.'.$session->status) }}</span>
            <span class="badge text-bg-light fw-bold">{{ strtoupper($session->method) }}</span>
            @if($session->consistency_ratio)
            <span class="badge {{ $session->consistency_ratio <= 0.10 ? 'bg-success' : 'bg-danger' }} bg-opacity-10 text-{{ $session->consistency_ratio <= 0.10 ? 'success' : 'danger' }}">
                CR = {{ $session->consistency_ratio }} {{ $session->consistency_ratio <= 0.10 ? '✓' : '⚠ '.__('messages.inconsistent_warn') }}
            </span>
            @endif
        </div>
    </div>

    {{-- Admin: approve / reject --}}
    @if(auth()->user()->isAdmin() && $session->status === 'expert_review')
    <div class="d-flex gap-2 flex-wrap">
        <form method="POST" action="{{ route('decisions.status', $session) }}">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="approved">
            <button class="btn btn-success btn-sm" onclick="return confirm('{{ __('messages.confirm_approve') }}')">
                <i class="bi bi-check-circle me-1"></i>{{ __('messages.approve_btn') }}
            </button>
        </form>
        <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#rejectModal">
            <i class="bi bi-x-circle me-1"></i>{{ __('messages.reject_btn') }}
        </button>
    </div>
    @endif

    {{-- Admin: tasdiqlangan sessiyani bekor qilish --}}
    @if(auth()->user()->isAdmin() && $session->status === 'approved')
    <button class="btn btn-outline-warning btn-sm" data-bs-toggle="modal" data-bs-target="#revokeModal">
        <i class="bi bi-arrow-counterclockwise me-1"></i>{{ __('messages.revoke_btn') }}
    </button>
    @endif

    {{-- Draft: tahrirlash, o'chirish, nusxalash --}}
    @if($session->status === 'draft' && (auth()->id() === $session->created_by || auth()->user()->isAdmin()))
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('decisions.edit', $session) }}" class="btn btn-outline-warning btn-sm">
            <i class="bi bi-pencil me-1"></i>{{ __('messages.edit') }}
        </a>
        <form method="POST" action="{{ route('decisions.destroy', $session) }}"
              onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
            @csrf @method('DELETE')
            <button class="btn btn-outline-danger btn-sm">
                <i class="bi bi-trash me-1"></i>{{ __('messages.delete') }}
            </button>
        </form>
    </div>
    @endif

    {{-- Nusxalash — barcha holat uchun --}}
    @if(auth()->user()->canEdit())
    <form method="POST" action="{{ route('decisions.duplicate', $session) }}">
        @csrf
        <button class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-copy me-1"></i>{{ __('messages.duplicate') }}
        </button>
    </form>
    @endif

    {{-- Expert: hisoblash tugmalari --}}
    @if(auth()->user()->canEdit() && $session->status === 'draft')
    <div class="d-flex gap-2 flex-wrap">
        @if(in_array($session->method, ['ahp', 'combined']))
        <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#ahpModal">
            <i class="bi bi-calculator me-1"></i>{{ __('messages.ahp_calc_btn') }}
        </button>
        @endif
        <form method="POST" action="{{ route('decisions.topsis', $session) }}">
            @csrf
            <button class="btn btn-primary btn-sm" onclick="return confirm('{{ __('messages.confirm_topsis') }}')">
                <i class="bi bi-play-circle me-1"></i>
                {{ $session->method === 'ahp' ? __('messages.ahp_result_btn') : __('messages.topsis_calc_btn') }}
            </button>
        </form>
    </div>
    @endif
</div>

<div class="row g-3">

    {{-- Reyting natijalari --}}
    @if($session->final_rankings)
    <div class="col-lg-5">
        <div class="card-base">
            <div class="card-header-bar">
                <h6><i class="bi bi-trophy me-2 text-warning"></i>{{ __('messages.ranking_results') }}</h6>
                @if($session->status === 'approved')
                <div class="d-flex gap-1">
                    <a href="{{ route('reports.pdf', $session) }}" class="btn btn-sm btn-outline-danger" title="PDF">
                        <i class="bi bi-file-pdf"></i>
                    </a>
                    <a href="{{ route('reports.excel', $session) }}" class="btn btn-sm btn-outline-success" title="Excel">
                        <i class="bi bi-file-excel"></i>
                    </a>
                </div>
                @endif
            </div>
            <div class="p-3">
                @php $medals = ['#f59e0b','#94a3b8','#b45309']; @endphp
                @foreach($session->final_rankings as $r)
                @php $alt = $session->alternatives->find($r['alternative_id']); $cc = $r['closeness_coefficient'] ?? $r['score'] ?? 0; @endphp
                <div class="d-flex align-items-center gap-3 mb-3 p-2 rounded"
                     style="background:{{ $r['rank'] <= 3 ? 'var(--bg-hover)' : '' }}">
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                         style="width:30px;height:30px;font-size:12px;
                         background:{{ $medals[$r['rank']-1] ?? 'var(--bd)' }};
                         color:{{ $r['rank'] <= 3 ? 'white' : 'var(--tx-2)' }}">{{ $r['rank'] }}</div>
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="fw-medium text-truncate" style="font-size:13px">{{ $alt?->getLocalizedTitle() ?? '—' }}</div>
                        <span class="badge {{ $alt?->type === 'local' ? 'bg-success' : 'bg-info' }} bg-opacity-10 text-{{ $alt?->type === 'local' ? 'success' : 'info' }}" style="font-size:10px">
                            {{ __('messages.'.($alt?->type ?? 'local')) }}
                        </span>
                    </div>
                    <div style="font-size:14px;font-weight:700;color:#1a56db;min-width:52px;text-align:right">
                        {{ number_format($cc, 4) }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Bar chart --}}
    <div class="col-lg-7">
        <div class="card-base">
            <div class="card-header-bar"><h6>{{ __('messages.ranking_chart') }}</h6></div>
            <div class="p-3"><canvas id="resultsChart" height="240"></canvas></div>
        </div>
    </div>
    @endif

    {{-- Muqobillar ro'yxati --}}
    <div class="col-lg-6">
        <div class="card-base">
            <div class="card-header-bar">
                <h6><i class="bi bi-list-ul me-2"></i>{{ __('messages.alternatives_count') }} ({{ $session->alternatives->count() }})</h6>
            </div>
            <div class="table-responsive">
                <table class="table tbl mb-0">
                    <thead>
                        <tr>
                            <th>{{ __('messages.name') }}</th>
                            <th>{{ __('messages.type_col') }}</th>
                            <th class="text-center">{{ __('messages.scores_count') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($session->alternatives as $alt)
                        <tr>
                            <td>
                                <a href="{{ route('alternatives.show', $alt) }}"
                                   class="text-decoration-none fw-medium" style="font-size:13px">
                                    {{ $alt->getLocalizedTitle() }}
                                </a>
                            </td>
                            <td>
                                <span class="badge {{ $alt->type === 'local' ? 'bg-success' : 'bg-info' }} bg-opacity-10 text-{{ $alt->type === 'local' ? 'success' : 'info' }}" style="font-size:11px">
                                    {{ __('messages.'.$alt->type) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span style="font-size:11.5px;padding:3px 8px;border-radius:6px;border:1px solid var(--bd);color:var(--tx-2);background:transparent">{{ $alt->scores->count() }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Gap tahlil --}}
    @if(isset($comparisonData['criteria_comparison']))
    <div class="col-lg-6">
        <div class="card-base">
            <div class="card-header-bar"><h6>{{ __('messages.gap_analysis') }}</h6></div>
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
                            <td style="font-size:12px">{{ $row['criteria'] }}</td>
                            <td class="text-center"><span class="badge bg-primary bg-opacity-10 text-primary" style="font-size:11px">{{ $row['local_avg'] }}</span></td>
                            <td class="text-center"><span class="badge bg-info bg-opacity-10 text-info" style="font-size:11px">{{ $row['foreign_avg'] }}</span></td>
                            <td class="text-center">
                                <span class="badge {{ $row['gap'] > 0 ? 'bg-success' : 'bg-danger' }} bg-opacity-10 text-{{ $row['gap'] > 0 ? 'success' : 'danger' }}" style="font-size:11px">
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

    {{-- Tarix --}}
    <div class="col-12">
        <div class="card-base">
            <div class="card-header-bar">
                <h6><i class="bi bi-clock-history me-2"></i>{{ __('messages.history') }}</h6>
            </div>
            <div class="p-3">
                @forelse($session->workflowLogs as $log)
                <div class="d-flex gap-3 mb-2">
                    <div style="font-size:11px;color:var(--tx-3);white-space:nowrap;min-width:120px">
                        {{ $log->created_at->format('d.m.Y H:i') }}
                    </div>
                    <div style="font-size:13px">
                        <strong>{{ $log->user?->name }}</strong>:
                        {{ __('messages.'.$log->from_status) }} → {{ __('messages.'.$log->to_status) }}
                        @if($log->comment)<span class="text-muted"> — {{ $log->comment }}</span>@endif
                    </div>
                </div>
                @empty
                <p class="text-muted mb-0" style="font-size:13px">{{ __('messages.history_empty') }}</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Reject modal --}}
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('decisions.status', $session) }}">
                @csrf @method('PATCH')
                <input type="hidden" name="status" value="rejected">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('messages.reject_reason') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <textarea name="comment" class="form-control" rows="3"
                              placeholder="{{ __('messages.reject_placeholder') }}"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('messages.cancel_btn') }}</button>
                    <button type="submit" class="btn btn-danger">{{ __('messages.reject_btn') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Revoke (bekor qilish) modal --}}
@if(auth()->user()->isAdmin() && $session->status === 'approved')
<div class="modal fade" id="revokeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('decisions.revoke', $session) }}">
                @csrf @method('PATCH')
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title text-warning">
                        <i class="bi bi-arrow-counterclockwise me-2"></i>{{ __('messages.revoke_btn') }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning py-2 mb-3" style="font-size:13px">
                        <i class="bi bi-exclamation-triangle me-1"></i>{{ __('messages.confirm_revoke') }}
                    </div>
                    <label class="form-label" style="font-size:13.5px">{{ __('messages.revoke_reason') }}</label>
                    <textarea name="comment" class="form-control" rows="3"
                              placeholder="{{ __('messages.revoke_placeholder') }}"></textarea>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('messages.cancel_btn') }}</button>
                    <button type="submit" class="btn btn-warning text-dark">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>{{ __('messages.revoke_btn') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

{{-- AHP matrix modal --}}
@if(auth()->user()->canEdit() && $session->status === 'draft' && in_array($session->method, ['ahp','combined']))
<div class="modal fade" id="ahpModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            @php $criteria = \App\Models\Criteria::where('is_active',true)->get(); @endphp
            <form method="POST" action="{{ route('decisions.ahp', $session) }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('messages.ahp_matrix_title') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted" style="font-size:13px">{{ __('messages.ahp_matrix_hint') }}</p>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm" style="font-size:12px">
                            <thead class="table-light">
                                <tr>
                                    <th></th>
                                    @foreach($criteria as $c)
                                    <th class="text-center" style="min-width:90px">{{ Str::limit($c->getLocalizedName(),12) }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($criteria as $i => $ci)
                                <tr>
                                    <th style="font-size:12px">{{ Str::limit($ci->getLocalizedName(),14) }}</th>
                                    @foreach($criteria as $j => $cj)
                                    <td class="text-center p-1">
                                        @if($i === $j)
                                            <input type="hidden" name="matrix[{{ $i }}][{{ $j }}]" value="1">
                                            <span class="fw-bold text-muted">1</span>
                                        @elseif($i < $j)
                                            <input type="number" name="matrix[{{ $i }}][{{ $j }}]"
                                                   class="form-control form-control-sm text-center ahp-input"
                                                   value="1" min="0.11" max="9" step="0.01"
                                                   data-row="{{ $i }}" data-col="{{ $j }}"
                                                   style="width:75px;margin:auto">
                                        @else
                                            <input type="number" name="matrix[{{ $i }}][{{ $j }}]"
                                                   id="ahp-{{ $i }}-{{ $j }}"
                                                   class="form-control form-control-sm text-center"
                                                   value="1" step="0.0001" readonly
                                                   style="width:75px;margin:auto;background:var(--bg-hover)">
                                        @endif
                                    </td>
                                    @endforeach
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('messages.cancel_btn') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('messages.calc_btn') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
@if($session->final_rankings)
const _alts = @json($session->alternatives->mapWithKeys(fn($a)=>[$a->id=>$a->getLocalizedTitle()]));
const _rank = @json($session->final_rankings);
const _medals = ['#f59e0b','#94a3b8','#b45309'];
new Chart(document.getElementById('resultsChart'),{
    type:'bar',
    data:{
        labels:_rank.map(r=>_alts[r.alternative_id]||'#'+r.alternative_id),
        datasets:[{
            label:'Closeness Coefficient',
            data:_rank.map(r=>r.closeness_coefficient??r.score??0),
            backgroundColor:_rank.map((_,i)=>_medals[i]??'#1a56db'),
            borderRadius:5,
        }]
    },
    options:{indexAxis:'y',plugins:{legend:{display:false}},scales:{x:{beginAtZero:true,max:1},y:{grid:{display:false}}}}
});
@endif
document.querySelectorAll('.ahp-input').forEach(inp => {
    inp.addEventListener('input', function(){
        const r = this.dataset.row, c = this.dataset.col;
        const rec = document.getElementById('ahp-'+c+'-'+r);
        if(rec && this.value) rec.value = (1/parseFloat(this.value)).toFixed(4);
    });
});
</script>
@endpush