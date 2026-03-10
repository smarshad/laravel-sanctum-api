<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LoginResource extends JsonResource
{
    public function __construct(
        mixed $resource,
        private readonly string $message,
        )
    {
        return parent::__construct($resource);
    }

    public function toArray(Request $request):array
    {
        return[
            'success' => true,
            'message' => $this->message,
            'data' => [
                'user' => new UserDataResource($this->resource['user']),
                'token' => $this->resource['token'],
            ]
        ];
    }
}
