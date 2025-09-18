@extends('layouts.admin')

@section('title', 'OGAI Admin Dashboard')
@section('header', 'Dashboard Overview')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Total Applications</p>
                <p class="text-3xl font-bold text-blue-600">{{ $stats['total_applications'] }}</p>
                <p class="text-xs text-green-600 mt-1">↑ 12% from last month</p>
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
                <p class="text-sm font-medium text-slate-600">Pending Review</p>
                <p class="text-3xl font-bold text-orange-600">{{ $stats['pending_review'] }}</p>
                <p class="text-xs text-orange-600 mt-1">Requires attention</p>
            </div>
            <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Approved Certifications</p>
                <p class="text-3xl font-bold text-green-600">{{ $stats['approved_certifications'] }}</p>
                <p class="text-xs text-green-600 mt-1">↑ 8% this month</p>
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
                <p class="text-sm font-medium text-slate-600">Compliance Violations</p>
                <p class="text-3xl font-bold text-red-600">{{ $stats['compliance_violations'] }}</p>
                <p class="text-xs text-red-600 mt-1">↓ 15% from last month</p>
            </div>
            <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Active Licenses</p>
                <p class="text-3xl font-bold text-purple-600">{{ $stats['active_licenses'] }}</p>
                <p class="text-xs text-purple-600 mt-1">Currently active</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m0 0a2 2 0 012 2m-2-2v10m6-6V7a2 2 0 00-2-2H9a2 2 0 00-2 2v1M7 10a2 2 0 012-2h2a2 2 0 012 2v1m0 0V9a2 2 0 012-2h2a2 2 0 012 2v1M7 10v10a2 2 0 002 2h2a2 2 0 002-2V10m0 0a2 2 0 012-2h2a2 2 0 012 2v1"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Revenue Collected</p>
                <p class="text-3xl font-bold text-indigo-600">{{ $stats['revenue_collected'] }}</p>
                <p class="text-xs text-indigo-600 mt-1">This fiscal year</p>
            </div>
            <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mb-8">
    <!-- Applications Chart -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
        <h3 class="text-lg font-semibold text-slate-800 mb-4">Monthly Applications</h3>
        <div class="w-full overflow-x-auto">
            <div style="width: 600px; height: 300px; min-width: 600px;">
                <canvas id="applicationsChart" width="600" height="300"></canvas>
            </div>
        </div>
        <p class="text-sm text-slate-500 mt-4">*Fixed dimensions optimized for desktop viewing</p>
    </div>

    <!-- Revenue Chart -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
        <h3 class="text-lg font-semibold text-slate-800 mb-4">Revenue Collection</h3>
        <div class="w-full overflow-x-auto">
            <div style="width: 600px; height: 300px; min-width: 600px;">
                <canvas id="revenueChart" width="600" height="300"></canvas>
            </div>
        </div>
        <p class="text-sm text-slate-500 mt-4">*Scroll horizontally on smaller screens</p>
    </div>
</div>

<!-- Recent Applications and Alerts -->
<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
    <!-- Recent Applications -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100">
        <div class="p-6 border-b border-slate-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-slate-800">Recent Applications</h3>
                <a href="{{ route('admin.applications') }}" class="text-blue-600 hover:text-blue-700 font-medium text-sm">View All</a>
            </div>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @foreach($recent_applications as $app)
                <div class="flex items-center justify-between p-4 bg-slate-50 rounded-xl">
                    <div class="flex-1">
                        <h4 class="font-semibold text-slate-800">{{ $app['company'] }}</h4>
                        <p class="text-sm text-slate-600">{{ $app['type'] }} - {{ $app['id'] }}</p>
                        <p class="text-xs text-slate-500">{{ $app['date'] }}</p>
                    </div>
                    <div class="ml-4">
                        @if($app['status'] == 'Under Review')
                            <span class="px-3 py-1 bg-orange-100 text-orange-800 text-xs font-medium rounded-full">{{ $app['status'] }}</span>
                        @elseif($app['status'] == 'Approved')
                            <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">{{ $app['status'] }}</span>
                        @else
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded-full">{{ $app['status'] }}</span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Compliance Alerts -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100">
        <div class="p-6 border-b border-slate-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-slate-800">Compliance Alerts</h3>
                <a href="{{ route('admin.compliance') }}" class="text-red-600 hover:text-red-700 font-medium text-sm">View All</a>
            </div>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @foreach($compliance_alerts as $alert)
                <div class="flex items-center justify-between p-4 border border-red-200 bg-red-50 rounded-xl">
                    <div class="flex-1">
                        <h4 class="font-semibold text-slate-800">{{ $alert['company'] }}</h4>
                        <p class="text-sm text-slate-600">{{ $alert['issue'] }}</p>
                        <p class="text-xs text-slate-500">{{ $alert['date'] }}</p>
                    </div>
                    <div class="ml-4">
                        @if($alert['severity'] == 'High')
                            <span class="px-3 py-1 bg-red-100 text-red-800 text-xs font-medium rounded-full">{{ $alert['severity'] }}</span>
                        @elseif($alert['severity'] == 'Medium')
                            <span class="px-3 py-1 bg-orange-100 text-orange-800 text-xs font-medium rounded-full">{{ $alert['severity'] }}</span>
                        @else
                            <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-medium rounded-full">{{ $alert['severity'] }}</span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<script>
// Applications Chart
const ctx1 = document.getElementById('applicationsChart').getContext('2d');
new Chart(ctx1, {
    type: 'line',
    data: {
        labels: ['Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Jan'],
        datasets: [{
            label: 'Applications Received',
            data: [120, 145, 160, 180, 165, 190, 156],
            borderColor: 'rgb(59, 130, 246)',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            tension: 0.4,
            fill: true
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

// Revenue Chart
const ctx2 = document.getElementById('revenueChart').getContext('2d');
new Chart(ctx2, {
    type: 'bar',
    data: {
        labels: ['Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Jan'],
        datasets: [{
            label: 'Revenue (₹ Crores)',
            data: [2.8, 3.2, 3.6, 4.1, 3.9, 4.5, 3.2],
            backgroundColor: 'rgba(16, 185, 129, 0.8)',
            borderColor: 'rgb(16, 185, 129)',
            borderWidth: 1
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
</script>
@endsection