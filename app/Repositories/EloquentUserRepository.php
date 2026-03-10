<?php

namespace App\Repositories;

use App\DTOs\UserFilterData;
use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentUserRepository implements UserRepositoryInterface
{
    public function paginate(UserFilterData $filters): LengthAwarePaginator
    {
        return User::query()
            ->when($filters->search, function ($query, $search): void {
                $query->where(function ($nestedQuery) use ($search): void {
                    $nestedQuery
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($filters->email, function ($query, $email): void {
                $query->where('email', $email);
            })
            ->latest('id')
            ->paginate($filters->perPage)
            ->withQueryString();
    }

    public function create(array $attributes): User
    {
        return User::query()->create($attributes);
    }

    public function findOrFail(int $id): User
    {
        return User::query()->findOrFail($id);
    }

    public function update(User $user, array $attributes): User
    {
        $user->fill($attributes);
        $user->save();

        return $user->refresh();
    }

    public function delete(User $user): bool
    {
        return (bool) $user->delete();
    }

    public function findByEmail($email): User
    {
        return User::query()->where('email', $email)->first();
    }
}
