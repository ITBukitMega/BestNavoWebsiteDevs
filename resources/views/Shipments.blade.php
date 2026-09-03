<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="{{ \App\Providers\AppServiceProvider::versionedAsset('bm-nobg.ico') }}">
    <title>Shipments Report | BM Logistics</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
                    }
                }
            }
        }
    </script>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .card-shadow {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .bg-pattern {
            background-image: 
                radial-gradient(circle at 25% 25%, rgba(99, 102, 241, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(168, 85, 247, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(236, 72, 153, 0.05) 0%, transparent 50%);
        }
        
        /* Table styles */
        .report-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 0.875rem;
        }
        
        .report-table th {
            background-color: #059669;
            color: white;
            font-weight: 600;
            text-align: left;
            padding: 0.75rem 0.75rem;
            position: sticky;
            top: 0;
            z-index: 10;
            white-space: nowrap;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        
        .report-table th:first-child {
            border-top-left-radius: 0.5rem;
            position: sticky;
            left: 0;
            z-index: 20;
            box-shadow: 2px 0 5px -2px rgba(0, 0, 0, 0.1);
        }
        
        .report-table th:last-child {
            border-top-right-radius: 0.5rem;
            border-right: none;
        }
        
        .report-table tbody tr {
            background-color: white;
            transition: all 0.2s ease;
        }
        
        .report-table tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }
        
        .report-table tbody tr:hover {
            background-color: #f0fdfa;
        }
        
        .report-table td {
            padding: 0.625rem 0.75rem;
            border-bottom: 1px solid #e5e7eb;
            border-right: 1px solid #f3f4f6;
            vertical-align: middle;
        }
        
        .report-table td:first-child {
            position: sticky;
            left: 0;
            background: inherit;
            z-index: 1;
            font-weight: 500;
            box-shadow: 2px 0 5px -2px rgba(0, 0, 0, 0.1);
        }
        
        .report-table td:last-child {
            border-right: none;
        }
        
        /* Column width adjustments */
        .report-table .col-booking { min-width: 140px; }
        .report-table .col-date { width: 100px; white-space: nowrap; }
        .report-table .col-number { width: 100px; }
        .report-table .col-supplier { min-width: 180px; }
        .report-table .col-ocean-line { min-width: 140px; }
        .report-table .col-lot { width: 100px; }
        .report-table .col-grade { width: 90px; }
        .report-table .col-desc { min-width: 200px; }
        .report-table .col-quantity { width: 100px; }
        .report-table .col-site { width: 90px; }
        .report-table .col-eta { width: 120px; white-space: nowrap; }
        .report-table .col-etd { width: 120px; white-space: nowrap; }
        .report-table .col-for { width: 100px; }
        .report-table .col-ata { width: 100px; white-space: nowrap; }
        .report-table .col-atd { width: 100px; white-space: nowrap; }
        
        /* Datepicker customization */
        .flatpickr-calendar {
            border-radius: 0.75rem;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
            padding: 0.5rem;
        }
        
        .flatpickr-day.selected {
            background-color: #10b981 !important;
            border-color: #10b981 !important;
        }
        
        .flatpickr-day:hover {
            background-color: #d1fae5 !important;
        }
        
        /* Responsive table */
        @media (max-width: 1024px) {
            .table-container {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
        }
        
        /* Pagination Styling */
        .pagination {
            display: flex;
            list-style: none;
            padding: 0;
            margin: 0;
            gap: 0.25rem;
        }
        
        .pagination li {
            display: flex;
        }
        
        .pagination li a, 
        .pagination li span {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 2rem;
            height: 2rem;
            padding: 0 0.5rem;
            border-radius: 0.5rem;
            font-weight: 500;
            font-size: 0.875rem;
            transition: all 0.2s;
        }
        
        .pagination li a {
            color: #4b5563;
            background-color: #f9fafb;
            border: 1px solid #e5e7eb;
        }
        
        .pagination li a:hover {
            color: #10b981;
            background-color: #f0fdfa;
            border-color: #d1fae5;
            z-index: 1;
        }
        
        .pagination li.active span {
            color: white;
            background-color: #10b981;
            border: 1px solid #10b981;
            z-index: 2;
        }
        
        .pagination li.disabled span {
            color: #9ca3af;
            background-color: #f3f4f6;
            border: 1px solid #e5e7eb;
            cursor: not-allowed;
        }
        
        /* Scroll indicator */
        .scroll-hint {
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.8) 50%);
            width: 60px;
            height: 70%;
            pointer-events: none;
            border-radius: 0 8px 8px 0;
            opacity: 0.8;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding-right: 10px;
            animation: pulse 2s infinite;
            z-index: 5;
        }
        
        @keyframes pulse {
            0% { opacity: 0.4; }
            50% { opacity: 0.8; }
            100% { opacity: 0.4; }
        }
        
        .report-table tr:hover td {
            background-color: rgba(16, 185, 129, 0.05);
        }
        
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .hover-lift:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 30px -10px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>

<body class="h-full bg-pattern font-sans">

    @include('components.sidebar')

    <div class="lg:pl-72 min-h-screen">
        <div class="h-3"></div>
        
        <!-- Header section -->
        <header class="pt-8 pb-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center space-y-6">
                    <div class="inline-flex items-center space-x-3 bg-white rounded-full px-6 py-3 border border-emerald-100 shadow-sm">
                        <div class="w-8 h-8 bg-emerald-600 rounded-full flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <span class="text-emerald-800 font-semibold">Shipments Report</span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl font-bold tracking-tight relative">
                        All Shipments Data
                    </h1>

                    <p class="max-w-2xl mx-auto text-lg text-gray-600">
                        View and filter all shipments data
                    </p>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
            
            <!-- Filter Section Card -->
            <div class="mb-10 bg-white rounded-2xl shadow-xl border border-gray-100 p-6 animate-fade-in hover-lift">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    Filter Shipments
                </h2>
                
                <form action="{{ route('reports.shipments') }}" method="GET" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
                        <!-- Booking Number / BL Number -->
                        <div class="space-y-2">
                            <label for="booking_number" class="block text-sm font-medium text-gray-700">Booking / BL Number</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                                <input 
                                    type="text" 
                                    id="booking_number" 
                                    name="booking_number" 
                                    value="{{ $filters['booking_number'] ?? '' }}" 
                                    class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500 transition-all text-sm"
                                    placeholder="Search BL number...">
                            </div>
                        </div>

                        <!-- PO Date Start -->
                        <div class="space-y-2">
                            <label for="po_date_start" class="block text-sm font-medium text-gray-700">PO Date From</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <input 
                                    type="text" 
                                    id="po_date_start" 
                                    name="po_date_start" 
                                    value="{{ $filters['po_date_start'] ?? '' }}" 
                                    class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500 transition-all text-sm datepicker"
                                    placeholder="Start date">
                            </div>
                        </div>

                        <!-- PO Date End -->
                        <div class="space-y-2">
                            <label for="po_date_end" class="block text-sm font-medium text-gray-700">PO Date To</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <input 
                                    type="text" 
                                    id="po_date_end" 
                                    name="po_date_end" 
                                    value="{{ $filters['po_date_end'] ?? '' }}" 
                                    class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500 transition-all text-sm datepicker"
                                    placeholder="End date">
                            </div>
                        </div>

                        <!-- Lot Intake -->
                        <div class="space-y-2">
                            <label for="lot_intake" class="block text-sm font-medium text-gray-700">Lot Intake</label>
                            <div class="relative">
                                <select 
                                    id="lot_intake" 
                                    name="lot_intake" 
                                    class="block w-full pl-3 pr-10 py-3 border border-gray-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500 transition-all text-sm appearance-none bg-white">
                                    <option value="">All Lot Intake</option>
                                    @foreach($lotIntakes as $lot)
                                        <option value="{{ $lot }}" {{ ($filters['lot_intake'] ?? '') == $lot ? 'selected' : '' }}>{{ $lot }}</option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Site -->
                        <div class="space-y-2">
                            <label for="site" class="block text-sm font-medium text-gray-700">Site</label>
                            <div class="relative">
                                <select 
                                    id="site" 
                                    name="site" 
                                    class="block w-full pl-3 pr-10 py-3 border border-gray-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500 transition-all text-sm appearance-none bg-white">
                                    <option value="">All Sites</option>
                                    @foreach($sites as $siteOption)
                                        <option value="{{ $siteOption }}" {{ ($filters['site'] ?? '') == $siteOption ? 'selected' : '' }}>{{ $siteOption }}</option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="flex items-end space-x-2">
                            <button 
                                type="submit" 
                                class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-3 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 flex items-center justify-center">
                                <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                                </svg>
                                Filter
                            </button>
                            <button 
                                type="button"
                                onclick="resetFilters()"
                                class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-3 rounded-xl shadow-sm hover:shadow transition-all duration-300 flex items-center justify-center">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Results Section Card -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden animate-slide-up">
                <!-- Card Header -->
                <div class="p-6 border-b border-gray-200 bg-white">
                    <div class="flex flex-col md:flex-row md:justify-between md:items-center space-y-4 md:space-y-0">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                                Shipments Data
                            </h2>
                            <p class="text-sm text-gray-500 mt-2">
                                <span class="font-medium text-emerald-600">{{ $shipments->total() }}</span> records found
                            </p>
                        </div>
                        <div class="flex space-x-3">
                            <button 
                                id="toggleColumnsBtn"
                                class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-lg shadow-sm hover:shadow transition-all duration-300 flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                                </svg>
                                Filter Columns
                            </button>
                            <button 
                                id="exportButton" 
                                class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-lg shadow-sm hover:shadow transition-all duration-300 flex items-center">
                                <svg class="h-4 w-4 mr-1.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                                Export Excel
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Table Section -->
                <div class="relative">
                    <div class="scroll-hint">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-emerald-600 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </div>
                    <div class="table-container overflow-x-auto custom-scrollbar" id="tableContainer">
                        <table class="report-table">
                            <thead>
                                <tr>
                                    <th class="col-booking sticky-header">Booking Number</th>
                                    <th class="col-date sticky-header">PO Date</th>
                                    <th class="col-number sticky-header">PO Number</th>
                                    <th class="col-supplier sticky-header">Supplier Name</th>
                                    <th class="col-ocean-line sticky-header">Ocean Line</th>
                                    <th class="col-lot sticky-header">Lot Month</th>
                                    <th class="col-lot sticky-header">Lot Intake</th>
                                    <th class="col-grade sticky-header">Grade</th>
                                    <th class="col-desc sticky-header">Product Description</th>
                                    <th class="col-quantity sticky-header">Product Quantity</th>
                                    <th class="col-site sticky-header">Site</th>
                                    <th class="col-etd sticky-header">Promised ETD</th>
                                    <th class="col-eta sticky-header">Promised ETA</th>
                                    <th class="col-for sticky-header">For</th>
                                    <th class="col-atd sticky-header">ATD</th>
                                    <th class="col-ata sticky-header">ATA</th>
                                    <th class="col-note sticky-header">Note</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($shipments as $shipment)
                                <tr>
                                    <td class="font-medium">{{ $shipment->booking_number }}</td>
                                    <td>{{ $shipment->po_date ? $shipment->po_date->format('d M Y') : '-' }}</td>
                                    <td>{{ $shipment->po_number ?? '-' }}</td>
                                    <td>{{ $shipment->supplier_name ?? '-' }}</td>
                                    <td>{{ $shipment->ocean_line ?? '-' }}</td>
                                    <td>{{ $shipment->lot_month ?? '-' }}</td>
                                    <td>{{ $shipment->lot_intake ?? '-' }}</td>
                                    <td>{{ $shipment->grade ?? '-' }}</td>
                                    <td>{{ $shipment->product_description ?? '-' }}</td>
                                    <td>{{ $shipment->product_quantity ?? '-' }}</td>
                                    <td>{{ $shipment->site ?? '-' }}</td>
                                    <td>{{ $shipment->promised_etd ? $shipment->promised_etd->format('d M Y') : '-' }}</td>
                                    <td>{{ $shipment->promised_eta ? $shipment->promised_eta->format('d M Y') : '-' }}</td>
                                    <td>{{ $shipment->for ?? '-' }}</td>
                                    <td>{{ $shipment->pol_date ? date('d M Y', strtotime($shipment->pol_date)) : '-' }}</td>
                                    <td>{{ $shipment->pod_date ? date('d M Y', strtotime($shipment->pod_date)) : '-' }}</td>
                                    <td>{{ $shipment->note ?? '-' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="17" class="text-center py-10 px-4 border-b">
                                        <div class="flex flex-col items-center justify-center space-y-3">
                                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center">
                                                <svg class="h-10 w-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </div>
                                            <div class="text-center">
                                                <p class="text-lg font-medium text-gray-900">No shipments found</p>
                                                <p class="text-sm text-gray-500 mt-1">Try adjusting your filter criteria</p>
                                            </div>
                                            <button 
                                                onclick="resetFilters()" 
                                                class="mt-2 inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
                                                Reset Filters
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Column Filter Modal -->
                <div id="columnsModal" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm hidden flex items-center justify-center z-50">
                    <div class="bg-white rounded-2xl shadow-2xl p-6 max-w-md w-full m-4 transform transition-all">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold text-gray-900">Filter Columns</h3>
                            <button id="closeColumnsModal" class="text-gray-400 hover:text-gray-500">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                        <p class="text-sm text-gray-500 mb-4">Select the columns you want to display in the table:</p>
                        <div class="grid grid-cols-2 gap-3 mb-6">
                            <div class="flex items-center">
                                <input type="checkbox" id="col-booking" class="column-toggle h-4 w-4 text-emerald-600 rounded border-gray-300" checked disabled>
                                <label for="col-booking" class="ml-2 text-sm text-gray-700">Booking Number</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" id="col-po-date" class="column-toggle h-4 w-4 text-emerald-600 rounded border-gray-300" checked>
                                <label for="col-po-date" class="ml-2 text-sm text-gray-700">PO Date</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" id="col-po-number" class="column-toggle h-4 w-4 text-emerald-600 rounded border-gray-300" checked>
                                <label for="col-po-number" class="ml-2 text-sm text-gray-700">PO Number</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" id="col-supplier" class="column-toggle h-4 w-4 text-emerald-600 rounded border-gray-300" checked>
                                <label for="col-supplier" class="ml-2 text-sm text-gray-700">Supplier Name</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" id="col-ocean-line" class="column-toggle h-4 w-4 text-emerald-600 rounded border-gray-300" checked>
                                <label for="col-ocean-line" class="ml-2 text-sm text-gray-700">Ocean Line</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" id="col-lot-month" class="column-toggle h-4 w-4 text-emerald-600 rounded border-gray-300" checked>
                                <label for="col-lot-month" class="ml-2 text-sm text-gray-700">Lot Month</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" id="col-lot-intake" class="column-toggle h-4 w-4 text-emerald-600 rounded border-gray-300" checked>
                                <label for="col-lot-intake" class="ml-2 text-sm text-gray-700">Lot Intake</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" id="col-grade" class="column-toggle h-4 w-4 text-emerald-600 rounded border-gray-300" checked>
                                <label for="col-grade" class="ml-2 text-sm text-gray-700">Grade</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" id="col-product-desc" class="column-toggle h-4 w-4 text-emerald-600 rounded border-gray-300" checked>
                                <label for="col-product-desc" class="ml-2 text-sm text-gray-700">Product Description</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" id="col-product-qty" class="column-toggle h-4 w-4 text-emerald-600 rounded border-gray-300" checked>
                                <label for="col-product-qty" class="ml-2 text-sm text-gray-700">Product Quantity</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" id="col-site" class="column-toggle h-4 w-4 text-emerald-600 rounded border-gray-300" checked>
                                <label for="col-site" class="ml-2 text-sm text-gray-700">Site</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" id="col-etd" class="column-toggle h-4 w-4 text-emerald-600 rounded border-gray-300" checked>
                                <label for="col-etd" class="ml-2 text-sm text-gray-700">Promised ETD</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" id="col-eta" class="column-toggle h-4 w-4 text-emerald-600 rounded border-gray-300" checked>
                                <label for="col-eta" class="ml-2 text-sm text-gray-700">Promised ETA</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" id="col-for" class="column-toggle h-4 w-4 text-emerald-600 rounded border-gray-300" checked>
                                <label for="col-for" class="ml-2 text-sm text-gray-700">For</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" id="col-atd" class="column-toggle h-4 w-4 text-emerald-600 rounded border-gray-300" checked>
                                <label for="col-atd" class="ml-2 text-sm text-gray-700">ATD</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" id="col-ata" class="column-toggle h-4 w-4 text-emerald-600 rounded border-gray-300" checked>
                                <label for="col-ata" class="ml-2 text-sm text-gray-700">ATA</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" id="col-note" class="column-toggle h-4 w-4 text-emerald-600 rounded border-gray-300" checked>
                                <label for="col-note" class="ml-2 text-sm text-gray-700">Note</label>
                            </div>
                        </div>
                        <div class="flex justify-between">
                            <button id="selectAllColumns" class="text-sm font-medium text-emerald-600 hover:text-emerald-700">
                                Select All
                            </button>
                            <button id="applyColumns" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
                                Apply
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Pagination -->
                <div class="p-6 border-t border-gray-200 bg-gray-50">
                    <div class="flex flex-col md:flex-row items-center justify-between space-y-4 md:space-y-0">
                        <div class="text-sm text-gray-700">
                            Showing <span class="font-medium text-emerald-600">{{ $shipments->firstItem() ?? 0 }}</span> 
                            to <span class="font-medium text-emerald-600">{{ $shipments->lastItem() ?? 0 }}</span> 
                            of <span class="font-medium text-emerald-600">{{ $shipments->total() }}</span> entries
                        </div>
                        <div class="pagination-container">
                            {{ $shipments->appends(request()->query())->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <!-- Hidden table for Excel export with filtered data -->
    <table id="exportTable" class="hidden">
        <thead>
            <tr>
                <th>Booking Number</th>
                <th>PO Date</th>
                <th>PO Number</th>
                <th>Supplier Name</th>
                <th>Ocean Line</th>
                <th>Lot Month</th>
                <th>Lot Intake</th>
                <th>Grade</th>
                <th>Product Description</th>
                <th>Product Quantity</th>
                <th>Site</th>
                <th>Promised ETD</th>
                <th>Promised ETA</th>
                <th>For</th>
                <th>ATD</th>
                <th>ATA</th>
                <th>Note</th>
            </tr>
        </thead>
        <tbody>
            @foreach($allShipments as $shipment)
            <tr>
                <td>{{ $shipment->booking_number }}</td>
                <td>{{ $shipment->po_date ? $shipment->po_date->format('d M Y') : '-' }}</td>
                <td>{{ $shipment->po_number }}</td>
                <td>{{ $shipment->supplier_name }}</td>
                <td>{{ $shipment->ocean_line }}</td>
                <td>{{ $shipment->lot_month }}</td>
                <td>{{ $shipment->lot_intake }}</td>
                <td>{{ $shipment->grade }}</td>
                <td>{{ $shipment->product_description }}</td>
                <td>{{ $shipment->product_quantity }}</td>
                <td>{{ $shipment->site }}</td>
                <td>{{ $shipment->promised_etd ? $shipment->promised_etd->format('d M Y') : '-' }}</td>
                <td>{{ $shipment->promised_eta ? $shipment->promised_eta->format('d M Y') : '-' }}</td>
                <td>{{ $shipment->for }}</td>
                <td>{{ $shipment->pol_date ? date('d M Y', strtotime($shipment->pol_date)) : '-' }}</td>
                <td>{{ $shipment->pod_date ? date('d M Y', strtotime($shipment->pod_date)) : '-' }}</td>
                <td>{{ $shipment->note }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <script src="https://unpkg.com/xlsx/dist/xlsx.full.min.js"></script>
    <script src="https://unpkg.com/xlsx-js-style@1.2.0/dist/xlsx.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize datepickers
            flatpickr(".datepicker", {
                dateFormat: "Y-m-d",
                allowInput: true
            });
            
            // Event for export
            document.getElementById('exportButton').addEventListener('click', exportToExcel);
            
            // Initialize filter columns
            const toggleColumnsBtn = document.getElementById('toggleColumnsBtn');
            const columnsModal = document.getElementById('columnsModal');
            const closeColumnsModal = document.getElementById('closeColumnsModal');
            const applyColumns = document.getElementById('applyColumns');
            const selectAllColumns = document.getElementById('selectAllColumns');
            
            toggleColumnsBtn.addEventListener('click', () => {
                columnsModal.classList.remove('hidden');
            });
            
            closeColumnsModal.addEventListener('click', () => {
                columnsModal.classList.add('hidden');
            });
            
            columnsModal.addEventListener('click', (e) => {
                if (e.target === columnsModal) {
                    columnsModal.classList.add('hidden');
                }
            });
            
            selectAllColumns.addEventListener('click', () => {
                document.querySelectorAll('.column-toggle:not([disabled])').forEach(checkbox => {
                    checkbox.checked = true;
                });
            });
            
            applyColumns.addEventListener('click', () => {
                document.querySelectorAll('.column-toggle').forEach((checkbox, index) => {
                    const colIndex = index + 1;
                    const cells = document.querySelectorAll(`.report-table th:nth-child(${colIndex}), .report-table td:nth-child(${colIndex})`);
                    
                    cells.forEach(cell => {
                        cell.style.display = checkbox.checked ? '' : 'none';
                    });
                });
                columnsModal.classList.add('hidden');
            });
            
            const tableContainer = document.getElementById('tableContainer');
            const scrollHint = document.querySelector('.scroll-hint');
            
            tableContainer.addEventListener('scroll', () => {
                if (tableContainer.scrollLeft > 20) {
                    scrollHint.style.opacity = '0';
                    setTimeout(() => {
                        scrollHint.style.display = 'none';
                    }, 500);
                }
            });
        });
        
        function resetFilters() {
            window.location = '{{ route("reports.shipments") }}';
        }
        
        // Export to Excel function with proper date formatting for Shipments
function exportToExcel() {
    const loadingToast = Swal.fire({
        title: 'Exporting data...',
        html: 'Please wait while your Excel file is being generated',
        allowOutsideClick: false,
        allowEscapeKey: false,
        didOpen: () => {
            Swal.showLoading();
        },
        showConfirmButton: false,
        background: 'rgba(255, 255, 255, 0.98)',
    });
    
    setTimeout(() => {
        try {
            const headers = [
                'Booking Number', 'PO Date', 'PO Number', 'Supplier Name',
                'Ocean Line', 'Lot Month', 'Lot Intake', 'Grade',
                'Product Description', 'Product Quantity', 'Site',
                'Promised ETD', 'Promised ETA', 'For', 'ATD', 'ATA', 'Note'
            ];
            
            // Helper function to parse date from "28 Dec 2025" format to Excel date
            function parseDate(dateStr) {
                if (!dateStr || dateStr === '-') return null;
                try {
                    const months = {
                        'Jan': 0, 'Feb': 1, 'Mar': 2, 'Apr': 3, 'May': 4, 'Jun': 5,
                        'Jul': 6, 'Aug': 7, 'Sep': 8, 'Oct': 9, 'Nov': 10, 'Dec': 11
                    };
                    const parts = dateStr.trim().split(' ');
                    if (parts.length === 3) {
                        const day = parseInt(parts[0]);
                        const month = months[parts[1]];
                        const year = parseInt(parts[2]);
                        const date = new Date(year, month, day);
                        // Convert to Excel serial date (days since 1899-12-30)
                        return (date - new Date(1899, 11, 30)) / (24 * 60 * 60 * 1000);
                    }
                } catch (e) {
                    console.error('Error parsing date:', dateStr, e);
                }
                return null;
            }
            
            const table = document.getElementById('exportTable');
            const rows = table.querySelectorAll('tbody tr');
            const data = [];
            
            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                const rowData = [];
                cells.forEach((cell, index) => {
                    const text = cell.textContent.trim();
                    // Date columns: PO Date(1), Promised ETD(11), Promised ETA(12), ATD(14), ATA(15)
                    if ([1, 11, 12, 14, 15].includes(index)) {
                        const excelDate = parseDate(text);
                        rowData.push(excelDate !== null ? excelDate : text);
                    } else if(index == [9]) {
                        const ExcelQty = parseDecimal(text);
                        rowData.push( ExcelQty != null ? ExcelQty : text);
                    } else {
                        rowData.push(text);
                    }
                });
                if (rowData.length > 0) {
                    data.push(rowData);
                }
            });
            
            const wb = XLSX.utils.book_new();
            const ws = XLSX.utils.aoa_to_sheet([headers, ...data]);
            
            const colWidths = [
                { wch: 18 }, { wch: 12 }, { wch: 14 }, { wch: 25 },
                { wch: 18 }, { wch: 12 }, { wch: 12 }, { wch: 10 },
                { wch: 30 }, { wch: 16 }, { wch: 10 },
                { wch: 14 }, { wch: 14 }, { wch: 12 }, { wch: 12 }, { wch: 12 },
                { wch: 30 },
            ];
            ws['!cols'] = colWidths;
            
            // Style for header row
            const headerStyle = {
                font: { bold: true, color: { rgb: "FFFFFF" }, sz: 11 },
                fill: { fgColor: { rgb: "059669" } },
                alignment: { horizontal: "center", vertical: "center", wrapText: true },
                border: {
                    top: { style: "thin", color: { rgb: "000000" } },
                    bottom: { style: "thin", color: { rgb: "000000" } },
                    left: { style: "thin", color: { rgb: "000000" } },
                    right: { style: "thin", color: { rgb: "000000" } }
                }
            };
            
            // Style for data cells
            const cellStyle = {
                font: { sz: 10 },
                alignment: { vertical: "center", wrapText: true },
                border: {
                    top: { style: "thin", color: { rgb: "D1D5DB" } },
                    bottom: { style: "thin", color: { rgb: "D1D5DB" } },
                    left: { style: "thin", color: { rgb: "D1D5DB" } },
                    right: { style: "thin", color: { rgb: "D1D5DB" } }
                }
            };
            
            // Style for date cells - format "28 Dec 2025"
            const dateStyle = {
                ...cellStyle,
                numFmt: 'dd mmm yyyy'
            };
            
            // Style for alternating rows
            const cellStyleAlt = {
                ...cellStyle,
                fill: { fgColor: { rgb: "F9FAFB" } }
            };
            
            const dateStyleAlt = {
                ...dateStyle,
                fill: { fgColor: { rgb: "F9FAFB" } }
            };
            
            // Apply styles to cells
            const range = XLSX.utils.decode_range(ws['!ref']);
            
            for (let R = range.s.r; R <= range.e.r; R++) {
                for (let C = range.s.c; C <= range.e.c; C++) {
                    const cellAddress = XLSX.utils.encode_cell({ r: R, c: C });
                    if (!ws[cellAddress]) continue;
                    
                    if (R === 0) {
                        // Header row
                        ws[cellAddress].s = headerStyle;
                    } else {
                        // Date columns: PO Date(1), Promised ETD(11), Promised ETA(12), ATD(14), ATA(15)
                        const isDateColumn = [1, 11, 12, 14, 15].includes(C);
                        const isAltRow = R % 2 === 0;
                        
                        if (isDateColumn) {
                            ws[cellAddress].s = isAltRow ? dateStyleAlt : dateStyle;
                            // Ensure cell type is number for dates
                            if (typeof ws[cellAddress].v === 'number') {
                                ws[cellAddress].t = 'n';
                            }
                        } else {
                            ws[cellAddress].s = isAltRow ? cellStyleAlt : cellStyle;
                        }
                    }
                }
            }
            
            ws['!rows'] = [{ hpt: 30 }];
            
            XLSX.utils.book_append_sheet(wb, ws, "Shipments Report");
            
            const now = new Date();
            const dateStr = now.toISOString().split('T')[0];
            const fileName = `Shipments_Report_${dateStr}.xlsx`;
            
            XLSX.writeFile(wb, fileName);
            
            loadingToast.close();
            
            Swal.fire({
                icon: 'success',
                title: 'Export Successful',
                text: 'Your Excel file has been generated successfully.',
                timer: 3000,
                timerProgressBar: true,
                showConfirmButton: false,
                background: 'rgba(255, 255, 255, 0.98)',
            });
        } catch (error) {
            loadingToast.close();
            
            Swal.fire({
                icon: 'error',
                title: 'Export Failed',
                text: 'There was a problem generating your Excel file. Please try again.',
                confirmButtonColor: '#10b981',
                background: 'rgba(255, 255, 255, 0.98)',
            });
            
            console.error('Export error:', error);
        }
    }, 300);
}

//parsing untuk product quantity dari database ke excel export
function parseDecimal(value) {
    if (!value || value === '-') return null;

    return Number(
        value
            .replace(/,/g, '')
            .trim()
    );
}
    </script>
</body>

</html>