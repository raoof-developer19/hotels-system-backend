<?php

namespace Tests\Unit\Enums;

use Tests\TestCase;
use App\Enums\TenantStatus;

class TenantStatusTest extends TestCase
{
    public function test_tenant_status_has_correct_values()
    {
        $this->assertEquals('pending', TenantStatus::PENDING->value);
        $this->assertEquals('active', TenantStatus::ACTIVE->value);
        $this->assertEquals('suspended', TenantStatus::SUSPENDED->value);
        $this->assertEquals('expired', TenantStatus::EXPIRED->value);
    }

    public function test_tenant_status_labels_are_correct()
    {
        $this->assertEquals('Pending', TenantStatus::PENDING->label());
        $this->assertEquals('Active', TenantStatus::ACTIVE->label());
        $this->assertEquals('Suspended', TenantStatus::SUSPENDED->label());
        $this->assertEquals('Expired', TenantStatus::EXPIRED->label());
    }

    public function test_tenant_status_colors_are_correct()
    {
        $this->assertEquals('yellow', TenantStatus::PENDING->color());
        $this->assertEquals('green', TenantStatus::ACTIVE->color());
        $this->assertEquals('red', TenantStatus::SUSPENDED->color());
        $this->assertEquals('gray', TenantStatus::EXPIRED->color());
    }

    public function test_tenant_status_from_string()
    {
        $this->assertEquals(TenantStatus::PENDING, TenantStatus::from('pending'));
        $this->assertEquals(TenantStatus::ACTIVE, TenantStatus::from('active'));
        $this->assertEquals(TenantStatus::SUSPENDED, TenantStatus::from('suspended'));
        $this->assertEquals(TenantStatus::EXPIRED, TenantStatus::from('expired'));
    }

    public function test_tenant_status_try_from_invalid_string()
    {
        $this->assertNull(TenantStatus::tryFrom('invalid_status'));
    }
}