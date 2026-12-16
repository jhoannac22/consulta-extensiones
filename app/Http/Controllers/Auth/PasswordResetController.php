<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Mail\MailConfigurator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request, MailConfigurator $mail): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Indique el correo de la cuenta local.',
            'email.email' => 'El correo no es válido.',
        ]);

        $user = User::query()
            ->where('email', $data['email'])
            ->where('auth_source', 'local')
            ->where('active', true)
            ->first();

        if ($user !== null && $mail->apply()) {
            Password::sendResetLink(['email' => $user->email]);
        }

        return back()->with('status', 'Si la cuenta local existe y el correo está configurado, enviaremos un enlace para restablecer la contraseña.');
    }

    public function edit(string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => request()->string('email')->toString(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'La confirmación no coincide.',
        ]);

        $account = User::query()->where('email', $data['email'])->first();

        if ($account === null || $account->auth_source !== 'local' || ! $account->active) {
            return back()->withErrors(['email' => 'El enlace no es válido o expiró.']);
        }

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password): void {
                $user->forceFill(['password' => $password])->save();
            },
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', 'La contraseña se actualizó. Ya puede iniciar sesión.')
            : back()->withErrors(['email' => 'El enlace no es válido o expiró.']);
    }
}
