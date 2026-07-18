<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Hotel\StoreHotelRequest;
use App\Http\Requests\Hotel\UpdateHotelRequest;
use App\Http\Resources\HotelResource;
use App\Models\Hotel;
use App\Services\Hotel\CreateHotelService;
use App\Services\Hotel\UpdateHotelService;
use App\Services\Hotel\DeleteHotelService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class HotelController extends ApiController
{
    use AuthorizesRequests;

    public function __construct(
        private CreateHotelService $createHotelService,
        private UpdateHotelService $updateHotelService,
        private DeleteHotelService $deleteHotelService
    ) {}

    public function index()
    {
        $tenantId = auth()->user()->tenant_id;
        $hotels = Hotel::where('tenant_id', $tenantId)
            ->with(['rooms', 'rooms.roomType'])
            ->paginate(20);

        return $this->success(
            HotelResource::collection($hotels),
            'Hotels retrieved successfully'
        );
    }

    public function store(StoreHotelRequest $request)
    {
        $data = $request->validated();
        $data['tenant_id'] = auth()->user()->tenant_id;

        $hotel = $this->createHotelService->execute($data);

        return $this->success(
            new HotelResource($hotel),
            'Hotel created successfully'
        );
    }

    public function show(Hotel $hotel)
    {
        if (auth()->user()->tenant_id !== $hotel->tenant_id && auth()->user()->role !== 'super_admin') {
            return $this->forbidden();
        }

        return $this->success(
            new HotelResource($hotel->load(['rooms', 'rooms.roomType', 'rooms.amenities'])),
            'Hotel retrieved successfully'
        );
    }

    public function update(UpdateHotelRequest $request, Hotel $hotel)
    {
        if (auth()->user()->tenant_id !== $hotel->tenant_id && auth()->user()->role !== 'super_admin') {
            return $this->forbidden();
        }

        $hotel = $this->updateHotelService->execute($hotel, $request->validated());

        return $this->success(
            new HotelResource($hotel),
            'Hotel updated successfully'
        );
    }

    public function destroy(Hotel $hotel)
    {
        if (auth()->user()->role !== 'super_admin') {
            return $this->forbidden();
        }

        $this->deleteHotelService->execute($hotel);

        return $this->success(null, 'Hotel deleted successfully');
    }
}