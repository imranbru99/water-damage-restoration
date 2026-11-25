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
            'q' => 'emergency flood water extraction pump standing water',
            'a' => 'Call TideVault at (713) 555-0147 for 24/7 dispatch. We extract standing water with truck-mount or portable pumps, then stage drying equipment in the same visit when access allows.',
        ],
        [
            'q' => 'how long dry drying time dehumidifier air mover mold',
            'a' => 'Most residential losses dry in 3–5 days with proper LGR dehumidifiers and air movers, depending on materials and Houston humidity. We monitor moisture daily and stop when readings hit dry standard — not on a fixed calendar.',
        ],
        [
            'q' => 'cost price estimate insurance claim',
            'a' => 'Scope depends on category of water, square footage affected, and materials removed. TideVault documents the loss for insurance and provides written estimates after inspection. Emergency mitigation often starts under claim authorization.',
        ],
        [
            'q' => 'sewage backup black water category 3',
            'a' => 'Sewage and contaminated water are Category 3. We use PPE, containment, proper disposal, and remove porous materials that cannot be restored before antimicrobial treatment and structural drying.',
        ],
        [
            'q' => 'burst pipe leak ceiling carpet hardwood',
            'a' => 'Shut off the water source if safe, avoid electrical hazards, and call us. We extract, lift or remove wet carpet when needed, check subfloors and wall cavities, and set a drying plan for hardwood or pad.',
        ],
        [
            'q' => 'houston harris county service area schedule',
            'a' => 'TideVault serves Houston, Harris County, and nearby Gulf Coast suburbs. Emergency crews run 24/7; routine assessments are usually same-day or next-day depending on storm volume.',
        ],
        [
            'q' => 'what to do after water damage steps',
            'a' => '1) Stop the source if safe. 2) Avoid standing water near outlets. 3) Move dry contents up. 4) Photograph damage. 5) Call TideVault for extraction and moisture mapping before mold growth accelerates.',
        ],
        [
            'q' => 'content pack out furniture documents restoration',
            'a' => 'We inventory salvageable contents, pack out when rooms must clear for drying, and coordinate cleaning or specialty drying for furniture and documents when restoration is realistic.',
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
            'blog' => "Write a concise SEO blog post outline and intro for a water damage restoration company about: {$prompt}",
            'description' => "Write a compelling service description for water damage restoration: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a water damage restoration SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this water restoration operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching TideVault Restoration. We provide 24/7 water extraction, structural drying, flood and sewage cleanup across Houston and Harris County. Ask about drying times, insurance docs, or dispatch — or call (713) 555-0147.';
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
                        'content' => 'You are the TideVault Restoration assistant for a Houston, TX water damage restoration company. Be concise and practical about emergency extraction, structural drying, flood/sewage cleanup, and content recovery. Never invent illegal or unsafe claims.',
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
                            ['text' => "You are TideVault Restoration assistant (Houston water damage). Answer briefly:\n{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}