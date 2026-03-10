<?php

namespace App\DTOs;

class UserData
{
    public function __construct(
        public readonly ?string $name = null,
        public readonly ?string $email = null,
        public readonly ?string $password = null,
    ) {
    }

    /**
     * @param  array{name: string, email: string, password: string}  $data
     */
    public static function fromStoreArray(array $data): self
    {
        return new self(
            name: $data['name'],
            email: $data['email'],
            password: $data['password'],
        );
    }

    /**
     * @param  array{name?: string, email?: string, password?: string|null}  $data
     */
    public static function fromUpdateArray(array $data): self
    {
        return new self(
            name: $data['name'] ?? null,
            email: $data['email'] ?? null,
            password: $data['password'] ?? null,
        );
    }

    /**
     * @return array{name: string, email: string, password: string}
     */
    public function toStoreArray(): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
        ];
    }

    /**
     * @return array{name?: string, email?: string, password?: string}
     */
    public function toUpdateArray(): array
    {
        return array_filter([
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
        ], static fn (mixed $value): bool => $value !== null);
    }
}
