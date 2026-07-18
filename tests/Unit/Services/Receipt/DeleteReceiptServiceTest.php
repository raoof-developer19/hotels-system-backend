<?php

namespace Tests\Unit\Services\Receipt;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\Subscription;
use App\Models\Receipt;
use App\Services\Receipt\DeleteReceiptService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class DeleteReceiptServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private DeleteReceiptService $service;
    private Tenant $tenant;
    private Subscription $subscription;
    private Receipt $receipt;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(DeleteReceiptService::class);
        $this->tenant = Tenant::factory()->create();
        $this->subscription = Subscription::factory()->create(['tenant_id' => $this->tenant->id]);

        Storage::fake('public');
        $file = UploadedFile::fake()->create('receipt.pdf', 100);
        $path = $file->store('receipts', 'public');

        $this->receipt = Receipt::factory()->create([
            'tenant_id' => $this->tenant->id,
            'subscription_id' => $this->subscription->id,
            'payment_proof_path' => $path,
        ]);
    }

    public function test_can_delete_receipt()
    {
        $result = $this->service->execute($this->receipt);

        $this->assertTrue($result);
        $this->assertDatabaseMissing('receipts', [
            'id' => $this->receipt->id,
        ]);
    }

    public function test_deletes_payment_proof_file_when_deleting_receipt()
    {
        $path = $this->receipt->payment_proof_path;

        Storage::disk('public')->assertExists($path);

        $this->service->execute($this->receipt);

        Storage::disk('public')->assertMissing($path);
    }
}