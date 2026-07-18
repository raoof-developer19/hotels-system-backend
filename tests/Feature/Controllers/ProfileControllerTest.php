<?php

namespace Tests\Feature\Controllers;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class ProfileControllerTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    public function test_user_can_view_profile()
    {
        $user = $this->createUser();
        $headers = $this->getAuthHeaders($user);

        $response = $this->getJson('/api/profile', $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'id',
                    'name',
                    'email',
                    'role'
                ]
            ]);
    }

    public function test_user_can_update_profile()
    {
        $user = $this->createUser();
        $headers = $this->getAuthHeaders($user);

        $response = $this->putJson('/api/profile', [
            'name' => 'Updated Name',
            'phone' => '+9876543210',
        ], $headers);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Profile updated successfully'
            ]);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
            'phone' => '+9876543210',
        ]);
    }

    public function test_user_can_update_password()
    {
        $user = $this->createUser(['password' => Hash::make('oldpassword')]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->putJson('/api/profile/password', [
            'current_password' => 'oldpassword',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ], $headers);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Password updated successfully'
            ]);

        $user->refresh();
        $this->assertTrue(Hash::check('newpassword123', $user->password));
    }

    public function test_password_update_fails_with_wrong_current_password()
    {
        $user = $this->createUser(['password' => Hash::make('oldpassword')]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->putJson('/api/profile/password', [
            'current_password' => 'wrongpassword',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ], $headers);

        $response->assertStatus(422)
            ->assertJson([
                'status' => 'error',
                'message' => 'Current password is incorrect'
            ]);
    }
}