@extends('layouts.app')

@section('title', 'About Us')

@section('content')
<div class="container">
    <!-- Hero Section -->
    <div class="hero-section bg-primary text-white py-5 mb-5 rounded-3">
        <div class="container">
            <div class="text-center">
                <h1 class="display-4 fw-bold mb-3">About Jobs In</h1>
                <p class="lead mb-4">Connecting talent with opportunities since 2024</p>
            </div>
        </div>
    </div>

    <!-- Mission & Vision -->
    <div class="row mb-5">
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-bullseye display-1 text-primary"></i>
                    </div>
                    <h3 class="card-title">Our Mission</h3>
                    <p class="card-text">
                        To bridge the gap between talented job seekers and companies looking for exceptional 
                        candidates by providing a seamless, efficient, and user-friendly platform.
                    </p>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-eye display-1 text-success"></i>
                    </div>
                    <h3 class="card-title">Our Vision</h3>
                    <p class="card-text">
                        To become the leading job portal in Indonesia, empowering millions to find their 
                        dream jobs while helping companies build their dream teams.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body text-center py-4">
                    <h3 class="mb-4">By The Numbers</h3>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <h2 class="text-primary">10,000+</h2>
                            <p class="text-muted">Job Listings</p>
                        </div>
                        <div class="col-md-3 mb-3">
                            <h2 class="text-success">5,000+</h2>
                            <p class="text-muted">Companies</p>
                        </div>
                        <div class="col-md-3 mb-3">
                            <h2 class="text-warning">50,000+</h2>
                            <p class="text-muted">Job Seekers</p>
                        </div>
                        <div class="col-md-3 mb-3">
                            <h2 class="text-info">15,000+</h2>
                            <p class="text-muted">Successful Placements</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Team -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="text-center mb-4">Our Team</h2>
            <div class="row justify-content-center">
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm text-center">
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <div class="bg-light rounded-circle p-3 d-inline-flex">
                                    <i class="bi bi-person display-3 text-primary"></i>
                                </div>
                            </div>
                            <h5 class="card-title">John Doe</h5>
                            <p class="text-muted">CEO & Founder</p>
                            <p class="card-text">Leading JobStreet with 10+ years of experience in HR tech.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm text-center">
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <div class="bg-light rounded-circle p-3 d-inline-flex">
                                    <i class="bi bi-person display-3 text-success"></i>
                                </div>
                            </div>
                            <h5 class="card-title">Jane Smith</h5>
                            <p class="text-muted">CTO</p>
                            <p class="card-text">Technology visionary with expertise in scalable platforms.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm text-center">
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <div class="bg-light rounded-circle p-3 d-inline-flex">
                                    <i class="bi bi-person display-3 text-warning"></i>
                                </div>
                            </div>
                            <h5 class="card-title">Robert Johnson</h5>
                            <p class="text-muted">Head of Operations</p>
                            <p class="card-text">Ensuring smooth operations and customer satisfaction.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="card bg-gradient text-white mb-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <div class="card-body text-center py-5">
            <h2 class="card-title mb-4">Ready to Join Us?</h2>
            <p class="card-text lead mb-4">Whether you're looking for a job or looking to hire, Jobs In is here for you.</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('register') }}?role=applicant" class="btn btn-light btn-lg">
                    <i class="bi bi-person-plus me-2"></i> Find a Job
                </a>
                <a href="{{ route('register') }}?role=hrd" class="btn btn-outline-light btn-lg">
                    <i class="bi bi-building me-2"></i> Hire Talent
                </a>
            </div>
        </div>
    </div>
</div>
@endsection