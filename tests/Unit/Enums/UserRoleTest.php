<?php

namespace Tests\Unit\Enums;

use Tests\TestCase;
use App\Enums\UserRole;

class UserRoleTest extends TestCase
{
    public function test_user_role_has_correct_values()
    {
        $this->assertEquals('super_admin', UserRole::SUPER_ADMIN->value);
        $this->assertEquals('admin', UserRole::ADMIN->value);
        $this->assertEquals('manager', UserRole::MANAGER->value);
        $this->assertEquals('receptionist', UserRole::RECEPTIONIST->value);
        $this->assertEquals('guest', UserRole::GUEST->value);
    }

    public function test_user_role_labels_are_correct()
    {
        $this->assertEquals('Super Admin', UserRole::SUPER_ADMIN->label());
        $this->assertEquals('Admin', UserRole::ADMIN->label());
        $this->assertEquals('Manager', UserRole::MANAGER->label());
        $this->assertEquals('Receptionist', UserRole::RECEPTIONIST->label());
        $this->assertEquals('Guest', UserRole::GUEST->label());
    }

    public function test_super_admin_has_all_permissions()
    {
        $permissions = UserRole::SUPER_ADMIN->permissions();
        $this->assertContains('*', $permissions);
    }

    public function test_admin_has_correct_permissions()
    {
        $permissions = UserRole::ADMIN->permissions();
        $this->assertContains('view_dashboard', $permissions);
        $this->assertContains('manage_hotels', $permissions);
        $this->assertContains('manage_rooms', $permissions);
        $this->assertContains('manage_bookings', $permissions);
        $this->assertContains('manage_guests', $permissions);
        $this->assertContains('manage_users', $permissions);
        $this->assertContains('manage_reports', $permissions);
    }

    public function test_manager_has_correct_permissions()
    {
        $permissions = UserRole::MANAGER->permissions();
        $this->assertContains('view_dashboard', $permissions);
        $this->assertContains('manage_rooms', $permissions);
        $this->assertContains('manage_bookings', $permissions);
        $this->assertContains('manage_guests', $permissions);
        $this->assertContains('view_reports', $permissions);
        $this->assertNotContains('manage_users', $permissions);
        $this->assertNotContains('manage_hotels', $permissions);
    }

    public function test_receptionist_has_correct_permissions()
    {
        $permissions = UserRole::RECEPTIONIST->permissions();
        $this->assertContains('view_dashboard', $permissions);
        $this->assertContains('create_bookings', $permissions);
        $this->assertContains('edit_bookings', $permissions);
        $this->assertContains('check_in_out', $permissions);
        $this->assertContains('manage_guests', $permissions);
        $this->assertNotContains('manage_rooms', $permissions);
        $this->assertNotContains('view_reports', $permissions);
    }

    public function test_guest_has_correct_permissions()
    {
        $permissions = UserRole::GUEST->permissions();
        $this->assertContains('view_profile', $permissions);
        $this->assertContains('edit_profile', $permissions);
        $this->assertContains('view_bookings', $permissions);
        $this->assertNotContains('view_dashboard', $permissions);
        $this->assertNotContains('create_bookings', $permissions);
    }

    public function test_user_role_is_admin()
    {
        $this->assertTrue(UserRole::SUPER_ADMIN->isAdmin());
        $this->assertTrue(UserRole::ADMIN->isAdmin());
        $this->assertFalse(UserRole::MANAGER->isAdmin());
        $this->assertFalse(UserRole::RECEPTIONIST->isAdmin());
        $this->assertFalse(UserRole::GUEST->isAdmin());
    }

    public function test_user_role_is_staff()
    {
        $this->assertTrue(UserRole::ADMIN->isStaff());
        $this->assertTrue(UserRole::MANAGER->isStaff());
        $this->assertTrue(UserRole::RECEPTIONIST->isStaff());
        $this->assertFalse(UserRole::SUPER_ADMIN->isStaff());
        $this->assertFalse(UserRole::GUEST->isStaff());
    }

    public function test_user_role_from_string()
    {
        $this->assertEquals(UserRole::SUPER_ADMIN, UserRole::from('super_admin'));
        $this->assertEquals(UserRole::ADMIN, UserRole::from('admin'));
        $this->assertEquals(UserRole::MANAGER, UserRole::from('manager'));
        $this->assertEquals(UserRole::RECEPTIONIST, UserRole::from('receptionist'));
        $this->assertEquals(UserRole::GUEST, UserRole::from('guest'));
    }

    public function test_user_role_try_from_invalid_string()
    {
        $this->assertNull(UserRole::tryFrom('invalid_role'));
    }
}