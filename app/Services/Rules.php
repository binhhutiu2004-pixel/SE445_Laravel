<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Services\RabbitMQPublisherService;

class MyRule implements Rule
{
    public function passes($attribute, $value)
    {
        // logic rule của bạn
        $ok = /* ... */ true;

        // log kết quả / dữ liệu lên RabbitMQ
        try {
            $publisher = new RabbitMQPublisherService();
            $publisher->publish('app.rules.my_rule', [
                'attribute' => $attribute,
                'value' => $value,
                'result' => $ok,
                'time' => now()->toDateTimeString(),
            ]);
            $publisher->close();
        } catch (\Throwable $e) {
            // tránh làm vỡ flow nếu RabbitMQ lỗi
            \Log::error('RabbitMQ publish failed: '.$e->getMessage());
        }

        return $ok;
    }

    public function message()
    {
        return 'The validation failed.';
    }
}
