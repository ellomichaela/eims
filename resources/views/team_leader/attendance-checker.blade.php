@extends('team_leader.layouts.index')

@section('content-student')
<div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/student-dashboard">Home</a></li>
        <li class="breadcrumb-item active">Attendances</li>
      </ol>
    </nav>
</div><!-- End Page Title -->
    <section class="section dashboard">
    <div class="row">
        <!-- Stats Cards Row -->
        <div class="col-xxl-6 col-md-6">
            <div class="card info-card stats-card">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="bi bi-clock text-primary me-2"></i>
                        Attendance Status
                    </h5>
                    <div class="d-flex align-items-center">
                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center" id="statusIcon">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <div class="ps-3">
                            <h6 id="attendanceStatus" class="text-danger mb-1">Loading...</h6>
                            <span class="text-muted small" id="currentTime">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Members Card -->
        <div class="col-xxl-6 col-md-6">
            <div class="card info-card customers-card">
                <div class="filter">
                    <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                        <li class="dropdown-header text-start">
                            <h6>Details</h6>
                        </li>
                        <li><a class="dropdown-item" href="/attendance-members">
                            <i class="bi bi-eye me-2"></i>View Members Details
                        </a></li>
                    </ul>
                </div>

                <div class="card-body">
                    <h5 class="card-title">
                        <i class="bi bi-people text-info me-2"></i>
                        My Members
                    </h5>
                    <div class="d-flex align-items-center">
                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                            <i class="bi bi-people"></i>
                        </div>
                        <div class="ps-3">
                            <h6 class="mb-1">{{ $totalMembers }}</h6>
                            <span class="text-muted small">Total Members</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
    </div>

    <!-- Debug Info Panel -->
    <div class="row mt-2" hidden>
        <div class="col-12">
            <div class="alert alert-warning" id="debugInfo">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <strong>🔍 Debug Info:</strong>
                        <span id="debugText">Initializing...</span>
                    </div>
                    <button class="btn btn-sm btn-outline-secondary" onclick="toggleDebug()">
                        <i class="bi bi-eye-slash" id="debugToggleIcon"></i>
                    </button>
                </div>
                <div id="debugDetails" class="mt-2 small">
                    <div><strong>Settings:</strong> <span id="settingsDebug">Loading...</span></div>
                    <div><strong>Current Time:</strong> <span id="timeDebug">Loading...</span></div>
                    <div><strong>Time Checks:</strong> <span id="checksDebug">Loading...</span></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Form Section -->
    <div class="row mt-4">
        <div class="col-lg-12">
            <div class="card attendance-form-card">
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
                            title: "Attendance added successfully"
                        });
                    </script>
                @endsession

                <!-- Card Header -->
                <div class="card-header bg-light">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="card-title mb-0">
                                <i class="bi bi-clipboard-check text-primary me-2"></i>
                                Mark Attendance
                            </h4>
                            <p class="text-muted mb-0 small">Select team members to mark as present</p>
                        </div>
                        <div class="col-auto">
                            <div class="attendance-time-info">
                                <div class="time-display" id="liveTime">
                                    <i class="bi bi-clock me-1"></i>
                                    <span id="displayTime">--:--:--</span>
                                </div>
                                <div class="status-badge" id="statusBadge">
                                    <span class="badge bg-secondary">Loading...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="card-body">
                    <!-- Attendance Schedule Info -->
                    <div class="alert alert-info d-flex align-items-start mb-4" role="alert">
                        <i class="bi bi-info-circle-fill me-2 mt-1"></i>
                        <div class="flex-grow-1">
                            <strong>Attendance Schedule:</strong>
                            <div class="row mt-2" id="scheduleDisplay">
                                <div class="col-12">
                                    <div class="text-center">
                                        <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                                        Loading schedule...
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('team-check-attendance.store') }}" method="POST" id="attendanceForm">
                        @csrf
                        
                        <!-- Member Selection -->
                        <div class="mb-4">
                            <label for="memberSelect" class="form-label fw-bold">
                                <i class="bi bi-people-fill text-primary me-1"></i>
                                Select Team Members
                                <span class="text-danger">*</span>
                            </label>
                            
                            <!-- Search Input -->
                            <div class="mb-2"hidden>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-search"></i>
                                    </span>
                                    <input type="text" class="form-control" id="memberSearch" 
                                           placeholder="Search members by name...">
                                </div>
                            </div>

                            <!-- Members List -->
                            <div class="members-container">
                                <select class="form-select" id="memberSelect" name="team_members_id[]" multiple="multiple">
                                    @foreach($teamMembers as $member)
                                        <option value="{{ $member->id }}">
                                            {{ $member->student->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Quick Actions -->
                            <div class="mt-2">
                                <button type="button" class="btn btn-outline-primary btn-sm me-2" id="selectAll">
                                    <i class="bi bi-check-all me-1"></i>Select All
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm" id="clearAll">
                                    <i class="bi bi-x-circle me-1"></i>Clear All
                                </button>
                                <span class="ms-3 text-muted small">
                                    <span id="selectedCount">0</span> of {{ count($teamMembers) }} members selected
                                </span>
                            </div>
                        </div>

                        <!-- Submit Section -->
                        <div class="text-center">
                            <div class="submit-section">
                                <button type="submit" class="btn btn-success btn-lg" id="submitButton" disabled>
                                    <i class="bi bi-check-circle-fill me-2"></i>
                                    Mark Present
                                    <span class="spinner-border spinner-border-sm ms-2" role="status" id="submitSpinner" style="display: none;">
                                        <span class="visually-hidden">Loading...</span>
                                    </span>
                                </button>
                                <div class="mt-2">
                                    <small class="text-muted" id="submitHelp">
                                        Loading attendance status...
                                    </small>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Include Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
/* Enhanced Card Styling */
.stats-card, .attendance-card {
    border-left: 4px solid #007bff;
    transition: all 0.3s ease;
}

.stats-card:hover, .attendance-card:hover, .customers-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.attendance-form-card {
    border: none;
    box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
    border-radius: 12px;
    overflow: hidden;
}

.card-header {
    border-bottom: 1px solid #e9ecef;
    padding: 1.5rem;
}

/* Time Display */
.attendance-time-info {
    text-align: right;
}

.time-display {
    font-size: 1.1rem;
    font-weight: 600;
    color: #495057;
    margin-bottom: 0.5rem;
}

.status-badge .badge {
    font-size: 0.8rem;
    padding: 0.4rem 0.8rem;
    border-radius: 20px;
}

/* Schedule Items */
.schedule-item {
    padding: 0.75rem;
    background: rgba(255, 255, 255, 0.7);
    border-radius: 8px;
    margin-bottom: 0.5rem;
    border-left: 4px solid #dee2e6;
    transition: all 0.3s ease;
}

.schedule-item.active {
    border-left-color: #28a745;
    background: rgba(40, 167, 69, 0.1);
}

/* Member Selection Styling */
.members-container {
    border: 2px dashed #dee2e6;
    border-radius: 8px;
    padding: 1rem;
    background: #f8f9fa;
    transition: all 0.3s ease;
}

.members-container:hover {
    border-color: #007bff;
    background: #f0f8ff;
}

/* Select2 Customization */
.select2-container--default .select2-selection--multiple {
    border: 1px solid #ced4da;
    border-radius: 6px;
    min-height: 120px;
    padding: 0.5rem;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice {
    background-color: #007bff;
    border: 1px solid #007bff;
    color: white;
    border-radius: 15px;
    padding: 2px 8px;
    margin: 2px;
}

/* Submit Section */
.submit-section {
    padding: 2rem;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 10px;
    border: 1px solid #dee2e6;
}

#submitButton {
    padding: 0.75rem 2rem;
    font-size: 1.1rem;
    border-radius: 25px;
    transition: all 0.3s ease;
}

#submitButton:not(:disabled):hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
}

#submitButton:disabled {
    background-color: #6c757d;
    border-color: #6c757d;
    cursor: not-allowed;
}

/* Status Indicators */
.status-open {
    color: #198754 !important;
}

.status-closed {
    color: #dc3545 !important;
}

/* Debug Panel */
#debugDetails {
    background: rgba(255, 255, 255, 0.5);
    padding: 0.5rem;
    border-radius: 4px;
    border: 1px solid #dee2e6;
}

/* Responsive */
@media (max-width: 768px) {
    .card-header .row {
        text-align: center;
    }
    
    .attendance-time-info {
        text-align: center;
        margin-top: 1rem;
    }
    
    .submit-section {
        padding: 1rem;
    }
    
    #submitButton {
        width: 100%;
    }
}
</style>

<!-- Include jQuery and Select2 JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Elements
    const attendanceStatus = document.getElementById('attendanceStatus');
    const currentTime = document.getElementById('currentTime');
    const displayTime = document.getElementById('displayTime');
    const statusBadge = document.getElementById('statusBadge');
    const statusIcon = document.getElementById('statusIcon');
    const submitButton = document.getElementById('submitButton');
    const submitHelp = document.getElementById('submitHelp');
    const selectedCount = document.getElementById('selectedCount');
    const memberSearch = document.getElementById('memberSearch');
    const selectAllBtn = document.getElementById('selectAll');
    const clearAllBtn = document.getElementById('clearAll');
    const attendanceForm = document.getElementById('attendanceForm');
    const submitSpinner = document.getElementById('submitSpinner');
    
    // Debug elements
    const debugText = document.getElementById('debugText');
    const settingsDebug = document.getElementById('settingsDebug');
    const timeDebug = document.getElementById('timeDebug');
    const checksDebug = document.getElementById('checksDebug');
    const scheduleDisplay = document.getElementById('scheduleDisplay');

    // Get attendance settings with fallback defaults
    let attendanceSettings;
    try {
        attendanceSettings = @json($formattedSettings ?? []);
        console.log('Raw settings from server:', attendanceSettings);
    } catch (e) {
        console.error('Error parsing settings:', e);
        attendanceSettings = {};
    }

    // Set default values if settings are missing
    const defaultSettings = {
        morning_login_start: '07:00',
        morning_login_end: '08:00',
        morning_logout_start: '11:30',
        morning_logout_end: '12:00',
        afternoon_login_start: '13:00',
        afternoon_login_end: '14:00',
        afternoon_logout_start: '16:30',
        afternoon_logout_end: '17:00'
    };

    // Merge with defaults
    attendanceSettings = { ...defaultSettings, ...attendanceSettings };
    
    console.log('Final settings:', attendanceSettings);
    settingsDebug.textContent = JSON.stringify(attendanceSettings);

    // Initialize Select2
    $('#memberSelect').select2({
        placeholder: "Select team members to mark present",
        allowClear: true,
        width: '100%',
        closeOnSelect: false
    });

    // Display schedule
    function displaySchedule() {
        const scheduleHTML = `
            <div class="col-md-6">
                <div class="schedule-item" id="morningSchedule">
                    <span class="badge bg-warning text-dark me-2">🌅 Morning</span>
                    <div class="small">
                        Login: ${attendanceSettings.morning_login_start} - ${attendanceSettings.morning_login_end}<br>
                        Logout: ${attendanceSettings.morning_logout_start} - ${attendanceSettings.morning_logout_end}
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="schedule-item" id="afternoonSchedule">
                    <span class="badge bg-info text-dark me-2">🌆 Afternoon</span>
                    <div class="small">
                        Login: ${attendanceSettings.afternoon_login_start} - ${attendanceSettings.afternoon_login_end}<br>
                        Logout: ${attendanceSettings.afternoon_logout_start} - ${attendanceSettings.afternoon_logout_end}
                    </div>
                </div>
            </div>
        `;
        scheduleDisplay.innerHTML = scheduleHTML;
    }

    // Simple time comparison function
    function timeToMinutes(timeStr) {
        if (!timeStr) return 0;
        const [hours, minutes] = timeStr.split(':').map(Number);
        return hours * 60 + minutes;
    }

    function isTimeInRange(currentTime, startTime, endTime) {
        const current = timeToMinutes(currentTime);
        const start = timeToMinutes(startTime);
        const end = timeToMinutes(endTime);
        
        return current >= start && current <= end;
    }

    // Check if attendance is open
    function checkAttendanceStatus(currentTimeString) {
        const timeRanges = [
            {
                name: 'Morning Login',
                start: attendanceSettings.morning_login_start,
                end: attendanceSettings.morning_login_end,
                element: 'morningSchedule'
            },
            {
                name: 'Morning Logout',
                start: attendanceSettings.morning_logout_start,
                end: attendanceSettings.morning_logout_end,
                element: 'morningSchedule'
            },
            {
                name: 'Afternoon Login',
                start: attendanceSettings.afternoon_login_start,
                end: attendanceSettings.afternoon_login_end,
                element: 'afternoonSchedule'
            },
            {
                name: 'Afternoon Logout',
                start: attendanceSettings.afternoon_logout_start,
                end: attendanceSettings.afternoon_logout_end,
                element: 'afternoonSchedule'
            }
        ];

        let isOpen = false;
        let activeRange = null;
        let debugMessages = [];

        // Reset all schedule items
        document.querySelectorAll('.schedule-item').forEach(item => {
            item.classList.remove('active');
        });

        for (let range of timeRanges) {
            const inRange = isTimeInRange(currentTimeString, range.start, range.end);
            debugMessages.push(`${range.name}: ${range.start}-${range.end} = ${inRange ? 'OPEN' : 'closed'}`);
            
            if (inRange) {
                isOpen = true;
                activeRange = range.name;
                // Highlight active schedule
                const element = document.getElementById(range.element);
                if (element) element.classList.add('active');
                break;
            }
        }

        // Update debug info
        checksDebug.textContent = debugMessages.join(' | ');
        debugText.textContent = `Status: ${isOpen ? 'OPEN' : 'CLOSED'} | Active: ${activeRange || 'None'}`;

        return { isOpen, activeRange };
    }

    // Update attendance status
    function updateAttendanceStatus() {
        const now = new Date();
        const currentTimeString = now.toTimeString().slice(0, 5); // HH:MM format
        const displayTimeString = now.toTimeString().slice(0, 8); // HH:MM:SS format

        timeDebug.textContent = currentTimeString;

        const { isOpen, activeRange } = checkAttendanceStatus(currentTimeString);

        let status = isOpen ? 'Open' : 'Closed';
        let statusClass = isOpen ? 'status-open' : 'status-closed';
        let badgeClass = isOpen ? 'bg-success' : 'bg-danger';
        let iconClass = isOpen ? 'bi-check-circle-fill' : 'bi-x-circle-fill';
        let helpText = isOpen 
            ? `Attendance is open (${activeRange}) - Select members and submit`
            : 'Attendance is currently closed - Check schedule above';

        // Update all status elements
        attendanceStatus.textContent = status;
        attendanceStatus.className = statusClass;
        currentTime.textContent = `Current Time: ${currentTimeString}`;
        displayTime.textContent = displayTimeString;
        statusBadge.innerHTML = `<span class="badge ${badgeClass}">${status}</span>`;
        statusIcon.innerHTML = `<i class="bi ${iconClass}"></i>`;
        submitHelp.textContent = helpText;

        // Update submit button
        updateSubmitButton(isOpen);
    }

    // Update submit button state
    function updateSubmitButton(isOpen = null) {
        const selected = $('#memberSelect').val();
        const count = selected ? selected.length : 0;
        
        if (isOpen === null) {
            const currentTimeString = new Date().toTimeString().slice(0, 5);
            const { isOpen: currentlyOpen } = checkAttendanceStatus(currentTimeString);
            isOpen = currentlyOpen;
        }
        
        selectedCount.textContent = count;
        
        // Update submit button text
        if (count > 0) {
            submitButton.innerHTML = `<i class="bi bi-check-circle-fill me-2"></i>Mark ${count} Member${count > 1 ? 's' : ''} Present`;
        } else {
            submitButton.innerHTML = `<i class="bi bi-check-circle-fill me-2"></i>Mark Present`;
        }

        // Enable button only if attendance is open AND members are selected
        submitButton.disabled = !isOpen || count === 0;
    }

    // Search functionality
    memberSearch.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        $('#memberSelect option').each(function() {
            const text = $(this).text().toLowerCase();
            if (text.includes(searchTerm)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
        $('#memberSelect').trigger('change.select2');
    });

    // Quick action buttons
    selectAllBtn.addEventListener('click', function() {
        $('#memberSelect option').prop('selected', true);
        $('#memberSelect').trigger('change');
    });

    clearAllBtn.addEventListener('click', function() {
        $('#memberSelect').val(null).trigger('change');
    });

    // Form submission
    attendanceForm.addEventListener('submit', function(e) {
        const selected = $('#memberSelect').val();
        const currentTimeString = new Date().toTimeString().slice(0, 5);
        const { isOpen } = checkAttendanceStatus(currentTimeString);
        
        if (!isOpen) {
            e.preventDefault();
            Swal.fire({
                title: 'Attendance Closed',
                text: 'Attendance is currently closed. Please check the schedule.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
            return;
        }
        
        if (!selected || selected.length === 0) {
            e.preventDefault();
            Swal.fire({
                title: 'No Members Selected',
                text: 'Please select at least one member to mark attendance.',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
            return;
        }

        // Show loading state
        submitSpinner.style.display = 'inline-block';
        submitButton.disabled = true;
        submitButton.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Submitting...';
    });

    // Event listeners
    $('#memberSelect').on('change', function() {
        updateSubmitButton();
    });

    // Initialize
    displaySchedule();
    updateAttendanceStatus();
    
    // Update every second
    setInterval(updateAttendanceStatus, 1000);
});

// Toggle debug panel
function toggleDebug() {
    const details = document.getElementById('debugDetails');
    const icon = document.getElementById('debugToggleIcon');
    
    if (details.style.display === 'none') {
        details.style.display = 'block';
        icon.className = 'bi bi-eye-slash';
    } else {
        details.style.display = 'none';
        icon.className = 'bi bi-eye';
    }
}
</script>
{{-- <section class="section dashboard">
    <div class="row">
        <!--  Card -->
        <div class="col-xxl-4 col-md-6">
            
        </div><!-- End  Card -->
        <!--  Card -->
        <div class="col-xxl-4 col-md-6">
            <div class="card info-card customers-card">

            <div class="filter">
                <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                <li class="dropdown-header text-start">
                    <h6>Details</h6>
                </li>

                <li><a class="dropdown-item" href="/attendance-members">View Members Detials</a></li>
                </ul>
            </div>

            <div class="card-body">
                <h5 class="card-title">My Members <span></span></h5>

                <div class="d-flex align-items-center">
                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-people"></i>
                </div>
                <div class="ps-3">
                
                    <h6>{{$totalMembers}}</h6>
                    <span class="text-muted small pt-2 ps-1">Total Members</span>

                </div>
                </div>
            </div>

            </div>
        </div><!-- End  Card -->
        <!--  Card -->
        <div class="col-xxl-4 col-md-6">
    
        </div>
    </div><!-- End  Card -->
    <div class="col-lg-12">
    <div class="card">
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
                    title: "Attendance added successfully"
                });
            </script>
        @endsession

        <div class="card-body mt-4">
            <form action="{{ route('team-check-attendance.store') }}" method="POST">
                @csrf
                <h2 class="text-center">
                    Attendance is <b><span id="attendanceStatus" class="text-danger">Closed</span></b>
                </h2>
                <p class="text-center" id="currentTime"></p>
                <div class="mb-3">
                    <label for="membersSearch" class="form-label">Team Members</label>
                    <select class="form-select" id="memberSelect" name="team_members_id[]" multiple="multiple">
                        @foreach($teamMembers as $member)
                            <option value="{{ $member->id }}">
                                {{ $member->student->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-labeled btn-success mt-3" id="submitButton" disabled>
                        <span class="btn-label"><i class="ri-checkbox-circle-fill"></i></span>Mark Present
                    </button>
                </div>
            </form>
        </div>
    </div>
    </div>
</section>
<!-- Include Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<!-- Include jQuery and Select2 JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<!-- Initialize Select2 -->
<script>
    $(document).ready(function() {
        $('#memberSelect').select2({
            placeholder: "Hold ctrl to multiple select...",
            allowClear: true
        });
    });
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const attendanceStatus = document.getElementById('attendanceStatus');
        const currentTime = document.getElementById('currentTime');
        const submitButton = document.getElementById('submitButton');

        // Actual attendance time settings
        const attendanceSettings = @json($formattedSettings);

        function isWithinTimeRange(currentTime, start, end) {
            const format = 'HH:mm';
            const current = moment(currentTime, format);
            const startTime = moment(start, format);
            const endTime = moment(end, format);

            if (startTime.isBefore(endTime)) {
                return current.isBetween(startTime, endTime, null, '[]');
            } else {
                // Handle midnight crossing
                return current.isSameOrAfter(startTime) || current.isBefore(endTime);
            }
        }

        function updateAttendanceStatus() {
            const now = moment();
            const currentTimeString = now.format('HH:mm');

            let status = 'Closed';
            let statusClass = 'text-danger';

            if (
                isWithinTimeRange(currentTimeString, attendanceSettings.morning_login_start, attendanceSettings.morning_login_end) ||
                isWithinTimeRange(currentTimeString, attendanceSettings.morning_logout_start, attendanceSettings.morning_logout_end) ||
                isWithinTimeRange(currentTimeString, attendanceSettings.afternoon_login_start, attendanceSettings.afternoon_login_end) ||
                isWithinTimeRange(currentTimeString, attendanceSettings.afternoon_logout_start, attendanceSettings.afternoon_logout_end)
            ) {
                status = 'Open';
                statusClass = 'text-success';
                submitButton.disabled = false;
            } else {
                submitButton.disabled = true;
            }

            attendanceStatus.textContent = status;
            attendanceStatus.className = statusClass;
            currentTime.textContent = `Current Time: ${currentTimeString}`;
        }

        // Update status immediately and then every minute
        updateAttendanceStatus();
        setInterval(updateAttendanceStatus, 60000);

        // Initialize Select2 for better UX
        $('#memberSelect').select2({
            placeholder: 'Select team members',
            width: '100%'
        });
    });
</script> --}}
@endsection