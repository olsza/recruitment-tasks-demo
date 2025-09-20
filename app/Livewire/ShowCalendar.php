<?php

namespace App\Livewire;

use Illuminate\Support\Carbon;
use Livewire\Component;

class ShowCalendar extends Component
{
    public $date;
    public array $data = [];

    public function mount($date) : void
    {
        $this->date = $date;
        $this->data = $this->geneationData();
    }

    public function render()
    {
        return view('livewire.show-calendar');
    }

    private function geneationData(): array
    {
        $data = [];
        $dateObj = Carbon::parse($this->date);
        $startOfMonth = $dateObj->startOfMonth();
        $daysInMonth = $dateObj->daysInMonth;
        $numberWeekStart = $startOfMonth->weekOfYear;
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $numberWeek = $startOfMonth->copy()->addDays($day - 1)->weekOfYear;
            $dayOfWeek = $startOfMonth->copy()->addDays($day - 1)->dayOfWeek;
            if ($dayOfWeek === 0) {
                $dayOfWeek = 7;
            }

            if ($numberWeek == $numberWeekStart && $day == 1) {
                for ($dayWeek = 1; $dayWeek < $dayOfWeek; $dayWeek++) {
                    $data[$numberWeek][$dayWeek] = '';
                }
            }

            $data[$numberWeek][$dayOfWeek] = $day;
        }

        if ($dayOfWeek < 7) {
            for ($dayWeek = $dayOfWeek + 1; $dayWeek <= 7; $dayWeek++) {
                $data[$numberWeek][$dayWeek] = '';
            }
        }

        return $data;
    }
}
