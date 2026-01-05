@extends('layouts.index')

@section('content')
<div class="pagetitle">
    <h1>Venues</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
        <li class="breadcrumb-item active">Venues</li>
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
                      title: "Venue Created successfully"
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
                      title: "Venue Edited successfully"
                    });
                  </script>
                @endsession

                {{-- <!-- Create Modal -->
                <div class="modal fade" id="createVenueModal" tabindex="-1" aria-labelledby="createVenueModalLabel" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="createVenueModalLabel">Create Venue</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        <form id="createVenueForm" action="{{ route('venues.store') }}" method="POST">
                          @csrf
                          <div class="mb-3">
                            <label for="venueName" class="form-label">Venue Code</label>
                            <input type="text" class="form-control" id="venueName" name="name" required>
                          </div>
                          <div class="mb-3">
                              <label for="descriptionName" class="form-label">Description</label>
                              <input type="text" class="form-control" id="descriptionName" name="description" required>
                            </div>
                          <div class="mb-3">
                            <label for="venueStatus" class="form-label">Status</label>
                            <select class="form-select" id="venueStatus" name="status" required>
                              <option value="1">Active</option>
                              <option value="0">Inactive</option>
                            </select>
                          </div>
                          <div class="text-center">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Save</button>
                            <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x"></i> Cancel</button>
                        </div>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Edit Modal -->
                @foreach ($venues as $venue)
                  <div class="modal fade" id="editVenueModal{{ $venue->id }}" tabindex="-1" aria-labelledby="editVenueModalLabel{{ $venue->id }}" aria-hidden="true">
                    <div class="modal-dialog">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="editVenueModalLabel">Edit Venue</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <form action="{{ route('venues.update', $venue->id) }}" id="editVenueForm" method="POST">
                            @csrf
                            @method('PUT')
                          
                            <div class="mb-3">
                              <label for="editVenueName" class="form-label">Venue Name</label>
                              <input type="text" class="form-control" id="editVenueName" name="name" value="{{ $venue->name }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="editDescriptionName" class="form-label">Description</label>
                                <input type="text" class="form-control" id="editDescriptionName" name="description" value="{{ $venue->description }}" required>
                              </div>
                            <div class="mb-3">
                              <label for="editVenueStatus" class="form-label">Status</label>
                              <select class="form-select" id="editVenueStatus" name="status" required>
                                <option value="1" {{ $venue->status == "1" ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ $venue->status == "0" ? 'selected' : '' }}>Inactive</option>
                            </select>                        
                            </div>
                            <div class="text-center">
                              <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Save Changes</button>
                              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x"></i> Cancel</button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                  </div>
                @endforeach --}}

                <!-- Create Venue Modal -->
                <div class="modal fade" id="createVenueModal" tabindex="-1" aria-labelledby="createVenueModalLabel" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                      <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="createVenueModalLabel">
                          <i class="bi bi-geo-alt-fill me-2"></i>Create New Venue
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        <form id="createVenueForm" action="{{ route('venues.store') }}" method="POST">
                          @csrf
                          <div class="mb-3">
                            <label for="venueName" class="form-label fw-bold text-start">Venue Code</label>
                            <div class="input-group">
                              <span class="input-group-text"><i class="bi bi-hash"></i></span>
                              <input type="text" class="form-control" id="venueName" name="name" placeholder="Enter venue code" required>
                            </div>
                          </div>
                          
                          <div class="mb-3">
                            <label for="descriptionName" class="form-label fw-bold text-start">Description</label>
                            <div class="input-group">
                              <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                              <input type="text" class="form-control" id="descriptionName" name="description" placeholder="Enter venue description" required>
                            </div>
                          </div>
                          
                          <div class="mb-3">
                            <label for="venueStatus" class="form-label fw-bold text-start">Status</label>
                            <div class="input-group">
                              <span class="input-group-text"><i class="bi bi-toggle-on"></i></span>
                              <select class="form-select" id="venueStatus" name="status" required>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                              </select>
                            </div>
                          </div>
                          
                          <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary px-4">
                              <i class="bi bi-save me-1"></i> Create Venue
                            </button>
                            <button type="reset" class="btn btn-secondary px-4 ms-2" data-bs-dismiss="modal">
                              <i class="bi bi-x me-1"></i> Cancel
                            </button>
                          </div>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Edit Venue Modal -->
                @foreach ($venues as $venue)
                  <div class="modal fade" id="editVenueModal{{ $venue->id }}" tabindex="-1" aria-labelledby="editVenueModalLabel{{ $venue->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content border-0 shadow">
                        <div class="modal-header bg-info text-white">
                          <h5 class="modal-title" id="editVenueModalLabel">
                            <i class="bi bi-pencil-square me-2"></i>Edit Venue
                          </h5>
                          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <form action="{{ route('venues.update', $venue->id) }}" id="editVenueForm" method="POST">
                            @csrf
                            @method('PUT')
                          
                            <div class="mb-3">
                              <label for="editVenueName" class="form-label fw-bold text-start">Venue Code</label>
                              <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-hash"></i></span>
                                <input type="text" class="form-control" id="editVenueName" name="name" value="{{ $venue->name }}" required>
                              </div>
                            </div>
                            
                            <div class="mb-3">
                              <label for="editDescriptionName" class="form-label fw-bold text-start">Description</label>
                              <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                                <input type="text" class="form-control" id="editDescriptionName" name="description" value="{{ $venue->description }}" required>
                              </div>
                            </div>
                            
                            <div class="mb-3">
                              <label for="editVenueStatus" class="form-label fw-bold text-start">Status</label>
                              <div class="input-group">
                                <span class="input-group-text">
                                  <i class="bi {{ $venue->status == '1' ? 'bi-toggle-on text-success' : 'bi-toggle-off text-danger' }}"></i>
                                </span>
                                <select class="form-select" id="editVenueStatus" name="status" required>
                                  <option value="1" {{ $venue->status == "1" ? 'selected' : '' }}>Active</option>
                                  <option value="0" {{ $venue->status == "0" ? 'selected' : '' }}>Inactive</option>
                                </select>
                              </div>
                            </div>
                            
                            <div class="text-center mt-4">
                              <button type="submit" class="btn btn-info px-4">
                                <i class="bi bi-save me-1"></i> Update Venue
                              </button>
                              <button type="button" class="btn btn-secondary px-4 ms-2" data-bs-dismiss="modal">
                                <i class="bi bi-x me-1"></i> Cancel
                              </button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                  </div>
                @endforeach
                <script>
                  function deleteAlert(ev) {
                    ev.preventDefault();
                    var urlToRedirect = ev.currentTarget.getAttribute('href');  
                    console.log(urlToRedirect); 
                    swal({
                        title: "Are you sure to delete this post?",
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
                
                <button type="button" class="btn btn-labeled add-venue btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#createVenueModal">
                    <span class="btn-label"><i class="bi-pin-map-fill"></i></span> Add Venue
                </button>
                
                <h5 class="card-title">List of Venue</h5>

                <!-- Table with stripped rows -->
                <table id="myTableVen" class="table table-hover table-striped">
                  <thead>
                    <tr>
                      <th><i class="bi bi-card-text me-1"></i><b>N</b>ame</th>
                      <th><i class="bi bi-info-circle me-1"> </i> Description</th>
                      <th><i class="bi bi-activity me-1"></i> Status</th>
                      <th><i class="bi bi-gear me-1"></i> Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($venues as $venue)
                    <tr>
                      <td>{{$venue->name}}</td>
                      <td>{{$venue->description}}</td>
                      <td>
                        @if($venue->status == "1")
                          <span class="badge bg-primary">Active</span>
                        @endif 
                        @if($venue->status == "0")
                          <span class="badge bg-danger">Inactive</span>
                        @endif 
                      </td>
                      <td>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editVenueModal{{ $venue->id }}" data-bs-toggle="tooltip" title="Edit Venue">
                          <i class="bi bi-pencil-square"></i>
                        </button> 
                        
                        <a onclick="deleteAlert(event)" data-bs-toggle="tooltip" title="Delete Venue" href="{{ url('venue_delete',$venue->id) }}" class="btn btn-danger"> <i class="bi bi-trash"></i></a>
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


<!-- Script to initialize DataTable -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
      const myTable = document.querySelector("#myTableVen");
      const dataTable = new simpleDatatables.DataTable(myTable);
  });
</script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
      var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
      var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
          return new bootstrap.Tooltip(tooltipTriggerEl)
      })
  });
</script>

     @php
    $introSteps = [
      
      ['element' => '.add-venue', 'intro' => 'Click this button to add a new venue.'],
      ['element' => '.table', 'intro' => 'This section displays the list of all added venues.'],
     
    ];
    $tourKey = 'tour_dashboard';
  @endphp

@endsection