<x-guest-layout>
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-white mb-2">Login</h1>
                <p class="text-white text-sm">Silahkan login untuk melanjutkan</p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- nama Address -->
                <div>
                    <x-input-label for="name" :value="__('Name')" class="text-gray-200" />
                    <x-text-input id="name"
                        class="block mt-2 w-full rounded-xl border-gray-600 bg-gray-700 text-white focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400"
                        type="text" name="name" :value="old('Name')" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-400 text-sm" />
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <x-input-label for="password" :value="__('Password')" class="text-gray-200" />
                    <x-text-input id="password"
                        class="block mt-2 w-full rounded-xl border-gray-600 bg-gray-700 text-white focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400"
                        type="password" name="password" required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400 text-sm" />
                </div>

                <!-- Remember Me (Moved Below Button) -->
                <div class="block mt-5 ">
                    <label for="remember_me" class="inline-flex">
                        <input id="remember_me" type="checkbox"
                            class="rounded border-gray-600 bg-gray-700 text-indigo-500 focus:ring-indigo-400"
                            name="remember">
                        <span class="ms-2 text-sm text-gray-300">{{ __('Remember me') }}</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <div class="mt-6">
                    <x-primary-button
                        class="w-full justify-center bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-xl transition font-semibold">
                        {{ __('Log in') }}
                    </x-primary-button>
                </div>

                <!-- Forgot Password -->
                <div class="flex items-center justify-end mt-4">
                    @if (Route::has('register'))
                        <a class="text-sm text-white hover:text-indigo-300 transition"
                            href="{{ route('register') }}">
                            {{ __('Gapunya akun? ayo register') }}
                        </a>
                    @endif
                </div>
            </form>
</x-guest-layout>
