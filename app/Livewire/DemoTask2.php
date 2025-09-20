<?php

namespace App\Livewire;

use App\Rules\CharsColumnCheckRule;
use App\Rules\PositionCheckRule;
use Livewire\Component;

class DemoTask2 extends Component
{
    public array $charsColumns = [];
    public string $charsColumnString = '';

//    #[Validate('required|min:2|alpha_num')]
    public ?string $position = null;

    public $result = '';

    public function mount(): void
    {
//        $this->charsColumns = $this->setDefaultList();
//
//        $this->charsColumnString = implode(',', $this->charsColumns);

        $this->setDefaultList();
    }

    public function rules(): array
    {
        return [
            'position' => ['required', 'min:2', 'alpha_num', new PositionCheckRule()],
            'charsColumnString'    => ['required', 'string', 'min:1'],
            'charsColumns'    => ['required', 'array', new CharsColumnCheckRule()],
        ];
    }

    public function checkPositions(): void
    {
        $this->charsColumns = (array) explode(',', $this->charsColumnString);
        $this->validate();

        $this->result = $this->calculatePosition('cc');

    }

    public function setDefaultList(): void
    {
        $this->charsColumns = $this->defaultList();

        $this->charsColumnString = implode(',', $this->charsColumns);
    }

    public function render()
    {
        return view('livewire.demo-task2', [
            'charsColumnString' => $this->charsColumnString,
            'position'     => $this->position,
        ]);
    }

    private function calculatePosition(string $position): string
    {
        return 'ttt';
    }

    private function defaultList(): array
    {
        return [
            'A',
            'B',
            'C',
            'D',
            'E',
            'F',
            'G',
            'H',
            'I',
            'J',
            'K',
            'L',
            'M',
            'N',
            'O',
            'P',
            'Q',
            'R',
            'S',
            'T',
            'U',
            'V',
            'W',
            'X',
            'Y',
            'Z',
        ];
    }
}
