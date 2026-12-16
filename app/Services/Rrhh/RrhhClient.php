<?php

namespace App\Services\Rrhh;

use App\Enums\OrganizationalUnitType;

interface RrhhClient
{
    /**
     * @param  array{base_url?: string, token?: string}  $config
     * @return array{ok: bool, message: string}
     */
    public function probe(array $config): array;

    /**
     * @return list<array{external_id: string, parent_external_id: ?string, name: string, type: OrganizationalUnitType, sort_order: int}>
     */
    public function organigram(): array;

    /**
     * @return list<array{external_id: string, full_name: string, position: ?string, extension: ?string, unit_external_id: ?string, active: bool}>
     */
    public function employees(): array;

    /**
     * @param  array{base_url?: string, token?: string, timeout?: int}  $config
     * @return list<array<string, mixed>>
     */
    public function lookup(string $term, array $config): array;
}
