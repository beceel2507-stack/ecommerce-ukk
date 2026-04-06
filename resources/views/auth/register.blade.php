<x-guest-layout>
    <div class="mb-10 text-center lg:text-left">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Buat Akun Baru</h1>
        <p class="text-gray-500">Bergabunglah dengan kami sekarang juga.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Nama Lengkap')" class="text-xs uppercase tracking-widest font-bold text-gray-500 mb-1" />
            <x-text-input id="name" class="block w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 shadow-sm" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="John Doe" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="text-xs uppercase tracking-widest font-bold text-gray-500 mb-1" />
            <x-text-input id="email" class="block w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 shadow-sm" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Role Selection -->
        <div>
            <x-input-label for="role" :value="__('Daftar Sebagai')" class="text-xs uppercase tracking-widest font-bold text-gray-500 mb-1" />
            <div class="relative">
                <select id="role" name="role" class="block w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 shadow-sm py-3 px-4 appearance-none">
                    <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>Pembeli (User)</option>
                    <option value="seller" {{ old('role') == 'seller' ? 'selected' : '' }}>Penjual (Seller)</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                </div>
            </div>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" class="text-xs uppercase tracking-widest font-bold text-gray-500 mb-1" />
            <x-text-input id="password" class="block w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 shadow-sm" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" class="text-xs uppercase tracking-widest font-bold text-gray-500 mb-1" />
            <x-text-input id="password_confirmation" class="block w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 shadow-sm" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full justify-center py-3 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 focus:ring-blue-500 text-base font-semibold rounded-xl shadow-lg shadow-blue-200 transition-all duration-200">
                {{ __('Daftar Sekarang') }}
            </x-primary-button>
        </div>

        <div class="text-center pt-4">
            <p class="text-sm text-gray-600">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:text-blue-700 underline-offset-4 hover:underline">
                    Masuk di sini
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>
