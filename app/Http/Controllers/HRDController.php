<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HRDController extends Controller
{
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
            'interview_applications' => Application::whereHas('job', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->where('status', 'interview')->count(),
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
        
        $jobs = Job::where('user_id', $user->id)
            ->withCount('applications')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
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
            'salary_min' => 'nullable|numeric|min:0|max:99999999999999.99',
            'salary_max' => 'nullable|numeric|min:0|max:99999999999999.99',
            'deadline' => 'required|date|after:today',
        ], [
            'salary_min.max' => 'Minimum salary cannot exceed Rp 99,999,999,999,999.99',
            'salary_max.max' => 'Maximum salary cannot exceed Rp 99,999,999,999,999.99',
            'deadline.after' => 'Deadline must be after today',
        ]);
        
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
            'salary_min' => 'nullable|numeric|min:0|max:99999999999999.99',
            'salary_max' => 'nullable|numeric|min:0|max:99999999999999.99',
            'deadline' => 'required|date|after:today',
            'status' => 'required|in:active,inactive',
        ], [
            'salary_min.max' => 'Minimum salary cannot exceed Rp 99,999,999,999,999.99',
            'salary_max.max' => 'Maximum salary cannot exceed Rp 99,999,999,999,999.99',
            'deadline.after' => 'Deadline must be after today',
        ]);
        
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
            'status' => 'required|in:pending,reviewed,shortlisted,interview,accepted,rejected',
            'notes' => 'nullable|string',
            'interview_stage' => 'nullable|in:applied,hr_interview,technical_interview,user_interview,final_interview,offered',
            'interview_scheduled_at' => 'nullable|date|after:now',
            'interview_notes' => 'nullable|string'
        ]);

        $application = Application::findOrFail($id);
        
        $updateData = [
            'status' => $request->status,
            'notes' => $request->notes
        ];

        if ($request->has('interview_stage')) {
            $updateData['interview_stage'] = $request->interview_stage;
            
            if ($request->has('interview_result')) {
                $results = $application->interview_results ?? [];
                $results[$request->interview_stage] = [
                    'result' => $request->interview_result,
                    'notes' => $request->interview_notes ?? '',
                    'updated_at' => now()
                ];
                $updateData['interview_results'] = $results;
            }
        }

        if ($request->has('interview_scheduled_at')) {
            $updateData['interview_scheduled_at'] = $request->interview_scheduled_at;
        }

        $application->update($updateData);

        return redirect()->back()->with('success', 'Status lamaran berhasil diperbarui');
    }

    public function interviewSchedule(Request $request, $id)
    {
        $request->validate([
            'interview_stage' => 'required|in:hr_interview,technical_interview,user_interview,final_interview',
            'scheduled_date' => 'required|date|after:now',
            'scheduled_time' => 'required',
            'interview_notes' => 'nullable|string',
            'meeting_link' => 'nullable|url'
        ]);

        $application = Application::findOrFail($id);
        
        $scheduledAt = $request->scheduled_date . ' ' . $request->scheduled_time;
        
        $application->update([
            'interview_stage' => $request->interview_stage,
            'interview_scheduled_at' => $scheduledAt,
            'interview_notes' => $request->interview_notes,
            'status' => 'interview'
        ]);

        $results = $application->interview_results ?? [];
        $results[$request->interview_stage] = [
            'scheduled_at' => $scheduledAt,
            'meeting_link' => $request->meeting_link,
            'notes' => $request->interview_notes,
            'created_at' => now()
        ];
        
        $application->update(['interview_results' => $results]);

        return redirect()->back()->with('success', 'Jadwal interview berhasil ditetapkan');
    }

    public function updateInterviewResult(Request $request, $id)
    {
        $request->validate([
            'interview_stage' => 'required|in:hr_interview,technical_interview,user_interview,final_interview',
            'result' => 'required|in:passed,failed,pending',
            'notes' => 'nullable|string',
            'score' => 'nullable|integer|min:1|max:100'
        ]);

        $application = Application::findOrFail($id);
        
        $results = $application->interview_results ?? [];
        $results[$request->interview_stage] = array_merge(
            $results[$request->interview_stage] ?? [],
            [
                'result' => $request->result,
                'score' => $request->score,
                'evaluation_notes' => $request->notes,
                'evaluated_at' => now()
            ]
        );
        
        $application->update(['interview_results' => $results]);

        if ($request->result === 'passed') {
            $nextStage = $application->getNextStage();
            if ($nextStage) {
                $application->update(['interview_stage' => $nextStage]);
            }
            
            if ($nextStage === 'offered') {
                $application->update(['status' => 'accepted']);
            }
        } elseif ($request->result === 'failed') {
            $application->update(['status' => 'rejected']);
        }

        return redirect()->back()->with('success', 'Hasil interview berhasil diperbarui');
    }
}