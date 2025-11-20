<!-- Updated navbar colors to match blue-purple gradient sidebar theme -->
<header class="bg-gradient-to-r from-blue-600 via-blue-600 to-purple-600 text-white shadow-xl border-b border-blue-500/20 sticky top-0 z-40">
    <div class="flex justify-between items-center px-6 py-4 h-20">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-white">@yield('page-title', 'Dashboard')</h2>
            <p class="text-xs text-blue-100 mt-0.5">Welcome back! {{ auth()->user()->username }}</p>
        </div>

        <!-- Quick Actions - Role Based -->
        <div class="flex items-center space-x-3">
            @if (auth()->user()->isAdmin())
                <!-- Admin Quick Actions -->
                <a href="{{ route('admin.produks.create') }}" class="inline-flex items-center px-4 py-2.5 bg-blue-500/90 hover:bg-blue-600 text-white rounded-lg transition-all duration-200 text-sm font-semibold shadow-md hover:shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 4a1 1 0 0 1 1 1v6h6a1 1 0 1 1 0 2h-6v6a1 1 0 1 1-2 0v-6H5a1 1 0 1 1 0-2h6V5a1 1 0 0 1 1-1z"/>
                    </svg>
                    Product
                </a>
                <a href="{{ route('admin.members.create') }}" class="inline-flex items-center px-4 py-2.5 bg-purple-500/90 hover:bg-purple-600 text-white rounded-lg transition-all duration-200 text-sm font-semibold shadow-md hover:shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 4a1 1 0 0 1 1 1v6h6a1 1 0 1 1 0 2h-6v6a1 1 0 1 1-2 0v-6H5a1 1 0 1 1 0-2h6V5a1 1 0 0 1 1-1z"/>
                    </svg>
                    Member
                </a>
            @else
                <!-- Kasir Quick Actions -->
                <a href="{{ route('kasir.transaksi.create') }}" class="inline-flex items-center px-4 py-2.5 bg-emerald-500/90 hover:bg-emerald-600 text-white rounded-lg transition-all duration-200 text-sm font-semibold shadow-md hover:shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 4a1 1 0 0 1 1 1v6h6a1 1 0 1 1 0 2h-6v6a1 1 0 1 1-2 0v-6H5a1 1 0 1 1 0-2h6V5a1 1 0 0 1 1-1z"/>
                    </svg>
                    New Transaction
                </a>
                <a href="{{ route('kasir.member.create') }}" class="inline-flex items-center px-4 py-2.5 bg-pink-500/90 hover:bg-pink-600 text-white rounded-lg transition-all duration-200 text-sm font-semibold shadow-md hover:shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 4a1 1 0 0 1 1 1v6h6a1 1 0 1 1 0 2h-6v6a1 1 0 1 1-2 0v-6H5a1 1 0 1 1 0-2h6V5a1 1 0 0 1 1-1z"/>
                    </svg>
                    New Member
                </a>
            @endif

            <!-- User Avatar Badge -->
            <div class="flex items-center space-x-2 ml-4 pl-4 border-l border-white/20">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-blue-300 to-purple-300 flex items-center justify-center text-xs font-bold text-blue-900 shadow-lg">
                    {{ strtoupper(substr(auth()->user()->username, 0, 2)) }}
                </div>
                <div class="hidden sm:block">
                    <p class="text-xs font-semibold text-white">{{ auth()->user()->username }}</p>
                    <p class="text-xs text-blue-100">{{ ucfirst(auth()->user()->role) }}</p>
                </div>
            </div>
        </div>
    </div>
</header>
