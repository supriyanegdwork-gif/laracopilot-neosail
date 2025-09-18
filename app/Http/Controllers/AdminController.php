<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        // Simple session check - no middleware
    }

    private function checkAuth()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        return null;
    }

    public function dashboard()
    {
        $redirect = $this->checkAuth();
        if ($redirect) return $redirect;

        $data = [
            'stats' => [
                'total_applications' => 2847,
                'pending_review' => 145,
                'approved_certifications' => 2156,
                'compliance_violations' => 23,
                'active_licenses' => 1987,
                'revenue_collected' => '₹45.2 Cr'
            ],
            'recent_applications' => [
                ['id' => 'OG2024001', 'company' => 'GameTech India Pvt Ltd', 'type' => 'Social Gaming', 'status' => 'Under Review', 'date' => '2024-01-15'],
                ['id' => 'OG2024002', 'company' => 'Sports Arena Gaming', 'type' => 'E-Sports', 'status' => 'Approved', 'date' => '2024-01-14'],
                ['id' => 'OG2024003', 'company' => 'Digital Play Solutions', 'type' => 'Social Gaming', 'status' => 'Pending Documents', 'date' => '2024-01-13'],
                ['id' => 'OG2024004', 'company' => 'Virtual Sports Ltd', 'type' => 'E-Sports', 'status' => 'Under Review', 'date' => '2024-01-12']
            ],
            'compliance_alerts' => [
                ['company' => 'FastGame Studios', 'issue' => 'KYC Verification Pending', 'severity' => 'Medium', 'date' => '2024-01-15'],
                ['company' => 'PlayNow Gaming', 'issue' => 'Age Verification System Update Required', 'severity' => 'High', 'date' => '2024-01-14']
            ]
        ];

        return view('admin.dashboard', $data);
    }

    public function applications()
    {
        $redirect = $this->checkAuth();
        if ($redirect) return $redirect;

        $data = [
            'applications' => [
                ['id' => 'OG2024001', 'company' => 'GameTech India Pvt Ltd', 'type' => 'Social Gaming', 'status' => 'Under Review', 'submitted' => '2024-01-15', 'revenue_model' => 'Freemium'],
                ['id' => 'OG2024002', 'company' => 'Sports Arena Gaming', 'type' => 'E-Sports Tournament', 'status' => 'Approved', 'submitted' => '2024-01-14', 'revenue_model' => 'Subscription'],
                ['id' => 'OG2024003', 'company' => 'Digital Play Solutions', 'type' => 'Social Gaming', 'status' => 'Pending Documents', 'submitted' => '2024-01-13', 'revenue_model' => 'Advertisement'],
                ['id' => 'OG2024004', 'company' => 'Virtual Sports Ltd', 'type' => 'E-Sports Platform', 'status' => 'Under Review', 'submitted' => '2024-01-12', 'revenue_model' => 'Commission'],
                ['id' => 'OG2024005', 'company' => 'Casual Games Hub', 'type' => 'Social Gaming', 'status' => 'Rejected', 'submitted' => '2024-01-11', 'revenue_model' => 'In-App Purchase']
            ],
            'stats' => [
                'total' => 2847,
                'pending' => 145,
                'approved' => 2156,
                'rejected' => 546
            ]
        ];

        return view('admin.applications', $data);
    }

    public function certifications()
    {
        $redirect = $this->checkAuth();
        if ($redirect) return $redirect;

        $data = [
            'certifications' => [
                ['cert_id' => 'CERT-2024-001', 'company' => 'GameTech India Pvt Ltd', 'game_title' => 'Fantasy Cricket Pro', 'issue_date' => '2024-01-10', 'expiry_date' => '2025-01-10', 'status' => 'Active'],
                ['cert_id' => 'CERT-2024-002', 'company' => 'Sports Arena Gaming', 'game_title' => 'E-Sports Championship', 'issue_date' => '2024-01-08', 'expiry_date' => '2025-01-08', 'status' => 'Active'],
                ['cert_id' => 'CERT-2023-456', 'company' => 'PlayMax Solutions', 'game_title' => 'Social Poker Club', 'issue_date' => '2023-12-15', 'expiry_date' => '2024-12-15', 'status' => 'Expiring Soon'],
                ['cert_id' => 'CERT-2023-789', 'company' => 'Digital Entertainment', 'game_title' => 'Quiz Master Pro', 'issue_date' => '2023-11-20', 'expiry_date' => '2024-11-20', 'status' => 'Renewal Required']
            ],
            'stats' => [
                'active' => 1987,
                'expiring_soon' => 89,
                'expired' => 156,
                'suspended' => 12
            ]
        ];

        return view('admin.certifications', $data);
    }

    public function compliance()
    {
        $redirect = $this->checkAuth();
        if ($redirect) return $redirect;

        $data = [
            'compliance_reports' => [
                ['company' => 'GameTech India Pvt Ltd', 'last_audit' => '2024-01-10', 'compliance_score' => 95, 'status' => 'Compliant', 'next_audit' => '2024-04-10'],
                ['company' => 'Sports Arena Gaming', 'last_audit' => '2024-01-08', 'compliance_score' => 88, 'status' => 'Compliant', 'next_audit' => '2024-04-08'],
                ['company' => 'FastGame Studios', 'last_audit' => '2024-01-05', 'compliance_score' => 72, 'status' => 'Action Required', 'next_audit' => '2024-02-05'],
                ['company' => 'PlayNow Gaming', 'last_audit' => '2024-01-03', 'compliance_score' => 65, 'status' => 'Non-Compliant', 'next_audit' => '2024-01-25']
            ],
            'violations' => [
                ['company' => 'FastGame Studios', 'violation' => 'KYC Process Inadequate', 'severity' => 'Medium', 'date' => '2024-01-15', 'status' => 'Under Review'],
                ['company' => 'PlayNow Gaming', 'violation' => 'Age Verification Failure', 'severity' => 'High', 'date' => '2024-01-14', 'status' => 'Penalty Issued']
            ]
        ];

        return view('admin.compliance', $data);
    }

    public function reports()
    {
        $redirect = $this->checkAuth();
        if ($redirect) return $redirect;

        $data = [
            'monthly_stats' => [
                'applications_received' => 156,
                'certifications_issued' => 89,
                'compliance_audits' => 45,
                'revenue_collected' => '₹3.2 Cr'
            ],
            'growth_metrics' => [
                'registered_companies' => 2847,
                'active_games' => 4521,
                'total_users_protected' => '15.6 M',
                'compliance_rate' => '94.2%'
            ]
        ];

        return view('admin.reports', $data);
    }

    public function users()
    {
        $redirect = $this->checkAuth();
        if ($redirect) return $redirect;

        $data = [
            'admin_users' => [
                ['name' => 'OGAI Administrator', 'email' => 'admin@ogai.gov.in', 'role' => 'Super Admin', 'last_login' => '2024-01-15 09:30', 'status' => 'Active'],
                ['name' => 'Compliance Officer', 'email' => 'compliance@ogai.gov.in', 'role' => 'Compliance Officer', 'last_login' => '2024-01-15 08:45', 'status' => 'Active'],
                ['name' => 'Application Reviewer', 'email' => 'reviewer@ogai.gov.in', 'role' => 'Reviewer', 'last_login' => '2024-01-14 16:20', 'status' => 'Active']
            ],
            'applicant_companies' => [
                ['company' => 'GameTech India Pvt Ltd', 'contact_person' => 'Rajesh Kumar', 'email' => 'rajesh@gametech.in', 'registration_date' => '2023-11-15', 'status' => 'Verified'],
                ['company' => 'Sports Arena Gaming', 'contact_person' => 'Priya Sharma', 'email' => 'priya@sportsarena.com', 'registration_date' => '2023-10-20', 'status' => 'Verified'],
                ['company' => 'Digital Play Solutions', 'contact_person' => 'Amit Patel', 'email' => 'amit@digitalplay.in', 'registration_date' => '2023-12-01', 'status' => 'Pending Verification']
            ]
        ];

        return view('admin.users', $data);
    }

    public function settings()
    {
        $redirect = $this->checkAuth();
        if ($redirect) return $redirect;

        $data = [
            'system_settings' => [
                'application_fee' => '₹50,000',
                'certification_validity' => '12 months',
                'compliance_audit_frequency' => '6 months',
                'penalty_rates' => [
                    'minor_violation' => '₹1,00,000',
                    'major_violation' => '₹5,00,000',
                    'critical_violation' => '₹25,00,000'
                ]
            ],
            'regulatory_updates' => [
                ['title' => 'Updated KYC Guidelines', 'date' => '2024-01-10', 'status' => 'Published'],
                ['title' => 'New Age Verification Requirements', 'date' => '2024-01-05', 'status' => 'Draft'],
                ['title' => 'Data Protection Compliance Rules', 'date' => '2023-12-20', 'status' => 'Under Review']
            ]
        ];

        return view('admin.settings', $data);
    }
}