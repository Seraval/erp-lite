<?php

namespace App\Providers;

use App\Models\Inventory;
use App\Models\Invoice;
use App\Models\Payment;
use App\Observers\InventoryObserver;
use App\Observers\InvoiceObserver;
use App\Observers\PaymentObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Invoice::observe(InvoiceObserver::class);
        Payment::observe(PaymentObserver::class);
        Inventory::observe(InventoryObserver::class);
    }
}
