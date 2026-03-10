<?php

namespace App\Services;

use App\DTOs\LoginData;
use App\DTOs\UserData;
use App\DTOs\UserFilterData;
use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UserService
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {
    }
    
    public function create(UserData $userData): User
    {
        $attributes = $userData->toStoreArray();
        $attributes['password'] = Hash::make($attributes['password']);

        return $this->userRepository->create($attributes);
    }


    public function login(LoginData $loginData):array{
        $user = $this->userRepository->findByEmail($loginData['email']);
        if(! $user || ! Hash::check($loginData['password'], $user->password)){
            throw ValidationException::withMessages(['email' => 'Invalid Credentaila.']);
        }

        $token = $user->createToken('auth_token')->plainTextToken;
        return ['user' => $user, 'token' => $token];
    }

    public function paginate(UserFilterData $filters): LengthAwarePaginator
    {
        return $this->userRepository->paginate($filters);
    }


    public function findById(int $id): User
    {
        return $this->userRepository->findOrFail($id);
    }

    public function update(int $id, UserData $userData): User
    {
        $user = $this->userRepository->findOrFail($id);
        $attributes = $userData->toUpdateArray();

        if (isset($attributes['password'])) {
            $attributes['password'] = Hash::make($attributes['password']);
        }

        return $this->userRepository->update($user, $attributes);
    }

    public function delete(int $id): void
    {
        $user = $this->userRepository->findOrFail($id);

        $this->userRepository->delete($user);
    }
}
