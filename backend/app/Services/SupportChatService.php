<?php

namespace App\Services;

use App\Models\SystemSetting;
use App\Models\WebsiteContent;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class SupportChatService
{
    /**
     * Answer a customer support question using site knowledge.
     * Uses OpenAI when OPENAI_API_KEY is set; otherwise rule-based replies.
     *
     * @param  list<array{role:string,content:string}>  $history
     * @return array{reply:string,source:string}
     */
    public function reply(string $message, array $history = []): array
    {
        $message = trim($message);
        if ($message === '') {
            return [
                'reply' => 'Please type a short question about shopping, quotations, registration, or our company.',
                'source' => 'validation',
            ];
        }

        $knowledge = $this->buildKnowledge();
        $apiKey = trim((string) env('OPENAI_API_KEY', ''));

        if ($apiKey !== '') {
            try {
                return [
                    'reply' => $this->replyWithOpenAi($apiKey, $message, $history, $knowledge),
                    'source' => 'openai',
                ];
            } catch (\Throwable $e) {
                // Fall through to local knowledge answers
            }
        }

        return [
            'reply' => $this->replyFromKnowledge($message, $knowledge),
            'source' => 'knowledge',
        ];
    }

    private function buildKnowledge(): array
    {
        $companyName = SystemSetting::get('company_name', 'iRACK IT Solution') ?: 'iRACK IT Solution';
        $address = SystemSetting::get('company_address', '3rd Floor, Wastina Commercial Center, General Wingate St, Addis Ababa');
        $phone = SystemSetting::get('company_phone', '+251 94 642 8560');
        $email = SystemSetting::get('company_email', 'dagimw@iracktech.com');
        $description = SystemSetting::get('company_description', '');
        $about = WebsiteContent::where('slug', 'about-us')->where('is_published', true)->first();

        return [
            'company_name' => $companyName,
            'address' => $address,
            'phone' => $phone,
            'email' => $email,
            'description' => $description,
            'about_title' => $about?->title,
            'about_subtitle' => $about?->subtitle,
            'about_content' => Str::limit(strip_tags((string) ($about?->content ?? '')), 1200),
            'faqs' => [
                [
                    'keys' => ['quote', 'rfq', 'quotation', 'cart', 'basket'],
                    'answer' => "To request a quotation:\n1) Open Shop / Catalog\n2) Add products to the Quotation Cart\n3) Open the cart and submit your RFQ with company contact details\n4) Sales receives the request and can send a formal quotation PDF by email.",
                ],
                [
                    'keys' => ['compare', 'comparison'],
                    'answer' => "To compare products:\n1) On any product card, click the compare (scale) icon\n2) Select up to 4 models\n3) Open Compare from the floating bar or header to view specs side-by-side.",
                ],
                [
                    'keys' => ['register', 'registration', 'company account'],
                    'answer' => "To register your company:\n1) Go to About or /register\n2) Complete the company registration form\n3) Sales reviews it under Admin → Registered Companies\nNote: this does not create a staff login; it stores procurement contact details.",
                ],
                [
                    'keys' => ['contact', 'phone', 'email', 'office', 'location', 'map', 'address', 'visit'],
                    'answer' => "{$companyName} office:\nAddress: {$address}\nPhone: {$phone}\nEmail: {$email}\nHours: Monday–Saturday, 8:30 AM – 6:00 PM EAT.\nYou can also use the Contact page or the map on About/Home.",
                ],
                [
                    'keys' => ['catalog', 'shop', 'product', 'browse', 'buy'],
                    'answer' => "Browse hardware under Shop/Catalog. Filter by category or brand, open a product for specs/datasheet, then add items to the Quotation Cart. Pricing may show as Request quote when list prices are hidden.",
                ],
                [
                    'keys' => ['about', 'company', 'who are you', 'irack'],
                    'answer' => trim(($about?->subtitle ?: '')."\n\n".($about?->content ?: $description ?: "{$companyName} supplies enterprise IT hardware including servers, networking, storage, UPS, and racks.")),
                ],
                [
                    'keys' => ['login', 'staff', 'admin', 'portal'],
                    'answer' => 'The Staff Portal is for iRACK employees only (Admin login). Customers do not need an account to browse, compare, register a company, or submit an RFQ.',
                ],
                [
                    'keys' => ['brand', 'partner', 'manufacturer'],
                    'answer' => 'Authorized partner brands are listed on the Brands page and on the home Partners section. Click a brand to filter the catalog.',
                ],
            ],
        ];
    }

    private function replyFromKnowledge(string $message, array $knowledge): string
    {
        $normalized = Str::lower($message);

        foreach ($knowledge['faqs'] as $faq) {
            foreach ($faq['keys'] as $key) {
                if (str_contains($normalized, Str::lower($key))) {
                    return trim($faq['answer']);
                }
            }
        }

        if (preg_match('/\b(hi|hello|hey|selam|good morning|good afternoon)\b/i', $message)) {
            return "Hello — I’m the {$knowledge['company_name']} showroom assistant. I can help with:\n• Browsing / quoting products\n• Comparing models\n• Company registration\n• Office contact & location\nWhat would you like to do?";
        }

        return "I can help with showroom steps and company information.\nTry asking about: quotation / RFQ, compare products, register company, office location, or about {$knowledge['company_name']}.\n\nFor a human reply, contact {$knowledge['phone']} or {$knowledge['email']}.";
    }

    /**
     * @param  list<array{role:string,content:string}>  $history
     */
    private function replyWithOpenAi(string $apiKey, string $message, array $history, array $knowledge): string
    {
        $system = "You are a helpful customer support assistant for {$knowledge['company_name']}, an enterprise IT hardware showroom (servers, networking, storage, UPS, racks) in Addis Ababa.\n"
            ."Answer ONLY about using this website and company information. Be concise and step-by-step.\n"
            ."Do not invent prices, stock counts, passwords, or confidential admin data.\n"
            ."If unsure, direct the user to {$knowledge['phone']} or {$knowledge['email']}.\n\n"
            ."Company facts:\n"
            ."- Address: {$knowledge['address']}\n"
            ."- Phone: {$knowledge['phone']}\n"
            ."- Email: {$knowledge['email']}\n"
            ."- Description: {$knowledge['description']}\n"
            ."- About: {$knowledge['about_title']} — {$knowledge['about_subtitle']}\n"
            ."{$knowledge['about_content']}\n\n"
            ."Site steps:\n"
            .collect($knowledge['faqs'])->pluck('answer')->implode("\n---\n");

        $messages = [
            ['role' => 'system', 'content' => $system],
        ];

        foreach (array_slice($history, -6) as $turn) {
            $role = ($turn['role'] ?? '') === 'assistant' ? 'assistant' : 'user';
            $content = trim((string) ($turn['content'] ?? ''));
            if ($content !== '') {
                $messages[] = ['role' => $role, 'content' => Str::limit($content, 800)];
            }
        }
        $messages[] = ['role' => 'user', 'content' => Str::limit($message, 1000)];

        $response = Http::withToken($apiKey)
            ->timeout(25)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
                'temperature' => 0.3,
                'max_tokens' => 400,
                'messages' => $messages,
            ]);

        if (!$response->successful()) {
            throw new \RuntimeException('OpenAI request failed: '.$response->status());
        }

        $reply = trim((string) data_get($response->json(), 'choices.0.message.content', ''));
        if ($reply === '') {
            throw new \RuntimeException('Empty OpenAI reply');
        }

        return $reply;
    }
}
