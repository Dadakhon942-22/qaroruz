<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('messages.register') }} – {{ config('app.name', 'Qaror Tizimi') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            min-height: 100vh; margin: 0;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
        }
        .left-panel {
            width: 52%;
            background: linear-gradient(145deg, #0f172a 0%, #1a3a6b 60%, #1a56db 100%);
            display: flex; flex-direction: column;
            justify-content: center; align-items: flex-start;
            padding: 60px 64px;
            position: relative; overflow: hidden;
        }
        .left-panel::before {
            content: ''; position: absolute;
            width: 400px; height: 400px; border-radius: 50%;
            background: rgba(255,255,255,0.04);
            top: -100px; right: -100px;
        }
        .left-panel::after {
            content: ''; position: absolute;
            width: 260px; height: 260px; border-radius: 50%;
            background: rgba(255,255,255,0.04);
            bottom: -60px; left: -60px;
        }
        .left-logo {
            width: 56px; height: 56px;
            background: rgba(255,255,255,0.15);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 28px;
        }
        .left-title { color: #fff; font-size: 32px; font-weight: 700; line-height: 1.25; margin-bottom: 16px; }
        .left-subtitle { color: rgba(255,255,255,0.65); font-size: 15px; line-height: 1.6; margin-bottom: 40px; max-width: 340px; }
        .step-item {
            display: flex; align-items: flex-start; gap: 14px;
            margin-bottom: 20px;
        }
        .step-num {
            width: 30px; height: 30px; border-radius: 50%;
            background: rgba(255,255,255,0.15);
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 700; color: #fff; flex-shrink: 0;
        }
        .step-text { color: rgba(255,255,255,0.75); font-size: 13.5px; line-height: 1.5; }
        .step-text strong { color: #fff; display: block; margin-bottom: 2px; }

        .right-panel {
            flex: 1; background: #f8fafc;
            display: flex; flex-direction: column;
            justify-content: center; align-items: center;
            padding: 40px 32px; overflow-y: auto;
        }
        .auth-card {
            width: 100%; max-width: 420px;
            background: #fff; border-radius: 20px;
            padding: 36px 32px;
            box-shadow: 0 4px 32px rgba(0,0,0,0.08);
        }
        .form-control {
            border-radius: 10px; border: 1.5px solid #e2e8f0;
            padding: 10px 14px; font-size: 14px;
            transition: border-color .2s, box-shadow .2s;
        }
        .form-control:focus { border-color: #1a56db; box-shadow: 0 0 0 3px rgba(26,86,219,0.1); }
        .input-group .input-group-text {
            border-radius: 10px 0 0 10px;
            border: 1.5px solid #e2e8f0; border-right: none;
            background: #f8fafc;
        }
        .input-group .form-control { border-radius: 0 10px 10px 0; }
        .input-group .form-control.rounded-end { border-radius: 0 10px 10px 0 !important; }
        .btn-register {
            background: linear-gradient(135deg, #1a56db, #0891b2);
            color: #fff; border: none; border-radius: 10px;
            padding: 12px; font-size: 15px; font-weight: 600;
            letter-spacing: .3px; transition: opacity .2s, transform .1s;
        }
        .btn-register:hover { opacity: .92; color: #fff; transform: translateY(-1px); }
        .lang-btn { font-size: 12px; padding: 4px 12px; border-radius: 8px; }
        .divider {
            display: flex; align-items: center; gap: 10px;
            color: #94a3b8; font-size: 12px; margin: 16px 0;
        }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: #e2e8f0; }
        .role-note {
            background: #eff6ff; border: 1px solid #bfdbfe;
            border-radius: 10px; padding: 10px 14px;
            font-size: 12.5px; color: #1e40af;
        }

        @media (max-width: 768px) {
            body { flex-direction: column; }
            .left-panel {
                width: 100%; padding: 32px 24px 28px;
                align-items: center; text-align: center;
            }
            .left-subtitle, .step-item { display: none; }
            .left-title { font-size: 22px; margin-bottom: 0; }
            .left-logo { margin-bottom: 14px; }
            .right-panel { padding: 24px 16px; }
            .auth-card { padding: 28px 20px; border-radius: 16px; }
        }
    </style>
</head>
<body>

{{-- Chap panel --}}
<div class="left-panel">
    <div class="left-logo">
        <i class="bi bi-person-plus-fill text-white" style="font-size:24px"></i>
    </div>
    <div class="left-title">{{ __('messages.register') }}</div>
    <p class="left-subtitle">{{ __('messages.app_description') }}</p>

    <div class="step-item">
        <div class="step-num">1</div>
        <div class="step-text">
            <strong>{{ __('messages.register') }}</strong>
            {{ __('messages.register_step1') }}
        </div>
    </div>
    <div class="step-item">
        <div class="step-num">2</div>
        <div class="step-text">
            <strong>{{ __('messages.role_viewer') }}</strong>
            {{ __('messages.register_step2') }}
        </div>
    </div>
    <div class="step-item">
        <div class="step-num">3</div>
        <div class="step-text">
            <strong>{{ __('messages.role_admin') }}</strong>
            {{ __('messages.register_step3') }}
        </div>
    </div>
</div>

{{-- O'ng panel --}}
<div class="right-panel">
    <div class="auth-card">

        {{-- Til tanlash --}}
        <div class="d-flex justify-content-end gap-1 mb-4">
            @foreach(['uz' => "O'z", 'ru' => 'Ру', 'en' => 'En'] as $lang => $label)
            <a href="{{ route('lang.switch', $lang) }}"
               class="btn lang-btn {{ app()->getLocale() === $lang ? 'btn-primary' : 'btn-outline-secondary' }}">
                {{ $label }}
            </a>
            @endforeach
        </div>

        <h4 class="fw-bold mb-1" style="color:#0f172a;font-size:22px">{{ __('messages.register') }}</h4>
        <p class="text-muted mb-4" style="font-size:13.5px">{{ __('messages.app_subtitle') }}</p>

        @if($errors->any())
        <div class="alert alert-danger py-2 mb-3" style="font-size:13px;border-radius:10px">
            <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-medium" style="font-size:13.5px">
                    {{ __('messages.full_name') }} <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person text-muted"></i></span>
                    <input type="text" name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}"
                           placeholder="{{ __('messages.full_name_placeholder') }}" required autofocus>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-medium" style="font-size:13.5px">
                    {{ __('messages.email') }} <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope text-muted"></i></span>
                    <input type="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}"
                           placeholder="{{ __('messages.email_placeholder') }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-medium" style="font-size:13.5px">
                    {{ __('messages.password') }} <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock text-muted"></i></span>
                    <input type="password" name="password" id="pwd1"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="{{ __('messages.password_min') }}" required minlength="8">
                    <button type="button" class="btn btn-outline-secondary"
                            style="border-radius:0 10px 10px 0;border-left:none"
                            onclick="togglePwd('pwd1','ico1')">
                        <i class="bi bi-eye" id="ico1"></i>
                    </button>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-medium" style="font-size:13.5px">
                    {{ __('messages.password_confirm') }} <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill text-muted"></i></span>
                    <input type="password" name="password_confirmation" id="pwd2"
                           class="form-control"
                           placeholder="••••••••" required minlength="8">
                    <button type="button" class="btn btn-outline-secondary"
                            style="border-radius:0 10px 10px 0;border-left:none"
                            onclick="togglePwd('pwd2','ico2')">
                        <i class="bi bi-eye" id="ico2"></i>
                    </button>
                </div>
            </div>

            <div class="role-note mb-4">
                <i class="bi bi-info-circle me-1"></i>{{ __('messages.register_role_note') }}
            </div>

            <button type="submit" class="btn btn-register w-100">
                <i class="bi bi-person-check me-2"></i>{{ __('messages.register') }}
            </button>
        </form>

        <div class="divider">{{ __('messages.or') }}</div>

        <a href="{{ route('login') }}" class="btn btn-outline-secondary w-100"
           style="border-radius:10px;font-size:14px">
            <i class="bi bi-box-arrow-in-right me-2"></i>{{ __('messages.back_to_login') }}
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePwd(id, iconId) {
    const i = document.getElementById(id);
    const ic = document.getElementById(iconId);
    if (i.type === 'password') {
        i.type = 'text'; ic.className = 'bi bi-eye-slash';
    } else {
        i.type = 'password'; ic.className = 'bi bi-eye';
    }
}
</script>
</body>
</html>