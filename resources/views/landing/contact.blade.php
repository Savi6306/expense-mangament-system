@extends('layouts.landing')

@section('title', 'Contact Us | ExpenseMaster')
@section('description', 'Get in touch with our team')

@section('content')
<section class="py-5 mt-4">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Get in Touch</h1>
                <p class="lead text-muted mb-4">Have questions? We're here to help.</p>
                
                <div class="mb-4">
                    <h5><i class="bi bi-envelope me-2"></i> Email</h5>
                    <p class="text-muted">support@expensemaster.com</p>
                </div>
                
                <div class="mb-4">
                    <h5><i class="bi bi-telephone me-2"></i> Phone</h5>
                    <p class="text-muted">+1 (555) 123-4567</p>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h4 class="card-title mb-4">Send us a Message</h4>
                        
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
                        
                        <form action="{{ route('contact.submit') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Subject</label>
                                <input type="text" name="subject" class="form-control" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Message</label>
                                <textarea name="message" class="form-control" rows="4" required></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                Send Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection