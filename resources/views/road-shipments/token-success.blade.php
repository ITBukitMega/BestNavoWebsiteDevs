<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Berhasil</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gradient-to-br from-emerald-50 to-green-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-sm w-full p-8 text-center">
        <div class="w-20 h-20 bg-gradient-to-r from-emerald-400 to-green-500 rounded-full flex items-center justify-center mx-auto mb-5 shadow-lg">
            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Berhasil!</h2>
        <p class="text-gray-500 text-sm mb-6">Foto surat jalan telah berhasil diupload dan dikonfirmasi.</p>
        <div class="bg-gray-50 rounded-xl p-4 text-left space-y-2 mb-6 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-500">No SJ</span>
                <span class="font-bold">{{ $sj->no_sj }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">PT Tujuan</span>
                <span class="font-semibold text-right max-w-[55%]">{{ $sj->pt_tujuan }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Waktu Upload</span>
                <span class="font-semibold">{{ $sj->uploaded_at ? \Carbon\Carbon::parse($sj->uploaded_at)->format('d M Y H:i') : '-' }}</span>
            </div>
        </div>
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-3">
            <p class="text-xs text-amber-700 font-semibold">🔒 Link ini sudah tidak aktif</p>
            <p class="text-xs text-amber-600 mt-0.5">QR Code sudah tidak dapat digunakan kembali</p>
        </div>
    </div>
</body>
</html>