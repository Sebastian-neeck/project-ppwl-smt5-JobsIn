<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Job;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // HAPUS constructor middleware, karena di Laravel 12 middleware diatur di Route
    
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_jobs' => Job::count(),
            'total_applications' => Application::count(),
            'active_jobs' => Job::where('status', 'active')->count(),
        ];

        $recentUsers = User::latest()->take(5)->get();
        $recentJobs = Job::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentJobs'));
    }

    public function users()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.users', compact('users'));
    }

    public function updateUserRole(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|in:admin,hrd,applicant'
        ]);

        $user = User::findOrFail($id);
        $user->update(['role' => $request->role]);

        return redirect()->back()->with('success', 'Role berhasil diperbarui');
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->back()->with('success', 'User berhasil dihapus');
    }

    public function jobs()
    {
        $jobs = Job::with('user')
            ->withCount('applications')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.jobs', compact('jobs'));
    }

    public function updateJobStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:active,inactive'
        ]);

        $job = Job::findOrFail($id);
        $job->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status job berhasil diperbarui');
    }

    public function deleteJob($id)
    {
        $job = Job::findOrFail($id);
        $job->delete();

        return redirect()->back()->with('success', 'Job berhasil dihapus');
    }
}