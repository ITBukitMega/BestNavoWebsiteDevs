<?php

namespace App\Http\Controllers;

use App\Exports\DirectSuratJalanExport;
use App\Models\DirectSuratJalan;
use App\Models\ListDOValidated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class DirectSuratJalanController extends Controller
{
    /**
     * Admin: Halaman utama Direct SJ BukitMega
     * Semua data di-load sekaligus dan dikirim sebagai JSON ke view
     * Pagination ditangani di client-side (sessionStorage) → no reload per page
     */
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'active');
        $shipSite = session('ship_site', 'ALL'); // ambil ShipSite dari session login

        if ($tab === 'active') {
            $allActiveData = $this->buildActiveData($shipSite);
            $totalActive = count($allActiveData);

            return view('direct-surat-jalan.index', compact('tab', 'allActiveData', 'totalActive'));
        }

        if ($tab === 'completed') {
            $allCompletedData = $this->buildCompletedData($shipSite);
            $totalCompleted = count($allCompletedData);

            return view('direct-surat-jalan.index', compact('tab', 'allCompletedData', 'totalCompleted'));
        }
    }

    /**
     * Admin: Export DO BukitMega (Active/Completed) to Excel
     * Query yang sama persis dengan index() (bukan hasil paginasi client-side),
     * jadi export selalu berisi SELURUH data yang cocok dengan filter, bukan cuma 1 halaman.
     */
    public function export(Request $request)
    {
        $tab = $request->get('tab', 'active') === 'completed' ? 'completed' : 'active';
        $shipSite = session('ship_site', 'ALL');

        $rows = $tab === 'completed'
            ? $this->buildCompletedData($shipSite)
            : $this->buildActiveData($shipSite);

        $filename = 'delivery-order-bukitmega-' . $tab . '-' . now('Asia/Jakarta')->format('Ymd_His') . '.xlsx';

        return Excel::download(new DirectSuratJalanExport($tab, $rows), $filename);
    }

    /**
     * Tarik semua ListDOValidated + auto-generate token, gabung dengan status DirectSuratJalan.
     * Hanya DO yang masih pending (belum di-upload) yang dikembalikan.
     */
    private function buildActiveData(string $shipSite): array
    {
        // Ambil semua DO lalu deduplikasi per DELIVERYNO
        $doListAllQuery = ListDOValidated::orderByDesc('LICENSE_PLATE');

        // Filter ShipSite: kalau bukan ALL, tampilkan hanya sesuai site-nya
        if ($shipSite !== 'ALL') {
            $doListAllQuery->where('SHIPSITE', $shipSite);
        }

        $doListAll = $doListAllQuery->get()
            ->unique('DELIVERYNO')
            ->values();

        // Auto-generate token untuk DO yang belum punya
        $existingTokens = DirectSuratJalan::whereIn('delivery_no', $doListAll->pluck('DELIVERYNO'))
            ->get()
            ->keyBy('delivery_no');

        $toInsert = [];
        foreach ($doListAll as $do) {
            if (!isset($existingTokens[$do->DELIVERYNO])) {
                $toInsert[] = [
                    'token'       => Str::random(5),
                    'delivery_no' => $do->DELIVERYNO,
                    'is_used'     => false,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ];
            }
        }

        if (!empty($toInsert)) {
            foreach (array_chunk($toInsert, 100) as $chunk) {
                DirectSuratJalan::insert($chunk);
            }
            // Reload setelah insert
            $existingTokens = DirectSuratJalan::whereIn('delivery_no', $doListAll->pluck('DELIVERYNO'))
                ->get()
                ->keyBy('delivery_no');
        }

        // Build base URLs untuk QR dan Foto (tanpa ID, nanti di-replace di JS)
        $qrBaseUrl   = url('/dsj/__ID__/qr');
        $fotoBaseUrl = url('/dsj/foto/__ID__');

        // Gabungkan semua data menjadi array JSON untuk client-side
        return $doListAll->map(function ($do) use ($existingTokens, $qrBaseUrl, $fotoBaseUrl) {
            $sj = $existingTokens[$do->DELIVERYNO] ?? null;

            $qrUrl   = $sj ? str_replace('__ID__', $sj->id, $qrBaseUrl)   : null;
            $fotoUrl = $sj ? str_replace('__ID__', $sj->id, $fotoBaseUrl) : null;
            $uploadUrl = $sj ? route('direct.token.form', $sj->token) : null;

            return [
                'sj_id'       => $sj?->id,
                'token'       => $sj?->token,
                'is_used'     => (bool)($sj?->is_used ?? false),
                'uploaded_at' => $sj?->uploaded_at
                    ? Carbon::parse($sj->uploaded_at)->format('d M Y H:i')
                    : null,
                'foto_path'   => $sj?->foto_path,
                'lokasi_nama' => $sj?->lokasi_nama,
                'latitude'    => $sj?->latitude,
                'longitude'   => $sj?->longitude,
                'qr_url'      => $qrUrl,
                'upload_url'  => $uploadUrl,
                'foto_url'    => ($sj?->is_used && $sj?->foto_path) ? $fotoUrl : null,
                // DO fields
                'LICENSE_PLATE'  => $do->LICENSE_PLATE  ?? null,
                'DELIVERYNO'     => $do->DELIVERYNO     ?? null,
                'DELIVERYDATE'   => $do->DELIVERYDATE
                    ? Carbon::parse($do->DELIVERYDATE)->format('d M Y')
                    : null,
                'SONO'           => $do->SONO           ?? null,
                'CUSTOMER'       => $do->CUSTOMER       ?? null,
                'ITEM'           => $do->ITEM           ?? null,
                'SALES'          => $do->SALES          ?? null,
                'QTY'            => number_format($do->QTY, 0, '.', ',')            ?? null,
                'SHIPSITE'       => $do->SHIPSITE       ?? null,
                'ANGKUTAN'       => $do->ANGKUTAN       ?? null,
                'ADMINWRH'       => $do->ADMINWRH       ?? null,
                'DRIVER'         => $do->DRIVER         ?? null,
                'WAREHOUSE'      => $do->WAREHOUSE      ?? null,
                // search index (lowercase semua field penting)
                'search'         => strtolower(implode(' ', [
                    $do->DELIVERYNO ?? '',
                    $do->CUSTOMER   ?? '',
                    $do->DRIVER     ?? '',
                    $do->PLATNO     ?? '',
                    $do->SONO       ?? '',
                    $do->LICENSE_PLATE ?? '',
                    $do->SHIPSITE ?? '',
                    $do->DELIVERYDATE ?? '',
                    $do->ITEM ?? '',
                    $do->ANGKUTAN ?? '',
                    $do->ADMINWRH ?? '',
                    $do->SALES ?? '',
                ])),
            ];
        })
            ->reject(fn($row) => $row['is_used']) // hanya tampilkan yang masih active/pending, yang sudah completed cukup di tab Completed
            ->values()->toArray();
    }

    /**
     * Tarik semua DirectSuratJalan (is_used=1), sudah berisi snapshot detail DO
     * yang di-copy saat upload (lihat tokenUploadStore()).
     */
    private function buildCompletedData(string $shipSite): array
    {
        $query = DirectSuratJalan::where('is_used', true);

        // Filter ShipSite: kalau bukan ALL, tampilkan hanya sesuai site-nya
        if ($shipSite !== 'ALL') {
            $query->where('ship_site', $shipSite);
        }

        // filter shipsite sesuai login user
        if (session('shipsite')) {
            $query->where('shipsite', session('shipsite'));
        }

        $allSj = $query->orderByDesc('uploaded_at')->get();

        $fotoBaseUrl = url('/dsj/foto/__ID__');

        return $allSj->map(function ($sj) use ($fotoBaseUrl) {
            $fotoUrl = str_replace('__ID__', $sj->id, $fotoBaseUrl);

            return [
                'sj_id'         => $sj->id,
                'delivery_no'   => $sj->delivery_no,
                'foto_path'     => $sj->foto_path,
                'foto_url'      => $sj->foto_path ? $fotoUrl : null,
                'lokasi_nama'   => $sj->lokasi_nama,
                'latitude'      => $sj->latitude,
                'longitude'     => $sj->longitude,
                'uploaded_at'   => $sj->uploaded_at
                    ? Carbon::parse($sj->uploaded_at)->format('d M Y|H:i')
                    : null,
                'LICENSE_PLATE' => $sj->license_plate,
                'DELIVERYDATE'  => $sj->delivery_date
                    ? Carbon::parse($sj->delivery_date)->format('d M Y')
                    : null,
                'SONO'      => $sj->sono,
                'CUSTOMER'  => $sj->customer,
                'ITEM'      => $sj->item,
                'QTY'       => $sj->qty,
                'ANGKUTAN'  => $sj->angkutan,
                'SHIPSITE' => $sj->ship_site,
                'DRIVER'    => $sj->driver,
                'SALES'    => $sj->sales,
                'ADMINWRH' => $sj->warehouse,
                'search'    => strtolower(implode(' ', [
                    $sj->delivery_no ?? '',
                    $sj->customer    ?? '',
                    $sj->driver      ?? '',
                    $sj->sono       ?? '',
                    $sj->license_plate ?? '',
                    $sj->ship_site ?? '',
                    $sj->qty ?? '',
                    $sj->angkutan ?? '',
                    $sj->warehouse ?? '',
                    $sj->delivery_date ?? '',
                    $sj->sales ?? '',

                ])),
            ];
        })->values()->toArray();
    }

    /**
     * Admin: Tampilkan QR Code untuk satu DO
     */
    public function showQr($id)
    {
        $sj        = DirectSuratJalan::findOrFail($id);
        $do        = ListDOValidated::where('DELIVERYNO', $sj->delivery_no)->firstOrFail();
        $uploadUrl = route('direct.token.form', $sj->token);

        return view('direct-surat-jalan.qr', compact('sj', 'do', 'uploadUrl'));
    }

    /**
     * Admin: Reset token (generate ulang) untuk satu DO
     */
    public function resetToken($id)
    {
        $sj = DirectSuratJalan::findOrFail($id);

        if ($sj->is_used) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Cannot reset a token that has already been used.',
            ], 422);
        }

        $sj->update([
            'token'      => Str::random(10),
            'updated_at' => now(),
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Token has been reset successfully.',
        ]);
    }

    /**
     * Public (Driver): Form upload via token
     */
    public function tokenUploadForm($token)
    {
        $sj = DirectSuratJalan::where('token', $token)->first();

        if (!$sj) {
            abort(404, 'Link is not valid.');
        }

        if ($sj->is_used) {
            $do = ListDOValidated::where('DELIVERYNO', $sj->delivery_no)->first();
            return view('direct-surat-jalan.token-expired', compact('sj', 'do'));
        }

        $do = ListDOValidated::where('DELIVERYNO', $sj->delivery_no)->firstOrFail();
        return view('direct-surat-jalan.token-upload', compact('sj', 'do'));
    }

    /**
     * Public (Driver): Submit upload via token
     */
    public function tokenUploadStore(Request $request, $token)
    {
        $sj = DirectSuratJalan::where('token', $token)->first();

        if (!$sj || $sj->is_used) {
            abort(403);
        }

        $request->validate([
            'foto_base64' => 'required|string',
            'latitude'    => 'nullable|numeric',
            'longitude'   => 'nullable|numeric',
            'lokasi_nama' => 'nullable|string|max:500',
        ]);

        try {
            $now     = Carbon::now('Asia/Jakarta');
            $base64  = preg_replace('/^data:image\/\w+;base64,/', '', $request->foto_base64);
            $decoded = base64_decode($base64);

            $filename = 'direct_sj_' . $sj->id . '_' . $now->format('YmdHis') . '.jpg';
            $path     = 'dsj/' . $filename;
            Storage::put($path, $decoded);

            $do = ListDOValidated::where('DELIVERYNO', $sj->delivery_no)->first();
            $sj->update([
                'foto_path'   => $path,
                'uploaded_at' => $now,
                'is_used'     => true,
                'expired_at'  => $now,
                'updated_at'  => $now,
                'latitude'    => $request->latitude,
                'longitude'   => $request->longitude,
                'lokasi_nama' => $request->lokasi_nama,
                'license_plate'   => $do?->LICENSE_PLATE,
                'delivery_date'   => $do?->DELIVERYDATE,
                'shipment_date'   => $do?->SHIPMENTDATE,
                'sono'            => $do?->SONO,
                'customer'        => $do?->CUSTOMER,
                'item'            => $do?->ITEM,
                'qty'             => $do?->QTY,
                'sales'           => $do?->SALES,
                'ship_site'       => $do?->SHIPSITE,
                'angkutan'        => $do?->ANGKUTAN,
                'driver'          => $do?->DRIVER,
                'pono'            => $do?->POCUSTBM,
                'qty_zak'         => $do?->QTYZAK,
                'item_desc'       => $do?->ITEMDESC,
                'admin_warehouse' => $do?->ADMINWRH,
                'ship_to_address' => $do?->SHIPTOADDRESS,
                'warehouse'       => $do?->WAREHOUSE,
            ]);
            return view('direct-surat-jalan.token-success', compact('sj', 'do'));
        } catch (\Exception $e) {
            Log::error('Direct SJ upload error: ' . $e->getMessage());
            return back()->with('error', 'Upload failed. Please try again.');
        }
    }

    /**
     * Admin: Lihat foto hasil upload
     */
    public function lihatFoto($id)
    {
        if (!session('logged_in') && !session('driver_logged_in')) {
            abort(403);
        }

        $sj   = DirectSuratJalan::findOrFail($id);
        $path = storage_path('app/private/' . $sj->foto_path);

        if (!file_exists($path)) {
            abort(404);
        }

        return response()->file($path, [
            'Content-Type'  => mime_content_type($path),
            'Cache-Control' => 'no-store',
        ]);
    }
}
