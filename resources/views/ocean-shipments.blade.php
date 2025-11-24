<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ocean Shipments | BM Logistics</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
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
                        'slide-down': 'slideDown 0.3s ease-out',
                        'scale-up': 'scaleUp 0.2s ease-out',
                    }
                }
            }
        }
    </script>
    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes scaleUp {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes bounceGentle {

            0%,
            20%,
            50%,
            80%,
            100% {
                transform: translateY(0);
            }

            40% {
                transform: translateY(-4px);
            }

            60% {
                transform: translateY(-2px);
            }
        }

        .glass-effect {
            backdrop-filter: blur(20px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .card-shadow {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        /* Professional Background - Subtle Green Pattern */
        .bg-pattern {
            background-image:
                radial-gradient(circle at 25% 25%, rgba(16, 185, 129, 0.02) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(5, 150, 105, 0.02) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(4, 120, 87, 0.02) 0%, transparent 50%);
        }

        /* Table hover effects - Professional */
        .table-row {
            transition: all 0.2s ease;
        }

        .table-row:hover {
            background-color: rgba(16, 185, 129, 0.02);
            transform: translateY(-1px);
        }

        /* Clickable booking number styling - Green Theme */
        .booking-link {
            cursor: pointer;
            transition: all 0.2s ease;
            color: #059669;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .booking-link:hover {
            color: #047857;
            font-weight: 600;
            text-decoration: underline;
            text-decoration-color: #047857;
        }

        /* Container dropdown styles */
        .container-dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-toggle {
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .dropdown-toggle:hover {
            transform: rotate(180deg);
        }

        .dropdown-toggle.active {
            transform: rotate(180deg);
            color: #047857;
        }

        /* Container section styles - inline expansion */
        .container-section {
            transition: all 0.3s ease;
            border-left: 4px solid #10b981;
        }

        .container-section.show {
            animation: slideDown 0.3s ease-out;
        }

        .container-content {
            max-height: 400px;
            overflow-y: auto;
        }

        .container-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 12px;
            margin-top: 8px;
        }

        .container-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 16px;
            transition: all 0.2s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .container-card:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.1);
            border-color: #d1fae5;
        }

        .container-status {
            display: inline-flex;
            align-items: center;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .status-active {
            background-color: rgba(16, 185, 129, 0.1);
            color: #047857;
        }

        .status-delivered {
            background-color: rgba(34, 197, 94, 0.1);
            color: #15803d;
        }

        .status-in-transit {
            background-color: rgba(59, 130, 246, 0.1);
            color: #1d4ed8;
        }

        .status-pending {
            background-color: rgba(245, 158, 11, 0.1);
            color: #d97706;
        }

        /* Search input styling - Green Focus */
        .search-input {
            transition: all 0.3s ease;
        }

        .search-input:focus {
            transform: scale(1.01);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.1);
        }

        /* Container count badge */
        .container-count {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 12px;
            margin-left: 8px;
        }

        /* Loading spinner for containers */
        .container-loading {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .loading-spinner {
            width: 24px;
            height: 24px;
            border: 2px solid #e5e7eb;
            border-top: 2px solid #10b981;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* No containers message */
        .no-containers {
            padding: 16px;
            text-align: center;
            color: #6b7280;
            font-style: italic;
        }

        /* Table Loading Overlay */
        .table-loading-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        .table-loading-overlay.active {
            opacity: 1;
            pointer-events: all;
        }

        .table-container {
            position: relative;
            transition: opacity 0.3s ease;
        }

        .table-container.loading {
            opacity: 0.5;
        }

        /* Loading Spinner Animation */
        .loading-dots {
            display: flex;
            gap: 8px;
        }

        .loading-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: linear-gradient(135deg, #10b981, #059669);
            animation: bounce-dot 1.4s infinite ease-in-out;
        }

        .loading-dot:nth-child(1) {
            animation-delay: -0.32s;
        }

        .loading-dot:nth-child(2) {
            animation-delay: -0.16s;
        }

        @keyframes bounce-dot {
            0%, 80%, 100% {
                transform: scale(0);
                opacity: 0.5;
            }
            40% {
                transform: scale(1);
                opacity: 1;
            }
        }

        /* Status Filter Styles */
        .status-filter-btn {
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            border: 2px solid transparent;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .status-filter-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .status-filter-btn.active {
            transform: translateY(0);
            box-shadow: 0 2px 12px rgba(16, 185, 129, 0.2);
        }

        .status-all {
            background-color: #f3f4f6;
            color: #374151;
        }

        .status-all:hover {
            background-color: #e5e7eb;
        }

        .status-all.active {
            background-color: #10b981;
            color: white;
            border-color: #059669;
        }

        .status-in_transit {
            background-color: #00445d;
            color: #ffff;
        }

        .status-in_transit:hover {
            background-color: #005577;
        }

        .status-in_transit.active {
            background-color: #00445d;
            color: white;
            border-color: #003344;
        }

        .status-delivered {
            background-color: #5fb25c;
            color: #ffff;
        }

        .status-delivered:hover {
            background-color: #6fc66c;
        }

        .status-delivered.active {
            background-color: #5fb25c;
            color: white;
            border-color: #4a8f47;
        }

        .status-planned {
            background-color: #fcb83f;
            color: #ffff;
        }

        .status-planned:hover {
            background-color: #fdc870;
        }

        .status-planned.active {
            background-color: #fcb83f;
            color: white;
            border-color: #e0a020;
        }

        .status-badge {
            background-color: white;
            color: #6b7280;
            font-size: 0.75rem;
            padding: 2px 8px;
            border-radius: 10px;
            font-weight: 600;
        }
    </style>
</head>

<body class="h-full bg-pattern font-sans">

    <!-- Include Sidebar Component -->
    @include('components.sidebar')

    <!-- Main Content -->
    <div class="lg:pl-64 min-h-screen">
        <!-- Spacer for user greeting -->
        <div class="h-20"></div>

        <!-- Header -->
        <header class="pt-8 pb-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center space-y-6">
                    <!-- Brand - Professional Green -->
                    <div class="inline-flex items-center space-x-3 bg-white/90 backdrop-blur-sm rounded-full px-6 py-3 border border-gray-200 shadow-lg">
                        <div class="w-8 h-8 bg-gradient-to-r from-emerald-600 to-green-600 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <span class="text-gray-700 font-semibold">Ocean Shipments</span>
                    </div>

                    <!-- Title -->
                    <h1 class="text-4xl sm:text-5xl font-bold text-gray-900 tracking-tight">
                        Ocean Shipments Management
                    </h1>

                    <p class="max-w-2xl mx-auto text-lg text-gray-600">
                        View and manage all your ocean shipments and containers in one place
                    </p>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">

            <!-- Loading State - Green Theme -->
            <div id="loading" class="hidden mb-8 animate-fade-in">
                <div class="bg-white rounded-3xl border border-gray-200 p-12 text-center shadow-xl">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-emerald-500 to-green-600 rounded-full mb-6 animate-bounce-gentle">
                        <svg class="w-8 h-8 text-white animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Loading Shipments...</h3>
                    <p class="text-gray-600">Please wait while we fetch your shipment data</p>
                </div>
            </div>

            <!-- Shipments Table - Professional Design -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-lg overflow-hidden">
                <!-- Header - Subtle Green Gradient -->
                <div class="px-8 py-6 border-b border-gray-200 bg-gradient-to-r from-emerald-600 to-green-600">
                    <h3 class="text-2xl font-bold text-white flex items-center space-x-3">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <span>Ocean Shipments & Containers</span>
                    </h3>
                    </div>

                <!-- Status Filter Section -->
                <div class="px-8 py-4 border-b border-gray-200 bg-gray-50">
                    <div class="flex items-center flex-wrap gap-3">
                        <!-- ALL -->
                        <button onclick="filterByStatus('ALL')" 
                                class="status-filter-btn status-all {{ !request('status') || request('status') == 'ALL' ? 'active' : '' }}" 
                                id="filter-ALL">
                            <span>All</span>
                            <span class="status-badge">{{ $statusCounts['ALL'] ?? 0 }}</span>
                        </button>

                        <!-- IN TRANSIT -->
                        <button onclick="filterByStatus('IN_TRANSIT')" 
                                class="status-filter-btn status-in_transit {{ request('status') == 'IN_TRANSIT' ? 'active' : '' }}" 
                                id="filter-IN_TRANSIT">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                            </svg>
                            <span>Active</span>
                            <span class="status-badge">{{ $statusCounts['IN_TRANSIT'] ?? 0 }}</span>
                        </button>

                        <!-- DELIVERED -->
                        <button onclick="filterByStatus('DELIVERED')" 
                                class="status-filter-btn status-delivered {{ request('status') == 'DELIVERED' ? 'active' : '' }}" 
                                id="filter-DELIVERED">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Completed</span>
                            <span class="status-badge">{{ $statusCounts['DELIVERED'] ?? 0 }}</span>
                        </button>

                        <!-- PLANNED -->
                        <button onclick="filterByStatus('PLANNED')" 
                                class="status-filter-btn status-planned {{ request('status') == 'PLANNED' ? 'active' : '' }}" 
                                id="filter-PLANNED">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span>Pending</span>
                            <span class="status-badge">{{ $statusCounts['PLANNED'] ?? 0 }}</span>
                        </button>
                    </div>
                </div>

                <!-- Table Container with Loading Overlay -->
                <div class="table-container" id="tableContainer">
                    <!-- Loading Overlay -->
                    <div class="table-loading-overlay" id="tableLoadingOverlay">
                        <div class="text-center">
                            <div class="loading-dots mb-4">
                                <div class="loading-dot"></div>
                                <div class="loading-dot"></div>
                                <div class="loading-dot"></div>
                            </div>
                            <p class="text-emerald-600 font-semibold text-lg">Loading shipments...</p>
                            <p class="text-gray-500 text-sm mt-1">Please wait</p>
                        </div>
                    </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Booking Number</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">PO Date</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">PO Number</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Supplier</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Ocean Line</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Lot Month</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Lot Intake</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Product Description</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Product Quantity</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Site</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Promised ETA</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Promised ETD</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">For</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">ATA</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">ATD</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">ETD/ETA</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider bg-gray-100">
                                        Actions
                                    </th>
                            </tr>
                        </thead>
                        <tbody id="shipmentsTableBody" class="bg-white divide-y divide-gray-200">
                            @if(isset($oceanShipments) && $oceanShipments->count() > 0)
                                @foreach($oceanShipments as $shipment)
                                <!-- Main Shipment Row -->
                                <tr class="table-row">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center space-x-3">
                                            <div class="booking-link font-bold text-lg" 
                                                 onclick="goToTracking('{{ $shipment->booking_number }}')">
                                                <span>{{ $shipment->booking_number ?? 'N/A' }}</span>
                                            </div>
                                            <div class="flex items-center space-x-2">
                                                <svg class="w-4 h-4 dropdown-toggle text-emerald-600 cursor-pointer" 
                                                     fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                                     onclick="toggleContainerSection('{{ $shipment->booking_number }}')">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                                <span id="container-count-{{ $shipment->booking_number }}" class="container-count hidden">0</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-900 max-w-xs truncate" title="{{ $shipment->po_date ?? 'N/A' }}">
                                            {{ $shipment->po_date ?? 'N/A' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-900 max-w-xs truncate" title="{{ $shipment->po_number ?? 'N/A' }}">
                                            {{ $shipment->po_number ?? 'N/A' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $shipment->supplier_name ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $shipment->ocean_line ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $shipment->lot_month ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $shipment->lot_intake ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $shipment->product_description ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $shipment->product_quantity ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $shipment->site ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $shipment->promised_eta ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $shipment->promised_etd ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $shipment->for ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $shipment->ata ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $shipment->atd ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            <div>ETD: {{ $shipment->promised_etd ? \Carbon\Carbon::parse($shipment->promised_etd)->format('d M Y') : 'N/A' }}</div>
                                            <div class="text-gray-500">ETA: {{ $shipment->promised_eta ? \Carbon\Carbon::parse($shipment->promised_eta)->format('d M Y') : 'N/A' }}</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                            Active
                                        </span>
                                    </td>
                                    <!-- Actions Column -->
                                    <td class="px-6 py-4 whitespace-nowrap" onclick="event.stopPropagation()">
                                        @if(session('is_admin') || session('is_contributor'))
                                        <button onclick="deleteShipment('{{ $shipment->booking_number }}')" 
                                                class="inline-flex items-center px-3 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-all duration-200 shadow-sm hover:shadow-md">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Delete
                                        </button>
                                        @else
                                        <button disabled 
                                                class="inline-flex items-center px-3 py-2 bg-gray-400 text-gray-600 text-sm font-medium rounded-lg cursor-not-allowed opacity-50"
                                                title="You do not have permission to delete shipments">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Delete
                                        </button>
                                        @endif
                                    </td>
                                </tr>
                                
                                <!-- Container Section Row (Hidden by default) -->
                                <tr id="container-section-{{ $shipment->booking_number }}" class="container-section hidden">
                                    <td colspan="8" class="px-0 py-0 bg-gradient-to-r from-emerald-50 to-green-50">
                                        <div class="px-6 py-4">
                                            <div class="flex items-center space-x-2 mb-3">
                                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                                </svg>
                                                <h4 class="text-sm font-semibold text-emerald-800">Containers</h4>
                                            </div>
                                            
                                            <!-- Container Content -->
                                            <div id="container-content-{{ $shipment->booking_number }}" class="container-content">
                                                <!-- Content will be loaded dynamically -->
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center">
                                        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                            </svg>
                                        </div>
                                        <h3 class="text-xl font-semibold text-gray-900 mb-2">No Ocean Shipments Found</h3>
                                        <p class="text-gray-500">No shipments are available at the moment.</p>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- No Results Message -->
            <div id="noResults" class="hidden bg-white rounded-2xl border border-gray-200 shadow-lg p-12 text-center">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">No Results Found</h3>
                <p class="text-gray-500">No shipments match your search criteria. Try adjusting your search terms.</p>
            </div>

        </main>
    </div>

    <script>
        let allShipments = @json($oceanShipments ?? []);
        let containerCache = {}; // Cache for container data
        let openDropdowns = new Set(); // Track open dropdowns

        // Format date function
        function formatDate(dateString) {
            if (!dateString) return 'N/A';
            try {
                const date = new Date(dateString);
                return date.toLocaleDateString('en-US', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                });
            } catch (error) {
                return 'N/A';
            }
        }

        // Go to tracking page with booking number
        function goToTracking(bookingNumber) {
            if (!bookingNumber) return;
            
            // Show loading notification
            showNotification(`Redirecting to tracking for ${bookingNumber}...`, 'info');
            
            // Redirect to dashboard-db with booking number parameter
            window.location.href = `{{ route('dashboard-db') }}?bl_number=${encodeURIComponent(bookingNumber)}`;
        }

        // Toggle container section (expandable row)
        function toggleContainerSection(bookingNumber) {
            const containerSection = document.getElementById(`container-section-${bookingNumber}`);
            const toggle = document.querySelector(`[onclick="toggleContainerSection('${bookingNumber}')"]`);
            
            if (containerSection.classList.contains('hidden')) {
                // Close all other sections first
                closeAllContainerSections();
                
                // Open this section
                containerSection.classList.remove('hidden');
                containerSection.classList.add('show');
                toggle.classList.add('active');
                openDropdowns.add(bookingNumber);
                
                // Load container data if not cached
                if (!containerCache[bookingNumber]) {
                    loadContainerDataInline(bookingNumber);
                }
            } else {
                // Close this section
                containerSection.classList.add('hidden');
                containerSection.classList.remove('show');
                toggle.classList.remove('active');
                openDropdowns.delete(bookingNumber);
            }
        }

        // Filter by status - redirects with query parameter
        function filterByStatus(status) {
            // Show loading overlay on table
            showTableLoading();
            
            // Build URL with status parameter
            const url = new URL(window.location.href);
            if (status === 'ALL') {
                url.searchParams.delete('status');
            } else {
                url.searchParams.set('status', status);
            }
            
            // Redirect to filtered page
            window.location.href = url.toString();
        }

        // Show table loading overlay
        function showTableLoading() {
            const overlay = document.getElementById('tableLoadingOverlay');
            const container = document.getElementById('tableContainer');
            
            if (overlay && container) {
                overlay.classList.add('active');
                container.classList.add('loading');
            }
        }

        // Close all container sections
        function closeAllContainerSections() {
            openDropdowns.forEach(bookingNumber => {
                const containerSection = document.getElementById(`container-section-${bookingNumber}`);
                const toggle = document.querySelector(`[onclick="toggleContainerSection('${bookingNumber}')"]`);
                
                if (containerSection) {
                    containerSection.classList.add('hidden');
                    containerSection.classList.remove('show');
                }
                if (toggle) {
                    toggle.classList.remove('active');
                }
            });
            openDropdowns.clear();
        }

        // Load container data for inline display
        async function loadContainerDataInline(bookingNumber) {
            const containerContent = document.getElementById(`container-content-${bookingNumber}`);
            const countBadge = document.getElementById(`container-count-${bookingNumber}`);
            
            // Show loading
            containerContent.innerHTML = `
                <div class="container-loading">
                    <div class="loading-spinner"></div>
                    <span class="ml-2 text-gray-600">Loading containers...</span>
                </div>
            `;
            
            try {
                // Fetch container data from API
                const response = await fetch(`/api/containers/${encodeURIComponent(bookingNumber)}`, {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                
                if (!response.ok) {
                    throw new Error('Failed to fetch container data');
                }
                
                const data = await response.json();
                
                // Cache the data
                containerCache[bookingNumber] = data.containers || [];
                
                // Update container count badge
                const containerCount = containerCache[bookingNumber].length;
                if (containerCount > 0) {
                    countBadge.textContent = containerCount;
                    countBadge.classList.remove('hidden');
                }
                
                // Render container grid
                renderContainerGrid(bookingNumber, containerCache[bookingNumber]);
                
            } catch (error) {
                console.error('Error loading container data:', error);
                containerContent.innerHTML = `
                    <div class="text-center py-8">
                        <svg class="w-8 h-8 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-gray-500">Failed to load container data</p>
                    </div>
                `;
            }
        }

        // Render container grid layout
        function renderContainerGrid(bookingNumber, containers) {
            const containerContent = document.getElementById(`container-content-${bookingNumber}`);
            
            if (!containers || containers.length === 0) {
                containerContent.innerHTML = `
                    <div class="text-center py-8">
                        <svg class="w-8 h-8 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                        <p class="text-gray-500 text-sm">No containers found for this booking</p>
                    </div>
                `;
                return;
            }
            
            let html = '<div class="container-grid">';
            containers.forEach(container => {
                const statusClass = getContainerStatusClass(container.status);
                html += `
                    <div class="container-card">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center space-x-2">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                                <span class="font-bold text-gray-900">${container.number || 'N/A'}</span>
                            </div>
                            <span class="container-status ${statusClass}">
                                ${container.status || 'Unknown'}
                            </span>
                        </div>
                        
                        <div class="space-y-2 text-sm text-gray-600">
                            <div class="flex justify-between">
                                <span>Type:</span>
                                <span class="font-medium">${container.size_type || 'N/A'}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>ISO Code:</span>
                                <span class="font-medium">${container.iso_code || 'N/A'}</span>
                            </div>
                        </div>
                    </div>
                `;
            });
            html += '</div>';
            
            containerContent.innerHTML = html;
        }

        // Get container status CSS class
        function getContainerStatusClass(status) {
            const statusLower = (status || '').toLowerCase();
            
            if (statusLower.includes('delivered')) return 'status-delivered';
            if (statusLower.includes('transit') || statusLower.includes('transport')) return 'status-in-transit';
            if (statusLower.includes('pending') || statusLower.includes('waiting')) return 'status-pending';
            
            return 'status-active'; // default
        }

        // Close container sections when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.container-section') && !event.target.closest('[onclick*="toggleContainerSection"]')) {
                closeAllContainerSections();
            }
        });

        // Show loading
        function showLoading() {
            document.getElementById('loading').classList.remove('hidden');
        }

        // Hide loading
        function hideLoading() {
            document.getElementById('loading').classList.add('hidden');
        }

        // Update table with shipments data
        function updateTable(shipments) {
            const tbody = document.getElementById('shipmentsTableBody');
            const noResults = document.getElementById('noResults');
            
            if (shipments.length === 0) {
                tbody.innerHTML = '';
                noResults.classList.remove('hidden');
                return;
            }
            
            noResults.classList.add('hidden');
            
            let html = '';
            shipments.forEach(shipment => {
                const etd = formatDate(shipment.promised_etd);
                const eta = formatDate(shipment.promised_eta);
                
                html += `
                    <!-- Main Shipment Row -->
                    <tr class="table-row">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center space-x-3">
                                <div class="booking-link font-bold text-lg" 
                                     onclick="goToTracking('${shipment.booking_number || ''}')">
                                    <span>${shipment.booking_number || 'N/A'}</span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <svg class="w-4 h-4 dropdown-toggle text-emerald-600 cursor-pointer" 
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                         onclick="toggleContainerSection('${shipment.booking_number}')">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                    <span id="container-count-${shipment.booking_number}" class="container-count hidden">0</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">${shipment.ocean_line || 'N/A'}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">${shipment.lot_month || 'N/A'}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">${shipment.lot_intake || 'N/A'}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">${shipment.product_description || 'N/A'}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">${shipment.product_quantity || 'N/A'}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">${shipment.site || 'N/A'}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">${shipment.promised_eta || 'N/A'}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">${shipment.promised_etd || 'N/A'}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">${shipment.for || 'N/A'}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">${shipment.ata || 'N/A'}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">${shipment.atd || 'N/A'}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">${shipment.supplier_name || 'N/A'}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">
                                <div>MBL: ${shipment.mbl_number || 'N/A'}</div>
                                <div class="text-gray-500">HBL: ${shipment.hbl_number || 'N/A'}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900 max-w-xs truncate" title="${shipment.po_date || 'N/A'}">
                                ${shipment.po_date || 'N/A'}
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900 max-w-xs truncate" title="${shipment.po_number || 'N/A'}">
                                ${shipment.po_number || 'N/A'}
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900 max-w-xs truncate" title="${shipment.shipment_reference || 'N/A'}">
                                ${shipment.shipment_reference || 'N/A'}
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900 max-w-xs truncate" title="${shipment.consignee || 'N/A'}">
                                ${shipment.consignee || 'N/A'}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">
                                <div>ETD: ${etd}</div>
                                <div class="text-gray-500">ETA: ${eta}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                Active
                            </span>
                        </td>
                    </tr>
                    
                    <!-- Container Section Row (Hidden by default) -->
                    <tr id="container-section-${shipment.booking_number}" class="container-section hidden">
                        <td colspan="8" class="px-0 py-0 bg-gradient-to-r from-emerald-50 to-green-50">
                            <div class="px-6 py-4">
                                <div class="flex items-center space-x-2 mb-3">
                                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                    <h4 class="text-sm font-semibold text-emerald-800">Containers</h4>
                                </div>
                                
                                <!-- Container Content -->
                                <div id="container-content-${shipment.booking_number}" class="container-content">
                                    <!-- Content will be loaded dynamically -->
                                </div>
                            </div>
                        </td>
                    </tr>
                `;
            });
            
            tbody.innerHTML = html;
        }

        // Enhanced notification function - Professional Green
        function showNotification(message, type = 'info') {
            const colors = {
                success: 'from-emerald-500 to-green-600',
                error: 'from-red-500 to-red-600', 
                info: 'from-gray-500 to-gray-600',
                warning: 'from-yellow-500 to-orange-600'
            };

            const notification = document.createElement('div');
            notification.className = `fixed top-6 right-6 z-50 p-4 rounded-xl text-white font-medium shadow-lg transform translate-x-full transition-transform duration-300 bg-gradient-to-r ${colors[type]}`;
            notification.innerHTML = `
                <div class="flex items-center space-x-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>${message}</span>
                </div>
            `;

            document.body.appendChild(notification);

            setTimeout(() => {
                notification.classList.remove('translate-x-full');
            }, 100);

            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => {
                    if (document.body.contains(notification)) {
                        document.body.removeChild(notification);
                    }
                }, 300);
            }, 3000);
        }

        // Event listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Initial load notification
            setTimeout(() => {
                showNotification('Ocean Shipments loaded successfully', 'success');
            }, 500);

            // Load container counts for all visible shipments
            if (allShipments && allShipments.length > 0) {
                allShipments.forEach(shipment => {
                    if (shipment.booking_number) {
                        loadContainerCount(shipment.booking_number);
                    }
                });
            }
        });

        // Load container count without opening section
        async function loadContainerCount(bookingNumber) {
            try {
                const response = await fetch(`/api/containers/${encodeURIComponent(bookingNumber)}/count`, {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                
                if (response.ok) {
                    const data = await response.json();
                    const countBadge = document.getElementById(`container-count-${bookingNumber}`);
                    
                    if (countBadge && data.count > 0) {
                        countBadge.textContent = data.count;
                        countBadge.classList.remove('hidden');
                    }
                }
            } catch (error) {
                console.error('Error loading container count:', error);
            }
        }

        // Keyboard navigation for container sections
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeAllContainerSections();
            }
        });

        /**
         * Delete shipment with confirmation
         */
        function deleteShipment(bookingNumber) {
            Swal.fire({
                title: 'Delete Shipment?',
                html: `
                    <div class="text-left">
                        <p class="mb-2">Are you sure you want to delete shipment:</p>
                        <p class="font-bold text-emerald-600 mb-3">${bookingNumber}</p>
                        <div class="bg-red-50 border-l-4 border-red-500 p-3 rounded">
                            <p class="text-sm text-red-700">
                                <strong>⚠️ Warning:</strong> This will permanently delete:
                            </p>
                            <ul class="text-sm text-red-600 mt-2 ml-4 list-disc">
                                <li>Shipment data from database</li>
                                <li>All tracking data</li>
                                <li>All container data</li>
                                <li>All events and routes</li>
                            </ul>
                            <p class="text-sm text-red-700 mt-2 font-semibold">
                                This action cannot be undone!
                            </p>
                        </div>
                    </div>
                `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, Delete It',
                cancelButtonText: 'Cancel',
                reverseButtons: true,
                focusCancel: true
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Deleting...',
                        html: 'Please wait while we delete the shipment data.',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                    fetch(`/ocean-shipments/${bookingNumber}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: data.message || 'Shipment has been deleted successfully.',
                                confirmButtonColor: '#059669',
                                timer: 3000,
                                timerProgressBar: true
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            throw new Error(data.message || 'Failed to delete shipment');
                        }
                    })
                    .catch(error => {
                        console.error('Delete error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Delete Failed',
                            text: error.message || 'An error occurred while deleting the shipment.',
                            confirmButtonColor: '#059669'
                        });
                    });
                }
            });
        }

    </script>
</body>

</html>