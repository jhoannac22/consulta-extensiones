<?php

namespace App\Services\Directory;

use LdapRecord\Connection;
use RuntimeException;
use Throwable;

class LdapActiveDirectoryGateway implements ActiveDirectoryGateway
{
    public function testConnection(array $config): void
    {
        try {
            $this->connection($config)->connect();
        } catch (RuntimeException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            report($exception);

            throw new RuntimeException('No se pudo conectar con Active Directory. Revise el servidor, el puerto y las credenciales de enlace.');
        }
    }

    public function authenticate(array $config, string $username, string $password): bool
    {
        try {
            $connection = $this->connection($config);
            $connection->connect();

            $filter = str_replace(
                '{username}',
                ldap_escape($username, '', LDAP_ESCAPE_FILTER),
                (string) $config['user_filter'],
            );

            $entries = $connection->query()->rawFilter($filter)->limit(1)->get();
            $distinguishedName = $entries[0]['dn'] ?? null;

            if (! is_string($distinguishedName) || $distinguishedName === '') {
                return false;
            }

            return $connection->auth()->attempt($distinguishedName, $password);
        } catch (RuntimeException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            report($exception);

            throw new RuntimeException('No se pudo consultar Active Directory.');
        }
    }

    /**
     * @param  array<string, mixed>  $config
     */
    private function connection(array $config): Connection
    {
        $host = trim((string) ($config['host'] ?? ''));
        $bindUsername = trim((string) ($config['bind_username'] ?? ''));
        $bindPassword = (string) ($config['bind_password'] ?? '');
        $baseDn = trim((string) ($config['base_dn'] ?? ''));

        if ($host === '' || $bindUsername === '' || $bindPassword === '' || $baseDn === '') {
            throw new RuntimeException('Indique el servidor, la base DN y las credenciales de enlace.');
        }

        return new Connection([
            'hosts' => [$host],
            'port' => (int) ($config['port'] ?? 389),
            'base_dn' => $baseDn,
            'username' => $bindUsername,
            'password' => $bindPassword,
            'use_tls' => (bool) ($config['tls'] ?? false),
            'timeout' => 5,
        ]);
    }
}
