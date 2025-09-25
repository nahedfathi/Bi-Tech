<?php 
namespace App\Notifications;
use App\Notifications\NotificationInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

class SlackNotification implements NotificationInterface, ShouldQueue
{
    use Queueable;
    public function send(array $data): void
    {
        echo "Slack sent: " . $data['message'];
    }
}