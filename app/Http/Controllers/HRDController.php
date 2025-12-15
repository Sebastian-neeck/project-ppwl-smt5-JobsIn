<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HRDController extends Controller
{
    // HAPUS constructor middleware, karena di Laravel 12 middleware diatur di Route
    
    public function dashboard()
    {
        $user = Auth::user();
        $stats = [
            'total_jobs' => Job::where('user_id', $user->id)->count(),
            'active_jobs' => Job::where('user_id', $user->id)->where('status', 'active')->count(),
            'total_applications' => Application::whereHas('job', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->count(),
            'pending_applications' => Application::whereHas('job', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->where('status', 'pending')->count(),
        ];

        $recentJobs = Job::where('user_id', $user->id)->latest()->take(5)->get();
        $recentApplications = Application::whereHas('job', function($query) use ($user) {
            $query->where('user_id', $user->id);
        })->with(['job', 'user'])->latest()->take(5)->get();

        return view('hrd.dashboard', compact('stats', 'recentJobs', 'recentApplications'));
    }

    public function jobs()
    {
        $user = Auth::user();
        
        // Get jobs with applications count
        $jobs = Job::where('user_id', $user->id)
            ->withCount('applications')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        // Get stats
        $totalApplicants = Application::whereHas('job', function($query) use ($user) {
            $query->where('user_id', $user->id);
        })->count();
        
        $pendingApplications = Application::whereHas('job', function($query) use ($user) {
            $query->where('user_id', $user->id);
        })->where('status', 'pending')->count();
        
        return view('hrd.jobs', compact('jobs', 'totalApplicants', 'pendingApplications'));
    }

    public function createJob()
    {
        return view('hrd.jobs-create');
    }

    public function storeJob(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'location' => 'required|string|max:255',
            'type' => 'required|in:full_time,part_time,contract,remote',
            // PERUBAHAN: Max sesuai DECIMAL(18,2) = 99,999,999,999,999.99
            'salary_min' => 'nullable|numeric|min:0|max:99999999999999.99',
            'salary_max' => 'nullable|numeric|min:0|max:99999999999999.99',
            'deadline' => 'required|date|after:today',
        ], [
            'salary_min.max' => 'Minimum salary cannot exceed Rp 99,999,999,999,999.99',
            'salary_max.max' => 'Maximum salary cannot exceed Rp 99,999,999,999,999.99',
            'deadline.after' => 'Deadline must be after today',
        ]);
        
        // Validasi tambahan: salary_max harus > salary_min
        if ($request->salary_min && $request->salary_max) {
            if ($request->salary_max <= $request->salary_min) {
                return back()->withErrors([
                    'salary_max' => 'Maximum salary must be greater than minimum salary'
                ])->withInput();
            }
        }

        Job::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'requirements' => $request->requirements,
            'location' => $request->location,
            'type' => $request->type,
            'salary_min' => $request->salary_min ?: null,
            'salary_max' => $request->salary_max ?: null,
            'deadline' => $request->deadline,
            'status' => 'active',
        ]);

        return redirect()->route('hrd.jobs')->with('success', 'Lowongan berhasil ditambahkan');
    }

    public function editJob($id)
    {
        $job = Job::where('user_id', Auth::id())->findOrFail($id);
        return view('hrd.jobs-edit', compact('job'));
    }

    public function updateJob(Request $request, $id)
    {
        $job = Job::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'location' => 'required|string|max:255',
            'type' => 'required|in:full_time,part_time,contract,remote',
            // PERUBAHAN: Max sesuai DECIMAL(18,2)
            'salary_min' => 'nullable|numeric|min:0|max:99999999999999.99',
            'salary_max' => 'nullable|numeric|min:0|max:99999999999999.99',
            'deadline' => 'required|date|after:today',
            'status' => 'required|in:active,inactive',
        ], [
            'salary_min.max' => 'Minimum salary cannot exceed Rp 99,999,999,999,999.99',
            'salary_max.max' => 'Maximum salary cannot exceed Rp 99,999,999,999,999.99',
            'deadline.after' => 'Deadline must be after today',
        ]);
        
        // Validasi tambahan: salary_max harus > salary_min
        if ($request->salary_min && $request->salary_max) {
            if ($request->salary_max <= $request->salary_min) {
                return back()->withErrors([
                    'salary_max' => 'Maximum salary must be greater than minimum salary'
                ])->withInput();
            }
        }

        $job->update([
            'title' => $request->title,
            'description' => $request->description,
            'requirements' => $request->requirements,
            'location' => $request->location,
            'type' => $request->type,
            'salary_min' => $request->salary_min ?: null,
            'salary_max' => $request->salary_max ?: null,
            'deadline' => $request->deadline,
            'status' => $request->status,
        ]);

        return redirect()->route('hrd.jobs')->with('success', 'Lowongan berhasil diperbarui');
    }

    public function deleteJob($id)
    {
        $job = Job::where('user_id', Auth::id())->findOrFail($id);
        $job->delete();

        return redirect()->back()->with('success', 'Lowongan berhasil dihapus');
    }

    public function applications()
    {
        $user = Auth::user();
        $applications = Application::whereHas('job', function($query) use ($user) {
            $query->where('user_id', $user->id);
        })->with(['job', 'user'])->orderBy('created_at', 'desc')->paginate(10);

        return view('hrd.applications', compact('applications'));
    }

    public function updateApplicationStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,reviewed,accepted,rejected',
            'notes' => 'nullable|string'
        ]);

        $application = Application::findOrFail($id);
        $application->update([
            'status' => $request->status,
            'notes' => $request->notes
        ]);

        return redirect()->back()->with('success', 'Status lamaran berhasil diperbarui');
    }
}