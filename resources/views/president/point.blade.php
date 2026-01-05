@extends('layouts.index')

@section('content')
<div class="pagetitle">
    <h1>Points</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
        <li class="breadcrumb-item active">Points & Fines</li>
      </ol>
    </nav>
</div><!-- End Page Title -->
<section class="section dashboard">
    <div class="row">
        <div class="col-lg-12">     
          <div class="card">
            <div class="card-body pt-3">
              <!-- Bordered Tabs -->
              <ul class="nav nav-tabs nav-tabs-bordered">

                <li class="nav-item add-category">
                  <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profile-overview">Category Points</button>
                </li>

                <li class="nav-item add-deduct">
                  <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-edit">Deduction Points</button>
                </li>

                <li class="nav-item add-additional">
                  <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-settings">Additional Points</button>
                </li>
                <li class="nav-item attendance-settings">
                  <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-fines">Attendance & Fines</button>
                </li>
              </ul>
              <div class="tab-content pt-2">

                <div class="tab-pane fade show active profile-overview" id="profile-overview">
                  
                @session('success-update')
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
                    title: "Points Has Been updated successfully"
                  });
                </script>
              @endsession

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
                  title: "Points Has Been created successfully"
                });
              </script>
            @endsession

            @session('success-attendance-settings')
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
                title: "Attendace settings Has Been upated successfully"
              });
            </script>
          @endsession

              {{-- <!-- Edit Modal -->
              @foreach ($categories as $category)
                <div class="modal fade" id="editPointModal{{ $category->id }}" tabindex="-1" aria-labelledby="editPointModal{{ $category->id }}" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="editPointModalLabel">Update Points</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        <form action="{{ route('points.update', $category->id) }}" id="editPointForm" method="POST">
                          @csrf
                          @method('PUT')
                        
                          <div class="mb-3">
                            <label class="form-label">Winner's Points</label>
                            <input type="text" class="form-control" name="winner" value="{{ $category->winner }}" required>
                          </div>
                          
                          <div class="mb-3">
                            <label class="form-label">Loser's Points</label>
                            <input type="text" class="form-control" name="loser" value="{{ $category->loser }}" required>
                          </div>
                        
                          <div class="text-center">
                            <button type="submit" class="btn btn-labeled btn-primary"> <span class="btn-label"><i class="bi-save"></i></span> Save Changes</button>
                            <button type="button" class="btn btn-labeled btn-secondary" data-bs-dismiss="modal"><span class="btn-label"><i class="bi bi-x"></i></span> Cancel</button>
                          </div>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>
              @endforeach

               <!-- Create Modal -->
              <div class="modal fade" id="createVenueModal" tabindex="-1" aria-labelledby="createVenueModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="createVenueModalLabel">Create Category</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      <form action="{{ route('points.store') }}" id="editPointForm" method="POST">
                        @csrf
                        <div class="mb-3">
                          <label class="form-label">Category Name</label>
                          <input type="text" class="form-control" name="name" value="" required>
                        </div>

                        <div class="mb-3">
                          <label class="form-label">Winner's Points</label>
                          <input type="number" class="form-control" name="winner" value="" required>
                        </div>
                        
                        <div class="mb-3">
                          <label class="form-label">Loser's Points</label>
                          <input type="number" class="form-control" name="loser" value="" required>
                        </div>
                      
                        <div class="text-center">
                          <button type="submit" class="btn btn-labeled btn-primary"> <span class="btn-label"><i class="bi-save"></i></span> Save Changes</button>
                          <button type="button" class="btn btn-labeled btn-secondary" data-bs-dismiss="modal"><span class="btn-label"><i class="bi bi-x"></i></span> Cancel</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              </div> --}}


              <!-- Edit Modal -->
              @foreach ($categories as $category)
                <div class="modal fade" id="editPointModal{{ $category->id }}" tabindex="-1" aria-labelledby="editPointModal{{ $category->id }}" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                      <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="editPointModalLabel">
                          <i class="bi bi-pencil-square me-2"></i>Update Points
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        <form action="{{ route('points.update', $category->id) }}" id="editPointForm" method="POST">
                          @csrf
                          @method('PUT')
                        
                          <div class="mb-3">
                            <label class="form-label fw-bold">Category Name</label>
                            <div class="input-group">
                              <span class="input-group-text"><i class="bi bi-tag"></i></span>
                              <input type="text" class="form-control" value="{{ $category->name }}" readonly>
                            </div>
                          </div>

                          <div class="mb-3">
                            <label class="form-label fw-bold">Winner's Points</label>
                            <div class="input-group">
                              <span class="input-group-text"><i class="bi bi-trophy text-warning"></i></span>
                              <input type="number" class="form-control" name="winner" value="{{ $category->winner }}" required min="0">
                            </div>
                          </div>
                          
                          <div class="mb-3">
                            <label class="form-label fw-bold">Loser's Points</label>
                            <div class="input-group">
                              <span class="input-group-text"><i class="bi bi-dash-circle text-danger"></i></span>
                              <input type="number" class="form-control" name="loser" value="{{ $category->loser }}" required min="0">
                            </div>
                          </div>
                        
                          <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary px-4">
                              <i class="bi bi-save me-1"></i> Save Changes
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

              <!-- Create Modal -->
              <div class="modal fade" id="createVenueModal" tabindex="-1" aria-labelledby="createVenueModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                  <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                      <h5 class="modal-title" id="createVenueModalLabel">
                        <i class="bi bi-plus-circle me-2"></i>Create New Category
                      </h5>
                      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      <form action="{{ route('points.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                          <label class="form-label fw-bold">Category Name</label>
                          <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-tag"></i></span>
                            <input type="text" class="form-control" name="name" placeholder="Enter category name" required>
                          </div>
                        </div>

                        <div class="mb-3">
                          <label class="form-label fw-bold">Winner's Points</label>
                          <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-trophy text-warning"></i></span>
                            <input type="number" class="form-control" name="winner" placeholder="Points for winner" required min="0">
                          </div>
                        </div>
                        
                        <div class="mb-3">
                          <label class="form-label fw-bold">Loser's Points</label>
                          <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-dash-circle text-danger"></i></span>
                            <input type="number" class="form-control" name="loser" placeholder="Points for loser" required min="0">
                          </div>
                        </div>
                      
                        <div class="text-center mt-4">
                          <button type="submit" class="btn btn-success px-4">
                            <i class="bi bi-save me-1"></i> Create Category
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

              <button type="button" class="btn btn-labeled btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#createVenueModal">
                <span class="btn-label"><i class="bi-plus"></i></span> Add Category
              </button>

              {{-- <!-- Table with stripped rows -->
              <table id="myTableVen" class="table">
                <thead>
                  <tr>
                    <th>Category</th>
                    <th>Winner's Points</th>
                    <th>Loser's Points</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($categories as $category)
                  <tr>
                    <td>{{$category->name}}</td>
                    <td>{{ number_format($category->winner, 0, '.', ',') }}</td>
                    <td>{{ number_format($category->loser, 0, '.', ',') }}</td> 
                    <td>
                      <button type="button" class="btn btn-labeled btn-primary" data-bs-toggle="modal" data-bs-target="#editPointModal{{ $category->id }}">
                        <span class="btn-label"><i class="bi-pencil-square"></i></span> Update
                          Points
                      </button>
                      <a onclick="deleteAlert(event)" href="{{ url('points_delete',$category->id) }}" class="btn btn-danger" data-bs-toggle="tooltip" title="Delete"> <i class="bi bi-trash"></i></a>
                    </td>
                   </tr>
                  @endforeach
                </tbody>
              </table>
              <!-- End Table with stripped rows --> --}}


              <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                  <h5 class="mb-0"><i class="bi bi-award me-2"></i> Category Points Table</h5>
                  <span class="badge bg-light text-dark">{{ $categories->count() }} Categories</span>
                </div>

                <div class="card-body p-0">
                  <div class="table-responsive">
                    <table id="myTableVen" class="table table-striped table-hover align-middle mb-0">
                      <thead class="table-light text-uppercase text-center">
                        <tr>
                          <th><i class="bi bi-tags me-1"></i> Category</th>
                          <th><i class="bi bi-trophy me-1 text-warning"></i> Winner's Points</th>
                          <th><i class="bi bi-emoji-frown me-1 text-muted"></i> Loser's Points</th>
                          <th><i class="bi bi-tools me-1"></i> Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        @forelse ($categories as $category)
                          <tr class="text-center">
                            <td class="text-start fw-semibold">{{ $category->name }}</td>
                            <td class="text-success fw-bold">{{ number_format($category->winner, 0, '.', ',') }}</td>
                            <td class="text-danger fw-bold">{{ number_format($category->loser, 0, '.', ',') }}</td>
                            <td>
                              <button type="button"
                                      class="btn btn-sm btn-outline-primary rounded-pill me-2"
                                      data-bs-toggle="modal"
                                      data-bs-target="#editPointModal{{ $category->id }}"
                                      data-bs-toggle="tooltip"
                                      data-bs-placement="top"
                                      title="Update Points">
                                <i class="bi bi-pencil-square me-1"></i> Update
                              </button>

                              <a href="{{ url('points_delete', $category->id) }}"
                                onclick="deleteAlert(event)"
                                class="btn btn-sm btn-outline-danger rounded-circle"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Delete">
                                <i class="bi bi-trash"></i>
                              </a>
                            </td>
                          </tr>
                        @empty
                          <tr>
                            <td colspan="4" class="text-center py-4">
                              <i class="bi bi-info-circle fs-4 text-muted d-block mb-2"></i>
                              <p class="text-muted mb-0">No categories with points set.</p>
                            </td>
                          </tr>
                        @endforelse
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>

                
                </div>

                <div class="tab-pane fade profile-edit pt-3" id="profile-edit">

                   <!-- Create Deduction Modal -->
                  {{-- <div class="modal fade" id="createDeductModal" tabindex="-1" aria-labelledby="createVenueModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="createVenueModalLabel">Create Deduction</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <form action="{{ route('points.manage') }}" method="POST">
                            <input type="text" name="points_name" value="deduction" hidden>
                            @csrf
                            <div class="mb-3">
                              <label class="form-label">Deduction Name</label>
                              <input type="text" class="form-control" name="name" value="" required>
                            </div>

                            <div class="mb-3">
                              <label class="form-label">Points</label>
                              <input type="number" class="form-control" name="points" value="" required>
                            </div>
                          
                            <div class="text-center">
                              <button type="submit" class="btn btn-labeled btn-primary"> <span class="btn-label"><i class="bi-save"></i></span> Save Changes</button>
                              <button type="button" class="btn btn-labeled btn-secondary" data-bs-dismiss="modal"><span class="btn-label"><i class="bi bi-x"></i></span> Cancel</button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                  </div> --}}
                  <div class="modal fade" id="createDeductModal" tabindex="-1" aria-labelledby="createDeductModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content">
                        <div class="modal-header bg-danger text-white">
                          <h5 class="modal-title" id="createDeductModalLabel">
                            <i class="bi bi-dash-circle me-2"></i>Create New Deduction
                          </h5>
                          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <form action="{{ route('points.manage') }}" method="POST">
                            <input type="text" name="points_name" value="deduction" hidden>
                            @csrf
                            
                            <div class="mb-3">
                              <label class="form-label fw-bold">Deduction Name</label>
                              <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-exclamation-triangle text-warning"></i></span>
                                <input type="text" class="form-control" name="name" placeholder="Enter deduction name" required>
                              </div>
                            </div>

                            <div class="mb-3">
                              <label class="form-label fw-bold">Points to Deduct</label>
                              <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-dash-circle text-danger"></i></span>
                                <input type="number" class="form-control" name="points" placeholder="Enter points value" required min="0">
                              </div>
                              <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>Points will be subtracted from team's total score
                              </div>
                            </div>
                          
                            <div class="text-center mt-4">
                              <button type="submit" class="btn btn-danger px-4">
                                <i class="bi bi-save me-1"></i> Create Deduction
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

                  <button type="button" class="btn btn-labeled btn-danger" data-bs-toggle="modal" data-bs-target="#createDeductModal">
                    <span class="btn-label"><i class="bi-plus"></i></span> Add Deduction
                  </button>

                    {{-- <!-- Table with stripped rows -->
                    <table class="table">
                      <thead>
                        <tr>
                          <th>Name</th>
                          <th>Points</th>
                        </tr>
                      </thead> 
                      <tbody>
                        @foreach ($points as $point)
                          @if ($point->points_name === 'deduction')
                            <tr>
                              <td>{{$point->name}}</td>
                              <td>{{ number_format($point->points, 0, '.', ',') }}</td>
                              <td>
                              
                                <button type="button" class="btn btn-labeled btn-primary" data-bs-toggle="modal" data-bs-target="#editPointDeducModal{{ $point->id }}">
                                  <span class="btn-label"><i class="bi-pencil-square"></i></span> Update
                                    Points
                                </button>

                                <div class="modal fade" id="editPointDeducModal{{ $point->id }}" tabindex="-1" aria-labelledby="editPointModal{{ $point->id }}" aria-hidden="true">
                                  <div class="modal-dialog">
                                    <div class="modal-content">
                                      <div class="modal-header">
                                        <h5 class="modal-title" id="editPointModalLabel">Update Points</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                      </div>
                                      <div class="modal-body">
                                        <form action="{{route('points.mange.update', $point->id)}}" method="POST">
                                          @csrf
                                          @method('PUT')
                                          <div class="mb-3">
                                            <label class="form-label">Deduction Name</label>
                                            <input type="text" class="form-control" name="name" value="{{$point->name}}" required>
                                          </div>
                
                                          <div class="mb-3">
                                            <label class="form-label">Points</label>
                                            <input type="number" class="form-control" name="points" value="{{$point->points}}" required>
                                          </div>
                                         
                                          <div class="text-center">
                                            <button type="submit" class="btn btn-labeled btn-primary"> <span class="btn-label"><i class="bi-save"></i></span> Save Changes</button>
                                            <button type="button" class="btn btn-labeled btn-secondary" data-bs-dismiss="modal"><span class="btn-label"><i class="bi bi-x"></i></span> Cancel</button>
                                          </div>
                                        </form>
                                      </div>
                                    </div>
                                  </div>
                                </div>

                                <a onclick="deleteAlert(event)" href="{{ url('manage-points-delete',$point->id) }}" class="btn btn-danger" data-bs-toggle="tooltip" title="Delete"> <i class="bi bi-trash"></i></a>
                              </td>
                            </tr>
                          @endif
                        @endforeach
                       
                      </tbody>
                    </table>
                    <!-- End Table with stripped rows --> --}}

                    <div class="card shadow-sm border-0 mb-4">
                      <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-dash-circle-fill me-2"></i> Deduction Points</h5>
                        <span class="badge bg-light text-dark">{{ $points->where('points_name', 'deduction')->count() }} Deductions</span>
                      </div>

                      <div class="card-body p-0">
                        <div class="table-responsive">
                          <table class="table table-hover table-striped align-middle mb-0">
                            <thead class="table-light text-uppercase text-center">
                              <tr>
                                <th><i class="bi bi-tag me-1"></i> Name</th>
                                <th><i class="bi bi-graph-down me-1"></i> Points</th>
                                <th><i class="bi bi-tools me-1"></i> Action</th>
                              </tr>
                            </thead>
                            <tbody>
                              @forelse ($points->where('points_name', 'deduction') as $point)
                                <tr class="text-center">
                                  <td class="text-start">{{ $point->name }}</td>
                                  <td class="text-danger fw-bold">-{{ number_format($point->points, 0, '.', ',') }}</td>
                                  <td>
                                    <!-- Edit Button -->
                                    <button type="button"
                                            class="btn btn-sm btn-outline-primary rounded-pill me-2"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editPointDeducModal{{ $point->id }}"
                                            data-bs-toggle="tooltip"
                                            title="Update Points">
                                      <i class="bi bi-pencil-square"></i> Update
                                    </button>

                                    <!-- Delete Button -->
                                    <a href="{{ url('manage-points-delete', $point->id) }}"
                                      onclick="deleteAlert(event)"
                                      class="btn btn-sm btn-outline-danger rounded-circle"
                                      data-bs-toggle="tooltip"
                                      title="Delete">
                                      <i class="bi bi-trash"></i>
                                    </a>

                                    <!-- Edit Modal -->
                                    {{-- <div class="modal fade" id="editPointDeducModal{{ $point->id }}" tabindex="-1" aria-labelledby="editPointModal{{ $point->id }}" aria-hidden="true">
                                      <div class="modal-dialog">
                                        <div class="modal-content border-0 shadow">
                                          <div class="modal-header bg-primary text-white">
                                            <h5 class="modal-title" id="editPointModalLabel">Update Deduction</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                          </div>
                                          <div class="modal-body">
                                            <form action="{{ route('points.mange.update', $point->id) }}" method="POST">
                                              @csrf
                                              @method('PUT')
                                              <div class="mb-3">
                                                <label class="form-label">Deduction Name</label>
                                                <input type="text" class="form-control" name="name" value="{{ $point->name }}" required>
                                              </div>
                                              <div class="mb-3">
                                                <label class="form-label">Points</label>
                                                <input type="number" class="form-control" name="points" value="{{ $point->points }}" required>
                                              </div>
                                              <div class="text-center">
                                                <button type="submit" class="btn btn-primary">
                                                  <i class="bi bi-save me-1"></i> Save Changes
                                                </button>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                  <i class="bi bi-x me-1"></i> Cancel
                                                </button>
                                              </div>
                                            </form>
                                          </div>
                                        </div>
                                      </div>
                                    </div> --}}

                                    <div class="modal fade" id="editPointDeducModal{{ $point->id }}" tabindex="-1" aria-labelledby="editPointDeducModal{{ $point->id }}" aria-hidden="true">
                                      <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow">
                                          <div class="modal-header bg-warning text-dark">
                                            <h5 class="modal-title" id="editPointDeducModalLabel">
                                              <i class="bi bi-pencil-square me-2"></i>Update Deduction
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                          </div>
                                          <div class="modal-body">
                                            <form action="{{ route('points.mange.update', $point->id) }}" method="POST" class="text-start">
                                              @csrf
                                              @method('PUT')
                                              
                                              <div class="mb-3">
                                                <label class="form-label fw-bold">Deduction Name</label>
                                                <div class="input-group">
                                                  <span class="input-group-text"><i class="bi bi-exclamation-triangle text-warning"></i></span>
                                                  <input type="text" class="form-control" name="name" value="{{ $point->name }}" required>
                                                </div>
                                              </div>
                                              
                                              <div class="mb-3">
                                                <label class="form-label fw-bold">Points to Deduct</label>
                                                <div class="input-group">
                                                  <span class="input-group-text"><i class="bi bi-dash-circle text-danger"></i></span>
                                                  <input type="number" class="form-control" name="points" value="{{ $point->points }}" required min="0">
                                                </div>
                                                <div class="form-text">
                                                  <i class="bi bi-info-circle me-1"></i>Current value: {{ $point->points }} points
                                                </div>
                                              </div>
                                              
                                              <div class="text-center mt-4">
                                                <button type="submit" class="btn btn-warning px-4">
                                                  <i class="bi bi-save me-1"></i> Update Deduction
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
                                  </td>
                                </tr>
                              @empty
                                <tr>
                                  <td colspan="3" class="text-center py-4">
                                    <i class="bi bi-info-circle fs-4 text-muted d-block mb-2"></i>
                                    <p class="text-muted mb-0">No deduction points found.</p>
                                  </td>
                                </tr>
                              @endforelse
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>


                </div>

                <div class="tab-pane fade pt-3" id="profile-settings">
                  <button type="button" class="btn btn-labeled btn-success" data-bs-toggle="modal" data-bs-target="#createAddModal">
                    <span class="btn-label"><i class="bi-plus"></i></span>Add Additional
                  </button>

                    <!-- Create Additional Modal -->
                  {{-- <div class="modal fade" id="createAddModal" tabindex="-1" aria-labelledby="createVenueModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="createVenueModalLabel">Create Additional</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <form action="{{ route('points.manage') }}" method="POST">
                            <input type="text" name="points_name" value="additional" hidden>
                            @csrf
                            <div class="mb-3">
                              <label class="form-label">Additional Name</label>
                              <input type="text" class="form-control" name="name" value="" required>
                            </div>

                            <div class="mb-3">
                              <label class="form-label">Points</label>
                              <input type="number" class="form-control" name="points" value="" required>
                            </div>
                          
                            <div class="text-center">
                              <button type="submit" class="btn btn-labeled btn-primary"> <span class="btn-label"><i class="bi-save"></i></span> Save Changes</button>
                              <button type="button" class="btn btn-labeled btn-secondary" data-bs-dismiss="modal"><span class="btn-label"><i class="bi bi-x"></i></span> Cancel</button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                  </div> --}}

                  <div class="modal fade" id="createAddModal" tabindex="-1" aria-labelledby="createAddModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content">
                        <div class="modal-header bg-success text-white">
                          <h5 class="modal-title" id="createAddModalLabel">
                            <i class="bi bi-plus-circle me-2"></i>Create Additional Points
                          </h5>
                          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <form action="{{ route('points.manage') }}" method="POST">
                            <input type="text" name="points_name" value="additional" hidden>
                            @csrf
                            
                            <div class="mb-3">
                              <label class="form-label fw-bold text-start">Additional Name</label>
                              <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-star text-warning"></i></span>
                                <input type="text" class="form-control" name="name" placeholder="Enter additional point name" required>
                              </div>
                            </div>

                            <div class="mb-3">
                              <label class="form-label fw-bold text-start">Points to Add</label>
                              <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-plus-circle text-success"></i></span>
                                <input type="number" class="form-control" name="points" placeholder="Enter points value" required min="0">
                              </div>
                              <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>Points will be added to team's total score
                              </div>
                            </div>
                          
                            <div class="text-center mt-4">
                              <button type="submit" class="btn btn-success px-4">
                                <i class="bi bi-save me-1"></i> Create Additional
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

                    {{-- <!-- Table with stripped rows -->
                    <table class="table">
                      <thead>
                        <tr>
                          <th>Name</th>
                          <th>Points</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach ($points as $point)
                          @if ($point->points_name === 'additional')
                            <tr>
                              <td>{{$point->name}}</td>
                              <td>{{ number_format($point->points, 0, '.', ',') }}</td>
                              <td>
                                <button type="button" class="btn btn-labeled btn-primary" data-bs-toggle="modal" data-bs-target="#editPointAddModal{{ $point->id }}">
                                  <span class="btn-label"><i class="bi-pencil-square"></i></span> Update
                                    Points
                                </button>

                                <div class="modal fade" id="editPointAddModal{{ $point->id }}" tabindex="-1" aria-labelledby="editPointAddModal{{ $point->id }}" aria-hidden="true">
                                  <div class="modal-dialog">
                                    <div class="modal-content">
                                      <div class="modal-header">
                                        <h5 class="modal-title" id="editPointModalLabel">Additional Update Points</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                      </div>
                                      <div class="modal-body">
                                        <form action="{{route('points.mange.update', $point->id)}}" method="POST">
                                          @csrf
                                          @method('PUT')
                                        
                                          <div class="mb-3">
                                            <label class="form-label">Additional Name</label>
                                            <input type="text" class="form-control" name="name" value="{{$point->name}}" required>
                                          </div>
                
                                          <div class="mb-3">
                                            <label class="form-label">Points</label>
                                            <input type="number" class="form-control" name="points" value="{{$point->points}}" required>
                                            
                                          </div>
                                         
                                          <div class="text-center">
                                            <button type="submit" class="btn btn-labeled btn-primary"> <span class="btn-label"><i class="bi-save"></i></span> Save Changes</button>
                                            <button type="button" class="btn btn-labeled btn-secondary" data-bs-dismiss="modal"><span class="btn-label"><i class="bi bi-x"></i></span> Cancel</button>
                                          </div>
                                        </form>
                                      </div>
                                    </div>
                                  </div>
                                </div>

                                <a onclick="deleteAlert(event)" href="{{ url('manage-points-delete',$point->id) }}" class="btn btn-danger" data-bs-toggle="tooltip" title="Delete"> <i class="bi bi-trash"></i></a>
                              </td>
                            </tr>
                          @endif
                        @endforeach
                      </tbody>
                    </table>
                    <!-- End Table with stripped rows --> --}}

                    <div class="card shadow-sm border-0 mb-4">
                      <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-plus-circle-fill me-2"></i> Additional Points</h5>
                        <span class="badge bg-light text-dark">{{ $points->where('points_name', 'additional')->count() }} Additions</span>
                      </div>

                      <div class="card-body p-0">
                        <div class="table-responsive">
                          <table class="table table-hover table-striped align-middle mb-0">
                            <thead class="table-light text-uppercase text-center">
                              <tr>
                                <th><i class="bi bi-tag me-1"></i> Name</th>
                                <th><i class="bi bi-graph-up-arrow me-1"></i> Points</th>
                                <th><i class="bi bi-tools me-1"></i> Action</th>
                              </tr>
                            </thead>
                            <tbody>
                              @forelse ($points->where('points_name', 'additional') as $point)
                                <tr class="text-center">
                                  <td class="text-start">{{ $point->name }}</td>
                                  <td class="text-success fw-bold">+{{ number_format($point->points, 0, '.', ',') }}</td>
                                  <td>
                                    <!-- Edit Button -->
                                    <button type="button"
                                            class="btn btn-sm btn-outline-primary rounded-pill me-2"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editPointAddModal{{ $point->id }}"
                                            title="Update Points">
                                      <i class="bi bi-pencil-square"></i> Update
                                    </button>

                                    <!-- Delete Button -->
                                    <a href="{{ url('manage-points-delete', $point->id) }}"
                                      onclick="deleteAlert(event)"
                                      class="btn btn-sm btn-outline-danger rounded-circle"
                                      data-bs-toggle="tooltip"
                                      title="Delete">
                                      <i class="bi bi-trash"></i>
                                    </a>

                                    <!-- Edit Modal -->
                                    {{-- <div class="modal fade" id="editPointAddModal{{ $point->id }}" tabindex="-1" aria-labelledby="editPointAddModal{{ $point->id }}" aria-hidden="true">
                                      <div class="modal-dialog">
                                        <div class="modal-content border-0 shadow">
                                          <div class="modal-header bg-success text-white">
                                            <h5 class="modal-title">Update Additional Point</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                          </div>
                                          <div class="modal-body">
                                            <form action="{{ route('points.mange.update', $point->id) }}" method="POST">
                                              @csrf
                                              @method('PUT')

                                              <div class="mb-3">
                                                <label class="form-label">Additional Name</label>
                                                <input type="text" class="form-control" name="name" value="{{ $point->name }}" required>
                                              </div>

                                              <div class="mb-3">
                                                <label class="form-label">Points</label>
                                                <input type="number" class="form-control" name="points" value="{{ $point->points }}" required>
                                              </div>

                                              <div class="text-center">
                                                <button type="submit" class="btn btn-primary">
                                                  <i class="bi bi-save me-1"></i> Save Changes
                                                </button>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                  <i class="bi bi-x me-1"></i> Cancel
                                                </button>
                                              </div>
                                            </form>
                                          </div>
                                        </div>
                                      </div>
                                    </div> --}}

                                    <div class="modal fade" id="editPointAddModal{{ $point->id }}" tabindex="-1" aria-labelledby="editPointAddModal{{ $point->id }}" aria-hidden="true">
                                      <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow">
                                          <div class="modal-header bg-warning text-black">
                                            <h5 class="modal-title">
                                              <i class="bi bi-pencil-square me-2"></i>Update Additional Points
                                            </h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                          </div>
                                          <div class="modal-body">
                                            <form action="{{ route('points.mange.update', $point->id) }}" method="POST" class="text-start">
                                              @csrf
                                              @method('PUT')

                                              <div class="mb-3">
                                                <label class="form-label fw-bold text-start">Additional Name</label>
                                                <div class="input-group">
                                                  <span class="input-group-text"><i class="bi bi-star text-warning"></i></span>
                                                  <input type="text" class="form-control" name="name" value="{{ $point->name }}" required>
                                                </div>
                                              </div>

                                              <div class="mb-3">
                                                <label class="form-label fw-bold text-start">Points to Add</label>
                                                <div class="input-group">
                                                  <span class="input-group-text"><i class="bi bi-plus-circle text-success"></i></span>
                                                  <input type="number" class="form-control" name="points" value="{{ $point->points }}" required min="0">
                                                </div>
                                                <div class="form-text">
                                                  <i class="bi bi-info-circle me-1"></i>Current value: {{ $point->points }} points
                                                </div>
                                              </div>

                                              <div class="text-center mt-4">
                                                <button type="submit" class="btn btn-warning px-4">
                                                  <i class="bi bi-save me-1"></i> Update Additional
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
                                  </td>
                                </tr>
                              @empty
                                <tr>
                                  <td colspan="3" class="text-center py-4">
                                    <i class="bi bi-info-circle fs-4 text-muted d-block mb-2"></i>
                                    <p class="text-muted mb-0">No additional points found.</p>
                                  </td>
                                </tr>
                              @endforelse
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                </div>

              </div><!-- End Bordered Tabs -->
              <div class="tab-pane fade profile-edit" id="profile-fines">
                  
                  {{-- <form action="{{ route('attendance.settings.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                      <div class="mb-3">
                          <label for="fine_amount" class="form-label text-danger">Fine Amount (PHP) Missed Attendace Penalty</label>
                          <input placeholder="Enter amount" value="{{ old('fine_amount', $settings->fine_amount) }}" type="number" step="0.01" id="fine_amount" name="fine_amount" class="form-control" >
                      </div>
                      <div class="mb-3">
                        <label for="morning_login_start" class="form-label">Morning Login Start</label>
                        <input type="time" id="morning_login_start" name="morning_login_start" class="form-control" value="{{$settings->formatted_morning_login_start }}">
                      </div>
                      <div class="mb-3">
                          <label for="morning_login_end" class="form-label">Morning Login End</label>
                          <input type="time" id="morning_login_end" name="morning_login_end" class="form-control" value="{{$settings->formatted_morning_login_end }}">
                      </div>
                      <div class="mb-3">
                          <label for="morning_logout_start" class="form-label">Morning Logout Start</label>
                          <input type="time" id="morning_logout_start" name="morning_logout_start" class="form-control" value="{{$settings->formatted_morning_logout_start }}">
                      </div>
                      <div class="mb-3">
                          <label for="morning_logout_end" class="form-label">Morning Logout End</label>
                          <input type="time" id="morning_logout_end" name="morning_logout_end" class="form-control" value="{{$settings->formatted_morning_logout_end }}">
                      </div>
                      <div class="mb-3">
                          <label for="afternoon_login_start" class="form-label">Afternoon Login Start</label>
                          <input type="time" id="afternoon_login_start" name="afternoon_login_start" class="form-control" value="{{$settings->formatted_afternoon_login_start }}">
                      </div>
                      <div class="mb-3">
                          <label for="afternoon_login_end" class="form-label">Afternoon Login End</label>
                          <input type="time" id="afternoon_login_end" name="afternoon_login_end" class="form-control" value="{{$settings->formatted_afternoon_login_end }}">
                      </div>
                      <div class="mb-3">
                          <label for="afternoon_logout_start" class="form-label">Afternoon Logout Start</label>
                          <input type="time" id="afternoon_logout_start" name="afternoon_logout_start" class="form-control" value="{{$settings->formatted_afternoon_logout_start }}">
                      </div>
                      <div class="mb-3">
                          <label for="afternoon_logout_end" class="form-label">Afternoon Logout End</label>
                          <input type="time" id="afternoon_logout_end" name="afternoon_logout_end" class="form-control" value="{{$settings->formatted_afternoon_logout_end }}">
                      </div>
                      <div class="text-center">
                          <button type="submit" class="btn btn-labeled btn-primary mt-3">
                            <span class="btn-label"><i class="bi-gear"></i></span>Update Setting
                          </button>
                      </div>
                  </form> --}}

                  <form action="{{ route('attendance.settings.update') }}" method="POST" class="card shadow-sm p-4">
                    @csrf
                    @method('PUT')

                    {{-- Fine Amount --}}
                    <div class="mb-4">
                      <label for="fine_amount" class="form-label text-danger fw-bold">
                        <i class="bi bi-exclamation-circle me-1"></i> Fine Amount (PHP)
                      </label>
                      <input type="number" step="0.01" id="fine_amount" name="fine_amount" class="form-control" placeholder="Enter penalty amount" value="{{ old('fine_amount', $settings->fine_amount) }}">
                      <small class="text-muted">This fine applies if a student misses login or logout.</small>
                    </div>

                    {{-- Morning Attendance --}}
                    <h6 class="text-primary mb-3"><i class="bi bi-sunrise me-1"></i> Morning Attendance Settings</h6>
                    <div class="row g-3">
                      <div class="col-md-6">
                        <label for="morning_login_start" class="form-label">Login Start</label>
                        <input type="time" id="morning_login_start" name="morning_login_start" class="form-control" value="{{ $settings->formatted_morning_login_start }}">
                      </div>
                      <div class="col-md-6">
                        <label for="morning_login_end" class="form-label">Login End</label>
                        <input type="time" id="morning_login_end" name="morning_login_end" class="form-control" value="{{ $settings->formatted_morning_login_end }}">
                      </div>
                      <div class="col-md-6">
                        <label for="morning_logout_start" class="form-label">Logout Start</label>
                        <input type="time" id="morning_logout_start" name="morning_logout_start" class="form-control" value="{{ $settings->formatted_morning_logout_start }}">
                      </div>
                      <div class="col-md-6">
                        <label for="morning_logout_end" class="form-label">Logout End</label>
                        <input type="time" id="morning_logout_end" name="morning_logout_end" class="form-control" value="{{ $settings->formatted_morning_logout_end }}">
                      </div>
                    </div>

                    {{-- Afternoon Attendance --}}
                    <h6 class="text-primary mt-4 mb-3"><i class="bi bi-sunset me-1"></i> Afternoon Attendance Settings</h6>
                    <div class="row g-3">
                      <div class="col-md-6">
                        <label for="afternoon_login_start" class="form-label">Login Start</label>
                        <input type="time" id="afternoon_login_start" name="afternoon_login_start" class="form-control" value="{{ $settings->formatted_afternoon_login_start }}">
                      </div>
                      <div class="col-md-6">
                        <label for="afternoon_login_end" class="form-label">Login End</label>
                        <input type="time" id="afternoon_login_end" name="afternoon_login_end" class="form-control" value="{{ $settings->formatted_afternoon_login_end }}">
                      </div>
                      <div class="col-md-6">
                        <label for="afternoon_logout_start" class="form-label">Logout Start</label>
                        <input type="time" id="afternoon_logout_start" name="afternoon_logout_start" class="form-control" value="{{ $settings->formatted_afternoon_logout_start }}">
                      </div>
                      <div class="col-md-6">
                        <label for="afternoon_logout_end" class="form-label">Logout End</label>
                        <input type="time" id="afternoon_logout_end" name="afternoon_logout_end" class="form-control" value="{{ $settings->formatted_afternoon_logout_end }}">
                      </div>
                    </div>

                    {{-- Submit --}}
                      <div class="text-center mt-4">
                        <button type="submit" class="btn btn-labeled btn-primary">
                          <span class="btn-label"> <i class="bi bi-gear me-1"></i></span> Update Settings
                        </button>
                      </div>
                  </form>

              </div>
            </div>
          </div>
          </div>
    </div>
  </section>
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
  document.addEventListener('DOMContentLoaded', function () {
  // Get the stored active tab from local storage
  var activeTab = localStorage.getItem('activeTab');

  if (activeTab) {
      // Activate the stored tab
      var activeTabEl = document.querySelector('button[data-bs-target="' + activeTab + '"]');
      if (activeTabEl) {
          var tab = new bootstrap.Tab(activeTabEl);
          tab.show();
      }
  } else {
      // If no tab is stored, show the first tab
      var firstTabEl = document.querySelector('button[data-bs-toggle="tab"]');
      if (firstTabEl) {
          var firstTab = new bootstrap.Tab(firstTabEl);
          firstTab.show();
      }
  }

  // Store the active tab in local storage when the tab is shown
  var tabEl = document.querySelectorAll('button[data-bs-toggle="tab"]');

  tabEl.forEach(function (el) {
      el.addEventListener('shown.bs.tab', function (event) {
          localStorage.setItem('activeTab', event.target.getAttribute('data-bs-target'));
      });
  });
});

</script>

 @php
    $introSteps = [
      ['element' => '.add-category', 'intro' => 'Click this button to add a new category.'],
      ['element' => '.add-deduct', 'intro' => 'Click this button to add a deduction.'],
      ['element' => '.add-additional', 'intro' => 'Click this button to add an additional item or bonus.'],
      ['element' => '.attendance-settings', 'intro' => 'Manage attendance settings and configure fines for late or missing logins.']
    ];
    $tourKey = 'tour_dashboard';
  @endphp

@endsection