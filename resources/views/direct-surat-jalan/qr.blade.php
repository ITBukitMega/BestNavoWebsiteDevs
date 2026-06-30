<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Jalan — {{ $do->DELIVERYNO }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Courier+Prime:wght@400;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .sj-paper {
            font-family: 'Courier Prime', 'Courier New', monospace;
        }

        .sj-label {
            font-size: 11px;
            color: #374151;
        }

        .sj-value {
            font-size: 11px;
            font-weight: 700;
            color: #111827;
        }

        .sj-title {
            font-size: 13px;
            font-weight: 700;
        }

        /* dotted signature lines */
        .sig-line {
            border-bottom: 1px dotted #6b7280;
            min-width: 80px;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: white;
                margin: 0;
                padding: 0;
            }

            .sj-wrapper {
                padding: 0 !important;
            }

            .sj-card {
                box-shadow: none !important;
                border: 1px solid #d1d5db !important;
                max-width: 100% !important;
                margin: 0 !important;
            }
        }
    </style>
</head>

<body class="bg-gray-200 min-h-screen flex flex-col items-center justify-start py-8 sj-wrapper">

    <!-- ══════════════════════════════════════════
         SURAT JALAN CARD
    ══════════════════════════════════════════ -->
    <div class="bg-white w-full max-w-2xl shadow-xl rounded-sm sj-card sj-paper px-8 py-6">

        <!-- ── HEADER ── -->
        <div class="flex items-start justify-between mb-1">
            <!-- Left: company name -->
            <div>
                <p class="text-xs font-semibold text-gray-700">PT. Bukitmega Masabadi</p>
            </div>
            <!-- Center: document type -->
            <div class="text-center">
                <p class="text-xs font-bold text-gray-700">Prioritas SJ Kembali</p>
            </div>
            <!-- Right: city & date -->
            <div class="text-right">
                <p class="text-xs text-gray-700">
                    JAKARTA, {{ \Carbon\Carbon::parse($do->DELIVERYDATE ?? now())->timezone('Asia/Jakarta')->isoFormat('D MMMM YYYY') }}
                </p>
            </div>
        </div>

        <!-- ── SJ / DO / PO ── -->
        <div class="mt-2 space-y-0.5">
            <div class="flex justify-between items-center gap-1 w-full">
                {{-- Kiri: Nomor SJ --}}
                <div class="flex gap-1 items-center">
                    <span class="sj-label w-6">SJ</span>
                    <span class="sj-label">:</span>
                    <span class="sj-value">{{ $do->SONO ?? '-' }}</span>
                </div>

                {{-- Kanan: Kepada Customer --}}
                <div class="flex gap-1 items-center justify-end">
                    <span class="sj-label whitespace-nowrap">Kepada&nbsp;:</span>
                    <span class="sj-value leading-tight">{{ $do->CUSTOMER ?? '-' }}</span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 w-full items-start"> {{-- Menggunakan grid dengan 2 kolom sama rata --}}

                {{-- Kiri: Nomor SJ --}}
                <div class="flex gap-1 items-center">
                    <span class="sj-label w-6">DO</span>
                    <span class="sj-label">:</span>
                    <span class="sj-value">{{ $do->DELIVERYNO}}</span>
                </div>

                {{-- Kanan: Kepada Customer --}}
                {{-- text-left membuat teks mulai dari titik start yang sama di kolom kanan (seperti kolom tabel ke-2) --}}
                <div class="flex flex-col justify-start text-left">
                    <span class="sj-value leading-tight break-words">{{ $do->SHIPTOADDRESS ?? '-' }}</span>
                </div>

            </div>

            <div class="flex gap-1">
                <span class="sj-label w-6">PO</span>
                <span class="sj-label">:</span>
                <span class="sj-value">{{ $do->PONO ?? '' }}</span>
            </div>
        </div>

        <!-- ── KEPADA (recipient address) — right column ── -->
        <div class="mt-3 border-gray-800 py-1 flex gap-3 grid grid-cols-3">
            <span class="sj-label w-28">Bersama ini kendaraan</span>
            <span class="sj-value ml-1 font-black tracking-widest">{{ $do->LICENSE_PLATE ?? '-' }}</span>
            <span class="sj-label w-28 text-end justify-end">Kami ada kirim barang tersebut dibawah ini :</span>
        </div>

        <!-- ── TABLE HEADER ── -->
        <div class="mt-3 border-t border-b border-gray-800 py-1 flex gap-4">
            <span class="sj-label font-bold w-28">Banyaknya</span>
            <span class="sj-label font-bold">Nama Barang</span>
        </div>

        <!-- ── ITEM ROWS ── -->
        <div class="py-3 min-h-[80px] ml-5">
            <div class="flex gap-4 items-start">
                <span class="sj-value w-28 whitespace-nowrap">
                    {{ $do->QTYZAK ?? '-' }} {{ $do->ITEMDESC}} {{ $do->QTY }} KG 
                </span>
                
                <!-- <span class="sj-value leading-snug">
                    {{ $do->ITEM ?? '-' }}
                </span> -->
            </div>
            <span class="sj-value w-28 whitespace-nowrap ml-7">
                    {{ $do->ITEM }}
                </span>
            @if($do->ITMCODE ?? null)
            <div class="flex gap-4 mt-1">
                <span class="w-28"></span>
                <span class="sj-value text-gray-700">{{ $do->ITMCODE }}</span>
            </div>
            @endif
        </div>

        <!-- ── SIGNATURE ROW ── -->
        <div class="border-t border-gray-700 mt-2 pt-4">
            <div class="grid grid-cols-5 gap-3 text-center">

                <!-- Penerima -->
                <div class="flex flex-col items-center">
                    <span class="sj-label font-semibold">Penerima</span>
                    <div class="mt-10 w-full">
                        <div class="sig-line w-full"></div>
                        <span class="text-[10px] text-gray-600 mt-1 block">&nbsp;</span>
                    </div>
                </div>

                <!-- Angkutan -->
                <div class="flex flex-col items-center">
                    <span class="sj-label font-semibold">Angkutan</span>
                    <div class="mt-10 w-full">
                        <div class="sig-line w-full"></div>
                        {{-- TODO: ganti dengan field angkutan e.g. $do->ANGKUTAN --}}
                        <span class="text-[10px] font-bold text-gray-700 mt-1 block">{{$do->ANGKUTAN}}</span>
                    </div>
                </div>

                <!-- Supir -->
                <div class="flex flex-col items-center">
                    <span class="sj-label font-semibold">Supir</span>
                    <div class="mt-10 w-full">
                        <div class="sig-line w-full"></div>
                        {{-- TODO: ganti dengan field supir e.g. $do->DRIVER --}}
                        <span class="text-[10px] font-bold text-gray-700 mt-1 block">{{$do->DRIVER}}</span>
                    </div>
                </div>

                <!-- Admin WH -->
                <div class="flex flex-col items-center">
                    <span class="sj-label font-semibold">Admin WH</span>
                    <div class="mt-10 w-full">
                        <div class="sig-line w-full"></div>
                        <span class="text-[10px] font-bold text-gray-700 mt-1 block">{{$do->ADMINWRH}}</span>
                    </div>
                </div>

                <!-- WH Lead/Asst. -->
                <div class="flex flex-col items-center">
                    <span class="sj-label font-semibold">WH Lead/Asst.</span>
                    <div class="mt-10 w-full">
                        <div class="sig-line w-full"></div>
                        {{-- TODO: ganti dengan field wh lead e.g. $do->WH_LEAD --}}
                        <span class="text-[10px] text-gray-500 mt-1 block">&nbsp;</span>
                    </div>
                </div>

            </div>

            <!-- Disclaimer -->
            <p class="text-[10px] text-gray-600 mt-3 leading-snug">
                Setelah barang keluar dari gudang maka sepenuhnya adalah tanggung jawab pihak pengangkut
            </p>
        </div>

        <!-- ── DIVIDER ── -->
        <div class="border-t border-dashed border-gray-400 mt-5 mb-5"></div>

        <!-- ── QR CODE SECTION ── -->
        <div class="flex flex-col items-center gap-3">
            <p class="text-[11px] font-semibold text-gray-500 uppercase tracking-widest">Scan untuk konfirmasi pengiriman</p>

            <div class="border-2 border-gray-300 rounded-lg p-3 bg-white shadow-inner">
                <div id="qrcode"></div>
            </div>

            <!-- URL mono text -->
            <div class="bg-gray-50 border border-gray-200 rounded px-3 py-1.5 w-full text-center">
                <p class="font-mono text-[10px] text-gray-500 break-all">{{ $uploadUrl }}</p>
            </div>

            <!-- SJ status badge -->
            <div class="mt-1">
                @if($sj->is_used)
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414L8.414 15 3.293 9.879a1 1 0 011.414-1.414L8.414 12.172l6.879-6.879a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                    Sudah digunakan
                </span>
                @else
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-bold">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Menunggu scan
                </span>
                @endif
            </div>
        </div>

    </div><!-- /sj-card -->

    <!-- ── ACTION BUTTONS ── -->
    <div class="flex gap-3 mt-5 no-print">
        <button onclick="window.print()"
            class="flex items-center gap-2 px-5 py-2.5 bg-gray-800 hover:bg-gray-900 text-white text-sm font-semibold rounded-lg shadow transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            Print
        </button>
        <a href="{{ route('direct-surat-jalan.index') }}"
            class="flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg shadow transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali
        </a>
    </div>

    <script>
        new QRCode(document.getElementById("qrcode"), {
            text: "{{ $uploadUrl }}",
            width: 200,
            height: 200,
            colorDark: "#1f2937",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H
        });
    </script>
</body>

</html>