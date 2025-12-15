@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-7">
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-body p-5">
                <!-- Header -->
                <div class="text-center mb-5">
                    <div class="bg-primary rounded-circle d-inline-flex p-3 mb-3">
                        <i class="bi bi-person-plus-fill text-white display-6"></i>
                    </div>
                    <h2 class="fw-bold mb-2">Create Account</h2>
                    <p class="text-muted">Join Jobs In to find your dream job or hire great talent</p>
                </div>

                <!-- Role Selection -->
                <div class="row mb-4">
                    <div class="col-12">
                        <label class="form-label fw-bold">I want to join as:</label>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <input type="radio" class="btn-check" name="role" id="role-applicant" 
                                       value="applicant" autocomplete="off" checked onclick="toggleCompanyField()">
                                <label class="btn btn-outline-primary w-100 py-3" for="role-applicant">
                                    <i class="bi bi-person-badge display-6 d-block mb-2"></i>
                                    <strong>Job Seeker</strong>
                                    <small class="d-block text-muted">Find your dream job</small>
                                </label>
                            </div>
                            <div class="col-md-6 mb-3">
                                <input type="radio" class="btn-check" name="role" id="role-hrd" 
                                       value="hrd" autocomplete="off" onclick="toggleCompanyField()">
                                <label class="btn btn-outline-success w-100 py-3" for="role-hrd">
                                    <i class="bi bi-building display-6 d-block mb-2"></i>
                                    <strong>Employer/HRD</strong>
                                    <small class="d-block text-muted">Hire great talent</small>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Registration Form -->
                <form method="POST" action="{{ route('register') }}" id="registerForm">
                    @csrf
                    
                    <input type="hidden" name="role" id="selectedRole" value="applicant">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-person"></i>
                                </span>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name') }}" 
                                       placeholder="Enter your full name" required>
                            </div>
                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-envelope"></i>
                                </span>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email') }}" 
                                       placeholder="Enter your email" required>
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <!-- Company Field (hidden by default) -->
                    <div class="mb-3" id="companyField" style="display: none;">
                        <label for="company_name" class="form-label">Company Name</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-building"></i>
                            </span>
                            <input type="text" class="form-control @error('company_name') is-invalid @enderror" 
                                   id="company_name" name="company_name" value="{{ old('company_name') }}" 
                                   placeholder="Enter your company name">
                        </div>
                        @error('company_name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-lock"></i>
                                </span>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                       id="password" name="password" placeholder="Create password" required>
                            </div>
                            <div class="form-text">Minimum 8 characters</div>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-lock-fill"></i>
                                </span>
                                <input type="password" class="form-control" 
                                       id="password_confirmation" name="password_confirmation" 
                                       placeholder="Confirm password" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-telephone"></i>
                                </span>
                                <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" name="phone" value="{{ old('phone') }}" 
                                       placeholder="081234567890" required>
                            </div>
                            @error('phone')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="address" class="form-label">City</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-geo-alt"></i>
                                </span>
                                <input type="text" class="form-control @error('address') is-invalid @enderror" 
                                       id="address" name="address" value="{{ old('address') }}" 
                                       placeholder="Enter your city" required>
                            </div>
                            @error('address')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input @error('terms') is-invalid @enderror" 
                               id="terms" name="terms" required>
                        <label class="form-check-label" for="terms">
                            I agree to the <a href="#" class="text-decoration-none">Terms & Conditions</a> and 
                            <a href="#" class="text-decoration-none">Privacy Policy</a>
                        </label>
                        @error('terms')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">
                        <i class="bi bi-person-plus me-2"></i> Create Account
                    </button>
                </form>
                
                <!-- Login Link -->
                <div class="text-center mt-4">
                    <p class="text-muted">Already have an account? 
                        <a href="{{ route('login') }}" class="text-decoration-none fw-bold">Sign In</a>
                    </p>
                </div>

                <!-- Benefits -->
                <div class="row mt-5">
                    <div class="col-md-6 mb-3">
                        <div class="card border-0 bg-light">
                            <div class="card-body text-center">
                                <i class="bi bi-search-heart display-4 text-primary mb-3"></i>
                                <h5>For Job Seekers</h5>
                                <ul class="list-unstyled text-start">
                                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Find your dream job</li>
                                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Easy application process</li>
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Track your applications</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card border-0 bg-light">
                            <div class="card-body text-center">
                                <i class="bi bi-people display-4 text-success mb-3"></i>
                                <h5>For Employers</h5>
                                <ul class="list-unstyled text-start">
                                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Post jobs for free</li>
                                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Find qualified candidates</li>
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Manage applications easily</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function toggleCompanyField() {
    const applicantRadio = document.getElementById('role-applicant');
    const companyField = document.getElementById('companyField');
    const companyInput = document.getElementById('company_name');
    const selectedRole = document.getElementById('selectedRole');
    
    if (document.getElementById('role-hrd').checked) {
        companyField.style.display = 'block';
        companyInput.required = true;
        selectedRole.value = 'hrd';
    } else {
        companyField.style.display = 'none';
        companyInput.required = false;
        selectedRole.value = 'applicant';
    }
}

// Set role based on URL parameter
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const roleParam = urlParams.get('role');
    
    if (roleParam === 'hrd') {
        document.getElementById('role-hrd').checked = true;
        toggleCompanyField();
    }
});

// Update selected role when radio changes
document.querySelectorAll('input[name="role"]').forEach(radio => {
    radio.addEventListener('change', function() {
        document.getElementById('selectedRole').value = this.value;
    });
});
</script>
@endsection