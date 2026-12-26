<?php

namespace App\Models\Authorization;

use Illuminate\Database\Eloquent\Model;

class RolePermission extends Model
{
    protected $table = 'role_permissions';
    protected $fillable = [
        'id_system_role',
        'id_permission',
    ];
  

    
}
