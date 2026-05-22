@php $a = $alternative ?? null; @endphp

<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">{{ __('messages.session_title_uz') }} <span class="text-danger">*</span></label>
        <input type="text" name="title_uz" class="form-control @error('title_uz') is-invalid @enderror"
               value="{{ old('title_uz', $a?->title_uz) }}" required>
        @error('title_uz')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">{{ __('messages.session_title_ru') }} <span class="text-danger">*</span></label>
        <input type="text" name="title_ru" class="form-control @error('title_ru') is-invalid @enderror"
               value="{{ old('title_ru', $a?->title_ru) }}" required>
        @error('title_ru')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">{{ __('messages.session_title_en') }} <span class="text-danger">*</span></label>
        <input type="text" name="title_en" class="form-control @error('title_en') is-invalid @enderror"
               value="{{ old('title_en', $a?->title_en) }}" required>
        @error('title_en')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">{{ __('messages.tavsif_uz') }}</label>
        <textarea name="description_uz" class="form-control" rows="2">{{ old('description_uz', $a?->description_uz) }}</textarea>
    </div>
    <div class="col-md-4">
        <label class="form-label">{{ __('messages.tavsif_ru') }}</label>
        <textarea name="description_ru" class="form-control" rows="2">{{ old('description_ru', $a?->description_ru) }}</textarea>
    </div>
    <div class="col-md-4">
        <label class="form-label">{{ __('messages.tavsif_en') }}</label>
        <textarea name="description_en" class="form-control" rows="2">{{ old('description_en', $a?->description_en) }}</textarea>
    </div>

    <div class="col-md-3">
        <label class="form-label">{{ __('messages.type_col') }} <span class="text-danger">*</span></label>
        <select name="type" id="altType" class="form-select @error('type') is-invalid @enderror"
                required onchange="toggleFields()">
            <option value="">— {{ __('messages.select') }} —</option>
            <option value="local"   {{ old('type', $a?->type) === 'local'   ? 'selected' : '' }}>{{ __('messages.local_case') }}</option>
            <option value="foreign" {{ old('type', $a?->type) === 'foreign' ? 'selected' : '' }}>{{ __('messages.foreign_case') }}</option>
        </select>
        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-3" id="fieldCountry">
        <label class="form-label">{{ __('messages.country') }}</label>
        <input type="text" name="country" class="form-control"
               value="{{ old('country', $a?->country) }}">
    </div>

    <div class="col-md-3" id="fieldRegion">
        <label class="form-label">{{ __('messages.region_city') }}</label>
        <input type="text" name="region" class="form-control"
               value="{{ old('region', $a?->region) }}">
    </div>

    <div class="col-md-3">
        <label class="form-label">{{ __('messages.year') }}</label>
        <input type="number" name="year" class="form-control"
               value="{{ old('year', $a?->year) }}" min="1990" max="2030">
    </div>

    <div class="col-12">
        <label class="form-label">{{ __('messages.source_url') }}</label>
        <input type="url" name="source_url" class="form-control"
               value="{{ old('source_url', $a?->source_url) }}" placeholder="https://...">
    </div>

    @if(isset($criteria) && $criteria->count())
    <div class="col-12">
        <hr class="my-1">
        <h6 class="fw-semibold mb-3" style="font-size:14px">
            <i class="bi bi-star me-2 text-warning"></i>{{ __('messages.scores_by_criteria') }}
        </h6>
        <div class="row g-2">
            @foreach($criteria as $crit)
            @php $existingScore = isset($scores) ? ($scores[$crit->id]->score ?? null) : null; @endphp
            <div class="col-md-4 col-lg-3">
                <label class="form-label" style="font-size:12px">
                    {{ $crit->getLocalizedName() }}
                    <span class="badge {{ $crit->type === 'benefit' ? 'bg-success' : 'bg-warning text-dark' }}
                          bg-opacity-10 text-{{ $crit->type === 'benefit' ? 'success' : 'warning' }}"
                          style="font-size:10px">{{ $crit->type }}</span>
                </label>
                <input type="number" name="scores[{{ $crit->id }}]"
                       class="form-control form-control-sm"
                       value="{{ old('scores.'.$crit->id, $existingScore) }}"
                       min="0" max="10" step="0.1" placeholder="0–10">
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
function toggleFields() {
    const t = document.getElementById('altType').value;
    document.getElementById('fieldCountry').style.display = t === 'foreign' ? '' : 'none';
    document.getElementById('fieldRegion').style.display  = t === 'local'   ? '' : 'none';
}
toggleFields();
</script>
@endpush