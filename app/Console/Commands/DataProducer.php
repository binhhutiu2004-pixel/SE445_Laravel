<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DataProducer extends Command
{
    protected $signature = 'integration:produce';
    protected $description = 'Đọc dữ liệu từ MySQL và CSV gửi lên RabbitMQ';

    public function handle()
    {
        $connection = $this->getRabbitConnection();
        $channel = $connection->channel();
        $exchange = env('RABBITMQ_EXCHANGE', 'data_integration_exchange');

        $channel->confirm_select();
        $channel->exchange_declare($exchange, 'topic', false, true, false);

        $this->info("✅ Connected to RabbitMQ. Exchange: $exchange");

        // 1. Nguồn MySQL (Ví dụ lấy từ bảng khohang cũ để đồng bộ)
        // Lưu ý: Bạn cần điều chỉnh query tùy theo logic thực tế muốn lấy gì
        $this->info("--- Processing MySQL Source: khohang ---");
        $rows = DB::table('khohang')->get(); // Dùng Query Builder thay vì PDO
        foreach ($rows as $row) {
            $this->publishMessage($channel, $exchange, 'source1.khohang', (array) $row);
        }

        // 2. Nguồn CSV
        $csvFiles = [
            ['file' => 'sanpham.csv', 'key' => 'source2.sanpham'],
            ['file' => 'nhaphang.csv', 'key' => 'source4.nhaphang'],
            ['file' => 'KhoHang (3).csv', 'key' => 'source1.khohang_csv'],
        ];

        foreach ($csvFiles as $csv) {
            $path = storage_path('app/csv/' . $csv['file']);
            if (!file_exists($path)) {
                $this->error("File not found: " . $csv['file']);
                continue;
            }

            $this->info("--- Processing CSV: {$csv['file']} ---");
            $this->processCsv($channel, $exchange, $path, $csv['key']);
        }

        $channel->close();
        $connection->close();
        $this->info("🎉 Hoàn tất gửi dữ liệu!");
    }

    private function processCsv($channel, $exchange, $filePath, $routingKey)
    {
        if (($handle = fopen($filePath, 'r')) !== false) {
            $header = fgetcsv($handle);
            // Xử lý BOM nếu có (lỗi phổ biến khi đọc CSV UTF-8)
            $header[0] = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $header[0]);

            while (($row = fgetcsv($handle)) !== false) {
                if (count($header) == count($row)) {
                    $data = array_combine($header, $row);
                    $this->publishMessage($channel, $exchange, $routingKey, $data);
                }
            }
            fclose($handle);
        }
    }

    private function publishMessage($channel, $exchange, $routingKey, $data)
    {
        $payload = [
            'source' => 'laravel_producer',
            'data' => $data,
            'ts' => now()->toIso8601String()
        ];

        $msg = new AMQPMessage(json_encode($payload), [
            'content_type' => 'application/json',
            'delivery_mode' => AMQPMessage::DELIVERY_MODE_PERSISTENT
        ]);

        $channel->basic_publish($msg, $exchange, $routingKey);
        $this->line(" [📤] Sent to <$routingKey>");
    }

    private function getRabbitConnection()
    {
        return new AMQPStreamConnection(
            env('RABBITMQ_HOST'),
            env('RABBITMQ_PORT'),
            env('RABBITMQ_USER'),
            env('RABBITMQ_PASS')
        );
    }
}