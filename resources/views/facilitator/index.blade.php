@extends('facilitator.layouts.index')

@section('content-facilitator')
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
    <h1>Schedules</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/facilitators">Home</a></li>
        <li class="breadcrumb-item active">My Tournament</li>
      </ol>
    </nav>
</div><!-- End Page Title -->

<section class="section dashboard">
    <div class="row">
        {{-- <div class="col-lg-12">     

            <div class="card">
              <div class="card-body">
                
                <h5 class="card-title">List of my Event Schedules</h5>
               
                <!-- Table with stripped rows -->
                <table id="myTableMembers" class="table">
                  <thead>
                    <tr>
                      <th>Tournament</th>
                      <th>Division</th>
                      <th>Category</th>
                      <th>Type</th>
                      <th>Progress</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($created->tournaments as $game)
                    <tr>
                      <td>{{ $game->createdEvent->getEvent->name }}</td>
                      <td>{{ $game->division }}</td>
                      <td>{{ $game->category }}</td>
                      <td>
                          @if(  $game->type == "double_elimination")
                              Double Elimination
                          @endif
                          @if(  $game->type == "single_elimination")
                              Single Elimination
                          @endif
                          @if(  $game->type == "round_robin")
                              Round Robin
                          @endif 
                      </td>
                      <td>
                          @php
                              $totalGames = $game->games()->count();
                              $completedGames = $game->games()->whereNotNull('winner_id')->count();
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
                        <a  href="{{ route('facilitators.show', $game->id) }}" class="btn btn-primary"> <i class="ri-node-tree"></i> View Bracket <span class="badge bg-warning badge-number">{{ $game->status_count }}</span></a>
                      </td>
                     </tr>
                     @endforeach
                  </tbody>
                </table>
                <!-- End Table with stripped rows -->

              </div>
            </div>

          </div> --}}

          <div class="col-lg-12 list-schedule">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-calendar-event fs-4 me-2"></i>
                            <div>
                                <h5 class="mb-0">My Event Schedules</h5>
                                <small id="eventCount">{{ $created->tournaments->count() }} tournaments</small>
                            </div>
                        </div>
                        <!-- Event Filter -->
                        <div class="d-flex align-items-center">
                            <label class="form-label text-white me-2 mb-0">Filter by Event:</label>
                            <select class="form-select form-select-sm" id="eventFilter" style="min-width: 150px;">
                                <option value="">All Events</option>
                                @php
                                    $events = $created->tournaments
                                        ->groupBy(function($tournament) {
                                            return $tournament->createdEvent->getEvent->name;
                                        })->keys();
                                @endphp
                                @foreach($events as $event)
                                    <option value="{{ $event }}">{{ $event }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="eventSchedulesTable">
                            <thead class="table-light">
                                <tr>
                                    <th class="fw-bold sortable" data-sort="tournament">
                                        <i class="bi bi-trophy me-1"></i>Tournament 
                                        <i class="bi bi-arrow-down-up ms-1 text-muted"></i>
                                    </th>
                                    <th class="fw-bold sortable" data-sort="division">
                                        <i class="bi bi-diagram-3 me-1"></i>Division
                                        <i class="bi bi-arrow-down-up ms-1 text-muted"></i>
                                    </th>
                                    <th class="fw-bold sortable" data-sort="category">
                                        <i class="bi bi-gender-ambiguous me-1"></i>Category
                                        <i class="bi bi-arrow-down-up ms-1 text-muted"></i>
                                    </th>
                                    <th class="fw-bold sortable" data-sort="type">
                                        <i class="bi bi-gear me-1"></i>Type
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
                                @if($created->tournaments->isEmpty())
                                    <tr class="no-tournaments">
                                        <td colspan="6" class="text-center py-5">
                                            <div class="text-muted">
                                                <i class="bi bi-trophy display-1 text-muted mb-3"></i>
                                                <h5>No Event Schedules</h5>
                                                <p class="mb-0">No tournaments have been created yet.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @else
                                    @foreach ($created->tournaments as $game)
                                        <tr class="align-middle tournament-row" 
                                            data-event="{{ $game->createdEvent->getEvent->name }}"
                                            data-tournament="{{ $game->createdEvent->getEvent->name }}"
                                            data-division="{{ $game->division }}"
                                            data-category="{{ $game->category }}"
                                            data-type="{{ $game->type }}"
                                            data-progress="{{ $game->games()->count() > 0 ? ($game->games()->whereNotNull('winner_id')->count() / $game->games()->count()) * 100 : 0 }}">
                                            
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                                        @if(str_contains(strtolower($game->createdEvent->getEvent->name), 'basketball'))
                                                            <i class="bi bi-dribbble text-primary"></i>
                                                        @elseif(str_contains(strtolower($game->createdEvent->getEvent->name), 'volleyball'))
                                                            <i class="bi bi-circle text-primary"></i>
                                                        @elseif(str_contains(strtolower($game->createdEvent->getEvent->name), 'football'))
                                                            <i class="bi bi-football text-primary"></i>
                                                        @elseif(str_contains(strtolower($game->createdEvent->getEvent->name), 'badminton'))
                                                            <i class="bi bi-trophy text-primary"></i>
                                                        @else
                                                            <i class="bi bi-trophy text-primary"></i>
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold">{{ $game->createdEvent->getEvent->name }}</div>
                                                        <small class="text-muted">Event ID: {{ $game->createdEvent->getEvent->id }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            
                                            <td>
                                                <span class="badge {{ $game->division == 'Senior High' ? 'bg-primary' : 'bg-success' }} px-3 py-2">
                                                    {{ $game->division }}
                                                </span>
                                            </td>
                                            
                                            <td>
                                                <span class="badge {{ $game->category == "Men's Category" ? 'bg-primary' : 'bg-danger' }} px-3 py-2">
                                                    {{ $game->category }}
                                                </span>
                                            </td>
                                            
                                            <td>
                                                @php
                                                    $typeConfig = [
                                                        'double_elimination' => ['text' => 'Double Elimination', 'class' => 'bg-warning'],
                                                        'single_elimination' => ['text' => 'Single Elimination', 'class' => 'bg-success'],
                                                        'round_robin' => ['text' => 'Round Robin', 'class' => 'bg-info']
                                                    ];
                                                    $config = $typeConfig[$game->type] ?? ['text' => 'Unknown', 'class' => 'bg-secondary'];
                                                @endphp
                                                <span class="badge {{ $config['class'] }} px-3 py-2">
                                                    {{ $config['text'] }}
                                                </span>
                                            </td>
                                            
                                            <td>
                                                @php
                                                    $totalGames = $game->games()->count();
                                                    $completedGames = $game->games()->whereNotNull('winner_id')->count();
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
                                                    <a href="{{ route('facilitators.show', $game->id) }}" 
                                                    class="btn btn-sm btn-outline-primary position-relative btn-show-tournament" 
                                                    title="View Bracket">
                                                        <i class="bi bi-diagram-3-fill"></i>
                                                        
                                                    </a>
                                                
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

    /* Badge styling to match your design */
    .badge {
        font-weight: 500;
        letter-spacing: 0.5px;
    }

    /* Progress bar styling */
    .progress {
        border-radius: 4px;
        overflow: hidden;
    }

    .progress-bar {
        transition: width 0.3s ease;
    }

    /* Action buttons styling */
    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
        border-radius: 0.375rem;
    }

    /* Sport icon styling */
    .bg-primary.bg-opacity-10 {
        background-color: rgba(13, 110, 253, 0.1) !important;
    }

    /* Card shadow */
    .shadow-sm {
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075) !important;
    }

    /* Table hover effect */
    .table-hover tbody tr:hover {
        background-color: rgba(0, 0, 0, 0.025);
    }

    /* Empty state styling */
    .no-tournaments .display-1 {
        font-size: 4rem;
        opacity: 0.3;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize table functionality
        initializeEventTable();
        
        function initializeEventTable() {
            const table = document.getElementById('eventSchedulesTable');
            const filter = document.getElementById('eventFilter');
            const countElement = document.getElementById('eventCount');
            
            if (!table || !filter) return;
            
            // Event filtering
            filter.addEventListener('change', function() {
                const selectedEvent = this.value.toLowerCase();
                const rows = table.querySelectorAll('.tournament-row');
                let visibleCount = 0;
                
                rows.forEach(row => {
                    const event = row.dataset.event.toLowerCase();
                    if (selectedEvent === '' || event.includes(selectedEvent)) {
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
                                    <p class="mb-0">No tournaments match the selected event filter.</p>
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
                    case 'division':
                        aVal = a.dataset.division.toLowerCase();
                        bVal = b.dataset.division.toLowerCase();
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

</script>
    </div>
  </section>


<!-- Script to initialize DataTable -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
      const myTable = document.querySelector("#myTableMembers");
      const dataTable = new simpleDatatables.DataTable(myTable);
  });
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
  
   @php
    $introSteps = [
        ['intro' => 'Welcome to EIMS — Event Information Management System. Would you like me to tour you around and show you how everything works?'],
        ['element' => '.toggle-sidebar-btn', 'intro' => 'You can click this button to toggle full screen.'],
        ['element' => '.list-schedule', 'intro' => 'This section shows all the game schedules that have been assigned.'],
        ['element' => '.btn-show-tournament', 'intro' => 'Click here to view the details of a specific tournament, including teams, brackets, and schedule.'],
    ];
    $tourKey = 'tour_dashboard';
  @endphp

@endsection