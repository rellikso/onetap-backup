<?php

namespace App\Rules;

use Closure;
use DateTime;
use Illuminate\Contracts\Validation\ValidationRule;

class cardValidity implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $workValue = explode('/', $value);

        $currCent = intval(floor(date('Y') / 100) * 100);
        $nextCent = $currCent + 100;

        if (intval($workValue[1]) < intval(date('y'))) {
            $workValue[1] += $nextCent;
        } else {
            $workValue[1] += $currCent;
        }

        $workValue = implode('/', $workValue);

        $expires = DateTime::createFromFormat('m/Y', $workValue);
        $now = new DateTime();

        if ($expires < $now) {
            $fail('validation.card_validity')->translate();
        }
    }
}
