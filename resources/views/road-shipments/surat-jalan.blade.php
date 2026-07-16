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
    </style>
</head>
 
<body class="h-full bg-gray-50">
    @include('components.sidebar')
    <div class="lg:pl-64 min-h-screen">
        <div class="h-20"></div>
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
 
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <div class="flex items-center space-x-2 mb-1">
                        <a href="{{ route('road-shipments') }}" class="text-gray-400 hover:text-gray-600 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </a>
                        <h1 class="text-2xl font-bold text-gray-900">Direct Delivery Order</h1>
                    </div>
                    <p class="text-gray-500 text-sm">Create and manage Direct Delivery Order, generate QR Codes for drivers</p>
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
                {{ session('success') }}
            </div>
            @endif
 
            <!-- Table -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-emerald-600 to-green-600">
                    <h3 class="text-base font-bold text-white">Direct Delivery Order List</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200">
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">SJ Number</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Delivery Date</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">PO Number</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Driver Name</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">License Plate</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Customer</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Sender</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Site</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Location</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Created Date</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Received Date</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($list as $item)
                            <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-3 font-semibold text-gray-900">{{ $item->no_sj }}</td>
                                <td class="px-4 py-3 text-gray-500 text-xs">{{ $item->delivery_date ? \Carbon\Carbon::parse($item->delivery_date)->format('d M Y') : '-' }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $item->po_number }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $item->nama_supir }}</td>
                                <td class="px-4 py-3 font-mono text-gray-700">{{ $item->no_polisi }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $item->pt_tujuan }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $item->pengirim }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $item->site }}</td>
                                <td class="px-4 py-3">
                                    @if($item->is_used)
                                    <span class="inline-flex items-center gap-1 px-2 py-1 bg-emerald-100 text-emerald-700 text-xs font-semibold rounded-full">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        Delivered
                                    </span>
                                    @else
                                    <span class="inline-flex items-center gap-1 px-2 py-1 bg-amber-100 text-amber-700 text-xs font-semibold rounded-full">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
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
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <span class="truncate">{{ $item->lokasi_nama }}</span>
                                    </a>
                                    @else
                                    <span class="text-gray-300">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-gray-500 text-xs">
                                    {{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d M Y H:i') : '-' }}
                                </td>
                                <td class="px-4 py-3 text-gray-500 text-xs">
                                    {{ $item->uploaded_at ? \Carbon\Carbon::parse($item->updated_at)->format('d M Y H:i') : '-'}}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-1">
                                        @if ($item->is_used)
                                        <span class="inline-flex items-center px-2 py-1.5 bg-gray-200 text-gray-400 text-xs font-medium rounded-md cursor-not-allowed select-none" title="QR already used">
                                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                                            </svg>QR
                                        </span>
                                        @else
                                        <a href="{{ route('road-shipments.surat-jalan.qr', $item->id) }}"
                                            class="inline-flex items-center px-2 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-medium rounded-md transition-all">
                                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                                            </svg>QR
                                        </a>
                                        @endif
                                        @if($item->is_used && $item->foto_path)
                                        <a href="{{ route('road-shipments.foto', $item->id) }}" target="_blank"
                                            class="inline-flex items-center px-2 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-md transition-all">
                                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>Photo
                                        </a>
                                        @endif
                                        <button onclick="deleteSJ({{ $item->id }})"
                                            class="inline-flex items-center px-2 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded-md transition-all">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="px-6 py-10 text-center text-gray-400">No delivery letters found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($list->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">{{ $list->links() }}</div>
                @endif
            </div>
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
                        <input type="date" name="delivery_date" class="edit-input" placeholder="Delivery Date Required" required>
                    </div>
                    <div>
                        <label class="edit-label">PO Number *</label>
                        <input type="text" name="po_number" class="edit-input" placeholder="Full PO Number" required>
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
                            <option value="">-- Pilih Pengirim --</option>
                            <option value="Jakarta">Jakarta</option>
                            <option value="Bandung">Bandung</option>
                            <option value="Semarang">Semarang</option>
                            <option value="Solo">Solo</option>
                            <option value="Surabaya">Surabaya</option>
                            <option value="Medan">Medan</option>
                        </select>
                    </div>
                    <div>
                        <label class="edit-label">Driver Name *</label>
                        <input type="text" name="nama_supir" class="edit-input" placeholder="Full driver name" required>
                    </div>
                    <div>
                        <label class="edit-label">Plate Number *</label>
                        <input type="text" name="no_polisi" class="edit-input" placeholder="B 1234 ABC" required style="text-transform:uppercase;">
                    </div>
                    <div>
                        <label class="edit-label">Customer *</label>
                        <input type="text" name="pt_tujuan" class="edit-input" placeholder="Destination company name" required>
                    </div>
                    <div>
                        <label class="edit-label">Delivery Order Number *</label>
                        <input type="text" name="no_sj" class="edit-input" placeholder="DL-2025-001" required>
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
 
    <script>
        function deleteSJ(id) {
            Swal.fire({
                title: 'Delete Order Direct?',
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
        }
        // Uppercase plate number
        document.querySelector('input[name="no_polisi"]')?.addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
    </script>
</body>
 
</html>
 