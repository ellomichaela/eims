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


<div class="card p-3">
    @foreach(['Senior High', 'Junior High'] as $division)
      <div class="section mt-5">
          <h2 class="text-center text-uppercase">{{ ucfirst($division) }} DIVISION</h2>
          <div class="game-cards">
              @php
                  $colors = ['purple', 'orange', 'teal', 'blue', 'red'];
              @endphp

               @foreach($rankings[$division] ?? [] as $index => $team)
                      @php
                          $color = $colors[$index % count($colors)];
                      @endphp
                      <div class="game-card mt-3 {{ $color }}">
                        <a href="{{ route('team-ranks.details', $team->id) }}">
                          <div class="rank-number m-2">
                            <h1>RANK {{ $index + 1 }}</h1>
                          </div>
                          
                          <div class="card-content">
                              
                              <h3>{{$team->name}}</h3>
                              <p>Points: {{ number_format($team->total_points, 0, '.', ',') }}
                              <br>Wins: {{ $team->total_wins }}
                              <br>Losses: {{ $team->total_losses }} </p>
                          </div>
                        </a>
                      </div>
              @endforeach
          </div>
      </div>
   @endforeach

<style>
    @font-face {
        font-family: 'Freshman';
        src: url('/assets/fonts/Freshman.ttf') format('truetype');
    }
    .rank-number h1{
      font-family: 'Freshman', sans-serif;
        font-size: 40px;
        color: #f7b80b;
        text-shadow: 5px 6px 2px rgba(0,0,0,0.3);
    }

    .top-header h1 {
        font-family: 'Freshman', sans-serif;
        font-size: 100px;
        color: #008c7e;
        text-shadow: 5px 6px 2px rgba(0,0,0,0.3);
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
        color: #4635dc; /* Bootstrap red */
        cursor: pointer;
    }
    .trash-icon {
        font-size: 20px;
        color: #dc3545; /* Bootstrap red */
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
        height: 240px;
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
        top: 100px;
        padding: 15px;
        color: white;
        transform: skewX(-0deg); /* Counter-skew the content */
    }

    .game-img {
        position: absolute;
        top: -16%;
        left: 50%;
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

      
</style>
</div>


 @php
    $introSteps = [
        ['intro' => 'Welcome to EIMS — Event Information Management System. Would you like me to tour you around and show you how everything works?'],
        ['element' => '.toggle-sidebar-btn', 'intro' => 'You can click this button to toggle full screen.'],
        ['element' => '.game-cards', 'intro' => 'These are the teams. Click a team to view its summary.'],
    ];
    $tourKey = 'tour_dashboard';
  @endphp


@endsection
