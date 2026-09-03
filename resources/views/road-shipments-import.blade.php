<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="{{ \App\Providers\AppServiceProvider::versionedAsset('bm-nobg.ico') }}">
    <title>Road Shipments - Import Excel | BM Logistics</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.all.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['Inter', 'system-ui', 'sans-serif'],
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-up': 'slideUp 0.3s ease-out',
                        'bounce-gentle': 'bounceGentle 2s infinite',
                        'pulse-soft': 'pulseSoft 2s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    }
                }
            }
        }
    </script>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes bounceGentle {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-4px); }
            60% { transform: translateY(-2px); }
        }
        @keyframes pulseSoft {
            0%, 100% { opacity: 1; }
            50%       { opacity: .8; }
        }

        .file-drop-zone {
            transition: all 0.3s ease;
            border: 2px dashed #d1d5db;
        }
        .file-drop-zone:hover        { border-color: #f59e0b; background-color: #fffbeb; }
        .file-drop-zone.drag-over    { border-color: #d97706; background-color: #fef3c7; transform: scale(1.02); }

        .bg-pattern {
            background-image:
                radial-gradient(circle at 25% 25%, rgba(245, 158, 11, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(217, 119, 6, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(180, 83, 9, 0.05) 0%, transparent 50%);
        }
    </style>
</head>

<body class="h-full bg-pattern font-sans">

    @include('components.sidebar')

    <div class="lg:pl-64 min-h-screen">
        <div class="h-2"></div>

        <header class="pt-8 pb-12">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center space-y-6">
                    <div class="inline-flex items-center space-x-3 bg-white/80 backdrop-blur-sm rounded-full px-6 py-3 border border-gray-200 shadow-lg">
                        <div class="w-8 h-8 bg-gradient-to-r from-amber-600 to-orange-600 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0" />
                            </svg>
                        </div>
                        <span class="text-gray-700 font-semibold">Import Road Shipments</span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl font-bold text-gray-900 tracking-tight">
                        Road Shipments - Excel Upload
                    </h1>
                    <p class="max-w-2xl mx-auto text-lg text-gray-600">
                        Import your Excel files to the tracking system
                    </p>
                </div>
            </div>
        </header>

        <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">

            @if(isset($isViewer) && $isViewer)
            <div class="mb-8 animate-slide-up">
                <div class="bg-amber-50 border-l-4 border-amber-500 rounded-lg p-6 shadow-md">
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0">
                            <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-amber-800 font-semibold">Read-Only Access</h3>
                            <p class="text-amber-700 text-sm mt-1">You are logged in as a Viewer. You can view shipment data but cannot add, import, or modify shipments. Contact an Administrator for permissions.</p>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- form import excel -->
            <div id="import-content" class="@if(isset($isViewer) && $isViewer) opacity-60 pointer-events-none @endif">
                <div class="bg-white rounded-3xl border border-gray-200 shadow-xl overflow-hidden animate-fade-in">
                    <div class="p-8 sm:p-12">
                        <form action="{{ route('road-shipments.import-excel.store') }}" method="POST" enctype="multipart/form-data" id="importForm">
                            @csrf

                            <!-- area drag & drop file -->
                            <div class="mb-8">
                                <div id="dropZone" class="file-drop-zone relative bg-gray-50 rounded-2xl p-12 text-center cursor-pointer">
                                    <input type="file" id="fileInput" name="file"
                                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                        accept=".xlsx,.xls,.csv" required
                                        @if(isset($isViewer) && $isViewer) disabled @endif>

                                    <!-- tampilan default sebelum file dipilih -->
                                    <div id="uploadContent" class="space-y-6">
                                        <div class="mx-auto w-20 h-20 bg-gradient-to-r from-amber-500 to-orange-500 rounded-full flex items-center justify-center shadow-lg animate-pulse-soft">
                                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 class="text-2xl font-bold text-gray-900 mb-3">
                                                Drop your files here or <span class="text-blue-600">browse</span>
                                            </h3>
                                            <p class="text-gray-600 text-lg">Upload Excel (.xlsx, .xls) or CSV file</p>
                                        </div>
                                        <div class="flex items-center justify-center space-x-8 text-sm text-gray-500">
                                            <div class="flex items-center space-x-2">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                                <span>Max 10MB</span>
                                            </div>
                                            <div class="flex items-center space-x-2">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <span>Excel & CSV</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- tampilan setelah file dipilih -->
                                    <div id="fileSelected" class="hidden space-y-4">
                                        <div class="mx-auto w-20 h-20 bg-green-100 rounded-full flex items-center justify-center">
                                            <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 class="text-xl font-bold text-gray-900" id="fileName"></h3>
                                            <p class="text-gray-600" id="fileSize"></p>
                                        </div>
                                        <button type="button" onclick="resetFile()" class="text-amber-600 hover:text-amber-700 font-medium transition-colors">
                                            Choose different file
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- tombol submit import -->
                            <div class="flex justify-center">
                                <button type="submit" id="submitBtn" disabled
                                    class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-amber-600 to-orange-600 hover:from-amber-700 hover:to-orange-700 disabled:from-gray-400 disabled:to-gray-500 text-white font-semibold text-lg rounded-2xl transition-all duration-200 transform hover:scale-105 disabled:scale-100 disabled:cursor-not-allowed shadow-lg"
                                    @if(isset($isViewer) && $isViewer) disabled @endif>
                                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                    </svg>
                                    <span id="submitText">Import Road Shipments</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- card download template excel -->
                <div class="mt-8 bg-gradient-to-r from-amber-50 to-orange-50 rounded-3xl border border-gray-200 shadow-lg overflow-hidden">
                    <div class="p-8 text-center">
                        <div class="flex items-center justify-center space-x-4 mb-6">
                            <div class="w-12 h-12 bg-gradient-to-r from-amber-600 to-orange-600 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-900">Need a Template?</h2>
                        </div>
                        <p class="text-gray-600 text-lg mb-6">Download our Excel template with the correct format and sample data</p>
                        <a href="{{ route('road-shipments.download-template') }}"
                            class="inline-flex items-center px-6 py-3 bg-amber-600 hover:bg-amber-700 text-white font-semibold rounded-xl transition-all duration-200 transform hover:scale-105 shadow-lg">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Download Excel Template
                        </a>
                    </div>
                </div>

                <!-- info kolom yang wajib diisi -->
                <!-- <div class="mt-8 bg-white rounded-3xl border border-gray-200 shadow-lg overflow-hidden">
                    <div class="p-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Kolom wajib di Excel</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-sm">
                            <span class="bg-gray-100 rounded-lg px-3 py-2 text-gray-700 font-medium">PO Number</span>
                            <span class="bg-gray-100 rounded-lg px-3 py-2 text-gray-700 font-medium">Product</span>
                            <span class="bg-gray-100 rounded-lg px-3 py-2 text-gray-700 font-medium">Delivery Date</span>
                            <span class="bg-gray-100 rounded-lg px-3 py-2 text-gray-700 font-medium">Qty</span>
                            <span class="bg-gray-100 rounded-lg px-3 py-2 text-gray-700 font-medium">Pengirim</span>
                            <span class="bg-gray-100 rounded-lg px-3 py-2 text-gray-700 font-medium">Site</span>
                            <span class="bg-gray-100 rounded-lg px-3 py-2 text-gray-700 font-medium">PT Tujuan</span>
                            <span class="bg-gray-100 rounded-lg px-3 py-2 text-gray-700 font-medium">Address</span>
                        </div>
                        <p class="text-gray-500 text-sm mt-4">Baris dengan kolom kosong akan otomatis dilewati (tidak menggagalkan seluruh proses import). Setelah berhasil, Anda akan diarahkan ke halaman <strong>Road Shipments &gt; Surat Jalan</strong> dan QR Code untuk tiap baris sudah langsung tersedia.</p>
                    </div>
                </div> -->
            </div>

        </main>
    </div>


    {{-- loading overlay --}}
    <div id="importLoadingOverlay" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-gray-900/75 backdrop-blur-sm"></div>
        <div class="relative flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-3xl shadow-2xl p-10 max-w-md w-full text-center space-y-6 animate-fade-in">
                <div class="mx-auto w-20 h-20 bg-gradient-to-r from-amber-500 to-orange-600 rounded-full flex items-center justify-center shadow-lg">
                    <svg class="w-10 h-10 text-white animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Processing...</h3>
                    <p class="text-gray-500 mt-1 text-sm">Please do not close or refresh this page</p>
                </div>
                <div class="text-left space-y-3">
                    <div class="flex items-center space-x-3">
                        <div class="w-7 h-7 rounded-full bg-amber-100 flex items-center justify-center flex-shrink-0">
                            <span class="text-amber-600 text-xs font-bold">1</span>
                        </div>
                        <span class="text-sm text-gray-700">Reading Excel file...</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="w-7 h-7 rounded-full bg-amber-100 flex items-center justify-center flex-shrink-0">
                            <span class="text-amber-600 text-xs font-bold">2</span>
                        </div>
                        <span class="text-sm text-gray-700">Generating Delivery Order + QR token per row...</span>
                    </div>
                </div>
                <div class="text-gray-400 text-xs">
                    Running Time: <span id="loadingTimer" class="font-mono font-semibold text-gray-600">00:00</span>
                </div>
            </div>
        </div>
    </div>


    <script>
        const dropZone      = document.getElementById('dropZone');
        const fileInput     = document.getElementById('fileInput');
        const uploadContent = document.getElementById('uploadContent');
        const fileSelected  = document.getElementById('fileSelected');
        const submitBtn     = document.getElementById('submitBtn');
        const submitText    = document.getElementById('submitText');

        dropZone.addEventListener('dragover',  e => { e.preventDefault(); dropZone.classList.add('drag-over'); });
        dropZone.addEventListener('dragleave', e => { e.preventDefault(); dropZone.classList.remove('drag-over'); });

        dropZone.addEventListener('drop', e => {
            e.preventDefault();
            dropZone.classList.remove('drag-over');
            const files = e.dataTransfer.files;
            if (files.length > 0 && isValidFile(files[0])) {
                fileInput.files = files;
                displaySelectedFile(files[0]);
            } else if (files.length > 0) {
                showFileError('File must be Excel Format (.xlsx, .xls) or CSV file, maximum 10MB.');
            }
        });

        fileInput.addEventListener('change', e => {
            const file = e.target.files[0];
            if (file && isValidFile(file)) {
                displaySelectedFile(file);
            } else if (file) {
                showFileError('File must be Excel Format (.xlsx, .xls) or CSV file, maximum 10MB.');
                resetFile();
            }
        });

        function isValidFile(file) {
            const allowedTypes = [
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'application/vnd.ms-excel',
                'text/csv',
                'application/csv'
            ];
            return allowedTypes.includes(file.type) && file.size <= 10 * 1024 * 1024;
        }

        function displaySelectedFile(file) {
            document.getElementById('fileName').textContent = file.name;
            document.getElementById('fileSize').textContent = formatFileSize(file.size);
            uploadContent.classList.add('hidden');
            fileSelected.classList.remove('hidden');
            submitBtn.disabled = false;
        }

        function resetFile() {
            fileInput.value = '';
            uploadContent.classList.remove('hidden');
            fileSelected.classList.add('hidden');
            submitBtn.disabled = true;
            submitText.textContent = 'Import Road Shipments';
        }

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024, sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        function showFileError(msg) {
            Swal.fire({ icon: 'error', title: 'File tidak valid', text: msg, confirmButtonColor: '#d97706' });
        }

        const overlay = document.getElementById('importLoadingOverlay');
        const timerEl  = document.getElementById('loadingTimer');
        let timerInterval  = null;
        let secondsElapsed = 0;

        function formatTime(s) {
            const m   = Math.floor(s / 60).toString().padStart(2, '0');
            const sec = (s % 60).toString().padStart(2, '0');
            return `${m}:${sec}`;
        }

        function startLoadingOverlay() {
            overlay.classList.remove('hidden');
            secondsElapsed = 0;
            timerEl.textContent = '00:00';
            timerInterval = setInterval(() => {
                secondsElapsed++;
                timerEl.textContent = formatTime(secondsElapsed);
            }, 1000);
        }

        function stopLoadingOverlay() {
            overlay.classList.add('hidden');
            if (timerInterval) { clearInterval(timerInterval); timerInterval = null; }
        }

        document.getElementById('importForm').addEventListener('submit', function (e) {
            if (!fileInput.files.length) {
                e.preventDefault();
                showFileError('Pilih file terlebih dahulu.');
                return;
            }
            startLoadingOverlay();
            submitBtn.disabled = true;
            submitText.textContent = 'Memproses...';
        });

        window.addEventListener('pageshow', function () {
            stopLoadingOverlay();
            submitBtn.disabled = !fileInput.files.length;
            submitText.textContent = 'Import Road Shipments';
        });

        @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Import Selesai!',
            html: @json(session('success')),
            showConfirmButton: true,
            confirmButtonText: 'OK',
            confirmButtonColor: '#d97706',
            allowOutsideClick: false,
            customClass: {
                popup: 'rounded-2xl shadow-2xl',
                confirmButton: 'rounded-xl font-bold px-8 py-3'
            }
        });
        @endif

        @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Import Failed',
            html: `@foreach($errors->all() as $error){!! $error !!}<br>@endforeach`,
            showConfirmButton: true,
            confirmButtonText: 'Tutup',
            confirmButtonColor: '#ef4444',
            allowOutsideClick: false,
            customClass: {
                popup: 'rounded-2xl shadow-2xl',
                confirmButton: 'rounded-xl font-bold px-8 py-3'
            }
        });
        @endif

        document.addEventListener('DOMContentLoaded', function () {
            submitBtn.disabled = true;
        });
    </script>
</body>
</html>