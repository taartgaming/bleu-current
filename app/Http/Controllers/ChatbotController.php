<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'messages' => ['required', 'array', 'max:20'],
            'messages.*.role' => ['required', 'in:user,assistant'],
            'messages.*.content' => ['required', 'string', 'max:2000'],
        ]);

        $systemText = 'You are a helpful, concise assistant for our ocean plastic cleanup charity. '
            . 'Help visitors understand how their donations (€25 shoreline cleanup, €50 research, €75 river interceptors, €100 recycling) '
            . 'and fund allocation (50% collection, 30% research, 20% responsible processing) work. Keep answers friendly and brief.';

        return config('services.chat.driver') === 'gemini'
            ? $this->askGemini($validated['messages'], $systemText)
            : $this->askOllama($validated['messages'], $systemText);
    }

    private function askGemini(array $messages, string $systemText): JsonResponse
    {
        $model = config('services.gemini.model');
        $apiKey = config('services.gemini.key');

        // Gemini expects role 'model' instead of 'assistant' and a 'parts' array
        $contents = array_map(fn(array $msg) => [
            'role' => $msg['role'] === 'assistant' ? 'model' : 'user',
            'parts' => [['text' => $msg['content']]],
        ], $messages);

        $response = Http::timeout(30)->post(
            "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}",
            [
                'systemInstruction' => [
                    'parts' => [['text' => $systemText]],
                ],
                'contents' => $contents,
            ]
        );

        if ($response->status() === 429) {
            return response()->json([
                'reply' => 'Too many messages right now—please wait a moment and try again.',
            ], 429);
        }

        if ($response->failed()) {
            return response()->json([
                'reply' => 'Sorry, the assistant could not respond right now.',
            ], 502);
        }

        return response()->json([
            'reply' => $response->json('candidates.0.content.parts.0.text'),
        ]);
    }

    private function askOllama(array $messages, string $systemText): JsonResponse
    {
        $response = Http::timeout(60)->post(config('services.ollama.url') . '/api/chat', [
            'model' => config('services.ollama.model'),
            'messages' => [
                ['role' => 'system', 'content' => $systemText],
                ...$messages,
            ],
            'stream' => false,
        ]);

        if ($response->failed()) {
            return response()->json([
                'reply' => 'Sorry, the local assistant is offline. Make sure Ollama is running.',
            ], 502);
        }

        return response()->json([
            'reply' => $response->json('message.content'),
        ]);
    }
}
