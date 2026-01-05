@extends('layouts.index')

@section('content')
    @php
        use Carbon\Carbon;
    @endphp
    <div class="card">
        <div class="card-title text-center">
            @if ($activeCesa)
                <div class="top-header">
                    <h1 class="top-header text-center mt-4">{{ $activeCesa->theme }}</h1>
                </div>
                <form id="endCesaForm" action="{{ route('end.cesa') }}" method="POST">
                    @csrf
                    <div class="text-center">
                        <button type="button" class="end-stream-btn end-cesa " onclick="endCesas(event)">End CeSA Days</button>
                    </div>

                </form>
            @else
                <form id="startCesaForm" action="{{ route('start.cesa') }}" method="POST">
                    @csrf
                    <div class="text-center">
                        <button type="button" class="start-stream-btn" onclick="startCesas(event)">Start CeSA Days</button> <br>
                        <small>To start the CeSA click <i>"Start CeSA Days"</i> </small>
                    </div>

                </form>
            @endif

        </div>
    </div>
    <div class="pagetitle">
        <h1>Setup CeSA Days</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/home">Home</a></li>
                <li class="breadcrumb-item active">Setup CeSA Days</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->
    <div id="toast">Team creation supports only even team sizes (4, 6, 8). Adjust accordingly.</div>

    <div class="card p-3">
        <div class="section">

            @if (session('error'))
                <div class="alert alert-danger mt-2">
                    {{ session('error') }}
                </div>
            @endif

            @session('success-added-event')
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
                        title: "Events added successfully"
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
                        title: "Team Created successfully"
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
                        title: "Team Edited successfully"
                    });
                </script>
            @endsession

            @session('success-shuffle')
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
                        title: "Student Assigned Team successfully"
                    });
                </script>
            @endsession

            @if ($errors->any())
                <div class="alert alert-danger mt-3">
                    @foreach ($errors->all() as $error)
                        {{ $error }}
                    @endforeach
                </div>
            @endif

            @session('success-add-member-manually')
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
                        title: "Student Assigned Team successfully"
                    });
                </script>
            @endsession

            @session('success-reassign-member')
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
                        title: "Student Reassigned Team successfully"
                    });
                </script>
            @endsession



            <!-- Toasts for Success Messages -->
            <!-- Success Toast Notifications -->
            @session('success-assign-facilitator')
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
                        title: "Facilitator assigned successfully"
                    });
                </script>
            @endsession

            @session('error-deleting-event')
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
                        icon: "error",
                        title: "Cannot delete this record because it is referenced by another record."
                    });
                </script>
            @endsession

            {{-- <button type="button" class="btn btn-labeled btn-primary add-team" data-bs-toggle="modal"
                data-bs-target="#addTeamModal">
                <span class="btn-label"><i class="bi bi-plus"></i></span> Add Team
            </button> --}}
            
           
            {{-- <a href="#" class="btn btn-labeled btn-primary distribute-members-link distribution-members">
                <span class="btn-label"><i class="bi bi-diagram-3-fill"></i></span> Distribute Members
            </a> --}}

            {{-- <!-- Button to Open the Modal for Resetting Team Members -->
            <a href="#" class="btn btn-labeled btn-danger reset-members-link reset-distributions">
                <span class="btn-label"><i class="bi bi-arrow-repeat"></i></span> Reset Distributions
            </a> --}}
            <div class="d-flex flex-wrap gap-2 mb-4">
                <div class="dropdown">
                    <button class="btn btn-labeled btn-primary dropdown-toggle" type="button" id="addTeamDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="btn-label"><i class="bi bi-plus"></i></span> Add Team
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="addTeamDropdown">
                        <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#addTeamModal">✚ Add New Team</a></li>
                        <li><a class="dropdown-item distribute-members-link distribution-members" href="#">🔀 Distribute Members</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item reset-members-link reset-distributions" href="#">🛑 Reset Distributions</a></li>
                    </ul>
                </div>
                <!-- Events Modal Trigger Button -->
                <a href="#" id="openEventsModal" class="btn btn-labeled btn-success shadow-sm">
                    <span class="btn-label"><i class="bi bi-calendar-plus me-2"></i></span>Add CeSA Events
                </a>

            </div>
            <script>
                document.getElementById('openEventsModal').addEventListener('click', function (e) {
                    e.preventDefault();
                    var modal = new bootstrap.Modal(document.getElementById('eventsModal'));
                    modal.show();
                });
            </script>


            <h5 class="card-title">List of Team</h5>
            <h2 class="text-center">SENIOR HIGH DIVISION</h2>
            <div class="game-cards">
                @php
                    $colors = ['purple', 'orange', 'teal', 'blue', 'red'];
                @endphp

                @foreach ($teams as $index => $team)
                    @if ($team->division === 'Senior High')
                        @php
                            $color = $colors[$index % count($colors)];
                        @endphp

                        <div class="game-card  {{ $color }} open-edit-modal" data-bs-toggle="modal"
                            data-bs-target="#editTeamModal{{ $team->id }}" style="cursor: pointer;">
                            <div class="card-content">

                                @if ($team->members_count > 0)
                                @else
                                    <!-- Show the delete button only if there are no members -->
                                    <a onclick="deleteAlert(event)" href="{{ url('team_delete', $team->id) }}"
                                        class="card-close" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                        data-bs-original-title="Delete Team">
                                        <i class="bi bi-x-circle-fill"></i> <!-- Bootstrap Icon -->
                                    </a>
                                @endif

                                <div class="game-img">
                                    @if ($team->image)
                                        <img src="{{ asset('storage/' . $team->image) }}" width="50" height="50"
                                            alt="Team Image">
                                    @else
                                        No image
                                    @endif
                                </div>
                                <h3>{{ $team->name }}</h3>
                                <p class="m-auto"><i class="bi bi-person-badge-fill"></i> {{ $team->leader->name }}</p>

                            </div>
                            <a href="#" class="text-white m-1 view-members-link" data-bs-toggle="modal"
                                data-bs-target="#teamMembersModal{{ $team->id }}">
                                <i class="bi bi-eye"></i> View Members
                            </a>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
        <div class="section mt-5">
            <h2 class="text-center">JUNIOR HIGH DIVISION</h2>
            <div class="game-cards">
                @php
                    $colors = ['purple', 'orange', 'teal', 'blue', 'red'];
                @endphp

                @foreach ($teams as $index => $team)
                    @if ($team->division === 'Junior High')
                        @php
                            $color = $colors[$index % count($colors)];
                        @endphp
                        <div class="game-card  {{ $color }} open-edit-modal" data-bs-toggle="modal"
                            data-bs-target="#editTeamModal{{ $team->id }}" style="cursor: pointer;">
                            <div class="card-content">
                                @if ($team->members_count > 0)
                                @else
                                    <!-- Show the delete button only if there are no members -->
                                    <a onclick="deleteAlert(event)" href="{{ url('team_delete', $team->id) }}"
                                        class="card-close" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                        data-bs-original-title="Delete Team">
                                        <i class="bi bi-x-circle-fill"></i> <!-- Bootstrap Icon -->
                                    </a>
                                @endif
                                <div class="game-img">
                                    @if ($team->image)
                                        <img src="{{ asset('storage/' . $team->image) }}" width="50" height="50"
                                            alt="Team Image">
                                    @else
                                        No image
                                    @endif
                                </div>
                                <h3>{{ $team->name }}</h3>
                                <p class="m-auto"><i class="bi bi-person-badge-fill"></i> {{ $team->leader->name }}</p>
                            </div>
                            <a href="#" class="text-white m-1 view-members-link" data-bs-toggle="modal"
                                data-bs-target="#teamMembersModal{{ $team->id }}">
                                <i class="bi bi-eye"></i> View Members
                            </a>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    {{-- <!-- Edit Event Modal -->
    @foreach ($createdEvents as $createdEvent)
        <div class="modal fade" id="editEventModal{{ $createdEvent->id }}" tabindex="-1"
            aria-labelledby="editEventModalLabel{{ $createdEvent->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="card-title text-center"><span>Event Name | </span>{{ $createdEvent->getEvent->name }}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">

                        <form action="{{ route('created_events.assign') }}" method="POST">
                            @csrf
                            <div class="modal-body">

                                <div>
                                    <div class="card-header custom-header mb-3 fw-bold">Facilitator Account Details</div>
                                    <div class="">
                                        <div class="row mb-3">
                                            <div class="col-md-12">
                                                <input type="hidden" name="event_id" value="{{ $createdEvent->id }}">
                                                <div class="mb-3">
                                                    <label for="facilitator" class="form-label">Facilitator</label><br>
                                                    <i><small>Search only among the students you have imported or
                                                            added.</small></i>

                                                    <input type="text" class="form-control facilitator-input"
                                                        id="facilitator{{ $createdEvent->id }}" name="facilitator"
                                                        placeholder="Search for facilitator..."
                                                        value="{{ $createdEvent->getFacilitator ? $createdEvent->getFacilitator->name : '' }}"
                                                        required>
                                                    <input type="hidden" id="facilitator_id{{ $createdEvent->id }}"
                                                        name="facilitator_id"
                                                        value="{{ $createdEvent->facilitator_id }}">
                                                        <h5>{{ $createdEvent->facilitator_id }}</h5>

                                                </div>
                                                <div id="facilitatorResults{{ $createdEvent->id }}"
                                                    class="list-group facilitator-results"></div>

                                                <div class="mb-3">
                                                    <label for="teamName" class="form-label">Email</label>
                                                    <input type="email" class="form-control" name="facilitator_email"
                                                        value="{{ $createdEvent->facilitator ? $createdEvent->facilitator->email : '' }}"
                                                        placeholder="email" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label for="teamName" class="form-label">Enter Password</label>
                                                    <input type="password" class="form-control" id="teamName"
                                                        name="facilitator_password" placeholder="password">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="text-center">
                                    <button type="submit" class="btn btn-labeled btn-primary"><span class="btn-label"><i
                                                class="bi bi-save"></i></span> Save</button>
                                    <button type="reset" class="btn btn-labeled btn-secondary"
                                        data-bs-dismiss="modal"><span class="btn-label"><i class="bi bi-x"></i></span>
                                        Cancel</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach --}}

    <!-- Edit Event Modal -->
    @foreach ($createdEvents as $createdEvent)
        <div class="modal fade" id="editEventModal{{ $createdEvent->id }}" tabindex="-1"
            aria-labelledby="editEventModalLabel{{ $createdEvent->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content border-0 shadow">
                    <!-- Modal Header -->
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="editEventModalLabel{{ $createdEvent->id }}">
                            <i class="bi bi-calendar-event me-2"></i>Edit Event: {{ $createdEvent->getEvent->name }}
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <!-- Modal Body -->
                    <div class="modal-body p-0">
                        <!-- Event Information Display -->
                        <div class="bg-light p-3 border-bottom">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                    <i class="bi bi-info-circle text-primary"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold">Event Information</h6>
                                    <div class="d-flex flex-wrap gap-2">
                                        <span class="badge bg-primary">{{ $createdEvent->getEvent->name }}</span>
                                        @if($createdEvent->getEvent->category)
                                            <span class="badge bg-secondary">{{ $createdEvent->getEvent->category->name }}</span>
                                        @endif
                                        <span class="badge {{ $createdEvent->getFacilitator ? 'bg-success' : 'bg-warning' }}">
                                            {{ $createdEvent->getFacilitator ? 'Facilitator Assigned' : 'No Facilitator' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <form action="{{ route('created_events.assign') }}" method="POST" id="editEventForm{{ $createdEvent->id }}">
                            @csrf
                            <input type="hidden" name="event_id" value="{{ $createdEvent->id }}">
                            
                            <!-- Facilitator Assignment Section -->
                            <div class="p-4">
                                <div class="card border-success">
                                    <div class="card-header bg-success bg-opacity-10">
                                        <h6 class="mb-0 fw-bold text-success">
                                            <i class="bi bi-person-badge me-2"></i>Facilitator Assignment
                                        </h6>
                                        <small class="text-muted">Assign a facilitator to manage this event</small>
                                    </div>
                                    <div class="card-body">
                                        <!-- Current Facilitator Display -->
                                        @if($createdEvent->getFacilitator)
                                            <div class="alert alert-success d-flex align-items-center mt-3 mb-3">
                                                <i class="bi bi-check-circle-fill me-2"></i>
                                                <div>
                                                    <strong>Current Facilitator:</strong> {{ $createdEvent->getFacilitator->name }}
                                                    <br><small class="text-muted">{{ $createdEvent->facilitator->email ?? 'No email set' }}</small>
                                                </div>
                                            </div>
                                        @else
                                            <div class="alert alert-warning d-flex align-items-center mt-3 mb-3">
                                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                                <div>
                                                    <strong>No Facilitator Assigned</strong>
                                                    <br><small>Please assign a facilitator to manage this event</small>
                                                </div>
                                            </div>
                                        @endif

                                        <div class="row g-3">
                                            <!-- Facilitator Search -->
                                            <div class="col-12">
                                                <label for="facilitator{{ $createdEvent->id }}" class="form-label fw-bold">
                                                    <i class="bi bi-search text-success me-1"></i>Search Facilitator <span class="text-danger">*</span>
                                                </label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-success text-white">
                                                        <i class="bi bi-person-search"></i>
                                                    </span>
                                                    <input type="text" class="form-control facilitator-input"
                                                        id="facilitator{{ $createdEvent->id }}" name="facilitator"
                                                        placeholder="Type to search for facilitator..."
                                                        value="{{ $createdEvent->getFacilitator ? $createdEvent->getFacilitator->name : '' }}"
                                                        required autocomplete="off">
                                                </div>
                                                <input type="hidden" id="facilitator_id{{ $createdEvent->id }}"
                                                    name="facilitator_id" value="{{ $createdEvent->facilitator_id }}">
                                                
                                                <!-- Search Results -->
                                                <div id="facilitatorResults{{ $createdEvent->id }}" 
                                                    class="list-group facilitator-results mt-2" style="display: none;">
                                                    <!-- Search results will appear here -->
                                                </div>
                                                
                                                <div class="form-text">
                                                    <i class="bi bi-info-circle me-1"></i>
                                                    Search among imported students or staff members
                                                </div>
                                            </div>

                                            <!-- Email -->
                                            <div class="col-md-6">
                                                <label for="facilitatorEmail{{ $createdEvent->id }}" class="form-label fw-bold">
                                                    <i class="bi bi-envelope text-success me-1"></i>Email Address <span class="text-danger">*</span>
                                                </label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-success text-white">
                                                        <i class="bi bi-at"></i>
                                                    </span>
                                                    <input type="email" class="form-control" id="facilitatorEmail{{ $createdEvent->id }}"
                                                        name="facilitator_email"
                                                        value="{{ $createdEvent->facilitator ? $createdEvent->facilitator->email : '' }}"
                                                        placeholder="facilitator@example.com" required>
                                                </div>
                                                <div class="form-text">
                                                    <i class="bi bi-info-circle me-1"></i>
                                                    Login email for the facilitator
                                                </div>
                                            </div>

                                            <!-- Password -->
                                            <div class="col-md-6">
                                                <label for="facilitatorPassword{{ $createdEvent->id }}" class="form-label fw-bold">
                                                    <i class="bi bi-lock text-success me-1"></i>Password
                                                </label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-success text-white">
                                                        <i class="bi bi-key"></i>
                                                    </span>
                                                    <input type="password" class="form-control" id="facilitatorPassword{{ $createdEvent->id }}"
                                                        name="facilitator_password" placeholder="Enter new password">
                                                   
                                                </div>
                                                <div class="form-text">
                                                    <i class="bi bi-info-circle me-1"></i>
                                                    Leave empty to keep current password
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal Footer -->
                            <div class="modal-footer bg-light">
                                <div class="d-flex justify-content-between w-100 align-items-center">
                                    <div class="text-muted small">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Fields marked with <span class="text-danger">*</span> are required
                                    </div>
                                    <div>
                                        <button type="button" class="btn btn-outline-secondary me-2" data-bs-dismiss="modal">
                                            <i class="bi bi-x-circle me-1"></i>Cancel
                                        </button>
                                        <button type="submit" class="btn btn-success" id="saveBtn{{ $createdEvent->id }}">
                                            <i class="bi bi-check-circle me-1"></i>Save Changes
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    {{-- <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize facilitator search for each modal
            @foreach ($createdEvents as $createdEvent)
                initializeFacilitatorSearch({{ $createdEvent->id }});
            @endforeach
            
            function initializeFacilitatorSearch(eventId) {
                const facilitatorInput = document.getElementById('facilitator' + eventId);
                const facilitatorResults = document.getElementById('facilitatorResults' + eventId);
                const facilitatorIdInput = document.getElementById('facilitator_id' + eventId);
                const emailInput = document.getElementById('facilitatorEmail' + eventId);
                
                if (!facilitatorInput) return;
                
                let searchTimeout;
                
                facilitatorInput.addEventListener('input', function() {
                    const query = this.value.trim();
                    
                    clearTimeout(searchTimeout);
                    
                    if (query.length < 2) {
                        facilitatorResults.style.display = 'none';
                        facilitatorResults.innerHTML = '';
                        return;
                    }
                    
                    searchTimeout = setTimeout(() => {
                        // Show loading state
                        facilitatorResults.style.display = 'block';
                        facilitatorResults.innerHTML = `
                            <div class="list-group-item">
                                <div class="d-flex align-items-center">
                                    <div class="spinner-border spinner-border-sm me-2" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    <span>Searching for "${query}"...</span>
                                </div>
                            </div>
                        `;
                        
                        // Here you would make an AJAX call to search for facilitators
                        // For now, this is a placeholder
                        setTimeout(() => {
                            // Simulate search results
                            facilitatorResults.innerHTML = `
                                <div class="list-group-item list-group-item-action" data-id="1" data-name="John Doe" data-email="john@example.com">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3">
                                            <i class="bi bi-person text-success"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold">John Doe</div>
                                            <small class="text-muted">john@example.com</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="list-group-item list-group-item-action" data-id="2" data-name="Jane Smith" data-email="jane@example.com">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3">
                                            <i class="bi bi-person text-success"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold">Jane Smith</div>
                                            <small class="text-muted">jane@example.com</small>
                                        </div>
                                    </div>
                                </div>
                            `;
                            
                            // Add click handlers to search results
                            facilitatorResults.querySelectorAll('.list-group-item-action').forEach(item => {
                                item.addEventListener('click', function() {
                                    const id = this.dataset.id;
                                    const name = this.dataset.name;
                                    const email = this.dataset.email;
                                    
                                    facilitatorInput.value = name;
                                    facilitatorIdInput.value = id;
                                    emailInput.value = email;
                                    facilitatorResults.style.display = 'none';
                                    
                                    // Add validation styling
                                    facilitatorInput.classList.remove('is-invalid');
                                    facilitatorInput.classList.add('is-valid');
                                });
                            });
                        }, 500);
                    }, 300);
                });
                
                // Hide results when clicking outside
                document.addEventListener('click', function(e) {
                    if (!facilitatorInput.contains(e.target) && !facilitatorResults.contains(e.target)) {
                        facilitatorResults.style.display = 'none';
                    }
                });
                
                // Form submission
                const form = document.getElementById('editEventForm' + eventId);
                const saveBtn = document.getElementById('saveBtn' + eventId);
                
                if (form) {
                    form.addEventListener('submit', function(e) {
                        // Validate facilitator selection
                        if (!facilitatorIdInput.value) {
                            e.preventDefault();
                            facilitatorInput.classList.add('is-invalid');
                            
                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    title: 'Facilitator Required',
                                    text: 'Please select a facilitator from the search results.',
                                    icon: 'warning',
                                    confirmButtonText: 'OK'
                                });
                            } else {
                                alert('Please select a facilitator from the search results.');
                            }
                            return false;
                        }
                        
                        // Show loading state
                        saveBtn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Saving...';
                        saveBtn.disabled = true;
                    });
                }
            }
        });

        // Password toggle function
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'bi bi-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'bi bi-eye';
            }
        }

        // Reset modal when closed
        @foreach ($createdEvents as $createdEvent)
            document.getElementById('editEventModal{{ $createdEvent->id }}').addEventListener('hidden.bs.modal', function() {
                const form = document.getElementById('editEventForm{{ $createdEvent->id }}');
                const saveBtn = document.getElementById('saveBtn{{ $createdEvent->id }}');
                const facilitatorResults = document.getElementById('facilitatorResults{{ $createdEvent->id }}');
                
                // Reset button state
                saveBtn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Save Changes';
                saveBtn.disabled = false;
                
                // Hide search results
                facilitatorResults.style.display = 'none';
                
                // Remove validation classes
                const inputs = form.querySelectorAll('.form-control');
                inputs.forEach(input => {
                    input.classList.remove('is-valid', 'is-invalid');
                });
            });
        @endforeach
    </script> --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize facilitator search for each modal
            @foreach ($createdEvents as $createdEvent)
                initializeFacilitatorSearch({{ $createdEvent->id }});
            @endforeach
            
            function initializeFacilitatorSearch(eventId) {
                const facilitatorInput = document.getElementById('facilitator' + eventId);
                const facilitatorResults = document.getElementById('facilitatorResults' + eventId);
                const facilitatorIdInput = document.getElementById('facilitator_id' + eventId);
                const emailInput = document.getElementById('facilitatorEmail' + eventId);
                
                if (!facilitatorInput) return;
                
                let searchTimeout;
                
                facilitatorInput.addEventListener('input', function() {
                    const query = this.value.trim();
                    
                    clearTimeout(searchTimeout);
                    
                    if (query.length < 2) {
                        facilitatorResults.style.display = 'none';
                        facilitatorResults.innerHTML = '';
                        // Clear hidden inputs when search is cleared
                        facilitatorIdInput.value = '';
                        if (emailInput) emailInput.value = '';
                        return;
                    }
                    
                    searchTimeout = setTimeout(() => {
                        // Show loading state
                        facilitatorResults.style.display = 'block';
                        facilitatorResults.innerHTML = `
                            <div class="list-group-item">
                                <div class="d-flex align-items-center">
                                    <div class="spinner-border spinner-border-sm me-2" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    <span>Searching for "${query}"...</span>
                                </div>
                            </div>
                        `;
                        
                        // Make AJAX call to search for facilitators
                        fetch(`/search-facilitators?query=${encodeURIComponent(query)}`)
                            .then(response => response.json())
                            .then(data => {
                                facilitatorResults.innerHTML = '';
                                
                                if (data.length === 0) {
                                    facilitatorResults.innerHTML = `
                                        <div class="list-group-item text-center text-muted">
                                            <i class="bi bi-search me-2"></i>
                                            No facilitators found for "${query}"
                                        </div>
                                    `;
                                } else {
                                    data.forEach(facilitator => {
                                        const item = document.createElement('div');
                                        item.className = 'list-group-item list-group-item-action';
                                        item.style.cursor = 'pointer';
                                        item.dataset.id = facilitator.id;
                                        item.dataset.name = facilitator.name;
                                        item.dataset.email = facilitator.email || '';
                                        
                                        item.innerHTML = `
                                            <div class="d-flex align-items-center">
                                                <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3">
                                                    <i class="bi bi-person text-success"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-bold">${facilitator.name}</div>
                                                    <small class="text-muted">
                                                        ${facilitator.email || 'No email'} 
                                                        ${facilitator.grade_level ? '• ' + facilitator.grade_level : ''}
                                                    </small>
                                                </div>
                                            </div>
                                        `;
                                        
                                        // Add click handler
                                        item.addEventListener('click', function() {
                                            const id = this.dataset.id;
                                            const name = this.dataset.name;
                                            const email = this.dataset.email;
                                            
                                            facilitatorInput.value = name;
                                            facilitatorIdInput.value = id;
                                            if (emailInput && email) {
                                                emailInput.value = email;
                                            }
                                            facilitatorResults.style.display = 'none';
                                            facilitatorResults.innerHTML = '';
                                            
                                            // Add validation styling
                                            facilitatorInput.classList.remove('is-invalid');
                                            facilitatorInput.classList.add('is-valid');
                                        });
                                        
                                        facilitatorResults.appendChild(item);
                                    });
                                }
                            })
                            .catch(error => {
                                console.error('Error searching facilitators:', error);
                                facilitatorResults.innerHTML = `
                                    <div class="list-group-item text-center text-danger">
                                        <i class="bi bi-exclamation-triangle me-2"></i>
                                        Error searching facilitators. Please try again.
                                    </div>
                                `;
                            });
                    }, 300);
                });
                
                // Hide results when clicking outside
                document.addEventListener('click', function(e) {
                    if (!facilitatorInput.contains(e.target) && !facilitatorResults.contains(e.target)) {
                        facilitatorResults.style.display = 'none';
                    }
                });
                
                // Form submission validation
                const form = document.getElementById('editEventForm' + eventId);
                const saveBtn = document.getElementById('saveBtn' + eventId);
                
                if (form) {
                    form.addEventListener('submit', function(e) {
                        // Validate facilitator selection
                        if (!facilitatorIdInput.value) {
                            e.preventDefault();
                            facilitatorInput.classList.add('is-invalid');
                            
                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    title: 'Facilitator Required',
                                    text: 'Please select a facilitator from the search results.',
                                    icon: 'warning',
                                    confirmButtonText: 'OK'
                                });
                            } else {
                                alert('Please select a facilitator from the search results.');
                            }
                            return false;
                        }
                        
                        // Show loading state
                        saveBtn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Saving...';
                        saveBtn.disabled = true;
                    });
                }
            }
        });

        // Password toggle function
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'bi bi-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'bi bi-eye';
            }
        }

        // Reset modal when closed
        @foreach ($createdEvents as $createdEvent)
            document.getElementById('editEventModal{{ $createdEvent->id }}').addEventListener('hidden.bs.modal', function() {
                const form = document.getElementById('editEventForm{{ $createdEvent->id }}');
                const saveBtn = document.getElementById('saveBtn{{ $createdEvent->id }}');
                const facilitatorResults = document.getElementById('facilitatorResults{{ $createdEvent->id }}');
                const facilitatorInput = document.getElementById('facilitator{{ $createdEvent->id }}');
                const facilitatorIdInput = document.getElementById('facilitator_id{{ $createdEvent->id }}');
                
                // Reset button state
                saveBtn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Save Changes';
                saveBtn.disabled = false;
                
                // Hide search results
                facilitatorResults.style.display = 'none';
                facilitatorResults.innerHTML = '';
                
                // Store initial values for reset
                if (!facilitatorInput.dataset.initialValue) {
                    facilitatorInput.dataset.initialValue = facilitatorInput.value;
                    facilitatorIdInput.dataset.initialValue = facilitatorIdInput.value;
                }
                
                // Remove validation classes
                const inputs = form.querySelectorAll('.form-control');
                inputs.forEach(input => {
                    input.classList.remove('is-valid', 'is-invalid');
                });
            });
            
            // Store initial values when modal opens
            document.getElementById('editEventModal{{ $createdEvent->id }}').addEventListener('shown.bs.modal', function() {
                const facilitatorInput = document.getElementById('facilitator{{ $createdEvent->id }}');
                const facilitatorIdInput = document.getElementById('facilitator_id{{ $createdEvent->id }}');
                
                facilitatorInput.dataset.initialValue = facilitatorInput.value;
                facilitatorIdInput.dataset.initialValue = facilitatorIdInput.value;
            });
        @endforeach
    </script>
    <style>
        .modal-content {
            border-radius: 15px;
            overflow: hidden;
        }

        .card {
            border-radius: 10px;
        }

        .card-header {
            border-bottom: 1px solid rgba(0,0,0,0.125);
        }

        .input-group-text {
            border: none;
        }

        .form-control:focus, .form-select:focus {
            border-color: #198754;
            box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, 0.25);
        }

        .list-group-item {
            border: 1px solid #dee2e6;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .list-group-item:hover {
            background-color: #f8f9fa;
            border-color: #198754;
        }

        .list-group-item-action:hover {
            background-color: #e9f7ef;
        }

        .facilitator-results {
            position: absolute;
            z-index: 1050;
            width: 100%;
            max-height: 200px;
            overflow-y: auto;
            border-radius: 8px;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }

        .badge {
            font-size: 0.75rem;
        }

        .alert {
            border-radius: 8px;
        }

        .btn {
            border-radius: 8px;
        }

        .bg-light {
            background-color: #f8f9fa !important;
        }
    </style>





    {{-- <!-- lower -->
    <div class="sidebar-right">
        <a href="#" class="btn btn-labeled btn-secondary select-event-modal">
            <span class="btn-label"><i class="bi bi-clipboard-data"></i></span> Select Event
        </a>
        <div class="sidebar-right">
            <h1 class="text-center">CESA EVENTS</h1>
        </div>

        @foreach ($groupedEvents as $categoryName => $events)
            <div class="sidebar-section">
                <h2><b>{{ $categoryName }}</b></h2>
            </div>

            @foreach ($events as $createdEvent)
                <div class="sidebar-section">
                    <div class="popular-game">
                        <div class="game-icon">
                            <div class="icon-bg red">F</div>
                        </div>
                        <div class="game-info">
                            <h4 class="font-weight-bold">{{ $createdEvent->getEvent->name }}</h4>
                            <p>
                                @if ($createdEvent->getFacilitator)
                                    <i class="bi bi-person-badge-fill"></i> Facilitator:
                                    {{ $createdEvent->getFacilitator->name }} <br>
                                    <i class="bi bi-envelope"></i>
                                    {{ $createdEvent->facilitator ? $createdEvent->facilitator->email : '' }}
                                @else
                                    <span class="badge bg-danger">No Facilitator</span>
                                @endif
                                <br>
                                W: {{ number_format($createdEvent->getEvent->category->winner, 0, '.', ',') }} L:
                                {{ number_format($createdEvent->getEvent->category->loser, 0, '.', ',') }}
                            </p>
                        </div>
                        <div class="player-count">


                            <a href="javascript:void(0);" data-bs-toggle="modal"
                                data-bs-target="#editEventModal{{ $createdEvent->id }}" data-bs-toggle="tooltip"
                                title="Assign">
                                <i class="ri-user-location-line user-location"></i>
                            </a>


                            <form id="delete-form-{{ $createdEvent->id }}"
                                action="{{ route('created-events.destroy', $createdEvent->id) }}" method="POST"
                                style="display: none;">
                                @csrf
                                @method('DELETE')
                            </form>
                            <a href="javascript:void(0);" onclick="confirmDelete({{ $createdEvent->id }})"
                                data-bs-toggle="tooltip" title="Delete Event">
                                <i class="bi bi-trash trash-icon"></i>
                            </a>

                        </div>
                    </div>
                </div>
            @endforeach
        @endforeach

    </div> --}}


    <div class="modal fade" id="eventsModal" tabindex="-1" aria-labelledby="eventsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header bg-light">
                    <h1 class="modal-title fs-4" id="eventsModalLabel">
                        <i class="bi bi-calendar-event text-primary me-2"></i>
                        CESA EVENTS
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body p-4">
                        <!-- Events Sidebar -->
                    <div class="sidebar-right">
                        <!-- Header Section -->
                        <div class="sidebar-header mb-4">
                            <h1 class="text-center mb-3">
                                <i class="bi bi-calendar-event text-primary me-2"></i>
                                CESA EVENTS
                            </h1>
                            
                            <!-- Search Bar -->
                            <div class="search-container mb-3 search-bar">
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="bi bi-search text-muted"></i>
                                    </span>
                                    <input type="text" class="form-control border-start-0 ps-0" id="eventSearch" 
                                        placeholder="Search events, categories, or facilitators..." 
                                        autocomplete="off">
                                    <button class="btn btn-outline-secondary border-start-0" type="button" id="clearSearch" style="display: none;">
                                        <i class="bi bi-x"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Select Event Button -->
                            <div class="text-center">
                                <a href="#" class="btn btn-primary btn-lg select-event-modal shadow-sm select-event">
                                    <i class="bi bi-plus-circle me-2"></i>Select Event
                                </a>
                            </div>
                            
                            <!-- Quick Stats -->
                            <div class="stats-container mt-3">
                                <div class="row g-2 text-center">
                                    <div class="col-4">
                                        <div class="stat-card">
                                            <div class="stat-number" id="totalEvents">{{ collect($groupedEvents)->flatten()->count() }}</div>
                                            <div class="stat-label">Events</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="stat-card">
                                            <div class="stat-number" id="totalCategories">{{ count($groupedEvents) }}</div>
                                            <div class="stat-label">Categories</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="stat-card">
                                            <div class="stat-number text-success" id="withFacilitator">
                                                {{ collect($groupedEvents)->flatten()->filter(function($event) { return $event->getFacilitator(); })->count() }}
                                            </div>
                                            <div class="stat-label">Assigned</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Events Container -->
                        <div class="events-container" id="eventsContainer">
                            @forelse ($groupedEvents as $categoryName => $events)
                                <div class="category-section mb-4" data-category="{{ strtolower($categoryName) }}">
                                    <!-- Category Header -->
                                    <div class="category-header">
                                        <h2 class="category-title">
                                            <i class="bi bi-folder text-primary me-2"></i>
                                            {{ $categoryName }}
                                            <span class="badge bg-light text-dark border ms-2">{{ count($events) }}</span>
                                        </h2>
                                    </div>

                                    <!-- Events in Category -->
                                    <div class="events-list list-of-event">
                                        @foreach ($events as $createdEvent)
                                            <div class="event-card mb-3" 
                                                data-event-name="{{ strtolower($createdEvent->getEvent->name) }}"
                                                data-facilitator="{{ $createdEvent->getFacilitator ? strtolower($createdEvent->getFacilitator->name) : 'no facilitator' }}"
                                                data-category="{{ strtolower($categoryName) }}">
                                                
                                                <div class="card border-0 shadow-sm h-100 event-card-hover">
                                                    <div class="card-body p-3">
                                                        <!-- Event Header -->
                                                        <div class="d-flex align-items-start justify-content-between mb-3">
                                                            <div class="event-icon me-3">
                                                                <div class="icon-circle bg-primary text-white">
                                                                    <i class="bi bi-trophy"></i>
                                                                </div>
                                                            </div>
                                                            <div class="event-actions">
                                                                <!-- Edit Button -->
                                                                <button type="button" class="btn btn-sm btn-outline-primary me-1 assign-facilitator" 
                                                                        data-bs-toggle="modal" data-bs-target="#editEventModal{{ $createdEvent->id }}"
                                                                        data-bs-toggle="tooltip" title="Assign Facilitator">
                                                                    <i class="bi bi-person-plus"></i>
                                                                </button>
                                                                
                                                                <!-- Delete Button -->
                                                                <button type="button" class="btn btn-sm btn-outline-danger" 
                                                                        onclick="confirmDelete({{ $createdEvent->id }})"
                                                                        data-bs-toggle="tooltip" title="Delete Event">
                                                                    <i class="bi bi-trash"></i>
                                                                </button>
                                                            </div>
                                                        </div>

                                                        <!-- Event Info -->
                                                        <div class="event-info">
                                                            <h5 class="event-title mb-3">{{ $createdEvent->getEvent->name }}</h5>
                                                            
                                                            <!-- Facilitator Info -->
                                                            <div class="facilitator-info mb-3">
                                                                @if ($createdEvent->getFacilitator)
                                                                    <div class="facilitator-assigned">
                                                                        <div class="d-flex align-items-center text-success mb-2">
                                                                            <div class="status-indicator bg-success me-2"></div>
                                                                            <span class="fw-semibold">{{ $createdEvent->getFacilitator->name }}</span>
                                                                        </div>
                                                                        @if($createdEvent->facilitator && $createdEvent->facilitator->email)
                                                                            <div class="d-flex align-items-center text-muted small ms-3">
                                                                                <i class="bi bi-envelope me-2"></i>
                                                                                <span>{{ $createdEvent->facilitator->email }}</span>
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                @else
                                                                    <div class="facilitator-unassigned">
                                                                        <div class="d-flex align-items-center text-muted">
                                                                            <div class="status-indicator bg-secondary me-2"></div>
                                                                            <span class="text-muted">No facilitator assigned</span>
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                            </div>

                                                            <!-- Points Info -->
                                                            <div class="points-info">
                                                                <div class="row g-2">
                                                                    <div class="col-6">
                                                                        <div class="points-card winner">
                                                                            <div class="points-value">{{ number_format($createdEvent->getEvent->category->winner, 0, '.', ',') }}</div>
                                                                            <div class="points-label">Winner</div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <div class="points-card loser">
                                                                            <div class="points-value">{{ number_format($createdEvent->getEvent->category->loser, 0, '.', ',') }}</div>
                                                                            <div class="points-label">Loser</div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Hidden Delete Form -->
                                                <form id="delete-form-{{ $createdEvent->id }}"
                                                    action="{{ route('created-events.destroy', $createdEvent->id) }}" 
                                                    method="POST" style="display: none;">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @empty
                                <!-- Empty State -->
                                <div class="empty-state text-center py-5">
                                    <div class="empty-icon mb-3">
                                        <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
                                    </div>
                                    <h4 class="text-muted mb-2">No Events Selected</h4>
                                    <p class="text-muted mb-4">Start by selecting events for your competition.</p>
                                    <a href="#" class="btn btn-primary select-event-modal">
                                        <i class="bi bi-plus-circle me-2"></i>Select Your First Event
                                    </a>
                                </div>
                            @endforelse
                            
                            <!-- No Search Results -->
                            <div class="no-results text-center py-5" id="noResults" style="display: none;">
                                <div class="mb-3">
                                    <i class="bi bi-search text-muted" style="font-size: 3rem;"></i>
                                </div>
                                <h5 class="text-muted mb-2">No results found</h5>
                                <p class="text-muted">Try searching with different keywords</p>
                                <button class="btn btn-outline-primary btn-sm" onclick="clearSearch()">
                                    <i class="bi bi-arrow-clockwise me-1"></i>Clear Search
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>




<style>
/* Clean Sidebar Styling */
.sidebar-right {
    background: #ffffff;
    border-radius: 12px;
    padding: 1.5rem;
    height: fit-content;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
    border: 1px solid #e9ecef;
}

.sidebar-header {
    border-bottom: 1px solid #e9ecef;
    padding-bottom: 1.5rem;
}

.sidebar-header h1 {
    color: #2c3e50;
    font-size: 1.4rem;
    font-weight: 600;
    margin: 0;
}

/* Search Styling */
.search-container .input-group-text {
    background: #f8f9fa;
    border-color: #dee2e6;
}

.search-container .form-control {
    border-color: #dee2e6;
    padding: 0.75rem 1rem;
}

.search-container .form-control:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.1);
}

/* Stats Cards */
.stats-container {
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

.stat-card {
    padding: 0.5rem;
}

.stat-number {
    font-size: 1.25rem;
    font-weight: 600;
    color: #495057;
    line-height: 1;
}

.stat-label {
    font-size: 0.75rem;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-top: 0.25rem;
}

/* Category Styling */
.category-section {
    border-bottom: 1px solid #f1f3f4;
    padding-bottom: 1.5rem;
}

.category-section:last-child {
    border-bottom: none;
}

.category-header {
    margin-bottom: 1rem;
}

.category-title {
    color: #2c3e50;
    font-size: 1rem;
    font-weight: 600;
    margin: 0;
    display: flex;
    align-items: center;
    padding: 0.75rem 1rem;
    background: #f8f9fa;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

/* Event Card Styling */
.event-card {
    transition: all 0.2s ease;
}

.event-card-hover {
    transition: all 0.2s ease;
    border: 1px solid #e9ecef !important;
}

.event-card-hover:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1) !important;
    border-color: #0d6efd !important;
}

.event-icon .icon-circle {
    width: 42px;
    height: 42px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
}

.event-title {
    color: #2c3e50;
    font-size: 1rem;
    font-weight: 600;
    line-height: 1.4;
    margin: 0;
}

/* Facilitator Status */
.status-indicator {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    flex-shrink: 0;
}

.facilitator-info {
    font-size: 0.875rem;
    padding: 0.75rem;
    background: #f8f9fa;
    border-radius: 6px;
    border: 1px solid #e9ecef;
}

.facilitator-assigned {
    border-left: 3px solid #198754;
    padding-left: 0.75rem;
}

.facilitator-unassigned {
    border-left: 3px solid #6c757d;
    padding-left: 0.75rem;
}

/* Points Cards */
.points-card {
    padding: 0.75rem;
    border-radius: 6px;
    text-align: center;
    border: 1px solid #e9ecef;
    transition: all 0.2s ease;
}

.points-card.winner {
    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
    border-color: #b8dacc;
}

.points-card.loser {
    background: linear-gradient(135deg, #f8d7da 0%, #f1c2c7 100%);
    border-color: #f1c2c7;
}

.points-card:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.points-value {
    font-size: 1.1rem;
    font-weight: 600;
    color: #2c3e50;
    line-height: 1;
}

.points-label {
    font-size: 0.75rem;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-top: 0.25rem;
}

/* Button Styling */
.event-actions .btn {
    border-radius: 6px;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;
    transition: all 0.2s ease;
}

.event-actions .btn:hover {
    transform: translateY(-1px);
}

/* Empty State */
.empty-state {
    background: #f8f9fa;
    border-radius: 10px;
    border: 2px dashed #dee2e6;
    margin: 2rem 0;
}

/* Responsive */
@media (max-width: 768px) {
    .sidebar-right {
        margin-top: 1rem;
        padding: 1rem;
    }
    
    .stats-container .row {
        text-align: center;
    }
    
    .event-actions {
        flex-direction: column;
        gap: 0.25rem;
    }
    
    .category-title {
        font-size: 0.9rem;
        padding: 0.5rem 0.75rem;
    }
}

/* Smooth Animations */
.event-card {
    animation: fadeInUp 0.3s ease forwards;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Search Highlight */
.search-highlight {
    background-color: #fff3cd;
    padding: 0.1rem 0.2rem;
    border-radius: 3px;
}
</style>

<script>
// Search Functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('eventSearch');
    const clearButton = document.getElementById('clearSearch');
    const eventsContainer = document.getElementById('eventsContainer');
    const noResults = document.getElementById('noResults');
    
    // Search function
    function performSearch() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        const categorySection = document.querySelectorAll('.category-section');
        const eventCards = document.querySelectorAll('.event-card');
        let hasResults = false;
        let visibleEvents = 0;
        let visibleCategories = 0;
        let facilitatorCount = 0;
        
        // Show/hide clear button
        clearButton.style.display = searchTerm ? 'block' : 'none';
        
        if (searchTerm === '') {
            // Show all
            categorySection.forEach(section => {
                section.style.display = 'block';
                visibleCategories++;
            });
            eventCards.forEach(card => {
                card.style.display = 'block';
                visibleEvents++;
                // Count facilitators
                if (card.querySelector('.facilitator-assigned')) {
                    facilitatorCount++;
                }
            });
            noResults.style.display = 'none';
        } else {
            // Hide all categories first
            categorySection.forEach(section => section.style.display = 'none');
            
            // Search through events
            eventCards.forEach(card => {
                const eventName = card.dataset.eventName;
                const facilitator = card.dataset.facilitator;
                const category = card.dataset.category;
                
                if (eventName.includes(searchTerm) || 
                    facilitator.includes(searchTerm) || 
                    category.includes(searchTerm)) {
                    card.style.display = 'block';
                    card.closest('.category-section').style.display = 'block';
                    hasResults = true;
                    visibleEvents++;
                    
                    // Count facilitators
                    if (card.querySelector('.facilitator-assigned')) {
                        facilitatorCount++;
                    }
                } else {
                    card.style.display = 'none';
                }
            });
            
            // Count visible categories
            categorySection.forEach(section => {
                if (section.style.display !== 'none') {
                    visibleCategories++;
                }
            });
            
            // Show/hide no results
            noResults.style.display = hasResults ? 'none' : 'block';
        }
        
        // Update stats
        document.getElementById('totalEvents').textContent = visibleEvents;
        document.getElementById('totalCategories').textContent = visibleCategories;
        document.getElementById('withFacilitator').textContent = facilitatorCount;
    }
    
    // Event listeners
    searchInput.addEventListener('input', performSearch);
    
    clearButton.addEventListener('click', function() {
        searchInput.value = '';
        performSearch();
        searchInput.focus();
    });
    
    // Clear search function (global)
    window.clearSearch = function() {
        searchInput.value = '';
        performSearch();
        searchInput.focus();
    };
});

// Delete confirmation function
function confirmDelete(eventId) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Delete Event?',
            text: 'This action cannot be undone!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, Delete!',
            cancelButtonText: 'Cancel',
            customClass: {
                popup: 'swal-custom'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + eventId).submit();
            }
        });
    } else {
        if (confirm('Are you sure you want to delete this event?')) {
            document.getElementById('delete-form-' + eventId).submit();
        }
    }
}

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>

    <!-- Modal -->
    {{-- <div class="modal fade" id="selectEventModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" data-bs-target="#staticBackdrop">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Select Event</h5>

                </div>
                <div class="modal-body">
                    <form action="{{ route('created-events.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <select class="form-select" id="eventSelect" name="fk_event_id[]" multiple="multiple">
                                @foreach ($categories as $category)
                                    <optgroup label="{{ $category->name }}">
                                        @foreach ($category->events as $event)
                                            <option value="{{ $event->id }}"
                                                {{ in_array($event->id, $selectedEvents) ? 'selected' : '' }}>
                                                {{ $event->name }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                        </div>
                        <div class="text-center mt-3">
                            <button type="submit" class="btn btn-labeled btn-primary"><span class="btn-label"><i
                                        class="bi bi-save"></i></span> Save</button>
                            <button type="button" class="btn btn-labeled btn-secondary" data-bs-dismiss="modal"><span
                                    class="btn-label"><i class="bi bi-x"></i></span> Close</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div> --}}

    <!-- Select Event Modal -->
    <div class="modal fade" id="selectEventModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        role="dialog" aria-labelledby="selectEventModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow">
                <!-- Modal Header -->
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="selectEventModalTitle">
                        <i class="bi bi-calendar-event me-2"></i>Select Events for Competition
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <!-- Modal Body -->
                <div class="modal-body p-0">
                    <!-- Instructions Section -->
                    <div class="bg-light p-3 border-bottom">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                <i class="bi bi-info-circle text-primary"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 fw-bold">Event Selection</h6>
                                <small class="text-muted">Choose the events that will be included in this competition. Click on events to select/deselect them.</small>
                            </div>
                        </div>
                    </div>
                    
                    <form action="{{ route('created-events.store') }}" method="POST" id="eventSelectionForm">
                        @csrf
                        <div class="p-4">
                            <!-- Search Bar -->
                            <div class="mb-4">
                                <div class="input-group">
                                    <span class="input-group-text bg-primary text-white">
                                        <i class="bi bi-search"></i>
                                    </span>
                                    <input type="text" class="form-control" id="eventSearchInput" 
                                        placeholder="Search events by name or category..." aria-label="Search events">
                                </div>
                            </div>
                            
                            <!-- Event Selection Area -->
                            <div class="form-group mb-4">
                                <label class="form-label fw-bold mb-3">
                                    <i class="bi bi-list-check text-primary me-1"></i>
                                    Available Events 
                                    <span id="selectedCount" class="badge bg-primary ms-2">0 selected</span>
                                </label>
                                
                                <!-- Events List -->
                                <div class="border rounded p-3" style="max-height: 400px; overflow-y: auto;">
                                    @foreach ($categories as $category)
                                        <div class="category-group mb-3" data-category="{{ strtolower($category->name) }}">
                                            <h6 class="text-primary fw-bold mb-2 border-bottom pb-1">
                                                <i class="bi bi-folder me-1"></i>{{ $category->name }}
                                            </h6>
                                            <div class="row g-2">
                                                @foreach ($category->events as $event)
                                                    <div class="col-md-6">
                                                        <div class="form-check">
                                                            <input class="form-check-input event-checkbox" 
                                                                type="checkbox" 
                                                                value="{{ $event->id }}" 
                                                                id="event{{ $event->id }}"
                                                                name="fk_event_id[]"
                                                                data-event-name="{{ $event->name }}"
                                                                data-category="{{ $category->name }}"
                                                                {{ in_array($event->id, $selectedEvents ?? []) ? 'checked' : '' }}>
                                                            <label class="form-check-label w-100" for="event{{ $event->id }}">
                                                                <div class="d-flex align-items-center">
                                                                    <i class="bi bi-calendar-event text-muted me-2"></i>
                                                                    <span>{{ $event->name }}</span>
                                                                </div>
                                                            </label>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            
                            <!-- Selected Events Preview -->
                            <div class="card border-success" id="selectedEventsCard" style="display: none;">
                                <div class="card-header bg-success bg-opacity-10">
                                    <h6 class="mb-0 fw-bold text-success">
                                        <i class="bi bi-check2-circle me-2"></i>Selected Events
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div id="selectedEventsList" class="d-flex flex-wrap gap-2">
                                        <!-- Selected events will be displayed here -->
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Empty State -->
                            <div class="text-center py-4" id="emptyState">
                                <i class="bi bi-calendar-x text-muted display-4 mb-3"></i>
                                <h6 class="text-muted">No Events Selected</h6>
                                <p class="text-muted mb-0">Select events from the list above to include them in the competition.</p>
                            </div>
                        </div>
                        
                        <!-- Modal Footer -->
                        <div class="modal-footer bg-light">
                            <div class="d-flex justify-content-between w-100 align-items-center">
                                <div class="text-muted small">
                                    <i class="bi bi-exclamation-circle me-1"></i>
                                    At least one event must be selected
                                </div>
                                <div>
                                    <button type="button" class="btn btn-outline-secondary me-2" data-bs-dismiss="modal">
                                        <i class="bi bi-x-circle me-1"></i>Cancel
                                    </button>
                                    <button type="submit" class="btn btn-primary" id="saveEventsBtn" disabled>
                                        <i class="bi bi-check-circle me-1"></i>Save Selected Events
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const eventCheckboxes = document.querySelectorAll('.event-checkbox');
            const selectedCount = document.getElementById('selectedCount');
            const selectedEventsList = document.getElementById('selectedEventsList');
            const selectedEventsCard = document.getElementById('selectedEventsCard');
            const emptyState = document.getElementById('emptyState');
            const saveEventsBtn = document.getElementById('saveEventsBtn');
            const searchInput = document.getElementById('eventSearchInput');
            
            // Update selected events display
            function updateSelectedEvents() {
                const selectedCheckboxes = document.querySelectorAll('.event-checkbox:checked');
                const count = selectedCheckboxes.length;
                
                // Update count badge
                selectedCount.textContent = count + ' selected';
                selectedCount.className = count > 0 ? 'badge bg-success ms-2' : 'badge bg-primary ms-2';
                
                // Enable/disable save button
                saveEventsBtn.disabled = count === 0;
                
                // Clear previous display
                selectedEventsList.innerHTML = '';
                
                if (count === 0) {
                    selectedEventsCard.style.display = 'none';
                    emptyState.style.display = 'block';
                } else {
                    selectedEventsCard.style.display = 'block';
                    emptyState.style.display = 'none';
                    
                    // Group events by category
                    const eventsByCategory = {};
                    
                    selectedCheckboxes.forEach(checkbox => {
                        const category = checkbox.dataset.category;
                        const eventName = checkbox.dataset.eventName;
                        const eventId = checkbox.value;
                        
                        if (!eventsByCategory[category]) {
                            eventsByCategory[category] = [];
                        }
                        eventsByCategory[category].push({
                            id: eventId,
                            name: eventName
                        });
                    });
                    
                    // Display events grouped by category
                    Object.keys(eventsByCategory).forEach(category => {
                        // Category header
                        const categoryDiv = document.createElement('div');
                        categoryDiv.className = 'w-100 mb-2';
                        categoryDiv.innerHTML = `<small class="text-muted fw-bold"><i class="bi bi-folder me-1"></i>${category}</small>`;
                        selectedEventsList.appendChild(categoryDiv);
                        
                        // Events in this category
                        eventsByCategory[category].forEach(event => {
                            const eventBadge = document.createElement('div');
                            eventBadge.className = 'badge bg-light text-dark border px-3 py-2 d-flex align-items-center me-2 mb-2';
                            eventBadge.innerHTML = `
                                <i class="bi bi-calendar-event text-primary me-2"></i>
                                <span>${event.name}</span>
                                <button type="button" class="btn-close ms-2" style="font-size: 0.5rem;" 
                                        data-event-id="${event.id}" aria-label="Remove event"></button>
                            `;
                            selectedEventsList.appendChild(eventBadge);
                        });
                    });
                    
                    // Add remove event handlers
                    selectedEventsList.querySelectorAll('.btn-close[data-event-id]').forEach(btn => {
                        btn.addEventListener('click', function() {
                            const eventId = this.dataset.eventId;
                            const checkbox = document.querySelector(`input[value="${eventId}"]`);
                            if (checkbox) {
                                checkbox.checked = false;
                                updateSelectedEvents();
                            }
                        });
                    });
                }
            }
            
            // Search functionality
            function filterEvents() {
                const searchTerm = searchInput.value.toLowerCase();
                const categoryGroups = document.querySelectorAll('.category-group');
                
                categoryGroups.forEach(group => {
                    const categoryName = group.dataset.category;
                    const checkboxes = group.querySelectorAll('.form-check');
                    let hasVisibleEvents = false;
                    
                    checkboxes.forEach(checkboxDiv => {
                        const checkbox = checkboxDiv.querySelector('.event-checkbox');
                        const eventName = checkbox.dataset.eventName.toLowerCase();
                        
                        if (eventName.includes(searchTerm) || categoryName.includes(searchTerm)) {
                            checkboxDiv.style.display = '';
                            hasVisibleEvents = true;
                        } else {
                            checkboxDiv.style.display = 'none';
                        }
                    });
                    
                    // Hide category if no visible events
                    group.style.display = hasVisibleEvents ? '' : 'none';
                });
            }
            
            // Event listeners
            eventCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', updateSelectedEvents);
            });
            
            searchInput.addEventListener('input', filterEvents);
            
            // Form submission
            document.getElementById('eventSelectionForm').addEventListener('submit', function(e) {
                const selectedCheckboxes = document.querySelectorAll('.event-checkbox:checked');
                
                if (selectedCheckboxes.length === 0) {
                    e.preventDefault();
                    
                    // Show error message
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'No Events Selected',
                            text: 'Please select at least one event before saving.',
                            icon: 'warning',
                            confirmButtonText: 'OK'
                        });
                    } else {
                        alert('Please select at least one event before saving.');
                    }
                    return false;
                }
                
                // Show loading state
                saveEventsBtn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Saving Events...';
                saveEventsBtn.disabled = true;
            });
            
            // Reset modal when closed
            document.getElementById('selectEventModal').addEventListener('hidden.bs.modal', function() {
                // Reset search
                searchInput.value = '';
                filterEvents();
                
                // Reset button state
                saveEventsBtn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Save Selected Events';
                updateSelectedEvents();
            });
            
            // Initial update
            updateSelectedEvents();
        });
    </script>

    <style>
        .form-check-input:checked {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }

        .form-check-label {
            cursor: pointer;
            padding: 8px;
            border-radius: 6px;
            transition: background-color 0.2s ease;
        }

        .form-check-label:hover {
            background-color: #f8f9fa;
        }

        .form-check-input:checked + .form-check-label {
            background-color: #e7f3ff;
            border: 1px solid #0d6efd;
        }

        .category-group {
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 1rem;
        }

        .category-group:last-child {
            border-bottom: none;
        }

        .modal-content {
            border-radius: 15px;
            overflow: hidden;
        }

        .badge {
            font-size: 0.75rem;
        }

        .btn-close {
            --bs-btn-close-bg: none;
        }
    </style>


    <!-- Reset Team Members Modal -->
    {{-- <div class="modal fade" id="resetMembersModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Reset Team Members</h4>
                </div>
                <!-- Modal Body -->
                <div class="modal-body">
                    <form id="resetMembersForm" action="{{ route('reset.members') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="division">Select Division</label>
                            <select id="reset_division" name="division" class="form-control" required>
                                <option value="">--Select Division--</option>
                                <option value="Senior High">Senior High</option>
                                <option value="Junior High">Junior High</option>
                            </select>
                        </div>
                    </form>
                </div>
                <!-- Modal Footer -->
                <div class="text-center">
                    <button type="button" class="btn btn-labeled btn-danger" onclick="resetMembers(event)"> <span
                            class="btn-label"><i class="bi bi-arrow-repeat"></i></span>Reset Distributions</button>
                    <button type="reset" class="btn btn-labeled btn-secondary" data-bs-dismiss="modal"><span
                            class="btn-label"> <i class="bi bi-x"></i></span> Cancel</button>
                </div>
            </div>
        </div>
    </div> --}}

    <!-- Reset Team Members Modal -->
    <div class="modal fade" id="resetMembersModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-sm border-0">

        <!-- Modal Header -->
        <div class="modal-header bg-danger text-white">
            <h5 class="modal-title fw-bold">
            <i class="bi bi-arrow-repeat me-2"></i> Reset Team Members
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <!-- Modal Body -->
        <form id="resetMembersForm" action="{{ route('reset.members') }}" method="POST">
            @csrf
            <div class="modal-body">

            <div class="mb-3">
                <label for="reset_division" class="form-label fw-semibold">Select Division</label>
                <select id="reset_division" name="division" class="form-select" required>
                <option value="">-- Select Division --</option>
                <option value="Senior High">Senior High</option>
                <option value="Junior High">Junior High</option>
                </select>
                <small class="text-muted mt-1 d-block">
                This will reset all assigned team members in the selected division.
                </small>
            </div>

            </div>

            <!-- Modal Footer -->
            <div class="modal-footer justify-content-center">
            <button type="submit" class="btn btn-danger px-4" onclick="resetMembers(event)">
                <i class="bi bi-arrow-repeat me-1"></i> Reset Distributions
            </button>
            <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                <i class="bi bi-x me-1"></i> Cancel
            </button>
            </div>
        </form>

        </div>
    </div>
    </div>



    @foreach ($teams as $team)
        <!-- Edit Team Modal -->
        <div class="modal fade" id="editTeamModal{{ $team->id }}" tabindex="-1" aria-labelledby="editTeamModalLabel{{ $team->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="editTeamModalLabel{{ $team->id }}">
                            <i class="bi bi-pencil-square me-2"></i>Edit {{ $team->name }}
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <form action="{{ route('teams.update', $team->id) }}" method="POST" enctype="multipart/form-data" id="editTeamForm{{ $team->id }}">
                        @csrf
                        @method('PUT')
                        <div class="modal-body p-0">
                            <!-- Current Team Image Display -->
                            <div class="text-center py-4 bg-light border-bottom">
                                <div class="position-relative d-inline-block">
                                    @if ($team->image)
                                        <img src="{{ asset('storage/' . $team->image) }}" 
                                            class="rounded-circle border border-3 border-primary shadow" 
                                            width="120" height="120" alt="Team Image" id="currentImage{{ $team->id }}">
                                    @else
                                        <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center border border-3 border-primary shadow" 
                                            style="width: 120px; height: 120px;" id="currentImage{{ $team->id }}">
                                            <i class="bi bi-image text-white fs-1"></i>
                                        </div>
                                    @endif
                                    <div class="position-absolute bottom-0 end-0">
                                        <span class="badge bg-primary rounded-pill">
                                            <i class="bi bi-camera"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Team Details Section -->
                            <div class="border-bottom">
                                <div class="bg-light px-4 py-3 border-bottom">
                                    <h6 class="mb-0 fw-bold text-primary">
                                        <i class="bi bi-info-circle me-2"></i>Team Details
                                    </h6>
                                    <small class="text-muted">Update team information and logo</small>
                                </div>
                                <div class="p-4">
                                    <div class="row g-3">
                                        <!-- Team Image Upload -->
                                        <div class="col-12">
                                            <label for="image{{ $team->id }}" class="form-label fw-bold">
                                                <i class="bi bi-image text-primary me-1"></i>Update Team Logo
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-primary text-white">
                                                    <i class="bi bi-camera"></i>
                                                </span>
                                                <input type="file" name="image" id="image{{ $team->id }}" 
                                                    class="form-control" accept="image/*" 
                                                    onchange="previewImage(this, {{ $team->id }})">
                                            </div>
                                            <div class="form-text">
                                                <i class="bi bi-info-circle me-1"></i>
                                                Leave empty to keep current image
                                            </div>
                                        </div>

                                        <!-- Team Name -->
                                        <div class="col-12">
                                            <label for="teamName{{ $team->id }}" class="form-label fw-bold">
                                                <i class="bi bi-flag text-primary me-1"></i>Team Name <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-primary text-white">
                                                    <i class="bi bi-people"></i>
                                                </span>
                                                <input type="text" class="form-control" id="teamName{{ $team->id }}" 
                                                    name="name" value="{{ $team->name }}" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Account Settings Section -->
                            <div>
                                <div class="bg-light px-4 py-3 border-bottom">
                                    <h6 class="mb-0 fw-bold text-success">
                                        <i class="bi bi-gear me-2"></i>Account Settings
                                    </h6>
                                    <small class="text-muted">Team leader and login credentials</small>
                                </div>
                                <div class="p-4">
                                    <div class="row g-3">
                                        <!-- Team Leader (Read-only) -->
                                        <div class="col-12">
                                            <label for="teamLeader{{ $team->id }}" class="form-label fw-bold">
                                                <i class="bi bi-person-check text-success me-1"></i>Team Leader
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-success text-white">
                                                    <i class="bi bi-person-badge"></i>
                                                </span>
                                                <input type="text" class="form-control" id="teamLeader{{ $team->id }}" 
                                                    name="team_leader" readonly value="{{ $team->leader->name }}" 
                                                    style="background-color: #f8f9fa;">
                                            </div>
                                            <div class="form-text">
                                                <i class="bi bi-info-circle me-1"></i>
                                                Team leader cannot be changed here
                                            </div>
                                        </div>

                                        <!-- Email -->
                                        <div class="col-md-6">
                                            <label for="teamEmail{{ $team->id }}" class="form-label fw-bold">
                                                <i class="bi bi-envelope text-success me-1"></i>Team Email <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-success text-white">
                                                    <i class="bi bi-at"></i>
                                                </span>
                                                <input type="email" class="form-control" id="teamEmail{{ $team->id }}" 
                                                    name="email" value="{{ $team->email }}" required>
                                            </div>
                                        </div>

                                        <!-- Password -->
                                        <div class="col-md-6">
                                            <label for="teamPassword{{ $team->id }}" class="form-label fw-bold">
                                                <i class="bi bi-lock text-success me-1"></i>New Password
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-success text-white">
                                                    <i class="bi bi-key"></i>
                                                </span>
                                                <input type="password" class="form-control" id="teamPassword{{ $team->id }}" 
                                                    name="password" placeholder="Leave empty to keep current">
                                            
                                            </div>
                                            <div class="form-text">
                                                <i class="bi bi-info-circle me-1"></i>
                                                Leave empty to keep current password
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Footer -->
                        <div class="modal-footer bg-light">
                            <div class="d-flex justify-content-between w-100">
                                <div class="text-muted small">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Fields marked with <span class="text-danger">*</span> are required
                                </div>
                                <div>
                                    <button type="button" class="btn btn-outline-secondary me-2" data-bs-dismiss="modal">
                                        <i class="bi bi-x-circle me-1"></i>Cancel
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle me-1"></i>Update Team
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- View Members Modal -->
        <div class="modal fade" id="teamMembersModal{{ $team->id }}" tabindex="-1" aria-labelledby="teamMembersModalLabel{{ $team->id }}" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header bg-info text-white">
                        <h5 class="modal-title" id="teamMembersModalLabel{{ $team->id }}">
                            <i class="bi bi-people-fill me-2"></i>{{ $team->name }} Members
                            <span class="badge bg-light text-dark ms-2">{{ $team->members_count }} members</span>
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    
                    <div class="modal-body p-0">
                        <!-- Action Bar -->
                        <div class="bg-light p-3 border-bottom">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-0">Team Management</h6>
                                    <small class="text-muted">Manage team members and assignments</small>
                                </div>
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMemberModal{{ $team->id }}">
                                    <i class="bi bi-person-plus me-1"></i>Add Member
                                </button>
                            </div>
                        </div>

                        <!-- Members Table -->
                        <div class="p-3">
                            @if ($team->members_count > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="fw-bold"><i class="bi bi-person me-1"></i>Name</th>
                                                <th class="fw-bold"><i class="bi bi-mortarboard me-1"></i>Grade Level</th>
                                                <th class="fw-bold"><i class="bi bi-gender-ambiguous me-1"></i>Gender</th>
                                                <th class="fw-bold"><i class="bi bi-diagram-2 me-1"></i>Division</th>
                                                <th class="fw-bold"><i class="bi bi-currency-dollar me-1"></i>Fines</th>
                                                <th class="fw-bold text-center"><i class="bi bi-gear me-1"></i>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($team->members as $member)
                                                <tr class="align-middle">
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                                                <i class="bi bi-person text-primary"></i>
                                                            </div>
                                                            <div>
                                                                <div class="fw-bold">{{ $member->name }}</div>
                                                                @if($member->id == $team->team_leader)
                                                                    <small class="badge bg-warning text-dark">Team Leader</small>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        {{ $member->pivot->grade_level }}
                                                    </td>
                                                    <td>
                                                       
                                                            {{ $member->gender }}
                                                        
                                                    </td>
                                                    <td>
                                                        {{ $member->pivot->division }}
                                                    </td>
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

                                                            $allAttendances = $member->teamMembers->flatMap(fn($tm) => $tm->attendances);

                                                            foreach ($expectedDates as $date) {
                                                                $attendanceForDate = $allAttendances->first(fn($attendance) => $attendance->date == $date);

                                                                if ($attendanceForDate) {
                                                                    $isComplete = !is_null($attendanceForDate->morning_login) &&
                                                                                !is_null($attendanceForDate->morning_logout) &&
                                                                                !is_null($attendanceForDate->afternoon_login) &&
                                                                                !is_null($attendanceForDate->afternoon_logout);

                                                                    if (!$isComplete) {
                                                                        $missedCount++;
                                                                        $overallFines += $amount;
                                                                    }
                                                                } else {
                                                                    $missedCount++;
                                                                    $overallFines += $amount;
                                                                }
                                                            }
                                                        @endphp
                                                        <div class="text-center">
                                                            <div class="small text-danger fw-bold">{{ $missedCount }} missed days</div>
                                                            <div class="fw-bold text-danger">₱{{ number_format($overallFines, 2) }}</div>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        @if($member->id != $team->team_leader)
                                                            <button type="button" class="btn btn-sm btn-outline-warning" 
                                                                    data-bs-toggle="modal" data-bs-target="#reAssignModal{{ $member->id }}"
                                                                    title="Reassign to another team">
                                                                <i class="bi bi-arrow-left-right"></i>
                                                            </button>
                                                        @else
                                                            <span class="text-muted small">Leader</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <i class="bi bi-people display-1 text-muted mb-3"></i>
                                    <h5 class="text-muted">No Members Yet</h5>
                                    <p class="text-muted mb-3">This team doesn't have any members assigned.</p>
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMemberModal{{ $team->id }}">
                                        <i class="bi bi-person-plus me-1"></i>Add First Member
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle me-1"></i>Close
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Member Modal -->
        <div class="modal fade" id="addMemberModal{{ $team->id }}" tabindex="-1" aria-labelledby="addMemberModalLabel{{ $team->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title" id="addMemberModalLabel{{ $team->id }}">
                            <i class="bi bi-person-plus-fill me-2"></i>Add Members to {{ $team->name }}
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <div class="alert alert-info d-flex align-items-center mb-4">
                            <i class="bi bi-info-circle me-2"></i>
                            <div>
                                <strong>Note:</strong> Only students from the same division ({{ $team->division }}) can be added to this team.
                            </div>
                        </div>

                        <form action="{{ route('teams.addMembers', ['team' => $team->id]) }}" method="POST" id="addMemberForm{{ $team->id }}">
                            @csrf
                            <div class="mb-3">
                                <label for="students{{ $team->id }}" class="form-label fw-bold">
                                    <i class="bi bi-people text-success me-1"></i>Select Students <span class="text-danger">*</span>
                                </label>
                                <select id="students{{ $team->id }}" name="students[]" class="form-select select2" multiple required>
                                    @foreach ($studentsByDivision[$team->id] as $student)
                                        <option value="{{ $student->id }}">{{ $student->name }} - {{ $student->grade_level ?? 'N/A' }}</option>
                                    @endforeach
                                </select>
                                <div class="form-text">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Hold Ctrl/Cmd to select multiple students
                                </div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="button" class="btn btn-outline-secondary me-md-2" data-bs-dismiss="modal">
                                    <i class="bi bi-x me-1"></i>Cancel
                                </button>
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-person-plus me-1"></i>Add Members
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reassign Member Modals -->
        @foreach ($team->members as $member)
            @if($member->id != $team->team_leader)
                <div class="modal fade" id="reAssignModal{{ $member->id }}" tabindex="-1" aria-labelledby="reAssignModalLabel{{ $member->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow">
                            <div class="modal-header bg-warning text-dark">
                                <h5 class="modal-title" id="reAssignModalLabel{{ $member->id }}">
                                    <i class="bi bi-arrow-left-right me-2"></i>Reassign {{ $member->name }}
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>

                            <div class="modal-body">
                                <div class="alert alert-warning d-flex align-items-center mb-4">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    <div>
                                        <strong>Warning:</strong> This will move {{ $member->name }} to a different team within the same division.
                                    </div>
                                </div>

                                <form action="{{ route('teams.reassignMember', ['memberId' => $member->id]) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    
                                    <div class="mb-3">
                                        <label for="newTeam{{ $member->id }}" class="form-label fw-bold">
                                            <i class="bi bi-flag text-warning me-1"></i>Select New Team <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-warning text-dark">
                                                <i class="bi bi-people"></i>
                                            </span>
                                            <select class="form-select" name="new_team_id" id="newTeam{{ $member->id }}" required>
                                                <option value="">Choose destination team...</option>
                                                @foreach ($teams as $otherTeam)
                                                    @if ($otherTeam->id !== $team->id && $otherTeam->division === $member->pivot->division)
                                                        <option value="{{ $otherTeam->id }}">
                                                            {{ $otherTeam->name }} ({{ $otherTeam->members_count }} members)
                                                        </option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-text">
                                            <i class="bi bi-info-circle me-1"></i>
                                            Only teams within {{ $member->pivot->division }} division are shown
                                        </div>
                                    </div>

                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <button type="button" class="btn btn-outline-secondary me-md-2" data-bs-dismiss="modal">
                                            <i class="bi bi-x me-1"></i>Cancel
                                        </button>
                                        <button type="submit" class="btn btn-warning">
                                            <i class="bi bi-arrow-repeat me-1"></i>Reassign Member
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    @endforeach

    <script>
        // Image preview function
        function previewImage(input, teamId) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const currentImage = document.getElementById('currentImage' + teamId);
                    if (currentImage.tagName === 'IMG') {
                        currentImage.src = e.target.result;
                    } else {
                        // Replace the placeholder div with an img element
                        const newImg = document.createElement('img');
                        newImg.src = e.target.result;
                        newImg.className = 'rounded-circle border border-3 border-primary shadow';
                        newImg.width = 120;
                        newImg.height = 120;
                        newImg.alt = 'Team Image';
                        newImg.id = 'currentImage' + teamId;
                        currentImage.parentNode.replaceChild(newImg, currentImage);
                    }
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Password toggle function
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'bi bi-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'bi bi-eye';
            }
        }

        // Initialize Select2 for better multi-select experience
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Select2 for all student selection dropdowns
            $('.select2').select2({
                placeholder: 'Search and select students...',
                allowClear: true,
                width: '100%'
            });
        });
    </script>

    <style>
        .modal-content {
            border-radius: 15px;
            overflow: hidden;
        }

        .input-group-text {
            border: none;
        }

        .form-control:focus, .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }

        .table th {
            border-top: none;
            font-weight: 600;
        }

        .badge {
            font-size: 0.75rem;
        }

        .btn {
            border-radius: 8px;
        }

        .alert {
            border-radius: 10px;
        }

        .select2-container--default .select2-selection--multiple {
            border-radius: 8px;
            min-height: 38px;
        }
    </style>

    {{-- <!-- Distribute Team Members Modal -->
    <div class="modal fade" id="distributeMembersModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Distribute Team Members</h4>
                </div>
                <!-- Modal Body -->
                <div class="modal-body">
                    <form id="distributeMembersForm" action="{{ route('distribute.students') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="division">Select Division</label>
                            <select id="reset_division" name="division" class="form-control" required>
                                <option value="">--Select Division--</option>
                                <option value="Senior High">Senior High</option>
                                <option value="Junior High">Junior High</option>
                            </select>
                        </div>
                    </form>
                </div>
                <!-- Modal Footer -->
                <div class="text-center">
                    <button type="button" class="btn btn-labeled btn-primary" onclick="distributeMembers(event)"> <span
                            class="btn-label"><i class="bi bi-arrow-repeat"></i></span> Distribute Members</button>
                    <button type="reset" class="btn btn-labeled btn-secondary" data-bs-dismiss="modal"><span
                            class="btn-label"> <i class="bi bi-x"></i></span> Cancel</button>
                </div>
            </div>
        </div>
    </div> --}}

    <div class="modal fade" id="distributeMembersModal" tabindex="-1" aria-labelledby="distributeMembersModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <!-- Modal Header -->
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="distributeMembersModalLabel">
                        <i class="bi bi-people-fill me-2"></i>Distribute Team Members
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body p-4">
                    <div class="alert alert-info d-flex align-items-center mb-4" role="alert">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        <div>
                            <strong>Important:</strong> This action will redistribute all students in the selected division among existing teams.
                        </div>
                    </div>

                    <form id="distributeMembersForm" action="{{ route('distribute.students') }}" method="POST">
                        @csrf
                        
                        <!-- Division Selection Card -->
                        <div class="card border-warning">
                            <div class="card-header bg-warning bg-opacity-10">
                                <h6 class="mb-0 fw-bold text-warning">
                                    <i class="bi bi-diagram-2 me-2"></i>Division Selection
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3 mt-4">
                                    <label for="" class="form-label fw-bold">
                                        <i class="bi bi-mortarboard text-warning me-1"></i>
                                        Select Division <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-warning text-dark">
                                            <i class="bi bi-people"></i>
                                        </span>
                                        <select id="distribute_division" name="division" class="form-select" required>
                                            <option value="">Choose Division to Redistribute</option>
                                            <option value="Senior High">Senior High School</option>
                                            <option value="Junior High">Junior High School</option>
                                        </select>
                                    </div>
                                    <div class="form-text">
                                        <i class="bi bi-info-circle me-1"></i>
                                        All students in this division will be evenly distributed among teams
                                    </div>
                                </div>

                                    <script>
                                        const divisionStats = @json($divisionStats);
                                    </script>



                                <!-- Division Info Display -->
                                <div id="divisionInfo" class="mt-3">
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <div class="text-center p-3 bg-light rounded">
                                                <i class="bi bi-people-fill text-primary fs-3"></i>
                                                <div class="fw-bold mt-2" id="studentCount"></div>
                                                <small class="text-muted">Students</small>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="text-center p-3 bg-light rounded">
                                                <i class="bi bi-flag-fill text-success fs-3"></i>
                                                <div class="fw-bold mt-2" id="teamCount"></div>
                                                <small class="text-muted">Teams</small>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="text-center p-3 bg-light rounded">
                                                <i class="bi bi-calculator text-warning fs-3"></i>
                                                <div class="fw-bold mt-2" id="avgPerTeam"></div>
                                                <small class="text-muted">Avg per Team</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Warning Section -->
                        <div class="card border-danger mt-3">
                            <div class="card-header bg-danger bg-opacity-10">
                                <h6 class="mb-0 fw-bold text-danger">
                                    <i class="bi bi-exclamation-triangle me-2"></i>Warning
                                </h6>
                            </div>
                            <div class="card-body mt-3">
                                <ul class="mb-0 text-danger">
                                    <li>This action cannot be undone</li>
                                    <li>Current team assignments will be reset</li>
                                    <li>Students will be randomly redistributed</li>
                                    <li>Team leaders will remain in their teams</li>
                                </ul>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer bg-light">
                    <div class="d-flex justify-content-between w-100 align-items-center">
                        <div class="text-muted small">
                            <i class="bi bi-shield-exclamation me-1"></i>
                            This action requires confirmation
                        </div>
                        <div>
                            <button type="button" class="btn btn-outline-secondary me-2" data-bs-dismiss="modal">
                                <i class="bi bi-x-circle me-1"></i>Cancel
                            </button>
                            <button type="button" class="btn btn-warning" id="distributeBtn" onclick="distributeMembers(event)">
                                <i class="bi bi-arrow-repeat me-1"></i>Distribute Members
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const selectDivision = document.getElementById('distribute_division');
            const studentCount = document.getElementById('studentCount');
            const teamCount = document.getElementById('teamCount');
            const avgPerTeam = document.getElementById('avgPerTeam');

            selectDivision.addEventListener('change', function () {
                const selected = this.value;
                if (divisionStats[selected]) {
                    studentCount.textContent = divisionStats[selected].studentCount;
                    teamCount.textContent = divisionStats[selected].teamCount;
                    avgPerTeam.textContent = divisionStats[selected].avgPerTeam;
                } else {
                    // Reset values if no valid selection
                    studentCount.textContent = 0;
                    teamCount.textContent = 0;
                    avgPerTeam.textContent = 0;
                }
            });
        });
    </script>


<style>
    .modal-content {
        border-radius: 15px;
        overflow: hidden;
    }

    .card {
        border-radius: 10px;
    }

    .card-header {
        border-bottom: 1px solid rgba(0,0,0,0.125);
    }

    .input-group-text {
        border: none;
    }

    .form-select:focus {
        border-color: #ffc107;
        box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25);
    }

    .alert {
        border-radius: 10px;
    }

    #divisionInfo .bg-light {
        border: 1px solid #e9ecef;
        transition: all 0.3s ease;
    }

    #divisionInfo .bg-light:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .text-danger li {
        margin-bottom: 0.25rem;
    }

    .btn {
        border-radius: 8px;
    }
</style>




        {{-- <!-- Add Team Modal -->
        <div class="modal fade" id="addTeamModal" tabindex="-1" aria-labelledby="addTeamModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">

                    <form action="{{ route('teams.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div>
                                <div>
                                    <div class="card-header custom-header fw-bold">Add Team Section</div>
                                    <div class="card-body">
                                        <div class="row mb-3 mt-3">
                                            <div class="col-md-12">
                                                <label for="image" class="mb-2">Team Image</label>
                                                <input type="file" name="image" id="image" class="form-control"
                                                    accept="image/*">
                                            </div>

                                            <div class="mb-3 mt-3">
                                                <label for="teamName" class="form-label">Team Name</label>
                                                <input type="text" class="form-control" id="teamName" name="name"
                                                    required>
                                            </div>
                                            <div>
                                                <label for="division" class="form-label">Division</label>
                                                <select class="form-select" id="division" name="division" required>
                                                    <option value="">--Select Division--</option>
                                                    <option value="Senior High">Senior High</option>
                                                    <option value="Junior High">Junior High</option>
                                                </select>
                                            </div>

                                        </div>
                                    </div>

                                    <div>
                                        <div class="card-header custom-header fw-bold">Account Section</div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="mb-3 mt-3">
                                                        <label for="division" class="form-label">Team Leader</label> <br>
                                                        <i><small>Search only among the students you have imported or
                                                                added.</small></i>
                                                        <input type="text" id="teamLeader1"
                                                            class="form-control team-leader-input" name="query"
                                                            placeholder="Search for Team Leaders" required>
                                                        <input type="hidden" id="team_leader_id1" class="form-control"
                                                            name="team_leader">
                                                        <div id="teamLeaderResults1" class="list-group"></div>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label for="teamName" class="form-label">Create Email</label>
                                                        <input type="email" class="form-control" id="teamName"
                                                            name="email" placeholder="Enter email" required>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label for="teamName" class="form-label">Enter Password</label>
                                                        <input type="password" class="form-control" id="teamName"
                                                            name="password" placeholder="password" required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-center">
                                    <button type="submit" class="btn btn-labeled btn-primary"> <span class="btn-label"><i
                                                class="bi bi-save"></i></span> Save</button>
                                    <button type="reset" class="btn btn-labeled btn-secondary"
                                        data-bs-dismiss="modal"><span class="btn-label"><i
                                                class="bi bi-x"></i></span>Cancel</button>
                                </div>
                    </form>
                </div>
            </div>
        </div> --}}


        <div class="modal fade" id="addTeamModal" tabindex="-1" aria-labelledby="addTeamModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="addTeamModalLabel">
                            <i class="bi bi-people-fill me-2"></i>Add New Team
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <form action="{{ route('teams.store') }}" method="POST" enctype="multipart/form-data" id="addTeamForm">
                        @csrf
                        <div class="modal-body p-0">
                            <!-- Team Information Section -->
                            <div class="border-bottom">
                                <div class="bg-light px-4 py-3 border-bottom">
                                    <h6 class="mb-0 fw-bold text-primary">
                                        <i class="bi bi-info-circle me-2"></i>Team Information
                                    </h6>
                                    <small class="text-muted">Basic team details and identification</small>
                                </div>
                                <div class="p-4">
                                    <div class="row g-3">
                                        <!-- Team Image Upload -->
                                        <div class="col-12">
                                            <label for="image" class="form-label fw-bold">
                                                <i class="bi bi-image text-primary me-1"></i>Team Logo/Image
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-primary text-white">
                                                    <i class="bi bi-camera"></i>
                                                </span>
                                                <input type="file" name="image" id="image" class="form-control" accept="image/*">
                                            </div>
                                            <div class="form-text">
                                                <i class="bi bi-info-circle me-1"></i>
                                                Upload team logo or representative image (JPG, PNG, GIF)
                                            </div>
                                            <!-- Image Preview -->
                                            <div id="imagePreview" class="mt-3" style="display: none;">
                                                <img id="previewImg" src="/placeholder.svg" alt="Team Image Preview" class="img-thumbnail" style="max-width: 150px; max-height: 150px;">
                                            </div>
                                        </div>

                                        <!-- Team Name -->
                                        <div class="col-md-8">
                                            <label for="teamName" class="form-label fw-bold">
                                                <i class="bi bi-flag text-primary me-1"></i>Team Name <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-primary text-white">
                                                    <i class="bi bi-people"></i>
                                                </span>
                                                <input type="text" class="form-control" id="teamName" name="name" 
                                                    placeholder="Enter team name" required>
                                            </div>
                                            <div class="form-text">
                                                <i class="bi bi-info-circle me-1"></i>
                                                Choose a unique and memorable team name
                                            </div>
                                        </div>

                                        <!-- Division Selection -->
                                        <div class="col-md-4">
                                            <label for="division" class="form-label fw-bold">
                                                <i class="bi bi-diagram-2 text-primary me-1"></i>Division <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-primary text-white">
                                                    <i class="bi bi-mortarboard"></i>
                                                </span>
                                                <select class="form-select" id="division" name="division" required>
                                                    <option value="">Select Division</option>
                                                    <option value="Senior High">Senior High School</option>
                                                    <option value="Junior High">Junior High School</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Account & Leadership Section -->
                            <div>
                                <div class="bg-light px-4 py-3 border-bottom">
                                    <h6 class="mb-0 fw-bold text-success">
                                        <i class="bi bi-person-badge me-2"></i>Account & Leadership
                                    </h6>
                                    <small class="text-muted">Team leader and login credentials</small>
                                </div>
                                <div class="p-4">
                                    <div class="row g-3">
                                        <!-- Team Leader Search -->
                                        <div class="col-12">
                                            <label for="teamLeader1" class="form-label fw-bold">
                                                <i class="bi bi-person-check text-success me-1"></i>Team Leader <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-success text-white">
                                                    <i class="bi bi-search"></i>
                                                </span>
                                                <input type="text" id="teamLeader1" class="form-control team-leader-input" 
                                                    name="query" placeholder="Search for team leader..." required>
                                            </div>
                                            <input type="hidden" id="team_leader_id1" name="team_leader">
                                            <div id="teamLeaderResults1" class="list-group mt-2"></div>
                                            <div class="form-text">
                                                <i class="bi bi-info-circle me-1"></i>
                                                Search among imported or added students only
                                            </div>
                                        </div>

                                        <!-- Email -->
                                        <div class="col-md-6">
                                            <label for="teamEmail" class="form-label fw-bold">
                                                <i class="bi bi-envelope text-success me-1"></i>Team Email <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-success text-white">
                                                    <i class="bi bi-at"></i>
                                                </span>
                                                <input type="email" class="form-control" id="teamEmail" name="email" 
                                                    placeholder="team@example.com" required>
                                            </div>
                                            <div class="form-text">
                                                <i class="bi bi-info-circle me-1"></i>
                                                This will be used for team login
                                            </div>
                                        </div>

                                        <!-- Password -->
                                        <div class="col-md-6">
                                            <label for="teamPassword" class="form-label fw-bold">
                                                <i class="bi bi-lock text-success me-1"></i>Password <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-success text-white">
                                                    <i class="bi bi-key"></i>
                                                </span>
                                                <input type="password" class="form-control" id="teamPassword" name="password" 
                                                    placeholder="Enter secure password" required>
                                               
                                            </div>
                                            <div class="form-text">
                                                <i class="bi bi-info-circle me-1"></i>
                                                Minimum 8 characters recommended
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Footer -->
                        <div class="modal-footer bg-light">
                            <div class="d-flex justify-content-between w-100">
                                <div class="text-muted small">
                                    <i class="bi bi-info-circle me-1"></i>
                                    All fields marked with <span class="text-danger">*</span> are required
                                </div>
                                <div>
                                    <button type="button" class="btn btn-outline-secondary me-2" data-bs-dismiss="modal">
                                        <i class="bi bi-x-circle me-1"></i>Cancel
                                    </button>
                                    <button type="submit" class="btn btn-primary" id="submitBtn">
                                        <i class="bi bi-check-circle me-1"></i>Create Team
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Image preview functionality
                const imageInput = document.getElementById('image');
                const imagePreview = document.getElementById('imagePreview');
                const previewImg = document.getElementById('previewImg');
                
                if (imageInput) {
                    imageInput.addEventListener('change', function(e) {
                        const file = e.target.files[0];
                        if (file) {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                previewImg.src = e.target.result;
                                imagePreview.style.display = 'block';
                            };
                            reader.readAsDataURL(file);
                        } else {
                            imagePreview.style.display = 'none';
                        }
                    }); 
                }
                
                
                // Form validation
                const form = document.getElementById('addTeamForm');
                const submitBtn = document.getElementById('submitBtn');
                
                if (form) {
                    form.addEventListener('submit', function(e) {
                        // Add loading state
                        submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Creating Team...';
                        submitBtn.disabled = true;
                    });
                    
                    // Real-time validation
                    const requiredFields = form.querySelectorAll('[required]');
                    requiredFields.forEach(field => {
                        field.addEventListener('input', function() {
                            if (this.value.trim() !== '') {
                                this.classList.remove('is-invalid');
                                this.classList.add('is-valid');
                            } else {
                                this.classList.remove('is-valid');
                                this.classList.add('is-invalid');
                            }
                        });
                    });
                }
                
                // Team leader search functionality (if you have existing AJAX code)
                const teamLeaderInput = document.getElementById('teamLeader1');
                const teamLeaderResults = document.getElementById('teamLeaderResults1');
                const teamLeaderIdInput = document.getElementById('team_leader_id1');
                
                if (teamLeaderInput) {
                    let searchTimeout;
                    
                    teamLeaderInput.addEventListener('input', function() {
                        const query = this.value.trim();
                        
                        clearTimeout(searchTimeout);
                        
                        if (query.length < 2) {
                            teamLeaderResults.innerHTML = '';
                            teamLeaderResults.style.display = 'none';
                            return;
                        }
                        
                        searchTimeout = setTimeout(() => {
                            // Add your AJAX search logic here
                            // This is a placeholder for the search functionality
                            teamLeaderResults.innerHTML = `
                                <div class="list-group-item">
                                    <div class="d-flex align-items-center">
                                        <div class="spinner-border spinner-border-sm me-2" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                        <span>Searching for "${query}"...</span>
                                    </div>
                                </div>
                            `;
                            teamLeaderResults.style.display = 'block';
                        }, 300);
                    });
                }
                
                // Reset form when modal is closed
                const modal = document.getElementById('addTeamModal');
                if (modal) {
                    modal.addEventListener('hidden.bs.modal', function() {
                        form.reset();
                        imagePreview.style.display = 'none';
                        teamLeaderResults.innerHTML = '';
                        teamLeaderResults.style.display = 'none';
                        teamLeaderIdInput.value = '';
                        
                        // Reset button state
                        submitBtn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Create Team';
                        submitBtn.disabled = false;
                        
                        // Remove validation classes
                        const inputs = form.querySelectorAll('.form-control, .form-select');
                        inputs.forEach(input => {
                            input.classList.remove('is-valid', 'is-invalid');
                        });
                    });
                }
            });
        </script>

        <style>
            .modal-content {
                border-radius: 15px;
                overflow: hidden;
            }

            .modal-header {
                border-bottom: none;
            }

            .input-group-text {
                border: none;
            }

            .form-control:focus, .form-select:focus {
                border-color: #0d6efd;
                box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
            }

            .list-group-item {
                border: 1px solid #dee2e6;
                cursor: pointer;
                transition: all 0.2s ease;
            }

            .list-group-item:hover {
                background-color: #f8f9fa;
                border-color: #0d6efd;
            }

            #imagePreview {
                text-align: center;
            }

            #imagePreview img {
                border: 3px solid #e9ecef;
                border-radius: 10px;
            }

            .form-text {
                font-size: 0.875rem;
            }

            .bg-light {
                background-color: #f8f9fa !important;
            }

            .section-header {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }
        </style>




    <style>
        .select2-container {
            width: 100% !important;
        }


        .view-members-link:hover {
            color: #ffc107 !important;
            /* changes text color on hover (e.g., yellow) */
            text-decoration: underline;
            transition: 0.2s ease-in-out;
        }

        .card-close {
            position: absolute;
            top: -110px;
            right: -15px;
            color: white;
            font-size: 18px;
            cursor: pointer;
            z-index: 10;
        }


        @font-face {
            font-family: 'Freshman';
            src: url('/assets/fonts/Freshman.ttf') format('truetype');
        }

        .top-header h1 {
            font-family: 'Freshman', sans-serif;
            font-size: 100px;
            color: #008c7e;
            text-shadow: 5px 6px 2px rgba(0, 0, 0, 0.3);
        }

        .start-stream-btn {
            background-color: #2315dd;
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 4px;
            cursor: pointer;
            align-items: center;
        }

        .end-stream-btn {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 4px;
            cursor: pointer;
            align-items: center;
        }

        .stream-btn::after {
            content: "•";
            margin-left: 8px;
            font-size: 20px;
        }

        .user-location {
            font-size: 20px;
            color: #4635dc;
            /* Bootstrap red */
            cursor: pointer;
        }

        .trash-icon {
            font-size: 20px;
            color: #dc3545;
            /* Bootstrap red */
            cursor: pointer;
        }

        .player-count {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .section h2 {
            font-family: 'Freshman', sans-serif;
            font-size: 50px;
            color: #03655b;
            text-shadow: 5px 6px 2px rgba(0,0,0,0.3);
        }

        /* Game Cards with Tilt Effect */
        .game-cards {
            display: flex;
            justify-content: center;
            gap: 15px;
            padding: 10px 0;
        }

        .game-card {
            width: 150px;
            height: 200px;
            border-radius: 10px;
            position: relative;
            overflow: hidden;
            transform: skewX(-10deg);
            transition: transform 0.3s;
            cursor: pointer;
            margin-left: 10px;
        }

        .game-card:hover {
            transform: skewX(-10deg) scale(1.05);
        }

        .card-content {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            padding: 15px;
            color: white;
            transform: skewX(10deg);
            /* Counter-skew the content */
        }

        .game-img {
            position: absolute;
            top: -12%;
            left: 55%;
            transform: translate(-50%, -80%) skewX(-10deg);
        }

        .game-card h3 {
            margin-bottom: 5px;
            font-size: 16px;
        }

        .game-card p {
            font-size: 12px;
            opacity: 0.8;
        }

        /* Card Colors */
        .purple {
            background: linear-gradient(135deg, #673ab7, #4a148c);
        }

        .orange {
            background: linear-gradient(135deg, #ff5722, #bf360c);
        }

        .teal {
            background: linear-gradient(135deg, #009688, #004d40);
        }

        .blue {
            background: linear-gradient(135deg, #2196f3, #0d47a1);
        }

        .red {
            background: linear-gradient(135deg, #f44336, #b71c1c);
        }

        /* Sidebar */
        .sidebar-right {
            width: auto;
            background-color: #f3f0ff;
            padding: 20px;
            border-radius: 5px;
            border-left: 1px solid #eee;
        }

        .sidebar-right h2 {
            font-family: 'Freshman', sans-serif;
            font-weight: bold;
            font-size: 32px;
            color: #00675a;
            text-shadow: 1px 1px 2px rgba(119, 119, 119, 0.3);
        }

        .sidebar-right h1 {
            font-family: 'Freshman', sans-serif;
            font-weight: bold;
            font-size: 50px;
            color: #00675a;
            text-shadow: 5px 6px 2px rgba(0,0,0,0.3);
        }

        .sidebar-section {
            margin-bottom: 25px;
        }

        .sidebar-section h3 {
            margin-bottom: 15px;
            font-size: 16px;
        }

        .popular-game {
            display: flex;
            align-items: center;
            background-color: white;
            border-radius: 10px;
            padding: 10px;
            margin-bottom: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .game-icon {
            margin-right: 10px;
        }

        .icon-bg {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        .game-info {
            flex: 1;
        }

        .game-info h4 {
            font-size: 14px;
            margin-bottom: 2px;
        }

        .game-info p {
            font-size: 11px;
            color: #666;
        }

        .player-count {
            display: flex;
            gap: 12px;
        }

        .dot {
            width: 8px;
            height: 8px;
            background-color: #333;
            border-radius: 50%;
            opacity: 0.7;
        }
    </style>

    <section class="section dashboard">

        <script>
            function startCesas(ev) {
                ev.preventDefault(); // Prevent the default action

                Swal.fire({
                    title: 'Start CeSA Days?',
                    text: "Pressing this button will start CeSA Days",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, Start CeSA Days!',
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

        <script>
            function endCesas(ev) {
                ev.preventDefault(); // Prevent the default action

                Swal.fire({
                    title: 'End CeSA Days?',
                    text: "End CeSA days will be deactivated!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, End CeSA Days!',
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Submit the form
                        document.getElementById('endCesaForm').submit();

                        // Add a new then block for additional actions
                        swal({
                            title: "Deactivated!",
                            text: "CeSA Days have been deactivated.",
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
                document.querySelectorAll('.end-cesa-link').forEach(function(link) {
                    link.addEventListener('click', function(event) {
                        event.preventDefault();
                        $('#endCesaModal').modal('show');
                    });
                });
            });
        </script>

        {{-- Search facilitator js --}}
        {{-- <script>
            document.addEventListener('DOMContentLoaded', function() {
                const facilitatorInputs = document.querySelectorAll('.facilitator-input');

                facilitatorInputs.forEach(input => {
                    input.addEventListener('input', function() {
                        let query = this.value;
                        let eventId = this.id.replace('facilitator', '');
                        let resultsContainer = document.getElementById('facilitatorResults' + eventId);

                        if (query.length > 2) {
                            fetch(`/search-facilitators?query=${query}`)
                                .then(response => response.json())
                                .then(data => {
                                    resultsContainer.innerHTML = '';
                                    data.forEach(facilitator => {
                                        let item = document.createElement('a');
                                        item.href = '#';
                                        item.classList.add('list-group-item',
                                            'list-group-item-action');
                                        item.innerHTML =
                                            `<strong>${facilitator.name}</strong><br><small>${facilitator.grade_level}</small>`;
                                        item.dataset.id = facilitator.id;
                                        item.dataset.email = facilitator.email;

                                        item.addEventListener('click', function() {
                                            let facilitatorInput = document
                                                .getElementById('facilitator' +
                                                    eventId);
                                            let facilitatorIdInput = document
                                                .getElementById('facilitator_id' +
                                                    eventId);
                                           
                                            facilitatorInput.value = facilitator
                                                .name;
                                            facilitatorIdInput.value = facilitator
                                                .id;

                                            resultsContainer.innerHTML = '';
                                        });
                                        resultsContainer.appendChild(item);
                                    });
                                });
                        } else {
                            resultsContainer.innerHTML = '';
                        }
                    });
                });

                const modals = document.querySelectorAll('.modal');

                modals.forEach(modal => {
                    modal.addEventListener('hidden.bs.modal', function() {
                        const input = modal.querySelector('.facilitator-input');
                        const resultsContainer = modal.querySelector('.facilitator-results');
                        const facilitatorIdInput = modal.querySelector('input[name="facilitator_id"]');
                        const facilitatorEmailInput = modal.querySelector('input[name="facilitator_email"]'); // Email input reset

                        input.value = input.dataset.initialValue || '';
                        facilitatorIdInput.value = '';
                        resultsContainer.innerHTML = '';
                    });

                    modal.addEventListener('shown.bs.modal', function() {
                        const input = modal.querySelector('.facilitator-input');
                        input.dataset.initialValue = input.value;
                    });
                });
            });
        </script> --}}
        {{-- End Search facilitator js --}}

        {{-- Search team leader js --}}
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const teamLeaderInputs = document.querySelectorAll('.team-leader-input');

                teamLeaderInputs.forEach(input => {
                    input.addEventListener('input', function() {
                        let query = this.value;
                        let eventId = this.id.replace('teamLeader', '');
                        let resultsContainer = document.getElementById('teamLeaderResults' + eventId);

                        if (query.length > 2) {
                            fetch(`/search-team-leaders?query=${query}`)
                                .then(response => response.json())
                                .then(data => {
                                    resultsContainer.innerHTML = '';
                                    data.forEach(teamLeader => {
                                        let item = document.createElement('a');
                                        item.href = '#';
                                        item.classList.add('list-group-item',
                                            'list-group-item-action');
                                        item.innerHTML =
                                            `<strong>${teamLeader.name}</strong> <br>`;
                                        item.dataset.id = teamLeader.id;
                                        item.addEventListener('click', function() {
                                            let teamLeaderInput = document
                                                .getElementById('teamLeader' +
                                                    eventId);
                                            let teamLeaderIdInput = document
                                                .getElementById('team_leader_id' +
                                                    eventId);

                                            teamLeaderInput.value = this
                                                .textContent;
                                            teamLeaderIdInput.value = this.dataset
                                                .id;

                                            resultsContainer.innerHTML = '';
                                        });
                                        resultsContainer.appendChild(item);
                                    });
                                });
                        } else {
                            resultsContainer.innerHTML = '';
                        }
                    });
                });

                const modals = document.querySelectorAll('.modal');

                modals.forEach(modal => {
                    modal.addEventListener('hidden.bs.modal', function() {
                        const input = modal.querySelector('.team-leader-input');
                        const resultsContainer = modal.querySelector('.team-leader-results');
                        const teamLeaderIdInput = modal.querySelector('input[name="team_leader_id"]');

                        input.value = input.dataset.initialValue || '';
                        teamLeaderIdInput.value = '';
                        resultsContainer.innerHTML = '';
                    });

                    modal.addEventListener('shown.bs.modal', function() {
                        const input = modal.querySelector('.team-leader-input');
                        input.dataset.initialValue = input.value;
                    });
                });
            });
        </script>
        {{-- End Search team leader js --}}

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
                var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl)
                })
            });
        </script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const cards = document.querySelectorAll('.open-edit-modal');

                cards.forEach(card => {
                    card.addEventListener('click', function(e) {
                        // Don't open modal if a link or button inside the card was clicked
                        if (e.target.closest('a') || e.target.closest('button') || e.target.classList
                            .contains('card-close')) {
                            return;
                        }

                        const modalTarget = card.getAttribute('data-bs-target');
                        const modal = new bootstrap.Modal(document.querySelector(modalTarget));
                        modal.show();
                    });
                });
            });
        </script>

        <script>
            function deleteAlert(ev) {
                ev.preventDefault();
                var urlToRedirect = ev.currentTarget.getAttribute('href');
                console.log(urlToRedirect);
                swal({
                        title: "Are you sure to Delete this Team?",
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
            function resetMembers(ev) {
                ev.preventDefault(); // Prevent the default action

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, reset them!',
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('resetMembersForm').submit();
                    }
                });
            }

            document.addEventListener('DOMContentLoaded', function() {
                document.querySelectorAll('.reset-members-link').forEach(function(link) {
                    link.addEventListener('click', function(event) {
                        event.preventDefault();
                        $('#resetMembersModal').modal('show');
                    });
                });
            });
        </script>

        <script>
            function distributeMembers(ev) {
                ev.preventDefault(); // Prevent the default action

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, distribute them!',
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('distributeMembersForm').submit();
                    }
                });
            }

            document.addEventListener('DOMContentLoaded', function() {
                document.querySelectorAll('.distribute-members-link').forEach(function(link) {
                    link.addEventListener('click', function(event) {
                        event.preventDefault();
                        $('#distributeMembersModal').modal('show');
                    });
                });
            });
        </script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                document.querySelectorAll('.select-event-modal').forEach(function(link) {
                    link.addEventListener('click', function(event) {
                        event.preventDefault();
                        $('#selectEventModal').modal('show');
                    });
                });
            });
        </script>

        <script>
            $(document).ready(function() {
                // Initialize Select2 for each modal
                @foreach ($teams as $team)
                    $('#students{{ $team->id }}').select2({
                        placeholder: "Select students",
                        dropdownParent: $('#addMemberModal{{ $team->id }}')
                    });
                @endforeach
            });
        </script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                @foreach ($events as $event)
                    document.getElementById('facilitator{{ $event->id }}').addEventListener('keyup', function() {
                        let query = this.value;
                        if (query.length > 2) {
                            fetch(`/search-students?query=${query}`)
                                .then(response => response.json())
                                .then(data => {
                                    let list = document.getElementById(
                                        'facilitatorList{{ $event->id }}');
                                    list.innerHTML = '';
                                    data.forEach(student => {
                                        let item = document.createElement('a');
                                        item.classList.add('list-group-item',
                                            'list-group-item-action');
                                        item.textContent = student.name;
                                        item.dataset.id = student.id;
                                        item.href = '#';
                                        item.onclick = function(e) {
                                            e.preventDefault();
                                            document.getElementById(
                                                    'facilitator{{ $event->id }}').value =
                                                student.name;
                                            list.innerHTML = '';
                                        };
                                        list.appendChild(item);
                                    });
                                });
                        } else {
                            document.getElementById('facilitatorList{{ $event->id }}').innerHTML = '';
                        }
                    });
                @endforeach
            });
        </script>

        <script>
            function confirmDelete(eventId) {
                // Show SweetAlert confirmation dialog
                swal({
                        title: "Are you sure?",
                        text: "Once deleted, you will not be able to recover this event!",
                        icon: "warning",
                        buttons: true,
                        dangerMode: true,
                    })
                    .then((willDelete) => {
                        if (willDelete) {
                            // If confirmed, submit the form
                            document.getElementById('delete-form-' + eventId).submit();
                            // Show a success message
                            swal("Deleted!", "Your event has been deleted.", "success");
                        } else {
                            swal("Your event is safe!");
                        }
                    });
            }
        </script>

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
       

        <style>
            .custom-header {
                background-color: #017ef7;
                /* Change to any color */
                color: white;
                /* Ensure text is readable */
                font-size: 15px;
            }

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
                                
                            
    </section>

     @php
    $introSteps = [
      
        ['element' => '.end-cesa', 'intro' => 'Click this to end the current CESA session.'],
        ['element' => '.add-team', 'intro' => 'Click here to add a new team.'],
        ['element' => '.distribution-members', 'intro' => 'This section displays how members are distributed among teams.'],
        ['element' => '.reset-distributions', 'intro' => '⚠️ Warning: Clicking this will reset all team member distributions. This action cannot be undone.'],
        ['element' => '.game-cards', 'intro' => 'These are the teams. Click a team to view and edit.'],
        ['element' => '.view-members-link', 'intro' => 'Click this link to view all members assigned to a team. You can also reassign members to a different team if needed.'],
        ['element' => '.search-bar', 'intro' => 'Use this search bar to find specific events.'],
        ['element' => '.select-event', 'intro' => 'Click here to select an event from the list.'],
        ['element' => '.assign-facilitator', 'intro' => 'Use this to assign a facilitator to an event.'],
        ['element' => '.list-of-event', 'intro' => 'This shows the complete list of created events.']
     
    ];
    $tourKey = 'tour_dashboard';
  @endphp

@endsection 
