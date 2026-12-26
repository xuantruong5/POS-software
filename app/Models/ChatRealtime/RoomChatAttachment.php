<?php

namespace App\Models\ChatRealtime;

use Illuminate\Database\Eloquent\Model;

class RoomChatAttachment extends Model
{
    protected $table = 'room_chat_attachments';
    protected $fillable = [
        'id_room_history_chat',
        'file_name',
        'file_path',
        'file_type',
        'file_size',
    ];
}
