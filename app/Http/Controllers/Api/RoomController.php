<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Room\StoreRoomRequest;
use App\Http\Requests\Room\UpdateRoomRequest;
use App\Http\Resources\RoomResource;
use App\Models\Room;
use App\Services\Room\CreateRoomService;
use App\Services\Room\UpdateRoomService;
use App\Services\Room\DeleteRoomService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class RoomController extends ApiController
{
    use AuthorizesRequests;

    public function __construct(
        private CreateRoomService $createRoomService,
        private UpdateRoomService $updateRoomService,
        private DeleteRoomService $deleteRoomService
    ) {}

    public function index()
    {
        $tenantId = auth()->user()->tenant_id;
        $rooms = Room::where('tenant_id', $tenantId)
            ->with(['hotel', 'roomType', 'amenities'])
            ->paginate(20);

        return $this->success(
            RoomResource::collection($rooms),
            'Rooms retrieved successfully'
        );
    }

    public function store(StoreRoomRequest $request)
    {
        $data = $request->validated();
        $data['tenant_id'] = auth()->user()->tenant_id;

        $room = $this->createRoomService->execute($data);

        return $this->success(
            new RoomResource($room),
            'Room created successfully'
        );
    }

    public function show(Room $room)
    {
        if (auth()->user()->tenant_id !== $room->tenant_id && auth()->user()->role !== 'super_admin') {
            return $this->forbidden();
        }

        return $this->success(
            new RoomResource($room->load(['hotel', 'roomType', 'amenities'])),
            'Room retrieved successfully'
        );
    }

    public function update(UpdateRoomRequest $request, Room $room)
    {
        if (auth()->user()->tenant_id !== $room->tenant_id && auth()->user()->role !== 'super_admin') {
            return $this->forbidden();
        }

        $room = $this->updateRoomService->execute($room, $request->validated());

        return $this->success(
            new RoomResource($room),
            'Room updated successfully'
        );
    }

    public function destroy(Room $room)
    {
        if (auth()->user()->tenant_id !== $room->tenant_id && auth()->user()->role !== 'super_admin') {
            return $this->forbidden();
        }

        $this->deleteRoomService->execute($room);

        return $this->success(null, 'Room deleted successfully');
    }

    public function available()
    {
        $tenantId = auth()->user()->tenant_id;
        $rooms = Room::where('tenant_id', $tenantId)
            ->where('is_available', true)
            ->where('is_clean', true)
            ->with(['hotel', 'roomType'])
            ->get();

        return $this->success(
            RoomResource::collection($rooms),
            'Available rooms retrieved successfully'
        );
    }
}