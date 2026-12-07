<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    /**
     * List contact and company registration inquiries.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Inquiry::query()->orderByDesc('id');

        $type = $request->query('type', 'registration');
        if (in_array($type, ['registration', 'contact'], true)) {
            $query->where('type', $type);
        }

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('company', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $perPage = max(5, min(50, (int) $request->query('per_page', 15)));
        $rows = $query->paginate($perPage);

        return $this->paginatedResponse($rows, 'Inquiries retrieved successfully.');
    }

    /**
     * Show a single inquiry / company registration.
     */
    public function show(Inquiry $inquiry): JsonResponse
    {
        return $this->successResponse($inquiry, 'Inquiry details retrieved.');
    }

    /**
     * Delete an inquiry.
     */
    public function destroy(Inquiry $inquiry): JsonResponse
    {
        $inquiry->delete();

        return $this->successResponse(null, 'Inquiry deleted.');
    }
}
