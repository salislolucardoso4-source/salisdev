<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ChatLead;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'visitor_name' => ['required', 'string', 'max:120'],
            'contact_info' => ['required', 'string', 'max:180'],
            'project_interest' => ['required', 'string', 'max:2000'],
            'conversation_summary' => ['nullable', 'string', 'max:5000'],
        ]);

        $lead = ChatLead::create([
            'visitor_name' => $validated['visitor_name'],
            'contact_info' => $validated['contact_info'],
            'project_interest' => $validated['project_interest'],
            'conversation_summary' => $validated['conversation_summary'] ?? null,
            'status' => 'new',
        ]);

        return response()->json([
            'message' => 'Lead captured successfully.',
            'lead_id' => $lead->id,
        ], 201);
    }
}
