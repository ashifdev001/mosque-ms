# Mosque SaaS — Mobile App (NativePHP)

A native iOS/Android app built with **NativePHP for Mobile**. The app bundles a
PHP runtime and serves this Laravel codebase inside a native shell, so the whole
UI is plain Blade + Livewire + Tailwind — no separate JS app.

## Personas (one app, role-aware)

The native app opens at `NATIVEPHP_START_URL=/m`. After login the experience
adapts to who you are:

| Persona | Who | Home | Tabs |
|---------|-----|------|------|
| **Member / Congregant** | mosque user with no management permissions | `/m` congregant home | Home · Prayer · Give · Events · Me |
| **Staff** | imam / treasurer / secretary / madrasa-teacher / admin … | `/m` + a **Manage** tab | Home · Prayer · Manage · Events · Me |
| **Super-admin** | platform admin (`is_super_admin`) | `/m/admin` cross-tenant overview | Overview |

Tenancy is **not** subdomain-based on mobile (a bundled runtime has no
subdomain). Instead `App\Http\Middleware\SetMobileTenant` derives the active
mosque from the signed-in user's `mosque_id`. Super-admins operate cross-tenant.

Staff capabilities are gated by the same spatie permissions as the web panel
(`manage donations`, `manage announcements`, `manage members`, `manage madrasa`),
so a treasurer sees “Record donation” but not “Members”.

## Run it

### Preview in a browser (no device needed)
```bash
php artisan serve
# open http://localhost:8000/m
```
Log in with any seeded account (password: `password`):
- Member-style: `admin@masjid-noor.test` (admin → also has the Manage tab)
- Treasurer (staff, limited): `treasurer@masjid-noor.test`
- Super-admin: `admin@mosqueapp.test`

### Run on a device / emulator
Your machine already has Xcode, Android Studio, Gradle, Java and CocoaPods
(verify any time with `php artisan native:debug`).

```bash
# Hot-reloading dev run (scan the QR with the NativePHP dev client, or):
php artisan native:run android      # or: ios

# Open the generated native project in the IDE:
php artisan native:open

# Build a distributable package:
php artisan native:package
```

> **License:** building/shipping the **mobile** runtime requires a NativePHP
> Mobile license key (set as `NATIVEPHP_LICENSE_KEY` / via `native:credentials`).
> The browser preview above needs no license.

## Native features (progressive — degrade safely off-device)

All native calls are guarded by `App\Support\Mobile::isNative()` so the same
views work in the browser preview:

- **Biometric unlock** — `App\Livewire\Mobile\Login` saves the user id in the OS
  keychain (`SecureStorage`) after a password login; Face ID / fingerprint then
  resumes the session via the `Biometric\Completed` event.
- **Push notifications** — enrolled on home load; the device token is captured by
  `App\Listeners\StorePushToken` (listening for `PushNotification\TokenGenerated`)
  and saved to `users.push_token`.
- **Haptics + toasts** — fired on donations, posting announcements, marking fees.

## Configuration

Key `.env` values (see also `config/nativephp.php`):

```
NATIVEPHP_APP_ID=com.techexactly.mosque
NATIVEPHP_START_URL=/m
NATIVEPHP_APP_VERSION=1.0.0
NATIVEPHP_DEEPLINK_SCHEME=mosque
NATIVEPHP_ANDROID_COLOR_PRIMARY="#059669"   # emerald brand
```

## Where things live

```
routes/mobile.php                      # all /m routes
app/Http/Middleware/SetMobileTenant.php # mobile tenancy
app/Http/Controllers/Mobile/*          # screen controllers
app/Livewire/Mobile/Login.php          # password + biometric login
app/Support/Mobile.php                 # native guards (isNative/haptic/toast/persona)
app/Listeners/StorePushToken.php       # push token capture
resources/views/mobile/                # layouts, screens, partials
resources/views/components/mobile/     # header, card, tile, empty
resources/views/livewire/mobile/login.blade.php
tests/Feature/MobileAppTest.php        # 8 tests across all personas
```

## UI note

The mobile UI currently loads Tailwind via the Play CDN for fast iteration and a
polished look out of the box. For a fully offline production binary, compile
Tailwind through the project's Vite pipeline and swap the CDN `<script>` in
`resources/views/mobile/layouts/base.blade.php` for the built stylesheet.
