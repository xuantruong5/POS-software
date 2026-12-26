<?php

namespace App\Models\ChatRealtime;

use Illuminate\Database\Eloquent\Model;

class DetailRoomClient extends Model
{
    protected $table = 'detail_room_clients';
    protected $fillable = [
        'id_room_client',
        'id_user',
        'user_type',
        'joined_at',
    ];
}
