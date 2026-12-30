<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlastController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ContactGroupController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\QueueCronController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WhatsAppController;
use App\Http\Middleware\EnsureServicesRunning;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'))->middleware(EnsureServicesRunning::class);

// Web-cron antrean untuk hosting shared (dilindungi token; 404 jika token salah/nonaktif).
// Tanpa session/cookie agar tidak membuat file session baru setiap kali cron memanggil.
Route::get('/cron/queue', [QueueCronController::class, 'run'])
    ->withoutMiddleware([
        \App\Http\Middleware\NoCache::class,
        \Illuminate\Cookie\Middleware\EncryptCookies::class,
        \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
        \Illuminate\Session\Middleware\StartSession::class,
        \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        \App\Http\Middleware\VerifyCsrfToken::class,
    ])
    ->name('cron.queue');

Route::middleware(['guest', EnsureServicesRunning::class])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.process');
});

Route::middleware(['auth', EnsureServicesRunning::class])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Ganti password sendiri (semua pengguna)
    Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::post('/password', [PasswordController::class, 'update'])->name('password.update');

    // Kontak (route import harus di atas resource)
    Route::get('/contacts/import', [ContactController::class, 'importForm'])->name('contacts.import.form');
    Route::post('/contacts/import', [ContactController::class, 'import'])->name('contacts.import');
    Route::get('/contacts/template', [ContactController::class, 'importTemplate'])->name('contacts.template');
    Route::resource('contacts', ContactController::class)->except(['show']);

    // Grup kontak
    Route::get('/groups', [ContactGroupController::class, 'index'])->name('groups.index');
    Route::post('/groups', [ContactGroupController::class, 'store'])->name('groups.store');
    Route::delete('/groups/{group}', [ContactGroupController::class, 'destroy'])->name('groups.destroy');

    // Koneksi WhatsApp (lihat status untuk semua pengguna; aksi sensitif khusus admin)
    Route::get('/whatsapp', [WhatsAppController::class, 'index'])->name('whatsapp.index');
    Route::get('/whatsapp/status', [WhatsAppController::class, 'status'])->name('whatsapp.status');

    // Bantuan / panduan penggunaan
    Route::get('/bantuan', [HelpController::class, 'index'])->name('help.index');

    // Buat blast
    Route::get('/blast', [BlastController::class, 'create'])->name('blast.create');
    Route::post('/blast', [BlastController::class, 'store'])->name('blast.store');

    // Riwayat / campaign
    Route::get('/campaigns/export/xlsx', [CampaignController::class, 'export'])->name('campaigns.export');
    Route::get('/campaigns', [CampaignController::class, 'index'])->name('campaigns.index');
    Route::get('/campaigns/{campaign}', [CampaignController::class, 'show'])->name('campaigns.show');
    Route::post('/campaigns/{campaign}/cancel', [CampaignController::class, 'cancel'])->name('campaigns.cancel');
    Route::post('/campaigns/{campaign}/retry', [CampaignController::class, 'retry'])->name('campaigns.retry');

    // Aksi sensitif / destruktif khusus Administrator
    Route::middleware('role:admin')->group(function () {
        Route::delete('/campaigns', [CampaignController::class, 'destroyAll'])->name('campaigns.destroy-all');
        Route::delete('/campaigns/{campaign}', [CampaignController::class, 'destroy'])->name('campaigns.destroy');

        Route::post('/whatsapp/logout', [WhatsAppController::class, 'logout'])->name('whatsapp.logout');
        Route::post('/whatsapp/restart', [WhatsAppController::class, 'restart'])->name('whatsapp.restart');
        Route::post('/whatsapp/reset-session', [WhatsAppController::class, 'resetSession'])->name('whatsapp.reset-session');
        Route::post('/whatsapp/test-send', [WhatsAppController::class, 'testSend'])->name('whatsapp.test-send');

        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
        Route::post('/settings/test', [SettingController::class, 'test'])->name('settings.test');

        Route::resource('users', UserController::class)->except(['show']);
    });
});
