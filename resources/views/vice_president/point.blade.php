@extends('layouts.index')

@section('content')
<div class="card">
    <div class="card-title text-center">
      @if($activeCesa)
          <div class="top-header">
             <h1 class="top-header text-center mt-4">{{ $activeCesa->theme }}</h1>
        </div>
          <h2>CeSA Year <b>{{ $activeCesa->year }}</b> </h2>
      @else
          <h2 class="display-6 text-center mt-4">No active CESA Day</h2>
      @endif
    </div>
</div>
<div class="pagetitle">
    <h1>Team {{$team->name}}</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/home">Home</a></li>
        <li class="breadcrumb-item active">Team {{$team->name}}</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <section class="section dashboard">
    <div class="row">
         <!-- Recent Sales -->
         <div class="col-12">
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
              title: "Points updated successfully"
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

          <div class="card">
            <div class="card-body pt-3">
              <div class="filter">
                <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi-filter fs-4"></i></a>
                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow" m-2>
                    <li class="dropdown-header text-start">
                        <h6>Filter</h6>
                    </li>
                    <li>
                      <a class="dropdown-item" id="showLatest" href="?filter=latest">
                          Show latest
                      </a>
                    </li>
                    <li>
                        <a class="dropdown-item" id="showAll" href="?filter=all">
                            Show all
                        </a>
                    </li>
                   
                </ul>
            </div>
              <!-- Bordered Tabs -->
              <ul class="nav nav-tabs nav-tabs-bordered">

                <li class="nav-item">
                  <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#Deduction-Points">Deduction Points</button>
                </li>

                <li class="nav-item">
                  <button class="nav-link" data-bs-toggle="tab" data-bs-target="#Additional-Points">Additional Points</button>
                </li>
              </ul>
              <div class="tab-content pt-2">

                <div class="tab-pane fade show active Deduction-Points" id="Deduction-Points">

                   {{-- <!-- Deduction Modal -->
                <div class="modal fade" id="deductionModal" tabindex="-1" aria-labelledby="deductionModalLabel" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="createVenueModalLabel">Add Deduction</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        <form action="{{route('team-points.store')}}" method="POST">
                          @csrf
                          <input type="text" name="team_id" hidden value="{{$team->id}}" id="">
                            <div class="row g-3 align-items-center">
                                  <select class="form-control" id="reason" name="point_id" required>
                                    <option value="">--Select Deduction--</option>
                                    @foreach ($points as $point )
                                      @if($point->points_name == "deduction")
                                        <option value="{{ $point->id }}">{{ $point->name}} {{ number_format($point->points, 0, '.', ',') }} Points</option>
                                      @endif
                                    @endforeach
                                </select>
                                <input required type="number" name="quantity" id="" class="form-control" placeholder="Quantity">
                                 <textarea class="form-control" id="exampleFormControlTextarea1" placeholder="Remarks" name="remark" rows="3"></textarea>
                            </div>
                          <div class="text-center mt-3">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Save</button>
                            <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x"></i> Cancel</button>
                        </div>
                        </form>
                      </div>
                    </div>
                  </div>
                </div> --}}

                <!-- Deduction Points Modal -->
                  <div class="modal fade" id="deductionModal" tabindex="-1" aria-labelledby="deductionModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content border-0 shadow">
                        <div class="modal-header bg-danger text-white">
                          <h5 class="modal-title" id="deductionModalLabel">
                            <i class="bi bi-dash-circle me-2"></i>Add Deduction Points
                          </h5>
                          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                          <div class="alert alert-warning d-flex align-items-center mb-4">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <div>
                              Deducting points from <strong>{{ $team->name }}</strong> ({{ $team->division }} Division)
                            </div>
                          </div>
                          
                          <form action="{{ route('team-points.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="team_id" value="{{ $team->id }}">
                            
                            <div class="mb-4">
                              <label for="deduction_point_id" class="form-label fw-bold text-start">Select Deduction Type</label>
                              <div class="input-group">
                                <span class="input-group-text bg-danger text-white">
                                  <i class="bi bi-exclamation-triangle"></i>
                                </span>
                                <select class="form-select" id="deduction_point_id" name="point_id" required>
                                  <option value="" disabled selected>-- Select Deduction Type --</option>
                                  @foreach ($points as $point)
                                    @if($point->points_name == "deduction")
                                      <option value="{{ $point->id }}" data-points="{{ $point->points }}">
                                        {{ $point->name }} (-{{ number_format($point->points, 0, '.', ',') }} Points)
                                      </option>
                                    @endif
                                  @endforeach
                                </select>
                              </div>
                            </div>
                            
                            <div class="mb-4">
                              <label for="deduction_quantity" class="form-label fw-bold text-start">Quantity</label>
                              <div class="input-group">
                                <span class="input-group-text bg-danger text-white">
                                  <i class="bi bi-hash"></i>
                                </span>
                                <input type="number" class="form-control" id="deduction_quantity" name="quantity" placeholder="Enter quantity" min="1" required>
                              </div>
                              <div class="form-text mt-2" id="deductionPreview">
                                <i class="bi bi-calculator me-1"></i>
                                Select a deduction type to see total calculation
                              </div>
                            </div>
                            
                            <div class="mb-4">
                              <label for="deduction_remark" class="form-label fw-bold text-start">Reason for Deduction</label>
                              <div class="input-group">
                                <span class="input-group-text bg-danger text-white">
                                  <i class="bi bi-chat-text"></i>
                                </span>
                                <textarea class="form-control" id="deduction_remark" name="remark" rows="3" placeholder="Explain the reason for this deduction..." required></textarea>
                              </div>
                              <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>
                                Please provide a clear reason for the deduction
                              </div>
                            </div>
                            
                            <div class="text-center mt-4">
                              <button type="submit" class="btn btn-danger px-4 py-2">
                                <i class="bi bi-dash-circle me-2"></i> Apply Deduction
                              </button>
                              <button type="reset" class="btn btn-secondary px-4 py-2 ms-2" data-bs-dismiss="modal">
                                <i class="bi bi-x me-2"></i> Cancel
                              </button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                  </div>

                  <script>
                    document.addEventListener('DOMContentLoaded', function() {
                      const deductionSelect = document.getElementById('deduction_point_id');
                      const deductionQuantity = document.getElementById('deduction_quantity');
                      const deductionPreview = document.getElementById('deductionPreview');
                      
                      function updateDeductionPreview() {
                        const selectedOption = deductionSelect.options[deductionSelect.selectedIndex];
                        const quantity = deductionQuantity.value || 0;
                        
                        if (selectedOption && selectedOption.value) {
                          const pointValue = parseInt(selectedOption.dataset.points);
                          const totalDeduction = pointValue * quantity;
                          
                          deductionPreview.innerHTML = `
                            <i class="bi bi-calculator me-1"></i>
                            <span class="fw-bold">${quantity} × ${pointValue.toLocaleString()} = </span>
                            <span class="fw-bold text-danger fs-5">-${totalDeduction.toLocaleString()} points</span>
                          `;
                        } else {
                          deductionPreview.innerHTML = `
                            <i class="bi bi-calculator me-1"></i>
                            Select a deduction type to see total calculation
                          `;
                        }
                      }
                      
                      deductionSelect.addEventListener('change', updateDeductionPreview);
                      deductionQuantity.addEventListener('input', updateDeductionPreview);
                    });
                  </script>

                  <button type="button" class="btn btn-labeled btn-danger mt-3" data-bs-toggle="modal" data-bs-target="#deductionModal">
                    <span class="btn-label"><i class="bi-patch-minus"></i></span> Deduction Points
                  </button>

                  {{-- <table class="table">
                    <thead>
                      <tr>
                        <th>Name</th>
                        <th>Points</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Date</th>
                        <th>Remarks</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      @php
                          $additionalPoints = $pointTeams->filter(function ($pointTeam) {
                              return $pointTeam->point->points_name === 'deduction';
                          });
                      @endphp
              
                      @if ($additionalPoints->isEmpty())
                          <tr>
                              <td colspan="6" class="text-center">No entries data today</td>
                          </tr>
                      @else
                      @foreach ($pointTeams as $pointTeam)
                          @if ($pointTeam->point->points_name === 'deduction')
                              <tr>
                                  <td>{{ $pointTeam->point->name }}</td>
                                  <td>{{ number_format($pointTeam->points, 0, '.', ',') }}</td>
                                  <td>x{{ $pointTeam->quantity }}</td>
                                  <td>{{ number_format($pointTeam->total, 0, '.', ',') }}</td>
                                  <td>{{ $pointTeam->date }}</td>
                                  <td>{{ $pointTeam->remark }}</td>
                                  <td>
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $pointTeam->id }}" data-bs-toggle="tooltip" title="Edit Venue">
                                      <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <a onclick="deleteAlert(event)" data-bs-toggle="tooltip" title="Delete Points" href="{{ url('points_team_delete',$pointTeam->id) }}" class="btn btn-danger"> <i class="bi bi-trash"></i></a>
                                  </td>

                                    <!-- Edit Modal -->
                                    <div class="modal fade" id="editModal{{ $pointTeam->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $pointTeam->id }}" aria-hidden="true">
                                      <div class="modal-dialog">
                                          <div class="modal-content">
                                              <div class="modal-header">
                                                  <h5 class="modal-title" id="editModalLabel{{ $pointTeam->id }}">Edit Quantity for {{ $pointTeam->point->name }}</h5>
                                                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                              </div>
                                              <div class="modal-body">
                                                  <form action="{{ route('team-points.update', $pointTeam->id) }}" method="POST">
                                                      @csrf
                                                      @method('PUT')
                                                      <div class="mb-3">
                                                          <label for="quantity{{ $pointTeam->id }}" class="form-label">Quantity</label>
                                                          <input type="number" class="form-control" id="quantity{{ $pointTeam->id }}" name="quantity" value="{{ $pointTeam->quantity }}">
                                                          
                                                      </div>
                                                      <div class="mb-3">
                                                         <textarea class="form-control" id="exampleFormControlTextarea1" placeholder="Remarks" name="remark" rows="3">{{ $pointTeam->remark }}</textarea>
                                                      </div>
                                                      <div class="modal-footer">
                                                          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                          <button type="submit" class="btn btn-primary">Save changes</button>
                                                      </div>
                                                  </form>
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                 
                              </tr>
                          @endif
                      @endforeach
                      @endif
                    </tbody>
                  </table> --}}

                  <div class="card border-0 shadow-sm">
                      <div class="card-header bg-danger text-white">
                          <h5 class="mb-0">
                              <i class="bi bi-dash-circle me-2"></i>Deduction Points Records
                          </h5>
                      </div>
                      <div class="card-body p-0">
                          <div class="table-responsive">
                              <table class="table table-hover mb-0">
                                  <thead class="table-light">
                                      <tr>
                                          <th class="fw-bold"><i class="bi bi-exclamation-triangle me-1"></i>Name</th>
                                          <th class="fw-bold"><i class="bi bi-dash-circle me-1"></i>Points</th>
                                          <th class="fw-bold"><i class="bi bi-hash me-1"></i>Quantity</th>
                                          <th class="fw-bold"><i class="bi bi-calculator me-1"></i>Total</th>
                                          <th class="fw-bold"><i class="bi bi-calendar me-1"></i>Date</th>
                                          <th class="fw-bold"><i class="bi bi-chat-text me-1"></i>Remarks</th>
                                          <th class="fw-bold text-center"><i class="bi bi-gear me-1"></i>Action</th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                      @php
                                          $deductionPoints = $pointTeams->filter(function ($pointTeam) {
                                              return $pointTeam->point->points_name === 'deduction';
                                          });
                                      @endphp
                              
                                      @if ($deductionPoints->isEmpty())
                                          <tr>
                                              <td colspan="7" class="text-center py-5">
                                                  <div class="text-muted">
                                                      <i class="bi bi-shield-check display-1 text-success mb-3"></i>
                                                      <h5>No Deductions Today</h5>
                                                      <p class="mb-0">Great! No deduction points have been recorded for this team today.</p>
                                                  </div>
                                              </td>
                                          </tr>
                                      @else
                                          @foreach ($pointTeams as $pointTeam)
                                              @if ($pointTeam->point->points_name === 'deduction')
                                                  <tr class="align-middle">
                                                      <td>
                                                          <div class="d-flex align-items-center">
                                                              <div class="bg-danger bg-opacity-10 rounded-circle p-2 me-2">
                                                                  <i class="bi bi-exclamation-triangle text-danger"></i>
                                                              </div>
                                                              <span class="fw-medium">{{ $pointTeam->point->name }}</span>
                                                          </div>
                                                      </td>
                                                      <td>
                                                          <span class="badge bg-danger bg-opacity-75 px-3 py-2">
                                                              -{{ number_format($pointTeam->points, 0, '.', ',') }} pts
                                                          </span>
                                                      </td>
                                                      <td>
                                                          <span class="fw-bold text-danger">x{{ $pointTeam->quantity }}</span>
                                                      </td>
                                                      <td>
                                                          <span class="fw-bold text-danger fs-5">
                                                              -{{ number_format($pointTeam->total, 0, '.', ',') }}
                                                          </span>
                                                      </td>
                                                      <td>
                                                          <small class="text-muted">
                                                              <i class="bi bi-calendar-date me-1"></i>
                                                              {{ \Carbon\Carbon::parse($pointTeam->date)->format('M d, Y') }}
                                                          </small>
                                                      </td>
                                                      <td>
                                                          <span class="text-muted" title="{{ $pointTeam->remark }}">
                                                              {{ Str::limit($pointTeam->remark, 30) }}
                                                          </span>
                                                      </td>
                                                      <td class="text-center">
                                                          <div class="" role="group">
                                                              <button type="button" class="btn btn-sm btn-outline-warning " 
                                                                      data-bs-toggle="modal" 
                                                                      data-bs-target="#editDeductModal{{ $pointTeam->id }}" 
                                                                      title="Edit Deduction">
                                                                  <i class="bi bi-pencil-square"></i>
                                                              </button>
                                                              <button type="button" class="btn btn-sm btn-outline-danger" 
                                                                      onclick="deleteAlert(event)" 
                                                                      data-href="{{ url('points_team_delete',$pointTeam->id) }}" 
                                                                      title="Delete Deduction">
                                                                  <i class="bi bi-trash"></i>
                                                              </button>
                                                          </div>
                                                      </td>
                                                  </tr>

                                                  <!-- Edit Deduction Modal -->
                                                  <div class="modal fade" id="editDeductModal{{ $pointTeam->id }}" tabindex="-1" aria-labelledby="editDeductModalLabel{{ $pointTeam->id }}" aria-hidden="true">
                                                      <div class="modal-dialog modal-dialog-centered">
                                                          <div class="modal-content border-0 shadow">
                                                              <div class="modal-header bg-warning text-dark">
                                                                  <h5 class="modal-title" id="editDeductModalLabel{{ $pointTeam->id }}">
                                                                      <i class="bi bi-exclamation-triangle me-2"></i>Edit Deduction Points
                                                                  </h5>
                                                                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                              </div>
                                                              <div class="modal-body">
                                                                  <div class="alert alert-warning d-flex align-items-center mb-3">
                                                                      <i class="bi bi-exclamation-triangle me-2"></i>
                                                                      <div>
                                                                          <strong>{{ $pointTeam->point->name }}</strong> - {{ $pointTeam->points }} points deducted each
                                                                      </div>
                                                                  </div>
                                                                  
                                                                  <form action="{{ route('team-points.update', $pointTeam->id) }}" method="POST">
                                                                      @csrf
                                                                      @method('PUT')
                                                                      
                                                                      <div class="mb-3">
                                                                          <label for="quantityDeduct{{ $pointTeam->id }}" class="form-label fw-bold text-start">Quantity</label>
                                                                          <div class="input-group">
                                                                              <span class="input-group-text"><i class="bi bi-hash"></i></span>
                                                                              <input type="number" class="form-control" id="quantityDeduct{{ $pointTeam->id }}" 
                                                                                    name="quantity" value="{{ $pointTeam->quantity }}" min="1" required>
                                                                          </div>
                                                                          <div class="form-text">
                                                                              <i class="bi bi-calculator me-1"></i>
                                                                              Total Deduction: <span class="fw-bold text-danger" id="totalDeductPreview{{ $pointTeam->id }}">-{{ number_format($pointTeam->total, 0, '.', ',') }}</span> points
                                                                          </div>
                                                                      </div>
                                                                      
                                                                      <div class="mb-3">
                                                                          <label for="remarkDeduct{{ $pointTeam->id }}" class="form-label fw-bold text-start">Remarks</label>
                                                                          <div class="input-group">
                                                                              <span class="input-group-text"><i class="bi bi-chat-text"></i></span>
                                                                              <textarea class="form-control" id="remarkDeduct{{ $pointTeam->id }}" 
                                                                                        name="remark" rows="3" placeholder="Reason for deduction...">{{ $pointTeam->remark }}</textarea>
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

                                                  <script>
                                                      // Update total deduction preview when quantity changes
                                                      document.getElementById('quantityDeduct{{ $pointTeam->id }}').addEventListener('input', function() {
                                                          const quantity = this.value;
                                                          const points = {{ $pointTeam->points }};
                                                          const total = quantity * points;
                                                          document.getElementById('totalDeductPreview{{ $pointTeam->id }}').textContent = '-' + total.toLocaleString();
                                                      });
                                                  </script>
                                              @endif
                                          @endforeach
                                      @endif
                                  </tbody>
                              </table>
                          </div>
                      </div>
                  </div>

                  <script>
                      function deleteAlert(event) {
                          event.preventDefault();
                          
                          Swal.fire({
                              title: 'Delete Deduction?',
                              text: "This will remove the deduction from the team's record!",
                              icon: 'warning',
                              showCancelButton: true,
                              confirmButtonColor: '#3085d6',
                              cancelButtonColor: '#d33',
                              confirmButtonText: 'Yes, delete it!'
                          }).then((result) => {
                              if (result.isConfirmed) {
                                  window.location.href = event.target.closest('button').dataset.href;
                              }
                          });
                      }
                  </script>
                                    
                </div>

                <div class="tab-pane fade Additional-Points" id="Additional-Points">
                    {{-- <!-- Additional Modal -->
                  <div class="modal fade" id="additionalModal" tabindex="-1" aria-labelledby="additionalModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="createVenueModalLabel">Additional Points</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <form action="{{route('team-points.store')}}" method="POST">
                            @csrf
                            <input type="text" name="team_id" hidden value="{{$team->id}}" id="">
                              <div class="row g-3 align-items-center">
                                    <select class="form-control" id="reason" name="point_id" required>
                                      <option value="">--Select Additional--</option>
                                      @foreach ($points as $point )
                                        @if($point->points_name == "additional")
                                          <option value="{{ $point->id }}">{{ $point->name}} {{ number_format($point->points, 0, '.', ',') }} Points</option>
                                        @endif
                                      @endforeach
                                  </select>
                                  <input required type="number" name="quantity" id="" class="form-control" placeholder="Quantity">
                                   <textarea class="form-control" id="exampleFormControlTextarea1" placeholder="Remarks" name="remark" rows="3"></textarea>
                              </div>
                            <div class="text-center mt-3">
                              <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Save</button>
                              <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x"></i> Cancel</button>
                          </div>
                          </form>
                        </div>
                      </div>
                    </div>
                  </div> --}}

                  <!-- Additional Points Modal -->
                  <div class="modal fade" id="additionalModal" tabindex="-1" aria-labelledby="additionalModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content border-0 shadow">
                        <div class="modal-header bg-success text-white">
                          <h5 class="modal-title" id="additionalModalLabel">
                            <i class="bi bi-plus-circle me-2"></i>Add Additional Points
                          </h5>
                          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                          <div class="alert alert-success d-flex align-items-center mb-4">
                            <i class="bi bi-info-circle me-2"></i>
                            <div>
                              Adding points to <strong>{{ $team->name }}</strong> ({{ $team->division }} Division)
                            </div>
                          </div>
                          
                          <form action="{{ route('team-points.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="team_id" value="{{ $team->id }}">
                            
                            <div class="mb-4">
                              <label for="point_id" class="form-label fw-bold text-start">Select Additional Points</label>
                              <div class="input-group">
                                <span class="input-group-text bg-success text-white">
                                  <i class="bi bi-star-fill"></i>
                                </span>
                                <select class="form-select" id="point_id" name="point_id" required>
                                  <option value="" disabled selected>-- Select Additional Points Type --</option>
                                  @foreach ($points as $point)
                                    @if($point->points_name == "additional")
                                      <option value="{{ $point->id }}" data-points="{{ $point->points }}">
                                        {{ $point->name }} ({{ number_format($point->points, 0, '.', ',') }} Points)
                                      </option>
                                    @endif
                                  @endforeach
                                </select>
                              </div>
                            </div>
                            
                            <div class="mb-4">
                              <label for="quantity" class="form-label fw-bold text-start">Quantity</label>
                              <div class="input-group">
                                <span class="input-group-text bg-success text-white">
                                  <i class="bi bi-hash"></i>
                                </span>
                                <input type="number" class="form-control" id="quantity" name="quantity" placeholder="Enter quantity" min="1" required>
                              </div>
                              <div class="form-text mt-2" id="pointsPreview">
                                <i class="bi bi-calculator me-1"></i>
                                Select a point type to see total calculation
                              </div>
                            </div>
                            
                            <div class="mb-4">
                              <label for="remark" class="form-label fw-bold text-start">Remarks</label>
                              <div class="input-group">
                                <span class="input-group-text bg-success text-white">
                                  <i class="bi bi-chat-text"></i>
                                </span>
                                <textarea class="form-control" id="remark" name="remark" rows="3" placeholder="Add details about these additional points..."></textarea>
                              </div>
                            </div>
                            
                            <div class="text-center mt-4">
                              <button type="submit" class="btn btn-success px-4 py-2">
                                <i class="bi bi-plus-circle me-2"></i> Add Points
                              </button>
                              <button type="reset" class="btn btn-secondary px-4 py-2 ms-2" data-bs-dismiss="modal">
                                <i class="bi bi-x me-2"></i> Cancel
                              </button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                  </div>

                  <script>
                    document.addEventListener('DOMContentLoaded', function() {
                      const pointSelect = document.getElementById('point_id');
                      const quantityInput = document.getElementById('quantity');
                      const pointsPreview = document.getElementById('pointsPreview');
                      
                      function updatePointsPreview() {
                        const selectedOption = pointSelect.options[pointSelect.selectedIndex];
                        const quantity = quantityInput.value || 0;
                        
                        if (selectedOption && selectedOption.value) {
                          const pointValue = parseInt(selectedOption.dataset.points);
                          const totalPoints = pointValue * quantity;
                          
                          pointsPreview.innerHTML = `
                            <i class="bi bi-calculator me-1"></i>
                            <span class="fw-bold">${quantity} × ${pointValue.toLocaleString()} = </span>
                            <span class="fw-bold text-success fs-5">${totalPoints.toLocaleString()} points</span>
                          `;
                        } else {
                          pointsPreview.innerHTML = `
                            <i class="bi bi-calculator me-1"></i>
                            Select a point type to see total calculation
                          `;
                        }
                      }
                      
                      pointSelect.addEventListener('change', updatePointsPreview);
                      quantityInput.addEventListener('input', updatePointsPreview);
                    });
                  </script>

                  <button type="button" class="btn btn-labeled btn-success mt-3" data-bs-toggle="modal" data-bs-target="#additionalModal">
                    <span class="btn-label"><i class="bi-patch-plus"></i></span> Additional Points
                  </button>

                {{-- <table class="table">
                  <thead>
                    <tr>
                      <th>Name</th>
                      <th>Points</th>
                      <th>Quantity</th>
                      <th>Total</th>
                      <th>Date</th>
                      <th>Remarks</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    @php
                        $additionalPoints = $pointTeams->filter(function ($pointTeam) {
                            return $pointTeam->point->points_name === 'additional';
                        });
                    @endphp
            
                    @if ($additionalPoints->isEmpty())
                        <tr>
                            <td colspan="6" class="text-center">No entries data today</td>
                        </tr>
                    @else
                    @foreach ($pointTeams as $pointTeam)
                        @if ($pointTeam->point->points_name === 'additional')
                            <tr>
                                <td>{{ $pointTeam->point->name }}</td>
                                <td>{{ number_format($pointTeam->points, 0, '.', ',') }}</td>
                                <td>x{{ $pointTeam->quantity }}</td>
                                <td>{{ number_format($pointTeam->total, 0, '.', ',') }}</td>
                                <td>{{ $pointTeam->date }}</td>
                                <td>{{ $pointTeam->remark }}</td>
                                <td>
                                 
                                  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $pointTeam->id }}" data-bs-toggle="tooltip" title="Edit Venue">
                                    <i class="bi bi-pencil-square"></i>
                                  </button>

                                  <a onclick="deleteAlert(event)" data-bs-toggle="tooltip" title="Delete Points" href="{{ url('points_team_delete',$pointTeam->id) }}" class="btn btn-danger"> <i class="bi bi-trash"></i></a>
                                </td>

                                 <!-- Edit Modal -->
                                 <div class="modal fade" id="editModal{{ $pointTeam->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $pointTeam->id }}" aria-hidden="true">
                                  <div class="modal-dialog">
                                      <div class="modal-content">
                                          <div class="modal-header">
                                              <h5 class="modal-title" id="editModalLabel{{ $pointTeam->id }}">Edit Quantity for {{ $pointTeam->point->name }}</h5>
                                              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                          </div>
                                          <div class="modal-body">
                                              <form action="{{ route('team-points.update', $pointTeam->id) }}" method="POST">
                                                  @csrf
                                                  @method('PUT')
                                                  <div class="mb-3">
                                                      <label for="quantity{{ $pointTeam->id }}" class="form-label">Quantity</label>
                                                      <input type="number" class="form-control" id="quantity{{ $pointTeam->id }}" name="quantity" value="{{ $pointTeam->quantity }}">
                                                      
                                                  </div>
                                                  <div class="mb-3">
                                                      <textarea class="form-control" id="exampleFormControlTextarea1" placeholder="Remarks" name="remark" rows="3">{{ $pointTeam->remark }}</textarea>
                                                  </div>
                                                  <div class="modal-footer">
                                                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                      <button type="submit" class="btn btn-primary">Save changes</button>
                                                  </div>
                                              </form>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                            </tr>
                        @endif
                    @endforeach
                    @endif
                  </tbody>
                </table> --}}

                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-plus-circle me-2"></i>Additional Points Records
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="fw-bold"><i class="bi bi-tag me-1"></i>Name</th>
                                        <th class="fw-bold"><i class="bi bi-star me-1"></i>Points</th>
                                        <th class="fw-bold"><i class="bi bi-hash me-1"></i>Quantity</th>
                                        <th class="fw-bold"><i class="bi bi-calculator me-1"></i>Total</th>
                                        <th class="fw-bold"><i class="bi bi-calendar me-1"></i>Date</th>
                                        <th class="fw-bold"><i class="bi bi-chat-text me-1"></i>Remarks</th>
                                        <th class="fw-bold text-center"><i class="bi bi-gear me-1"></i>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $additionalPoints = $pointTeams->filter(function ($pointTeam) {
                                            return $pointTeam->point->points_name === 'additional';
                                        });
                                    @endphp
                            
                                    @if ($additionalPoints->isEmpty())
                                        <tr>
                                            <td colspan="7" class="text-center py-5">
                                                <div class="text-muted">
                                                    <i class="bi bi-inbox display-1 text-muted mb-3"></i>
                                                    <h5>No Additional Points Today</h5>
                                                    <p class="mb-0">No additional points have been recorded for this team today.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @else
                                        @foreach ($pointTeams as $pointTeam)
                                            @if ($pointTeam->point->points_name === 'additional')
                                                <tr class="align-middle">
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="bg-success bg-opacity-10 rounded-circle p-2 me-2">
                                                                <i class="bi bi-plus-circle text-success"></i>
                                                            </div>
                                                            <span class="fw-medium">{{ $pointTeam->point->name }}</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success bg-opacity-75 px-3 py-2">
                                                            +{{ number_format($pointTeam->points, 0, '.', ',') }} pts
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="fw-bold text-primary">x{{ $pointTeam->quantity }}</span>
                                                    </td>
                                                    <td>
                                                        <span class="fw-bold text-success fs-5">
                                                            +{{ number_format($pointTeam->total, 0, '.', ',') }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <small class="text-muted">
                                                            <i class="bi bi-calendar-date me-1"></i>
                                                            {{ \Carbon\Carbon::parse($pointTeam->date)->format('M d, Y') }}
                                                        </small>
                                                    </td>
                                                    <td>
                                                        <span class="text-muted" title="{{ $pointTeam->remark }}">
                                                            {{ Str::limit($pointTeam->remark, 30) }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="" role="group">
                                                            <button type="button" class="btn btn-sm btn-outline-primary" 
                                                                    data-bs-toggle="modal" 
                                                                    data-bs-target="#editModal{{ $pointTeam->id }}" 
                                                                    title="Edit Points">
                                                                <i class="bi bi-pencil-square"></i>
                                                            </button>
                                                            <button type="button" class="btn btn-sm btn-outline-danger" 
                                                                    onclick="deleteAlert(event)" 
                                                                    data-href="{{ url('points_team_delete',$pointTeam->id) }}" 
                                                                    title="Delete Points">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <!-- Edit Modal -->
                                                <div class="modal fade" id="editModal{{ $pointTeam->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $pointTeam->id }}" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content border-0 shadow">
                                                            <div class="modal-header bg-primary text-white">
                                                                <h5 class="modal-title" id="editModalLabel{{ $pointTeam->id }}">
                                                                    <i class="bi bi-pencil-square me-2"></i>Edit Additional Points
                                                                </h5>
                                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="alert alert-info d-flex align-items-center mb-3">
                                                                    <i class="bi bi-info-circle me-2"></i>
                                                                    <div>
                                                                        <strong>{{ $pointTeam->point->name }}</strong> - {{ $pointTeam->points }} points each
                                                                    </div>
                                                                </div>
                                                                
                                                                <form action="{{ route('team-points.update', $pointTeam->id) }}" method="POST">
                                                                    @csrf
                                                                    @method('PUT')
                                                                    
                                                                    <div class="mb-3">
                                                                        <label for="quantity{{ $pointTeam->id }}" class="form-label fw-bold text-start">Quantity</label>
                                                                        <div class="input-group">
                                                                            <span class="input-group-text"><i class="bi bi-hash"></i></span>
                                                                            <input type="number" class="form-control" id="quantity{{ $pointTeam->id }}" 
                                                                                  name="quantity" value="{{ $pointTeam->quantity }}" min="1" required>
                                                                        </div>
                                                                        <div class="form-text">
                                                                            <i class="bi bi-calculator me-1"></i>
                                                                            Total: <span class="fw-bold text-success" id="totalPreview{{ $pointTeam->id }}">{{ number_format($pointTeam->total, 0, '.', ',') }}</span> points
                                                                        </div>
                                                                    </div>
                                                                    
                                                                    <div class="mb-3">
                                                                        <label for="remark{{ $pointTeam->id }}" class="form-label fw-bold text-start">Remarks</label>
                                                                        <div class="input-group">
                                                                            <span class="input-group-text"><i class="bi bi-chat-text"></i></span>
                                                                            <textarea class="form-control" id="remark{{ $pointTeam->id }}" 
                                                                                      name="remark" rows="3" placeholder="Add remarks or notes...">{{ $pointTeam->remark }}</textarea>
                                                                        </div>
                                                                    </div>
                                                                    
                                                                    <div class="text-center mt-4">
                                                                        <button type="submit" class="btn btn-primary px-4">
                                                                            <i class="bi bi-save me-1"></i> Update Points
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

                                                <script>
                                                    // Update total preview when quantity changes
                                                    document.getElementById('quantity{{ $pointTeam->id }}').addEventListener('input', function() {
                                                        const quantity = this.value;
                                                        const points = {{ $pointTeam->points }};
                                                        const total = quantity * points;
                                                        document.getElementById('totalPreview{{ $pointTeam->id }}').textContent = total.toLocaleString();
                                                    });
                                                </script>
                                            @endif
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <script>
                    function deleteAlert(event) {
                        event.preventDefault();
                        
                        Swal.fire({
                            title: 'Are you sure?',
                            text: "You won't be able to revert this!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Yes, delete it!'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = event.target.closest('button').dataset.href;
                            }
                        });
                    }
                </script>
                   

              </div><!-- End Bordered Tabs -->

            </div>
          </div>
          </div>
          <!-- End Recent Sales -->
    </div>
    <script>
      function deleteAlert(ev) {
        ev.preventDefault();
        var urlToRedirect = ev.currentTarget.getAttribute('href');  
        console.log(urlToRedirect); 
        swal({
            title: "Are you sure to Delete this?",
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
   <style>
     @font-face {
        font-family: 'Freshman';
        src: url('/assets/fonts/Freshman.ttf') format('truetype');
    }

    .top-header h1 {
        font-family: 'Freshman', sans-serif;
        font-size: 100px;
        color: #008c7e;
        text-shadow: 5px 6px 2px rgba(0,0,0,0.3);
    }
   </style>
@endsection