<?php

namespace App\Rules;

use App\Support\BankCardExpiry;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidBankCardExpiry implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! BankCardExpiry::isValidFormat(is_string($value) || $value === null ? $value : (string) $value)) {
            $fail('Banko kortelės galiojimas turi būti formatu MM/YY.');

            return;
        }

        if (BankCardExpiry::isExpired((string) $value)) {
            $fail('Banko kortelės galiojimas negali būti pasibaigęs.');
        }
    }
}
