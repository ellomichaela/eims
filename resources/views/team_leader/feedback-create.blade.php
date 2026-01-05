@extends('team_leader.layouts.index')

@section('content-student')

<div class="pagetitle">
    <h1>Grievances</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/student-dashboard">Home</a></li>
        <li class="breadcrumb-item active">Grievances</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <section class="section dashboard">
    {{-- <div class="row"> 
      @session('success')
              <script>
                const Toast = Swal.mixin({
                  toast: true,
                  position: "top-end",
                  showConfirmButton: false,
                  timer: 4000,
                  timerProgressBar: true,
                  didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                  }
                });
                Toast.fire({
                  icon: "success",
                  title: "Message sent successfully"
                });
              </script>
            @endsession 
        <div class="col-lg-12">     
            <div class="card">
              <div class="card-body align-items-center">
                  <div class="text-center">
                      <h3 class="card-title">Let us hear from you directly!</h3> 
                  </div>
                  <div class="activity mt-5">
                    <form action="{{route('grievance-messages.store')}}" method="POST">
                      @csrf
                      <div class="row">
                          <div class="col">
                          <input type="text" class="form-control" value="  @php
                 $team = Auth::guard('team')->user();
                 $student = $team->student;
                echo $student->name
            @endphp " name="name" placeholder="Name">
                          </div>
                          <div class="col">
                          <input type="email" class="form-control" value="{{Auth::user()->email}}" name="email" placeholder="Email">
                          </div>
                      </div>
                      <div class="mt-3">
                        <input type="text" class="form-control" value="" name="subject" placeholder="Subject">
                      </div>
                      
                      <div class="row">
                          <div class="col">
                            
                              <textarea class="form-control mt-3" name="message" id="validationTextarea" placeholder="Message" required></textarea>
                          </div>
                      </div>

                      <input hidden type="text" name="status" value="0" id="">

                      <div class="text-center mt-5">
                          <button class="btn btn-primary" type="submit"> <i class="ri-mail-send-line"></i> Send Message</button>
                      </div>
                      </form>
                    
                  </div>
                  
              </div>
          </div>
        </div>
    </div> --}}

    <div class="row">
    @session('success')
        <script>
            const Toast = Swal.mixin({
                toast: true,
                position: "top-end",
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });
            Toast.fire({
                icon: "success",
                title: "Message sent successfully",
                text: "We'll get back to you soon!"
            });
        </script>
    @endsession

    <div class="col-lg-12">
        <div class="card border-0 shadow-sm">
            <!-- Card Header -->
            <div class="card-header bg-primary text-white">
                <div class="d-flex align-items-center">
                    <i class="bi bi-chat-heart-fill fs-4 me-3"></i>
                    <div>
                        <h4 class="mb-0">Contact & Grievance Form</h4>
                        <small class="opacity-75">We value your feedback and concerns</small>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <!-- Welcome Section -->
                <div class="text-center mb-4">
                    <div class="welcome-icon mb-3">
                        <i class="bi bi-megaphone-fill text-primary" style="font-size: 3rem;"></i>
                    </div>
                    <h3 class="card-title text-primary">Let us hear from you directly!</h3>
                    <p class="text-muted">Your voice matters to us. Share your thoughts and we'll respond promptly.</p>
                </div>

                <!-- Form Section -->
                <div class="activity">
                    <form action="{{ route('grievance-messages.store') }}" method="POST" id="grievanceForm" novalidate>
                        @csrf
                        
                        <!-- Name and Email Row -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" 
                                           class="form-control" 
                                           id="name" 
                                           name="name" 
                                           value="@php
                                               $team = Auth::guard('team')->user();
                                               $student = $team->student;
                                               echo trim($student->name);
                                           @endphp" 
                                           placeholder="Name"
                                           required>
                                    <label for="name">
                                        <i class="bi bi-person me-1"></i>Full Name
                                    </label>
                                    <div class="invalid-feedback">
                                        Please provide your full name.
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" 
                                           class="form-control" 
                                           id="email" 
                                           name="email" 
                                           value="{{ Auth::user()->email }}" 
                                           placeholder="Email"
                                           required>
                                    <label for="email">
                                        <i class="bi bi-envelope me-1"></i>Email Address
                                    </label>
                                    <div class="invalid-feedback">
                                        Please provide a valid email address.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Subject -->
                        <div class="mb-3">
                            <div class="form-floating">
                                <input type="text" 
                                       class="form-control" 
                                       id="subject" 
                                       name="subject" 
                                       placeholder="Subject"
                                       required>
                                <label for="subject">
                                    <i class="bi bi-bookmark me-1"></i>Subject
                                </label>
                                <div class="invalid-feedback">
                                    Please provide a subject for your message.
                                </div>
                            </div>
                        </div>

                        <!-- Message -->
                        <div class="mb-4">
                            <label for="validationTextarea" class="form-label fw-bold">
                                <i class="bi bi-chat-text me-1"></i>Your Message
                            </label>
                            <textarea class="form-control message-textarea" 
                                      name="message" 
                                      id="validationTextarea" 
                                      rows="6"
                                      placeholder="Please describe your concern, suggestion, or inquiry in detail. The more information you provide, the better we can assist you."
                                      required></textarea>
                            <div class="form-text">
                                <span id="charCount">0</span>/1000 characters
                            </div>
                            <div class="invalid-feedback">
                                Please provide your message (minimum 10 characters).
                            </div>
                        </div>

                        <!-- Hidden Status Field -->
                        <input type="hidden" name="status" value="0">

                        <!-- Submit Button -->
                        <div class="text-center">
                            <div class="submit-container">
                                <button class="btn btn-primary btn-lg submit-btn" type="submit" id="submitBtn">
                                    <i class="bi bi-send-fill me-2"></i>
                                    Send Message
                                    <span class="spinner-border spinner-border-sm ms-2" role="status" id="submitSpinner" style="display: none;">
                                        <span class="visually-hidden">Sending...</span>
                                    </span>
                                </button>
                                <div class="mt-2">
                                    <small class="text-muted">
                                        <i class="bi bi-shield-check me-1"></i>
                                        Your message will be handled confidentially
                                    </small>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Card Styling */
.card {
    border-radius: 15px;
    overflow: hidden;
}

.card-header {
    border-bottom: none;
    padding: 1.5rem;
}

/* Welcome Section */
.welcome-icon {
    opacity: 0.8;
}

/* Form Controls */
.form-floating > .form-control {
    border: 2px solid #e9ecef;
    border-radius: 8px;
    transition: all 0.3s ease;
    padding: 1rem 0.75rem;
    height: calc(3.5rem + 2px);
}

.form-floating > .form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.1);
}

.form-floating > label {
    color: #6c757d;
    font-weight: 500;
    padding: 1rem 0.75rem;
}

/* Message Textarea */
.message-textarea {
    border: 2px solid #e9ecef;
    border-radius: 8px;
    resize: vertical;
    min-height: 150px;
    transition: all 0.3s ease;
    padding: 1rem;
}

.message-textarea:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.1);
}

/* Submit Section */
.submit-container {
    max-width: 300px;
    margin: 0 auto;
}

.submit-btn {
    padding: 0.75rem 2rem;
    font-size: 1.1rem;
    border-radius: 25px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    width: 100%;
    font-weight: 600;
}

.submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 123, 255, 0.3);
}

.submit-btn:disabled {
    background-color: #6c757d;
    border-color: #6c757d;
    cursor: not-allowed;
    transform: none;
}

/* Validation Styles */
.was-validated .form-control:valid,
.form-control.is-valid {
    border-color: #28a745;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%2328a745' d='m2.3 6.73.94-.94 1.38 1.38 3.02-3.02.94.94L2.97 8.84z'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right calc(0.375em + 0.1875rem) center;
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
}

.was-validated .form-control:invalid,
.form-control.is-invalid {
    border-color: #dc3545;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath d='m5.8 4.6 1.4 1.4M7.2 4.6l-1.4 1.4'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right calc(0.375em + 0.1875rem) center;
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
}

/* Character Counter */
#charCount {
    font-weight: 600;
    color: #007bff;
}

/* Responsive */
@media (max-width: 768px) {
    .card-header {
        padding: 1rem;
    }
    
    .card-body {
        padding: 1rem;
    }
    
    .submit-btn {
        font-size: 1rem;
        padding: 0.6rem 1.5rem;
    }
}

/* Loading Animation */
@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.5; }
    100% { opacity: 1; }
}

.submit-btn:disabled {
    animation: pulse 1.5s infinite;
}

/* Focus States */
.form-control:focus,
.form-floating > .form-control:focus {
    outline: none;
}

/* Smooth Transitions */
* {
    transition: all 0.2s ease;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('grievanceForm');
    const messageTextarea = document.getElementById('validationTextarea');
    const charCount = document.getElementById('charCount');
    const submitBtn = document.getElementById('submitBtn');
    const submitSpinner = document.getElementById('submitSpinner');

    // Character counter
    messageTextarea.addEventListener('input', function() {
        const count = this.value.length;
        charCount.textContent = count;
        
        if (count > 20) {
            charCount.style.color = '#dc3545';
            this.classList.add('is-invalid');
        } else if (count > 800) {
            charCount.style.color = '#ffc107';
            this.classList.remove('is-invalid');
        } else {
            charCount.style.color = '#007bff';
            this.classList.remove('is-invalid');
        }
    });

    // Form validation and submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Add validation classes
        form.classList.add('was-validated');
        
        // Check if form is valid
        if (form.checkValidity()) {
            // Check message length
            if (messageTextarea.value.trim().length < 10) {
                messageTextarea.setCustomValidity('Message must be at least 10 characters long.');
                messageTextarea.classList.add('is-invalid');
                messageTextarea.focus();
                return;
            } else {
                messageTextarea.setCustomValidity('');
                messageTextarea.classList.remove('is-invalid');
            }
            
            // Show loading state
            submitBtn.disabled = true;
            submitSpinner.style.display = 'inline-block';
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Sending Message...';
            
            // Submit form after short delay
            setTimeout(() => {
                form.submit();
            }, 500);
        } else {
            // Scroll to first invalid field
            const firstInvalid = form.querySelector(':invalid');
            if (firstInvalid) {
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstInvalid.focus();
            }
        }
    });

    // Real-time validation
    const inputs = form.querySelectorAll('input, textarea');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.checkValidity()) {
                this.classList.add('is-valid');
                this.classList.remove('is-invalid');
            } else {
                this.classList.add('is-invalid');
                this.classList.remove('is-valid');
            }
        });

        // Remove validation classes on input
        input.addEventListener('input', function() {
            this.classList.remove('is-valid', 'is-invalid');
        });
    });

    // Auto-resize textarea
    messageTextarea.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = Math.max(150, this.scrollHeight) + 'px';
    });
});
</script>
  </section>

@endsection