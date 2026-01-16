<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuotationToInvoiceTest extends TestCase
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

        // Create sufficient inventory
        $this->warehouse->inventory()->create([
            'product_id' => $this->product->id,
            'quantity' => 100,
            'reserved_quantity' => 0,
        ]);
    }

    /** @test */
    public function can_convert_quotation_to_invoice()
    {
        // Create quotation
        $quotation = Quotation::factory()->create([
            'customer_id' => $this->customer->id,
            'status' => 'approved',
            'total' => 1000.00,
        ]);

        $quotation->items()->create([
            'product_id' => $this->product->id,
            'quantity' => 10,
            'unit_price' => 100.00,
            'discount' => 0,
            'line_total' => 1000.00,
        ]);

        $response = $this->actingAs($this->user)->postJson("/api/quotations/{$quotation->id}/convert", [
            'warehouse_id' => $this->warehouse->id,
            'invoice_date' => now()->format('Y-m-d'),
            'due_date' => now()->addDays(30)->format('Y-m-d'),
        ]);

        $response->assertStatus(201);

        // Verify invoice was created
        $this->assertDatabaseHas('invoices', [
            'quotation_id' => $quotation->id,
            'customer_id' => $this->customer->id,
            'total' => 1000.00,
        ]);

        // Verify stock was deducted
        $this->assertDatabaseHas('inventory', [
            'product_id' => $this->product->id,
            'warehouse_id' => $this->warehouse->id,
            'quantity' => 90,
        ]);
    }

    /** @test */
    public function quotation_creation_does_not_affect_inventory()
    {
        $response = $this->actingAs($this->user)->postJson('/api/quotations', [
            'customer_id' => $this->customer->id,
            'quotation_date' => now()->format('Y-m-d'),
            'expiry_date' => now()->addDays(30)->format('Y-m-d'),
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'quantity' => 50,
                    'unit_price' => 100.00,
                    'discount' => 0,
                ],
            ],
        ]);

        $response->assertStatus(201);

        // Verify quotation created
        $this->assertDatabaseHas('quotations', [
            'customer_id' => $this->customer->id,
        ]);

        // Verify inventory unchanged
        $this->assertDatabaseHas('inventory', [
            'product_id' => $this->product->id,
            'quantity' => 100, // Still 100, no deduction
        ]);
    }
}
