<?php

namespace App\Rules;

use Closure;
use App\Models\Country;
use Illuminate\Contracts\Validation\ValidationRule;

class ActiveCountryCode implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $exists = Country::where('code', $value)
            ->where('is_active', true)
            ->exists();

        if (!$exists) {
            $fail('Le pays n\'est pas valide.');
        }
    }
}
