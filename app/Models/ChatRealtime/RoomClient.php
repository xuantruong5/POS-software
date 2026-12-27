<?php

namespace App\Models\ChatRealtime;

use Illuminate\Database\Eloquent\Model;

class RoomClient extends Model
{
    protected $table = 'room_clients';
    protected $fillable = [
        'uuid',
        'type',
        'chat_type',
        'status',
    ];
    const TYPE_SINGLE = 1;
    const TYPE_GROUP = 2;

    const CHAT_STAFF = 1;
    const CHAT_ADMIN = 2;
    const CHAT_BOT = 3;

    // Trạng thái phòng
    const ACTIVE = 1;
    const INACTIVE = 0;



}
