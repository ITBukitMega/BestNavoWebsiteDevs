<?php

namespace App\Http\Controllers;

use App\Models\Settings;
use App\Models\MasterLoginAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SettingsController extends Controller
{
    public function index()
    {
        $isAdmin = session('is_admin', false);
        $role = session('role', 'viewer');
        $mustChangePassword = session('must_change_password', false);
        $forcePasswordChange = session('force_password_change', false);

        // [ShipsGo] Info-only buat kartu "Auto Refresh" - cuma nampilin jadwal 30 menit dan
        // waktu refresh terakhir, cron shipsgo:refresh jalan sendiri di backend.
        $shipsgoRefresh = [
            'summary' => Settings::get('shipsgo_refresh_summary', []),
        ];

        return view('settings', compact(
            'isAdmin',
            'role',
            'mustChangePassword',
            'forcePasswordChange',
            'shipsgoRefresh'
        ));
    }

    /**
     * Change user password
     */
    public function changePassword(Request $request)
    {
        try {
            // Validate input
            $request->validate([
                'current_password' => 'required',
                'new_password' => [
                    'required',
                    'min:8',
                    'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/',
                    'different:current_password'
                ],
                'confirm_password' => 'required|same:new_password'
            ], [
                'new_password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, and one number.',
                'new_password.min' => 'Password must be at least 8 characters long.',
                'new_password.different' => 'New password must be different from current password.',
                'confirm_password.same' => 'Password confirmation does not match.'
            ]);

            $empId = session('EmpID');
            $currentPassword = md5($request->current_password);
            $newPassword = $request->new_password;
            $newPasswordHash = md5($newPassword);

            // Check if new password is the default password
            if ($newPassword === 'Cideng1417') {
                return response()->json([
                    'success' => false,
                    'message' => 'You cannot use the default password "Cideng1417". Please choose a different password.'
                ], 422);
            }

            // Verify current password using MasterLoginAccess (the actual table)
            $user = MasterLoginAccess::where('EmpID', $empId)
                ->where('Password', $currentPassword)
                ->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Current password is incorrect.'
                ], 422);
            }

            // Update password in MasterLoginAccess table
            $user->Password = $newPasswordHash;
            $user->save();

            // Clear force password change flag from session
            session()->forget('must_change_password');

            Log::info("Password changed successfully", [
                'EmpID' => $empId,
                'timestamp' => Carbon::now('Asia/Jakarta')
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Password changed successfully! You can now access all features.'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error("Password change error: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to change password: ' . $e->getMessage()
            ], 500);
        }
    }
}
