<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\User;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_has_fillable_attributes()
    {
        $user = new User();
        $fillable = [
            'name',
            'email',
            'password',
            'tenant_id',
            'phone',
            'role',
            'is_active'
        ];

        $this->assertEquals($fillable, $user->getFillable());
    }

    public function test_user_has_hidden_attributes()
    {
        $user = new User();
        $hidden = ['password', 'remember_token'];

        $this->assertEquals($hidden, $user->getHidden());
    }

    public function test_user_has_casts()
    {
        $user = new User();
        $casts = [
            'id' => 'int',
            'is_active' => 'boolean',
        ];
        $this->assertEquals($casts, $user->getCasts());
    }
    public function test_user_has_tenant_relationship()
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);

        $this->assertInstanceOf(Tenant::class, $user->tenant);
        $this->assertEquals($tenant->id, $user->tenant->id);
    }

    public function test_user_can_be_created()
    {
        $tenant = Tenant::factory()->create();
        $data = [
            'name' => 'Test User',
            'email' => 'test@user.com',
            'password' => bcrypt('password123'),
            'tenant_id' => $tenant->id,
            'role' => 'admin',
            'is_active' => true,
        ];

        $user = User::create($data);

        $this->assertDatabaseHas('users', [
            'email' => 'test@user.com',
            'role' => 'admin'
        ]);
        $this->assertEquals('Test User', $user->name);
    }

    public function test_user_without_tenant_can_be_created()
    {
        $data = [
            'name' => 'Super Admin',
            'email' => 'super@admin.com',
            'password' => bcrypt('password123'),
            'role' => 'super_admin',
            'is_active' => true,
        ];

        $user = User::create($data);

        $this->assertDatabaseHas('users', [
            'email' => 'super@admin.com',
            'role' => 'super_admin'
        ]);
        $this->assertNull($user->tenant_id);
    }

    public function test_user_is_active_by_default()
    {
        $user = User::factory()->create();

        $this->assertTrue($user->is_active);
    }
}
