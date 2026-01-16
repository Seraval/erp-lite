<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku',
        'part_number',
        'brand',
        'name',
        'description',
        'unit_price',
        'unit_of_measure',
        'category',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    // Relationships
    public function inventory()
    {
        return $this->hasMany(Inventory::class);
    }

    public function quotationItems()
    {
        return $this->hasMany(QuotationItem::class);
    }

    public function invoiceItems()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function supplierDeliveryItems()
    {
        return $this->hasMany(SupplierDeliveryItem::class);
    }

    // Helper method
    public function getStockInWarehouse($warehouseId): int
    {
        return $this->inventory()
            ->where('warehouse_id', $warehouseId)
            ->value('quantity_on_hand') ?? 0;
    }
}
