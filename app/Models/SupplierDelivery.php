<?php

namespace App\Models;

use App\Enums\DeliveryStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupplierDelivery extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_id',
        'warehouse_id',
        'delivery_number',
        'delivery_date',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'delivery_date' => 'date',
            'status' => DeliveryStatus::class,
        ];
    }

    // Relationships
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function items()
    {
        return $this->hasMany(SupplierDeliveryItem::class, 'delivery_id');
    }

    // Helper methods
    public function isPending(): bool
    {
        return $this->status === DeliveryStatus::PENDING;
    }

    public function isConfirmed(): bool
    {
        return $this->status === DeliveryStatus::CONFIRMED;
    }
}
