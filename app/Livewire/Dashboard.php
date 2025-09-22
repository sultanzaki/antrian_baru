<?php

namespace App\Livewire;

use Livewire\Component;


class Dashboard extends Component
{

    public $activeTab = 'informasi';

    public function render()
    {

        return view('livewire.dashboard');
    }

    public function changeTab($tab)
    {
        $this->activeTab = $tab;

    }
}
