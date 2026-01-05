@extends('team_leader.layouts.index')

@section('content-student')
<div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/student-dashboard">Home</a></li>
        <li class="breadcrumb-item"><a href="/attendances">Attendances</a></li>
        <li class="breadcrumb-item"><a href="/attendance-members">Attendance Records</a></li>
        <li class="breadcrumb-item active">Attendance Records for {{ $teamMember->student->name }}</li>
      </ol>
    </nav>
</div><!-- End Page Title -->

{{-- <section class="section dashboard">
    <div class="row">
        <div class="col-lg-12">     

            <div class="card">
              <div class="card-body">
                
                <h3 class="mt-3">Attendance Records for <b>{{ $teamMember->student->name }}</b></h3>
                <h5 class="text-danger">Total Fines : ₱{{ number_format($totalFines, 2) }}</h5>
                <table class="table" id="attendanceTable">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Morning Login</th>
                            <th>Morning Logout</th>
                            <th>Afternoon Login</th>
                            <th>Afternoon Logout</th>
                            <th>Fine</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                      @foreach($attendances as $attendance)
                            @php
                                $amount=$settings->fine_amount;

                                $fine = 0;
                                if (is_null($attendance->morning_login) || is_null($attendance->afternoon_login)) {
                                    $fine = $amount;
                                }
                            @endphp
                          <tr>
                              <td> <b>{{ \Carbon\Carbon::parse($attendance->date)->format('l') }}</b> -  {{ $attendance->date }}</td>
                              <td>
                                @if ($attendance->morning_login)
                                    {{ \Carbon\Carbon::parse($attendance->morning_login)->format('g:i A') }}
                                @else
                                    <span class="badge bg-danger">No attendance</span>
                                @endif
                            </td>
                            <td>
                                @if ($attendance->morning_logout)
                                    {{ \Carbon\Carbon::parse($attendance->morning_logout)->format('g:i A') }}
                                @else
                                    <span class="badge bg-danger">No attendance</span>
                                @endif
                            </td>
                            <td>
                                @if ($attendance->afternoon_login)
                                    {{ \Carbon\Carbon::parse($attendance->afternoon_login)->format('g:i A') }}
                                @else
                                    <span class="badge bg-danger">No attendance</span>
                                @endif
                            </td>
                            <td>
                                @if ($attendance->afternoon_logout)
                                    {{ \Carbon\Carbon::parse($attendance->afternoon_logout)->format('g:i A') }}
                                @else
                                    <span class="badge bg-danger">No attendance</span>
                                @endif
                            </td>
                              <td>₱{{ number_format($fine, 2) }}</td>
                              <td> 
                                  <button class="btn btn-primary edit-attendance" data-bs-toggle="modal" data-bs-target="#editAttendanceModal" 
                                          data-id="{{ $attendance->id }}"
                                          data-date="{{ $attendance->date }}"
                                          data-morning-login="{{ $attendance->morning_login }}"
                                          data-morning-logout="{{ $attendance->morning_logout }}"
                                          data-afternoon-login="{{ $attendance->afternoon_login }}"
                                          data-afternoon-logout="{{ $attendance->afternoon_logout }}">
                                      <i class="bi bi-pencil-square"></i>
                                  </button> 
                              </td>
                          </tr>
                      @endforeach
                  </tbody>
                </table>

              </div>
            </div>

          </div>
    </div>
</section>

<!-- Edit Attendance Modal -->
<div class="modal fade" id="editAttendanceModal" tabindex="-1" aria-labelledby="editAttendanceModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editAttendanceModalLabel">Edit Attendance</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="editAttendanceForm" method="POST" action="{{ route('attendance.update') }}">
          @csrf
          @method('PUT')
          <input type="hidden" name="id" id="attendance-id">
          <div class="mb-3">
            <label for="date" class="form-label">Date</label>
            <input type="text" class="form-control" id="attendance-date" name="date" readonly>
          </div>
          <div class="mb-3">
            <label for="morning_login" class="form-label">Morning Login</label>
            <input type="time" class="form-control" id="morning-login" name="morning_login">
          </div>
          <div class="mb-3">
            <label for="morning_logout" class="form-label">Morning Logout</label>
            <input type="time" class="form-control" id="morning-logout" name="morning_logout">
          </div>
          <div class="mb-3">
            <label for="afternoon_login" class="form-label">Afternoon Login</label>
            <input type="time" class="form-control" id="afternoon-login" name="afternoon_login">
          </div>
          <div class="mb-3">
            <label for="afternoon_logout" class="form-label">Afternoon Logout</label>
            <input type="time" class="form-control" id="afternoon-logout" name="afternoon_logout">
          </div>
          <div class="text-center">
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Save Changes</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Script to initialize DataTable and handle modal data -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
      const attendanceTable = document.querySelector("#attendanceTable");
      const dataTable = new simpleDatatables.DataTable(attendanceTable);

      // Handle edit button click
      const editButtons = document.querySelectorAll('.edit-attendance');
      editButtons.forEach(button => {
          button.addEventListener('click', function () {
              const id = this.getAttribute('data-id');
              const date = this.getAttribute('data-date');
              const morningLogin = this.getAttribute('data-morning-login');
              const morningLogout = this.getAttribute('data-morning-logout');
              const afternoonLogin = this.getAttribute('data-afternoon-login');
              const afternoonLogout = this.getAttribute('data-afternoon-logout');

              document.getElementById('attendance-id').value = id;
              document.getElementById('attendance-date').value = date;
              document.getElementById('morning-login').value = morningLogin;
              document.getElementById('morning-logout').value = morningLogout;
              document.getElementById('afternoon-login').value = afternoonLogin;
              document.getElementById('afternoon-logout').value = afternoonLogout;
          });
      });
  });
</script> --}}

<section class="section dashboard">
    <div class="row">
        <div class="col-lg-12">
            <!-- Member Profile Header -->
            <div class="card member-profile-card mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center">
                                <div class="member-avatar me-4">
                                    <div class="avatar-large">
                                        {{ substr($teamMember->student->name, 0, 1) }}
                                    </div>
                                </div>
                                <div>
                                    <h3 class="member-name mb-1">{{ $teamMember->student->name }}</h3>
                                    <div class="member-details">
                                        <span class="badge bg-info me-2">
                                            <i class="bi bi-mortarboard me-1"></i>Grade {{ $teamMember->student->grade_level }}
                                        </span>
                                        <span class="badge bg-secondary me-2">
                                            <i class="bi bi-person me-1"></i>{{ $teamMember->student->gender }}
                                        </span>
                                        <span class="badge bg-primary">
                                            <i class="bi bi-hash me-1"></i>ID: {{ $teamMember->student->id }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="fines-display">
                                <div class="fines-label">Total Fines</div>
                                <div class="fines-amount {{ $totalFines > 0 ? 'has-fines' : 'no-fines' }}">
                                    ₱{{ number_format($totalFines, 2) }}
                                </div>
                                @if($totalFines > 100)
                                    <div class="fines-warning">
                                        <i class="bi bi-exclamation-triangle-fill text-warning"></i>
                                        High fines amount
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Attendance Statistics -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon bg-success">
                            <i class="bi bi-calendar-check-fill"></i>
                        </div>
                        <div class="stat-content">
                            <h6 class="stat-number">{{ $attendances->count() }}</h6>
                            <span class="stat-label">Total Days</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon bg-primary">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                        <div class="stat-content">
                            <h6 class="stat-number">
                                {{ $attendances->filter(function($att) { return $att->morning_login && $att->afternoon_login; })->count() }}
                            </h6>
                            <span class="stat-label">Perfect Days</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon bg-warning">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                        </div>
                        <div class="stat-content">
                            <h6 class="stat-number">
                                {{ $attendances->filter(function($att) { return !$att->morning_login || !$att->afternoon_login; })->count() }}
                            </h6>
                            <span class="stat-label">Missed Days</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon bg-info">
                            <i class="bi bi-percent"></i>
                        </div>
                        <div class="stat-content">
                            <h6 class="stat-number">
                                {{ $attendances->count() > 0 ? round(($attendances->filter(function($att) { return $att->morning_login && $att->afternoon_login; })->count() / $attendances->count()) * 100) : 0 }}%
                            </h6>
                            <span class="stat-label">Attendance Rate</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Attendance Records Table -->
            <div class="card attendance-table-card">
                <div class="card-header bg-light">
                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-clipboard-data text-primary me-2"></i>
                                Attendance Records
                            </h5>
                            <p class="text-muted mb-0 small">Detailed attendance history and fines</p>
                        </div>
                        <div class="col-auto">
                            <div class="d-flex gap-2">
                                <button class="btn btn-outline-success btn-sm" onclick="exportAttendance()">
                                    <i class="bi bi-file-earmark-excel me-1"></i>Export
                                </button>
                                <a href="{{ url()->previous() }}" class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-arrow-left me-1"></i>Back
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Filter Controls -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input type="text" class="form-control" id="searchInput" 
                                       placeholder="Search by day...">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex gap-2">
                                <select class="form-select" id="statusFilter">
                                    <option value="">All Records</option>
                                    <option value="perfect">Perfect Attendance</option>
                                    <option value="absent">Absent</option>
                                    <option value="with-fines">With Fines</option>
                                </select>
                                <button class="btn btn-outline-secondary" onclick="clearFilters()">
                                    <i class="bi bi-x-circle"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-hover" id="attendanceTable">
                            <thead class="table-light">
                                <tr>
                                    <th class="sortable" data-sort="date">
                                        <i class="bi bi-calendar3 me-1"></i>Date
                                        <i class="bi bi-chevron-expand sort-icon"></i>
                                    </th>
                                    <th class="text-center">
                                        <i class="bi bi-sunrise me-1"></i>Morning Login
                                    </th>
                                    <th class="text-center">
                                        <i class="bi bi-sun me-1"></i>Morning Logout
                                    </th>
                                    <th class="text-center">
                                        <i class="bi bi-sun-fill me-1"></i>Afternoon Login
                                    </th>
                                    <th class="text-center">
                                        <i class="bi bi-sunset me-1"></i>Afternoon Logout
                                    </th>
                                    <th class="text-center sortable" data-sort="fine">
                                        <i class="bi bi-currency-peso me-1"></i>Fine
                                        <i class="bi bi-chevron-expand sort-icon"></i>
                                    </th>
                                    <th class="text-center">
                                        <i class="bi bi-gear me-1"></i>Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody id="tableBody">
                                @foreach($attendances as $index => $attendance)
                                    @php
                                        $amount = $settings->fine_amount;
                                        $fine = 0;
                                        if (is_null($attendance->morning_login) || is_null($attendance->afternoon_login)) {
                                            $fine = $amount;
                                        }
                                        
                                        $attendanceStatus = 'perfect';
                                        if (is_null($attendance->morning_login) && is_null($attendance->afternoon_login)) {
                                            $attendanceStatus = 'absent';
                                        }
                                    @endphp
                                    <tr class="attendance-row fade-in" 
                                        style="animation-delay: {{ $index * 0.05 }}s"
                                        data-date="{{ $attendance->date }}"
                                        data-status="{{ $attendanceStatus }}"
                                        data-fine="{{ $fine }}"
                                        data-day="{{ \Carbon\Carbon::parse($attendance->date)->format('l') }}">
                                        
                                        <td class="date-cell">
                                            <div class="date-display">
                                                <div class="day-name">{{ \Carbon\Carbon::parse($attendance->date)->format('l') }}</div>
                                                <div class="date-value">{{ \Carbon\Carbon::parse($attendance->date)->format('M d, Y') }}</div>
                                            </div>
                                        </td>
                                        
                                        <td class="text-center">
                                            @if ($attendance->morning_login)
                                                <span class="time-badge present">
                                                    <i class="bi bi-check-circle me-1"></i>
                                                    {{ \Carbon\Carbon::parse($attendance->morning_login)->format('g:i A') }}
                                                </span>
                                            @else
                                                <span class="time-badge absent">
                                                    <i class="bi bi-x-circle me-1"></i>
                                                    No Record
                                                </span>
                                            @endif
                                        </td>
                                        
                                        <td class="text-center">
                                            @if ($attendance->morning_logout)
                                                <span class="time-badge present">
                                                    <i class="bi bi-check-circle me-1"></i>
                                                    {{ \Carbon\Carbon::parse($attendance->morning_logout)->format('g:i A') }}
                                                </span>
                                            @else
                                                <span class="time-badge absent">
                                                    <i class="bi bi-x-circle me-1"></i>
                                                    No Record
                                                </span>
                                            @endif
                                        </td>
                                        
                                        <td class="text-center">
                                            @if ($attendance->afternoon_login)
                                                <span class="time-badge present">
                                                    <i class="bi bi-check-circle me-1"></i>
                                                    {{ \Carbon\Carbon::parse($attendance->afternoon_login)->format('g:i A') }}
                                                </span>
                                            @else
                                                <span class="time-badge absent">
                                                    <i class="bi bi-x-circle me-1"></i>
                                                    No Record
                                                </span>
                                            @endif
                                        </td>
                                        
                                        <td class="text-center">
                                            @if ($attendance->afternoon_logout)
                                                <span class="time-badge present">
                                                    <i class="bi bi-check-circle me-1"></i>
                                                    {{ \Carbon\Carbon::parse($attendance->afternoon_logout)->format('g:i A') }}
                                                </span>
                                            @else
                                                <span class="time-badge absent">
                                                    <i class="bi bi-x-circle me-1"></i>
                                                    No Record
                                                </span>
                                            @endif
                                        </td>
                                        
                                        <td class="text-center">
                                            <div class="fine-display">
                                                @if($fine > 0)
                                                    <span class="fine-badge has-fine">
                                                        <i class="bi bi-exclamation-triangle me-1"></i>
                                                        ₱{{ number_format($fine, 2) }}
                                                    </span>
                                                @else
                                                    <span class="fine-badge no-fine">
                                                        <i class="bi bi-check-circle me-1"></i>
                                                        ₱0.00
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                        
                                        <td class="text-center">
                                            <button class="btn btn-primary btn-sm edit-attendance action-btn" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editAttendanceModal" 
                                                    data-id="{{ $attendance->id }}"
                                                    data-date="{{ $attendance->date }}"
                                                    data-morning-login="{{ $attendance->morning_login }}"
                                                    data-morning-logout="{{ $attendance->morning_logout }}"
                                                    data-afternoon-login="{{ $attendance->afternoon_login }}"
                                                    data-afternoon-logout="{{ $attendance->afternoon_logout }}"
                                                    data-bs-toggle="tooltip"
                                                    title="Edit Attendance">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- No Results -->
                    <div id="noResults" class="text-center py-5" style="display: none;">
                        <div class="no-results-icon mb-3">
                            <i class="bi bi-search text-muted" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="text-muted">No records found</h5>
                        <p class="text-muted">Try adjusting your search or filter criteria</p>
                    </div>

                    <!-- Table Footer -->
                    <div class="table-footer mt-3">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <small class="text-muted">
                                    Showing <span id="showingCount">{{ $attendances->count() }}</span> of 
                                    <span id="totalCount">{{ $attendances->count() }}</span> records
                                </small>
                            </div>
                            <div class="col-md-6 text-end">
                                <small class="text-muted">
                                    Fine per absence: ₱{{ number_format($settings->fine_amount, 2) }}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Enhanced Edit Attendance Modal -->
<div class="modal fade" id="editAttendanceModal" tabindex="-1" aria-labelledby="editAttendanceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="editAttendanceModalLabel">
                    <i class="bi bi-pencil-square me-2"></i>Edit Attendance Record
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editAttendanceForm" method="POST" action="{{ route('attendance.update') }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" id="attendance-id">
                    
                    <!-- Date Display -->
                    <div class="mb-4">
                        <label for="date" class="form-label fw-bold">
                            <i class="bi bi-calendar3 me-1"></i>Date
                        </label>
                        <input type="text" class="form-control form-control-lg" id="attendance-date" name="date" readonly>
                    </div>

                    <!-- Time Inputs Grid -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="time-input-group">
                                <label for="morning_login" class="form-label fw-bold">
                                    <i class="bi bi-sunrise text-warning me-1"></i>Morning Login
                                </label>
                                <input type="time" class="form-control" id="morning-login" name="morning_login">
                                <div class="form-text">When the member arrived in the morning</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="time-input-group">
                                <label for="morning_logout" class="form-label fw-bold">
                                    <i class="bi bi-sun text-info me-1"></i>Morning Logout
                                </label>
                                <input type="time" class="form-control" id="morning-logout" name="morning_logout">
                                <div class="form-text">When the member left in the morning</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="time-input-group">
                                <label for="afternoon_login" class="form-label fw-bold">
                                    <i class="bi bi-sun-fill text-primary me-1"></i>Afternoon Login
                                </label>
                                <input type="time" class="form-control" id="afternoon-login" name="afternoon_login">
                                <div class="form-text">When the member arrived in the afternoon</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="time-input-group">
                                <label for="afternoon_logout" class="form-label fw-bold">
                                    <i class="bi bi-sunset text-danger me-1"></i>Afternoon Logout
                                </label>
                                <input type="time" class="form-control" id="afternoon-logout" name="afternoon_logout">
                                <div class="form-text">When the member left in the afternoon</div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="mt-4">
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Quick Actions:</strong>
                            <div class="mt-2">
                                <button type="button" class="btn btn-outline-success btn-sm me-2" onclick="markPerfectAttendance()">
                                    <i class="bi bi-check-all me-1"></i>Mark Perfect Day
                                </button>
                                <button type="button" class="btn btn-outline-warning btn-sm me-2" onclick="clearAllTimes()">
                                    <i class="bi bi-x-circle me-1"></i>Clear All Times
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>Cancel
                </button>
                <button type="submit" form="editAttendanceForm" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Save Changes
                </button>
            </div>
        </div>
    </div>
</div>

<style>
/* Member Profile Card */
.member-profile-card {
    border: none;
    box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
    border-radius: 15px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.member-avatar .avatar-large {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 2rem;
    box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
}

.member-name {
    color: #2c3e50;
    font-weight: 600;
    margin: 0;
}

.member-details .badge {
    font-size: 0.8rem;
    padding: 0.4rem 0.8rem;
    border-radius: 15px;
}

/* Fines Display */
.fines-display {
    text-align: center;
}

.fines-label {
    font-size: 0.9rem;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.5rem;
}

.fines-amount {
    font-size: 2rem;
    font-weight: 700;
    line-height: 1;
}

.fines-amount.has-fines {
    color: #dc3545;
}

.fines-amount.no-fines {
    color: #28a745;
}

.fines-warning {
    font-size: 0.8rem;
    color: #856404;
    margin-top: 0.25rem;
}

/* Stats Cards */
.stat-card {
    display: flex;
    align-items: center;
    padding: 1.5rem;
    background: #fff;
    border-radius: 12px;
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
    height: 100%;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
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
    margin-right: 1rem;
}

.stat-number {
    font-size: 1.8rem;
    font-weight: 700;
    color: #2c3e50;
    margin: 0;
    line-height: 1;
}

.stat-label {
    font-size: 0.85rem;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Table Styling */
.attendance-table-card {
    border: none;
    box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
    border-radius: 12px;
    overflow: hidden;
}

.table thead th {
    border-bottom: 2px solid #dee2e6;
    font-weight: 600;
    color: #495057;
    padding: 1rem 0.75rem;
    vertical-align: middle;
}

.table tbody td {
    padding: 1rem 0.75rem;
    vertical-align: middle;
    border-bottom: 1px solid #f1f3f4;
}

.table-hover tbody tr:hover {
    background-color: #f8f9fa;
    transform: scale(1.01);
    transition: all 0.2s ease;
}

/* Date Cell */
.date-cell {
    min-width: 150px;
}

.date-display .day-name {
    font-weight: 600;
    color: #2c3e50;
    font-size: 0.9rem;
}

.date-display .date-value {
    color: #6c757d;
    font-size: 0.85rem;
}

/* Time Badges */
.time-badge {
    display: inline-flex;
    align-items: center;
    padding: 0.4rem 0.8rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
    min-width: 100px;
    justify-content: center;
}

.time-badge.present {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.time-badge.absent {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f1c2c7;
}

/* Fine Badges */
.fine-badge {
    display: inline-flex;
    align-items: center;
    padding: 0.4rem 0.8rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    min-width: 80px;
    justify-content: center;
}

.fine-badge.has-fine {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f1c2c7;
}

.fine-badge.no-fine {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

/* Action Button */
.action-btn {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;
    transition: all 0.2s ease;
}

.action-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

/* Sortable Headers */
.sortable {
    cursor: pointer;
    user-select: none;
    transition: all 0.2s ease;
}

.sortable:hover {
    background-color: #e9ecef;
    color: #0d6efd;
}

.sort-icon {
    font-size: 0.8rem;
    opacity: 0.5;
    transition: all 0.2s ease;
}

.sortable:hover .sort-icon {
    opacity: 1;
}

/* Modal Enhancements */
.time-input-group {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 8px;
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
}

.time-input-group:hover {
    border-color: #007bff;
    background: #f0f8ff;
}

.time-input-group .form-control {
    border: 1px solid #ced4da;
    border-radius: 6px;
}

.time-input-group .form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.1);
}

/* Animations */
.fade-in {
    animation: fadeInUp 0.5s ease forwards;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive */
@media (max-width: 768px) {
    .member-profile-card .row {
        text-align: center;
    }
    
    .fines-display {
        margin-top: 1rem;
    }
    
    .stat-card {
        margin-bottom: 1rem;
        flex-direction: column;
        text-align: center;
    }
    
    .stat-icon {
        margin-right: 0;
        margin-bottom: 0.5rem;
    }
    
    .table-responsive {
        font-size: 0.85rem;
    }
    
    .time-badge, .fine-badge {
        min-width: auto;
        font-size: 0.75rem;
        padding: 0.3rem 0.6rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Elements
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const tableBody = document.getElementById('tableBody');
    const noResults = document.getElementById('noResults');
    const showingCount = document.getElementById('showingCount');
    
    let currentSort = { column: null, direction: 'asc' };
    
    // Filter function
    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const statusValue = statusFilter.value;
        
        const rows = tableBody.querySelectorAll('.attendance-row');
        let visibleCount = 0;
        
        rows.forEach(row => {
            const date = row.dataset.date.toLowerCase();
            const day = row.dataset.day.toLowerCase();
            const status = row.dataset.status;
            const fine = parseFloat(row.dataset.fine);
            
            let show = true;
            
            // Search filter
            if (searchTerm && !date.includes(searchTerm) && !day.includes(searchTerm)) {
                show = false;
            }
            
            // Status filter
            if (statusValue) {
                switch (statusValue) {
                    case 'perfect':
                        if (status !== 'perfect') show = false;
                        break;
                    case 'absent':
                        if (status !== 'absent') show = false;
                        break;
                    case 'with-fines':
                        if (fine === 0) show = false;
                        break;
                }
            }
            
            row.style.display = show ? '' : 'none';
            if (show) visibleCount++;
        });
        
        // Update counts
        showingCount.textContent = visibleCount;
        
        // Show/hide no results
        noResults.style.display = visibleCount === 0 ? 'block' : 'none';
        document.querySelector('.table-responsive').style.display = visibleCount === 0 ? 'none' : '';
    }
    
    // Sort function
    function sortTable(column) {
        const rows = Array.from(tableBody.querySelectorAll('.attendance-row'));
        
        if (currentSort.column === column) {
            currentSort.direction = currentSort.direction === 'asc' ? 'desc' : 'asc';
        } else {
            currentSort.column = column;
            currentSort.direction = 'asc';
        }
        
        // Update sort indicators
        document.querySelectorAll('.sortable').forEach(th => {
            th.classList.remove('asc', 'desc');
        });
        document.querySelector(`[data-sort="${column}"]`).classList.add(currentSort.direction);
        
        // Sort rows
        rows.sort((a, b) => {
            let aVal, bVal;
            
            switch (column) {
                case 'date':
                    aVal = new Date(a.dataset.date);
                    bVal = new Date(b.dataset.date);
                    break;
                case 'fine':
                    aVal = parseFloat(a.dataset.fine);
                    bVal = parseFloat(b.dataset.fine);
                    break;
            }
            
            if (currentSort.direction === 'asc') {
                return aVal > bVal ? 1 : -1;
            } else {
                return aVal < bVal ? 1 : -1;
            }
        });
        
        // Reorder DOM
        rows.forEach(row => tableBody.appendChild(row));
    }
    
    // Event listeners
    searchInput.addEventListener('input', filterTable);
    statusFilter.addEventListener('change', filterTable);
    
    // Sort event listeners
    document.querySelectorAll('.sortable').forEach(th => {
        th.addEventListener('click', function() {
            sortTable(this.dataset.sort);
        });
    });
    
    // Handle edit button click
    const editButtons = document.querySelectorAll('.edit-attendance');
    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const date = this.getAttribute('data-date');
            const morningLogin = this.getAttribute('data-morning-login');
            const morningLogout = this.getAttribute('data-morning-logout');
            const afternoonLogin = this.getAttribute('data-afternoon-login');
            const afternoonLogout = this.getAttribute('data-afternoon-logout');

            document.getElementById('attendance-id').value = id;
            document.getElementById('attendance-date').value = new Date(date).toLocaleDateString('en-US', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            
            // Convert datetime to time format for inputs
            document.getElementById('morning-login').value = morningLogin ? morningLogin.slice(11, 16) : '';
            document.getElementById('morning-logout').value = morningLogout ? morningLogout.slice(11, 16) : '';
            document.getElementById('afternoon-login').value = afternoonLogin ? afternoonLogin.slice(11, 16) : '';
            document.getElementById('afternoon-logout').value = afternoonLogout ? afternoonLogout.slice(11, 16) : '';
        });
    });
    
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});

// Global functions
function clearFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('statusFilter').value = '';
    document.getElementById('searchInput').dispatchEvent(new Event('input'));
}

function exportAttendance() {
    const table = document.getElementById('attendanceTable');
    const rows = table.querySelectorAll('tr:not([style*="display: none"])');
    
    let csv = '';
    rows.forEach(row => {
        const cols = row.querySelectorAll('td, th');
        const rowData = [];
        cols.forEach((col, index) => {
            if (index < 6) { // Exclude actions column
                rowData.push('"' + col.textContent.trim().replace(/"/g, '""') + '"');
            }
        });
        csv += rowData.join(',') + '\n';
    });
    
    const blob = new Blob([csv], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'attendance_record_{{ $teamMember->student->name }}.csv';
    a.click();
    window.URL.revokeObjectURL(url);
}

function markPerfectAttendance() {
    document.getElementById('morning-login').value = '07:00';
    document.getElementById('morning-logout').value = '12:00';
    document.getElementById('afternoon-login').value = '13:00';
    document.getElementById('afternoon-logout').value = '17:00';
}

function clearAllTimes() {
    document.getElementById('morning-login').value = '';
    document.getElementById('morning-logout').value = '';
    document.getElementById('afternoon-login').value = '';
    document.getElementById('afternoon-logout').value = '';
}
</script>

@endsection
