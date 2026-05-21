<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'first_name', 'second_name', 'third_name', 'last_name',
        'gender', 'country_code', 'phone', 'email',
        'password', 'role', 'status', 'phone_verified_at',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    public function wallets()
    {
        return $this->hasMany(Wallet::class, 'user_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'user_id');
    }
}