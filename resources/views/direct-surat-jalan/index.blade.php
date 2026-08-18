<!DOCTYPE html>
<html lang="en" class="h-full">
 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Order BukitMega | Road Shipments</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
 
        /* ── Tab bar ── */
        .tab-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 20px;
            border-radius: 10px;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
            outline: none;
        }
        .tab-btn.active-tab-blue {
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            color: #fff;
            box-shadow: 0 4px 14px rgba(79,70,229,0.35);
        }
        .tab-btn.inactive-tab {
            background: #f1f5f9;
            color: #64748b;
        }
        .tab-btn.inactive-tab:hover { background: #e2e8f0; color: #334155; }
        .tab-btn.active-tab-emerald {
            background: linear-gradient(135deg, #059669, #10b981);
            color: #fff;
            box-shadow: 0 4px 14px rgba(16,185,129,0.35);
        }
 
        /* ── Table ── */
        .compact-table { width: 100%; border-collapse: separate; border-spacing: 0; font-size: 0.75rem; }
        .compact-table th {
            padding: 0.65rem 0.6rem;
            text-align: left;
            font-size: 0.68rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #6b7280;
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
            white-space: nowrap;
        }
        .compact-table td {
            padding: 0.55rem 0.6rem;
            border-bottom: 1px solid #f3f4f6;
            color: #374151;
            white-space: nowrap;
        }
        .compact-table tbody tr:hover { background: rgba(59,130,246,0.03); }

        /* ── Sortable header ── */
        .compact-table th.sortable {
            cursor: pointer;
            user-select: none;
            transition: color 0.15s, background 0.15s;
        }
        .compact-table th.sortable:hover { color: #374151; background: #f3f4f6; }
        .th-inner { display: inline-flex; align-items: center; gap: 4px; }
        .sort-icon { display: inline-flex; flex-direction: column; width: 9px; flex-shrink: 0; }
        .sort-icon svg { display: block; width: 9px; height: 6px; }
        .sort-icon .arrow-up { color: #cbd5e1; margin-bottom: 1px; }
        .sort-icon .arrow-down { color: #cbd5e1; }
        .sort-icon.sort-asc .arrow-up { color: #4f46e5; }
        .sort-icon.sort-desc .arrow-down { color: #4f46e5; }
        table[data-accent="emerald"] .sort-icon.sort-asc .arrow-up,
        table[data-accent="emerald"] .sort-icon.sort-desc .arrow-down { color: #059669; }
 
        /* ── Client-side Pagination ── */
        .cs-pagination { display: flex; list-style: none; padding: 0; margin: 0; gap: 0.25rem; flex-wrap: wrap; }
        .cs-pagination li { display: flex; }
        .cs-pagination li button {
            display: flex; align-items: center; justify-content: center;
            min-width: 2rem; height: 2rem; padding: 0 0.5rem;
            border-radius: 0.5rem; font-weight: 500; font-size: 0.78rem;
            transition: all 0.2s; cursor: pointer; border: 1px solid #e5e7eb;
            background: #f9fafb; color: #4b5563;
        }
        .cs-pagination li button:hover:not(:disabled) { color: #2563eb; background: #eff6ff; border-color: #bfdbfe; }
        .cs-pagination li button.active { color: #fff; background: #2563eb; border-color: #2563eb; cursor: default; }
        .cs-pagination li button:disabled { color: #9ca3af; background: #f3f4f6; border-color: #e5e7eb; cursor: not-allowed; }
 
        /* emerald variant for completed tab */
        .cs-pagination.emerald li button.active { background: #059669; border-color: #059669; }
        .cs-pagination.emerald li button:hover:not(:disabled):not(.active) { color: #059669; background: #ecfdf5; border-color: #a7f3d0; }
 
        /* ── Empty state ── */
        .empty-state { padding: 4rem 1.5rem; text-align: center; }
 
        /* ── Search bar ── */
        .search-input {
            width: 100%; max-width: 320px;
            padding: 0.45rem 0.85rem 0.45rem 2.2rem;
            border: 1px solid #e5e7eb; border-radius: 0.6rem;
            font-size: 0.8rem; outline: none; transition: border-color 0.2s, box-shadow 0.2s;
            background: #fff;
        }
        .search-input:focus { border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99,102,241,0.12); }
        .search-wrap { position: relative; display: inline-flex; align-items: center; }
        .search-wrap svg { position: absolute; left: 0.55rem; pointer-events: none; color: #9ca3af; }
    </style>
</head>
 
<body class="h-full bg-gray-50">
    @include('components.sidebar')
    <div class="lg:pl-64 min-h-screen">
        <div class="h-1"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
 
            {{-- ── Header ── --}}
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
                <div>
                    <div class="flex items-center space-x-2 mb-1">
                        <a href="{{ route('road-shipments') }}"
                           class="text-gray-400 hover:text-gray-600 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>
                        <h1 class="text-2xl font-bold text-gray-900">Delivery Order BukitMega</h1>
                    </div>
                    <p class="text-gray-500 text-sm mt-0.5" id="headerSubtitle">
                        @if($tab === 'active')
                            DO data sourced directly from BukitMega system — QR codes are automatically available
                        @else
                            Completed deliveries with photo proof and GPS location
                        @endif
                    </p>
                </div>
            </div>
 
            {{-- ── TAB SWITCHER ── --}}
            <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                <div class="flex items-center gap-2 p-1.5 bg-white border border-gray-200 rounded-xl shadow-sm w-fit">
                    <a href="{{ route('dsj.index', ['tab' => 'active']) }}"
                       class="tab-btn {{ $tab === 'active' ? 'active-tab-blue' : 'inactive-tab' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                        </svg>
                        Active DOs
                        <span class="inline-flex items-center justify-center w-5 h-5 {{ $tab === 'active' ? 'bg-white/25 text-white' : 'bg-blue-100 text-blue-700' }} text-[10px] font-bold rounded-full" id="badgeActive">
                            {{ $tab === 'active' ? $totalActive : '' }}
                        </span>
                    </a>
                    <a href="{{ route('dsj.index', ['tab' => 'completed']) }}"
                       class="tab-btn {{ $tab === 'completed' ? 'active-tab-emerald' : 'inactive-tab' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Completed
                        <span class="inline-flex items-center justify-center w-5 h-5 {{ $tab === 'completed' ? 'bg-white/25 text-white' : 'bg-emerald-100 text-emerald-700' }} text-[10px] font-bold rounded-full" id="badgeCompleted">
                            {{ $tab === 'completed' ? $totalCompleted : '' }}
                        </span>
                    </a>
                </div>

                <a href="{{ route('dsj.export', ['tab' => $tab]) }}"
                   class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-lg shadow-sm hover:shadow transition-all duration-300 flex items-center text-sm font-semibold">
                    <svg class="h-4 w-4 mr-1.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                    Export Excel
                </a>
            </div>

            {{-- ════════════════════════════════════════════
                  TAB: ACTIVE
             ════════════════════════════════════════════ --}}
            @if($tab === 'active')
            <div class="bg-white rounded-2xl border border-gray-200 shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-600 to-indigo-600 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <h3 class="text-base font-bold text-white flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        Delivery Order List
                        <span class="ml-1 text-xs font-medium bg-white/20 text-white px-2 py-0.5 rounded-full" id="activeRecordCount">
                            {{ $totalActive }} records
                        </span>
                    </h3>
                    <div class="flex items-center gap-2">
                        <!-- Refresh Button -->
                        <button type="button" onclick="refreshTab('active')" title="Refresh data"
                                class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-white/15 hover:bg-white/25 text-white transition-colors flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                        </button>
                        <!-- Search Bar -->
                        <div class="search-wrap">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <input type="text" id="searchActive" class="search-input" placeholder="Search SJ, SO Number..." oninput="handleSearch('active')">
                        </div>
                    </div>
                </div>
 
                <div class="overflow-x-auto">
                    <table class="compact-table" data-accent="blue">
                        <thead>
                            <tr id="activeHeaderRow">
                                <th class="sortable" data-tab="active" data-key="DELIVERYNO">SJ Number</th>
                                <th class="sortable" data-tab="active" data-key="DELIVERYDATE">Delivery Date</th>
                                <th class="sortable" data-tab="active" data-key="SONO">SO Number</th>
                                <th class="sortable" data-tab="active" data-key="CUSTOMER">Customer</th>
                                <th class="sortable" data-tab="active" data-key="SALES">Sales</th>
                                <th class="sortable" data-tab="active" data-key="ITEM" style="min-width:140px">Product</th>
                                <th class="sortable" data-tab="active" data-key="QTY">Qty</th>
                                <th class="sortable" data-tab="active" data-key="SHIPSITE">Shipsite</th>
                                <th class="sortable" data-tab="active" data-key="ANGKUTAN">Carrier</th>
                                <th class="sortable" data-tab="active" data-key="WAREHOUSE">Warehouse</th>
                                <th class="sortable" data-tab="active" data-key="LICENSE_PLATE">Vehicle</th>
                                <th class="sortable" data-tab="active" data-key="DRIVER">Driver</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="activeTableBody">
                            {{-- Diisi oleh JavaScript --}}
                        </tbody>
                    </table>
                </div>
 
                <div id="activeEmpty" class="hidden px-6 py-10 text-center text-gray-400 text-sm">
                    <svg class="w-10 h-10 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <p class="font-medium">No records match your search.</p>
                </div>
 
                {{-- Client-side pagination --}}
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex flex-col sm:flex-row items-center justify-between gap-3" id="activePaginationWrapper">
                    <p class="text-sm text-gray-600" id="activePageInfo"></p>
                    <ul class="cs-pagination" id="activePagination"></ul>
                </div>
            </div>
            @endif
 
            {{-- ════════════════════════════════════════════
                  TAB: COMPLETED
             ════════════════════════════════════════════ --}}
            @if($tab === 'completed')
            <div class="bg-white rounded-2xl border border-gray-200 shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-emerald-600 to-green-500 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <h3 class="text-base font-bold text-white flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Completed Deliveries
                        <span class="ml-1 text-xs font-medium bg-white/20 text-white px-2 py-0.5 rounded-full" id="completedRecordCount">
                            {{ $totalCompleted }} records
                        </span>
                    </h3>
                    <div class="flex items-center gap-2">
                        <!-- Refresh Button -->
                        <button type="button" onclick="refreshTab('completed')" title="Refresh data"
                                class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-white/15 hover:bg-white/25 text-white transition-colors flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                        </button>
                        {{-- Search bar --}}
                        <div class="search-wrap">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <input type="text" id="searchCompleted" class="search-input" placeholder="Search SJ, customer, driver…" oninput="handleSearch('completed')">
                        </div>
                    </div>
                </div>
 
                <div class="overflow-x-auto">
                    <table class="compact-table" data-accent="emerald">
                        <thead>
                            <tr id="completedHeaderRow">
                                <th class="sortable" data-tab="completed" data-key="delivery_no">SJ Number</th>
                                <th class="sortable" data-tab="completed" data-key="DELIVERYDATE">Delivery Date</th>
                                <th class="sortable" data-tab="completed" data-key="SONO">SO Number</th>
                                <th class="sortable" data-tab="completed" data-key="CUSTOMER">Customer</th>
                                <th class="sortable" data-tab="completed" data-key="SHIPSITE">Shipsite</th>
                                <th class="sortable" data-tab="completed" data-key="SALES">Sales</th>
                                <th class="sortable" data-tab="completed" data-key="ITEM" style="min-width:140px">Product</th>
                                <th class="sortable" data-tab="completed" data-key="QTY">Qty</th>
                                <th class="sortable" data-tab="completed" data-key="LICENSE_PLATE">Vehicle</th>
                                <th class="sortable" data-tab="completed" data-key="DRIVER">Driver</th>
                                <th class="sortable" data-tab="completed" data-key="ANGKUTAN">Carrier</th>
                                <th class="sortable" data-tab="completed" data-key="ADMINWRH">Warehouse</th>
                                <th class="sortable" data-tab="completed" data-key="lokasi_nama" style="min-width:160px">Location</th>
                                <th class="sortable" data-tab="completed" data-key="uploaded_at">Received Date</th>
                                <th>Photo</th>
                            </tr>
                        </thead>
                        <tbody id="completedTableBody">
                            {{-- Diisi oleh JavaScript --}}
                        </tbody>
                    </table>
                </div>
 
                <div id="completedEmpty" class="hidden px-6 py-10 text-center text-gray-400 text-sm">
                    <svg class="w-10 h-10 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="font-medium">No completed deliveries yet.</p>
                </div>
 
                {{-- Client-side pagination --}}
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex flex-col sm:flex-row items-center justify-between gap-3" id="completedPaginationWrapper">
                    <p class="text-sm text-gray-600" id="completedPageInfo"></p>
                    <ul class="cs-pagination emerald" id="completedPagination"></ul>
                </div>
            </div>
            @endif
 
        </div>
    </div>
 
    {{-- ─────────────────────────────────────────────────────────
          Inject semua data dari PHP ke JavaScript
          Data sudah diformat di controller, tinggal di-embed
     ───────────────────────────────────────────────────────── --}}
    @if($tab === 'active')
    <script>
        // Seluruh data active tab (sudah di-format di controller)
        window.__ACTIVE_DATA__ = @json($allActiveData);
    </script>
    @endif
    @if($tab === 'completed')
    <script>
        // Seluruh data completed tab (sudah di-format di controller)
        window.__COMPLETED_DATA__ = @json($allCompletedData);
    </script>
    @endif
 
    {{-- ═══════════════════════════════════════════════════════
          CORE CLIENT-SIDE ENGINE
     ═══════════════════════════════════════════════════════ --}}
    <script>
    (function () {
        'use strict';
 
        const PER_PAGE     = 20;
        const CACHE_KEY_A  = 'dsj_active_data_v1';
        const CACHE_KEY_C  = 'dsj_completed_data_v1';
        const CACHE_TTL    = 5 * 60 * 1000; // 5 menit (ms)
 
        /* ─── State ─── */
        const state = {
            active:    { data: [], filtered: [], page: 1, sortKey: null, sortDir: 'asc' },
            completed: { data: [], filtered: [], page: 1, sortKey: null, sortDir: 'asc' },
        };

        /* ─── Bulan (untuk parsing tanggal hasil format d M Y) ─── */
        const MONTHS = { Jan:0, Feb:1, Mar:2, Apr:3, Mei:4, May:4, Jun:5, Jul:6, Agu:7, Aug:7, Sep:8, Okt:9, Oct:9, Nov:10, Des:11, Dec:11 };

        function parseDMY(str) {
            const m = String(str).match(/^(\d{1,2})\s+([A-Za-z]{3})\s+(\d{4})(?:[\s|]+(\d{1,2}):(\d{2}))?/);
            if (!m) return null;
            const mon = MONTHS[m[2]];
            if (mon === undefined) return null;
            const day  = parseInt(m[1], 10);
            const year = parseInt(m[3], 10);
            const hour = m[4] ? parseInt(m[4], 10) : 0;
            const min  = m[5] ? parseInt(m[5], 10) : 0;
            return new Date(year, mon, day, hour, min).getTime();
        }

        /* ─── Ambil nilai yang bisa dibandingkan dari sebuah cell, sesuai tipenya ─── */
        function getSortValue(item, key) {
            const raw = item[key];
            if (typeof raw === 'boolean') return raw ? 1 : 0;
            if (raw === null || raw === undefined || raw === '') return null; // kosong selalu di bawah

            const asDate = parseDMY(raw);
            if (asDate !== null) return asDate;

            const cleaned = String(raw).replace(/,/g, '').trim();
            if (cleaned !== '' && !isNaN(cleaned)) return parseFloat(cleaned);

            return String(raw).toLowerCase();
        }

        function compareValues(a, b, dir) {
            if (a === null && b === null) return 0;
            if (a === null) return 1;  // null selalu di akhir, apapun arah sort-nya
            if (b === null) return -1;
            if (a < b) return dir === 'asc' ? -1 : 1;
            if (a > b) return dir === 'asc' ? 1 : -1;
            return 0;
        }

        /* ─── Terapkan sort aktif ke data yang sudah difilter ─── */
        function applySort(tab) {
            const s = state[tab];
            if (!s.sortKey) return;
            s.filtered.sort((a, b) => compareValues(getSortValue(a, s.sortKey), getSortValue(b, s.sortKey), s.sortDir));
        }

        /* ─── Klik header → toggle asc/desc ─── */
        window.sortColumn = function (tab, key) {
            const s = state[tab];
            if (s.sortKey === key) {
                s.sortDir = s.sortDir === 'asc' ? 'desc' : 'asc';
            } else {
                s.sortKey = key;
                s.sortDir = 'asc';
            }
            s.page = 1;
            applySort(tab);
            renderPage(tab);
            updateSortIcons(tab);
        };

        /* ─── Update tampilan icon sort (panah mana yang aktif) ─── */
        function updateSortIcons(tab) {
            const s = state[tab];
            document.querySelectorAll(`th.sortable[data-tab="${tab}"] .sort-icon`).forEach(icon => {
                icon.classList.remove('sort-asc', 'sort-desc');
                const th = icon.closest('th');
                if (th && th.getAttribute('data-key') === s.sortKey) {
                    icon.classList.add(s.sortDir === 'asc' ? 'sort-asc' : 'sort-desc');
                }
            });
        }

        /* ─── Pasang icon + click handler di semua header yang sortable ─── */
        function initSortableHeaders() {
            document.querySelectorAll('th.sortable').forEach(th => {
                if (th.dataset.sortInit) return; // sudah dipasang, skip
                th.dataset.sortInit = '1';

                const tab   = th.getAttribute('data-tab');
                const key   = th.getAttribute('data-key');
                const label = th.textContent.trim();

                th.innerHTML = `<span class="th-inner">${label}<span class="sort-icon">
                    <svg class="arrow-up" viewBox="0 0 10 6" fill="currentColor"><path d="M5 0l5 6H0z"/></svg>
                    <svg class="arrow-down" viewBox="0 0 10 6" fill="currentColor"><path d="M5 6L0 0h10z"/></svg>
                </span></span>`;

                th.addEventListener('click', () => sortColumn(tab, key));
            });
        }
 
        /* ─── sessionStorage helpers ─── */
        function saveCache(key, data) {
            try {
                sessionStorage.setItem(key, JSON.stringify({ ts: Date.now(), data }));
            } catch (e) { /* storage full – skip */ }
        }
 
        function loadCache(key) {
            try {
                const raw = sessionStorage.getItem(key);
                if (!raw) return null;
                const obj = JSON.parse(raw);
                if (Date.now() - obj.ts > CACHE_TTL) { sessionStorage.removeItem(key); return null; }
                return obj.data;
            } catch (e) { return null; }
        }
 
        /* ─── HTML Builders ─── */
 
        function buildActiveRow(item) {
            const statusBadge = item.is_used
                ? `<span class="inline-flex items-center gap-1 px-2 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-semibold rounded-full">
                       <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Delivered</span>`
                : `<span class="inline-flex items-center gap-1 px-2 py-1 bg-amber-100 text-amber-700 text-[10px] font-semibold rounded-full">
                       <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>Pending</span>`;
 
            const locationCell = item.lokasi_nama
                ? `<a href="https://maps.google.com/?q=${item.latitude},${item.longitude}" target="_blank"
                       class="flex items-start gap-1 hover:text-emerald-600 transition-colors" title="${esc(item.lokasi_nama)}">
                       <svg class="w-3.5 h-3.5 text-emerald-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                       </svg>
                       <span class="truncate text-[10px] max-w-[130px] block">${esc(item.lokasi_nama)}</span>
                   </a>`
                : `<span class="text-gray-300">—</span>`;
 
            // QR button: disable jika sudah used
            let qrBtn = '';
            if (item.sj_id) {
                qrBtn = item.is_used
                    ? `<span class="inline-flex items-center px-2 py-1.5 bg-gray-200 text-gray-400 text-[10px] font-medium rounded-md cursor-not-allowed select-none" title="QR already used">
                           <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>QR</span>`
                    : `<a href="${esc(item.qr_url)}"
                           class="inline-flex items-center px-2 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-[10px] font-medium rounded-md transition-all whitespace-nowrap">
                           <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>QR</a>`;
            }
 
            const fotoBtn = item.foto_url
                ? `<a href="${esc(item.foto_url)}" target="_blank"
                       class="inline-flex items-center px-2 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-[10px] font-medium rounded-md transition-all">
                       <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                       </svg>Photo</a>`
                : '';
 
            return `<tr class="border-b border-gray-100 hover:bg-blue-50/30 transition-colors">
                <td class="font-bold text-gray-900">${esc(item.DELIVERYNO) || '—'}</td>
                <td class="text-gray-600">${esc(item.DELIVERYDATE) || '—'}</td>
                <td class="text-gray-600">${esc(item.SONO) || '—'}</td>
                <td class="max-w-[270px]"><span class="block truncate" title="${esc(item.CUSTOMER)}">${esc(item.CUSTOMER) || '—'}</span></td>
                <td class="text-gray-600">${esc(item.SALES) || '—'}</td>
                <td class="max-w-[200px]"><span class="block truncate text-gray-600" title="${esc(item.ITEM)}">${esc(item.ITEM) || '—'}</span></td>
                <td class="text-gray-700 font-semibold">${esc(item.QTY) || '—'}</td>
                <td class="text-gray-700">${esc(item.SHIPSITE) || '—'}</td>
                <td class="text-gray-700">${esc(item.ANGKUTAN) || '—'}</td>
                <td class="text-gray-700">${esc(item.WAREHOUSE) || '—'}</td>
                <td class="font-mono text-gray-700">${esc(item.LICENSE_PLATE) || '—'}</td>
                <td class="text-gray-700">${esc(item.DRIVER) || '—'}</td>
                <td><div class="flex items-center gap-1 flex-wrap">${qrBtn}${fotoBtn}</div></td>
            </tr>`;
        }
 
        function buildCompletedRow(item) {
            const parts       = (item.uploaded_at || '').split('|');
            const dateStr     = parts[0] || '—';
            const timeStr     = parts[1] ? parts[1] + ' WIB' : '';
 
            const locationCell = item.lokasi_nama
                ? `<a href="https://maps.google.com/?q=${item.latitude},${item.longitude}" target="_blank"
                       class="flex items-start gap-1 hover:text-emerald-600 transition-colors group" title="${esc(item.lokasi_nama)}">
                       <svg class="w-3.5 h-3.5 text-emerald-500 flex-shrink-0 mt-0.5 group-hover:text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                       </svg>
                       <span class="truncate text-[10px] max-w-[140px] block">${esc(item.lokasi_nama)}</span>
                   </a>`
                : `<span class="text-gray-300">—</span>`;
 
            const deliveredAt = item.uploaded_at
                ? `<div class="flex flex-col">
                       <span class="text-[10px] font-semibold text-emerald-700">${dateStr}</span>
                       <span class="text-[10px] text-gray-400">${timeStr}</span>
                   </div>`
                : `<span class="text-gray-300 text-[10px]">—</span>`;
 
            const fotoBtn = item.foto_url
                ? `<a href="${esc(item.foto_url)}" target="_blank"
                       class="inline-flex items-center px-2 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-[10px] font-medium rounded-md transition-all">
                       <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                       </svg>Photo</a>`
                : `<span class="text-gray-300 text-[10px]">—</span>`;
 
            return `<tr class="border-b border-gray-100 hover:bg-emerald-50/30 transition-colors">
                <td class="font-bold text-gray-900">${esc(item.delivery_no) || '—'}</td>
                <td class="text-gray-600">${esc(item.DELIVERYDATE) || '—'}</td>
                <td class="text-gray-600">${esc(item.SONO) || '—'}</td>
                <td class="max-w-[180px]"><span class="block truncate" title="${esc(item.CUSTOMER)}">${esc(item.CUSTOMER) || '—'}</span></td>
                <td class="text-gray-700">${esc(item.SHIPSITE) || '—'}</td>
                <td class="text-gray-600">${esc(item.SALES) || '—'}</td>
                <td class="max-w-[140px]"><span class="block truncate text-gray-600" title="${esc(item.ITEM)}">${esc(item.ITEM) || '—'}</span></td>
                <td class="text-gray-700 font-semibold">${esc(item.QTY) || '—'}</td>
                <td class="font-mono text-gray-700">${esc(item.LICENSE_PLATE) || '—'}</td>
                <td class="text-gray-700">${esc(item.DRIVER) || '—'}</td>
                <td class="text-gray-700">${esc(item.ANGKUTAN) || '—'}</td>
                <td class="text-gray-700">${esc(item.ADMINWRH) || '—'}</td>
                <td class="max-w-[160px]">${locationCell}</td>
                <td>${deliveredAt}</td>
                <td>${fotoBtn}</td>
            </tr>`;
        }
 
        /* ─── Render halaman tertentu ─── */
        function renderPage(tab) {
            const s        = state[tab];
            const total    = s.filtered.length;
            const lastPage = Math.ceil(total / PER_PAGE) || 1;
            if (s.page > lastPage) s.page = lastPage;
            if (s.page < 1)        s.page = 1;
 
            const start = (s.page - 1) * PER_PAGE;
            const slice = s.filtered.slice(start, start + PER_PAGE);
 
            if (tab === 'active') {
                const tbody = document.getElementById('activeTableBody');
                const empty = document.getElementById('activeEmpty');
                if (total === 0) {
                    tbody.innerHTML = '';
                    empty.classList.remove('hidden');
                } else {
                    empty.classList.add('hidden');
                    tbody.innerHTML = slice.map(buildActiveRow).join('');
                }
                document.getElementById('activePageInfo').innerHTML =
                    total === 0 ? '' :
                    `Showing <span class="font-semibold text-blue-600">${start + 1}</span>–<span class="font-semibold text-blue-600">${Math.min(start + PER_PAGE, total)}</span> of <span class="font-semibold text-blue-600">${total}</span> records`;
                buildPagination('active', lastPage);
            } else {
                const tbody = document.getElementById('completedTableBody');
                const empty = document.getElementById('completedEmpty');
                if (total === 0) {
                    tbody.innerHTML = '';
                    empty.classList.remove('hidden');
                } else {
                    empty.classList.add('hidden');
                    tbody.innerHTML = slice.map(buildCompletedRow).join('');
                }
                document.getElementById('completedPageInfo').innerHTML =
                    total === 0 ? '' :
                    `Showing <span class="font-semibold text-emerald-600">${start + 1}</span>–<span class="font-semibold text-emerald-600">${Math.min(start + PER_PAGE, total)}</span> of <span class="font-semibold text-emerald-600">${total}</span> records`;
                buildPagination('completed', lastPage);
            }
        }
 
        /* ─── Build pagination buttons ─── */
        function buildPagination(tab, lastPage) {
            const s    = state[tab];
            const ulId = tab === 'active' ? 'activePagination' : 'completedPagination';
            const ul   = document.getElementById(ulId);
            if (!ul) return;
            if (lastPage <= 1) { ul.innerHTML = ''; return; }
 
            let html = '';
 
            // Prev
            html += `<li><button ${s.page === 1 ? 'disabled' : ''} onclick="goPage('${tab}', ${s.page - 1})">‹</button></li>`;
 
            // Page numbers with ellipsis
            const pages = pagesRange(s.page, lastPage);
            pages.forEach(p => {
                if (p === '…') {
                    html += `<li><button disabled>…</button></li>`;
                } else {
                    html += `<li><button class="${p === s.page ? 'active' : ''}" onclick="goPage('${tab}', ${p})">${p}</button></li>`;
                }
            });
 
            // Next
            html += `<li><button ${s.page === lastPage ? 'disabled' : ''} onclick="goPage('${tab}', ${s.page + 1})">›</button></li>`;
 
            ul.innerHTML = html;
        }
 
        function pagesRange(current, last) {
            // Always show: first, last, current ± 2 → with ellipsis
            const show = new Set([1, last, current, current - 1, current + 1, current - 2, current + 2].filter(p => p >= 1 && p <= last));
            const sorted = [...show].sort((a, b) => a - b);
            const result = [];
            let prev = 0;
            sorted.forEach(p => {
                if (prev && p - prev > 1) result.push('…');
                result.push(p);
                prev = p;
            });
            return result;
        }
 
        /* ─── Search handler ─── */
        window.handleSearch = function (tab) {
            const inputId = tab === 'active' ? 'searchActive' : 'searchCompleted';
            const q       = (document.getElementById(inputId)?.value || '').toLowerCase().trim();
            const s       = state[tab];
            s.filtered    = q ? s.data.filter(r => r.search.includes(q)) : s.data.slice();
            s.page        = 1;
            applySort(tab);
            renderPage(tab);

            if(q && s.filtered.length === 1) {
                setTimeout(function() {
                    const tbody = tab === 'active'
                    ? document.getElementById('activeTableBody')
                    : document.getElementById('completedTableBody');
                    const row = tbody?.querySelectorAll('tr');
                    if(row) {
                        row.scrollIntoView({ behavior: 'smooth', block: 'center'});
                        row.style.transition = 'background-color 0.3s';
                        row.style.backgroundColor = tab === 'active' ? '#dbeafe' : '#d1fae5';
                        setTimeout(function() { row.style.backgroundColor = ''; }, 1500);
                    }
                }, 50)
            }
        };
 
        /* ─── Refresh tab (clear cache + reload dari server) ─── */
        window.refreshTab = function (tab) {
            const cacheKey = tab === 'active' ? CACHE_KEY_A : CACHE_KEY_C;
            try { sessionStorage.removeItem(cacheKey); } catch (e) { /* ignore */ }

            showLoading(
                tab === 'active' ? 'Refreshing Active DOs...' : 'Refreshing Completed...',
                'Fetching latest data from BukitMega system...'
            );
            setTimeout(function () {
                window.location.href = "{{ route('dsj.index') }}?tab=" + tab;
            }, 100);
        };

        /* ─── Go to page ─── */
        window.goPage = function (tab, page) {
            state[tab].page = page;
            renderPage(tab);
            // Scroll tabel ke atas
            const el = tab === 'active'
                ? document.getElementById('activeTableBody')
                : document.getElementById('completedTableBody');
            if (el) el.closest('.overflow-x-auto')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        };
 
        /* ─── Escape HTML ─── */
        function esc(str) {
            if (str === null || str === undefined) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }
 
        /* ─── Init ─── */
        document.addEventListener('DOMContentLoaded', function () {

            initSortableHeaders();

            /* ── ACTIVE TAB ── */
            if (typeof window.__ACTIVE_DATA__ !== 'undefined') {
                // Data baru dari server → simpan ke cache
                state.active.data     = window.__ACTIVE_DATA__;
                state.active.filtered = window.__ACTIVE_DATA__.slice();
                saveCache(CACHE_KEY_A, window.__ACTIVE_DATA__);
                renderPage('active');
            }
 
            /* ── COMPLETED TAB ── */
            if (typeof window.__COMPLETED_DATA__ !== 'undefined') {
                state.completed.data     = window.__COMPLETED_DATA__;
                state.completed.filtered = window.__COMPLETED_DATA__.slice();
                saveCache(CACHE_KEY_C, window.__COMPLETED_DATA__);
                renderPage('completed');
            }
 
            /* ── Tab click: jika tab lain sudah ada di cache, navigasi tanpa delay besar ── */
            document.querySelectorAll('.tab-btn').forEach(function (btn) {
                btn.addEventListener('click', function (e) {
                    if (btn.classList.contains('active-tab-blue') || btn.classList.contains('active-tab-emerald')) {
                        return; // sudah di tab ini
                    }
                    const href        = btn.getAttribute('href');
                    const isCompleted = href.includes('completed');
 
                    e.preventDefault();
 
                    // Selalu tampilkan loading overlay setiap pindah tab, konsisten baik ada cache maupun tidak
                    showLoading(
                        isCompleted ? 'Loading Completed...' : 'Loading Active DOs...',
                        isCompleted ? 'Fetching completed delivery data...' : 'Fetching DO data from BukitMega system...'
                    );
                    setTimeout(function () { window.location.href = href; }, 100);
                });
            });
        });
 
    })();
    </script>
 
    {{-- Loading Overlay --}}
    <div id="loadingOverlay" class="fixed inset-0 z-50 hidden items-center justify-center"
         style="background: rgba(0,0,0,0.45); backdrop-filter: blur(4px);">
        <div class="bg-white rounded-2xl shadow-2xl px-10 py-8 flex flex-col items-center gap-4 max-w-xs w-full mx-4">
            <div class="relative w-16 h-16">
                <div class="absolute inset-0 rounded-full border-4 border-indigo-100"></div>
                <div class="absolute inset-0 rounded-full border-4 border-transparent border-t-indigo-600 animate-spin" id="spinnerRing"></div>
                <div class="absolute inset-0 flex items-center justify-center">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
            </div>
            <div class="text-center">
                <p class="text-gray-900 font-bold text-base" id="loadingTitle">Loading Data...</p>
                <p class="text-gray-500 text-sm mt-1" id="loadingSubtitle">Please wait...</p>
            </div>
            <div class="flex gap-1.5">
                <div class="w-2 h-2 rounded-full bg-indigo-600 animate-bounce" style="animation-delay: 0s"></div>
                <div class="w-2 h-2 rounded-full bg-indigo-600 animate-bounce" style="animation-delay: 0.15s"></div>
                <div class="w-2 h-2 rounded-full bg-indigo-600 animate-bounce" style="animation-delay: 0.3s"></div>
            </div>
        </div>
    </div>
 
    <script>
        function showLoading(title, subtitle) {
            document.getElementById('loadingTitle').textContent    = title    || 'Loading Data...';
            document.getElementById('loadingSubtitle').textContent = subtitle || 'Please wait...';
            const overlay = document.getElementById('loadingOverlay');
            overlay.classList.remove('hidden');
            overlay.classList.add('flex');
        }
    </script>
</body>
</html>