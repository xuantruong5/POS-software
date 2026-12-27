<?php

namespace App\Models\ChatRealtime;

use Illuminate\Database\Eloquent\Model;

class RoomHistoryChat extends Model
{
    protected $table = 'room_history_chats';

    protected $fillable = [
        'id_room_client',
        'id_sender',
        'sender_type',
        'message',
        'message_type',
        'id_product',
        'product_snapshot',
    ];
    const IS_SEEN  = 1;
    const NOT_SEEN = 0;

    const MESSAGE_TEXT = 1;
    const MESSAGE_IMAGE = 2;
    const MESSAGE_FILE = 3;
    const MESSAGE_PRODUCT = 4;
}
