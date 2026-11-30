<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Chat\SalesAssistant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class ChatController extends Controller
{
    public function __invoke(Request $request, SalesAssistant $assistant): JsonResponse|StreamedResponse
    {
        $data = $request->validate([
            'messages' => ['required', 'array', 'min:1', 'max:7'],
            'messages.*.role' => ['required', 'in:user,assistant'],
            'messages.*.content' => ['required', 'string', 'max:800'],
            'locale' => ['required', 'in:pl,en'],
        ]);
        $messages = array_map(fn ($message) => array_intersect_key($message, array_flip(['role', 'content'])), $data['messages']);
        foreach ($messages as $i => $message) {
            if ($message['role'] !== ($i % 2 === 0 ? 'user' : 'assistant')) {
                return response()->json(['message' => 'Nieprawidłowa kolejność wiadomości.'], 422);
            }
        }
        if (end($messages)['role'] !== 'user') {
            return response()->json(['message' => 'Brak pytania użytkownika.'], 422);
        }
        if ($request->header('X-Chat-Stream') === '1') {
            return response()->stream(function () use ($assistant, $messages, $data) {
                $heartbeat = static function (): void {
                    echo "\n";
                    if (ob_get_level() > 0) {
                        ob_flush();
                    }
                    flush();
                };
                $heartbeat();
                try {
                    echo json_encode($assistant->answer($messages, $data['locale'], false, $heartbeat), JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
                } catch (Throwable $e) {
                    Log::warning('Sales chat failed', ['type' => get_class($e), 'code' => $e->getCode()]);
                    echo json_encode(['message' => 'Czat jest chwilowo niedostępny. Spróbuj ponownie.']);
                }
            }, 200, ['Content-Type' => 'application/json', 'Cache-Control' => 'no-store', 'X-Accel-Buffering' => 'no']);
        }
        try {
            return response()->json($assistant->answer($messages, $data['locale']))->header('Cache-Control', 'no-store');
        } catch (Throwable $e) {
            // Never log conversation contents or upstream response bodies.
            Log::warning('Sales chat failed', ['type' => get_class($e), 'code' => $e->getCode()]);

            return response()->json(['message' => 'Czat jest chwilowo niedostępny. Skorzystaj z formularza kontaktowego.'], 503);
        }
    }
}
