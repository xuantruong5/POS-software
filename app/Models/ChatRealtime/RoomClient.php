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
}
