<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code Surat Jalan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <!-- QR Code library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        @media print {
            .no-print { display: none !important; }
            body { background: white; }
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-6">
    <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full p-8 text-center">

        <!-- Header -->
        <div class="mb-6">
            <div class="w-16 h-16 bg-gradient-to-r from-emerald-500 to-green-500 rounded-2xl flex items-center justify-center mx-auto mb-3">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                </svg>
            </div>
            <h2 class="text-xl font-bold text-gray-900">QR Code Surat Jalan</h2>
            <p class="text-sm text-gray-500 mt-1">Scan untuk upload foto surat jalan</p>
        </div>

        <!-- QR Code -->
        <div class="flex justify-center mb-6">
            <div class="p-4 border-2 border-emerald-200 rounded-2xl bg-white shadow-inner">
                <div id="qrcode"></div>
            </div>
        </div>

        <!-- Detail Info -->
        <div class="bg-gray-50 rounded-xl p-4 mb-6 text-left space-y-2">
            <div class="flex justify-between text-sm">
                <span class="text-gray-500 font-medium">No SJ</span>
                <span class="font-bold text-gray-900">{{ $sj->no_sj }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-500 font-medium">Nama Supir</span>
                <span class="font-semibold text-gray-800">{{ $sj->nama_supir }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-500 font-medium">No Polisi</span>
                <span class="font-mono font-bold text-gray-800">{{ $sj->no_polisi }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-500 font-medium">PT Tujuan</span>
                <span class="font-semibold text-gray-800 text-right max-w-[60%]">{{ $sj->pt_tujuan }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-500 font-medium">Status</span>
                @if($sj->is_used)
                    <span class="text-emerald-600 font-bold">✓ Sudah digunakan</span>
                @else
                    <span class="text-amber-600 font-bold">⏳ Menunggu scan</span>
                @endif
            </div>
        </div>

        <!-- URL info -->
        <div class="bg-emerald-50 rounded-xl p-3 mb-6 break-all">
            <p class="text-xs text-emerald-700 font-mono">{{ $uploadUrl }}</p>
        </div>

        <!-- Buttons -->
        <div class="flex gap-3 no-print">
            <button onclick="window.print()"
                class="flex-1 flex items-center justify-center gap-2 py-2.5 bg-gray-800 hover:bg-gray-900 text-white text-sm font-semibold rounded-xl transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Print
            </button>
            <a href="{{ route('road-shipments.surat-jalan.index') }}"
                class="flex-1 flex items-center justify-center gap-2 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl transition-all no-print">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Kembali
            </a>
        </div>
    </div>

    <script>
        new QRCode(document.getElementById("qrcode"), {
            text: "{{ $uploadUrl }}",
            width: 220,
            height: 220,
            colorDark: "#065f46",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H
        });
    </script>
</body>
</html>