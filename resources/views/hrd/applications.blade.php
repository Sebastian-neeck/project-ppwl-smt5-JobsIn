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
                
            </div>

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title mb-0">Total Lamaran</h6>
                                    <h3 class="mb-0">{{ $applications->total() }}</h3>
                                </div>
                                <i class="bi bi-file-earmark-text display-6 opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title mb-0">Pending</h6>
                                    <h3 class="mb-0">{{ $applications->where('status', 'pending')->count() }}</h3>
                                </div>
                                <i class="bi bi-clock display-6 opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title mb-0">Interview</h6>
                                    <h3 class="mb-0">{{ $applications->where('status', 'interview')->count() }}</h3>
                                </div>
                                <i class="bi bi-calendar-check display-6 opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title mb-0">Accepted</h6>
                                    <h3 class="mb-0">{{ $applications->where('status', 'accepted')->count() }}</h3>
                                </div>
                                <i class="bi bi-check-circle display-6 opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Applications Table -->
            <div class="card shadow-sm">
                <div class="card-body">
                    @if($applications->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Pelamar</th>
                                        <th>Posisi</th>
                                        <th>Email</th>
                                        <th>Telepon</th>
                                        <th>Tanggal Lamar</th>
                                        <th>Status</th>
                                        <th>Tahap Interview</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($applications as $application)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-circle me-2">
                                                    {{ strtoupper(substr($application->user->name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <strong>{{ $application->user->name }}</strong><br>
                                                    <small class="text-muted">
                                                        <a href="{{ route('download.resume', $application->id) }}" target="_blank" class="text-decoration-none">
                                                            <i class="bi bi-file-earmark-pdf me-1"></i>Download CV
                                                        </a>
                                                    </small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="fw-medium">{{ $application->job->title }}</span><br>
                                            <small class="text-muted">{{ $application->job->company_name ?? $application->job->user->company_name }}</small>
                                        </td>
                                        <td>{{ $application->user->email }}</td>
                                        <td>{{ $application->user->phone ?? '-' }}</td>
                                        <td>
                                            {{ $application->created_at->format('d M Y') }}<br>
                                            <small class="text-muted">{{ $application->created_at->format('H:i') }}</small>
                                        </td>
                                        <td>
                                            <form action="{{ route('hrd.applications.update-status', $application->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <select name="status" class="form-select form-select-sm status-select" 
                                                        onchange="this.form.submit()" data-id="{{ $application->id }}">
                                                    <option value="pending" {{ $application->status == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                                                    <option value="reviewed" {{ $application->status == 'reviewed' ? 'selected' : '' }}>📋 Reviewed</option>
                                                    <option value="shortlisted" {{ $application->status == 'shortlisted' ? 'selected' : '' }}>✅ Shortlisted</option>
                                                    <option value="interview" {{ $application->status == 'interview' ? 'selected' : '' }}>👥 Interview</option>
                                                    <option value="accepted" {{ $application->status == 'accepted' ? 'selected' : '' }}>🎉 Accepted</option>
                                                    <option value="rejected" {{ $application->status == 'rejected' ? 'selected' : '' }}>❌ Rejected</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $application->interview_stage_label }}</span>
                                        </td>
                                        <td>
                                            <!-- TOMBOL LIHAT SAJA - TANPA PESAN -->
                                            <button type="button" class="btn btn-outline-primary btn-sm view-btn" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#viewModal{{ $application->id }}">
                                                <i class="bi bi-eye me-1"></i>Lihat
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div class="text-muted">
                                Menampilkan {{ $applications->firstItem() }} - {{ $applications->lastItem() }} dari {{ $applications->total() }} lamaran
                            </div>
                            <nav>
                                {{ $applications->links() }}
                            </nav>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="bi bi-file-earmark-text display-1 text-muted"></i>
                            </div>
                            <h4 class="text-muted mb-3">Belum ada lamaran masuk</h4>
                            <p class="text-muted mb-4">Pelamar belum mengirim lamaran untuk lowongan Anda.</p>
                            <a href="{{ route('hrd.jobs') }}" class="btn btn-primary">
                                <i class="bi bi-eye me-2"></i>Lihat Lowongan Saya
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ==================== MODALS DI LUAR TABLE ==================== -->
@foreach($applications as $application)
<!-- View Modal -->
<div class="modal fade" id="viewModal{{ $application->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="bi bi-person-badge me-2"></i>Detail Lamaran
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- Applicant Info -->
                <div class="row mb-4">
                    <div class="col-md-8">
                        <div class="d-flex align-items-center">
                            <div class="avatar-circle-lg me-3">
                                {{ strtoupper(substr($application->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <h4 class="mb-1">{{ $application->user->name }}</h4>
                                <p class="text-muted mb-1">
                                    <i class="bi bi-envelope me-1"></i>{{ $application->user->email }}
                                    <i class="bi bi-telephone ms-3 me-1"></i>{{ $application->user->phone ?? '-' }}
                                </p>
                                <p class="text-muted mb-0">
                                    <i class="bi bi-geo-alt me-1"></i>{{ $application->user->address ?? '-' }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 bg-light">
                            <div class="card-body text-center">
                                <h5 class="card-title">{{ $application->job->title }}</h5>
                                <p class="card-text text-muted">
                                    <i class="bi bi-building me-1"></i>
                                    {{ $application->job->user->company_name ?? 'Perusahaan' }}
                                </p>
                                <a href="{{ route('jobs.show', $application->job_id) }}" 
                                   class="btn btn-sm btn-outline-primary" target="_blank">
                                    <i class="bi bi-box-arrow-up-right me-1"></i>Lihat Lowongan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cover Letter -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">
                            <i class="bi bi-chat-left-text me-2"></i>Surat Lamaran
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="p-3 bg-light rounded">
                            {{ $application->cover_letter }}
                        </div>
                    </div>
                </div>

                <!-- Interview Progress -->
                @if($application->interview_stage !== 'applied')
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">
                            <i class="bi bi-diagram-3 me-2"></i>Progress Interview
                        </h6>
                    </div>
                    <div class="card-body">
                        <!-- Stage Progress -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between mb-3">
                                @php
                                    $stages = [
                                        'applied' => ['label' => 'Applied', 'icon' => 'bi-file-earmark-text'],
                                        'hr_interview' => ['label' => 'HR', 'icon' => 'bi-person-badge'],
                                        'technical_interview' => ['label' => 'Technical', 'icon' => 'bi-code-slash'],
                                        'user_interview' => ['label' => 'User', 'icon' => 'bi-people'],
                                        'final_interview' => ['label' => 'Final', 'icon' => 'bi-award'],
                                        'offered' => ['label' => 'Offered', 'icon' => 'bi-hand-thumbs-up']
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
                                    <div class="stage-circle {{ $data['class'] ?? '' }} mb-2">
                                        <i class="{{ $data['icon'] }}"></i>
                                    </div>
                                    <small class="d-block">{{ $data['label'] }}</small>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        
                        <!-- Current Stage Info -->
                        <div class="alert alert-info">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><i class="bi bi-info-circle me-2"></i>Tahap Saat Ini:</strong>
                                    {{ $application->interview_stage_label }}
                                    @if($application->interview_scheduled_at)
                                    <br>
                                    <strong><i class="bi bi-calendar-check me-2"></i>Jadwal Interview:</strong>
                                    {{ $application->interview_scheduled_at->format('d M Y H:i') }}
                                    @endif
                                </div>
                                <span class="badge bg-primary">Tahap {{ array_search($application->interview_stage, array_keys($stages)) + 1 }} dari {{ count($stages) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Interview Results -->
                @if($application->interview_results && is_array($application->interview_results))
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">
                            <i class="bi bi-clipboard-data me-2"></i>Hasil Interview
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tahap</th>
                                        <th>Hasil</th>
                                        <th>Skor</th>
                                        <th>Tanggal</th>
                                        <th>Catatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($application->interview_results as $stage => $result)
                                    @php
                                        $resultArray = is_array($result) ? $result : [];
                                        $resultValue = $resultArray['result'] ?? 'pending';
                                        $score = $resultArray['score'] ?? null;
                                        $date = $resultArray['evaluated_at'] ?? null;
                                        $notes = $resultArray['evaluation_notes'] ?? '-';
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="bi {{ 
                                                    $stage == 'hr_interview' ? 'bi-person-badge' : 
                                                    ($stage == 'technical_interview' ? 'bi-code-slash' : 
                                                    ($stage == 'user_interview' ? 'bi-people' : 'bi-award'))
                                                }} me-2 text-primary"></i>
                                                {{ ucfirst(str_replace('_', ' ', $stage)) }}
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $resultValue == 'passed' ? 'success' : ($resultValue == 'failed' ? 'danger' : 'warning') }}">
                                                {{ ucfirst($resultValue) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($score)
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-{{ $score >= 80 ? 'success' : ($score >= 60 ? 'warning' : 'danger') }}" 
                                                     role="progressbar" style="width: {{ $score }}%;" 
                                                     aria-valuenow="{{ $score }}" aria-valuemin="0" aria-valuemax="100">
                                                    {{ $score }}/100
                                                </div>
                                            </div>
                                            @else
                                            -
                                            @endif
                                        </td>
                                        <td>{{ $date ? date('d M Y', strtotime($date)) : '-' }}</td>
                                        <td class="small">{{ $notes }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Quick Actions -->
                <div class="row mb-4">
                    <!-- Schedule Interview -->
                    @if(in_array($application->status, ['reviewed', 'shortlisted', 'interview']) && $application->interview_stage !== 'offered')
                    <div class="col-md-6">
                        <div class="card border-primary">
                            <div class="card-header bg-primary text-white">
                                <h6 class="mb-0">
                                    <i class="bi bi-calendar-plus me-2"></i>Jadwalkan Interview
                                </h6>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('hrd.interview.schedule', $application->id) }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label">Tahap Interview</label>
                                        <select name="interview_stage" class="form-select" required>
                                            <option value="">Pilih Tahap</option>
                                            <option value="hr_interview" {{ $application->interview_stage == 'applied' ? 'selected' : '' }}>Interview HR</option>
                                            <option value="technical_interview" {{ $application->interview_stage == 'hr_interview' ? 'selected' : '' }}>Interview Teknis</option>
                                            <option value="user_interview" {{ $application->interview_stage == 'technical_interview' ? 'selected' : '' }}>Interview User</option>
                                            <option value="final_interview" {{ $application->interview_stage == 'user_interview' ? 'selected' : '' }}>Interview Final</option>
                                        </select>
                                    </div>
                                    <div class="row g-2 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Tanggal</label>
                                            <input type="date" name="scheduled_date" class="form-control" required min="{{ date('Y-m-d') }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Waktu</label>
                                            <input type="time" name="scheduled_time" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Link Meeting</label>
                                        <input type="url" name="meeting_link" class="form-control" placeholder="https://zoom.us/j/...">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Catatan untuk Kandidat</label>
                                        <textarea name="interview_notes" class="form-control" rows="2" placeholder="Persiapan yang perlu dilakukan..."></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="bi bi-calendar-check me-1"></i>Jadwalkan
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Update Result -->
                    @if($application->interview_scheduled_at && (!isset($application->interview_results[$application->interview_stage]['result']) || ($application->interview_results[$application->interview_stage]['result'] ?? 'pending') == 'pending'))
                    <div class="col-md-6">
                        <div class="card border-success">
                            <div class="card-header bg-success text-white">
                                <h6 class="mb-0">
                                    <i class="bi bi-clipboard-check me-2"></i>Update Hasil Interview
                                </h6>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('hrd.interview.update-result', $application->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="interview_stage" value="{{ $application->interview_stage }}">
                                    <div class="row g-2 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Hasil</label>
                                            <select name="result" class="form-select" required>
                                                <option value="passed">Lulus</option>
                                                <option value="failed">Tidak Lulus</option>
                                                <option value="pending">Pending</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Skor (1-100)</label>
                                            <input type="number" name="score" class="form-control" min="1" max="100">
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Catatan Evaluasi</label>
                                        <textarea name="notes" class="form-control" rows="2" placeholder="Catatan evaluasi..."></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="bi bi-check-circle me-1"></i>Simpan Hasil
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Status Update Form -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">
                            <i class="bi bi-pencil-square me-2"></i>Update Status Lamaran
                        </h6>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('hrd.applications.update-status', $application->id) }}" method="POST" class="row g-3">
                            @csrf
                            @method('PUT')
                            
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Status</label>
                                <select name="status" class="form-select" onchange="updateStageSelect(this, '{{ $application->id }}')">
                                    <option value="pending" {{ $application->status == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                                    <option value="reviewed" {{ $application->status == 'reviewed' ? 'selected' : '' }}>📋 Reviewed</option>
                                    <option value="shortlisted" {{ $application->status == 'shortlisted' ? 'selected' : '' }}>✅ Shortlisted</option>
                                    <option value="interview" {{ $application->status == 'interview' ? 'selected' : '' }}>👥 Interview</option>
                                    <option value="accepted" {{ $application->status == 'accepted' ? 'selected' : '' }}>🎉 Accepted</option>
                                    <option value="rejected" {{ $application->status == 'rejected' ? 'selected' : '' }}>❌ Rejected</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Tahap Interview</label>
                                <select name="interview_stage" class="form-select" id="stageSelect{{ $application->id }}">
                                    <option value="applied" {{ $application->interview_stage == 'applied' ? 'selected' : '' }}>📝 Applied</option>
                                    <option value="hr_interview" {{ $application->interview_stage == 'hr_interview' ? 'selected' : '' }}>👨‍💼 HR Interview</option>
                                    <option value="technical_interview" {{ $application->interview_stage == 'technical_interview' ? 'selected' : '' }}>💻 Technical Interview</option>
                                    <option value="user_interview" {{ $application->interview_stage == 'user_interview' ? 'selected' : '' }}>👥 User Interview</option>
                                    <option value="final_interview" {{ $application->interview_stage == 'final_interview' ? 'selected' : '' }}>🏁 Final Interview</option>
                                    <option value="offered" {{ $application->interview_stage == 'offered' ? 'selected' : '' }}>📨 Offered</option>
                                </select>
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label fw-bold">Catatan</label>
                                <textarea name="notes" class="form-control" rows="3" placeholder="Catatan untuk kandidat atau tim HRD...">{{ $application->notes }}</textarea>
                            </div>
                            
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted">
                                            <i class="bi bi-clock-history me-1"></i>
                                            Terakhir update: {{ $application->updated_at->format('d M Y H:i') }}
                                        </small>
                                    </div>
                                    <button type="submit" class="btn btn-primary px-4">
                                        <i class="bi bi-check-circle me-1"></i>Update Status
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach

<style>
.sidebar {
    background: #f8f9fa;
    min-height: calc(100vh - 56px);
    box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
}

.sidebar .nav-link {
    color: #333;
    padding: 0.75rem 1rem;
    border-radius: 0.375rem;
    margin: 0.125rem 0.5rem;
}

.sidebar .nav-link:hover {
    background-color: rgba(0, 0, 0, .05);
}

.sidebar .nav-link.active {
    background-color: #0d6efd;
    color: white;
}

.avatar-circle {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background-color: #0d6efd;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 14px;
}

.avatar-circle-lg {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background-color: #0d6efd;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 24px;
}

.stage-circle {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: #e9ecef;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    font-size: 1.25rem;
    color: #6c757d;
}

.stage-circle.completed {
    background: #198754;
    color: white;
}

.stage-circle.active {
    background: #0d6efd;
    color: white;
    animation: pulse 2s infinite;
    box-shadow: 0 0 0 0 rgba(13, 110, 253, 0.7);
}

.status-select {
    min-width: 120px;
    cursor: pointer;
    transition: all 0.2s;
}

.status-select:focus {
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    border-color: #86b7fe;
}

@keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(13, 110, 253, 0.7); }
    70% { box-shadow: 0 0 0 10px rgba(13, 110, 253, 0); }
    100% { box-shadow: 0 0 0 0 rgba(13, 110, 253, 0); }
}

.table-hover tbody tr:hover {
    background-color: rgba(13, 110, 253, 0.05);
}

.card {
    border: 1px solid rgba(0, 0, 0, .125);
    transition: transform 0.2s;
}

.card:hover {
    transform: translateY(-2px);
}

/* Fix modal z-index */
.modal-backdrop {
    z-index: 1040;
}

.modal {
    z-index: 1050;
}
</style>

<script>
function updateStageSelect(selectElement, appId) {
    const status = selectElement.value;
    const stageSelect = document.getElementById('stageSelect' + appId);
    
    if (status === 'interview') {
        stageSelect.value = 'hr_interview';
    } else if (status === 'accepted') {
        stageSelect.value = 'offered';
    } else if (status === 'pending' || status === 'reviewed' || status === 'shortlisted' || status === 'rejected') {
        stageSelect.value = 'applied';
    }
}

// Auto-submit status change with confirmation
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.status-select').forEach(select => {
        // Store original value
        select.dataset.originalValue = select.value;
        
        select.addEventListener('change', function() {
            if (confirm('Yakin ingin mengubah status lamaran ini?')) {
                this.form.submit();
            } else {
                this.value = this.dataset.originalValue;
            }
        });
    });
    
    // Prevent multiple modal openings
    document.querySelectorAll('.view-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            // Close any open modals first
            const openModals = document.querySelectorAll('.modal.show');
            openModals.forEach(modal => {
                bootstrap.Modal.getInstance(modal)?.hide();
            });
        });
    });
});
</script>
@endsection