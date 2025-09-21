<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class CharsColumnCheckRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $valuesUpper = [];

        if (is_array($value)) {
            foreach ($value as $item) {
                $valuesUpper[] = strtoupper($item);
                if (!preg_match('/^[A-Za-z]$/', $item)) {
                    $fail(__('The :attribute must contain only single letters.'));
                    return;
                }

                if (preg_match('/\s/', $item)) {
                    $fail(__('The :attribute must not contain spaces or special characters.'));
                    return;
                }
            }
        }

        if (count(array_unique($valuesUpper)) !== count($value)) {
            $fail(__('The :attribute must contain only unique letters.'));
            return;
        }
    }
}
