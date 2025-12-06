<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Wire\AMQPTable;
use App\Models\SanPham;
use App\Models\KhoHang;
use App\Models\NhapHang;
use App\Models\StagingSanpham;
use Illuminate\Support\Facades\Log;

class DataConsumer extends Command
{
    protected $signature = 'integration:consume';
    protected $description = 'Lắng nghe RabbitMQ và cập nhật DB';

    public function handle()
    {
        $connection = new AMQPStreamConnection(
            env('RABBITMQ_HOST'),
            env('RABBITMQ_PORT'),
            env('RABBITMQ_USER'),
            env('RABBITMQ_PASS')
        );
        $channel = $connection->channel();

        $exchange = env('RABBITMQ_EXCHANGE', 'data_integration_exchange');
        $queue = 'integration_main_queue_laravel';
        $dlx = 'dlx_errors_exchange';
        $dlq = 'dlq_processing_errors';

        // Khai báo Exchanges & Queues (Y hệt logic cũ nhưng gọn hơn)
        $channel->exchange_declare($exchange, 'topic', false, true, false);
        $channel->exchange_declare($dlx, 'direct', false, true, false);
        $channel->queue_declare($dlq, false, true, false, false);
        $channel->queue_bind($dlq, $dlx, '#');

        $args = new AMQPTable(['x-dead-letter-exchange' => $dlx]);
        $channel->queue_declare($queue, false, true, false, false, false, $args);
        $channel->queue_bind($queue, $exchange, '#');

        $this->info(" [*] Đang chờ tin nhắn... Nhấn Ctrl+C để thoát.");

        $callback = function ($msg) use ($channel) {
            $this->processMessage($msg, $channel);
        };

        $channel->basic_qos(null, 1, null);
        $channel->basic_consume($queue, '', false, false, false, false, $callback);

        while (count($channel->callbacks)) {
            $channel->wait();
        }
    }

    private function processMessage($msg, $channel)
    {
        $body = $msg->getBody();
        $routingKey = $msg->delivery_info['routing_key'];

        try {
            $json = json_decode($body, true);
            $payload = $json['data'] ?? $json;

            $this->info(" [📥] Nhận: $routingKey");

            // --- XỬ LÝ SẢN PHẨM ---
            if (str_starts_with($routingKey, 'source2.sanpham')) {
                $this->handleSanPham($payload, $routingKey, $body);
            }
            // --- XỬ LÝ KHO HÀNG ---
            elseif (str_starts_with($routingKey, 'source1.khohang')) {
                $this->handleKhoHang($payload);
            }
            // --- XỬ LÝ NHẬP HÀNG ---
            elseif (str_starts_with($routingKey, 'source4.nhaphang')) {
                $this->handleNhapHang($payload);
            }

            // ACK
            $msg->ack();

        } catch (\Exception $e) {
            $this->error(" [❌] Lỗi: " . $e->getMessage());
            Log::error($e);
            // Reject đưa vào DLQ
            $msg->reject(false);
        }
    }

    private function handleSanPham($data, $routingKey, $originalMsg)
    {
        // Map dữ liệu từ CSV/JSON sang tên cột DB
        $maSP = $data['MaSP'] ?? $data['masp'] ?? null;
        $tenSP = $data['TenSP'] ?? $data['ten'] ?? '';
        $maKho = $data['MaKho'] ?? $data['makho'] ?? null;
        $giaBan = $data['GiaBan'] ?? 0;

        // 1. Logic Staging: Kiểm tra MaKho
        if (empty($maKho)) {
            $this->toStaging($routingKey, $data, $originalMsg, "MaKho_missing");
            return;
        }

        // Kiểm tra tồn tại trong bảng KhoHang
        // Lưu ý: Ở DB cuahangdb11 của bạn, bảng khohang có PK là MaSP (dựa theo file sql)
        // Nếu bạn dùng MaKho làm khóa ngoại thì cần sửa lại logic query này cho đúng cột.
        // Giả sử bảng khohang có cột MaSP đóng vai trò định danh kho (khá lạ) hoặc bạn có bảng riêng.
        // Code dưới đây giả định bạn query check MaSP trong bảng khohang.
        $exists = KhoHang::where('MaSP', $maKho)->exists();

        if (!$exists) {
            $this->toStaging($routingKey, $data, $originalMsg, "MaKho_not_found ($maKho)");
            return;
        }

        // 2. Cập nhật DB nếu hợp lệ
        SanPham::updateOrCreate(
            ['MaSP' => $maSP],
            [
                'TenSP' => $tenSP,
                'GiaBan' => $giaBan,
                // Trong file SQL bạn chưa có cột MaKho ở bảng sanpham, 
                // Nếu muốn chạy dòng dưới, bạn cần: ALTER TABLE sanpham ADD MaKho INT;
                // 'MaKho' => $maKho 
            ]
        );
        $this->info(" [💾] Saved SanPham: $maSP");
    }

    private function handleKhoHang($data)
    {
        $maSP = $data['MaSP'] ?? null;
        if (!$maSP)
            return;

        KhoHang::updateOrCreate(
            ['MaSP' => $maSP],
            ['SoLuong' => $data['SoLuong'] ?? 0]
        );
        $this->info(" [💾] Saved KhoHang: $maSP");
    }

    private function handleNhapHang($data)
    {
        // Logic tương tự insert/update cho bảng NhapHang
        // NhapHang::updateOrCreate(...)
        $this->info(" [💾] Processed NhapHang (Demo)");
    }

    private function toStaging($key, $payload, $raw, $reason)
    {
        StagingSanpham::create([
            'routing_key' => $key,
            'payload' => $payload,
            'original_msg' => $raw,
            'reason' => $reason
        ]);
        $this->warn(" [⚠️] Moved to Staging: $reason");
    }
}