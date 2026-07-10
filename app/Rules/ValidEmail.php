<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ValidEmail implements Rule
{
    protected $ignoreId;
    protected $checkUnique;
    protected $message = '';

    public function __construct($checkUnique = false, $ignoreId = null)
    {
        $this->checkUnique = $checkUnique;
        $this->ignoreId = $ignoreId;
    }

    public function passes($attribute, $value)
    {
        // 1. Basic email validation
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->message = 'Email không đúng định dạng.';
            return false;
        }

        // 2. Check standard format [Account]@[Domain].[Extension]
        // 3. Exactly one @
        $parts = explode('@', $value);
        if (count($parts) !== 2) {
            $this->message = 'Email không đúng định dạng.';
            return false;
        }

        $account = $parts[0];
        $domainPart = $parts[1];

        // 4. No spaces
        if (strpos($value, ' ') !== false) {
            $this->message = 'Email không được chứa khoảng trắng.';
            return false;
        }

        // 5. Account before @ must not contain dangerous special characters or spaces
        // Valid characters before @: letters, numbers, dot, underscore, percent, plus, hyphen
        if (!preg_match('/^[a-zA-Z0-9._%+-]+$/', $account)) {
            $this->message = 'Email không đúng định dạng.';
            return false;
        }

        // 6. Domain after @ must have at least one dot to separate extension
        if (strpos($domainPart, '.') === false) {
            $this->message = 'Email không đúng định dạng.';
            return false;
        }

        // 7. Last extension (TLD) must be >= 2 characters
        $domainParts = explode('.', $domainPart);
        $tld = end($domainParts);
        if (strlen($tld) < 2) {
            $this->message = 'Email không đúng định dạng.';
            return false;
        }

        // 8. Uniqueness check (if enabled)
        if ($this->checkUnique) {
            $exists = DB::table('users')->where('email', $value)
                ->when($this->ignoreId, function ($query) {
                    return $query->where('id', '!=', $this->ignoreId);
                })
                ->exists();

            if ($exists) {
                $this->message = 'Email này đã được sử dụng.';
                return false;
            }
        }

        return true;
    }

    public function message()
    {
        return $this->message;
    }
}
