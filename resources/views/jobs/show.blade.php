@extends('layouts.app')

@section('title', 'Detail Lowongan')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('jobs.index') }}">Lowongan</a></li>
            <li class="breadcrumb-item active" aria-current="page">Detail</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-lg-8">
            <!-- Job Header -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h1 class="h3 fw-bold">{{ $job->title }}</h1>
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-building text-primary me-2"></i>
                                <h5 class="mb-0">{{ $job->user->company_name ?? $job->user->name }}</h5>
                            </div>
                        </div>
                        <span class="badge bg-primary fs-6">{{ $job->type_label }}</span>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-geo-alt me-2"></i>
                                <span>{{ $job->location }}</span>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-cash me-2"></i>
                                <span>
                                    @if($job->salary_min && $job->salary_max)
                                        Rp {{ number_format($job->salary_min, 0, ',', '.') }} - 
                                        Rp {{ number_format($job->salary_max, 0, ',', '.') }}
                                    @else
                                        Gaji Negosiasi
                                    @endif
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-clock me-2"></i>
                                <span>Deadline: {{ $job->deadline->format('d F Y') }}</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="bi bi-info-circle me-2"></i>
                                <span>Status: 
                                    <span class="badge bg-{{ $job->status == 'active' ? 'success' : 'secondary' }}">
                                        {{ ucfirst($job->status) }}
                                    </span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Apply Button -->
                    @auth
                        @if(auth()->user()->isApplicant())
                            @if($hasApplied)
                                <div class="alert alert-info">
                                    <i class="bi bi-check-circle me-2"></i>
                                    Anda sudah melamar pekerjaan ini.
                                </div>
                            @elseif($job->deadline < now())
                                <button class="btn btn-secondary" disabled>
                                    <i class="bi bi-x-circle me-2"></i> Pendaftaran Telah Ditutup
                                </button>
                            @else
                                <button class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#applyModal">
                                    <i class="bi bi-send me-2"></i> Lamar Sekarang
                                </button>
                            @endif
                        @endif
                    @else
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            Silakan <a href="{{ route('login') }}" class="alert-link">login</a> atau 
                            <a href="{{ route('register') }}" class="alert-link">daftar</a> untuk melamar.
                        </div>
                    @endauth
                </div>
            </div>

            <!-- Job Description -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-file-text me-2"></i> Deskripsi Pekerjaan</h5>
                </div>
                <div class="card-body">
                    {!! nl2br(e($job->description)) !!}
                </div>
            </div>

            <!-- Requirements -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-list-check me-2"></i> Persyaratan</h5>
                </div>
                <div class="card-body">
                    {!! nl2br(e($job->requirements)) !!}
                </div>
            </div>

            <!-- Company Info -->
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-building me-2"></i> Tentang Perusahaan</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="text-center mb-3">
                                <div class="bg-primary rounded-circle p-4 d-inline-flex">
                                    <i class="bi bi-building display-4 text-white"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <h5>{{ $job->user->company_name ?? $job->user->name }}</h5>
                            <p class="text-muted">
                                <i class="bi bi-telephone me-2"></i> {{ $job->user->phone ?? '-' }}
                                <br>
                                <i class="bi bi-envelope me-2"></i> {{ $job->user->email }}
                                <br>
                                <i class="bi bi-geo-alt me-2"></i> {{ $job->user->address ?? '-' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Quick Summary -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">Ringkasan</h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <strong><i class="bi bi-briefcase me-2"></i> Posisi:</strong>
                            <div class="mt-1">{{ $job->title }}</div>
                        </li>
                        <li class="mb-3">
                            <strong><i class="bi bi-building me-2"></i> Perusahaan:</strong>
                            <div class="mt-1">{{ $job->user->company_name ?? $job->user->name }}</div>
                        </li>
                        <li class="mb-3">
                            <strong><i class="bi bi-geo-alt me-2"></i> Lokasi:</strong>
                            <div class="mt-1">{{ $job->location }}</div>
                        </li>
                        <li class="mb-3">
                            <strong><i class="bi bi-clock me-2"></i> Tipe:</strong>
                            <div class="mt-1">{{ $job->type_label }}</div>
                        </li>
                        <li class="mb-3">
                            <strong><i class="bi bi-calendar me-2"></i> Deadline:</strong>
                            <div class="mt-1">{{ $job->deadline->format('d F Y') }}</div>
                        </li>
                        <li>
                            <strong><i class="bi bi-cash me-2"></i> Gaji:</strong>
                            <div class="mt-1">
                                @if($job->salary_min && $job->salary_max)
                                    Rp {{ number_format($job->salary_min, 0, ',', '.') }} - 
                                    Rp {{ number_format($job->salary_max, 0, ',', '.') }}
                                @else
                                    Gaji Negosiasi
                                @endif
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Share Job -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">Bagikan Lowongan</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-center gap-2">
                        <button class="btn btn-outline-primary rounded-circle p-3">
                            <i class="bi bi-facebook"></i>
                        </button>
                        <button class="btn btn-outline-info rounded-circle p-3">
                            <i class="bi bi-twitter"></i>
                        </button>
                        <button class="btn btn-outline-success rounded-circle p-3">
                            <i class="bi bi-whatsapp"></i>
                        </button>
                        <button class="btn btn-outline-secondary rounded-circle p-3">
                            <i class="bi bi-link-45deg"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Similar Jobs -->
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h6 class="mb-0">Lowongan Serupa</h6>
                </div>
                <div class="card-body">
                    @php
                        $similarJobs = \App\Models\Job::where('type', $job->type)
                            ->where('id', '!=', $job->id)
                            ->where('status', 'active')
                            ->where('deadline', '>=', now())
                            ->limit(3)
                            ->get();
                    @endphp
                    
                    @if($similarJobs->count() > 0)
                        @foreach($similarJobs as $similarJob)
                            <div class="mb-3 pb-3 border-bottom">
                                <h6 class="mb-1">{{ $similarJob->title }}</h6>
                                <small class="text-muted d-block mb-1">{{ $similarJob->location }}</small>
                                <a href="{{ route('jobs.show', $similarJob->id) }}" class="btn btn-sm btn-outline-primary">
                                    Lihat Detail
                                </a>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted">Tidak ada lowongan serupa.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Apply Modal -->
@auth
    @if(auth()->user()->isApplicant() && !$hasApplied && $job->deadline >= now())
    <div class="modal fade" id="applyModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="{{ route('jobs.apply', $job->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Lamar Pekerjaan: {{ $job->title }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" value="{{ auth()->user()->name }}" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" value="{{ auth()->user()->email }}" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="cover_letter" class="form-label">Surat Lamaran *</label>
                            <textarea class="form-control" id="cover_letter" name="cover_letter" rows="5" 
                                      placeholder="Tuliskan mengapa Anda cocok untuk posisi ini..." required></textarea>
                            <div class="form-text">Minimal 50 karakter</div>
                        </div>
                        <div class="mb-3">
                            <label for="resume" class="form-label">Upload CV/Resume *</label>
                            <input type="file" class="form-control" id="resume" name="resume" accept=".pdf,.doc,.docx" required>
                            <div class="form-text">Format: PDF, DOC, DOCX (max: 2MB)</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send me-2"></i> Kirim Lamaran
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
@endauth
@endsection

@section('scripts')
<script>
    // Copy link functionality
    document.addEventListener('DOMContentLoaded', function() {
        const copyBtn = document.querySelector('.bi-link-45deg').closest('button');
        if (copyBtn) {
            copyBtn.addEventListener('click', function() {
                const url = window.location.href;
                navigator.clipboard.writeText(url).then(function() {
                    alert('Link berhasil disalin!');
                });
            });
        }
    });
</script>
@endsection