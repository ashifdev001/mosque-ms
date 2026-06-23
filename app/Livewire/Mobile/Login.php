<?php

namespace App\Livewire\Mobile;

use App\Models\User;
use App\Support\Mobile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;
use Native\Mobile\Events\Biometric\Completed;
use Native\Mobile\Facades\Biometrics;
use Native\Mobile\Facades\SecureStorage;
use Throwable;

/**
 * Mobile login screen.
 *
 * Password login is the always-available path. On a native device, if the user
 * previously logged in and enabled biometric unlock, their id is kept in the OS
 * secure keystore and Face ID / fingerprint can resume the session — the
 * password fields stay as a fallback.
 */
class Login extends Component
{
    public string $email = '';
    public string $password = '';
    public bool $remember = true;

    public bool $isNative = false;
    public bool $biometricReady = false;
    public ?string $rememberedEmail = null;

    public function mount(): void
    {
        $this->isNative = Mobile::isNative();

        if ($this->isNative) {
            $this->rememberedEmail = $this->secureGet('mobile_email');
            $this->biometricReady = $this->rememberedEmail !== null;
        }
    }

    public function login(): void
    {
        $credentials = $this->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials, $this->remember)) {
            throw ValidationException::withMessages([
                'email' => 'These credentials do not match our records.',
            ]);
        }

        session()->regenerate();

        // Remember identity in the OS keystore so biometrics can resume later.
        if ($this->isNative && ($user = Auth::user())) {
            $this->secureSet('mobile_uid', (string) $user->id);
            $this->secureSet('mobile_email', $user->email);
        }

        $this->redirectRoute('mobile.home', navigate: true);
    }

    /** Trigger the native Face ID / fingerprint prompt. */
    public function unlock(): void
    {
        if (! $this->biometricReady) {
            return;
        }

        try {
            Biometrics::prompt()->id('mobile-login');
        } catch (Throwable) {
            $this->addError('email', 'Biometric unlock is unavailable.');
        }
    }

    /** Fired by NativePHP once the biometric prompt resolves. */
    #[On('native:' . Completed::class)]
    public function biometricCompleted(bool $success = false, ?string $id = null): void
    {
        if (! $success) {
            $this->addError('email', 'Biometric authentication failed.');

            return;
        }

        $uid = $this->secureGet('mobile_uid');
        $user = $uid ? User::find($uid) : null;

        if (! $user) {
            $this->addError('email', 'Please sign in with your password once more.');

            return;
        }

        Auth::login($user, remember: true);
        session()->regenerate();

        $this->redirectRoute('mobile.home', navigate: true);
    }

    public function render()
    {
        return view('livewire.mobile.login')->layout('mobile.layouts.guest');
    }

    private function secureGet(string $key): ?string
    {
        try {
            return SecureStorage::get($key);
        } catch (Throwable) {
            return null;
        }
    }

    private function secureSet(string $key, ?string $value): void
    {
        try {
            SecureStorage::set($key, $value);
        } catch (Throwable) {
            // best-effort
        }
    }
}
