<?php
namespace UserApiClient\Helpers;

use UserApiClient\Exceptions\ValidationException;

/**
 * Validator
 */
class Validator
{    
    /**
     * string
     *
     * @param  mixed $value
     * @param  mixed $field
     * @return void
     */
    public static function string(string $value, string $field): void
    {
        if (trim($value) === '') {
            throw new ValidationException("$field cannot be empty");
        }

        if (strlen($value) > 255) {
            throw new ValidationException("$field exceeds 255 characters");
        }
    }
}