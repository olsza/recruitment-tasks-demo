<?php

namespace App\Livewire;

use Livewire\Component;

class DemoTask1 extends Component
{
    public $date;

    public $showCalendar = '';

    public function mount()
    {
        $this->date = now()->format('Y-m-d');
    }

    public function geneationCalendary()
    {
        return "Tu kalendarz dla $this->date";
    }

    public function render()
    {
        return view('livewire.demo-task1', [
            'date' => $this->date,
        ]);
    }
}
