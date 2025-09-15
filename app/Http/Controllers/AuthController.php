<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Services\UserService;
use Auth;

class AuthController extends Controller
{
    private UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function Register(RegisterRequest $request)
    {
        try {
            return ResponseHelper::success($this->userService->handleRegister($request), 'berhasil register!');
        } catch (\Throwable $th) {
            return ResponseHelper::error(null, $th->getMessage());
        }
    }

    public function Login(LoginRequest $request)
    {
        try {
            return ResponseHelper::success($this->userService->handleLogin($request), 'berhasil login!');
        } catch (\Throwable $th) {
            return ResponseHelper::error(null, $th->getMessage());
        }
    }

    public function Logout()
    {
        try {
            $user = Auth::user();
            $user->currentAccessToken()->delete();

            return ResponseHelper::success(null, 'berhasil logout!');
        } catch (\Throwable $th) {
            return ResponseHelper::error(null, $th->getMessage());
        }
    }
}
