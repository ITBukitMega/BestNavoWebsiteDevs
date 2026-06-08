<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code — {{ $do->DELIVERYNO }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        @media print {
            .no-print { display: none !important; }
            body { background: white; }
            .print-card { box-shadow: none !important; border: 1px solid #e5e7eb !important; }
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-6">
    <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full p-8 text-center print-card">

        <!-- Header -->
        <div class="mb-5">
            <div class="w-14 h-14 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-3">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                </svg>
            </div>
            <div class="inline-flex items-center gap-2 bg-blue-50 border border-blue-200 rounded-full px-3 py-1 mb-2">
                <span class="text-xs font-bold text-blue-700 uppercase tracking-wide">Direct BukitMega</span>
            </div>
            <h2 class="text-lg font-bold text-gray-900">QR Code Surat Jalan</h2>
            <p class="text-sm text-gray-500 mt-0.5">Scan untuk konfirmasi pengiriman</p>
        </div>

        <!-- QR Code -->
        <div class="flex justify-center mb-5">
            <div class="p-4 border-2 border-indigo-200 rounded-2xl bg-white shadow-inner">
                <div id="qrcode"></div>
            </div>
        </div>

        <!-- Detail Info -->
        <div class="bg-gray-50 rounded-xl p-4 mb-5 text-left space-y-2.5">
            <div class="flex justify-between items-start text-sm gap-2">
                <span class="text-gray-500 font-medium flex-shrink-0">Delivery No</span>
                <span class="font-bold text-gray-900 text-right">{{ $do->DELIVERYNO }}</span>
            </div>
            @if($do->DELIVERYDATE)
            <div class="flex justify-between text-sm gap-2">
                <span class="text-gray-500 font-medium flex-shrink-0">Delivery Date</span>
                <span class="font-semibold text-gray-800">{{ \Carbon\Carbon::parse($do->DELIVERYDATE)->format('d M Y') }}</span>
            </div>
            @endif
            @if($do->SONO)
            <div class="flex justify-between text-sm gap-2">
                <span class="text-gray-500 font-medium flex-shrink-0">SO No</span>
                <span class="font-semibold text-gray-800">{{ $do->SONO }}</span>
            </div>
            @endif
            @if($do->CUSTOMER)
            <div class="flex justify-between items-start text-sm gap-2">
                <span class="text-gray-500 font-medium flex-shrink-0">Customer</span>
                <span class="font-semibold text-gray-800 text-right">{{ $do->CUSTOMER }}</span>
            </div>
            @endif
            @if($do->ITEM)
            <div class="flex justify-between items-start text-sm gap-2">
                <span class="text-gray-500 font-medium flex-shrink-0">Item</span>
                <span class="font-semibold text-gray-800 text-right">{{ $do->ITEM }}</span>
            </div>
            @endif
            @if($do->QTY)
            <div class="flex justify-between text-sm gap-2">
                <span class="text-gray-500 font-medium flex-shrink-0">Qty</span>
                <span class="font-bold text-gray-900">{{ $do->QTY }}</span>
            </div>
            @endif
            @if($do->DRIVER)
            <div class="flex justify-between text-sm gap-2">
                <span class="text-gray-500 font-medium flex-shrink-0">Driver</span>
                <span class="font-semibold text-gray-800">{{ $do->DRIVER }}</span>
            </div>
            @endif
            @if($do->PLATNO)
            <div class="flex justify-between text-sm gap-2">
                <span class="text-gray-500 font-medium flex-shrink-0">Plat No</span>
                <span class="font-mono font-bold text-gray-800">{{ $do->PLATNO }}</span>
            </div>
            @endif
            @if($do->STATUS)
            <div class="flex justify-between text-sm gap-2">
                <span class="text-gray-500 font-medium flex-shrink-0">Status DO</span>
                <span class="inline-flex px-2 py-0.5 bg-blue-100 text-blue-700 text-xs font-bold rounded-full">{{ $do->STATUS }}</span>
            </div>
            @endif
            <div class="flex justify-between text-sm gap-2 pt-1 border-t border-gray-200">
                <span class="text-gray-500 font-medium flex-shrink-0">SJ Status</span>
                @if($sj->is_used)
                <span class="text-emerald-600 font-bold text-sm">✓ Sudah digunakan</span>
                @else
                <span class="text-amber-600 font-bold text-sm">⏳ Menunggu scan</span>
                @endif
            </div>
        </div>

        <!-- URL info -->
        <div class="bg-indigo-50 rounded-xl p-3 mb-5 break-all">
            <p class="text-xs text-indigo-700 font-mono">{{ $uploadUrl }}</p>
        </div>

        <!-- Buttons -->
        <div class="flex gap-3 no-print">
            <button onclick="window.print()"
                class="flex-1 flex items-center justify-center gap-2 py-2.5 bg-gray-800 hover:bg-gray-900 text-white text-sm font-semibold rounded-xl transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Print
            </button>
            <a href="{{ route('direct-surat-jalan.index') }}"
                class="flex-1 flex items-center justify-center gap-2 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl transition-all no-print">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali
            </a>
        </div>
    </div>

    <script>
        new QRCode(document.getElementById("qrcode"), {
            text: "{{ $uploadUrl }}",
            width: 220,
            height: 220,
            colorDark: "#3730a3",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H
        });
    </script>
</body>
</html>