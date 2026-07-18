<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Receipt\StoreReceiptRequest;
use App\Http\Requests\Receipt\VerifyReceiptRequest;
use App\Http\Resources\ReceiptResource;
use App\Models\Receipt;
use App\Services\Receipt\CreateReceiptService;
use App\Services\Receipt\VerifyReceiptService;
use App\Services\Receipt\DeleteReceiptService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ReceiptController extends ApiController
{
    use AuthorizesRequests;

    public function __construct(
        private CreateReceiptService $createReceiptService,
        private VerifyReceiptService $verifyReceiptService,
        private DeleteReceiptService $deleteReceiptService
    ) {}

    public function index()
    {
        $tenantId = auth()->user()->tenant_id;

        if (auth()->user()->role === 'super_admin') {
            $receipts = Receipt::with(['tenant', 'subscription'])
                ->orderBy('created_at', 'desc')
                ->paginate(20);
        } else {
            $receipts = Receipt::where('tenant_id', $tenantId)
                ->with('subscription')
                ->orderBy('created_at', 'desc')
                ->paginate(20);
        }

        return $this->success(
            ReceiptResource::collection($receipts),
            'Receipts retrieved successfully'
        );
    }

    public function store(StoreReceiptRequest $request)
    {
        $data = $request->validated();
        $data['tenant_id'] = auth()->user()->tenant_id;

        $receipt = $this->createReceiptService->execute($data);

        return $this->success(
            new ReceiptResource($receipt),
            'Receipt uploaded successfully'
        );
    }

    public function show(Receipt $receipt)
    {
        if (auth()->user()->tenant_id !== $receipt->tenant_id && auth()->user()->role !== 'super_admin') {
            return $this->forbidden();
        }

        return $this->success(
            new ReceiptResource($receipt->load(['tenant', 'subscription'])),
            'Receipt retrieved successfully'
        );
    }

    public function verify(VerifyReceiptRequest $request, Receipt $receipt)
    {
        if (auth()->user()->role !== 'super_admin') {
            return $this->forbidden();
        }

        $receipt = $this->verifyReceiptService->execute($receipt, $request->validated());

        return $this->success(
            new ReceiptResource($receipt),
            'Receipt verified successfully'
        );
    }

    public function destroy(Receipt $receipt)
    {
        if (auth()->user()->tenant_id !== $receipt->tenant_id && auth()->user()->role !== 'super_admin') {
            return $this->forbidden();
        }

        $this->deleteReceiptService->execute($receipt);

        return $this->success(null, 'Receipt deleted successfully');
    }

    public function pending()
    {
        if (auth()->user()->role !== 'super_admin') {
            return $this->forbidden();
        }

        $receipts = Receipt::where('status', 'pending')
            ->with(['tenant', 'subscription'])
            ->orderBy('created_at', 'asc')
            ->get();

        return $this->success(
            ReceiptResource::collection($receipts),
            'Pending receipts retrieved successfully'
        );
    }
}