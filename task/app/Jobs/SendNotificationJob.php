<?php 
namespace App\Jobs;

use App\Notifications\NotificationInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected NotificationInterface $notification;
    protected array $data;

    public function __construct(NotificationInterface $notification, array $data)
    {
        $this->notification = $notification;
        $this->data = $data;
    }

    public function handle(): void
    {
        $this->notification->send($this->data);
    }
    public function failed(\Throwable $exception): void
    {
        Log::error('Notification job failed: '.$exception->getMessage());
    }
}
