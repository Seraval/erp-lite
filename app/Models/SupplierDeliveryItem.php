<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupplierDeliveryItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'delivery_id',
        'product_id',
        'quantity',
        'unit_cost',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_cost' => 'decimal:2',
        ];
    }

    // Relationships
    public function delivery()
    {
        return $this->belongsTo(SupplierDelivery::class, 'delivery_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
