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

    const USER_CLIENT = 1;
    const USER_STAFF = 2;
    const USER_ADMIN = 3;
    const USER_BOT = 4;


}
