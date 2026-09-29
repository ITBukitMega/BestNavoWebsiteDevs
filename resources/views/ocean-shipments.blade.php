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
                        'slide-down': 'slideDown 0.3s ease-out',
                        'scale-up': 'scaleUp 0.2s ease-out',
                        'pulse-scale': 'pulseScale 2s ease-in-out infinite',
                    }
                }
            }
        }
    </script>
    <style>
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes scaleUp { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
        @keyframes bounceGentle { 0%, 20%, 50%, 80%, 100% { transform: translateY(0); } 40% { transform: translateY(-4px); } 60% { transform: translateY(-2px); } }
        @keyframes pulseScale { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.05); } }
        .glass-effect { backdrop-filter: blur(20px); background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2); }
        .card-shadow { box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); }
        .bg-pattern { background-image: radial-gradient(circle at 25% 25%, rgba(16, 185, 129, 0.02) 0%, transparent 50%), radial-gradient(circle at 75% 75%, rgba(5, 150, 105, 0.02) 0%, transparent 50%), radial-gradient(circle at 50% 50%, rgba(4, 120, 87, 0.02) 0%, transparent 50%); }
        .table-row { transition: all 0.2s ease; }
        .table-row:hover { background-color: rgba(16, 185, 129, 0.04); }
        .table-row.selected { background-color: rgba(16, 185, 129, 0.08); }
        .booking-link { cursor: pointer; transition: all 0.2s ease; color: #059669; display: flex; align-items: center; gap: 6px; }
        .booking-link:hover { color: #047857; font-weight: 600; text-decoration: underline; text-decoration-color: #047857; }
        .dropdown-toggle { transition: all 0.2s ease; cursor: pointer; }
        .dropdown-toggle:hover { transform: rotate(180deg); }
        .dropdown-toggle.active { transform: rotate(180deg); color: #047857; }
        .container-section { transition: all 0.3s ease; border-left: 4px solid #10b981; }
        .container-section.show { animation: slideDown 0.3s ease-out; }
        .container-content { max-height: 400px; overflow-y: auto; }
        .container-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 10px; margin-top: 8px; }
        .container-card { background: white; border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px; transition: all 0.2s ease; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1); }
        .container-card:hover { transform: translateY(-1px); box-shadow: 0 2px 8px rgba(16, 185, 129, 0.1); border-color: #d1fae5; }
        .container-status { display: inline-flex; align-items: center; padding: 3px 6px; border-radius: 6px; font-size: 0.7rem; font-weight: 500; }
        .status-active { background-color: rgba(16, 185, 129, 0.1); color: #047857; }
        .status-delivered { background-color: rgba(34, 197, 94, 0.1); color: #15803d; }
        .status-in-transit { background-color: rgba(59, 130, 246, 0.1); color: #1d4ed8; }
        .status-pending { background-color: rgba(245, 158, 11, 0.1); color: #d97706; }
        .container-count { background: linear-gradient(135deg, #10b981, #059669); color: white; font-size: 0.65rem; font-weight: 600; padding: 2px 6px; border-radius: 10px; margin-left: 6px; }
        .container-loading { display: flex; align-items: center; justify-content: center; padding: 20px; }
        .loading-spinner { width: 20px; height: 20px; border: 2px solid #e5e7eb; border-top: 2px solid #10b981; border-radius: 50%; animation: spin 1s linear infinite; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        .table-loading-overlay { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(4px); display: flex; align-items: center; justify-content: center; z-index: 10; opacity: 0; pointer-events: none; transition: opacity 0.3s ease; }
        .table-loading-overlay.active { opacity: 1; pointer-events: all; }
        .table-container { position: relative; transition: opacity 0.3s ease; }
        .table-container.loading { opacity: 0.5; }
        .loading-dots { display: flex; gap: 6px; }
        .loading-dot { width: 10px; height: 10px; border-radius: 50%; background: linear-gradient(135deg, #10b981, #059669); animation: bounce-dot 1.4s infinite ease-in-out; }
        .loading-dot:nth-child(1) { animation-delay: -0.32s; }
        .loading-dot:nth-child(2) { animation-delay: -0.16s; }
        @keyframes bounce-dot { 0%, 80%, 100% { transform: scale(0); opacity: 0.5; } 40% { transform: scale(1); opacity: 1; } }
        .status-filter-btn { padding: 6px 14px; border-radius: 16px; font-size: 0.8rem; font-weight: 500; cursor: pointer; transition: all 0.2s ease; border: 2px solid transparent; display: inline-flex; align-items: center; gap: 6px; }
        .status-filter-btn:hover { transform: translateY(-1px); box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); }
        .status-filter-btn.active { transform: translateY(0); box-shadow: 0 2px 12px rgba(16, 185, 129, 0.2); }
        .status-all { background-color: #f3f4f6; color: #374151; }
        .status-all:hover { background-color: #e5e7eb; }
        .status-all.active { background-color: #10b981; color: white; border-color: #059669; }
        .status-in_transit { background-color: #00445d; color: #ffff; }
        .status-in_transit:hover { background-color: #005577; }
        .status-in_transit.active { background-color: #00445d; color: white; border-color: #003344; }
        .status-delivered { background-color: #5fb25c; color: #ffff; }
        .status-delivered:hover { background-color: #6fc66c; }
        .status-delivered.active { background-color: #5fb25c; color: white; border-color: #4a8f47; }
        .status-planned { background-color: #fcb83f; color: #ffff; }
        .status-planned:hover { background-color: #fdc870; }
        .status-planned.active { background-color: #fcb83f; color: white; border-color: #e0a020; }
        .status-badge { background-color: white; color: #6b7280; font-size: 0.7rem; padding: 2px 6px; border-radius: 8px; font-weight: 600; }

        /* Search Box Styling */
        .search-container { position: relative; }
        .search-input { width: 100%; padding: 0.625rem 2.5rem 0.625rem 2.75rem; border: 2px solid rgba(255, 255, 255, 0.3); border-radius: 12px; font-size: 0.875rem; transition: all 0.2s ease; background-color: rgba(255, 255, 255, 0.95); }
        .search-input:focus { outline: none; border-color: white; box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.3); background-color: white; }
        .search-input::placeholder { color: #9ca3af; }
        .search-icon { position: absolute; left: 0.875rem; top: 50%; transform: translateY(-50%); color: #9ca3af; pointer-events: none; transition: color 0.2s ease; }
        .search-input:focus + .search-icon { color: #10b981; }
        .search-clear { position: absolute; right: 0.75rem; top: 50%; transform: translateY(-50%); color: #9ca3af; cursor: pointer; padding: 0.25rem; border-radius: 50%; transition: all 0.2s ease; display: none; align-items: center; justify-content: center; }
        .search-clear:hover { color: #ef4444; background-color: #fef2f2; }
        .search-clear.show { display: flex; }
        .search-results-info { font-size: 0.8rem; color: #374151; display: flex; align-items: center; gap: 0.5rem; background: white; padding: 0.5rem 1rem; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .search-results-info .keyword { color: #059669; font-weight: 600; }
        .search-active-tag { background: linear-gradient(135deg, #10b981, #059669); color: white; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; }

        /* COMPACT TABLE STYLING */
        .compact-table { width: 100%; border-collapse: separate; border-spacing: 0; font-size: 0.75rem; }
        .compact-table th { padding: 0.65rem 0.5rem; text-align: left; font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.03em; color: #6b7280; background-color: #f9fafb; border-bottom: 1px solid #e5e7eb; white-space: nowrap; }
        .compact-table td { padding: 0.5rem 0.5rem; white-space: nowrap; border-bottom: 1px solid #f3f4f6; color: #374151; }
        .compact-table tbody tr:hover { background-color: rgba(16, 185, 129, 0.03); }
        .compact-table .col-checkbox { width: 40px; padding-right: 0; }
        .compact-table .col-booking { min-width: 130px; }
        .compact-table .col-tracking-status { min-width: 100px; }
        .compact-table .col-date { min-width: 85px; }
        .compact-table .col-number { min-width: 80px; }
        .compact-table .col-supplier { min-width: 130px; max-width: 160px; overflow: hidden; text-overflow: ellipsis; }
        .compact-table .col-ocean-line { min-width: 100px; max-width: 130px; overflow: hidden; text-overflow: ellipsis; }
        .compact-table .col-lot { min-width: 70px; }
        .compact-table .col-grade { min-width: 60px; }
        .compact-table .col-desc { min-width: 120px; max-width: 150px; overflow: hidden; text-overflow: ellipsis; }
        .compact-table .col-quantity { min-width: 70px; }
        .compact-table .col-site { min-width: 60px; }
        .compact-table .col-eta { min-width: 85px; }
        .compact-table .col-etd { min-width: 85px; }
        .compact-table .col-for { min-width: 70px; }
        .compact-table .col-atd { min-width: 85px; }
        .compact-table .col-ata { min-width: 85px; }
        .compact-table .col-note { min-width: 120px; max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: normal; }
        .compact-table .col-actions { min-width: 110px; }

        /* Checkbox Styling */
        .custom-checkbox { width: 18px; height: 18px; cursor: pointer; border: 2px solid #d1d5db; border-radius: 4px; transition: all 0.2s ease; appearance: none; -webkit-appearance: none; -moz-appearance: none; background-color: white; position: relative; }
        .custom-checkbox:hover { border-color: #10b981; transform: scale(1.1); }
        .custom-checkbox:checked { background-color: #10b981; border-color: #10b981; }
        .custom-checkbox:checked::after { content: '✓'; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; font-size: 12px; font-weight: bold; }
        .custom-checkbox:focus { outline: none; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2); }

        /* Mark as Completed Button */
        .mark-completed-btn { display: inline-flex; align-items: center; gap: 8px; padding: 8px 18px; background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; border-radius: 12px; font-weight: 600; font-size: 0.85rem; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3); }
        .mark-completed-btn:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4); background: linear-gradient(135deg, #059669, #047857); }
        .mark-completed-btn:active { transform: translateY(0); }
        .mark-completed-btn:disabled { opacity: 0.5; cursor: not-allowed; transform: none; }
        .mark-completed-btn .badge { background-color: rgba(255, 255, 255, 0.3); color: white; padding: 2px 8px; border-radius: 10px; font-size: 0.75rem; font-weight: 700; min-width: 20px; text-align: center; }

        /* Selection Info Bar */
        .selection-info-bar { position: fixed; bottom: 24px; left: 50%; transform: translateX(-50%) translateY(100px); background: linear-gradient(135deg, #10b981, #059669); color: white; padding: 16px 24px; border-radius: 16px; box-shadow: 0 8px 24px rgba(16, 185, 129, 0.4); display: flex; align-items: center; gap: 16px; z-index: 100; transition: all 0.3s ease; }
        .selection-info-bar.show { transform: translateX(-50%) translateY(0); }
        .selection-info-bar .count { font-size: 1.5rem; font-weight: 800; }
        .selection-info-bar .actions { display: flex; gap: 12px; }
        .selection-info-bar button { padding: 8px 16px; border-radius: 8px; font-weight: 600; font-size: 0.85rem; transition: all 0.2s ease; border: none; cursor: pointer; }
        .selection-info-bar .btn-complete { background-color: white; color: #059669; }
        .selection-info-bar .btn-complete:hover { background-color: #f0fdfa; transform: scale(1.05); }
        .selection-info-bar .btn-cancel { background-color: rgba(255, 255, 255, 0.2); color: white; }
        .selection-info-bar .btn-cancel:hover { background-color: rgba(255, 255, 255, 0.3); }

        /* Status BM Badge */
        .status-bm-badge { display: inline-flex; align-items: center; gap: 4px; padding: 3px 8px; border-radius: 6px; font-size: 0.7rem; font-weight: 600; margin-left: 6px; }
        .status-bm-delivered { background-color: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .status-bm-delivered svg { width: 12px; height: 12px; }

        /* Pagination Styling */
        .pagination { display: flex; list-style: none; padding: 0; margin: 0; gap: 0.25rem; }
        .pagination li { display: flex; }
        .pagination li a, .pagination li span { display: flex; align-items: center; justify-content: center; min-width: 2rem; height: 2rem; padding: 0 0.5rem; border-radius: 0.5rem; font-weight: 500; font-size: 0.8rem; transition: all 0.2s; }
        .pagination li a { color: #4b5563; background-color: #f9fafb; border: 1px solid #e5e7eb; }
        .pagination li a:hover { color: #10b981; background-color: #f0fdfa; border-color: #d1fae5; z-index: 1; }
        .pagination li.active span { color: white; background-color: #10b981; border: 1px solid #10b981; z-index: 2; }
        .pagination li.disabled span { color: #9ca3af; background-color: #f3f4f6; border: 1px solid #e5e7eb; cursor: not-allowed; }

        /* Edit Modal Input Styling */
        .edit-input { width: 100%; padding: 0.5rem 0.75rem; font-size: 0.875rem; border: 1.5px solid #d1d5db; border-radius: 0.5rem; transition: all 0.2s ease; color: #374151; background-color: #fff; }
        .edit-input:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15); }
        .edit-label { display: block; font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #6b7280; margin-bottom: 0.3rem; }
    </style>
</head>

<body class="h-full bg-pattern font-sans">
    @include('components.sidebar')
    <div class="lg:pl-64 min-h-screen">
        <div class="h-8"></div>
        
        <header class="pt-4 pb-4">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center space-y-4">
                    <div class="inline-flex items-center space-x-2 bg-white/90 backdrop-blur-sm rounded-full px-4 py-2 border border-gray-200 shadow-lg">
                        <div class="w-7 h-7 bg-gradient-to-r from-emerald-600 to-green-600 rounded-full flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                        </div>
                        <span class="text-gray-700 font-semibold text-sm">Ocean Shipments</span>
                    </div>
                    <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight">Ocean Shipments Management</h1>
                    <p class="max-w-2xl mx-auto text-base text-gray-600">View and manage all your ocean shipments and containers in one place</p>
                </div>
            </div>
        </header>
        
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
            <div class="bg-white rounded-2xl border border-gray-200 shadow-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-emerald-600 to-green-600">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <h3 class="text-xl font-bold text-white flex items-center space-x-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                            <span>Ocean Shipments & Containers</span>
                        </h3>
                        
                        <!-- Search Form - Server Side -->
                        <form action="{{ route('ocean-shipments') }}" method="GET" class="flex items-center gap-2 w-full sm:w-auto" id="searchForm">
                            @if(request('status'))
                            <input type="hidden" name="status" value="{{ request('status') }}">
                            @endif
                            <div class="search-container flex-1 sm:w-72">
                                <input 
                                    type="text" 
                                    name="search" 
                                    id="globalSearch" 
                                    class="search-input" 
                                    placeholder="Search all columns..."
                                    value="{{ request('search') }}"
                                    autocomplete="off"
                                >
                                <svg class="search-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                <button type="button" class="search-clear {{ request('search') ? 'show' : '' }}" id="searchClear" title="Clear search">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </div>
                            <button type="submit" class="inline-flex items-center px-4 py-2.5 bg-white hover:bg-gray-50 text-emerald-700 font-semibold text-sm rounded-xl transition-all duration-200 shadow-sm hover:shadow-md flex-shrink-0">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                Search
                            </button>
                        </form>
                    </div>
                </div>
                
                <div class="px-6 py-3 border-b border-gray-200 bg-gray-50">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div class="flex items-center flex-wrap gap-2">
                            <!-- Mark as Completed Button -->
                            <button onclick="showMarkCompletedConfirmation()" class="mark-completed-btn" id="markCompletedBtn" disabled>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Mark as Completed</span>
                                <span class="badge" id="selectedCountBadge">0</span>
                            </button>
                            
                            <!-- Status Filters -->
                            <div class="w-px h-8 bg-gray-300 mx-2"></div>
                            <button onclick="filterByStatus('ALL')" class="status-filter-btn status-all {{ !request('status') || request('status') == 'ALL' ? 'active' : '' }}" id="filter-ALL"><span>All</span><span class="status-badge">{{ $statusCounts['ALL'] ?? 0 }}</span></button>
                            <button onclick="filterByStatus('IN_TRANSIT')" class="status-filter-btn status-in_transit {{ request('status') == 'IN_TRANSIT' ? 'active' : '' }}" id="filter-IN_TRANSIT"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg><span>Active</span><span class="status-badge">{{ $statusCounts['IN_TRANSIT'] ?? 0 }}</span></button>
                            <button onclick="filterByStatus('DELIVERED')" class="status-filter-btn status-delivered {{ request('status') == 'DELIVERED' ? 'active' : '' }}" id="filter-DELIVERED"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg><span>Completed</span><span class="status-badge">{{ $statusCounts['DELIVERED'] ?? 0 }}</span></button>
                            <button onclick="filterByStatus('PLANNED')" class="status-filter-btn status-planned {{ request('status') == 'PLANNED' ? 'active' : '' }}" id="filter-PLANNED"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg><span>Pending</span><span class="status-badge">{{ $statusCounts['PLANNED'] ?? 0 }}</span></button>
                        </div>
                        
                        @if(request('search'))
                        <div class="search-results-info">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                            <span>Searching for: <span class="keyword">"{{ request('search') }}"</span></span>
                            <span class="search-active-tag">
                                {{ $oceanShipments->total() }} results
                                <a href="{{ route('ocean-shipments', request()->except('search', 'page')) }}" class="ml-1 hover:text-red-200">×</a>
                            </span>
                        </div>
                        @endif
                    </div>
                </div>
                
                <div class="table-container" id="tableContainer">
                    <div class="table-loading-overlay" id="tableLoadingOverlay">
                        <div class="text-center">
                            <div class="loading-dots mb-3"><div class="loading-dot"></div><div class="loading-dot"></div><div class="loading-dot"></div></div>
                            <p class="text-emerald-600 font-semibold text-base">Loading shipments...</p>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="compact-table" id="shipmentsTable">
                            <thead>
                                <tr>
                                    @if(session('is_admin') || session('is_contributor'))
                                    <th class="col-checkbox">
                                        <input type="checkbox" class="custom-checkbox" id="selectAll" onchange="toggleSelectAll()" title="Select All">
                                    </th>
                                    @else
                                    <th class="col-checkbox">
                                        <input type="checkbox" class="custom-checkbox cursor-not-allowed" id="selectAll" onchange="toggleSelectAll()" title="Select All" disabled="disabled">
                                    </th>
                                    @endif
                                    <th class="col-booking">Booking Number</th>
                                    <th class="col-tracking-status">Status</th>
                                    <th class="col-date">PO Date</th>
                                    <th class="col-number">PO Number</th>
                                    <th class="col-supplier">Supplier Name</th>
                                    <th class="col-ocean-line">Ocean Line</th>
                                    <th class="col-lot">Lot Month</th>
                                    <th class="col-lot">Lot Intake</th>
                                    <th class="col-grade">Grade</th>
                                    <th class="col-desc">Product Desc</th>
                                    <th class="col-quantity">Quantity</th>
                                    <th class="col-site">Site</th>
                                    <th class="col-etd">Promised ETD</th>
                                    <th class="col-eta">Promised ETA</th>
                                    <th class="col-for">For</th>
                                    <th class="col-atd">ATD</th>
                                    <th class="col-ata">ATA</th>
                                    <th class="col-note">Note</th>
                                    <th class="col-actions bg-gray-100">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="shipmentsTableBody">
                                @if(isset($oceanShipments) && $oceanShipments->count() > 0)
                                    @foreach($oceanShipments as $shipment)
                                    <tr class="table-row" data-booking="{{ $shipment->booking_number }}">
                                        <td class="col-checkbox">
                                            @if(session('is_admin') || session('is_contributor'))
                                            <input type="checkbox" 
                                                class="custom-checkbox shipment-checkbox" 
                                                value="{{ $shipment->booking_number }}" 
                                                onchange="updateSelection()"
                                                {{ $shipment->status_bm === 'Delivered' ? 'disabled' : '' }}>
                                                @else
                                                <input type="checkbox" disabled="disabled" 
                                                class="custom-checkbox shipment-checkbox cursor-not-allowed" 
                                                value="{{ $shipment->booking_number }}" 
                                                onchange="updateSelection()"
                                                {{ $shipment->status_bm === 'Delivered' ? 'disabled' : '' }}>
                                                @endif
                                        </td>
                                        <td class="col-booking">
                                            <div class="flex items-center space-x-2">
                                                <div class="booking-link font-semibold" onclick="goToTracking('{{ $shipment->booking_number }}')">
                                                    <span>{{ $shipment->booking_number ?? 'N/A' }}</span>
                                                </div>
                                                @if($shipment->status_bm === 'Delivered')
                                                <span class="status-bm-badge status-bm-delivered">
                                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                    Completed
                                                </span>
                                                @endif
                                                <div class="flex items-center space-x-1">
                                                    <svg class="w-3.5 h-3.5 dropdown-toggle text-emerald-600 cursor-pointer" fill="none" stroke="currentColor" viewBox="0 0 24 24" onclick="toggleContainerSection('{{ $shipment->booking_number }}')"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                                                    <span id="container-count-{{ $shipment->booking_number }}" class="container-count hidden">0</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="col-tracking-status">
                                            @php
                                                // [ShipsGo] "Completed" di sini = data tracking sudah lengkap: data rute ada di
                                                // API_Route (lihat $routeReadyBookings di controller) DAN rute itu bisa
                                                // dipercaya - hasil backfill ShipsGo (status-nya status ShipsGo yang sudah
                                                // punya rute, bukan NEW/INPROGRESS/UNTRACKED atau vocab SeaRates yang berarti
                                                // baris API_Route-nya masih sisa SeaRates), atau booking SeaRates lama yang
                                                // sudah DELIVERED/DISCHARGED (final). Beda dari badge "Completed" biru-nya
                                                // status_bm di kolom Booking Number (ditandai selesai secara bisnis oleh admin).
                                                $hasRouteData = isset(($routeReadyBookings ?? [])[strtoupper(trim((string) $shipment->booking_number))]);
                                                $isTrackingReady = $hasRouteData && (
                                                    ($shipment->shipsgo_id && \App\Models\MstTracking::hasShipsgoRouteData($shipment->tracking_status))
                                                    || in_array($shipment->tracking_status, \App\Models\MstTracking::DELIVERED_STATUSES, true)
                                                );
                                            @endphp
                                            @if($isTrackingReady)
                                                <span class="inline-flex items-center gap-1 px-2 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-semibold rounded-full whitespace-nowrap">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                    Completed
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 px-2 py-1 bg-amber-100 text-amber-700 text-[10px] font-semibold rounded-full whitespace-nowrap">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                    In Progress
                                                </span>
                                            @endif
                                        </td>
                                        <td class="col-date">{{ $shipment->po_date ? \Carbon\Carbon::parse($shipment->po_date)->format('d M Y') : '-' }}</td>
                                        <td class="col-number">{{ $shipment->po_number ?? '-' }}</td>
                                        <td class="col-supplier" title="{{ $shipment->supplier_name ?? '-' }}">{{ $shipment->supplier_name ?? '-' }}</td>
                                        <td class="col-ocean-line" title="{{ $shipment->ocean_line ?? '-' }}">{{ $shipment->ocean_line ?? '-' }}</td>
                                        <td class="col-lot">{{ $shipment->lot_month ?? '-' }}</td>
                                        <td class="col-lot">{{ $shipment->lot_intake ?? '-' }}</td>
                                        <td class="col-grade">{{ $shipment->grade ?? '-' }}</td>
                                        <td class="col-desc" title="{{ $shipment->product_description ?? '-' }}">{{ $shipment->product_description ?? '-' }}</td>
                                        <td class="col-quantity">{{ $shipment->product_quantity ?? '-' }}</td>
                                        <td class="col-site">{{ $shipment->site ?? '-' }}</td>
                                        <td class="col-etd">{{ $shipment->promised_etd ? \Carbon\Carbon::parse($shipment->promised_etd)->format('d M Y') : '-' }}</td>
                                        <td class="col-eta">{{ $shipment->promised_eta ? \Carbon\Carbon::parse($shipment->promised_eta)->format('d M Y') : '-' }}</td>
                                        <td class="col-for">{{ $shipment->for ?? '-' }}</td>
                                        <td class="col-atd">{{ $shipment->pol_date ? date('d M Y', strtotime($shipment->pol_date)) : '-' }}</td>
                                        <td class="col-ata">{{ $shipment->pod_date ? date('d M Y', strtotime($shipment->pod_date)) : '-' }}</td>
                                        <td class="col-note" title="{{ $shipment->note ?? '-' }}">{{ $shipment->note ?? '-' }}</td>
                                        <td class="col-actions" onclick="event.stopPropagation()">
                                            @if(session('is_admin') || session('is_contributor'))
                                            {{-- Admin/Contributor: Edit + Delete --}}
                                            <div class="flex items-center gap-1">
                                                <button onclick="editShipment('{{ $shipment->booking_number }}')" 
                                                        class="inline-flex items-center px-2 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-md transition-all duration-200 shadow-sm hover:shadow-md">
                                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                    </svg>Edit
                                                </button>
                                                <button onclick="deleteShipment('{{ $shipment->booking_number }}')" 
                                                        class="inline-flex items-center px-2 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded-md transition-all duration-200 shadow-sm hover:shadow-md">
                                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>Delete
                                                </button>
                                            </div>
                                            @else
                                            {{-- Viewer: disabled buttons --}}
                                            <div class="flex items-center gap-1">
                                                <button disabled class="inline-flex items-center px-2 py-1.5 bg-gray-300 text-gray-500 text-xs font-medium rounded-md cursor-not-allowed opacity-50" title="No permission">
                                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>Edit
                                                </button>
                                                <button disabled class="inline-flex items-center px-2 py-1.5 bg-gray-400 text-gray-600 text-xs font-medium rounded-md cursor-not-allowed opacity-50" title="No permission">
                                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>Delete
                                                </button>
                                            </div>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr id="container-section-{{ $shipment->booking_number }}" class="container-section hidden">
                                        <td colspan="20" class="px-0 py-0 bg-gradient-to-r from-emerald-50 to-green-50">
                                            <div class="px-4 py-3">
                                                <div class="flex items-center space-x-2 mb-2">
                                                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                                    <h4 class="text-xs font-semibold text-emerald-800">Containers</h4>
                                                </div>
                                                <div id="container-content-{{ $shipment->booking_number }}" class="container-content"></div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                @else
                                    <tr><td colspan="20" class="px-6 py-10 text-center">
                                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4"><svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg></div>
                                        @if(request('search'))
                                        <h3 class="text-lg font-semibold text-gray-900 mb-1">No Results Found</h3>
                                        <p class="text-gray-500 text-sm mb-4">No shipments match "{{ request('search') }}"</p>
                                        <a href="{{ route('ocean-shipments', request()->except('search', 'page')) }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg transition-colors">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            Clear Search
                                        </a>
                                        @else
                                        <h3 class="text-lg font-semibold text-gray-900 mb-1">No Ocean Shipments Found</h3>
                                        <p class="text-gray-500 text-sm">No shipments are available at the moment.</p>
                                        @endif
                                    </td></tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
                
                @if(isset($oceanShipments) && $oceanShipments->hasPages())
                <div class="p-4 border-t border-gray-200 bg-gray-50" id="paginationSection">
                    <div class="flex flex-col md:flex-row items-center justify-between space-y-3 md:space-y-0">
                        <div class="text-sm text-gray-700">
                            Showing <span class="font-medium text-emerald-600">{{ $oceanShipments->firstItem() ?? 0 }}</span> 
                            to <span class="font-medium text-emerald-600">{{ $oceanShipments->lastItem() ?? 0 }}</span> 
                            of <span class="font-medium text-emerald-600">{{ $oceanShipments->total() }}</span> entries
                            @if(request('search'))
                            <span class="text-gray-500">(filtered)</span>
                            @endif
                        </div>
                        <div class="pagination-container">{{ $oceanShipments->appends(request()->query())->links() }}</div>
                    </div>
                </div>
                @endif
            </div>
        </main>
    </div>

    <!-- ========================================== -->
    <!-- EDIT SHIPMENT MODAL                        -->
    <!-- ========================================== -->
    <div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" style="background: rgba(0,0,0,0.55); backdrop-filter: blur(4px);">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto" style="animation: scaleUp 0.2s ease-out;">

            {{-- Header --}}
            <div class="px-6 py-4 bg-gradient-to-r from-blue-600 to-blue-700 rounded-t-2xl flex items-center justify-between sticky top-0 z-10">
                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-white">Edit Shipment</h3>
                        <p class="text-blue-100 text-xs font-mono" id="editModalBookingLabel">—</p>
                    </div>
                </div>
                <button onclick="closeEditModal()" class="text-white/70 hover:text-white transition-colors p-1.5 rounded-lg hover:bg-white/10">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Form Body --}}
            <div class="px-6 py-5 space-y-4">
                <input type="hidden" id="editBookingNumber">

                {{-- Row 1: PO Date & PO Number --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="edit-label">PO Date</label>
                        <input type="date" id="edit_po_date" class="edit-input">
                    </div>
                    <div>
                        <label class="edit-label">PO Number</label>
                        <input type="text" id="edit_po_number" class="edit-input" placeholder="e.g. PO-2025-001">
                    </div>
                </div>

                {{-- Row 2: Supplier --}}
                <div>
                    <label class="edit-label">Supplier Name</label>
                    <input type="text" id="edit_supplier_name" class="edit-input" placeholder="Supplier Name">
                </div>

                {{-- Row 3: Lot Month, Lot Intake, Grade --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="edit-label">Lot Month</label>
                        <input type="text" id="edit_lot_month" class="edit-input" placeholder="e.g. JAN 2025">
                    </div>
                    <div>
                        <label class="edit-label">Lot Intake</label>
                        <input type="text" id="edit_lot_intake" class="edit-input" placeholder="Lot Intake">
                    </div>
                    <div>
                        <label class="edit-label">Grade</label>
                        <input type="text" id="edit_grade" class="edit-input" placeholder="Grade">
                    </div>
                </div>

                {{-- Row 4: Product Desc & Quantity --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="edit-label">Product Description</label>
                        <input type="text" id="edit_product_description" class="edit-input" placeholder="Product Description">
                    </div>
                    <div>
                        <label class="edit-label">Product Quantity</label>
                        <input type="text" id="edit_product_quantity" class="edit-input" placeholder="e.g. 500 MT">
                    </div>
                </div>

                {{-- Row 5: Site & For --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="edit-label">Site</label>
                        <input type="text" id="edit_site" class="edit-input" placeholder="Site">
                    </div>
                    <div>
                        <label class="edit-label">For</label>
                        <input type="text" id="edit_for" class="edit-input" placeholder="For">
                    </div>
                </div>

                {{-- Row 6: Promised ETD & ETA --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="edit-label">Promised ETD</label>
                        <input type="date" id="edit_promised_etd" class="edit-input">
                    </div>
                    <div>
                        <label class="edit-label">Promised ETA</label>
                        <input type="date" id="edit_promised_eta" class="edit-input">
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 rounded-b-2xl flex items-center justify-end gap-3">
                <button onclick="closeEditModal()" 
                        class="px-5 py-2.5 text-sm font-semibold text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-all">
                    Cancel
                </button>
                <button onclick="saveEdit()" 
                        class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white text-sm font-semibold rounded-xl transition-all shadow-sm hover:shadow-md">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Save Changes
                </button>
            </div>
        </div>
    </div>

    <!-- Selection Info Bar (Floating) -->
    <div class="selection-info-bar" id="selectionInfoBar">
        <div class="count" id="selectionCount">0</div>
        <div class="text-sm">
            <div class="font-bold">Shipments Selected</div>
            <div class="opacity-90">Ready to mark as completed</div>
        </div>
        <div class="actions">
            <button class="btn-complete" onclick="showMarkCompletedConfirmation()">
                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Mark Completed
            </button>
            <button class="btn-cancel" onclick="clearSelection()">
                Cancel
            </button>
        </div>
    </div>

    <script>
        let allShipments = @json($oceanShipments->items() ?? []);
        let containerCache = {};
        let openDropdowns = new Set();
        let selectedBookings = new Set();

        // ============================================
        // INIT
        // ============================================
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('globalSearch');
            const searchClear = document.getElementById('searchClear');

            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    searchClear.classList.toggle('show', this.value.length > 0);
                });

                searchClear.addEventListener('click', function() {
                    searchInput.value = '';
                    searchClear.classList.remove('show');
                    const url = new URL(window.location.href);
                    url.searchParams.delete('search');
                    url.searchParams.delete('page');
                    window.location.href = url.toString();
                });

                document.addEventListener('keydown', function(e) {
                    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                        e.preventDefault();
                        searchInput.focus();
                        searchInput.select();
                    }
                    if (e.key === 'Escape' && document.activeElement === searchInput) {
                        searchInput.value = '';
                        searchClear.classList.remove('show');
                        searchInput.blur();
                    }
                });
            }

            // Load container counts
            if (allShipments && allShipments.length > 0) {
                allShipments.forEach(function(shipment) {
                    if (shipment.booking_number) {
                        loadContainerCount(shipment.booking_number);
                    }
                });
            }

            // Close edit modal on backdrop click
            document.getElementById('editModal').addEventListener('click', function(e) {
                if (e.target === this) closeEditModal();
            });

            setTimeout(function() { showNotification('Ocean Shipments loaded successfully', 'success'); }, 500);
        });

        // ============================================
        // EDIT SHIPMENT
        // ============================================
        function editShipment(bookingNumber) {
            const shipment = allShipments.find(s => String(s.booking_number) === String(bookingNumber));

            document.getElementById('editBookingNumber').value = bookingNumber;
            document.getElementById('editModalBookingLabel').textContent = bookingNumber;

            // Helper: format any date string/value to YYYY-MM-DD for input[type=date]
            function toInputDate(val) {
                if (!val) return '';
                try {
                    return new Date(val).toISOString().substring(0, 10);
                } catch(e) {
                    return String(val).substring(0, 10);
                }
            }

            if (shipment) {
                document.getElementById('edit_po_date').value             = toInputDate(shipment.po_date);
                document.getElementById('edit_po_number').value           = shipment.po_number || '';
                document.getElementById('edit_supplier_name').value       = shipment.supplier_name || '';
                document.getElementById('edit_lot_month').value           = shipment.lot_month || '';
                document.getElementById('edit_lot_intake').value          = shipment.lot_intake || '';
                document.getElementById('edit_grade').value               = shipment.grade || '';
                document.getElementById('edit_product_description').value = shipment.product_description || '';
                document.getElementById('edit_product_quantity').value    = shipment.product_quantity || '';
                document.getElementById('edit_site').value                = shipment.site || '';
                document.getElementById('edit_for').value                 = shipment.for || '';
                document.getElementById('edit_promised_etd').value        = toInputDate(shipment.promised_etd);
                document.getElementById('edit_promised_eta').value        = toInputDate(shipment.promised_eta);
            } else {
                // Clear form if shipment not found in current page data
                ['edit_po_date','edit_po_number','edit_supplier_name','edit_lot_month',
                 'edit_lot_intake','edit_grade','edit_product_description','edit_product_quantity',
                 'edit_site','edit_for','edit_promised_etd','edit_promised_eta'].forEach(id => {
                    document.getElementById(id).value = '';
                });
            }

            const modal = document.getElementById('editModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEditModal() {
            const modal = document.getElementById('editModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        async function saveEdit() {
            const bookingNumber = document.getElementById('editBookingNumber').value;
            if (!bookingNumber) return;

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            const payload = {
                po_date:             document.getElementById('edit_po_date').value             || null,
                po_number:           document.getElementById('edit_po_number').value           || null,
                supplier_name:       document.getElementById('edit_supplier_name').value       || null,
                lot_month:           document.getElementById('edit_lot_month').value           || null,
                lot_intake:          document.getElementById('edit_lot_intake').value          || null,
                grade:               document.getElementById('edit_grade').value               || null,
                product_description: document.getElementById('edit_product_description').value || null,
                product_quantity:    document.getElementById('edit_product_quantity').value    || null,
                site:                document.getElementById('edit_site').value                || null,
                for:                 document.getElementById('edit_for').value                 || null,
                promised_etd:        document.getElementById('edit_promised_etd').value        || null,
                promised_eta:        document.getElementById('edit_promised_eta').value        || null,
            };

            // Show loading
            Swal.fire({
                title: 'Saving...',
                html: 'Updating shipment data, please wait...',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => Swal.showLoading()
            });

            try {
                const response = await fetch('/ocean-shipments/' + encodeURIComponent(bookingNumber), {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                const data = await response.json();

                if (data.status === 'success') {
                    closeEditModal();
                    Swal.fire({
                        icon: 'success',
                        title: 'Updated!',
                        html: `<p class="text-gray-700">${data.message}</p>`,
                        confirmButtonColor: '#2563eb',
                        timer: 2500,
                        timerProgressBar: true
                    }).then(() => window.location.reload());
                } else {
                    throw new Error(data.message || 'Failed to update shipment');
                }
            } catch (error) {
                console.error('Edit error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Update Failed',
                    text: error.message || 'An error occurred while updating the shipment.',
                    confirmButtonColor: '#2563eb'
                });
            }
        }

        // ============================================
        // SELECTION MANAGEMENT
        // ============================================
        function toggleSelectAll() {
            const selectAll = document.getElementById('selectAll');
            const checkboxes = document.querySelectorAll('.shipment-checkbox:not(:disabled)');
            checkboxes.forEach(checkbox => {
                checkbox.checked = selectAll.checked;
                const row = checkbox.closest('tr');
                if (selectAll.checked) { selectedBookings.add(checkbox.value); row.classList.add('selected'); }
                else { selectedBookings.delete(checkbox.value); row.classList.remove('selected'); }
            });
            updateSelection();
        }

        function updateSelection() {
            const checkboxes = document.querySelectorAll('.shipment-checkbox:checked:not(:disabled)');
            const selectAll = document.getElementById('selectAll');
            const allCheckboxes = document.querySelectorAll('.shipment-checkbox:not(:disabled)');
            selectedBookings.clear();
            checkboxes.forEach(checkbox => {
                selectedBookings.add(checkbox.value);
                checkbox.closest('tr').classList.add('selected');
            });
            document.querySelectorAll('.shipment-checkbox:not(:checked)').forEach(checkbox => {
                checkbox.closest('tr').classList.remove('selected');
            });
            selectAll.checked = allCheckboxes.length > 0 && checkboxes.length === allCheckboxes.length;
            selectAll.indeterminate = checkboxes.length > 0 && checkboxes.length < allCheckboxes.length;
            const count = selectedBookings.size;
            document.getElementById('selectedCountBadge').textContent = count;
            document.getElementById('selectionCount').textContent = count;
            document.getElementById('markCompletedBtn').disabled = count === 0;
            document.getElementById('selectionInfoBar').classList.toggle('show', count > 0);
        }

        function clearSelection() {
            document.querySelectorAll('.shipment-checkbox').forEach(checkbox => {
                checkbox.checked = false;
                checkbox.closest('tr').classList.remove('selected');
            });
            const selectAll = document.getElementById('selectAll');
            selectAll.checked = false;
            selectAll.indeterminate = false;
            selectedBookings.clear();
            updateSelection();
        }

        function showMarkCompletedConfirmation() {
            if (selectedBookings.size === 0) { showNotification('Please select at least one shipment', 'warning'); return; }
            const bookingList = Array.from(selectedBookings).join(', ');
            Swal.fire({
                title: 'Mark as Completed?',
                html: `<div class="text-left"><p class="mb-3 text-gray-700">You are about to mark <strong class="text-emerald-600">${selectedBookings.size} shipment(s)</strong> as completed:</p><div class="bg-gray-50 border border-gray-200 rounded-lg p-3 mb-4 max-h-40 overflow-y-auto"><p class="text-sm font-mono text-gray-600">${bookingList}</p></div><div class="bg-emerald-50 border-l-4 border-emerald-500 p-3 rounded"><p class="text-sm text-emerald-700 mb-2"><strong>This action will:</strong></p><ul class="text-sm text-emerald-600 ml-4 list-disc space-y-1"><li>Update status_BM to "Delivered"</li><li>Log this action for audit purposes</li></ul></div></div>`,
                icon: 'question', showCancelButton: true, confirmButtonColor: '#10b981', cancelButtonColor: '#6b7280',
                confirmButtonText: '<svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Yes, Mark as Completed',
                cancelButtonText: 'Cancel', reverseButtons: true, focusCancel: true,
                customClass: { popup: 'rounded-2xl shadow-2xl', confirmButton: 'rounded-xl font-bold px-6 py-3', cancelButton: 'rounded-xl font-bold px-6 py-3' }
            }).then((result) => { if (result.isConfirmed) { markAsCompleted(); } });
        }

        async function markAsCompleted() {
            Swal.fire({ title: 'Processing...', html: 'Marking shipments as completed, please wait...', allowOutsideClick: false, allowEscapeKey: false, didOpen: () => Swal.showLoading() });
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            try {
                const response = await fetch('/ocean-shipments/mark-completed', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                    body: JSON.stringify({ booking_numbers: Array.from(selectedBookings) })
                });
                const data = await response.json();
                if (data.status === 'success' || data.status === 'partial') {
                    Swal.fire({ icon: 'success', title: 'Success!', html: `<p class="text-gray-700">${data.message}</p>`, confirmButtonColor: '#10b981', timer: 3000, timerProgressBar: true }).then(() => window.location.reload());
                } else { throw new Error(data.message || 'Failed'); }
            } catch (error) {
                Swal.fire({ icon: 'error', title: 'Error', text: error.message || 'An error occurred', confirmButtonColor: '#10b981' });
            }
        }

        // ============================================
        // CONTAINERS
        // ============================================
        function goToTracking(bookingNumber) {
            if (!bookingNumber) return;
            showNotification('Redirecting to tracking for ' + bookingNumber + '...', 'info');
            window.location.href = '{{ route("dashboard-db") }}?bl_number=' + encodeURIComponent(bookingNumber);
        }

        function toggleContainerSection(bookingNumber) {
            const containerSection = document.getElementById('container-section-' + bookingNumber);
            const toggle = document.querySelector('[onclick="toggleContainerSection(\'' + bookingNumber + '\')"]');
            if (containerSection.classList.contains('hidden')) {
                closeAllContainerSections();
                containerSection.classList.remove('hidden');
                containerSection.classList.add('show');
                toggle.classList.add('active');
                openDropdowns.add(bookingNumber);
                if (!containerCache[bookingNumber]) { loadContainerDataInline(bookingNumber); }
            } else {
                containerSection.classList.add('hidden');
                containerSection.classList.remove('show');
                toggle.classList.remove('active');
                openDropdowns.delete(bookingNumber);
            }
        }

        function filterByStatus(status) {
            showTableLoading();
            const url = new URL(window.location.href);
            if (status === 'ALL') { url.searchParams.delete('status'); } else { url.searchParams.set('status', status); }
            url.searchParams.delete('page');
            window.location.href = url.toString();
        }

        function showTableLoading() {
            const overlay = document.getElementById('tableLoadingOverlay');
            const container = document.getElementById('tableContainer');
            if (overlay && container) { overlay.classList.add('active'); container.classList.add('loading'); }
        }

        function closeAllContainerSections() {
            openDropdowns.forEach(bookingNumber => {
                const containerSection = document.getElementById('container-section-' + bookingNumber);
                const toggle = document.querySelector('[onclick="toggleContainerSection(\'' + bookingNumber + '\')"]');
                if (containerSection) { containerSection.classList.add('hidden'); containerSection.classList.remove('show'); }
                if (toggle) { toggle.classList.remove('active'); }
            });
            openDropdowns.clear();
        }

        async function loadContainerDataInline(bookingNumber) {
            const containerContent = document.getElementById('container-content-' + bookingNumber);
            const countBadge = document.getElementById('container-count-' + bookingNumber);
            containerContent.innerHTML = '<div class="container-loading"><div class="loading-spinner"></div><span class="ml-2 text-gray-600 text-sm">Loading containers...</span></div>';
            try {
                const response = await fetch('/api/containers/' + encodeURIComponent(bookingNumber), {
                    method: 'GET',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
                });
                if (!response.ok) throw new Error('Failed to fetch container data');
                const data = await response.json();
                containerCache[bookingNumber] = data.containers || [];
                if (containerCache[bookingNumber].length > 0) { countBadge.textContent = containerCache[bookingNumber].length; countBadge.classList.remove('hidden'); }
                renderContainerGrid(bookingNumber, containerCache[bookingNumber]);
            } catch (error) {
                containerContent.innerHTML = '<div class="text-center py-6"><p class="text-gray-500 text-sm">Failed to load container data</p></div>';
            }
        }

        function renderContainerGrid(bookingNumber, containers) {
            const containerContent = document.getElementById('container-content-' + bookingNumber);
            if (!containers || containers.length === 0) {
                containerContent.innerHTML = '<div class="text-center py-6"><p class="text-gray-500 text-xs">No containers found</p></div>';
                return;
            }
            let html = '<div class="container-grid">';
            containers.forEach(container => {
                const statusClass = getContainerStatusClass(container.status);
                html += `<div class="container-card"><div class="flex items-center justify-between mb-2"><span class="font-bold text-gray-900 text-sm">${container.number || 'N/A'}</span><span class="container-status ${statusClass}">${container.status || 'Unknown'}</span></div><div class="space-y-1 text-xs text-gray-600"><div class="flex justify-between"><span>Type:</span><span class="font-medium">${container.size_type || 'N/A'}</span></div><div class="flex justify-between"><span>ISO Code:</span><span class="font-medium">${container.iso_code || 'N/A'}</span></div></div></div>`;
            });
            html += '</div>';
            containerContent.innerHTML = html;
        }

        function getContainerStatusClass(status) {
            const s = (status || '').toLowerCase();
            if (s.includes('delivered')) return 'status-delivered';
            if (s.includes('transit') || s.includes('transport')) return 'status-in-transit';
            if (s.includes('pending') || s.includes('waiting')) return 'status-pending';
            return 'status-active';
        }

        async function loadContainerCount(bookingNumber) {
            try {
                const response = await fetch('/api/containers/' + encodeURIComponent(bookingNumber) + '/count', {
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
                });
                if (response.ok) {
                    const data = await response.json();
                    const countBadge = document.getElementById('container-count-' + bookingNumber);
                    if (countBadge && data.count > 0) { countBadge.textContent = data.count; countBadge.classList.remove('hidden'); }
                }
            } catch (error) {}
        }

        // ============================================
        // DELETE
        // ============================================
        function deleteShipment(bookingNumber) {
            Swal.fire({
                title: 'Delete Shipment?',
                html: `<div class="text-left"><p class="mb-2">Are you sure you want to delete shipment:</p><p class="font-bold text-emerald-600 mb-3">${bookingNumber}</p><div class="bg-red-50 border-l-4 border-red-500 p-3 rounded"><p class="text-sm text-red-700"><strong>Warning:</strong> This will permanently delete all related data.</p><p class="text-sm text-red-700 mt-2 font-semibold">This action cannot be undone!</p></div></div>`,
                icon: 'warning', showCancelButton: true, confirmButtonColor: '#dc2626', cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, Delete It', cancelButtonText: 'Cancel', reverseButtons: true, focusCancel: true
            }).then(function(result) {
                if (result.isConfirmed) {
                    Swal.fire({ title: 'Deleting...', html: 'Please wait...', allowOutsideClick: false, allowEscapeKey: false, didOpen: function() { Swal.showLoading(); } });
                    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    fetch('/ocean-shipments/' + bookingNumber, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json', 'Content-Type': 'application/json' } })
                    .then(r => r.json())
                    .then(function(data) {
                        if (data.status === 'success') {
                            Swal.fire({ icon: 'success', title: 'Deleted!', text: data.message || 'Shipment deleted.', confirmButtonColor: '#059669', timer: 3000, timerProgressBar: true }).then(() => window.location.reload());
                        } else { throw new Error(data.message || 'Failed'); }
                    })
                    .catch(function(error) { Swal.fire({ icon: 'error', title: 'Delete Failed', text: error.message, confirmButtonColor: '#059669' }); });
                }
            });
        }

        // ============================================
        // NOTIFICATIONS & KEYBOARD
        // ============================================
        function showNotification(message, type) {
            type = type || 'info';
            const colors = { success: 'from-emerald-500 to-green-600', error: 'from-red-500 to-red-600', info: 'from-gray-500 to-gray-600', warning: 'from-yellow-500 to-orange-600' };
            const notification = document.createElement('div');
            notification.className = `fixed top-6 right-6 z-50 p-3 rounded-xl text-white font-medium shadow-lg transform translate-x-full transition-transform duration-300 bg-gradient-to-r ${colors[type]}`;
            notification.innerHTML = `<div class="flex items-center space-x-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg><span class="text-sm">${message}</span></div>`;
            document.body.appendChild(notification);
            setTimeout(() => notification.classList.remove('translate-x-full'), 100);
            setTimeout(() => { notification.classList.add('translate-x-full'); setTimeout(() => { if (document.body.contains(notification)) document.body.removeChild(notification); }, 300); }, 3000);
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeAllContainerSections();
                closeEditModal();
                if (selectedBookings.size > 0) clearSelection();
            }
        });

        document.addEventListener('click', function(event) {
            if (!event.target.closest('.container-section') && !event.target.closest('[onclick*="toggleContainerSection"]')) {
                closeAllContainerSections();
            }
        });
    </script>
</body>
</html>