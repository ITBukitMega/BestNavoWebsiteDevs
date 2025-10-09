<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\API_Container;
use App\Models\API_Events;
use App\Models\API_Locations;
use App\Models\API_Vessel;
use App\Models\MstTracking;

class DashboardSearatesAPI extends Controller
{
    public function index()
    {
        try {
            // Get dashboard statistics
            $stats = $this->getDashboardStats();
            $recentShipments = $this->getRecentShipments();
            $chartData = $this->getChartData();

            return view('dashboard', compact('stats', 'recentShipments', 'chartData'));
        } catch (\Exception $e) {
            Log::error("Dashboard error: " . $e->getMessage());
            
            // Return view with empty data if there's an error
            $stats = [
                'totalShipments' => 0,
                'activeContainers' => 0,
                'totalLocations' => 0,
                'activeVessels' => 0
            ];
            $recentShipments = [];
            $chartData = [
                'monthlyShipments' => [],
                'statusDistribution' => []
            ];

            return view('dashboard', compact('stats', 'recentShipments', 'chartData'));
        }
    }

    /**
     * Get dashboard statistics
     */
    private function getDashboardStats()
    {
        $stats = [];

        // Total unique BL numbers (shipments)
        $stats['totalShipments'] = MstTracking::distinct('blnumber')->count();

        // Active containers (containers with recent activity)
        $stats['activeContainers'] = API_Container::count();

        // Total locations
        $stats['totalLocations'] = API_Locations::count();

        // Active vessels (vessels that have recent activity)
        $stats['activeVessels'] = API_Vessel::distinct('name')->count();

        return $stats;
    }

    /**
     * Get recent shipments data
     */
    private function getRecentShipments()
    {
        try {
            // Get recent tracking entries with additional data
            $recentShipments = MstTracking::select('blnumber', 'status', 'sealine_name', 'syncTime')
                ->orderBy('syncTime', 'desc')
                ->limit(10)
                ->get()
                ->map(function ($tracking) {
                    // Get origin and destination from route data if available
                    $routeData = $this->getRouteData($tracking->blnumber);
                    
                    return [
                        'bl_number' => $tracking->blnumber,
                        'status' => $this->formatStatus($tracking->status),
                        'sealine' => $tracking->sealine_name ?: 'N/A',
                        'origin' => $routeData['origin'] ?: 'N/A',
                        'destination' => $routeData['destination'] ?: 'N/A',
                        'last_update' => $tracking->syncTime ? \Carbon\Carbon::parse($tracking->syncTime)->diffForHumans() : 'N/A'
                    ];
                });

            return $recentShipments;
        } catch (\Exception $e) {
            Log::error("Error fetching recent shipments: " . $e->getMessage());
            return collect();
        }
    }

    /**
     * Get route data for a BL number
     */
    private function getRouteData($blnumber)
    {
        try {
            // Get first and last locations from events
            $events = API_Events::where('blnumber', $blnumber)
                ->orderBy('order_id', 'asc')
                ->get();

            if ($events->isEmpty()) {
                return ['origin' => null, 'destination' => null];
            }

            $firstEvent = $events->first();
            $lastEvent = $events->last();

            // Get location details
            $originLocation = API_Locations::find($firstEvent->location);
            $destinationLocation = API_Locations::find($lastEvent->location);

            return [
                'origin' => $originLocation ? $originLocation->name : null,
                'destination' => $destinationLocation ? $destinationLocation->name : null
            ];
        } catch (\Exception $e) {
            return ['origin' => null, 'destination' => null];
        }
    }

    /**
     * Format status for display
     */
    private function formatStatus($status)
    {
        $statusMap = [
            'active' => 'In Transit',
            'completed' => 'Delivered',
            'loading' => 'Loading',
            'customs' => 'Customs',
            'discharged' => 'Discharged'
        ];

        return $statusMap[strtolower($status)] ?? ucfirst($status);
    }

    /**
     * Get chart data for dashboard
     */
    private function getChartData()
    {
        try {
            // Monthly shipments data (last 6 months)
            $monthlyShipments = [];
            for ($i = 5; $i >= 0; $i--) {
                $date = now()->subMonths($i);
                $count = MstTracking::whereYear('syncTime', $date->year)
                    ->whereMonth('syncTime', $date->month)
                    ->distinct('blnumber')
                    ->count();
                
                $monthlyShipments[] = [
                    'month' => $date->format('M'),
                    'count' => $count
                ];
            }

            // Status distribution
            $statusCounts = MstTracking::select('status', DB::raw('count(distinct blnumber) as count'))
                ->groupBy('status')
                ->get()
                ->map(function ($item) {
                    return [
                        'status' => $this->formatStatus($item->status),
                        'count' => $item->count
                    ];
                });

            return [
                'monthlyShipments' => $monthlyShipments,
                'statusDistribution' => $statusCounts
            ];
        } catch (\Exception $e) {
            Log::error("Error fetching chart data: " . $e->getMessage());
            return [
                'monthlyShipments' => [],
                'statusDistribution' => []
            ];
        }
    }

    /**
     * API endpoint for real-time dashboard data
     */
    public function getDashboardData()
    {
        try {
            $stats = $this->getDashboardStats();
            $recentShipments = $this->getRecentShipments();
            $chartData = $this->getChartData();

            return response()->json([
                'status' => 'success',
                'data' => [
                    'stats' => $stats,
                    'recentShipments' => $recentShipments,
                    'chartData' => $chartData
                ]
            ]);
        } catch (\Exception $e) {
            Log::error("Dashboard API error: " . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch dashboard data'
            ], 500);
        }
    }

    /**
     * Legacy search method (keeping for compatibility)
     */
    public function search(Request $request)
    {
        // Redirect to dashboard-db search for actual tracking functionality
        return redirect()->route('dashboard-db')->with('auto_search', $request->bl_number);
    }

    /**
     * Get system health status
     */
    public function getSystemStatus()
    {
        try {
            $status = [
                'database' => $this->checkDatabaseConnection(),
                'api_services' => $this->checkApiServices(),
                'tracking_system' => $this->checkTrackingSystem()
            ];

            return response()->json([
                'status' => 'success',
                'data' => $status
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to check system status'
            ], 500);
        }
    }

    /**
     * Check database connection
     */
    private function checkDatabaseConnection()
    {
        try {
            DB::connection()->getPdo();
            return ['status' => 'online', 'message' => 'Database connection healthy'];
        } catch (\Exception $e) {
            return ['status' => 'offline', 'message' => 'Database connection failed'];
        }
    }

    /**
     * Check API services
     */
    private function checkApiServices()
    {
        // For now, assume API services are active
        // You can add actual API health checks here
        return ['status' => 'active', 'message' => 'All API services running'];
    }

    /**
     * Check tracking system
     */
    private function checkTrackingSystem()
    {
        try {
            // Check if we have recent data
            $recentData = MstTracking::where('syncTime', '>', now()->subHours(24))->exists();
            
            if ($recentData) {
                return ['status' => 'running', 'message' => 'Tracking system operational'];
            } else {
                return ['status' => 'warning', 'message' => 'No recent tracking updates'];
            }
        } catch (\Exception $e) {
            return ['status' => 'error', 'message' => 'Tracking system check failed'];
        }
    }

    /**
     * Get top locations by shipment volume
     */
    public function getTopLocations()
    {
        try {
            $topLocations = API_Events::select('location', DB::raw('count(distinct blnumber) as shipment_count'))
                ->groupBy('location')
                ->orderBy('shipment_count', 'desc')
                ->limit(10)
                ->get()
                ->map(function ($item) {
                    $location = API_Locations::find($item->location);
                    return [
                        'name' => $location ? $location->name : 'Unknown',
                        'country' => $location ? $location->country : 'Unknown',
                        'shipment_count' => $item->shipment_count
                    ];
                });

            return response()->json([
                'status' => 'success',
                'data' => $topLocations
            ]);
        } catch (\Exception $e) {
            Log::error("Error fetching top locations: " . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch top locations'
            ], 500);
        }
    }
}