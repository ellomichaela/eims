@extends('layouts.index')

@section('content')

<div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/home">Home</a></li>
        <li class="breadcrumb-item active">User</li>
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
                      title: "Cesa Created successfully"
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
                    title: "User Edited successfully"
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
                <a href="{{route('users.create')}}">
                <button type="button" class="btn btn-labeled btn-primary mt-3">
                    <span class="btn-label"><i class="ri-user-add-fill"></i></span> Add
                    User</button>
                  </a>
                <h5 class="card-title">List of Users </h5>
              
  
                <!-- Table with stripped rows -->
                <table id="myTableUser" class="table">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>
                        <b>N</b>ame
                      </th>
                      <th>Email</th>
                      <th>Role</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($users as $user)
                      <tr>
                        <td>{{$user->id}}</td>
                        <td>{{$user->name}}</td>
                        <td>{{$user->email}}</td>
                        <td>
                            @if($user->roles->first()->name == "Sport-Executive")

                            <span class="badge bg-warning">{{$user->roles->first()->name }}</span>
                            @endif 
                            @if($user->roles->first()->name == "Vice-President")
                                  
                            <span class="badge bg-primary">{{$user->roles->first()->name }}</span>
                            @endif 
                            @if($user->roles->first()->name == "President")
                                  
                            <span class="badge bg-info">{{$user->roles->first()->name }}</span>
                            @endif 
                            @if($user->roles->first()->name == "Grievance-Committee")
                                  
                            <span class="badge bg-success">{{$user->roles->first()->name }}</span>
                            @endif
                            @if($user->roles->first()->name == "Administrator")

                            <span class="badge bg-secondary">{{$user->roles->first()->name }}</span>
                            @endif 
                         
                        </td>
                        <td>
                          <a  href="{{ route('users.edit',$user->id) }}" class="btn btn-primary"> <i class="bi bi-pencil-square"></i></a>
                            <a onclick="deleteAlert(event)" href="{{ url('user_delete',$user->id) }}" class="btn btn-danger"> <i class="bi bi-trash"></i></a>
                         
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
    <script>
      document.addEventListener('DOMContentLoaded', function () {
          const myTable = document.querySelector("#myTableUser");
          const dataTable = new simpleDatatables.DataTable(myTable);
      });
  </script>
  </section>

@endsection