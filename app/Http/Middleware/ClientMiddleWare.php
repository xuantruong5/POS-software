<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ClientMiddleWare
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
         // Check xem có đăng nhập chưa
        $check = Auth::guard('sanctum')->check();
        if (!$check) {
            return response()->json(['message' => 'Phiên đăng nhập hết hạn'], 401);
        }
        $user = Auth::guard('sanctum')->user();
        // Kiểm tra vai trò của user
        if($user && $user instanceof \App\Models\Client){
            if($user->trang_thai == Client::BLOCKED){
                return response()->json(['message' => 'Tài khoản của bạn đã bị khóa'], 403);
            }
            return $next($request);
        }
        return response()->json(['message' => 'Bạn không có quyền truy cập'], 403);
    }
}
