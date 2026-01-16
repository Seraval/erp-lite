<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supplier_deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained()->cascadeOnDelete();
            $table->foreignId('warehouse_id')->constrained()->cascadeOnDelete();
            $table->string('delivery_number')->unique();
            $table->date('delivery_date');
            $table->string('status')->default('pending'); // pending, confirmed
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('supplier_id');
            $table->index('warehouse_id');
            $table->index('delivery_number');
            $table->index('delivery_date');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier_deliveries');
    }
};
