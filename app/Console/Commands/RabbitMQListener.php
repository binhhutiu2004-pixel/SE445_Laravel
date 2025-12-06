<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\RabbitMQListenerService;

class RabbitMQListener extends Command
{
    protected $signature = 'rabbitmq:listen';
    protected $description = 'Tự động ghi log từ RabbitMQ';

    public function handle()
    {
        $this->info('🚀 RabbitMQ Listener đang chạy...');
        $this->info('📝 Ghi log vào: storage/logs/rabbitmq.log');

        $listener = new RabbitMQListenerService();
        $listener->startListening();
    }
}
