<?php

namespace App\Livewire\Admin;

use App\Mail\MailConfigurationTest;
use App\Services\Audit\AuditLogger;
use App\Services\Mail\MailConfigurator;
use App\Services\Settings\SettingRepository;
use App\Support\PermissionName;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Throwable;

#[Layout('layouts.admin')]
#[Title('Correo electrónico')]
class MailSettings extends Component
{
    public string $host = '';

    public int $port = 587;

    public string $encryption = 'tls';

    public string $username = '';

    public string $password = '';

    public string $fromAddress = '';

    public string $fromName = '';

    public bool $hasPassword = false;

    public string $testRecipient = '';

    public string $status = '';

    public bool $statusOk = false;

    public function mount(SettingRepository $settings): void
    {
        $this->authorize(PermissionName::SettingsMail);

        $stored = $settings->get('mail');
        $this->host = (string) ($stored['host'] ?? '');
        $this->port = (int) ($stored['port'] ?? 587);
        $this->encryption = (string) ($stored['encryption'] ?? 'tls');
        $this->username = (string) ($stored['username'] ?? '');
        $this->fromAddress = (string) ($stored['from_address'] ?? '');
        $this->fromName = (string) ($stored['from_name'] ?? '');
        $this->hasPassword = ($stored['password'] ?? '') !== '';
    }

    public function save(SettingRepository $settings, AuditLogger $audit): void
    {
        $this->authorize(PermissionName::SettingsMail);
        $this->validateMail();

        $before = $settings->get('mail');
        $payload = $settings->mergeSecrets('mail', $this->payload(), ['password']);
        $settings->put('mail', $payload);
        $audit->record('settings.mail', null, $before, $payload);

        $this->password = '';
        $this->hasPassword = ($payload['password'] ?? '') !== '';
        $this->status = 'La configuración de correo se guardó.';
        $this->statusOk = true;
    }

    public function sendTest(SettingRepository $settings, AuditLogger $audit, MailConfigurator $mail): void
    {
        $this->authorize(PermissionName::SettingsMail);
        $this->validateMail();
        $this->validate([
            'testRecipient' => ['required', 'email'],
        ], [
            'testRecipient.required' => 'Indique el correo que recibirá la prueba.',
            'testRecipient.email' => 'El correo de prueba no es válido.',
        ]);

        $this->save($settings, $audit);

        if (! $mail->apply()) {
            $this->status = 'Complete el servidor y el remitente antes de enviar la prueba.';
            $this->statusOk = false;

            return;
        }

        try {
            Mail::to($this->testRecipient)->send(new MailConfigurationTest);
        } catch (Throwable $exception) {
            report($exception);
            $this->status = 'No se pudo enviar el correo de prueba. Revise el servidor y las credenciales.';
            $this->statusOk = false;

            return;
        }

        $this->status = 'Se envió el correo de prueba.';
        $this->statusOk = true;
    }

    public function render(): View
    {
        return view('livewire.admin.mail-settings');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(): array
    {
        return [
            'host' => $this->host,
            'port' => $this->port,
            'encryption' => $this->encryption,
            'username' => $this->username,
            'password' => $this->password,
            'from_address' => $this->fromAddress,
            'from_name' => $this->fromName,
        ];
    }

    private function validateMail(): void
    {
        $this->validate([
            'host' => ['required', 'string', 'max:255'],
            'port' => ['required', 'integer', 'min:1', 'max:65535'],
            'encryption' => ['required', 'in:tls,ssl,none'],
            'username' => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'max:255'],
            'fromAddress' => ['required', 'email', 'max:255'],
            'fromName' => ['required', 'string', 'max:255'],
        ], [
            'host.required' => 'Indique el servidor de correo.',
            'fromAddress.required' => 'Indique el correo remitente.',
            'fromAddress.email' => 'El remitente no es un correo válido.',
            'fromName.required' => 'Indique el nombre del remitente.',
        ]);
    }
}
