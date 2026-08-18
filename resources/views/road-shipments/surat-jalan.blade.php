<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Letter | Road Shipments</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .edit-input {
            width: 100%;
            padding: .5rem .75rem;
            font-size: .875rem;
            border: 1.5px solid #d1d5db;
            border-radius: .5rem;
            transition: all .2s;
        }

        .edit-input:focus {
            outline: none;
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, .15);
        }

        .edit-label {
            display: block;
            font-size: .7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: #6b7280;
            margin-bottom: .3rem;
        }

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
            box-shadow: 0 4px 14px rgba(79, 70, 229, 0.35);
        }

        .tab-btn.inactive-tab {
            background: #f1f5f9;
            color: #64748b;
        }

        .tab-btn.inactive-tab:hover {
            background: #e2e8f0;
            color: #334155;
        }

        .tab-btn.active-tab-emerald {
            background: linear-gradient(135deg, #059669, #10b981);
            color: #fff;
            box-shadow: 0 4px 14px rgba(16, 185, 129, 0.35);
        }

        /* ── Table ── */
        .compact-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 0.75rem;
        }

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

        .compact-table tbody tr:hover {
            background: rgba(59, 130, 246, 0.03);
        }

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
        .cs-pagination {
            display: flex;
            list-style: none;
            padding: 0;
            margin: 0;
            gap: 0.25rem;
            flex-wrap: wrap;
        }

        .cs-pagination li {
            display: flex;
        }

        .cs-pagination li button {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 2rem;
            height: 2rem;
            padding: 0 0.5rem;
            border-radius: 0.5rem;
            font-weight: 500;
            font-size: 0.78rem;
            transition: all 0.2s;
            cursor: pointer;
            border: 1px solid #e5e7eb;
            background: #f9fafb;
            color: #4b5563;
        }

        .cs-pagination li button:hover:not(:disabled) {
            color: #2563eb;
            background: #eff6ff;
            border-color: #bfdbfe;
        }

        .cs-pagination li button.active {
            color: #fff;
            background: #2563eb;
            border-color: #2563eb;
            cursor: default;
        }

        .cs-pagination li button:disabled {
            color: #9ca3af;
            background: #f3f4f6;
            border-color: #e5e7eb;
            cursor: not-allowed;
        }

        .cs-pagination.emerald li button.active {
            background: #059669;
            border-color: #059669;
        }

        .cs-pagination.emerald li button:hover:not(:disabled):not(.active) {
            color: #059669;
            background: #ecfdf5;
            border-color: #a7f3d0;
        }

        /* ── Search bar ── */
        .search-input {
            width: 100%;
            max-width: 320px;
            padding: 0.45rem 0.85rem 0.45rem 2.2rem;
            border: 1px solid #e5e7eb;
            border-radius: 0.6rem;
            font-size: 0.8rem;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            background: #fff;
        }

        .search-input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12);
        }

        .search-wrap {
            position: relative;
            display: inline-flex;
            align-items: center;
        }

        .search-wrap svg {
            position: absolute;
            left: 0.55rem;
            pointer-events: none;
            color: #9ca3af;
        }
    </style>
</head>

<body class="h-full bg-gray-50">
    @include('components.sidebar')
    <div class="lg:pl-64 min-h-screen">
        <div class="h-20"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

            {{-- ── Header ── --}}
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
                <div>
                    <div class="flex items-center space-x-2 mb-1">
                        <a href="{{ route('road-shipments') }}" class="text-gray-400 hover:text-gray-600 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </a>
                        <h1 class="text-2xl font-bold text-gray-900">Direct Delivery Order</h1>
                    </div>
                    <p class="text-gray-500 text-sm mt-0.5">Create and manage Direct Delivery Order, generate QR Codes for drivers</p>
                </div>
                <button onclick="document.getElementById('createModal').classList.remove('hidden'); document.getElementById('createModal').classList.add('flex');"
                    class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white font-semibold text-sm rounded-xl shadow transition-all hover:-translate-y-0.5">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Create Direct Delivery Order
                </button>
            </div>

            @if(session('success'))
            <div class="mb-4 p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-700 text-sm font-medium">
                {!! session('success') !!}
            </div>
            @endif

            {{-- ── TAB SWITCHER ── --}}
            <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                <div class="flex items-center gap-2 p-1.5 bg-white border border-gray-200 rounded-xl shadow-sm w-fit">
                    <a href="{{ route('road-shipments.surat-jalan.index', ['tab' => 'active']) }}"
                        class="tab-btn {{ $tab === 'active' ? 'active-tab-blue' : 'inactive-tab' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                        </svg>
                        Active DOs
                        <span class="inline-flex items-center justify-center w-5 h-5 {{ $tab === 'active' ? 'bg-white/25 text-white' : 'bg-blue-100 text-blue-700' }} text-[10px] font-bold rounded-full" id="badgeActive">
                            {{ $tab === 'active' ? $totalActive : '' }}
                        </span>
                    </a>
                    <a href="{{ route('road-shipments.surat-jalan.index', ['tab' => 'completed']) }}"
                        class="tab-btn {{ $tab === 'completed' ? 'active-tab-emerald' : 'inactive-tab' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Completed
                        <span class="inline-flex items-center justify-center w-5 h-5 {{ $tab === 'completed' ? 'bg-white/25 text-white' : 'bg-emerald-100 text-emerald-700' }} text-[10px] font-bold rounded-full" id="badgeCompleted">
                            {{ $tab === 'completed' ? $totalCompleted : '' }}
                        </span>
                    </a>
                </div>

                <a href="{{ route('road-shipments.surat-jalan.export', ['tab' => $tab]) }}"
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
                                d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        Direct Delivery Order List
                        <span class="ml-1 text-xs font-medium bg-white/20 text-white px-2 py-0.5 rounded-full" id="activeRecordCount">
                            {{ $totalActive }} records
                        </span>
                    </h3>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="refreshTab('active')" title="Refresh data"
                            class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-white/15 hover:bg-white/25 text-white transition-colors flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                        </button>
                        <div class="search-wrap">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <input type="text" id="searchActive" class="search-input" placeholder="Search SJ, PO, Sales,  product, qty..." oninput="handleSearch('active')">
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="compact-table" data-accent="blue">
                        <thead>
                            <tr>
                                <th class="sortable" data-tab="active" data-key="delivery_date">Delivery Date</th>
                                <th class="sortable" data-tab="active" data-key="po_number">PO/SO Number</th>
                                <th class="sortable" data-tab="active" data-key="sales">Sales</th>
                                <th class="sortable" data-tab="active" data-key="product">Product</th>
                                <th class="sortable" data-tab="active" data-key="qty">Qty (MT)</th>
                                <th class="sortable" data-tab="active" data-key="pt_tujuan" style="min-width:150px">Customer</th>
                                <th class="sortable" data-tab="active" data-key="address">Address</th>
                                <th class="sortable" data-tab="active" data-key="pengirim">Sender</th>
                                <th class="sortable" data-tab="active" data-key="site">Site</th>
                                <th>Status</th>
                                <th class="sortable" data-tab="active" data-key="lokasi_nama" style="min-width:140px">Location</th>
                                <th class="sortable" data-tab="active" data-key="created_at">Created Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="activeTableBody"></tbody>
                    </table>
                </div>

                <div id="activeEmpty" class="hidden px-6 py-10 text-center text-gray-400 text-sm">
                    <svg class="w-10 h-10 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <p class="font-medium">No records match your search.</p>
                </div>

                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex flex-col sm:flex-row items-center justify-between gap-3">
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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Completed Deliveries
                        <span class="ml-1 text-xs font-medium bg-white/20 text-white px-2 py-0.5 rounded-full" id="completedRecordCount">
                            {{ $totalCompleted }} records
                        </span>
                    </h3>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="refreshTab('completed')" title="Refresh data"
                            class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-white/15 hover:bg-white/25 text-white transition-colors flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                        </button>
                        <div class="search-wrap">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <input type="text" id="searchCompleted" class="search-input" placeholder="Search SJ, PO, Sales, product, Qty..." oninput="handleSearch('completed')">
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="compact-table" data-accent="emerald">
                        <thead>
                            <tr>
                                <th class="sortable" data-tab="completed" data-key="delivery_date">Delivery Date</th>
                                <th class="sortable" data-tab="completed" data-key="po_number">PO/SO Number</th>
                                <th class="sortable" data-tab="completed" data-key="sales">Sales</th>
                                <th class="sortable" data-tab="completed" data-key="product">Product</th>
                                <th class="sortable" data-tab="completed" data-key="qty">Qty (MT)</th>
                                <th class="sortable" data-tab="completed" data-key="pt_tujuan" style="min-width:150px">Customer</th>
                                <th class="sortable" data-tab="completed" data-key="address">Address</th>
                                <th class="sortable" data-tab="completed" data-key="pengirim">Sender</th>
                                <th class="sortable" data-tab="completed" data-key="site">Site</th>
                                <th class="sortable" data-tab="completed" data-key="lokasi_nama" style="min-width:160px">Location</th>
                                <th class="sortable" data-tab="completed" data-key="uploaded_at">Received Date</th>
                                <th>Photo</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="completedTableBody"></tbody>
                    </table>
                </div>

                <div id="completedEmpty" class="hidden px-6 py-10 text-center text-gray-400 text-sm">
                    <svg class="w-10 h-10 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="font-medium">No completed deliveries yet.</p>
                </div>

                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p class="text-sm text-gray-600" id="completedPageInfo"></p>
                    <ul class="cs-pagination emerald" id="completedPagination"></ul>
                </div>
            </div>
            @endif

        </div>
    </div>

    <!-- Create Modal -->
    <div id="createModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" style="background:rgba(0,0,0,.55);backdrop-filter:blur(4px);">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md">
            <div class="px-6 py-4 bg-gradient-to-r from-emerald-600 to-green-600 rounded-t-2xl flex items-center justify-between">
                <h3 class="text-base font-bold text-white">Create Delivery Order</h3>
                <button onclick="document.getElementById('createModal').classList.add('hidden'); document.getElementById('createModal').classList.remove('flex');" class="text-white/70 hover:text-white p-1.5 rounded-lg hover:bg-white/10">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <form action="{{ route('road-shipments.surat-jalan.store') }}" method="POST">
                @csrf
                <div class="px-6 py-5 space-y-4">
                    <div>
                        <label class="edit-label">Delivery Date *</label>
                        <input type="date" name="delivery_date" class="edit-input" required>
                    </div>
                    <div>
                        <label class="edit-label">PO/SO Number *</label>
                        <input type="text" name="po/so_number" class="edit-input" placeholder="Full PO/SO Number" required>
                    </div>
                    <div>
                        <label class="edit-label">Pengirim *</label>
                        <select name="pengirim" class="edit-input" required>
                            <option value="">-- Pilih Pengirim --</option>
                            <option value="BM">BM</option>
                            <option value="LCTN">LCTN</option>
                            <option value="LCI">LCI</option>
                            <option value="PCMKI">PCMKI</option>
                            <option value="CTN">CTN</option>
                            <option value="GCM">GCM</option>
                        </select>
                    </div>
                    <div>
                        <label class="edit-label">Site *</label>
                        <select name="site" class="edit-input" required>
                            <option value="">-- Pilih Site --</option>
                            <option value="Jakarta">Jakarta</option>
                            <option value="Bandung">Bandung</option>
                            <option value="Semarang">Semarang</option>
                            <option value="Solo">Solo</option>
                            <option value="Surabaya">Surabaya</option>
                            <option value="Medan">Medan</option>
                        </select>
                    </div>
                    <div>
                        <label class="edit-label">Sales *</label>
                        <input type="text" name="sales" class="edit-input" placeholder="Sales name" required>
                    </div>
                    <div>
                        <label class="edit-label">Product *</label>
                        <input type="text" name="product" class="edit-input" placeholder="Full product" required>
                    </div>
                    <div>
                        <label class="edit-label">Qty (MT) *</label>
                        <input type="text" name="qty" class="edit-input" placeholder="24.00" required>
                    </div>
                    <div>
                        <label class="edit-label">Customer *</label>
                        <input type="text" name="pt_tujuan" class="edit-input" placeholder="Destination company name" required>
                    </div>
                    <div>
                        <label class="edit-label">Address *</label>
                        <input type="text" name="address" class="edit-input" placeholder="Cideng,Jakarta Pusat" required>
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 rounded-b-2xl flex justify-end gap-3">
                    <button type="button" onclick="document.getElementById('createModal').classList.add('hidden'); document.getElementById('createModal').classList.remove('flex');"
                        class="px-5 py-2.5 text-sm font-semibold text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-emerald-600 to-green-600 text-white text-sm font-semibold rounded-xl shadow hover:from-emerald-700 hover:to-green-700 transition-all">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                        </svg>Generate QR
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Inject data --}}
    @if($tab === 'active')
    <script>
        window.__ACTIVE_DATA__ = @json($allActiveData);
    </script>
    @endif
    @if($tab === 'completed')
    <script>
        window.__COMPLETED_DATA__ = @json($allCompletedData);
    </script>
    @endif

    <script>
        (function() {
            'use strict';

            const PER_PAGE = 20;
            const state = {
                active: {
                    data: [],
                    filtered: [],
                    page: 1,
                    sortKey: null,
                    sortDir: 'asc'
                },
                completed: {
                    data: [],
                    filtered: [],
                    page: 1,
                    sortKey: null,
                    sortDir: 'asc'
                },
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
                if (a === null) return 1;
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

            /* ─── Update tampilan icon sort ─── */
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
                    if (th.dataset.sortInit) return;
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

            function esc(str) {
                if (str === null || str === undefined) return '';
                return String(str)
                    .replace(/&/g, '&amp;').replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;');
            }

            function buildActiveRow(item) {
                const locationCell = item.lokasi_nama ?
                    `<a href="https://maps.google.com/?q=${item.latitude},${item.longitude}" target="_blank"
                       class="flex items-start gap-1 hover:text-emerald-600 transition-colors" title="${esc(item.lokasi_nama)}">
                       <svg class="w-3.5 h-3.5 text-emerald-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                       </svg>
                       <span class="truncate text-[10px] max-w-[130px] block">${esc(item.lokasi_nama)}</span>
                   </a>` :
                    `<span class="text-gray-300">—</span>`;

                return `<tr class="border-b border-gray-100 hover:bg-blue-50/30 transition-colors">
                <td class="text-gray-600">${esc(item.delivery_date) || '—'}</td>
                <td class="text-gray-600">${esc(item.po_number) || '—'}</td>
                <td class="text-gray-600">${esc(item.sales) || '—'}</td>
                <td class="text-gray-700">${esc(item.product) || '—'}</td>
                <td class="font-mono text-gray-700">${esc(item.qty) || '—'}</td>
                <td class="max-w-[200px]"><span class="block truncate" title="${esc(item.pt_tujuan)}">${esc(item.pt_tujuan) || '—'}</span></td>
                <td class="font-bold text-gray-900">${esc(item.address) || '—'}</td>
                <td class="text-gray-700">${esc(item.pengirim) || '—'}</td>
                <td class="text-gray-700">${esc(item.site) || '—'}</td>
                <td><span class="inline-flex items-center gap-1 px-2 py-1 bg-amber-100 text-amber-700 text-[10px] font-semibold rounded-full">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>Pending</span></td>
                <td class="max-w-[150px]">${locationCell}</td>
                <td class="text-gray-500 text-[10px]">${item.created_at || '—'}</td>
                <td>
                    <div class="flex items-center gap-1">
                        <a href="${esc(item.qr_url)}"
                           class="inline-flex items-center px-2 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-[10px] font-medium rounded-md transition-all whitespace-nowrap">
                           <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>QR</a>
                        <button onclick="deleteSJ(${item.id})"
                            class="inline-flex items-center px-2 py-1.5 bg-red-600 hover:bg-red-700 text-white text-[10px] font-medium rounded-md transition-all">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </td>
            </tr>`;
            }

            function buildCompletedRow(item) {
                const parts = (item.uploaded_at || '').split('|');
                const dateStr = parts[0] || '—';
                const timeStr = parts[1] ? parts[1] + ' WIB' : '';

                const locationCell = item.lokasi_nama ?
                    `<a href="https://maps.google.com/?q=${item.latitude},${item.longitude}" target="_blank"
                       class="flex items-start gap-1 hover:text-emerald-600 transition-colors group" title="${esc(item.lokasi_nama)}">
                       <svg class="w-3.5 h-3.5 text-emerald-500 flex-shrink-0 mt-0.5 group-hover:text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                       </svg>
                       <span class="truncate text-[10px] max-w-[140px] block">${esc(item.lokasi_nama)}</span>
                   </a>` :
                    `<span class="text-gray-300">—</span>`;

                const deliveredAt = item.uploaded_at ?
                    `<div class="flex flex-col">
                       <span class="text-[10px] font-semibold text-emerald-700">${dateStr}</span>
                       <span class="text-[10px] text-gray-400">${timeStr}</span>
                   </div>` :
                    `<span class="text-gray-300 text-[10px]">—</span>`;

                const fotoBtn = item.foto_url ?
                    `<a href="${esc(item.foto_url)}" target="_blank"
                       class="inline-flex items-center px-2 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-[10px] font-medium rounded-md transition-all">
                       <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                       </svg>Photo</a>` :
                    `<span class="text-gray-300 text-[10px]">—</span>`;

                return `<tr class="border-b border-gray-100 hover:bg-emerald-50/30 transition-colors">
                <td class="text-gray-600">${esc(item.delivery_date) || '—'}</td>
                <td class="text-gray-600">${esc(item.po_number) || '—'}</td>
                <td class="text-gray-600">${esc(item.sales) || '—'}</td>
                <td class="text-gray-700">${esc(item.product) || '—'}</td>
                <td class="font-mono text-gray-700">${esc(item.qty) || '—'}</td>
                <td class="max-w-[180px]"><span class="block truncate" title="${esc(item.pt_tujuan)}">${esc(item.pt_tujuan) || '—'}</span></td>
                <td class="font-bold text-gray-900">${esc(item.address) || '—'}</td>
                <td class="text-gray-700">${esc(item.pengirim) || '—'}</td>
                <td class="text-gray-700">${esc(item.site) || '—'}</td>
                <td class="max-w-[160px]">${locationCell}</td>
                <td>${deliveredAt}</td>
                <td>${fotoBtn}</td>
                <td>
                    <button onclick="deleteSJ(${item.id})"
                        class="inline-flex items-center px-2 py-1.5 bg-red-600 hover:bg-red-700 text-white text-[10px] font-medium rounded-md transition-all">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </td>
            </tr>`;
            }

            function renderPage(tab) {
                const s = state[tab];
                const total = s.filtered.length;
                const lastPage = Math.ceil(total / PER_PAGE) || 1;
                if (s.page > lastPage) s.page = lastPage;
                if (s.page < 1) s.page = 1;

                const start = (s.page - 1) * PER_PAGE;
                const slice = s.filtered.slice(start, start + PER_PAGE);

                if (tab === 'active') {
                    const tbody = document.getElementById('activeTableBody');
                    const empty = document.getElementById('activeEmpty');
                    if (!tbody) return;
                    if (total === 0) {
                        tbody.innerHTML = '';
                        empty.classList.remove('hidden');
                    } else {
                        empty.classList.add('hidden');
                        tbody.innerHTML = slice.map(buildActiveRow).join('');
                    }
                    document.getElementById('activePageInfo').innerHTML = total === 0 ? '' :
                        `Showing <span class="font-semibold text-blue-600">${start + 1}</span>–<span class="font-semibold text-blue-600">${Math.min(start + PER_PAGE, total)}</span> of <span class="font-semibold text-blue-600">${total}</span> records`;
                    buildPagination('active', lastPage);
                } else {
                    const tbody = document.getElementById('completedTableBody');
                    const empty = document.getElementById('completedEmpty');
                    if (!tbody) return;
                    if (total === 0) {
                        tbody.innerHTML = '';
                        empty.classList.remove('hidden');
                    } else {
                        empty.classList.add('hidden');
                        tbody.innerHTML = slice.map(buildCompletedRow).join('');
                    }
                    document.getElementById('completedPageInfo').innerHTML = total === 0 ? '' :
                        `Showing <span class="font-semibold text-emerald-600">${start + 1}</span>–<span class="font-semibold text-emerald-600">${Math.min(start + PER_PAGE, total)}</span> of <span class="font-semibold text-emerald-600">${total}</span> records`;
                    buildPagination('completed', lastPage);
                }
            }

            function buildPagination(tab, lastPage) {
                const s = state[tab];
                const ulId = tab === 'active' ? 'activePagination' : 'completedPagination';
                const ul = document.getElementById(ulId);
                if (!ul) return;
                if (lastPage <= 1) {
                    ul.innerHTML = '';
                    return;
                }

                let html = `<li><button ${s.page === 1 ? 'disabled' : ''} onclick="goPage('${tab}', ${s.page - 1})">‹</button></li>`;
                pagesRange(s.page, lastPage).forEach(p => {
                    html += p === '…' ?
                        `<li><button disabled>…</button></li>` :
                        `<li><button class="${p === s.page ? 'active' : ''}" onclick="goPage('${tab}', ${p})">${p}</button></li>`;
                });
                html += `<li><button ${s.page === lastPage ? 'disabled' : ''} onclick="goPage('${tab}', ${s.page + 1})">›</button></li>`;
                ul.innerHTML = html;
            }

            function pagesRange(current, last) {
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

            window.handleSearch = function(tab) {
                const inputId = tab === 'active' ? 'searchActive' : 'searchCompleted';
                const q = (document.getElementById(inputId)?.value || '').toLowerCase().trim();
                const s = state[tab];
                s.filtered = q ? s.data.filter(r => r.search.includes(q)) : s.data.slice();
                s.page = 1;
                applySort(tab);
                renderPage(tab);
            };

            window.refreshTab = function(tab) {
                showLoading(
                    tab === 'active' ? 'Refreshing Active DOs...' : 'Refreshing Completed...',
                    'Fetching latest data...'
                );
                setTimeout(function() {
                    window.location.href = "{{ route('road-shipments.surat-jalan.index') }}?tab=" + tab;
                }, 100);
            };

            window.goPage = function(tab, page) {
                state[tab].page = page;
                renderPage(tab);
                const el = tab === 'active' ? document.getElementById('activeTableBody') : document.getElementById('completedTableBody');
                if (el) el.closest('.overflow-x-auto')?.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            };

            window.deleteSJ = function(id) {
                Swal.fire({
                    title: 'Delete Delivery Order?',
                    text: 'This action cannot be undone.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Delete',
                    cancelButtonText: 'Cancel',
                }).then(result => {
                    if (result.isConfirmed) {
                        fetch('/road-shipments/surat-jalan/' + id, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json',
                            }
                        }).then(r => r.json()).then(data => {
                            if (data.status === 'success') {
                                Swal.fire({
                                        icon: 'success',
                                        title: 'Deleted!',
                                        timer: 1500,
                                        showConfirmButton: false
                                    })
                                    .then(() => window.location.reload());
                            }
                        });
                    }
                });
            };

            document.addEventListener('DOMContentLoaded', function() {
                initSortableHeaders();

                if (typeof window.__ACTIVE_DATA__ !== 'undefined') {
                    state.active.data = window.__ACTIVE_DATA__;
                    state.active.filtered = window.__ACTIVE_DATA__.slice();
                    renderPage('active');
                }
                if (typeof window.__COMPLETED_DATA__ !== 'undefined') {
                    state.completed.data = window.__COMPLETED_DATA__;
                    state.completed.filtered = window.__COMPLETED_DATA__.slice();
                    renderPage('completed');
                }

                document.querySelectorAll('.tab-btn').forEach(function(btn) {
                    btn.addEventListener('click', function(e) {
                        if (btn.classList.contains('active-tab-blue') || btn.classList.contains('active-tab-emerald')) return;
                        const href = btn.getAttribute('href');
                        const isCompleted = href.includes('completed');
                        e.preventDefault();
                        showLoading(
                            isCompleted ? 'Loading Completed...' : 'Loading Active DOs...',
                            isCompleted ? 'Fetching completed delivery data...' : 'Fetching active DO data...'
                        );
                        setTimeout(function() {
                            window.location.href = href;
                        }, 100);
                    });
                });
            });

            // Uppercase plate number on create form
            document.querySelector('input[name="qty"]')?.addEventListener('input', function() {
                this.value = this.value.toUpperCase();
            });
        })();
    </script>

    {{-- Loading Overlay --}}
    <div id="loadingOverlay" class="fixed inset-0 z-50 hidden items-center justify-center"
        style="background: rgba(0,0,0,0.45); backdrop-filter: blur(4px);">
        <div class="bg-white rounded-2xl shadow-2xl px-10 py-8 flex flex-col items-center gap-4 max-w-xs w-full mx-4">
            <div class="relative w-16 h-16">
                <div class="absolute inset-0 rounded-full border-4 border-indigo-100"></div>
                <div class="absolute inset-0 rounded-full border-4 border-transparent border-t-indigo-600 animate-spin"></div>
                <div class="absolute inset-0 flex items-center justify-center">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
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
            document.getElementById('loadingTitle').textContent = title || 'Loading Data...';
            document.getElementById('loadingSubtitle').textContent = subtitle || 'Please wait...';
            const overlay = document.getElementById('loadingOverlay');
            overlay.classList.remove('hidden');
            overlay.classList.add('flex');
        }
    </script>
</body>

</html>