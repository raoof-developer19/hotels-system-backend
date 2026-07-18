<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Payment\StorePaymentRequest;
use App\Http\Requests\Payment\UpdatePaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Models\Payment;
use App\Services\Payment\CreatePaymentService;
use App\Services\Payment\UpdatePaymentService;
use App\Services\Payment\DeletePaymentService;
use App\Services\Payment\ProcessPaymentService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PaymentController extends ApiController
{
    use AuthorizesRequests;

    public function __construct(
        private CreatePaymentService $createPaymentService,
        private UpdatePaymentService $updatePaymentService,
        private DeletePaymentService $deletePaymentService,
        private ProcessPaymentService $processPaymentService
    ) {}

    public function index()
    {
        $tenantId = auth()->user()->tenant_id;
        $payments = Payment::where('tenant_id', $tenantId)
            ->with('booking')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return $this->success(
            PaymentResource::collection($payments),
            'Payments retrieved successfully'
        );
    }

    public function store(StorePaymentRequest $request)
    {
        $data = $request->validated();
        $data['tenant_id'] = auth()->user()->tenant_id;

        $payment = $this->createPaymentService->execute($data);

        return $this->success(
            new PaymentResource($payment),
            'Payment created successfully'
        );
    }

    public function show(Payment $payment)
    {
        if (auth()->user()->tenant_id !== $payment->tenant_id && auth()->user()->role !== 'super_admin') {
            return $this->forbidden();
        }

        return $this->success(
            new PaymentResource($payment->load('booking')),
            'Payment retrieved successfully'
        );
    }

    public function update(UpdatePaymentRequest $request, Payment $payment)
    {
        if (auth()->user()->tenant_id !== $payment->tenant_id && auth()->user()->role !== 'super_admin') {
            return $this->forbidden();
        }

        $payment = $this->updatePaymentService->execute($payment, $request->validated());

        return $this->success(
            new PaymentResource($payment),
            'Payment updated successfully'
        );
    }

    public function destroy(Payment $payment)
    {
        if (auth()->user()->tenant_id !== $payment->tenant_id && auth()->user()->role !== 'super_admin') {
            return $this->forbidden();
        }

        $this->deletePaymentService->execute($payment);

        return $this->success(null, 'Payment deleted successfully');
    }

    public function process(Payment $payment)
    {
        if (auth()->user()->tenant_id !== $payment->tenant_id && auth()->user()->role !== 'super_admin') {
            return $this->forbidden();
        }

        $payment = $this->processPaymentService->execute($payment);

        return $this->success(
            new PaymentResource($payment),
            'Payment processed successfully'
        );
    }

    public function bookingPayments($bookingId)
    {
        $tenantId = auth()->user()->tenant_id;
        $payments = Payment::where('tenant_id', $tenantId)
            ->where('booking_id', $bookingId)
            ->get();

        return $this->success(
            PaymentResource::collection($payments),
            'Booking payments retrieved successfully'
        );
    }
}