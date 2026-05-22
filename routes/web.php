<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController,
    ActivityController,
    HelpController,
    PasswordResetController,
    DashboardController,
    CriteriaController,
    AlternativeController,
    DecisionSessionController,
    ReportController,
    UserController,
    ProfileController,
    LocaleController
};

// Language switch
Route::get('/lang/{locale}', [LocaleController::class, 'switch'])
    ->where('locale', 'uz|ru|en')
    ->name('lang.switch');

// Password reset (guest only)
Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [PasswordResetController::class, 'showForgot'])->name('password.forgot');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendReset'])->name('password.send');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('password.update');
});

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Protected routes
Route::middleware(['auth', 'set.locale'])->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Profile (all authenticated users)
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('profile/weights', [ProfileController::class, 'saveWeights'])->name('profile.weights');

    // Criteria (Admin & Expert)
    Route::middleware('role:admin,expert')->group(function () {
        Route::resource('criteria', CriteriaController::class)
            ->parameters(['criteria' => 'criteria']);
        Route::post('criteria/{criteria}/toggle', [CriteriaController::class, 'toggle'])->name('criteria.toggle');
    });

    // Alternatives (Admin & Expert)
    Route::middleware('role:admin,expert')->group(function () {
        Route::resource('alternatives', AlternativeController::class);
        Route::post('alternatives/{alternative}/scores', [AlternativeController::class, 'storeScores'])->name('alternatives.scores');
    });

    // Decisions – index & show available to all, edit to admin/expert
    Route::get('decisions', [DecisionSessionController::class, 'index'])->name('decisions.index');

    // MUHIM: static route ({session} wildcardidan OLDIN kelishi kerak
    Route::middleware('role:admin,expert')->group(function () {
        Route::get('decisions/create', [DecisionSessionController::class, 'create'])->name('decisions.create');
        Route::post('decisions', [DecisionSessionController::class, 'store'])->name('decisions.store');
    });

    // Wildcard route — create dan KEYIN
    Route::get('decisions/{session}', [DecisionSessionController::class, 'show'])->name('decisions.show');

    Route::middleware('role:expert,admin')->group(function () {
        Route::get('decisions/{session}/edit', [DecisionSessionController::class, 'edit'])->name('decisions.edit');
        Route::patch('decisions/{session}', [DecisionSessionController::class, 'update'])->name('decisions.update');
        Route::delete('decisions/{session}', [DecisionSessionController::class, 'destroy'])->name('decisions.destroy');
        Route::post('decisions/{session}/duplicate', [DecisionSessionController::class, 'duplicate'])->name('decisions.duplicate');
    });

    Route::middleware('role:admin,expert')->group(function () {
        Route::post('decisions/{session}/ahp', [DecisionSessionController::class, 'calculateAhp'])->name('decisions.ahp');
        Route::post('decisions/{session}/topsis', [DecisionSessionController::class, 'calculateTopsis'])->name('decisions.topsis');
    });

    // Approve/reject – admin only
    Route::patch('decisions/{session}/status', [DecisionSessionController::class, 'updateStatus'])
        ->middleware('role:admin')
        ->name('decisions.status');

    Route::patch('decisions/{session}/revoke', [DecisionSessionController::class, 'revokeApproval'])
        ->middleware('role:admin')
        ->name('decisions.revoke');

    // Reports
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/comparison', [ReportController::class, 'comparisonReport'])->name('reports.comparison');
    Route::get('reports/compare', [ReportController::class, 'compare'])->name('reports.compare');
    Route::get('reports/session/{session}', [ReportController::class, 'sessionReport'])->name('reports.session');
    Route::get('reports/export/pdf/{session}', [ReportController::class, 'exportPdf'])->name('reports.pdf');
    Route::get('reports/export/excel/{session}', [ReportController::class, 'exportExcel'])->name('reports.excel');

    // Activity log – admin only
    Route::get('activity', [ActivityController::class, 'index'])->name('activity.index')
        ->middleware('role:admin');

    // Help page – all authenticated
    Route::get('help', [HelpController::class, 'index'])->name('help.index');


    // User management – admin only
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::post('users/{user}/toggle', [UserController::class, 'toggle'])->name('users.toggle');
    });
});