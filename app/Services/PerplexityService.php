<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PerplexityService
{
    protected string $baseUrl = 'https://api.perplexity.ai/chat/completions';
    protected string $apiKey;
    protected string $systemPrompt = 'Your task is to create educational content outlines for teachers.

        Input data:
        Topic
        Subject
        Grade
        Focus area

        Based on this information, generate the outline of the educational material.

        The output must be in a JSON array format:
        The outline should consist of short topic titles.
        Depending on the subject, translate the text into a language corresponding to the language of the subject (standard language is Kazakh).';
    protected string $childSystemPrompt = 'Your task is to create educational content.

Input data:
Topic
Subject
Grade
Focus area

Based on this information, generate the educational material content.

The content should be up to 800 words.
Depending on the subject of study, translate the text into a language corresponding to the language of the subject (standard language is Kazakh).';
    public function __construct()
    {
        $this->apiKey = config('services.perplexity.api_key');
    }

    /**
     * Отправка сообщения в Perplexity API
     *
     * @param string $message
     * @param string $model (по умолчанию "llama-3.1-sonar-small-128k-online")
     * @return string|null
     */
    public function ask(string $userMessage, bool $isChild = false)
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Content-Type'  => 'application/json',
        ])->post($this->baseUrl, [
            'model'    => 'sonar',
            'messages' => [
                [
                    'role'    => 'system',
                    'content' => $isChild ? $this->childSystemPrompt : $this->systemPrompt,
                ],
                [
                    'role'    => 'user',
                    'content' => $userMessage,
                ],
            ],
            'temperature' => 0.7,
        ]);

        if ($response->failed()) {
            Log::error('Perplexity API error: ' . $response->body());
            return null;
        }

        $content = $response['choices'][0]['message']['content'] ?? null;
        // Оставляем только массив в $content убераем все лишнее
        if($isChild) {
            return $content;
        }
        $content = json_decode($content, true);

        return $content;
    }
}
