@extends('layouts.admin')

@section('title', 'Compliance Monitoring - OGAI')
@section('header', 'Compliance Monitoring')

@section('content')
<!-- Compliance Overview Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Compliance Score</p>
                <p class="text-3xl font-bold text-green-600">94.2%</p>
                <p class="text-xs text-green-600 mt-1">Overall industry average</p>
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
                <p class="text-sm font-medium text-slate-600">Audits This Month</p>
                <p class="text-3xl font-bold text-blue-600">45</p>
                <p class="text-xs text-blue-600 mt-1">Scheduled & completed</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Active Violations</p>
                <p class="text-3xl font-bold text-red-600">23</p>
                <p class="text-xs text-red-600 mt-1">Requiring immediate action</p>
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
                <p class="text-sm font-medium text-slate-600">Penalties Issued</p>
                <p class="text-3xl font-bold text-orange-600">₹12.5L</p>
                <p class="text-xs text-orange-600 mt-1">This quarter</p>
            </div>
            <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Compliance Reports Table -->
<div class="bg-white rounded-2xl shadow-lg border border-slate-100 mb-8">
    <div class="p-6 border-b border-slate-200">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-slate-800">Company Compliance Reports</h2>
            <div class="flex items-center space-x-4">
                <select class="px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option>All Companies</option>
                    <option>Compliant</option>
                    <option>Action Required</option>
                    <option>Non-Compliant</option>
                </select>
                <button class="bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700 transition-colors">
                    Schedule Audit
                </button>
            </div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Company</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Last Audit</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Compliance Score</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Next Audit</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-slate-200">
                @foreach($compliance_reports as $report)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-slate-900">{{ $report['company'] }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-slate-900">{{ $report['last_audit'] }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="text-sm font-medium text-slate-900 mr-2">{{ $report['compliance_score'] }}%</div>
                            <div class="w-20 bg-gray-200 rounded-full h-2">
                                <div class="bg-{{ $report['compliance_score'] >= 80 ? 'green' : ($report['compliance_score'] >= 60 ? 'orange' : 'red') }}-600 h-2 rounded-full" 
                                     style="width: {{ $report['compliance_score'] }}%"></div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($report['status'] == 'Compliant')
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">{{ $report['status'] }}</span>
                        @elseif($report['status'] == 'Action Required')
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800">{{ $report['status'] }}</span>
                        @else
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">{{ $report['status'] }}</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-slate-900">{{ $report['next_audit'] }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex items-center space-x-2">
                            <button class="text-blue-600 hover:text-blue-900 transition-colors" onclick="viewComplianceReport('{{ $report['company'] }}')">View Report</button>
                            <span class="text-slate-300">|</span>
                            <button class="text-green-600 hover:text-green-900 transition-colors" onclick="scheduleAudit('{{ $report['company'] }}')">Schedule Audit</button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Violations Table -->
<div class="bg-white rounded-2xl shadow-lg border border-slate-100">
    <div class="p-6 border-b border-slate-200">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-slate-800">Active Violations</h2>
            <div class="flex items-center space-x-4">
                <select class="px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option>All Violations</option>
                    <option>High Severity</option>
                    <option>Medium Severity</option>
                    <option>Low Severity</option>
                </select>
            </div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Company</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Violation</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Severity</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Date Reported</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-slate-200">
                @foreach($violations as $violation)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-slate-900">{{ $violation['company'] }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-slate-900">{{ $violation['violation'] }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($violation['severity'] == 'High')
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">{{ $violation['severity'] }}</span>
                        @elseif($violation['severity'] == 'Medium')
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800">{{ $violation['severity'] }}</span>
                        @else
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">{{ $violation['severity'] }}</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-slate-900">{{ $violation['date'] }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($violation['status'] == 'Under Review')
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">{{ $violation['status'] }}</span>
                        @else
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">{{ $violation['status'] }}</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex items-center space-x-2">
                            <button class="text-blue-600 hover:text-blue-900 transition-colors" onclick="viewViolation('{{ $violation['company'] }}')">View Details</button>
                            <span class="text-slate-300">|</span>
                            <button class="text-red-600 hover:text-red-900 transition-colors" onclick="issuePenalty('{{ $violation['company'] }}')">Issue Penalty</button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Compliance Report Modal -->
<div id="complianceModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-2xl max-w-4xl w-full max-h-screen overflow-y-auto">
            <div class="p-6 border-b border-slate-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-slate-800">Compliance Report</h3>
                    <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="p-6" id="modalContent">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>

<script>
function viewComplianceReport(company) {
    document.getElementById('modalContent').innerHTML = `
        <div class="space-y-6">
            <!-- Company Header -->
            <div class="bg-slate-50 rounded-lg p-6">
                <h2 class="text-xl font-bold text-slate-800 mb-2">${company}</h2>
                <p class="text-slate-600">Compliance Assessment Report</p>
            </div>

            <!-- Compliance Score -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-green-50 rounded-lg p-6 text-center">
                    <div class="text-3xl font-bold text-green-600 mb-2">95%</div>
                    <div class="text-sm text-green-700">Overall Score</div>
                </div>
                <div class="bg-blue-50 rounded-lg p-6 text-center">
                    <div class="text-3xl font-bold text-blue-600 mb-2">Jan 10</div>
                    <div class="text-sm text-blue-700">Last Audit</div>
                </div>
                <div class="bg-orange-50 rounded-lg p-6 text-center">
                    <div class="text-3xl font-bold text-orange-600 mb-2">Apr 10</div>
                    <div class="text-sm text-orange-700">Next Audit</div>
                </div>
            </div>

            <!-- Compliance Areas -->
            <div>
                <h3 class="text-lg font-semibold text-slate-800 mb-4">Compliance Areas Assessment</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-slate-50 rounded-lg">
                        <div>
                            <div class="font-medium text-slate-800">Age Verification</div>
                            <div class="text-sm text-slate-600">KYC and age verification processes</div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <div class="w-20 bg-gray-200 rounded-full h-2">
                                <div class="bg-green-600 h-2 rounded-full" style="width: 98%"></div>
                            </div>
                            <span class="text-sm font-medium text-green-600">98%</span>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between p-4 bg-slate-50 rounded-lg">
                        <div>
                            <div class="font-medium text-slate-800">Data Protection</div>
                            <div class="text-sm text-slate-600">User data privacy and security</div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <div class="w-20 bg-gray-200 rounded-full h-2">
                                <div class="bg-green-600 h-2 rounded-full" style="width: 96%"></div>
                            </div>
                            <span class="text-sm font-medium text-green-600">96%</span>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between p-4 bg-slate-50 rounded-lg">
                        <div>
                            <div class="font-medium text-slate-800">Fair Play</div>
                            <div class="text-sm text-slate-600">Game fairness and anti-fraud measures</div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <div class="w-20 bg-gray-200 rounded-full h-2">
                                <div class="bg-green-600 h-2 rounded-full" style="width: 92%"></div>
                            </div>
                            <span class="text-sm font-medium text-green-600">92%</span>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between p-4 bg-slate-50 rounded-lg">
                        <div>
                            <div class="font-medium text-slate-800">Responsible Gaming</div>
                            <div class="text-sm text-slate-600">Player protection and addiction prevention</div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <div class="w-20 bg-gray-200 rounded-full h-2">
                                <div class="bg-orange-600 h-2 rounded-full" style="width: 88%"></div>
                            </div>
                            <span class="text-sm font-medium text-orange-600">88%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recommendations -->
            <div class="border-t pt-6">
                <h4 class="font-semibold text-slate-800 mb-3">Recommendations</h4>
                <ul class="space-y-2">
                    <li class="flex items-start space-x-2">
                        <svg class="w-5 h-5 text-blue-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-slate-700">Enhance responsible gaming features with better self-exclusion options</span>
                    </li>
                    <li class="flex items-start space-x-2">
                        <svg class="w-5 h-5 text-blue-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-slate-700">Update privacy policy to align with latest data protection guidelines</span>
                    </li>
                </ul>
            </div>

            <!-- Actions -->
            <div class="flex space-x-4 pt-6 border-t">
                <button onclick="downloadReport('${company}')" class="flex-1 bg-blue-600 text-white py-2 px-4 rounded-lg font-semibold hover:bg-blue-700 transition-colors">
                    Download Report
                </button>
                <button onclick="scheduleAudit('${company}')" class="flex-1 bg-green-600 text-white py-2 px-4 rounded-lg font-semibold hover:bg-green-700 transition-colors">
                    Schedule Next Audit
                </button>
            </div>
        </div>
    `;
    document.getElementById('complianceModal').classList.remove('hidden');
}

function viewViolation(company) {
    alert(`Viewing violation details for ${company}. This would show detailed violation information and remediation steps.`);
}

function scheduleAudit(company) {
    if (confirm(`Schedule a compliance audit for ${company}?`)) {
        alert(`Compliance audit scheduled for ${company}. The company will be notified of the audit date and requirements.`);
        closeModal();
    }
}

function issuePenalty(company) {
    if (confirm(`Issue penalty for compliance violation by ${company}?`)) {
        alert(`Penalty has been issued to ${company}. The company will be notified of the penalty amount and payment instructions.`);
        location.reload();
    }
}

function downloadReport(company) {
    alert(`Compliance report for ${company} is being generated and will be downloaded shortly.`);
}

function closeModal() {
    document.getElementById('complianceModal').classList.add('hidden');
}
</script>
@endsection