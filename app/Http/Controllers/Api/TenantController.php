<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Tenant\StoreTenantRequest;
use App\Http\Requests\Tenant\UpdateTenantRequest;
use App\Http\Resources\TenantResource;
use App\Models\Tenant;
use App\Services\Tenant\CreateTenantService;
use App\Services\Tenant\UpdateTenantService;
use App\Services\Tenant\DeleteTenantService;

class TenantController extends ApiController
{
    public function __construct(
        private CreateTenantService $createTenantService,
        private UpdateTenantService $updateTenantService,
        private DeleteTenantService $deleteTenantService
    ) {}

    public function index()
    {
        $tenants = Tenant::with(['hotel', 'users'])->paginate(20);

        return $this->success(
            TenantResource::collection($tenants),
            'Tenants retrieved successfully'
        );
    }

    public function store(StoreTenantRequest $request)
    {
        $tenant = $this->createTenantService->execute($request->validated());

        return $this->success(
            new TenantResource($tenant),
            'Tenant created successfully'
        );
    }

    public function show(Tenant $tenant)
    {
        return $this->success(
            new TenantResource($tenant->load(['hotel', 'users', 'subscriptions'])),
            'Tenant retrieved successfully'
        );
    }

    public function update(UpdateTenantRequest $request, Tenant $tenant)
    {
        $tenant = $this->updateTenantService->execute($tenant, $request->validated());

        return $this->success(
            new TenantResource($tenant),
            'Tenant updated successfully'
        );
    }

    public function destroy(Tenant $tenant)
    {
        $this->deleteTenantService->execute($tenant);

        return $this->success(null, 'Tenant deleted successfully');
    }
}