@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active">My Profile</li>
        </ol>
    </nav>

    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="bg-primary rounded-circle p-4 d-inline-flex">
                            <i class="bi bi-person display-4 text-white"></i>
                        </div>
                    </div>
                    <h5>{{ auth()->user()->name }}</h5>
                    <p class="text-muted mb-2">{{ auth()->user()->email }}</p>
                    <span class="badge bg-{{ 
                        auth()->user()->isAdmin() ? 'danger' : 
                        (auth()->user()->isHRD() ? 'primary' : 'success') 
                    }}">
                        {{ ucfirst(auth()->user()->role) }}
                    </span>
                    
                    @if(auth()->user()->isHRD())
                        <div class="mt-3">
                            <p class="mb-1"><strong>Company:</strong></p>
                            <p class="text-muted">{{ auth()->user()->company_name ?? '-' }}</p>
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Navigation -->
            <div class="card shadow-sm mt-3">
                <div class="card-body">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="#profile-info">
                                <i class="bi bi-person me-2"></i> Profile Info
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#change-password">
                                <i class="bi bi-key me-2"></i> Change Password
                            </a>
                        </li>
                        @if(auth()->user()->isApplicant())
                        <li class="nav-item">
                            <a class="nav-link" href="#resume">
                                <i class="bi bi-file-earmark-text me-2"></i> My Resume
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9">
            <!-- Profile Info -->
            <div class="card shadow-sm mb-4" id="profile-info">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-person me-2"></i> Profile Information</h5>
                </div>
                <div class="card-body">
                    <!-- PERBAIKAN: Form action route('profile.update') -->
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="{{ old('name', auth()->user()->name) }}" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="{{ old('email', auth()->user()->email) }}" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone" 
                                       value="{{ old('phone', auth()->user()->phone) }}">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="address" class="form-label">Address</label>
                                <input type="text" class="form-control" id="address" name="address" 
                                       value="{{ old('address', auth()->user()->address) }}">
                            </div>
                        </div>
                        
                        @if(auth()->user()->isHRD())
                        <div class="mb-3">
                            <label for="company_name" class="form-label">Company Name</label>
                            <input type="text" class="form-control" id="company_name" name="company_name" 
                                   value="{{ old('company_name', auth()->user()->company_name) }}">
                        </div>
                        
                        <div class="mb-3">
                            <label for="company_description" class="form-label">Company Description</label>
                            <textarea class="form-control" id="company_description" name="company_description" 
                                      rows="3">{{ old('company_description', auth()->user()->company_description ?? '') }}</textarea>
                        </div>
                        @endif
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i> Update Profile
                        </button>
                    </form>
                </div>
            </div>

            <!-- Change Password -->
            <div class="card shadow-sm mb-4" id="change-password">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-key me-2"></i> Change Password</h5>
                </div>
                <div class="card-body">
                    <!-- PERBAIKAN: Form action route('profile.update.password') -->
                    <form action="{{ route('profile.update.password') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Current Password</label>
                            <input type="password" class="form-control" id="current_password" 
                                   name="current_password" required>
                            @error('current_password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="new_password" class="form-label">New Password</label>
                                <input type="password" class="form-control" id="new_password" 
                                       name="new_password" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="new_password_confirmation" class="form-label">Confirm New Password</label>
                                <input type="password" class="form-control" id="new_password_confirmation" 
                                       name="new_password_confirmation" required>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-key me-2"></i> Change Password
                        </button>
                    </form>
                </div>
            </div>

            <!-- For Applicants: Resume Section -->
            @if(auth()->user()->isApplicant())
            <div class="card shadow-sm" id="resume">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-file-earmark-text me-2"></i> My Resume/CV</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h6>Current Resume</h6>
                        @if(auth()->user()->resume)
                            <p class="text-success">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                Resume uploaded: 
                                <a href="{{ asset('storage/' . auth()->user()->resume) }}" target="_blank" class="text-decoration-none">
                                    <i class="bi bi-download me-1"></i> View/Download
                                </a>
                            </p>
                        @else
                            <p class="text-danger">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                No resume uploaded
                            </p>
                        @endif
                    </div>
                    
                    <!-- PERBAIKAN: Form action route('profile.upload.resume') -->
                    <form action="{{ route('profile.upload.resume') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="resume_file" class="form-label">Upload New Resume/CV</label>
                            <input type="file" class="form-control" id="resume_file" 
                                   name="resume" accept=".pdf,.doc,.docx" required>
                            <div class="form-text">Accepted formats: PDF, DOC, DOCX (Max: 2MB)</div>
                        </div>
                        
                        <button type="submit" class="btn btn-info">
                            <i class="bi bi-upload me-2"></i> Upload Resume
                        </button>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- JavaScript untuk smooth scroll navigation -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Smooth scroll untuk link navigation
        document.querySelectorAll('.nav.flex-column .nav-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href').substring(1);
                const targetElement = document.getElementById(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 100,
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // Auto-scroll ke bagian yang diakses dari URL hash
        if (window.location.hash) {
            const targetId = window.location.hash.substring(1);
            const targetElement = document.getElementById(targetId);
            if (targetElement) {
                setTimeout(() => {
                    window.scrollTo({
                        top: targetElement.offsetTop - 100,
                        behavior: 'smooth'
                    });
                }, 100);
            }
        }
    });
</script>
@endsection