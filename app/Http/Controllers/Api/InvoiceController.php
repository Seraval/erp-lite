<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use App\Http\Resources\InvoiceResource;
use App\Repositories\InvoiceRepository;
use App\Services\InvoiceService;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function __construct(
        private InvoiceRepository $invoiceRepo,
        private InvoiceService $invoiceService
    ) {
    }

    public function index(Request $request)
    {
        $filters = $request->only(['customer_id', 'warehouse_id', 'status', 'from_date', 'to_date', 'search']);
        $invoices = $this->invoiceRepo->getPaginated($filters, $request->per_page ?? 25);

        return ApiResponse::success(InvoiceResource::collection($invoices), meta: [
            'total' => $invoices->total(),
            'per_page' => $invoices->perPage(),
            'current_page' => $invoices->currentPage(),
        ]);
    }

    public function store(StoreInvoiceRequest $request)
    {
        $invoice = $this->invoiceService->createInvoice($request->validated());
        $invoice->load(['customer', 'warehouse', 'items.product', 'payments']);

        return ApiResponse::created(new InvoiceResource($invoice), 'Invoice created successfully');
    }

    public function show(int $id)
    {
        $invoice = $this->invoiceRepo->findWithRelations($id);

        return ApiResponse::success(new InvoiceResource($invoice));
    }

    public function update(UpdateInvoiceRequest $request, int $id)
    {
        $invoice = $this->invoiceRepo->find($id);

        $invoice = $this->invoiceService->updateInvoice($invoice, $request->validated());
        $invoice->load(['customer', 'warehouse', 'items.product', 'payments']);

        return ApiResponse::success(new InvoiceResource($invoice), 'Invoice updated successfully');
    }

    public function destroy(int $id)
    {
        $invoice = $this->invoiceRepo->find($id);

        $this->invoiceService->deleteInvoice($invoice);
        return ApiResponse::success(null, 'Invoice deleted successfully');
    }
}
