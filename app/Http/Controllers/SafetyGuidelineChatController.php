<?php

namespace App\Http\Controllers;

use App\Models\SafetyGuideline;
use App\Services\GeminiSafetyAssistant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Throwable;

class SafetyGuidelineChatController extends Controller
{
    public function __invoke(Request $request, GeminiSafetyAssistant $assistant): JsonResponse
    {
        if (blank(config('services.gemini.api_key'))) {
            return response()->json([
                'message' => 'Gemini chat is not configured yet. Add GEMINI_API_KEY to your .env file. The safety guide is still available above.',
            ], 503);
        }

        $data = $request->validate([
            'messages' => ['required', 'array', 'min:1', 'max:12'],
            'messages.*.role' => ['required', 'in:user,assistant'],
            'messages.*.content' => ['required', 'string', 'max:1500'],
        ]);

        $lastMessage = $data['messages'][array_key_last($data['messages'])];
        if (($lastMessage['role'] ?? null) !== 'user') {
            throw ValidationException::withMessages([
                'messages' => 'Send a question before requesting a response.',
            ]);
        }

        $guidelines = SafetyGuideline::query()
            ->where('is_active', true)
            ->orderBy('disaster_type')
            ->orderBy('phase')
            ->orderBy('sort_order')
            ->get(['disaster_type', 'phase', 'title', 'instruction', 'source_name', 'source_url']);

        try {
            return response()->json([
                'answer' => $assistant->reply($data['messages'], $guidelines),
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => 'The Gemini assistant is unavailable right now. Please use the safety guide above and follow official local alerts.',
            ], 502);
        }
    }
}
