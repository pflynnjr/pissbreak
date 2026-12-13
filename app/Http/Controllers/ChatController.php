<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function index(): View
    {
        return view('chat');
    }

    public function send(Request $request): JsonResponse
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:4000'],
        ]);

        $message = trim($data['message']);

        if ($message === '') {
            return response()->json(['error' => 'Please enter a message.'], 422);
        }

        $contextId = $request->session()->get('hermes_chat_context_id');

        if (! is_string($contextId) || $contextId === '') {
            $contextId = (string) Str::uuid();
            $request->session()->put('hermes_chat_context_id', $contextId);
        }

        $url = rtrim((string) config('services.hermes_a2a.url'), '/');
        $token = (string) config('services.hermes_a2a.token');

        if ($url === '' || $token === '') {
            return response()->json(['error' => 'Chat is not configured.'], 503);
        }

        $payload = [
            'jsonrpc' => '2.0',
            'id' => (string) Str::uuid(),
            'method' => 'message/send',
            'params' => [
                'message' => [
                    'role' => 'user',
                    'parts' => [['text' => $message]],
                    'contextId' => $contextId,
                ],
            ],
        ];

        try {
            $response = Http::withToken($token)
                ->acceptJson()
                ->timeout(320)
                ->post($url . '/', $payload);
        } catch (\Throwable $e) {
            logger()->error('Chat A2A request failed', ['error' => $e->getMessage()]);

            return response()->json(['error' => 'The agent backend is unavailable. Please try again.'], 502);
        }

        if (! $response->successful()) {
            logger()->error('Chat A2A HTTP error', [
                'status' => $response->status(),
                'body' => substr($response->body(), 0, 2000),
            ]);

            return response()->json(['error' => 'The agent backend returned an error. Please try again.'], 502);
        }

        $body = $response->json();
        $reply = $this->extractReply($body);

        if ($reply === null) {
            logger()->error('Chat A2A reply missing', ['body' => substr($response->body(), 0, 2000)]);

            return response()->json(['error' => 'The agent did not return a reply. Please try again.'], 502);
        }

        return response()->json(['reply' => $reply]);
    }

    private function extractReply(array $body): ?string
    {
        if (isset($body['error'])) {
            return null;
        }

        $result = is_array($body['result'] ?? null) ? $body['result'] : $body;
        $status = is_array($result['status'] ?? null) ? $result['status'] : [];
        $message = is_array($status['message'] ?? null) ? $status['message'] : [];
        $text = $this->firstText($message['parts'] ?? []);

        if ($text !== null) {
            return $text;
        }

        foreach ($result['artifacts'] ?? [] as $artifact) {
            if (! is_array($artifact)) {
                continue;
            }

            $text = $this->firstText($artifact['parts'] ?? []);

            if ($text !== null) {
                return $text;
            }
        }

        return null;
    }

    private function firstText(array $parts): ?string
    {
        foreach ($parts as $part) {
            if (! is_array($part)) {
                continue;
            }

            if (isset($part['text']) && is_string($part['text'])) {
                return $part['text'];
            }

            if (isset($part['text'])) {
                return (string) $part['text'];
            }
        }

        return null;
    }
}
