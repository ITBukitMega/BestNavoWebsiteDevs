<?php

namespace App\Http\Controllers;

use App\Models\Settings;
use App\Models\MstTracking;
use App\Models\API_Container;
use App\Models\API_Events;
use App\Models\API_Locations;
use App\Models\API_Route;
use App\Models\API_Vessel;
use App\Models\MasterLoginAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class SettingsController extends Controller
{
    // Searates API Configuration
    private const API_KEY = 'K-829DE0E6-4A19-4555-B774-7E88FCA5C640';
    private const API_URL = 'https://tracking.searates.com/tracking';
    private const TIMEOUT = 300;
    private const RATE_LIMIT_REQUESTS = 100;
    private const RATE_LIMIT_WINDOW = 20;

    public function index()
    {
        $isAdmin = session('is_admin', false);
        $role = session('role', 'viewer');
        $mustChangePassword = session('must_change_password', false);
        $forcePasswordChange = session('force_password_change', false);

        // auto_refresh_time selalu tepat 2 jadwal per hari (fixed, tidak bisa nambah/kurang)
        $defaultRefreshTimes = ['08:00', '15:00'];
        $refreshTimes = Settings::get('auto_refresh_time', $defaultRefreshTimes);
        if (!is_array($refreshTimes)) {
            $refreshTimes = [$refreshTimes]; // jaga2 data lama masih format string tunggal
        }
        // Kunci ke tepat 2 elemen: potong kalau data lama lebih dari 2, isi default kalau kurang
        for ($i = count($refreshTimes); $i < 2; $i++) {
            $refreshTimes[] = $defaultRefreshTimes[$i] ?? '08:00';
        }
        $refreshTimes = array_slice($refreshTimes, 0, 2);

        $settings = [
            'auto_refresh_enabled' => Settings::get('auto_refresh_enabled', false),
            'auto_refresh_time' => $refreshTimes,
            'last_refresh_at' => Settings::get('last_refresh_at'),
            'last_refresh_status' => Settings::get('last_refresh_status', 'pending'),
            'last_refresh_summary' => Settings::get('last_refresh_summary', []),
            'refresh_delay_seconds' => Settings::get('refresh_delay_seconds', 0.2),
            'max_concurrent_refresh' => Settings::get('max_concurrent_refresh', 100),
        ];

        $pendingRefreshCount = MstTracking::where(function($query) {
            $query->where('status', '!=', 'DELIVERED')
                  ->orWhereNull('status');
        })->count();

        return view('settings', compact(
            'settings', 
            'pendingRefreshCount', 
            'isAdmin', 
            'role',
            'mustChangePassword',
            'forcePasswordChange'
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

    public function update(Request $request)
    {
        if (!session('is_admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Only Admin can modify settings.',
            ], 403);
        }

        try {
            $request->validate([
                'auto_refresh_enabled' => 'required|boolean',
                // Selalu tepat 2 jadwal refresh per hari, tidak boleh kurang/lebih
                'auto_refresh_time'    => 'required|array|size:2',
                'auto_refresh_time.*'  => 'required|date_format:H:i',
            ]);

            Settings::set('auto_refresh_enabled', $request->auto_refresh_enabled);
            Settings::set('auto_refresh_time', array_values($request->auto_refresh_time));
            Settings::set('refresh_delay_seconds', 0.2);
            Settings::set('max_concurrent_refresh', 100);

            Log::info("Settings updated", [
                'EmpID' => session('EmpID'),
                'role' => session('role'),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Settings saved successfully!',
            ]);

        } catch (\Exception $e) {
            Log::error("Error updating settings: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to save settings: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Manual refresh - FIXED VERSION with proper async handling
     */
    public function manualRefresh(Request $request)
    {
        if (!session('is_admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Only Admin can perform manual refresh.',
            ], 403);
        }

        try {
            $currentStatus = Settings::get('last_refresh_status', 'pending');
            if ($currentStatus === 'running') {
                return response()->json([
                    'success' => false,
                    'message' => 'Refresh is already running.',
                ], 400);
            }

            $progressKey = 'refresh_progress_' . time();
            
            Cache::put($progressKey, [
                'status' => 'starting',
                'progress' => 0,
                'total' => 0,
                'processed' => 0,
                'failed' => 0,
                'message' => 'Initializing refresh...'
            ], 3600);

            Settings::set('last_refresh_status', 'running');
            Settings::set('last_refresh_at', Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s'));
            Settings::set('current_progress_key', $progressKey);

            Log::info("Manual refresh initiated", [
                'EmpID' => session('EmpID'),
                'progress_key' => $progressKey
            ]);

            // ===== FIX: Execute synchronously with proper timeout handling =====
            set_time_limit(600); // 10 minutes
            
            // Execute refresh immediately in this request
            $this->executeRefreshSync($progressKey);

            return response()->json([
                'success' => true,
                'message' => 'Refresh started!',
                'status' => 'running',
                'progress_key' => $progressKey
            ]);

        } catch (\Exception $e) {
            Log::error("Manual refresh error: " . $e->getMessage());
            Settings::set('last_refresh_status', 'failed');
            
            return response()->json([
                'success' => false,
                'message' => 'Manual refresh failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getRefreshStatus()
    {
        $status = Settings::get('last_refresh_status', 'pending');
        $summary = Settings::get('last_refresh_summary', []);
        $lastRefresh = Settings::get('last_refresh_at');
        $progressKey = Settings::get('current_progress_key');

        $progress = null;
        if ($progressKey && Cache::has($progressKey)) {
            $progress = Cache::get($progressKey);
        }

        return response()->json([
            'status' => $status,
            'last_refresh_at' => $lastRefresh,
            'summary' => $summary,
            'progress' => $progress,
        ]);
    }

    /**
     * ===== FIX: Synchronous execution instead of background =====
     */
    private function executeRefreshSync($progressKey)
    {
        $startTime = Carbon::now('Asia/Jakarta');
        
        try {
            Log::info("=== Starting refresh (sync mode) ===");
            
            $pendingShipments = MstTracking::where(function($query) {
                $query->where('status', '!=', 'DELIVERED')
                      ->orWhereNull('status');
            })->pluck('blnumber')->toArray();

            if (empty($pendingShipments)) {
                Log::info("No pending shipments");
                
                Settings::set('last_refresh_status', 'completed');
                Settings::set('last_refresh_summary', [
                    'total' => 0,
                    'processed' => 0,
                    'failed' => 0,
                    'duration' => '0s'
                ]);

                Cache::put($progressKey, [
                    'status' => 'completed',
                    'progress' => 100,
                    'total' => 0,
                    'processed' => 0,
                    'failed' => 0,
                    'message' => 'No pending shipments'
                ], 3600);

                return;
            }

            Log::info("Total pending: " . count($pendingShipments));

            $chunkSize = 100;
            $allResults = ['processed' => [], 'failed' => []];
            
            foreach (array_chunk($pendingShipments, $chunkSize) as $chunkIndex => $chunk) {
                Log::info("Processing chunk " . ($chunkIndex + 1));
                
                $chunkResults = $this->refreshShipments($chunk, $progressKey);
                
                $allResults['processed'] = array_merge($allResults['processed'], $chunkResults['processed']);
                $allResults['failed'] = array_merge($allResults['failed'], $chunkResults['failed']);
                
                if ($chunkIndex < ceil(count($pendingShipments) / $chunkSize) - 1) {
                    sleep(2);
                }
            }

            $endTime = Carbon::now('Asia/Jakarta');
            $duration = $startTime->diffInSeconds($endTime);

            $summary = [
                'total' => count($pendingShipments),
                'processed' => count($allResults['processed']),
                'failed' => count($allResults['failed']),
                'duration' => $duration . 's',
                'completed_at' => $endTime->format('Y-m-d H:i:s')
            ];

            Settings::set('last_refresh_status', 'completed');
            Settings::set('last_refresh_summary', $summary);

            Cache::put($progressKey, [
                'status' => 'completed',
                'progress' => 100,
                'total' => count($pendingShipments),
                'processed' => count($allResults['processed']),
                'failed' => count($allResults['failed']),
                'message' => 'Refresh completed!'
            ], 3600);

            Log::info("=== Refresh completed ===", $summary);

        } catch (\Exception $e) {
            Log::error("Refresh error: " . $e->getMessage());
            Settings::set('last_refresh_status', 'failed');
            
            Cache::put($progressKey, [
                'status' => 'failed',
                'message' => 'Refresh failed: ' . $e->getMessage()
            ], 3600);
        }
    }

    private function refreshShipments(array $blNumbers, string $progressKey)
    {
        $results = ['processed' => [], 'failed' => []];
        $delayMicroseconds = 200000; // 0.2s
        $windowStart = microtime(true);
        $requestsInWindow = 0;
        $windowDuration = 20;

        foreach ($blNumbers as $index => $blNumber) {
            try {
                $elapsed = microtime(true) - $windowStart;
                
                if ($elapsed >= $windowDuration) {
                    $windowStart = microtime(true);
                    $requestsInWindow = 0;
                }

                if ($requestsInWindow >= self::RATE_LIMIT_REQUESTS) {
                    $waitTime = $windowDuration - $elapsed;
                    if ($waitTime > 0) {
                        Log::info("Rate limit, waiting {$waitTime}s");
                        sleep((int)ceil($waitTime));
                        $windowStart = microtime(true);
                        $requestsInWindow = 0;
                    }
                }

                Log::info("Refreshing BL: {$blNumber} ({$requestsInWindow}/100)");
                
                $response = Http::timeout(self::TIMEOUT)
                    ->get(self::API_URL, [
                        'api_key' => self::API_KEY,
                        'number' => $blNumber
                    ]);

                $requestsInWindow++;

                if ($response->successful()) {
                    $data = $response->json();
                    
                    if ($this->updateTrackingData($blNumber, $data)) {
                        $results['processed'][] = $blNumber;
                        Log::info("✓ Success: {$blNumber}");
                    } else {
                        $results['failed'][] = $blNumber;
                        Log::warning("✗ Failed update: {$blNumber}");
                    }
                } else {
                    $results['failed'][] = $blNumber;
                    
                    if ($response->status() === 429) {
                        Log::warning("⚠ Rate limit hit");
                        sleep(20);
                        $windowStart = microtime(true);
                        $requestsInWindow = 0;
                    }
                }

                // Update progress
                $progressPercent = (int)(($index + 1) / count($blNumbers) * 100);
                
                Cache::put($progressKey, [
                    'status' => 'processing',
                    'progress' => $progressPercent,
                    'total' => count($blNumbers),
                    'processed' => count($results['processed']),
                    'failed' => count($results['failed']),
                    'current_bl' => $blNumber,
                    'message' => "Processing " . ($index + 1) . "/" . count($blNumbers)
                ], 3600);

                usleep($delayMicroseconds);

            } catch (\Exception $e) {
                $results['failed'][] = $blNumber;
                Log::error("✗ Error: {$blNumber} - " . $e->getMessage());
            }
        }

        return $results;
    }

    private function updateTrackingData(string $blNumber, array $apiData)
    {
        try {
            $data = $apiData['data'] ?? null;

            if (!$data || !isset($data['metadata'])) {
                return false;
            }

            DB::transaction(function () use ($data, $blNumber) {
                MstTracking::where('blnumber', $blNumber)->delete();
                API_Container::where('blnumber', $blNumber)->delete();
                API_Events::where('blnumber', $blNumber)->delete();
                API_Locations::where('blnumber', $blNumber)->delete();
                API_Route::where('blnumber', $blNumber)->delete();
                API_Vessel::where('blnumber', $blNumber)->delete();

                MstTracking::create([
                    'blnumber' => $blNumber,
                    'type' => $data['metadata']['type'] ?? null,
                    'sealine' => $data['metadata']['sealine'] ?? null,
                    'sealine_name' => $data['metadata']['sealine_name'] ?? null,
                    'status' => $data['metadata']['status'] ?? null,
                    'syncTime' => Carbon::now('Asia/Jakarta'),
                ]);

                if (isset($data['locations'])) {
                    foreach ($data['locations'] as $location) {
                        API_Locations::create([
                            'api_id' => $location['id'],
                            'blnumber' => $blNumber,
                            'locode' => $location['locode'] ?? null,
                            'name' => $location['name'] ?? null,
                            'state' => $location['state'] ?? null,
                            'country' => $location['country'] ?? null,
                            'country_code' => $location['country_code'] ?? null,
                            'lat' => $location['lat'] ?? null,
                            'lng' => $location['lng'] ?? null,
                            'timezone' => $location['timezone'] ?? null,
                            'syncTime' => Carbon::now('Asia/Jakarta'),
                        ]);
                    }
                }

                if (isset($data['vessels'])) {
                    foreach ($data['vessels'] as $vessel) {
                        API_Vessel::create([
                            'blnumber' => $blNumber,
                            'api_id' => $vessel['id'] ?? null,
                            'name' => $vessel['name'] ?? null,
                            'imo' => $vessel['imo'] ?? null,
                            'call_sign' => $vessel['call_sign'] ?? null,
                            'mmsi' => $vessel['mmsi'] ?? null,
                            'flag' => $vessel['flag'] ?? null,
                            'syncTime' => Carbon::now('Asia/Jakarta'),
                        ]);
                    }
                }

                if (isset($data['containers'])) {
                    foreach ($data['containers'] as $container) {
                        API_Container::create([
                            'blnumber' => $blNumber,
                            'number' => $container['number'],
                            'iso_code' => $container['iso_code'],
                            'size_type' => $container['size_type'],
                            'status' => $container['status'],
                            'syncTime' => Carbon::now('Asia/Jakarta'),
                        ]);

                        foreach ($container['events'] ?? [] as $event) {
                            API_Events::create([
                                'blnumber' => $blNumber,
                                'no_container' => $container['number'],
                                'order_id' => $event['order_id'],
                                'location' => $event['location'],
                                'facility' => $event['facility'],
                                'description' => $event['description'],
                                'event_type' => $event['event_type'],
                                'event_code' => $event['event_code'],
                                'status' => $event['status'],
                                'date' => $event['date'],
                                'actual' => $event['actual'] ? '1' : '0',
                                'is_date_from_sealine' => $event['is_date_from_sealine'] ? '1' : '0',
                                'is_additional_event' => $event['is_additional_event'] ? '1' : '0',
                                'type' => $event['type'],
                                'transport_type' => $event['transport_type'],
                                'vessel' => $event['vessel'],
                                'voyage' => $event['voyage'],
                            ]);
                        }
                    }
                }

                if (isset($data['route'])) {
                    $routeTypes = ['prepol', 'pol', 'pod', 'postpod'];

                    foreach ($routeTypes as $type) {
                        if (isset($data['route'][$type])) {
                            API_Route::create([
                                'blnumber' => $blNumber,
                                'route_type' => $type,
                                'location' => $data['route'][$type]['location'],
                                'date' => $data['route'][$type]['date'],
                                'actual' => $data['route'][$type]['actual'] ? '1' : '0',
                                'predictive_eta' => $data['route'][$type]['predictive_eta'] ?? null,
                            ]);
                        }
                    }
                }
            });

            return true;

        } catch (\Exception $e) {
            Log::error("Error updating: {$blNumber} - " . $e->getMessage());
            return false;
        }
    }
}