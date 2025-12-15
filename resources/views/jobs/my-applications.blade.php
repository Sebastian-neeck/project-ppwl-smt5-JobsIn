@extends('layouts.app')

@section('title', 'Lamaran Saya')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Lamaran Saya</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Lamaran Saya</h1>
        <a href="{{ route('jobs.index') }}" class="btn btn-primary">
            <i class="bi bi-search me-2"></i> Cari Lowongan Lain
        </a>
    </div>

    @if($applications->count() > 0)
        <div class="row">
            @foreach($applications as $application)
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h5 class="card-title mb-1">{{ $application->job->title }}</h5>
                                <p class="text-muted mb-2">
                                    <i class="bi bi-building me-1"></i>
                                    {{ $application->job->user->company_name ?? $application->job->user->name }}
                                </p>
                            </div>
                            <span class="badge bg-{{ 
                                $application->status == 'pending' ? 'warning' : 
                                ($application->status == 'accepted' ? 'success' : 
                                ($application->status == 'rejected' ? 'danger' : 'info')) 
                            }}">
                                {{ ucfirst($application->status) }}
                            </span>
                        </div>
                        
                        <p class="card-text">
                            <strong>Surat Lamaran:</strong><br>
                            {{ Str::limit($application->cover_letter, 150) }}
                        </p>
                        
                        <!-- Interview Process Section -->
                        @if($application->interview_stage !== 'applied')
                        <div class="mt-3 border-top pt-3">
                            <h6>Interview Process:</h6>
                            
                            <!-- Progress Bar -->
                            <div class="progress mb-2" style="height: 20px;">
                                @php
                                    $stages = ['applied', 'hr_interview', 'technical_interview', 'user_interview', 'final_interview', 'offered'];
                                    $currentIndex = array_search($application->interview_stage, $stages);
                                    $percentage = ($currentIndex / (count($stages) - 1)) * 100;
                                @endphp
                                <div class="progress-bar progress-bar-striped progress-bar-animated" 
                                     role="progressbar" 
                                     style="width: {{ $percentage }}%"
                                     aria-valuenow="{{ $percentage }}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                    Stage {{ $currentIndex + 1 }} of {{ count($stages) }}
                                </div>
                            </div>
                            
                            <!-- Current Stage -->
                            <div class="alert alert-info py-2 mb-2">
                                <i class="bi bi-info-circle me-2"></i>
                                <strong>Current Stage:</strong> {{ $application->interview_stage_label }}
                            </div>
                            
                            <!-- Interview Details -->
                            @if($application->interview_scheduled_at)
                            <div class="alert alert-warning py-2 mb-2">
                                <i class="bi bi-calendar-check me-2"></i>
                                <strong>Interview Scheduled:</strong> {{ $application->interview_scheduled_at->format('d M Y H:i') }}
                                
                                @if(isset($application->interview_results[$application->interview_stage]['meeting_link']))
                                <br>
                                <i class="bi bi-link me-2"></i>
                                <a href="{{ $application->interview_results[$application->interview_stage]['meeting_link'] }}" target="_blank" class="text-decoration-none">
                                    Join Meeting
                                </a>
                                @endif
                            </div>
                            @endif
                            
                            <!-- Interview Results -->
                            @if($application->interview_results)
                            <div class="mt-2">
                                <button class="btn btn-outline-info btn-sm w-100" type="button" data-bs-toggle="collapse" 
                                        data-bs-target="#interviewResults{{ $application->id }}">
                                    <i class="bi bi-clipboard-data me-1"></i> View Interview Results
                                </button>
                                
                                <div class="collapse mt-2" id="interviewResults{{ $application->id }}">
                                    <div class="card card-body">
                                        @foreach($application->interview_results as $stage => $result)
                                        @if(isset($result['result']))
                                        <div class="mb-2">
                                            <strong>{{ ucfirst(str_replace('_', ' ', $stage)) }}:</strong>
                                            <span class="badge bg-{{ $result['result'] == 'passed' ? 'success' : ($result['result'] == 'failed' ? 'danger' : 'warning') }}">
                                                {{ ucfirst($result['result']) }}
                                            </span>
                                            @if(isset($result['score']))
                                            <span class="ms-2">Score: {{ $result['score'] }}/100</span>
                                            @endif
                                            @if(isset($result['evaluation_notes']))
                                            <div class="mt-1 small text-muted">{{ $result['evaluation_notes'] }}</div>
                                            @endif
                                        </div>
                                        @endif
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                        @endif
                        
                        <div class="row mb-3">
                            <div class="col-6">
                                <small class="text-muted">
                                    <i class="bi bi-calendar me-1"></i>
                                    Applied: {{ $application->created_at->format('d M Y') }}
                                </small>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">
                                    <i class="bi bi-clock me-1"></i>
                                    Status Update: {{ $application->updated_at->format('d M Y') }}
                                </small>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('jobs.show', $application->job_id) }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-eye me-1"></i> Lihat Lowongan
                            </a>
                            
                            @if($application->notes)
                            <button type="button" class="btn btn-outline-info btn-sm" data-bs-toggle="modal" 
                                    data-bs-target="#notesModal{{ $application->id }}">
                                <i class="bi bi-chat-text me-1"></i> Catatan HRD
                            </button>
                            @endif
                        </div>
                    </div>
                </div>
                
                <!-- Notes Modal -->
                @if($application->notes)
                <div class="modal fade" id="notesModal{{ $application->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Catatan dari HRD</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="alert alert-info">
                                    <p class="mb-0">{{ $application->notes }}</p>
                                </div>
                                <small class="text-muted">Last updated: {{ $application->updated_at->format('d M Y H:i') }}</small>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $applications->links() }}
        </div>
    @else
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-file-earmark-text display-1 text-muted mb-4"></i>
                <h4 class="mb-3">Belum ada lamaran</h4>
                <p class="text-muted mb-4">Anda belum mengirim lamaran untuk lowongan pekerjaan.</p>
                <a href="{{ route('jobs.index') }}" class="btn btn-primary">
                    <i class="bi bi-search me-2"></i> Cari Lowongan
                </a>
            </div>
        </div>
    @endif
</div>
@endsection