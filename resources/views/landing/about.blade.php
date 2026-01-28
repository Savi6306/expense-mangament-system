@extends('layouts.landing')

@section('title', 'About Us | ExpenseMaster')
@section('description', 'Learn about ExpenseMaster - the smart expense management solution for modern businesses')

@section('content')
<section class="py-5 mt-5">
    <div class="container">
        <!-- Hero Section -->
        <div class="row align-items-center mb-5">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">About ExpenseMaster</h1>
                <p class="lead text-muted mb-4">
                    We're revolutionizing expense management for businesses of all sizes. Our mission is to simplify financial workflows and empower teams with intelligent tools.
                </p>
            </div>
            <div class="col-lg-6">
                <div class="bg-primary bg-opacity-10 rounded-3 p-4">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="bg-white rounded-3 p-3 text-center shadow-sm">
                                <h3 class="text-primary mb-2">2018</h3>
                                <p class="text-muted small mb-0">Founded</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-white rounded-3 p-3 text-center shadow-sm">
                                <h3 class="text-primary mb-2">2,500+</h3>
                                <p class="text-muted small mb-0">Businesses</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-white rounded-3 p-3 text-center shadow-sm">
                                <h3 class="text-primary mb-2">50+</h3>
                                <p class="text-muted small mb-0">Countries</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-white rounded-3 p-3 text-center shadow-sm">
                                <h3 class="text-primary mb-2">98%</h3>
                                <p class="text-muted small mb-0">Satisfaction</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Our Story -->
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto">
                <h2 class="fw-bold mb-4">Our Story</h2>
                <p class="text-muted mb-3">
                    ExpenseMaster was born out of frustration with complex, outdated expense management systems. Our founders, having worked in finance and operations, experienced firsthand the challenges businesses face in managing expenses efficiently.
                </p>
                <p class="text-muted mb-3">
                    We set out to create a solution that would not only track expenses but also provide valuable insights, automate approvals, and integrate seamlessly with existing business systems. Today, ExpenseMaster serves thousands of businesses worldwide, helping them save time and reduce costs.
                </p>
            </div>
        </div>

        <!-- Mission & Vision -->
        <div class="row g-4 mb-5">
            <div class="col-lg-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex p-3 mb-4">
                            <i class="bi bi-bullseye fs-2 text-primary"></i>
                        </div>
                        <h3 class="card-title mb-3">Our Mission</h3>
                        <p class="card-text text-muted">
                            To simplify expense management for businesses worldwide by providing intuitive, powerful tools that save time, reduce errors, and provide actionable insights.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex p-3 mb-4">
                            <i class="bi bi-eye fs-2 text-success"></i>
                        </div>
                        <h3 class="card-title mb-3">Our Vision</h3>
                        <p class="card-text text-muted">
                            To become the global standard for business expense management, empowering organizations of all sizes to make smarter financial decisions through technology.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Team Section -->
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">Meet Our Leadership</h2>
            <p class="text-muted lead">The passionate team behind ExpenseMaster</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-light mx-auto mb-3" style="width: 100px; height: 100px;">
                            <i class="bi bi-person fs-1 text-primary d-flex align-items-center justify-content-center h-100"></i>
                        </div>
                        <h5 class="card-title mb-1">Sarah Johnson</h5>
                        <p class="text-muted small mb-3">CEO & Founder</p>
                        <p class="card-text text-muted small">Former CFO with 15+ years in finance technology</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-light mx-auto mb-3" style="width: 100px; height: 100px;">
                            <i class="bi bi-person fs-1 text-primary d-flex align-items-center justify-content-center h-100"></i>
                        </div>
                        <h5 class="card-title mb-1">Michael Chen</h5>
                        <p class="text-muted small mb-3">CTO</p>
                        <p class="card-text text-muted small">Software architect specializing in enterprise solutions</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-light mx-auto mb-3" style="width: 100px; height: 100px;">
                            <i class="bi bi-person fs-1 text-primary d-flex align-items-center justify-content-center h-100"></i>
                        </div>
                        <h5 class="card-title mb-1">Emily Rodriguez</h5>
                        <p class="text-muted small mb-3">Head of Product</p>
                        <p class="card-text text-muted small">Product management expert focused on user experience</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-light mx-auto mb-3" style="width: 100px; height: 100px;">
                            <i class="bi bi-person fs-1 text-primary d-flex align-items-center justify-content-center h-100"></i>
                        </div>
                        <h5 class="card-title mb-1">David Wilson</h5>
                        <p class="text-muted small mb-3">Head of Sales</p>
                        <p class="card-text text-muted small">Sales leadership with 10+ years in SaaS industry</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection