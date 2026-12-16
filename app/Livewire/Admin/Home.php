<?php

namespace App\Livewire\Admin;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Administración')]
class Home extends Component
{
    public function render(): View
    {
        return view('livewire.admin.home');
    }
}
