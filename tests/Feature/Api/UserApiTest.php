<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_be_registered(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Arshad Khan',
            'email' => 'arshad@example.com',
            'password' => 'Password123',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'User registered successfully.')
            ->assertJsonPath('data.email', 'arshad@example.com');

        $this->assertDatabaseHas('users', [
            'email' => 'arshad@example.com',
        ]);
    }

    public function test_users_can_be_listed_with_search_and_pagination(): void
    {
        User::factory()->create(['name' => 'Alpha User', 'email' => 'alpha@example.com']);
        User::factory()->create(['name' => 'Beta User', 'email' => 'beta@example.com']);
        User::factory()->create(['name' => 'Gamma User', 'email' => 'gamma@example.com']);

        $response = $this->getJson('/api/users?search=Alpha&per_page=2');

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Users retrieved successfully.')
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('meta.per_page', 2)
            ->assertJsonPath('data.0.email', 'alpha@example.com');
    }

    public function test_user_can_be_updated_and_deleted(): void
    {
        $user = User::factory()->create();

        $updateResponse = $this->putJson("/api/users/{$user->id}", [
            'name' => 'Updated Name',
            'password' => 'NewPassword123',
        ]);

        $updateResponse
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'User updated successfully.')
            ->assertJsonPath('data.name', 'Updated Name');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
        ]);

        $deleteResponse = $this->deleteJson("/api/users/{$user->id}");

        $deleteResponse
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'User deleted successfully.')
            ->assertJsonPath('data', null);

        $this->assertDatabaseMissing('users', [
            'id' => $user->id,
        ]);
    }
}
