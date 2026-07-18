<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\RoomType\StoreRoomTypeRequest;
use App\Http\Requests\RoomType\UpdateRoomTypeRequest;
use App\Http\Resources\RoomTypeResource;
use App\Models\RoomType;
use App\Services\RoomType\CreateRoomTypeService;
use App\Services\RoomType\UpdateRoomTypeService;
use App\Services\RoomType\DeleteRoomTypeService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class RoomTypeController extends ApiController
{
    use AuthorizesRequests;

    public function __construct(
        private CreateRoomTypeService $createRoomTypeService,
        private UpdateRoomTypeService $updateRoomTypeService,
        private DeleteRoomTypeService $deleteRoomTypeService
    ) {}

    public function index()
    {
        $tenantId = auth()->user()->tenant_id;
        $roomTypes = RoomType::where('tenant_id', $tenantId)
            ->withCount('rooms')
            ->paginate(20);

        return $this->success(
            RoomTypeResource::collection($roomTypes),
            'Room types retrieved successfully'
        );
    }

    public function store(StoreRoomTypeRequest $request)
    {
        $data = $request->validated();
        $data['tenant_id'] = auth()->user()->tenant_id;

        $roomType = $this->createRoomTypeService->execute($data);

        return $this->success(
            new RoomTypeResource($roomType),
            'Room type created successfully'
        );
    }

    public function show(RoomType $roomType)
    {
        if (auth()->user()->tenant_id !== $roomType->tenant_id && auth()->user()->role !== 'super_admin') {
            return $this->forbidden();
        }

        return $this->success(
            new RoomTypeResource($roomType->load('rooms')->loadCount('rooms')),
            'Room type retrieved successfully'
        );
    }

    public function update(UpdateRoomTypeRequest $request, RoomType $roomType)
    {
        if (auth()->user()->tenant_id !== $roomType->tenant_id && auth()->user()->role !== 'super_admin') {
            return $this->forbidden();
        }

        $roomType = $this->updateRoomTypeService->execute($roomType, $request->validated());

        return $this->success(
            new RoomTypeResource($roomType),
            'Room type updated successfully'
        );
    }

    public function destroy(RoomType $roomType)
    {
        if (auth()->user()->tenant_id !== $roomType->tenant_id && auth()->user()->role !== 'super_admin') {
            return $this->forbidden();
        }

        $this->deleteRoomTypeService->execute($roomType);

        return $this->success(null, 'Room type deleted successfully');
    }
}
