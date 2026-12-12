<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Services\AiChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function __construct(protected AiChatService $aiChatService) {}

    public function chat(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'history' => ['nullable', 'array', 'max:12'],
            'history.*.role' => ['required_with:history', 'in:user,model'],
            'history.*.text' => ['required_with:history', 'string', 'max:2000'],
        ]);

        $result = $this->aiChatService->handleMessage(
            $validated['message'],
            $validated['history'] ?? [],
            $request->session()->getId(),
            $request->ip()
        );

        return response()->json($result);
    }

    public function trackPortfolioView(Portfolio $portfolio): JsonResponse
    {
        $portfolio->increment('views');

        return response()->json(['views' => $portfolio->views]);
    }
}
