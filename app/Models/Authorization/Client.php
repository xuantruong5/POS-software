<?php

namespace App\Models\Authorization;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Client extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'clients';

    protected $fillable = [
        'full_name',
        'email',
        'phone_number',
        'password',
        'avatar',
        'gender',
        'address',
        'hash_reset',
        'hash_active',
        'is_active',
        'is_block',
        'status',
    ];
    protected $hidden = [
        'password',
    ];
    const ACTIVE    = 1;
    const BLOCKED   = 0;
}