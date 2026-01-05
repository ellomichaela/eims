@extends('layouts.index')

@section('content')

<div class="pagetitle">
    <h1>Grievance-Committee Dashboard</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/home">Home</a></li>
        <li class="breadcrumb-item active">Dashboard</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->
 
  <section class="section dashboard">
    {{-- <div class="row">
     
      <div class="col-lg-8">
        <div class="row">

          
          <div class="col-xxl-4 col-md-6">
            <div class="card info-card sales-card">
              <div class="card-body">
                <h5 class="card-title">Feedback <span>| All Feedback</span></h5>

                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-people"></i>
                  </div>
                  <div class="ps-3">
                    <h6>{{ $feedback->count() }}</h6>
                    <span class="text-danger small fw-bold">{{ $countZeroStatus }}</span>
                    <span class="text-muted small pt-2 ps-1">New Feedback</span>
                  </div>
                </div>

              </div>

            </div>
          </div>

         

        </div>
      </div>

     

    </div> --}}

    <div class="row">
    <div class="col-lg-8">
        <div class="row">
            <!-- Enhanced Feedback Card -->
            <div class="col-xxl-4 col-md-6">
                <div class="card feedback-dashboard-card feedback-overview">
                    <div class="card-body">
                        <!-- Card Header -->
                        <div class="card-header-section mb-3">
                            <h5 class="card-title mb-1">
                                <i class="bi bi-chat-heart text-primary me-2"></i>
                                Feedback Overview
                            </h5>
                            <p class="card-subtitle text-muted mb-0">All feedback submissions</p>
                        </div>

                        <!-- Main Stats -->
                        <div class="stats-container">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="main-stat">
                                    <div class="stat-icon-container">
                                        <div class="stat-icon bg-primary">
                                            <i class="bi bi-chat-dots-fill"></i>
                                        </div>
                                    </div>
                                    <div class="stat-content">
                                        <h2 class="stat-number">{{ $feedback->count() }}</h2>
                                        <span class="stat-label">Total Feedback</span>
                                    </div>
                                </div>
                                
                                <!-- New Feedback Badge -->
                                <div class="new-feedback-badge">
                                    <div class="badge-container">
                                        <span class="badge bg-danger pulse-animation">
                                            {{ $countZeroStatus }}
                                        </span>
                                        <small class="badge-label">New</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Progress Indicator -->
                        @php
                            $totalFeedback = $feedback->count();
                            $newFeedback = $countZeroStatus;
                            $processedFeedback = $totalFeedback - $newFeedback;
                            $processedPercentage = $totalFeedback > 0 ? ($processedFeedback / $totalFeedback) * 100 : 0;
                        @endphp
                        
                        <div class="progress-section mt-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <small class="text-muted fw-medium">Processing Status</small>
                                <small class="text-primary fw-bold">{{ number_format($processedPercentage, 1) }}%</small>
                            </div>
                            <div class="progress progress-enhanced">
                                <div class="progress-bar bg-primary progress-bar-animated" 
                                     role="progressbar" 
                                     style="width: {{ $processedPercentage }}%"
                                     aria-valuenow="{{ $processedPercentage }}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                </div>
                            </div>
                            <div class="progress-details mt-2">
                                <div class="row text-center">
                                    <div class="col-6">
                                        <div class="progress-stat">
                                            <span class="progress-number text-success">{{ $processedFeedback }}</span>
                                            <small class="progress-label">Processed</small>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="progress-stat">
                                            <span class="progress-number text-danger">{{ $newFeedback }}</span>
                                            <small class="progress-label">Pending</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="quick-actions mt-3">
                            <div class="d-flex gap-2">
                                <button class="btn btn-primary btn-sm flex-fill view-all" onclick="viewAllFeedback()">
                                    <i class="bi bi-eye me-1"></i>View All
                                </button>
                                <button class="btn btn-outline-danger btn-sm flex-fill view-new-feedback" onclick="viewNewFeedback()">
                                    <i class="bi bi-bell me-1"></i>New ({{ $countZeroStatus }})
                                </button>
                            </div>
                        </div>

                        <!-- Last Updated -->
                        <div class="last-updated mt-3 pt-2 border-top">
                            <small class="text-muted">
                                <i class="bi bi-clock me-1"></i>
                                Last updated: {{ now()->format('M d, Y h:i A') }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Stats Cards -->
            <div class="col-xxl-4 col-md-6">
                <div class="card feedback-stats-card">
                    <div class="card-body">
                        <div class="stat-card-content process-feedback">
                            <div class="stat-icon bg-success">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>
                            <div class="stat-details mt-3">
                                <h4 class="stat-number">{{ $processedFeedback }}</h4>
                                <span class="stat-label">Processed Feedback</span>
                                <div class="stat-trend">
                                    <i class="bi bi-arrow-up text-success me-1"></i>
                                    <small class="text-success">Recently handled</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xxl-4 col-md-6">
                <div class="card feedback-stats-card response-rate">
                    <div class="card-body">
                        <div class="stat-card-content">
                            <div class="stat-icon bg-info">
                                <i class="bi bi-graph-up-arrow"></i>
                            </div>
                            <div class="stat-details mt-3">
                                <h4 class="stat-number">
                                    {{ $totalFeedback > 0 ? number_format(($processedFeedback / $totalFeedback) * 100, 1) : 0 }}%
                                </h4>
                                <span class="stat-label">Response Rate</span>
                                <div class="stat-trend">
                                    <i class="bi bi-speedometer2 text-info me-1"></i>
                                    <small class="text-info">Processing efficiency</small>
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
/* Main Feedback Card */
.feedback-dashboard-card {
    border: none;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.feedback-dashboard-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
}

.card-header-section {
    border-bottom: 1px solid #f1f3f4;
    padding-bottom: 0.75rem;
}

.card-title {
    color: #2c3e50;
    font-weight: 600;
    font-size: 1.1rem;
}

.card-subtitle {
    font-size: 0.85rem;
}

/* Stats Container */
.stats-container {
    padding: 0.5rem 0;
}

.main-stat {
    display: flex;
    align-items: center;
}

.stat-icon-container {
    margin-right: 1rem;
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
}

.stat-content .stat-number {
    font-size: 2.2rem;
    font-weight: 700;
    color: #2c3e50;
    line-height: 1;
    margin: 0;
}

.stat-content .stat-label {
    color: #6c757d;
    font-size: 0.9rem;
    font-weight: 500;
}

/* New Feedback Badge */
.new-feedback-badge {
    text-align: center;
}

.badge-container .badge {
    font-size: 1rem;
    padding: 0.5rem 0.8rem;
    border-radius: 20px;
    font-weight: 600;
    display: block;
    margin-bottom: 0.25rem;
}

.badge-label {
    color: #6c757d;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Pulse Animation */
.pulse-animation {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

/* Progress Section */
.progress-section {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

.progress-enhanced {
    height: 8px;
    border-radius: 4px;
    background-color: #e9ecef;
}

.progress-enhanced .progress-bar {
    border-radius: 4px;
}

.progress-stat {
    display: flex;
    flex-direction: column;
    align-items: center;
}

.progress-number {
    font-size: 1.2rem;
    font-weight: 600;
    line-height: 1;
}

.progress-label {
    color: #6c757d;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Quick Actions */
.quick-actions .btn {
    border-radius: 6px;
    font-weight: 500;
    transition: all 0.2s ease;
}

.quick-actions .btn:hover {
    transform: translateY(-1px);
}

/* Last Updated */
.last-updated {
    background: #f8f9fa;
    margin: 0 -1.5rem -1.5rem;
    padding: 0.75rem 1.5rem;
}

/* Additional Stats Cards */
.feedback-stats-card {
    border: none;
    box-shadow: 0 2px 15px rgba(0, 0, 0, 0.06);
    border-radius: 10px;
    transition: all 0.3s ease;
}

.feedback-stats-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.stat-card-content {
    display: flex;
    align-items: center;
}

.stat-card-content .stat-icon {
    width: 50px;
    height: 50px;
    margin-right: 1rem;
    font-size: 1.2rem;
}

.stat-details .stat-number {
    font-size: 1.8rem;
    font-weight: 700;
    color: #2c3e50;
    line-height: 1;
    margin: 0;
}

.stat-details .stat-label {
    color: #6c757d;
    font-size: 0.85rem;
    font-weight: 500;
    display: block;
    margin-bottom: 0.25rem;
}

.stat-trend {
    display: flex;
    align-items: center;
    margin-top: 0.25rem;
}

/* Responsive */
@media (max-width: 768px) {
    .main-stat {
        flex-direction: column;
        text-align: center;
    }
    
    .stat-icon-container {
        margin-right: 0;
        margin-bottom: 1rem;
    }
    
    .new-feedback-badge {
        margin-top: 1rem;
    }
    
    .progress-section {
        padding: 0.75rem;
    }
    
    .stat-card-content {
        flex-direction: column;
        text-align: center;
    }
    
    .stat-card-content .stat-icon {
        margin-right: 0;
        margin-bottom: 0.75rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add loading animation to buttons
    const buttons = document.querySelectorAll('.quick-actions .btn');
    buttons.forEach(button => {
        button.addEventListener('click', function() {
            const originalText = this.innerHTML;
            this.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Loading...';
            this.disabled = true;
            
            setTimeout(() => {
                this.innerHTML = originalText;
                this.disabled = false;
            }, 1000);
        });
    });
});

// Global Functions
function viewAllFeedback() {
    // Add your navigation logic here
    window.location.href = '/feedbacks';
}

function viewNewFeedback() {
    // Add your navigation logic here
    window.location.href = '/feedbacks?status=unread';
} 
</script>

 @php
    $introSteps = [
        ['intro' => 'Welcome to EIMS — Event Information Management System. Would you like me to tour you around and show you how everything works?'],
        ['element' => '.toggle-sidebar-btn', 'intro' => 'You can click this button to toggle full screen.'],
        ['element' => '.feedback-overview', 'intro' => 'This section provides a summary of all feedback received from Team Leaders.'],
        ['element' => '.process-feedback', 'intro' => 'Shows the feedback that has already been reviewed and marked as handled.Displays the most recent feedback entries that have been addressed.'],
        ['element' => '.response-rate', 'intro' => 'Indicates how quickly and consistently feedback is being responded to.'],
        ['element' => '.view-all', 'intro' => 'View all Feedback.'],
        ['element' => '.view-new-feedback', 'intro' => 'View only new Feedback'],
    ];
    $tourKey = 'tour_dashboard';
  @endphp

  </section>

@endsection