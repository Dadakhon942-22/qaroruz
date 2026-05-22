<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('messages.login') }} – {{ config('app.name', 'Qaror Tizimi') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
        }

        /* ── Chap panel ───────────────────────────── */
        .left-panel {
            width: 52%;
            background: linear-gradient(145deg, #0f172a 0%, #1a3a6b 60%, #1a56db 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            padding: 60px 64px;
            position: relative;
            overflow: hidden;
        }
        .left-panel::before {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: rgba(255,255,255,0.04);
            top: -100px; right: -100px;
        }
        .left-panel::after {
            content: '';
            position: absolute;
            width: 260px; height: 260px;
            border-radius: 50%;
            background: rgba(255,255,255,0.04);
            bottom: -60px; left: -60px;
        }
        .left-logo {
            width: 56px; height: 56px;
            background: rgba(255,255,255,0.15);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 28px;
            backdrop-filter: blur(10px);
        }
        .left-title {
            color: #fff;
            font-size: 32px;
            font-weight: 700;
            line-height: 1.25;
            margin-bottom: 16px;
        }
        .left-subtitle {
            color: rgba(255,255,255,0.65);
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 40px;
            max-width: 340px;
        }
        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255,255,255,0.8);
            font-size: 14px;
            margin-bottom: 14px;
        }
        .feature-icon {
            width: 36px; height: 36px;
            background: rgba(255,255,255,0.12);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        /* ── O'ng panel ───────────────────────────── */
        .right-panel {
            flex: 1;
            background: #f8fafc;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px 32px;
            overflow-y: auto;
        }
        .auth-card {
            width: 100%;
            max-width: 400px;
            background: #fff;
            border-radius: 20px;
            padding: 36px 32px;
            box-shadow: 0 4px 32px rgba(0,0,0,0.08);
        }
        .form-control {
            border-radius: 10px;
            border: 1.5px solid #e2e8f0;
            padding: 10px 14px;
            font-size: 14px;
            transition: border-color .2s, box-shadow .2s;
        }
        .form-control:focus {
            border-color: #1a56db;
            box-shadow: 0 0 0 3px rgba(26,86,219,0.1);
        }
        .input-group .input-group-text {
            border-radius: 10px 0 0 10px;
            border: 1.5px solid #e2e8f0;
            border-right: none;
            background: #f8fafc;
        }
        .input-group .form-control {
            border-radius: 0 10px 10px 0;
        }
        .btn-login {
            background: linear-gradient(135deg, #1a56db, #0891b2);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-size: 15px;
            font-weight: 600;
            letter-spacing: .3px;
            transition: opacity .2s, transform .1s;
        }
        .btn-login:hover { opacity: .92; color: #fff; transform: translateY(-1px); }
        .btn-login:active { transform: translateY(0); }
        .lang-btn { font-size: 12px; padding: 4px 12px; border-radius: 8px; }
        .divider {
            display: flex; align-items: center; gap: 10px;
            color: #94a3b8; font-size: 12px; margin: 16px 0;
        }
        .divider::before, .divider::after {
            content: ''; flex: 1; height: 1px; background: #e2e8f0;
        }
        .demo-box {
            background: #f0f7ff;
            border: 1px solid #bfdbfe;
            border-radius: 12px;
            padding: 14px 16px;
            font-size: 12px;
            color: #374151;
            margin-top: 20px;
        }
        .demo-row {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 5px 0;
        }
        .demo-row:not(:last-child) { border-bottom: 1px solid #dbeafe; }
        .demo-badge {
            font-size: 10px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 6px;
            min-width: 68px;
            text-align: center;
        }
        .demo-email { color: #64748b; flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

        /* ── Responsive ───────────────────────────── */
        @media (max-width: 768px) {
            body { flex-direction: column; }
            .left-panel {
                width: 100%;
                padding: 36px 24px 32px;
                align-items: center;
                text-align: center;
            }
            .left-subtitle, .left-panel .feature-item { display: none; }
            .left-title { font-size: 22px; margin-bottom: 0; }
            .left-logo { margin-bottom: 16px; }
            .right-panel { padding: 24px 16px; }
            .auth-card { padding: 28px 20px; border-radius: 16px; }
        }
    </style>
</head>
<body>

{{-- Chap panel --}}
<div class="left-panel">
    <div class="left-logo">
        <i class="bi bi-diagram-3-fill text-white" style="font-size:26px"></i>
    </div>
    <div class="left-title">{{ __('messages.app_name') }}</div>
    <p class="left-subtitle">{{ __('messages.app_description') }}</p>

    <div class="feature-item">
        <div class="feature-icon"><i class="bi bi-calculator-fill text-white" style="font-size:16px"></i></div>
        <span>{{ __('messages.method_ahp') }}</span>
    </div>
    <div class="feature-item">
        <div class="feature-icon"><i class="bi bi-bar-chart-fill text-white" style="font-size:16px"></i></div>
        <span>{{ __('messages.method_topsis') }}</span>
    </div>
    <div class="feature-item">
        <div class="feature-icon"><i class="bi bi-globe text-white" style="font-size:16px"></i></div>
        <span>{{ __('messages.local') }} & {{ __('messages.foreign') }}</span>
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

        <h4 class="fw-bold mb-1" style="color:#0f172a;font-size:22px">{{ __('messages.login') }}</h4>
        <p class="text-muted mb-4" style="font-size:13.5px">{{ __('messages.app_subtitle') }}</p>

        @if($errors->any())
        <div class="alert alert-danger py-2 mb-3" style="font-size:13px;border-radius:10px">
            <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
        </div>
        @endif

        @if(session('success'))
        <div class="alert alert-success py-2 mb-3" style="font-size:13px;border-radius:10px">
            <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-medium" style="font-size:13.5px">{{ __('messages.email') }}</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope text-muted"></i></span>
                    <input type="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}"
                           placeholder="{{ __('messages.email_placeholder') }}" required autofocus>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-medium" style="font-size:13.5px">{{ __('messages.password') }}</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock text-muted"></i></span>
                    <input type="password" name="password" id="pwdInput"
                           class="form-control" placeholder="••••••••" required>
                    <button type="button" class="btn btn-outline-secondary"
                            style="border-radius:0 10px 10px 0;border-left:none"
                            onclick="togglePwd()">
                        <i class="bi bi-eye" id="pwdIcon"></i>
                    </button>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check mb-0">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label" for="remember" style="font-size:13px">
                        {{ __('messages.remember_me') }}
                    </label>
                </div>
            </div>
            <button type="submit" class="btn btn-login w-100">
                <i class="bi bi-box-arrow-in-right me-2"></i>{{ __('messages.login') }}
            </button>
        </form>

        <div class="divider">{{ __('messages.or') }}</div>

        <a href="{{ route('register') }}" class="btn btn-outline-secondary w-100"
           style="border-radius:10px;font-size:14px">
            <i class="bi bi-person-plus me-2"></i>{{ __('messages.register') }}
        </a>

        {{-- Demo kirish --}}
        <div class="demo-box">
            <div class="fw-semibold mb-2" style="font-size:12px;color:#1e40af">
                <i class="bi bi-info-circle me-1"></i>{{ __('messages.demo_login') }}
            </div>
            <div class="demo-row">
                <span class="demo-badge" style="background:#dbeafe;color:#1d4ed8">{{ __('messages.role_admin') }}</span>
                <span class="demo-email">admin@qaror.uz</span>
                <code style="color:#64748b;font-size:11px">password</code>
            </div>
            <div class="demo-row">
                <span class="demo-badge" style="background:#dcfce7;color:#166534">{{ __('messages.role_expert') }}</span>
                <span class="demo-email">expert@qaror.uz</span>
                <code style="color:#64748b;font-size:11px">password</code>
            </div>
            <div class="demo-row">
                <span class="demo-badge" style="background:#f1f5f9;color:#475569">{{ __('messages.role_viewer') }}</span>
                <span class="demo-email">viewer@qaror.uz</span>
                <code style="color:#64748b;font-size:11px">password</code>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePwd() {
    const i = document.getElementById('pwdInput');
    const ic = document.getElementById('pwdIcon');
    if (i.type === 'password') {
        i.type = 'text';
        ic.className = 'bi bi-eye-slash';
    } else {
        i.type = 'password';
        ic.className = 'bi bi-eye';
    }
}
</script>
</body>
</html>