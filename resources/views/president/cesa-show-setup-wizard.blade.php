@extends('layouts.index')

@section('content')
@php
    use Carbon\Carbon;
@endphp
<div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/home">Home</a></li>
            <li class="breadcrumb-item"><a href="">{{$cesa->theme}} CeSA Days</a></li>
        </ol>
    </nav>
</div><!-- End Page Title -->
<section class="section dashboard">
    <div class="step-progress">
        <div class="steps-container">
            <div class="step" data-step="1">
                <div class="icon"><i class="ri-user-location-fill"></i></div>
            </div>
            <div class="step" data-step="2">
                <div class="icon"><i class="ri-team-line"></i></div>
            </div>
            <div class="step" data-step="3">
                <div class="icon"><i class="bi-graph-up"></i></div>
            </div>
            <div class="step" data-step="4">
              <div class="icon"><i class="ri-checkbox-circle-line"></i></div>
            </div>
            
        </div>
    </div>

    <div id="step-content" class="call-to-action">
        <!-- Step 1 Content -->
        <div id="form-step1" class="step-content" data-step="1" style="display: none;">
          <section class="section dashboard">
              <div class="row">
                  <div class="col-12">
                      <div class="card overflow-auto">
                          <div class="card-body">
                            </script>
                              <!-- Event Table -->
                              <h5 class="card-title">List of Event past {{$cesa->theme}} CeSA Days</h5>
                              <table id="myTableCreated" class="table">
                                  <thead>
                                      <tr>
                                          <th scope="col">Event</th>
                                          <th scope="col">Category</th>
                                          <th scope="col">Facilitator</th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                      @foreach ($cesa->createdEvents as $createdEvent)
                                          <tr>
                                              <td>{{ $createdEvent->getEvent->name }}</td>
                                              <td>
                                                @if($createdEvent->getEvent->category->name == "Major Game")
                                                  <span class="badge bg-primary">{{ $createdEvent->getEvent->category->name }}</span>
                                                @elseif($createdEvent->getEvent->category->name== "Minor Game")
                                                    <span class="badge bg-warning">{{ $createdEvent->getEvent->category->name }}</span>
                                                @elseif($createdEvent->getEvent->category->name == "Beach Game")
                                                    <span class="badge bg-success">{{ $createdEvent->getEvent->category->name }}</span>
                                                @endif
                                              </td>
                                              <td>
                                                  @if ($createdEvent->getFacilitator)
                                                    {{ $createdEvent->getFacilitator->name }}
                                                  @else
                                                      <span class="badge bg-danger">No Facilitator</span>
                                                  @endif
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
            <div class="cta-buttons mb-3">
              <button type="submit" id="next-btn-1" class="cta-btn btn btn-labeled"> <span class="btn-label"><i class="ri-arrow-go-forward-line" ></i></span>Next</button>
            </div>
        </div>
    
        <!-- Step 2 Content -->
        <div id="form-step2" class="step-content" data-step="2" style="display: none;">
            <section class="section dashboard">
                <div class="row">
                     <!-- Recent Sales -->
                     <div class="col-12">
                        <div class="card overflow-auto">
                          <div class="card-body">  
                            @foreach ($cesa->teams as $team)
                            <!-- View Members Modal -->
                            <div class="modal fade" id="teamMembersModal{{ $team->id }}" tabindex="-1" aria-labelledby="teamMembersModalLabel{{ $team->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content"> 
                                        <div class="modal-header">
                                            <h5 class="card-title" id="teamMembersModalLabel{{ $team->id }}">{{ $team->name }} Members</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            
                                            
                                                <table class="table datatable">
                                                    <thead>
                                                        <tr>
                                                            <th>Name</th>
                                                            <th>Gender</th>
                                                            <th>Grade Level</th>
                                                            <th>Division</th>
                                                            <th>Total Fines</th>
                                                        </tr>
                                                    </thead> 
                                                    <tbody>
                                                        @foreach ($team->members as $teamMember)
                                                            <tr>
                                                                <td>{{ $teamMember->name }}</td>
                                                                <td>{{ $teamMember->gender }}</td>
                                                                <td>{{ $teamMember->pivot->grade_level }}</td>
                                                                <td>{{ $teamMember->pivot->division }}</td>
                                                                <td>
                                                                   @php

                                                                $missedCount = 0;
                                                                $overallFines = 0;

                                                                $eventStartDate = Carbon::parse($startDate);
                                                                $eventEndDate = Carbon::parse($endDate);

                                                                $expectedDates = [];
                                                                for ($date = $eventStartDate->copy(); $date->lte($eventEndDate); $date->addDay()) {
                                                                    $expectedDates[] = $date->toDateString();
                                                                }

                                                                $allAttendances = $teamMember->teamMembers
                                                                    ->flatMap(fn($tm) => $tm->attendances);

                                                            foreach ($expectedDates as $date) {
                                                                $attendanceForDate = $allAttendances
                                                                    ->first(fn($attendance) => $attendance->date == $date);

                                                                if ($attendanceForDate) {
                                                                    // Check if all times are present
                                                                    $isComplete = !is_null($attendanceForDate->morning_login) &&
                                                                                !is_null($attendanceForDate->morning_logout) &&
                                                                                !is_null($attendanceForDate->afternoon_login) &&
                                                                                !is_null($attendanceForDate->afternoon_logout);

                                                                    if (!$isComplete) {
                                                                        $missedCount++;
                                                                        $overallFines += $amount;
                                                                    }
                                                                } else {
                                                                    // No attendance for that date at all
                                                                    $missedCount++;
                                                                    $overallFines += $amount;
                                                                }
                                                            }

                                                            @endphp

                                                            <p class="text-danger">Missed days: {{ $missedCount }}</p>
                                                            <p>Overall fines: ₱ <span class="text-danger">{{ number_format($overallFines, 2) }}</span></p>
                                                                </td>
                                                               
                                                            </tr>
                                                            
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            

                                            
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                    

                            <h5 class="card-title">List of Team past {{$cesa->theme}} CeSA Days</h5>
            
                            <table class="table datatable">
                              <thead>
                                <tr>
                                  <th scope="col">Image</th>
                                  <th scope="col">Name</th>
                                  <th scope="col">Division</th>
                                  <th scope="col">Team Leader</th>
                                  <th scope="col">Action</th>
                                </tr>
                              </thead>
                              <tbody>
                                @foreach ($cesa->teams as $team)
                                <tr>
                                    <td>
                                      @if($team->image)
                                          <img src="{{ asset('storage/' . $team->image) }}" width="50" height="50" alt="Team Image">
                                      @else
                                          No image
                                      @endif
                                    </td>
                                    <td>{{ $team->name }}</td>
                                    <td>
                                      @if($team->division == "Senior High")
                                        {{ $team->division }}
                                      @elseif($team->division == "Junior High")
                                         {{ $team->division }}
                                      @endif
                                    </td>
                                    <td>{{ $team->leader->name }}</td>
                                    
                                    <td>
                                        <button type="button" class="btn btn-labeled btn-warning" data-bs-toggle="modal" data-bs-target="#teamMembersModal{{ $team->id }}">
                                            <span class="btn-label"><i class="bi bi-eye"></i></span> Members Details
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                              </tbody>
                            </table>
            
                          </div>
                        
                        </div>
                      </div>
                      <!-- End Recent Sales -->
                </div>
              
                   
              </section>
            <div class="cta-buttons mb-3">
                <button type="submit" id="next-btn-4" class="cta-btn btn btn-labeled"> <span class="btn-label"><i class="ri-arrow-go-forward-line" ></i></span>Next</button>
                <button type="submit" id="prev-btn-2" class="cta-btn btn btn-labeled"> <span class="btn-label"><i class="ri-arrow-go-back-line" ></i></span>Previous</button>
            </div>
        </div>

        <div id="form-step3" class="step-content" data-step="3" style="display: none;">
            <section class="section">
                <style>
                    .rank-title {
                      font-family: 'Anton', sans-serif;
                      font-size: 48px;
                      color: #333;
                    }
                  </style>
                  
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                      <div class="container">
                                        <div class="card-title">
                                            Overall Team Rankings<p class="rank-title">{{$cesa->theme}}</p>
                                        </div>
                                      
                                        @foreach(['Junior High', 'Senior High'] as $division)
                                            <h4 class=" card-title text-center">{{ ucfirst($division) }} Division</h4>
                                            <table class="table">
                                                <thead>
                                                    <tr class="table-primary">
                                                        <th>Rank</th>
                                                        <th>Team</th>
                                                        <th>Total Points</th>
                                                        <th>Total Wins</th>
                                                        <th>Total Losses</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($rankings[$division] ?? [] as $index => $team)
                                                        <tr>
                                                            <td>Rank {{ $index + 1 }}</td>
                                                            <td><a href="{{ route('team.details', $team->id) }}">{{ $team->name }}</a></td>
                                                            <td>{{ number_format($team->total_points, 0, '.', ',') }}</td>
                                                            <td>{{ $team->total_wins }}</td>
                                                            <td>{{ $team->total_losses }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        @endforeach
                                    </div>
                                    </div>
                                  </div>
                            </div>
                        </div>
                    </div>
                    
                   
                </div>
            </section>
           
            <div class="cta-buttons mb-3">
                <button type="submit" id="next-btn-4" class="cta-btn btn btn-labeled"> <span class="btn-label"><i class="ri-arrow-go-forward-line" ></i></span>Next</button>
                <button type="submit" id="prev-btn-2" class="cta-btn btn btn-labeled"> <span class="btn-label"><i class="ri-arrow-go-back-line" ></i></span>Previous</button>
            </div>
        </div>

        <div id="form-step4" class="step-content" data-step="4" style="display: none;">
         <section class="section">
          <div class="row">
            <div class="col-12">
              <div class="card overflow-auto">
                <div class="card-body">
                  <script>
                    function startCesas(ev) {
                        ev.preventDefault(); // Prevent the default action
                
                        Swal.fire({
                            title: 'Set CeSA Days Active?',
                            text: "Set CeSA days will be active!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Yes, Set CeSA Days Active!',
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Submit the form
                                document.getElementById('startCesaForm').submit();
                
                                // Add a new then block for additional actions
                                swal({
                                    title: "Started!",
                                    text: "CeSA Days have been started.",
                                    icon: "success",
                                }).then((willStart) => {
                                    if (willStart) {
                                        window.location.href = urlToRedirect;
                                    }
                                });
                            }
                        });
                    }
                
                    document.addEventListener('DOMContentLoaded', function() {
                        document.querySelectorAll('.start-cesa-link').forEach(function(link) {
                            link.addEventListener('click', function(event) {
                                event.preventDefault();
                                $('#startCesaModal').modal('show');
                            });
                        });
                    });
                </script>

                  <h5 class="card-title">Status: <span>Completed</span>   </h5>
                    
                    <form id="startCesaForm" action="{{ route('cesa.setActive', $cesa->id) }}" method="POST">
                      @csrf
                      <div class="text-center">
                        <button type="button" class="btn btn-labeled btn-primary" onclick="startCesas(event)"> <span class="btn-label"><i class="bi bi-check2-circle"></i></span>Set CeSA Days Active</button>
                      </div>
                    </form>
                </div>
              </div>
            </div>
          </div>
         </section>
            <div class="cta-buttons mb-3">
                <button type="submit" id="prev-btn-2" class="cta-btn btn btn-labeled"> <span class="btn-label"><i class="ri-arrow-go-back-line" ></i></span>Previous</button>
            </div>
        </div>

       
    </div>

    <style>
        .step-progress {
       display: flex;
       justify-content: center;
       margin-bottom: 30px;
     }
   
     .steps-container {
         display: flex;
         justify-content: space-between;
         width: 60%;
         position: relative;
     }
   
     .steps-container::before {
         content: '';
         position: absolute;
         top: 50%;
         left: 0;
         right: 0;
         height: 2px;
         background-color: #ccc;
         z-index: 0;
     }
   
     .step {
         position: relative;
         text-align: center;
         z-index: 1;
         cursor: pointer;
     }
   
     .step.active .icon {
         color: #0d6efd;
         border-color: #0d6efd;
     }
   
     .step .icon {
         background-color: white;
         border: 2px solid #ccc;
         border-radius: 50%;
         width: 50px;
         height: 50px;
         display: flex;
         align-items: center;
         justify-content: center;
         font-size: 24px;
         color: #999;
         transition: all 0.3s;
     }
   
     .step .icon i {
         pointer-events: none;
     }
   
     .step.active .icon {
         background-color: #0d6efd;
         color: white;
     }
   
     .call-to-action {
         color: white;
         padding: 20px;
         border-radius: 5px;
         position: relative;
     }
   
     .call-to-action h2 {
         margin-bottom: 20px;
     }
   
     .cta-content h3 {
         font-size: 24px;
     }
   
     .cta-btn {
   
         float: right;
     }
   
     .cta-btn:hover {
         background-color: #004080;
     }
   
   </style>

<script>
    const steps = document.querySelectorAll('.step');
    const stepContents = document.querySelectorAll('.step-content');
    let currentStep = 1;
  
    function updateStepUI() {
      // Update step progress UI
      steps.forEach(step => {
          const stepNumber = parseInt(step.getAttribute('data-step'));
          if (stepNumber <= currentStep) {
              step.classList.add('active');
          } else {
              step.classList.remove('active');
          }
      });
  
      // Show/Hide the relevant step content
      stepContents.forEach(content => {
          const stepNumber = parseInt(content.getAttribute('data-step'));
          content.style.display = stepNumber === currentStep ? 'block' : 'none';
      });
  
      // Hide "Previous" button on the first step
      const prevBtn = document.querySelector(`#prev-btn-${currentStep}`);
      if (currentStep > 1 && prevBtn) {
          prevBtn.style.display = 'inline-block';
      } else if (prevBtn) {
          prevBtn.style.display = 'none';
      }
  }
  
    function addEventListeners() {
        // Add event listeners for next buttons
        document.querySelectorAll('[id^="next-btn-"]').forEach(button => {
            button.addEventListener('click', () => {
                if (currentStep < steps.length) {
                    currentStep++;
                    updateStepUI();
                } else {
                    alert('Process Completed!');
                }
            });
        });
  
        // Add event listeners for previous buttons
        document.querySelectorAll('[id^="prev-btn-"]').forEach(button => {
            button.addEventListener('click', () => {
                if (currentStep > 1) {
                    currentStep--;
                    updateStepUI();
                }
            });
        });
    }
  
    // Initialize the UI and event listeners
    updateStepUI();
    addEventListeners();
  </script>
  
<!-- Script to initialize DataTable -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
      const myTable = document.querySelector("#myTableCreated");
      const dataTable = new simpleDatatables.DataTable(myTable);
  });
</script>

</section>
@endsection
