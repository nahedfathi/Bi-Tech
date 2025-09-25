<?php
namespace App\Services;

use App\Factories\NotificationFactory;
use App\Jobs\SendNotificationJob;
use App\Models\User;

class NotificationService
{
    public function sendNotification(string $eventType, User $user, array $data): array
    {
        $factory = new NotificationFactory();
        $notifications = $factory->create($eventType, $user);

        $results = [];
        foreach ($notifications as $notification) {
            try {
                dispatch(new SendNotificationJob($notification, $data));
                $results[] = ['channel' => get_class($notification), 'status' => 'success'];
            } catch (\Exception $e) {
                $results[] = ['channel' => get_class($notification), 'status' => 'failed', 'error' => $e->getMessage()];
            }
        }
        return $results;
    }
}
