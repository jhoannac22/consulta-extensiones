<?php

namespace App\Support;

final class RoleName
{
    public const Administrator = 'Administrador';

    public const Configurator = 'Configurador';

    public const ExtensionManager = 'Gestor de extensiones';

    /**
     * @return list<string>
     */
    public static function system(): array
    {
        return [
            self::Administrator,
            self::Configurator,
            self::ExtensionManager,
        ];
    }
}
