<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Direct Delivery Order BukitMega | Road Shipments</title>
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

        /* ── Pagination ── */
        .pagination { display: flex; list-style: none; padding: 0; margin: 0; gap: 0.25rem; flex-wrap: wrap; }
        .pagination li { display: flex; }
        .pagination li a,
        .pagination li span {
            display: flex; align-items: center; justify-content: center;
            min-width: 2rem; height: 2rem; padding: 0 0.5rem;
            border-radius: 0.5rem; font-weight: 500; font-size: 0.78rem; transition: all 0.2s;
        }
        .pagination li a { color: #4b5563; background: #f9fafb; border: 1px solid #e5e7eb; text-decoration: none; }
        .pagination li a:hover { color: #2563eb; background: #eff6ff; border-color: #bfdbfe; }
        .pagination li.active span { color: #fff; background: #2563eb; border: 1px solid #2563eb; }
        .pagination li.disabled span { color: #9ca3af; background: #f3f4f6; border: 1px solid #e5e7eb; cursor: not-allowed; }

        /* ── Empty state ── */
        .empty-state { padding: 4rem 1.5rem; text-align: center; }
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
                        <h1 class="text-2xl font-bold text-gray-900">Direct Delivery Order BukitMega</h1>
                    </div>
                    <p class="text-gray-500 text-sm mt-0.5">
                        @if($tab === 'active')
                            DO data sourced directly from BukitMega system — QR codes are automatically available
                        @else
                            Completed deliveries with photo proof and GPS location
                        @endif
                    </p>
                </div>
            </div>

            {{-- ── TAB SWITCHER ── --}}
            <div class="flex items-center gap-2 mb-5 p-1.5 bg-white border border-gray-200 rounded-xl shadow-sm w-fit">
                <a href="{{ route('direct-surat-jalan.index', ['tab' => 'active']) }}"
                   class="tab-btn {{ $tab === 'active' ? 'active-tab-blue' : 'inactive-tab' }}">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                    </svg>
                    Active DOs
                    @if($tab === 'active')
                    <span class="inline-flex items-center justify-center w-5 h-5 bg-white/25 text-white text-[10px] font-bold rounded-full">
                        {{ $list->total() }}
                    </span>
                    @endif
                </a>
                <a href="{{ route('direct-surat-jalan.index', ['tab' => 'completed']) }}"
                   class="tab-btn {{ $tab === 'completed' ? 'active-tab-emerald' : 'inactive-tab' }}">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Completed
                    @if($tab === 'completed')
                    <span class="inline-flex items-center justify-center w-5 h-5 bg-white/25 text-white text-[10px] font-bold rounded-full">
                        {{ $completedList->total() }}
                    </span>
                    @endif
                </a>
            </div>

            {{-- ════════════════════════════════════════════
                  TAB: ACTIVE
             ════════════════════════════════════════════ --}}
            @if($tab === 'active')
            <div class="bg-white rounded-2xl border border-gray-200 shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-600 to-indigo-600">
                    <h3 class="text-base font-bold text-white flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        Delivery Order List
                        <span class="ml-1 text-xs font-medium bg-white/20 text-white px-2 py-0.5 rounded-full">
                            {{ $list->total() }} records
                        </span>
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="compact-table" id="mainTable">
                        <thead>
                            <tr>
                                <th>Vehicle</th>
                                <th>SJ Number</th>
                                <th>Delivery Date</th>
                                <th>SO Number</th>
                                <th>Customer</th>
                                <th style="min-width:140px">Product</th>
                                <th>Qty</th>
                                <th>Shipsite</th>
                                <th>Driver</th>
                                <th>Status</th>
                                <th style="min-width:140px">Location</th>
                                <th>Delivered At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            @forelse($list as $item)
                            <tr class="table-row border-b border-gray-100 hover:bg-blue-50/30 transition-colors"
                                data-search="{{ strtolower($item->do->DELIVERYNO . ' ' . $item->do->CUSTOMER . ' ' . $item->do->DRIVER . ' ' . $item->do->PLATNO . ' ' . $item->do->SONO) }}"
                                data-status="{{ $item->is_used ? 'selesai' : 'pending' }}">

                                <td class="font-mono text-gray-700">{{ $item->do->LICENSE_PLATE ?? '-' }}</td>
                                <td class="font-bold text-gray-900">{{ $item->do->DELIVERYNO }}</td>
                                <td class="text-gray-600">
                                    {{ $item->do->DELIVERYDATE ? \Carbon\Carbon::parse($item->do->DELIVERYDATE)->format('d M Y') : '-' }}
                                </td>
                                <td class="text-gray-600">{{ $item->do->SONO ?? '-' }}</td>
                                <td class="max-w-[270px]">
                                    <span class="block truncate" title="{{ $item->do->CUSTOMER }}">{{ $item->do->CUSTOMER ?? '-' }}</span>
                                </td>
                                <td class="max-w-[200px]">
                                    <span class="block truncate text-gray-600" title="{{ $item->do->ITEM }}">{{ $item->do->ITEM ?? '-' }}</span>
                                </td>
                                <td class="text-gray-700 font-semibold">{{ $item->do->QTY ?? '-' }}</td>
                                <td class="text-gray-700">{{ $item->do->SHIPSITE ?? '-' }}</td>
                                <td class="text-gray-700">{{ $item->do->DRIVER ?? '-' }}</td>

                                {{-- Status badge --}}
                                <td>
                                    @if($item->is_used)
                                    <span class="inline-flex items-center gap-1 px-2 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-semibold rounded-full">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        Delivered
                                    </span>
                                    @else
                                    <span class="inline-flex items-center gap-1 px-2 py-1 bg-amber-100 text-amber-700 text-[10px] font-semibold rounded-full">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        Pending
                                    </span>
                                    @endif
                                </td>

                                {{-- Location --}}
                                <td class="max-w-[150px]">
                                    @if($item->lokasi_nama)
                                    <a href="https://maps.google.com/?q={{ $item->latitude }},{{ $item->longitude }}"
                                       target="_blank"
                                       class="flex items-start gap-1 hover:text-emerald-600 transition-colors"
                                       title="{{ $item->lokasi_nama }}">
                                        <svg class="w-3.5 h-3.5 text-emerald-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <span class="truncate text-[10px]">{{ $item->lokasi_nama }}</span>
                                    </a>
                                    @else
                                    <span class="text-gray-300">—</span>
                                    @endif
                                </td>

                                {{-- Delivered At --}}
                                <td class="text-gray-500 text-[10px]">
                                    {{ $item->uploaded_at ? \Carbon\Carbon::parse($item->uploaded_at)->format('d M Y H:i') : '—' }}
                                </td>

                                {{-- Actions --}}
                                <td>
                                    <div class="flex items-center gap-1 flex-wrap">
                                        {{-- QR Button --}}
                                        @if($item->sj_id)
                                            @if($item->is_used)
                                            <span class="inline-flex items-center px-2 py-1.5 bg-gray-200 text-gray-400 text-[10px] font-medium rounded-md cursor-not-allowed select-none"
                                                  title="QR already used">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                                                </svg>QR
                                            </span>
                                            @else
                                            <a href="{{ route('direct-surat-jalan.qr', $item->sj_id) }}"
                                               class="inline-flex items-center px-2 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-[10px] font-medium rounded-md transition-all whitespace-nowrap">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                                                </svg>QR
                                            </a>
                                            @endif
                                        @endif

                                        {{-- Foto button --}}
                                        @if($item->is_used && $item->foto_path)
                                        <a href="{{ route('direct-surat-jalan.foto', $item->sj_id) }}" target="_blank"
                                           class="inline-flex items-center px-2 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-[10px] font-medium rounded-md transition-all">
                                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>Photo
                                        </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="12" class="empty-state">
                                    <svg class="w-10 h-10 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <p class="text-gray-400 font-medium">No delivery order data found.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- No-results row (client-side filter) --}}
                <div id="noResults" class="hidden px-6 py-10 text-center text-gray-400 text-sm">
                    No records match your search.
                </div>

                {{-- Pagination --}}
                @if($list->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p class="text-sm text-gray-600">
                        Showing
                        <span class="font-semibold text-blue-600">{{ $list->firstItem() }}</span>
                        –
                        <span class="font-semibold text-blue-600">{{ $list->lastItem() }}</span>
                        of
                        <span class="font-semibold text-blue-600">{{ $list->total() }}</span>
                        records
                    </p>
                    <div class="pagination-container">
                        {{ $list->appends(request()->query())->links() }}
                    </div>
                </div>
                @endif
            </div>
            @endif
            {{-- ── END TAB ACTIVE ── --}}


            {{-- ════════════════════════════════════════════
                  TAB: COMPLETED
             ════════════════════════════════════════════ --}}
            @if($tab === 'completed')
            <div class="bg-white rounded-2xl border border-gray-200 shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-emerald-600 to-green-500">
                    <h3 class="text-base font-bold text-white flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Completed Deliveries
                        <span class="ml-1 text-xs font-medium bg-white/20 text-white px-2 py-0.5 rounded-full">
                            {{ $completedList->total() }} records
                        </span>
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="compact-table" id="completedTable">
                        <thead>
                            <tr>
                                <th>SJ Number</th>
                                <th>Vehicle</th>
                                <th>Delivery Date</th>
                                <th>SO Number</th>
                                <th>Customer</th>
                                <th style="min-width:140px">Product</th>
                                <th>Qty</th>
                                <th>Driver</th>
                                <th style="min-width:160px">Location</th>
                                <th>Delivered At</th>
                                <th>Photo</th>
                            </tr>
                        </thead>
                        <tbody id="completedTableBody">
                            @forelse($completedList as $sj)
                            @php $do = $doMap[$sj->delivery_no] ?? null; @endphp
                            <tr class="completed-row border-b border-gray-100 hover:bg-emerald-50/30 transition-colors"
                                data-search="{{ strtolower($sj->delivery_no . ' ' . ($do?->CUSTOMER ?? '') . ' ' . ($do?->DRIVER ?? '') . ' ' . ($do?->PLATNO ?? '') . ' ' . ($do?->SONO ?? '')) }}">

                                <td class="font-bold text-gray-900">{{ $sj->delivery_no }}</td>

                                <td class="font-mono text-gray-700">{{ $do?->LICENSE_PLATE ?? '-' }}</td>

                                <td class="text-gray-600">
                                    {{ $do?->DELIVERYDATE ? \Carbon\Carbon::parse($do->DELIVERYDATE)->format('d M Y') : '-' }}
                                </td>

                                <td class="text-gray-600">{{ $do?->SONO ?? '-' }}</td>

                                <td class="max-w-[180px]">
                                    <span class="block truncate" title="{{ $do?->CUSTOMER }}">{{ $do?->CUSTOMER ?? '-' }}</span>
                                </td>

                                <td class="max-w-[140px]">
                                    <span class="block truncate text-gray-600" title="{{ $do?->ITEM }}">{{ $do?->ITEM ?? '-' }}</span>
                                </td>

                                <td class="text-gray-700 font-semibold">{{ $do?->QTY ?? '-' }}</td>

                                <td class="text-gray-700">{{ $do?->DRIVER ?? '-' }}</td>

                                {{-- Delivery Location --}}
                                <td class="max-w-[160px]">
                                    @if($sj->lokasi_nama)
                                    <a href="https://maps.google.com/?q={{ $sj->latitude }},{{ $sj->longitude }}"
                                       target="_blank"
                                       class="flex items-start gap-1 hover:text-emerald-600 transition-colors group"
                                       title="{{ $sj->lokasi_nama }}">
                                        <svg class="w-3.5 h-3.5 text-emerald-500 flex-shrink-0 mt-0.5 group-hover:text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <span class="truncate text-[10px]">{{ $sj->lokasi_nama }}</span>
                                    </a>
                                    @else
                                    <span class="text-gray-300">—</span>
                                    @endif
                                </td>

                                {{-- Delivered At --}}
                                <td>
                                    @if($sj->uploaded_at)
                                    <div class="flex flex-col">
                                        <span class="text-[10px] font-semibold text-emerald-700">
                                            {{ \Carbon\Carbon::parse($sj->uploaded_at)->format('d M Y') }}
                                        </span>
                                        <span class="text-[10px] text-gray-400">
                                            {{ \Carbon\Carbon::parse($sj->uploaded_at)->format('H:i') }} WIB
                                        </span>
                                    </div>
                                    @else
                                    <span class="text-gray-300 text-[10px]">—</span>
                                    @endif
                                </td>

                                {{-- Photo --}}
                                <td>
                                    @if($sj->foto_path)
                                    <a href="{{ route('direct-surat-jalan.foto', $sj->id) }}" target="_blank"
                                       class="inline-flex items-center px-2 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-[10px] font-medium rounded-md transition-all">
                                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>Photo
                                    </a>
                                    @else
                                    <span class="text-gray-300 text-[10px]">—</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="11" class="empty-state">
                                    <svg class="w-10 h-10 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <p class="text-gray-400 font-medium">No completed deliveries yet.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- No-results row --}}
                <div id="noResultsCompleted" class="hidden px-6 py-10 text-center text-gray-400 text-sm">
                    No records match your search.
                </div>

                {{-- Pagination --}}
                @if($completedList->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p class="text-sm text-gray-600">
                        Showing
                        <span class="font-semibold text-emerald-600">{{ $completedList->firstItem() }}</span>
                        –
                        <span class="font-semibold text-emerald-600">{{ $completedList->lastItem() }}</span>
                        of
                        <span class="font-semibold text-emerald-600">{{ $completedList->total() }}</span>
                        records
                    </p>
                    <div class="pagination-container">
                        {{ $completedList->appends(request()->query())->links() }}
                    </div>
                </div>
                @endif
            </div>
            @endif
            {{-- ── END TAB COMPLETED ── --}}

        </div>
    </div>

    <script>
        /* ── Client-side search: Active tab ── */
        function filterTable() {
            const q    = document.getElementById('searchInput').value.toLowerCase().trim();
            const rows = document.querySelectorAll('#tableBody .table-row');
            let visible = 0;

            rows.forEach(row => {
                const match = !q || row.dataset.search.includes(q);
                row.classList.toggle('hidden', !match);
                if (match) visible++;
            });

            document.getElementById('noResults').classList.toggle('hidden', visible > 0 || rows.length === 0);
        }

        /* ── Client-side search: Completed tab ── */
        function filterTableCompleted() {
            const q    = document.getElementById('searchInputCompleted')?.value.toLowerCase().trim() ?? '';
            const rows = document.querySelectorAll('#completedTableBody .completed-row');
            let visible = 0;

            rows.forEach(row => {
                const match = !q || row.dataset.search.includes(q);
                row.classList.toggle('hidden', !match);
                if (match) visible++;
            });

            const noRes = document.getElementById('noResultsCompleted');
            if (noRes) noRes.classList.toggle('hidden', visible > 0 || rows.length === 0);
        }
    </script>
</body>
<!-- Loading Overlay -->
<div id="loadingOverlay" class="fixed inset-0 z-50 hidden items-center justify-center"
     style="background: rgba(0,0,0,0.45); backdrop-filter: blur(4px);">
    <div class="bg-white rounded-2xl shadow-2xl px-10 py-8 flex flex-col items-center gap-4 max-w-xs w-full mx-4">
        <div class="relative w-16 h-16">
            <div class="absolute inset-0 rounded-full border-4 border-indigo-100"></div>
            <div class="absolute inset-0 rounded-full border-4 border-transparent border-t-indigo-600 animate-spin" id="spinnerRing"></div>
            <div class="absolute inset-0 flex items-center justify-center">
                <svg class="w-6 h-6 text-indigo-600" id="spinnerIcon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

    document.addEventListener('DOMContentLoaded', function () {

        // ── 1. Tab switcher (anchor tag ke ?tab=active / ?tab=completed)
        document.querySelectorAll('.tab-btn').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                if (btn.classList.contains('active-tab-blue') || btn.classList.contains('active-tab-emerald')) {
                    return; // sudah di tab ini, skip
                }
                const href = btn.getAttribute('href');
                if (!href) return;
                e.preventDefault();
                const isCompleted = href.includes('completed');
                showLoading(
                    isCompleted ? 'Loading Completed...' : 'Loading Active DOs...',
                    isCompleted ? 'Fetching completed delivery data...' : 'Fetching DO data from BukitMega system...'
                );
                setTimeout(function () { window.location.href = href; }, 100);
            });
        });

        // ── 2. Pagination links
        document.querySelectorAll('.pagination-container a').forEach(function (link) {
            link.addEventListener('click', function (e) {
                const href = link.getAttribute('href');
                if (!href || href === '#') return;
                e.preventDefault();
                showLoading('Loading Page...', 'Fetching next page data...');
                setTimeout(function () { window.location.href = href; }, 100);
            });
        });

    });
</script>
</html>