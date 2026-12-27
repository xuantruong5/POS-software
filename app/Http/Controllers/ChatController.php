<?php

namespace App\Http\Controllers;

use App\Events\SentMessageEvent;
use App\Models\Authorization\Client;
use App\Models\ChatRealtime\RoomClient;
use App\Models\ChatRealtime\DetailRoomClient;
use App\Models\ChatRealtime\RoomHistoryChat;
use App\Models\ChatRealtime\RoomChatAttachment;
use App\Models\Authorization\SystemUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    /**
     * Lấy phòng chat với một khách hàng.
     * Nếu chưa có phòng thì tạo phòng mới.
     */
    public function getRoom($id)
    {
        $user = Auth::guard('sanctum')->user();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Vui lòng đăng nhập',
            ], 401);
        }

        // Kiểm tra người nhận
        $receiver = Client::find($id);

        if (!$receiver) {
            return response()->json([
                'status' => false,
                'message' => 'Người nhận không tồn tại',
            ], 404);
        }

        if ($user->id == $receiver->id) {
            return response()->json([
                'status' => false,
                'message' => 'Không thể tạo phòng chat với chính mình',
            ], 422);
        }

        // Lấy danh sách phòng của người gửi
        $senderRoomIds = DetailRoomClient::where('id_user', $user->id)
            ->where('user_type', DetailRoomClient::USER_CLIENT)
            ->pluck('id_room_client');

        // Tìm phòng chung giữa hai khách hàng
        $receiverRoom = DetailRoomClient::whereIn(
                'id_room_client',
                $senderRoomIds
            )
            ->where('id_user', $receiver->id)
            ->where('user_type', DetailRoomClient::USER_CLIENT)
            ->first();

        if ($receiverRoom) {
            $room = RoomClient::where('id', $receiverRoom->id_room_client)
                ->where('type', RoomClient::TYPE_SINGLE)
                ->where('status', RoomClient::ACTIVE)
                ->first();

            if ($room) {
                return response()->json([
                    'status' => true,
                    'message' => 'Phòng chat đã tồn tại',
                    'data' => $room,
                ]);
            }
        }

        // Tạo phòng và thêm thành viên
        $room = DB::transaction(function () use ($user, $receiver) {

            $room = RoomClient::create([
                'uuid' => (string) Str::uuid(),
                'type' => RoomClient::TYPE_SINGLE,
                'chat_type' => RoomClient::CHAT_STAFF,
                'status' => RoomClient::ACTIVE,
            ]);

            // Thêm người gửi
            DetailRoomClient::create([
                'id_room_client' => $room->id,
                'id_user' => $user->id,
                'user_type' => DetailRoomClient::USER_CLIENT,
                'joined_at' => now(),
            ]);

            // Thêm người nhận
            DetailRoomClient::create([
                'id_room_client' => $room->id,
                'id_user' => $receiver->id,
                'user_type' => DetailRoomClient::USER_CLIENT,
                'joined_at' => now(),
            ]);

            return $room;
        });

        return response()->json([
            'status' => true,
            'message' => 'Tạo phòng chat thành công',
            'data' => $room,
        ]);
    }

    
    /**
    * Lấy hoặc tạo phòng hỗ trợ riêng cho Client đang đăng nhập.
    */
    public function getSupportRoom()
    {
        $user = Auth::guard('sanctum')->user();

        if (!$user || !($user instanceof Client)) {
            return response()->json([
                'status' => false,
                'message' => 'Vui lòng đăng nhập bằng tài khoản khách hàng',
            ], 401);
        }

        // Lấy danh sách phòng mà Client đang tham gia
        $roomIds = DetailRoomClient::where('id_user', $user->id)
            ->where('user_type', DetailRoomClient::USER_CLIENT)
            ->pluck('id_room_client');

        $room = null;

        foreach ($roomIds as $roomId) {

            $candidate = RoomClient::where('id', $roomId)
                ->where('type', RoomClient::TYPE_SINGLE)
                ->where('chat_type', RoomClient::CHAT_STAFF)
                ->where('status', RoomClient::ACTIVE)
                ->first();

            if (!$candidate) {
                continue;
            }

            // Đếm số Client trong phòng
            $clientCount = DetailRoomClient::where('id_room_client', $candidate->id)
                ->where('user_type', DetailRoomClient::USER_CLIENT)
                ->count();

            // Chỉ nhận phòng có đúng 1 Client
            if ($clientCount == 1) {
                $room = $candidate;
                break;
            }
        }

        if ($room) {
            return response()->json([
                'status' => true,
                'message' => 'Lấy phòng hỗ trợ thành công',
                'data' => $room,
            ]);
        }

        // Không có phòng riêng thì tạo mới
        $room = DB::transaction(function () use ($user) {

            $room = RoomClient::create([
                'uuid' => (string) Str::uuid(),
                'type' => RoomClient::TYPE_SINGLE,
                'chat_type' => RoomClient::CHAT_STAFF,
                'status' => RoomClient::ACTIVE,
            ]);

            DetailRoomClient::create([
                'id_room_client' => $room->id,
                'id_user' => $user->id,
                'user_type' => DetailRoomClient::USER_CLIENT,
                'joined_at' => now(),
            ]);

            return $room;
        });

        return response()->json([
            'status' => true,
            'message' => 'Tạo phòng hỗ trợ thành công',
            'data' => $room,
        ]);
    }

    /**
    * Lấy danh sách phòng chat dành cho nhân viên.
    */
    public function getStaffRooms()
    {
        $user = Auth::guard('sanctum')->user();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Vui lòng đăng nhập',
            ], 401);
        }

        $rooms = DB::table('room_clients as r')
            ->join('detail_room_clients as customer', function ($join) {
                $join->on('r.id', '=', 'customer.id_room_client')
                    ->where('customer.user_type', DetailRoomClient::USER_CLIENT);
            })
            ->join('clients as c', 'customer.id_user', '=', 'c.id')
            ->where('r.chat_type', RoomClient::CHAT_STAFF)
            ->where('r.status', RoomClient::ACTIVE)
            ->select(
                'r.id as room_id',
                'r.uuid as room_uuid',
                'r.updated_at',
                'c.id as client_id',
                'c.full_name',
                'c.email',
                'c.phone_number',
                'c.avatar'
            )
            ->orderByDesc('r.updated_at')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Lấy danh sách phòng chat thành công',
            'data' => $rooms,
        ]);
    }





    /**
     * Gửi tin nhắn văn bản.
     */
    // public function sentMessage(Request $request)
    // {
    //     $user = Auth::guard('sanctum')->user();

    //     if (!$user) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Vui lòng đăng nhập',
    //         ], 401);
    //     }

    //     $request->validate([
    //         'room_uuid' => 'required|uuid|exists:room_clients,uuid',
    //         'message' => 'required|string|max:10000',
    //     ]);

    //     // Tìm phòng chat
    //     $room = RoomClient::where('uuid', $request->room_uuid)
    //         ->where('status', RoomClient::ACTIVE)
    //         ->first();

    //     if (!$room) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Phòng chat không tồn tại hoặc đã đóng',
    //         ], 404);
    //     }

    //     // Kiểm tra người gửi có thuộc phòng chat không
    //     $isMember = DetailRoomClient::where('id_room_client', $room->id)
    //         ->where('id_user', $user->id)
    //         ->where('user_type', DetailRoomClient::USER_CLIENT)
    //         ->exists();

    //     $clientCount = DetailRoomClient::where('id_room_client', $room->id)
    //         ->where('user_type', DetailRoomClient::USER_CLIENT)
    //         ->count();

    //     if (!$isMember || $clientCount != 1) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Bạn không có quyền gửi tin nhắn trong phòng này',
    //         ], 403);
    //     }

    //     if (!$isMember) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Bạn không có quyền gửi tin nhắn trong phòng này',
    //         ], 403);
    //     }

    //     // Lưu tin nhắn
    //     $chat = RoomHistoryChat::create([
    //         'id_room_client' => $room->id,
    //         'id_sender' => $user->id,
    //         'sender_type' => DetailRoomClient::USER_CLIENT,
    //         'message' => $request->message,
    //         'message_type' => RoomHistoryChat::MESSAGE_TEXT,
    //     ]);

    //     // Dữ liệu gửi qua Reverb
    //     $data = [
    //         'id' => $chat->id,
    //         'room_uuid' => $room->uuid,
    //         'id_sender' => $chat->id_sender,
    //         'sender_type' => $chat->sender_type,
    //         'message' => $chat->message,
    //         'message_type' => $chat->message_type,
    //         'created_at' => $chat->created_at,
    //     ];

    //     event(new SentMessageEvent($room->uuid, $data));

    //     return response()->json([
    //         'status' => true,
    //         'message' => 'Gửi tin nhắn thành công',
    //         'data' => $data,
    //     ]);
    // }
   
    public function sentMessage(Request $request)
    {
        $user = Auth::guard('sanctum')->user();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Vui lòng đăng nhập',
            ], 401);
        }

        $request->validate([
            'room_uuid' => 'required|uuid|exists:room_clients,uuid',
            'message' => 'required|string|max:10000',
        ]);

        // Tìm phòng trước khi kiểm tra quyền
        $room = RoomClient::where('uuid', $request->room_uuid)
            ->where('status', RoomClient::ACTIVE)
            ->where('chat_type', RoomClient::CHAT_STAFF)
            ->first();

        if (!$room) {
            return response()->json([
                'status' => false,
                'message' => 'Phòng tư vấn không tồn tại hoặc đã đóng',
            ], 404);
        }

        // Xác định loại người gửi
        if ($user instanceof Client) {

            $userType = DetailRoomClient::USER_CLIENT;

            // Client chỉ được gửi trong phòng của chính mình
            $isMember = DetailRoomClient::where('id_room_client', $room->id)
                ->where('id_user', $user->id)
                ->where('user_type', $userType)
                ->exists();

            if (!$isMember) {
                return response()->json([
                    'status' => false,
                    'message' => 'Bạn không có quyền gửi tin nhắn trong phòng này',
                ], 403);
            }

        } elseif ($user instanceof SystemUser) {

            // Tất cả Admin và nhân viên đều được trả lời
            $userType = DetailRoomClient::USER_STAFF;

        } else {
            return response()->json([
                'status' => false,
                'message' => 'Tài khoản không hợp lệ',
            ], 403);
        }

        $chat = RoomHistoryChat::create([
            'id_room_client' => $room->id,
            'id_sender' => $user->id,
            'sender_type' => $userType,
            'message' => $request->message,
            'message_type' => RoomHistoryChat::MESSAGE_TEXT,
        ]);

        $data = [
            'id' => $chat->id,
            'room_uuid' => $room->uuid,
            'id_sender' => $chat->id_sender,
            'sender_type' => $chat->sender_type,
            'message' => $chat->message,
            'message_type' => $chat->message_type,
            'created_at' => $chat->created_at,
        ];

        event(new SentMessageEvent($room->uuid, $data));

        return response()->json([
            'status' => true,
            'message' => 'Gửi tin nhắn thành công',
            'data' => $data,
        ]);
    }


    /**
     * Lấy lịch sử tin nhắn.
     */
    // public function historyMessage(Request $request)
    // {
    //     $user = Auth::guard('sanctum')->user();

    //     if (!$user) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Vui lòng đăng nhập',
    //         ], 401);
    //     }

    //     $request->validate([
    //         'room_uuid' => 'required|uuid|exists:room_clients,uuid',
    //     ]);

    //     $room = RoomClient::where('uuid', $request->room_uuid)
    //         ->where('status', RoomClient::ACTIVE)
    //         ->first();

    //     if (!$room) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Phòng chat không tồn tại hoặc đã đóng',
    //         ], 404);
    //     }

    //     // Kiểm tra thành viên phòng
    //    $isMember = DetailRoomClient::where('id_room_client', $room->id)
    //         ->where('id_user', $user->id)
    //         ->where('user_type', DetailRoomClient::USER_CLIENT)
    //         ->exists();

    //     $clientCount = DetailRoomClient::where('id_room_client', $room->id)
    //         ->where('user_type', DetailRoomClient::USER_CLIENT)
    //         ->count();

    //     if (!$isMember || $clientCount != 1) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Bạn không có quyền xem phòng chat này',
    //         ], 403);
    //     }

    //     if (!$isMember) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Bạn không có quyền xem phòng chat này',
    //         ], 403);
    //     }

    //     // Lấy 50 tin nhắn gần nhất
    //     $messages = RoomHistoryChat::where('id_room_client', $room->id)
    //         ->orderByDesc('id')
    //         ->limit(50)
    //         ->get()
    //         ->reverse()
    //         ->values();

    //     // Lấy danh sách file đính kèm
    //     $messageIds = $messages->pluck('id');

    //     $attachments = RoomChatAttachment::whereIn(
    //         'id_room_history_chat',
    //         $messageIds
    //     )->get()->groupBy('id_room_history_chat');

    //     $data = $messages->map(function ($item) use ($user, $attachments) {
    //         return [
    //             'id' => $item->id,
    //             'text' => $item->message,
    //             'message_type' => $item->message_type,
    //             'id_sender' => $item->id_sender,
    //             'sender_type' => $item->sender_type,
    //             'isSent' => $item->id_sender == $user->id
    //                 && $item->sender_type == DetailRoomClient::USER_CLIENT,
    //             'timestamp' => $item->created_at->format('d/m/Y H:i'),
    //             'attachments' => $attachments->get($item->id, collect())->values(),
    //             'product_snapshot' => $item->product_snapshot,
    //         ];
    //     });

    //     return response()->json([
    //         'status' => true,
    //         'data' => $data,
    //     ]);
    // }
    
    public function historyMessage(Request $request)
    {
        $user = Auth::guard('sanctum')->user();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Vui lòng đăng nhập',
            ], 401);
        }

        $request->validate([
            'room_uuid' => 'required|uuid|exists:room_clients,uuid',
        ]);

        $room = RoomClient::where('uuid', $request->room_uuid)
            ->where('status', RoomClient::ACTIVE)
            ->where('chat_type', RoomClient::CHAT_STAFF)
            ->first();

        if (!$room) {
            return response()->json([
                'status' => false,
                'message' => 'Phòng tư vấn không tồn tại hoặc đã đóng',
            ], 404);
        }

        if ($user instanceof Client) {

            $userType = DetailRoomClient::USER_CLIENT;

            // Client chỉ xem phòng của mình
            $isMember = DetailRoomClient::where('id_room_client', $room->id)
                ->where('id_user', $user->id)
                ->where('user_type', $userType)
                ->exists();

            if (!$isMember) {
                return response()->json([
                    'status' => false,
                    'message' => 'Bạn không có quyền xem phòng chat này',
                ], 403);
            }

        } elseif ($user instanceof SystemUser) {

            // Admin và nhân viên xem được mọi phòng tư vấn
            $userType = DetailRoomClient::USER_STAFF;

        } else {
            return response()->json([
                'status' => false,
                'message' => 'Tài khoản không hợp lệ',
            ], 403);
        }

        $messages = RoomHistoryChat::where('id_room_client', $room->id)
            ->orderByDesc('id')
            ->limit(50)
            ->get()
            ->reverse()
            ->values();

        $messageIds = $messages->pluck('id');

        $attachments = RoomChatAttachment::whereIn(
            'id_room_history_chat',
            $messageIds
        )->get()->groupBy('id_room_history_chat');

        $data = $messages->map(function ($item) use ($user, $userType, $attachments) {
            return [
                'id' => $item->id,
                'text' => $item->message,
                'message_type' => $item->message_type,
                'id_sender' => $item->id_sender,
                'sender_type' => $item->sender_type,
                'isSent' => $item->id_sender == $user->id
                    && $item->sender_type == $userType,
                'timestamp' => $item->created_at->format('d/m/Y H:i'),
                'attachments' => $attachments->get($item->id, collect())->values(),
                'product_snapshot' => $item->product_snapshot,
            ];
        });

        return response()->json([
            'status' => true,
            'data' => $data,
        ]);
    }

}
