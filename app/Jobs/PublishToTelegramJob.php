<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class PublishToTelegramJob implements ShouldQueue
{
    use Queueable;

    protected $publicationId;

    /**
     * Create a new job instance.
     */
    public function __construct($publicationId = null)
    {
        $this->publicationId = $publicationId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $telegramService = new \App\Services\TelegramService();
        $message = "Produto agendado publicado.";
        if ($this->publicationId) {
            $message .= " ID: " . $this->publicationId;
        }
        $telegramService->sendMessage($message);
    }
}
