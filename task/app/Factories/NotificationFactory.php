<?php
namespace App\Factories;

use App\Models\User;
use App\Models\NotificationPreference;
use App\Notifications\{EmailNotification, SmsNotification, SlackNotification, DatabaseNotification};

class NotificationFactory
{
    public function create(string $eventType, User $user): array
    {
        $channels = NotificationPreference::getPreferencesForUser($user->id, $eventType);

        $notifications = [];

        foreach ($channels as $channel) {
            switch ($channel) {
                case 'email':
                    $notifications[] = new EmailNotification();
                    break;
                case 'sms':
                    $notifications[] = new SmsNotification();
                    break;
                case 'slack':
                    $notifications[] = new SlackNotification();
                    break;
                case 'database':
                    $notifications[] = new DatabaseNotification();
                    break;
            }
        }

        return $notifications;
    }
}
