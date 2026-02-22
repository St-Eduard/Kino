<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class ResetDailyTicketLimit extends Command
{
    protected $signature = 'tickets:reset-daily-limit';
    protected $description = 'Сброс дневного лимита покупки билетов';

    public function handle()
    {
        // Очищаем кеш дневных лимитов (если используется)
        Cache::forget('daily_ticket_limits');
        
        // Логируем сброс
        \Log::info('Дневной лимит билетов сброшен ' . now()->format('Y-m-d H:i:s'));
        
        $this->info('Дневной лимит билетов успешно сброшен');
    }
}