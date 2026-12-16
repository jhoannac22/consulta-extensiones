<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Directory\ActiveDirectoryGateway;
use App\Services\Settings\SettingRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(
        Request $request,
        ActiveDirectoryGateway $directory,
        SettingRepository $settings,
    ): RedirectResponse {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Indique su usuario o correo.',
            'password.required' => 'Indique su contraseña.',
        ]);

        $ldap = $settings->get('ldap');

        if (($ldap['enabled'] ?? false) === true && $this->attemptDirectory($directory, $ldap, $credentials)) {
            $request->session()->regenerate();

            return redirect()->intended(route('admin.home'));
        }

        $user = User::query()
            ->where('auth_source', 'local')
            ->where('active', true)
            ->where('email', $credentials['username'])
            ->first();

        if ($user !== null && Auth::attempt([
            'email' => $user->email,
            'password' => $credentials['password'],
            'active' => true,
        ])) {
            $request->session()->regenerate();

            return redirect()->intended(route('admin.home'));
        }

        throw ValidationException::withMessages([
            'username' => 'Las credenciales no coinciden con un usuario autorizado.',
        ]);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('directory');
    }

    /**
     * @param  array<string, mixed>  $ldap
     * @param  array{username: string, password: string}  $credentials
     */
    private function attemptDirectory(ActiveDirectoryGateway $directory, array $ldap, array $credentials): bool
    {
        try {
            $authenticated = $directory->authenticate($ldap, $credentials['username'], $credentials['password']);
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }

        if (! $authenticated) {
            return false;
        }

        $user = User::query()
            ->where('auth_source', 'ad')
            ->where('active', true)
            ->where('ad_username', $credentials['username'])
            ->first();

        if ($user === null) {
            throw ValidationException::withMessages([
                'username' => 'El usuario de Active Directory no está autorizado en este sistema.',
            ]);
        }

        Auth::login($user);

        return true;
    }
}
