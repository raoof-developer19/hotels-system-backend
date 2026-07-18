<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Guest\StoreGuestRequest;
use App\Http\Requests\Guest\UpdateGuestRequest;
use App\Http\Resources\GuestResource;
use App\Models\Guest;
use App\Services\Guest\CreateGuestService;
use App\Services\Guest\UpdateGuestService;
use App\Services\Guest\DeleteGuestService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class GuestController extends ApiController
{
    use AuthorizesRequests;

    public function __construct(
        private CreateGuestService $createGuestService,
        private UpdateGuestService $updateGuestService,
        private DeleteGuestService $deleteGuestService
    ) {}

    public function index()
    {
        $tenantId = auth()->user()->tenant_id;
        $guests = Guest::where('tenant_id', $tenantId)
            ->withCount('bookings')
            ->paginate(20);

        return $this->success(
            GuestResource::collection($guests),
            'Guests retrieved successfully'
        );
    }

    public function store(StoreGuestRequest $request)
    {
        $data = $request->validated();
        $data['tenant_id'] = auth()->user()->tenant_id;

        $guest = $this->createGuestService->execute($data);

        return $this->success(
            new GuestResource($guest),
            'Guest created successfully'
        );
    }

    public function show(Guest $guest)
    {
        if (auth()->user()->tenant_id !== $guest->tenant_id && auth()->user()->role !== 'super_admin') {
            return $this->forbidden();
        }

        return $this->success(
            new GuestResource($guest->load(['bookings', 'bookings.hotel'])),
            'Guest retrieved successfully'
        );
    }

    public function update(UpdateGuestRequest $request, Guest $guest)
    {
        if (auth()->user()->tenant_id !== $guest->tenant_id && auth()->user()->role !== 'super_admin') {
            return $this->forbidden();
        }

        $guest = $this->updateGuestService->execute($guest, $request->validated());

        return $this->success(
            new GuestResource($guest),
            'Guest updated successfully'
        );
    }

    public function destroy(Guest $guest)
    {
        if (auth()->user()->tenant_id !== $guest->tenant_id && auth()->user()->role !== 'super_admin') {
            return $this->forbidden();
        }

        $this->deleteGuestService->execute($guest);

        return $this->success(null, 'Guest deleted successfully');
    }

    public function search($query)
    {
        $tenantId = auth()->user()->tenant_id;
        $guests = Guest::where('tenant_id', $tenantId)
            ->where(function($q) use ($query) {
                $q->where('first_name', 'LIKE', "%{$query}%")
                  ->orWhere('last_name', 'LIKE', "%{$query}%")
                  ->orWhere('email', 'LIKE', "%{$query}%")
                  ->orWhere('phone', 'LIKE', "%{$query}%");
            })
            ->limit(10)
            ->get();

        return $this->success(
            GuestResource::collection($guests),
            'Guests found successfully'
        );
    }
}