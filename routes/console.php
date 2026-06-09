<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

use Illuminate\Support\Facades\Schedule;
use App\Models\Publication;
use Carbon\Carbon;
use App\Jobs\PublishToTelegramJob;

// Agendamento das publicações
Schedule::call(function () {
    \Log::info('Verificando agendamentos para Telegram / WhatsApp');
    $now = Carbon::now('America/Sao_Paulo');
    $publications = Publication::where('status', 'Agendado')
        ->where('data', '<=', $now->toDateString())
        ->where('hora', '<=', $now->toTimeString())
        ->get();

    foreach ($publications as $pub) {
        if ($pub->canal === 'Telegram') {
            PublishToTelegramJob::dispatch($pub->id);
        }
        $pub->status = 'Publicado';
        $pub->save();
    }
})->everyMinute();
