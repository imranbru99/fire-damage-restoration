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
            'q' => 'emergency board up fire smoke secure windows doors',
            'a' => 'Call Emberlane Recovery at (602) 555-0188 for 24/7 board-up. We secure openings, document for insurance, and stage the property for soot cleanup and pack-out.',
        ],
        [
            'q' => 'smoke odor removal soot smell how long',
            'a' => 'Odor timelines depend on soot type and materials. We clean surfaces, treat soft goods, and run HEPA air scrubbers — fragrance alone will not fix embedded smoke odor.',
        ],
        [
            'q' => 'cost price estimate insurance claim fire',
            'a' => 'Scope depends on square footage affected, soot type, and contents cleaning. Emberlane documents the loss for insurance and provides written estimates after inspection. Emergency board-up often starts under claim authorization.',
        ],
        [
            'q' => 'content pack out furniture electronics documents',
            'a' => 'We inventory salvageable contents, pack out when rooms must clear for cleaning, and coordinate specialty cleaning for furniture, textiles, electronics, and documents when restoration is realistic.',
        ],
        [
            'q' => 'kitchen grease fire protein soot cleanup',
            'a' => 'Kitchen protein fires leave sticky yellowish residue that smears if wiped wrong. Emberlane uses appropriate cleaners, protects adjacent rooms, and cleans cabinets, ceilings, and HVAC returns carefully.',
        ],
        [
            'q' => 'phoenix scottsdale mesa service area schedule',
            'a' => 'Emberlane serves Phoenix, Scottsdale, Mesa, Tempe, and East Valley suburbs. Emergency board-up runs 24/7; remediation assessments are usually same-day or next-day.',
        ],
        [
            'q' => 'what to do after house fire steps',
            'a' => '1) Do not re-enter until fire officials clear it. 2) Contact your insurer. 3) Call Emberlane for board-up and mitigation. 4) Photograph damage if safe. 5) Avoid wiping soot — wrong cleaning can set stains permanently.',
        ],
        [
            'q' => 'hvac duct smoke soot scrubber',
            'a' => 'Smoke travels through HVAC. We seal returns during cleaning, recommend duct evaluation, and use air scrubbers so cleaned rooms are not re-contaminated by circulating soot.',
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
            'blog' => "Write a concise SEO blog post outline and intro for a fire damage restoration company about: {$prompt}",
            'description' => "Write a compelling service description for fire and smoke restoration: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a fire damage restoration SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this fire restoration operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Emberlane Recovery. We provide 24/7 board-up, soot cleanup, smoke odor removal, and content pack-out across Phoenix and the East Valley. Ask about insurance docs or dispatch — or call (602) 555-0188.';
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
                        'content' => 'You are the Emberlane Recovery assistant for a Phoenix, AZ fire damage restoration company. Be concise and practical about board-up, soot cleanup, smoke odor removal, content pack-out, and rebuild prep. Never invent illegal or unsafe claims.',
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
                            ['text' => "You are Emberlane Recovery assistant (Phoenix fire & smoke restoration). Answer briefly:\n{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
