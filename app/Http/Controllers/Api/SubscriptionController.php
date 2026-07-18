<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Subscription\StoreSubscriptionRequest;
use App\Http\Requests\Subscription\UpdateSubscriptionRequest;
use App\Http\Resources\SubscriptionResource;
use App\Models\Subscription;
use App\Services\Subscription\CreateSubscriptionService;
use App\Services\Subscription\UpdateSubscriptionService;
use App\Services\Subscription\DeleteSubscriptionService;
use App\Services\Subscription\RenewSubscriptionService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class SubscriptionController extends ApiController
{
    use AuthorizesRequests;

    public function __construct(
        private CreateSubscriptionService $createSubscriptionService,
        private UpdateSubscriptionService $updateSubscriptionService,
        private DeleteSubscriptionService $deleteSubscriptionService,
        private RenewSubscriptionService $renewSubscriptionService
    ) {}

    public function index()
    {
        $tenantId = auth()->user()->tenant_id;

        if (auth()->user()->role === 'super_admin') {
            $subscriptions = Subscription::with('tenant')
                ->orderBy('created_at', 'desc')
                ->paginate(20);
        } else {
            $subscriptions = Subscription::where('tenant_id', $tenantId)
                ->with('tenant')
                ->orderBy('created_at', 'desc')
                ->paginate(20);
        }

        return $this->success(
            SubscriptionResource::collection($subscriptions),
            'Subscriptions retrieved successfully'
        );
    }

    public function store(StoreSubscriptionRequest $request)
    {
        $data = $request->validated();
        $data['tenant_id'] = $request->tenant_id;

        $subscription = $this->createSubscriptionService->execute($data);

        return $this->success(
            new SubscriptionResource($subscription),
            'Subscription created successfully'
        );
    }

    public function show(Subscription $subscription)
    {
        if (auth()->user()->tenant_id !== $subscription->tenant_id && auth()->user()->role !== 'super_admin') {
            return $this->forbidden();
        }

        return $this->success(
            new SubscriptionResource($subscription->load(['tenant', 'receipts'])),
            'Subscription retrieved successfully'
        );
    }

    public function update(UpdateSubscriptionRequest $request, Subscription $subscription)
    {
        if (auth()->user()->role !== 'super_admin') {
            return $this->forbidden();
        }

        $subscription = $this->updateSubscriptionService->execute($subscription, $request->validated());

        return $this->success(
            new SubscriptionResource($subscription),
            'Subscription updated successfully'
        );
    }

    public function destroy(Subscription $subscription)
    {
        if (auth()->user()->role !== 'super_admin') {
            return $this->forbidden();
        }

        $this->deleteSubscriptionService->execute($subscription);

        return $this->success(null, 'Subscription deleted successfully');
    }

    public function renew(Subscription $subscription)
    {
        if (auth()->user()->role !== 'super_admin') {
            return $this->forbidden();
        }

        $subscription = $this->renewSubscriptionService->execute($subscription);

        return $this->success(
            new SubscriptionResource($subscription),
            'Subscription renewed successfully'
        );
    }

    public function active()
    {
        $tenantId = auth()->user()->tenant_id;

        $subscription = Subscription::where('tenant_id', $tenantId)
            ->where('status', 'active')
            ->latest()
            ->first();

        if (!$subscription) {
            return $this->error('No active subscription found', 404);
        }

        return $this->success(
            new SubscriptionResource($subscription),
            'Active subscription retrieved successfully'
        );
    }
}