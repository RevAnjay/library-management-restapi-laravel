<?php

namespace App\Services;

use App\Events\UserRegistered;
use App\Helpers\ResponseHelper;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Repositories\UserRepositoryInterface;
use Auth;
use Hash;
use Symfony\Component\HttpFoundation\Response;

class UserService
{
    private UserRepositoryInterface $userRepository;
    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function handleRegister(RegisterRequest $request)
    {
        $validated = $request->validated();
        $validated['password'] = Hash::make($validated['password']);

        $user = $this->userRepository->create($validated);

        event(new UserRegistered($user));

        return (object) [
            'user' => new UserResource($user),
            'token' => $user->createToken('auth-token')->plainTextToken
        ];
    }

    public function handleLogin(LoginRequest $request)
    {
        $validated = $request->validated();

        if (!Auth::attempt($validated)) {
            return ResponseHelper::error(null, 'email atau password salah!', Response::HTTP_UNAUTHORIZED);
        }

        $user = Auth::user();

        return (object) [
            'data' => new UserResource($user),
            'token' => $user->createToken('auth-token')->plainTextToken
        ];
    }
}
