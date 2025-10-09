<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | BM Logistics</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['Inter', 'system-ui', 'sans-serif'],
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-up': 'slideUp 0.3s ease-out',
                        'bounce-gentle': 'bounceGentle 2s infinite',
                        'pulse-slow': 'pulseSlow 3s ease-in-out infinite',
                    }
                }
            }
        }
    </script>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes bounceGentle {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-4px); }
            60% { transform: translateY(-2px); }
        }

        @keyframes pulseSlow {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.8; }
        }

        .bg-pattern {
            background-image:
                radial-gradient(circle at 25% 25%, rgba(16, 185, 129, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(5, 150, 105, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(6, 78, 59, 0.05) 0%, transparent 50%);
        }

        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .stat-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 0.9) 100%);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>

<body class="h-full bg-pattern font-sans">
    <!-- Include Sidebar Component -->
    @include('components.sidebar')

    <!-- Main Content -->
    <div class="lg:pl-64 min-h-screen">
        <!-- Spacer for user greeting -->
        <div class="h-20"></div>

        <!-- Header -->
        <header class="pt-8 pb-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center space-y-6">
                    <!-- Welcome Banner -->
                    <div class="bg-gradient-to-r from-emerald-600 to-emerald-500 rounded-3xl p-8 text-white shadow-2xl animate-fade-in">
                        <h1 class="text-4xl sm:text-5xl font-bold mb-4">
                            Welcome to Dashboard
                        </h1>
                        <p class="text-emerald-100 text-lg max-w-2xl mx-auto">
                            Monitor your logistics operations with real-time data and insights
                        </p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12 animate-slide-up">
                <!-- Total Shipments -->
                <div class="stat-card rounded-2xl p-6 card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Shipments</p>
                            <p class="text-3xl font-bold text-gray-900" id="totalShipments">0</p>
                        </div>
                        <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center">
                        <span class="text-emerald-600 text-sm font-medium">Active tracking</span>
                    </div>
                </div>

                <!-- Active Containers -->
                <div class="stat-card rounded-2xl p-6 card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Active Containers</p>
                            <p class="text-3xl font-bold text-gray-900" id="activeContainers">0</p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center">
                        <span class="text-blue-600 text-sm font-medium">In transit</span>
                    </div>
                </div>

                <!-- Total Locations -->
                <div class="stat-card rounded-2xl p-6 card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Global Locations</p>
                            <p class="text-3xl font-bold text-gray-900" id="totalLocations">0</p>
                        </div>
                        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center">
                        <span class="text-purple-600 text-sm font-medium">Worldwide</span>
                    </div>
                </div>

                <!-- Active Vessels -->
                <div class="stat-card rounded-2xl p-6 card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Active Vessels</p>
                            <p class="text-3xl font-bold text-gray-900" id="activeVessels">0</p>
                        </div>
                        <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center">
                        <span class="text-orange-600 text-sm font-medium">In operation</span>
                    </div>
                </div>
            </div>

            <!-- Main Dashboard Content -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Recent Shipments -->
                <div class="lg:col-span-2 bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden animate-fade-in">
                    <div class="bg-gradient-to-r from-emerald-50 to-emerald-100 px-6 py-4 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xl font-bold text-gray-900">Recent Shipments</h3>
                            <span class="bg-emerald-500 text-white px-3 py-1 rounded-full text-sm font-semibold">Live</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="overflow-x-auto">
                            <table class="min-w-full">
                                <thead>
                                    <tr class="border-b border-gray-200">
                                        <th class="text-left py-3 px-4 font-semibold text-gray-700">BL Number</th>
                                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Status</th>
                                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Origin</th>
                                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Destination</th>
                                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Last Update</th>
                                    </tr>
                                </thead>
                                <tbody id="recentShipmentsTable">
                                    <!-- Will be populated by JavaScript -->
                                    <tr>
                                        <td colspan="5" class="text-center py-8 text-gray-500">
                                            <div class="animate-pulse">Loading shipment data...</div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions & Status -->
                <div class="space-y-6">
                    <!-- Quick Actions -->
                    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-6 animate-fade-in">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">Quick Actions</h3>
                        <div class="space-y-4">
                            <a href="/dashboard-db" class="flex items-center p-4 bg-emerald-50 hover:bg-emerald-100 rounded-xl transition-colors group">
                                <div class="w-10 h-10 bg-emerald-500 rounded-lg flex items-center justify-center mr-4 group-hover:scale-110 transition-transform">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900">Track Shipment</p>
                                    <p class="text-sm text-gray-600">Search by BL number</p>
                                </div>
                            </a>

                            <a href="/ocean-shipments" class="flex items-center p-4 bg-blue-50 hover:bg-blue-100 rounded-xl transition-colors group">
                                <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center mr-4 group-hover:scale-110 transition-transform">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900">View Shipments</p>
                                    <p class="text-sm text-gray-600">All ocean shipments</p>
                                </div>
                            </a>

                            <a href="/calendar" class="flex items-center p-4 bg-purple-50 hover:bg-purple-100 rounded-xl transition-colors group">
                                <div class="w-10 h-10 bg-purple-500 rounded-lg flex items-center justify-center mr-4 group-hover:scale-110 transition-transform">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900">View Calendar</p>
                                    <p class="text-sm text-gray-600">Schedule overview</p>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- System Status -->
                    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-6 animate-fade-in">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">System Status</h3>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                                <div class="flex items-center">
                                    <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse mr-3"></div>
                                    <span class="font-medium text-gray-900">Database</span>
                                </div>
                                <span class="text-green-600 text-sm font-semibold">Online</span>
                            </div>
                            
                            <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                                <div class="flex items-center">
                                    <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse mr-3"></div>
                                    <span class="font-medium text-gray-900">API Services</span>
                                </div>
                                <span class="text-green-600 text-sm font-semibold">Active</span>
                            </div>
                            
                            <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                                <div class="flex items-center">
                                    <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse mr-3"></div>
                                    <span class="font-medium text-gray-900">Tracking System</span>
                                </div>
                                <span class="text-green-600 text-sm font-semibold">Running</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="mt-12 grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Monthly Shipments Chart -->
                <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-6 animate-fade-in">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-gray-900">Monthly Shipments</h3>
                        <div class="text-sm text-gray-500">Last 6 months</div>
                    </div>
                    <div class="h-64">
                        <canvas id="monthlyChart"></canvas>
                    </div>
                </div>

                <!-- Container Status Distribution -->
                <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-6 animate-fade-in">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-gray-900">Container Status</h3>
                        <div class="text-sm text-gray-500">Current distribution</div>
                    </div>
                    <div class="h-64">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Mock data for demonstration
        const dashboardData = {
            totalShipments: 1247,
            activeContainers: 892,
            totalLocations: 156,
            activeVessels: 43,
            recentShipments: [
                { bl: 'EGLV050500317973', status: 'In Transit', origin: 'Singapore', destination: 'Jakarta', lastUpdate: '2 hours ago' },
                { bl: 'MAEU123456789', status: 'Delivered', origin: 'Shanghai', destination: 'Surabaya', lastUpdate: '4 hours ago' },
                { bl: 'COSU987654321', status: 'Loading', origin: 'Hong Kong', destination: 'Medan', lastUpdate: '6 hours ago' },
                { bl: 'OOLU555666777', status: 'In Transit', origin: 'Busan', destination: 'Makassar', lastUpdate: '8 hours ago' },
                { bl: 'TCLU111222333', status: 'Customs', origin: 'Tokyo', destination: 'Semarang', lastUpdate: '12 hours ago' }
            ]
        };

        // Initialize dashboard
        document.addEventListener('DOMContentLoaded', function() {
            loadDashboardData();
            initializeCharts();
        });

        // Load dashboard data
        function loadDashboardData() {
            // Animate counters
            animateCounter('totalShipments', dashboardData.totalShipments);
            animateCounter('activeContainers', dashboardData.activeContainers);
            animateCounter('totalLocations', dashboardData.totalLocations);
            animateCounter('activeVessels', dashboardData.activeVessels);

            // Load recent shipments
            loadRecentShipments();
        }

        // Animate counter
        function animateCounter(elementId, target) {
            const element = document.getElementById(elementId);
            let current = 0;
            const increment = target / 50;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    element.textContent = target.toLocaleString();
                    clearInterval(timer);
                } else {
                    element.textContent = Math.floor(current).toLocaleString();
                }
            }, 30);
        }

        // Load recent shipments table
        function loadRecentShipments() {
            const tableBody = document.getElementById('recentShipmentsTable');
            tableBody.innerHTML = '';

            dashboardData.recentShipments.forEach(shipment => {
                const row = document.createElement('tr');
                row.className = 'border-b border-gray-100 hover:bg-gray-50 transition-colors';
                row.innerHTML = `
                    <td class="py-3 px-4">
                        <span class="font-mono text-sm font-semibold text-blue-600">${shipment.bl}</span>
                    </td>
                    <td class="py-3 px-4">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold ${getStatusClass(shipment.status)}">
                            ${shipment.status}
                        </span>
                    </td>
                    <td class="py-3 px-4 text-gray-700">${shipment.origin}</td>
                    <td class="py-3 px-4 text-gray-700">${shipment.destination}</td>
                    <td class="py-3 px-4 text-gray-500 text-sm">${shipment.lastUpdate}</td>
                `;
                tableBody.appendChild(row);
            });
        }

        // Get status badge class
        function getStatusClass(status) {
            const classes = {
                'In Transit': 'bg-blue-100 text-blue-800',
                'Delivered': 'bg-green-100 text-green-800',
                'Loading': 'bg-yellow-100 text-yellow-800',
                'Customs': 'bg-orange-100 text-orange-800'
            };
            return classes[status] || 'bg-gray-100 text-gray-800';
        }

        // Initialize charts
        function initializeCharts() {
            // Monthly Shipments Chart
            const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
            new Chart(monthlyCtx, {
                type: 'line',
                data: {
                    labels: ['Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Jan'],
                    datasets: [{
                        label: 'Shipments',
                        data: [180, 195, 210, 220, 235, 247],
                        borderColor: 'rgb(16, 185, 129)',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });

            // Container Status Chart
            const statusCtx = document.getElementById('statusChart').getContext('2d');
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['In Transit', 'Loading', 'Delivered', 'Customs'],
                    datasets: [{
                        data: [45, 25, 20, 10],
                        backgroundColor: [
                            'rgb(59, 130, 246)',
                            'rgb(251, 191, 36)',
                            'rgb(16, 185, 129)',
                            'rgb(249, 115, 22)'
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                usePointStyle: true
                            }
                        }
                    }
                }
            });
        }

        // Auto-refresh data every 5 minutes
        setInterval(() => {
            // In real implementation, this would fetch fresh data from the server
            console.log('Refreshing dashboard data...');
        }, 300000);
    </script>
</body>

</html>