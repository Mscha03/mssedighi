<?php

namespace App\Livewire\Projects;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class ProjectsPage extends Component
{
    #[Layout('layouts.main')]
    #[Title('داشبورد')]
    public function render()
    {
        return view('livewire.projects.projects-page');
    }
}
