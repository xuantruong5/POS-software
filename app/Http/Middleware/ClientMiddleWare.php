<?php

// class ClientMiddleWare
// {
//     /**
//      * Handle an incoming request.
//      *
//      * @param  Closure(Request): (Response)  $next
//      */
//     public function handle(Request $request, Closure $next): Response
//     {
//          // Check xem có đăng nhập chưa
//         $check = Auth::guard('sanctum')->check();
//         if (!$check) {
//             return response()->json(['message' => 'Phiên đăng nhập hết hạn'], 401);
//         }
//         $user = Auth::guard('sanctum')->user();
//         // Kiểm tra vai trò của user
//         if($user && $user instanceof \App\Models\Client){
//             if($user->trang_thai == Client::BLOCKED){
//                 return response()->json(['message' => 'Tài khoản của bạn đã bị khóa'], 403);
//             }
//             return $next($request);
//         }
//         return response()->json(['message' => 'Bạn không có quyền truy cập'], 403);
//     }




namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Authorization\Client;
use Symfony\Component\HttpFoundation\Response;

class ClientMiddleWare
{
    public function handle(Request $request, Closure $next): Response
    {
        // Kiểm tra đăng nhập
        $user = Auth::guard('sanctum')->user();
        if (!$user) {
            return response()->json([
                'message' => 'Phiên đăng nhập hết hạn'
            ], 401);
        }
        // Kiểm tra đúng Model khách hàng
        if (!$user instanceof Client) {
            return response()->json([
                'message' => 'Bạn không có quyền truy cập'
            ], 403);
        }
        // Kiểm tra tài khoản bị khóa
        if ($user->is_block == 1) {
            return response()->json([
                'message' => 'Tài khoản của bạn đã bị khóa'
            ], 403);
        }
        // Kiểm tra tài khoản chưa kích hoạt
        if ($user->is_active != 1) {
            return response()->json([
                'message' => 'Tài khoản chưa được kích hoạt'
            ], 403);
        }
        return $next($request);
    }
}



