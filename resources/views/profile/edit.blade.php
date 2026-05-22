@extends('layouts.app')
@section('title', __('messages.my_profile'))
@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('messages.my_profile') }}</li>
@endsection

@section('content')
<div class="row g-3">

    {{-- Asosiy ma'lumotlar --}}
    <div class="col-lg-7">

        {{-- Profil kartasi --}}
        <div class="card-base">
            <div class="card-header-bar">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:36px;height:36px;border-radius:50%;background:var(--primary-dim,rgba(26,86,219,.12));display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="bi bi-person-fill" style="color:var(--primary);font-size:16px"></i>
                    </div>
                    <div>
                        <div style="font-size:14px;font-weight:600;color:var(--tx)">{{ auth()->user()->name }}</div>
                        <div style="font-size:12px;color:var(--tx-2)">{{ auth()->user()->email }}</div>
                    </div>
                </div>
                <span style="font-size:11.5px;font-weight:600;padding:4px 12px;border-radius:20px;
                    background:{{ auth()->user()->isAdmin() ? 'rgba(26,86,219,.12)' : (auth()->user()->isExpert() ? 'rgba(22,101,52,.12)' : 'rgba(100,116,139,.12)') }};
                    color:{{ auth()->user()->isAdmin() ? '#3b82f6' : (auth()->user()->isExpert() ? '#22c55e' : 'var(--tx-2)') }}">
                    <i class="bi bi-{{ auth()->user()->isAdmin() ? 'shield-fill' : (auth()->user()->isExpert() ? 'search' : 'eye') }} me-1"></i>
                    {{ __('messages.role_' . auth()->user()->role) }}
                </span>
            </div>

            <div class="p-4">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible py-2 mb-4" style="font-size:13.5px;border-radius:10px">
                    <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif
                @if($errors->any())
                <div class="alert alert-danger alert-dismissible py-2 mb-4" style="font-size:13.5px;border-radius:10px">
                    <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf @method('PATCH')

                    {{-- Ism --}}
                    <div class="mb-3">
                        <label class="form-label" style="font-size:13px;font-weight:500;color:var(--tx-2)">
                            {{ __('messages.full_name') }}
                        </label>
                        <input type="text" name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', auth()->user()->name) }}" required
                               style="border-radius:10px">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Email --}}
                    <div class="mb-4">
                        <label class="form-label" style="font-size:13px;font-weight:500;color:var(--tx-2)">
                            {{ __('messages.email') }}
                        </label>
                        <input type="text" class="form-control" value="{{ auth()->user()->email }}"
                               disabled style="border-radius:10px">
                        <div style="font-size:12px;color:var(--tx-3);margin-top:4px">
                            <i class="bi bi-lock me-1"></i>{{ __('messages.email_readonly') }}
                        </div>
                    </div>

                    {{-- Parol o'zgartirish --}}
                    <div style="border-top:1px solid var(--bd);padding-top:20px;margin-bottom:4px">
                        <div style="font-size:12.5px;color:var(--tx-2);margin-bottom:16px">
                            <i class="bi bi-lock me-1"></i>{{ __('messages.change_password_optional') }}
                        </div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label" style="font-size:13px;color:var(--tx-2)">{{ __('messages.current_password') }}</label>
                                <input type="password" name="current_password"
                                       class="form-control @error('current_password') is-invalid @enderror"
                                       style="border-radius:10px">
                                @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" style="font-size:13px;color:var(--tx-2)">{{ __('messages.new_password') }}</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="np"
                                           class="form-control @error('password') is-invalid @enderror"
                                           minlength="8" style="border-radius:10px 0 0 10px">
                                    <button type="button" class="btn btn-outline-secondary"
                                            style="border-radius:0 10px 10px 0;border-left:none"
                                            onclick="togglePwd('np','npi')">
                                        <i class="bi bi-eye" id="npi" style="font-size:13px"></i>
                                    </button>
                                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" style="font-size:13px;color:var(--tx-2)">{{ __('messages.password_confirm') }}</label>
                                <div class="input-group">
                                    <input type="password" name="password_confirmation" id="cp"
                                           class="form-control" minlength="8"
                                           style="border-radius:10px 0 0 10px">
                                    <button type="button" class="btn btn-outline-secondary"
                                            style="border-radius:0 10px 10px 0;border-left:none"
                                            onclick="togglePwd('cp','cpi')">
                                        <i class="bi bi-eye" id="cpi" style="font-size:13px"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 mt-4">
                        <button type="submit" class="btn btn-primary px-4" style="border-radius:10px">
                            <i class="bi bi-check-lg me-1"></i>{{ __('messages.save') }}
                        </button>
                        <button type="button" class="btn btn-outline-danger ms-auto px-4"
                                style="border-radius:10px"
                                onclick="document.getElementById('logout-form').submit()">
                            <i class="bi bi-box-arrow-right me-1"></i>{{ __('messages.logout') }}
                        </button>
                    </div>
                </form>

                <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display:none">@csrf</form>
            </div>
        </div>

        {{-- Hisobni o'chirish --}}
        @if(!auth()->user()->isAdmin())
        <div class="card-base mt-3" style="border-color:rgba(239,68,68,.25)">
            <div class="card-header-bar" style="background:rgba(239,68,68,.06)">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-trash" style="color:#ef4444;font-size:15px"></i>
                    <span style="font-size:14px;font-weight:600;color:#ef4444">{{ __('messages.delete_account') }}</span>
                </div>
                <span style="font-size:11px;padding:2px 10px;border-radius:20px;background:rgba(239,68,68,.1);color:#ef4444;font-weight:500">
                    {{ __('messages.irreversible') }}
                </span>
            </div>
            <div class="p-4">
                <p style="font-size:13.5px;color:var(--tx-2);line-height:1.6;margin-bottom:16px">
                    <i class="bi bi-exclamation-triangle text-warning me-1"></i>
                    {{ __('messages.delete_account_warning') }}
                </p>
                <button class="btn btn-danger px-4" style="border-radius:10px;font-size:13.5px"
                        data-bs-toggle="modal" data-bs-target="#deleteModal">
                    <i class="bi bi-trash me-1"></i>{{ __('messages.delete_account') }}
                </button>
            </div>
        </div>
        @endif
    </div>

    {{-- Viewer: mezon vaznlari --}}
    @if(auth()->user()->isViewer())
    <div class="col-lg-5">
        <div class="card-base">
            <div class="card-header-bar">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-sliders" style="color:#f59e0b;font-size:15px"></i>
                    <span style="font-size:14px;font-weight:600;color:var(--tx)">{{ __('messages.my_criteria_weights') }}</span>
                </div>
            </div>
            <div class="p-4">
                <p style="font-size:13px;color:var(--tx-2);line-height:1.6;margin-bottom:20px">
                    {{ __('messages.criteria_weight_hint') }}
                </p>
                <form method="POST" action="{{ route('profile.weights') }}">
                    @csrf
                    @forelse($criteria as $crit)
                    @php $saved = session('viewer_weights.'.$crit->id, 5); @endphp
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div style="flex:1;min-width:0">
                            <div style="font-size:13px;font-weight:500;color:var(--tx);margin-bottom:2px">
                                {{ $crit->getLocalizedName() }}
                            </div>
                            <span style="font-size:10.5px;font-weight:600;padding:2px 8px;border-radius:20px;
                                background:{{ $crit->type === 'benefit' ? 'rgba(34,197,94,.12)' : 'rgba(245,158,11,.12)' }};
                                color:{{ $crit->type === 'benefit' ? '#22c55e' : '#f59e0b' }}">
                                {{ $crit->type === 'benefit' ? __('messages.benefit_type') : __('messages.cost_type') }}
                            </span>
                        </div>
                        <input type="number" name="weights[{{ $crit->id }}]"
                               class="form-control form-control-sm text-center"
                               style="width:64px;border-radius:8px;font-weight:600"
                               value="{{ $saved }}" min="0" max="10" step="0.5">
                    </div>
                    @empty
                    <p style="font-size:13px;color:var(--tx-3)">{{ __('messages.no_criteria') }}</p>
                    @endforelse
                    <div style="border-top:1px solid var(--bd);padding-top:16px;margin-top:8px">
                        <button type="submit" class="btn btn-warning text-dark px-4" style="border-radius:10px;font-size:13.5px">
                            <i class="bi bi-save me-1"></i>{{ __('messages.save_weights') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>

{{-- Delete modal --}}
@if(!auth()->user()->isAdmin())
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px;border:1px solid var(--bd)">
            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf @method('DELETE')
                <div class="modal-header border-0 pb-0 pt-4 px-4">
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:44px;height:44px;border-radius:12px;background:rgba(239,68,68,.12);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                            <i class="bi bi-trash-fill" style="color:#ef4444;font-size:20px"></i>
                        </div>
                        <div>
                            <div style="font-size:16px;font-weight:600;color:#ef4444">{{ __('messages.delete_account') }}</div>
                            <div style="font-size:12.5px;color:var(--tx-2)">{{ auth()->user()->email }}</div>
                        </div>
                    </div>
                </div>
                <div class="modal-body px-4 pt-3 pb-2">
                    <div style="background:rgba(239,68,68,.06);border:1px solid rgba(239,68,68,.2);border-radius:10px;padding:12px 14px;margin-bottom:16px">
                        <p style="font-size:13.5px;color:var(--tx);line-height:1.6;margin:0">
                            {{ __('messages.delete_account_warning') }}
                        </p>
                    </div>
                    <label class="form-label" style="font-size:13.5px;font-weight:500;color:var(--tx)">
                        {{ __('messages.confirm_password_label') }}
                    </label>
                    <input type="password" name="confirm_password"
                           class="form-control @error('confirm_password') is-invalid @enderror"
                           placeholder="••••••••" required autofocus style="border-radius:10px">
                    @error('confirm_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="modal-footer border-0 px-4 pb-4 gap-2">
                    <button type="button" class="btn btn-outline-secondary flex-grow-1"
                            style="border-radius:10px" data-bs-dismiss="modal">
                        {{ __('messages.cancel') }}
                    </button>
                    <button type="submit" class="btn btn-danger flex-grow-1" style="border-radius:10px">
                        <i class="bi bi-trash me-1"></i>{{ __('messages.delete_account') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
function togglePwd(inputId, iconId) {
    const i = document.getElementById(inputId);
    const ic = document.getElementById(iconId);
    i.type = i.type === 'password' ? 'text' : 'password';
    ic.className = i.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
}
</script>
@endpush