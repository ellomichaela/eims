@extends('layouts.index')

@section('content')

<div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
        <li class="breadcrumb-item"><a href="/feedbacks">Messages</a></li>
        <li class="breadcrumb-item active">Show Message</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <section class="section dashboard">
    {{-- <div class="row">
        <div class="card">
            <div class="card-body">
              <h5 class="card-title">Message Form</h5>

              <!-- Student Form -->
              <form action="{{ route('grievance-messages.update', $feedback->id) }}" method="POST" class="row g-3">
                @csrf
                @method('PUT')
                <div class="col-md-6">
                  <label for="inputName5" class="form-label">Name</label>
                  <input type="text" name="name" disabled value="{{$feedback->name}}" class="form-control" id="inputName5" required>
                </div>
                <div class="col-md-6">
                  <label for="inputEmail5" class="form-label">Email</label>
                  <input type="email" value="{{$feedback->email}}" name="email" disabled class="form-control" id="inputEmail5" required>
                </div>
                <div class="row">
                    <div class="col">
                        <textarea class="form-control mt-3" disabled id="validationTextarea" required>{{$feedback->message}}</textarea>
                    </div>
                </div>
               
                <div class="text-center">
                  @if($feedback->status == "1")
                  <button type="submit" class="btn btn-primary"> <i class="ri-mail-check-line"></i> Mark as unread</button>
                  <input hidden type="text" name="status" value="0" id="">
                        @endif

                        @if($feedback->status == "0")
                        <button type="submit" class="btn btn-primary"> <i class="ri-mail-check-line"></i> Mark as read</button>
                        <input hidden type="text" name="status" value="1" id="">
                        @endif

                 
                </div>
              </form><!-- End Multi Columns Form -->

            </div>
          </div>
    </div> --}}

    <div class="row">
    <div class="col-lg-12">
        <div class="card feedback-message-card">
            <!-- Card Header -->
            <div class="card-header bg-light">
                <div class="row align-items-center">
                    <div class="col">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-chat-text text-primary me-2"></i>
                            Feedback Message Details
                        </h5>
                        <p class="text-muted mb-0 small">Review and manage feedback message</p>
                    </div>
                    <div class="col-auto">
                        <div class="d-flex align-items-center gap-2">
                            <!-- Status Badge -->
                            @if($feedback->status == "1")
                                <span class="badge bg-success status-badge">
                                    <i class="bi bi-envelope-open me-1"></i>Read
                                </span>
                            @else
                                <span class="badge bg-warning status-badge pulse-animation">
                                    <i class="bi bi-envelope me-1"></i>Unread
                                </span>
                            @endif
                            
                          <a onclick="goBack()" href="javascript:void(0);" class="btn btn-outline-secondary btn-sm">
                              <i class="bi bi-arrow-left me-1"></i>Back to List
                          </a>

                          <script>
                              function goBack() {
                                  window.history.back();
                              }
                          </script>
                            
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <!-- Message Info Section -->
                <div class="message-info-section mb-4 mt-4">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="message-meta">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="sender-avatar me-3">
                                        <div class="avatar-circle {{ $feedback->status == '0' ? 'unread-avatar' : '' }}">
                                            {{ substr($feedback->name, 0, 1) }}
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="sender-name mb-0">{{ $feedback->name }}</h6>
                                        <small class="text-muted">{{ $feedback->email }}</small>
                                    </div>
                                </div>
                                <div class="message-subject">
                                    <h5 class="subject-text">{{ $feedback->subject }}</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="message-timestamp">
                                <small class="text-muted">
                                    <i class="bi bi-clock me-1"></i>
                                    {{ $feedback->created_at->format('M d, Y h:i A') }}
                                </small>
                                <br>
                                <small class="text-muted">
                                    {{ $feedback->created_at->diffForHumans() }}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Message Content -->
                <div class="message-content-section mb-4">
                    <div class="message-content-card">
                        <div class="message-content-header">
                            <h6 class="mb-0">
                                <i class="bi bi-chat-quote me-2"></i>Message Content
                            </h6>
                        </div>
                        <div class="message-content-body">
                            <div class="message-text">
                                {{ $feedback->message }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Form -->
                <form action="{{ route('grievance-messages.update', $feedback->id) }}" method="POST" id="statusForm">
                    @csrf
                    @method('PUT')
                    
                    <div class="action-section">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="action-info">
                                    <h6 class="action-title">
                                        <i class="bi bi-gear me-2"></i>Message Actions
                                    </h6>
                                    <p class="text-muted mb-0">
                                        @if($feedback->status == "1")
                                            This message has been read. You can mark it as unread if needed.
                                        @else
                                            This message is unread. Mark it as read once you've reviewed it.
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-4 text-end">
                                <div class="action-buttons">
                                    @if($feedback->status == "1")
                                        <button type="submit" class="btn btn-warning btn-lg action-btn" id="statusBtn">
                                            <i class="bi bi-envelope me-2"></i>
                                            Mark as Unread
                                            <span class="spinner-border spinner-border-sm ms-2" role="status" id="statusSpinner" style="display: none;">
                                                <span class="visually-hidden">Processing...</span>
                                            </span>
                                        </button>
                                        <input type="hidden" name="status" value="0">
                                    @else
                                        <button type="submit" class="btn btn-success btn-lg action-btn" id="statusBtn">
                                            <i class="bi bi-envelope-open me-2"></i>
                                            Mark as Read
                                            <span class="spinner-border spinner-border-sm ms-2" role="status" id="statusSpinner" style="display: none;">
                                                <span class="visually-hidden">Processing...</span>
                                            </span>
                                        </button>
                                        <input type="hidden" name="status" value="1">
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

                <!-- Additional Actions -->
                <div class="additional-actions mt-4 pt-3 border-top">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="mb-3">
                                <i class="bi bi-tools me-2"></i>Additional Actions
                            </h6>
                            <div class="d-flex gap-2 flex-wrap">
                               
                                <button class="btn btn-outline-secondary btn-sm" onclick="printFeedback()">
                                    <i class="bi bi-printer me-1"></i>Print
                                </button>
                                <button class="btn btn-outline-danger btn-sm" onclick="deleteFeedback({{ $feedback->id }})">
                                    <i class="bi bi-trash me-1"></i>Delete
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="mb-3">
                                <i class="bi bi-info-circle me-2"></i>Message Information
                            </h6>
                            <div class="info-list">
                                <div class="info-item">
                                    <small class="text-muted">Message ID:</small>
                                    <span class="fw-bold">#{{ str_pad($feedback->id, 6, '0', STR_PAD_LEFT) }}</span>
                                </div>
                                <div class="info-item">
                                    <small class="text-muted">Submitted:</small>
                                    <span>{{ $feedback->created_at->format('M d, Y h:i A') }}</span>
                                </div>
                                <div class="info-item">
                                    <small class="text-muted">Status:</small>
                                    <span class="{{ $feedback->status == '1' ? 'text-success' : 'text-warning' }}">
                                        {{ $feedback->status == '1' ? 'Read' : 'Unread' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Card Styling */
.feedback-message-card {
    border: none;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border-radius: 12px;
    overflow: hidden;
}

.card-header {
    border-bottom: 1px solid #e9ecef;
    padding: 1.5rem;
}

.card-title {
    color: #2c3e50;
    font-weight: 600;
}

/* Status Badge */
.status-badge {
    font-size: 0.9rem;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: 600;
}

.pulse-animation {
    animation: pulse 2s infinite;
}

/* Message Info Section */
.message-info-section {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 10px;
    border: 1px solid #e9ecef;
}

.sender-avatar .avatar-circle {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 1.3rem;
}

.sender-avatar .unread-avatar {
    background: linear-gradient(135deg, #ffc107, #e0a800);
    animation: pulse 2s infinite;
}

.sender-name {
    color: #2c3e50;
    font-weight: 600;
    font-size: 1.1rem;
}

.subject-text {
    color: #495057;
    font-weight: 600;
    margin-top: 0.5rem;
}

.message-timestamp {
    text-align: right;
}

/* Message Content */
.message-content-card {
    border: 1px solid #e9ecef;
    border-radius: 10px;
    overflow: hidden;
}

.message-content-header {
    background: #f8f9fa;
    padding: 1rem 1.5rem;
    border-bottom: 1px solid #e9ecef;
}

.message-content-body {
    padding: 1.5rem;
}

.message-text {
    font-size: 1rem;
    line-height: 1.6;
    color: #495057;
    white-space: pre-wrap;
    word-wrap: break-word;
}

/* Action Section */
.action-section {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 10px;
    border: 1px solid #e9ecef;
}

.action-title {
    color: #2c3e50;
    font-weight: 600;
}

.action-btn {
    font-weight: 600;
    border-radius: 25px;
    padding: 0.75rem 2rem;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.action-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

.action-btn:disabled {
    cursor: not-allowed;
    opacity: 0.7;
}

/* Additional Actions */
.additional-actions {
    background: #ffffff;
}

.additional-actions h6 {
    color: #2c3e50;
    font-weight: 600;
}

.additional-actions .btn {
    border-radius: 20px;
    font-weight: 500;
    transition: all 0.2s ease;
}

.additional-actions .btn:hover {
    transform: translateY(-1px);
}

/* Info List */
.info-list {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.25rem 0;
}

.info-item small {
    min-width: 80px;
}

/* Animations */
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

/* Loading Animation */
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Responsive */
@media (max-width: 768px) {
    .card-header .row {
        flex-direction: column;
        gap: 1rem;
    }

    .message-info-section .row {
        flex-direction: column;
        gap: 1rem;
    }

    .message-timestamp {
        text-align: left;
    }

    .action-section .row {
        flex-direction: column;
        gap: 1rem;
    }

    .action-buttons {
        text-align: left;
    }

    .action-btn {
        width: 100%;
        padding: 1rem;
    }

    .additional-actions .d-flex {
        flex-direction: column;
        gap: 0.5rem;
    }

    .additional-actions .btn {
        width: 100%;
        justify-content: center;
    }

    .info-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.25rem;
    }
}

/* Print Styles */
@media print {
    .card-header .col-auto,
    .action-section,
    .additional-actions {
        display: none !important;
    }

    .feedback-message-card {
        box-shadow: none;
        border: 1px solid #000;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusForm = document.getElementById('statusForm');
    const statusBtn = document.getElementById('statusBtn');
    const statusSpinner = document.getElementById('statusSpinner');

    // Form submission with loading state
    statusForm.addEventListener('submit', function(e) {
        // Show loading state
        statusBtn.disabled = true;
        statusSpinner.style.display = 'inline-block';
        
        const isMarkingAsRead = statusBtn.textContent.includes('Mark as Read');
        statusBtn.innerHTML = `
            <i class="bi bi-hourglass-split me-2"></i>
            ${isMarkingAsRead ? 'Marking as Read...' : 'Marking as Unread...'}
            <span class="spinner-border spinner-border-sm ms-2" role="status">
                <span class="visually-hidden">Processing...</span>
            </span>
        `;
    });
});



function printFeedback() {
    window.print();
}

function deleteFeedback(feedbackId) {
    Swal.fire({
        title: 'Delete Feedback?',
        text: 'This action cannot be undone!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-trash me-1"></i>Yes, Delete',
        cancelButtonText: '<i class="bi bi-x-circle me-1"></i>Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Add your delete logic here
            window.location.href = `/feedback/${feedbackId}/delete`;
        }
    });
}
</script>
  </section>

@endsection