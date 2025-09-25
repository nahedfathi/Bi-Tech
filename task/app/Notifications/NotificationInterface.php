<?php 
namespace App\Notifications;

interface NotificationInterface
{
    public function send(array $data): void;
}