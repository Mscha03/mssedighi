<?php

namespace App\Livewire\Main;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

class MainPage extends Component
{
    #[Layout('layouts.main')]
    #[Title('داشبورد')]

    public function render()
    {
        return view('livewire.main.main-page');
    }
}
