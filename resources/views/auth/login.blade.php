<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-3" :status="session('status')" />

    <div class="form-heading">
        <h1 style="font-family:'Great Vibes',cursive; font-weight:700;">Kopi Kenangan</h1>
        <small>Masuk untuk melanjutkan</small>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div class="mb-2">
            <label for="email" class="block text-sm mb-1" style="color:#6b4b33; font-weight:600;">Email</label>
            <x-text-input id="email" class="input-rounded" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="email@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mb-2">
            <div class="mb-1">
                <label for="password" class="block text-sm" style="color:#6b4b33; font-weight:600;">Password</label>
            </div>
            <x-text-input id="password" class="input-rounded" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-2 mb-3">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-amber-700 shadow-sm focus:ring-amber-700" name="remember">
                <span class="ms-2 text-sm text-gray-600">Ingat saya</span>
            </label>
            @if (Route::has('password.request'))
                <a class="text-sm" href="{{ route('password.request') }}" style="color:#6b7280;">Lupa?</a>
            @endif
        </div>

        <button type="submit" class="w-full primary-btn">Masuk</button>

        @if (Route::has('register'))
            <div class="mt-3 text-center text-sm" style="color:#6b7280;">
                <span>Belum punya akun?</span>
                <a href="{{ route('register') }}" style="color:#6b7280; font-weight:700; text-decoration: underline; text-underline-offset: 3px;">Daftar</a>
            </div>
        @endif
    </form>
</x-guest-layout>
