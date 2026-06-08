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
    </style>
</head>
<body class="h-full bg-gray-50">
    @include('components.sidebar')
    <div class="lg:pl-64 min-h-screen">
        <div class="h-20"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
 
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <div class="flex items-center space-x-2 mb-1">
                        <a href="{{ route('road-shipments') }}" class="text-gray-400 hover:text-gray-600 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>
                        <h1 class="text-2xl font-bold text-gray-900">Direct Delivery Order BukitMega</h1>
                    </div>
                    <p class="text-gray-500 text-sm">DO data sourced directly from BukitMega system — QR codes are automatically available</p>
                </div>
 
                
            </div>
 
            
 
            <!-- Table -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-600 to-indigo-600">
                    <h3 class="text-base font-bold text-white">Delivery Order List</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm" id="mainTable">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200">
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Delivery No</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Delivery Date</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">SO No</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Customer</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Item</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Qty</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Driver</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Plate No</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">DO Status</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">DO Letter Status</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Location</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Delivered At</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            @forelse($list as $item)
                            <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors table-row"
                                data-search="{{ strtolower($item->do->DELIVERYNO . ' ' . $item->do->CUSTOMER . ' ' . $item->do->DRIVER . ' ' . $item->do->PLATNO . ' ' . $item->do->SONO) }}"
                                data-status="{{ $item->is_used ? 'selesai' : 'pending' }}">
 
                                <td class="px-4 py-3 font-bold text-gray-900 whitespace-nowrap">{{ $item->do->DELIVERYNO }}</td>
                                <td class="px-4 py-3 text-gray-600 whitespace-nowrap text-xs">
                                    {{ $item->do->DELIVERYDATE ? \Carbon\Carbon::parse($item->do->DELIVERYDATE)->format('d M Y') : '-' }}
                                </td>
                                <td class="px-4 py-3 text-gray-600 whitespace-nowrap">{{ $item->do->SONO ?? '-' }}</td>
                                <td class="px-4 py-3 text-gray-700 max-w-[160px]">
                                    <span class="block truncate" title="{{ $item->do->CUSTOMER }}">{{ $item->do->CUSTOMER ?? '-' }}</span>
                                </td>
                                <td class="px-4 py-3 text-gray-600 max-w-[140px]">
                                    <span class="block truncate text-xs" title="{{ $item->do->ITEM }}">{{ $item->do->ITEM ?? '-' }}</span>
                                </td>
                                <td class="px-4 py-3 text-gray-700 font-semibold whitespace-nowrap">{{ $item->do->QTY ?? '-' }}</td>
                                <td class="px-4 py-3 text-gray-700 whitespace-nowrap">{{ $item->do->DRIVER ?? '-' }}</td>
                                <td class="px-4 py-3 font-mono text-gray-700 whitespace-nowrap">{{ $item->do->PLATNO ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    @if($item->do->STATUS)
                                    <span class="inline-flex px-2 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full whitespace-nowrap">
                                        {{ $item->do->STATUS }}
                                    </span>
                                    @else
                                    <span class="text-gray-300 text-xs">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if($item->is_used)
                                    <span class="inline-flex items-center gap-1 px-2 py-1 bg-emerald-100 text-emerald-700 text-xs font-semibold rounded-full whitespace-nowrap">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        Delivered
                                    </span>
                                    @else
                                    <span class="inline-flex items-center gap-1 px-2 py-1 bg-amber-100 text-amber-700 text-xs font-semibold rounded-full whitespace-nowrap">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        Pending
                                    </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-600 max-w-[150px]">
                                    @if($item->lokasi_nama)
                                    <a href="https://maps.google.com/?q={{ $item->latitude }},{{ $item->longitude }}"
                                        target="_blank"
                                        class="flex items-start gap-1 hover:text-emerald-600 transition-colors"
                                        title="{{ $item->lokasi_nama }}">
                                        <svg class="w-3.5 h-3.5 text-emerald-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <span class="truncate">{{ $item->lokasi_nama }}</span>
                                    </a>
                                    @else
                                    <span class="text-gray-300">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-gray-500 text-xs whitespace-nowrap">
                                    {{ $item->uploaded_at ? \Carbon\Carbon::parse($item->uploaded_at)->format('d M Y H:i') : '—' }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-1 flex-wrap">
                                        {{-- QR Button --}}
                                        @if($item->sj_id)
                                            @if($item->is_used)
                                            <span class="inline-flex items-center px-2 py-1.5 bg-gray-200 text-gray-400 text-xs font-medium rounded-md cursor-not-allowed select-none" title="QR already used">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                                                </svg>QR
                                            </span>
                                            @else
                                            <a href="{{ route('direct-surat-jalan.qr', $item->sj_id) }}"
                                                class="inline-flex items-center px-2 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium rounded-md transition-all whitespace-nowrap">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                                                </svg>QR
                                            </a>
                                            @endif
                                        @endif
 
                                        {{-- Foto button --}}
                                        @if($item->is_used && $item->foto_path)
                                        <a href="{{ route('direct-surat-jalan.foto', $item->sj_id) }}" target="_blank"
                                            class="inline-flex items-center px-2 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-md transition-all">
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
                                <td colspan="13" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center gap-2">
                                        <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        <p class="text-gray-400 font-medium">No delivery order data found.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
 
                <!-- No results row -->
                <div id="noResults" class="hidden px-6 py-10 text-center text-gray-400 text-sm">
                    No records match your search.
                </div>
            </div>
        </div>
    </div>
 
    <script>
        // ---- Search & Filter ----
        const searchInput  = document.getElementById('searchInput');
        const statusFilter = document.getElementById('statusFilter');
 
        function filterTable() {
            const q      = searchInput.value.toLowerCase().trim();
            const status = statusFilter.value;
            const rows   = document.querySelectorAll('.table-row');
            let visible  = 0;
 
            rows.forEach(row => {
                const matchSearch = !q || row.dataset.search.includes(q);
                const matchStatus = !status || row.dataset.status === status;
                if (matchSearch && matchStatus) {
                    row.classList.remove('hidden');
                    visible++;
                } else {
                    row.classList.add('hidden');
                }
            });
 
            document.getElementById('noResults').classList.toggle('hidden', visible > 0);
        }
 
        searchInput.addEventListener('input', filterTable);
        statusFilter.addEventListener('change', filterTable);
 
        function clearFilters() {
            searchInput.value  = '';
            statusFilter.value = '';
            filterTable();
        }
    </script>
</body>
</html>
 