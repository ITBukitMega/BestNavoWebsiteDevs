<!-- resources/views/components/sidebar.blade.php -->
<div id="sidebar" class="fixed inset-y-0 left-0 z-50 w-72 bg-white/95 backdrop-blur-xl border-r border-white/20 transform -translate-x-full lg:translate-x-0 transition-transform duration-500 ease-out shadow-2xl">

    <!-- Sidebar Header -->
    <div class="flex items-center justify-between h-20 px-6 border-b border-amber-200 bg-gradient-to-r from-emerald-700 via-emerald-600 to-amber-600">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-gray-50 backdrop-blur-sm rounded-xl flex items-center justify-center">
                <img src="{{ \App\Providers\AppServiceProvider::versionedAsset('bukitmega_logo.png') }}" alt="BM Logo">
            </div>
            <div>
                <span class="text-white font-black text-xl tracking-tight">BEST</span>
            </div>
        </div>
        <button onclick="toggleSidebar()" class="lg:hidden text-white hover:bg-white/10 rounded-lg p-2 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Navigation Menu -->
    @php $module = session('module', 'ALL'); @endphp
    <nav class="flex-1 px-6 py-8">
        <ul class="space-y-2">
            @if($module !== 'ROAD')
            <!-- Dashboard -->
            <li>
                <a href="{{ route('dashboard') ?? '#' }}"
                    class="nav-link flex items-center space-x-4 px-4 py-3 rounded-xl font-semibold transition-all duration-300 group
                    {{ request()->routeIs('dashboard') 
                        ? 'bg-gradient-to-r from-emerald-600 to-emerald-500 text-white shadow-lg' 
                        : 'text-gray-700 hover:bg-emerald-50 hover:text-emerald-700' }}">
                    <div class="w-5 h-5 transition-colors 
                        {{ request()->routeIs('dashboard') 
                            ? 'text-white' 
                            : 'text-gray-400 group-hover:text-emerald-600' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                    </div>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- Search Shipments -->
            <li>
                <a href="{{ route('dashboard-db') }}"
                    class="nav-link flex items-center space-x-4 px-4 py-3 rounded-xl font-semibold transition-all duration-300 group
               {{ request()->routeIs('dashboard-db') 
                    ? 'bg-gradient-to-r from-emerald-600 to-emerald-500 text-white shadow-lg' 
                    : 'text-gray-700 hover:bg-emerald-50 hover:text-emerald-700' }}">
                    <div class="w-5 h-5 transition-colors 
            {{ request()->routeIs('dashboard-db') 
                ? 'text-white' 
                : 'text-gray-400 group-hover:text-emerald-600' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <span>Search Shipments</span>
                </a>
            </li>
            @endif

            <!-- Add Shipments with Submenu -->
            <li>
                <button onclick="toggleSubmenu('add-shipments')"
                    class="nav-link w-full flex items-center space-x-4 px-4 py-3 rounded-xl font-semibold transition-all duration-300 group
                    {{ request()->routeIs('ocean-shipments.combined') 
                        ? 'bg-gradient-to-r from-emerald-600 to-emerald-500 text-white shadow-lg' 
                        : 'text-gray-700 hover:bg-emerald-50 hover:text-emerald-700' }}">
                    <div class="w-5 h-5 transition-colors
                        {{ request()->routeIs('ocean-shipments.combined') 
                            ? 'text-white' 
                            : 'text-gray-400 group-hover:text-emerald-600' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                    </div>
                    <span class="flex-1 text-left">Add Shipments</span>
                    <div class="w-4 h-4 transition-all duration-300
                        {{ request()->routeIs('ocean-shipments.combined') 
                            ? 'text-white transform rotate-90' 
                            : 'text-gray-400 group-hover:text-emerald-600' }}" id="add-shipments-arrow">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </div>
                </button>
                <ul id="add-shipments-submenu" class="ml-6 mt-2 space-y-1 
    {{ request()->routeIs('ocean-shipments.combined') || request()->routeIs('road-shipments.import.*') ? '' : 'hidden' }}">
                    @if($module !== 'ROAD')
                    <li>
                        <a href="{{ route('ocean-shipments.combined')}}"
                            class="nav-link flex items-center space-x-3 px-4 py-2 rounded-lg font-medium text-sm transition-all duration-200 border-l-2
            {{ request()->routeIs('ocean-shipments.combined') 
                ? 'bg-emerald-50 text-emerald-700 border-emerald-500 shadow-sm' 
                : 'text-gray-600 hover:bg-emerald-50 hover:text-emerald-600 border-gray-200 hover:border-emerald-300' }}">
                            <div class="w-4 h-4 {{ request()->routeIs('ocean-shipments.combined') ? 'text-emerald-600' : 'text-gray-400' }}">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                </svg>
                            </div>
                            <span>Ocean Shipments</span>
                        </a>
                    </li>
                    @endif
                    @if($module !== 'OCEAN')
                    <li>
                        <a href="{{ route('road-shipments.import-excel.index')}}"
                            class="nav-link flex items-center space-x-3 px-4 py-2 rounded-lg font-medium text-sm transition-all duration-200 border-l-2
            {{ request()->routeIs('road-shipments.import.*') 
                ? 'bg-emerald-50 text-emerald-700 border-emerald-500 shadow-sm' 
                : 'text-gray-600 hover:bg-emerald-50 hover:text-emerald-600 border-gray-200 hover:border-emerald-300' }}">
                            <div class="w-4 h-4 {{ request()->routeIs('road-shipments.import.*') ? 'text-emerald-600' : 'text-gray-400' }}">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0M1 1h4l2.68 13.39a2 2 0 001.98 1.61H17a2 2 0 001.98-1.71l1.38-9H6" />
                                </svg>
                            </div>
                            <span>Road Shipments</span>
                        </a>
                    </li>
                    @endif
                </ul>
            </li>

            <!-- Shipments with Submenu -->
            <li>
                <button onclick="toggleSubmenu('shipments')"
                    class="nav-link w-full flex items-center space-x-4 px-4 py-3 rounded-xl font-semibold transition-all duration-300 group
               {{ request()->routeIs('ocean-shipments') 
                   ? 'bg-gradient-to-r from-emerald-600 to-emerald-500 text-white shadow-lg' 
                   : 'text-gray-700 hover:bg-emerald-50 hover:text-emerald-700' }}">
                    <div class="w-5 h-5 transition-colors
                        {{ request()->routeIs('ocean-shipments') 
                            ? 'text-white' 
                            : 'text-gray-400 group-hover:text-emerald-600' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <span class="flex-1 text-left">Shipments</span>
                    <div class="w-4 h-4 transition-all duration-300
                        {{ request()->routeIs('ocean-shipments') 
                            ? 'text-white transform rotate-90' 
                            : 'text-gray-400 group-hover:text-emerald-600' }}" id="shipments-arrow">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </div>
                </button>
                <ul id="shipments-submenu" class="ml-6 mt-2 space-y-1 
                    {{ request()->routeIs('shipmentsMenu.*') ? '' : 'hidden' }}">
                    @if($module !== 'ROAD')
                    <li>
                        <a href="{{ route('ocean-shipments') }}"
                            class="nav-link flex items-center space-x-3 px-4 py-2 rounded-lg font-medium text-sm transition-all duration-200 border-l-2
                       {{ request()->routeIs('ocean-shipments') 
                           ? 'bg-emerald-50 text-emerald-700 border-emerald-500 shadow-sm' 
                           : 'text-gray-600 hover:bg-emerald-50 hover:text-emerald-600 border-gray-200 hover:border-emerald-300' }}">
                            <div class="w-4 h-4 {{ request()->routeIs('ocean-shipments') ? 'text-emerald-600' : 'text-gray-400' }}">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>
                            <span>Ocean Shipments</span>
                        </a>
                    </li>
                    @endif
                    @if($module !== 'OCEAN')
                    <li>
                        <a href="{{ route('road-shipments') }}"
                            class="nav-link flex items-center space-x-3 px-4 py-2 rounded-lg font-medium text-sm transition-all duration-200 border-l-2
        {{ request()->routeIs('road-shipments*') 
            ? 'bg-emerald-50 text-emerald-700 border-emerald-500 shadow-sm' 
            : 'text-gray-600 hover:bg-emerald-50 hover:text-emerald-600 border-gray-200 hover:border-emerald-300' }}">
                            <div class="w-4 h-4 {{ request()->routeIs('road-shipments*') ? 'text-emerald-600' : 'text-gray-400' }}">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0M1 1h4l2.68 13.39a2 2 0 001.98 1.61H17a2 2 0 001.98-1.71l1.38-9H6" />
                                </svg>
                            </div>
                            <span>Road Shipments</span>
                        </a>
                    </li>
                    @endif
                </ul>
            </li>

            @if($module !== 'ROAD')
            <!-- Calendar -->
            <li>
                <a href="{{ route('calendar') }}"
                    class="nav-link flex items-center space-x-4 px-4 py-3 rounded-xl font-semibold transition-all duration-300 group
                    {{ request()->routeIs('calendar') 
                        ? 'bg-gradient-to-r from-emerald-600 to-emerald-500 text-white shadow-lg' 
                        : 'text-gray-700 hover:bg-emerald-50 hover:text-emerald-700' }}">
                    <div class="w-5 h-5 transition-colors 
                        {{ request()->routeIs('calendar') 
                            ? 'text-white' 
                            : 'text-gray-400 group-hover:text-emerald-600' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <span>Calendar</span>
                </a>
            </li>

            <!-- Reports with Submenu -->
            <li>
                <button onclick="toggleSubmenu('reports')"
                    class="nav-link w-full flex items-center space-x-4 px-4 py-3 rounded-xl font-semibold transition-all duration-300 group
                {{ request()->routeIs('reports.*') 
                    ? 'bg-gradient-to-r from-emerald-600 to-emerald-500 text-white shadow-lg' 
                    : 'text-gray-700 hover:bg-emerald-50 hover:text-emerald-700' }}">
                    <div class="w-5 h-5 transition-colors
                    {{ request()->routeIs('reports.*') 
                        ? 'text-white' 
                        : 'text-gray-400 group-hover:text-emerald-600' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <span class="flex-1 text-left">Reports</span>
                    <div class="w-4 h-4 transition-all duration-300
                    {{ request()->routeIs('reports.*') 
                        ? 'text-white transform rotate-90' 
                        : 'text-gray-400 group-hover:text-emerald-600' }}" id="reports-arrow">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </div>
                </button>
                <ul id="reports-submenu" class="ml-6 mt-2 space-y-1 
                    {{ request()->routeIs('reports.*') ? '' : 'hidden' }}">
                    <li>
                        <a href="{{ route('reports.iodp') }}"
                            class="nav-link flex items-center space-x-3 px-4 py-2 rounded-lg font-medium text-sm transition-all duration-200 border-l-2
                        {{ request()->routeIs('reports.iodp') 
                            ? 'bg-emerald-50 text-emerald-700 border-emerald-500 shadow-sm' 
                            : 'text-gray-600 hover:bg-emerald-50 hover:text-emerald-600 border-gray-200 hover:border-emerald-300' }}">
                            <div class="w-4 h-4 {{ request()->routeIs('reports.iodp') ? 'text-emerald-600' : 'text-gray-400' }}">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <span>IODP</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('reports.shipments') }}"
                            class="nav-link flex items-center space-x-3 px-4 py-2 rounded-lg font-medium text-sm transition-all duration-200 border-l-2
                        {{ request()->routeIs('reports.shipments') 
                            ? 'bg-emerald-50 text-emerald-700 border-emerald-500 shadow-sm' 
                            : 'text-gray-600 hover:bg-emerald-50 hover:text-emerald-600 border-gray-200 hover:border-emerald-300' }}">
                            <div class="w-4 h-4 {{ request()->routeIs('reports.shipments') ? 'text-emerald-600' : 'text-gray-400' }}">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>
                            <span>Shipments</span>
                        </a>
                    </li>
                </ul>
            </li>
            @endif

            <!-- Settings -->
            <li>
                <a href="{{ route('settings') }}"
                    class="nav-link flex items-center space-x-4 px-4 py-3 rounded-xl font-semibold transition-all duration-300 group
                {{ request()->routeIs('settings') 
                    ? 'bg-gradient-to-r from-emerald-600 to-emerald-500 text-white shadow-lg' 
                    : 'text-gray-700 hover:bg-emerald-50 hover:text-emerald-700' }}">
                    <div class="w-5 h-5 transition-colors 
                {{ request()->routeIs('settings') 
                    ? 'text-white' 
                    : 'text-gray-400 group-hover:text-emerald-600' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <span>Settings</span>
                </a>
            </li>
        </ul>
    </nav>

    <div class="px-6 pb-6">
        <!-- Logout Button -->
        <button onclick="confirmLogout()"
            class="w-full flex items-center justify-center space-x-3 px-4 py-3 
               bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white rounded-xl 
               transition-all duration-300 transform hover:scale-105 
               shadow-lg font-semibold group">
            <svg class="w-5 h-5 group-hover:animate-bounce"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>
            <span>Logout</span>
        </button>

        <!-- Version Info + Lebaran greeting -->
        <div class="mt-4 text-center select-none">
            <div class="flex items-center justify-center space-x-2 mb-1">
                <span class="font-semibold tracking-wide text-gray-500 text-xs">BEST</span>
                <span class="px-2 py-0.5 bg-gray-100 rounded-full text-[10px] font-mono text-gray-600">v2.3.0</span>
            </div>

            <p class="mt-2 text-[10px] text-gray-400">© {{ date('Y') }} BukitMega</p>
        </div>
    </div>
</div>

<!-- Mobile Sidebar Backdrop -->
<div id="sidebar-backdrop" class="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm lg:hidden hidden transition-opacity duration-300" onclick="closeSidebar()"></div>

<!-- Mobile Sidebar Toggle Button -->
<button onclick="openSidebar()" class="fixed top-6 left-6 z-30 lg:hidden bg-white/90 backdrop-blur-xl rounded-xl shadow-xl p-4 border border-white/20 hover:bg-white transition-all duration-300 pulse-glow">
    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
    </svg>
</button>

<!-- User Greeting Header -->
<div class="lg:pl-72 absolute top-0 right-0 z-20 w-auto">
    <div class="flex items-center justify-end p-6">
        <div class="bg-white/90 backdrop-blur-xl rounded-2xl shadow-xl px-6 py-3 border border-white/20">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-r from-emerald-600 to-emerald-500 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-700">Hello,</p>
                    <p class="text-lg font-bold text-gray-900">{{ session('EmpName', 'User') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* ========== KETUPAT PEEK ANIMATION ========== */
    #ketupat-container {
        position: absolute;
        bottom: 110px;
        left: 0;
        width: 100px;
        height: 100px;
        pointer-events: none;
        overflow: visible;
        z-index: 20;
    }

    .ketupat-wrap {
        position: absolute;
        left: -110px;
        bottom: 0;
        animation: peekKetupat 12s ease-in-out infinite;
        filter: drop-shadow(2px 4px 6px rgba(0, 0, 0, 0.2));
    }

    /* Mata/emoji overlay */
    .ketupat-eyes {
        position: absolute;
        top: 28px;
        left: 0;
        width: 80px;
        text-align: center;
        font-size: 13px;
        line-height: 1;
        pointer-events: none;
    }

    @keyframes peekKetupat {

        /* Diam */
        0% {
            left: -110px;
            transform: rotate(-5deg);
        }

        /* Ngintip pelan-pelan */
        15% {
            left: -20px;
            transform: rotate(0deg);
        }

        /* Goyang dikit */
        20% {
            left: -15px;
            transform: rotate(8deg);
        }

        25% {
            left: -15px;
            transform: rotate(-8deg);
        }

        30% {
            left: -15px;
            transform: rotate(5deg);
        }

        /* Nongol lebih */
        35% {
            left: 5px;
            transform: rotate(0deg);
        }

        /* Goyang lagi */
        40% {
            left: 5px;
            transform: rotate(10deg);
        }

        45% {
            left: 5px;
            transform: rotate(-10deg);
        }

        50% {
            left: 5px;
            transform: rotate(0deg);
        }

        /* Masuk lagi */
        65% {
            left: -110px;
            transform: rotate(-5deg);
        }

        100% {
            left: -110px;
            transform: rotate(-5deg);
        }
    }

    /* ========== FALLING STARS ========== */
    #sidebar-stars-container {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 10;
        overflow: hidden;
    }

    .sidebar-star {
        position: absolute;
        top: -20px;
        user-select: none;
        pointer-events: none;
        opacity: 0;
        animation: fallStar linear forwards;
    }

    @keyframes fallStar {
        0% {
            transform: translateY(0) rotate(0deg) scale(0.6);
            opacity: 0;
        }

        10% {
            opacity: 1;
        }

        80% {
            opacity: 0.8;
        }

        100% {
            transform: translateY(105vh) rotate(720deg) scale(1);
            opacity: 0;
        }
    }

    /* ========== NAV LINKS ========== */
    .nav-link {
        position: relative;
        overflow: hidden;
    }

    .nav-link::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .nav-link:hover::before {
        left: 100%;
    }

    /* Gold shimmer on active nav */
    .nav-link.bg-gradient-to-r {
        box-shadow: 0 8px 25px rgba(16, 185, 129, 0.3);
    }

    /* ========== MISC ========== */
    @keyframes pulse-glow {

        0%,
        100% {
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.3);
        }

        50% {
            box-shadow: 0 0 30px rgba(16, 185, 129, 0.5);
        }
    }

    .pulse-glow {
        animation: pulse-glow 2s ease-in-out infinite;
    }

    @keyframes slide-in-left {
        from {
            transform: translateX(-100%);
        }

        to {
            transform: translateX(0);
        }
    }

    @keyframes fade-in {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    .animate-slide-in-left {
        animation: slide-in-left 0.3s ease-out;
    }

    .animate-fade-in {
        animation: fade-in 0.3s ease-out;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // ========== SIDEBAR TOGGLE ==========
    function openSidebar() {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        sidebar.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        backdrop.classList.add('animate-fade-in');
        sidebar.classList.add('animate-slide-in-left');
    }

    function closeSidebar() {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        backdrop.classList.remove('animate-fade-in');
        sidebar.classList.remove('animate-slide-in-left');
    }

    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        if (sidebar.classList.contains('-translate-x-full')) {
            openSidebar();
        } else {
            closeSidebar();
        }
    }

    // ========== SUBMENU ==========
    function toggleSubmenu(menuId) {
        const submenu = document.getElementById(`${menuId}-submenu`);
        const arrow = document.getElementById(`${menuId}-arrow`);
        if (submenu.classList.contains('hidden')) {
            submenu.classList.remove('hidden');
            arrow.style.transform = 'rotate(90deg)';
        } else {
            submenu.classList.add('hidden');
            arrow.style.transform = 'rotate(0deg)';
        }
    }

    // ========== AUTO EXPAND ==========
    document.addEventListener('DOMContentLoaded', function() {
        const currentRoute = window.location.href;
        if (currentRoute.includes('ocean-shipments') && !currentRoute.includes('combined') ||
            currentRoute.includes('road-shipments')) {
            const submenu = document.getElementById('shipments-submenu');
            const arrow = document.getElementById('shipments-arrow');
            if (submenu && submenu.classList.contains('hidden')) submenu.classList.remove('hidden');
            if (arrow) arrow.style.transform = 'rotate(90deg)';
        }
        if (currentRoute.includes('ocean-shipments') && !currentRoute.includes('combined')) {
            const submenu = document.getElementById('shipments-submenu');
            const arrow = document.getElementById('shipments-arrow');
            if (submenu && submenu.classList.contains('hidden')) submenu.classList.remove('hidden');
            if (arrow) arrow.style.transform = 'rotate(90deg)';
        }
        if (currentRoute.includes('road-shipments/import')) {
            const submenu = document.getElementById('add-shipments-submenu');
            const arrow = document.getElementById('add-shipments-arrow');
            if (submenu && submenu.classList.contains('hidden')) submenu.classList.remove('hidden');
            if (arrow) arrow.style.transform = 'rotate(90deg)';
        }
    });

    // ========== LOGOUT ==========
    function confirmLogout() {
        Swal.fire({
            title: 'Are you sure?',
            text: 'You will be logged out of the system.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, logout',
            cancelButtonText: 'Cancel',
            background: 'rgba(255, 255, 255, 0.98)',
            backdrop: 'rgba(0, 0, 0, 0.4)',
            customClass: {
                popup: 'rounded-2xl shadow-2xl border border-white/20',
                confirmButton: 'rounded-xl font-bold px-8 py-3',
                cancelButton: 'rounded-xl font-bold px-8 py-3'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Logging out...',
                    html: 'Please wait while we securely log you out.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    background: 'rgba(255, 255, 255, 0.98)',
                    didOpen: () => Swal.showLoading()
                });
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("logout") }}';
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                form.appendChild(csrfToken);
                document.body.appendChild(form);
                form.submit();
            }
        });
    }

    // ========== MOBILE NAV CLOSE ==========
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 1024) closeSidebar();
        });
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) closeSidebar();
    });

    // ========== ✨ FALLING STARS EFFECT ==========
    (function() {
        const container = document.getElementById('sidebar-stars-container');
        if (!container) return;

        // Star shapes: unicode bintang & bulan sabit kecil
        const starChars = ['★', '✦', '✧', '⭐', '🌟', '✨', '💫'];

        // Gold/amber color palette
        const colors = [
            '#f59e0b', '#fbbf24', '#fcd34d',
            '#d97706', '#f5d078', '#fff3cd',
            '#fffbeb'
        ];

        function createStar() {
            const star = document.createElement('span');
            star.classList.add('sidebar-star');

            // Random char
            star.textContent = starChars[Math.floor(Math.random() * starChars.length)];

            // Position & style
            const startX = Math.random() * 288; // sidebar width ~288px
            const size = Math.random() * 0.7 + 0.5; // 0.5em – 1.2em
            const duration = Math.random() * 6 + 5; // 5s – 11s
            const delay = Math.random() * 2; // 0s – 2s
            const color = colors[Math.floor(Math.random() * colors.length)];

            star.style.left = startX + 'px';
            star.style.fontSize = size + 'em';
            star.style.color = color;
            star.style.textShadow = `0 0 6px ${color}`;
            star.style.animationDuration = duration + 's';
            star.style.animationDelay = delay + 's';

            container.appendChild(star);

            // Remove setelah animasi selesai
            setTimeout(() => {
                if (star.parentNode) star.remove();
            }, (duration + delay) * 1000 + 200);
        }

        // Spawn star setiap 600ms
        setInterval(createStar, 600);

        // Langsung spawn beberapa bintang pertama
        for (let i = 0; i < 4; i++) {
            setTimeout(createStar, i * 150);
        }
    })();
</script>