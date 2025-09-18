@extends('layouts.app')

@section('title', 'Online Gaming Authority of India - Official Portal')

@section('content')
<!-- Hero Section -->
<section class="govt-blue text-white py-16">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-6">
                Welcome to <span class="text-orange-300">OGAI</span>
            </h1>
            <p class="text-xl md:text-2xl mb-8 text-blue-100 max-w-4xl mx-auto">
                Your gateway to legal and compliant online gaming in India. Register your social games and e-sports platforms under the new regulatory framework.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <button class="govt-orange text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    Start Application
                </button>
                <button class="bg-white/20 backdrop-blur-md border border-white/30 text-white px-8 py-4 rounded-xl font-semibold hover:bg-white/30 transition-all duration-300">
                    View Guidelines
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Quick Stats -->
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="text-center p-6 bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl">
                <div class="w-16 h-16 govt-blue rounded-xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <h3 class="text-3xl font-bold text-blue-800 mb-2">2,847</h3>
                <p class="text-blue-600 font-medium">Applications Received</p>
            </div>

            <div class="text-center p-6 bg-gradient-to-br from-green-50 to-green-100 rounded-2xl">
                <div class="w-16 h-16 govt-green rounded-xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h3 class="text-3xl font-bold text-green-800 mb-2">1,987</h3>
                <p class="text-green-600 font-medium">Active Licenses</p>
            </div>

            <div class="text-center p-6 bg-gradient-to-br from-orange-50 to-orange-100 rounded-2xl">
                <div class="w-16 h-16 govt-orange rounded-xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/>
                    </svg>
                </div>
                <h3 class="text-3xl font-bold text-orange-800 mb-2">94.2%</h3>
                <p class="text-orange-600 font-medium">Compliance Rate</p>
            </div>

            <div class="text-center p-6 bg-gradient-to-br from-purple-50 to-purple-100 rounded-2xl">
                <div class="w-16 h-16 bg-gradient-to-r from-purple-600 to-purple-700 rounded-xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                    </svg>
                </div>
                <h3 class="text-3xl font-bold text-purple-800 mb-2">15.6M</h3>
                <p class="text-purple-600 font-medium">Protected Users</p>
            </div>
        </div>
    </div>
</section>

<!-- Eligibility Checker Widget -->
<section class="py-16 bg-gradient-to-br from-slate-50 to-blue-50">
    <div class="max-w-4xl mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-slate-800 mb-4">
                Check Your Eligibility
            </h2>
            <p class="text-lg text-slate-600">
                Use our instant eligibility checker to determine if your gaming platform qualifies for OGAI registration
            </p>
        </div>

        <div class="bg-white rounded-3xl shadow-2xl p-8 md:p-12">
            <form id="eligibilityForm">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <!-- Applicant Type -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-3">Applicant Type</label>
                        <select name="applicant_type" required class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white">
                            <option value="">Select Type</option>
                            <option value="company">Private Limited Company</option>
                            <option value="llp">Limited Liability Partnership</option>
                            <option value="partnership">Partnership Firm</option>
                            <option value="individual">Individual</option>
                        </select>
                    </div>

                    <!-- Country -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-3">Country of Incorporation</label>
                        <select name="country" required class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white">
                            <option value="">Select Country</option>
                            <option value="India">India</option>
                            <option value="USA">United States</option>
                            <option value="UK">United Kingdom</option>
                            <option value="Singapore">Singapore</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <!-- Revenue Model -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-3">Revenue Model</label>
                        <select name="revenue_model" required class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white">
                            <option value="">Select Model</option>
                            <option value="freemium">Freemium (Free with Premium Features)</option>
                            <option value="subscription">Subscription Based</option>
                            <option value="advertisement">Advertisement Revenue</option>
                            <option value="in_app_purchase">In-App Purchases</option>
                            <option value="real_money_gaming">Real Money Gaming</option>
                        </select>
                    </div>

                    <!-- Age Group -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-3">Target Age Group</label>
                        <select name="age_group" required class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white">
                            <option value="">Select Age Group</option>
                            <option value="below_18">Below 18 years</option>
                            <option value="18_plus">18 years and above</option>
                            <option value="all_ages">All Ages</option>
                        </select>
                    </div>
                </div>

                <div class="text-center">
                    <button type="submit" class="govt-orange text-white px-12 py-4 rounded-xl font-bold text-lg transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                        Check Eligibility
                    </button>
                </div>
            </form>

            <!-- Results Section -->
            <div id="eligibilityResult" class="mt-8 hidden">
                <div class="border-t border-slate-200 pt-8">
                    <div id="resultContent"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-slate-800 mb-4">Our Services</h2>
            <p class="text-lg text-slate-600 max-w-3xl mx-auto">
                Comprehensive registration and certification services for online gaming platforms in India
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Social Gaming Registration -->
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-3xl p-8 hover:shadow-xl transition-all duration-300 hover:-translate-y-2">
                <div class="w-16 h-16 govt-blue rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1.586a1 1 0 01.707.293l2.414 2.414a1 1 0 00.707.293H15M9 10V9a2 2 0 012-2h2a2 2 0 012 2v1M9 10v5a2 2 0 002 2h2a2 2 0 002-2v-5"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 mb-4">Social Gaming Registration</h3>
                <p class="text-slate-600 mb-6">Register your social gaming platforms and casual games under the new regulatory framework for legal compliance.</p>
                <button class="text-blue-600 font-semibold hover:text-blue-700 transition-colors">
                    Learn More →
                </button>
            </div>

            <!-- E-Sports Certification -->
            <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-3xl p-8 hover:shadow-xl transition-all duration-300 hover:-translate-y-2">
                <div class="w-16 h-16 govt-green rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 mb-4">E-Sports Certification</h3>
                <p class="text-slate-600 mb-6">Get official certification for your e-sports tournaments and competitive gaming platforms to ensure regulatory compliance.</p>
                <button class="text-green-600 font-semibold hover:text-green-700 transition-colors">
                    Learn More →
                </button>
            </div>

            <!-- Compliance Monitoring -->
            <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-3xl p-8 hover:shadow-xl transition-all duration-300 hover:-translate-y-2">
                <div class="w-16 h-16 govt-orange rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 mb-4">Compliance Monitoring</h3>
                <p class="text-slate-600 mb-6">Ongoing compliance monitoring and reporting services to ensure your platform meets all regulatory requirements.</p>
                <button class="text-orange-600 font-semibold hover:text-orange-700 transition-colors">
                    Learn More →
                </button>
            </div>
        </div>
    </div>
</section>

<!-- About OGAI Section -->
<section class="py-16 bg-gradient-to-br from-slate-800 to-slate-900 text-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl md:text-4xl font-bold mb-6">
                    About Online Gaming Authority of India
                </h2>
                <p class="text-slate-300 text-lg mb-6 leading-relaxed">
                    The Online Gaming Authority of India (OGAI) was established under the Promotion and Regulation of Online Gaming Rules, 2025, 
                    to create a safe, transparent, and regulated environment for online gaming in India.
                </p>
                <p class="text-slate-300 text-lg mb-8 leading-relaxed">
                    Our mission is to protect consumers, prevent fraud, and promote responsible gaming while fostering innovation 
                    and growth in the Indian gaming industry.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <button class="govt-orange text-white px-6 py-3 rounded-xl font-semibold hover:opacity-90 transition-opacity">
                        Read More About OGAI
                    </button>
                    <button class="border border-white/30 text-white px-6 py-3 rounded-xl font-semibold hover:bg-white/10 transition-colors">
                        Download Guidelines
                    </button>
                </div>
            </div>
            <div class="relative">
                <div class="bg-gradient-to-br from-blue-600 to-purple-700 rounded-3xl p-8">
                    <h3 class="text-xl font-bold mb-6">Key Objectives</h3>
                    <ul class="space-y-4">
                        <li class="flex items-start space-x-3">
                            <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center mt-1 flex-shrink-0">
                                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <span>Ensure consumer protection and data privacy</span>
                        </li>
                        <li class="flex items-start space-x-3">
                            <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center mt-1 flex-shrink-0">
                                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <span>Promote fair play and prevent fraud</span>
                        </li>
                        <li class="flex items-start space-x-3">
                            <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center mt-1 flex-shrink-0">
                                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <span>Support responsible gaming practices</span>
                        </li>
                        <li class="flex items-start space-x-3">
                            <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center mt-1 flex-shrink-0">
                                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <span>Foster innovation in gaming industry</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Latest Updates -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-slate-800 mb-4">Latest Updates</h2>
            <p class="text-lg text-slate-600">Stay informed about the latest developments and regulatory updates</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-slate-50 rounded-2xl p-6 hover:shadow-lg transition-all duration-300">
                <div class="text-sm text-blue-600 font-semibold mb-2">January 15, 2024</div>
                <h3 class="text-xl font-bold text-slate-800 mb-3">New KYC Guidelines Released</h3>
                <p class="text-slate-600 mb-4">Updated know-your-customer guidelines for enhanced user verification and protection.</p>
                <a href="#" class="text-blue-600 font-semibold hover:text-blue-700">Read More →</a>
            </div>

            <div class="bg-slate-50 rounded-2xl p-6 hover:shadow-lg transition-all duration-300">
                <div class="text-sm text-green-600 font-semibold mb-2">January 10, 2024</div>
                <h3 class="text-xl font-bold text-slate-800 mb-3">E-Sports Tournament Guidelines</h3>
                <p class="text-slate-600 mb-4">Comprehensive guidelines for organizing and conducting e-sports tournaments in India.</p>
                <a href="#" class="text-green-600 font-semibold hover:text-green-700">Read More →</a>
            </div>

            <div class="bg-slate-50 rounded-2xl p-6 hover:shadow-lg transition-all duration-300">
                <div class="text-sm text-orange-600 font-semibold mb-2">January 5, 2024</div>
                <h3 class="text-xl font-bold text-slate-800 mb-3">Data Protection Compliance</h3>
                <p class="text-slate-600 mb-4">New requirements for data protection and privacy compliance for gaming platforms.</p>
                <a href="#" class="text-orange-600 font-semibold hover:text-orange-700">Read More →</a>
            </div>
        </div>
    </div>
</section>

<script>
$(document).ready(function() {
    $('#eligibilityForm').on('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const data = Object.fromEntries(formData);
        
        $.ajax({
            url: '/eligibility-check',
            method: 'POST',
            data: data,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                displayEligibilityResult(response);
            },
            error: function() {
                alert('Error checking eligibility. Please try again.');
            }
        });
    });
});

function displayEligibilityResult(result) {
    const resultDiv = $('#eligibilityResult');
    const contentDiv = $('#resultContent');
    
    let html = '';
    
    if (result.eligible) {
        html = `
            <div class="bg-green-50 border border-green-200 rounded-2xl p-6">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-green-800">Eligible for Registration!</h3>
                        <p class="text-green-600">Your platform meets the basic eligibility criteria</p>
                    </div>
                </div>
                <p class="text-green-700 mb-4">${result.next_steps}</p>
                <button class="govt-green text-white px-6 py-3 rounded-xl font-semibold hover:opacity-90 transition-opacity">
                    Start Your Application
                </button>
            </div>
        `;
    } else {
        html = `
            <div class="bg-red-50 border border-red-200 rounded-2xl p-6">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-red-500 rounded-full flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-red-800">Not Eligible</h3>
                        <p class="text-red-600">Your platform does not meet current eligibility criteria</p>
                    </div>
                </div>
                <div class="mb-4">
                    <h4 class="font-semibold text-red-800 mb-2">Reasons:</h4>
                    <ul class="list-disc list-inside text-red-700 space-y-1">
                        ${result.reasons.map(reason => `<li>${reason}</li>`).join('')}
                    </ul>
                </div>
                <button class="bg-red-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-red-700 transition-colors">
                    Contact Support
                </button>
            </div>
        `;
    }
    
    contentDiv.html(html);
    resultDiv.removeClass('hidden').hide().fadeIn();
}
</script>
@endsection