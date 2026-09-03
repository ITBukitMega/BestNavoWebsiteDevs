<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="{{ \App\Providers\AppServiceProvider::versionedAsset('bm-nobg.ico') }}">
    <title>Settings | BM Logistics</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .bg-pattern {
            background-image:
                radial-gradient(circle at 25% 25%, rgba(16, 185, 129, 0.02) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(5, 150, 105, 0.02) 0%, transparent 50%);
        }

        .glass-effect {
            backdrop-filter: blur(20px);
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .toggle-switch {
            position: relative;
            width: 60px;
            height: 30px;
            cursor: pointer;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .toggle-slider {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #cbd5e0;
            border-radius: 30px;
            transition: 0.3s;
        }

        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 22px;
            width: 22px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            border-radius: 50%;
            transition: 0.3s;
        }

        input:checked + .toggle-slider {
            background: linear-gradient(135deg, #10b981, #059669);
        }

        input:checked + .toggle-slider:before {
            transform: translateX(30px);
        }

        .time-input {
            font-size: 1.25rem;
            font-weight: 600;
            color: #047857;
            text-align: center;
        }

        .stat-card {
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.15);
        }

        .refresh-progress-bar {
            height: 6px;
            background: linear-gradient(90deg, #10b981, #059669);
            border-radius: 3px;
            transition: width 0.5s ease;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .spinner {
            animation: spin 1s linear infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        .pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        /* Disabled state styling */
        input:disabled,
        button:disabled {
            opacity: 0.5;
            cursor: not-allowed !important;
        }

        .toggle-switch input:disabled + .toggle-slider {
            opacity: 0.5;
            cursor: not-allowed;
        }

        button:disabled:hover {
            transform: none !important;
            box-shadow: none !important;
        }

        input:disabled {
            background-color: #f3f4f6;
            color: #9ca3af;
        }

        /* Password Input Styling */
        .password-input-wrapper {
            position: relative;
        }

        .password-toggle-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6b7280;
            transition: color 0.2s;
        }

        .password-toggle-btn:hover {
            color: #059669;
        }

        .password-strength-bar {
            height: 4px;
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        .strength-weak { 
            width: 33.33%; 
            background: linear-gradient(90deg, #ef4444, #dc2626);
        }

        .strength-medium { 
            width: 66.66%; 
            background: linear-gradient(90deg, #f59e0b, #d97706);
        }

        .strength-strong { 
            width: 100%; 
            background: linear-gradient(90deg, #10b981, #059669);
        }
    </style>
</head>

<body class="h-full bg-pattern">
    <!-- Include Sidebar -->
    @include('components.sidebar')

    <!-- Main Content -->
    <div class="lg:pl-64 min-h-screen">
        <!-- Spacer for user greeting -->
        <div class="h-3"></div>

        <!-- Header -->
        <header class="pt-8 pb-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center space-y-6">
                    <div class="inline-flex items-center space-x-3 bg-white/90 backdrop-blur-sm rounded-full px-6 py-3 border border-gray-200 shadow-lg">
                        <div class="w-8 h-8 bg-gradient-to-r from-emerald-600 to-green-600 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <span class="text-gray-700 font-semibold">System Settings</span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl font-bold text-gray-900 tracking-tight">
                        Settings & Security
                    </h1>

                    <p class="max-w-2xl mx-auto text-lg text-gray-600">
                        Manage your account security and system preferences
                    </p>
                </div>
            </div>
        </header>

        <!-- Force Password Change Alert -->
        @if($forcePasswordChange && $mustChangePassword)
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-6">
            <div class="bg-red-50 border-l-4 border-red-500 p-6 rounded-lg shadow-lg">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="w-7 h-7 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-bold text-red-800 mb-2">🔐 Password Change Required</h3>
                        <p class="text-sm text-red-700 leading-relaxed">
                            You are currently using the default password. For security reasons, you <strong>must change your password</strong> before accessing the system. 
                            Please create a strong password with at least 8 characters, including uppercase, lowercase, and numbers.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @if(!$isAdmin && !$mustChangePassword)
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-6">
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-lg shadow-sm">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-yellow-800">
                            <strong>View Only Mode:</strong> You have {{ ucfirst($role) }} access. Only administrators can modify API refresh settings.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Main Settings Container -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                
                <!-- Left Column: Change Password -->
                <div class="space-y-8">
                    <!-- Change Password Card -->
                    <div class="glass-effect rounded-2xl shadow-xl p-8">
                        <div class="flex items-center space-x-3 mb-6">
                            <div class="w-10 h-10 bg-gradient-to-r from-emerald-600 to-green-600 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900">Change Password</h3>
                                <p class="text-sm text-gray-500">Update your account password</p>
                            </div>
                        </div>

                        <form id="changePasswordForm" class="space-y-5">
                            @csrf
                            
                            <!-- Current Password -->
                            <div>
                                <label for="current_password" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Current Password
                                </label>
                                <div class="password-input-wrapper">
                                    <input type="password" id="current_password" name="current_password" required
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all pr-12"
                                        placeholder="Enter current password">
                                    <button type="button" onclick="togglePassword('current_password')" class="password-toggle-btn">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- New Password -->
                            <div>
                                <label for="new_password" class="block text-sm font-semibold text-gray-700 mb-2">
                                    New Password
                                </label>
                                <div class="password-input-wrapper">
                                    <input type="password" id="new_password" name="new_password" required
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all pr-12"
                                        placeholder="Enter new password"
                                        oninput="checkPasswordStrength()">
                                    <button type="button" onclick="togglePassword('new_password')" class="password-toggle-btn">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </button>
                                </div>
                                
                                <!-- Password Strength Indicator -->
                                <div class="mt-2 space-y-2">
                                    <div class="w-full bg-gray-200 rounded-full h-1 overflow-hidden">
                                        <div id="passwordStrengthBar" class="password-strength-bar"></div>
                                    </div>
                                    <p id="passwordStrengthText" class="text-xs text-gray-500"></p>
                                </div>

                                <!-- Password Requirements -->
                                <div class="mt-3 space-y-1">
                                    <p class="text-xs font-semibold text-gray-700">Password requirements:</p>
                                    <ul class="text-xs text-gray-600 space-y-1 ml-4">
                                        <li id="req-length" class="flex items-center space-x-2">
                                            <span class="text-gray-400">○</span>
                                            <span>Minimum 8 characters</span>
                                        </li>
                                        <li id="req-uppercase" class="flex items-center space-x-2">
                                            <span class="text-gray-400">○</span>
                                            <span>At least one uppercase letter</span>
                                        </li>
                                        <li id="req-lowercase" class="flex items-center space-x-2">
                                            <span class="text-gray-400">○</span>
                                            <span>At least one lowercase letter</span>
                                        </li>
                                        <li id="req-number" class="flex items-center space-x-2">
                                            <span class="text-gray-400">○</span>
                                            <span>At least one number</span>
                                        </li>
                                        <li id="req-default" class="flex items-center space-x-2">
                                            <span class="text-gray-400">○</span>
                                            <span>Cannot be default password</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Confirm Password -->
                            <div>
                                <label for="confirm_password" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Confirm New Password
                                </label>
                                <div class="password-input-wrapper">
                                    <input type="password" id="confirm_password" name="confirm_password" required
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all pr-12"
                                        placeholder="Confirm new password"
                                        oninput="checkPasswordMatch()">
                                    <button type="button" onclick="togglePassword('confirm_password')" class="password-toggle-btn">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </button>
                                </div>
                                <p id="passwordMatchText" class="mt-2 text-xs"></p>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" id="changePasswordBtn"
                                class="w-full bg-gradient-to-r from-emerald-600 to-emerald-500 text-white font-bold py-4 px-6 rounded-xl hover:from-emerald-700 hover:to-emerald-600 transform hover:scale-[1.02] transition-all duration-200 shadow-lg flex items-center justify-center space-x-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Update Password</span>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Right Column: API Refresh Settings (only if not forced to change password or if admin) -->
                @if(!$mustChangePassword || $isAdmin)
                <div class="space-y-8">
                    <!-- Auto Refresh Settings Card -->
                    <div class="glass-effect rounded-2xl shadow-xl p-8">
                        <div class="flex items-center space-x-3 mb-6">
                            <div class="w-10 h-10 bg-gradient-to-r from-blue-600 to-blue-500 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900">API Refresh Settings</h3>
                                <p class="text-sm text-gray-500">Configure automatic data refresh</p>
                            </div>
                        </div>

                        <form id="settingsForm" class="space-y-6">
                            @csrf
                            
                            <!-- Auto Refresh Toggle -->
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                                <div class="flex-1">
                                    <label class="block text-sm font-semibold text-gray-900 mb-1">
                                        Automatic Daily Refresh
                                    </label>
                                    <p class="text-xs text-gray-600">
                                        Automatically refresh shipment data every day
                                    </p>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" 
                                           id="auto_refresh_enabled" 
                                           name="auto_refresh_enabled"
                                           {{ $settings['auto_refresh_enabled'] ? 'checked' : '' }}
                                           {{ $isAdmin ? '' : 'disabled' }}>
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>

                            <!-- Refresh Times: selalu tepat 2 jadwal tetap per hari, admin cuma bisa ubah jamnya -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-900 mb-3">
                                    Scheduled Refresh Times (WIB)
                                </label>
                                <div id="refreshTimesList" class="space-y-3">
                                    @foreach($settings['auto_refresh_time'] as $index => $time)
                                    <div class="flex items-center gap-2 refresh-time-row">
                                        <span class="text-xs font-semibold text-gray-500 w-16 shrink-0">Jadwal {{ $index + 1 }}</span>
                                        <input type="time"
                                               name="auto_refresh_time[]"
                                               value="{{ $time }}"
                                               {{ $isAdmin ? '' : 'disabled' }}
                                               class="time-input flex-1 px-6 py-4 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all bg-gradient-to-br from-emerald-50 to-green-50">
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Save Button -->
                            @if($isAdmin)
                            <button type="submit" id="saveSettingsBtn"
                                class="w-full bg-gradient-to-r from-emerald-600 to-emerald-500 text-white font-bold py-4 px-6 rounded-xl hover:from-emerald-700 hover:to-emerald-600 transform hover:scale-[1.02] transition-all duration-200 shadow-lg flex items-center justify-center space-x-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                                </svg>
                                <span>Save Settings</span>
                            </button>
                            @endif
                        </form>
                    </div>

                    <!-- Refresh Status Card -->
                    <div class="glass-effect rounded-2xl shadow-xl p-8">
                        <div class="flex items-center justify-between mb-6">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-gradient-to-r from-purple-600 to-purple-500 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900">Refresh Status</h3>
                                    <p class="text-sm text-gray-500">Current system status</p>
                                </div>
                            </div>
                        </div>

                        <!-- Stats Grid -->
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div class="stat-card bg-gradient-to-br from-blue-50 to-blue-100 p-4 rounded-xl">
                                <p class="text-xs font-semibold text-blue-600 uppercase mb-1">Pending Shipments</p>
                                <p class="text-3xl font-black text-blue-700">{{ $pendingRefreshCount }}</p>
                            </div>
                            <div class="stat-card bg-gradient-to-br from-emerald-50 to-emerald-100 p-4 rounded-xl">
                                <p class="text-xs font-semibold text-emerald-600 uppercase mb-1">Status</p>
                                <p class="text-lg font-bold text-emerald-700" id="refreshStatus">
                                    @if($settings['last_refresh_status'] === 'running')
                                        <span class="text-blue-600 pulse">Running...</span>
                                    @elseif($settings['last_refresh_status'] === 'completed' || $settings['last_refresh_status'] === 'success')
                                        <span class="text-green-600">Success</span>
                                    @elseif($settings['last_refresh_status'] === 'failed')
                                        <span class="text-red-600">Failed</span>
                                    @else
                                        <span class="text-gray-600">Pending</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        @if($settings['last_refresh_at'])
                        <div class="mb-6 p-4 bg-gray-50 rounded-xl">
                            <p class="text-xs font-semibold text-gray-600 mb-1">Last Refresh</p>
                            <p class="text-sm font-bold text-gray-900">{{ $settings['last_refresh_at'] }}</p>
                            
                            @if(!empty($settings['last_refresh_summary']))
                            <div class="mt-3 grid grid-cols-3 gap-2 text-center">
                                <div>
                                    <p class="text-xs text-gray-600">Total</p>
                                    <p class="text-lg font-bold text-gray-900">{{ $settings['last_refresh_summary']['total'] ?? 0 }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-600">Processed</p>
                                    <p class="text-lg font-bold text-green-600">{{ $settings['last_refresh_summary']['processed'] ?? 0 }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-600">Failed</p>
                                    <p class="text-lg font-bold text-red-600">{{ $settings['last_refresh_summary']['failed'] ?? 0 }}</p>
                                </div>
                            </div>
                            @endif
                        </div>
                        @endif

                        <!-- Progress Bar (hidden by default) -->
                        <div id="refreshProgress" class="mb-6 hidden">
                            <div class="flex items-center justify-between mb-2">
                                <p class="text-sm font-semibold text-gray-700">Processing...</p>
                                <p class="text-sm font-bold text-emerald-600" id="progressPercentage">0%</p>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2 overflow-hidden">
                                <div id="progressBar" class="refresh-progress-bar" style="width: 0%"></div>
                            </div>
                            <div class="mt-3 text-xs text-gray-600 space-y-1">
                                <p>Current BL: <span id="currentBL" class="font-semibold text-gray-900">-</span></p>
                                <p>Progress: <span id="progressProcessed" class="font-semibold">0</span> / <span id="progressTotal" class="font-semibold">0</span></p>
                                <p>Failed: <span id="progressFailed" class="font-semibold text-red-600">0</span></p>
                            </div>
                        </div>

                        <!-- Manual Refresh Button -->
                        @if($isAdmin)
                        <button onclick="manualRefresh()" id="manualRefreshBtn"
                            class="w-full bg-gradient-to-r from-blue-600 to-blue-500 text-white font-bold py-4 px-6 rounded-xl hover:from-blue-700 hover:to-blue-600 transform hover:scale-[1.02] transition-all duration-200 shadow-lg flex items-center justify-center space-x-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            <span>Refresh Now</span>
                        </button>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </main>
    </div>

    <script>
        // ===== PASSWORD CHANGE FUNCTIONALITY =====
        
        // Toggle password visibility
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            input.type = input.type === 'password' ? 'text' : 'password';
        }

        // Check password strength
        function checkPasswordStrength() {
            const password = document.getElementById('new_password').value;
            const strengthBar = document.getElementById('passwordStrengthBar');
            const strengthText = document.getElementById('passwordStrengthText');

            // Check requirements
            const hasLength = password.length >= 8;
            const hasUppercase = /[A-Z]/.test(password);
            const hasLowercase = /[a-z]/.test(password);
            const hasNumber = /\d/.test(password);
            const notDefault = password !== 'Cideng1417';

            // Update requirement indicators
            updateRequirement('req-length', hasLength);
            updateRequirement('req-uppercase', hasUppercase);
            updateRequirement('req-lowercase', hasLowercase);
            updateRequirement('req-number', hasNumber);
            updateRequirement('req-default', notDefault);

            // Calculate strength
            let strength = 0;
            if (hasLength) strength++;
            if (hasUppercase) strength++;
            if (hasLowercase) strength++;
            if (hasNumber) strength++;
            if (notDefault) strength++;

            // Update strength bar
            strengthBar.className = 'password-strength-bar';
            if (strength === 0) {
                strengthBar.style.width = '0%';
                strengthText.textContent = '';
            } else if (strength <= 2) {
                strengthBar.classList.add('strength-weak');
                strengthText.textContent = 'Weak password';
                strengthText.className = 'text-xs text-red-600 font-semibold';
            } else if (strength <= 4) {
                strengthBar.classList.add('strength-medium');
                strengthText.textContent = 'Medium strength password';
                strengthText.className = 'text-xs text-orange-600 font-semibold';
            } else {
                strengthBar.classList.add('strength-strong');
                strengthText.textContent = 'Strong password';
                strengthText.className = 'text-xs text-green-600 font-semibold';
            }

            checkPasswordMatch();
        }

        // Update requirement indicator
        function updateRequirement(reqId, met) {
            const element = document.getElementById(reqId);
            const circle = element.querySelector('span:first-child');
            const text = element.querySelector('span:last-child');

            if (met) {
                circle.textContent = '✓';
                circle.className = 'text-green-600 font-bold';
                text.className = 'text-green-700';
            } else {
                circle.textContent = '○';
                circle.className = 'text-gray-400';
                text.className = 'text-gray-600';
            }
        }

        // Check if passwords match
        function checkPasswordMatch() {
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const matchText = document.getElementById('passwordMatchText');

            if (confirmPassword === '') {
                matchText.textContent = '';
                return;
            }

            if (newPassword === confirmPassword) {
                matchText.textContent = '✓ Passwords match';
                matchText.className = 'mt-2 text-xs text-green-600 font-semibold';
            } else {
                matchText.textContent = '✗ Passwords do not match';
                matchText.className = 'mt-2 text-xs text-red-600 font-semibold';
            }
        }

        // Handle password change form submission
        document.getElementById('changePasswordForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const btn = document.getElementById('changePasswordBtn');
            const originalHTML = btn.innerHTML;

            // Disable button and show loading
            btn.disabled = true;
            btn.innerHTML = `
                <svg class="w-5 h-5 spinner" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                <span>Updating...</span>
            `;

            try {
                const formData = new FormData(this);
                const response = await fetch('/settings/change-password', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    await Swal.fire({
                        icon: 'success',
                        title: 'Password Changed!',
                        text: result.message,
                        confirmButtonColor: '#10b981',
                        timer: 3000
                    });

                    // Reset form
                    this.reset();
                    document.getElementById('passwordStrengthBar').style.width = '0%';
                    document.getElementById('passwordStrengthText').textContent = '';
                    document.getElementById('passwordMatchText').textContent = '';

                    // Reset requirement indicators
                    ['req-length', 'req-uppercase', 'req-lowercase', 'req-number', 'req-default'].forEach(reqId => {
                        updateRequirement(reqId, false);
                    });

                    // Redirect if was forced to change password
                    @if($mustChangePassword)
                        setTimeout(() => {
                            window.location.href = '/dashboard-db';
                        }, 1500);
                    @endif

                } else {
                    let errorMessage = result.message;
                    if (result.errors) {
                        errorMessage += '\n\n';
                        Object.values(result.errors).forEach(errors => {
                            errors.forEach(error => {
                                errorMessage += error + '\n';
                            });
                        });
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Password Change Failed',
                        text: errorMessage,
                        confirmButtonColor: '#ef4444'
                    });
                }

            } catch (error) {
                console.error('Password change error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred. Please try again.',
                    confirmButtonColor: '#ef4444'
                });
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalHTML;
            }
        });

        // ===== API REFRESH SETTINGS FUNCTIONALITY =====

        @if(!$mustChangePassword || $isAdmin)
        // Save settings form
        document.getElementById('settingsForm')?.addEventListener('submit', async function(e) {
            e.preventDefault();

            const btn = document.getElementById('saveSettingsBtn');
            const originalHTML = btn.innerHTML;

            btn.disabled = true;
            btn.innerHTML = `
                <svg class="w-5 h-5 spinner" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                <span>Saving...</span>
            `;

            try {
                const times = Array.from(document.querySelectorAll('input[name="auto_refresh_time[]"]'))
                    .map(input => input.value)
                    .filter(v => v);

                const formData = {
                    auto_refresh_enabled: document.getElementById('auto_refresh_enabled').checked,
                    auto_refresh_time: times
                };

                const response = await fetch('/settings/update', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(formData)
                });

                const result = await response.json();

                if (result.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Settings Saved!',
                        text: result.message,
                        confirmButtonColor: '#10b981',
                        timer: 2000
                    });
                } else {
                    throw new Error(result.message);
                }

            } catch (error) {
                console.error('Save settings error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Failed to Save',
                    text: error.message || 'An error occurred',
                    confirmButtonColor: '#ef4444'
                });
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalHTML;
            }
        });

        // Manual refresh function
        async function manualRefresh() {
            const btn = document.getElementById('manualRefreshBtn');
            const originalHTML = btn.innerHTML;

            const result = await Swal.fire({
                title: 'Start Manual Refresh?',
                html: `
                    <div class="text-left space-y-2">
                        <p>This will refresh tracking data for <strong>{{ $pendingRefreshCount }}</strong> pending shipments.</p>
                        <p class="text-sm text-gray-600">This process may take several minutes.</p>
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, Start Refresh',
                cancelButtonText: 'Cancel'
            });

            if (!result.isConfirmed) return;

            btn.disabled = true;
            btn.innerHTML = `
                <svg class="w-5 h-5 spinner" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                <span>Starting...</span>
            `;

            document.getElementById('refreshStatus').innerHTML = '<span class="text-blue-600">Starting</span>';
            document.getElementById('refreshProgress').classList.remove('hidden');

            try {
                const response = await fetch('/settings/manual-refresh', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });

                const result = await response.json();

                if (result.success && result.status === 'running') {
                    Swal.fire({
                        icon: 'info',
                        title: 'Refresh Started!',
                        text: 'Processing in background. This page will show real-time progress.',
                        confirmButtonColor: '#10b981',
                        timer: 3000
                    });

                    btn.innerHTML = `
                        <svg class="w-5 h-5 spinner" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        <span>Processing...</span>
                    `;

                    startStatusPolling();

                } else if (!result.success) {
                    throw new Error(result.message || 'Failed to start refresh');
                }

            } catch (error) {
                console.error('Refresh error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Refresh Failed',
                    text: error.message || 'An error occurred during refresh',
                    confirmButtonColor: '#ef4444'
                });
                
                btn.disabled = false;
                btn.innerHTML = originalHTML;
                document.getElementById('refreshProgress').classList.add('hidden');
                document.getElementById('refreshStatus').innerHTML = '<span class="text-red-600">Failed</span>';
            }
        }

        // Poll for status updates during refresh
        let pollInterval = null;
        let pollCount = 0;
        const MAX_POLL_TIME = 1800000; // 30 minutes max

        function startStatusPolling() {
            pollCount = 0;
            const startTime = Date.now();

            pollInterval = setInterval(async () => {
                try {
                    pollCount++;
                    const elapsed = Date.now() - startTime;

                    if (elapsed > MAX_POLL_TIME) {
                        stopStatusPolling();
                        Swal.fire({
                            icon: 'warning',
                            title: 'Timeout',
                            text: 'Refresh is taking longer than expected. Please check logs.',
                            confirmButtonColor: '#f59e0b'
                        });
                        return;
                    }

                    const response = await fetch('/settings/refresh-status');
                    const data = await response.json();

                    if (data.progress) {
                        const progress = data.progress;
                        
                        document.getElementById('progressBar').style.width = progress.progress + '%';
                        document.getElementById('progressPercentage').textContent = progress.progress + '%';
                        document.getElementById('progressProcessed').textContent = progress.processed || 0;
                        document.getElementById('progressTotal').textContent = progress.total || 0;
                        document.getElementById('progressFailed').textContent = progress.failed || 0;
                        
                        if (progress.current_bl) {
                            document.getElementById('currentBL').textContent = progress.current_bl;
                        }
                    }

                    const statusEl = document.getElementById('refreshStatus');
                    if (data.status === 'running') {
                        statusEl.innerHTML = '<span class="text-blue-600 pulse">Running...</span>';
                    } else if (data.status === 'completed' || data.status === 'success') {
                        statusEl.innerHTML = '<span class="text-green-600">Success</span>';
                        stopStatusPolling();
                        
                        Swal.fire({
                            icon: 'success',
                            title: 'Refresh Completed!',
                            html: `
                                <div class="text-left space-y-1">
                                    <p><strong>Processed:</strong> ${data.summary?.processed || 0} / ${data.summary?.total || 0}</p>
                                    <p><strong>Failed:</strong> ${data.summary?.failed || 0}</p>
                                    <p><strong>Duration:</strong> ${data.summary?.duration || '0s'}</p>
                                </div>
                            `,
                            confirmButtonColor: '#10b981'
                        }).then(() => {
                            location.reload();
                        });
                    } else if (data.status === 'failed') {
                        statusEl.innerHTML = '<span class="text-red-600">Failed</span>';
                        stopStatusPolling();
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Refresh Failed',
                            text: 'Please check the logs for details',
                            confirmButtonColor: '#ef4444'
                        });
                    }

                } catch (error) {
                    console.error('Error polling status:', error);
                }
            }, 2000);
        }

        function stopStatusPolling() {
            if (pollInterval) {
                clearInterval(pollInterval);
                pollInterval = null;
            }
            
            const btn = document.getElementById('manualRefreshBtn');
            btn.disabled = false;
            btn.innerHTML = `
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                <span>Refresh Now</span>
            `;
            document.getElementById('refreshProgress').classList.add('hidden');
        }

        // Check status on page load
        document.addEventListener('DOMContentLoaded', function() {
            const currentStatus = '{{ $settings["last_refresh_status"] }}';
            if (currentStatus === 'running') {
                document.getElementById('manualRefreshBtn').disabled = true;
                document.getElementById('manualRefreshBtn').innerHTML = `
                    <svg class="w-5 h-5 spinner" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    <span>Processing...</span>
                `;
                document.getElementById('refreshProgress').classList.remove('hidden');
                startStatusPolling();
            }
        });
        @endif
    </script>
</body>

</html>