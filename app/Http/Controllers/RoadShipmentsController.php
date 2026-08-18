<?php

namespace App\Http\Controllers;

use App\Exports\RoadSuratJalanExport;
use App\Models\RoadSuratJalan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\Log as LogModel;
use Maatwebsite\Excel\Facades\Excel;

class RoadShipmentsController extends Controller
{
    // Admin: Halaman utama Road Shipments
    public function index()
    {
        return view('road-shipments.index');
    }

    // Admin: List Surat Jalan
    public function suratJalanIndex(Request $request)
    {
        $tab = $request->get('tab', 'active');

        if ($tab === 'active') {
            $list = RoadSuratJalan::where('is_used', 0)
                ->orderBy('created_at', 'desc')
                ->get();

            $totalActive = $list->count();

            $allActiveData = $list->map(function ($item) {
                return [
                    'id'            => $item->id,
                    'address'         => $item->address,
                    'delivery_date' => $item->delivery_date ? Carbon::parse($item->delivery_date)->format('d M Y') : null,
                    // kolom di DB namanya po/so_number (ada tanda "/"), jadi wajib akses pakai ['...'] bukan ->
                    'po_number'     => $item['po/so_number'],
                    'product'    => $item->product,
                    'qty'     => $item->qty,
                    'pt_tujuan'     => $item->pt_tujuan,
                    'pengirim'      => $item->pengirim,
                    'site'          => $item->site,
                    'is_used'       => (bool) $item->is_used,
                    'lokasi_nama'   => $item->lokasi_nama,
                    'latitude'      => $item->latitude,
                    'longitude'     => $item->longitude,
                    'sales'         => $item->sales,
                    'created_at'    => $item->created_at ? Carbon::parse($item->created_at)->format('d M Y H:i') : null,
                    'qr_url'        => route('road-shipments.surat-jalan.qr', $item->id),
                    'search'        => strtolower(implode(' ', [
                        $item->address ?? '',
                        $item['po/so_number'] ?? '',
                        $item->product ?? '',
                        $item->qty ?? '',
                        $item->pt_tujuan ?? '',
                        $item->pengirim ?? '',
                        $item->site ?? '',
                        $item->sales ?? '',
                    ])),
                ];
            })->values()->toArray();

            return view('road-shipments.surat-jalan', compact('tab', 'allActiveData', 'totalActive'));
        }

        // tab === 'completed'
        $list = RoadSuratJalan::where('is_used', 1)
            ->orderByDesc('uploaded_at')
            ->get();

        $totalCompleted = $list->count();

        $allCompletedData = $list->map(function ($item) {
            return [
                'id'            => $item->id,
                'address'         => $item->address,
                'delivery_date' => $item->delivery_date ? Carbon::parse($item->delivery_date)->format('d M Y') : null,
                'po_number'     => $item['po/so_number'],
                'product'    => $item->product,
                'qty'     => $item->qty,
                'pt_tujuan'     => $item->pt_tujuan,
                'pengirim'      => $item->pengirim,
                'site'          => $item->site,
                'lokasi_nama'   => $item->lokasi_nama,
                'latitude'      => $item->latitude,
                'longitude'     => $item->longitude,
                'sales'         => $item->sales,
                'uploaded_at'   => $item->uploaded_at ? Carbon::parse($item->uploaded_at)->format('d M Y|H:i') : null,
                'foto_path'     => $item->foto_path,
                'foto_url'      => $item->foto_path ? route('road-shipments.foto', $item->id) : null,
                'search'        => strtolower(implode(' ', [
                    $item->address ?? '',
                    $item['po/so_number'] ?? '',
                    $item->product ?? '',
                    $item->qty ?? '',
                    $item->pt_tujuan ?? '',
                    $item->pengirim ?? '',
                    $item->site ?? '',
                    $item->sales ?? '',
                ])),
            ];
        })->values()->toArray();

        return view('road-shipments.surat-jalan', compact('tab', 'allCompletedData', 'totalCompleted'));
    }

    // Admin: Export Surat Jalan (Active/Completed) to Excel, termasuk link QR Code per baris
    public function suratJalanExport(Request $request)
    {
        $tab = $request->get('tab', 'active') === 'completed' ? 'completed' : 'active';
        $filename = 'direct-delivery-order-' . $tab . '-' . now('Asia/Jakarta')->format('Ymd_His') . '.xlsx';

        return Excel::download(new RoadSuratJalanExport($tab), $filename);
    }

    // Admin: Store Surat Jalan + Generate Token
    public function suratJalanStore(Request $request)
    {
        // Viewer tidak boleh create Surat Jalan
        if (session('is_viewer') && !session('is_admin') && !session('is_contributor')) {
            return redirect()->back()->with('error', 'You do not have permission to create Surat Jalan.');
        }

        $request->validate([
            'product' => 'required|string|max:100',
            'po/so_number' => 'required|string|max:100',
            'pengirim'  => 'required|string|max:100',
            'site'      => 'required|string|max:100',
            'delivery_date' => 'required|date',
            'qty'  => 'required|string|max:20',
            'pt_tujuan'  => 'required|string|max:255',
            'address'      => 'required|string|max:100',
            'sales'        => 'required|string|max:100',
        ]);

        $token = Str::random(10); // Token aman, unik

        $sj = RoadSuratJalan::create([
            'token'              => $token,
            'product'         => $request->product,
            'delivery_date'         => $request->delivery_date,
            // ada "/" di nama field-nya, ga bisa pake $request->po_number langsung
            'po/so_number'       => $request->input('po/so_number'),
            'pengirim'           => $request->pengirim,
            'site'               => $request->site,
            'qty'          => strtoupper($request->qty),
            'pt_tujuan'          => $request->pt_tujuan,
            'address'              => $request->address,
            'sales'             => $request->sales,
            'created_by_emp_id'  => session('EmpID'),
            'created_by_name'    => session('EmpName'),
            'is_used'            => 0,
            'created_at'         => Carbon::now('Asia/Jakarta'),
            'updated_at'         => now(),
        ]);

        return redirect()->route('road-shipments.surat-jalan.qr', $sj->id)
            ->with('success', 'Surat Jalan berhasil dibuat. Scan QR Code di bawah.');
    }

    // Admin: Tampilkan QR Code 
    public function showQr($id)
    {
        $sj = RoadSuratJalan::findOrFail($id);
        $uploadUrl = route('road.token.form', $sj->token);
        return view('road-shipments.qr', compact('sj', 'uploadUrl'));
    }

    // Admin: Delete
    public function suratJalanDelete($id)
    {
        // Viewer tidak boleh delete Surat Jalan
        if (session('is_viewer') && !session('is_admin') && !session('is_contributor')) {
            return response()->json(['status' => 'error', 'message' => 'You do not have permission to delete Surat Jalan.'], 403);
        }

        $sj = RoadSuratJalan::findOrFail($id);
        $bookingNumber = RoadSuratJalan::where('id', $id)->value('address');
        if ($sj->foto_path) {
            Storage::delete($sj->foto_path);
        }
        LogModel::create([
            'EmpID' => session('EmpID'),
            'EmpName' => session('EmpName'),
            'Action' => 'Delete',
            'BookingNumber' => $bookingNumber,
            'CreatedAt' => Carbon::now('Asia/Jakarta')
        ]);
        $sj->delete();

        return response()->json(['status' => 'success', 'message' => 'Surat Jalan deleted.']);
    }

    // Public (Driver): Form Upload via Token
    public function tokenUploadForm($token)
    {
        $sj = RoadSuratJalan::where('token', $token)->first();

        if (!$sj) {
            abort(404, 'Link tidak valid.');
        }

        if ($sj->is_used) {
            return view('road-shipments.token-expired', compact('sj'));
        }

        return view('road-shipments.token-upload', compact('sj'));
    }

    // Public (Driver): Submit Upload via Token
    public function tokenUploadStore(Request $request, $token)
    {
        $sj = RoadSuratJalan::where('token', $token)->first();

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

            $filename = 'road_sj_' . $sj->id . '_' . $now->format('YmdHis') . '.jpg';
            $path     = 'road-surat-jalan/' . $filename;
            Storage::put($path, $decoded);

            $sj->update([
                'foto_path'   => $path,
                'uploaded_at' => $now,
                'is_used'     => 1,
                'expired_at'  => $now,
                'updated_at'  => $now,
                'latitude'    => $request->latitude,
                'longitude'   => $request->longitude,
                'lokasi_nama' => $request->lokasi_nama,
            ]);

            return view('road-shipments.token-success', compact('sj'));
        } catch (\Exception $e) {
            Log::error('Road SJ upload error: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengupload. Coba lagi.');
        }
    }

    // Admin: Lihat Foto 
    public function lihatFoto($id)
    {
        if (!session('logged_in') && !session('driver_logged_in')) {
            abort(403);
        }

        $sj   = RoadSuratJalan::findOrFail($id);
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