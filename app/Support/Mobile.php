<?php

namespace App\Support;

use App\Models\User;
use Native\Mobile\Facades\Dialog;
use Native\Mobile\Facades\Haptics;
use Native\Mobile\Facades\PushNotifications;
use Native\Mobile\Facades\System;
use Throwable;

/**
 * Thin guard around NativePHP so the mobile Blade views also render in a plain
 * browser (dev preview / PWA) where the native bridge is absent. Every
 * native-only call is gated behind isNative() and wrapped so it can never break
 * a normal HTTP response.
 */
class Mobile
{
    /**
     * Which mobile experience a user gets:
     *  - 'super'  platform super-admin (cross-tenant)
     *  - 'staff'  has at least one "manage *" permission in their mosque
     *  - 'member' ordinary congregant
     *
     * Must be called within the tenant (team) context so permissions resolve.
     */
    public static function persona(User $user): string
    {
        if ($user->is_super_admin) {
            return 'super';
        }

        return $user->getAllPermissions()->isNotEmpty() ? 'staff' : 'member';
    }

    public static function isNative(): bool
    {
        try {
            return System::isMobile();
        } catch (Throwable) {
            return false;
        }
    }

    /** Short confirmation buzz after an action (no-op off-device). */
    public static function haptic(): void
    {
        if (! static::isNative()) {
            return;
        }

        try {
            Haptics::vibrate();
        } catch (Throwable) {
            // ignore — haptics are best-effort
        }
    }

    /** Native toast feedback (no-op off-device). */
    public static function toast(string $message): void
    {
        if (! static::isNative()) {
            return;
        }

        try {
            Dialog::toast($message);
        } catch (Throwable) {
            // ignore
        }
    }

    /** Ask the OS to enroll for push notifications (no-op off-device). */
    public static function enrollPush(): void
    {
        if (! static::isNative()) {
            return;
        }

        try {
            PushNotifications::enroll();
        } catch (Throwable) {
            // ignore
        }
    }
}
