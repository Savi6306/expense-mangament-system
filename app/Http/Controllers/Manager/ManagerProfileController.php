<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ManagerProfileController extends Controller
{
    /**
     * Show the profile page
     */
    public function index()
    {
        $manager = Auth::user();
        return view('manager.profile.index', compact('manager'));
    }
    
    /**
     * Show the edit profile page
     */
    public function edit()
    {
        $manager = Auth::user();
        return view('manager.profile.edit', compact('manager'));
    }

    /**
     * Update profile
     */
    public function update(Request $request)
    {
        $manager = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($manager->id),
            ],
            'current_password' => 'nullable|required_with:password',
            'password' => 'nullable|min:8|confirmed',
        ]);

        // Check current password if changing password
        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $manager->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect']);
            }
        }

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        // Only update password if provided
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $manager->update($data);

        return redirect()->route('manager.profile')->with('success', 'Profile updated successfully');
    }
    
    /**
     * Update profile photo - ADD THIS METHOD
     */
    public function updatePhoto(Request $request)
    {
        $manager = Auth::user();
        
        $request->validate([
            'profile_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Delete old image if exists
        if ($manager->profile_image && Storage::exists('public/' . $manager->profile_image)) {
            Storage::delete('public/' . $manager->profile_image);
        }

        // Store new image
        $path = $request->file('profile_image')->store('profile-images', 'public');
        
        $manager->update([
            'profile_image' => $path,
        ]);

        return redirect()->route('manager.profile')->with('success', 'Profile photo updated successfully');
    }
} 