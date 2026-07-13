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

            @page {
                margin: 0;
            }

            html,
            body {
                background: white;
                margin: 0;
                padding: 0;
                height: auto !important;
                min-height: 0 !important;
            }

            .sj-wrapper {
                padding: 0 !important;
                min-height: 0 !important;
                display: block !important;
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
    <div class="bg-white w-full max-w-4xl shadow-xl rounded-sm sj-card sj-paper px-8 py-6">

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

        <!-- ── SJ / KEPADA / DO / PO ── -->
        <div class="mt-2 space-y-0.5">
            <div class="flex gap-1">
                <span class="sj-label w-6">SJ</span>
                <span class="sj-label">:</span>
                <span class="sj-value">{{ $do->SONO ?? '-' }}</span>
            </div>

            <div class="flex gap-1 items-start">
                <span class="sj-label w-14 flex-shrink-0">Kepada</span>
                <span class="sj-label flex-shrink-0">:</span>
                <span class="sj-value leading-snug">{{ $do->CUSTOMER ?? '-' }}</span>
            </div>

            @if($do->SHIPTOADDRESS ?? null)
            <div class="flex gap-1 items-start">
                <span class="sj-label w-14 flex-shrink-0 invisible">Kepada</span>
                <span class="sj-label flex-shrink-0 invisible">:</span>
                <span class="sj-value leading-snug">{{ $do->SHIPTOADDRESS }}</span>
            </div>
            @endif

            <div class="flex gap-1">
                <span class="sj-label w-6">DO</span>
                <span class="sj-label">:</span>
                <span class="sj-value">{{ $do->DELIVERYNO}}</span>
            </div>

            <div class="flex gap-1">
                <span class="sj-label w-6">PO</span>
                <span class="sj-label">:</span>
                <span class="sj-value">{{ $do->PONO ?? '' }}</span>
            </div>
        </div>

        <!-- ── KEPADA (recipient address) — right column ── -->
        <div class="mt-3 border-gray-800 py-1 grid grid-cols-3 items-center w-full">
            <span class="sj-label whitespace-nowrap text-left">Bersama ini kendaraan</span>
            <span class="sj-value font-black tracking-widest text-center">{{ $do->LICENSE_PLATE ?? '-' }}</span>
            <span class="sj-label whitespace-nowrap text-right">Kami ada kirim barang tersebut dibawah ini :</span>
        </div>

        <!-- ── TABLE HEADER ── -->
        <div class="mt-3 border-t border-b border-gray-800 py-1 flex gap-4">
            <span class="sj-label font-bold w-28">Banyaknya</span>
            <span class="sj-label font-bold">Nama Barang</span>
        </div>

        <!-- ── ITEM ROWS ── -->
        <div class="flex items-start justify-between p-3 bg-white gap-4">

            <div class="flex-1 py-1">
                <div class="flex gap-4 items-start">
                    <span class="sj-value whitespace-nowrap text-base">
                        {{ $do->QTYZAK ?? '-' }} {{ $do->ITEMDESC }} {{ $do->QTY }} KG
                    </span>
                </div>

                <div class="mt-1">
                    <span class="sj-value text-base">
                        {{ $do->ITEM }}
                    </span>
                </div>

                @if($do->ITMCODE ?? null)
                <div class="mt-1">
                    <span class="sj-value text-gray-700 text-base">{{ $do->ITMCODE }}</span>
                </div>
                @endif
            </div>

            <div class="flex-shrink-0">
                <div id="qrcode" class="p-2 border border-gray-100 rounded-lg"></div>
            </div>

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
        <!-- URL mono text -->
        <p class="font-mono text-[10px] font-bold break-all">{{ $uploadUrl }}</p>
        <!-- ── DIVIDER ── -->
        <div class="border-t border-dashed border-gray-400 mt-2 mb-5"></div>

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
        <a href="{{ route('dsj.index') }}"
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
            width: 150,
            height: 150,
            colorDark: "#1f2937",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H
        });
    </script>

    <!-- ── DYNAMIC PRINT PAGE SIZE ──
         Mengukur tinggi asli kartu SJ lalu men-set ukuran @page
         supaya PERSIS setinggi konten. Ini yang menghilangkan sisa
         halaman putih kosong yang selama ini bikin kertas dot matrix
         kefeed sampai 2 lembar padahal isinya cuma setengah halaman. -->
    <script>
        (function () {
            var styleTag = null;

            function setPrintPageSize() {
                var card = document.querySelector('.sj-card');
                if (!card) return;

                var rect = card.getBoundingClientRect();
                // px -> inch (asumsi 96dpi), + sedikit buffer 0.05in biar aman
                var heightIn = (rect.height / 96) + 0.05;
                var widthIn = (rect.width / 96) + 0.05;

                styleTag = document.createElement('style');
                styleTag.id = 'dynamic-print-page-size';
                styleTag.textContent = '@page { size: ' + widthIn.toFixed(2) + 'in ' + heightIn.toFixed(2) + 'in; margin: 0; }';
                document.head.appendChild(styleTag);
            }

            function clearPrintPageSize() {
                if (styleTag && styleTag.parentNode) {
                    styleTag.parentNode.removeChild(styleTag);
                    styleTag = null;
                }
            }

            window.addEventListener('beforeprint', setPrintPageSize);
            window.addEventListener('afterprint', clearPrintPageSize);
        })();
    </script>
</body>

</html>