<?php
 
namespace App\Http\Controllers;
 
use App\Models\MasterLoginUser;
use App\Models\UserLogin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
 
class LoginController extends Controller
{
    // Default password yang harus diganti
    private const DEFAULT_PASSWORD = 'Cideng1417';
    
    public function index()
    {
        return view('login_form');
    }
    
    public function login(Request $request)
    {
        $empId = $request->EmpID;
        $plainPassword = $request->Password;
        $hashedPassword = md5($plainPassword);
 
        $user = MasterLoginUser::where('EmpID', $empId)
            ->where('Password', $hashedPassword)
            ->first();
 
        if ($user) {
            // Determine user role (priority: Admin > Contributor > Viewer)
            $role = 'viewer'; // default
            if ($user->Admin == 1) {
                $role = 'admin';
            } elseif ($user->Contributor == 1) {
                $role = 'contributor';
            }
 
            // Check if user is using default password
            $isDefaultPassword = ($plainPassword === self::DEFAULT_PASSWORD);
 
            // Module akses: ALL / ROAD / OCEAN. Default 'ALL' untuk user lama
            // yang belum punya nilai Module di database.
            $module = $user->Module ?: 'ALL';

            $shipSite = $user->ShipSite;
            // Simpan ke session dengan role information dan EmpName
            session([
                'logged_in' => true,
                'EmpID' => $user->EmpID,
                'EmpName' => $user->EmpName ?? 'User', // Ambil EmpName dari database
                'role' => $role,
                'is_admin' => $user->Admin == 1,
                'is_contributor' => $user->Contributor == 1,
                'is_viewer' => $user->Viewer == 1,
                'must_change_password' => $isDefaultPassword,
                'module' => $module,
                'ship_site' => $shipSite,
                'last_activity_at' => now(),
            ]);
 
            // Redirect to settings if using default password, otherwise to dashboard
            if ($isDefaultPassword) {
                return redirect()->route('settings')
                    ->with('force_password_change', true)
                    ->with('warning', 'You must change your default password before accessing the system.');
            }
 
            // User ROAD langsung diarahkan ke Road Shipments, bukan dashboard-db
            if ($module === 'ROAD') {
                return redirect()->route('road-shipments');
            }
 
            return redirect('/dashboard-db');
        } else {
            return back()->with('error', 'EmpID atau Password salah');
        }
    } 
 
    public function logout()
    {
        session()->flush();
        return redirect('/');
    }
}