<?php

namespace App\Services;

use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Wire\AMQPTable;
use Illuminate\Support\Facades\Log;

class RabbitMQListenerService
{
    private $connection;
    private $channel;

    public function __construct()
    {
        $this->connection = new AMQPStreamConnection(
            env('RABBITMQ_HOST'),
            env('RABBITMQ_PORT'),
            env('RABBITMQ_USER'),
            env('RABBITMQ_PASS')
        );
        $this->channel = $this->connection->channel();
    }

    public function startListening()
    {
        try {
            $exchange = env('RABBITMQ_EXCHANGE', 'data_integration_exchange');
            $queue = 'integration_main_queue_laravel';
            $dlx = 'dlx_errors_exchange';
            $dlq = 'dlq_processing_errors';

            // Khai báo Exchanges & Queues
            $this->channel->exchange_declare($exchange, 'topic', false, true, false);
            $this->channel->exchange_declare($dlx, 'direct', false, true, false);
            $this->channel->queue_declare($dlq, false, true, false, false);
            $this->channel->queue_bind($dlq, $dlx, '#');

            $args = new AMQPTable(['x-dead-letter-exchange' => $dlx]);
            $this->channel->queue_declare($queue, false, true, false, false, false, $args);
            $this->channel->queue_bind($queue, $exchange, '#');

            Log::channel('rabbitmq')->info("✅ Listener started - Monitoring queue: $queue");

            $callback = function ($msg) {
                $this->logMessage($msg);
                $msg->ack();
            };

            $this->channel->basic_qos(null, 1, null);
            $this->channel->basic_consume($queue, '', false, false, false, false, $callback);

            while (count($this->channel->callbacks)) {
                $this->channel->wait();
            }

        } catch (\Exception $e) {
            Log::channel('rabbitmq')->error("Listener Error: " . $e->getMessage());
        }
    }

    private function logMessage($msg)
    {
        try {
            $body = $msg->getBody();
            $routingKey = $msg->delivery_info['routing_key'];
            $json = json_decode($body, true);
            $payload = $json['data'] ?? $json;

            // Ghi log chi tiết
            Log::channel('rabbitmq')->info("📥 [RECEIVED]", [
                'timestamp' => now()->format('Y-m-d H:i:s.u'),
                'routing_key' => $routingKey,
                'queue' => $msg->delivery_info['consumer_tag'],
                'delivery_tag' => $msg->delivery_info['delivery_tag'],
                'data' => $payload
            ]);

            // Ghi log thống kê
            Log::channel('rabbitmq')->info("📊 [STATS]", [
                'message_count' => count((array)$payload),
                'body_size' => strlen($body),
                'content_type' => $msg->get('content_type')
            ]);

        } catch (\Exception $e) {
            Log::channel('rabbitmq')->error("Error logging message: " . $e->getMessage());
        }
    }

    public function close()
    {
        $this->channel->close();
        $this->connection->close();
    }
}
