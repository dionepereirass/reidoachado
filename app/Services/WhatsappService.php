<?php

namespace App\Services;

class WhatsappService
{
    public function sendMessage(string $message)
    {
        // Estrutura pronta para futura integração
        \Log::info('Whatsapp message prepared: ' . $message);
        return true;
    }
}
