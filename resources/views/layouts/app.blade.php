<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Online Gaming Authority of India (OGAI)')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .govt-blue { background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%); }
        .govt-orange { background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); }
        .govt-green { background: linear-gradient(135deg, #059669 0%, #047857 100%); }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Government Header -->
    <header class="govt-blue text-white shadow-lg">
        <div class="max-w-7xl mx-auto">
            <!-- Top Bar -->
            <div class="border-b border-blue-600 py-2 px-4">
                <div class="flex items-center justify-between text-sm">
                    <div class="flex items-center space-x-4">
                        <span>🇮🇳 Government of India</span>
                        <span class="text-blue-200">|</span>
                        <span>Ministry of Electronics & Information Technology</span>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span>हिंदी</span>
                        <span class="text-blue-200">|</span>
                        <span>English</span>
                        <span class="text-blue-200">|</span>
                        <a href="{{ route('admin.login') }}" class="hover:text-blue-200 transition-colors">Admin Login</a>
                    </div>
                </div>
            </div>

            <!-- Main Header -->
            <div class="py-4 px-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <!-- Government Emblem -->
                        <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center">
                            <svg class="w-12 h-12 text-blue-800" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2L13.09 8.26L20 9L13.09 9.74L12 16L10.91 9.74L4 9L10.91 8.26L12 2Z"/>
                                <circle cx="12" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="2"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold">Online Gaming Authority of India</h1>
                            <p class="text-blue-200 text-sm">भारतीय ऑनलाइन गेमिंग प्राधिकरण</p>
                            <p class="text-blue-200 text-xs">Under the Promotion and Regulation of Online Gaming Rules, 2025</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-blue-200">Established: 2025</p>
                        <p class="text-xs text-blue-300">Reg. & Certification Authority</p>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="bg-blue-900 px-4 py-3">
                <div class="flex items-center space-x-8">
                    <a href="/" class="text-white hover:text-blue-200 font-medium transition-colors">Home</a>
                    <a href="#" onclick="alert('About Us page coming soon!')" class="text-blue-200 hover:text-white font-medium transition-colors">About Us</a>
                    <a href="#" onclick="alert('Who\'s Who page coming soon!')" class="text-blue-200 hover:text-white font-medium transition-colors">Who's Who</a>
                    <a href="#" onclick="alert('Contact Us page coming soon!')" class="text-blue-200 hover:text-white font-medium transition-colors">Contact Us</a>
                    <a href="#" onclick="alert('FAQ page coming soon!')" class="text-blue-200 hover:text-white font-medium transition-colors">FAQ</a>
                    <a href="#" onclick="alert('Act & Rules page coming soon!')" class="text-blue-200 hover:text-white font-medium transition-colors">Act & Rules</a>
                    <div class="ml-auto">
                        <button class="govt-orange text-white px-4 py-2 rounded-lg font-semibold hover:opacity-90 transition-opacity">
                            Apply for License
                        </button>
                    </div>
                </div>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Government Footer -->
    <footer class="bg-slate-800 text-white py-12">
        <div class="max-w-7xl mx-auto px-4">
            <!-- Four Column Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
                
                <!-- Column 1: Authority Info -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Online Gaming Authority of India</h3>
                    <p class="text-slate-300 text-sm mb-4 leading-relaxed">
                        Established under the Promotion and Regulation of Online Gaming Rules, 2025. 
                        Ensuring safe and compliant online gaming in India.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-slate-400 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                        </a>
                        <a href="#" class="text-slate-400 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.521 8.521 0 0 1-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Column 2: Quick Links -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="/" class="text-slate-300 hover:text-white transition-colors text-sm">Home</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition-colors text-sm">Apply for License</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition-colors text-sm">Check Application Status</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition-colors text-sm">Download Forms</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition-colors text-sm">Guidelines & Policies</a></li>
                    </ul>
                </div>

                <!-- Column 3: Services -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Our Services</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-slate-300 hover:text-white transition-colors text-sm">Social Gaming Registration</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition-colors text-sm">E-Sports Certification</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition-colors text-sm">Compliance Monitoring</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition-colors text-sm">Regulatory Guidance</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition-colors text-sm">Industry Reports</a></li>
                    </ul>
                </div>

                <!-- Column 4: Contact Info -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Contact Information</h3>
                    <div class="space-y-3">
                        <div class="flex items-start space-x-3">
                            <svg class="w-5 h-5 text-slate-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            </svg>
                            <div>
                                <p class="text-slate-300 text-sm">Electronics Niketan, 6 CGO Complex</p>
                                <p class="text-slate-300 text-sm">Lodhi Road, New Delhi - 110003</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <p class="text-slate-300 text-sm">+91-11-2430-1234</p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 7.89a2 2 0 002.83 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <p class="text-slate-300 text-sm">info@ogai.gov.in</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Border and Copyright -->
            <div class="border-t border-slate-700 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <!-- Left: Copyright -->
                    <div class="text-sm text-slate-400 mb-4 md:mb-0">
                        © {{ date('Y') }} Online Gaming Authority of India. All rights reserved.
                    </div>
                    
                    <!-- Center: Government Links -->
                    <div class="flex space-x-6 mb-4 md:mb-0">
                        <a href="#" class="text-slate-400 hover:text-white transition-colors text-sm">Privacy Policy</a>
                        <a href="#" class="text-slate-400 hover:text-white transition-colors text-sm">Terms of Use</a>
                        <a href="#" class="text-slate-400 hover:text-white transition-colors text-sm">Accessibility</a>
                        <a href="#" class="text-slate-400 hover:text-white transition-colors text-sm">RTI</a>
                    </div>
                    
                    <!-- Right: LaraCopilot Branding -->
                    <div class="text-sm text-slate-400">
                        Made with ❤️ <span class="text-white font-medium">LaraCopilot</span>
                    </div>
                </div>
            </div>

            <!-- Government Disclaimer -->
            <div class="mt-6 p-4 bg-slate-700 rounded-lg">
                <p class="text-xs text-slate-300 leading-relaxed">
                    <strong>Disclaimer:</strong> This website is designed, developed, and maintained by the Online Gaming Authority of India. 
                    The information provided on this website is for general guidance only. Users are advised to verify information 
                    independently before taking any action based on the content of this website.
                </p>
            </div>
        </div>
    </footer>
</body>
</html>