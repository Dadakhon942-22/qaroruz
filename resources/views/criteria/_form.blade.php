@php $c = $criteria ?? null; @endphp

<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">{{ __('messages.session_title_uz') }} <span class="text-danger">*</span></label>
        <input type="text" name="name_uz" class="form-control @error('name_uz') is-invalid @enderror"
               value="{{ old('name_uz', $c?->name_uz) }}" required>
        @error('name_uz')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">{{ __('messages.session_title_ru') }} <span class="text-danger">*</span></label>
        <input type="text" name="name_ru" class="form-control @error('name_ru') is-invalid @enderror"
               value="{{ old('name_ru', $c?->name_ru) }}" required>
        @error('name_ru')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">{{ __('messages.session_title_en') }} <span class="text-danger">*</span></label>
        <input type="text" name="name_en" class="form-control @error('name_en') is-invalid @enderror"
               value="{{ old('name_en', $c?->name_en) }}" required>
        @error('name_en')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">{{ __('messages.tavsif_uz') }}</label>
        <textarea name="description_uz" class="form-control" rows="2">{{ old('description_uz', $c?->description_uz) }}</textarea>
    </div>
    <div class="col-md-4">
        <label class="form-label">{{ __('messages.tavsif_ru') }}</label>
        <textarea name="description_ru" class="form-control" rows="2">{{ old('description_ru', $c?->description_ru) }}</textarea>
    </div>
    <div class="col-md-4">
        <label class="form-label">{{ __('messages.tavsif_en') }}</label>
        <textarea name="description_en" class="form-control" rows="2">{{ old('description_en', $c?->description_en) }}</textarea>
    </div>

    <div class="col-md-6">
        <label class="form-label">{{ __('messages.category') }} <span class="text-danger">*</span></label>
        <select name="category" class="form-select @error('category') is-invalid @enderror" required>
            <option value="">— {{ __('messages.select') }} —</option>
            @foreach([
                'effectiveness'  => __('messages.category_option_1'),
                'transparency'   => __('messages.category_option_2'),
                'participation'  => __('messages.category_option_3'),
                'accountability' => __('messages.category_option_4'),
                'efficiency'     => __('messages.category_option_5'),
            ] as $val => $lbl)
            <option value="{{ $val }}" {{ old('category', $c?->category) === $val ? 'selected' : '' }}>
                {{ $lbl }}
            </option>
            @endforeach
        </select>
        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">{{ __('messages.criteria_type') }} <span class="text-danger">*</span></label>
        <select name="type" class="form-select @error('type') is-invalid @enderror" required>
            <option value="">— {{ __('messages.select') }} —</option>
            <option value="benefit" {{ old('type', $c?->type) === 'benefit' ? 'selected' : '' }}>
                {{ __('messages.benefit_full') }}
            </option>
            <option value="cost" {{ old('type', $c?->type) === 'cost' ? 'selected' : '' }}>
                {{ __('messages.cost_full') }}
            </option>
        </select>
        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>