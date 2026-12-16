<?php

namespace App\Services\Directory;

interface ActiveDirectoryGateway
{
    /**
     * @param  array<string, mixed>  $config
     */
    public function testConnection(array $config): void;

    /**
     * @param  array<string, mixed>  $config
     */
    public function authenticate(array $config, string $username, string $password): bool;
}
