@extends('layouts.admin')

@section('title', 'Reports & Analytics - OGAI')
@section('header', 'Reports & Analytics')

@section('content')
<!-- Monthly Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Applications Received</p>
                <p class="text-3xl font-bold text-blue-600">{{ $monthly_stats['applications_received'] }}</p>
                <p class="text-xs text-blue-600 mt-1">This month</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Certifications Issued</p>
                <p class="text-3xl font-bold text-green-600">{{ $monthly_stats['certifications_issued'] }}</p>
                <p class="text-xs text-green-600 mt-1">This month</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Compliance Audits</p>
                <p class="text-3xl font-bold text-purple-600">{{ $monthly_stats['compliance_audits'] }}</p>
                <p class="text-xs text-purple-600 mt-1">Completed this month</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Revenue Collected</p>
                <p class="text-3xl font-bold text-indigo-600">{{ $monthly_stats['revenue_collected'] }}</p>
                <p class="text-xs text-indigo-600 mt-1">This month</p>
            </div>
            <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Growth Metrics -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-blue-700">Registered Companies</p>
                <p class="text-3xl font-bold text-blue-800">{{ $growth_metrics['registered_companies'] }}</p>
                <p class="text-xs text-blue-600 mt-1">↑ 15% growth</p>
            </div>
            <div class="w-12 h-12 bg-blue-200 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-4m-5 0H3m2-16l6 6 6-6"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-2xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-green-700">Active Games</p>
                <p class="text-3xl font-bold text-green-800">{{ $growth_metrics['active_games'] }}</p>
                <p class="text-xs text-green-600 mt-1">↑ 22% growth</p>
            </div>
            <div class="w-12 h-12 bg-green-200 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1.586a1 1 0 01.707.293l2.414 2.414a1 1 0 00.707.293H15M9 10V9a2 2 0 012-2h2a2 2 0 012 2v1M9 10v5a2 2 0 002 2h2a2 2 0 002-2v-5"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-2xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-purple-700">Protected Users</p>
                <p class="text-3xl font-bold text-purple-800">{{ $growth_metrics['total_users_protected'] }}</p>
                <p class="text-xs text-purple-600 mt-1">↑ 18% growth</p>
            </div>
            <div class="w-12 h-12 bg-purple-200 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-2xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-orange-700">Compliance Rate</p>
                <p class="text-3xl font-bold text-orange-800">{{ $growth_metrics['compliance_rate'] }}</p>
                <p class="text-xs text-orange-600 mt-1">↑ 2.1% improvement</p>
            </div>
            <div class="w-12 h-12 bg-orange-200 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-orange-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mb-8">
    <!-- Application Trends Chart -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-slate-800">Application Trends</h3>
            <select class="px-3 py-1 border border-slate-300 rounded-lg text-sm">
                <option>Last 12 Months</option>
                <option>Last 6 Months</option>
                <option>Last 3 Months</option>
            </select>
        </div>
        <div class="w-full overflow-x-auto">
            <div style="width: 600px; height: 300px; min-width: 600px;">
                <canvas id="applicationTrendsChart" width="600" height="300"></canvas>
            </div>
        </div>
        <p class="text-sm text-slate-500 mt-4">*Fixed dimensions optimized for desktop viewing</p>
    </div>

    <!-- Revenue Analytics Chart -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-slate-800">Revenue Analytics</h3>
            <select class="px-3 py-1 border border-slate-300 rounded-lg text-sm">
                <option>Monthly</option>
                <option>Quarterly</option>
                <option>Yearly</option>
            </select>
        </div>
        <div class="w-full overflow-x-auto">
            <div style="width: 600px; height: 300px; min-width: 600px;">
                <canvas id="revenueAnalyticsChart" width="600" height="300"></canvas>
            </div>
        </div>
        <p class="text-sm text-slate-500 mt-4">*Scroll horizontally on smaller screens</p>
    </div>
</div>

<!-- Industry Breakdown Chart -->
<div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6 mb-8">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-semibold text-slate-800">Gaming Industry Breakdown</h3>
        <div class="flex space-x-2">
            <button class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium">Applications</button>
            <button class="px-4 py-2 bg-slate-200 text-slate-700 rounded-lg text-sm font-medium hover:bg-slate-300">Revenue</button>
            <button class="px-4 py-2 bg-slate-200 text-slate-700 rounded-lg text-sm font-medium hover:bg-slate-300">Users</button>
        </div>
    </div>
    <div class="w-full overflow-x-auto">
        <div style="width: 800px; height: 400px; min-width: 800px;">
            <canvas id="industryBreakdownChart" width="800" height="400"></canvas>
        </div>
    </div>
    <p class="text-sm text-slate-500 mt-4">*Gaming categories by application volume and compliance status</p>
</div>

<!-- Report Generation Section -->
<div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
    <h3 class="text-lg font-semibold text-slate-800 mb-6">Generate Custom Reports</h3>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Monthly Report -->
        <div class="border border-slate-200 rounded-xl p-4 hover:shadow-md transition-shadow">
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mb-4">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <h4 class="font-semibold text-slate-800 mb-2">Monthly Report</h4>
            <p class="text-sm text-slate-600 mb-4">Comprehensive monthly statistics and analytics</p>
            <button onclick="generateReport('monthly')" class="w-full bg-blue-600 text-white py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors">
                Generate Report
            </button>
        </div>

        <!-- Compliance Report -->
        <div class="border border-slate-200 rounded-xl p-4 hover:shadow-md transition-shadow">
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mb-4">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <h4 class="font-semibold text-slate-800 mb-2">Compliance Report</h4>
            <p class="text-sm text-slate-600 mb-4">Industry compliance status and violations</p>
            <button onclick="generateReport('compliance')" class="w-full bg-green-600 text-white py-2 rounded-lg font-medium hover:bg-green-700 transition-colors">
                Generate Report
            </button>
        </div>

        <!-- Revenue Report -->
        <div class="border border-slate-200 rounded-xl p-4 hover:shadow-md transition-shadow">
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mb-4">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                </svg>
            </div>
            <h4 class="font-semibold text-slate-800 mb-2">Revenue Report</h4>
            <p class="text-sm text-slate-600 mb-4">Financial analytics and revenue trends</p>
            <button onclick="generateReport('revenue')" class="w-full bg-purple-600 text-white py-2 rounded-lg font-medium hover:bg-purple-700 transition-colors">
                Generate Report
            </button>
        </div>

        <!-- Industry Report -->
        <div class="border border-slate-200 rounded-xl p-4 hover:shadow-md transition-shadow">
            <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center mb-4">
                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                </svg>
            </div>
            <h4 class="font-semibold text-slate-800 mb-2">Industry Report</h4>
            <p class="text-sm text-slate-600 mb-4">Gaming industry trends and insights</p>
            <button onclick="generateReport('industry')" class="w-full bg-orange-600 text-white py-2 rounded-lg font-medium hover:bg-orange-700 transition-colors">
                Generate Report
            </button>
        </div>
    </div>
</div>

<script>
// Application Trends Chart
const ctx1 = document.getElementById('applicationTrendsChart').getContext('2d');
new Chart(ctx1, {
    type: 'line',
    data: {
        labels: ['Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Jan'],
        datasets: [
            {
                label: 'Social Gaming',
                data: [85, 92, 105, 120, 115, 135, 142, 138, 155, 162, 148, 156],
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.4,
                fill: true
            },
            {
                label: 'E-Sports',
                data: [45, 52, 58, 65, 62, 70, 75, 72, 80, 85, 78, 82],
                borderColor: 'rgb(16, 185, 129)',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                tension: 0.4,
                fill: true
            }
        ]
    },
    options: {
        responsive: false,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'top'
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

// Revenue Analytics Chart
const ctx2 = document.getElementById('revenueAnalyticsChart').getContext('2d');
new Chart(ctx2, {
    type: 'bar',
    data: {
        labels: ['Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Jan'],
        datasets: [{
            label: 'Revenue (₹ Crores)',
            data: [2.1, 2.5, 2.8, 3.2, 3.0, 3.6, 3.9, 3.7, 4.1, 4.5, 4.2, 3.2],
            backgroundColor: [
                'rgba(59, 130, 246, 0.8)',
                'rgba(16, 185, 129, 0.8)',
                'rgba(139, 92, 246, 0.8)',
                'rgba(245, 158, 11, 0.8)',
                'rgba(239, 68, 68, 0.8)',
                'rgba(6, 182, 212, 0.8)',
                'rgba(236, 72, 153, 0.8)',
                'rgba(34, 197, 94, 0.8)',
                'rgba(168, 85, 247, 0.8)',
                'rgba(251, 146, 60, 0.8)',
                'rgba(14, 165, 233, 0.8)',
                'rgba(99, 102, 241, 0.8)'
            ],
            borderRadius: 6
        }]
    },
    options: {
        responsive: false,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

// Industry Breakdown Chart
const ctx3 = document.getElementById('industryBreakdownChart').getContext('2d');
new Chart(ctx3, {
    type: 'doughnut',
    data: {
        labels: ['Social Gaming', 'E-Sports', 'Fantasy Sports', 'Casual Gaming', 'Educational Games', 'Skill-based Games'],
        datasets: [{
            data: [1245, 678, 432, 389, 267, 156],
            backgroundColor: [
                'rgba(59, 130, 246, 0.8)',
                'rgba(16, 185, 129, 0.8)',
                'rgba(139, 92, 246, 0.8)',
                'rgba(245, 158, 11, 0.8)',
                'rgba(239, 68, 68, 0.8)',
                'rgba(6, 182, 212, 0.8)'
            ],
            borderWidth: 2,
            borderColor: 'white'
        }]
    },
    options: {
        responsive: false,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'right',
                labels: {
                    usePointStyle: true,
                    padding: 20
                }
            }
        }
    }
});

function generateReport(type) {
    const reportTypes = {
        'monthly': 'Monthly Statistics Report',
        'compliance': 'Compliance Assessment Report',
        'revenue': 'Revenue Analytics Report',
        'industry': 'Industry Trends Report'
    };
    
    if (confirm(`Generate ${reportTypes[type]}? This will create a comprehensive PDF report with current data.`)) {
        alert(`${reportTypes[type]} is being generated. You will receive a download link shortly.`);
        
        // Simulate report generation progress
        const progressDiv = document.createElement('div');
        progressDiv.className = 'fixed top-4 right-4 bg-blue-600 text-white px-4 py-2 rounded-lg shadow-lg z-50';
        progressDiv.innerHTML = `
            <div class="flex items-center space-x-2">
                <svg class="animate-spin w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                <span>Generating ${reportTypes[type]}...</span>
            </div>
        `;
        document.body.appendChild(progressDiv);
        
        setTimeout(() => {
            progressDiv.remove();
            alert(`${reportTypes[type]} has been generated successfully! Check your downloads folder.`);
        }, 3000);
    }
}
</script>
@endsection