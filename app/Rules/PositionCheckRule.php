<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class PositionCheckRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // check if a digit is present
        if (!preg_match('/\d/', $value)) {
            $fail('The :attribute must contain at least one number.');
        }
        // check if a letter is present
        if (!preg_match('/[a-zA-Z]/', $value)) {
            $fail('The :attribute must contain at least one letter.');
        }

        // check if a letter is at the beginning and a number at the end
        if (!preg_match('/^[a-zA-Z]+\d+$/', $value)) {
            $fail('The :attribute must start with letters followed by numbers.');
        }

    }
}
