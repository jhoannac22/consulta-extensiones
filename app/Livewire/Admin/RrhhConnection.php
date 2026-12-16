<?php

namespace App\Livewire\Admin;

use App\Services\Audit\AuditLogger;
use App\Services\Rrhh\RrhhClient;
use App\Services\Rrhh\RrhhException;
use App\Services\Settings\SettingRepository;
use App\Support\PermissionName;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Conexión API RRHH')]
class RrhhConnection extends Component
{
    public bool $enabled = true;

    public string $baseUrl = '';

    public string $token = '';

    public int $timeout = 15;

    public bool $hasToken = false;

    public string $status = '';

    public bool $statusOk = false;

    public string $lookup = '';

    public string $lookupMessage = '';

    /** @var list<array<string, mixed>> */
    public array $lookupRows = [];

    public function mount(SettingRepository $settings): void
    {
        $this->authorize(PermissionName::SettingsRrhh);

        $stored = $settings->get('rrhh');
        $this->enabled = (bool) ($stored['enabled'] ?? true);
        $this->baseUrl = (string) ($stored['base_url'] ?? '');
        $this->timeout = (int) ($stored['timeout'] ?? 15);
        $this->hasToken = ($stored['token'] ?? '') !== '';
    }

    public function save(SettingRepository $settings, AuditLogger $audit): void
    {
        $this->authorize(PermissionName::SettingsRrhh);
        $this->validateConfiguration();

        $before = $settings->get('rrhh');
        $payload = $settings->mergeSecrets('rrhh', $this->payload(), ['token']);
        $settings->put('rrhh', $payload);
        $audit->record('settings.rrhh', null, $before, $payload);

        $this->token = '';
        $this->hasToken = ($payload['token'] ?? '') !== '';
        $this->baseUrl = $payload['base_url'];
        $this->status = 'La conexión se guardó.';
        $this->statusOk = true;
    }

    public function probe(SettingRepository $settings, RrhhClient $client): void
    {
        $this->authorize(PermissionName::SettingsRrhh);
        $this->validateConfiguration();

        $result = $client->probe($settings->mergeSecrets('rrhh', $this->payload(), ['token']));
        $this->status = $result['message'];
        $this->statusOk = $result['ok'];
    }

    public function consult(SettingRepository $settings, RrhhClient $client): void
    {
        $this->authorize(PermissionName::SettingsRrhh);
        $this->validateConfiguration();
        $this->validate([
            'lookup' => ['required', 'string', 'min:2', 'max:120'],
        ], [
            'lookup.required' => 'Escriba un código, usuario, correo o nombre.',
            'lookup.min' => 'Escriba al menos dos caracteres.',
        ]);

        $this->lookupRows = [];
        $this->lookupMessage = '';

        try {
            $rows = $client->lookup(
                trim($this->lookup),
                $settings->mergeSecrets('rrhh', $this->payload(), ['token']),
            );
        } catch (RrhhException $exception) {
            $this->lookupMessage = $exception->getMessage();

            return;
        }

        if ($rows === []) {
            $this->lookupMessage = 'RRHH no devolvió una persona con ese dato.';

            return;
        }

        $this->lookupRows = $rows;
    }

    public function render(): View
    {
        return view('livewire.admin.rrhh-connection');
    }

    /**
     * @return array{enabled: bool, base_url: string, token: string, timeout: int}
     */
    private function payload(): array
    {
        return [
            'enabled' => $this->enabled,
            'base_url' => $this->normalizedBase($this->baseUrl),
            'token' => $this->token,
            'timeout' => $this->timeout,
        ];
    }

    private function validateConfiguration(): void
    {
        $this->validate([
            'enabled' => ['boolean'],
            'baseUrl' => ['required', 'url', 'starts_with:http://,https://'],
            'token' => [$this->hasToken ? 'nullable' : 'required', 'string', 'max:2000'],
            'timeout' => ['required', 'integer', 'min:1', 'max:120'],
        ], [
            'baseUrl.required' => 'Indique la URL base de RRHH.',
            'baseUrl.url' => 'La URL base no es válida.',
            'baseUrl.starts_with' => 'La URL debe comenzar con http:// o https://.',
            'token.required' => 'Indique el token de acceso.',
            'timeout.required' => 'Indique el tiempo de espera.',
            'timeout.min' => 'El tiempo de espera debe ser de al menos 1 segundo.',
        ]);
    }

    private function normalizedBase(string $url): string
    {
        $url = rtrim(trim($url), '/');
        $url = (string) preg_replace('#/api/v\d+$#i', '', $url);

        return rtrim($url, '/');
    }
}
