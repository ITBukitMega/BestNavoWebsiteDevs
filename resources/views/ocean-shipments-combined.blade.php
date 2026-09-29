<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="{{ \App\Providers\AppServiceProvider::versionedAsset('bm-nobg.ico') }}">
    <title>Ocean Shipments | BM Logistics</title>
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
                        'tab-slide': 'tabSlide 0.3s ease-out',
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
        @keyframes tabSlide {
            from { opacity: 0; transform: translateX(20px); }
            to   { opacity: 1; transform: translateX(0); }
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
        .file-drop-zone:hover        { border-color: #8b5cf6; background-color: #faf5ff; }
        .file-drop-zone.drag-over    { border-color: #7c3aed; background-color: #f3e8ff; transform: scale(1.02); }

        .form-input {
            transition: all 0.3s ease;
            border: 2px solid #e5e7eb;
        }
        .form-input:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
            transform: scale(1.02);
        }
        .form-input:hover { border-color: #d1d5db; }

        .form-group { transition: all 0.3s ease; }
        .form-group:hover { transform: translateY(-2px); }

        @media (min-width: 768px) {
            .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
        }

        .bg-pattern {
            background-image:
                radial-gradient(circle at 25% 25%, rgba(99, 102, 241, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(168, 85, 247, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(236, 72, 153, 0.05) 0%, transparent 50%);
        }

        .tab-content         { display: none; }
        .tab-content.active  { display: block; animation: tab-slide 0.3s ease-out; }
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
                        <div class="w-8 h-8 bg-gradient-to-r from-emerald-600 to-green-600 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                            </svg>
                        </div>
                        <span class="text-gray-700 font-semibold">Import Ocean Shipments</span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl font-bold text-gray-900 tracking-tight">
                        Ocean Shipments Management
                    </h1>
                    <p class="max-w-2xl mx-auto text-lg text-gray-600">
                        Import your Excel files or add shipment data manually to the tracking system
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
                            <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-semibold text-lg text-amber-800">Read-Only Access</h4>
                            <p class="mt-1 text-amber-700">You are logged in as a Viewer. You can view shipment data but cannot add, import, or modify shipments. Contact an Administrator for permissions.</p>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- tab import excel dan manual entry -->
            <div class="mb-8">
                <div class="bg-white rounded-2xl border border-gray-200 shadow-lg p-2">
                    <nav class="flex space-x-2" aria-label="Tabs">
                        <button onclick="switchTab('import')" id="tab-import"
                            class="tab-button active flex-1 flex items-center justify-center space-x-3 px-6 py-4 bg-gradient-to-r from-emerald-600 to-green-600 text-white rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg"
                            @if(isset($isViewer) && $isViewer) disabled style="opacity:0.5;cursor:not-allowed;" @endif>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                            <span>Import Excel</span>
                            @if(isset($isViewer) && $isViewer)
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            @endif
                        </button>

                        <button onclick="switchTab('manual')" id="tab-manual"
                            class="tab-button flex-1 flex items-center justify-center space-x-3 px-6 py-4 text-gray-600 hover:text-gray-800 hover:bg-gray-50 rounded-xl font-semibold transition-all duration-300"
                            @if(isset($isViewer) && $isViewer) disabled style="opacity:0.5;cursor:not-allowed;" @endif>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            <span>Manual Entry</span>
                            @if(isset($isViewer) && $isViewer)
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            @endif
                        </button>
                    </nav>
                </div>
            </div>

            <!-- tab import excel -->
            <div id="import-content" class="tab-content active @if(isset($isViewer) && $isViewer) opacity-60 pointer-events-none @endif">
                <div class="bg-white rounded-3xl border border-gray-200 shadow-xl overflow-hidden animate-fade-in">
                    <div class="p-8 sm:p-12">
                        <form action="{{ route('import.excel') }}" method="POST" enctype="multipart/form-data" id="importForm">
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
                                        <div class="mx-auto w-20 h-20 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center shadow-lg animate-pulse-soft">
                                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 class="text-2xl font-bold text-gray-900 mb-3">
                                                Drop your files here or <span class="text-blue-600">browse</span>
                                            </h3>
                                            <p class="text-gray-600 text-lg">Upload Excel (.xlsx, .xls) or CSV files</p>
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
                                        <button type="button" onclick="resetFile()" class="text-blue-600 hover:text-blue-700 font-medium transition-colors">
                                            Choose different file
                                        </button>
                                    </div>
                                </div>
            </div>

                            <!-- tombol submit import -->
                            <div class="flex justify-center">
                                <button type="submit" id="submitBtn" disabled
                                    class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 disabled:from-gray-400 disabled:to-gray-500 text-white font-semibold text-lg rounded-2xl transition-all duration-200 transform hover:scale-105 disabled:scale-100 disabled:cursor-not-allowed shadow-lg"
                                    @if(isset($isViewer) && $isViewer) disabled @endif>
                                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                    </svg>
                                    <span id="submitText">Import Shipments</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- card download template excel -->
                <div class="mt-8 bg-gradient-to-r from-green-50 to-blue-50 rounded-3xl border border-gray-200 shadow-lg overflow-hidden">
                    <div class="p-8 text-center">
                        <div class="flex items-center justify-center space-x-4 mb-6">
                            <div class="w-12 h-12 bg-gradient-to-r from-green-600 to-blue-600 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-900">Need a Template?</h2>
                        </div>
                        <p class="text-gray-600 text-lg mb-6">Download our Excel template with the correct format and sample data</p>
                        <a href="{{ route('download.template') }}"
                            class="inline-flex items-center px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl transition-all duration-200 transform hover:scale-105 shadow-lg">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Download Excel Template
                        </a>
                    </div>
                </div>
            </div>

            <!-- tab manual entry -->
            <div id="manual-content" class="tab-content @if(isset($isViewer) && $isViewer) opacity-60 pointer-events-none @endif">
                <div class="bg-white rounded-3xl border border-gray-200 shadow-xl overflow-hidden animate-fade-in">
                    <div class="p-8 sm:p-12">
                        <form action="{{ route('import-manual.store') }}" method="POST" id="manualForm">
                            @csrf
                            <div class="form-grid space-y-6 md:space-y-0">

                                <div class="form-group">
                                    <label for="booking_number" class="block text-sm font-semibold text-gray-700 mb-2">Booking Number <span class="text-red-500">*</span></label>
                                    <input type="text" id="booking_number" name="booking_number"
                                        class="form-input w-full px-4 py-3 rounded-xl bg-gray-50 focus:bg-white focus:outline-none"
                                        placeholder="Enter Booking Number" value="{{ old('booking_number') }}" required
                                        @if(isset($isViewer) && $isViewer) disabled @endif>
                                </div>

                                <div class="form-group">
                                    <label for="po_date" class="block text-sm font-semibold text-gray-700 mb-2">PO Date <span class="text-red-500">*</span></label>
                                    <input type="date" id="po_date" name="po_date"
                                        class="form-input w-full px-4 py-3 rounded-xl bg-gray-50 focus:bg-white focus:outline-none"
                                        value="{{ old('po_date') }}" required
                                        @if(isset($isViewer) && $isViewer) disabled @endif>
                                </div>

                                <div class="form-group">
                                    <label for="po_number" class="block text-sm font-semibold text-gray-700 mb-2">PO Number</label>
                                    <input type="text" id="po_number" name="po_number"
                                        class="form-input w-full px-4 py-3 rounded-xl bg-gray-50 focus:bg-white focus:outline-none"
                                        placeholder="Enter PO Number" value="{{ old('po_number') }}"
                                        @if(isset($isViewer) && $isViewer) disabled @endif>
                                </div>

                                <div class="form-group">
                                    <label for="supplier_name" class="block text-sm font-semibold text-gray-700 mb-2">Supplier Name</label>
                                    <input type="text" id="supplier_name" name="supplier_name"
                                        class="form-input w-full px-4 py-3 rounded-xl bg-gray-50 focus:bg-white focus:outline-none"
                                        placeholder="Enter Supplier Name" value="{{ old('supplier_name') }}"
                                        @if(isset($isViewer) && $isViewer) disabled @endif>
                                </div>

                                <div class="form-group">
                                    <label for="ocean_line" class="block text-sm font-semibold text-gray-700 mb-2">Ocean Line</label>
                                    <input type="text" id="ocean_line" name="ocean_line"
                                        class="form-input w-full px-4 py-3 rounded-xl bg-gray-50 focus:bg-white focus:outline-none"
                                        placeholder="Enter Ocean Line" value="{{ old('ocean_line') }}"
                                        @if(isset($isViewer) && $isViewer) disabled @endif>
                                </div>

                                <div class="form-group">
                                    <label for="lot_month" class="block text-sm font-semibold text-gray-700 mb-2">Lot Month</label>
                                    <input type="text" id="lot_month" name="lot_month"
                                        class="form-input w-full px-4 py-3 rounded-xl bg-gray-50 focus:bg-white focus:outline-none"
                                        placeholder="Enter Lot Month" value="{{ old('lot_month') }}"
                                        @if(isset($isViewer) && $isViewer) disabled @endif>
                                </div>

                                <div class="form-group">
                                    <label for="lot_intake" class="block text-sm font-semibold text-gray-700 mb-2">Lot Intake</label>
                                    <input type="text" id="lot_intake" name="lot_intake"
                                        class="form-input w-full px-4 py-3 rounded-xl bg-gray-50 focus:bg-white focus:outline-none"
                                        placeholder="Enter Lot Intake" value="{{ old('lot_intake') }}"
                                        @if(isset($isViewer) && $isViewer) disabled @endif>
                                </div>

                                <div class="form-group">
                                    <label for="grade" class="block text-sm font-semibold text-gray-700 mb-2">Grade</label>
                                    <input type="text" id="grade" name="grade"
                                        class="form-input w-full px-4 py-3 rounded-xl bg-gray-50 focus:bg-white focus:outline-none"
                                        placeholder="Enter Grade" value="{{ old('grade') }}"
                                        @if(isset($isViewer) && $isViewer) disabled @endif>
                                </div>

                                <div class="form-group">
                                    <label for="product_description" class="block text-sm font-semibold text-gray-700 mb-2">Product Description</label>
                                    <textarea id="product_description" name="product_description" rows="3"
                                        class="form-input w-full px-4 py-3 rounded-xl bg-gray-50 focus:bg-white focus:outline-none resize-none"
                                        placeholder="Enter Product Description">{{ old('product_description') }}</textarea>
                                </div>

                                <div class="form-group">
                                    <label for="product_quantity" class="block text-sm font-semibold text-gray-700 mb-2">Product Quantity</label>
                                    <input type="text" id="product_quantity" name="product_quantity"
                                        class="form-input w-full px-4 py-3 rounded-xl bg-gray-50 focus:bg-white focus:outline-none"
                                        placeholder="Enter Product Quantity" value="{{ old('product_quantity') }}"
                                        @if(isset($isViewer) && $isViewer) disabled @endif>
                                </div>

                                <div class="form-group">
                                    <label for="site" class="block text-sm font-semibold text-gray-700 mb-2">Site</label>
                                    <input type="text" id="site" name="site"
                                        class="form-input w-full px-4 py-3 rounded-xl bg-gray-50 focus:bg-white focus:outline-none"
                                        placeholder="Enter Site" value="{{ old('site') }}"
                                        @if(isset($isViewer) && $isViewer) disabled @endif>
                                </div>

                                <div class="form-group">
                                    <label for="promised_eta" class="block text-sm font-semibold text-gray-700 mb-2">Promised ETA</label>
                                    <input type="date" id="promised_eta" name="promised_eta"
                                        class="form-input w-full px-4 py-3 rounded-xl bg-gray-50 focus:bg-white focus:outline-none"
                                        value="{{ old('promised_eta') }}"
                                        @if(isset($isViewer) && $isViewer) disabled @endif>
                                </div>

                                <div class="form-group">
                                    <label for="promised_etd" class="block text-sm font-semibold text-gray-700 mb-2">Promised ETD</label>
                                    <input type="date" id="promised_etd" name="promised_etd"
                                        class="form-input w-full px-4 py-3 rounded-xl bg-gray-50 focus:bg-white focus:outline-none"
                                        value="{{ old('promised_etd') }}"
                                        @if(isset($isViewer) && $isViewer) disabled @endif>
                                </div>

                                <div class="form-group">
                                    <label for="for" class="block text-sm font-semibold text-gray-700 mb-2">For</label>
                                    <input type="text" id="for" name="for"
                                        class="form-input w-full px-4 py-3 rounded-xl bg-gray-50 focus:bg-white focus:outline-none"
                                        placeholder="Enter For" value="{{ old('for') }}"
                                        @if(isset($isViewer) && $isViewer) disabled @endif>
                                </div>

                                <div class="form-group">
                                    <label for="ata" class="block text-sm font-semibold text-gray-700 mb-2">ATA</label>
                                    <input type="date" id="ata" name="ata"
                                        class="form-input w-full px-4 py-3 rounded-xl bg-gray-50 focus:bg-white focus:outline-none"
                                        value="{{ old('ata') }}"
                                        @if(isset($isViewer) && $isViewer) disabled @endif>
                                </div>

                                <div class="form-group">
                                    <label for="atd" class="block text-sm font-semibold text-gray-700 mb-2">ATD</label>
                                    <input type="date" id="atd" name="atd"
                                        class="form-input w-full px-4 py-3 rounded-xl bg-gray-50 focus:bg-white focus:outline-none"
                                        value="{{ old('atd') }}"
                                        @if(isset($isViewer) && $isViewer) disabled @endif>
                                </div>

                                <div class="form-group">
                                    <label for="team_names" class="block text-sm font-semibold text-gray-700 mb-2">Team Names</label>
                                    <input type="text" id="team_names" name="team_names"
                                        class="form-input w-full px-4 py-3 rounded-xl bg-gray-50 focus:bg-white focus:outline-none"
                                        placeholder="Enter Team Names" value="{{ old('team_names') }}"
                                        @if(isset($isViewer) && $isViewer) disabled @endif>
                                </div>

                                <div class="form-group">
                                    <label for="note" class="block text-sm font-semibold text-gray-700 mb-2">Note</label>
                                    <textarea id="note" name="note" rows="3"
                                        class="form-input w-full px-4 py-3 rounded-xl bg-gray-50 focus:bg-white focus:outline-none"
                                        placeholder="Enter Note (optional)"
                                        @if(isset($isViewer) && $isViewer) disabled @endif>{{ old('note') }}</textarea>
                                </div>

                            </div>

                            <!-- tombol reset dan submit manual entry -->
                            <div class="mt-12 flex flex-col sm:flex-row gap-4 justify-center">
                                <button type="button" onclick="resetForm()"
                                    class="inline-flex items-center justify-center px-8 py-4 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold text-lg rounded-2xl transition-all duration-200 transform hover:scale-105 shadow-lg">
                                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                    </svg>
                                    Reset Form
                                </button>

                                <button type="submit" id="manualSubmitBtn"
                                    class="inline-flex items-center justify-center px-8 py-4 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-lg rounded-2xl transition-all duration-200 transform hover:scale-105 shadow-lg"
                                    @if(isset($isViewer) && $isViewer) disabled @endif>
                                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                    <span id="manualSubmitText">Add Shipment</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </main>
    </div>


    {{-- loading overlay - muncul pas user klik import, hilang sendiri setelah selesai --}}
    <div id="importLoadingOverlay" class="fixed inset-0 z-50 hidden">

        {{-- background gelap biar keliatan loading-nya --}}
        <div class="absolute inset-0 bg-gray-900/75 backdrop-blur-sm"></div>

        {{-- card loading di tengah layar --}}
        <div class="relative flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-3xl shadow-2xl p-10 max-w-md w-full text-center space-y-6 animate-fade-in">

                {{-- spinner animasi --}}
                <div class="mx-auto w-20 h-20 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center shadow-lg">
                    <svg class="w-10 h-10 text-white animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                </div>

                {{-- teks utama --}}
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Sedang Memproses...</h3>
                    <p class="text-gray-500 mt-1 text-sm">Jangan tutup atau refresh halaman ini</p>
                </div>

                {{-- step progress - aktif satu per satu seiring waktu --}}
                <div class="text-left space-y-3" id="loadingSteps">

                    <div id="loadingStep1" class="flex items-center space-x-3 opacity-40 transition-all duration-500">
                        <div class="step-dot w-7 h-7 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0 transition-all duration-500">
                            <span class="step-number text-blue-600 text-xs font-bold">1</span>
                        </div>
                        <span class="text-sm text-gray-700">Membersihkan data lama...</span>
                    </div>

                    <div id="loadingStep2" class="flex items-center space-x-3 opacity-40 transition-all duration-500">
                        <div class="step-dot w-7 h-7 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0 transition-all duration-500">
                            <span class="step-number text-blue-600 text-xs font-bold">2</span>
                        </div>
                        <span class="text-sm text-gray-700">Membaca & menyimpan data Excel...</span>
                    </div>

                    <div id="loadingStep3" class="flex items-center space-x-3 opacity-40 transition-all duration-500">
                        <div class="step-dot w-7 h-7 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0 transition-all duration-500">
                            <span class="step-number text-blue-600 text-xs font-bold">3</span>
                        </div>
                        <span class="text-sm text-gray-700">Mendaftarkan BL baru ke ShipsGo...</span>
                        <span class="text-xs text-gray-400">(±1 detik per BL baru)</span>
                    </div>

                </div>

                {{-- estimasi waktu berdasarkan ukuran file --}}
                <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4">
                    <p class="text-amber-800 text-sm font-semibold">⏱ Estimasi waktu</p>
                    <p id="loadingEstimate" class="text-amber-700 text-sm mt-1">Menghitung...</p>
                </div>

                {{-- timer berjalan biar user tau prosesnya jalan --}}
                <div class="text-gray-400 text-xs">
                    Waktu berjalan: <span id="loadingTimer" class="font-mono font-semibold text-gray-600">00:00</span>
                </div>

            </div>
        </div>
    </div>


    <script>
        // handle perpindahan tab import excel - manual entry
        function switchTab(tab) {
            @if(isset($isViewer) && $isViewer)
            Swal.fire({
                icon: 'warning',
                title: 'Read-Only Access',
                text: 'You are logged in as a Viewer and cannot access these features.',
                confirmButtonColor: '#059669'
            });
            return;
            @endif

            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            document.querySelectorAll('.tab-button').forEach(b => {
                b.classList.remove('active', 'bg-gradient-to-r', 'from-emerald-600', 'to-green-600', 'text-white', 'shadow-lg');
                b.classList.add('text-gray-600', 'hover:text-gray-800', 'hover:bg-gray-50');
            });

            document.getElementById(tab + '-content').classList.add('active');

            const activeTab = document.getElementById('tab-' + tab);
            activeTab.classList.remove('text-gray-600', 'hover:text-gray-800', 'hover:bg-gray-50');
            activeTab.classList.add('active', 'bg-gradient-to-r', 'from-emerald-600', 'to-green-600', 'text-white', 'shadow-lg');

            // reset state file kalau balik ke tab import
            if (tab === 'import') resetFile();
            // langsung fokus ke field pertama kalau pindah ke manual
            if (tab === 'manual') document.getElementById('booking_number').focus();
        }


        // referensi elemen drag & drop
        const dropZone      = document.getElementById('dropZone');
        const fileInput     = document.getElementById('fileInput');
        const uploadContent = document.getElementById('uploadContent');
        const fileSelected  = document.getElementById('fileSelected');
        const submitBtn     = document.getElementById('submitBtn');
        const submitText    = document.getElementById('submitText');

        // handle drag over dan drag leave buat visual feedback
        dropZone.addEventListener('dragover',  e => { e.preventDefault(); dropZone.classList.add('drag-over'); });
        dropZone.addEventListener('dragleave', e => { e.preventDefault(); dropZone.classList.remove('drag-over'); });

        // handle drop file langsung ke area
        dropZone.addEventListener('drop', e => {
            e.preventDefault();
            dropZone.classList.remove('drag-over');
            const files = e.dataTransfer.files;
            if (files.length > 0 && isValidFile(files[0])) {
                fileInput.files = files;
                displaySelectedFile(files[0]);
            } else if (files.length > 0) {
                showFileError('File harus berformat Excel (.xlsx, .xls) atau CSV, maksimal 10MB.');
            }
        });

        // handle pilih file dari file browser biasa
        fileInput.addEventListener('change', e => {
            const file = e.target.files[0];
            if (file && isValidFile(file)) {
                displaySelectedFile(file);
            } else if (file) {
                showFileError('File harus berformat Excel (.xlsx, .xls) atau CSV, maksimal 10MB.');
                resetFile();
            }
        });

        // validasi tipe dan ukuran file sebelum diproses
        function isValidFile(file) {
            const allowedTypes = [
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'application/vnd.ms-excel',
                'text/csv',
                'application/csv'
            ];
            return allowedTypes.includes(file.type) && file.size <= 10 * 1024 * 1024;
        }

        // tampilkan nama dan ukuran file yang sudah dipilih
        function displaySelectedFile(file) {
            document.getElementById('fileName').textContent = file.name;
            document.getElementById('fileSize').textContent = formatFileSize(file.size);
            uploadContent.classList.add('hidden');
            fileSelected.classList.remove('hidden');
            submitBtn.disabled = false;
        }

        // reset area drop zone ke state awal
        function resetFile() {
            fileInput.value = '';
            uploadContent.classList.remove('hidden');
            fileSelected.classList.add('hidden');
            submitBtn.disabled = true;
            submitText.textContent = 'Import Shipments';
        }

        // konversi bytes ke format yang lebih readable (KB, MB, dll)
        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024, sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        // tampilkan error file via sweetalert
        function showFileError(msg) {
            Swal.fire({ icon: 'error', title: 'File tidak valid', text: msg, confirmButtonColor: '#059669' });
        }


        // referensi elemen loading overlay
        const overlay    = document.getElementById('importLoadingOverlay');
        const step1El    = document.getElementById('loadingStep1');
        const step2El    = document.getElementById('loadingStep2');
        const step3El    = document.getElementById('loadingStep3');
        const estimateEl = document.getElementById('loadingEstimate');
        const timerEl    = document.getElementById('loadingTimer');

        let timerInterval  = null;
        let secondsElapsed = 0;

        // format detik jadi MM:SS untuk timer
        function formatTime(s) {
            const m   = Math.floor(s / 60).toString().padStart(2, '0');
            const sec = (s % 60).toString().padStart(2, '0');
            return `${m}:${sec}`;
        }

        // aktifkan tampilan step dari abu-abu ke biru
        function activateStep(stepEl) {
            stepEl.classList.remove('opacity-40');
            stepEl.classList.add('opacity-100');
            const dot    = stepEl.querySelector('.step-dot');
            const number = stepEl.querySelector('.step-number');
            dot.classList.remove('bg-blue-100');
            dot.classList.add('bg-blue-500');
            number.classList.remove('text-blue-600');
            number.classList.add('text-white');
        }

        // tampilkan overlay dan mulai timer + animasi step
        function startLoadingOverlay(file) {
            // estimasi kasar dari ukuran file — asumsi ~1KB per baris, 1 detik per API hit
            const estimatedRows = Math.max(10, Math.round(file.size / 1024));
            const estimatedSecs = estimatedRows * 1.2;
            const minutes       = Math.ceil(estimatedSecs / 60);

            if (minutes <= 1)      estimateEl.textContent = 'Kurang dari 1 menit';
            else if (minutes <= 5) estimateEl.textContent = `Sekitar ${minutes} menit`;
            else                   estimateEl.textContent = `${minutes}–${minutes + 2} menit (data banyak, harap sabar)`;

            overlay.classList.remove('hidden');

            // mulai timer dan aktifkan step satu per satu
            secondsElapsed = 0;
            timerEl.textContent = '00:00';
            timerInterval = setInterval(() => {
                secondsElapsed++;
                timerEl.textContent = formatTime(secondsElapsed);

                // step 1 aktif di detik ke-2 (proses hapus data lama cepat)
                if (secondsElapsed === 2)  activateStep(step1El);
                // step 2 aktif di detik ke-8 (baca dan insert excel)
                if (secondsElapsed === 8)  activateStep(step2El);
                // step 3 aktif di detik ke-14 (daftar BL baru ke ShipsGo, jeda 1 detik per BL)
                if (secondsElapsed === 14) activateStep(step3El);
            }, 1000);
        }

        // sembunyikan overlay dan stop timer
        function stopLoadingOverlay() {
            overlay.classList.add('hidden');
            if (timerInterval) { clearInterval(timerInterval); timerInterval = null; }
        }

        // intercept submit form untuk tampilkan loading overlay
        document.getElementById('importForm').addEventListener('submit', function (e) {
            if (!fileInput.files.length) {
                e.preventDefault();
                showFileError('Pilih file terlebih dahulu.');
                return;
            }

            startLoadingOverlay(fileInput.files[0]);

            // disable tombol biar tidak bisa double klik
            submitBtn.disabled = true;
            submitText.textContent = 'Memproses...';

            // biarkan form submit normal ke server
        });

        // kalau user balik ke halaman ini (back button / setelah redirect), pastikan overlay hilang
        // e.persisted = true artinya halaman dari cache browser (bfcache), penting untuk mobile
        window.addEventListener('pageshow', function (e) {
            stopLoadingOverlay();
            submitBtn.disabled = !fileInput.files.length;
            submitText.textContent = 'Import Shipments';
        });


        // konfirmasi reset form manual entry
        function resetForm() {
            Swal.fire({
                title: 'Reset Form?',
                text: 'Semua data yang sudah diisi akan dihapus.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, reset',
                cancelButtonText: 'Batal'
            }).then(result => {
                if (result.isConfirmed) {
                    document.getElementById('manualForm').reset();
                    document.getElementById('booking_number').focus();
                    Swal.fire({ title: 'Form direset!', icon: 'success', timer: 1500, showConfirmButton: false });
                }
            });
        }

        // disable tombol submit manual entry pas lagi loading biar ga double klik
        document.getElementById('manualForm').addEventListener('submit', function () {
            const btn  = document.getElementById('manualSubmitBtn');
            const text = document.getElementById('manualSubmitText');
            btn.disabled = true;
            text.textContent = 'Menyimpan...';
        });


        // notifikasi hasil import dari controller
        // isi message sudah lengkap: berapa masuk DB, berapa dapat tracking, berapa not found, berapa gagal
        @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Import Selesai!',
            html: @json(session('success')),
            showConfirmButton: true,
            confirmButtonText: 'OK',
            confirmButtonColor: '#10b981',
            allowOutsideClick: false,
            customClass: {
                popup: 'rounded-2xl shadow-2xl',
                confirmButton: 'rounded-xl font-bold px-8 py-3'
            }
        });
        @endif

        // notifikasi kalau ada error validasi atau import gagal
        @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Import Gagal',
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

        // efek hover ringan pada input field manual entry
        document.querySelectorAll('.form-input').forEach(input => {
            input.addEventListener('focus', function () { this.parentElement.classList.add('scale-105'); });
            input.addEventListener('blur',  function () { this.parentElement.classList.remove('scale-105'); });
        });

        // tombol disabled sebelum tab dibuka
        document.addEventListener('DOMContentLoaded', function () {
            submitBtn.disabled = true;
        });

    </script>
</body>
</html>