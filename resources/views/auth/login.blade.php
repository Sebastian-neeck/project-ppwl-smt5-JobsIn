@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="row justify-content-center align-items-center min-vh-80">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-body p-5">
                <!-- Logo -->
                <div class="text-center mb-4">
                    <div class="bg-primary rounded-circle d-inline-flex p-3 mb-3">
                        <i class="bi bi-briefcase-fill text-white display-6"></i>
                    </div>
                    <h2 class="fw-bold mb-2">Welcome Back</h2>
                    <p class="text-muted">Sign in to your account</p>
                </div>

                <!-- Login Form -->
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    
                    <div class="mb-3">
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
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                   id="password" name="password" placeholder="Enter your password" required>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3 form-check d-flex justify-content-between">
                        <div>
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label" for="remember">Remember me</label>
                        </div>
                        <a href="#" class="text-decoration-none">Forgot password?</a>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Sign In
                    </button>

                    <!-- Demo Credentials -->
                    <div class="alert alert-info">
                        <small class="d-block mb-1"><strong>Demo Credentials:</strong></small>
                        <small class="d-block mb-1">Admin: admin@jobstreet.com / password123</small>
                        <small class="d-block mb-1">HRD: hrd@example.com / password123</small>
                        <small class="d-block">Applicant: john@example.com / password123</small>
                    </div>
                </form>
                
                <!-- Register Link -->
                <div class="text-center mt-4">
                    <p class="text-muted">Don't have an account? 
                        <a href="{{ route('register') }}" class="text-decoration-none fw-bold">Create Account</a>
                    </p>
                </div>

                <!-- Divider -->
                <div class="position-relative my-4">
                    <hr>
                    <div class="position-absolute top-50 start-50 translate-middle bg-white px-3 text-muted">
                        OR
                    </div>
                </div>

                <!-- Social Login -->
                <div class="text-center">
                    <p class="text-muted mb-3">Sign in with</p>
                    <div class="d-flex justify-content-center gap-3">
                        <button type="button" class="btn btn-outline-primary rounded-circle p-3">
                            <i class="bi bi-google"></i>
                        </button>
                        <button type="button" class="btn btn-outline-primary rounded-circle p-3">
                            <i class="bi bi-facebook"></i>
                        </button>
                        <button type="button" class="btn btn-outline-primary rounded-circle p-3">
                            <i class="bi bi-linkedin"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.min-vh-80 {
    min-height: 80vh;
}
</style>
@endsection