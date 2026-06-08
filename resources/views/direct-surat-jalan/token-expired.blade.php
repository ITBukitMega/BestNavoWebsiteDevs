<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Link Sudah Expired</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-xl max-w-sm w-full p-8 text-center">
        <div class="w-20 h-20 bg-gradient-to-r from-red-400 to-red-500 rounded-full flex items-center justify-center mx-auto mb-5">
            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>
        <div class="inline-flex items-center gap-1.5 bg-indigo-50 border border-indigo-200 rounded-full px-3 py-1 mb-3">
            <span class="text-xs font-bold text-indigo-600 uppercase tracking-wide">Direct BukitMega</span>
        </div>
        <h2 class="text-xl font-bold text-gray-900 mb-2">Link Sudah Expired</h2>
        <p class="text-gray-500 text-sm mb-4">QR Code ini sudah pernah digunakan dan tidak dapat dipakai lagi.</p>

        @if($do)
        <div class="bg-gray-50 rounded-xl p-3 text-sm text-left space-y-1.5 mb-4">
            <div class="flex justify-between gap-2">
                <span class="text-gray-500">Delivery No</span>
                <span class="font-bold text-gray-900">{{ $do->DELIVERYNO }}</span>
            </div>
            @if($do->CUSTOMER)
            <div class="flex justify-between items-start gap-2">
                <span class="text-gray-500 flex-shrink-0">Customer</span>
                <span class="font-semibold text-right text-gray-800">{{ $do->CUSTOMER }}</span>
            </div>
            @endif
        </div>
        @endif

        <div class="bg-gray-50 rounded-xl p-3 text-sm text-gray-500">
            Hubungi admin jika ada kendala.
        </div>
    </div>
</body>
</html>