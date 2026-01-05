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
    <h1>Dashboard</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/home">Home</a></li>
        <li class="breadcrumb-item active">Dashboard</li>
      </ol>
    </nav>
</div><!-- End Page Title -->

{{-- <section class="section dashboard">
    <div class="row">
        <div class="col-lg-7">
          <!-- Event Calendar -->
          <div class="card">
              <div class="card-body">
                  <h5 class="card-title">Event Calendar</h5>
                  <div id="calendar"></div>
              </div>
          </div>
          <!-- End Event Calendar -->
        </div>
        <div class="col-lg-5">
            <!-- Recent Activity -->
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">Filter Scheduled Events</h5>

                <!-- Filter Form -->
                <form method="GET" action="{{ route('games.filter') }}">
                  <div class="row">
                    <!-- Date Filter -->
                    <div class="col-md-4 mb-3">
                      <label for="date" class="form-label">Pick a Date:</label>
                      <input type="date" id="date" name="date" class="form-control" value="{{ request('date') ?? \Carbon\Carbon::now()->format('Y-m-d') }}">
                    </div>

                    <!-- Sport Filter -->
                    <div class="col-md-4 mb-3">
                      <label for="sport" class="form-label">Select Event:</label>
                      <select id="sport" name="sport" class="form-select">
                        <option value="">All Sports</option>
                        @foreach($games as $game)
                          <option value="{{ $game->id }}" {{ request('sport') == $game->id ? 'selected' : '' }}>
                            {{$game->tournament->createdEvent->getEvent->name}}
                          </option>
                        @endforeach
                      </select>
                    </div>

                    <!-- Game Filter -->
                    <div class="col-md-4 mb-3">
                      <label for="game" class="form-label">Select Game:</label>
                      <select id="game" name="game" class="form-select">
                        <option value="">All Games</option>
                        @foreach($games as $game)
                          <option value="{{ $game->id }}" {{ request('game') == $game->id ? 'selected' : '' }}>
                            Game {{ $game->game_number }}
                          </option>
                        @endforeach
                      </select>
                    </div>
                  </div>

                  <button class="btn btn-primary" type="submit"> <i class="bi-search"></i> Search</button>
               
                </form>

                <!-- Filtered Results -->
                <div class="activity mt-4">
                  @if($games->isEmpty())
                    <p>No scheduled events match your criteria.</p>
                  @else
                    @foreach ($games as $game)
                      <div class="activity-item d-flex">
                        <div class="activite-label">
                          Game: {{$game->game_number}} | 
                          <span>{{$game->formatted_start_time}} - {{$game->formatted_end_time}}</span>
                        </div>
                        <i class='bi bi-circle-fill activity-badge text-primary align-self-start'></i>
                        <div class="activity-content">
                          <a href="#" class="fw-bold text-dark">{{$game->tournament->createdEvent->getEvent->name}}</a> | 
                          Facilitator: {{$game->tournament->createdEvent->getFacilitator->name}} | 
                          <b>{{$game->venue->name ?? "TBA"}}</b> | 
                          {{$game->team1->name}} <b>V.S</b> {{$game->team2->name}} | 
                          {{$game->date}}
                        </div>
                      </div><!-- End activity item-->
                    @endforeach
                  @endif
                </div>
              </div>
            </div>

        </div>
    </div>

  <div class="modal fade" id="eventDetailsModal" tabindex="-1" aria-labelledby="eventDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="eventDetailsModalLabel">Event Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p id="eventTitle"></p>
          <p id="eventDescription"></p>
          <p id="eventFacilitator"></p>
          <p id="eventTeams"></p>
          <p id="eventStartTime"></p>
          <p id="eventEndTime"></p>
        </div>
      </div>
    </div>
  </div>

</section> --}}

  <section class="section dashboard">
    <div class="row">
      <!-- Event Calendar Column -->
      <div class="col-lg-7 event-calendar">
        <div class="card border-0 shadow-sm">
          <div class="card-header bg-primary text-white d-flex align-items-center">
            <i class="bi bi-calendar-week fs-4 me-2"></i>
            <div>
              <h5 class="mb-0">Event Calendar</h5>
              <small>View all scheduled games and events</small>
            </div>
          </div>
          <div class="card-body p-0">
            <div id="calendar" class="p-3"></div>
          </div>
          <div class="card-footer bg-light">
            <div class="d-flex justify-content-between align-items-center">
              <div class="d-flex align-items-center">
                <span class="badge bg-primary me-2"></span>
                <small>Sports Events</small>
              </div>
              <div class="d-flex align-items-center">
                <span class="badge bg-success me-2"></span>
                <small>Completed Games</small>
              </div>
              <div class="d-flex align-items-center">
                <span class="badge bg-warning me-2"></span>
                <small>Upcoming Games</small>
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- <!-- Filter and Events Column -->
      <div class="col-lg-5">
        <!-- Filter Card -->
        <div class="card border-0 shadow-sm mb-4">
          <div class="card-header bg-info text-white d-flex align-items-center">
            <i class="bi bi-funnel fs-4 me-2"></i>
            <div>
              <h5 class="mb-0">Filter Events</h5>
              <small>Find specific scheduled events</small>
            </div>
          </div>
          <div class="card-body">
            <!-- Filter Form -->
            <form method="GET" action="{{ route('games.filter') }}" class="mb-2">
              <div class="row g-3">
                <!-- Date Filter -->
                <div class="col-md-12">
                  <label for="date" class="form-label fw-bold">
                    <i class="bi bi-calendar-date text-primary me-1"></i> Select Date
                  </label>
                  <div class="input-group">
                    <span class="input-group-text bg-primary text-white">
                      <i class="bi bi-calendar3"></i>
                    </span>
                    <input 
                      type="date" 
                      id="date" 
                      name="date" 
                      class="form-control" 
                      value="{{ request('date') ?? \Carbon\Carbon::now()->format('Y-m-d') }}"
                    >
                  </div>
                </div>

                <!-- Sport Filter -->
                <div class="col-md-6">
                  <label for="sport" class="form-label fw-bold">
                    <i class="bi bi-trophy text-primary me-1"></i> Select Event
                  </label>
                  <div class="input-group">
                    <span class="input-group-text bg-primary text-white">
                      <i class="bi bi-controller"></i>
                    </span>
                    <select id="sport" name="sport" class="form-select">
                      <option value="">All Events</option>
                      @foreach($games as $game)
                        <option value="{{ $game->id }}" {{ request('sport') == $game->id ? 'selected' : '' }}>
                          {{$game->tournament->createdEvent->getEvent->name}}
                        </option>
                      @endforeach
                    </select>
                  </div>
                </div>

                <!-- Game Filter -->
                <div class="col-md-6">
                  <label for="game" class="form-label fw-bold">
                    <i class="bi bi-flag text-primary me-1"></i> Select Game
                  </label>
                  <div class="input-group">
                    <span class="input-group-text bg-primary text-white">
                      <i class="bi bi-hash"></i>
                    </span>
                    <select id="game" name="game" class="form-select">
                      <option value="">All Games</option>
                      @foreach($games as $game)
                        <option value="{{ $game->id }}" {{ request('game') == $game->id ? 'selected' : '' }}>
                          Game {{ $game->game_number }}
                        </option>
                      @endforeach
                    </select>
                  </div>
                </div>
              </div>

              <div class="d-grid mt-3">
                <button class="btn btn-primary" type="submit">
                  <i class="bi bi-search me-2"></i> Find Events
                </button>
              </div>
            </form>
          </div>
        </div>

        <!-- Events List Card -->
        <div class="card border-0 shadow-sm">
          <div class="card-header bg-success text-white d-flex align-items-center">
            <i class="bi bi-list-check fs-4 me-2"></i>
            <div>
              <h5 class="mb-0">Scheduled Events</h5>
              <small>{{ $games->count() }} events found</small>
            </div>
          </div>
          <div class="card-body p-0">
            <div class="list-group list-group-flush">
              @if($games->isEmpty())
                <div class="text-center py-5">
                  <i class="bi bi-calendar-x text-muted display-1"></i>
                  <p class="mt-3 mb-0">No scheduled events match your criteria.</p>
                  <small class="text-muted">Try adjusting your filters</small>
                </div>
              @else
                @foreach ($games as $game)
                  <div class="list-group-item p-3 border-start-0 border-end-0 event-item" 
                      data-bs-toggle="modal" 
                      data-bs-target="#eventDetailsModal"
                      data-title="{{ $game->tournament->createdEvent->getEvent->name }}"
                      data-description="Game {{ $game->game_number }}"
                      data-facilitator="{{ $game->tournament->createdEvent->getFacilitator->name }}"
                      data-teams="{{ $game->team1->name }} vs {{ $game->team2->name }}"
                      data-start="{{ $game->formatted_start_time }}"
                      data-end="{{ $game->formatted_end_time }}"
                      data-venue="{{ $game->venue->name ?? 'TBA' }}"
                      data-date="{{ $game->date }}">
                    <div class="d-flex align-items-center">
                      <div class="event-time text-center me-3">
                        <div class="bg-light rounded-3 p-2 border">
                          <div class="fw-bold text-primary">{{ \Carbon\Carbon::parse($game->formatted_start_time)->format('h:i') }}</div>
                          <small class="text-muted">{{ \Carbon\Carbon::parse($game->formatted_start_time)->format('A') }}</small>
                        </div>
                      </div>
                      <div class="flex-grow-1">
                        <h6 class="mb-1 fw-bold">{{ $game->tournament->createdEvent->getEvent->name }}</h6>
                        <div class="d-flex flex-wrap align-items-center mb-1">
                          <span class="badge bg-primary me-2">Game {{ $game->game_number }}</span>
                          <span class="badge bg-light text-dark border me-2">
                            <i class="bi bi-geo-alt me-1"></i>{{ $game->venue->name ?? "TBA" }}
                          </span>
                          <small class="text-muted">
                            <i class="bi bi-calendar3 me-1"></i>{{ \Carbon\Carbon::parse($game->date)->format('M d, Y') }}
                          </small>
                        </div>
                        <div class="d-flex align-items-center">
                          <div class="team-vs">
                            <span class="fw-bold text-primary">{{ $game->team1->name }}</span>
                            <span class="mx-2 text-muted">vs</span>
                            <span class="fw-bold text-danger">{{ $game->team2->name }}</span>
                          </div>
                        </div>
                      </div>
                      <div class="ms-2">
                        <button class="btn btn-sm btn-outline-primary rounded-circle">
                          <i class="bi bi-info"></i>
                        </button>
                      </div>
                    </div>
                  </div>
                @endforeach
              @endif
            </div>
          </div>
        </div>
      </div> --}}

<!-- Filter and Events Column -->
<div class="col-lg-5">
  <!-- Filter Card -->
  <div class="card border-0 shadow-sm mb-4 filter-game">
    <div class="card-header bg-info text-white d-flex align-items-center">
      <i class="bi bi-funnel fs-4 me-2"></i>
      <div>
        <h5 class="mb-0">Filter Games</h5>
        <small>Choose date and tournament type</small>
      </div>
    </div>
    <div class="card-body">
      <!-- Filter Form -->
      <form method="GET" action="{{ route('games.filter.sport') }}">
        <div class="row g-3 ">
          <!-- Date Filter -->
          <div class="col-12 filter-date">
            <label for="date" class="form-label fw-bold">
              <i class="bi bi-calendar3 text-primary me-1"></i> Select Date
            </label>
            <div class="input-group">
              <span class="input-group-text bg-primary text-white">
                <i class="bi bi-calendar3"></i>
              </span>
              <input 
                type="date" 
                id="date" 
                name="date" 
                class="form-control" 
               value="{{ $selectedDate ?? \Carbon\Carbon::now()->format('Y-m-d') }}"
              >
            </div>
          </div>

          <!-- Tournament Filter -->
          <div class="col-md-6 filter-type">
            <label for="tournament" class="form-label fw-bold">
              <i class="bi bi-trophy text-primary me-1"></i> Tournament
            </label>
            <div class="input-group">
              <span class="input-group-text bg-primary text-white">
                <i class="bi bi-controller"></i>
              </span>
              <select id="tournament" name="tournament" class="form-select">
                <option value="">All Tournaments</option>
                @if(isset($tournaments))
                  @foreach($tournaments as $tournament)
                    <option value="{{ $tournament->id }}" {{ request('tournament') == $tournament->id ? 'selected' : '' }}>
                      {{ $tournament->createdEvent->getEvent->name }} {{ $tournament->category}}
                    </option>
                  @endforeach
                @endif
              </select>
            </div>
          </div>

          <!-- Tournament Type Filter -->
          <div class="col-md-6">
            <label for="type" class="form-label fw-bold">
              <i class="bi bi-diagram-3 text-primary me-1"></i> Type
            </label>
            <div class="input-group">
              <span class="input-group-text bg-primary text-white">
                <i class="bi bi-list-ul"></i>
              </span>
              <select id="type" name="type" class="form-select">
                <option value="">All Types</option>
                @if(isset($tournamentTypes))
                  @foreach($tournamentTypes as $type)
                    <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>
                      {{ ucfirst(str_replace('_', ' ', $type)) }}
                    </option>
                  @endforeach
                @endif
              </select>
            </div>
          </div>
        </div>

        <div class="d-grid mt-3">
          <button class="btn btn-primary" type="submit">
            <i class="bi bi-search me-2"></i> Filter Games
          </button>
        </div>
        
        <!-- Clear Filters -->
        <div class="d-grid mt-2">
          <a href="{{ route('games.filter.sport') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-clockwise me-1"></i> Clear Filters
          </a>
        </div>
      </form>
    </div>
  </div>

  <!-- Games List Card -->
  <div class="card border-0 shadow-sm list-filter">
    <div class="card-header bg-success text-white d-flex align-items-center justify-content-between">
      <div class="d-flex align-items-center">
        <i class="bi bi-list-check fs-4 me-2"></i>
        <div>
          <h5 class="mb-0">Tournament Games</h5>
          <small>{{ $games->total() }} total games | Page {{ $games->currentPage() }} of {{ $games->lastPage() }}</small>
        </div>
      </div>
      <!-- Pagination Info -->
      <div class="text-end">
        <small>Showing {{ $games->firstItem() ?? 0 }}-{{ $games->lastItem() ?? 0 }} of {{ $games->total() }}</small>
      </div>
    </div>
    
    <div class="card-body p-0">
      <div class="list-group list-group-flush">
        @if($games->isEmpty())
          <div class="text-center py-5">
            <i class="bi bi-calendar-x text-muted display-1"></i>
            <p class="mt-3 mb-0">No games found for your criteria.</p>
            <small class="text-muted">Try adjusting your filters</small>
          </div>
        @else
          @foreach ($games as $game)
            <div class="list-group-item p-3 border-start-0 border-end-0 event-item" 
                data-bs-toggle="modal" 
                data-bs-target="#eventDetailsModal"
                data-title="{{ $game->tournament->createdEvent->getEvent->name }}"
                data-description="Game {{ $game->game_number }}"
                data-facilitator="{{ $game->tournament->createdEvent->getFacilitator->name }}"
                data-teams="{{ $game->team1->name }} vs {{ $game->team2->name }}"
                data-start="{{ $game->formatted_start_time }}"
                data-end="{{ $game->formatted_end_time }}"
                data-venue="{{ $game->venue->name ?? 'TBA' }}"
                data-date="{{ $game->date }}">
              
              <div class="d-flex align-items-center">
                <!-- Time Display -->
                <div class="event-time text-center me-3">
                  <div class="bg-light rounded-3 p-2 border">
                    <div class="fw-bold text-primary">{{ \Carbon\Carbon::parse($game->formatted_start_time)->format('h:i') }}</div>
                    <small class="text-muted">{{ \Carbon\Carbon::parse($game->formatted_start_time)->format('A') }}</small>
                  </div>
                </div>

                <!-- Game Details -->
                <div class="flex-grow-1">
                  <h6 class="mb-1 fw-bold">{{ $game->tournament->createdEvent->getEvent->name }}</h6>
                  
                  <div class="d-flex flex-wrap align-items-center mb-1">
                    <span class="badge bg-primary me-2">Game {{ $game->game_number }}</span>
                    @if(isset($game->tournament->type))
                      <span class="badge bg-info me-2">{{ ucfirst(str_replace('_', ' ', $game->tournament->type)) }}</span>
                    @endif
                    <span class="badge bg-light text-dark border me-2">
                      <i class="bi bi-geo-alt me-1"></i>{{ $game->venue->name ?? "TBA" }}
                    </span>
                  </div>
                  
                  <div class="d-flex align-items-center">
                    <div class="team-vs">
                      <span class="fw-bold text-primary">{{ $game->team1->name }}</span>
                      <span class="mx-2 text-muted">vs</span>
                      <span class="fw-bold text-danger">{{ $game->team2->name }}</span>
                    </div>
                  </div>
                </div>

                <!-- Info Button -->
                <div class="ms-2">
                  <button class="btn btn-sm btn-outline-primary rounded-circle">
                    <i class="bi bi-info"></i>
                  </button>
                </div>
              </div>
            </div>
          @endforeach
        @endif
      </div>
    </div>

    <!-- Pagination -->
    @if($games->hasPages())
      <div class="card-footer bg-light">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <small class="text-muted">
              Showing {{ $games->firstItem() ?? 0 }} to {{ $games->lastItem() ?? 0 }} of {{ $games->total() }} results
            </small>
          </div>
          <div>
            {{ $games->appends(request()->query())->links('pagination::bootstrap-4') }}
          </div>
        </div>
      </div>
    @endif
  </div>
</div>


    </div>

    <!-- Event Details Modal -->
    <div class="modal fade" id="eventDetailsModal" tabindex="-1" aria-labelledby="eventDetailsModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
          <div class="modal-header bg-primary text-white">
            <h5 class="modal-title" id="eventDetailsModalLabel">
              <i class="bi bi-info-circle me-2"></i>Event Details
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body p-4">
            <div class="text-center mb-4">
              <div class="display-6 fw-bold text-primary" id="eventTitle"></div>
              <div class="badge bg-primary px-3 py-2 mt-2" id="eventDescription"></div>
            </div>
            
            <div class="row g-3">
              <div class="col-md-6">
                <div class="border rounded p-3 h-100">
                  <div class="d-flex align-items-center mb-2">
                    <div class="bg-primary bg-opacity-10 p-2 rounded-circle me-2">
                      <i class="bi bi-people-fill text-primary"></i>
                    </div>
                    <h6 class="mb-0">Teams</h6>
                  </div>
                  <div class="fw-bold" id="eventTeams"></div>
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="border rounded p-3 h-100">
                  <div class="d-flex align-items-center mb-2">
                    <div class="bg-primary bg-opacity-10 p-2 rounded-circle me-2">
                      <i class="bi bi-person-badge text-primary"></i>
                    </div>
                    <h6 class="mb-0">Facilitator</h6>
                  </div>
                  <div class="fw-bold" id="eventFacilitator"></div>
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="border rounded p-3 h-100">
                  <div class="d-flex align-items-center mb-2">
                    <div class="bg-primary bg-opacity-10 p-2 rounded-circle me-2">
                      <i class="bi bi-clock text-primary"></i>
                    </div>
                    <h6 class="mb-0">Time</h6>
                  </div>
                  <div class="fw-bold" id="eventTime"></div>
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="border rounded p-3 h-100">
                  <div class="d-flex align-items-center mb-2">
                    <div class="bg-primary bg-opacity-10 p-2 rounded-circle me-2">
                      <i class="bi bi-geo-alt text-primary"></i>
                    </div>
                    <h6 class="mb-0">Venue</h6>
                  </div>
                  <div class="fw-bold" id="eventVenue"></div>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Event modal data population
      const eventDetailsModal = document.getElementById('eventDetailsModal');
      if (eventDetailsModal) {
        eventDetailsModal.addEventListener('show.bs.modal', function (event) {
          const button = event.relatedTarget;
          
          // Extract info from data attributes
          const title = button.getAttribute('data-title');
          const description = button.getAttribute('data-description');
          const facilitator = button.getAttribute('data-facilitator');
          const teams = button.getAttribute('data-teams');
          const start = button.getAttribute('data-start');
          const end = button.getAttribute('data-end');
          const venue = button.getAttribute('data-venue');
          const date = button.getAttribute('data-date');
          
          // Update the modal's content
          document.getElementById('eventTitle').textContent = title;
          document.getElementById('eventDescription').textContent = description;
          document.getElementById('eventFacilitator').textContent = facilitator;
          document.getElementById('eventTeams').textContent = teams;
          document.getElementById('eventTime').textContent = `${start} - ${end}`;
          document.getElementById('eventVenue').textContent = venue;
        });
      }
      
      // Add hover effect to event items
      const eventItems = document.querySelectorAll('.event-item');
      eventItems.forEach(item => {
        item.addEventListener('mouseenter', function() {
          this.classList.add('bg-light');
          this.style.cursor = 'pointer';
        });
        
        item.addEventListener('mouseleave', function() {
          this.classList.remove('bg-light');
        });
      });
    });
  </script>

  <style>
    .event-item {
      transition: all 0.2s ease;
    }
    
    .event-item:hover {
      transform: translateY(-2px);
    }
    
    #calendar {
      min-height: 400px;
    }
  </style>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      var calendarEl = document.getElementById('calendar');

      var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        events: [
          @foreach($games as $schedule)
          {
            title: '{{$schedule->tournament->createdEvent->getEvent->name}}',
            start: '{{ \Carbon\Carbon::parse($schedule->start_time)->format('Y-m-d\TH:i:s') }}',
            end: '{{ \Carbon\Carbon::parse($schedule->end_time)->format('Y-m-d\TH:i:s') }}',
            description: '{{$schedule->division}}: {{$schedule->team1->name}} vs {{$schedule->team2->name}}',
            extendedProps: {
                facilitator: '{{$schedule->tournament->createdEvent->getFacilitator->name}}',
                division: '{{$schedule->division}}',
                teams: '{{$schedule->team1->name}} vs {{$schedule->team2->name}}'
            }
          },
          @endforeach
        ],
        headerToolbar: {
          left: 'prev,next today',
          center: 'title',
          right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        eventClick: function(info) {
          info.jsEvent.preventDefault();

          // Format the start and end times for display
          var startTime = new Date(info.event.start).toLocaleString(); // Convert to readable format
          var endTime = info.event.end ? new Date(info.event.end).toLocaleString() : 'No End Time';

          // Set modal data
          document.getElementById('eventTitle').innerText = "Event: " + info.event.title;
          document.getElementById('eventDescription').innerText = "Description: " + info.event.extendedProps.description;
          document.getElementById('eventFacilitator').innerText = "Facilitator: " + info.event.extendedProps.facilitator;
          document.getElementById('eventTeams').innerText = "Teams: " + info.event.extendedProps.teams;
          document.getElementById('eventStartTime').innerText = "Start Time: " + startTime;
          document.getElementById('eventEndTime').innerText = "End Time: " + endTime;

          // Show the modal
          var eventDetailsModal = new bootstrap.Modal(document.getElementById('eventDetailsModal'));
          eventDetailsModal.show();
        }
      });

      calendar.render();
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
        ['element' => '.event-calendar', 'intro' => 'View all scheduled events in a calendar format.'],
        ['element' => '.filter-game', 'intro' => 'Use this to filter the list of games based on specific criteria.'],
        ['element' => '.filter-date', 'intro' => 'Filter the games displayed by selecting a specific date.'],
        ['element' => '.filter-type', 'intro' => 'Choose a tournament type to only show games related to it.'],
        ['element' => '.list-filter', 'intro' => 'This section displays all the games that have been scheduled.'],
    ];
    $tourKey = 'tour_dashboard';
  @endphp
@endsection
