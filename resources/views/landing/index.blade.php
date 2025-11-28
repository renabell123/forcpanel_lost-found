<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>FoundU - Simplify Lost and Found Management for Your Organization</title>
    <meta name="description" content="Track items, manage claims, and get notifications all in one app. Start your 15-day free trial today.">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .section-padding {
            padding: 5rem 0;
        }
        @media (max-width: 768px) {
            .section-padding {
                padding: 3rem 0;
            }
        }
        .feature-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .pricing-card {
            transition: transform 0.3s ease;
        }
        .pricing-card:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-md fixed w-full z-50 top-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-14">
                <div class="flex items-center">
                    <img src="/images/foundu-logo.png" alt="FoundU Logo" class="h-9 w-9 mr-2">
                    <span class="text-lg font-bold gradient-text">FoundU</span>
                </div>
                <div class="hidden md:flex items-center space-x-3">
                    <a href="#features" class="text-gray-600 hover:text-gray-900 px-3 py-1.5 text-sm">Features</a>
                    <a href="#how-it-works" class="text-gray-600 hover:text-gray-900 px-3 py-1.5 text-sm">How It Works</a>
                    <a href="#pricing" class="text-gray-600 hover:text-gray-900 px-3 py-1.5 text-sm">Pricing</a>
                <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900 px-3 py-1.5 text-sm">Login (Admins/Orgs)</a>
                <a href="#signup" class="bg-purple-600 text-white px-4 py-1.5 rounded-lg hover:bg-purple-700 transition text-sm">Sign Up</a>
                </div>
                <div class="md:hidden">
                    <button id="mobile-menu-button" class="text-gray-600 hover:text-gray-900">
                        <i class="fas fa-bars text-lg"></i>
                    </button>
                </div>
            </div>
        </div>
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="#features" class="block px-3 py-2 text-gray-600 hover:text-gray-900">Features</a>
                <a href="#how-it-works" class="block px-3 py-2 text-gray-600 hover:text-gray-900">How It Works</a>
                <a href="#pricing" class="block px-3 py-2 text-gray-600 hover:text-gray-900">Pricing</a>
                <a href="{{ route('login') }}" class="block px-3 py-2 text-gray-600 hover:text-gray-900">Login (Admins/Orgs)</a>
                <a href="#signup" class="block px-3 py-2 bg-purple-600 text-white rounded-lg text-center">Sign Up</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="gradient-bg text-white section-padding mt-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6">
                    Simplify Lost and Found Management for Your Organization
                </h1>
                <p class="text-xl md:text-2xl mb-8 text-purple-100">
                    Track items, manage claims, and get notifications all in one app.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <a href="#signup" class="bg-white text-purple-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition shadow-lg">
                        Start Free Trial
                    </a>
                    <a href="{{ route('login') }}" class="bg-purple-700 text-white px-8 py-3 rounded-lg font-semibold hover:bg-purple-800 transition shadow-lg">
                        Login (Admins/Orgs)
                    </a>
                    <a href="https://play.google.com/store/apps" target="_blank" class="bg-transparent border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-purple-600 transition">
                        Download App
                    </a>
                </div>
                <p class="mt-6 text-purple-200 text-sm">
                    <i class="fas fa-check-circle mr-2"></i>15-day free trial • No credit card required
                </p>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="section-padding bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Powerful Features</h2>
                <p class="text-xl text-gray-600">Everything you need to manage lost and found items efficiently</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="feature-card bg-gray-50 p-6 rounded-lg">
                    <div class="text-purple-600 text-4xl mb-4">
                        <i class="fas fa-bell"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">In-App Notifications</h3>
                    <p class="text-gray-600">Stay updated with real-time notifications for new items, claims, and status updates.</p>
                </div>
                
                <!-- Feature 2 -->
                <div class="feature-card bg-gray-50 p-6 rounded-lg">
                    <div class="text-purple-600 text-4xl mb-4">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Admin Dashboard</h3>
                    <p class="text-gray-600">Comprehensive dashboard for claim approvals, item management, and analytics.</p>
                </div>
                
                <!-- Feature 3 -->
                <div class="feature-card bg-gray-50 p-6 rounded-lg">
                    <div class="text-purple-600 text-4xl mb-4">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Inventory Management</h3>
                    <p class="text-gray-600">Organize and track all lost and found items with detailed information and photos.</p>
                </div>
                
                <!-- Feature 4 -->
                <div class="feature-card bg-gray-50 p-6 rounded-lg">
                    <div class="text-purple-600 text-4xl mb-4">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Reporting & Analytics</h3>
                    <p class="text-gray-600">Generate reports and analyze data to improve your lost and found operations.</p>
                </div>
                
                <!-- Feature 5 -->
                <div class="feature-card bg-gray-50 p-6 rounded-lg">
                    <div class="text-purple-600 text-4xl mb-4">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Multi-User Support</h3>
                    <p class="text-gray-600">Support for organizations and end-users with role-based access control.</p>
                </div>
                
                <!-- Feature 6 -->
                <div class="feature-card bg-gray-50 p-6 rounded-lg">
                    <div class="text-purple-600 text-4xl mb-4">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Mobile App</h3>
                    <p class="text-gray-600">Access your lost and found system on the go with our mobile application.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="section-padding bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">How It Works</h2>
                <p class="text-xl text-gray-600">Get started in just a few simple steps</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Step 1 -->
                <div class="text-center">
                    <div class="bg-purple-600 text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
                        1
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Sign Up</h3>
                    <p class="text-gray-600">Create your account and start your 15-day free trial</p>
                </div>
                
                <!-- Step 2 -->
                <div class="text-center">
                    <div class="bg-purple-600 text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
                        2
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Add Organization</h3>
                    <p class="text-gray-600">Set up your organization and add team members</p>
                </div>
                
                <!-- Step 3 -->
                <div class="text-center">
                    <div class="bg-purple-600 text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
                        3
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Start Tracking</h3>
                    <p class="text-gray-600">Begin tracking lost and found items in your system</p>
                </div>
                
                <!-- Step 4 -->
                <div class="text-center">
                    <div class="bg-purple-600 text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
                        4
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Manage Claims</h3>
                    <p class="text-gray-600">Receive notifications and manage item claims efficiently</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="pricing" class="section-padding bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Simple Pricing</h2>
                <p class="text-xl text-gray-600">Choose the plan that works best for your organization</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                <!-- Monthly Plan -->
                <div class="pricing-card bg-white border-2 border-gray-200 rounded-lg p-8">
                    <div class="text-center">
                        <h3 class="text-2xl font-bold mb-2">Monthly Plan</h3>
                        <div class="text-4xl font-bold text-purple-600 mb-4">₱999<span class="text-lg text-gray-600">/month</span></div>
                        <ul class="text-left space-y-3 mb-6">
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                All features included
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                Unlimited items
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                Unlimited users
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                Priority support
                            </li>
                        </ul>
                        <a href="#signup" class="block w-full bg-purple-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-purple-700 transition text-center">
                            Get Started
                        </a>
                    </div>
                </div>
                
                <!-- Yearly Plan -->
                <div class="pricing-card bg-purple-600 text-white rounded-lg p-8 relative">
                    <div class="absolute top-0 right-0 bg-yellow-400 text-gray-900 px-4 py-1 rounded-bl-lg rounded-tr-lg text-sm font-bold">
                        BEST VALUE
                    </div>
                    <div class="text-center">
                        <h3 class="text-2xl font-bold mb-2">Yearly Plan</h3>
                        <div class="text-4xl font-bold mb-4">₱9,999<span class="text-lg text-purple-200">/year</span></div>
                        <div class="text-purple-200 mb-4">Save ₱1,989 (2 months free)</div>
                        <ul class="text-left space-y-3 mb-6">
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-300 mr-2"></i>
                                All features included
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-300 mr-2"></i>
                                Unlimited items
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-300 mr-2"></i>
                                Unlimited users
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-300 mr-2"></i>
                                Priority support
                            </li>
                        </ul>
                        <a href="#signup" class="block w-full bg-white text-purple-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition text-center">
                            Get Started
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Trial Info -->
            <div class="mt-8 text-center">
                <div class="bg-green-50 border border-green-200 rounded-lg p-6 max-w-2xl mx-auto">
                    <h3 class="text-xl font-semibold text-green-800 mb-2">
                        <i class="fas fa-gift mr-2"></i>15-Day Free Trial
                    </h3>
                    <p class="text-green-700">
                        Start with a 15-day free trial. No credit card required. Cancel anytime during the trial period.
                    </p>
                </div>
            </div>
            
            <!-- Payment Method -->
            <div class="mt-8 text-center">
                <p class="text-gray-600 mb-4 font-semibold">Payment Method:</p>
                <div class="flex items-center justify-center">
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 max-w-md">
                        <i class="fas fa-mobile-alt text-blue-600 text-3xl mb-3"></i>
                        <p class="text-blue-800 font-semibold text-lg mb-2">GCash</p>
                        <p class="text-sm text-blue-600 mb-3">Pay via GCash personal account</p>
                        <div class="bg-white border border-blue-100 rounded p-3 text-left">
                            <p class="text-xs text-gray-700 font-semibold mb-1">Payment Instructions:</p>
                            <ol class="text-xs text-gray-600 space-y-1 list-decimal list-inside">
                                <li>Complete your 15-day free trial</li>
                                <li>You'll receive payment instructions via email</li>
                                <li>Send payment to our GCash account</li>
                                <li>Your subscription will be activated</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call-to-Action Section -->
    <section class="section-padding gradient-bg text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Ready to Get Started?</h2>
            <p class="text-xl mb-8 text-purple-100">Join organizations already using FoundU to manage their lost and found items.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="#signup" class="bg-white text-purple-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition shadow-lg">
                    Start Free Trial
                </a>
                <a href="{{ route('login') }}" class="bg-purple-700 text-white px-8 py-3 rounded-lg font-semibold hover:bg-purple-800 transition shadow-lg">
                    Login (Admins/Orgs)
                </a>
                <a href="https://play.google.com/store/apps" target="_blank" class="bg-transparent border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-purple-600 transition">
                    Download App
                </a>
            </div>
        </div>
    </section>

    <!-- Organization Sign-Up Form Section -->
    <section id="signup" class="section-padding bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-lg p-8">
                <div class="text-center mb-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">Organization Sign-Up</h2>
                    <p class="text-gray-600">Start your 15-day free trial today</p>
                </div>
                
                <form action="{{ route('organization.register') }}" method="POST" id="registration-form" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- Organization Information -->
                    <div class="mb-8">
                        <h3 class="text-xl font-semibold text-gray-900 mb-4 border-b pb-2">Organization Information</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="organization_name" class="block text-sm font-medium text-gray-700 mb-1">Organization Name *</label>
                                <input type="text" id="organization_name" name="organization_name" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                    value="{{ old('organization_name') }}">
                                @error('organization_name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label for="organization_type" class="block text-sm font-medium text-gray-700 mb-1">Organization Type *</label>
                                <select id="organization_type" name="organization_type" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                    <option value="">Select Type</option>
                                    <option value="School" {{ old('organization_type') == 'School' ? 'selected' : '' }}>School</option>
                                    <option value="Company" {{ old('organization_type') == 'Company' ? 'selected' : '' }}>Company</option>
                                    <option value="NGO" {{ old('organization_type') == 'NGO' ? 'selected' : '' }}>NGO</option>
                                    <option value="Government" {{ old('organization_type') == 'Government' ? 'selected' : '' }}>Government</option>
                                    <option value="Other" {{ old('organization_type') == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('organization_type')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address *</label>
                                <input type="text" id="address" name="address" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                    value="{{ old('address') }}">
                                @error('address')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label for="city_province" class="block text-sm font-medium text-gray-700 mb-1">City / Province *</label>
                                <input type="text" id="city_province" name="city_province" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                    value="{{ old('city_province') }}">
                                @error('city_province')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label for="contact_number" class="block text-sm font-medium text-gray-700 mb-1">Contact Number *</label>
                                <input type="text" id="contact_number" name="contact_number" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                    value="{{ old('contact_number') }}">
                                @error('contact_number')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Primary Contact Person -->
                    <div class="mb-8">
                        <h3 class="text-xl font-semibold text-gray-900 mb-4 border-b pb-2">Primary Contact Person</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="contact_name" class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                                <input type="text" id="contact_name" name="contact_name" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                    value="{{ old('contact_name') }}">
                                @error('contact_name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label for="contact_email" class="block text-sm font-medium text-gray-700 mb-1">Email Address *</label>
                                <input type="email" id="contact_email" name="contact_email" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                    value="{{ old('contact_email') }}">
                                @error('contact_email')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label for="contact_phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number *</label>
                                <input type="text" id="contact_phone" name="contact_phone" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                    value="{{ old('contact_phone') }}">
                                @error('contact_phone')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Account Credentials -->
                    <div class="mb-8">
                        <h3 class="text-xl font-semibold text-gray-900 mb-4 border-b pb-2">Account Credentials</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="username" class="block text-sm font-medium text-gray-700 mb-1">Username (Email) *</label>
                                <input type="email" id="username" name="username" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                    value="{{ old('username', old('contact_email')) }}"
                                    placeholder="Used for login">
                                <p class="text-xs text-gray-500 mt-1">This will be used as your login email</p>
                                @error('username')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password *</label>
                                <input type="password" id="password" name="password" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                @error('password')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password *</label>
                                <input type="password" id="password_confirmation" name="password_confirmation" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Plan Selection -->
                    <div class="mb-8">
                        <h3 class="text-xl font-semibold text-gray-900 mb-4 border-b pb-2">Plan Selection</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="subscription_type" class="block text-sm font-medium text-gray-700 mb-1">Subscription Type *</label>
                                <select id="subscription_type" name="subscription_type" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                    <option value="monthly" {{ old('subscription_type') == 'monthly' ? 'selected' : '' }}>Monthly (₱999/month)</option>
                                    <option value="yearly" {{ old('subscription_type') == 'yearly' ? 'selected' : '' }}>Yearly (₱9,999/year)</option>
                                </select>
                                @error('subscription_type')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-1">Payment Method *</label>
                                <select id="payment_method" name="payment_method" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                    <option value="gcash" {{ old('payment_method') == 'gcash' ? 'selected' : '' }}>GCash</option>
                                </select>
                                @error('payment_method')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Trial Option -->
                    <div class="mb-8">
                        <div class="flex items-center">
                            <input type="checkbox" id="start_trial" name="start_trial" value="1" checked
                                class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500">
                            <label for="start_trial" class="ml-2 text-sm font-medium text-gray-700">
                                Start 15-day free trial (No credit card required)
                            </label>
                        </div>
                    </div>
                    
                    <!-- Optional Fields -->
                    <div class="mb-8">
                        <h3 class="text-xl font-semibold text-gray-900 mb-4 border-b pb-2">Additional Information (Optional)</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="expected_users" class="block text-sm font-medium text-gray-700 mb-1">Number of Expected Users</label>
                                <input type="number" id="expected_users" name="expected_users" min="1"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                    value="{{ old('expected_users') }}">
                            </div>
                            
                            <div>
                                <label for="additional_notes" class="block text-sm font-medium text-gray-700 mb-1">Additional Notes or Requests</label>
                                <textarea id="additional_notes" name="additional_notes" rows="3"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">{{ old('additional_notes') }}</textarea>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Error Display -->
                    @if($errors->any())
                        <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                            <p class="text-red-800 font-semibold mb-2 flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                Please fix the following errors:
                            </p>
                            <ul class="list-disc list-inside text-red-600 space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                            <p class="text-red-800 font-semibold flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                {{ session('error') }}
                            </p>
                        </div>
                    @endif
                    
                    <!-- Submit Button -->
                    <div class="text-center">
                        <button type="submit" class="bg-purple-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-purple-700 transition shadow-lg text-lg">
                            Sign Up & Start Free Trial
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center mb-4">
                        <img src="/images/foundu-logo.png" alt="FoundU Logo" class="h-8 w-8 mr-2">
                        <span class="text-xl font-bold">FoundU</span>
                    </div>
                    <p class="text-gray-400 text-sm">Simplify lost and found management for your organization.</p>
                </div>
                
                <div>
                    <h4 class="font-semibold mb-4">Product</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#features" class="hover:text-white">Features</a></li>
                        <li><a href="#pricing" class="hover:text-white">Pricing</a></li>
                        <li><a href="#how-it-works" class="hover:text-white">How It Works</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-semibold mb-4">Company</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white">About Us</a></li>
                        <li><a href="#" class="hover:text-white">Contact</a></li>
                        <li><a href="#" class="hover:text-white">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-white">Terms of Service</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-semibold mb-4">Connect</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white">
                            <i class="fab fa-facebook text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white">
                            <i class="fab fa-twitter text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white">
                            <i class="fab fa-linkedin text-xl"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-sm text-gray-400">
                <p>&copy; {{ date('Y') }} FoundU. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript for Mobile Menu -->
    <script>
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    // Close mobile menu if open
                    document.getElementById('mobile-menu').classList.add('hidden');
                }
            });
        });
    </script>
</body>
</html>

