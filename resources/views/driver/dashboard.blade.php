<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="{{ asset('bm-nobg.ico') }}">
    <title>Dashboard Driver | BM Logistics</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }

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
            filter: drop-shadow(2px 4px 6px rgba(0,0,0,0.2));
        }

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
            0%   { left: -110px; transform: rotate(-5deg); }
            15%  { left: -20px;  transform: rotate(0deg); }
            20%  { left: -15px;  transform: rotate(8deg); }
            25%  { left: -15px;  transform: rotate(-8deg); }
            30%  { left: -15px;  transform: rotate(5deg); }
            35%  { left: 5px;    transform: rotate(0deg); }
            40%  { left: 5px;    transform: rotate(10deg); }
            45%  { left: 5px;    transform: rotate(-10deg); }
            50%  { left: 5px;    transform: rotate(0deg); }
            65%  { left: -110px; transform: rotate(-5deg); }
            100% { left: -110px; transform: rotate(-5deg); }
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
            0%   { transform: translateY(0)     rotate(0deg)   scale(0.6); opacity: 0; }
            10%  { opacity: 1; }
            80%  { opacity: 0.8; }
            100% { transform: translateY(105vh) rotate(720deg) scale(1);   opacity: 0; }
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
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .nav-link:hover::before { left: 100%; }

        .nav-link.active-nav {
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.3);
        }

        /* ========== MISC ========== */
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 20px rgba(37, 99, 235, 0.3); }
            50%       { box-shadow: 0 0 30px rgba(37, 99, 235, 0.5); }
        }
        .pulse-glow { animation: pulse-glow 2s ease-in-out infinite; }

        @keyframes slide-in-left {
            from { transform: translateX(-100%); }
            to   { transform: translateX(0); }
        }
        @keyframes fade-in {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .animate-slide-in-left { animation: slide-in-left 0.3s ease-out; }
        .animate-fade-in       { animation: fade-in 0.5s ease forwards; }

        /* Card hover */
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-3px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

    {{-- ===== SIDEBAR DRIVER ===== --}}
    <div id="driver-sidebar" class="fixed inset-y-0 left-0 z-50 w-72 bg-white/95 backdrop-blur-xl border-r border-white/20 transform -translate-x-full lg:translate-x-0 transition-transform duration-500 ease-out shadow-2xl flex flex-col">

        {{-- Animasi Ketupat --}}
        <div id="ketupat-container">
            <div class="ketupat-wrap" id="ketupatObj">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80" width="80" height="80">
                    <polygon points="40,4 76,40 40,76 4,40"  fill="#3b82f6" stroke="#2563eb" stroke-width="2"/>
                    <polygon points="40,14 66,40 40,66 14,40" fill="#60a5fa" stroke="#3b82f6" stroke-width="1.5"/>
                    <polygon points="40,24 56,40 40,56 24,40" fill="#93c5fd" stroke="#3b82f6" stroke-width="1"/>
                    <circle cx="40" cy="40" r="5" fill="#2563eb"/>
                    <line x1="40" y1="0" x2="40" y2="10" stroke="#1d4ed8" stroke-width="3" stroke-linecap="round"/>
                    <circle cx="40" cy="2" r="3" fill="#1d4ed8"/>
                </svg>
                <div class="ketupat-eyes">
                    <span class="eye left-eye">👀</span>
                </div>
            </div>
        </div>

        {{-- Animasi Bintang --}}
        <div id="sidebar-stars-container"></div>

        {{-- Header Logo --}}
        <div class="flex items-center justify-between h-20 px-6 border-b border-blue-200 bg-gradient-to-r from-blue-700 via-blue-600 to-blue-500">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gray-50 backdrop-blur-sm rounded-xl flex items-center justify-center">
                    <img src="{{ asset('bukitmega_logo.png') }}" alt="BM Logo" class="w-8 h-8 object-contain">
                </div>
                <div>
                    <span class="text-white font-black text-xl tracking-tight">BEST</span>
                    <p class="text-blue-100 text-xs font-medium">Driver Portal</p>
                </div>
            </div>
            <button onclick="closeSidebar()" class="lg:hidden text-white hover:bg-white/10 rounded-lg p-2 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 px-6 py-8 overflow-y-auto">
            <ul class="space-y-2">

                {{-- Dashboard --}}
                <li>
                    <a href="{{ route('driver.dashboard') }}"
                       class="nav-link flex items-center space-x-4 px-4 py-3 rounded-xl font-semibold transition-all duration-300 group
                              {{ request()->routeIs('driver.dashboard')
                                 ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-lg active-nav'
                                 : 'text-gray-700 hover:bg-blue-50 hover:text-blue-700' }}">
                        <div class="w-5 h-5 transition-colors
                            {{ request()->routeIs('driver.dashboard') ? 'text-white' : 'text-gray-400 group-hover:text-blue-600' }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                            </svg>
                        </div>
                        <span>Dashboard</span>
                    </a>
                </li>

                {{-- Upload Surat Jalan --}}
                <li>
                    <a href="{{ route('driver.surat-jalan') }}"
                       class="nav-link flex items-center space-x-4 px-4 py-3 rounded-xl font-semibold transition-all duration-300 group
                              {{ request()->routeIs('driver.surat-jalan')
                                 ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-lg active-nav'
                                 : 'text-gray-700 hover:bg-blue-50 hover:text-blue-700' }}">
                        <div class="w-5 h-5 transition-colors
                            {{ request()->routeIs('driver.surat-jalan') ? 'text-white' : 'text-gray-400 group-hover:text-blue-600' }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                        </div>
                        <span>Upload Surat Jalan</span>
                    </a>
                </li>

            </ul>
        </nav>

        {{-- Footer Sidebar --}}
        <div class="px-6 pb-6">
            <button onclick="confirmLogout()"
                class="w-full flex items-center justify-center space-x-3 px-4 py-3
                       bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700
                       text-white rounded-xl transition-all duration-300 transform hover:scale-105
                       shadow-lg font-semibold group">
                <svg class="w-5 h-5 group-hover:animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span>Logout</span>
            </button>
            <div class="mt-4 text-center select-none">
                <div class="flex items-center justify-center space-x-2 mb-1">
                    <span class="font-semibold tracking-wide text-gray-500 text-xs">BEST</span>
                    <span class="px-2 py-0.5 bg-gray-100 rounded-full text-[10px] font-mono text-gray-600">v1.2</span>
                </div>
                <div class="mt-2 px-3 py-2 bg-gradient-to-r from-blue-50 to-blue-50 border border-blue-200 rounded-xl">
                    <p class="text-[10px] font-bold text-blue-700 tracking-wide">🚛 Driver Portal</p>
                    <p class="text-[9px] text-blue-600 mt-0.5">BM Logistics System</p>
                </div>
                <p class="mt-2 text-[10px] text-gray-400">© {{ date('Y') }} BukitMega</p>
            </div>
        </div>
    </div>

    {{-- Backdrop mobile --}}
    <div id="sidebar-backdrop" class="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm lg:hidden hidden transition-opacity duration-300" onclick="closeSidebar()"></div>

    {{-- Mobile toggle --}}
    <button onclick="openSidebar()" class="fixed top-6 left-6 z-30 lg:hidden bg-white/90 backdrop-blur-xl rounded-xl shadow-xl p-4 border border-white/20 hover:bg-white transition-all duration-300 pulse-glow">
        <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </button>

    {{-- User Greeting pojok kanan atas (identik sidebar utama) --}}
    <div class="lg:pl-72 fixed top-0 right-0 z-20 w-auto">
        <div class="flex items-center justify-end p-6">
            <div class="bg-white/90 backdrop-blur-xl rounded-2xl shadow-xl px-6 py-3 border border-white/20">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-r from-blue-600 to-blue-500 rounded-full flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-700">Hello,</p>
                        <p class="text-lg font-bold text-gray-900">{{ session('driver_EmpName') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== MAIN CONTENT ===== --}}
    <div class="lg:pl-72 min-h-screen">

        {{-- Spacer untuk greeting header --}}
        <div class="h-20"></div>

        {{-- Content --}}
        <div class="p-6 space-y-6 animate-fade-in">

            {{-- Welcome banner --}}
            <div class="bg-gradient-to-r from-blue-600 to-blue-500 rounded-2xl p-6 text-white shadow-xl">
                <div class="flex items-center space-x-4">
                    <div class="text-5xl">🚛</div>
                    <div>
                        <h2 class="text-2xl font-black">Selamat datang, {{ session('driver_EmpName') }}!</h2>
                        <p class="text-blue-100 mt-1">Upload surat jalan Anda melalui menu di sidebar.</p>
                    </div>
                </div>
            </div>

            {{-- Stat cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-white rounded-2xl p-6 shadow border border-gray-100 card-hover flex items-center space-x-4">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Total Upload Surat Jalan</p>
                        <p class="text-3xl font-black text-gray-900">{{ $totalUpload }}</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow border border-gray-100 card-hover flex items-center space-x-4">
                    <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-medium">NIK Driver</p>
                        <p class="text-3xl font-black text-gray-900">{{ session('driver_EmpID') }}</p>
                    </div>
                </div>
            </div>

            {{-- History table --}}
            <div class="bg-white rounded-2xl shadow border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="text-base font-bold text-gray-800">Riwayat Upload Surat Jalan</h3>
                    <a href="{{ route('driver.surat-jalan') }}"
                       class="flex items-center space-x-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-xl transition-all duration-200 hover:scale-105 shadow">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span>Upload Baru</span>
                    </a>
                </div>

                @if($suratJalanList->isEmpty())
                    <div class="py-16 text-center">
                        <div class="text-5xl mb-4">📄</div>
                        <p class="text-gray-500 font-medium">Belum ada surat jalan yang diupload.</p>
                        <a href="{{ route('driver.surat-jalan') }}" class="mt-4 inline-block text-blue-600 hover:underline font-semibold text-sm">Upload sekarang →</a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 border-b border-gray-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">#</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Perusahaan</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">No. Polisi</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Waktu Upload</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Foto</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @foreach($suratJalanList as $i => $item)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 text-gray-500">{{ $i + 1 }}</td>
                                    <td class="px-6 py-4 font-semibold text-gray-800">{{ $item->nama_perusahaan }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 bg-blue-100 text-blue-700 font-bold rounded-lg text-xs tracking-wider">
                                            {{ $item->no_polisi }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-gray-500">
                                        {{ \Carbon\Carbon::parse($item->uploaded_at)->format('d M Y, H:i') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <button onclick="previewFoto('{{ route('driver.foto', $item->id) }}')"
                                            class="flex items-center space-x-1 text-blue-600 hover:text-blue-800 font-semibold transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            <span>Lihat Foto</span>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>
    </div>

    <script>
        // ========== SIDEBAR TOGGLE ==========
        function openSidebar() {
            const sidebar  = document.getElementById('driver-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
            sidebar.classList.add('animate-slide-in-left');
        }

        function closeSidebar() {
            const sidebar  = document.getElementById('driver-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
            sidebar.classList.remove('animate-slide-in-left');
        }

        // ========== LOGOUT (dua tahap, identik sidebar utama) ==========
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
                    form.action = '{{ route("driver.logout") }}';
                    const csrf = document.createElement('input');
                    csrf.type  = 'hidden';
                    csrf.name  = '_token';
                    csrf.value = '{{ csrf_token() }}';
                    form.appendChild(csrf);
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }

        // ========== PREVIEW FOTO ==========
        function previewFoto(url) {
            Swal.fire({
                imageUrl: url,
                imageAlt: 'Foto Surat Jalan',
                showConfirmButton: true,
                confirmButtonText: 'Tutup',
                confirmButtonColor: '#3b82f6',
                customClass: { popup: 'rounded-2xl' }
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

        // ========== FALLING STARS ==========
        (function () {
            const container = document.getElementById('sidebar-stars-container');
            if (!container) return;

            const starChars = ['★', '✦', '✧', '⭐', '🌟', '✨', '💫'];
            const colors = [
                '#3b82f6', '#60a5fa', '#93c5fd',
                '#2563eb', '#bfdbfe', '#dbeafe',
                '#eff6ff'
            ];

            function createStar() {
                const star = document.createElement('span');
                star.classList.add('sidebar-star');
                star.textContent = starChars[Math.floor(Math.random() * starChars.length)];

                const startX    = Math.random() * 288;
                const size      = Math.random() * 0.7 + 0.5;
                const duration  = Math.random() * 6 + 5;
                const delay     = Math.random() * 2;
                const color     = colors[Math.floor(Math.random() * colors.length)];

                star.style.left             = startX + 'px';
                star.style.fontSize         = size + 'em';
                star.style.color            = color;
                star.style.textShadow       = `0 0 6px ${color}`;
                star.style.animationDuration = duration + 's';
                star.style.animationDelay   = delay + 's';

                container.appendChild(star);
                setTimeout(() => { if (star.parentNode) star.remove(); }, (duration + delay) * 1000 + 200);
            }

            setInterval(createStar, 600);
            for (let i = 0; i < 4; i++) setTimeout(createStar, i * 150);
        })();

        // ========== SUCCESS TOAST ==========
        @if(session('success'))
        Swal.fire({
            icon: 'success', title: 'Berhasil!',
            text: '{{ session("success") }}',
            showConfirmButton: false, timer: 3000, timerProgressBar: true,
            toast: true, position: 'top-end', backdrop: false,
            customClass: { popup: 'rounded-2xl' }
        });
        @endif
    </script>
</body>
</html>