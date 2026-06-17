<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Road Shipments | BM Logistics</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="h-full bg-gray-50 font-sans" style="font-family: Inter, sans-serif;">
    @include('components.sidebar')
    <div class="lg:pl-64 min-h-screen">
        <div class="h-20"></div>
        <div class="max-w-4xl mx-auto px-6 py-10">
            <div class="text-center mb-10">
                <div class="inline-flex items-center space-x-2 bg-white rounded-full px-4 py-2 border border-gray-200 shadow mb-4">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0M1 1h4l2.68 13.39a2 2 0 001.98 1.61H17a2 2 0 001.98-1.71l1.38-9H6"/>
                    </svg>
                    <span class="text-gray-700 font-semibold text-sm">Road Shipments</span>
                </div>
                <h1 class="text-3xl font-bold text-gray-900">Road Shipments</h1>
                <p class="text-gray-500 mt-2">Select a category to manage</p>
            </div>
 
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
 
                <!-- Direct Delivery Order Card -->
                <a href="{{ route('road-shipments.surat-jalan.index') }}"
                   class="group bg-white rounded-2xl border border-gray-200 shadow hover:shadow-xl hover:border-emerald-300 transition-all duration-300 p-6 flex flex-col items-center text-center hover:-translate-y-1">
                    <div class="w-16 h-16 bg-gradient-to-r from-emerald-500 to-green-500 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-1">Direct Delivery Order</h3>
                    <p class="text-sm text-gray-500">Create and manage direct delivery order, generate QR Codes for drivers</p>
                    <div class="mt-4 inline-flex items-center text-emerald-600 font-semibold text-sm group-hover:gap-2 gap-1 transition-all">
                        <span>Open</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </a>
 
                <!-- Delivery Order Bukitmega Card -->
                <a href="{{ route('direct-surat-jalan.index') }}"
                   class="group bg-white rounded-2xl border border-gray-200 shadow hover:shadow-xl hover:border-indigo-300 transition-all duration-300 p-6 flex flex-col items-center text-center hover:-translate-y-1">
                    <div class="w-16 h-16 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-1">Delivery Order Bukitmega</h3>
                    <p class="text-sm text-gray-500">DO data pulled automatically from BukitMega system, QR codes ready instantly</p>
                    <div class="mt-4 inline-flex items-center text-indigo-600 font-semibold text-sm group-hover:gap-2 gap-1 transition-all">
                        <span>Open</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </a>
 
            </div>
        </div>
    </div>
</body>
<!-- Loading Overlay -->
<div id="loadingOverlay" class="fixed inset-0 z-50 hidden items-center justify-center" 
     style="background: rgba(0,0,0,0.45); backdrop-filter: blur(4px);">
    <div class="bg-white rounded-2xl shadow-2xl px-10 py-8 flex flex-col items-center gap-4 max-w-xs w-full mx-4">
        <div class="relative w-16 h-16">
            <div class="absolute inset-0 rounded-full border-4 border-indigo-100"></div>
            <div class="absolute inset-0 rounded-full border-4 border-transparent border-t-indigo-600 animate-spin"></div>
            <div class="absolute inset-0 flex items-center justify-center">
                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
        </div>
        <div class="text-center">
            <p class="text-gray-900 font-bold text-base">Loading Data...</p>
            <p class="text-gray-500 text-sm mt-1">Fetching DO data from BukitMega system, please wait...</p>
        </div>
        <div class="flex gap-1.5">
            <div class="w-2 h-2 rounded-full bg-indigo-600 animate-bounce" style="animation-delay: 0s"></div>
            <div class="w-2 h-2 rounded-full bg-indigo-600 animate-bounce" style="animation-delay: 0.15s"></div>
            <div class="w-2 h-2 rounded-full bg-indigo-600 animate-bounce" style="animation-delay: 0.3s"></div>
        </div>
    </div>
</div>

<script>
    function showLoading() {
        const overlay = document.getElementById('loadingOverlay');
        overlay.classList.remove('hidden');
        overlay.classList.add('flex');
    }

    // Intercept klik card Delivery Order Bukitmega
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('a[href]').forEach(function (link) {
            const href = link.getAttribute('href') || '';
            if (href.includes('direct-surat-jalan')) {
                link.addEventListener('click', function (e) {
                    e.preventDefault();
                    showLoading();
                    setTimeout(function () {
                        window.location.href = href;
                    }, 100);
                });
            }
        });
    });
</script>
</html>
 