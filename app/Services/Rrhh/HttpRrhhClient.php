<?php

namespace App\Services\Rrhh;

use App\Services\Settings\SettingRepository;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class HttpRrhhClient implements RrhhClient
{
    public function __construct(
        private SettingRepository $settings,
        private RrhhMapper $mapper,
    ) {}

    public function probe(array $config): array
    {
        if (! $this->configured($config)) {
            return [
                'ok' => false,
                'message' => 'Indique la dirección y el token de la API.',
            ];
        }

        try {
            $response = $this->pending($config)->get('/organigrama', ['per_page' => 1]);
        } catch (ConnectionException) {
            return [
                'ok' => false,
                'message' => 'La dirección de la API no responde.',
            ];
        }

        if (in_array($response->status(), [401, 403], true)) {
            return [
                'ok' => false,
                'message' => 'El token fue rechazado. Verifique que tenga acceso a empleados y organigrama.',
            ];
        }

        if (! $response->successful()) {
            return [
                'ok' => false,
                'message' => 'La API respondió con un error.',
            ];
        }

        if (! $this->mapper->isListPayload($response->json())) {
            return [
                'ok' => false,
                'message' => 'La respuesta de la API no tiene el formato esperado.',
            ];
        }

        return [
            'ok' => true,
            'message' => 'Conexión correcta. El token responde en el organigrama.',
        ];
    }

    public function organigram(): array
    {
        return array_map(
            fn (array $row): array => $this->mapper->unit($row),
            $this->collect('/organigrama'),
        );
    }

    public function employees(): array
    {
        return array_map(
            fn (array $row): array => $this->mapper->employee($row),
            $this->collect('/empleados'),
        );
    }

    public function lookup(string $term, array $config): array
    {
        $this->ensureConfigured($config);

        try {
            $response = $this->pending($config)->get('/empleados', [
                'q' => $term,
                'per_page' => 50,
            ]);
        } catch (ConnectionException) {
            throw new RrhhException('La dirección de la API no responde.');
        }

        if (in_array($response->status(), [401, 403], true)) {
            throw new RrhhException('El token fue rechazado.');
        }

        $payload = $response->json();

        if (! $response->successful() || ! is_array($payload)) {
            throw new RrhhException('La respuesta de la API no tiene el formato esperado.');
        }

        $rows = $this->lookupRows($payload);
        $needle = mb_strtolower($term);

        return array_values(array_filter($rows, function (array $row) use ($needle): bool {
            foreach ($row as $value) {
                if (is_scalar($value) && str_contains(mb_strtolower((string) $value), $needle)) {
                    return true;
                }
            }

            return false;
        }));
    }

    /**
     * @param  array<mixed>  $payload
     * @return list<array<string, mixed>>
     */
    private function lookupRows(array $payload): array
    {
        if ($this->mapper->isListPayload($payload)) {
            return array_values(array_filter(
                $this->mapper->extractList($payload),
                fn (mixed $row): bool => is_array($row),
            ));
        }

        return [$payload];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function collect(string $path): array
    {
        $config = $this->settings->get('rrhh');
        $this->ensureConfigured($config);

        $page = 1;
        $all = [];

        do {
            try {
                $response = $this->pending($config)
                    ->retry(2, 200, fn ($exception): bool => $exception instanceof ConnectionException)
                    ->get($path, ['page' => $page, 'per_page' => 100]);
            } catch (ConnectionException) {
                throw new RrhhException('La dirección de la API no responde.');
            }

            if (in_array($response->status(), [401, 403], true)) {
                throw new RrhhException('El token fue rechazado.');
            }

            $payload = $response->json();

            if (! $response->successful() || ! $this->mapper->isListPayload($payload)) {
                throw new RrhhException('La respuesta de la API no tiene el formato esperado.');
            }

            foreach ($this->mapper->extractList($payload) as $row) {
                if (! is_array($row)) {
                    throw new RrhhException('La respuesta de la API no tiene el formato esperado.');
                }

                $all[] = $row;
            }

            $lastPage = (int) ($payload['meta']['last_page'] ?? $payload['last_page'] ?? 1);
            $page++;
        } while ($page <= $lastPage && $page <= 200);

        return $all;
    }

    /**
     * @param  array{base_url?: string, token?: string, timeout?: int}  $config
     */
    private function pending(array $config): PendingRequest
    {
        $timeout = (int) ($config['timeout'] ?? 15);

        return Http::baseUrl($this->root($config))
            ->withToken((string) $config['token'])
            ->acceptJson()
            ->connectTimeout(3)
            ->timeout(max(1, $timeout));
    }

    /**
     * @param  array{base_url?: string, token?: string}  $config
     */
    private function root(array $config): string
    {
        $base = rtrim(trim((string) ($config['base_url'] ?? '')), '/');
        $base = (string) preg_replace('#/api/v\d+$#i', '', $base);

        return $base.'/api/v1';
    }

    /**
     * @param  array{base_url?: string, token?: string}  $config
     */
    private function configured(array $config): bool
    {
        return trim((string) ($config['base_url'] ?? '')) !== ''
            && trim((string) ($config['token'] ?? '')) !== '';
    }

    /**
     * @param  array{base_url?: string, token?: string}  $config
     */
    private function ensureConfigured(array $config): void
    {
        if (! $this->configured($config)) {
            throw new RrhhException('La conexión con RRHH no está configurada.');
        }
    }
}
