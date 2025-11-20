<aside class="w-72 h-screen bg-gradient-to-b from-blue-600 to-purple-600 text-white shadow-2xl border-r border-blue-500/30 fixed overflow-y-auto flex flex-col">
    <!-- Logo section with favicon -->
    <div class="p-6 border-b border-blue-400/20">
        <div class="flex items-center space-x-3">
            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm hover:bg-white/30 transition shadow-lg overflow-hidden">
                <img src="/favicon.ico" alt="Logo" class="w-8 h-8 object-cover">
            </div>
            <div>
                <h1 class="text-2xl font-bold text-white">Kasir Kita</h1>
                <p class="text-xs text-blue-100">Modern POS System</p>
            </div>
        </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="p-4 space-y-2 flex-1 overflow-y-auto">
        @if (auth()->check() && auth()->user()->isAdmin())
            <!-- Admin Dashboard -->
            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 rounded-lg text-white transition-all duration-200 group @if(request()->routeIs('admin.dashboard')) bg-white/20 border-l-4 border-white shadow-lg scale-105 @else hover:bg-white/10 @endif">
                <!-- Enhanced icon with improved styling and animation -->
                <div class="p-2.5 rounded-lg bg-gradient-to-br from-blue-400 to-blue-600 group-hover:from-blue-300 group-hover:to-blue-500 transition-all transform group-hover:scale-110 mr-3 flex-shrink-0 shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M13 21H3a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h18a2 2 0 0 1 2 2v9m-9-5h6m-6 4h6m-11-4v10a1 1 0 0 0 1 1h1m-2-11h.01M17 20h4a2 2 0 0 0 2-2v-4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v4a2 2 0 0 0 2 2z"/>
                    </svg>
                </div>
                <span class="font-bold">Dashboard</span>
            </a>

            <!-- Products & Categories -->
            <div x-data="{ expand: false }" class="space-y-1">
                <button @click="expand = !expand" class="w-full flex items-center justify-between px-4 py-3 rounded-lg text-white hover:bg-white/10 transition-all duration-200 group">
                    <div class="flex items-center">
                        <!-- Enhanced icon with better scaling and colors -->
                        <div class="p-2.5 rounded-lg bg-gradient-to-br from-amber-400 to-orange-500 group-hover:from-amber-300 group-hover:to-orange-400 transition-all transform group-hover:scale-110 mr-3 flex-shrink-0 shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20 7h-2V5a3 3 0 0 0-3-3H9a3 3 0 0 0-3 3v2H4a3 3 0 0 0-3 3v10a3 3 0 0 0 3 3h16a3 3 0 0 0 3-3V10a3 3 0 0 0-3-3zM9 5h6v2H9V5zm11 15H4a1 1 0 0 1-1-1v-7h18v7a1 1 0 0 1-1 1z"/>
                            </svg>
                        </div>
                        <span class="font-bold">Products</span>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform" :class="expand && 'rotate-180'" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M7 10l5 5 5-5z"/>
                    </svg>
                </button>
                <div x-show="expand" class="ml-6 space-y-1 border-l-2 border-blue-400/40">
                    <a href="{{ route('admin.produks.index') }}" class="flex items-center px-4 py-2.5 text-blue-100 hover:text-white hover:bg-white/10 rounded-lg transition text-sm font-semibold">
                        <span class="w-2 h-2 bg-amber-400 rounded-full mr-3"></span>
                        All Products
                    </a>
                    <a href="{{ route('admin.kategoris.index') }}" class="flex items-center px-4 py-2.5 text-blue-100 hover:text-white hover:bg-white/10 rounded-lg transition text-sm font-semibold">
                        <span class="w-2 h-2 bg-amber-400 rounded-full mr-3"></span>
                        Categories
                    </a>
                </div>
            </div>

            <!-- Members -->
            <a href="{{ route('admin.members.index') }}" class="flex items-center px-4 py-3 rounded-lg text-white transition-all duration-200 group @if(request()->routeIs('admin.members.index')) bg-white/20 border-l-4 border-white shadow-lg scale-105 @else hover:bg-white/10 @endif">
                <!-- Enhanced icon with improved styling -->
                <div class="p-2.5 rounded-lg bg-gradient-to-br from-pink-400 to-rose-500 group-hover:from-pink-300 group-hover:to-rose-400 transition-all transform group-hover:scale-110 mr-3 flex-shrink-0 shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17 21H5a3 3 0 0 1-3-3V5a3 3 0 0 1 3-3h14a3 3 0 0 1 3 3v13a3 3 0 0 1-3 3zm-2-8h-2v2a1 1 0 0 1-2 0v-2H9a1 1 0 0 1 0-2h2v-2a1 1 0 0 1 2 0v2h2a1 1 0 0 1 0 2z"/>
                    </svg>
                </div>
                <span class="font-bold">Members</span>
            </a>

            <!-- Discounts -->
            <a href="{{ route('admin.diskons.index') }}" class="flex items-center px-4 py-3 rounded-lg text-white transition-all duration-200 group @if(request()->routeIs('admin.diskons.index')) bg-white/20 border-l-4 border-white shadow-lg scale-105 @else hover:bg-white/10 @endif">
                <!-- Enhanced icon with improved styling -->
                <div class="p-2.5 rounded-lg bg-gradient-to-br from-red-400 to-pink-500 group-hover:from-red-300 group-hover:to-pink-400 transition-all transform group-hover:scale-110 mr-3 flex-shrink-0 shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M9 10a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm6 4a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm7-8h-6a1 1 0 0 0-1 1v2a1 1 0 0 1-2 0V7a1 1 0 0 0-1-1H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2zm0 14H4V7h16v12z"/>
                    </svg>
                </div>
                <span class="font-bold">Discounts</span>
            </a>

            <!-- Reports -->
            <div x-data="{ expand: false }" class="space-y-1">
                <button @click="expand = !expand" class="w-full flex items-center justify-between px-4 py-3 rounded-lg text-white hover:bg-white/10 transition-all duration-200 group">
                    <div class="flex items-center">
                        <!-- Enhanced icon with improved styling -->
                        <div class="p-2.5 rounded-lg bg-gradient-to-br from-cyan-400 to-teal-500 group-hover:from-cyan-300 group-hover:to-teal-400 transition-all transform group-hover:scale-110 mr-3 flex-shrink-0 shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M5 9a2 2 0 0 1 2-2h3V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2h3a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V9zm8-4h4V5h-4v4zm-3 7a1 1 0 1 0 2 0 1 1 0 0 0-2 0zm5 0a1 1 0 1 0 2 0 1 1 0 0 0-2 0zm-5 5a1 1 0 1 0 2 0 1 1 0 0 0-2 0zm5 0a1 1 0 1 0 2 0 1 1 0 0 0-2 0z"/>
                            </svg>
                        </div>
                        <span class="font-bold">Reports</span>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform" :class="expand && 'rotate-180'" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M7 10l5 5 5-5z"/>
                    </svg>
                </button>
                <div x-show="expand" class="ml-6 space-y-1 border-l-2 border-blue-400/40">
                    <a href="{{ route('admin.report.transaksi') }}" class="flex items-center px-4 py-2.5 text-blue-100 hover:text-white hover:bg-white/10 rounded-lg transition text-sm font-semibold">
                        <span class="w-2 h-2 bg-cyan-400 rounded-full mr-3"></span>
                        Transactions
                    </a>
                    <a href="{{ route('admin.report.stok') }}" class="flex items-center px-4 py-2.5 text-blue-100 hover:text-white hover:bg-white/10 rounded-lg transition text-sm font-semibold">
                        <span class="w-2 h-2 bg-cyan-400 rounded-full mr-3"></span>
                        Stock
                    </a>
                    <a href="{{ route('admin.report.keuangan') }}" class="flex items-center px-4 py-2.5 text-blue-100 hover:text-white hover:bg-white/10 rounded-lg transition text-sm font-semibold">
                        <span class="w-2 h-2 bg-cyan-400 rounded-full mr-3"></span>
                        Finance
                    </a>
                </div>
            </div>

            <!-- Users Management -->
            <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-3 rounded-lg text-white transition-all duration-200 group @if(request()->routeIs('admin.users.index')) bg-white/20 border-l-4 border-white shadow-lg scale-105 @else hover:bg-white/10 @endif">
                <!-- Enhanced icon with improved styling -->
                <div class="p-2.5 rounded-lg bg-gradient-to-br from-indigo-400 to-purple-500 group-hover:from-indigo-300 group-hover:to-purple-400 transition-all transform group-hover:scale-110 mr-3 flex-shrink-0 shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                    </svg>
                </div>
                <span class="font-bold">Users</span>
            </a>

        @else
            <!-- KASIR MENU -->
            <a href="{{ route('kasir.dashboard') }}" class="flex items-center px-4 py-3 rounded-lg text-white transition-all duration-200 group @if(request()->routeIs('kasir.dashboard')) bg-white/20 border-l-4 border-white shadow-lg scale-105 @else hover:bg-white/10 @endif">
                <!-- Enhanced icon with improved styling -->
                <div class="p-2.5 rounded-lg bg-gradient-to-br from-blue-400 to-blue-600 group-hover:from-blue-300 group-hover:to-blue-500 transition-all transform group-hover:scale-110 mr-3 flex-shrink-0 shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M11 3a1 1 0 0 1 1 1v1h8a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h8V4a1 1 0 0 1 1-1z"/>
                    </svg>
                </div>
                <span class="font-bold">Dashboard</span>
            </a>

            <!-- New Transaction button -->
            <a href="{{ route('kasir.transaksi.create') }}" class="flex items-center px-4 py-3 rounded-lg text-white transition-all duration-200 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 shadow-lg hover:shadow-xl group transform hover:scale-105 @if(request()->routeIs('kasir.transaksi.create')) border-l-4 border-white @endif">
                <!-- Enhanced icon with improved styling -->
                <div class="p-2.5 rounded-lg bg-white/30 backdrop-blur-sm group-hover:bg-white/40 transition-all transform group-hover:scale-110 mr-3 flex-shrink-0 shadow-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 4a1 1 0 0 1 1 1v6h6a1 1 0 1 1 0 2h-6v6a1 1 0 1 1-2 0v-6H5a1 1 0 1 1 0-2h6V5a1 1 0 0 1 1-1z"/>
                    </svg>
                </div>
                <span class="font-bold">New Transaction</span>
            </a>

            <!-- Stock -->
            <a href="{{ route('kasir.produk.index') }}" class="flex items-center px-4 py-3 rounded-lg text-white transition-all duration-200 group @if(request()->routeIs('kasir.produk.index')) bg-white/20 border-l-4 border-white shadow-lg scale-105 @else hover:bg-white/10 @endif">
                <!-- Enhanced icon with improved styling -->
                <div class="p-2.5 rounded-lg bg-gradient-to-br from-orange-400 to-red-500 group-hover:from-orange-300 group-hover:to-red-400 transition-all transform group-hover:scale-110 mr-3 flex-shrink-0 shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M3 7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7zm2 0v10h14V7H5z"/>
                    </svg>
                </div>
                <span class="font-bold">Stock</span>
            </a>

            <!-- Members -->
            <a href="{{ route('kasir.member.index') }}" class="flex items-center px-4 py-3 rounded-lg text-white transition-all duration-200 group @if(request()->routeIs('kasir.member.index')) bg-white/20 border-l-4 border-white shadow-lg scale-105 @else hover:bg-white/10 @endif">
                <!-- Enhanced icon with improved styling -->
                <div class="p-2.5 rounded-lg bg-gradient-to-br from-pink-400 to-rose-500 group-hover:from-pink-300 group-hover:to-rose-400 transition-all transform group-hover:scale-110 mr-3 flex-shrink-0 shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 12a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0 1c-1.993 0-6 1.007-6 3v1a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1v-1c0-1.993-4.007-3-6-3z"/>
                    </svg>
                </div>
                <span class="font-bold">Members</span>
            </a>

            <!-- History -->
            <a href="{{ route('kasir.transaksi.history') }}" class="flex items-center px-4 py-3 rounded-lg text-white transition-all duration-200 group @if(request()->routeIs('kasir.transaksi.history')) bg-white/20 border-l-4 border-white shadow-lg scale-105 @else hover:bg-white/10 @endif">
                <!-- Enhanced icon with improved styling -->
                <div class="p-2.5 rounded-lg bg-gradient-to-br from-cyan-400 to-teal-500 group-hover:from-cyan-300 group-hover:to-teal-400 transition-all transform group-hover:scale-110 mr-3 flex-shrink-0 shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/>
                    </svg>
                </div>
                <span class="font-bold">History</span>
            </a>
        @endif
    </nav>

    <!-- Account Section at Bottom -->
    <div class="p-4 border-t border-blue-400/20 bg-gradient-to-t from-purple-700 to-transparent">
        <div class="flex items-center space-x-3 p-3 hover:bg-white/10 rounded-lg transition mb-3">
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-300 to-purple-300 flex items-center justify-center text-sm font-bold text-blue-900 flex-shrink-0 shadow-lg">
                {{ strtoupper(substr(auth()->user()->username, 0, 2)) }}
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->username }}</p>
                <p class="text-xs text-blue-100 truncate">{{ auth()->user()->email }}</p>
            </div>
        </div>
        <!-- Logout button -->
        <form method="POST" action="{{ route('logout') }}" class="w-full">
            @csrf
            <button type="submit" class="w-full px-4 py-2.5 bg-red-500/80 hover:bg-red-600 active:bg-red-700 text-white rounded-lg transition-all duration-200 text-sm font-bold shadow-md hover:shadow-lg transform hover:scale-105">
                Logout
            </button>
        </form>
    </div>
</aside>

<!-- Main Content Area with Sidebar Margin -->
<div class="ml-72"></div>
