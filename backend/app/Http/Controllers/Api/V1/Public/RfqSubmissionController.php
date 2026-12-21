<?php

namespace App\Http\Controllers\Api\V1\Public;

use App\Enums\RfqStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePublicRfqRequest;
use App\Http\Resources\RfqRequestResource;
use App\Mail\AdminRfqNotificationMail;
use App\Mail\CustomerRfqConfirmationMail;
use App\Models\RfqItem;
use App\Models\RfqRequest;
use App\Services\MailSettingsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class RfqSubmissionController extends Controller
{
    /**
     * Submit a public customer Request for Quotation (RFQ).
     */
    public function store(StorePublicRfqRequest $request): JsonResponse
    {
        $validated = $request->validated();

        try {
            $rfq = DB::transaction(function () use ($validated) {
                $year = date('Y');
                do {
                    $randomSuffix = strtoupper(Str::random(5));
                    $rfqNumber = "RFQ-{$year}-{$randomSuffix}";
                } while (RfqRequest::where('rfq_number', $rfqNumber)->exists());

                $rfqRecord = RfqRequest::create([
                    'rfq_number' => $rfqNumber,
                    'customer_name' => $validated['customer_name'],
                    'customer_email' => $validated['customer_email'],
                    'customer_phone' => $validated['customer_phone'],
                    'company_name' => $validated['company_name'] ?? null,
                    'location' => $validated['location'] ?? ($validated['city'] ?? $validated['address'] ?? null),
                    'address' => $validated['address'] ?? null,
                    'city' => $validated['city'] ?? null,
                    'preferred_store_id' => $validated['preferred_store_id'] ?? null,
                    'status' => RfqStatus::NEW_REQUEST,
                    'customer_notes' => $validated['customer_notes'] ?? null,
                    'submitted_at' => now(),
                ]);

                foreach ($validated['items'] as $item) {
                    RfqItem::create([
                        'rfq_request_id' => $rfqRecord->id,
                        'product_id' => $item['product_id'],
                        'quantity' => (int) $item['quantity'],
                        'target_price' => $item['target_price'] ?? null,
                        'notes' => $item['notes'] ?? null,
                    ]);
                }

                $rfqRecord->statusHistories()->create([
                    'status' => RfqStatus::NEW_REQUEST,
                    'previous_status' => null,
                    'user_id' => null,
                    'notes' => 'Quotation request submitted through online product showroom.',
                ]);

                return $rfqRecord;
            });

            $rfq->load(['items.product', 'preferredStore', 'statusHistories']);

            // Resolve recipients now; send mail after the HTTP response so submit stays fast.
            MailSettingsService::applyFromDatabase();
            $salesInbox = MailSettingsService::notificationRecipients();
            $rfqId = $rfq->id;
            $rfqNumber = $rfq->rfq_number;
            $customerEmail = $rfq->customer_email;

            dispatch(function () use ($rfqId, $rfqNumber, $salesInbox, $customerEmail) {
                try {
                    MailSettingsService::applyFromDatabase();
                    $rfq = RfqRequest::with(['items.product', 'preferredStore'])->find($rfqId);
                    if (!$rfq) {
                        return;
                    }

                    if (!empty($salesInbox)) {
                        try {
                            Mail::to($salesInbox)->send(new AdminRfqNotificationMail($rfq));
                            Log::info("Dispatched Admin RFQ notification email for {$rfqNumber} to ".implode(', ', $salesInbox));
                        } catch (Throwable $mailEx) {
                            Log::warning('RFQ sales notification email failed: '.$mailEx->getMessage(), [
                                'rfq_number' => $rfqNumber,
                            ]);
                        }
                    }

                    if (!empty($customerEmail)) {
                        try {
                            Mail::to($customerEmail)->send(new CustomerRfqConfirmationMail($rfq));
                            Log::info("Dispatched Customer RFQ confirmation email for {$rfqNumber} to {$customerEmail}");
                        } catch (Throwable $mailEx) {
                            Log::warning('RFQ customer confirmation email failed: '.$mailEx->getMessage(), [
                                'rfq_number' => $rfqNumber,
                            ]);
                        }
                    }
                } catch (Throwable $e) {
                    Log::warning('RFQ notification dispatch failed: '.$e->getMessage(), [
                        'rfq_number' => $rfqNumber,
                    ]);
                }
            })->afterResponse();

            $mailStatus = [
                'queued' => true,
                'sales_recipients' => $salesInbox,
                'customer_email' => $customerEmail,
            ];

            return $this->successResponse(
                new RfqRequestResource($rfq),
                "Your request has been received. Reference {$rfq->rfq_number}.",
                201,
                ['mail' => $mailStatus]
            );
        } catch (Throwable $e) {
            Log::error('Failed to process RFQ submission: '.$e->getMessage(), [
                'exception' => $e,
            ]);

            return $this->errorResponse(
                'An error occurred while registering your quotation request. Please try again or contact our technical sales desk directly.',
                500
            );
        }
    }
}
