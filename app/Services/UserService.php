<?php

namespace App\Services;

use App\DTOs\LoginData;
use App\Models\User;
use App\DTOs\UserData;
use Illuminate\Support\Facades\Hash;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Validation\ValidationException;

class UserService
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function create(UserData $userData): User
    {
        $attrbutes = $userData->toStoreArray();
        $attrbutes['password'] = Hash::make($attrbutes['password']);

        return $this->userRepository->create($attrbutes);
    }


    public function login(LoginData $loginData): array
    {
        $user = $this->userRepository->findByEmail($loginData->email);

        if (! $user || !(Hash::check($loginData->password, $user->password))) {
            throw ValidationException::withMessages(['email' => 'Invalid Credentials']);
        }
        $token = $user->createToken('auth-token')->plainTextToken;
        return [
            'user' => $user,
            'token' => $token,
        ];
    }
}
