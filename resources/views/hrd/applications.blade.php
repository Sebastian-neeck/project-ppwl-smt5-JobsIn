@extends('layouts.app')

@section('title', 'Lamaran Masuk - HRD')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 sidebar">
            <div class="sidebar-sticky">
                <div class="text-center py-3">
                    <div class="mb-3">
                        <i class="bi bi-building display-4 text-primary"></i>
                    </div>
                    <h6>{{ auth()->user()->company_name ?? 'Company Name' }}</h6>
                    <small class="text-muted">HRD Dashboard</small>
                </div>
                
                <h5 class="px-3 py-3 border-bottom">HRD Menu</h5>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('hrd.dashboard') }}">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('hrd.jobs') }}">
                            <i class="bi bi-briefcase me-2"></i> Lowongan Saya
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('hrd.applications') }}">
                            <i class="bi bi-file-earmark-text me-2"></i> Lamaran Masuk
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 ms-sm-auto px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Lamaran Masuk</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
                    </div>
                </div>
            </div>

            <!-- Applications Table -->
            <div class="card shadow-sm">
                <div class="card-body">
                    @if($applications->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Pelamar</th>
                                        <th>Posisi</th>
                                        <th>Email</th>
                                        <th>Telepon</th>
                                        <th>Tanggal Lamar</th>
                                        <th>Status</th>
                                        <th>Interview Stage</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($applications as $application)
                                    <tr>
                                        <td>
                                            <strong>{{ $application->user->name }}</strong><br>
                                            <small class="text-muted">CV: 
                                                <a href="{{ route('download.resume', $application->id) }}" target="_blank">
                                                    Download
                                                </a>
                                            </small>
                                        </td>
                                        <td>{{ $application->job->title }}</td>
                                        <td>{{ $application->user->email }}</td>
                                        <td>{{ $application->user->phone ?? '-' }}</td>
                                        <td>{{ $application->created_at->format('d M Y') }}</td>
                                        <td>
                                            <form action="{{ route('hrd.applications.update-status', $application->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                                    <option value="pending" {{ $application->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                    <option value="reviewed" {{ $application->status == 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                                                    <option value="shortlisted" {{ $application->status == 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                                                    <option value="interview" {{ $application->status == 'interview' ? 'selected' : '' }}>Interview</option>
                                                    <option value="accepted" {{ $application->status == 'accepted' ? 'selected' : '' }}>Accepted</option>
                                                    <option value="rejected" {{ $application->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $application->interview_stage_label }}</span>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" 
                                                    data-bs-target="#viewModal{{ $application->id }}">
                                                <i class="bi bi-eye"></i> Lihat
                                            </button>
                                        </td>
                                    </tr>
                                    
                                    <!-- View Modal -->
                                    <div class="modal fade" id="viewModal{{ $application->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Detail Lamaran</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <h6>Data Pelamar</h6>
                                                    <p><strong>Nama:</strong> {{ $application->user->name }}</p>
                                                    <p><strong>Email:</strong> {{ $application->user->email }}</p>
                                                    <p><strong>Telepon:</strong> {{ $application->user->phone ?? '-' }}</p>
                                                    <p><strong>Alamat:</strong> {{ $application->user->address ?? '-' }}</p>
                                                    
                                                    <hr>
                                                    <h6>Surat Lamaran</h6>
                                                    <div class="border p-3 rounded bg-light">
                                                        {{ $application->cover_letter }}
                                                    </div>
                                                    
                                                    <hr>
                                                    <h6>Interview Process</h6>
                                                    
                                                    @if($application->interview_stage !== 'applied')
                                                    <!-- Interview Stage Progress -->
                                                    <div class="mb-4">
                                                        <div class="d-flex justify-content-between mb-2">
                                                            @php
                                                                $stages = [
                                                                    'applied' => ['label' => 'Applied', 'class' => ''],
                                                                    'hr_interview' => ['label' => 'HR', 'class' => ''],
                                                                    'technical_interview' => ['label' => 'Technical', 'class' => ''],
                                                                    'user_interview' => ['label' => 'User', 'class' => ''],
                                                                    'final_interview' => ['label' => 'Final', 'class' => ''],
                                                                    'offered' => ['label' => 'Offered', 'class' => '']
                                                                ];
                                                                
                                                                foreach ($stages as $stage => $data) {
                                                                    if ($stage == $application->interview_stage) {
                                                                        $stages[$stage]['class'] = 'active';
                                                                    } elseif (array_search($stage, array_keys($stages)) < array_search($application->interview_stage, array_keys($stages))) {
                                                                        $stages[$stage]['class'] = 'completed';
                                                                    }
                                                                }
                                                            @endphp
                                                            
                                                            @foreach($stages as $stage => $data)
                                                            <div class="text-center">
                                                                <div class="stage-circle {{ $data['class'] }} mb-1">
                                                                    {{ array_search($stage, array_keys($stages)) + 1 }}
                                                                </div>
                                                                <small>{{ $data['label'] }}</small>
                                                            </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                    
                                                    <!-- Current Stage Info -->
                                                    <div class="alert alert-info mb-3">
                                                        <strong>Current Stage:</strong> {{ $application->interview_stage_label }}
                                                        @if($application->interview_scheduled_at)
                                                        <br><strong>Scheduled:</strong> {{ $application->interview_scheduled_at->format('d M Y H:i') }}
                                                        @endif
                                                    </div>
                                                    @endif
                                                    
                                                    <!-- Interview Results - PERBAIKAN DI SINI -->
                                                    @if($application->interview_results && is_array($application->interview_results))
                                                    <div class="mb-4">
                                                        <h6>Interview Results</h6>
                                                        <div class="table-responsive">
                                                            <table class="table table-sm">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Stage</th>
                                                                        <th>Result</th>
                                                                        <th>Score</th>
                                                                        <th>Date</th>
                                                                        <th>Notes</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach($application->interview_results as $stage => $result)
                                                                    @php
                                                                        // PERBAIKAN: Pastikan $result adalah array dan memiliki key 'result'
                                                                        $resultArray = is_array($result) ? $result : [];
                                                                        $resultValue = $resultArray['result'] ?? 'pending';
                                                                        $score = $resultArray['score'] ?? null;
                                                                        $date = $resultArray['evaluated_at'] ?? null;
                                                                        $notes = $resultArray['evaluation_notes'] ?? '-';
                                                                    @endphp
                                                                    <tr>
                                                                        <td>{{ ucfirst(str_replace('_', ' ', $stage)) }}</td>
                                                                        <td>
                                                                            <span class="badge bg-{{ $resultValue == 'passed' ? 'success' : ($resultValue == 'failed' ? 'danger' : 'warning') }}">
                                                                                {{ ucfirst($resultValue) }}
                                                                            </span>
                                                                        </td>
                                                                        <td>{{ $score ? $score . '/100' : '-' }}</td>
                                                                        <td>{{ $date ? date('d M Y', strtotime($date)) : '-' }}</td>
                                                                        <td>{{ $notes }}</td>
                                                                    </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    @endif
                                                    
                                                    <!-- Schedule Interview Form -->
                                                    @if(in_array($application->status, ['reviewed', 'shortlisted', 'interview']) && $application->interview_stage !== 'offered')
                                                    <div class="card mb-3">
                                                        <div class="card-header bg-primary text-white">
                                                            <h6 class="mb-0">Schedule Interview</h6>
                                                        </div>
                                                        <div class="card-body">
                                                            <form action="{{ route('hrd.interview.schedule', $application->id) }}" method="POST">
                                                                @csrf
                                                                <div class="row">
                                                                    <div class="col-md-6 mb-3">
                                                                        <label class="form-label">Interview Stage</label>
                                                                        <select name="interview_stage" class="form-select" required>
                                                                            <option value="">Select Stage</option>
                                                                            <option value="hr_interview" {{ $application->interview_stage == 'applied' ? 'selected' : '' }}>HR Interview</option>
                                                                            <option value="technical_interview" {{ $application->interview_stage == 'hr_interview' ? 'selected' : '' }}>Technical Interview</option>
                                                                            <option value="user_interview" {{ $application->interview_stage == 'technical_interview' ? 'selected' : '' }}>User Interview</option>
                                                                            <option value="final_interview" {{ $application->interview_stage == 'user_interview' ? 'selected' : '' }}>Final Interview</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-6 mb-3">
                                                                        <label class="form-label">Meeting Link (Zoom/Meet)</label>
                                                                        <input type="url" name="meeting_link" class="form-control" placeholder="https://zoom.us/j/...">
                                                                    </div>
                                                                    <div class="col-md-6 mb-3">
                                                                        <label class="form-label">Date</label>
                                                                        <input type="date" name="scheduled_date" class="form-control" required min="{{ date('Y-m-d') }}">
                                                                    </div>
                                                                    <div class="col-md-6 mb-3">
                                                                        <label class="form-label">Time</label>
                                                                        <input type="time" name="scheduled_time" class="form-control" required>
                                                                    </div>
                                                                    <div class="col-12 mb-3">
                                                                        <label class="form-label">Notes for Candidate</label>
                                                                        <textarea name="interview_notes" class="form-control" rows="2" placeholder="Prepare your portfolio, technical questions, etc."></textarea>
                                                                    </div>
                                                                </div>
                                                                <button type="submit" class="btn btn-primary">Schedule Interview</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    @endif
                                                    
                                                    <!-- Update Interview Result -->
                                                    @if($application->interview_scheduled_at && (!isset($application->interview_results[$application->interview_stage]['result']) || ($application->interview_results[$application->interview_stage]['result'] ?? 'pending') == 'pending'))
                                                    <div class="card">
                                                        <div class="card-header bg-success text-white">
                                                            <h6 class="mb-0">Update Interview Result</h6>
                                                        </div>
                                                        <div class="card-body">
                                                            <form action="{{ route('hrd.interview.update-result', $application->id) }}" method="POST">
                                                                @csrf
                                                                <input type="hidden" name="interview_stage" value="{{ $application->interview_stage }}">
                                                                <div class="row">
                                                                    <div class="col-md-4 mb-3">
                                                                        <label class="form-label">Result</label>
                                                                        <select name="result" class="form-select" required>
                                                                            <option value="passed">Passed</option>
                                                                            <option value="failed">Failed</option>
                                                                            <option value="pending">Pending</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-4 mb-3">
                                                                        <label class="form-label">Score (1-100)</label>
                                                                        <input type="number" name="score" class="form-control" min="1" max="100">
                                                                    </div>
                                                                    <div class="col-md-4 mb-3">
                                                                        <label class="form-label">Notes</label>
                                                                        <textarea name="notes" class="form-control" rows="1" placeholder="Evaluation notes"></textarea>
                                                                    </div>
                                                                </div>
                                                                <button type="submit" class="btn btn-success">Save Result</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    @endif
                                                    
                                                    <hr>
                                                    <h6>Update Status</h6>
                                                    <form action="{{ route('hrd.applications.update-status', $application->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="mb-3">
                                                            <label class="form-label">Status</label>
                                                            <select name="status" class="form-select">
                                                                <option value="pending" {{ $application->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                                <option value="reviewed" {{ $application->status == 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                                                                <option value="shortlisted" {{ $application->status == 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                                                                <option value="interview" {{ $application->status == 'interview' ? 'selected' : '' }}>Interview</option>
                                                                <option value="accepted" {{ $application->status == 'accepted' ? 'selected' : '' }}>Accepted</option>
                                                                <option value="rejected" {{ $application->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Interview Stage</label>
                                                            <select name="interview_stage" class="form-select">
                                                                <option value="applied" {{ $application->interview_stage == 'applied' ? 'selected' : '' }}>Applied</option>
                                                                <option value="hr_interview" {{ $application->interview_stage == 'hr_interview' ? 'selected' : '' }}>HR Interview</option>
                                                                <option value="technical_interview" {{ $application->interview_stage == 'technical_interview' ? 'selected' : '' }}>Technical Interview</option>
                                                                <option value="user_interview" {{ $application->interview_stage == 'user_interview' ? 'selected' : '' }}>User Interview</option>
                                                                <option value="final_interview" {{ $application->interview_stage == 'final_interview' ? 'selected' : '' }}>Final Interview</option>
                                                                <option value="offered" {{ $application->interview_stage == 'offered' ? 'selected' : '' }}>Offered</option>
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Catatan (Opsional)</label>
                                                            <textarea name="notes" class="form-control" rows="3">{{ $application->notes }}</textarea>
                                                        </div>
                                                        <button type="submit" class="btn btn-primary">Update Status</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $applications->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-file-earmark-text display-1 text-muted mb-4"></i>
                            <h4>Belum ada lamaran masuk</h4>
                            <p class="text-muted mb-4">Belum ada pelamar untuk lowongan Anda</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.stage-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #e9ecef;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    font-weight: bold;
}

.stage-circle.completed {
    background: #198754;
    color: white;
}

.stage-circle.active {
    background: #0d6efd;
    color: white;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(13, 110, 253, 0.7); }
    70% { box-shadow: 0 0 0 10px rgba(13, 110, 253, 0); }
    100% { box-shadow: 0 0 0 0 rgba(13, 110, 253, 0); }
}
</style>
@endsection