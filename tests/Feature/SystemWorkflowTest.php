<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\TransactionType;
use App\Models\User;
use App\Services\FeeCalculatorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SystemWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_is_admin_cancelled_distinguishes_historical_access_cancellations(): void
    {
        $accessCancelled = new Transaction([
            'is_cancelled' => true,
            'cancelled_at' => now(),
            'cancellation_code' => 'ACC-PUCHAL',
            'cancelled_by' => 'سیستەمی ئەکسس',
        ]);
        $this->assertFalse($accessCancelled->isAdminCancelled());

        $adminCancelled = new Transaction([
            'is_cancelled' => true,
            'cancelled_at' => now(),
            'cancellation_code' => 'CNCL-ABC123',
            'cancelled_by' => 'ئەدمین',
        ]);
        $this->assertTrue($adminCancelled->isAdminCancelled());

        $activeTx = new Transaction([
            'is_cancelled' => false,
            'cancelled_at' => null,
        ]);
        $this->assertFalse($activeTx->isAdminCancelled());
    }

    public function test_pledge_fee_calculator_charges_full_on_primary_and_tasdiq_only_on_additional(): void
    {
        TransactionType::create([
            'id' => 6,
            'name_kurdish' => 'بەڵێننامە',
            'name_english' => 'Pledge Form',
            'pay_1_year' => 0,
            'pay_2_year' => 0,
            'pay_3_year' => 0,
            'stamp_pay' => 4000,
            'form_pay' => 5000,
            'pledge_stamp_pay' => 4000,
            'pledge_tasdiq_pay' => 3000,
            'fine_pay' => 0,
            'inspection_pay' => 0,
            'bus_inspection_pay' => 0,
        ]);

        $primary = FeeCalculatorService::calculate(6, 1, false, null, null, false);
        $this->assertEquals(3000, $primary['pay_amount_years']);
        $this->assertEquals(4000, $primary['pay_stamp']);
        $this->assertEquals(5000, $primary['pay_form']);
        $this->assertEquals(12000, $primary['total_pay']);

        $guarantor = FeeCalculatorService::calculate(6, 1, false, null, null, true);
        $this->assertEquals(3000, $guarantor['pay_amount_years']);
        $this->assertEquals(0, $guarantor['pay_stamp']);
        $this->assertEquals(0, $guarantor['pay_form']);
        $this->assertEquals(3000, $guarantor['total_pay']);
    }

    public function test_accounting_66_excludes_unpaid_merges_same_receipt_and_zeros_cancelled_totals(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        TransactionType::create([
            'id' => 1,
            'name_kurdish' => 'دەرهێنانی دەفتەر',
            'name_english' => 'Booklet Issue',
            'pay_1_year' => 100000,
            'pay_2_year' => 120000,
            'pay_3_year' => 140000,
            'stamp_pay' => 4000,
            'form_pay' => 5000,
            'fine_pay' => 0,
            'inspection_pay' => 23000,
            'bus_inspection_pay' => 30000,
        ]);
        TransactionType::create([
            'id' => 6,
            'name_kurdish' => 'بەڵێننامە',
            'name_english' => 'Pledge Form',
            'pay_1_year' => 0,
            'pay_2_year' => 0,
            'pay_3_year' => 0,
            'stamp_pay' => 4000,
            'form_pay' => 5000,
            'pledge_stamp_pay' => 4000,
            'pledge_tasdiq_pay' => 3000,
            'fine_pay' => 0,
            'inspection_pay' => 0,
            'bus_inspection_pay' => 0,
        ]);

        // 1. Unpaid transaction (must NOT appear in Muhasaba 66)
        Transaction::create([
            'barcode' => '2612040001',
            'visitor_name' => 'Unpaid Citizen',
            'transaction_type_id' => 1,
            'transaction_date' => today(),
            'is_paid' => false,
            'total_pay' => 152000,
        ]);

        // 2. Paid-then-cancelled receipt #100 (appears in list, excluded from totals)
        Transaction::create([
            'barcode' => '2612040002',
            'visitor_name' => 'Cancelled Citizen',
            'transaction_type_id' => 1,
            'transaction_date' => today(),
            'paid_at' => now(),
            'is_paid' => true,
            'receipt_37a_number' => '100',
            'pay_amount_years' => 120000,
            'pay_inspection' => 23000,
            'pay_stamp' => 4000,
            'pay_form' => 5000,
            'total_pay' => 152000,
            'is_cancelled' => true,
            'cancelled_at' => now(),
            'cancellation_code' => 'CNCL-111111',
            'cancellation_reason' => 'پارەی پێنەبوو',
        ]);

        // 3. Two pledges sharing receipt #101 (must merge into 1 row totaling 15,000)
        Transaction::create([
            'barcode' => '2612040003',
            'visitor_name' => 'Pledge Citizen',
            'transaction_type_id' => 6,
            'transaction_date' => today(),
            'paid_at' => now(),
            'is_paid' => true,
            'receipt_37a_number' => '101',
            'pay_amount_years' => 3000,
            'pay_stamp' => 4000,
            'pay_form' => 5000,
            'total_pay' => 12000,
        ]);
        Transaction::create([
            'barcode' => '2612040004',
            'visitor_name' => 'Pledge Citizen',
            'transaction_type_id' => 6,
            'transaction_date' => today(),
            'paid_at' => now(),
            'is_paid' => true,
            'receipt_37a_number' => '101',
            'pay_amount_years' => 3000,
            'pay_stamp' => 0,
            'pay_form' => 0,
            'total_pay' => 3000,
        ]);

        $response = $this->actingAs($admin)->get(route('reports.accounting_66', ['preset' => 'today']));
        $response->assertStatus(200);
        $response->assertViewHas('totalReceiptsCount', 2);
        $response->assertViewHas('paidCount', 1);
        $response->assertViewHas('cancelledCount', 1);
        $response->assertViewHas('grandTotal', 15000.0);

        // Single-number search without date
        $singleResp = $this->actingAs($admin)->get(route('reports.accounting_66', [
            'single_number' => '101',
            'ignore_date' => 1,
        ]));
        $singleResp->assertStatus(200);
        $singleResp->assertViewHas('totalReceiptsCount', 1);
        $singleResp->assertViewHas('grandTotal', 15000.0);
    }
}
