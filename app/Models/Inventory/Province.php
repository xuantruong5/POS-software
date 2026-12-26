<?php

namespace App\Models\Inventory;

use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    protected $table = 'provinces';
    protected $fillable = [
        'code',
        'name',
        'codename',
        'division_type',
    ];
}
