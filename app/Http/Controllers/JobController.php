<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $query = Job::where('status', 'active')
            ->where('deadline', '>=', now())
            ->with('user');
        
        // Search by title, company, or description
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%')
                  ->orWhere('requirements', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', '%' . $search . '%')
                               ->orWhere('company_name', 'like', '%' . $search . '%');
                  });
            });
        }
        
        // Filter by location
        if ($request->has('location') && $request->location != '') {
            $query->where('location', 'like', '%' . $request->location . '%');
        }
        
        // Filter by job type
        if ($request->has('type') && $request->type != '') {
            $query->where('type', $request->type);
        }
        
        // Filter by salary range
        if ($request->has('salary_min') && $request->salary_min != '') {
            $query->where('salary_min', '>=', $request->salary_min);
        }
        
        if ($request->has('salary_max') && $request->salary_max != '') {
            $query->where('salary_max', '<=', $request->salary_max);
        }
        
        // Sorting
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'salary_high':
                $query->orderBy('salary_max', 'desc');
                break;
            case 'salary_low':
                $query->orderBy('salary_min', 'asc');
                break;
            case 'deadline':
                $query->orderBy('deadline', 'asc');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }
        
        $jobs = $query->paginate(10)->withQueryString();
        
        // Get unique locations for filter dropdown
        $locations = Job::where('status', 'active')
            ->where('deadline', '>=', now())
            ->distinct()
            ->pluck('location')
            ->sort();
        
        // Get job types for filter
        $jobTypes = [
            'full_time' => 'Full Time',
            'part_time' => 'Part Time', 
            'contract' => 'Kontrak',
            'remote' => 'Remote'
        ];
        
        return view('jobs.index', compact('jobs', 'locations', 'jobTypes'));
    }

    public function show($id)
    {
        $job = Job::with('user')->findOrFail($id);
        $hasApplied = Auth::check() 
            ? Application::where('job_id', $id)
                ->where('user_id', Auth::id())
                ->exists()
            : false;

        return view('jobs.show', compact('job', 'hasApplied'));
    }

    public function apply(Request $request, $id)
    {
        $request->validate([
            'cover_letter' => 'required|string|min:50',
            'resume' => 'required|file|mimes:pdf,doc,docx|max:2048'
        ]);

        $job = Job::findOrFail($id);

        if ($job->deadline < now()) {
            return redirect()->back()->with('error', 'Masa pendaftaran sudah berakhir');
        }

        if (Application::where('job_id', $id)->where('user_id', Auth::id())->exists()) {
            return redirect()->back()->with('error', 'Anda sudah melamar pekerjaan ini');
        }

        $resumePath = $request->file('resume')->store('resumes', 'public');

        Application::create([
            'job_id' => $id,
            'user_id' => Auth::id(),
            'cover_letter' => $request->cover_letter,
            'resume' => $resumePath,
        ]);

        return redirect()->route('jobs.my-applications')->with('success', 'Lamaran berhasil dikirim');
    }

    public function myApplications()
    {
        $applications = Application::where('user_id', Auth::id())
            ->with('job')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('jobs.my-applications', compact('applications'));
    }

    public function downloadResume($id)
    {
        $application = Application::findOrFail($id);
        
        if (Auth::id() !== $application->user_id && 
            !(Auth::user()->isHRD() && Auth::id() === $application->job->user_id) &&
            !Auth::user()->isAdmin()) {
            abort(403);
        }

        return Storage::disk('public')->download($application->resume);
    }
}