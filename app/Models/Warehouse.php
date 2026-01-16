<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'address',
        'contact_person',
        'phone',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    // Relationships
    public function inventory()
    {
        return $this->hasMany(Inventory::class);
    }

    public function supplierDeliveries()
    {
        return $this->hasMany(SupplierDelivery::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}
