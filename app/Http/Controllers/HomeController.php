<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function eligibilityCheck(Request $request)
    {
        $applicantType = $request->input('applicant_type');
        $country = $request->input('country');
        $revenueModel = $request->input('revenue_model');
        $ageGroup = $request->input('age_group');

        // Government eligibility logic
        $eligible = true;
        $reasons = [];

        // Check country eligibility
        if ($country !== 'India') {
            $eligible = false;
            $reasons[] = 'Only Indian entities are eligible for registration';
        }

        // Check applicant type
        if (!in_array($applicantType, ['company', 'llp', 'partnership'])) {
            $eligible = false;
            $reasons[] = 'Invalid applicant type for gaming license';
        }

        // Check age group compliance
        if ($ageGroup === 'below_18') {
            $eligible = false;
            $reasons[] = 'Games targeting minors require additional compliance measures';
        }

        // Check revenue model
        if ($revenueModel === 'real_money_gaming') {
            $eligible = false;
            $reasons[] = 'Real money gaming requires separate RMG license';
        }

        return response()->json([
            'eligible' => $eligible,
            'reasons' => $reasons,
            'next_steps' => $eligible ? 'Proceed with application submission' : 'Review eligibility requirements'
        ]);
    }
}