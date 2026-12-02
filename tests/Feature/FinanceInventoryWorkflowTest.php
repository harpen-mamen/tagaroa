<?php

namespace Tests\Feature;

use App\Models\FinanceCategory;
use App\Models\InventoryCategory;
use App\Models\InventoryItem;
use App\Models\User;
use App\Services\Finance\FinanceWorkflow;
use App\Services\Inventory\InventoryWorkflow;
use Database\Seeders\RbacSeeder;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FinanceInventoryWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_finance_approval_separates_recorder_and_approver(): void
    {
        $this->seed(RbacSeeder::class);
        $recorder = User::factory()->create(['is_admin' => true, 'role' => 'super_admin']);
        $approver = User::factory()->create(['is_admin' => true, 'role' => 'super_admin']);
        $category = FinanceCategory::create(['name' => 'Operasional Uji', 'type' => 'expense']);
        $workflow = app(FinanceWorkflow::class);
        $transaction = $workflow->record([
            'reference' => 'TRX-001',
            'finance_category_id' => $category->id,
            'type' => 'expense',
            'transaction_date' => '2026-11-12',
            'amount' => 150000,
            'description' => 'Pembelian alat tulis uji',
        ], $recorder->id);
        $workflow->submit($transaction, $recorder->id);

        try {
            $workflow->decide($transaction->refresh(), $recorder->id, 'approved');
            $this->fail('Pencatat tidak boleh menjadi approver transaksi yang sama.');
        } catch (AuthorizationException) {
            $this->assertTrue(true);
        }

        $workflow->decide($transaction->refresh(), $approver->id, 'approved');
        $this->assertSame('approved', $transaction->refresh()->status);
        $this->assertDatabaseHas('audit_logs', ['action' => 'finance.transaction.created', 'user_id' => $recorder->id]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'finance.transaction.submitted', 'user_id' => $recorder->id]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'finance.transaction.approved', 'user_id' => $approver->id]);
    }

    public function test_inventory_loan_lifecycle_updates_item_state(): void
    {
        $this->seed(RbacSeeder::class);
        $borrower = User::factory()->create(['is_admin' => true, 'role' => 'super_admin']);
        $approver = User::factory()->create(['is_admin' => true, 'role' => 'super_admin']);
        $category = InventoryCategory::create(['name' => 'Perangkat Uji']);
        $item = InventoryItem::create([
            'inventory_code' => 'INV-001',
            'inventory_category_id' => $category->id,
            'name' => 'Kamera Uji',
            'condition' => 'good',
            'status' => 'available',
        ]);
        $workflow = app(InventoryWorkflow::class);
        $loan = $workflow->requestLoan([
            'reference' => 'LOAN-001',
            'due_at' => now()->addDay(),
            'purpose' => 'Liputan uji',
        ], [$item->id], $borrower->id);
        $workflow->approveLoan($loan, $approver->id);
        $this->assertSame('on_loan', $item->refresh()->status);
        $workflow->returnLoan($loan->refresh(), $approver->id, [$item->id => 'good']);
        $this->assertSame('available', $item->refresh()->status);
        $this->assertSame('returned', $loan->refresh()->status);
        $this->assertDatabaseHas('audit_logs', ['action' => 'inventory.loan.requested', 'user_id' => $borrower->id]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'inventory.loan.approved', 'user_id' => $approver->id]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'inventory.loan.returned', 'user_id' => $approver->id]);
    }

    public function test_finance_attachment_is_only_downloadable_with_finance_permission(): void
    {
        $this->seed(RbacSeeder::class);
        Storage::fake('private');
        $owner = User::factory()->create(['is_admin' => true, 'role' => 'super_admin']);
        $category = FinanceCategory::create(['name' => 'Bukti Uji', 'type' => 'expense']);
        $transaction = app(FinanceWorkflow::class)->record([
            'reference' => 'TRX-ATT-001',
            'finance_category_id' => $category->id,
            'type' => 'expense',
            'transaction_date' => '2026-11-12',
            'amount' => 50000,
            'description' => 'Transaksi dengan bukti uji',
        ], $owner->id);
        Storage::disk('private')->put('finance/attachments/bukti.pdf', 'isi bukti');
        $attachment = $transaction->attachments()->create([
            'disk' => 'private',
            'path' => 'finance/attachments/bukti.pdf',
            'original_name' => 'bukti.pdf',
            'mime_type' => 'application/pdf',
            'size' => 9,
        ]);

        $this->actingAs($owner)
            ->get(route('finance.attachments.download', [$transaction, $attachment]))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $unauthorized = User::factory()->create(['is_admin' => true, 'role' => 'rubric_admin']);
        $this->actingAs($unauthorized)
            ->get(route('finance.attachments.download', [$transaction, $attachment]))
            ->assertForbidden();
    }
}
