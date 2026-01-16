<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreQuotationRequest;
use App\Http\Requests\UpdateQuotationRequest;
use App\Http\Resources\QuotationResource;
use App\Repositories\QuotationRepository;
use Illuminate\Http\Request;

class QuotationController extends Controller
{
    public function __construct(private QuotationRepository $quotationRepo)
    {
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', \App\Models\Quotation::class);

        $filters = $request->only(['customer_id', 'status', 'from_date', 'to_date', 'search']);
        $quotations = $this->quotationRepo->paginate($filters, $request->per_page ?? 25);

        return ApiResponse::success(QuotationResource::collection($quotations), meta: [
            'total' => $quotations->total(),
            'per_page' => $quotations->perPage(),
            'current_page' => $quotations->currentPage(),
        ]);
    }

    public function store(StoreQuotationRequest $request)
    {
        $this->authorize('create', \App\Models\Quotation::class);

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
        $this->authorize('view', $quotation);

        return ApiResponse::success(new QuotationResource($quotation));
    }

    public function update(UpdateQuotationRequest $request, int $id)
    {
        $quotation = $this->quotationRepo->find($id);
        $this->authorize('update', $quotation);

        $quotation = $this->quotationRepo->updateWithItems($quotation, $request->validated());
        $quotation->load(['customer', 'items.product']);

        return ApiResponse::success(new QuotationResource($quotation), 'Quotation updated successfully');
    }

    public function destroy(int $id)
    {
        $quotation = $this->quotationRepo->find($id);
        $this->authorize('delete', $quotation);

        $quotation->delete();
        return ApiResponse::success(null, 'Quotation deleted successfully');
    }
}
