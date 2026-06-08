<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Berhasil</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-sm w-full p-8 text-center">
        <div class="w-20 h-20 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full flex items-center justify-center mx-auto mb-5 shadow-lg">
            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <div class="inline-flex items-center gap-1.5 bg-indigo-50 border border-indigo-200 rounded-full px-3 py-1 mb-3">
            <span class="text-xs font-bold text-indigo-600 uppercase tracking-wide">Direct BukitMega</span>
        </div>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Berhasil!</h2>
        <p class="text-gray-500 text-sm mb-6">Foto konfirmasi pengiriman telah berhasil diupload.</p>

        <div class="bg-gray-50 rounded-xl p-4 text-left space-y-2.5 mb-6 text-sm">
            <div class="flex justify-between gap-2">
                <span class="text-gray-500">Delivery No</span>
                <span class="font-bold text-gray-900">{{ $do->DELIVERYNO }}</span>
            </div>
            @if($do->CUSTOMER)
            <div class="flex justify-between items-start gap-2">
                <span class="text-gray-500 flex-shrink-0">Customer</span>
                <span class="font-semibold text-right">{{ $do->CUSTOMER }}</span>
            </div>
            @endif
            @if($do->ITEM)
            <div class="flex justify-between items-start gap-2">
                <span class="text-gray-500 flex-shrink-0">Item</span>
                <span class="font-semibold text-right">{{ $do->ITEM }}</span>
            </div>
            @endif
            <div class="flex justify-between gap-2">
                <span class="text-gray-500">Waktu Upload</span>
                <span class="font-semibold">
                    {{ $sj->uploaded_at ? \Carbon\Carbon::parse($sj->uploaded_at)->format('d M Y H:i') : '-' }}
                </span>
            </div>
        </div>

        <div class="bg-amber-50 border border-amber-200 rounded-xl p-3">
            <p class="text-xs text-amber-700 font-semibold">🔒 Link ini sudah tidak aktif</p>
            <p class="text-xs text-amber-600 mt-0.5">QR Code sudah tidak dapat digunakan kembali</p>
        </div>
    </div>
</body>
</html>