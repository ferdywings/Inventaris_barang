<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Display the user's profile.
     */
    public function index()
    {
        $user = Auth::user();

        // Return admin-specific profile if user is admin
        if ($user->isAdmin()) {
            return view('dashboard.admin.profile', compact('user'));
        }

        return view('dashboard.profile.index', compact('user'));
    }

    /**
     * Show the form for editing the user's profile.
     */
    public function edit()
    {
        $user = Auth::user();

        // Return admin-specific edit view if user is admin
        if ($user->isAdmin()) {
            return view('dashboard.admin.profile-edit', compact('user'));
        }

        return view('dashboard.profile.edit', compact('user'));
    }

    /**
     * Update the user's profile.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id)
            ],
            'current_password' => 'nullable|string',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        try {
            // Update basic info
            $user->name = $request->name;
            $user->email = $request->email;

            // Update password if provided
            if ($request->filled('password')) {
                // Verify current password
                if (!$request->filled('current_password') || !Hash::check($request->current_password, $user->password)) {
                    return redirect()->back()
                                   ->withInput()
                                   ->with('error', 'Password lama tidak sesuai!');
                }

                $user->password = Hash::make($request->password);
            }

            $user->save();

            return redirect()->route('profile.index')->with('success', 'Profile berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Terjadi kesalahan saat memperbarui profile: ' . $e->getMessage());
        }
    }
}
