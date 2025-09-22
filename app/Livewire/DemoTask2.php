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

    private $positionXY = [];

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
            'position' => ['required', 'min:2', 'alpha_num', new PositionCheckRule($this->charsColumns)],
            'charsColumnString'    => ['required', 'string', 'min:1'],
            'charsColumns'    => ['required', 'array', new CharsColumnCheckRule()],
        ];
    }

    public function checkPositions(): void
    {
        $this->charsColumns = (array) explode(',', strtoupper($this->charsColumnString));
        $this->validate();

        $this->result = $this->calculatePosition($this->position);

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
        $this->positionXY = $this->generationPositionXY($position);
        $this->positionXY['x'] = $this->converterCharsToNumber($this->positionXY['x']);


        return $this->positionXY['x'] . '.' . $this->positionXY['y'];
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

    private function generationPositionXY(string $position): array
    {
        //podziel na pozycje x i y, rozdzielajac $position na na znaki i liczby, gdzie x to litera, a y to liczba np. CF67 to CF i 67
        preg_match('/([A-Za-z]+)([0-9]+)/', $position, $matches);
        if (count($matches) !== 3) {
            return [];
        }
        $x = $matches[1];
        $y = (int) $matches[2];

        return ['x' => $x, 'y' => $y];
    }

    private function converterCharsToNumber(string $chars): int
    {
        $chars = strtoupper($chars);
        $length = strlen($chars);
        $number = 0;

        for ($i = 0; $i < $length; $i++) {
            $char = $chars[$i];
            $index = array_search($char, $this->charsColumns);
            if ($index === false) {
                return 0;
            }
            $number = $number * count($this->charsColumns) + ($index + 1);
        }

        return $number;
    }
}
