<?php

namespace App\Http\Controllers\Api;

use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Http\Resources\LoginResource;
use Illuminate\Http\JsonResponse;
use App\Services\UserService;

class AuthController extends Controller
{

    public function __construct(
        private readonly UserService $userService,
    )
    {
    }

    public function register(RegisterRequest $request):JsonResponse {
        $user = $this->userService->create($request->toDto());
        $resource = new UserResource($user, 'User created successfully.');
        return $resource->response()->setStatusCode(Response::HTTP_CREATED);
    }

    public function login(LoginRequest $request):JsonResponse {
        $loginResult = $this->userService->login($request->toDto());
        $resource    = new LoginResource($loginResult, 'User Loggedin successfully.');
        return $resource->response()->setStatusCode(Response::HTTP_CREATED);
    }

}
