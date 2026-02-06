<header class="bg-white/80 backdrop-blur-md border-b border-gray-200 sticky top-0 z-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
        <div class="flex h-16 items-center justify-between">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-indigo-600 to-purple-600 text-white shadow-md transition group-hover:shadow-lg group-hover:scale-105">
                    <span class="text-sm font-bold">PB</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-sm font-bold text-gray-900 leading-none">Playground Booking</span>
                    <span class="text-[10px] font-medium text-gray-500 leading-tight">Marketplace Playground</span>
                </div>
            </a>

            <!-- Navigation Links -->
            <nav class="hidden md:flex items-center gap-6">
                <a href="{{ route('playgrounds.index') }}" 
                   class="text-sm font-medium transition-colors duration-200 {{ request()->routeIs('playgrounds.*') && !request()->routeIs('owner.*') ? 'text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                   Playground
                </a>

                @auth
                    @if(auth()->user()->isCustomer())
                        <a href="{{ route('customer.bookings.index') }}" 
                           class="text-sm font-medium transition-colors duration-200 {{ request()->routeIs('customer.bookings.*') ? 'text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                           Booking Saya
                        </a>
                    @elseif(auth()->user()->isOwner())
                        <a href="{{ route('owner.playgrounds.index') }}" 
                           class="text-sm font-medium transition-colors duration-200 {{ request()->routeIs('owner.playgrounds.*') ? 'text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                           Playground Saya
                        </a>
                        <a href="{{ route('owner.bookings.index') }}" 
                           class="text-sm font-medium transition-colors duration-200 {{ request()->routeIs('owner.bookings.*') ? 'text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                           Booking Masuk
                        </a>
                        <a href="{{ route('owner.payments.edit') }}" 
                           class="text-sm font-medium transition-colors duration-200 {{ request()->routeIs('owner.payments.*') ? 'text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                           Pengaturan Pembayaran
                        </a>
                    @elseif(auth()->user()->isSuperadmin())
                        <a href="{{ route('owner.playgrounds.index') }}" 
                           class="text-sm font-medium transition-colors duration-200 {{ request()->routeIs('owner.playgrounds.*') && !request()->routeIs('superadmin.*') ? 'text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                           Playground Saya
                        </a>
                        <a href="{{ route('owner.bookings.index') }}" 
                           class="text-sm font-medium transition-colors duration-200 {{ request()->routeIs('owner.bookings.*') ? 'text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                           Booking Masuk
                        </a>
                        <a href="{{ route('superadmin.users.index') }}" 
                           class="text-sm font-medium transition-colors duration-200 {{ request()->routeIs('superadmin.users.*') ? 'text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                           Manajemen User
                        </a>
                        <a href="{{ route('superadmin.activity-logs.index') }}" 
                           class="text-sm font-medium transition-colors duration-200 {{ request()->routeIs('superadmin.activity-logs.*') ? 'text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                           Log Aktivitas
                        </a>
                        <a href="{{ route('owner.payments.edit') }}" 
                           class="text-sm font-medium transition-colors duration-200 {{ request()->routeIs('owner.payments.*') ? 'text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                           Pengaturan Pembayaran
                        </a>
                        
                        <!-- Dropdown -->
                        <div class="relative group">
                            <button class="flex items-center gap-1 text-sm font-medium transition-colors duration-200 {{ request()->routeIs('superadmin.soft-delete.*') || request()->routeIs('superadmin.playgrounds.trashed') || request()->routeIs('superadmin.users.trashed') ? 'text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                                Soft Delete
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div class="absolute left-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-100 py-1 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform origin-top-left z-50">
                                <a href="{{ route('superadmin.playgrounds.trashed') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-indigo-600">
                                    Playground
                                </a>
                                <a href="{{ route('superadmin.users.trashed') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-indigo-600">
                                    User
                                </a>
                            </div>
                        </div>
                    @elseif(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" 
                           class="text-sm font-medium transition-colors duration-200 {{ request()->routeIs('admin.*') ? 'text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                           Admin
                        </a>
                    @endif
                @endauth
            </nav>

            <!-- User Menu -->
            <div class="flex items-center gap-4">
                @auth
                    <div class="flex items-center gap-3">
                        <div class="hidden sm:flex flex-col items-end">
                            <span class="text-sm font-medium text-gray-900">{{ auth()->user()->name }}</span>
                            <span class="text-xs font-medium text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-full capitalize">
                                {{ auth()->user()->role }}
                            </span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all">
                                Logout
                            </button>
                        </form>
                    </div>
                @else
                    <div class="flex items-center gap-3">
                        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 hover:text-indigo-600 transition-colors">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all">
                            Daftar
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</header>
