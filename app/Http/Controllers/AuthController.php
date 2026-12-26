<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Authorization\SystemUser;
use Illuminate\Support\Facades\Hash;
use App\Models\Authorization\Client;
use App\Http\Requests\Auth\loginRequest;
use App\Events\TestMessageEvent;


class AuthController extends Controller
{
    public function login(loginRequest $request)
    {
        $user = SystemUser::with([ 'store',  'branch', 'role.system' ])
            ->where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => false,
                'message' => 'Tài khoản hoặc mật khẩu không đúng.',
            ], 401);
        }

        if ($user->trang_thai != 1) {
            return response()->json([
                'status' => false,
                'message' => 'Tài khoản không hoạt động.',
            ], 403);
        }

        $token = $user->createToken('system_user')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Đăng nhập thành công.',
            'token' => $token,
            'user' => $user,
        ]);
    }
    public function userSystem(Request $request)
    {
        $user = $request->system_user;

        $user->load([
            'store',
            'branch',
            'role.system',
            'role.permissions',

        ]);

        return response()->json([
            'success' => true,
            'user' => $user
        ]);
    }

    public function loginGoogle(Request $request)
    {
        $data = $request->all();

        // Kiểm tra email đã tồn tại chưa
        $client = Client::where('email', $data['email'])->first();

        if ($client) {
            $token = $client->createToken('Token_Client')->plainTextToken;

            return response()->json([
                'message' => 'Đăng nhập Google thành công',
                'status' => true,
                'token' => $token,
                'user' => $client
            ]);
        }

        // Nếu chưa tồn tại thì tạo mới
        $client = Client::create([
            'full_name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt('12345678'),
            'avatar' => $data['photo'],
        ]);

        $token = $client->createToken('Token_Client')->plainTextToken;

        return response()->json([
            'message' => 'Đăng nhập Google thành công',
            'status' => true,
            'token' => $token,
            'user' => $client
        ]);
    }
    public function Clientlogin(Request $request)
    {
        // Kiểm tra dữ liệu đầu vào
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Tìm khách hàng theo email
        $client = Client::where('email', $request->email)->first();

        // Kiểm tra email và mật khẩu
        if (!$client || !Hash::check($request->password, $client->password)) {
            return response()->json([
                'status' => false,
                'message' => 'Email hoặc mật khẩu không chính xác'
            ], 401);
        }

        // Kiểm tra tài khoản bị khóa
        if ($client->is_block == 1) {
            return response()->json([
                'status' => false,
                'message' => 'Tài khoản đã bị khóa'
            ], 403);
        }

        // Kiểm tra tài khoản chưa kích hoạt
        if ($client->is_active != 1) {
            return response()->json([
                'status' => false,
                'message' => 'Tài khoản chưa được kích hoạt'
            ], 403);
        }

        // Tạo token đăng nhập
        $token = $client->createToken('Token_Client')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Đăng nhập thành công',
            'token' => $token,
            'user' => $client
        ], 200);
    }


    public function chatPublic(Request $request)
    {
        $data = $request->all();
        event(new TestMessageEvent($data));
        return response()->json([
            'status' => true,
            'message' => 'Chat public thành công',
        ]);
    }





}
