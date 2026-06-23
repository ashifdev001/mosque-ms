<div class="flex-1 flex flex-col px-6 pt-16 pb-8 safe-top safe-bottom max-w-md mx-auto w-full">
    {{-- Brand --}}
    <div class="flex-1 flex flex-col justify-center rise">
        <div class="mx-auto grid place-items-center w-20 h-20 rounded-3xl bg-white/15 backdrop-blur border border-white/20 shadow-xl mb-5">
            <svg class="w-11 h-11" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M4.5 21V10.5L12 4l7.5 6.5V21M9 21v-4.5a3 3 0 0 1 6 0V21M12 4V2.5"/>
            </svg>
        </div>
        <h1 class="text-center text-3xl font-extrabold tracking-tight">{{ config('app.name') }}</h1>
        <p class="text-center text-brand-50/80 text-sm font-medium mt-1">Your mosque, in your pocket</p>

        {{-- Card --}}
        <div class="mt-8 rounded-3xl bg-white text-slate-800 p-6 shadow-2xl shadow-brand-900/30">
            <form wire:submit="login" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1.5">Email</label>
                    <div class="flex items-center gap-2 rounded-xl border border-slate-200 px-3 focus-within:border-brand-500 focus-within:ring-2 focus-within:ring-brand-100">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/></svg>
                        <input type="email" inputmode="email" autocomplete="username" wire:model="email"
                               class="flex-1 py-3 bg-transparent outline-none text-sm" placeholder="you@example.com">
                    </div>
                    @error('email') <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1.5">Password</label>
                    <div class="flex items-center gap-2 rounded-xl border border-slate-200 px-3 focus-within:border-brand-500 focus-within:ring-2 focus-within:ring-brand-100">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/></svg>
                        <input type="password" autocomplete="current-password" wire:model="password"
                               class="flex-1 py-3 bg-transparent outline-none text-sm" placeholder="••••••••">
                    </div>
                    @error('password') <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-500 font-medium">
                    <input type="checkbox" wire:model="remember" class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                    Keep me signed in
                </label>

                <button type="submit"
                        class="tap w-full rounded-xl bg-gradient-to-r from-brand-600 to-brand-700 text-white font-bold py-3.5 shadow-lg shadow-brand-600/30 flex items-center justify-center gap-2">
                    <span wire:loading.remove wire:target="login">Sign in</span>
                    <span wire:loading wire:target="login">Signing in…</span>
                </button>
            </form>

            @if ($biometricReady)
                <div class="mt-4 flex items-center gap-3 text-slate-300">
                    <span class="flex-1 h-px bg-slate-100"></span><span class="text-xs font-semibold">or</span><span class="flex-1 h-px bg-slate-100"></span>
                </div>
                <button wire:click="unlock"
                        class="tap mt-4 w-full rounded-xl border-2 border-brand-100 bg-brand-50 text-brand-700 font-bold py-3 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7.864 4.243A7.5 7.5 0 0 1 19.5 10.5c0 2.92-.556 5.709-1.568 8.268M5.742 6.364A7.46 7.46 0 0 0 4.5 10.5a7.46 7.46 0 0 1-1.206 4.082M12 6.75A3.75 3.75 0 0 0 8.25 10.5v.75a8.96 8.96 0 0 1-1.5 4.992M15.75 10.5c0 4.146-1.18 8.016-3.226 11.297m0 0A47.4 47.4 0 0 0 14.25 10.5a2.25 2.25 0 0 0-4.5 0"/></svg>
                    Unlock as {{ \Illuminate\Support\Str::before($rememberedEmail, '@') }}
                </button>
            @endif
        </div>
    </div>

    <p class="text-center text-brand-50/60 text-xs mt-6">Powered by NativePHP · {{ config('app.name') }}</p>
</div>
