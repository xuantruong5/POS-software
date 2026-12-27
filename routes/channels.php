<?php

// use App\Models\ChatRealtime\RoomClient;
// use App\Models\Authorization\Client;
// use App\Models\Authorization\SystemUser;
// use Illuminate\Support\Facades\Broadcast;
// use App\Models\ChatRealtime\DetailRoomClient;
// use Illuminate\Support\Facades\Log;

// Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
//     return (int) $user->id === (int) $id;
// });

// Broadcast::channel('private.room.{id_room}', function ($user, $id_room) {
//     $userType = $user instanceof Client ? 1 : ($user instanceof SystemUser ? [2, 3] : []);

//     Log::info('Broadcast auth hit', [
//         'user_id' => $user?->id,
//         'idNhan' => $id_room,
//     ]);

//     return RoomClient::where('uuid', $id_room)
//         ->join('detail_room_clients', 'room_clients.id', '=', 'detail_room_clients.id_room_client')
//         ->where('detail_room_clients.id_user', $user->id)
//         ->whereIn('detail_room_clients.user_type', (array) $userType)
//         ->exists();
// });

use App\Models\ChatRealtime\RoomClient;
use App\Models\ChatRealtime\DetailRoomClient;
use App\Models\Authorization\Client;
use App\Models\Authorization\SystemUser;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Log;

Broadcast::channel('room.{id_room}', function ($user, $id_room) {

    Log::info('BROADCAST AUTH', [
        'user_class' => get_class($user),
        'user_id' => $user->id,
        'room_uuid' => $id_room,
    ]);

    $room = RoomClient::where('uuid', $id_room)
        ->where('status', RoomClient::ACTIVE)
        ->where('chat_type', RoomClient::CHAT_STAFF)
        ->first();

    if (!$room) {
        Log::warning('BROADCAST ROOM NOT FOUND');
        return false;
    }

    if ($user instanceof Client) {
        $allowed = DetailRoomClient::where('id_room_client', $room->id)
            ->where('id_user', $user->id)
            ->where('user_type', DetailRoomClient::USER_CLIENT)
            ->exists();

        Log::info('BROADCAST CLIENT AUTH', [
            'allowed' => $allowed,
        ]);

        return $allowed;
    }

    if ($user instanceof SystemUser) {
        Log::info('BROADCAST SYSTEM AUTH SUCCESS');

        return true;
    }

    return false;
});




// bản thử
// use App\Models\ChatRealtime\RoomClient;
// use App\Models\Authorization\Client;
// use App\Models\Authorization\SystemUser;
// use App\Models\ChatRealtime\DetailRoomClient;
// use Illuminate\Support\Facades\Broadcast;
// use Illuminate\Support\Facades\Log;

// Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
//     return (int) $user->id === (int) $id;
// });

// Broadcast::channel('room.{id_room}', function ($user, $id_room) {

//     Log::info('Broadcast auth hit', [
//         'user_id' => $user?->id,
//         'user_class' => get_class($user),
//         'room_uuid' => $id_room,
//     ]);

//     // Kiểm tra phòng tư vấn
//     $room = RoomClient::where('uuid', $id_room)
//         ->where('status', RoomClient::ACTIVE)
//         ->where('chat_type', RoomClient::CHAT_STAFF)
//         ->first();

//     if (!$room) {
//         return false;
//     }

//     // Client: kiểm tra có thuộc phòng hay không
//     if ($user instanceof Client) {

//         return RoomClient::where('room_clients.id', $room->id)
//             ->join(
//                 'detail_room_clients',
//                 'room_clients.id',
//                 '=',
//                 'detail_room_clients.id_room_client'
//             )
//             ->where('detail_room_clients.id_user', $user->id)
//             ->where(
//                 'detail_room_clients.user_type',
//                 DetailRoomClient::USER_CLIENT
//             )
//             ->exists();
//     }

//     // Admin và nhân viên: được truy cập tất cả phòng tư vấn
//     if ($user instanceof SystemUser) {
//         return true;
//     }

//     return false;
// });