<?php

namespace App\Services;

class TelegramService
{
    public function sendMessage(string $message)
    {
        // Estrutura pronta para integração Telegram Bot API
        \Log::info('Telegram message sent: ' . $message);
        return true;
    }

    public function sendPhoto(string $photoUrl, string $caption)
    {
        // Estrutura pronta para integração Telegram Bot API
        \Log::info('Telegram photo sent: ' . $photoUrl);
        return true;
    }
}
