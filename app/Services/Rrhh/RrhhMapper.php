<?php

namespace App\Services\Rrhh;

use App\Enums\OrganizationalUnitType;

class RrhhMapper
{
    public function isListPayload(mixed $payload): bool
    {
        if (! is_array($payload)) {
            return false;
        }

        if (array_is_list($payload)) {
            return true;
        }

        return isset($payload['data']) && is_array($payload['data']) && array_is_list($payload['data']);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function extractList(mixed $payload): array
    {
        if (! $this->isListPayload($payload)) {
            throw new RrhhException('La respuesta de la API no tiene el formato esperado.');
        }

        /** @var list<array<string, mixed>> $rows */
        $rows = array_is_list($payload) ? $payload : $payload['data'];

        return $rows;
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array{external_id: string, parent_external_id: ?string, name: string, type: OrganizationalUnitType, sort_order: int}
     */
    public function unit(array $row): array
    {
        $parent = $row['parent_id'] ?? null;

        return [
            'external_id' => $this->identifier($row),
            'parent_external_id' => $parent === null || $parent === '' ? null : (string) $parent,
            'name' => trim((string) ($row['nombre'] ?? $row['name'] ?? '')),
            'type' => OrganizationalUnitType::fromApi(isset($row['tipo']) ? (string) $row['tipo'] : null),
            'sort_order' => (int) ($row['orden'] ?? 0),
        ];
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array{external_id: string, full_name: string, position: ?string, extension: ?string, unit_external_id: ?string, active: bool}
     */
    public function employee(array $row): array
    {
        $unitId = $row['unidad_id'] ?? null;

        return [
            'external_id' => $this->identifier($row),
            'full_name' => trim((string) ($row['nombre_completo'] ?? $row['nombre'] ?? '')),
            'position' => $this->nullableString($row['puesto'] ?? null),
            'extension' => $this->nullableString($row['extension'] ?? null),
            'unit_external_id' => $unitId === null || $unitId === '' ? null : (string) $unitId,
            'active' => $this->active($row['activo'] ?? null),
        ];
    }

    /**
     * @param  array<string, mixed>  $row
     */
    private function identifier(array $row): string
    {
        $identifier = trim((string) ($row['id'] ?? $row['external_id'] ?? ''));

        if ($identifier === '') {
            throw new RrhhException('La respuesta de la API incluye un registro sin identificador.');
        }

        return $identifier;
    }

    private function nullableString(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $text = trim((string) $value);

        return $text === '' ? null : $text;
    }

    private function active(mixed $value): bool
    {
        if ($value === null) {
            return true;
        }

        if (is_bool($value)) {
            return $value;
        }

        if (is_int($value)) {
            return $value === 1;
        }

        return ! in_array(strtolower((string) $value), ['0', 'false', 'no', 'inactivo'], true);
    }
}
