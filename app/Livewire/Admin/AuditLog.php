<?php

namespace App\Livewire\Admin;

use App\Models\AuditLog as AuditEntry;
use App\Support\PermissionName;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Bitácora')]
class AuditLog extends Component
{
    public function mount(): void
    {
        $this->authorize(PermissionName::AuditView);
    }

    public function render(): View
    {
        return view('livewire.admin.audit-log', [
            'entries' => AuditEntry::query()->with('user')->latest()->limit(40)->get(),
        ]);
    }
}
