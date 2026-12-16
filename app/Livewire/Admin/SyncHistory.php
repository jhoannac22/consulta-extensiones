<?php

namespace App\Livewire\Admin;

use App\Models\SyncRun;
use App\Services\Rrhh\SyncDirectory;
use App\Support\PermissionName;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Sincronización')]
class SyncHistory extends Component
{
    public string $status = '';

    public bool $statusOk = false;

    public function mount(): void
    {
        $this->authorize(PermissionName::SyncRun);
    }

    public function sync(SyncDirectory $sync): void
    {
        $this->authorize(PermissionName::SyncRun);
        $result = $sync->handle();
        $this->status = $result->message;
        $this->statusOk = $result->successful;
    }

    public function render(): View
    {
        return view('livewire.admin.sync-history', [
            'runs' => SyncRun::query()->latest('started_at')->limit(20)->get(),
        ]);
    }
}
