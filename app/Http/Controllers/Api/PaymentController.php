<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Repositories\PaymentRepository;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(
        private PaymentRepository $paymentRepo,
        private PaymentService $paymentService
    ) {
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', \App\Models\Payment::class);

        $filters = $request->only(['invoice_id', 'customer_id', 'from_date', 'to_date', 'payment_method']);
        $payments = $this->paymentRepo->paginate($filters, $request->per_page ?? 25);

        return ApiResponse::success(PaymentResource::collection($payments), meta: [
            'total' => $payments->total(),
            'per_page' => $payments->perPage(),
            'current_page' => $payments->currentPage(),
        ]);
    }

    public function store(StorePaymentRequest $request)
    {
        $this->authorize('create', \App\Models\Payment::class);

        $payment = $this->paymentService->createPayment($request->validated());
        $payment->load(['invoice.customer']);

        return ApiResponse::created(new PaymentResource($payment), 'Payment recorded successfully');
    }

    public function show(int $id)
    {
        $payment = $this->paymentRepo->findWithRelations($id);
        $this->authorize('view', $payment);

        return ApiResponse::success(new PaymentResource($payment));
    }

    public function destroy(int $id)
    {
        $payment = $this->paymentRepo->find($id);
        $this->authorize('delete', $payment);

        $this->paymentService->deletePayment($payment);
        return ApiResponse::success(null, 'Payment deleted successfully');
    }
}
