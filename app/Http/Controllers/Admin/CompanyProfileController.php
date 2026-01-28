<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;

class CompanyProfileController extends Controller
{
    /**
     * SHOW Company Profile (View only)
     */
    public function index()
    {
        $profile = CompanyProfile::first();

        return view('admin.settings.company-profile.show', compact('profile'));
    }

    /**
     * EDIT Company Profile (Form)
     */
    public function edit()
    {
        $profile = CompanyProfile::first();

        return view('admin.settings.company-profile.edit', compact('profile'));
    }

    /**
     * STORE / UPDATE Company Profile
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'company_name'    => 'required|string|max:255',
            'tagline'         => 'nullable|string|max:255',
            'logo'            => 'nullable|image|mimes:png,jpg,jpeg|max:2048',

            'email'           => 'nullable|email',
            'phone'           => 'nullable|string|max:20',

            'address'         => 'nullable|string',
            'city'            => 'nullable|string|max:100',
            'state'           => 'nullable|string|max:100',
            'country'         => 'nullable|string|max:100',

            'currency_symbol' => 'required|string|max:5',
            'currency_code'   => 'required|string|max:5',
        ]);

        // Upload logo if exists
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('company', 'public');
        }

        // Single company profile only
        CompanyProfile::updateOrCreate(
            ['id' => 1],
            $data
        );

        return redirect()
            ->route('admin.settings.company-profile')
            ->with('success', 'Company Profile updated successfully');
    }
}
