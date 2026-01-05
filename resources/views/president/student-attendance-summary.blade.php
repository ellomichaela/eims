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

<section class="section dashboard">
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
</script>

@endsection
