@extends('layouts.index')

@section('content')
<div class="pagetitle">
    <h1>Students</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/home">Home</a></li>
        <li class="breadcrumb-item active">Students</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <section class="section dashboard">
    <div class="row">
        <div class="col-lg-12">     

            <div class="card">
              <div class="card-body">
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
                      title: "Student Created successfully"
                    });
                  </script>
                @endsession 
               
                @session('success-edit')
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
                    title: "Student Edited successfully"
                  });
                </script>
              @endsession


                  <script>
                  function deleteAlert(ev) {
                    ev.preventDefault();
                    var urlToRedirect = ev.currentTarget.getAttribute('href');  
                    console.log(urlToRedirect); 
                    swal({
                        title: "Are you sure to Delete this post",
                        text: "You will not be able to revert this!",
                        icon: "warning",
                        buttons: true,
                        dangerMode: true,
                    })
                    .then((willCancel) => {
                      
                        if (willCancel) {
                          swal({
                            title: "Deleted!",
                            text: "Your data has been deleted.",
                            icon: "success",
                          })
                            window.location.href = urlToRedirect;
                        }  
                    });
                }
              </script>

                <script>
                  document.addEventListener('DOMContentLoaded', function() {
                      document.querySelectorAll('.import-students-link').forEach(function(link) {
                          link.addEventListener('click', function(event) {
                              event.preventDefault();
                              $('#importStudentsModal').modal('show');
                          });
                      });
                  });
                </script>

                <script>
                  document.addEventListener('DOMContentLoaded', function() {
                      document.querySelectorAll('.add-students-link').forEach(function(link) {
                          link.addEventListener('click', function(event) {
                              event.preventDefault();
                              $('#addStudentsModal').modal('show');
                          });
                      });
                  });
                </script>

                <script>
                  document.addEventListener('DOMContentLoaded', function() {
                      document.querySelectorAll('.edit-students-link').forEach(function(link) {
                          link.addEventListener('click', function(event) {
                              event.preventDefault();
                              $('#editStudentsModal').modal('show');
                          });
                      });
                  });
                </script>

              <!-- Import Student Modal -->
              <div class="modal fade" id="importStudentsModal" tabindex="-1" aria-labelledby="importStudentsModalLabel" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content">
                          <!-- Modal Header -->
                          <div class="modal-header bg-primary text-white">
                              <h5 class="modal-title" id="importStudentsModalLabel">
                                  <i class="bi bi-upload me-2"></i>Import Students (CSV)
                              </h5>
                              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          
                          <form action="{{ route('students.import') }}" method="POST" enctype="multipart/form-data">
                              @csrf
                              <!-- Modal Body -->
                              <div class="modal-body p-4">
                                  <div class="mb-4">
                                      <label for="csvFileInput" class="form-label mb-3">Select CSV File</label>
                                      <input type="file" class="form-control" id="csvFileInput" name="file" accept=".csv" required>
                                      <div class="form-text mt-2">
                                          <small>Please upload a properly formatted CSV file with student data.</small>
                                      </div>
                                  </div>
                                  
                                  <!-- Sample Format Section -->
                                  <div class="alert alert-info">
                                      <h6 class="alert-heading"><i class="bi bi-info-circle-fill me-2"></i>CSV Format Requirements:</h6>
                                      <ul class="mb-0">
                                          <li>File must have .csv extension</li>
                                          <li>Include columns: name,gender,grade_level,division</li>
                                          <li>First row should contain headers</li>
                                      </ul>
                                  </div>
                              </div>
                              
                             
                               <!-- Form Actions -->
                                  <div class="text-center">
                                    <button type="submit" class="btn btn-labeled btn-primary"> <span class="btn-label"><i class="bi bi-upload"></i></span> Import CSV </button>
                                    <button type="reset" class="btn btn-labeled btn-secondary" data-bs-dismiss="modal"><span class="btn-label"> <i class="bi bi-x"></i></span> Cancel</button>
                                </div>
                          </form>
                      </div>
                  </div>
              </div>

              <!-- Add Student Modal -->
              <div class="modal fade" id="addStudentsModal" tabindex="-1" aria-labelledby="addStudentsModalLabel" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered modal-lg">
                      <div class="modal-content">
                          <!-- Modal Header -->
                          <div class="modal-header bg-primary text-white">
                              <h5 class="modal-title" id="addStudentsModalLabel">
                                  <i class="bi bi-person-plus me-2"></i>Add New Student
                              </h5>
                              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          
                          <div class="modal-body p-4">
                              <form action="{{ route('students.store') }}" method="POST" class="row g-3 needs-validation" novalidate>
                                  @csrf
                                  
                                  <!-- Name Field -->
                                  <div class="col-md-12">
                                      <div class="form-floating">
                                          <input type="text" name="name" class="form-control" id="inputName5" placeholder="Student Name" required>
                                          <label for="inputName5" class="form-label">Full Name</label>
                                          <div class="invalid-feedback">
                                              Please provide the student's name.
                                          </div>
                                      </div>
                                  </div>
                                  
                                  <!-- Division Field -->
                                  <div class="col-md-4">
                                      <div class="form-floating">
                                          <select name="division" class="form-select" id="divisionSelect" required>
                                              <option value="" selected disabled>Select Division</option>
                                              <option value="Senior High">Senior High</option>
                                              <option value="Junior High">Junior High</option>
                                          </select>
                                          <label for="divisionSelect" class="form-label">Division</label>
                                          <div class="invalid-feedback">
                                              Please select a division.
                                          </div>
                                      </div>
                                  </div>
                                  
                                  <!-- Grade Level Field -->
                                  <div class="col-md-4">
                                      <div class="form-floating">
                                          <select name="grade_level" class="form-select" id="gradeLevelSelect" required>
                                              <option value="" selected disabled>Select Grade Level</option>
                                              <option value="Grade 12">Grade 12</option>
                                              <option value="Grade 11">Grade 11</option>
                                              <option value="Grade 10">Grade 10</option>
                                              <option value="Grade 9">Grade 9</option>
                                              <option value="Grade 8">Grade 8</option>
                                              <option value="Grade 7">Grade 7</option>
                                          </select>
                                          <label for="gradeLevelSelect" class="form-label">Grade Level</label>
                                          <div class="invalid-feedback">
                                              Please select a grade level.
                                          </div>
                                      </div>
                                  </div>
                                  
                                  <!-- Gender Field -->
                                  <div class="col-md-4">
                                      <div class="form-floating">
                                          <select name="gender" class="form-select" id="genderSelect" required>
                                              <option value="" selected disabled>Select Gender</option>
                                              <option value="Male">Male</option>
                                              <option value="Female">Female</option>
                                          </select>
                                          <label for="genderSelect" class="form-label">Gender</label>
                                          <div class="invalid-feedback">
                                              Please select a gender.
                                          </div>
                                      </div>
                                  </div>
                                  
                                  <!-- Status Field -->
                                  <div class="col-md-4">
                                      <div class="form-floating">
                                          <select name="status" class="form-select" id="statusSelect" required>
                                              <option value="" selected disabled>Select Status</option>
                                              <option value="active">Active</option>
                                              <option value="inactive">Inactive</option>
                                          </select>
                                          <label for="statusSelect" class="form-label">Status</label>
                                          <div class="invalid-feedback">
                                              Please select a status.
                                          </div>
                                      </div>
                                  </div>
                                  
                                  <!-- Form Actions -->
                                  <div class="text-center">
                                    <button type="submit" class="btn btn-labeled btn-primary"> <span class="btn-label"><i class="bi-arrow-down-square"></i></span> Save </button>
                                    <button type="reset" class="btn btn-labeled btn-secondary" data-bs-dismiss="modal"><span class="btn-label"> <i class="bi bi-x"></i></span> Cancel</button>
                                </div>
                              </form>
                          </div>
                      </div>
                  </div>
              </div>

                <!-- Add this script for Bootstrap validation -->
                <script>
                  (function () {
                    'use strict'

                    // Fetch all the forms we want to apply custom Bootstrap validation styles to
                    var forms = document.querySelectorAll('.needs-validation')

                    // Loop over them and prevent submission
                    Array.prototype.slice.call(forms)
                      .forEach(function (form) {
                        form.addEventListener('submit', function (event) {
                          if (!form.checkValidity()) {
                            event.preventDefault()
                            event.stopPropagation()
                          }

                          form.classList.add('was-validated')
                        }, false)
                      })
                  })()
                </script>

               <!-- Edit Student Modal -->
              <div class="modal fade" id="editStudentsModal">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <!-- Modal Header -->
                        <div class="modal-header">
                          <h5 class="card-title">Edit students </h5>
                        </div>
                       
                    </div>
                </div>
              </div>

                @if (session('successimport'))
                <div class="alert alert-success mt-2">
                    {{ session('successimport') }}
                  </div>
                @endif 


                  @if (session('error'))
                  <div class="alert alert-danger mt-2">
                      {{ session('error') }}
                  </div>
                  @endif

                {{-- <a href="{{route('students.create')}}"> --}}
                <a href="#" class="btn btn-labeled btn-primary mt-3 add-students-link">
                  {{-- <button type="button" class="btn btn-labeled btn-primary mt-3">
                      <span class="btn-label"><i class="ri-user-add-fill"></i></span> Add Student</button> --}}
                       <span class="btn-label"><i class="ri-user-add-fill"></i></span> Add Student
                      
                </a>

                <a href="#" class="btn btn-labeled btn-warning mt-3 import-students-link">
                  <span class="btn-label"><i class="bi-arrow-down-square"></i></span> Import Students
                </a>

                <h5 class="card-title mb-0">List of Students </h5>
                <!-- Table with stripped rows -->
                <table id="myTable" class="table datatable table-hover table-striped">
                  <thead>
                    <tr>
                      <th><i class="bi bi-card-text me-1"></i>
                        <b>N</b>ame
                      </th>
                      <th><i class="bi bi-backpack"></i> Grade Level</th>
                      <th><i class="bi bi-gender-ambiguous"></i> Gender</th>
                      <th><i class="bi bi-info-circle me-1"> </i> Division</th>
                      <th><i class="bi bi-activity me-1"></i> Status</th>
                      <th><i class="bi bi-gear me-1"></i> Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($students as $student)
                    <tr>
                      <td>{{$student->name}}</td>
                      <td>{{$student->grade_level}}</td>
                      <td>{{$student->gender}}</td>
                      <td>{{$student->division}}</td>
                     <td>
                        @if ($student->status === 'active')
                            <span class="badge bg-primary">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </td>
                      <td>
                        <a  href="{{ route('students.edit',$student->id) }}" class="btn btn-warning" data-bs-toggle="tooltip" title="View Student"> <i class="bi bi-eye"></i></a>
                        <a onclick="deleteAlert(event)" href="{{ url('student_delete',$student->id) }}" class="btn btn-danger" data-bs-toggle="tooltip" title="Delete"> <i class="bi bi-trash"></i></a>
                       
                      </td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
                <!-- End Table with stripped rows -->
  
              </div>
            </div>
  
          </div>
    </div>
  </section>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    });
</script>
  <style>
    #toast {
      visibility: hidden;
      min-width: 250px;
      margin-left: -125px;
      background-color: #333;
      color: #fff;
      text-align: center;
      border-radius: 8px;
      padding: 16px;
      position: fixed;
      z-index: 1;
      right: 30px;
      bottom: 30px;
      font-size: 16px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
      transition: visibility 0s, opacity 0.5s linear;
      opacity: 0;
    }

    #toast.show {
      visibility: visible;
      opacity: 1;
    }
  </style>
<div id="toast">Reminder: Students who are <strong>not active</strong> will not be included in the distribution or team assignment.</div>

<script>
    window.onload = function() {
        var toast = document.getElementById("toast");
        toast.classList.add("show");

        // Hide after 3 seconds
        setTimeout(function(){
            toast.classList.remove("show");
        }, 15000);
    };
</script>

 @php
    $introSteps = [
        ['element' => '.add-students-link', 'intro' => 'Click this button to add a new student.'],
        ['element' => '.import-students-link', 'intro' => 'Click this button to import students from a file.'],
    ];
    $tourKey = 'tour_dashboard';
  @endphp
@endsection