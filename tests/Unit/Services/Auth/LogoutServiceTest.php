<?php

namespace Tests\Unit\Services\Auth;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Services\Auth\LogoutService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

class LogoutServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private LogoutService $logoutService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->logoutService = app(LogoutService::class);
    }

    public function test_user_can_logout()
    {
        $user = $this->createUser();

        // Create token and set as current access token
        $token = $user->createToken('test-token');
        $user->withAccessToken($token->accessToken);

        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => $user->id,
        ]);

        $this->logoutService->execute($user);

        $this->assertDatabaseMissing('personal_access_tokens', [
            'tokenable_id' => $user->id,
        ]);
    }

    public function test_logout_does_nothing_if_no_token_exists()
    {
        $user = $this->createUser();

        $this->assertDatabaseMissing('personal_access_tokens', [
            'tokenable_id' => $user->id,
        ]);

        $this->logoutService->execute($user);

        $this->assertTrue(true);
    }
}