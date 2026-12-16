<?php

namespace App\Livewire\Admin;

use App\Services\Audit\AuditLogger;
use App\Services\Directory\ActiveDirectoryGateway;
use App\Services\Settings\SettingRepository;
use App\Support\PermissionName;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use RuntimeException;

#[Layout('layouts.admin')]
#[Title('Active Directory')]
class ActiveDirectorySettings extends Component
{
    public bool $enabled = false;

    public string $host = '';

    public int $port = 389;

    public bool $tls = false;

    public string $baseDn = '';

    public string $bindUsername = '';

    public string $bindPassword = '';

    public string $userFilter = '(sAMAccountName={username})';

    public bool $hasPassword = false;

    public string $status = '';

    public bool $statusOk = false;

    public function mount(SettingRepository $settings): void
    {
        $this->authorize(PermissionName::SettingsLdap);

        $stored = $settings->get('ldap');
        $this->enabled = (bool) ($stored['enabled'] ?? false);
        $this->host = (string) ($stored['host'] ?? '');
        $this->port = (int) ($stored['port'] ?? 389);
        $this->tls = (bool) ($stored['tls'] ?? false);
        $this->baseDn = (string) ($stored['base_dn'] ?? '');
        $this->bindUsername = (string) ($stored['bind_username'] ?? '');
        $this->userFilter = (string) ($stored['user_filter'] ?? '(sAMAccountName={username})');
        $this->hasPassword = ($stored['bind_password'] ?? '') !== '';
    }

    public function save(SettingRepository $settings, AuditLogger $audit): void
    {
        $this->authorize(PermissionName::SettingsLdap);
        $this->validateDirectory();

        $before = $settings->get('ldap');
        $payload = $settings->mergeSecrets('ldap', $this->payload(), ['bind_password']);
        $settings->put('ldap', $payload);
        $audit->record('settings.ldap', null, $before, $payload);

        $this->bindPassword = '';
        $this->hasPassword = ($payload['bind_password'] ?? '') !== '';
        $this->status = 'La configuración de Active Directory se guardó.';
        $this->statusOk = true;
    }

    public function testConnection(SettingRepository $settings, ActiveDirectoryGateway $directory): void
    {
        $this->authorize(PermissionName::SettingsLdap);
        $this->validateDirectory(requireConnection: true);

        try {
            $directory->testConnection($settings->mergeSecrets('ldap', $this->payload(), ['bind_password']));
        } catch (RuntimeException $exception) {
            $this->status = $exception->getMessage();
            $this->statusOk = false;

            return;
        }

        $this->status = 'La conexión con Active Directory respondió.';
        $this->statusOk = true;
    }

    public function render(): View
    {
        return view('livewire.admin.active-directory-settings');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(): array
    {
        return [
            'enabled' => $this->enabled,
            'host' => $this->host,
            'port' => $this->port,
            'tls' => $this->tls,
            'base_dn' => $this->baseDn,
            'bind_username' => $this->bindUsername,
            'bind_password' => $this->bindPassword,
            'user_filter' => $this->userFilter,
        ];
    }

    private function validateDirectory(bool $requireConnection = false): void
    {
        $required = $this->enabled || $requireConnection ? 'required' : 'nullable';

        $this->validate([
            'host' => [$required, 'string', 'max:255'],
            'port' => ['required', 'integer', 'min:1', 'max:65535'],
            'baseDn' => [$required, 'string', 'max:255'],
            'bindUsername' => [$required, 'string', 'max:255'],
            'bindPassword' => [$this->hasPassword ? 'nullable' : $required, 'string', 'max:255'],
            'userFilter' => ['required', 'string', 'max:255', 'regex:/\{username\}/'],
        ], [
            'host.required' => 'Indique el servidor de Active Directory.',
            'baseDn.required' => 'Indique la base DN.',
            'bindUsername.required' => 'Indique el usuario de enlace.',
            'bindPassword.required' => 'Indique la contraseña de enlace.',
            'userFilter.regex' => 'El filtro debe incluir {username}.',
        ]);
    }
}
