<?php

namespace App\Enums;

enum OrganizationalUnitType: string
{
    case Direccion = 'direccion';
    case Unidad = 'unidad';
    case Departamento = 'departamento';
    case Seccion = 'seccion';

    public static function fromApi(?string $value): self
    {
        $normalized = strtr(mb_strtolower(trim((string) $value)), [
            'á' => 'a',
            'é' => 'e',
            'í' => 'i',
            'ó' => 'o',
            'ú' => 'u',
        ]);

        return match ($normalized) {
            'direccion', 'direction' => self::Direccion,
            'departamento', 'department' => self::Departamento,
            'seccion', 'section' => self::Seccion,
            default => self::Unidad,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Direccion => 'Dirección',
            self::Unidad => 'Unidad',
            self::Departamento => 'Departamento',
            self::Seccion => 'Sección',
        };
    }
}
