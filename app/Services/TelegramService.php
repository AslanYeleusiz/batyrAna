<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Jobs\SendTelegramMessage;

class TelegramService
{
    private $botToken;
    private $baseUrl;

    public function __construct()
    {
        $this->botToken = config('services.telegram.bot_token');
        $this->baseUrl = "https://api.telegram.org/bot{$this->botToken}";
    }

    /**
     * Отправить сообщение пользователю
     */
    public function sendMessage($chatId, $text, $parseMode = 'HTML', $photo = null)
    {
        if (!$this->botToken) {
            Log::warning('TELEGRAM_BOT_TOKEN not set');
            return false;
        }

        // Важно: НЕ вызываем ->wait()
        SendTelegramMessage::dispatch($chatId, $text, 'HTML', $photo);

        return true; // сразу выходим
    }

    public function sendMessageByUserId($userId, $text, $parseMode = 'HTML')
    {
        $user = User::find($userId);
        if ($user && $user->chat_id) {
            return $this->sendMessage($user->chat_id, $text, $parseMode);
        }
        return false;
    }

    /**
     * Получить информацию о боте
     */
    public function getBotInfo()
    {
        try {
            $response = Http::get("{$this->baseUrl}/getMe");

            if ($response->successful()) {
                return $response->json()['result'];
            }

            return false;
        } catch (\Exception $e) {
            Log::error('Error getting bot info: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Установить webhook
     */
    public function setWebhook($url, $secretToken = null)
    {
        try {
            $data = [
                'url' => $url,
                'allowed_updates' => ['message', 'callback_query']
            ];

            if ($secretToken) {
                $data['secret_token'] = $secretToken;
            }

            $response = Http::post("{$this->baseUrl}/setWebhook", $data);

            if ($response->successful()) {
                return $response->json();
            }

            return false;
        } catch (\Exception $e) {
            Log::error('Error setting webhook: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Получить информацию о webhook
     */
    public function getWebhookInfo()
    {
        try {
            $response = Http::get("{$this->baseUrl}/getWebhookInfo");

            if ($response->successful()) {
                return $response->json()['result'];
            }

            return false;
        } catch (\Exception $e) {
            Log::error('Error getting webhook info: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Отправить сообщение всем пользователям с chat_id
     */
    public function sendMessageToAll($text, $parseMode = 'HTML', $photo = null)
    {
        $users = User::whereNotNull('chat_id')->get();
        foreach ($users as $user) {
            $this->sendMessage($user->chat_id, $text, $parseMode, $photo);
        }
    }
}
