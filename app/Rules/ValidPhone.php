<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ValidPhone implements Rule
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
        // 1. Boundary: length must be exactly 10
        if (strlen($value) !== 10) {
            $this->message = 'Số điện thoại phải bao gồm đúng 10 chữ số.';
            return false;
        }

        // 2. Allowed characters: only digits 0-9
        if (!preg_match('/^[0-9]+$/', $value)) {
            $this->message = 'Số điện thoại chỉ được chứa các chữ số từ 0 đến 9.';
            return false;
        }

        // 3. Valid prefix in Vietnam: starts with 0, second digit must be 3, 5, 7, 8, 9
        if (!preg_match('/^0[35789]/', $value)) {
            $this->message = 'Đầu số điện thoại không hợp lệ tại Việt Nam.';
            return false;
        }

        // 4. Uniqueness check (if enabled)
        if ($this->checkUnique) {
            $existsInUsers = DB::table('users')->where('phone', $value)
                ->when($this->ignoreId, function ($query) {
                    return $query->where('id', '!=', $this->ignoreId);
                })
                ->exists();

            // Check in shops as well if table has 'phone' field
            $existsInShops = false;
            if (Schema::hasTable('shops') && Schema::hasColumn('shops', 'phone')) {
                $existsInShops = DB::table('shops')->where('phone', $value)->exists();
            }

            if ($existsInUsers || $existsInShops) {
                $this->message = 'Số điện thoại này đã được sử dụng.';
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
