<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-50 px-4">

        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">

            <!-- BRAND -->
            <div class="text-center mb-8">
                <div class="flex justify-center mb-4">
                    <img
                        src="{{ asset('images/logo.jpeg') }}"
                        alt="StudioProjectID"
                        class="h-12"
                    >
                </div>

                <h1 class="text-2xl font-bold text-slate-900">
                    StudioProjectID
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    Login untuk mengakses dashboard sistem
                </p>
            </div>

            <!-- SESSION STATUS -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <!-- EMAIL -->
                <div>
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input
                        id="email"
                        class="block mt-1 w-full"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required
                        autofocus
                        autocomplete="username"
                    />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- PASSWORD -->
                <div>
                    <x-input-label for="password" :value="__('Password')" />
                    <x-text-input
                        id="password"
                        class="block mt-1 w-full"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                    />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- REMEMBER -->
                <div class="flex items-center justify-between text-sm">
                    <label for="remember_me" class="inline-flex items-center">
                        <input
                            id="remember_me"
                            type="checkbox"
                            class="rounded border-gray-300 text-emerald-600 shadow-sm focus:ring-emerald-500"
                            name="remember"
                        >
                        <span class="ms-2 text-gray-600">
                            Remember me
                        </span>
                    </label>

                    @if (Route::has('password.request'))
                        <a
                            href="{{ route('password.request') }}"
                            class="text-emerald-600 hover:underline"
                        >
                            Forgot password?
                        </a>
                    @endif
                </div>

                <!-- BUTTON -->
                <div>
                    <button
                        type="submit"
                        class="w-full bg-emerald-500 hover:bg-emerald-600 text-white py-3 rounded-xl font-semibold transition"
                    >
                        Log In
                    </button>
                </div>
            </form>

            <!-- FOOT NOTE -->
            <p class="mt-8 text-xs text-center text-gray-400">
                © {{ date('Y') }} StudioProjectID · Secure System Access
            </p>

        </div>

    </div>
</x-guest-layout>
