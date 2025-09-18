@extends('layouts.app')

@section('title', 'OGAI Admin Login')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-900 via-blue-800 to-slate-900 flex items-center justify-center px-4">
    <div class="max-w-md w-full">
        <div class="bg-white rounded-3xl shadow-2xl p-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="w-20 h-20 bg-gradient-to-r from-blue-600 to-blue-800 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2L13.09 8.26L20 9L13.09 9.74L12 16L10.91 9.74L4 9L10.91 8.26L12 2Z"/>
                        <circle cx="12" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="2"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-slate-800">OGAI Admin Portal</h1>
                <p class="text-slate-600">Online Gaming Authority of India</p>
            </div>

            <!-- Login Form -->
            <form method="POST" action="/admin/login">
                @csrf
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Email Address</label>
                        <input type="email" name="email" required 
                               class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="Enter your email">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Password</label>
                        <input type="password" name="password" required 
                               class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="Enter your password">
                    </div>

                    @if($errors->any())
                        <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                            <p class="text-red-700 text-sm">{{ $errors->first() }}</p>
                        </div>
                    @endif

                    <button type="submit" 
                            class="w-full govt-blue text-white py-3 rounded-xl font-semibold hover:opacity-90 transition-all duration-300 shadow-lg hover:shadow-xl">
                        Sign In to Admin Panel
                    </button>
                </div>
            </form>

            <!-- Demo Credentials -->
            <div class="mt-8 p-6 bg-slate-50 rounded-2xl">
                <h3 class="font-semibold text-slate-800 mb-4 text-center">Demo Credentials</h3>
                <div class="space-y-3 text-sm">
                    <div class="bg-white p-3 rounded-lg border">
                        <p class="font-medium text-slate-700">Super Admin</p>
                        <p class="text-blue-600">admin@ogai.gov.in | admin123</p>
                    </div>
                    <div class="bg-white p-3 rounded-lg border">
                        <p class="font-medium text-slate-700">Compliance Officer</p>
                        <p class="text-green-600">compliance@ogai.gov.in | compliance123</p>
                    </div>
                    <div class="bg-white p-3 rounded-lg border">
                        <p class="font-medium text-slate-700">Application Reviewer</p>
                        <p class="text-orange-600">reviewer@ogai.gov.in | reviewer123</p>
                    </div>
                </div>
            </div>

            <!-- Back to Portal -->
            <div class="mt-6 text-center">
                <a href="/" class="text-blue-600 hover:text-blue-700 font-medium transition-colors">
                    ← Back to OGAI Portal
                </a>
            </div>
        </div>
    </div>
</div>
@endsection