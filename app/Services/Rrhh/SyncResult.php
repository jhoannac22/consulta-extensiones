<?php

namespace App\Services\Rrhh;

readonly class SyncResult
{
    public function __construct(
        public bool $successful,
        public string $message,
    ) {}
}
