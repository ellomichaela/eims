@extends('layouts.index')

@section('content')

<div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
        <li class="breadcrumb-item"><a href="{{route('users.index')}}">User</a></li>
        <li class="breadcrumb-item active">Edit User</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <section class="section dashboard">
    <div class="row">
        <div class="card">
            <div class="card-body">
              <h5 class="card-title">Edit User</h5>

              <!-- Student Form -->
              <form action="{{ route('users.update', $user->id) }}" method="POST" class="row g-3" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="image">User Image</label>
                    <input type="file" name="image" id="image" class="form-control" accept="image/*">
                </div>
        
                @if(isset($user) && $user->image) <!-- Show the existing image if editing -->
                    <div class="form-group">
                        <label>Current Image</label><br>
                        <img src="{{ asset('storage/' . $user->image) }}" alt="User Image" class="img-thumbnail" style="width: 150px;">
                    </div>
                @endif

                <div class="col-md-12">
                  <label for="inputName5" class="form-label">Name</label>
                  <input type="text" value="{{ $user->name }}" name="name" class="form-control" id="inputName5" required>
                </div>
                <div class="col-md-6">
                  <label for="inputEmail5" class="form-label">Email</label>
                  <input type="email"  value="{{ $user->email }}" name="email" class="form-control" id="inputEmail5" required>
                </div>
                <div class="col-md-6">
                  <label for="inputPassword5" class="form-label">Password</label>
                  <input type="password" name="password" class="form-control" id="inputPassword5">
                </div>
                <div class="col-md-4">
                  <label for="inputState" class="form-label">Role</label>
                  <select class="form-select" id="roles" name="roles[]">
                    @foreach($roles as $id => $name)
                        <option value="{{ $id }}" {{ in_array($id, $userRoles) ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
                </div>
                <div class="text-center">
                  <button type="submit" class="btn btn-primary"> <i class="bi bi-save"></i> Submit</button>
                  <button type="reset" class="btn btn-secondary"><i class="bi bi-x"></i> Reset</button>
                </div>
              </form><!-- End Multi Columns Form -->

            </div>
          </div>
    </div>
  </section>

@endsection