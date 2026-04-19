<nav x-data="{ open: false }" class="bg-white border-b border-gray-200 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center gap-8">
                <!-- Logo -->
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 font-bold text-xl text-blue-600 hover:text-blue-700 transition">
                    <i class="fas fa-cube text-2xl"></i>
                    <span class="hidden sm:inline">{{ config('app.name', 'Inventaris') }}</span>
                </a>

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }} transition">
                        <i class="fas fa-chart-line mr-2"></i>Dashboard
                    </a>
                    <a href="{{ route('items.index') }}" class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('items.*') ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }} transition">
                        <i class="fas fa-box mr-2"></i>Barang
                    </a>
                </div>
            </div>

            <!-- User Dropdown -->
            <div class="hidden sm:flex items-center gap-4">
                <div class="relative" x-data="{ userOpen: false }">
                    <button @click="userOpen = !userOpen" class="flex items-center gap-2 px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-100 transition">
                        <i class="fas fa-user-circle text-xl"></i>
                        <span class="text-sm font-medium">{{ Auth::user()->name }}</span>
                        <i class="fas fa-chevron-down text-xs"></i>
                    </button>
                    
                    <div x-show="userOpen" @click.outside="userOpen = false" class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-lg shadow-lg z-50">
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-user mr-2"></i>Profile
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="block">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 border-t border-gray-200">
                                <i class="fas fa-sign-out-alt mr-2"></i>Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Mobile Menu Toggle -->
            <div class="md:hidden flex items-center gap-4">
                <button @click="open = !open" class="text-gray-700 hover:text-blue-600 transition">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="open" @click.outside="open = false" class="md:hidden pb-4 border-t border-gray-200">
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-blue-100 text-blue-600' : 'text-gray-700' }} hover:bg-gray-100">
                <i class="fas fa-chart-line mr-2"></i>Dashboard
            </a>
            <a href="{{ route('items.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('items.*') ? 'bg-blue-100 text-blue-600' : 'text-gray-700' }} hover:bg-gray-100">
                <i class="fas fa-box mr-2"></i>Barang
            </a>
            <hr class="my-2">
            <a href="{{ route('profile.edit') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
                <i class="fas fa-user mr-2"></i>Profile
            </a>
            <form method="POST" action="{{ route('logout') }}" class="block">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                </button>
            </form>
        </div>
    </div>
</nav>
