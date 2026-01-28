<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    /**
     * Show admin profile
     */
    public function index()
    {
        $admin = Auth::user();
        
        // Get recent activities (you need to create Activity model)
        $activities = \App\Models\Activity::where('user_id', $admin->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        
        return view('admin.profile.index', compact('admin', 'activities'));
    }

    /**
     * Show edit profile form
     */
    public function edit()
    {
        $admin = Auth::user();
        return view('admin.profile.edit', compact('admin'));
    }

    /**
     * Update profile
     */
    public function update(Request $request)
    {
        $admin = Auth::user();
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $admin->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'bio' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $admin->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'bio' => $request->bio,
        ]);

        // Log activity
        \App\Models\Activity::create([
            'user_id' => $admin->id,
            'description' => 'Updated profile information',
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.profile')->with('success', 'Profile updated successfully.');
    }

    /**
     * Show change password form
     */
    public function changePassword()
    {
        return view('admin.profile.change-password');
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $admin = Auth::user();
        
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $validator->after(function ($validator) use ($request, $admin) {
            if (!Hash::check($request->current_password, $admin->password)) {
                $validator->errors()->add('current_password', 'Current password is incorrect.');
            }
        });

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $admin->update([
            'password' => Hash::make($request->new_password),
        ]);

        // Log activity
        \App\Models\Activity::create([
            'user_id' => $admin->id,
            'description' => 'Changed password',
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.profile')->with('success', 'Password changed successfully.');
    }

    /**
     * Update profile avatar
     */
    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $admin = Auth::user();
        
        // Delete old avatar if exists
        if ($admin->avatar && Storage::exists($admin->avatar)) {
            Storage::delete($admin->avatar);
        }
        
        $avatarPath = $request->file('avatar')->store('avatars', 'public');
        
        $admin->update([
            'avatar' => $avatarPath
        ]);

        // Log activity
        \App\Models\Activity::create([
            'user_id' => $admin->id,
            'description' => 'Updated profile photo',
            'ip_address' => $request->ip(),
        ]);

        return redirect()->back()->with('success', 'Profile photo updated successfully.');
    }

    /**
     * Remove profile avatar
     */
    public function removeAvatar()
    {
        $admin = Auth::user();
        
        if ($admin->avatar && Storage::exists($admin->avatar)) {
            Storage::delete($admin->avatar);
        }
        
        $admin->update([
            'avatar' => null
        ]);

        // Log activity
        \App\Models\Activity::create([
            'user_id' => $admin->id,
            'description' => 'Removed profile photo',
            'ip_address' => request()->ip(),
        ]);

        return redirect()->back()->with('success', 'Profile photo removed successfully.');
    }

    /**
     * Show security settings
     */
    public function security()
    {
        $admin = Auth::user();
        return view('admin.profile.security', compact('admin'));
    }
}