<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RealtimeNotification implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $userId;
    public string $title;
    public string $message;
    public string $url;
    public string $type;
    public string $time;

    public function __construct(int $userId, string $title, string $message, string $url = '', string $type = 'info')
    {
        $this->userId = $userId;
        $this->title = $title;
        $this->message = $message;
        $this->url = $url;
        $this->type = $type;
        $this->time = now()->format('H:i');
    }

    /**
     * Safe helper: đẩy thông báo WebSocket tức thì (không làm gián đoạn luồng chính nếu mất mạng)
     */
    public static function push(?int $userId, string $title, string $message, string $url = '', string $type = 'info'): void
    {
        if (!$userId || $userId <= 0) {
            return;
        }
        if (config('broadcasting.default') !== 'pusher' || empty(config('broadcasting.connections.pusher.key'))) {
            return;
        }
        try {
            broadcast(new self($userId, $title, $message, $url, $type));
        } catch (\Throwable $e) {
            \Log::warning('RealtimeNotification broadcast failed: ' . $e->getMessage());
        }
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('user.' . $this->userId),
        ];
    }

    public function broadcastAs(): string
    {
        return 'notification.new';
    }

    public function broadcastWith(): array
    {
        return [
            'title' => $this->title,
            'message' => $this->message,
            'url' => $this->url,
            'type' => $this->type,
            'time' => $this->time,
        ];
    }
}
