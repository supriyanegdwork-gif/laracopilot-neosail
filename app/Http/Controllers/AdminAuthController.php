<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    private $adminCredentials = [
        [
            'email' => 'admin@ogai.gov.in',
            'password' => 'admin123',
            'name' => 'OGAI Administrator',
            'role' => 'Super Admin'
        ],
        [
            'email' => 'compliance@ogai.gov.in', 
            'password' => 'compliance123',
            'name' => 'Compliance Officer',
            'role' => 'Compliance Officer'
        ],
        [
            'email' => 'reviewer@ogai.gov.in',
            'password' => 'reviewer123', 
            'name' => 'Application Reviewer',
            'role' => 'Reviewer'
        ]
    ];

    public function showLogin()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        foreach ($this->adminCredentials as $admin) {
            if ($admin['email'] === $email && $admin['password'] === $password) {
                session([
                    'admin_logged_in' => true,
                    'admin_user' => $admin
                ]);
                return redirect()->route('admin.dashboard');
            }
        }

        return back()->withErrors(['Invalid credentials']);
    }

    public function logout()
    {
        session()->forget(['admin_logged_in', 'admin_user']);
        return redirect()->route('admin.login');
    }
}