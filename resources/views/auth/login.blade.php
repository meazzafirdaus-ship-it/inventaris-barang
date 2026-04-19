<x-guest-layout>
    <!-- Session Status -->
    @if (session('status'))
        <div class="mb-4 p-4 rounded-lg bg-green-100 text-green-700 border border-green-300 flex items-center gap-2">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" autocomplete="off" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fas fa-envelope text-blue-500 mr-2"></i>Email Address
            </label>

            <input 
                id="email" 
                type="email" 
                name="email"
                value="" 
                required 
                autofocus 
                autocomplete="off"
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
                <i class="fas fa-lock text-blue-500 mr-2"></i>Password
            </label>

            <input 
                id="password" 
                type="password" 
                name="password" 
                value=""
                required 
                autocomplete="new-password"
                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('password') border-red-500 @enderror"
                placeholder="Masukkan password Anda">

            @error('password')
                <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                    <i class="fas fa-exclamation-circle"></i>{{ $message }}
                </p>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="flex items-center gap-2 mb-4 mt-4 w-full px-4 py-3 hover:shadow-lg transition duration-200">
            <input type="checkbox" name="remember" class="w-4 h-4">
            <label class="text-sm text-gray-700">Remember me</label>
        </div>

        <!-- Login Button -->
        <div>
            <button 
                type="submit" 
                class="w-full px-4 py-3 rounded-lg font-semibold shadow hover:shadow-lg transition"
                style="background:#2563eb; color:#fff;">
                <i class="fas fa-sign-in-alt mr-2"></i> Login
            </button>
        </div>
    </form>
</x-guest-layout>