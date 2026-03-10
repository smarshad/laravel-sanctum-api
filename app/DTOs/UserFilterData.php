<?php

namespace App\DTOs;

class UserFilterData
{
    public function __construct(
        public readonly ?string $search = null,
        public readonly ?string $email = null,
        public readonly int $perPage = 15,
    ) {
    }

    /**
     * @param  array{search?: string, email?: string, per_page?: int}  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            search: $data['search'] ?? null,
            email: $data['email'] ?? null,
            perPage: $data['per_page'] ?? 15,
        );
    }
}
