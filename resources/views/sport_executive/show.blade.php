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
    <h1>Brackets</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/home">Home</a></li>
            <li class="breadcrumb-item"><a href="/tournaments">Tournaments</a></li>
            <li class="breadcrumb-item active">{{$tournament->createdEvent->getEvent->name}} {{$tournament->category}} <span class="badge bg-primary"> {{$tournament->division}}</span></li>
        </ol>
       
    </nav>
</div><!-- End Page Title -->

<section class="section dashboard">
    <div class="card">
        
        @session('success-tournament')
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
            title: "Tournament scheduled successfully" 
          });
        </script>
        @endsession 

        <div class="card-body pt-3">
           
            @foreach ($errors->all() as $error)
            <div class="alert alert-danger" role="alert">
              {{ $error }}
            </div> 
            @endforeach
            
            <ul class="nav nav-tabs nav-tabs-bordered">
                <li class="nav-item">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#matches"> <b>Schedules</b></button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#standing"> <b>Standings</b></button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#brackets"> <b>Brackets</b></button>
                </li>
            </ul>

            <div class="tab-content pt-2">
                <div class="tab-pane fade show active" id="matches">
                  <h1>{{ $tournament->name }}</h1>
              
                  <div class="mb-4">
                      <h2 class="card-title">Tournament Progress</h2>
                      <div class="progress" role="progressbar" aria-label="Tournament Progress" aria-valuenow="{{ $progressPercentage }}" aria-valuemin="0" aria-valuemax="100">
                          <div class="progress-bar progress-bar-striped bg-success" style="width: {{ $progressPercentage }}%">{{ number_format($progressPercentage, 1) }}%</div>
                      </div>
                  </div>
              
                  @if ($isComplete && $winner)
                      <div class="alert alert-success" role="alert">
                          <h4 class="alert-heading">Tournament Complete!</h4>
                          <p>The winner is: <i class="bi-trophy-fill"></i> <strong>{{ $winner->name }}</strong></p>
                      </div>
                  @endif
                  @if ($tournament->type === 'single_elimination')
                  <h4 class="text-center">Single Elimination Bracketing - {{$tournament->createdEvent->getEvent->name}} {{$tournament->category}} {{$tournament->division}}</h4>
                      <div class="tournament-bracket">
                          @php
                              $maxRound = $games->max('round');
                          @endphp
                          @for ($round = 1; $round <= $maxRound; $round++)
                              <div class="round">
                                  <h3>Round {{ $round }}</h3>
                                  <div class="games">
                                      @foreach ($games->where('round', $round) as $game)
                                          <div class="game-card">
                                              <h5>Game {{ $game->game_number }}</h5>
                                              <p>
                                                  {{ $game->team1->name ?? 'TBD' }} vs {{ $game->team2->name ?? 'TBD' }}
                                              </p>
                                              @if ($game->date)
                                                  <p class="text-warning"> <i class="ri-calendar-check-fill"></i> Scheduled:  {{$game->formatted_start_time}} - {{$game->formatted_end_time}} {{$game->date}} |  <i class="ri-map-2-line"></i> {{$game->venue->name ?? 'TBA'}}</p>
                                                 
                                              @endif
                                              @if ($game->winner_id)
                                                
                                                  <p class="text-success" > <i class="bi-trophy-fill"></i> Winner:   {{ $game->winner->name }}</p>
                                                  <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#viewModal{{ $game->id }}">
                                                    <i class="bi-eye"></i> View Details
                                                </button>
                                              @elseif ($game->team1_id && $game->team2_id)
                                                  <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#scheduleModal{{ $game->id }}">
                                                    <i class="bi bi-calendar-plus"></i> Schedule Game
                                                  </button>
                                              @endif
              
                                            <!-- View Modal -->
                                            <div class="modal fade" id="viewModal{{ $game->id }}" tabindex="-1" aria-labelledby="scheduleModalLabel{{ $game->id }}" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title card-title" id="scheduleModalLabel{{ $game->id }}">Details Game {{ $game->game_number }} Round {{ $game->round }}</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body text-center">
                                                            <div class="row">
                                                                <div class="col-5 text-end">
                                                                    <h4>{{ $game->team1->name ?? 'TBD' }}</h4>
                                                                </div>
                                                                <div class="col-2">
                                                                    <h4><b>V.S</b></h4>
                                                                </div>
                                                                <div class="col-5 text-start">
                                                                    <h4>{{ $game->team2->name ?? 'TBD' }}</h4>
                                                                </div>
                                                            </div>
                                                            <div class="row my-4">
                                                                <div class="col-5 text-end">
                                                                    <h1 class="{{ $game->team1_score > $game->team2_score ? 'text-success' : 'text-danger' }}">{{ $game->team1_score }}</h2>
                                                                </div>
                                                                <div class="col-2">
                                                                    <h2 class="text-primary"><b>:</b></h2>
                                                                </div>
                                                                <div class="col-5 text-start">
                                                                    <h1 class="{{ $game->team2_score > $game->team1_score ? 'text-success' : 'text-danger' }}">{{ $game->team2_score }}</h2>
                                                                </div>
                                                            </div>
                                                            @if($game->signature)
                                                                <img src="{{ asset('storage/' . $game->signature) }}" class="border border-secondary" alt="Signature">
                                                            @else
                                                                <p class="text-danger">No signature yet.</p>
                                                            @endif
                                                            <p class="mb-3">Signed by Game Official</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>



                                             <!-- Schedule Modal -->
                                              <div class="modal fade" id="scheduleModal{{ $game->id }}" tabindex="-1" aria-labelledby="scheduleModalLabel{{ $game->id }}" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title card-title" id="scheduleModalLabel{{ $game->id }}">Schedule Game {{ $game->game_number }} Round {{ $game->round }}</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <form action="{{ route('tournaments.scheduleGame', $tournament) }}" method="POST">
                                                            @csrf
                                                            <div class="modal-body">
                                                                <input type="hidden" name="game_id" value="{{ $game->id }}">
                                                                <div class="form-group">
                                                                    <label for="start-time{{$game->id}}">Start Time</label>
                                                                    <input type="time" class="form-control" id="start-time{{$game->id}}" name="start_time" value="{{$game->start_time}}" required>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="end-time">End Time</label>
                                                                    <input type="time" class="form-control" id="end-time{{$game->id}}" name="end_time" value="{{$game->end_time}}" required>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="date">Date</label>
                                                                    <input type="date" class="form-control" id="date{{$game->id}}" value="{{$game->date}}" name="date" required>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="">Venue</label>
                                                                    <select class="form-select" name="venue">
                                                                        <option value="">--Select Venue--</option> <!-- Optional: Add an option to clear selection -->
                                                                        @foreach ($venues as $venue) 
                                                                            @if($venue->status == "1")
                                                                                <option value="{{ $venue->id }}" {{ $game->venue_id == $venue->id ? 'selected' : '' }}>
                                                                                    {{ $venue->name }}
                                                                                </option>
                                                                            @endif
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="text-center">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"> <i class="bi bi-x"></i> Close</button>
                                                                <button type="submit" class="btn btn-primary"> <i class="bi bi-save"></i> Save Schedule</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                          </div>
                                      @endforeach
                                  </div>
                              </div>
                          @endfor
                      </div>
                      @elseif ($tournament->type === 'round_robin')
                      <h4 class="text-center">Round Robin Elimination Bracketing - {{$tournament->createdEvent->getEvent->name}} {{$tournament->category}} {{$tournament->division}}</h4>
                        <div class="tournament-container">
                            <div class="round-robin-bracket">
                                <div class="tournament-bracket">
                                    @php
                                        $maxRound = $games->max('round');
                                        $allTeams = $tournament->progress->pluck('team');
                                    @endphp
                                    @for ($round = 1; $round <= $maxRound; $round++)
                                        <div class="round">
                                            <h3>Round {{ $round }}</h3>
                                            <div class="games">
                                                @foreach ($games->where('round', $round) as $game)
                                                <div class="game-card">
                                                    <h5>Game {{ $game->game_number }} {{ ucfirst($game->bracket) }}</h5>
                                                    <p>
                                                        {{ $game->team1->name ?? 'TBD' }} vs {{ $game->team2->name ?? 'TBD' }}
                                                    </p>
                                                    @if ($game->date)
                                                    <p class="text-warning"> <i class="ri-calendar-check-fill"></i> Scheduled:  {{$game->formatted_start_time}} - {{$game->formatted_end_time}} {{$game->date}} |  <i class="ri-map-2-line"></i> {{$game->venue->name ?? 'TBA'}}</p>
                                                 
                                                @endif
                                                @if ($game->winner_id)
                                                  
                                                    <p class="text-success" > <i class="bi-trophy-fill"></i> Winner:   {{ $game->winner->name }}</p>
                                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#viewModal{{ $game->id }}">
                                                      <i class="bi-eye"></i> View Details
                                                  </button>
                                                @elseif ($game->team1_id && $game->team2_id)
                                                    <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#scheduleModal{{ $game->id }}">
                                                      <i class="bi bi-calendar-plus"></i> Schedule Game
                                                    </button>
                                                @endif
                                                </div>
                                                 <!-- View Modal -->
                                              <div class="modal fade" id="viewModal{{ $game->id }}" tabindex="-1" aria-labelledby="scheduleModalLabel{{ $game->id }}" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title card-title" id="scheduleModalLabel{{ $game->id }}">Details Game {{ $game->game_number }} Round {{ $game->round }}</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                      
                                                        <div class="modal-body text-center">
                                                            <div class="row">
                                                                <div class="col-5 text-end">
                                                                    <h4>{{ $game->team1->name ?? 'TBD' }}</h4>
                                                                </div>
                                                                <div class="col-2">
                                                                    <h4><b>V.S</b></h4>
                                                                </div>
                                                                <div class="col-5 text-start">
                                                                    <h4>{{ $game->team2->name ?? 'TBD' }}</h4>
                                                                </div>
                                                            </div>
                                                            <div class="row my-4">
                                                                <div class="col-5 text-end">
                                                                    <h1 class="{{ $game->team1_score > $game->team2_score ? 'text-success' : 'text-danger' }}">{{ $game->team1_score }}</h2>
                                                                </div>
                                                                <div class="col-2">
                                                                    <h2 class="text-primary"><b>:</b></h2>
                                                                </div>
                                                                <div class="col-5 text-start">
                                                                    <h1 class="{{ $game->team2_score > $game->team1_score ? 'text-success' : 'text-danger' }}">{{ $game->team2_score }}</h2>
                                                                </div>
                                                            </div>
                                                            @if($game->signature)
                                                                <img src="{{ asset('storage/' . $game->signature) }}" class="border border-secondary" alt="Signature">
                                                            @else
                                                                <p class="text-danger">No signature yet.</p>
                                                            @endif
                                                            <p class="mb-3">Signed by Game Official</p>
                                                        </div>
                                                            
                                                    </div>
                                                </div>
                                            </div>

                                                    <!-- Schedule Modal -->
                                                    <div class="modal fade" id="scheduleModal{{ $game->id }}" tabindex="-1" aria-labelledby="scheduleModalLabel{{ $game->id }}" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="card-title" id="scheduleModalLabel{{ $game->id }}">Schedule Game {{ $game->game_number }} Round {{ $game->round }}</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <form action="{{ route('tournaments.scheduleGame', $tournament) }}" method="POST">
                                                                    @csrf
                                                                    <div class="modal-body">
                                                                        <input type="hidden" name="game_id" value="{{ $game->id }}">
                                                                        <div class="form-group">
                                                                            <label for="start-time{{$game->id}}">Start Time</label>
                                                                            <input type="time" class="form-control" id="start-time{{$game->id}}" name="start_time" value="{{$game->start_time}}" required>
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <label for="end-time">End Time</label>
                                                                            <input type="time" class="form-control" id="end-time{{$game->id}}" name="end_time" value="{{$game->end_time}}" required>
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <label for="date">Date</label>
                                                                            <input type="date" class="form-control" id="date{{$game->id}}" value="{{$game->date}}" name="date" required>
                                                                        </div>
                                                                        <label for="">Venue</label>
                                                                        <select class="form-select" name="venue">
                                                                           
                                                                            <option value="">--Select Venue--</option> <!-- Optional: Add an option to clear selection -->
                                                                            @foreach ($venues as $venue) 
                                                                                @if($venue->status == "1")
                                                                                    <option value="{{ $venue->id }}" {{ $game->venue_id == $venue->id ? 'selected' : '' }}>
                                                                                        {{ $venue->name }}
                                                                                    </option>
                                                                                @endif
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                    <div class="text-center">
                                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"> <i class="bi bi-x"></i> Close</button>
                                                                        <button type="submit" class="btn btn-primary"> <i class="bi bi-save"></i> Save Schedule</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                                @php
                                                    $playingTeams = $games->where('round', $round)->pluck('team1_id')->concat($games->where('round', $round)->pluck('team2_id'));
                                                    $sittingOutTeam = $allTeams->whereNotIn('id', $playingTeams)->first();
                                                @endphp
                                                @if ($sittingOutTeam)
                                                    <div class="sitting-out">
                                                        {{ $sittingOutTeam->name }} is sitting out this round
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endfor
                                </div>
                            </div>
                        </div>
                        @elseif ($tournament->type === 'double_elimination')
                        <h4 class="text-center">Double Elimination Bracketing - {{$tournament->createdEvent->getEvent->name}} {{$tournament->category}} {{$tournament->division}}</h4>
                        <div class="tournament-container">
                            <div class="winners-bracket">
                                <h2>Winners Bracket</h2>
                                <div class="tournament-bracket">
                                    @php
                                        $maxWinnersRound = $games->where('bracket', 'winners')->max('round');
                                    @endphp
                                    @for ($round = 1; $round <= $maxWinnersRound; $round++)
                                        <div class="round">
                                            <h3>Round {{ $round }}</h3>
                                            <div class="games">
                                                @foreach ($games->where('round', $round)->where('bracket', 'winners') as $game)
                                                    <div class="game-card">
                                                        <h5>Game {{ $game->game_number }} ({{ ucfirst($game->bracket) }} Bracket)</h5>
                                                        <p>
                                                            {{ $game->team1->name ?? 'TBD' }} vs {{ $game->team2->name ?? 'TBD' }}
                                                        </p>
                                                        @if ($game->date)
                                                            <p class="text-warning"> <i class="ri-calendar-check-fill"></i> Scheduled:  {{$game->formatted_start_time}} - {{$game->formatted_end_time}} {{$game->date}} |  <i class="ri-map-2-line"></i> {{$game->venue->name ?? 'TBA'}}</p>
                                                           
                                                        @endif
                                                        @if ($game->winner_id)
                                                            <p class="text-success" > <i class="bi-trophy-fill"></i> Winner:   {{ $game->winner->name }}</p>
                                                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#viewModal{{ $game->id }}">
                                                            <i class="bi-eye"></i> View Details
                                                        </button>
                                                        @elseif ($game->team1_id && $game->team2_id)
                                                            <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#scheduleModal{{ $game->id }}">
                                                            <i class="bi bi-calendar-plus"></i> Schedule Game
                                                            </button>
                                                        @endif
                                                    </div>

                                                     <!-- View Modal -->
                                                    <div class="modal fade" id="viewModal{{ $game->id }}" tabindex="-1" aria-labelledby="scheduleModalLabel{{ $game->id }}" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title card-title" id="scheduleModalLabel{{ $game->id }}">Details Game {{ $game->game_number }} Round {{ $game->round }}</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                            
                                                                <div class="modal-body text-center">
                                                                    <div class="row">
                                                                        <div class="col-5 text-end">
                                                                            <h4>{{ $game->team1->name ?? 'TBD' }}</h4>
                                                                        </div>
                                                                        <div class="col-2">
                                                                            <h4><b>V.S</b></h4>
                                                                        </div>
                                                                        <div class="col-5 text-start">
                                                                            <h4>{{ $game->team2->name ?? 'TBD' }}</h4>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row my-4">
                                                                        <div class="col-5 text-end">
                                                                            <h1 class="{{ $game->team1_score > $game->team2_score ? 'text-success' : 'text-danger' }}">{{ $game->team1_score }}</h2>
                                                                        </div>
                                                                        <div class="col-2">
                                                                            <h2 class="text-primary"><b>:</b></h2>
                                                                        </div>
                                                                        <div class="col-5 text-start">
                                                                            <h1 class="{{ $game->team2_score > $game->team1_score ? 'text-success' : 'text-danger' }}">{{ $game->team2_score }}</h2>
                                                                        </div>
                                                                    </div>
                                                                    @if($game->signature)
                                                                        <img src="{{ asset('storage/' . $game->signature) }}" class="border border-secondary" alt="Signature">
                                                                    @else
                                                                        <p class="text-danger">No signature yet.</p>
                                                                    @endif
                                                                    <p class="mb-3">Signed by Game Official</p>
                                                                </div>
                                                                    
                                                            </div>
                                                        </div>
                                                    </div>

                                                     <!-- Schedule Modal -->
                                                    <div class="modal fade" id="scheduleModal{{ $game->id }}" tabindex="-1" aria-labelledby="scheduleModalLabel{{ $game->id }}" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="card-title" id="scheduleModalLabel{{ $game->id }}">Schedule Game {{ $game->game_number }} Round {{ $game->round }} {{$game->bracket}} Bracket</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <form action="{{ route('tournaments.scheduleGame', $tournament) }}" method="POST">
                                                                    @csrf
                                                                    <div class="modal-body">
                                                                        <input type="hidden" name="game_id" value="{{ $game->id }}">
                                                                        <div class="form-group">
                                                                            <label for="start-time{{$game->id}}">Start Time</label>
                                                                            <input type="time" class="form-control" id="start-time{{$game->id}}" name="start_time" value="{{$game->start_time}}" required>
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <label for="end-time">End Time</label>
                                                                            <input type="time" class="form-control" id="end-time{{$game->id}}" name="end_time" value="{{$game->end_time}}" required>
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <label for="date">Date</label>
                                                                            <input type="date" class="form-control" id="date{{$game->id}}" value="{{$game->date}}" name="date" required>
                                                                        </div>
                                                                        <label for="">Venue</label>
                                                                        <select class="form-select" name="venue">
                                                                           
                                                                            <option value="">--Select Venue--</option> <!-- Optional: Add an option to clear selection -->
                                                                            @foreach ($venues as $venue) 
                                                                                @if($venue->status == "1")
                                                                                    <option value="{{ $venue->id }}" {{ $game->venue_id == $venue->id ? 'selected' : '' }}>
                                                                                        {{ $venue->name }}
                                                                                    </option>
                                                                                @endif
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                    <div class="text-center">
                                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"> <i class="bi bi-x"></i> Close</button>
                                                                        <button type="submit" class="btn btn-primary"> <i class="bi bi-save"></i> Save Schedule</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach 
                                            </div>
                                        </div>
                                    @endfor
                                </div>
                            </div>
                
                            <div class="losers-bracket">
                                <h2>Losers Bracket</h2>
                                <div class="tournament-bracket">
                                    @php
                                        $maxLosersRound = $games->where('bracket', 'losers')->max('round');
                                    @endphp
                                    @for ($round = 1; $round <= $maxLosersRound; $round++)
                                        <div class="round">
                                            <h3>Round {{ $round }}</h3>
                                            <div class="games">
                                                @foreach ($games->where('round', $round)->where('bracket', 'losers') as $game)
                                                    <div class="game-card">
                                                        <h5>Game {{ $game->game_number }} ({{ ucfirst($game->bracket) }} Bracket)</h5>
                                                        <p>
                                                            {{ $game->team1->name ?? 'TBD' }} vs {{ $game->team2->name ?? 'TBD' }}
                                                        </p>
                                                        @if ($game->date)
                                                            <p class="text-warning"> <i class="ri-calendar-check-fill"></i> Scheduled:  {{$game->formatted_start_time}} - {{$game->formatted_end_time}} {{$game->date}} |  <i class="ri-map-2-line"></i> {{$game->venue->name ?? 'TBA'}}</p>
                                                        
                                                        @endif
                                                        @if ($game->winner_id)
                                                            <p class="text-success" > <i class="bi-trophy-fill"></i> Winner:   {{ $game->winner->name }}</p>
                                                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#viewModal{{ $game->id }}">
                                                            <i class="bi-eye"></i> View Details
                                                        </button>
                                                        @elseif ($game->team1_id && $game->team2_id)
                                                            <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#scheduleModal{{ $game->id }}">
                                                            <i class="bi bi-calendar-plus"></i> Schedule Game
                                                            </button>
                                                        @endif
                                                    </div>
                                                     <!-- View Modal -->
                                                     <div class="modal fade" id="viewModal{{ $game->id }}" tabindex="-1" aria-labelledby="scheduleModalLabel{{ $game->id }}" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title card-title" id="scheduleModalLabel{{ $game->id }}">Details Game {{ $game->game_number }} Round {{ $game->round }}</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                            
                                                                <div class="modal-body text-center">
                                                                    <div class="row">
                                                                        <div class="col-5 text-end">
                                                                            <h4>{{ $game->team1->name ?? 'TBD' }}</h4>
                                                                        </div>
                                                                        <div class="col-2">
                                                                            <h4><b>V.S</b></h4>
                                                                        </div>
                                                                        <div class="col-5 text-start">
                                                                            <h4>{{ $game->team2->name ?? 'TBD' }}</h4>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row my-4">
                                                                        <div class="col-5 text-end">
                                                                            <h1 class="{{ $game->team1_score > $game->team2_score ? 'text-success' : 'text-danger' }}">{{ $game->team1_score }}</h2>
                                                                        </div>
                                                                        <div class="col-2">
                                                                            <h2 class="text-primary"><b>:</b></h2>
                                                                        </div>
                                                                        <div class="col-5 text-start">
                                                                            <h1 class="{{ $game->team2_score > $game->team1_score ? 'text-success' : 'text-danger' }}">{{ $game->team2_score }}</h2>
                                                                        </div>
                                                                    </div>
                                                                    @if($game->signature)
                                                                        <img src="{{ asset('storage/' . $game->signature) }}" class="border border-secondary" alt="Signature">
                                                                    @else
                                                                        <p class="text-danger">No signature yet.</p>
                                                                    @endif
                                                                    <p class="mb-3">Signed by Game Official</p>
                                                                </div>
                                                                    
                                                            </div>
                                                        </div>
                                                    </div>

                                                     <!-- Schedule Modal -->
                                                    <div class="modal fade" id="scheduleModal{{ $game->id }}" tabindex="-1" aria-labelledby="scheduleModalLabel{{ $game->id }}" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="card-title" id="scheduleModalLabel{{ $game->id }}">Schedule Game {{ $game->game_number }} Round {{ $game->round }} {{$game->bracket}} Bracket</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <form action="{{ route('tournaments.scheduleGame', $tournament) }}" method="POST">
                                                                    @csrf
                                                                    <div class="modal-body">
                                                                        <input type="hidden" name="game_id" value="{{ $game->id }}">
                                                                        <div class="form-group">
                                                                            <label for="start-time{{$game->id}}">Start Time</label>
                                                                            <input type="time" class="form-control" id="start-time{{$game->id}}" name="start_time" value="{{$game->start_time}}" required>
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <label for="end-time">End Time</label>
                                                                            <input type="time" class="form-control" id="end-time{{$game->id}}" name="end_time" value="{{$game->end_time}}" required>
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <label for="date">Date</label>
                                                                            <input type="date" class="form-control" id="date{{$game->id}}" value="{{$game->date}}" name="date" required>
                                                                        </div>
                                                                        <label for="">Venue</label>
                                                                        <select class="form-select" name="venue">
                                                                           
                                                                            <option value="">--Select Venue--</option> <!-- Optional: Add an option to clear selection -->
                                                                            @foreach ($venues as $venue) 
                                                                                @if($venue->status == "1")
                                                                                    <option value="{{ $venue->id }}" {{ $game->venue_id == $venue->id ? 'selected' : '' }}>
                                                                                        {{ $venue->name }}
                                                                                    </option>
                                                                                @endif
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                    <div class="text-center">
                                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"> <i class="bi bi-x"></i> Close</button>
                                                                        <button type="submit" class="btn btn-primary"> <i class="bi bi-save"></i> Save Schedule</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endfor
                                </div>
                            </div>
                
                            <div class="finals-bracket">
                                <h2>Finals</h2>
                                <div class="tournament-bracket"> 
                                    <div class="round">
                                        <h3>Final</h3>
                                        <div class="games">
                                            @foreach ($games->where('bracket', 'final')->where('round', 1) as $game)
                                            <div class="game-card">
                                                <h5>Game {{ $game->game_number }} ({{ ucfirst($game->bracket) }} Bracket)</h5>
                                                <p>
                                                    {{ $game->team1->name ?? 'TBD' }} vs {{ $game->team2->name ?? 'TBD' }}
                                                </p>
                                                @if ($game->date)
                                                    <p class="text-warning"> <i class="ri-calendar-check-fill"></i> Scheduled:  {{$game->formatted_start_time}} - {{$game->formatted_end_time}} {{$game->date}} |  <i class="ri-map-2-line"></i> {{$game->venue->name ?? 'TBA'}}</p>
                                                
                                                @endif
                                                @if ($game->winner_id)
                                                    <p class="text-success" > <i class="bi-trophy-fill"></i> Winner:   {{ $game->winner->name }}</p>
                                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#viewModal{{ $game->id }}">
                                                    <i class="bi-eye"></i> View Details
                                                </button>
                                                @elseif ($game->team1_id && $game->team2_id)
                                                    <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#scheduleModal{{ $game->id }}">
                                                    <i class="bi bi-calendar-plus"></i> Schedule Game
                                                    </button>
                                                @endif
                                            </div>
                                             <!-- View Modal -->
                                             <div class="modal fade" id="viewModal{{ $game->id }}" tabindex="-1" aria-labelledby="scheduleModalLabel{{ $game->id }}" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title card-title" id="scheduleModalLabel{{ $game->id }}">Details Game {{ $game->game_number }} Round {{ $game->round }}</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                    
                                                        <div class="modal-body text-center">
                                                            <div class="row">
                                                                <div class="col-5 text-end">
                                                                    <h4>{{ $game->team1->name ?? 'TBD' }}</h4>
                                                                </div>
                                                                <div class="col-2">
                                                                    <h4><b>V.S</b></h4>
                                                                </div>
                                                                <div class="col-5 text-start">
                                                                    <h4>{{ $game->team2->name ?? 'TBD' }}</h4>
                                                                </div>
                                                            </div>
                                                            <div class="row my-4">
                                                                <div class="col-5 text-end">
                                                                    <h1 class="{{ $game->team1_score > $game->team2_score ? 'text-success' : 'text-danger' }}">{{ $game->team1_score }}</h2>
                                                                </div>
                                                                <div class="col-2">
                                                                    <h2 class="text-primary"><b>:</b></h2>
                                                                </div>
                                                                <div class="col-5 text-start">
                                                                    <h1 class="{{ $game->team2_score > $game->team1_score ? 'text-success' : 'text-danger' }}">{{ $game->team2_score }}</h2>
                                                                </div>
                                                            </div>
                                                            @if($game->signature)
                                                                <img src="{{ asset('storage/' . $game->signature) }}" class="border border-secondary" alt="Signature">
                                                            @else
                                                                <p class="text-danger">No signature yet.</p>
                                                            @endif
                                                            <p class="mb-3">Signed by Game Official</p>
                                                        </div>
                                                            
                                                    </div>
                                                </div>
                                            </div>

                                             <!-- Schedule Modal -->
                                            <div class="modal fade" id="scheduleModal{{ $game->id }}" tabindex="-1" aria-labelledby="scheduleModalLabel{{ $game->id }}" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="card-title" id="scheduleModalLabel{{ $game->id }}">Schedule Game {{ $game->game_number }} Round {{ $game->round }} {{$game->bracket}} Bracket</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <form action="{{ route('tournaments.scheduleGame', $tournament) }}" method="POST">
                                                            @csrf
                                                            <div class="modal-body">
                                                                <input type="hidden" name="game_id" value="{{ $game->id }}">
                                                                <div class="form-group">
                                                                    <label for="start-time{{$game->id}}">Start Time</label>
                                                                    <input type="time" class="form-control" id="start-time{{$game->id}}" name="start_time" value="{{$game->start_time}}" required>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="end-time">End Time</label>
                                                                    <input type="time" class="form-control" id="end-time{{$game->id}}" name="end_time" value="{{$game->end_time}}" required>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="date">Date</label>
                                                                    <input type="date" class="form-control" id="date{{$game->id}}" value="{{$game->date}}" name="date" required>
                                                                </div>
                                                                <label for="">Venue</label>
                                                                <select class="form-select" name="venue">
                                                                   
                                                                    <option value="">--Select Venue--</option> <!-- Optional: Add an option to clear selection -->
                                                                    @foreach ($venues as $venue) 
                                                                        @if($venue->status == "1")
                                                                            <option value="{{ $venue->id }}" {{ $game->venue_id == $venue->id ? 'selected' : '' }}>
                                                                                {{ $venue->name }}
                                                                            </option>
                                                                        @endif
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="text-center">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"> <i class="bi bi-x"></i> Close</button>
                                                                <button type="submit" class="btn btn-primary"> <i class="bi bi-save"></i> Save Schedule</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    {{-- <div class="round">
                                        <h3>True Final</h3>
                                        <div class="games">
                                            @foreach ($games->where('bracket', 'final')->where('round', 2) as $game)
                                                @if($game->team1_id || $game->team2_id)
                                                    <div class="game-card">
                                                        <h5>Game {{ $game->game_number }} ({{ ucfirst($game->bracket) }} Bracket)</h5>
                                                        <p>
                                                            {{ $game->team1->name ?? 'TBD' }} vs {{ $game->team2->name ?? 'TBD' }}
                                                        </p>
                                                        @if ($game->date)
                                                            <p class="text-warning"> <i class="ri-calendar-check-fill"></i> Scheduled:  {{$game->formatted_start_time}} - {{$game->formatted_end_time}} {{$game->date}} |  <i class="ri-map-2-line"></i> {{$game->venue->name ?? 'TBA'}}</p>
                                                        
                                                        @endif
                                                        @if ($game->winner_id)
                                                            <p class="text-success" > <i class="bi-trophy-fill"></i> Winner:   {{ $game->winner->name }}</p>
                                                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#viewModal{{ $game->id }}">
                                                            <i class="bi-eye"></i> View Details
                                                        </button>
                                                        @elseif ($game->team1_id && $game->team2_id)
                                                            <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#scheduleModal{{ $game->id }}">
                                                            <i class="bi bi-calendar-plus"></i> Schedule Game
                                                            </button>
                                                        @endif
                                                    </div>
                                                        <!-- View Modal -->
                                                        <div class="modal fade" id="viewModal{{ $game->id }}" tabindex="-1" aria-labelledby="scheduleModalLabel{{ $game->id }}" aria-hidden="true">
                                                            <div class="modal-dialog">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title card-title" id="scheduleModalLabel{{ $game->id }}">Details Game {{ $game->game_number }} Round {{ $game->round }}</h5>
                                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                    </div>
                                                                
                                                                    <div class="modal-body text-center">
                                                                        <div class="row">
                                                                            <div class="col-5 text-end">
                                                                                <h4>{{ $game->team1->name ?? 'TBD' }}</h4>
                                                                            </div>
                                                                            <div class="col-2">
                                                                                <h4><b>V.S</b></h4>
                                                                            </div>
                                                                            <div class="col-5 text-start">
                                                                                <h4>{{ $game->team2->name ?? 'TBD' }}</h4>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row my-4">
                                                                            <div class="col-5 text-end">
                                                                                <h1 class="{{ $game->team1_score > $game->team2_score ? 'text-success' : 'text-danger' }}">{{ $game->team1_score }}</h2>
                                                                            </div>
                                                                            <div class="col-2">
                                                                                <h2 class="text-primary"><b>:</b></h2>
                                                                            </div>
                                                                            <div class="col-5 text-start">
                                                                                <h1 class="{{ $game->team2_score > $game->team1_score ? 'text-success' : 'text-danger' }}">{{ $game->team2_score }}</h2>
                                                                            </div>
                                                                        </div>
                                                                        @if($game->signature)
                                                                            <img src="{{ asset('storage/' . $game->signature) }}" class="border border-secondary" alt="Signature">
                                                                        @else
                                                                            <p class="text-danger">No signature yet.</p>
                                                                        @endif
                                                                        <p class="mb-3">Signed by Game Official</p>
                                                                    </div>
                                                                        
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- Schedule Modal -->
                                                        <div class="modal fade" id="scheduleModal{{ $game->id }}" tabindex="-1" aria-labelledby="scheduleModalLabel{{ $game->id }}" aria-hidden="true">
                                                            <div class="modal-dialog">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="card-title" id="scheduleModalLabel{{ $game->id }}">Schedule Game {{ $game->game_number }} Round {{ $game->round }} {{$game->bracket}} Bracket</h5>
                                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                    </div>
                                                                    <form action="{{ route('tournaments.scheduleGame', $tournament) }}" method="POST">
                                                                        @csrf
                                                                        <div class="modal-body">
                                                                            <input type="hidden" name="game_id" value="{{ $game->id }}">
                                                                            <div class="form-group">
                                                                                <label for="start-time{{$game->id}}">Start Time</label>
                                                                                <input type="time" class="form-control" id="start-time{{$game->id}}" name="start_time" value="{{$game->start_time}}" required>
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <label for="end-time">End Time</label>
                                                                                <input type="time" class="form-control" id="end-time{{$game->id}}" name="end_time" value="{{$game->end_time}}" required>
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <label for="date">Date</label>
                                                                                <input type="date" class="form-control" id="date{{$game->id}}" value="{{$game->date}}" name="date" required>
                                                                            </div>
                                                                            <label for="">Venue</label>
                                                                            <select class="form-select" name="venue">
                                                                            
                                                                                <option value="">--Select Venue--</option> <!-- Optional: Add an option to clear selection -->
                                                                                @foreach ($venues as $venue) 
                                                                                    @if($venue->status == "1")
                                                                                        <option value="{{ $venue->id }}" {{ $game->venue_id == $venue->id ? 'selected' : '' }}>
                                                                                            {{ $venue->name }}
                                                                                        </option>
                                                                                    @endif
                                                                                @endforeach
                                                                            </select>
                                                                        </div>
                                                                        <div class="text-center">
                                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"> <i class="bi bi-x"></i> Close</button>
                                                                            <button type="submit" class="btn btn-primary"> <i class="bi bi-save"></i> Save Schedule</button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div> --}}
                                </div>
                            </div>
                        </div>
                    @endif
                
                </div>

                <div class="tab-pane fade" id="standing">
                  <h2 class="card-title">Progress</h2>
                  <table class="table table-striped">
                      <thead>
                          <tr>
                              <th scope="col">Team</th>
                              <th scope="col">Wins</th>
                              <th scope="col">Losses</th>
                              <th scope="col">Points</th>
                          </tr>
                      </thead>
                      <tbody>
                          @foreach ($progress as $teamProgress)
                              <tr>
                                  <td>{{ $teamProgress->team->name }}</td>
                                  <td>{{ $teamProgress->wins }}</td>
                                  <td>{{ $teamProgress->losses }}</td>
                                  <td>{{ number_format($teamProgress->points, 0, '.', ',') }}</td>
                              </tr>
                          @endforeach
                      </tbody>
                  </table>
                </div>

                <div class="tab-pane fade" id="brackets">
                  <h1>{{ $tournament->name }}</h1>
              
                  <div class="mb-4">
                      <h2 class="card-title">Tournament Progress</h2>
                      <div class="progress" role="progressbar" aria-label="Tournament Progress" aria-valuenow="{{ $progressPercentage }}" aria-valuemin="0" aria-valuemax="100">
                          <div class="progress-bar progress-bar-striped bg-success" style="width: {{ $progressPercentage }}%">{{ number_format($progressPercentage, 1) }}%</div>
                      </div>
                  </div>
              
                  @if ($isComplete && $winner)
                      <div class="alert alert-success" role="alert">
                          <h4 class="alert-heading">Tournament Complete!</h4>
                          <p>The winner is: <i class="bi-trophy-fill"></i> <strong>{{ $winner->name }}</strong></p>
                      </div>
                  @endif
                  @if ($tournament->type === 'single_elimination')
                  <h4 class="text-center">Single Elimination Bracketing - {{$tournament->createdEvent->getEvent->name}} {{$tournament->category}} {{$tournament->division}}</h4>
                      <div class="tournament-bracket">
                          @php
                              $maxRound = $games->max('round');
                          @endphp
                          @for ($round = 1; $round <= $maxRound; $round++)
                              <div class="round">
                                  <h3>Round {{ $round }}</h3>
                                  <div class="games">
                                      @foreach ($games->where('round', $round) as $game)
                                          <div class="game-card">
                                              <h5>Game {{ $game->game_number }}</h5>
                                              <p>
                                                  {{ $game->team1->name ?? 'TBD' }} vs {{ $game->team2->name ?? 'TBD' }}
                                              </p>
                                             
                                              @if ($game->winner_id)
                                                  <p>Score: {{ $game->team1_score }} - {{ $game->team2_score }}</p>
                                                  <p class="text-success"> <i class="bi-trophy-fill"></i> Winner: {{ $game->winner->name }}</p>
                                              @elseif ($game->team1_id && $game->team2_id)
                                                @if (is_null($game->start_time) && is_null($game->end_time) && is_null($game->date))
                                                    <p class="text-danger"> <i class="bi-calendar2-x-fill"></i> No Schedule</p>
                                                @else
                                                    <button class="btn btn-warning" type="button" disabled="">
                                                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                                        waiting result...
                                                    </button>
                                                @endif
                                              @endif 
                                            
                                          </div>
                                      @endforeach
                                  </div>
                              </div>
                          @endfor
                      </div>

                      @elseif ($tournament->type === 'double_elimination')
                      <h4 class="text-center">Double Elimination Bracketing - {{$tournament->createdEvent->getEvent->name}} {{$tournament->category}} {{$tournament->division}}</h4>
                        <div class="tournament-container">
                            <div class="winners-bracket">
                                <h2>Winners Bracket</h2>
                                <div class="tournament-bracket">
                                    @php
                                        $maxWinnersRound = $games->where('bracket', 'winners')->max('round');
                                    @endphp
                                    @for ($round = 1; $round <= $maxWinnersRound; $round++)
                                        <div class="round">
                                            <h3>Round {{ $round }}</h3>
                                            <div class="games">
                                                @foreach ($games->where('round', $round)->where('bracket', 'winners') as $game)
                                                <div class="game-card">
                                                    <h5>Game {{ $game->game_number }} ({{ ucfirst($game->bracket) }} Bracket)</h5>
                                                    <p>
                                                        {{ $game->team1->name ?? 'TBD' }} vs {{ $game->team2->name ?? 'TBD' }}
                                                    </p>
                                                    @if ($game->winner_id)
                                                        <p>Score: {{ $game->team1_score }} - {{ $game->team2_score }}</p>
                                                        <p class="text-success"> <i class="bi-trophy-fill"></i> Winner: {{ $game->winner->name }}</p>
                                                    @elseif ($game->team1_id && $game->team2_id)
                                                    @if (is_null($game->start_time) && is_null($game->end_time) && is_null($game->date))
                                                        <p class="text-danger"> <i class="bi-calendar2-x-fill"></i> No Schedule</p>
                                                    @else
                                                        <button class="btn btn-warning" type="button" disabled="">
                                                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                                            waiting result...
                                                        </button>
                                                    @endif
                                                    @endif 
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endfor
                                </div>
                            </div>

                            <div class="losers-bracket">
                                <h2>Losers Bracket</h2>
                                <div class="tournament-bracket">
                                    @php
                                        $maxLosersRound = $games->where('bracket', 'losers')->max('round');
                                    @endphp
                                    @for ($round = 1; $round <= $maxLosersRound; $round++)
                                        <div class="round">
                                            <h3>Round {{ $round }}</h3>
                                            <div class="games">
                                                @foreach ($games->where('round', $round)->where('bracket', 'losers') as $game)
                                                <div class="game-card">
                                                    <h5>Game {{ $game->game_number }} ({{ ucfirst($game->bracket) }} Bracket)</h5>
                                                    <p>
                                                        {{ $game->team1->name ?? 'TBD' }} vs {{ $game->team2->name ?? 'TBD' }}
                                                    </p>
                                                    @if ($game->winner_id)
                                                        <p>Score: {{ $game->team1_score }} - {{ $game->team2_score }}</p>
                                                        <p class="text-success"> <i class="bi-trophy-fill"></i> Winner: {{ $game->winner->name }}</p>
                                                    @elseif ($game->team1_id && $game->team2_id)
                                                    @if (is_null($game->start_time) && is_null($game->end_time) && is_null($game->date))
                                                        <p class="text-danger"> <i class="bi-calendar2-x-fill"></i> No Schedule</p>
                                                    @else
                                                        <button class="btn btn-warning" type="button" disabled="">
                                                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                                            waiting result...
                                                        </button>
                                                    @endif
                                                    @endif 
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endfor
                                </div>
                            </div>

                            <div class="finals-bracket">
                                <h2>Finals</h2>
                                <div class="tournament-bracket">
                                    <div class="round">
                                        <h3>Final</h3>
                                        <div class="games">
                                            @foreach ($games->where('bracket', 'final')->where('round', 1) as $game)
                                            <div class="game-card">
                                                <h5>Game {{ $game->game_number }} ({{ ucfirst($game->bracket) }} Bracket)</h5>
                                                <p>
                                                    {{ $game->team1->name ?? 'TBD' }} vs {{ $game->team2->name ?? 'TBD' }}
                                                </p>
                                                @if ($game->winner_id)
                                                    <p>Score: {{ $game->team1_score }} - {{ $game->team2_score }}</p>
                                                    <p class="text-success"> <i class="bi-trophy-fill"></i> Winner: {{ $game->winner->name }}</p>
                                                @elseif ($game->team1_id && $game->team2_id)
                                                @if (is_null($game->start_time) && is_null($game->end_time) && is_null($game->date))
                                                    <p class="text-danger"> <i class="bi-calendar2-x-fill"></i> No Schedule</p>
                                                @else
                                                    <button class="btn btn-warning" type="button" disabled="">
                                                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                                        waiting result...
                                                    </button>
                                                @endif
                                                @endif 
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    {{-- <div class="round">
                                        <h3>True Final</h3>
                                        <div class="games">
                                            @foreach ($games->where('bracket', 'final')->where('round', 2) as $game)
                                                @if($game->team1_id || $game->team2_id)
                                                <div class="game-card">
                                                    <h5>Game {{ $game->game_number }} ({{ ucfirst($game->bracket) }} Bracket)</h5>
                                                    <p>
                                                        {{ $game->team1->name ?? 'TBD' }} vs {{ $game->team2->name ?? 'TBD' }}
                                                    </p>
                                                    @if ($game->winner_id)
                                                        <p>Score: {{ $game->team1_score }} - {{ $game->team2_score }}</p>
                                                        <p class="text-success"> <i class="bi-trophy-fill"></i> Winner: {{ $game->winner->name }}</p>
                                                    @elseif ($game->team1_id && $game->team2_id)
                                                    @if (is_null($game->start_time) && is_null($game->end_time) && is_null($game->date))
                                                        <p class="text-danger"> <i class="bi-calendar2-x-fill"></i> No Schedule</p>
                                                    @else
                                                        <button class="btn btn-warning" type="button" disabled="">
                                                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                                            waiting result...
                                                        </button>
                                                    @endif
                                                    @endif 
                                                </div>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div> --}}
                                </div>
                            </div>
                        </div>
                      @elseif ($tournament->type === 'round_robin')
                      <div class="tournament-container">
                          <div class="round-robin-bracket">
                            <h4 class="text-center">Round Robin Elimination Bracketing - {{$tournament->createdEvent->getEvent->name}} {{$tournament->category}} {{$tournament->division}}</h4>
                              <div class="tournament-bracket">
                                  @php
                                      $maxRound = $games->max('round');
                                      $allTeams = $tournament->progress->pluck('team');
                                  @endphp
                                  @for ($round = 1; $round <= $maxRound; $round++)
                                      <div class="round">
                                          <h3>Round {{ $round }}</h3>
                                          <div class="games">
                                              @foreach ($games->where('round', $round) as $game)
                                                <div class="game-card">
                                                    <h5>Game {{ $game->game_number }} {{ ucfirst($game->bracket) }}</h5>
                                                    <p>
                                                        {{ $game->team1->name ?? 'TBD' }} vs {{ $game->team2->name ?? 'TBD' }}
                                                    </p>
                                                   
                                                    @if ($game->winner_id)
                                                    <p>Score: {{ $game->team1_score }} - {{ $game->team2_score }}</p>
                                                    <p class="text-success"> <i class="bi-trophy-fill"></i> Winner: {{ $game->winner->name }}</p>
                                                @elseif ($game->team1_id && $game->team2_id)
                                                  @if (is_null($game->start_time) && is_null($game->end_time) && is_null($game->date))
                                                      <p class="text-danger"> <i class="bi-calendar2-x-fill"></i> No Schedule</p>
                                                    @else
                                                        <button class="btn btn-warning" type="button" disabled="">
                                                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                                            waiting result...
                                                        </button>
                                                    @endif
                                                @endif 
                                                </div>
                                              @endforeach
                                              @php
                                                  $playingTeams = $games->where('round', $round)->pluck('team1_id')->concat($games->where('round', $round)->pluck('team2_id'));
                                                  $sittingOutTeam = $allTeams->whereNotIn('id', $playingTeams)->first();
                                              @endphp
                                              @if ($sittingOutTeam)
                                                  <div class="sitting-out">
                                                      {{ $sittingOutTeam->name }} is sitting out this round
                                                  </div>
                                              @endif
                                          </div>
                                      </div>
                                  @endfor
                              </div>
                          </div>
                      </div>
                  @endif
                </div>
            </div>
        </div>
    </div>
      <!-- Signature Modal -->
<div class="modal fade" id="signatureModal" tabindex="-1" aria-labelledby="signatureModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="signatureModalLabel">Game Official Signature</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <canvas id="signaturePad" width="465" height="200" style="border:1px solid #000;"></canvas>
                <button type="button" class="btn btn-secondary mt-2" onclick="clearSignature()"> <i class="bi bi-x"></i> Clear</button>
            </div>
          
            <div class="text-center">
                <button type="button" class="btn btn-primary" onclick="saveSignature()"><i class="bi bi-save"></i> Confirm Signature</button>
            </div>
        </div>
    </div>
</div>


</section>


<script>
   let currentFormId;

    function showSignatureModal(formId) {
        currentFormId = formId;
        const signatureModal = new bootstrap.Modal(document.getElementById('signatureModal'));
        signatureModal.show();
    }

    const signaturePad = document.getElementById('signaturePad');
    const signatureContext = signaturePad.getContext('2d');
    let drawing = false;

    // Adjust for mouse and touch events
    function getMousePosition(event) {
        const rect = signaturePad.getBoundingClientRect();
        return {
            x: event.clientX - rect.left,
            y: event.clientY - rect.top
        };
    }

    function getTouchPosition(touch) {
        const rect = signaturePad.getBoundingClientRect();
        return {
            x: touch.clientX - rect.left,
            y: touch.clientY - rect.top
        };
    }

    // Mouse Events
    signaturePad.addEventListener('mousedown', (event) => {
        drawing = true;
        const position = getMousePosition(event);
        signatureContext.beginPath();
        signatureContext.moveTo(position.x, position.y);
    });

    signaturePad.addEventListener('mousemove', (event) => {
        if (drawing) {
            const position = getMousePosition(event);
            signatureContext.lineTo(position.x, position.y);
            signatureContext.stroke();
        }
    });

    signaturePad.addEventListener('mouseup', () => drawing = false);
    signaturePad.addEventListener('mouseleave', () => drawing = false);

    // Touch Events for mobile support
    signaturePad.addEventListener('touchstart', (event) => {
        event.preventDefault();
        drawing = true;
        const position = getTouchPosition(event.touches[0]);
        signatureContext.beginPath();
        signatureContext.moveTo(position.x, position.y);
    });

    signaturePad.addEventListener('touchmove', (event) => {
        event.preventDefault();
        if (drawing) {
            const position = getTouchPosition(event.touches[0]);
            signatureContext.lineTo(position.x, position.y);
            signatureContext.stroke();
        }
    });

    signaturePad.addEventListener('touchend', () => drawing = false);

    // Clear the signature pad
    function clearSignature() {
        signatureContext.clearRect(0, 0, signaturePad.width, signaturePad.height);
    }

    // Save the signature and submit the form
    function saveSignature() {
        const signatureDataURL = signaturePad.toDataURL('image/png');
        
        // Add signature data URL to the form as a hidden input
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'signature';
        input.value = signatureDataURL;

        document.getElementById('scoreForm' + currentFormId).appendChild(input);

        // Submit the form
        document.getElementById('scoreForm' + currentFormId).submit();
    }

</script>


    <style>
      .tournament-bracket {
          display: flex;
          overflow-x: auto;
          padding: 20px 0;
      }
      .round {
          flex: 0 0 auto;
          width: 250px;
          margin-right: 20px;
      }
      .games {
          display: flex;
          flex-direction: column;
          gap: 20px;
      }
      .game-card {
          border: 1px solid #ddd;
          border-radius: 8px;
          padding: 10px;
          background-color: #f8f9fa;
      }
      .game-card h5 {
          margin-top: 0;
      }
      .game-card p {
          margin-bottom: 5px;
      }
      .game-card button {
          margin-top: 5px;
      }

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

</section>
@endsection
