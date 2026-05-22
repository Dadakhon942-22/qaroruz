@extends('layouts.app')
@section('title', 'Bosh sahifa')

@section('breadcrumb')
<li class="breadcrumb-item active">Bosh sahifa</li>
@endsection

@section('content')

{{-- Salom --}}
<div class="mb-4">
    <h5 class="fw-bold mb-1">Xush kelibsiz, {{ auth()->user()->name }} 👋</h5>
    <p class="text-muted mb-0" style="font-size:13px">
        Quyida tasdiqlangan qaror sessiyalari va ularning natijalari ko'rsatilgan.
    </p>
</div>

{{-- 3 ta sodda statistika --}}
<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="card-base p-3 d-flex align-items-center gap-3">
            <div style="width:44px;height:44px;background:#dbeafe;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <i class="bi bi-check-circle-fill" style="color:#1d4ed8;font-size:20px"></i>
            </div>
            <div>
                <div style="font-size:22px;font-weight:700;color:#1a56db;line-height:1">{{ $totalApproved }}</div>
                <div style="font-size:12px;color:var(--tx-2)">Tasdiqlangan sessiya</div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card-base p-3 d-flex align-items-center gap-3">
            <div style="width:44px;height:44px;background:#dcfce7;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <i class="bi bi-geo-alt-fill" style="color:#166534;font-size:20px"></i>
            </div>
            <div>
                <div style="font-size:22px;font-weight:700;color:#166534;line-height:1">{{ $totalLocalAlts }}</div>
                <div style="font-size:12px;color:var(--tx-2)">Mahalliy muqobil</div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card-base p-3 d-flex align-items-center gap-3">
            <div style="width:44px;height:44px;background:#e0f2fe;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <i class="bi bi-globe" style="color:#0369a1;font-size:20px"></i>
            </div>
            <div>
                <div style="font-size:22px;font-weight:700;color:#0369a1;line-height:1">{{ $totalForeignAlts }}</div>
                <div style="font-size:12px;color:var(--tx-2)">Xorijiy muqobil</div>
            </div>
        </div>
    </div>
</div>

{{-- Tasdiqlangan sessiyalar ro'yxati --}}
<div class="card-base">
    <div class="card-header-bar">
        <h6><i class="bi bi-list-check me-2 text-success"></i>Tasdiqlangan qaror sessiyalari</h6>
    </div>

    @forelse($approvedSessions as $session)
    <div class="p-3 border-bottom">
        <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">

            {{-- Sarlavha va meta --}}
            <div style="min-width:0;flex:1">
                <a href="{{ route('decisions.show', $session) }}"
                   class="fw-medium text-decoration-none"
                   style="font-size:14px;color:#1a56db">
                    {{ $session->getLocalizedTitle() }}
                </a>
                <div class="d-flex gap-2 flex-wrap mt-1" style="font-size:12px;color:var(--tx-2)">
                    <span><i class="bi bi-person me-1"></i>{{ $session->creator->name }}</span>
                    @if($session->approver)
                    <span><i class="bi bi-check2 me-1 text-success"></i>{{ $session->approver->name }}</span>
                    @endif
                    <span><i class="bi bi-calendar3 me-1"></i>{{ $session->approved_at?->format('d.m.Y') ?? '—' }}</span>
                    <span class="badge text-bg-light fw-normal">{{ strtoupper($session->method) }}</span>
                </div>
            </div>

            {{-- Natijalar (top 3) --}}
            <div style="min-width:220px">
                @php $medals = ['#f59e0b','#94a3b8','#b45309']; @endphp
                @foreach(array_slice($session->final_rankings ?? [], 0, 3) as $i => $r)
                @php $alt = $session->alternatives->find($r['alternative_id']); @endphp
                <div class="d-flex align-items-center gap-2 mb-1">
                    <div style="width:18px;height:18px;border-radius:50%;background:{{ $medals[$i] ?? 'var(--bd)' }};
                                display:flex;align-items:center;justify-content:center;
                                font-size:10px;font-weight:700;color:white;flex-shrink:0">
                        {{ $i + 1 }}
                    </div>
                    <div class="text-truncate" style="font-size:12px;max-width:140px">
                        {{ $alt?->getLocalizedTitle() ?? '—' }}
                    </div>
                    <div style="font-size:12px;font-weight:600;color:#1a56db;white-space:nowrap;margin-left:auto">
                        {{ number_format($r['closeness_coefficient'] ?? $r['score'] ?? 0, 3) }}
                    </div>
                </div>
                @endforeach
                @if(empty($session->final_rankings))
                <span class="text-muted" style="font-size:12px">Natijalar yo'q</span>
                @endif
            </div>

            {{-- Ko'rish tugmasi --}}
            <div class="flex-shrink-0">
                <a href="{{ route('decisions.show', $session) }}"
                   class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-eye me-1"></i>Ko'rish
                </a>
                <a href="{{ route('reports.session', $session) }}"
                   class="btn btn-sm btn-outline-secondary ms-1">
                    <i class="bi bi-bar-chart-line"></i>
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="p-5 text-center text-muted">
        <i class="bi bi-inbox" style="font-size:40px;display:block;margin-bottom:12px;opacity:.4"></i>
        <div style="font-size:14px">Hozircha tasdiqlangan sessiyalar yo'q</div>
        <div style="font-size:12px;margin-top:4px">Natijalar admin tomonidan tasdiqlanganidan so'ng bu yerda ko'rinadi</div>
    </div>
    @endforelse

    @if($approvedSessions->hasPages())
    <div class="p-3">{{ $approvedSessions->links() }}</div>
    @endif
</div>

@endsection