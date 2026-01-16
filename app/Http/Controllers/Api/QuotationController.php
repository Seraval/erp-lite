<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreQuotationRequest;
use App\Http\Requests\UpdateQuotationRequest;
use App\Http\Resources\QuotationResource;
use App\Http\Resources\InvoiceResource;
use App\Repositories\QuotationRepository;
use App\Services\InvoiceService;
use Illuminate\Http\Request;

class QuotationController extends Controller
{
    public function __construct(
        private QuotationRepository $quotationRepo,
        private InvoiceService $invoiceService
    ) {
    }

    public function index(Request $request)
    {
        $filters = $request->only(['customer_id', 'status', 'from_date', 'to_date', 'search']);
        $quotations = $this->quotationRepo->getPaginated($filters, $request->per_page ?? 25);

        return ApiResponse::success(QuotationResource::collection($quotations), meta: [
            'total' => $quotations->total(),
            'per_page' => $quotations->perPage(),
            'current_page' => $quotations->currentPage(),
        ]);
    }

    public function store(StoreQuotationRequest $request)
    {
        $data = $request->validated();
        
        if (!isset($data['quotation_number'])) {
            $data['quotation_number'] = $this->quotationRepo->generateQuotationNumber();
        }

        $quotation = $this->quotationRepo->createWithItems($data);
        $quotation->load(['customer', 'items.product']);

        return ApiResponse::created(new QuotationResource($quotation), 'Quotation created successfully');
    }

    public function show(int $id)
    {
        $quotation = $this->quotationRepo->findWithRelations($id);

        return ApiResponse::success(new QuotationResource($quotation));
    }

    public function update(UpdateQuotationRequest $request, int $id)
    {
        $quotation = $this->quotationRepo->find($id);

        $quotation = $this->quotationRepo->updateWithItems($quotation, $request->validated());
        $quotation->load(['customer', 'items.product']);

        return ApiResponse::success(new QuotationResource($quotation), 'Quotation updated successfully');
    }

    public function destroy(int $id)
    {
        $quotation = $this->quotationRepo->find($id);

        $quotation->delete();
        return ApiResponse::success(null, 'Quotation deleted successfully');
    }

    public function convertToInvoice(Request $request, int $id)
    {
        $quotation = $this->quotationRepo->findWithRelations($id);

        if (!$quotation) {
            return ApiResponse::error('Quotation not found', [], 404);
        }

        // Prepare invoice data from quotation
        $invoiceData = [
            'customer_id' => $quotation->customer_id,
            'quotation_id' => $quotation->id,
            'warehouse_id' => $request->warehouse_id, // Required from request
            'invoice_date' => $request->invoice_date ?? now()->toDateString(),
            'due_date' => $request->due_date ?? now()->addDays(30)->toDateString(),
            'subtotal' => $quotation->subtotal,
            'tax' => $quotation->tax,
            'total' => $quotation->total,
            'notes' => $quotation->notes,
            'items' => $quotation->items->map(fn($item) => [
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
                'discount' => $item->discount,
                'line_total' => $item->line_total,
            ])->toArray(),
        ];

        try {
            $invoice = $this->invoiceService->createInvoice($invoiceData);
            
            // Update quotation status to approved (if using status)
            $quotation->update(['status' => 'approved']);

            return ApiResponse::success(
                new InvoiceResource($invoice),
                'Quotation converted to invoice successfully'
            );
        } catch (\Exception $e) {
            return ApiResponse::error($e->getMessage(), [], 400);
        }
    }
}
