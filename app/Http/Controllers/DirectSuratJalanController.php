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
     * Auto-generate token untuk setiap DO yang belum punya token.
     */
    public function index()
    {
        // Ambil semua DO dari ListDOValidated
        $doList = ListDOValidated::orderByDesc('LICENSE_PLATE')
            ->get()
            ->unique('DELIVERYNO')
            ->values();

        // Ambil semua token yang sudah ada, keyed by delivery_no
        // Ambil semua record DirectSuratJalan, keyed by delivery_no
        $existingTokens = DirectSuratJalan::all()->keyBy('delivery_no');

        // Auto-generate token untuk DO yang belum punya
        $toInsert = [];
        foreach ($doList as $do) {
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
            // Insert in chunks to avoid huge queries
            foreach (array_chunk($toInsert, 100) as $chunk) {
                DirectSuratJalan::insert($chunk);
            }
            // Reload after insert
            $existingTokens = DirectSuratJalan::all()->keyBy('delivery_no');
        }

        // Gabungkan data DO dengan token-nya
        $list = $doList->map(function ($do) use ($existingTokens) {
            $sj = $existingTokens[$do->DELIVERYNO] ?? null;
            return (object) [
                'do'    => $do,
                'token' => $sj?->token,
                'sj_id' => $sj?->id,
                'is_used'     => $sj?->is_used ?? false,
                'uploaded_at' => $sj?->uploaded_at,
                'foto_path'   => $sj?->foto_path,
                'lokasi_nama' => $sj?->lokasi_nama,
                'latitude'    => $sj?->latitude,
                'longitude'   => $sj?->longitude,
            ];
        });

        return view('direct-surat-jalan.index', compact('list'));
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

        // Hanya boleh reset kalau belum digunakan
        if ($sj->is_used) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Tidak dapat reset token yang sudah digunakan.',
            ], 422);
        }

        $sj->update([
            'token'      => Str::random(48),
            'updated_at' => now(),
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Token berhasil di-reset.',
        ]);
    }

    /**
     * Public (Driver): Form upload via token
     */
    public function tokenUploadForm($token)
    {
        $sj = DirectSuratJalan::where('token', $token)->first();

        if (!$sj) {
            abort(404, 'Link tidak valid.');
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
            return back()->with('error', 'Gagal mengupload. Coba lagi.');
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
