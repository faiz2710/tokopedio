<x-guest-layout>

    <!-- Header -->
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">Buat Akun Baru</h1>
        <p class="text-white text-sm">Lengkapi data di bawah untuk mendaftarn</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" class="text-white" />
            <x-text-input id="name" class="block mt-1 w-full text-black bg-white" 
                type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" class="text-white" />
            <x-text-input id="email" class="block mt-1 w-full text-black bg-white" 
                type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- Role Picker --}}
        <div class="mt-4" x-data="{ role: '{{ old('role', 'user') }}' }">
            <x-input-label for="role" value="Daftar sebagai" class="text-white" />

            <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-3">
                <!-- USER -->
                <label 
                    @click="role = 'user'"
                    :class="role === 'user' ? 'border-indigo-500 bg-indigo-50/60' : 'border-gray-200'"
                    class="flex items-center gap-3 rounded-lg border p-3 cursor-pointer transition"
                >
                    <input 
                        type="radio" 
                        name="role" 
                        value="user" 
                        class="text-indigo-600 focus:ring-indigo-500" 
                        x-model="role"
                    >
                    <span>
                        <span class="font-medium text-white block">User</span>
                        <span class="text-xs text-gray-300">Belanja dan lakukan pemesanan produk.</span>
                    </span>
                </label>

                <!-- SELLER -->
                <label 
                    @click="role = 'seller'"
                    :class="role === 'seller' ? 'border-indigo-500 bg-indigo-50/60' : 'border-gray-200'"
                    class="flex items-center gap-3 rounded-lg border p-3 cursor-pointer transition"
                >
                    <input 
                        type="radio" 
                        name="role" 
                        value="seller" 
                        class="text-indigo-600 focus:ring-indigo-500" 
                        x-model="role"
                    >
                    <span>
                        <span class="font-medium text-white block">Seller</span>
                        <span class="text-xs text-gray-300">Kelola produk dan proses pesanan pelanggan.</span>
                    </span>
                </label>
            </div>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" class="text-white" />
            <x-text-input id="password" class="block mt-1 w-full text-black bg-white"
                type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-white" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full text-black bg-white"
                type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Tombol Register dan Link -->
        <div class="mt-8 flex flex-col items-center space-y-4">
            <x-primary-button class="w-full justify-center py-3 text-center">
                {{ __('Register') }}
            </x-primary-button>

            <a class="text-sm text-gray-300 hover:text-white underline" href="{{ route('login') }}">
                Sudah punya akun? {{ __('Masuk') }}
            </a>
        </div>
    </form>

</x-guest-layout>
