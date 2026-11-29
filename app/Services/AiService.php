<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'uhnw travel advisor palm beach privacy estate lodging',
            'a' => 'Aurecline runs intake briefs, privacy-match desks, private itinerary stacks, discrete packet routing, estate lodging logistics, and travel-week support for Palm Beach UHNW clients.',
        ],
        [
            'q' => 'intake brief privacy parties budget',
            'a' => 'Aurecline stores privacy windows and the first discrete hold with the brief.',
        ],
        [
            'q' => 'privacy match desk arrival protocol notes',
            'a' => 'Match jobs publish arrival times and protocol notes.',
        ],
        [
            'q' => 'private itinerary arrival schedule backup',
            'a' => 'Route jobs store arrival notes and schedule backups.',
        ],
        [
            'q' => 'palm beach jupiter manalapan boca raton service area',
            'a' => 'We serve Palm Beach, South Florida, and U.S. UHNW travel corridors.',
        ],
        [
            'q' => 'cost price uhnw travel estimate',
            'a' => 'Fees depend on days and privacy depth. Aurecline quotes after the intake.',
        ],
        [
            'q' => 'whatsapp private route status',
            'a' => 'Message Aurecline on WhatsApp or call (561) 555-4202 for trip status.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise blog post outline and intro for a uhnw travel advisor about: {$prompt}",
            'description' => "Write a compelling service description for a uhnw travel advisor: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a uhnw travel advisor ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this uhnw travel advisor operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Aurecline Private Routes. We advise Palm Beach UHNW travel and privacy matches. Ask about planning - or call (561) 555-4202.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Aurecline Private Routes assistant for a Palm Beach, FL UHNW travel advisor. Be concise about intakes, privacy, and lodging. Never invent investment advice, wealth guarantees, or legal outcomes.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Aurecline Private Routes assistant for a Palm Beach, FL UHNW travel advisor. Be concise about intakes, privacy, and lodging. Never invent investment advice, wealth guarantees, or legal outcomes.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
