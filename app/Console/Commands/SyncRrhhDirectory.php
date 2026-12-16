<?php

namespace App\Console\Commands;

use App\Services\Rrhh\SyncDirectory;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('rrhh:sync')]
#[Description('Sincroniza empleados y organigrama desde la API de RRHH')]
class SyncRrhhDirectory extends Command
{
    public function handle(SyncDirectory $sync): int
    {
        $result = $sync->handle();
        $this->components->info($result->message);

        return $result->successful ? self::SUCCESS : self::FAILURE;
    }
}
