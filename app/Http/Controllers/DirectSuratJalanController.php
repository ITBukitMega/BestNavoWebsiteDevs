<?php

namespace App\Http\Controllers;

use App\Models\DirectSuratJalan;
use App\Models\ListDOValidated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DirectSuratJalanController extends Controller
{
    /**
     * Admin: Halaman utama Direct SJ BukitMega
     * Tab 1 (active)    → data dari ListDOValidated + auto-generate token
     * Tab 2 (completed) → data dari DirectSuratJalan where is_used = 1
     *                      di-join ke ListDOValidated untuk detail DO
     */
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'active'); // 'active' | 'completed'

        /* ─────────────────────────────────────────
         *  TAB: COMPLETED
         *  Tarik langsung dari DirectSuratJalan
         * ───────────────────────────────────────── */
        if ($tab === 'completed') {
            $completedList = DirectSuratJalan::where('is_used', true)
                ->orderByDesc('uploaded_at')
                ->paginate(20)
                ->withQueryString();

            // Kumpulkan semua delivery_no supaya bisa di-eager "load" DO-nya
            $deliveryNos = $completedList->pluck('delivery_no')->filter()->unique();

            $doMap = ListDOValidated::whereIn('DELIVERYNO', $deliveryNos)
                ->get()
                ->keyBy('DELIVERYNO');

            return view('direct-surat-jalan.index', compact('tab', 'completedList', 'doMap'));
        }

        /* ─────────────────────────────────────────
         *  TAB: ACTIVE
         *  Tarik dari ListDOValidated + auto-generate token
         * ───────────────────────────────────────── */

        // Ambil semua DO lalu deduplikasi per DELIVERYNO
        $doListAll = ListDOValidated::orderByDesc('LICENSE_PLATE')
            ->get()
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
                    'token'       => Str::random(48),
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

        // Gabungkan DO + token menjadi collection lalu paginate manual
        $merged = $doListAll->map(function ($do) use ($existingTokens) {
            $sj = $existingTokens[$do->DELIVERYNO] ?? null;
            return (object) [
                'do'          => $do,
                'token'       => $sj?->token,
                'sj_id'       => $sj?->id,
                'is_used'     => $sj?->is_used ?? false,
                'uploaded_at' => $sj?->uploaded_at,
                'foto_path'   => $sj?->foto_path,
                'lokasi_nama' => $sj?->lokasi_nama,
                'latitude'    => $sj?->latitude,
                'longitude'   => $sj?->longitude,
            ];
        });

        // Manual pagination dari collection
        $perPage     = 20;
        $currentPage = $request->get('page', 1);
        $total       = $merged->count();
        $items       = $merged->forPage($currentPage, $perPage)->values();

        // Bungkus dengan LengthAwarePaginator
        $list = new \Illuminate\Pagination\LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $currentPage,
            [
                'path'  => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('direct-surat-jalan.index', compact('tab', 'list'));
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
            'token'      => Str::random(48),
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
            $path     = 'direct-surat-jalan/' . $filename;
            Storage::put($path, $decoded);

            $sj->update([
                'foto_path'   => $path,
                'uploaded_at' => $now,
                'is_used'     => true,
                'expired_at'  => $now,
                'updated_at'  => $now,
                'latitude'    => $request->latitude,
                'longitude'   => $request->longitude,
                'lokasi_nama' => $request->lokasi_nama,
            ]);

            $do = ListDOValidated::where('DELIVERYNO', $sj->delivery_no)->first();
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