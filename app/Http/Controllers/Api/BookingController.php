<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Booking\StoreBookingRequest;
use App\Http\Requests\Booking\UpdateBookingRequest;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Services\Booking\CreateBookingService;
use App\Services\Booking\UpdateBookingService;
use App\Services\Booking\CancelBookingService;
use App\Services\Booking\CheckInService;
use App\Services\Booking\CheckOutService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class BookingController extends ApiController
{
    use AuthorizesRequests;

    public function __construct(
        private CreateBookingService $createBookingService,
        private UpdateBookingService $updateBookingService,
        private CancelBookingService $cancelBookingService,
        private CheckInService $checkInService,
        private CheckOutService $checkOutService
    ) {}

    public function index()
    {
        $tenantId = auth()->user()->tenant_id;
        $bookings = Booking::where('tenant_id', $tenantId)
            ->with(['guest', 'hotel', 'bookingRooms.room', 'payments'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return $this->success(
            BookingResource::collection($bookings),
            'Bookings retrieved successfully'
        );
    }

    public function store(StoreBookingRequest $request)
    {
        $data = $request->validated();
        $data['tenant_id'] = auth()->user()->tenant_id;

        $booking = $this->createBookingService->execute($data);

        return $this->success(
            new BookingResource($booking),
            'Booking created successfully'
        );
    }

    public function show(Booking $booking)
    {
        if (auth()->user()->tenant_id !== $booking->tenant_id && auth()->user()->role !== 'super_admin') {
            return $this->forbidden();
        }

        return $this->success(
            new BookingResource($booking->load(['guest', 'hotel', 'bookingRooms.room', 'payments'])),
            'Booking retrieved successfully'
        );
    }

    public function update(UpdateBookingRequest $request, Booking $booking)
    {
        if (auth()->user()->tenant_id !== $booking->tenant_id && auth()->user()->role !== 'super_admin') {
            return $this->forbidden();
        }

        $booking = $this->updateBookingService->execute($booking, $request->validated());

        return $this->success(
            new BookingResource($booking),
            'Booking updated successfully'
        );
    }

    public function cancel(Booking $booking)
    {
        if (auth()->user()->tenant_id !== $booking->tenant_id && auth()->user()->role !== 'super_admin') {
            return $this->forbidden();
        }

        $booking = $this->cancelBookingService->execute($booking);

        return $this->success(
            new BookingResource($booking),
            'Booking cancelled successfully'
        );
    }

    public function checkIn(Booking $booking)
    {
        if (auth()->user()->tenant_id !== $booking->tenant_id && auth()->user()->role !== 'super_admin') {
            return $this->forbidden();
        }

        $booking = $this->checkInService->execute($booking);

        return $this->success(
            new BookingResource($booking),
            'Guest checked in successfully'
        );
    }

    public function checkOut(Booking $booking)
    {
        if (auth()->user()->tenant_id !== $booking->tenant_id && auth()->user()->role !== 'super_admin') {
            return $this->forbidden();
        }

        $booking = $this->checkOutService->execute($booking);

        return $this->success(
            new BookingResource($booking),
            'Guest checked out successfully'
        );
    }

    public function today()
    {
        $tenantId = auth()->user()->tenant_id;
        $today = now()->toDateString();

        $bookings = Booking::where('tenant_id', $tenantId)
            ->where(function($q) use ($today) {
                $q->where('check_in_date', $today)
                  ->orWhere('check_out_date', $today);
            })
            ->with(['guest', 'hotel', 'bookingRooms.room'])
            ->get();

        return $this->success(
            BookingResource::collection($bookings),
            'Today\'s bookings retrieved successfully'
        );
    }
}