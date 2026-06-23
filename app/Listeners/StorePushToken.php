<?php

namespace App\Listeners;

use Illuminate\Support\Facades\Auth;
use Native\Mobile\Events\PushNotification\TokenGenerated;

/**
 * Persist the device push token against the signed-in user when NativePHP
 * reports a successful enrollment.
 */
class StorePushToken
{
    public function handle(TokenGenerated $event): void
    {
        if ($user = Auth::user()) {
            $user->forceFill(['push_token' => $event->token])->save();
        }
    }
}
