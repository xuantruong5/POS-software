<?php

namespace App\Models\ChatRealtime;

use Illuminate\Database\Eloquent\Model;

class RoomChatRead extends Model
{
    protected $table = 'room_chat_reads';
    protected $fillable = [
        'id_room_history_chat',
        'id_user',
        'user_type',
        'seen_at',
    ];
}
