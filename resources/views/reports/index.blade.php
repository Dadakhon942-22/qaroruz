@extends('layouts.app')
@section('title', __('messages.reports'))
@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('messages.reports') }}</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">{{ __('messages.reports') }}</h5>
    <a href="{{ route('reports.comparison') }}" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-bar-chart-line me-1"></i>
        <span class="d-none d-sm-inline">{{ __('messages.comparison_report') }}</span>
    </a>
</div>

<div class="card-base">
    <div class="card-header-bar">
        <h6><i class="bi bi-check-circle me-2 text-success"></i>{{ __('messages.approved_sessions') }}</h6>
    </div>

    {{-- Desktop --}}
    <div class="d-none d-md-block table-responsive">
        <table class="table tbl mb-0">
            <thead>
                <tr>
                    <th>{{ __('messages.session_name') }}</th>
                    <th>{{ __('messages.method') }}</th>
                    <th>{{ __('messages.approved_by') }}</th>
                    <th>{{ __('messages.date') }}</th>
                    <th class="text-end">{{ __('messages.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($approvedSessions as $s)
                <tr>
                    <td>
                        <a href="{{ route('reports.session', $s) }}" class="fw-semibold text-decoration-none" style="font-size:13.5px">
                            {{ $s->getLocalizedTitle() }}
                        </a>
                    </td>
                    <td><span style="font-size:11px;font-weight:700;padding:3px 8px;border-radius:6px;border:1.5px solid var(--bd);color:var(--tx-2);background:transparent;letter-spacing:.3px">{{ strtoupper($s->method) }}</span></td>
                    <td style="font-size:13px;color:var(--tx-2)">{{ $s->approver?->name ?? '—' }}</td>
                    <td style="font-size:12px;color:var(--tx-3)">{{ $s->approved_at?->format('d.m.Y') ?? '—' }}</td>
                    <td>
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('reports.session', $s) }}" class="btn btn-sm btn-outline-primary" style="padding:3px 8px"><i class="bi bi-eye"></i></a>
                            @if(class_exists(\Barryvdh\DomPDF\Facade\Pdf::class))
                            <a href="{{ route('reports.pdf', $s) }}" class="btn btn-sm btn-outline-danger" style="padding:3px 8px" title="{{ __('messages.export_pdf') }}"><i class="bi bi-file-pdf"></i></a>
                            <a href="{{ route('reports.excel', $s) }}" class="btn btn-sm btn-outline-success" style="padding:3px 8px" title="{{ __('messages.export_excel') }}"><i class="bi bi-file-excel"></i></a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-5">
                    <i class="bi bi-inbox" style="font-size:32px;opacity:.3;display:block;margin-bottom:8px"></i>
                    {{ __('messages.no_approved') }}
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobil kartalar --}}
    <div class="d-md-none">
        @forelse($approvedSessions as $s)
        <div class="p-3" style="border-bottom:1px solid var(--bd-row)">
            <a href="{{ route('reports.session', $s) }}" class="fw-semibold text-decoration-none d-block text-truncate" style="font-size:14px;color:var(--tx)">
                {{ $s->getLocalizedTitle() }}
            </a>
            <div class="d-flex align-items-center gap-2 mt-1 flex-wrap">
                <span style="font-size:11px;font-weight:700;padding:3px 8px;border-radius:6px;border:1.5px solid var(--bd);color:var(--tx-2);background:transparent;letter-spacing:.3px">{{ strtoupper($s->method) }}</span>
                <span style="font-size:12px;color:var(--tx-3)">{{ $s->approved_at?->format('d.m.Y') ?? '—' }}</span>
                @if($s->approver)
                <span style="font-size:12px;color:var(--tx-2)"><i class="bi bi-person me-1"></i>{{ $s->approver->name }}</span>
                @endif
            </div>
            <div class="d-flex gap-2 mt-2">
                <a href="{{ route('reports.session', $s) }}" class="btn btn-sm btn-outline-primary flex-grow-1">
                    <i class="bi bi-eye me-1"></i>{{ __('messages.view') }}
                </a>
                @if(class_exists(\Barryvdh\DomPDF\Facade\Pdf::class))
                <a href="{{ route('reports.pdf', $s) }}" class="btn btn-sm btn-outline-danger" style="padding:5px 10px"><i class="bi bi-file-pdf"></i></a>
                <a href="{{ route('reports.excel', $s) }}" class="btn btn-sm btn-outline-success" style="padding:5px 10px"><i class="bi bi-file-excel"></i></a>
                @endif
            </div>
        </div>
        @empty
        <div class="text-center text-muted py-5">
            <i class="bi bi-inbox" style="font-size:32px;opacity:.3;display:block;margin-bottom:8px"></i>
            {{ __('messages.no_approved') }}
        </div>
        @endforelse
    </div>

    @if($approvedSessions->hasPages())
        <div class="p-3 border-top">{{ $approvedSessions->links() }}</div>
    @endif
</div>
@endsection