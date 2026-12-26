<?php

namespace App\Models\Inventory;

use Illuminate\Database\Eloquent\Model;

class Ward extends Model
{
    protected $table = 'wards';
    protected $fillable = [
        'code',
        'id_province',
        'name',
        'codename',
        'division_type',
    ];
}
