<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendar | BM Logistics</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css' rel='stylesheet' />
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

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
                        'pulse-slow': 'pulse 3s infinite',
                        'bounce-slow': 'bounce 2s infinite',
                        'float': 'float 3s ease-in-out infinite',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': {
                                opacity: '0',
                                transform: 'translateY(10px)'
                            },
                            '100%': {
                                opacity: '1',
                                transform: 'translateY(0)'
                            }
                        },
                        slideUp: {
                            '0%': {
                                transform: 'translateY(100%)'
                            },
                            '100%': {
                                transform: 'translateY(0)'
                            }
                        },
                        float: {
                            '0%, 100%': {
                                transform: 'translateY(0px)'
                            },
                            '50%': {
                                transform: 'translateY(-10px)'
                            }
                        }
                    }
                }
            }
        }
    </script>

    <style>
        /* Custom Tooltip Styles */
        .event-tooltip {
            position: fixed;
            z-index: 10000;
            background: white;
            border-radius: 0.75rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            padding: 1rem;
            min-width: 250px;
            max-width: 350px;
            pointer-events: none;
            opacity: 0;
            transform: translateY(10px);
            transition: all 0.2s ease;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .event-tooltip.show {
            opacity: 1;
            transform: translateY(0);
        }

        .event-tooltip.departure {
            border-left: 4px solid #3b82f6;
        }

        .event-tooltip.arrival {
            border-left: 4px solid #10b981;
        }

        .tooltip-header {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.75rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .tooltip-icon {
            width: 2rem;
            height: 2rem;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .tooltip-icon.departure {
            background: linear-gradient(135deg, #eff6ff, #dbeafe);
        }

        .tooltip-icon.arrival {
            background: linear-gradient(135deg, #f0fdf4, #dcfce7);
        }

        .tooltip-title {
            font-weight: 700;
            font-size: 0.875rem;
            color: #1f2937;
        }

        .tooltip-subtitle {
            font-size: 0.75rem;
            color: #6b7280;
        }

        .location-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem;
            margin: 0.25rem 0;
            border-radius: 0.5rem;
            background: #f9fafb;
            transition: all 0.2s ease;
        }

        .location-item:hover {
            background: #f3f4f6;
            transform: translateX(2px);
        }

        .location-name {
            display: flex;
            align-items: center;
            gap: 0.375rem;
            font-size: 0.8125rem;
            font-weight: 600;
            color: #374151;
        }

        .location-icon {
            width: 1rem;
            height: 1rem;
            color: #6b7280;
        }

        .location-count {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 0.25rem 0.5rem;
            border-radius: 0.375rem;
        }

        .location-count.departure {
            background: #dbeafe;
            color: #2563eb;
        }

        .location-count.arrival {
            background: #d1fae5;
            color: #059669;
        }

        .tooltip-footer {
            margin-top: 0.75rem;
            padding-top: 0.75rem;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            font-size: 0.75rem;
            color: #6b7280;
        }

        .tooltip-footer-item {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .empty-locations {
            text-align: center;
            padding: 1rem;
            color: #9ca3af;
            font-size: 0.75rem;
        }

        /* Calendar Styling */
        .fc {
            font-family: Inter, system-ui, sans-serif;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 1.5rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .fc-toolbar {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            padding: 1.5rem 2rem;
            border-radius: 1.5rem 1.5rem 0 0;
            margin-bottom: 0 !important;
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .fc-toolbar-title {
            font-size: 1.875rem !important;
            font-weight: 800 !important;
            color: white !important;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            letter-spacing: -0.025em;
        }

        .fc-button {
            background: rgba(255, 255, 255, 0.2) !important;
            border: 1px solid rgba(255, 255, 255, 0.3) !important;
            font-weight: 600 !important;
            border-radius: 0.5rem !important;
            padding: 0.5rem 1rem !important;
            margin: 0 0.25rem !important;
            transition: all 0.3s ease !important;
            backdrop-filter: blur(10px) !important;
            font-size: 0.875rem !important;
            color: white !important;
        }

        .fc-button:hover {
            background: rgba(255, 255, 255, 0.3) !important;
            border-color: rgba(255, 255, 255, 0.4) !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15) !important;
        }

        .fc-button:disabled {
            background: rgba(255, 255, 255, 0.1) !important;
            border-color: rgba(255, 255, 255, 0.1) !important;
            opacity: 0.5 !important;
        }

        .fc-button-active {
            background: rgba(255, 255, 255, 0.25) !important;
            border-color: rgba(255, 255, 255, 0.4) !important;
            box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.2) !important;
        }

        .fc-daygrid-day-number {
            color: #1f2937 !important;
            font-weight: 700 !important;
            font-size: 0.875rem !important;
            padding: 0.75rem !important;
            transition: all 0.3s ease !important;
        }

        .fc-col-header-cell {
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%) !important;
            font-weight: 700 !important;
            color: #047857 !important;
            font-size: 0.75rem !important;
            letter-spacing: 0.05em !important;
            padding: 1rem 0.75rem !important;
            border-bottom: 2px solid #d1fae5 !important;
            position: relative;
        }

        .fc-col-header-cell::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 20%;
            height: 2px;
            background: linear-gradient(90deg, #059669, #10b981);
            border-radius: 2px;
        }

        .fc-daygrid-day {
            border: 1px solid rgba(241, 245, 249, 0.8) !important;
            transition: all 0.3s ease !important;
            position: relative;
        }

        .fc-daygrid-day:hover {
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%) !important;
            border-color: rgba(16, 185, 129, 0.3) !important;
            transform: scale(1.01);
        }

        .fc-day-today {
            background: linear-gradient(135deg,
                    rgba(16, 185, 129, 0.08) 0%,
                    rgba(5, 150, 105, 0.08) 100%) !important;
            border: 2px solid rgba(16, 185, 129, 0.4) !important;
            position: relative;
        }

        .fc-day-today::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg,
                    rgba(16, 185, 129, 0.05),
                    rgba(5, 150, 105, 0.05));
            border-radius: inherit;
            animation: pulse 3s infinite;
        }

        .fc-day-today .fc-daygrid-day-number {
            background: linear-gradient(135deg, #059669, #10b981) !important;
            color: white !important;
            border-radius: 50% !important;
            width: 2rem !important;
            height: 2rem !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            margin: 0.5rem !important;
            font-weight: 700 !important;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.4);
            position: relative;
            z-index: 10;
        }

        /* Event Styling */
        .fc-event {
            border: none !important;
            border-radius: 0.875rem !important;
            font-weight: 700 !important;
            font-size: 0.75rem !important;
            padding: 0.5rem 0.75rem !important;
            margin: 0.25rem !important;
            cursor: pointer !important;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1) !important;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1) !important;
            position: relative !important;
            overflow: hidden !important;
            letter-spacing: 0.025em;
        }

        .fc-event::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg,
                    transparent,
                    rgba(255, 255, 255, 0.3),
                    transparent);
            transition: left 0.5s ease;
        }

        .fc-event:hover::before {
            left: 100%;
        }

        .fc-event:hover {
            transform: translateY(-2px) scale(1.05) !important;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2) !important;
            z-index: 1000 !important;
        }

        .departure-event {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important;
        }

        .arrival-event {
            background: linear-gradient(135deg, #059669 0%, #047857 100%) !important;
        }

        /* Filter Buttons */
        .filter-btn {
            transition: all 0.3s ease;
            border-radius: 0.75rem;
            font-weight: 600;
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(10px);
        }

        .filter-btn.active {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
            transform: translateY(-1px);
        }

        .filter-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        /* Loading Spinner */
        .loading-spinner {
            width: 40px;
            height: 40px;
            border: 3px solid rgba(16, 185, 129, 0.1);
            border-top: 3px solid #10b981;
            border-radius: 50%;
            animation: spin 1s ease-in-out infinite;
            position: relative;
        }

        .loading-spinner::after {
            content: '';
            position: absolute;
            top: 2px;
            left: 2px;
            right: 2px;
            bottom: 2px;
            border: 2px solid transparent;
            border-top: 2px solid #059669;
            border-radius: 50%;
            animation: spin 0.7s ease-in-out infinite reverse;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Floating Action Button */
        .fab {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 3.5rem;
            height: 3.5rem;
            background: linear-gradient(135deg, #059669, #10b981);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
            transition: all 0.3s ease;
            z-index: 1000;
            animation: float 3s ease-in-out infinite;
        }

        .fab:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.5);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.05);
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #059669, #10b981);
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #047857, #059669);
        }

        /* Background Pattern */
        .bg-pattern {
            background-image:
                radial-gradient(circle at 25% 25%, rgba(16, 185, 129, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(5, 150, 105, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(4, 120, 87, 0.03) 0%, transparent 50%);
        }

        /* Shipment Reference Selector Styling */
        .shipment-selector select {
            min-width: 200px;
        }

        /* SIDEBAR MODAL STYLES */
        #containerSidebar {
            backdrop-filter: blur(5px);
        }

        #sidebarContent {
            box-shadow: -20px 0 25px -5px rgba(0, 0, 0, 0.1), -10px 0 10px -5px rgba(0, 0, 0, 0.04);
        }

        .container-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .container-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        .track-btn {
            position: relative;
            overflow: hidden;
        }

        .container-number {
            font-family: 'Courier New', 'Monaco', 'Menlo', monospace;
            letter-spacing: 0.05em;
        }

        .stats-card {
            transition: all 0.3s ease;
        }

        .stats-card:hover {
            transform: scale(1.02);
            box-shadow: 0 8px 25px -3px rgba(0, 0, 0, 0.1);
        }

        @media (max-width: 768px) {
            #sidebarContent {
                max-width: 100vw;
                width: 100vw;
            }
        }

        /* ✨ NEW: Incremental Number Badge */
        .container-number-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2rem;
        height: 2rem;
        background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
        color: #374151;
        border-radius: 0.5rem;
        font-weight: 700;
        font-size: 0.875rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        border: 1px solid #d1d5db;
    }
    </style>
</head>

<body class="h-full bg-pattern font-sans">
    <!-- Floating particles background -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute w-2 h-2 bg-blue-400 rounded-full opacity-20 animate-float" style="top: 20%; left: 10%; animation-delay: 0s;"></div>
        <div class="absolute w-3 h-3 bg-purple-400 rounded-full opacity-20 animate-float" style="top: 60%; left: 80%; animation-delay: 1s;"></div>
        <div class="absolute w-1 h-1 bg-pink-400 rounded-full opacity-30 animate-float" style="top: 80%; left: 20%; animation-delay: 2s;"></div>
        <div class="absolute w-2 h-2 bg-indigo-400 rounded-full opacity-25 animate-float" style="top: 40%; left: 90%; animation-delay: 3s;"></div>
    </div>

    @include('components.sidebar')

    <div class="lg:pl-64 min-h-screen">
        <div class="h-20"></div>

        <header class="pt-12 pb-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center space-y-12 animate-fade-in">
                    <div class="inline-flex items-center space-x-4 bg-white/80 backdrop-blur-xl rounded-full px-8 py-4 border border-white/30 shadow-2xl">
                        <div class="w-10 h-10 bg-gradient-to-r from-emerald-600 to-green-600 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <span class="text-gray-700 font-bold text-lg">Calendar</span>
                    </div>

                    <div class="space-y-6">
                        <h1 class="text-5xl sm:text-6xl font-black text-gray-900 tracking-tight leading-tight">
                            Shipment Calendar
                        </h1>
                        <p class="max-w-3xl mx-auto text-xl text-gray-600 leading-relaxed">
                            Advanced scheduling system for tracking shipment arrivals, departures, and logistics operations with real-time updates
                        </p>
                    </div>
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-24">
            <div class="bg-white/85 backdrop-blur-xl rounded-3xl border border-white/20 shadow-2xl p-8 mb-12">
                <div class="flex flex-col space-y-6">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                        <div class="space-y-2">
                            <h3 class="text-2xl font-black text-gray-900">Control Panel</h3>
                            <p class="text-gray-600 font-medium">Filter and manage your calendar view</p>
                        </div>

                        <div class="flex flex-wrap gap-4">
                            <button onclick="filterEvents('all')" class="filter-btn active px-6 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 border-2 border-transparent" id="filter-all">
                                <span class="flex items-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                                    </svg>
                                    <span>All Events</span>
                                </span>
                            </button>
                            <button onclick="filterEvents('departures')" class="filter-btn px-6 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 border-2 border-transparent" id="filter-departures">
                                <span class="flex items-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                    </svg>
                                    <span>Departures</span>
                                </span>
                            </button>
                            <button onclick="filterEvents('arrivals')" class="filter-btn px-6 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 border-2 border-transparent" id="filter-arrivals">
                                <span class="flex items-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8l-4 4m0 0l4 4m0-4h18" />
                                    </svg>
                                    <span>Arrivals</span>
                                </span>
                            </button>
                            <button onclick="refreshCalendar()" class="px-6 py-3 bg-gradient-to-r from-emerald-600 to-green-600 text-white rounded-xl hover:bg-emerald-600 transition-all duration-300 border-2 border-transparent font-bold">
                                <span class="flex items-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                    </svg>
                                    <span>Refresh</span>
                                </span>
                            </button>
                        </div>
                    </div>

                    <div class="border-t border-gray-200 pt-6">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <div class="space-y-2">
                                <h4 class="text-lg font-bold text-gray-900">Quick Navigation</h4>
                                <p class="text-sm text-gray-600">Jump to specific month and year</p>
                            </div>

                            <div class="flex flex-wrap items-center gap-3">
                                <div class="relative">
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Month</label>
                                    <select id="monthSelector" class="appearance-none bg-white/80 backdrop-blur-sm border-2 border-gray-200 rounded-xl px-4 py-3 pr-10 text-gray-700 font-semibold focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-300">
                                        <option value="0">January</option>
                                        <option value="1">February</option>
                                        <option value="2">March</option>
                                        <option value="3">April</option>
                                        <option value="4">May</option>
                                        <option value="5">June</option>
                                        <option value="6">July</option>
                                        <option value="7">August</option>
                                        <option value="8">September</option>
                                        <option value="9">October</option>
                                        <option value="10">November</option>
                                        <option value="11">December</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none mt-6">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>

                                <div class="relative">
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Year</label>
                                    <select id="yearSelector" class="appearance-none bg-white/80 backdrop-blur-sm border-2 border-gray-200 rounded-xl px-4 py-3 pr-10 text-gray-700 font-semibold focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-300">
                                        <!-- Years will be populated by JavaScript -->
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none mt-6">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>
    
                                <div class="shipment-selector relative">
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Product Description</label>
                                    <select id="shipmentReferenceSelector" onchange="onShipmentReferenceChange()" class="appearance-none bg-white/80 backdrop-blur-sm border-2 border-gray-200 rounded-xl px-4 py-3 pr-10 text-gray-700 font-semibold focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all duration-300">
                                        <option value="">All Shipments</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none mt-6">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>

                                <div class="relative">
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Location</label>
                                    <select id="locationSelector" onchange="onLocationChange()" class="appearance-none bg-white/80 backdrop-blur-sm border-2 border-gray-200 rounded-xl px-4 py-3 pr-10 text-gray-700 font-semibold focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-300 min-w-[180px]">
                                        <option value="">All Locations</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none mt-6">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>

                                <div class="flex flex-col">
                                    <div class="h-6"></div>
                                    <button onclick="navigateToMonthYear()" class="px-6 py-3 bg-gradient-to-r from-emerald-600 to-green-600 text-white rounded-xl hover:from-emerald-600 hover:to-green-600 transition-all duration-300 font-bold shadow-lg hover:shadow-xl transform hover:scale-105">
                                        <span class="flex items-center space-x-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                            </svg>
                                            <span>Go</span>
                                        </span>
                                    </button>
                                </div>

                                <div class="flex flex-col">
                                    <div class="h-6"></div>
                                    <button onclick="goToToday()" class="px-6 py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-all duration-300 font-bold shadow-lg hover:shadow-xl transform hover:scale-105">
                                        <span class="flex items-center space-x-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                                            </svg>
                                            <span>Today</span>
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white/95 backdrop-blur-xl rounded-3xl border border-white/30 shadow-2xl overflow-hidden">
                <div id="calendarLoading" class="hidden p-16 text-center">
                    <div class="space-y-6">
                        <div class="loading-spinner mx-auto"></div>
                        <div class="space-y-2">
                            <p class="text-xl font-bold text-gray-700">Loading Calendar Data</p>
                            <p class="text-gray-500">Please wait while we fetch your shipment information...</p>
                        </div>
                    </div>
                </div>

                <div id='calendar' class="animate-fade-in"></div>
            </div>
        </main>
    </div>

    <button onclick="refreshCalendar()" class="fab">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
        </svg>
    </button>

    <script>
        // Global variables
        let calendar;
        let currentFilter = 'all';
        let currentShipmentReference = '';
        let currentLocation = '';
        let allEvents = [];
        let shipmentReferences = [];
        let locations = [];
        let eventTooltip = null;

        // Create tooltip element
        function createTooltip() {
            if (!eventTooltip) {
                eventTooltip = document.createElement('div');
                eventTooltip.className = 'event-tooltip';
                document.body.appendChild(eventTooltip);
            }
            return eventTooltip;
        }

        function showEventTooltip(event, mouseEvent) {
            const tooltip = createTooltip();
            const locationBreakdown = event.extendedProps.location_breakdown || [];
            const eventType = event.extendedProps.type;
            const eventClass = eventType === 'departure' ? 'departure' : 'arrival';
            const eventIcon = eventType === 'departure' ?
                '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>' :
                '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8l-4 4m0 0l4 4m0-4h18"/>';

            let locationsHtml = '';

            if (locationBreakdown.length > 0) {
                locationsHtml = locationBreakdown.map(loc => `
            <div class="location-item">
                <div class="location-name">
                    <svg class="location-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    ${loc.location}
                </div>
                <div class="location-count ${eventClass}">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                    </svg>
                    ${loc.container_count}
                </div>
            </div>
        `).join('');
            } else {
                locationsHtml = '<div class="empty-locations">No location data available</div>';
            }

            const totalContainers = event.extendedProps.container_count || 0;
            const totalBLs = event.extendedProps.bl_count || 0;
            const totalLocations = locationBreakdown.length;

            tooltip.className = `event-tooltip ${eventClass}`;
            tooltip.innerHTML = `
        <div class="tooltip-header">
            <div class="tooltip-icon ${eventClass}">
                <svg class="w-5 h-5" style="color: ${eventType === 'departure' ? '#dc2626' : '#059669'};" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    ${eventIcon}
                </svg>
            </div>
            <div>
                <div class="tooltip-title">${event.title}</div>
                <div class="tooltip-subtitle">${new Date(event.start).toLocaleDateString('en-US', { 
                    month: 'short', 
                    day: 'numeric',
                    year: 'numeric'
                })}</div>
            </div>
        </div>  
        <div>
            ${locationsHtml}
        </div>
        <div class="tooltip-footer">
            <div class="tooltip-footer-item">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                </svg>
                ${totalLocations} location${totalLocations !== 1 ? 's' : ''}
            </div>
            <div class="tooltip-footer-item">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                ${totalBLs} BL${totalBLs !== 1 ? 's' : ''}
            </div>
        </div>
    `;

            // Position tooltip
            positionTooltip(tooltip, mouseEvent);

            // Show tooltip with animation
            setTimeout(() => {
                tooltip.classList.add('show');
            }, 10);
        }

        function hideEventTooltip() {
            if (eventTooltip) {
                eventTooltip.classList.remove('show');
            }
        }

        function positionTooltip(tooltip, mouseEvent) {
            const tooltipRect = tooltip.getBoundingClientRect();
            const padding = 10;

            let x = mouseEvent.clientX + padding;
            let y = mouseEvent.clientY + padding;

            // Adjust if tooltip goes off screen
            if (x + tooltipRect.width > window.innerWidth) {
                x = mouseEvent.clientX - tooltipRect.width - padding;
            }

            if (y + tooltipRect.height > window.innerHeight) {
                y = mouseEvent.clientY - tooltipRect.height - padding;
            }

            tooltip.style.left = x + 'px';
            tooltip.style.top = y + 'px';
        }

        // Update mousemove to reposition tooltip
        document.addEventListener('mousemove', function(e) {
            if (eventTooltip && eventTooltip.classList.contains('show')) {
                positionTooltip(eventTooltip, e);
            }
        });

        // Load Shipment References
        function loadShipmentReferences() {
            fetch('/calendar/shipment-references', {
                    method: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        shipmentReferences = data.data;
                        populateShipmentReferenceSelector();
                    }
                })
                .catch(error => {
                    console.error('Error loading shipment references:', error);
                    showNotification('Failed to load shipment references', 'error');
                });
        }

        function populateShipmentReferenceSelector() {
            const selector = document.getElementById('shipmentReferenceSelector');

            while (selector.children.length > 1) {
                selector.removeChild(selector.lastChild);
            }

            shipmentReferences.forEach(ref => {
                const option = document.createElement('option');
                option.value = ref.product_description;
                option.textContent = `${ref.product_description}`;
                selector.appendChild(option);
            });
        }

        function onShipmentReferenceChange() {
            const selector = document.getElementById('shipmentReferenceSelector');
            currentShipmentReference = selector.value;

            showLoading(true);
            calendar.refetchEvents();

            if (currentShipmentReference) {
                showNotification(`Filtered by: ${currentShipmentReference}`, 'info');
            } else {
                showNotification('Showing all shipments', 'info');
            }
        }

        // Load Locations
        function loadLocations() {
            fetch('/calendar/locations', {
                    method: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        locations = data.data;
                        populateLocationSelector();
                    }
                })
                .catch(error => {
                    console.error('Error loading locations:', error);
                    showNotification('Failed to load locations', 'error');
                });
        }

        function populateLocationSelector() {
            const selector = document.getElementById('locationSelector');

            while (selector.children.length > 1) {
                selector.removeChild(selector.lastChild);
            }

            locations.forEach(loc => {
                const option = document.createElement('option');
                option.value = loc.name;
                option.textContent = loc.name;
                selector.appendChild(option);
            });
        }

        function onLocationChange() {
            const selector = document.getElementById('locationSelector');
            currentLocation = selector.value;

            showLoading(true);
            calendar.refetchEvents();

            if (currentLocation) {
                showNotification(`Filtered by location: ${currentLocation}`, 'info');
            } else {
                showNotification('Showing all locations', 'info');
            }
        }

        function initializeMonthYearSelectors() {
            const currentDate = new Date();
            const monthSelector = document.getElementById('monthSelector');
            const yearSelector = document.getElementById('yearSelector');

            const currentYear = currentDate.getFullYear();
            for (let year = currentYear - 5; year <= currentYear + 5; year++) {
                const option = document.createElement('option');
                option.value = year;
                option.textContent = year;
                if (year === currentYear) {
                    option.selected = true;
                }
                yearSelector.appendChild(option);
            }

            monthSelector.value = currentDate.getMonth();

            updateSelectorFromCalendar();
        }

        function updateSelectorFromCalendar() {
            if (!calendar) return;

            const currentDate = calendar.getDate();
            const monthSelector = document.getElementById('monthSelector');
            const yearSelector = document.getElementById('yearSelector');

            if (monthSelector && yearSelector) {
                monthSelector.value = currentDate.getMonth();
                yearSelector.value = currentDate.getFullYear();
            }
        }

        function navigateToMonthYear() {
            const monthSelector = document.getElementById('monthSelector');
            const yearSelector = document.getElementById('yearSelector');

            const selectedMonth = parseInt(monthSelector.value);
            const selectedYear = parseInt(yearSelector.value);

            const targetDate = new Date(selectedYear, selectedMonth, 1);

            calendar.gotoDate(targetDate);

            const monthName = new Date(selectedYear, selectedMonth, 1).toLocaleDateString('en-US', {
                month: 'long'
            });
            showNotification(`Navigated to ${monthName} ${selectedYear}`, 'info');

            const goButton = event.target.closest('button');
            goButton.style.transform = 'scale(0.95)';
            setTimeout(() => {
                goButton.style.transform = 'scale(1)';
            }, 150);
        }

        function goToToday() {
            calendar.today();
            updateSelectorFromCalendar();
            showNotification('Jumped to today!', 'info');
        }

        function filterEvents(type) {
            currentFilter = type;

            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('active');
                btn.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    btn.style.transform = 'scale(1)';
                }, 100);
            });

            const activeBtn = document.getElementById('filter-' + type);
            activeBtn.classList.add('active');
            activeBtn.style.transform = 'scale(1.05)';
            setTimeout(() => {
                activeBtn.style.transform = 'scale(1)';
            }, 200);

            showMiniLoading(true);
            setTimeout(() => {
                let filteredEvents = allEvents;
                if (type === 'departures') {
                    filteredEvents = allEvents.filter(event => event.extendedProps.type === 'departure');
                } else if (type === 'arrivals') {
                    filteredEvents = allEvents.filter(event => event.extendedProps.type === 'arrival');
                }

                calendar.removeAllEvents();
                calendar.addEventSource(filteredEvents);
                showMiniLoading(false);
            }, 300);
        }

        function refreshCalendar() {
            showLoading(true);

            const fab = document.querySelector('.fab');
            fab.style.transform = 'scale(0.9) rotate(360deg)';
            setTimeout(() => {
                fab.style.transform = 'scale(1) rotate(0deg)';
            }, 600);

            calendar.refetchEvents();

            setTimeout(() => {
                showNotification('Calendar refreshed successfully!', 'success');
            }, 800);
        }

        function showMiniLoading(show) {
            const calendarEl = document.getElementById('calendar');
            if (show) {
                calendarEl.style.opacity = '0.6';
                calendarEl.style.filter = 'blur(1px)';
            } else {
                calendarEl.style.opacity = '1';
                calendarEl.style.filter = 'blur(0px)';
            }
        }

        function showLoading(show) {
            const loadingEl = document.getElementById('calendarLoading');
            const calendarEl = document.getElementById('calendar');

            if (show) {
                loadingEl.classList.remove('hidden');
                loadingEl.classList.add('animate-fade-in');
                calendarEl.style.opacity = '0.3';
                calendarEl.style.filter = 'blur(2px)';
            } else {
                setTimeout(() => {
                    loadingEl.classList.add('hidden');
                    loadingEl.classList.remove('animate-fade-in');
                    calendarEl.style.opacity = '1';
                    calendarEl.style.filter = 'blur(0px)';
                }, 500);
            }
        }

        // FUNGSI BARU: Show Event Details dengan Container Sidebar
        function showEventDetails(event) {
            console.log('=== SHOW EVENT DETAILS ===');
            console.log('Event object:', event);

            // ⭐ AMBIL DATE DARI EVENT ID (lebih reliable!)
            const eventId = event.id; // Format: "arr_2025-09-30" atau "dep_2025-09-30"
            const dateStr = eventId.split('_')[1]; // Ambil "2025-09-30"

            const eventType = event.extendedProps.type;
            const routeType = event.extendedProps.route_type;
            const shipmentRef = event.extendedProps.product_description;

            console.log('Event Type:', eventType);
            console.log('Date from ID:', dateStr);
            console.log('Route Type:', routeType);

            // Show sidebar dengan loading state
            const eventDate = new Date(dateStr);
            showContainerSidebar(eventType, eventDate, null, true);

            // Fetch container details
            const params = new URLSearchParams({
                date: dateStr,
                type: routeType
            });

            if (shipmentRef) {
                params.append('product_description', shipmentRef);
            }

            if (currentLocation) {
                params.append('location', currentLocation);
            }

            const fetchUrl = '/calendar/container-details?' + params.toString();
            console.log('Fetching:', fetchUrl);

            fetch(fetchUrl, {
                    method: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    console.log('Response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Response data:', data);
                    if (data.status === 'success') {
                        showContainerSidebar(eventType, eventDate, data, false);
                    } else {
                        showNotification('Failed to load container details', 'error');
                        closeContainerSidebar();
                    }
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    showNotification('Failed to load container details', 'error');
                    closeContainerSidebar();
                });
        }

        // FUNGSI BARU: Generate Container Content with Port Details
        function generateContainerContent(data) {
            if (!data || !data.data || data.data.length === 0) {
                return `
            <div class="flex flex-col items-center justify-center h-64 space-y-4">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                    </svg>
                </div>
                <div class="text-center">
                    <p class="text-lg font-semibold text-gray-700">No Containers Found</p>
                    <p class="text-gray-500">There are no containers for this date and event type.</p>
                </div>
            </div>
        `;
            }

            const eventTypeColor = data.type === 'Departures' ? 'blue' : 'green';
            const eventTypeBg = data.type === 'Departures' ? 'bg-blue-50' : 'bg-green-50';
            const eventTypeText = data.type === 'Departures' ? 'text-blue-700' : 'text-green-700';
            const eventTypeBorder = data.type === 'Departures' ? 'border-blue-200' : 'border-green-200';

            let content = `
        <!-- Statistics Cards -->
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-white rounded-lg p-4 border border-gray-200 stats-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Containers</p>
                            <p class="text-2xl font-bold text-gray-900">${data.total_containers}</p>
                        </div>
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg p-4 border border-gray-200 stats-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">BL Numbers</p>
                            <p class="text-2xl font-bold text-gray-900">${data.total_bl_numbers}</p>
                        </div>
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Container List -->
        <div class="px-6 py-4">
    `;

            data.data.forEach((blGroup) => {
                const locationBadgeColor = data.type === 'Departures' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800';
                const portDetail = blGroup.port_detail || {};
                const portName = portDetail.name || 'Unknown Port';

                content += `
        <div class="mb-6 bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-200 container-card">
            <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4 flex-1">
                        <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-gray-900 font-mono container-number">${blGroup.bl_number}</h3>
                            <div class="flex items-center gap-2 mt-1 flex-wrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${locationBadgeColor}">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    ${portName}
                                </span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    ${blGroup.container_count} container${blGroup.container_count > 1 ? 's' : ''}
                                </span>
                                ${blGroup.product_descriptions && blGroup.product_descriptions.length > 0 ? 
                                    blGroup.product_descriptions.map(product => `
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                            </svg>
                                            ${product}
                                        </span>
                                    `).join('') 
                                : ""}
                            </div>
                        </div>
                    </div>
                    <button onclick="trackBlNumber('${blGroup.bl_number}')" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-200 track-btn">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-2M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        Track BL
                    </button>
                </div>
            </div>
            
            <div class="px-6 py-4 space-y-3">
    `;

                // ✨ NEW: Add incremental number to each container
                blGroup.containers.forEach((container, index) => {
                    const containerNumber = index + 1;
                    content += `
            <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg border border-gray-200 hover:border-indigo-300 hover:bg-indigo-50 transition-all duration-200">
                <div class="container-number-badge">
                    ${containerNumber}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-3 flex-wrap">
                        <p class="text-sm font-bold text-gray-900 font-mono">${container.container_number}</p>
                        ${container.size_type ? `
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-200 text-gray-800">
                                ${container.size_type}
                            </span>
                        ` : ''}
                        ${container.status ? `
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                                ${container.status}
                            </span>
                        ` : ''}
                    </div>
                </div>
            </div>
        `;
                });

                content += `
            </div>
        </div>
    `;
            });

            content += `
        </div>
        <div class="sticky bottom-0 bg-white border-t border-gray-200 px-6 py-4">
            <div class="flex justify-between items-center">
                <button onclick="exportContainerData()" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 track-btn">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Export
                </button>
                <button onclick="closeContainerSidebar()" class="inline-flex items-center px-6 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-gray-600 hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                    Close
                </button>
            </div>
        </div>
    `;

            return content;
        }

        // FUNGSI BARU: Show Container Sidebar
        function showContainerSidebar(eventType, eventDate, data, isLoading) {
            const existingSidebar = document.getElementById('containerSidebar');
            if (existingSidebar) {
                existingSidebar.remove();
            }

            const iconColor = eventType === 'departure' ? '#3b82f6' : '#10b981';
            const bgGradient = eventType === 'departure' ?
                'linear-gradient(135deg, #fef2f2, #fee2e2)' :
                'linear-gradient(135deg, #f0fdf4, #dcfce7)';

            const eventTypeText = eventType === 'departure' ? 'Departures' : 'Arrivals';
            const eventIcon = eventType === 'departure' ?
                'M17 8l4 4m0 0l-4 4m4-4H3' :
                'M7 8l-4 4m0 0l4 4m0-4h18';

            const sidebar = document.createElement('div');
            sidebar.id = 'containerSidebar';
            sidebar.className = 'fixed inset-0 z-50 overflow-hidden';

            sidebar.innerHTML = `
                <div class="absolute inset-0 bg-black bg-opacity-50 transition-opacity" onclick="closeContainerSidebar()"></div>
                <div class="fixed right-0 top-0 h-full w-full max-w-2xl bg-white shadow-2xl transform transition-transform duration-300 translate-x-full" id="sidebarContent">
                    <div class="sticky top-0 z-10 px-6 py-6" style="background: ${bgGradient}; border-bottom: 1px solid rgba(255,255,255,0.2);">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-full flex items-center justify-center" style="background-color: ${iconColor};">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${eventIcon}"/>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-2xl font-bold text-gray-900">${eventTypeText}</h2>
                                    <p class="text-gray-600 font-medium">${new Date(eventDate).toLocaleDateString('en-GB', { 
                                        weekday: 'long', 
                                        year: 'numeric',
                                        month: 'long', 
                                        day: 'numeric' 
                                    })}</p>
                                </div>
                            </div>
                            <button onclick="closeContainerSidebar()" class="w-10 h-10 rounded-full bg-white bg-opacity-20 backdrop-blur-sm flex items-center justify-center hover:bg-opacity-30 transition-all duration-200">
                                <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class="h-full overflow-y-auto pb-6" id="sidebarBody">
                        ${isLoading ? generateLoadingContent() : generateContainerContent(data)}
                    </div>
                </div>
            `;

            document.body.appendChild(sidebar);

            setTimeout(() => {
                document.getElementById('sidebarContent').classList.remove('translate-x-full');
            }, 10);
        }

        // FUNGSI BARU: Generate Loading Content
        function generateLoadingContent() {
            return `
                <div class="flex flex-col items-center justify-center h-64 space-y-4">
                    <div class="loading-spinner"></div>
                    <div class="text-center">
                        <p class="text-lg font-semibold text-gray-700">Loading Container Details</p>
                        <p class="text-gray-500">Please wait while we fetch container information...</p>
                    </div>
                </div>
            `;
        }

        // FUNGSI HELPER: Get Size Type Color
        function getSizeTypeColor(sizeType) {
            if (!sizeType) return 'bg-gray-100 text-gray-800';

            const type = sizeType.toLowerCase();
            if (type.includes('20')) return 'bg-blue-100 text-blue-800';
            if (type.includes('40')) return 'bg-green-100 text-green-800';
            if (type.includes('45')) return 'bg-purple-100 text-purple-800';
            return 'bg-gray-100 text-gray-800';
        }

        // FUNGSI HELPER: Get Status Color
        function getStatusColor(status) {
            if (!status) return 'bg-gray-100 text-gray-800';

            const statusLower = status.toLowerCase();
            if (statusLower.includes('empty')) return 'bg-yellow-100 text-yellow-800';
            if (statusLower.includes('full') || statusLower.includes('loaded')) return 'bg-green-100 text-green-800';
            if (statusLower.includes('discharged')) return 'bg-blue-100 text-blue-800';
            if (statusLower.includes('gate')) return 'bg-purple-100 text-purple-800';
            return 'bg-gray-100 text-gray-800';
        }

        // FUNGSI BARU: Close Container Sidebar
        function closeContainerSidebar() {
            const sidebar = document.getElementById('containerSidebar');
            if (sidebar) {
                const sidebarContent = document.getElementById('sidebarContent');
                if (sidebarContent) {
                    sidebarContent.classList.add('translate-x-full');
                    setTimeout(() => {
                        sidebar.remove();
                    }, 300);
                }
            }
        }

        // FUNGSI BARU: Track Container
        function trackContainer(containerNumber) {
            showNotification(`Opening tracking for container: ${containerNumber}`, 'info');
            const dashboardUrl = `${window.location.origin}/dashboard-db?container_number=${encodeURIComponent(containerNumber)}`;
            setTimeout(() => {
                window.location.href = dashboardUrl;
            }, 800);
        }

        // FUNGSI BARU: Track BL Number
        function trackBlNumber(blNumber) {
            Swal.fire({
                title: 'Redirecting...',
                html: `Opening container tracking for <strong>${blNumber}</strong>`,
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                background: 'rgba(255, 255, 255, 0.98)',
                customClass: {
                    popup: 'rounded-2xl shadow-2xl border border-white/20'
                },
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            const dashboardUrl = `${window.location.origin}/dashboard-db?bl_number=${encodeURIComponent(blNumber)}`;
            setTimeout(() => {
                window.location.href = dashboardUrl;
            }, 800);
        }

        // FUNGSI BARU: Export Container Data
        function exportContainerData() {
            showNotification('Export functionality coming soon!', 'info');
        }

        function showNotification(message, type = 'info') {
            const colors = {
                success: 'from-green-500 to-emerald-600',
                error: 'from-red-500 to-rose-600',
                info: 'from-blue-500 to-indigo-600',
                warning: 'from-yellow-500 to-orange-600'
            };

            const notification = document.createElement('div');
            notification.className = `fixed top-6 right-6 z-50 p-4 rounded-xl text-white font-semibold shadow-2xl transform translate-x-full transition-transform duration-300 bg-gradient-to-r ${colors[type]}`;
            notification.textContent = message;

            document.body.appendChild(notification);

            setTimeout(() => {
                notification.classList.remove('translate-x-full');
            }, 100);

            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 3000);
        }

        // Initialize FullCalendar
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');

            calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                height: 'auto',
                firstDay: 1,
                headerToolbar: {
                    left: 'prev,next',
                    center: 'title',
                    right: ''
                },
                events: function(fetchInfo, successCallback, failureCallback) {
                    showLoading(true);

                    const params = new URLSearchParams({
                        start: fetchInfo.startStr,
                        end: fetchInfo.endStr
                    });

                    if (currentShipmentReference) {
                        params.append('product_description', currentShipmentReference);
                    }

                    if (currentLocation) {
                        params.append('location', currentLocation);
                    }

                    fetch('/calendar/events?' + params.toString(), {
                            method: 'GET',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            }
                        })
                        .then(response => {
                            if (!response.ok) {
                                throw new Error('Network response was not ok');
                            }
                            return response.json();
                        })
                        .then(data => {
                            allEvents = data;

                            let filteredEvents = data;
                            if (currentFilter === 'departures') {
                                filteredEvents = data.filter(event => event.extendedProps.type === 'departure');
                            } else if (currentFilter === 'arrivals') {
                                filteredEvents = data.filter(event => event.extendedProps.type === 'arrival');
                            }

                            successCallback(filteredEvents);
                            showLoading(false);
                            showNotification('Calendar data loaded successfully!', 'success');
                        })
                        .catch(error => {
                            console.error('Error fetching events:', error);
                            showLoading(false);
                            showNotification('Failed to load calendar data', 'error');

                            Swal.fire({
                                icon: 'error',
                                title: 'Connection Error',
                                text: 'Failed to load calendar events. Please check your connection and try again.',
                                confirmButtonColor: '#ef4444',
                                background: 'rgba(255, 255, 255, 0.98)',
                                backdrop: 'rgba(0, 0, 0, 0.4)',
                                customClass: {
                                    popup: 'rounded-2xl shadow-2xl border border-white/20'
                                }
                            });

                            failureCallback(error);
                        });
                },
                eventClick: function(info) {
                    info.jsEvent.preventDefault();
                    showEventDetails(info.event);
                },
                dateClick: function(info) {
                    const dayEl = info.dayEl;
                    dayEl.style.transform = 'scale(0.98)';
                    setTimeout(() => {
                        dayEl.style.transform = 'scale(1)';
                    }, 150);

                    console.log('Clicked on: ' + info.dateStr);
                },
                eventDidMount: function(info) {
                    info.el.setAttribute('title', `${info.event.title} - Click for detailed container information`);

                    info.el.addEventListener('mouseenter', function() {
                        this.style.transform = 'translateY(-2px) scale(1.05)';
                        this.style.zIndex = '1000';
                    });

                    info.el.addEventListener('mouseleave', function() {
                        this.style.transform = 'translateY(0) scale(1)';
                        this.style.zIndex = 'auto';
                    });
                },
                loading: function(isLoading) {
                    showLoading(isLoading);
                },
                eventDisplay: 'block',
                dayMaxEvents: 4,
                moreLinkClick: 'popover',
                eventOrder: function(a, b) {
                    if (a.extendedProps.type === 'departure' && b.extendedProps.type === 'arrival') {
                        return -1;
                    } else if (a.extendedProps.type === 'arrival' && b.extendedProps.type === 'departure') {
                        return 1;
                    }
                    return 0;
                },
                datesSet: function(dateInfo) {
                    setTimeout(() => {
                        updateSelectorFromCalendar();
                    }, 100);
                },
                eventMouseEnter: function(info) {
                    info.el.style.boxShadow = '0 8px 30px rgba(0,0,0,0.2)';
                    showEventTooltip(info.event, info.jsEvent);
                },
                eventMouseLeave: function(info) {
                    info.el.style.boxShadow = '0 4px 15px rgba(0,0,0,0.1)';
                    hideEventTooltip();
                }
            });

            calendar.render();

            initializeMonthYearSelectors();
            loadShipmentReferences();
            loadLocations();

            setTimeout(() => {
                showNotification('Welcome to your Shipment Calendar!', 'info');
            }, 1000);

            // Auto-refresh every 5 minutes
            setInterval(() => {
                console.log('Auto-refreshing calendar...');
                calendar.refetchEvents();
                showNotification('Calendar auto-refreshed', 'info');
            }, 300000);

            // Keyboard shortcuts
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeContainerSidebar();
                }

                if (e.ctrlKey || e.metaKey) {
                    switch (e.key) {
                        case 'r':
                            e.preventDefault();
                            refreshCalendar();
                            break;
                        case '1':
                            e.preventDefault();
                            filterEvents('all');
                            break;
                        case '2':
                            e.preventDefault();
                            filterEvents('departures');
                            break;
                        case '3':
                            e.preventDefault();
                            filterEvents('arrivals');
                            break;
                    }
                }
            });
        });

        document.documentElement.style.scrollBehavior = 'smooth';

        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in');
                }
            });
        }, observerOptions);

        window.addEventListener('load', function() {
            const loadTime = performance.now();
            console.log(`Calendar loaded in ${Math.round(loadTime)}ms`);

            if (loadTime > 3000) {
                showNotification('Slow connection detected. Consider refreshing if issues persist.', 'warning');
            }
        });

        window.addEventListener('error', function(e) {
            console.error('Calendar error:', e.error);
            showNotification('An unexpected error occurred. Please refresh the page.', 'error');
        });

        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.addEventListener('message', function(event) {
                if (event.data && event.data.type === 'CACHE_UPDATED') {
                    showNotification('New version available! Refresh to update.', 'info');
                }
            });
        }
    </script>
</body>

</html>