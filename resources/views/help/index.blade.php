@extends('layouts.app')
@section('title', __('messages.help'))
@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('messages.help') }}</li>
@endsection

@section('content')
<div class="row g-4">

    {{-- AHP --}}
    <div class="col-12">
        <div class="card-base">
            <div class="card-header-bar">
                <h6><i class="bi bi-calculator me-2 text-primary"></i>{{ __('messages.method_ahp') }}</h6>
                <span class="badge bg-primary bg-opacity-10 text-primary" style="font-size:11px">Analytic Hierarchy Process</span>
            </div>
            <div class="p-4">
                <div class="row g-4">
                    <div class="col-md-7">
                        <p style="font-size:14px;color:var(--tx);line-height:1.7">
                            {{ __('messages.ahp_description') }}
                        </p>
                        <h6 class="fw-semibold mt-3 mb-2" style="font-size:13.5px;color:var(--tx)">{{ __('messages.ahp_scale_title') }}</h6>
                        <div class="table-responsive">
                            <table class="table tbl mb-0" style="font-size:12.5px">
                                <thead>
                                    <tr>
                                        <th>{{ __('messages.value') }}</th>
                                        <th>{{ __('messages.meaning') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach([1=>__('messages.ahp_1'),3=>__('messages.ahp_3'),5=>__('messages.ahp_5'),7=>__('messages.ahp_7'),9=>__('messages.ahp_9')] as $v=>$m)
                                    <tr>
                                        <td class="fw-bold text-primary">{{ $v }}</td>
                                        <td style="color:var(--tx)">{{ $m }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-5">
                        {{-- CR info box --}}
                        <div style="background:rgba(26,86,219,.08);border-radius:12px;padding:18px;border:1px solid rgba(26,86,219,.2)">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="bi bi-info-circle-fill" style="color:#3b82f6;font-size:16px"></i>
                                <h6 class="fw-semibold mb-0" style="font-size:13px;color:#3b82f6">{{ __('messages.cr_info_title') }}</h6>
                            </div>
                            <p style="font-size:13px;color:var(--tx-2);line-height:1.6;margin-bottom:12px">{{ __('messages.cr_info_text') }}</p>
                            <div style="background:rgba(34,197,94,.08);border-radius:8px;padding:8px 12px;border:1px solid rgba(34,197,94,.2);margin-bottom:8px">
                                <div class="d-flex align-items-center justify-content-between">
                                    <code style="font-size:12px;color:#22c55e;font-weight:700">CR ≤ 0.10 ✓</code>
                                    <span style="font-size:12px;color:var(--tx-2)">{{ __('messages.cr_ok') }}</span>
                                </div>
                            </div>
                            <div style="background:rgba(239,68,68,.08);border-radius:8px;padding:8px 12px;border:1px solid rgba(239,68,68,.2)">
                                <div class="d-flex align-items-center justify-content-between">
                                    <code style="font-size:12px;color:#ef4444;font-weight:700">CR > 0.10 ⚠</code>
                                    <span style="font-size:12px;color:var(--tx-2)">{{ __('messages.cr_bad') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TOPSIS --}}
    <div class="col-12">
        <div class="card-base">
            <div class="card-header-bar">
                <h6><i class="bi bi-bar-chart me-2 text-success"></i>{{ __('messages.method_topsis') }}</h6>
                <span class="badge bg-success bg-opacity-10 text-success" style="font-size:11px">Technique for Order Preference</span>
            </div>
            <div class="p-4">
                <div class="row g-4">
                    <div class="col-md-7">
                        <p style="font-size:14px;color:var(--tx);line-height:1.7">{{ __('messages.topsis_description') }}</p>
                        <h6 class="fw-semibold mt-3 mb-3" style="font-size:13.5px;color:var(--tx)">{{ __('messages.topsis_steps') }}</h6>
                        @foreach([1,2,3,4,5] as $i)
                        <div class="d-flex gap-3 mb-2">
                            <div style="width:24px;height:24px;border-radius:50%;
                                        background:rgba(34,197,94,.12);color:#22c55e;
                                        display:flex;align-items:center;justify-content:center;
                                        font-size:11px;font-weight:700;flex-shrink:0">
                                {{ $i }}
                            </div>
                            <span style="font-size:13px;color:var(--tx);line-height:1.5">{{ __('messages.topsis_step_'.$i) }}</span>
                        </div>
                        @endforeach
                    </div>
                    <div class="col-md-5">
                        {{-- CC info box --}}
                        <div style="background:rgba(34,197,94,.08);border-radius:12px;padding:18px;border:1px solid rgba(34,197,94,.2)">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="bi bi-bullseye" style="color:#22c55e;font-size:16px"></i>
                                <h6 class="fw-semibold mb-0" style="font-size:13px;color:#22c55e">{{ __('messages.cc_info_title') }}</h6>
                            </div>
                            <p style="font-size:13px;color:var(--tx-2);line-height:1.6;margin-bottom:14px">{{ __('messages.cc_info_text') }}</p>
                            <div style="border-top:1px solid rgba(34,197,94,.2);padding-top:12px">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <code style="font-size:12px;color:var(--tx-2)">CC → 1</code>
                                    <span style="font-size:12px;color:#22c55e;font-weight:600">
                                        <i class="bi bi-arrow-up-circle-fill me-1"></i>{{ __('messages.cc_best') }}
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <code style="font-size:12px;color:var(--tx-2)">CC → 0</code>
                                    <span style="font-size:12px;color:#ef4444;font-weight:600">
                                        <i class="bi bi-arrow-down-circle-fill me-1"></i>{{ __('messages.cc_worst') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Workflow --}}
    <div class="col-12">
        <div class="card-base">
            <div class="card-header-bar">
                <h6><i class="bi bi-diagram-3 me-2 text-warning"></i>{{ __('messages.workflow_title') }}</h6>
            </div>
            <div class="p-4">
                {{-- Status flow --}}
                <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
                    @foreach(['draft','in_progress','expert_review','approved'] as $i => $st)
                    <span class="badge px-3 py-2" style="font-size:12px;border-radius:20px;
                        background:{{ match($st) {
                            'draft'         => 'rgba(100,116,139,.12)',
                            'in_progress'   => 'rgba(26,86,219,.12)',
                            'expert_review' => 'rgba(234,179,8,.12)',
                            'approved'      => 'rgba(34,197,94,.12)',
                            default         => 'rgba(100,116,139,.12)'
                        } }};
                        color:{{ match($st) {
                            'draft'         => 'var(--tx-2)',
                            'in_progress'   => '#3b82f6',
                            'expert_review' => '#f59e0b',
                            'approved'      => '#22c55e',
                            default         => 'var(--tx-2)'
                        } }}">
                        {{ __('messages.'.$st) }}
                    </span>
                    @if($i < 3)
                    <i class="bi bi-arrow-right" style="color:var(--tx-3);font-size:12px"></i>
                    @endif
                    @endforeach
                </div>
                {{-- Status descriptions --}}
                <div class="row g-3">
                    @foreach([
                        'draft'         => ['rgba(100,116,139,.08)', 'rgba(100,116,139,.2)', 'var(--tx-2)'],
                        'in_progress'   => ['rgba(26,86,219,.06)',   'rgba(26,86,219,.2)',   '#3b82f6'],
                        'expert_review' => ['rgba(234,179,8,.06)',   'rgba(234,179,8,.2)',   '#f59e0b'],
                        'approved'      => ['rgba(34,197,94,.06)',   'rgba(34,197,94,.2)',   '#22c55e'],
                    ] as $st => [$bg, $bd, $cl])
                    <div class="col-md-3">
                        <div style="background:{{ $bg }};border:1px solid {{ $bd }};border-radius:10px;padding:14px">
                            <div style="font-size:12px;font-weight:700;color:{{ $cl }};margin-bottom:6px">
                                {{ __('messages.'.$st) }}
                            </div>
                            <p style="font-size:12px;color:var(--tx-2);margin:0;line-height:1.5">
                                {{ __('messages.status_desc_'.$st) }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Rollar --}}
    <div class="col-12">
        <div class="card-base">
            <div class="card-header-bar">
                <h6><i class="bi bi-people me-2 text-info"></i>{{ __('messages.roles_title') }}</h6>
            </div>
            <div class="p-4">
                <div class="row g-3">
                    @foreach([
                        'admin'  => ['rgba(26,86,219,.08)',   'rgba(26,86,219,.2)',   '#3b82f6', 'shield-fill'],
                        'expert' => ['rgba(34,197,94,.08)',   'rgba(34,197,94,.2)',   '#22c55e', 'search'],
                        'viewer' => ['rgba(100,116,139,.08)', 'rgba(100,116,139,.2)', 'var(--tx-2)', 'eye'],
                    ] as $role => [$bg, $bd, $cl, $icon])
                    <div class="col-md-4">
                        <div style="background:{{ $bg }};border-radius:12px;padding:18px;border:1px solid {{ $bd }}">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <div style="width:36px;height:36px;border-radius:10px;background:{{ $bg }};border:1px solid {{ $bd }};display:flex;align-items:center;justify-content:center">
                                    <i class="bi bi-{{ $icon }}" style="color:{{ $cl }};font-size:16px"></i>
                                </div>
                                <span style="font-size:14px;font-weight:600;color:{{ $cl }}">{{ __('messages.role_'.$role) }}</span>
                            </div>
                            <p style="font-size:13px;color:var(--tx-2);margin:0;line-height:1.6">
                                {{ __('messages.role_desc_'.$role) }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

</div>
@endsection