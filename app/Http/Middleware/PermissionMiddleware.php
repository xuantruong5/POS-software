<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PermissionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, $permission,$idSystem = null)
    {
        $user = $request->system_user;

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Bạn cần đăng nhập.',
            ], 401);
        }

        // Kiểm tra hệ thống
        $store = \App\Models\Core\Store::find($user->id_store);

        if (!$store || ($idSystem !== null && $store->id_system != $idSystem)) {
            return response()->json([
                'status' => false,
                'message' => 'Bạn không được phép truy cập hệ thống này.',
            ], 403);
        }

        // Kiểm tra quyền
        if (!$user->role->permissions()
            ->where('code', $permission)
            ->where('trang_thai', 1)
            ->exists()) {

            return response()->json([
                'status' => false,
                'message' => 'Bạn không có quyền.',
            ], 403);
        }

        return $next($request);
    }
}
