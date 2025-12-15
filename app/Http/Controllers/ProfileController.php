<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    // TAMPILKAN HALAMAN PROFILE (METHOD BARU)
    public function edit()
    {
        $user = Auth::user();
        return view('profile', compact('user'));
    }

    // UPDATE PROFILE
    public function update(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'company_name' => 'nullable|string|max:255',
            'company_description' => 'nullable|string',
        ]);
        
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        
        // Update data khusus HRD
        if ($user->isHRD()) {
            $user->company_name = $request->company_name;
            $user->company_description = $request->company_description;
        }
        
        $user->save();
        
        return redirect()->route('profile')->with('success', 'Profile updated successfully!');
    }
    
    // UPDATE PASSWORD
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:8|confirmed',
        ]);
        
        $user = Auth::user();
        
        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Current password is incorrect']);
        }
        
        $user->password = Hash::make($request->new_password);
        $user->save();
        
        return redirect()->route('profile')->with('success', 'Password updated successfully!');
    }
    
    // UPLOAD RESUME (UNTUK APPLICANT)
    public function uploadResume(Request $request)
    {
        $request->validate([
            'resume' => 'required|file|mimes:pdf,doc,docx|max:2048'
        ]);
        
        $user = Auth::user();
        
        // Pastikan hanya applicant yang bisa upload resume
        if (!$user->isApplicant()) {
            return redirect()->route('profile')->with('error', 'Only applicants can upload resumes.');
        }
        
        // Hapus file lama jika ada
        if ($user->resume && Storage::disk('public')->exists($user->resume)) {
            Storage::disk('public')->delete($user->resume);
        }
        
        // Upload file baru
        $path = $request->file('resume')->store('resumes', 'public');
        
        $user->resume = $path;
        $user->save();
        
        return redirect()->route('profile')->with('success', 'Resume uploaded successfully!');
    }
}