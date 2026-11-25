<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    protected array $faq = [
        "estimate" => "Spanlock Modular offers complimentary project consults across Charlotte–Piedmont. Most sessions take 60–90 minutes for program, crane access, and schedule goals. Call (704) 555-0193 or use the contact form.",
        "modular" => "Factory lead times for multifamily and commercial modules typically run 12–20 weeks after design lock, then a coordinated set sequence on site.",
        "set" => "Set day includes crane charts, escorts, weather caps, and gasket sequencing. We issue logistics packages so GC teams stay synchronized.",
        "multifamily" => "Multifamily stacks use repeatable modules with coordinated MEP risers. Corridor and core interfaces are documented early.",
        "permit" => "Most jurisdictions want modular design packages, third-party inspections, and site foundation permits. We align shop drawings with local review.",
        "hybrid" => "Hybrid projects keep elevators/stairs site-built while wings go modular. Interface details are owned in our BIM coordination package.",
        "cost" => "Modular commercial and multifamily packages vary widely by program; we price after schematic design and logistics review.",
        "warranty" => "Structural and factory craftsmanship is warranted for 2 years; manufacturer warranties cover systems and finishes as specified.",
        "schedule" => "Book consults 6–10 weeks ahead of design lock. Hurricane and heat seasons influence set windows — we plan weather caps accordingly.",
        "payment" => "We accept ACH, card, and check. Progress draws follow factory milestones: deposit, module complete, delivery/set, and final.",
    ];

    public function chat(string $message, string $context = 'public'): string
    {
        $message = trim($message);
        if ($message === '') {
            return 'Ask us anything about modular projects, pricing, timelines, or scheduling.';
        }

        if ($reply = $this->callProvider($message, $context)) {
            return $reply;
        }

        return $this->demoReply($message, $context);
    }

    public function generateContent(string $prompt, string $type = 'blog'): string
    {
        $system = match ($type) {
            'service' => 'Write a concise modular project service description for Spanlock Modular in Charlotte–Piedmont, NC.',
            'automation' => 'Suggest practical ERP automation ideas for a modular construction company.',
            'troubleshoot' => 'Help a modular construction company admin troubleshoot operations, scheduling, or inventory.',
            default => 'Write helpful blog content for customers about modular projects.',
        };

        if ($reply = $this->callProvider($prompt, $type, $system)) {
            return $reply;
        }

        return $this->demoContent($prompt, $type);
    }

    protected function callProvider(string $message, string $context, ?string $system = null): ?string
    {
        $system ??= 'You are the helpful assistant for Spanlock Modular, a modular construction company serving Charlotte–Piedmont, NC. Be concise, practical, and friendly. Never invent fake licenses.';

        $openaiKey = config('services.openai.key') ?: env('OPENAI_API_KEY');
        if ($openaiKey) {
            try {
                $response = Http::withToken($openaiKey)
                    ->timeout(25)
                    ->post('https://api.openai.com/v1/chat/completions', [
                        'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
                        'messages' => [
                            ['role' => 'system', 'content' => $system],
                            ['role' => 'user', 'content' => $message],
                        ],
                        'temperature' => 0.5,
                    ]);

                if ($response->successful()) {
                    return trim((string) data_get($response->json(), 'choices.0.message.content'));
                }
            } catch (\Throwable) {
                // fall through
            }
        }

        $geminiKey = config('services.gemini.key') ?: env('GEMINI_API_KEY');
        if ($geminiKey) {
            try {
                $response = Http::timeout(25)
                    ->post('https://generativelanguage.googleapis.com/v1beta/models/'.env('GEMINI_MODEL', 'gemini-1.5-flash').':generateContent?key='.$geminiKey, [
                        'contents' => [
                            ['parts' => [['text' => $system."\n\nUser: ".$message]]],
                        ],
                    ]);

                if ($response->successful()) {
                    return trim((string) data_get($response->json(), 'candidates.0.content.parts.0.text'));
                }
            } catch (\Throwable) {
                // fall through
            }
        }

        return null;
    }

    protected function demoReply(string $message, string $context): string
    {
        $lower = Str::lower($message);

        foreach ($this->faq as $key => $answer) {
            if (Str::contains($lower, $key) || Str::contains($lower, Str::plural($key))) {
                return $answer.' (Demo FAQ mode — add OPENAI_API_KEY or GEMINI_API_KEY for live AI.)';
            }
        }

        if (Str::contains($lower, ['price', 'cost', 'how much', 'quote', 'budget'])) {
            return $this->faq['cost'].' (Demo FAQ mode.)';
        }

        if (Str::contains($lower, ['book', 'appoint', 'when', 'avail', 'timeline'])) {
            return $this->faq['schedule'].' (Demo FAQ mode.)';
        }

        if ($context === 'troubleshoot') {
            return 'Check permit status, material lead times, and inspection holds first. Confirm SKUs on the job ticket match inventory reservations, then re-sync the field calendar. (Demo mode.)';
        }

        return "Thanks for reaching out to Spanlock Modular. We deliver multifamily, education, clinic, and commercial modular construction across Charlotte–Piedmont. Ask about estimates, set days, hybrids, or timelines — or call (704) 555-0193. (Demo FAQ mode.)";
    }

    protected function demoContent(string $prompt, string $type): string
    {
        return match ($type) {
            'service' => "## Crafted for {$prompt}\n\nSpanlock Modular sequences design, production, and finishes so your modular project feels intentional. Expect clear milestones and tidy jobsites across Charlotte–Piedmont, NC.",
            'automation' => "1. Auto-create design consults from web leads.\n2. Low-stock alerts for critical SKUs.\n3. Weather-based schedule suggestions.\n4. Invoice draft when milestones complete.\n5. Follow-up SMS 14 days after closeout.\n\nPrompt: {$prompt}",
            'troubleshoot' => "Likely causes for \"{$prompt}\": inspection hold, missing material reservation, or unpaid progress draw. Verify the job record, inventory pulls, and invoice status before reassigning crews.",
            default => "# {$prompt}\n\nCustomers often underestimate permit and production lead time. Design, engineer, produce, then set. Spanlock documents each stage so projects stay on schedule.\n\n(Demo generator — configure API keys for live content.)",
        };
    }
}
