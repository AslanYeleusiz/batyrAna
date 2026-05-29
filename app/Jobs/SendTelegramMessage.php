<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;

class SendTelegramMessage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $chatId;
    protected $text;
    protected $parseMode;
    protected $photo;

    /**
     * Создаём Job с нужными данными.
     */
    public function __construct($chatId, $text, $parseMode = 'HTML', $photo = null)
    {
        $this->chatId = $chatId;
        $this->text = $text;
        $this->parseMode = $parseMode;
        $this->photo = $photo;
    }

    /**
     * Код, который выполнится в фоне.
     */
    public function handle(): void
    {
        $token = config('services.telegram.bot_token');
        $baseUrl = "https://api.telegram.org/bot{$token}";

        if ($this->photo) {
            Http::post("{$baseUrl}/sendPhoto", [
                'chat_id' => $this->chatId,
                'photo' => $this->photo,
                'caption' => $this->text,
                'parse_mode' => $this->parseMode,
            ]);
        } else {
            Http::post("{$baseUrl}/sendMessage", [
                'chat_id' => $this->chatId,
                'text' => $this->text,
                'parse_mode' => $this->parseMode,
            ]);
        }
    }
}
