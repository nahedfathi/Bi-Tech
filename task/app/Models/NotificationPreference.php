<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationPreference extends Model
{
    protected $fillable = ['user_id', 'event_type', 'channels'];

    public static function getPreferencesForUser(int $userId, string $eventType): array
    {
        $pref = self::where('user_id', $userId)
            ->where('event_type', $eventType)
            ->first();

        return $pref ? json_decode($pref->channels, true) : ['email']; 
    }
}
