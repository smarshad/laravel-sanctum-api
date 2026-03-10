<?php

namespace App\Repositories\Contracts;

use App\DTOs\UserFilterData;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface UserRepositoryInterface
{
    public function paginate(UserFilterData $filters): LengthAwarePaginator;

    /**
     * @param  array{name: string, email: string, password: string}  $attributes
     */
    public function create(array $attributes): User;

    public function findOrFail(int $id): User;

    /**
     * @param  array{name?: string, email?: string, password?: string}  $attributes
     */
    public function update(User $user, array $attributes): User;

    public function delete(User $user): bool;

    public function findByEmail($email):User;
}
