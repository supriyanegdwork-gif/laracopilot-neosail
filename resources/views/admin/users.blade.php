@extends('layouts.admin')

@section('title', 'User Management - OGAI')
@section('header', 'User Management')

@section('content')
<!-- User Management Tabs -->
<div class="bg-white rounded-2xl shadow-lg border border-slate-100 mb-8">
    <div class="border-b border-slate-200">
        <nav class="flex space-x-8 px-6" aria-label="Tabs">
            <button onclick="switchTab('admin')" id="adminTab" class="tab-button active py-4 px-1 border-b-2 border-blue-500 font-medium text-sm text-blue-600">
                Admin Users
            </button>
            <button onclick="switchTab('companies')" id="companiesTab" class="tab-button py-4 px-1 border-b-2 border-transparent font-medium text-sm text-slate-500 hover:text-slate-700 hover:border-slate-300">
                Registered Companies
            </button>
        </nav>
    </div>

    <!-- Admin Users Tab Content -->
    <div id="adminContent" class="tab-content p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-semibold text-slate-800">System Administrators</h2>
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700 transition-colors">
                Add New Admin
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Role</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Last Login</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-200">
                    @foreach($admin_users as $user)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center mr-3">
                                    <span class="text-white font-semibold text-sm">{{ substr($user['name'], 0, 2) }}</span>
                                </div>
                                <div class="text-sm font-medium text-slate-900">{{ $user['name'] }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-slate-900">{{ $user['email'] }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                @if($user['role'] == 'Super Admin') bg-red-100 text-red-800
                                @elseif($user['role'] == 'Compliance Officer') bg-green-100 text-green-800
                                @else bg-blue-100 text-blue-800 @endif">
                                {{ $user['role'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-slate-900">{{ $user['last_login'] }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                {{ $user['status'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-2">
                                <button class="text-blue-600 hover:text-blue-900 transition-colors" onclick="editUser('{{ $user['email'] }}')">Edit</button>
                                <span class="text-slate-300">|</span>
                                <button class="text-red-600 hover:text-red-900 transition-colors" onclick="deactivateUser('{{ $user['email'] }}')">Deactivate</button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Companies Tab Content -->
    <div id="companiesContent" class="tab-content p-6 hidden">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-semibold text-slate-800">Registered Gaming Companies</h2>
            <div class="flex items-center space-x-4">
                <select class="px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option>All Companies</option>
                    <option>Verified</option>
                    <option>Pending Verification</option>
                    <option>Suspended</option>
                </select>
                <input type="text" placeholder="Search companies..." 
                       class="px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Company</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Contact Person</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Registration Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-200">
                    @foreach($applicant_companies as $company)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gradient-to-r from-green-500 to-blue-600 rounded-lg flex items-center justify-center mr-3">
                                    <span class="text-white font-semibold text-xs">{{ substr($company['company'], 0, 2) }}</span>
                                </div>
                                <div class="text-sm font-medium text-slate-900">{{ $company['company'] }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-slate-900">{{ $company['contact_person'] }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-slate-900">{{ $company['email'] }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-slate-900">{{ $company['registration_date'] }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($company['status'] == 'Verified')
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">{{ $company['status'] }}</span>
                            @else
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800">{{ $company['status'] }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-2">
                                <button class="text-blue-600 hover:text-blue-900 transition-colors" onclick="viewCompany('{{ $company['company'] }}')">View</button>
                                <span class="text-slate-300">|</span>
                                <button class="text-green-600 hover:text-green-900 transition-colors" onclick="verifyCompany('{{ $company['company'] }}')">Verify</button>
                                <span class="text-slate-300">|</span>
                                <button class="text-red-600 hover:text-red-900 transition-colors" onclick="suspendCompany('{{ $company['company'] }}')">Suspend</button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- User Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Total Admin Users</p>
                <p class="text-3xl font-bold text-blue-600">{{ count($admin_users) }}</p>
                <p class="text-xs text-blue-600 mt-1">System administrators</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Registered Companies</p>
                <p class="text-3xl font-bold text-green-600">{{ count($applicant_companies) }}</p>
                <p class="text-xs text-green-600 mt-1">Gaming companies</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-4m-5 0H3m2-16l6 6 6-6"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Verified Companies</p>
                <p class="text-3xl font-bold text-purple-600">2</p>
                <p class="text-xs text-purple-600 mt-1">Verified status</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Pending Verification</p>
                <p class="text-3xl font-bold text-orange-600">1</p>
                <p class="text-xs text-orange-600 mt-1">Awaiting verification</p>
            </div>
            <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- User Details Modal -->
<div id="userModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-2xl max-w-2xl w-full max-h-screen overflow-y-auto">
            <div class="p-6 border-b border-slate-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-slate-800">User Details</h3>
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
function switchTab(tabName) {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });
    
    // Remove active class from all tabs
    document.querySelectorAll('.tab-button').forEach(button => {
        button.classList.remove('active', 'border-blue-500', 'text-blue-600');
        button.classList.add('border-transparent', 'text-slate-500');
    });
    
    // Show selected tab content
    document.getElementById(tabName + 'Content').classList.remove('hidden');
    
    // Add active class to selected tab
    const activeTab = document.getElementById(tabName + 'Tab');
    activeTab.classList.add('active', 'border-blue-500', 'text-blue-600');
    activeTab.classList.remove('border-transparent', 'text-slate-500');
}

function editUser(email) {
    document.getElementById('modalContent').innerHTML = `
        <div class="space-y-6">
            <div class="text-center">
                <div class="w-20 h-20 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-white font-bold text-xl">AD</span>
                </div>
                <h2 class="text-xl font-bold text-slate-800">Edit Admin User</h2>
            </div>

            <form class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Full Name</label>
                    <input type="text" value="OGAI Administrator" class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Email Address</label>
                    <input type="email" value="${email}" class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Role</label>
                    <select class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option>Super Admin</option>
                        <option>Compliance Officer</option>
                        <option>Application Reviewer</option>
                        <option>Data Analyst</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Status</label>
                    <select class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option>Active</option>
                        <option>Inactive</option>
                        <option>Suspended</option>
                    </select>
                </div>
                
                <div class="flex space-x-4 pt-6">
                    <button type="button" onclick="saveUser('${email}')" class="flex-1 bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors">
                        Save Changes
                    </button>
                    <button type="button" onclick="closeModal()" class="flex-1 bg-slate-300 text-slate-700 py-3 rounded-lg font-semibold hover:bg-slate-400 transition-colors">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    `;
    document.getElementById('userModal').classList.remove('hidden');
}

function viewCompany(company) {
    document.getElementById('modalContent').innerHTML = `
        <div class="space-y-6">
            <div class="text-center">
                <div class="w-20 h-20 bg-gradient-to-r from-green-500 to-blue-600 rounded-xl flex items-center justify-center mx-auto mb-4">
                    <span class="text-white font-bold text-lg">${company.substring(0, 2)}</span>
                </div>
                <h2 class="text-xl font-bold text-slate-800">${company}</h2>
                <p class="text-slate-600">Company Profile</p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Company Name</label>
                    <p class="text-slate-900 font-semibold">${company}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Contact Person</label>
                    <p class="text-slate-900">Rajesh Kumar</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Email</label>
                    <p class="text-slate-900">rajesh@gametech.in</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Registration Date</label>
                    <p class="text-slate-900">November 15, 2023</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Business Type</label>
                    <p class="text-slate-900">Private Limited Company</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Status</label>
                    <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">Verified</span>
                </div>
            </div>

            <div class="border-t pt-6">
                <h4 class="font-semibold text-slate-800 mb-3">Active Applications</h4>
                <ul class="space-y-2">
                    <li class="flex items-center justify-between p-3 bg-slate-50 rounded-lg">
                        <span class="text-slate-700">Fantasy Cricket Pro - Social Gaming</span>
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">Approved</span>
                    </li>
                    <li class="flex items-center justify-between p-3 bg-slate-50 rounded-lg">
                        <span class="text-slate-700">Quiz Master Game - Educational</span>
                        <span class="px-2 py-1 bg-orange-100 text-orange-800 text-xs font-medium rounded-full">Under Review</span>
                    </li>
                </ul>
            </div>

            <div class="flex space-x-4 pt-6 border-t">
                <button onclick="verifyCompany('${company}')" class="flex-1 bg-green-600 text-white py-2 px-4 rounded-lg font-semibold hover:bg-green-700 transition-colors">
                    Verify Company
                </button>
                <button onclick="suspendCompany('${company}')" class="flex-1 bg-red-600 text-white py-2 px-4 rounded-lg font-semibold hover:bg-red-700 transition-colors">
                    Suspend Company
                </button>
            </div>
        </div>
    `;
    document.getElementById('userModal').classList.remove('hidden');
}

function saveUser(email) {
    if (confirm('Save changes to user account?')) {
        alert(`User account ${email} has been updated successfully!`);
        closeModal();
        location.reload();
    }
}

function deactivateUser(email) {
    if (confirm(`Deactivate user account ${email}?`)) {
        alert(`User account ${email} has been deactivated.`);
        location.reload();
    }
}

function verifyCompany(company) {
    if (confirm(`Verify ${company} as a legitimate gaming company?`)) {
        alert(`${company} has been verified successfully!`);
        closeModal();
        location.reload();
    }
}

function suspendCompany(company) {
    if (confirm(`Suspend ${company} from the platform?`)) {
        alert(`${company} has been suspended from the platform.`);
        closeModal();
        location.reload();
    }
}

function closeModal() {
    document.getElementById('userModal').classList.add('hidden');
}
</script>
@endsection