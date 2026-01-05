@extends('layouts.index')

@section('content')
<div class="card">
    <div class="card-title text-center">
        @if($activeCesa)
            <div class="top-header">
                <h1 class="top-header text-center mt-4">{{ $activeCesa->theme }}</h1>
            </div>
            <h2> CeSA Year <b>{{ $activeCesa->year }}</b> </h2>
        @else
            <h2 class="display-6 text-center mt-4">No active CESA Day</h2>
        @endif
    </div>
</div>

<div class="pagetitle">
    <h1>Events</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/home">Home</a></li>
            <li class="breadcrumb-item active">Tournaments</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<section class="section dashboard">
    <div class="row">
        <div class="col-lg-12">     
            <div class="card">
                <div class="card-body">
                    <!-- Success Messages -->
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
                            title: "Event Created successfully"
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
                            title: "Event Edited successfully"
                        });
                    </script>
                    @endsession 

                    <!-- Delete Alert Script -->
                    <script>
                        function deleteAlert(ev) {
                            ev.preventDefault();
                            var urlToRedirect = ev.currentTarget.getAttribute('href');  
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

                    <!-- Add Schedule Button -->
                    <a href="{{ route('tournaments.create') }}">
                        <button type="button" class="btn btn-labeled btn-primary mt-3 create-tournament">
                            <span class="btn-label"><i class="bi bi-calendar-plus"></i></span> Create Tournament
                        </button>
                    </a>
                    
                    <div class="text-center card-title">
                        <div class="top-header">
                            <h2 class="top-header text-center mt-4">List of Tournaments</h2>
                        </div>
                    </div>
                    
                    <!-- Tabs for Senior High and Junior High -->
                    <ul class="nav nav-tabs nav-tabs-bordered">
                        <li class="nav-item">
                            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#seniorHigh"> <b>Senior High</b></button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#juniorHigh"> <b>Junior High</b></button>
                        </li>
                    </ul>

                    {{-- <div class="tab-content pt-2">
                        <!-- Senior High Tab -->
                        <div class="tab-pane fade show active" id="seniorHigh">
                            <table class="table datatable">
                                <thead>
                                    <tr>
                                        <th>Tournament</th>
                                        <th>Facilitator</th>
                                        <th>Category</th>
                                        <th>Type</th>
                                        <th>Progress</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($tournaments as $tournament)
                                        @if ($tournament->division == 'Senior High') <!-- Adjust according to your actual division identifier -->
                                        <tr>
                                            <td>{{ $tournament->createdEvent->getEvent->name }}</td>
                                            <td>{{ $tournament->createdEvent->getFacilitator->name }}</td>
                                            <td>{{ $tournament->category }}</td>
                                            <td>
                                                @if(  $tournament->type == "double_elimination")
                                                    Double Elimination
                                                @endif
                                                @if(  $tournament->type == "single_elimination")
                                                    Single Elimination
                                                @endif
                                                @if(  $tournament->type == "round_robin")
                                                    Round Robin
                                                @endif 
                                            </td>
                                            <td>
                                                @php
                                                    $totalGames = $tournament->games()->count();
                                                    $completedGames = $tournament->games()->whereNotNull('winner_id')->count();
                                                    $percentage = $totalGames > 0 ? ($completedGames / $totalGames) * 100 : 0;
                                                @endphp
                                                <div class="progress" style="height: 20px;">
                                                    <div class="progress-bar progress-bar-striped bg-success" role="progressbar" 
                                                         style="width: {{ $percentage }}%;" 
                                                         aria-valuenow="{{ $percentage }}" 
                                                         aria-valuemin="0" 
                                                         aria-valuemax="100">
                                                        {{ number_format($percentage, 1) }}%
                                                    </div>
                                                </div>
                                                <small>({{ $completedGames }}/{{ $totalGames }} games)</small>
                                            </td>
                                            <td>
                                                <a href="{{ route('tournaments.show', $tournament->id) }}" class="btn btn-primary"> <i class="bi bi-calendar-plus"></i></a>
                                                <a onclick="deleteAlert(event)" href="{{ url('tournament_delete', $tournament->id) }}" class="btn btn-danger"> <i class="bi bi-trash"></i></a>
                                            </td>
                                        </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Junior High Tab -->
                        <div class="tab-pane fade" id="juniorHigh">
                            <table class="table datatable">
                                <thead>
                                    <tr>
                                        <th>Event Name</th>
                                        <th>Facilitator</th>
                                        <th>Category</th>
                                        <th>Type</th>
                                        <th>Progress</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($tournaments as $tournament)
                                        @if ($tournament->division == 'Junior High') <!-- Adjust according to your actual division identifier -->
                                        <tr>
                                            <td>{{ $tournament->createdEvent->getEvent->name }}</td>
                                            <td>{{ $tournament->createdEvent->getFacilitator->name }}</td>
                                            <td>{{ $tournament->category }}</td>
                                            <td>
                                                @if(  $tournament->type == "double_elimination")
                                                    Double Elimination
                                                @endif
                                                @if(  $tournament->type == "single_elimination")
                                                    Single Elimination
                                                @endif
                                                @if(  $tournament->type == "round_robin")
                                                    Round Robin
                                                @endif 
                                            </td>
                                            <td>
                                                @php
                                                    $totalGames = $tournament->games()->count();
                                                    $completedGames = $tournament->games()->whereNotNull('winner_id')->count();
                                                    $percentage = $totalGames > 0 ? ($completedGames / $totalGames) * 100 : 0;
                                                @endphp
                                                <div class="progress" style="height: 20px;">
                                                    <div class="progress-bar progress-bar-striped bg-success" role="progressbar" 
                                                         style="width: {{ $percentage }}%;" 
                                                         aria-valuenow="{{ $percentage }}" 
                                                         aria-valuemin="0" 
                                                         aria-valuemax="100">
                                                        {{ number_format($percentage, 1) }}%
                                                    </div>
                                                </div>
                                                <small>({{ $completedGames }}/{{ $totalGames }} games)</small>
                                            </td>
                                            <td>
                                                <a href="{{ route('tournaments.show', $tournament->id) }}" class="btn btn-primary"> <i class="bi bi-calendar-plus"></i></a>
                                                <a onclick="deleteAlert(event)" href="{{ url('tournament_delete', $tournament->id) }}" class="btn btn-danger"> <i class="bi bi-trash"></i></a>
                                            </td>
                                        </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div> --}}

                    <div class="tab-content pt-3">
                        <!-- Senior High Tab -->
                        <div class="tab-pane fade show active" id="seniorHigh">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-primary text-white">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-mortarboard-fill fs-4 me-2"></i>
                                            <div>
                                                <h5 class="mb-0">Senior High School Tournaments</h5>
                                                <small id="seniorHighCount">{{ $tournaments->where('division', 'Senior High')->count() }} tournaments</small>
                                            </div>
                                        </div>
                                        <!-- Sport Filter for Senior High -->
                                        <div class="d-flex align-items-center">
                                            <label class="form-label text-white me-2 mb-0">Filter by Sport:</label>
                                            <select class="form-select form-select-sm" id="seniorHighSportFilter" style="min-width: 150px;">
                                                <option value="">All Sports</option>
                                                @php
                                                    $seniorHighSports = $tournaments->where('division', 'Senior High')
                                                        ->groupBy(function($tournament) {
                                                            return $tournament->createdEvent->getEvent->name;
                                                        })->keys();
                                                @endphp
                                                @foreach($seniorHighSports as $sport)
                                                    <option value="{{ $sport }}">{{ $sport }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0" id="seniorHighTable">
                                            <thead class="table-light">
                                                <tr>
                                                    <th class="fw-bold sortable" data-sort="tournament">
                                                        <i class="bi bi-trophy me-1"></i>Tournament 
                                                        <i class="bi bi-arrow-down-up ms-1 text-muted"></i>
                                                    </th>
                                                    <th class="fw-bold sortable" data-sort="facilitator">
                                                        <i class="bi bi-person-badge me-1"></i>Facilitator
                                                        <i class="bi bi-arrow-down-up ms-1 text-muted"></i>
                                                    </th>
                                                    <th class="fw-bold sortable" data-sort="category">
                                                        <i class="bi bi-gender-ambiguous me-1"></i>Category
                                                        <i class="bi bi-arrow-down-up ms-1 text-muted"></i>
                                                    </th>
                                                    <th class="fw-bold sortable" data-sort="type">
                                                        <i class="bi bi-diagram-3 me-1"></i>Type
                                                        <i class="bi bi-arrow-down-up ms-1 text-muted"></i>
                                                    </th>
                                                    <th class="fw-bold sortable" data-sort="progress">
                                                        <i class="bi bi-graph-up me-1"></i>Progress
                                                        <i class="bi bi-arrow-down-up ms-1 text-muted"></i>
                                                    </th>
                                                    <th class="fw-bold text-center"><i class="bi bi-gear me-1"></i>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $seniorHighTournaments = $tournaments->where('division', 'Senior High')
                                                        ->sortBy(function($tournament) {
                                                            return $tournament->createdEvent->getEvent->name;
                                                        });
                                                @endphp
                                                
                                                @if($seniorHighTournaments->isEmpty())
                                                    <tr class="no-tournaments">
                                                        <td colspan="6" class="text-center py-5">
                                                            <div class="text-muted">
                                                                <i class="bi bi-trophy display-1 text-muted mb-3"></i>
                                                                <h5>No Senior High Tournaments</h5>
                                                                <p class="mb-0">No tournaments have been created for Senior High division yet.</p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @else
                                                    @foreach ($seniorHighTournaments as $tournament)
                                                        <tr class="align-middle tournament-row" 
                                                            data-sport="{{ $tournament->createdEvent->getEvent->name }}"
                                                            data-tournament="{{ $tournament->createdEvent->getEvent->name }}"
                                                            data-facilitator="{{ $tournament->createdEvent->getFacilitator->name }}"
                                                            data-category="{{ $tournament->category }}"
                                                            data-type="{{ $tournament->type }}"
                                                            data-progress="{{ $tournament->games()->count() > 0 ? ($tournament->games()->whereNotNull('winner_id')->count() / $tournament->games()->count()) * 100 : 0 }}">
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                                                        @if(str_contains(strtolower($tournament->createdEvent->getEvent->name), 'basketball'))
                                                                            <i class="bi bi-dribbble text-primary"></i>
                                                                        @elseif(str_contains(strtolower($tournament->createdEvent->getEvent->name), 'volleyball'))
                                                                            <i class="bi bi-circle text-primary"></i>
                                                                        @elseif(str_contains(strtolower($tournament->createdEvent->getEvent->name), 'football'))
                                                                            <i class="bi bi-football text-primary"></i>
                                                                        @else
                                                                            <i class="bi bi-trophy text-primary"></i>
                                                                        @endif
                                                                    </div>
                                                                    <div>
                                                                        <div class="fw-bold">{{ $tournament->createdEvent->getEvent->name }}</div>
                                                                        <small class="text-muted">Senior High Division</small>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="bg-info bg-opacity-10 rounded-circle p-1 me-2">
                                                                        <i class="bi bi-person text-info"></i>
                                                                    </div>
                                                                    <span class="fw-medium">{{ $tournament->createdEvent->getFacilitator->name }}</span>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <span class="badge {{ $tournament->category == "Men's Category" ? 'bg-primary' : 'bg-danger' }} px-3 py-2">
                                                                    {{ $tournament->category }}
                                                                </span>
                                                            </td>
                                                            <td>
                                                                @php
                                                                    $typeConfig = [
                                                                        'double_elimination' => ['text' => 'Double Elimination', 'class' => 'bg-warning'],
                                                                        'single_elimination' => ['text' => 'Single Elimination', 'class' => 'bg-success'],
                                                                        'round_robin' => ['text' => 'Round Robin', 'class' => 'bg-info']
                                                                    ];
                                                                    $config = $typeConfig[$tournament->type] ?? ['text' => 'Unknown', 'class' => 'bg-secondary'];
                                                                @endphp
                                                                <span class="badge {{ $config['class'] }} px-3 py-2">
                                                                    {{ $config['text'] }}
                                                                </span>
                                                            </td>
                                                            <td>
                                                                @php
                                                                    $totalGames = $tournament->games()->count();
                                                                    $completedGames = $tournament->games()->whereNotNull('winner_id')->count();
                                                                    $percentage = $totalGames > 0 ? ($completedGames / $totalGames) * 100 : 0;
                                                                    $progressClass = $percentage == 100 ? 'bg-success' : ($percentage >= 50 ? 'bg-warning' : 'bg-info');
                                                                @endphp
                                                                <div class="progress mb-1" style="height: 8px;">
                                                                    <div class="progress-bar {{ $progressClass }}" role="progressbar" 
                                                                        style="width: {{ $percentage }}%;" 
                                                                        aria-valuenow="{{ $percentage }}" 
                                                                        aria-valuemin="0" 
                                                                        aria-valuemax="100">
                                                                    </div>
                                                                </div>
                                                                <div class="d-flex justify-content-between align-items-center">
                                                                    <small class="fw-bold">{{ number_format($percentage, 1) }}%</small>
                                                                    <small class="text-muted">({{ $completedGames }}/{{ $totalGames }})</small>
                                                                </div>
                                                            </td>
                                                            <td class="text-center">
                                                                <div  role="group">
                                                                    <a href="{{ route('tournaments.show', $tournament->id) }}" 
                                                                    class="btn btn-sm btn-outline-primary manage-tournament" 
                                                                    title="Manage Tournament">
                                                                        <i class="bi bi-calendar-plus"></i>
                                                                    </a>
                                                                    <button type="button" 
                                                                            class="btn btn-sm btn-outline-danger" 
                                                                            onclick="deleteAlert(event)" 
                                                                            data-href="{{ url('tournament_delete', $tournament->id) }}" 
                                                                            title="Delete Tournament">
                                                                        <i class="bi bi-trash"></i>
                                                                    </button>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Junior High Tab -->
                        <div class="tab-pane fade" id="juniorHigh">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-success text-white">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-book-fill fs-4 me-2"></i>
                                            <div>
                                                <h5 class="mb-0">Junior High School Tournaments</h5>
                                                <small id="juniorHighCount">{{ $tournaments->where('division', 'Junior High')->count() }} tournaments</small>
                                            </div>
                                        </div>
                                        <!-- Sport Filter for Junior High -->
                                        <div class="d-flex align-items-center">
                                            <label class="form-label text-white me-2 mb-0">Filter by Sport:</label>
                                            <select class="form-select form-select-sm" id="juniorHighSportFilter" style="min-width: 150px;">
                                                <option value="">All Sports</option>
                                                @php
                                                    $juniorHighSports = $tournaments->where('division', 'Junior High')
                                                        ->groupBy(function($tournament) {
                                                            return $tournament->createdEvent->getEvent->name;
                                                        })->keys();
                                                @endphp
                                                @foreach($juniorHighSports as $sport)
                                                    <option value="{{ $sport }}">{{ $sport }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0" id="juniorHighTable">
                                            <thead class="table-light">
                                                <tr>
                                                    <th class="fw-bold sortable" data-sort="tournament">
                                                        <i class="bi bi-trophy me-1"></i>Tournament 
                                                        <i class="bi bi-arrow-down-up ms-1 text-muted"></i>
                                                    </th>
                                                    <th class="fw-bold sortable" data-sort="facilitator">
                                                        <i class="bi bi-person-badge me-1"></i>Facilitator
                                                        <i class="bi bi-arrow-down-up ms-1 text-muted"></i>
                                                    </th>
                                                    <th class="fw-bold sortable" data-sort="category">
                                                        <i class="bi bi-gender-ambiguous me-1"></i>Category
                                                        <i class="bi bi-arrow-down-up ms-1 text-muted"></i>
                                                    </th>
                                                    <th class="fw-bold sortable" data-sort="type">
                                                        <i class="bi bi-diagram-3 me-1"></i>Type
                                                        <i class="bi bi-arrow-down-up ms-1 text-muted"></i>
                                                    </th>
                                                    <th class="fw-bold sortable" data-sort="progress">
                                                        <i class="bi bi-graph-up me-1"></i>Progress
                                                        <i class="bi bi-arrow-down-up ms-1 text-muted"></i>
                                                    </th>
                                                    <th class="fw-bold text-center"><i class="bi bi-gear me-1"></i>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $juniorHighTournaments = $tournaments->where('division', 'Junior High')
                                                        ->sortBy(function($tournament) {
                                                            return $tournament->createdEvent->getEvent->name;
                                                        });
                                                @endphp
                                                
                                                @if($juniorHighTournaments->isEmpty())
                                                    <tr class="no-tournaments">
                                                        <td colspan="6" class="text-center py-5">
                                                            <div class="text-muted">
                                                                <i class="bi bi-trophy display-1 text-muted mb-3"></i>
                                                                <h5>No Junior High Tournaments</h5>
                                                                <p class="mb-0">No tournaments have been created for Junior High division yet.</p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @else
                                                    @foreach ($juniorHighTournaments as $tournament)
                                                        <tr class="align-middle tournament-row" 
                                                            data-sport="{{ $tournament->createdEvent->getEvent->name }}"
                                                            data-tournament="{{ $tournament->createdEvent->getEvent->name }}"
                                                            data-facilitator="{{ $tournament->createdEvent->getFacilitator->name }}"
                                                            data-category="{{ $tournament->category }}"
                                                            data-type="{{ $tournament->type }}"
                                                            data-progress="{{ $tournament->games()->count() > 0 ? ($tournament->games()->whereNotNull('winner_id')->count() / $tournament->games()->count()) * 100 : 0 }}">
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3">
                                                                        @if(str_contains(strtolower($tournament->createdEvent->getEvent->name), 'basketball'))
                                                                            <i class="bi bi-dribbble text-success"></i>
                                                                        @elseif(str_contains(strtolower($tournament->createdEvent->getEvent->name), 'volleyball'))
                                                                            <i class="bi bi-circle text-success"></i>
                                                                        @elseif(str_contains(strtolower($tournament->createdEvent->getEvent->name), 'football'))
                                                                            <i class="bi bi-football text-success"></i>
                                                                        @else
                                                                            <i class="bi bi-trophy text-success"></i>
                                                                        @endif
                                                                    </div>
                                                                    <div>
                                                                        <div class="fw-bold">{{ $tournament->createdEvent->getEvent->name }}</div>
                                                                        <small class="text-muted">Junior High Division</small>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="bg-info bg-opacity-10 rounded-circle p-1 me-2">
                                                                        <i class="bi bi-person text-info"></i>
                                                                    </div>
                                                                    <span class="fw-medium">{{ $tournament->createdEvent->getFacilitator->name }}</span>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <span class="badge {{ $tournament->category == "Men's Category" ? 'bg-primary' : 'bg-danger' }} px-3 py-2">
                                                                    {{ $tournament->category }}
                                                                </span>
                                                            </td>
                                                            <td>
                                                                @php
                                                                    $typeConfig = [
                                                                        'double_elimination' => ['text' => 'Double Elimination', 'class' => 'bg-warning'],
                                                                        'single_elimination' => ['text' => 'Single Elimination', 'class' => 'bg-success'],
                                                                        'round_robin' => ['text' => 'Round Robin', 'class' => 'bg-info']
                                                                    ];
                                                                    $config = $typeConfig[$tournament->type] ?? ['text' => 'Unknown', 'class' => 'bg-secondary'];
                                                                @endphp
                                                                <span class="badge {{ $config['class'] }} px-3 py-2">
                                                                    {{ $config['text'] }}
                                                                </span>
                                                            </td>
                                                            <td>
                                                                @php
                                                                    $totalGames = $tournament->games()->count();
                                                                    $completedGames = $tournament->games()->whereNotNull('winner_id')->count();
                                                                    $percentage = $totalGames > 0 ? ($completedGames / $totalGames) * 100 : 0;
                                                                    $progressClass = $percentage == 100 ? 'bg-success' : ($percentage >= 50 ? 'bg-warning' : 'bg-info');
                                                                @endphp
                                                                <div class="progress mb-1" style="height: 8px;">
                                                                    <div class="progress-bar {{ $progressClass }}" role="progressbar" 
                                                                        style="width: {{ $percentage }}%;" 
                                                                        aria-valuenow="{{ $percentage }}" 
                                                                        aria-valuemin="0" 
                                                                        aria-valuemax="100">
                                                                    </div>
                                                                </div>
                                                                <div class="d-flex justify-content-between align-items-center">
                                                                    <small class="fw-bold">{{ number_format($percentage, 1) }}%</small>
                                                                    <small class="text-muted">({{ $completedGames }}/{{ $totalGames }})</small>
                                                                </div>
                                                            </td>
                                                            <td class="text-center">
                                                                <div role="group">
                                                                    <a href="{{ route('tournaments.show', $tournament->id) }}" 
                                                                    class="btn btn-sm btn-outline-success" 
                                                                    title="Manage Tournament">
                                                                        <i class="bi bi-calendar-plus"></i>
                                                                    </a>
                                                                    <button type="button" 
                                                                            class="btn btn-sm btn-outline-danger" 
                                                                            onclick="deleteAlert(event)" 
                                                                            data-href="{{ url('tournament_delete', $tournament->id) }}" 
                                                                            title="Delete Tournament">
                                                                        <i class="bi bi-trash"></i>
                                                                    </button>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

<style>
    .sortable {
        cursor: pointer;
        user-select: none;
        transition: all 0.2s ease;
    }

    .sortable:hover {
        background-color: rgba(0,0,0,0.05);
    }

    .sortable.asc .bi-arrow-down-up:before {
        content: "\f128"; /* bi-arrow-up */
        color: #0d6efd !important;
    }

    .sortable.desc .bi-arrow-down-up:before {
        content: "\f12f"; /* bi-arrow-down */
        color: #0d6efd !important;
    }

    .tournament-row {
        transition: all 0.2s ease;
    }

    .tournament-row.filtered-out {
        display: none;
    }

    .no-results {
        display: none;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize sorting and filtering for both tables
        initializeTable('seniorHighTable', 'seniorHighSportFilter', 'seniorHighCount');
        initializeTable('juniorHighTable', 'juniorHighSportFilter', 'juniorHighCount');
        
        function initializeTable(tableId, filterId, countId) {
            const table = document.getElementById(tableId);
            const filter = document.getElementById(filterId);
            const countElement = document.getElementById(countId);
            
            if (!table || !filter) return;
            
            // Sport filtering
            filter.addEventListener('change', function() {
                const selectedSport = this.value.toLowerCase();
                const rows = table.querySelectorAll('.tournament-row');
                let visibleCount = 0;
                
                rows.forEach(row => {
                    const sport = row.dataset.sport.toLowerCase();
                    if (selectedSport === '' || sport.includes(selectedSport)) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });
                
                // Update count
                if (countElement) {
                    countElement.textContent = `${visibleCount} tournaments`;
                }
                
                // Show/hide no results message
                const noTournaments = table.querySelector('.no-tournaments');
                if (visibleCount === 0 && rows.length > 0) {
                    if (!table.querySelector('.no-results')) {
                        const noResultsRow = document.createElement('tr');
                        noResultsRow.className = 'no-results';
                        noResultsRow.innerHTML = `
                            <td colspan="6" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bi bi-search display-1 text-muted mb-3"></i>
                                    <h5>No tournaments found</h5>
                                    <p class="mb-0">No tournaments match the selected sport filter.</p>
                                </div>
                            </td>
                        `;
                        table.querySelector('tbody').appendChild(noResultsRow);
                    }
                    table.querySelector('.no-results').style.display = '';
                } else {
                    const noResults = table.querySelector('.no-results');
                    if (noResults) {
                        noResults.style.display = 'none';
                    }
                }
            });
            
            // Column sorting
            const sortableHeaders = table.querySelectorAll('.sortable');
            sortableHeaders.forEach(header => {
                header.addEventListener('click', function() {
                    const sortBy = this.dataset.sort;
                    const isAsc = this.classList.contains('asc');
                    
                    // Remove sort classes from all headers
                    sortableHeaders.forEach(h => h.classList.remove('asc', 'desc'));
                    
                    // Add appropriate class to current header
                    this.classList.add(isAsc ? 'desc' : 'asc');
                    
                    // Sort the table
                    sortTable(table, sortBy, !isAsc);
                });
            });
        }
        
        function sortTable(table, sortBy, ascending = true) {
            const tbody = table.querySelector('tbody');
            const rows = Array.from(tbody.querySelectorAll('.tournament-row'));
            
            rows.sort((a, b) => {
                let aVal, bVal;
                
                switch(sortBy) {
                    case 'tournament':
                        aVal = a.dataset.tournament.toLowerCase();
                        bVal = b.dataset.tournament.toLowerCase();
                        break;
                    case 'facilitator':
                        aVal = a.dataset.facilitator.toLowerCase();
                        bVal = b.dataset.facilitator.toLowerCase();
                        break;
                    case 'category':
                        aVal = a.dataset.category.toLowerCase();
                        bVal = b.dataset.category.toLowerCase();
                        break;
                    case 'type':
                        aVal = a.dataset.type.toLowerCase();
                        bVal = b.dataset.type.toLowerCase();
                        break;
                    case 'progress':
                        aVal = parseFloat(a.dataset.progress);
                        bVal = parseFloat(b.dataset.progress);
                        break;
                    default:
                        return 0;
                }
                
                if (sortBy === 'progress') {
                    return ascending ? aVal - bVal : bVal - aVal;
                } else {
                    if (aVal < bVal) return ascending ? -1 : 1;
                    if (aVal > bVal) return ascending ? 1 : -1;
                    return 0;
                }
            });
            
            // Re-append sorted rows
            rows.forEach(row => tbody.appendChild(row));
        }
    });

    function deleteAlert(event) {
        event.preventDefault();
        
        Swal.fire({
            title: 'Delete Tournament?',
            text: "This will permanently delete the tournament and all its games!",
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
                    <!-- End Tabs -->
                </div>
            </div>
        </div>
    </div>
</section>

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
    .top-header h2 {
        font-family: 'Freshman', sans-serif;
        font-size: 100px;
        color: #023e38;
        text-shadow: 5px 6px 2px rgba(0,0,0,0.3);
    }
</style>

@php
    $introSteps = [
      
        ['element' => '.create-tournament', 'intro' => 'Click this button to create a new tournament and set its details.'],
        ['element' => '.manage-tournament', 'intro' => 'This section displays all created tournaments. Click one to view its full details.'],

    ];
    $tourKey = 'tour_dashboard';
  @endphp
@endsection
