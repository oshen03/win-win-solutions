<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\CustomerPortalProfileResource;
use App\Models\ContractMilestone;
use App\Models\Customer;
use App\Models\PaymentReceipt;
use App\Services\ContractMilestoneInvoicePdfService;
use App\Services\PaymentReceiptPdfService;
use App\Support\MediaUrl;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class CustomerPortalController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'identifier' => ['required', 'string', 'max:255'], // NIC/Passport or Email
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $identifier = trim($validated['identifier']);

        $customer = Customer::query()
            ->where('nic_or_passport', $identifier)
            ->orWhere('email', $identifier)
            ->first();

        if (! $customer) {
            throw ValidationException::withMessages([
                'identifier' => ['No customer account matches the provided NIC or email.'],
            ]);
        }

        if (! $customer->portal_enabled) {
            return response()->json([
                'message' => 'Customer portal access is not enabled for this account. Please contact Win Win Solutions.',
            ], 403);
        }

        if (! $customer->portal_password || ! Hash::check($validated['password'], $customer->portal_password)) {
            throw ValidationException::withMessages([
                'password' => ['The provided credentials are incorrect.'],
            ]);
        }

        $customer->update(['portal_last_login_at' => now()]);
        $token = $customer->createToken($validated['device_name'] ?? 'customer-portal-web', ['customer-portal'])->plainTextToken;

        return response()->json([
            'data' => [
                'tokenType' => 'Bearer',
                'accessToken' => $token,
                'customer' => (new CustomerPortalProfileResource($customer))->resolve($request),
            ],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()?->currentAccessToken();
        if ($token && method_exists($token, 'delete')) {
            $token->delete();
        }

        return response()->json(['message' => 'Signed out of customer portal.']);
    }

    public function dashboard(Request $request): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user();

        $reservations = $customer->reservations()
            ->whereNotIn('status', ['Cancelled', 'Resold'])
            ->get();

        $totalContracted = (float) $reservations->sum('net_selling_price');
        $totalPaidOnReservations = (float) $reservations->sum('current_payment');
        $outstandingReservations = max(0.0, round($totalContracted - $totalPaidOnReservations, 2));

        $contracts = $customer->serviceContracts()
            ->with(['dailySiteLogs' => fn ($q) => $q->limit(5)])
            ->get();

        $recentReceipts = $customer->paymentReceipts()
            ->whereIn('status', ['Posted', 'Pending_Clearance'])
            ->latest('id')
            ->limit(5)
            ->get()
            ->map(fn (PaymentReceipt $r): array => [
                'receiptNo' => $r->receipt_no,
                'receiptDate' => $r->receipt_date?->toDateString(),
                'receiptType' => $r->receipt_type,
                'amount' => (float) $r->amount,
                'paymentMethod' => $r->payment_method,
                'status' => $r->status,
            ]);

        $recentSiteUpdates = $contracts->flatMap(fn ($c) => $c->dailySiteLogs->map(fn ($log) => [
            'contractNo' => $c->contract_no,
            'contractTitle' => $c->title,
            'logDate' => $log->log_date?->toDateString(),
            'weather' => $log->weather,
            'workCompleted' => $log->work_completed,
            'reportedProgressPct' => $log->reported_progress_pct !== null ? (float) $log->reported_progress_pct : null,
            'photoUrls' => collect($log->photo_paths ?? [])->map(fn ($p) => MediaUrl::absolute(asset('storage/' . ltrim((string) $p, '/'))))->all(),
        ]))->sortByDesc('logDate')->take(5)->values();

        return response()->json([
            'data' => [
                'profile' => (new CustomerPortalProfileResource($customer))->resolve($request),
                'kpis' => [
                    'activeReservationsCount' => $reservations->count(),
                    'totalPaid' => round($totalPaidOnReservations + (float) $contracts->sum('total_collected'), 2),
                    'outstandingBalance' => $outstandingReservations,
                    'activeContractsCount' => $contracts->whereNotIn('status', ['Completed', 'Terminated'])->count(),
                ],
                'recentReceipts' => $recentReceipts,
                'recentSiteUpdates' => $recentSiteUpdates,
            ],
        ]);
    }

    public function reservations(Request $request): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user();

        $reservations = $customer->reservations()
            ->with(['project', 'lot', 'easyPaymentSchedule.repaymentEntries', 'deedTransfer'])
            ->latest('id')
            ->get()
            ->map(function ($res): array {
                $ep = $res->easyPaymentSchedule;
                $deed = $res->deedTransfer;

                return [
                    'id' => $res->id,
                    'reservationCode' => $res->reservation_code,
                    'reservationDate' => $res->reservation_date?->toDateString(),
                    'status' => $res->status,
                    'purchaseMode' => $res->purchase_mode,
                    'project' => $res->project ? [
                        'code' => $res->project->code,
                        'name' => $res->project->name,
                        'location' => $res->project->location,
                    ] : null,
                    'lot' => $res->lot ? [
                        'lotNumber' => $res->lot->lot_number,
                        'extentPerches' => (float) ($res->lot->lot_extent > 0 ? $res->lot->lot_extent : $res->lot->extent_pcs),
                    ] : null,
                    'financials' => [
                        'netSellingPrice' => (float) $res->net_selling_price,
                        'totalPaid' => (float) $res->current_payment,
                        'balanceDue' => max(0.0, round((float) $res->net_selling_price - (float) $res->current_payment, 2)),
                    ],
                    'easyPayment' => $ep ? [
                        'loanNumber' => $ep->loan_number,
                        'status' => $ep->status,
                        'monthlyRental' => (float) $ep->monthly_rental,
                        'tenureMonths' => (int) $ep->tenure_months,
                        'outstandingBalance' => (float) $ep->outstanding_balance,
                        'repayments' => $ep->repaymentEntries->take(24)->map(fn ($e): array => [
                            'instalmentNumber' => (int) $e->instalment_number,
                            'dueDate' => $e->due_date?->toDateString(),
                            'scheduledRental' => (float) $e->scheduled_rental,
                            'totalPaid' => (float) $e->total_paid,
                            'paidDate' => $e->paid_date?->toDateString(),
                            'status' => $e->status,
                        ])->values()->all(),
                    ] : null,
                    'deedTransfer' => $deed ? [
                        'deedNo' => $deed->deed_no,
                        'status' => $deed->status,
                        'instructionReceivedDate' => $deed->instruction_received_date?->toDateString(),
                        'stampPaidDate' => $deed->stamp_paid_date?->toDateString(),
                        'deedDate' => $deed->deed_date?->toDateString(),
                        'lrRegisteredDate' => $deed->lr_registered_date?->toDateString(),
                        'handoverDate' => $deed->handover_date?->toDateString(),
                    ] : null,
                ];
            });

        return response()->json(['data' => $reservations]);
    }

    public function receipts(Request $request): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user();

        $receipts = $customer->paymentReceipts()
            ->latest('id')
            ->get()
            ->map(fn (PaymentReceipt $r): array => [
                'receiptNo' => $r->receipt_no,
                'receiptDate' => $r->receipt_date?->toDateString(),
                'receiptType' => $r->receipt_type,
                'amount' => (float) $r->amount,
                'paymentMethod' => $r->payment_method,
                'stampDutyApplicable' => (bool) $r->stamp_duty_applicable,
                'status' => $r->status,
                'pdfUrl' => route('api.v1.portal.receipts.pdf', ['receiptNo' => $r->receipt_no]),
            ]);

        return response()->json(['data' => $receipts]);
    }

    public function receiptPdf(Request $request, string $receiptNo): Response|JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user();
        $receipt = PaymentReceipt::where('receipt_no', $receiptNo)->firstOrFail();

        if ((int) $receipt->customer_id !== (int) $customer->id) {
            return response()->json(['message' => 'Forbidden: You do not own this receipt.'], 403);
        }

        return PaymentReceiptPdfService::download($receipt);
    }

    public function contracts(Request $request): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user();

        $contracts = $customer->serviceContracts()
            ->with(['milestones', 'dailySiteLogs' => fn ($q) => $q->limit(10), 'solarInstallation'])
            ->latest('id')
            ->get()
            ->map(fn ($c): array => [
                'id' => $c->id,
                'contractNo' => $c->contract_no,
                'vertical' => $c->vertical,
                'title' => $c->title,
                'siteLocation' => $c->site_location,
                'contractValue' => (float) $c->contract_value,
                'approvedVariationsTotal' => (float) $c->approved_variations_total,
                'totalInvoiced' => (float) $c->total_invoiced,
                'totalCollected' => (float) $c->total_collected,
                'progressPct' => (float) $c->progress_pct,
                'status' => $c->status,
                'milestones' => $c->milestones->map(fn ($m): array => [
                    'id' => $m->id,
                    'stageName' => $m->stage_name,
                    'weightPct' => (float) $m->weight_pct,
                    'netPayable' => (float) $m->net_payable,
                    'paidAmount' => (float) $m->paid_amount,
                    'invoiceNo' => $m->invoice_no,
                    'dueDate' => $m->due_date?->toDateString(),
                    'status' => $m->status,
                    'invoicePdfUrl' => $m->invoice_no
                        ? route('api.v1.portal.milestones.invoice-pdf', ['milestone' => $m->id])
                        : null,
                ])->values()->all(),
                'siteLogs' => $c->dailySiteLogs->map(fn ($l): array => [
                    'logDate' => $l->log_date?->toDateString(),
                    'weather' => $l->weather,
                    'workCompleted' => $l->work_completed,
                    'reportedProgressPct' => $l->reported_progress_pct !== null ? (float) $l->reported_progress_pct : null,
                    'photoUrls' => collect($l->photo_paths ?? [])->map(fn ($p) => MediaUrl::absolute(asset('storage/' . ltrim((string) $p, '/'))))->all(),
                ])->values()->all(),
                'solar' => $c->solarInstallation ? [
                    'capacityKw' => (float) $c->solarInstallation->capacity_kw,
                    'scheme' => $c->solarInstallation->scheme,
                    'utilityProvider' => $c->solarInstallation->utility_provider,
                    'electricityAccountNo' => $c->solarInstallation->electricity_account_no,
                    'status' => $c->solarInstallation->status,
                    'gridSyncDate' => $c->solarInstallation->grid_sync_date?->toDateString(),
                ] : null,
            ]);

        return response()->json(['data' => $contracts]);
    }

    public function milestoneInvoicePdf(Request $request, ContractMilestone $milestone): Response|JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user();
        $milestone->loadMissing('serviceContract');

        if ((int) $milestone->serviceContract?->customer_id !== (int) $customer->id) {
            return response()->json(['message' => 'Forbidden: You do not own this contract milestone.'], 403);
        }

        return ContractMilestoneInvoicePdfService::download($milestone);
    }
}
