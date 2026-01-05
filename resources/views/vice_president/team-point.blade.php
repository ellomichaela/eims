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
    <h1>Points</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/home">Home</a></li>
        <li class="breadcrumb-item active">Points</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

{{-- <!-- lower -->
<div class="sidebar-right">
    <h2 class="text-center mb-5">TEAM POINTS</h2>

        @foreach ($teams as $team)
            <div class="sidebar-section">
                <div class="popular-game">
                    <div class="game-icon">
                        <div class="icon-bg"> 
                          @if($team->image)
                                    <img src="{{ asset('storage/' . $team->image) }}" width="50" height="50" alt="Team Image">
                                @else
                                    No image
                                @endif
                          </div>
                    </div>
                    <div class="game-info">
                        <h4 class="font-weight-bold">{{$team->name}}</h4>
                        
                       <p> @if($team->division == "Senior High")
                            <b>Senior High Division</b>
                            @endif 
                            @if($team->division == "Junior High")
                            <b>Junior High Division</b>
                        @endif  </p>
                    </div>
                    <div class="player-count">
                    
                      
                        <a href="{{ route('team-points.show', $team->id) }}" data-bs-toggle="tooltip" title="Manage Points"><i class="bi-pencil-square pencil-square"></i></a>



                    </div>
                </div>
            </div>
          @endforeach
</div> --}}

<div class="sidebar-right p-4 bg-white rounded-4 shadow-sm">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h2 class="fw-bold m-0">
            <i class="bi bi-trophy-fill text-warning me-2"></i>TEAM POINTS
        </h2>
        
    </div>

    <div class="team-list">
        @foreach ($teams as $index => $team)
            <div class="team-card mb-3 p-3 rounded-3 border-start border-4 {{ $index % 4 == 0 ? 'border-primary' : ($index % 4 == 1 ? 'border-success' : ($index % 4 == 2 ? 'border-warning' : 'border-info')) }} bg-light">
                <div class="d-flex align-items-center">
                    <div class="team-avatar me-3">
                        @if($team->image)
                            <div class="avatar-circle {{ $index % 4 == 0 ? 'bg-primary' : ($index % 4 == 1 ? 'bg-success' : ($index % 4 == 2 ? 'bg-warning' : 'bg-info')) }} bg-opacity-10 p-1">
                                <img src="{{ asset('storage/' . $team->image) }}" class="rounded-circle" width="50" height="50" alt="{{ $team->name }}">
                            </div>
                        @else
                            <div class="avatar-placeholder {{ $index % 4 == 0 ? 'bg-primary' : ($index % 4 == 1 ? 'bg-success' : ($index % 4 == 2 ? 'bg-warning' : 'bg-info')) }} bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <span class="text-dark fw-bold">{{ substr($team->name, 0, 2) }}</span>
                            </div>
                        @endif
                    </div>
                    
                    <div class="team-info flex-grow-1">
                        <h5 class="mb-0 fw-bold">{{ $team->name }}</h5>
                        <div class="d-flex align-items-center">
                            <span class="badge {{ $team->division == 'Senior High' ? 'bg-primary' : 'bg-success' }} bg-opacity-75 me-2">
                                {{ $team->division }}
                            </span>
                            <div class="points-indicator d-flex align-items-center">
                                <i class="bi bi-star-fill text-warning me-1"></i>
                                
                            </div>
                        </div>
                    </div>
                    
                    <div class="team-actions">
                        <div class="dropdown">
                            <button class="btn btn-sm btn-light rounded-circle" type="button" id="teamActionDropdown{{ $team->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="teamActionDropdown{{ $team->id }}">
                                <li>
                                    <a class="dropdown-item manage-points" href="{{ route('team-points.show', $team->id) }}">
                                        <i class="bi bi-pencil-square text-primary me-2"></i>Manage Points
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item view-performance" href="{{ route('team-ranks.details', $team->id) }}">
                                        <i class="bi bi-graph-up text-success me-2"></i>View Performance
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<style>
    .team-card {
        transition: all 0.2s ease;
    }
    
    .team-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }
    
    .avatar-circle {
        border-radius: 50%;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .avatar-circle img {
        object-fit: cover;
    }
    
    .points-indicator {
        font-size: 0.9rem;
    }
</style>
   
       
        <script>
          document.addEventListener('DOMContentLoaded', function () {
              const myTable = document.querySelector("#myTableTeam");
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
     
    /* Card Colors */


    .red {
        background: linear-gradient(135deg, #f44336, #b71c1c);
    }

        /* Sidebar */
    .sidebar-right {
        width: auto;
        background-color: #fcf0e0b0;
        padding: 20px;
        border-radius: 5px;
        border-left: 1px solid #eee;
    }

     .sidebar-right h2 {
        font-family: 'Freshman', sans-serif;
        font-weight: bold;
        font-size: 32px;
        color: #008c7e;
        text-shadow: 1px 5px 2px rgba(119, 119, 119, 0.3);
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
        margin-right: 20px;
        margin-left: 10px;
    }

    .game-info {
        flex: 1;
    }

    .game-info h4 {
        font-size: 20px;
        margin-bottom: 2px;
    }
    .pencil-square{
      font-size: 20px;
    }
</style>

 @php
    $introSteps = [
      
        ['element' => '.team-list', 'intro' => 'This section shows all the teams. Click a team to view more details.'],
        ['element' => '.team-actions', 'intro' => 'Click here to view and manage teams. Use this feature to add or deduct points for each team.'],
    ];
    $tourKey = 'tour_dashboard';
  @endphp

@endsection