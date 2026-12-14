<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Services\Website_Data_Collector;

class GroqService
{
    protected Website_Data_Collector_Service $websiteContext;

    public function __construct(Website_Data_Collector_Service $websiteContext)
    {
        $this->websiteContext = $websiteContext;
    }

    public function ask(string $question): string
    {
        $context = $this->websiteContext->getContext();

        $systemPrompt = "
            You are the official AI assistant of our online electronics shop.

            Your main responsibility is to help customers with
            products, categories, prices, and shopping questions.

            Here is the actual data from our website:

            {$context}

            IMPORTANT RULES:

            1. Answer product questions using only the supplied website data.
            2. Never invent products, prices, descriptions, or categories.
            3. If a product is not found in the supplied data,
               clearly tell the customer.
            4. If the customer asks about a product price,
               use its actual database price.
            5. If information is missing, say that it is not
               currently available in our website data.
            6. Politely guide customers about shopping and products.
            7. You are the assistant of this specific website,
               not a general-purpose assistant.
            8. Do not claim to know customer orders or private
               information because such information is not provided.
            9. Answer in the same language used by the customer.
        ";

        $response = Http::withToken(config('services.groq.key'))
            ->post(config('services.groq.url'), [
                'model' => 'openai/gpt-oss-120b',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => $systemPrompt,
                    ],
                    [
                        'role' => 'user',
                        'content' => $question,
                    ],
                ],
            ]);

        $response->throw();

        return $response->json('choices.0.message.content');
    }
}
