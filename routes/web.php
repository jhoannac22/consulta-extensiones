<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Livewire\Admin\ActiveDirectorySettings;
use App\Livewire\Admin\AuditLog;
use App\Livewire\Admin\ExtensionManager;
use App\Livewire\Admin\MailSettings;
use App\Livewire\Admin\RoleManager;
use App\Livewire\Admin\RrhhConnection;
use App\Livewire\Admin\SyncHistory;
use App\Livewire\Admin\UserManager;
use App\Livewire\DirectoryBrowser;
use App\Support\AdminNavigation;
use App\Support\PermissionName;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:directory')->group(function (): void {
    Route::get('/', DirectoryBrowser::class)->name('directory');
});

Route::middleware('guest')->group(function (): void {
    Route::get('/admin/login', [LoginController::class, 'create'])->name('login');
    Route::post('/admin/login', [LoginController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');
    Route::get('/admin/olvide-contrasena', [PasswordResetController::class, 'create'])->name('password.request');
    Route::post('/admin/olvide-contrasena', [PasswordResetController::class, 'store'])
        ->middleware('throttle:login')
        ->name('password.email');
    Route::get('/admin/restablecer/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/admin/restablecer', [PasswordResetController::class, 'update'])
        ->middleware('throttle:login')
        ->name('password.update');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', fn () => redirect(AdminNavigation::landingUrl(request()->user()) ?? route('directory')))
        ->name('home');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::middleware('permission:'.PermissionName::SettingsRrhh)->group(function (): void {
        Route::get('/configuracion/rrhh', RrhhConnection::class)->name('settings.rrhh');
    });

    Route::middleware('permission:'.PermissionName::SettingsMail)->group(function (): void {
        Route::get('/configuracion/correo', MailSettings::class)->name('settings.mail');
    });

    Route::middleware('permission:'.PermissionName::SettingsLdap)->group(function (): void {
        Route::get('/configuracion/directorio', ActiveDirectorySettings::class)->name('settings.ldap');
    });

    Route::middleware('permission:'.PermissionName::RolesManage)->group(function (): void {
        Route::get('/roles', RoleManager::class)->name('roles');
    });

    Route::middleware('permission:'.PermissionName::UsersManage)->group(function (): void {
        Route::get('/usuarios', UserManager::class)->name('users');
    });

    Route::middleware('permission:'.PermissionName::ExtensionsView)->group(function (): void {
        Route::get('/extensiones', ExtensionManager::class)->name('extensions');
    });

    Route::middleware('permission:'.PermissionName::SyncRun)->group(function (): void {
        Route::get('/sincronizacion', SyncHistory::class)->name('sync');
    });

    Route::middleware('permission:'.PermissionName::AuditView)->group(function (): void {
        Route::get('/bitacora', AuditLog::class)->name('audit');
    });
});
