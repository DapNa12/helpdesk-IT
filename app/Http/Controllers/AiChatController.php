<?php

namespace App\Http\Controllers;

use App\Services\AiHelpdeskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AiChatController extends Controller
{
    public function __invoke(Request $request, AiHelpdeskService $aiHelpdesk): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'min:2', 'max:500'],
            'history' => ['nullable', 'array', 'max:8'],
            'history.*.role' => ['required_with:history', 'string', 'in:user,model'],
            'history.*.text' => ['required_with:history', 'string', 'max:1000'],
        ], [
            'message.required' => 'Silakan ketik pertanyaan atau kendala IT Anda terlebih dahulu.',
            'message.min' => 'Pertanyaan minimal 2 karakter.',
            'message.max' => 'Pertanyaan maksimal 500 karakter.',
        ]);

        $result = $aiHelpdesk->reply(
            trim($validated['message']),
            $validated['history'] ?? []
        );

        return response()->json($result);
    }
}
