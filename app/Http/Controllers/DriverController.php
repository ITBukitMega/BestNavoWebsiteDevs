<?php
namespace App\Http\Controllers;

use App\Models\MasterLoginUser;
use App\Models\DriverSuratJalan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class DriverController extends Controller
{
    // ─── Auth ────────────────────────────────────────────────

    public function index()
    {
        if (session('driver_logged_in')) {
            return redirect()->route('driver.dashboard');
        }
        return view('driver.login_form');
    }

    public function login(Request $request)
    {
        $empId          = $request->EmpID;
        $plainPassword  = $request->Password;
        $hashedPassword = md5($plainPassword);

        $user = MasterLoginUser::where('EmpID', $empId)
            ->where('Password', $hashedPassword)
            ->where('Driver', 1)
            ->first();

        if ($user) {
            session([
                'driver_logged_in' => true,
                'driver_EmpID'     => $user->EmpID,
                'driver_EmpName'   => $user->EmpName ?? 'Driver',
            ]);

            return redirect()->route('driver.dashboard');
        }

        return back()->with('error', 'EmpID atau Password salah, atau akun bukan Driver');
    }

    public function logout()
    {
        session()->forget(['driver_logged_in', 'driver_EmpID', 'driver_EmpName']);
        return redirect()->route('driver.login_form');
    }

    // ─── Dashboard ───────────────────────────────────────────

    public function dashboard()
    {
        if (!session('driver_logged_in')) {
            return redirect()->route('driver.login_form')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $suratJalanList = DriverSuratJalan::where('driver_emp_id', session('driver_EmpID'))
            ->orderBy('uploaded_at', 'desc')
            ->get();

        $totalUpload = $suratJalanList->count();

        return view('driver.dashboard', compact('suratJalanList', 'totalUpload'));
    }

    // Surat Jalan

    public function suratJalan()
    {
        if (!session('driver_logged_in')) {
            return redirect()->route('driver.login_form')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        return view('driver.surat_jalan');
    }

    public function suratJalanStore(Request $request)
{
    if (!session('driver_logged_in')) {
        return redirect()->route('driver.login_form')
            ->with('error', 'Silakan login terlebih dahulu.');
    }

    $request->validate([
        'nama_perusahaan' => 'required|string|max:255',
        'delivery_date' => 'required|date',
        'no_polisi'       => 'required|string|max:20',
        'foto_base64'     => 'required|string',
    ], [
        'nama_perusahaan.required' => 'Nama perusahaan wajib diisi.',
        'delivery_date.required' => 'Delivery Date wajib diisi.',
        'no_polisi.required'       => 'Nomor polisi wajib diisi.',
        'foto_base64.required'     => 'Foto surat jalan wajib diambil.',
    ]);

    try {
        $empId = session('driver_EmpID');
        $now   = now();

        // Decode base64
        $base64  = $request->foto_base64;
        $base64  = preg_replace('/^data:image\/\w+;base64,/', '', $base64);
        $decoded = base64_decode($base64);

        $filename = $empId . '_' . $now->format('YmdHis') . '.jpg';
        $path     = 'surat-jalan/' . $filename;

        // Simpan ke storage/app/surat-jalan/
        Storage::put($path, $decoded);

        DriverSuratJalan::create([
            'driver_emp_id'   => $empId,
            'driver_name'     => session('driver_EmpName'),
            'delivery_date' => $request->delivery_date,
            'nama_perusahaan' => $request->nama_perusahaan,
            'no_polisi'       => strtoupper($request->no_polisi),
            'foto_path'       => $path,
            'uploaded_at'     => $now,
            'created_at'      => $now,
            'updated_at'      => $now,
        ]);

        return redirect()->route('driver.surat-jalan')
            ->with('success', 'Surat jalan berhasil diupload!');

    } catch (\Exception $e) {
        Log::error('Driver upload surat jalan error: ' . $e->getMessage());
        return back()->with('error', 'Gagal mengupload surat jalan. Silakan coba lagi.');
    }
}

    // ─── Lihat Foto (private, wajib login) ───────────────────

    public function lihatFoto($id)
    {
        // Cek session (cuma driver)
        $isDriver = session('driver_logged_in');
        $isAdmin  = session('logged_in');

        if (!$isDriver && !$isAdmin) {
            abort(403, 'Akses ditolak.');
        }

        $query = DriverSuratJalan::where('id', $id);

        // Kalau driver, hanya boleh lihat foto miliknya sendiri
        if ($isDriver) {
            $query->where('driver_emp_id', session('driver_EmpID'));
        }

//         public function lihatFoto($id)
// {
//     $suratJalan = DriverSuratJalan::findOrFail($id);
//     return redirect(Storage::disk('public')->url($suratJalan->foto_path));
// }

        $suratJalan = $query->firstOrFail();

        // File disimpan di storage/app/surat-jalan/
        $path = storage_path('app/private/' . $suratJalan->foto_path);

        if (!file_exists($path)) {
            abort(404, 'File tidak ditemukan.');
        }

        // Deteksi mime type otomatis
        $mimeType = mime_content_type($path);

        return response()->file($path, [
            'Content-Type'  => $mimeType,
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
            'Pragma'        => 'no-cache',
        ]);
    }
}