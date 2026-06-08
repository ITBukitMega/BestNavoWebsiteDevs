<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Konfirmasi Pengiriman</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .input-anim { transition: all .3s cubic-bezier(.4, 0, .2, 1); }
        .input-anim:focus { transform: translateY(-1px); box-shadow: 0 8px 20px rgba(79, 70, 229, .15); }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-sm">
        <!-- Header -->
        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-3 shadow-lg">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                </svg>
            </div>
            <div class="inline-flex items-center gap-1.5 bg-white border border-indigo-200 rounded-full px-3 py-1 mb-2">
                <span class="text-xs font-bold text-indigo-600 uppercase tracking-wide">Direct BukitMega</span>
            </div>
            <h1 class="text-xl font-bold text-gray-900">Konfirmasi Pengiriman</h1>
            <p class="text-sm text-gray-500 mt-1">Upload foto surat jalan sebagai bukti</p>
        </div>

        <!-- Info Card -->
        <div class="bg-white rounded-2xl shadow border border-gray-100 p-4 mb-4">
            <div class="space-y-2.5 text-sm">
                <div class="flex justify-between gap-2">
                    <span class="text-gray-500 flex-shrink-0">Delivery No</span>
                    <span class="font-bold text-gray-900">{{ $do->DELIVERYNO }}</span>
                </div>
                @if($do->DELIVERYDATE)
                <div class="flex justify-between gap-2">
                    <span class="text-gray-500 flex-shrink-0">Tanggal</span>
                    <span class="font-semibold text-gray-800">{{ \Carbon\Carbon::parse($do->DELIVERYDATE)->format('d M Y') }}</span>
                </div>
                @endif
                @if($do->CUSTOMER)
                <div class="flex justify-between items-start gap-2">
                    <span class="text-gray-500 flex-shrink-0">Customer</span>
                    <span class="font-semibold text-gray-800 text-right">{{ $do->CUSTOMER }}</span>
                </div>
                @endif
                @if($do->ITEM)
                <div class="flex justify-between items-start gap-2">
                    <span class="text-gray-500 flex-shrink-0">Item</span>
                    <span class="font-semibold text-gray-800 text-right">{{ $do->ITEM }}</span>
                </div>
                @endif
                @if($do->QTY)
                <div class="flex justify-between gap-2">
                    <span class="text-gray-500 flex-shrink-0">Qty</span>
                    <span class="font-bold text-gray-900">{{ $do->QTY }}</span>
                </div>
                @endif
                @if($do->DRIVER)
                <div class="flex justify-between gap-2">
                    <span class="text-gray-500 flex-shrink-0">Driver</span>
                    <span class="font-semibold text-gray-800">{{ $do->DRIVER }}</span>
                </div>
                @endif
                @if($do->PLATNO)
                <div class="flex justify-between gap-2">
                    <span class="text-gray-500 flex-shrink-0">Plat No</span>
                    <span class="font-mono font-bold text-gray-800">{{ $do->PLATNO }}</span>
                </div>
                @endif
            </div>
        </div>

        <!-- Upload Form -->
        <div class="bg-white rounded-2xl shadow border border-gray-100 p-5">
            <form action="{{ route('direct.token.store', $sj->token) }}" method="POST" id="uploadForm">
                @csrf

                <div class="space-y-3 mb-4">
                    <label class="block text-sm font-bold text-gray-700">
                        Foto Surat Jalan <span class="text-red-500">*</span>
                    </label>

                    <!-- Open camera button -->
                    <div id="open-camera-btn" onclick="startCamera()"
                        class="border-2 border-dashed border-gray-200 rounded-xl p-5 text-center cursor-pointer hover:border-indigo-400 hover:bg-indigo-50 transition-all">
                        <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center mx-auto mb-2">
                            <svg class="w-6 h-6 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <p class="font-semibold text-gray-700 text-sm">Tap untuk buka kamera</p>
                        <p class="text-xs text-gray-400 mt-0.5">Foto langsung dari kamera</p>
                    </div>

                    <!-- Live stream -->
                    <div id="camera-section" class="hidden">
                        <video id="camera-stream" autoplay playsinline muted
                            class="w-full rounded-xl border-2 border-indigo-300 bg-black max-h-64 object-cover"></video>
                        <div class="mt-2 space-y-2">
                            <button type="button" onclick="capturePhoto()"
                                class="w-full flex items-center justify-center gap-2 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold rounded-xl transition-all active:scale-95">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                </svg>
                                Ambil Foto
                            </button>
                            <button type="button" onclick="stopCamera()"
                                class="w-full py-2 border border-gray-300 text-gray-600 text-sm font-semibold rounded-xl hover:bg-gray-50 transition-all">
                                Batalkan
                            </button>
                        </div>
                    </div>

                    <!-- Preview -->
                    <div id="preview-container" class="hidden">
                        <div class="relative">
                            <img id="preview-img" src="" alt="Preview"
                                class="w-full max-h-56 rounded-xl shadow object-contain border border-gray-100">
                            <div class="absolute top-2 right-2 bg-indigo-600 text-white text-xs font-bold px-2 py-1 rounded-lg">
                                ✓ Foto diambil
                            </div>
                        </div>
                        <button type="button" onclick="retakePhoto()"
                            class="mt-2 w-full py-2 border border-indigo-300 text-indigo-600 text-sm font-semibold rounded-xl hover:bg-indigo-50 transition-all flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            Ambil Ulang
                        </button>
                    </div>

                    <canvas id="camera-canvas" class="hidden"></canvas>
                    <input type="hidden" name="foto_base64" id="foto_base64">
                </div>

                <input type="hidden" name="latitude" id="latitude">
                <input type="hidden" name="longitude" id="longitude">
                <input type="hidden" name="lokasi_nama" id="lokasi_nama">

                <!-- Lokasi Status -->
                <div id="lokasi-status" class="mb-4 hidden">
                    <div class="flex items-center gap-2 bg-blue-50 border border-blue-200 rounded-xl px-3 py-2.5">
                        <div id="lokasi-icon" class="flex-shrink-0">
                            <div class="w-4 h-4 border-2 border-blue-400 border-t-transparent rounded-full animate-spin"></div>
                        </div>
                        <p id="lokasi-text" class="text-xs text-blue-700 font-medium">Mengambil lokasi...</p>
                    </div>
                </div>

                <button type="submit" id="submitBtn"
                    class="w-full flex items-center justify-center gap-2 py-3.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold rounded-xl shadow-lg transition-all hover:scale-105 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                    </svg>
                    <span id="submitText">Submit & Konfirmasi</span>
                </button>
            </form>
        </div>

        <p class="text-center text-xs text-gray-400 mt-4">
            Link ini hanya dapat digunakan sekali.
        </p>
    </div>

    <script>
        let cameraStream = null;

        function getLocation() {
            const statusBox  = document.getElementById('lokasi-status');
            const statusText = document.getElementById('lokasi-text');
            const statusIcon = document.getElementById('lokasi-icon');
            statusBox.classList.remove('hidden');

            if (!navigator.geolocation) {
                statusText.textContent = 'GPS tidak didukung perangkat ini.';
                statusBox.className = statusBox.className.replace('bg-blue-50', 'bg-red-50').replace('border-blue-200', 'border-red-200');
                statusText.className = statusText.className.replace('text-blue-700', 'text-red-700');
                statusIcon.innerHTML = '<svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>';
                return;
            }

            navigator.geolocation.getCurrentPosition(
                async function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    document.getElementById('latitude').value  = lat;
                    document.getElementById('longitude').value = lng;

                    statusIcon.innerHTML = '<svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>';
                    statusBox.classList.replace('bg-blue-50',    'bg-emerald-50');
                    statusBox.classList.replace('border-blue-200','border-emerald-200');
                    statusText.classList.replace('text-blue-700','text-emerald-700');
                    statusText.textContent = `📍 ${lat.toFixed(5)}, ${lng.toFixed(5)} — Mengambil nama lokasi...`;

                    try {
                        const res  = await fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json&addressdetails=1`, { headers: { 'Accept-Language': 'id' }});
                        const data = await res.json();
                        const addr = data.address || {};
                        const lokasi = [
                            addr.road || addr.pedestrian || addr.footway || '',
                            addr.suburb || addr.neighbourhood || '',
                            addr.city || addr.town || addr.village || '',
                            addr.state || '',
                        ].filter(Boolean).join(', ');
                        const namaLokasi = lokasi || data.display_name || `${lat}, ${lng}`;
                        document.getElementById('lokasi_nama').value = namaLokasi;
                        statusText.textContent = '📍 ' + namaLokasi;
                    } catch (e) {
                        const fallback = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
                        document.getElementById('lokasi_nama').value = fallback;
                        statusText.textContent = '📍 ' + fallback;
                    }
                },
                function(error) {
                    let msg = 'Lokasi tidak dapat diambil.';
                    if (error.code === error.PERMISSION_DENIED)    msg = 'Izin lokasi ditolak.';
                    if (error.code === error.POSITION_UNAVAILABLE) msg = 'Sinyal GPS lemah.';
                    if (error.code === error.TIMEOUT)              msg = 'Timeout mengambil lokasi.';
                    statusIcon.innerHTML = '<svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>';
                    statusBox.classList.replace('bg-blue-50',    'bg-amber-50');
                    statusBox.classList.replace('border-blue-200','border-amber-200');
                    statusText.classList.replace('text-blue-700','text-amber-700');
                    statusText.textContent = '⚠️ ' + msg;
                },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
            );
        }

        async function startCamera() {
            getLocation();
            try {
                cameraStream = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: { ideal: 'environment' }, width: { ideal: 1280 }, height: { ideal: 720 } }
                });
                document.getElementById('camera-stream').srcObject = cameraStream;
                document.getElementById('open-camera-btn').classList.add('hidden');
                document.getElementById('camera-section').classList.remove('hidden');
                document.getElementById('preview-container').classList.add('hidden');
            } catch (err) {
                let msg = 'Tidak dapat mengakses kamera.';
                if (err.name === 'NotAllowedError') msg = 'Izin kamera ditolak.';
                Swal.fire({ icon: 'error', title: 'Kamera Error', text: msg, confirmButtonColor: '#4f46e5' });
            }
        }

        function capturePhoto() {
            const video  = document.getElementById('camera-stream');
            const canvas = document.getElementById('camera-canvas');
            canvas.width  = video.videoWidth;
            canvas.height = video.videoHeight;
            canvas.getContext('2d').drawImage(video, 0, 0);
            const dataURL = canvas.toDataURL('image/jpeg', 0.85);
            document.getElementById('foto_base64').value  = dataURL;
            document.getElementById('preview-img').src    = dataURL;
            document.getElementById('preview-container').classList.remove('hidden');
            document.getElementById('camera-section').classList.add('hidden');
            stopStream();
        }

        function stopCamera() {
            stopStream();
            document.getElementById('camera-section').classList.add('hidden');
            document.getElementById('open-camera-btn').classList.remove('hidden');
        }

        function stopStream() {
            if (cameraStream) { cameraStream.getTracks().forEach(t => t.stop()); cameraStream = null; }
        }

        function retakePhoto() {
            document.getElementById('preview-container').classList.add('hidden');
            document.getElementById('foto_base64').value = '';
            startCamera();
        }

        document.getElementById('uploadForm').addEventListener('submit', function(e) {
            if (!document.getElementById('foto_base64').value) {
                e.preventDefault();
                Swal.fire({ icon: 'warning', title: 'Foto Belum Diambil', confirmButtonColor: '#4f46e5' });
                return;
            }
            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.classList.add('opacity-75', 'cursor-not-allowed');
            document.getElementById('submitText').innerHTML =
                '<div class="flex items-center gap-2"><div class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></div><span>Mengupload...</span></div>';
        });
    </script>
</body>
</html>