@php $u = $user ?? null; $isEdit = $isEdit ?? false; @endphp
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">{{ __('messages.full_name') }} <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $u?->name) }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('messages.email') }} <span class="text-danger">*</span></label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $u?->email) }}" required>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('messages.password') }} {{ $isEdit ? '' : '*' }}</label>
        <input type="password" name="password"
               class="form-control @error('password') is-invalid @enderror"
               {{ $isEdit ? '' : 'required' }} minlength="8">
        @if($isEdit)<small class="text-muted">{{ __('messages.password_leave_empty') }}</small>@endif
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('messages.password_confirm') }} {{ $isEdit ? '' : '*' }}</label>
        <input type="password" name="password_confirmation"
               class="form-control" {{ $isEdit ? '' : 'required' }} minlength="8">
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('messages.role') }} <span class="text-danger">*</span></label>
        <select name="role" class="form-select @error('role') is-invalid @enderror" required>
            <option value="">— {{ __('messages.select') }} —</option>
            {{-- Admin roli berib bo'lmaydi --}}
            <option value="expert" {{ old('role', $u?->role) === 'expert' ? 'selected' : '' }}>
                {{ __('messages.role_expert') }}
            </option>
            <option value="viewer" {{ old('role', $u?->role) === 'viewer' ? 'selected' : '' }}>
                {{ __('messages.role_viewer') }}
            </option>
        </select>
        @error('role')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <small class="text-muted">
            <i class="bi bi-info-circle me-1"></i>{{ __('messages.admin_role_note') }}
        </small>
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('messages.interface_language') }}</label>
        <select name="locale" class="form-select">
            <option value="uz" {{ old('locale', $u?->locale ?? 'uz') === 'uz' ? 'selected' : '' }}>O'zbek tili</option>
            <option value="ru" {{ old('locale', $u?->locale) === 'ru' ? 'selected' : '' }}>Русский язык</option>
            <option value="en" {{ old('locale', $u?->locale) === 'en' ? 'selected' : '' }}>English</option>
        </select>
    </div>

    {{-- Agar tahrirlayotgan foydalanuvchi admin bo'lsa — rolni ko'rsatamiz, o'zgartira olmaymiz --}}
    @if($isEdit && $u?->isAdmin())
    <div class="col-12">
        <div class="alert alert-info py-2" style="font-size:13px">
            <i class="bi bi-shield-lock me-1"></i>{{ __('messages.admin_role_locked') }}
        </div>
    </div>
    @endif
</div>