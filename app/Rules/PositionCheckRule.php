<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class PositionCheckRule implements ValidationRule
{
    public function __construct(private array $charsColumns)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // check if a digit is present
        if (!preg_match('/\d/', $value)) {
            $fail(__('The :attribute must contain at least one number.'));
        }
        // check if a letter is present
        if (!preg_match('/[a-zA-Z]/', $value)) {
            $fail(__('The :attribute must contain at least one letter.'));
        }

        // check if a letter is at the beginning and a number at the end
        if (!preg_match('/^[a-zA-Z]+\d+$/', $value)) {
            $fail(__('The :attribute must start with letters followed by numbers.'));
        }

        // the $value is not in the $charsColumns list
        preg_match('/([A-Za-z]+)([0-9]+)/', $value, $matches);
        if (count($matches) !== 3) {
            $fail(__('The :attribute format is invalid.'));
        } else {

            $positionX = strtoupper($matches[1]);
            $positionX = mb_str_split($positionX);

            $charsColumnsUpper = array_map('strtoupper', $this->charsColumns);

            foreach ($positionX as $char) {
                if (!in_array($char, $charsColumnsUpper, true)) {
                    $fail(__('The :attribute must start with a valid column letter from the list: :chars', ['chars' => implode(', ', $this->charsColumns)]));
                    return;
                }
            }
        }
    }
}
