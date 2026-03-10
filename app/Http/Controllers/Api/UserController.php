<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\User\IndexUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Resources\MessageResource;
use App\Http\Resources\UserCollection;
use App\Http\Resources\UserResource;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class UserController extends Controller
{
    public function __construct(
        private readonly UserService $userService,
    ) {
    }

    public function index(IndexUserRequest $request): UserCollection
    {
        return new UserCollection(
            $this->userService->paginate($request->toDto()),
            'Users retrieved successfully.'
        );
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        $user = $this->userService->create($request->toDto());
        $resource = new UserResource($user, 'User registered successfully.');

        return $resource
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function store(RegisterRequest $request): JsonResponse
    {
        $user = $this->userService->create($request->toDto());
        $resource = new UserResource($user, 'User created successfully.');

        return $resource
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(int $user): UserResource
    {
        return new UserResource(
            $this->userService->findById($user),
            'User retrieved successfully.'
        );
    }

    public function update(UpdateUserRequest $request, int $user): UserResource
    {
        return new UserResource(
            $this->userService->update($user, $request->toDto()),
            'User updated successfully.'
        );
    }

    public function destroy(int $user): MessageResource
    {
        $this->userService->delete($user);

        return new MessageResource(
            null,
            'User deleted successfully.'
        );
    }
}
