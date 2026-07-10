<?php

namespace App\Models;

use App\Models\Order;
use App\Models\VoucherRedemption;
use App\Models\VoucherUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $table = 'users';

    protected $fillable = [
        'username',
        'email',
        'password',
        'fullname',
        'gender',
        'thumbnail',
        'phone',
        'address',
        'roles',
        'created_by',
        'updated_by',
        'membership_level',
        'status',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'user_id');
    }

    public function voucherWallet(): HasMany
    {
        return $this->hasMany(VoucherUser::class);
    }

    public function voucherRedemptions(): HasMany
    {
        return $this->hasMany(VoucherRedemption::class);
    }


    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts() : array
    {
        return[
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}
}