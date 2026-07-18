<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        \App\Models\Hotel::class => \App\Policies\HotelPolicy::class,
        \App\Models\Room::class => \App\Policies\RoomPolicy::class,
        \App\Models\RoomType::class => \App\Policies\RoomTypePolicy::class,
        \App\Models\Guest::class => \App\Policies\GuestPolicy::class,
        \App\Models\Booking::class => \App\Policies\BookingPolicy::class,
        \App\Models\Payment::class => \App\Policies\PaymentPolicy::class,
        \App\Models\Receipt::class => \App\Policies\ReceiptPolicy::class,
        \App\Models\Subscription::class => \App\Policies\SubscriptionPolicy::class,
        \App\Models\Tenant::class => \App\Policies\TenantPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        Gate::define('super_admin', function ($user) {
            return $user->role === 'super_admin';
        });
    }
}