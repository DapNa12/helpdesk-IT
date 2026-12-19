<?php

namespace App\Http\Controllers;

use App\Services\AiHelpdeskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AiChatController extends Controller
{
    private const ALLOWED_IMAGE_MIMES = [
        'image/jpeg',
        'image/png',
        'image/webp',
    ];

    public function __invoke(Request $request, AiHelpdeskService $aiHelpdesk): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['nullable', 'string', 'max:500'],
            'history' => ['nullable', 'array', 'max:8'],
            'history.*.role' => ['required_with:history', 'string', 'in:user,model'],
            'history.*.text' => ['required_with:history', 'string', 'max:1000'],
            'image' => ['nullable', 'array'],
            'image.mime_type' => ['required_with:image', 'string', 'in:image/jpeg,image/png,image/webp'],
            'image.data' => ['required_with:image', 'string', 'max:4200000'],
        ], [
            'message.max' => 'Pertanyaan maksimal 500 karakter.',
            'image.mime_type.in' => 'Format foto harus berupa JPG, PNG, atau WEBP.',
            'image.data.max' => 'Ukuran foto terlalu besar (maksimal 3 MB).',
        ]);

        $message = trim((string) ($validated['message'] ?? ''));
        $imagePayload = null;

        if (! empty($validated['image']['data'])) {
            $binary = base64_decode((string) $validated['image']['data'], true);
            $imageInfo = $binary !== false ? @getimagesizefromstring($binary) : false;
            $detectedMime = is_array($imageInfo) ? ($imageInfo['mime'] ?? '') : '';

            if ($binary === false || ! in_array($detectedMime, self::ALLOWED_IMAGE_MIMES, true)) {
                throw ValidationException::withMessages([
                    'image' => 'File foto tidak valid atau rusak. Gunakan foto JPG, PNG, atau WEBP.',
                ]);
            }

            if (strlen($binary) > 3 * 1024 * 1024) {
                throw ValidationException::withMessages([
                    'image' => 'Ukuran foto terlalu besar (maksimal 3 MB).',
                ]);
            }

            $imagePayload = [
                'mime_type' => $detectedMime,
                'data' => base64_encode($binary),
            ];
        }

        if ($imagePayload === null && mb_strlen($message) < 2) {
            throw ValidationException::withMessages([
                'message' => $message === ''
                    ? 'Silakan ketik pertanyaan atau lampirkan foto kendala IT Anda terlebih dahulu.'
                    : 'Pertanyaan minimal 2 karakter.',
            ]);
        }

        $result = $aiHelpdesk->reply(
            $message,
            $validated['history'] ?? [],
            $imagePayload
        );

        return response()->json($result);
    }
}
