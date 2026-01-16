<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Customer $customer;
    private Warehouse $warehouse;
    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->customer = Customer::factory()->create();
        $this->warehouse = Warehouse::factory()->create();
        $this->product = Product::factory()->create(['price' => 100.00]);

        // Create inventory
        $this->warehouse->inventory()->create([
            'product_id' => $this->product->id,
            'quantity' => 100,
            'reserved_quantity' => 0,
        ]);
    }

    /** @test */
    public function can_create_invoice_with_sufficient_stock()
    {
        $response = $this->actingAs($this->user)->postJson('/api/invoices', [
            'customer_id' => $this->customer->id,
            'warehouse_id' => $this->warehouse->id,
            'invoice_date' => now()->format('Y-m-d'),
            'due_date' => now()->addDays(30)->format('Y-m-d'),
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'quantity' => 10,
                    'unit_price' => 100.00,
                    'discount' => 0,
                ],
            ],
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('invoices', [
            'customer_id' => $this->customer->id,
            'total' => 1000.00,
            'balance' => 1000.00,
        ]);

        // Verify stock was deducted
        $this->assertDatabaseHas('inventory', [
            'product_id' => $this->product->id,
            'warehouse_id' => $this->warehouse->id,
            'quantity' => 90, // 100 - 10
        ]);
    }

    /** @test */
    public function cannot_create_invoice_with_insufficient_stock()
    {
        $response = $this->actingAs($this->user)->postJson('/api/invoices', [
            'customer_id' => $this->customer->id,
            'warehouse_id' => $this->warehouse->id,
            'invoice_date' => now()->format('Y-m-d'),
            'due_date' => now()->addDays(30)->format('Y-m-d'),
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'quantity' => 150, // More than available (100)
                    'unit_price' => 100.00,
                    'discount' => 0,
                ],
            ],
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
        ]);

        // Verify no invoice was created
        $this->assertDatabaseCount('invoices', 0);

        // Verify stock unchanged
        $this->assertDatabaseHas('inventory', [
            'product_id' => $this->product->id,
            'quantity' => 100,
        ]);
    }

    /** @test */
    public function cannot_delete_invoice_with_payments()
    {
        // Create invoice
        $invoice = Invoice::factory()->create([
            'customer_id' => $this->customer->id,
            'warehouse_id' => $this->warehouse->id,
            'total' => 1000.00,
            'balance' => 500.00,
            'paid_amount' => 500.00,
        ]);

        // Create payment
        $invoice->payments()->create([
            'customer_id' => $this->customer->id,
            'amount' => 500.00,
            'payment_date' => now(),
            'payment_method' => 'cash',
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->deleteJson("/api/invoices/{$invoice->id}");

        $response->assertStatus(422);
        $response->assertJsonFragment(['message' => 'Cannot delete invoice']);

        // Verify invoice still exists
        $this->assertDatabaseHas('invoices', ['id' => $invoice->id]);
    }

    /** @test */
    public function payment_updates_invoice_balance()
    {
        $invoice = Invoice::factory()->create([
            'customer_id' => $this->customer->id,
            'warehouse_id' => $this->warehouse->id,
            'total' => 1000.00,
            'balance' => 1000.00,
            'paid_amount' => 0,
        ]);

        $response = $this->actingAs($this->user)->postJson('/api/payments', [
            'invoice_id' => $invoice->id,
            'amount' => 500.00,
            'payment_date' => now()->format('Y-m-d'),
            'payment_method' => 'bank_transfer',
            'reference' => 'PAY-001',
        ]);

        $response->assertStatus(201);

        $invoice->refresh();
        $this->assertEquals(500.00, $invoice->paid_amount);
        $this->assertEquals(500.00, $invoice->balance);
    }

    /** @test */
    public function cannot_overpay_invoice()
    {
        $invoice = Invoice::factory()->create([
            'customer_id' => $this->customer->id,
            'warehouse_id' => $this->warehouse->id,
            'total' => 1000.00,
            'balance' => 1000.00,
        ]);

        $response = $this->actingAs($this->user)->postJson('/api/payments', [
            'invoice_id' => $invoice->id,
            'amount' => 1500.00, // More than balance
            'payment_date' => now()->format('Y-m-d'),
            'payment_method' => 'cash',
        ]);

        $response->assertStatus(422);

        // Verify no payment was created
        $this->assertDatabaseCount('payments', 0);

        // Verify invoice unchanged
        $invoice->refresh();
        $this->assertEquals(1000.00, $invoice->balance);
    }

    /** @test */
    public function audit_trail_logs_invoice_creation()
    {
        $this->actingAs($this->user)->postJson('/api/invoices', [
            'customer_id' => $this->customer->id,
            'warehouse_id' => $this->warehouse->id,
            'invoice_date' => now()->format('Y-m-d'),
            'due_date' => now()->addDays(30)->format('Y-m-d'),
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'quantity' => 10,
                    'unit_price' => 100.00,
                    'discount' => 0,
                ],
            ],
        ]);

        $this->assertDatabaseHas('audit_trails', [
            'auditable_type' => Invoice::class,
            'action' => 'created',
            'user_id' => $this->user->id,
        ]);
    }
}
