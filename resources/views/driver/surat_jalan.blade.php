<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="{{ \App\Providers\AppServiceProvider::versionedAsset('bm-nobg.ico') }}">
    <title>Upload Surat Jalan | BM Logistics</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }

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

        #sidebar-stars-container {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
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

        .nav-link { position: relative; overflow: hidden; }
        .nav-link::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        .nav-link:hover::before { left: 100%; }
        .nav-link.active-nav { box-shadow: 0 8px 25px rgba(37, 99, 235, 0.3); }

        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 20px rgba(37, 99, 235, 0.3); }
            50%       { box-shadow: 0 0 30px rgba(37, 99, 235, 0.5); }
        }
        .pulse-glow { animation: pulse-glow 2s ease-in-out infinite; }

        @keyframes slide-in-left {
            from { transform: translateX(-100%); }
            to   { transform: translateX(0); }
        }
        @keyframes fade-in-up {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .animate-slide-in-left { animation: slide-in-left 0.3s ease-out; }
        .animate-fade-in       { animation: fade-in-up 0.5s ease forwards; }

        .input-field { transition: all 0.3s cubic-bezier(0.4,0,0.2,1); }
        .input-field:focus { transform: translateY(-1px); box-shadow: 0 8px 20px rgba(59,130,246,0.15); }

        #camera-stream { width: 100%; max-height: 300px; object-fit: cover; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

    {{-- ===== SIDEBAR ===== --}}
    <div id="driver-sidebar" class="fixed inset-y-0 left-0 z-50 w-72 bg-white/95 backdrop-blur-xl border-r border-white/20 transform -translate-x-full lg:translate-x-0 transition-transform duration-500 ease-out shadow-2xl flex flex-col">

        <div id="ketupat-container">
            <div class="ketupat-wrap" id="ketupatObj">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80" width="80" height="80">
                    <polygon points="40,4 76,40 40,76 4,40"   fill="#3b82f6" stroke="#2563eb" stroke-width="2"/>
                    <polygon points="40,14 66,40 40,66 14,40" fill="#60a5fa" stroke="#3b82f6" stroke-width="1.5"/>
                    <polygon points="40,24 56,40 40,56 24,40" fill="#93c5fd" stroke="#3b82f6" stroke-width="1"/>
                    <circle cx="40" cy="40" r="5" fill="#2563eb"/>
                    <line x1="40" y1="0" x2="40" y2="10" stroke="#1d4ed8" stroke-width="3" stroke-linecap="round"/>
                    <circle cx="40" cy="2" r="3" fill="#1d4ed8"/>
                </svg>
                <div class="ketupat-eyes"><span class="eye left-eye">👀</span></div>
            </div>
        </div>

        <div id="sidebar-stars-container"></div>

        <div class="flex items-center justify-between h-20 px-6 border-b border-blue-200 bg-gradient-to-r from-blue-700 via-blue-600 to-blue-500">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gray-50 backdrop-blur-sm rounded-xl flex items-center justify-center">
                    <img src="{{ \App\Providers\AppServiceProvider::versionedAsset('bukitmega_logo.png') }}" alt="BM Logo" class="w-8 h-8 object-contain">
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

        <nav class="flex-1 px-6 py-8 overflow-y-auto">
            <ul class="space-y-2">
                <li>
                    <a href="{{ route('driver.dashboard') }}"
                       class="nav-link flex items-center space-x-4 px-4 py-3 rounded-xl font-semibold transition-all duration-300 group
                              {{ request()->routeIs('driver.dashboard') ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-lg active-nav' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-700' }}">
                        <div class="w-5 h-5 transition-colors {{ request()->routeIs('driver.dashboard') ? 'text-white' : 'text-gray-400 group-hover:text-blue-600' }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                            </svg>
                        </div>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('driver.surat-jalan') }}"
                       class="nav-link flex items-center space-x-4 px-4 py-3 rounded-xl font-semibold transition-all duration-300 group
                              {{ request()->routeIs('driver.surat-jalan') ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-lg active-nav' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-700' }}">
                        <div class="w-5 h-5 transition-colors {{ request()->routeIs('driver.surat-jalan') ? 'text-white' : 'text-gray-400 group-hover:text-blue-600' }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                        </div>
                        <span>Upload Surat Jalan</span>
                    </a>
                </li>
            </ul>
        </nav>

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

    <div id="sidebar-backdrop" class="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm lg:hidden hidden transition-opacity duration-300" onclick="closeSidebar()"></div>

    <button onclick="openSidebar()" class="fixed top-6 left-6 z-30 lg:hidden bg-white/90 backdrop-blur-xl rounded-xl shadow-xl p-4 border border-white/20 hover:bg-white transition-all duration-300 pulse-glow">
        <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </button>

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
        <div class="h-20"></div>

        <div class="p-6 animate-fade-in">
            <div class="max-w-lg mx-auto">

                <div class="bg-gradient-to-r from-blue-600 to-blue-500 rounded-2xl p-6 text-white shadow-xl mb-6">
                    <div class="flex items-center space-x-4">
                        <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-black">Upload Surat Jalan</h2>
                            <p class="text-blue-100 text-sm mt-0.5">Isi form dan ambil foto surat jalan</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow border border-gray-100 p-6 space-y-5">
                    <form action="{{ route('driver.surat-jalan.store') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                        @csrf

                        {{-- Nama Perusahaan --}}
                        <div class="space-y-1.5">
                            <label for="nama_perusahaan" class="block text-sm font-bold text-gray-700">
                                Nama Perusahaan <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                </div>
                                <input
                                    id="nama_perusahaan"
                                    type="text"
                                    name="nama_perusahaan"
                                    value="{{ old('nama_perusahaan') }}"
                                    placeholder="Contoh: PT. Bukit Mega Logistik"
                                    required
                                    class="input-field block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent font-medium @error('nama_perusahaan') border-red-400 @enderror">
                            </div>
                            @error('nama_perusahaan')
                                <p class="text-red-500 text-xs font-medium flex items-center space-x-1">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                    <span>{{ $message }}</span>
                                </p>
                            @enderror
                        </div>

                        {{-- No Polisi --}}
                        <div class="space-y-1.5">
                            <label for="no_polisi" class="block text-sm font-bold text-gray-700">
                                Nomor Polisi <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l2 2h10l2-2zM13 6l2 2h3a1 1 0 011 1v7l-2 2"/>
                                    </svg>
                                </div>
                                <input
                                    id="no_polisi"
                                    type="text"
                                    name="no_polisi"
                                    value="{{ old('no_polisi') }}"
                                    placeholder="Contoh: B 1234 ABC"
                                    required
                                    style="text-transform: uppercase;"
                                    class="input-field block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent font-bold tracking-wider @error('no_polisi') border-red-400 @enderror">
                            </div>
                            @error('no_polisi')
                                <p class="text-red-500 text-xs font-medium flex items-center space-x-1">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                    <span>{{ $message }}</span>
                                </p>
                            @enderror
                        </div>

                        {{-- Upload Foto (Camera Only) --}}
                        <div class="space-y-1.5">
                            <label class="block text-sm font-bold text-gray-700">
                                Foto Surat Jalan <span class="text-red-500">*</span>
                            </label>

                            {{-- Tombol buka kamera --}}
                            <div id="open-camera-btn"
                                onclick="startCamera()"
                                class="border-2 border-dashed border-gray-200 rounded-xl p-6 text-center cursor-pointer hover:border-blue-400 hover:bg-blue-50 transition-all duration-300">
                                <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-7 h-7 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <p class="font-bold text-gray-700">Tap untuk membuka kamera</p>
                                <p class="text-xs text-gray-400 mt-1">Foto diambil langsung</p>
                            </div>

                            {{-- Live camera stream --}}
                            <div id="camera-section" class="hidden">
                                <video id="camera-stream" autoplay playsinline muted
                                    class="w-full rounded-xl border-2 border-blue-300 bg-black"></video>
                                <div class="mt-3 space-y-2">
                                    <button type="button" onclick="capturePhoto()"
                                        class="w-full flex items-center justify-center space-x-2 py-3 px-6
                                               bg-gradient-to-r from-green-500 to-green-600
                                               hover:from-green-600 hover:to-green-700
                                               text-white font-bold rounded-xl shadow-lg transition-all duration-300 active:scale-95">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                            <circle cx="12" cy="13" r="3" stroke="currentColor" stroke-width="2"/>
                                        </svg>
                                        <span>Ambil Foto Sekarang</span>
                                    </button>
                                    <button type="button" onclick="stopCamera()"
                                        class="w-full py-2 px-6 border border-gray-300 text-gray-600 font-semibold rounded-xl hover:bg-gray-50 transition-all duration-300 text-sm">
                                        Batalkan
                                    </button>
                                </div>
                            </div>

                            {{-- Preview hasil foto --}}
                            <div id="preview-container" class="hidden">
                                <div class="relative">
                                    <img id="preview-img" src="" alt="Preview"
                                        class="w-full max-h-64 mx-auto rounded-xl shadow-md object-contain border border-gray-100">
                                    <div class="absolute top-2 right-2 bg-green-500 text-white text-xs font-bold px-2 py-1 rounded-lg">
                                        ✓ Foto diambil
                                    </div>
                                </div>
                                <button type="button" onclick="retakePhoto()"
                                    class="mt-2 w-full py-2 px-6 border border-blue-300 text-blue-600 font-semibold rounded-xl hover:bg-blue-50 transition-all duration-300 text-sm flex items-center justify-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                    <span>Ambil Ulang</span>
                                </button>
                            </div>

                            {{-- Canvas hidden untuk capture --}}
                            <canvas id="camera-canvas" class="hidden"></canvas>

                            {{-- Hidden inputs --}}
                            <input type="hidden" name="foto_base64" id="foto_base64">
                            <input type="hidden" name="foto_ext" id="foto_ext" value="jpg">

                            @error('foto_base64')
                                <p class="text-red-500 text-xs font-medium flex items-center space-x-1">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                    <span>{{ $message }}</span>
                                </p>
                            @enderror
                        </div>

                        {{-- Submit --}}
                        <div class="pt-2">
                            <button type="submit" id="submitBtn"
                                class="w-full flex items-center justify-center space-x-2 py-3.5 px-6
                                       bg-gradient-to-r from-blue-600 to-blue-500
                                       hover:from-blue-700 hover:to-blue-600
                                       text-white font-bold rounded-xl shadow-lg
                                       transition-all duration-300 hover:scale-105 hover:shadow-xl
                                       focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                </svg>
                                <span id="submitText">Upload Surat Jalan</span>
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>

    <script>
        // SIDEBAR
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

        // LOGOUT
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

        // CAMERA 
        let cameraStream = null;

        async function startCamera() {
            try {
                const constraints = {
                    video: {
                        facingMode: { ideal: 'environment' },
                        width:  { ideal: 1280 },
                        height: { ideal: 720 }
                    }
                };

                cameraStream = await navigator.mediaDevices.getUserMedia(constraints);

                const video = document.getElementById('camera-stream');
                video.srcObject = cameraStream;

                document.getElementById('open-camera-btn').classList.add('hidden');
                document.getElementById('camera-section').classList.remove('hidden');
                document.getElementById('preview-container').classList.add('hidden');

            } catch (err) {
                console.error('Camera error:', err);
                let msg = 'Tidak dapat mengakses kamera.';
                if (err.name === 'NotAllowedError') {
                    msg = 'Izin kamera ditolak. Silakan izinkan akses kamera di pengaturan browser Anda.';
                } else if (err.name === 'NotFoundError') {
                    msg = 'Kamera tidak ditemukan di perangkat ini.';
                } else if (err.name === 'NotSupportedError') {
                    msg = 'Browser tidak mendukung akses kamera. Gunakan Chrome atau Safari terbaru.';
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Kamera Error',
                    text: msg,
                    confirmButtonColor: '#3b82f6',
                    customClass: { popup: 'rounded-2xl' }
                });
            }
        }

        function capturePhoto() {
            const video  = document.getElementById('camera-stream');
            const canvas = document.getElementById('camera-canvas');

            canvas.width  = video.videoWidth;
            canvas.height = video.videoHeight;

            const ctx = canvas.getContext('2d');
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

            const dataURL = canvas.toDataURL('image/jpeg', 0.85);

            // Simpan ke hidden input
            document.getElementById('foto_base64').value = dataURL;
            document.getElementById('foto_ext').value    = 'jpg';

            // Tampilkan preview
            document.getElementById('preview-img').src = dataURL;
            document.getElementById('preview-container').classList.remove('hidden');

            // Sembunyikan camera
            document.getElementById('camera-section').classList.add('hidden');

            // Stop stream
            stopStream();
        }

        function stopCamera() {
            stopStream();
            document.getElementById('camera-section').classList.add('hidden');
            document.getElementById('open-camera-btn').classList.remove('hidden');
        }

        function stopStream() {
            if (cameraStream) {
                cameraStream.getTracks().forEach(track => track.stop());
                cameraStream = null;
            }
        }

        function retakePhoto() {
            document.getElementById('preview-container').classList.add('hidden');
            document.getElementById('foto_base64').value = '';
            startCamera();
        }

        // FORM SUBMIT
        document.getElementById('uploadForm').addEventListener('submit', function(e) {
            // Validasi foto wajib diambil
            if (!document.getElementById('foto_base64').value) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Foto Belum Diambil',
                    text: 'Silakan ambil foto surat jalan terlebih dahulu.',
                    confirmButtonColor: '#3b82f6',
                    customClass: { popup: 'rounded-2xl' }
                });
                return;
            }

            const btn  = document.getElementById('submitBtn');
            const text = document.getElementById('submitText');
            btn.disabled = true;
            btn.classList.add('opacity-75', 'cursor-not-allowed');
            text.innerHTML = `
                <div class="flex items-center space-x-2">
                    <div class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                    <span>Mengupload...</span>
                </div>`;
        });

        // ========== NO POLISI UPPERCASE ==========
        document.getElementById('no_polisi').addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });

        // ========== MOBILE NAV ==========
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
            const starChars = ['★','✦','✧','⭐','🌟','✨','💫'];
            const colors    = ['#3b82f6','#60a5fa','#93c5fd','#2563eb','#bfdbfe','#dbeafe','#eff6ff'];
            function createStar() {
                const star     = document.createElement('span');
                star.classList.add('sidebar-star');
                star.textContent = starChars[Math.floor(Math.random() * starChars.length)];
                const size     = Math.random() * 0.7 + 0.5;
                const duration = Math.random() * 6 + 5;
                const delay    = Math.random() * 2;
                const color    = colors[Math.floor(Math.random() * colors.length)];
                star.style.left              = Math.random() * 288 + 'px';
                star.style.fontSize          = size + 'em';
                star.style.color             = color;
                star.style.textShadow        = `0 0 6px ${color}`;
                star.style.animationDuration = duration + 's';
                star.style.animationDelay    = delay + 's';
                container.appendChild(star);
                setTimeout(() => { if (star.parentNode) star.remove(); }, (duration + delay) * 1000 + 200);
            }
            setInterval(createStar, 600);
            for (let i = 0; i < 4; i++) setTimeout(createStar, i * 150);
        })();

        // ========== ALERTS ==========
        @if(session('error'))
        Swal.fire({
            icon: 'error', title: 'Gagal!',
            text: '{{ session("error") }}',
            confirmButtonColor: '#3b82f6',
            customClass: { popup: 'rounded-2xl' }
        });
        @endif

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