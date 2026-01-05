@extends('layouts.index')

@section('content')
<style>
  select.form-select option:checked {
      background-color: #cce5ff; /* Light blue */
      color: #000; /* Optional: keep text readable */ 
  }
</style>

<div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
        <li class="breadcrumb-item"><a href="{{route('students.index')}}">Student</a></li>
        <li class="breadcrumb-item active">Student Details</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->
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
      title: "Student updated successfully"
    });
  </script>
@endsession
  <section class="section dashboard">
    <div class="row">
        <div class="card">
            <div class="card-body">
              <h5 class="card-title">Student Details</h5>
             
              <!-- Student Form -->
              <form action="{{ route('students.update', $student->id) }}" method="POST" class="row g-3">
                @csrf
                @method('PUT')
                <div class="col-md-12">
                  <label for="inputName5" class="form-label">Your Name</label>
                  <input type="text" value="{{$student->name}}" name="name" class="form-control" id="inputName5" required>
                </div>
               
                
                <div class="col-md-4">
                  <label for="inputState" class="form-label">Grade Level</label>
                  <select id="inputState" name="grade_level" class="form-select" required>
                    <option value="">--Select Grade Level--</option>
                    <option value="Grade 12" {{ $student->grade_level == 'Grade 12' ? 'selected' : '' }}>Grade 12</option>
                    <option value="Grade 11" {{ $student->grade_level == 'Grade 11' ? 'selected' : '' }}>Grade 11</option>
                    <option value="Grade 10" {{ $student->grade_level == 'Grade 10' ? 'selected' : '' }}>Grade 10</option>
                    <option value="Grade 9" {{ $student->grade_level == 'Grade 9' ? 'selected' : '' }}>Grade 9</option>
                    <option value="Grade 8" {{ $student->grade_level == 'Grade 8' ? 'selected' : '' }}>Grade 8</option>
                    <option value="Grade 7" {{ $student->grade_level == 'Grade 7' ? 'selected' : '' }}>Grade 7</option>
                  </select>
                </div>
                <div class="col-md-4">
                  <label for="inputState" class="form-label">Gender</label>
                  <select id="inputState" name="gender" class="form-select">
                    <option value="">--Select Gender--</option>
                    <option value="Male" {{ $student->gender == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ $student->gender == 'Female' ? 'selected' : '' }}>Female</option>
                  </select>
                </div>
                <div class="col-md-4">
                  <label for="inputState" class="form-label">Division</label>
                    <select id="division" name="division" class="form-select" required>
                      <option value="">--Select Division--</option>
                      <option value="Senior High" {{ $student->division == 'Senior High' ? 'selected' : '' }}>Senior High</option>
                      <option value="Junior High" {{ $student->division == 'Junior High' ? 'selected' : '' }}>Junior High</option>
                    </select>
                </div>

                <div class="col-md-4">
                  <label for="inputState" class="form-label">Status</label>
                    <select id="division" name="status" class="form-select" required>
                      <option value="">--Select Status--</option>
                      <option value="active" {{ $student->status == 'active' ? 'selected' : '' }}>active</option>
                      <option value="inactive" {{ $student->status == 'inactive' ? 'selected' : '' }}>inactive</option>
                    </select>
                </div>

                <div class="text-center">
                  <button type="submit" class="btn btn-primary"> <i class="bi bi-save"></i> Save</button>
                  <button type="reset" class="btn btn-secondary"><i class="bi bi-x"></i> Reset</button>
                </div>
              </form><!-- End Multi Columns Form -->

            </div>
          </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
      $(document).ready(function() {
          $('#cesa, #division').on('change', function() {
              var cesa = $('#cesa').val();
              var division = $('#division').val();

              $.ajax({
                  url: '/teams-filter-student',
                  type: 'GET',
                  data: {
                      cesa: cesa,
                      division: division
                  },
                  success: function(response) {
                      $('#team1').empty();
                      $('#team1').append('<option value="">--Select Team--</option>');
                      if (response.length > 0) {
                          $.each(response, function(index, team) {
                              $('#team1').append('<option value="' + team.id + '">' + team.name + ' </option>');
                            
                          });
                      } else {
                          $('#team1').append('<option value="">No teams found</option>');
                         
                      }
                  }
              });
          });
      });
  </script>
  </section>

@endsection