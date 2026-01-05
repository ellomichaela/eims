@extends('facilitator.layouts.index')
@section('content-facilitator')

<div class="pagetitle">
    <h1>My Account</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/facilitators">Home</a></li>
        <li class="breadcrumb-item active">My Account</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <section class="section dashboard">
    <div class="row">
        <div class="card">
            <div class="card-body">
              <h5 class="card-title">My Account</h5>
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
                    title: "User Edited successfully"
                  });
                </script>
              @endsession
              <!-- Student Form -->
              <form action="{{ route('facilitator-password.reset', Auth::user()->id) }}" method="POST" class="row g-3" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row mb-3">
                  <label for="profileImage" class="col-md-4 col-lg-3 col-form-label">Profile Image</label>
                  <div class="col-md-8 col-lg-9"> 
                    <img src="/assets/img/user.png" width="120" height="120" alt="Profile Image">
                  </div>
                </div>

                <div class="row mb-3">
                  <label for="currentPassword" class="col-md-4 col-lg-3 col-form-label">Name</label>
                  <div class="col-md-8 col-lg-9">
                    <input name="name" type="text" class="form-control" id="inputName5" value="  @php
                     $facilitator = Auth::guard('facilitator')->user();
                     $studentInfo = $facilitator->student;
                      echo $studentInfo->name @endphp" disabled>
                  </div>
                </div>

                <div class="row mb-3">
                  <label for="newPassword" class="col-md-4 col-lg-3 col-form-label">Email</label>
                  <div class="col-md-8 col-lg-9">
                    <input name="email" type="email" class="form-control" id="inputEmail5" disabled value="{{ Auth::user()->email }}">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="newPassword" class="col-md-4 col-lg-3 col-form-label">New Password</label>
                  <div class="col-md-8 col-lg-9">
                      <input name="newpassword" type="password" class="form-control" id="newPassword" required>
                  </div>
              </div>
              <div class="row mb-3">
                  <label for="renewPassword" class="col-md-4 col-lg-3 col-form-label">Re-enter New Password</label>
                  <div class="col-md-8 col-lg-9">
                      <input name="newpassword_confirmation" type="password" class="form-control" id="renewPassword" required>
                  </div>
              </div>
                <div class="text-center">
                  <button type="submit" class="btn btn-primary"> <i class="bi bi-save"></i> Save</button>
                  <button type="reset" class="btn btn-secondary"><i class="bi bi-x"></i> Reset</button>
                </div>
              </form><!-- End Multi Columns Form -->

            </div>
          </div>
    </div>
  </section>

@endsection