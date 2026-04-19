<x-guest-layout>
    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fas fa-envelope text-blue-500 mr-2"></i>Email Address
            </label>
            <input 
                id="email" 
                type="email" 
                name="email" 
                value="{{ old('email', $request->email) }}"
                required 
                autofocus 
                autocomplete="username"
                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('email') border-red-500 @enderror"
                placeholder="Masukkan email Anda">
            @error('email')
                <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                    <i class="fas fa-exclamation-circle"></i>{{ $message }}
                </p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fas fa-lock text-blue-500 mr-2"></i>Password Baru
            </label>
            <input 
                id="password" 
                type="password" 
                name="password" 
                required 
                autocomplete="new-password"
                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('password') border-red-500 @enderror"
                placeholder="Masukkan password baru Anda (min 8 karakter)">
            @error('password')
                <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                    <i class="fas fa-exclamation-circle"></i>{{ $message }}
                </p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fas fa-check-circle text-blue-500 mr-2"></i>Konfirmasi Password
            </label>
            <input 
                id="password_confirmation" 
                type="password" 
                name="password_confirmation" 
                required 
                autocomplete="new-password"
                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('password_confirmation') border-red-500 @enderror"
                placeholder="Ulangi password baru Anda">
            @error('password_confirmation')
                <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                    <i class="fas fa-exclamation-circle"></i>{{ $message }}
                </p>
            @enderror
        </div>

        <button 
            type="submit" 
            class="w-full px-4 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-semibold rounded-lg hover:from-blue-600 hover:to-blue-700 transition transform hover:scale-105 active:scale-95 shadow-md flex items-center justify-center gap-2\">\n            <i class=\"fas fa-key\"></i>Reset Password\n        </button>\n\n        <div class=\"text-center pt-2 border-t border-gray-200\">\n            <a href=\"{{ route('login') }}\" class=\"text-sm text-blue-600 hover:text-blue-700 font-semibold transition hover:underline\">\n                <i class=\"fas fa-arrow-left mr-1\"></i>Kembali ke Login\n            </a>\n        </div>\n    </form>\n</x-guest-layout>
