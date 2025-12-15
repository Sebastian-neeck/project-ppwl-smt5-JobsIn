<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        // Jika user sudah login, redirect berdasarkan role
        if (Auth::check()) {
            $user = Auth::user();
            
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            } elseif ($user->isHRD()) {
                return redirect()->route('hrd.dashboard');
            }
            // Applicant tetap di home
        }
        
        // For testing, create dummy data if needed
        if (!Job::exists()) {
            // Create sample job for testing
            Job::create([
                'user_id' => 1,
                'title' => 'Software Developer',
                'description' => 'We are looking for a skilled software developer...',
                'requirements' => 'PHP, Laravel, MySQL',
                'location' => 'Jakarta',
                'type' => 'full_time',
                'salary_min' => 8000000,
                'salary_max' => 15000000,
                'deadline' => now()->addDays(30),
                'status' => 'active'
            ]);
        }
        
        $jobs = Job::where('status', 'active')
            ->where('deadline', '>=', now())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('home', compact('jobs'));
    }
}