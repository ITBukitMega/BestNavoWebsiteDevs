<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Konfirmasi Pengiriman</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .input-anim { transition: all .3s cubic-bezier(.4, 0, .2, 1); }
        .input-anim:focus { transform: translateY(-1px); box-shadow: 0 8px 20px rgba(79, 70, 229, .15); }
        /* Crop area sizing */
        #crop-image-wrap { max-height: 60vh; background: #111827; }
        #crop-image-wrap img { display: block; max-width: 100%; }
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

                    <!-- STEP 1: Pilihan sumber foto -->
                    <div id="choice-section" class="grid grid-cols-2 gap-3">
                        <div onclick="chooseCamera()"
                            class="border-2 border-dashed border-gray-200 rounded-xl p-4 text-center cursor-pointer hover:border-indigo-400 hover:bg-indigo-50 transition-all">
                            <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center mx-auto mb-2">
                                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <p class="font-semibold text-gray-700 text-xs">Ambil Foto</p>
                            <p class="text-[10px] text-gray-400 mt-0.5">Kamera langsung</p>
                        </div>

                        <div onclick="chooseGallery()"
                            class="border-2 border-dashed border-gray-200 rounded-xl p-4 text-center cursor-pointer hover:border-indigo-400 hover:bg-indigo-50 transition-all">
                            <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center mx-auto mb-2">
                                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M4 8h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <p class="font-semibold text-gray-700 text-xs">Pilih dari Galeri</p>
                            <p class="text-[10px] text-gray-400 mt-0.5">Foto tersimpan</p>
                        </div>
                    </div>
                    <input type="file" id="gallery-input" accept="image/*" class="hidden">

                    <!-- Live stream kamera -->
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
                            <button type="button" onclick="cancelCamera()"
                                class="w-full py-2 border border-gray-300 text-gray-600 text-sm font-semibold rounded-xl hover:bg-gray-50 transition-all">
                                Batalkan
                            </button>
                        </div>
                    </div>

                    <!-- Crop step (dipakai baik untuk foto kamera maupun galeri) -->
                    <div id="crop-section" class="hidden">
                        <div id="crop-image-wrap" class="w-full rounded-xl border-2 border-indigo-300 overflow-hidden">
                            <img id="crop-image" src="" alt="Crop foto">
                        </div>
                        <p class="text-xs text-gray-500 text-center mt-2">Geser & sesuaikan kotak crop agar hanya kertas surat jalan yang terlihat</p>
                        <div class="mt-2 space-y-2">
                            <button type="button" onclick="confirmCrop()"
                                class="w-full flex items-center justify-center gap-2 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold rounded-xl transition-all active:scale-95">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Gunakan Crop Ini
                            </button>
                            <div class="grid grid-cols-2 gap-2">
                                <button type="button" onclick="skipCrop()"
                                    class="w-full py-2 border border-gray-300 text-gray-600 text-sm font-semibold rounded-xl hover:bg-gray-50 transition-all">
                                    Lewati Crop
                                </button>
                                <button type="button" onclick="showChoice()"
                                    class="w-full py-2 border border-gray-300 text-gray-600 text-sm font-semibold rounded-xl hover:bg-gray-50 transition-all">
                                    Ganti Foto
                                </button>
                            </div>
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
                        <div class="mt-2 grid grid-cols-2 gap-2">
                            <button type="button" onclick="recropPhoto()"
                                class="w-full py-2 border border-indigo-300 text-indigo-600 text-sm font-semibold rounded-xl hover:bg-indigo-50 transition-all flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h10v10M7 17L17 7"/>
                                </svg>
                                Crop Ulang
                            </button>
                            <button type="button" onclick="retakePhoto()"
                                class="w-full py-2 border border-indigo-300 text-indigo-600 text-sm font-semibold rounded-xl hover:bg-indigo-50 transition-all flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                Ganti Foto
                            </button>
                        </div>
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
        let cropper = null;                 // instance Cropper.js yang sedang aktif
        let capturedPhotoDataURL = null;     // foto ASLI (kamera ATAU galeri), sebelum di-crop
        let locationRequested = false;       // supaya prompt GPS cuma muncul sekali

        // ── LOKASI ──────────────────────────────────────────────
        // Catatan: geolocation browser ini berdiri sendiri, TIDAK bergantung
        // pada dari mana foto berasal (kamera atau galeri). Jadi lokasi tetap
        // terekam walau foto dipilih dari galeri, karena yang direkam adalah
        // posisi GPS user saat mengisi form ini, bukan metadata EXIF foto.
        function requestLocationOnce() {
            if (!locationRequested) {
                locationRequested = true;
                getLocation();
            }
        }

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

        // ── NAVIGASI ANTAR STEP ─────────────────────────────────
        function showChoice() {
            destroyCropper();
            stopStream();
            document.getElementById('choice-section').classList.remove('hidden');
            document.getElementById('camera-section').classList.add('hidden');
            document.getElementById('crop-section').classList.add('hidden');
            document.getElementById('preview-container').classList.add('hidden');
        }

        // ── SUMBER: KAMERA ──────────────────────────────────────
        function chooseCamera() {
            requestLocationOnce();
            document.getElementById('choice-section').classList.add('hidden');
            startCameraStream();
        }

        async function startCameraStream() {
            try {
                cameraStream = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: { ideal: 'environment' }, width: { ideal: 1280 }, height: { ideal: 720 } }
                });
                document.getElementById('camera-stream').srcObject = cameraStream;
                document.getElementById('camera-section').classList.remove('hidden');
            } catch (err) {
                let msg = 'Tidak dapat mengakses kamera.';
                if (err.name === 'NotAllowedError') msg = 'Izin kamera ditolak.';
                Swal.fire({ icon: 'error', title: 'Kamera Error', text: msg, confirmButtonColor: '#4f46e5' });
                showChoice();
            }
        }

        function capturePhoto() {
            const video  = document.getElementById('camera-stream');
            const canvas = document.getElementById('camera-canvas');
            canvas.width  = video.videoWidth;
            canvas.height = video.videoHeight;
            canvas.getContext('2d').drawImage(video, 0, 0);

            // Simpan foto ASLI (belum di-crop) supaya bisa crop ulang kapan saja tanpa rusak kualitas
            capturedPhotoDataURL = canvas.toDataURL('image/jpeg', 0.92);

            stopStream();
            document.getElementById('camera-section').classList.add('hidden');
            getLocation(); // refresh lokasi persis di momen foto dikonfirmasi
            openCropStep(capturedPhotoDataURL);
        }

        function cancelCamera() {
            stopStream();
            showChoice();
        }

        function stopStream() {
            if (cameraStream) { cameraStream.getTracks().forEach(t => t.stop()); cameraStream = null; }
        }

        // ── SUMBER: GALERI ──────────────────────────────────────
        function chooseGallery() {
            requestLocationOnce();
            document.getElementById('gallery-input').click();
        }

        document.getElementById('gallery-input').addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) return;

            if (!file.type.startsWith('image/')) {
                Swal.fire({ icon: 'warning', title: 'File Tidak Didukung', text: 'Pilih file gambar (JPG/PNG).', confirmButtonColor: '#4f46e5' });
                e.target.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function (ev) {
                capturedPhotoDataURL = ev.target.result;
                document.getElementById('choice-section').classList.add('hidden');
                getLocation(); // refresh lokasi setelah balik dari galeri (halaman sempat di-background saat picker terbuka)
                openCropStep(capturedPhotoDataURL);
            };
            reader.readAsDataURL(file);

            // reset value biar file yang sama bisa dipilih ulang kalau user "Ganti Foto"
            e.target.value = '';
        });

        // ── CROP (dipakai bersama, apapun sumber fotonya) ──────
        function openCropStep(dataURL) {
            const img = document.getElementById('crop-image');
            img.src = dataURL;
            document.getElementById('crop-section').classList.remove('hidden');

            destroyCropper();

            // Tunggu gambar selesai dimuat baru init Cropper, biar dimensinya kebaca dengan benar
            img.onload = function () {
                cropper = new Cropper(img, {
                    viewMode: 1,
                    dragMode: 'move',
                    autoCropArea: 0.95,
                    background: false,
                    responsive: true,
                    movable: true,
                    zoomable: true,
                    scalable: false,
                    rotatable: false,
                    guides: true,
                    highlight: true,
                });
            };
        }

        function destroyCropper() {
            if (cropper) {
                cropper.destroy();
                cropper = null;
            }
        }

        // Tombol "Gunakan Crop Ini"
        function confirmCrop() {
            if (!cropper) return;

            const canvas = cropper.getCroppedCanvas({
                maxWidth: 1600,
                maxHeight: 1600,
                imageSmoothingQuality: 'high',
            });

            if (!canvas) {
                Swal.fire({ icon: 'error', title: 'Gagal Crop', text: 'Coba atur ulang kotak crop.', confirmButtonColor: '#4f46e5' });
                return;
            }

            const dataURL = canvas.toDataURL('image/jpeg', 0.9);
            finishCrop(dataURL);
        }

        // Tombol "Lewati Crop" — pakai foto asli tanpa dipotong
        function skipCrop() {
            finishCrop(capturedPhotoDataURL);
        }

        function finishCrop(dataURL) {
            document.getElementById('foto_base64').value = dataURL;
            document.getElementById('preview-img').src   = dataURL;

            destroyCropper();
            document.getElementById('crop-section').classList.add('hidden');
            document.getElementById('preview-container').classList.remove('hidden');
        }

        // Tombol "Crop Ulang" di layar preview — selalu crop ulang dari foto ASLI
        function recropPhoto() {
            if (!capturedPhotoDataURL) return;
            document.getElementById('preview-container').classList.add('hidden');
            openCropStep(capturedPhotoDataURL);
        }

        // Tombol "Ganti Foto" (baik di crop-section maupun preview) — balik ke pilihan sumber
        function retakePhoto() {
            document.getElementById('foto_base64').value = '';
            capturedPhotoDataURL = null;
            showChoice();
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