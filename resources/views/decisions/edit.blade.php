@extends('layouts.app')
@section('title', __('messages.edit_session'))
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('decisions.index') }}">{{ __('messages.session_decisions') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('decisions.show', $session) }}">{{ Str::limit($session->getLocalizedTitle(), 30) }}</a></li>
    <li class="breadcrumb-item active">{{ __('messages.edit') }}</li>
@endsection

@section('content')
<div class="row justify-content-center">
<div class="col-lg-9">
    <div class="card-base">
        <div class="card-header-bar">
            <h6><i class="bi bi-pencil me-2 text-warning"></i>{{ __('messages.edit_session') }}</h6>
            <span class="badge text-bg-warning" style="font-size:11px">Draft</span>
        </div>
        <div class="p-4">
            @if($errors->any())
            <div class="alert alert-danger py-2 mb-3" style="font-size:13px">
                <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('decisions.update', $session) }}">
                @csrf @method('PATCH')
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">{{ __('messages.session_title_uz') }} <span class="text-danger">*</span></label>
                        <input type="text" name="title_uz"
                               class="form-control @error('title_uz') is-invalid @enderror"
                               value="{{ old('title_uz', $session->title_uz) }}" required>
                        @error('title_uz')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('messages.session_title_ru') }} <span class="text-danger">*</span></label>
                        <input type="text" name="title_ru"
                               class="form-control @error('title_ru') is-invalid @enderror"
                               value="{{ old('title_ru', $session->title_ru) }}" required>
                        @error('title_ru')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('messages.session_title_en') }} <span class="text-danger">*</span></label>
                        <input type="text" name="title_en"
                               class="form-control @error('title_en') is-invalid @enderror"
                               value="{{ old('title_en', $session->title_en) }}" required>
                        @error('title_en')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-5">
                        <label class="form-label">{{ __('messages.calc_method') }} <span class="text-danger">*</span></label>
                        <select name="method" class="form-select" required>
                            <option value="ahp"      {{ old('method', $session->method) === 'ahp'      ? 'selected' : '' }}>{{ __('messages.method_ahp') }}</option>
                            <option value="topsis"   {{ old('method', $session->method) === 'topsis'   ? 'selected' : '' }}>{{ __('messages.method_topsis') }}</option>
                            <option value="combined" {{ old('method', $session->method) === 'combined' ? 'selected' : '' }}>{{ __('messages.method_combined') }}</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label">
                            {{ __('messages.select_alternatives') }} <span class="text-danger">*</span>
                            <span class="text-muted" style="font-size:12px">({{ __('messages.min_two') }})</span>
                        </label>
                        @error('alternative_ids')
                        <div class="text-danger mb-2" style="font-size:12.5px">{{ $message }}</div>
                        @enderror
                        <div class="row g-2">
                            @foreach($alternatives as $alt)
                            @php $checked = in_array($alt->id, old('alternative_ids', $session->alternatives->pluck('id')->toArray())); @endphp
                            <div class="col-md-4 col-lg-3">
                                <label class="d-flex align-items-start gap-2 p-2 rounded border"
                                       style="cursor:pointer;font-size:13px;
                                       background:{{ $alt->type === 'local' ? 'rgba(34,197,94,.06)' : 'rgba(26,86,219,.06)' }};
                                       border-color:{{ $alt->type === 'local' ? 'rgba(34,197,94,.3)' : 'rgba(26,86,219,.3)' }} !important">
                                    <input type="checkbox" name="alternative_ids[]"
                                           value="{{ $alt->id }}" {{ $checked ? 'checked' : '' }}>
                                    <div>
                                        <div class="fw-medium">{{ $alt->getLocalizedTitle() }}</div>
                                        <div style="font-size:11px;color:var(--tx-2)">
                                            <i class="bi bi-{{ $alt->type === 'local' ? 'geo-alt' : 'globe' }}"></i>
                                            {{ $alt->country ?? $alt->region ?? '' }}
                                            {{ $alt->year ? '('.$alt->year.')' : '' }}
                                        </div>
                                    </div>
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-warning text-dark px-4">
                        <i class="bi bi-check-lg me-1"></i>{{ __('messages.save') }}
                    </button>
                    <a href="{{ route('decisions.show', $session) }}" class="btn btn-outline-secondary">
                        {{ __('messages.cancel') }}
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
@endsection