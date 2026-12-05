<x-guest-layout>
    <x-slot name="title">Sign in</x-slot>

    <header class="mb-7">
        <span class="grid h-12 w-12 place-items-center rounded-xl bg-rose-100 text-[#8b1d2c]">
            <x-heroicon-o-user class="h-6 w-6" aria-hidden="true" />
        </span>
        <h1 class="mt-4 text-4xl font-extrabold tracking-tight">Sign in</h1>
        <p class="mt-2 text-stone-600">Use your CRRMS account to access campus reservations.</p>
    </header>

    @if (session('signed_out'))
        <p class="mb-4 rounded-lg bg-green-50 px-4 py-3 text-sm font-semibold text-green-800" role="status">You have been signed out.</p>
    @endif
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-sm font-bold">Email address</label>
            <input id="email" class="mt-1.5 block min-h-[3rem] w-full rounded-xl border-stone-300 bg-white focus:border-[#8b1d2c] focus:ring-[#8b1d2c]"
                type="email" name="email" value="{{ old('email') }}" placeholder="you@example.edu" required autocomplete="username"
                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            <x-input-error id="email-error" :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div x-data="{ showPassword: false }">
            <label for="password" class="block text-sm font-bold">Password</label>
            <div class="relative mt-1.5">
                <input id="password" class="block min-h-[3rem] w-full rounded-xl border-stone-300 bg-white pr-16 focus:border-[#8b1d2c] focus:ring-[#8b1d2c]"
                    type="password" :type="showPassword ? 'text' : 'password'" name="password" required autocomplete="current-password"
                    @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                <button type="button" class="absolute inset-y-1 right-1 rounded-lg px-3 text-sm font-bold text-[#8b1d2c] hover:bg-rose-50 focus-visible:outline-[#8b1d2c]"
                    x-show="true" style="display: none;" @click="showPassword = !showPassword" x-text="showPassword ? 'Hide' : 'Show'"
                    :aria-label="showPassword ? 'Hide password' : 'Show password'" aria-controls="password">Show</button>
            </div>
            <x-input-error id="password-error" :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 text-sm">
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="remember" class="rounded border-stone-400 text-[#8b1d2c] focus:ring-[#8b1d2c]" @checked(old('remember'))>
                Remember me
            </label>

            @if (Route::has('password.request'))
                <a class="font-bold text-[#8b1d2c] underline underline-offset-4" href="{{ route('password.request') }}">Forgot your password?</a>
            @endif
        </div>

        <button type="submit" class="flex min-h-[3rem] w-full items-center justify-center gap-2 rounded-xl bg-[#8b1d2c] px-4 font-bold text-white hover:bg-[#6b1623] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#8b1d2c]">
            Sign in
            <x-heroicon-o-arrow-right class="h-5 w-5" aria-hidden="true" />
        </button>
    </form>
</x-guest-layout>