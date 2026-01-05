<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Specer Template">
    <meta name="keywords" content="Specer, unica, creative, html">
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/mma.png')}}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Mindanao Mission Academy - EIMS</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900&display=swap" rel="stylesheet">

    <!-- Css Styles -->
    <link rel="stylesheet" href="landing/css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="landing/css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="landing/css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="landing/css/magnific-popup.css" type="text/css">
    <link rel="stylesheet" href="landing/css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="landing/css/style.css" type="text/css">
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css')}}" rel="stylesheet">

  <style>
     @font-face {
        font-family: 'Freshman';
        src: url('/assets/fonts/Freshman.ttf') format('truetype');
    }
    .rank-number h1{
      font-family: 'Freshman', sans-serif;
        font-size: 100px;
        color: #f7b80b;
        text-shadow: 5px 6px 2px rgba(0,0,0,0.3);
    }

    /* Remove list bullets and padding */
    .nav-menu ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    /* Remove underline from links */
    .nav-menu ul li a {
        text-decoration: none;
        color: inherit; /* optional: keep text color consistent */
        font-size: 20px;
        
    }

    /* Optional: remove hover underline too */
    .nav-menu ul li a:hover {
        text-decoration: none;
    }
    
  </style>
</head>

<body>
    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

    <!-- Offcanvas Menu Section Begin -->
    <div class="offcanvas-menu-overlay"></div>
    <div class="offcanvas-menu-wrapper">
        <div class="canvas-close">
            <i class="fa fa-close"></i>
        </div>
        <div class="search-btn search-switch">
            <i class="fa fa-search"></i>
        </div>
        @php
        use Carbon\Carbon;
            $currentDateTime = Carbon::now('Asia/Manila');
        @endphp
      
        <ul class="main-menu mobile-menu">
            <li><a href="#schedule">Schedules</a></li>
            <li><a href="#">Events</a>
                @if($liveEvents->isNotEmpty())
                    <ul class="dropdown" >
                        @foreach($liveEvents->groupBy('division') as $division => $tournaments)
                            <li><h6 class="dropdown-header">{{ $division }} Division</h6></li>
                            @foreach($tournaments as $tournament)
                                <li><a class="dropdown-item" href="{{ route('live-event', $tournament->id) }}">{{ $tournament->createdEvent->getEvent->name }} {{ $tournament->category }}</a></li>
                            @endforeach
                            @if(!$loop->last)
                                <li><hr class="dropdown-divider"></li>
                            @endif
                        @endforeach
                    </ul>
               
                @endif
            </li>
            <li><a href="#">Teams</a>
                <ul class="dropdown">
                    @foreach($teams as $division => $divisionTeams)
                        <li><h6 class="dropdown-header">{{ $division }}</h6></li>
                        @foreach($divisionTeams as $team)
                            <li><a class="dropdown-item" href="{{ route('teamSchedule.show', $team) }}">{{ $team->name }}</a></li>
                        @endforeach
                        @if(!$loop->last)
                            <li><hr class="dropdown-divider"></li>
                        @endif
                    @endforeach
                </ul>
            </li>
            <li><a href="/login-card">Sign in</a></li>
        </ul>
        <div id="mobile-menu-wrap"></div>
    </div>
    <!-- Offcanvas Menu Section End -->

    <!-- Header Section Begin -->
    <header class="header-section">

        <div class="header__nav">
            <div class="container">
                <div class="row">
                    <div class="col-lg-2">
                        <div class="logo">
                            <a href="/"><img src="landing/img/mma-png.png"alt=""></a>
                        </div>
                    </div>
                    <div class="col-lg-10">
                        <div class="nav-menu">
                            <ul class="main-menu">
                                <li><a href="#schedule">Schedules</a></li>
                                <li><a href="#">Events</a>
                                    @if($liveEvents->isNotEmpty())
                                        <ul class="dropdown" >
                                            @foreach($liveEvents->groupBy('division') as $division => $tournaments)
                                                <li><h6 class="dropdown-header">{{ $division }} Division</h6></li>
                                                @foreach($tournaments as $tournament)
                                                    <li><a class="dropdown-item" href="{{ route('live-event', $tournament->id) }}">{{ $tournament->createdEvent->getEvent->name }} {{ $tournament->category }}</a></li>
                                                @endforeach
                                                @if(!$loop->last)
                                                    <li><hr class="dropdown-divider"></li>
                                                @endif
                                            @endforeach
                                        </ul>
                                   
                                    @endif
                                </li>
                                <li><a href="#">Teams</a>
                                    <ul class="dropdown">
                                        @foreach($teams as $division => $divisionTeams)
                                            <li><h6 class="dropdown-header">{{ $division }}</h6></li>
                                            @foreach($divisionTeams as $team)
                                                <li><a class="dropdown-item" href="{{ route('teamSchedule.show', $team) }}">{{ $team->name }}</a></li>
                                            @endforeach
                                            @if(!$loop->last)
                                                <li><hr class="dropdown-divider"></li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </li>
                                <li><a href="/login-card">Sign in</a></li>
                            </ul>
                          
                        </div>
                    </div>
                </div>
                <div class="canvas-open">
                    <i class="fa fa-bars"></i>
                </div>
            </div>
        </div>
    </header>
    <!-- Header End -->

    <!-- Hero Section Begin -->
    <section class="hero-section set-bg" data-setbg="landing/img/hero/mma.jpg">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="hs-item">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="hs-text">
                                        @if($activeCesa)
                                           
                                           <div class="rank-number">
                                            <h1>{{ $activeCesa->theme }} {{ $activeCesa->year }}</h1>
                                           </div>
                                           
                                            <h4><b>{{ $activeCesa->start_date ? Carbon::parse($activeCesa->start_date)->format('F j, Y') : "TBA" }} - {{ $activeCesa->end_date ? Carbon::parse($activeCesa->end_date)->format('F j, Y') : "TBA" }}</b></h4>
                                        @else
                                            <h1 class="display-6 text-center mt-4 text-primary">No active CESA Day</h1>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Hero Section End -->


     <!-- Trending News Section Begin -->
     <div class="trending-news-section">
        <div class="container">
            <div class="tn-title"><i class="fa fa-caret-right"></i> Ongoing Events </div>
            <div class="news-slider owl-carousel">
                <div class="nt-item">View All Ongoing <a href="{{route('all-live-games')}}">Events <i class="fa fa-arrow-right" aria-hidden="true"></i></a> </div>
            </div>
        </div>
    </div>
    <!-- Trending News Section End -->

    <!-- Match Section Begin -->
    <section class="match-section set-bg" data-setbg="landing/img/match/match-bg.jpg">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    @if($liveGames->isNotEmpty())
                        @foreach($liveGames as $tournamentId => $games)
                            @foreach($games as $game)
                                @if($game->tournament->division == 'Junior High')
                                <div class="ms-content">
                                    <h4>Junior High Match</h4>
                                    <div class="mc-table">
                                        <table>
                                            <tbody>
                                                <tr>
                                                    <td class="left-team">
                                                        <img src="{{ asset('storage/' . $game->team1->image) }}" alt="{{ $game->team1->name }} logo" class="img-thumbnail" style="width: 50px; height: 50px; ">
                                                        <h6>{{ $game->team1->name }}</h6>
                                                    </td>
                                                    <td class="mt-content">
                                                        <h6 class="text"> {{ $game->tournament->createdEvent->getEvent->name }}  {{ $game->tournament->category}} Status:</h6>
                                                        <span class="badge badge-success">Ongoing</span>
                                                        <h4>VS</h4>
                                                        <div class="mc-op">{{ \Carbon\Carbon::parse($game->date)->format('l') }}</b> {{ \Carbon\Carbon::parse($game->date)->format('F j, Y, ','l') }}</div>
                                                    </td>
                                                    <td class="right-team">
                                                        <img src="{{ asset('storage/' . $game->team2->image) }}" alt="{{ $game->team2->name }} logo" class="img-thumbnail" style="width: 50px; height: 50px; ">
                                                        <h6>{{ $game->team2->name }}</h6>
                                                    </td>
                                                </tr>
                                            
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    @endforeach
                    @else
                        <p>There are no ongoing games at the moment.</p>
                    @endif
                </div>        
                <div class="col-lg-6">
                    @if($liveGames->isNotEmpty())
                        @foreach($liveGames as $tournamentId => $games)
                            @foreach($games as $game)
                                @if($game->tournament->division == 'Senior High')
                                <div class="ms-content">
                                    <h4>Senior High Match</h4>
                                    <div class="mc-table">
                                        <table>
                                            <tbody>
                                                <tr>
                                                    <td class="left-team">
                                                        <img src="{{ asset('storage/' . $game->team1->image) }}" alt="{{ $game->team1->name }} logo" class="img-thumbnail" style="width: 50px; height: 50px; ">
                                                        <h6>{{ $game->team1->name }}</h6>
                                                    </td>
                                                    <td class="mt-content">
                                                        <h6 class="text"> {{ $game->tournament->createdEvent->getEvent->name }}  {{ $game->tournament->category}} Status:</h6>
                                                        <span class="badge badge-success">Ongoing</span>
                                                        <h4>VS</h4>
                                                        <div class="mc-op">{{ \Carbon\Carbon::parse($game->date)->format('l') }}</b> {{ \Carbon\Carbon::parse($game->date)->format('F j, Y, ','l') }}</div>
                                                    </td>
                                                    <td class="right-team">
                                                        <img src="{{ asset('storage/' . $game->team2->image) }}" alt="{{ $game->team2->name }} logo" class="img-thumbnail" style="width: 50px; height: 50px; ">
                                                        <h6>{{ $game->team2->name }}</h6>
                                                    </td>
                                                </tr>
                                            
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    @endforeach
                    @else
                        <p>There are no ongoing games at the moment.</p>
                    @endif
                </div>
            </div>
            
        </div>
    </section>
    <!-- Match Section End -->


    <!-- Latest Section Begin -->
    <section  id="schedule" class="latest-section mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    

                    {{-- ///////// --}}
                    {{-- <div class="row">
                        <div class="col-md-12">
                            <div class="news-item left-news">
                                <div class="container">
                                   
                                
                                    @foreach([ 
                                              'Senior High' => ['teams' => $seniorTeams, 'games' => $seniorGames]] as $division => $data)
                                       
                                        <div class="table-responsive mb-4">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Date</th>
                                                        <th>Start Time</th>
                                                        <th>Team 1</th>
                                                        <th>Team 2</th>
                                                        <th>Venue</th>
                                                        <th>Tournament</th>
                                                        <th>Category</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($data['games'] as $game)
                                                        <tr>
                                                            <td><b>{{ \Carbon\Carbon::parse($game->date)->format('l') }}</b> {{ \Carbon\Carbon::parse($game->date)->format('F j, Y, ','l') }}</td>
                                                            <td>{{ $game->start_time ? Carbon::parse($game->start_time)->format(' g:i a') : "TBA" }}</td>
                                                            <td>
                                                                <img src="{{ asset('storage/' . $game->team1->image) }}" alt="{{ $game->team1->name }} logo" class="img-thumbnail" style="width: 30px; height: 30px; object-fit: cover;">
                                                                {{ $game->team1->name }}
                                                            </td>
                                                            <td>
                                                                <img src="{{ asset('storage/' . $game->team2->image) }}" alt="{{ $game->team2->name }} logo" class="img-thumbnail" style="width: 30px; height: 30px; object-fit: cover;">
                                                                {{ $game->team2->name }}
                                                            </td>
                                                            <td>{{ $game->venue->name ?? "TBA" }}</td>
                                                            <td>{{ $game->tournament->createdEvent->getEvent->name }}</td>
                                                            <td>{{ $game->tournament->category }}</td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="5" class="text-center">No upcoming games scheduled.</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                       
                    </div> --}}

<div class="row">
    <div class="col-lg-12">
        <div class="card games-table-card">
            <div class="card-header bg-light">
                <div class="row align-items-center">
                    <div class="col">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-calendar-event text-success me-2"></i>
                            Senior High Game Schedules
                        </h5>
                        <p class="text-muted mb-0 small">View and filter upcoming senior high games</p>
                    </div>
                    
                </div>
            </div>

            <div class="card-body">
                <!-- Filter Section -->
                <div class="filter-section mb-4 mt-2">
                    <div class="row g-3">
                        <!-- Search Filter -->
                        <div class="col-md-4">
                            <label class="form-label fw-bold">
                                <i class="bi bi-search me-1"></i>Search
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input type="text" class="form-control" id="searchInput" 
                                       placeholder="Search teams, venues, tournaments...">
                                <button class="btn btn-outline-secondary" type="button" id="clearSearch">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Date Range Filter -->
                        <div class="col-md-4">
                            <label class="form-label fw-bold">
                                <i class="bi bi-calendar-range me-1"></i>Date Range
                            </label>
                            <div class="input-group">
                                <input type="date" class="form-control" id="startDate" title="Start Date">
                                <span class="input-group-text">to</span>
                                <input type="date" class="form-control" id="endDate" title="End Date">
                            </div>
                        </div>

                        <!-- Tournament Filter -->
                        <div class="col-md-4">
                            <label class="form-label fw-bold">
                                <i class="bi bi-trophy me-1"></i>Tournament
                            </label>
                            <select class="form-select" id="tournamentFilter">
                                <option value="">All Tournaments</option>
                                @php
                                    $tournaments = collect();
                                    foreach($seniorGames as $game) {
                                        $tournaments->push($game->tournament->createdEvent->getEvent->name);
                                    }
                                    $tournaments = $tournaments->unique()->sort();
                                @endphp
                                @foreach($tournaments as $tournament)
                                    <option value="{{ $tournament }}">{{ $tournament }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Category Filter -->
                        <div class="col-md-3">
                            <label class="form-label fw-bold">
                                <i class="bi bi-tags me-1"></i>Category
                            </label>
                            <select class="form-select" id="categoryFilter">
                                <option value="">All Categories</option>
                                @php
                                    $categories = collect();
                                    foreach($seniorGames as $game) {
                                        $categories->push($game->tournament->category);
                                    }
                                    $categories = $categories->unique()->sort();
                                @endphp
                                @foreach($categories as $category)
                                    <option value="{{ $category }}">{{ $category }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Venue Filter -->
                        <div class="col-md-3">
                            <label class="form-label fw-bold">
                                <i class="bi bi-geo-alt me-1"></i>Venue
                            </label>
                            <select class="form-select" id="venueFilter">
                                <option value="">All Venues</option>
                                @php
                                    $venues = collect();
                                    foreach($seniorGames as $game) {
                                        if($game->venue) {
                                            $venues->push($game->venue->name);
                                        }
                                    }
                                    $venues = $venues->unique()->sort();
                                @endphp
                                @foreach($venues as $venue)
                                    <option value="{{ $venue }}">{{ $venue }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Time Filter -->
                        <div class="col-md-3">
                            <label class="form-label fw-bold">
                                <i class="bi bi-clock me-1"></i>Time Period
                            </label>
                            <select class="form-select" id="timeFilter">
                                <option value="">All Times</option>
                                <option value="morning">Morning (6AM - 12PM)</option>
                                <option value="afternoon">Afternoon (12PM - 6PM)</option>
                                <option value="evening">Evening (6PM - 12AM)</option>
                                <option value="tba">TBA</option>
                            </select>
                        </div>

                        <!-- Quick Filters -->
                        <div class="col-md-3">
                            <label class="form-label fw-bold">
                                <i class="bi bi-lightning me-1"></i>Quick Filters
                            </label>
                            <div class="btn-group w-100" role="group">
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="filterByDate('today')">
                                    Today
                                </button>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="filterByDate('week')">
                                    This Week
                                </button>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="filterByDate('month')">
                                    This Month
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Filter Actions -->
                    <div class="row mt-3">
                        <div class="col">
                            <div class="d-flex gap-2 flex-wrap">
                                <button class="btn btn-primary btn-sm" onclick="applyFilters()">
                                    <i class="bi bi-funnel me-1"></i>Apply Filters
                                </button>
                                <button class="btn btn-outline-secondary btn-sm" onclick="clearAllFilters()">
                                    <i class="bi bi-arrow-clockwise me-1"></i>Clear All
                                </button>
                                <div class="ms-auto">
                                    <small class="text-muted">
                                        Showing <span id="showingCount">0</span> of <span id="totalCount">0</span> games
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Games Table -->
                @foreach([ 
                    'Senior High' => ['teams' => $seniorTeams, 'games' => $seniorGames]
                ] as $division => $data)
                    
                    <div class="division-section mb-4">
                        <div class="division-header mb-3">
                            <h6 class="division-title">
                                <i class="bi bi-people-fill me-2"></i>{{ $division }} Division
                                <span class="badge bg-primary ms-2 division-count">
                                    <span class="games-count">{{ count($data['games']) }}</span> games
                                </span>
                            </h6>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover games-table">
                                <thead class="table-light">
                                    <tr>
                                        <th class="sortable" data-sort="date">
                                            <i class="bi bi-calendar me-1"></i>Date
                                            <i class="bi bi-chevron-expand sort-icon"></i>
                                        </th>
                                        <th class="sortable" data-sort="time">
                                            <i class="bi bi-clock me-1"></i>Start Time
                                            <i class="bi bi-chevron-expand sort-icon"></i>
                                        </th>
                                        <th>
                                            <i class="bi bi-people me-1"></i>Team 1
                                        </th>
                                        <th>
                                            <i class="bi bi-people me-1"></i>Team 2
                                        </th>
                                        <th class="sortable" data-sort="venue">
                                            <i class="bi bi-geo-alt me-1"></i>Venue
                                            <i class="bi bi-chevron-expand sort-icon"></i>
                                        </th>
                                        <th class="sortable" data-sort="tournament">
                                            <i class="bi bi-trophy me-1"></i>Tournament
                                            <i class="bi bi-chevron-expand sort-icon"></i>
                                        </th>
                                        <th class="sortable" data-sort="category">
                                            <i class="bi bi-tags me-1"></i>Category
                                            <i class="bi bi-chevron-expand sort-icon"></i>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="games-tbody">
                                    @forelse($data['games'] as $index => $game)
                                        <tr class="game-row fade-in" 
                                            style="animation-delay: {{ $index * 0.05 }}s"
                                            data-date="{{ $game->date }}"
                                            data-time="{{ $game->start_time }}"
                                            data-team1="{{ strtolower($game->team1->name) }}"
                                            data-team2="{{ strtolower($game->team2->name) }}"
                                            data-venue="{{ strtolower($game->venue->name ?? 'tba') }}"
                                            data-tournament="{{ strtolower($game->tournament->createdEvent->getEvent->name) }}"
                                            data-category="{{ strtolower($game->tournament->category) }}">
                                            
                                            <td>
                                                <div class="date-display">
                                                    <div class="date-main">
                                                        <strong>{{ \Carbon\Carbon::parse($game->date)->format('l') }}</strong>
                                                    </div>
                                                    <div class="date-sub text-muted">
                                                        {{ \Carbon\Carbon::parse($game->date)->format('M j, Y') }}
                                                    </div>
                                                </div>
                                            </td>
                                            
                                            <td>
                                                <div class="time-display">
                                                    @if($game->start_time)
                                                        <span class="badge bg-info time-badge">
                                                            <i class="bi bi-clock me-1"></i>
                                                            {{ Carbon::parse($game->start_time)->format('g:i A') }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary time-badge">
                                                            <i class="bi bi-question-circle me-1"></i>TBA
                                                        </span>
                                                    @endif
                                                </div>
                                            </td>
                                            
                                            <td>
                                                <div class="team-display">
                                                    <div class="d-flex align-items-center">
                                                        <img src="{{ asset('storage/' . $game->team1->image) }}" 
                                                             alt="{{ $game->team1->name }} logo" 
                                                             class="team-logo me-2">
                                                        <span class="team-name">{{ $game->team1->name }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            
                                            <td>
                                                <div class="team-display">
                                                    <div class="d-flex align-items-center">
                                                        <img src="{{ asset('storage/' . $game->team2->image) }}" 
                                                             alt="{{ $game->team2->name }} logo" 
                                                             class="team-logo me-2">
                                                        <span class="team-name">{{ $game->team2->name }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            
                                            <td>
                                                <div class="venue-display">
                                                    @if($game->venue)
                                                        <span class="badge bg-success venue-badge">
                                                            <i class="bi bi-geo-alt me-1"></i>
                                                            {{ $game->venue->name }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary venue-badge">
                                                            <i class="bi bi-question-circle me-1"></i>TBA
                                                        </span>
                                                    @endif
                                                </div>
                                            </td>
                                            
                                            <td>
                                                <div class="tournament-display">
                                                    <div class="tournament-name">
                                                        {{ $game->tournament->createdEvent->getEvent->name }}
                                                    </div>
                                                </div>
                                            </td>
                                            
                                            <td>
                                                <div class="category-display">
                                                    <span class="badge bg-primary category-badge">
                                                        {{ $game->tournament->category }}
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr class="no-games-row">
                                            <td colspan="7" class="text-center py-5">
                                                <div class="no-games-message">
                                                    <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
                                                    <h5 class="text-muted mt-3">No games scheduled</h5>
                                                    <p class="text-muted">No games found for {{ $division }} division.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach

                <!-- No Results Message -->
                <div id="noResults" class="text-center py-5" style="display: none;">
                    <div class="no-results-icon mb-3">
                        <i class="bi bi-search text-muted" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="text-muted">No games found</h5>
                    <p class="text-muted">Try adjusting your search or filter criteria</p>
                    <button class="btn btn-outline-primary btn-sm" onclick="clearAllFilters()">
                        <i class="bi bi-arrow-clockwise me-1"></i>Clear All Filters
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Card Styling */
.games-table-card {
    border: none;
    box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
    border-radius: 12px;
    overflow: hidden;
}

.card-header {
    border-bottom: 1px solid #e9ecef;
    padding: 1.5rem;
}

/* Filter Section */
.filter-section {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 10px;
    border: 1px solid #e9ecef;
}

.filter-section .form-label {
    color: #495057;
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
}

.filter-section .form-control,
.filter-section .form-select {
    border-radius: 6px;
    border: 1px solid #ced4da;
    transition: all 0.2s ease;
}

.filter-section .form-control:focus,
.filter-section .form-select:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.1);
}

.filter-section .input-group-text {
    background: #e9ecef;
    border-color: #ced4da;
}

/* Division Section */
.division-section {
    border: 1px solid #e9ecef;
    border-radius: 10px;
    overflow: hidden;
}

.division-header {
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: white;
    padding: 1rem 1.5rem;
    margin: 0;
}

.division-title {
    margin: 0;
    font-weight: 600;
    font-size: 1.1rem;
}

.division-count {
    background: rgba(255, 255, 255, 0.2) !important;
    border: 1px solid rgba(255, 255, 255, 0.3);
}

/* Table Styling */
.games-table {
    margin-bottom: 0;
}

.games-table thead th {
    border-bottom: 2px solid #dee2e6;
    font-weight: 600;
    color: #495057;
    padding: 1rem 0.75rem;
    vertical-align: middle;
    background: #f8f9fa;
}

.games-table tbody td {
    padding: 1rem 0.75rem;
    vertical-align: middle;
    border-bottom: 1px solid #f1f3f4;
}

.games-table tbody tr:hover {
    background-color: #f8f9fa;
    transform: scale(1.01);
    transition: all 0.2s ease;
}

/* Team Display */
.team-logo {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #e9ecef;
}

.team-name {
    font-weight: 500;
    color: #2c3e50;
}

/* Date Display */
.date-display .date-main {
    font-weight: 600;
    color: #2c3e50;
}

.date-display .date-sub {
    font-size: 0.85rem;
}

/* Badge Styling */
.time-badge,
.venue-badge,
.category-badge {
    font-size: 0.8rem;
    padding: 0.4rem 0.8rem;
    border-radius: 15px;
    font-weight: 500;
}

/* Tournament Display */
.tournament-name {
    font-weight: 500;
    color: #495057;
}

/* Sortable Headers */
.sortable {
    cursor: pointer;
    user-select: none;
    position: relative;
    transition: all 0.2s ease;
}

.sortable:hover {
    background-color: #e9ecef;
    color: #0d6efd;
}

.sort-icon {
    font-size: 0.8rem;
    opacity: 0.5;
    transition: all 0.2s ease;
}

.sortable:hover .sort-icon {
    opacity: 1;
}

.sortable.asc .sort-icon::before {
    content: "\F282"; /* bi-chevron-up */
}

.sortable.desc .sort-icon::before {
    content: "\F286"; /* bi-chevron-down */
}

/* Animations */
.fade-in {
    animation: fadeInUp 0.5s ease forwards;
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

/* No Results */
.no-results-icon {
    opacity: 0.5;
}

.no-games-message {
    padding: 2rem;
}

/* Responsive */
@media (max-width: 768px) {
    .filter-section .row > div {
        margin-bottom: 1rem;
    }

    .games-table {
        font-size: 0.9rem;
    }

    .team-logo {
        width: 30px;
        height: 30px;
    }

    .badge {
        font-size: 0.75rem;
        padding: 0.3rem 0.6rem;
    }

    .division-header {
        padding: 0.75rem 1rem;
    }

    .games-table thead th,
    .games-table tbody td {
        padding: 0.75rem 0.5rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize
    updateCounts();
    
    // Filter elements
    const searchInput = document.getElementById('searchInput');
    const clearSearch = document.getElementById('clearSearch');
    const startDate = document.getElementById('startDate');
    const endDate = document.getElementById('endDate');
    const tournamentFilter = document.getElementById('tournamentFilter');
    const categoryFilter = document.getElementById('categoryFilter');
    const venueFilter = document.getElementById('venueFilter');
    const timeFilter = document.getElementById('timeFilter');

    // Event listeners
    clearSearch.addEventListener('click', function() {
        searchInput.value = '';
        applyFilters();
    });

    // Auto-apply filters on change
    [searchInput, startDate, endDate, tournamentFilter, categoryFilter, venueFilter, timeFilter].forEach(element => {
        element.addEventListener('change', applyFilters);
        if (element === searchInput) {
            element.addEventListener('input', debounce(applyFilters, 300));
        }
    });

    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});

// Debounce function
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Apply filters function
function applyFilters() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const startDateValue = document.getElementById('startDate').value;
    const endDateValue = document.getElementById('endDate').value;
    const tournamentValue = document.getElementById('tournamentFilter').value.toLowerCase();
    const categoryValue = document.getElementById('categoryFilter').value.toLowerCase();
    const venueValue = document.getElementById('venueFilter').value.toLowerCase();
    const timeValue = document.getElementById('timeFilter').value;

    const gameRows = document.querySelectorAll('.game-row');
    let visibleCount = 0;

    gameRows.forEach(row => {
        let show = true;

        // Search filter
        if (searchTerm) {
            const team1 = row.dataset.team1;
            const team2 = row.dataset.team2;
            const venue = row.dataset.venue;
            const tournament = row.dataset.tournament;
            
            if (!team1.includes(searchTerm) && 
                !team2.includes(searchTerm) && 
                !venue.includes(searchTerm) && 
                !tournament.includes(searchTerm)) {
                show = false;
            }
        }

        // Date range filter
        if (startDateValue && endDateValue) {
            const gameDate = new Date(row.dataset.date);
            const startDate = new Date(startDateValue);
            const endDate = new Date(endDateValue);
            
            if (gameDate < startDate || gameDate > endDate) {
                show = false;
            }
        }

        // Tournament filter
        if (tournamentValue && !row.dataset.tournament.includes(tournamentValue)) {
            show = false;
        }

        // Category filter
        if (categoryValue && !row.dataset.category.includes(categoryValue)) {
            show = false;
        }

        // Venue filter
        if (venueValue && !row.dataset.venue.includes(venueValue)) {
            show = false;
        }

        // Time filter
        if (timeValue) {
            const gameTime = row.dataset.time;
            let timeMatch = false;

            if (timeValue === 'tba' && !gameTime) {
                timeMatch = true;
            } else if (gameTime) {
                const hour = new Date('2000-01-01 ' + gameTime).getHours();
                
                switch (timeValue) {
                    case 'morning':
                        timeMatch = hour >= 6 && hour < 12;
                        break;
                    case 'afternoon':
                        timeMatch = hour >= 12 && hour < 18;
                        break;
                    case 'evening':
                        timeMatch = hour >= 18 || hour < 6;
                        break;
                }
            }

            if (!timeMatch) {
                show = false;
            }
        }

        row.style.display = show ? '' : 'none';
        if (show) visibleCount++;
    });

    // Update counts
    document.getElementById('showingCount').textContent = visibleCount;
    
    // Update division counts
    document.querySelectorAll('.division-section').forEach(section => {
        const visibleGames = section.querySelectorAll('.game-row:not([style*="display: none"])').length;
        const countElement = section.querySelector('.games-count');
        if (countElement) {
            countElement.textContent = visibleGames;
        }
    });

    // Show/hide no results
    const noResults = document.getElementById('noResults');
    const allSections = document.querySelectorAll('.division-section');
    
    if (visibleCount === 0) {
        noResults.style.display = 'block';
        allSections.forEach(section => section.style.display = 'none');
    } else {
        noResults.style.display = 'none';
        allSections.forEach(section => section.style.display = 'block');
    }
}

// Update counts
function updateCounts() {
    const totalGames = document.querySelectorAll('.game-row').length;
    document.getElementById('totalCount').textContent = totalGames;
    document.getElementById('showingCount').textContent = totalGames;
}

// Clear all filters
function clearAllFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('startDate').value = '';
    document.getElementById('endDate').value = '';
    document.getElementById('tournamentFilter').value = '';
    document.getElementById('categoryFilter').value = '';
    document.getElementById('venueFilter').value = '';
    document.getElementById('timeFilter').value = '';
    
    applyFilters();
}

// Quick date filters
function filterByDate(period) {
    const today = new Date();
    let startDate, endDate;

    switch (period) {
        case 'today':
            startDate = endDate = today.toISOString().split('T')[0];
            break;
        case 'week':
            startDate = today.toISOString().split('T')[0];
            endDate = new Date(today.getTime() + 7 * 24 * 60 * 60 * 1000).toISOString().split('T')[0];
            break;
        case 'month':
            startDate = today.toISOString().split('T')[0];
            endDate = new Date(today.getFullYear(), today.getMonth() + 1, 0).toISOString().split('T')[0];
            break;
    }

    document.getElementById('startDate').value = startDate;
    document.getElementById('endDate').value = endDate;
    applyFilters();
}

// Sort functionality
function sortTable(column, table) {
    // Add sorting logic here if needed
}


</script>
                    {{-- ///////////// --}}
                </div>
                <div class="col-lg-4">
                    <div class="section-title">
                        <h3>SH Team <span>Ranking</span></h3>
                    </div>
                    <div class="points-table">
                        @foreach(['Senior High'] as $division)
                            <table>
                                <thead>
                                    <tr>
                                        <th class="th-o">Rank</th>
                                        <th>Team</th>
                                        <th class="th-o">W</th>
                                        <th class="th-o">L</th>
                                        <th class="th-o">PTS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($rankings[$division] ?? [] as $index => $team)
                                        <tr>
                                            <td>Rank {{ $index + 1 }}</td>
                                            <td class="team-name">
                                                <img src="{{ asset('storage/' . $team->image) }}" alt="Team Image">
                                                <span>{{ $team->name }}</span>
                                            </td>
                                            <td>{{ $team->total_wins }}</td>
                                            <td>{{ $team->total_losses }}</td>
                                            <td>{{ number_format($team->total_points, 0, '.', ',') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Latest Section End -->

     <!-- Latest Section Begin -->
     <section class="latest-section mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    {{-- <div class="row">
                        <div class="col-md-12">
                            <div class="news-item left-news">
                                <div class="container">

                                    {{-- @foreach(['Junior High' => ['teams' => $juniorTeams, 'games' => $juniorGames]] as $division => $data)
                                        
                                        <div class="table-responsive mb-4">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Date</th>
                                                        <th>Start Time</th>
                                                        <th>Team 1</th>
                                                        <th>Team 2</th>
                                                        <th>Venue</th>
                                                        <th>Tournament</th>
                                                        <th>Category</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($data['games'] as $game)
                                                        <tr>
                                                            <td><b>{{ \Carbon\Carbon::parse($game->date)->format('l') }}</b> {{ \Carbon\Carbon::parse($game->date)->format('F j, Y, ','l') }}</td>
                                                            <td>{{ $game->start_time ? Carbon::parse($game->start_time)->format(' g:i a') : "TBA" }}</td>
                                                            <td>
                                                                <img src="{{ asset('storage/' . $game->team1->image) }}" alt="{{ $game->team1->name }} logo" class="img-thumbnail" style="width: 30px; height: 30px; object-fit: cover;">
                                                                {{ $game->team1->name }}
                                                            </td>
                                                            <td>
                                                                <img src="{{ asset('storage/' . $game->team2->image) }}" alt="{{ $game->team2->name }} logo" class="img-thumbnail" style="width: 30px; height: 30px; object-fit: cover;">
                                                                {{ $game->team2->name }}
                                                            </td>
                                                            <td>{{ $game->venue->name ?? "TBA" }}</td>
                                                            <td>{{ $game->tournament->createdEvent->getEvent->name }}</td>
                                                            <td>{{ $game->tournament->category }}</td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="5" class="text-center">No upcoming games scheduled.</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    @endforeach --}}
                                    

<div class="row">
    <div class="col-lg-12">
        <div class="card games-table-card">
            <!-- Card Header -->
            <div class="card-header bg-light">
                <div class="row align-items-center">
                    <div class="col">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-calendar-event text-success me-2"></i>
                            Junior High Game Schedules
                        </h5>
                        <p class="text-muted mb-0 small">View and filter upcoming junior high games</p>
                    </div>
                    
                </div>
            </div>

            <div class="card-body">
                <!-- Filter Section -->
                <div class="filter-section mb-4">
                    <div class="row g-3">
                        <!-- Search Filter -->
                        <div class="col-md-4">
                            <label class="form-label fw-bold">
                                <i class="bi bi-search me-1"></i>Search
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input type="text" class="form-control" id="searchInput" 
                                       placeholder="Search teams, venues, tournaments...">
                                <button class="btn btn-outline-secondary" type="button" id="clearSearch">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Date Range Filter -->
                        <div class="col-md-4">
                            <label class="form-label fw-bold">
                                <i class="bi bi-calendar-range me-1"></i>Date Range
                            </label>
                            <div class="input-group">
                                <input type="date" class="form-control" id="startDate" title="Start Date">
                                <span class="input-group-text">to</span>
                                <input type="date" class="form-control" id="endDate" title="End Date">
                            </div>
                        </div>

                        <!-- Tournament Filter -->
                        <div class="col-md-4">
                            <label class="form-label fw-bold">
                                <i class="bi bi-trophy me-1"></i>Tournament
                            </label>
                            <select class="form-select" id="tournamentFilter">
                                <option value="">All Tournaments</option>
                                @php
                                    $tournaments = collect();
                                    foreach($juniorGames as $game) {
                                        $tournaments->push($game->tournament->createdEvent->getEvent->name);
                                    }
                                    $tournaments = $tournaments->unique()->sort();
                                @endphp
                                @foreach($tournaments as $tournament)
                                    <option value="{{ $tournament }}">{{ $tournament }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Category Filter -->
                        <div class="col-md-3">
                            <label class="form-label fw-bold">
                                <i class="bi bi-tags me-1"></i>Category
                            </label>
                            <select class="form-select" id="categoryFilter">
                                <option value="">All Categories</option>
                                @php
                                    $categories = collect();
                                    foreach($juniorGames as $game) {
                                        $categories->push($game->tournament->category);
                                    }
                                    $categories = $categories->unique()->sort();
                                @endphp
                                @foreach($categories as $category)
                                    <option value="{{ $category }}">{{ $category }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Venue Filter -->
                        <div class="col-md-3">
                            <label class="form-label fw-bold">
                                <i class="bi bi-geo-alt me-1"></i>Venue
                            </label>
                            <select class="form-select" id="venueFilter">
                                <option value="">All Venues</option>
                                @php
                                    $venues = collect();
                                    foreach($juniorGames as $game) {
                                        if($game->venue) {
                                            $venues->push($game->venue->name);
                                        }
                                    }
                                    $venues = $venues->unique()->sort();
                                @endphp
                                @foreach($venues as $venue)
                                    <option value="{{ $venue }}">{{ $venue }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Time Filter -->
                        <div class="col-md-3">
                            <label class="form-label fw-bold">
                                <i class="bi bi-clock me-1"></i>Time Period
                            </label>
                            <select class="form-select" id="timeFilter">
                                <option value="">All Times</option>
                                <option value="morning">Morning (6AM - 12PM)</option>
                                <option value="afternoon">Afternoon (12PM - 6PM)</option>
                                <option value="evening">Evening (6PM - 12AM)</option>
                                <option value="tba">TBA</option>
                            </select>
                        </div>

                        <!-- Quick Filters -->
                        <div class="col-md-3">
                            <label class="form-label fw-bold">
                                <i class="bi bi-lightning me-1"></i>Quick Filters
                            </label>
                            <div class="btn-group w-100" role="group">
                                <button type="button" class="btn btn-outline-success btn-sm" onclick="filterByDate('today')">
                                    Today
                                </button>
                                <button type="button" class="btn btn-outline-success btn-sm" onclick="filterByDate('week')">
                                    This Week
                                </button>
                                <button type="button" class="btn btn-outline-success btn-sm" onclick="filterByDate('month')">
                                    This Month
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Filter Actions -->
                    <div class="row mt-3">
                        <div class="col">
                            <div class="d-flex gap-2 flex-wrap">
                                <button class="btn btn-success btn-sm" onclick="applyFilters()">
                                    <i class="bi bi-funnel me-1"></i>Apply Filters
                                </button>
                                <button class="btn btn-outline-secondary btn-sm" onclick="clearAllFilters()">
                                    <i class="bi bi-arrow-clockwise me-1"></i>Clear All
                                </button>
                                <div class="ms-auto">
                                    <small class="text-muted">
                                        Showing <span id="showingCount">0</span> of <span id="totalCount">0</span> games
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Games Table -->
                @foreach(['Junior High' => ['teams' => $juniorTeams, 'games' => $juniorGames]] as $division => $data)
                    
                    <div class="division-section mb-4">
                        <div class="division-header mb-3">
                            <h6 class="division-title">
                                <i class="bi bi-people-fill me-2"></i>{{ $division }} Division
                                <span class="badge bg-light text-success ms-2 division-count">
                                    <span class="games-count">{{ count($data['games']) }}</span> games
                                </span>
                            </h6>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover games-table">
                                <thead class="table-light">
                                    <tr>
                                        <th class="sortable" data-sort="date">
                                            <i class="bi bi-calendar me-1"></i>Date
                                            <i class="bi bi-chevron-expand sort-icon"></i>
                                        </th>
                                        <th class="sortable" data-sort="time">
                                            <i class="bi bi-clock me-1"></i>Start Time
                                            <i class="bi bi-chevron-expand sort-icon"></i>
                                        </th>
                                        <th>
                                            <i class="bi bi-people me-1"></i>Team 1
                                        </th>
                                        <th>
                                            <i class="bi bi-people me-1"></i>Team 2
                                        </th>
                                        <th class="sortable" data-sort="venue">
                                            <i class="bi bi-geo-alt me-1"></i>Venue
                                            <i class="bi bi-chevron-expand sort-icon"></i>
                                        </th>
                                        <th class="sortable" data-sort="tournament">
                                            <i class="bi bi-trophy me-1"></i>Tournament
                                            <i class="bi bi-chevron-expand sort-icon"></i>
                                        </th>
                                        <th class="sortable" data-sort="category">
                                            <i class="bi bi-tags me-1"></i>Category
                                            <i class="bi bi-chevron-expand sort-icon"></i>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="games-tbody">
                                    @forelse($data['games'] as $index => $game)
                                        <tr class="game-row fade-in" 
                                            style="animation-delay: {{ $index * 0.05 }}s"
                                            data-date="{{ $game->date }}"
                                            data-time="{{ $game->start_time }}"
                                            data-team1="{{ strtolower($game->team1->name) }}"
                                            data-team2="{{ strtolower($game->team2->name) }}"
                                            data-venue="{{ strtolower($game->venue->name ?? 'tba') }}"
                                            data-tournament="{{ strtolower($game->tournament->createdEvent->getEvent->name) }}"
                                            data-category="{{ strtolower($game->tournament->category) }}">
                                            
                                            <td>
                                                <div class="date-display">
                                                    <div class="date-main">
                                                        <strong>{{ \Carbon\Carbon::parse($game->date)->format('l') }}</strong>
                                                    </div>
                                                    <div class="date-sub text-muted">
                                                        {{ \Carbon\Carbon::parse($game->date)->format('M j, Y') }}
                                                    </div>
                                                </div>
                                            </td>
                                            
                                            <td>
                                                <div class="time-display">
                                                    @if($game->start_time)
                                                        <span class="badge bg-info time-badge">
                                                            <i class="bi bi-clock me-1"></i>
                                                            {{ Carbon::parse($game->start_time)->format('g:i A') }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary time-badge">
                                                            <i class="bi bi-question-circle me-1"></i>TBA
                                                        </span>
                                                    @endif
                                                </div>
                                            </td>
                                            
                                            <td>
                                                <div class="team-display">
                                                    <div class="d-flex align-items-center">
                                                        <img src="{{ asset('storage/' . $game->team1->image) }}" 
                                                             alt="{{ $game->team1->name }} logo" 
                                                             class="team-logo me-2">
                                                        <span class="team-name">{{ $game->team1->name }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            
                                            <td>
                                                <div class="team-display">
                                                    <div class="d-flex align-items-center">
                                                        <img src="{{ asset('storage/' . $game->team2->image) }}" 
                                                             alt="{{ $game->team2->name }} logo" 
                                                             class="team-logo me-2">
                                                        <span class="team-name">{{ $game->team2->name }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            
                                            <td>
                                                <div class="venue-display">
                                                    @if($game->venue)
                                                        <span class="badge bg-success venue-badge">
                                                            <i class="bi bi-geo-alt me-1"></i>
                                                            {{ $game->venue->name }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary venue-badge">
                                                            <i class="bi bi-question-circle me-1"></i>TBA
                                                        </span>
                                                    @endif
                                                </div>
                                            </td>
                                            
                                            <td>
                                                <div class="tournament-display">
                                                    <div class="tournament-name">
                                                        {{ $game->tournament->createdEvent->getEvent->name }}
                                                    </div>
                                                </div>
                                            </td>
                                            
                                            <td>
                                                <div class="category-display">
                                                    <span class="badge bg-warning category-badge">
                                                        {{ $game->tournament->category }}
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr class="no-games-row">
                                            <td colspan="7" class="text-center py-5">
                                                <div class="no-games-message">
                                                    <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
                                                    <h5 class="text-muted mt-3">No games scheduled</h5>
                                                    <p class="text-muted">No games found for {{ $division }} division.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach

                <!-- No Results Message -->
                <div id="noResults" class="text-center py-5" style="display: none;">
                    <div class="no-results-icon mb-3">
                        <i class="bi bi-search text-muted" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="text-muted">No games found</h5>
                    <p class="text-muted">Try adjusting your search or filter criteria</p>
                    <button class="btn btn-outline-success btn-sm" onclick="clearAllFilters()">
                        <i class="bi bi-arrow-clockwise me-1"></i>Clear All Filters
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Card Styling */
.games-table-card {
    border: none;
    box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
    border-radius: 12px;
    overflow: hidden;
}

.card-header {
    border-bottom: 1px solid #e9ecef;
    padding: 1.5rem;
}

/* Filter Section */
.filter-section {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 10px;
    border: 1px solid #e9ecef;
}

.filter-section .form-label {
    color: #495057;
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
}

.filter-section .form-control,
.filter-section .form-select {
    border-radius: 6px;
    border: 1px solid #ced4da;
    transition: all 0.2s ease;
}

.filter-section .form-control:focus,
.filter-section .form-select:focus {
    border-color: #28a745;
    box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.1);
}

.filter-section .input-group-text {
    background: #e9ecef;
    border-color: #ced4da;
}

/* Division Section - Junior High Theme */
.division-section {
    border: 1px solid #e9ecef;
    border-radius: 10px;
    overflow: hidden;
}

.division-header {

    color: white;
    padding: 1rem 1.5rem;
    margin: 0;
}

.division-title {
    margin: 0;
    font-weight: 600;
    font-size: 1.1rem;
}

.division-count {
    background: rgba(255, 255, 255, 0.9) !important;
    color: #28a745 !important;
    border: 1px solid rgba(255, 255, 255, 0.3);
}

/* Table Styling */
.games-table {
    margin-bottom: 0;
}

.games-table thead th {
    border-bottom: 2px solid #dee2e6;
    font-weight: 600;
    color: #495057;
    padding: 1rem 0.75rem;
    vertical-align: middle;
    background: #f8f9fa;
}

.games-table tbody td {
    padding: 1rem 0.75rem;
    vertical-align: middle;
    border-bottom: 1px solid #f1f3f4;
}

.games-table tbody tr:hover {
    background-color: #f8f9fa;
    transform: scale(1.01);
    transition: all 0.2s ease;
}

/* Team Display */
.team-logo {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #e9ecef;
}

.team-name {
    font-weight: 500;
    color: #2c3e50;
}

/* Date Display */
.date-display .date-main {
    font-weight: 600;
    color: #2c3e50;
}

.date-display .date-sub {
    font-size: 0.85rem;
}

/* Badge Styling - Junior High Colors */
.time-badge {
    font-size: 0.8rem;
    padding: 0.4rem 0.8rem;
    border-radius: 15px;
    font-weight: 500;
}

.venue-badge {
    font-size: 0.8rem;
    padding: 0.4rem 0.8rem;
    border-radius: 15px;
    font-weight: 500;
}

.category-badge {
    font-size: 0.8rem;
    padding: 0.4rem 0.8rem;
    border-radius: 15px;
    font-weight: 500;
    background-color: #ffc107 !important;
    color: #212529;
}

/* Tournament Display */
.tournament-name {
    font-weight: 500;
    color: #495057;
}

/* Sortable Headers */
.sortable {
    cursor: pointer;
    user-select: none;
    position: relative;
    transition: all 0.2s ease;
}

.sortable:hover {
    background-color: #e9ecef;
    color: #28a745;
}

.sort-icon {
    font-size: 0.8rem;
    opacity: 0.5;
    transition: all 0.2s ease;
}

.sortable:hover .sort-icon {
    opacity: 1;
}

.sortable.asc .sort-icon::before {
    content: "\F282"; /* bi-chevron-up */
}

.sortable.desc .sort-icon::before {
    content: "\F286"; /* bi-chevron-down */
}

/* Animations */
.fade-in {
    animation: fadeInUp 0.5s ease forwards;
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

/* No Results */
.no-results-icon {
    opacity: 0.5;
}

.no-games-message {
    padding: 2rem;
}

/* Junior High Specific Styling */
.btn-success {
    background-color: #28a745;
    border-color: #28a745;
}

.btn-success:hover {
    background-color: #218838;
    border-color: #1e7e34;
}

.btn-outline-success {
    color: #28a745;
    border-color: #28a745;
}

.btn-outline-success:hover {
    background-color: #28a745;
    border-color: #28a745;
}

/* Responsive */
@media (max-width: 768px) {
    .filter-section .row > div {
        margin-bottom: 1rem;
    }

    .games-table {
        font-size: 0.9rem;
    }

    .team-logo {
        width: 30px;
        height: 30px;
    }

    .badge {
        font-size: 0.75rem;
        padding: 0.3rem 0.6rem;
    }

    .division-header {
        padding: 0.75rem 1rem;
    }

    .games-table thead th,
    .games-table tbody td {
        padding: 0.75rem 0.5rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize
    updateCounts();

    // Filter elements
    const searchInput = document.getElementById('searchInput');
    const clearSearch = document.getElementById('clearSearch');
    const startDate = document.getElementById('startDate');
    const endDate = document.getElementById('endDate');
    const tournamentFilter = document.getElementById('tournamentFilter');
    const categoryFilter = document.getElementById('categoryFilter');
    const venueFilter = document.getElementById('venueFilter');
    const timeFilter = document.getElementById('timeFilter');

    // Event listeners
    clearSearch.addEventListener('click', function() {
        searchInput.value = '';
        applyFilters();
    });

    // Auto-apply filters on change
    [searchInput, startDate, endDate, tournamentFilter, categoryFilter, venueFilter, timeFilter].forEach(element => {
        element.addEventListener('change', applyFilters);
        if (element === searchInput) {
            element.addEventListener('input', debounce(applyFilters, 300));
        }
    });
});

// Debounce function
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Apply filters function
function applyFilters() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const startDateValue = document.getElementById('startDate').value;
    const endDateValue = document.getElementById('endDate').value;
    const tournamentValue = document.getElementById('tournamentFilter').value.toLowerCase();
    const categoryValue = document.getElementById('categoryFilter').value.toLowerCase();
    const venueValue = document.getElementById('venueFilter').value.toLowerCase();
    const timeValue = document.getElementById('timeFilter').value;

    const gameRows = document.querySelectorAll('.game-row');
    let visibleCount = 0;

    gameRows.forEach(row => {
        let show = true;

        // Search filter
        if (searchTerm) {
            const team1 = row.dataset.team1;
            const team2 = row.dataset.team2;
            const venue = row.dataset.venue;
            const tournament = row.dataset.tournament;
            
            if (!team1.includes(searchTerm) && 
                !team2.includes(searchTerm) && 
                !venue.includes(searchTerm) && 
                !tournament.includes(searchTerm)) {
                show = false;
            }
        }

        // Date range filter
        if (startDateValue && endDateValue) {
            const gameDate = new Date(row.dataset.date);
            const startDate = new Date(startDateValue);
            const endDate = new Date(endDateValue);
            
            if (gameDate < startDate || gameDate > endDate) {
                show = false;
            }
        }

        // Tournament filter
        if (tournamentValue && !row.dataset.tournament.includes(tournamentValue)) {
            show = false;
        }

        // Category filter
        if (categoryValue && !row.dataset.category.includes(categoryValue)) {
            show = false;
        }

        // Venue filter
        if (venueValue && !row.dataset.venue.includes(venueValue)) {
            show = false;
        }

        // Time filter
        if (timeValue) {
            const gameTime = row.dataset.time;
            let timeMatch = false;

            if (timeValue === 'tba' && !gameTime) {
                timeMatch = true;
            } else if (gameTime) {
                const hour = new Date('2000-01-01 ' + gameTime).getHours();
                
                switch (timeValue) {
                    case 'morning':
                        timeMatch = hour >= 6 && hour < 12;
                        break;
                    case 'afternoon':
                        timeMatch = hour >= 12 && hour < 18;
                        break;
                    case 'evening':
                        timeMatch = hour >= 18 || hour < 6;
                        break;
                }
            }

            if (!timeMatch) {
                show = false;
            }
        }

        row.style.display = show ? '' : 'none';
        if (show) visibleCount++;
    });

    // Update counts
    document.getElementById('showingCount').textContent = visibleCount;

    // Update division counts
    document.querySelectorAll('.division-section').forEach(section => {
        const visibleGames = section.querySelectorAll('.game-row:not([style*="display: none"])').length;
        const countElement = section.querySelector('.games-count');
        if (countElement) {
            countElement.textContent = visibleGames;
        }
    });

    // Show/hide no results
    const noResults = document.getElementById('noResults');
    const allSections = document.querySelectorAll('.division-section');

    if (visibleCount === 0) {
        noResults.style.display = 'block';
        allSections.forEach(section => section.style.display = 'none');
    } else {
        noResults.style.display = 'none';
        allSections.forEach(section => section.style.display = 'block');
    }
}

// Update counts
function updateCounts() {
    const totalGames = document.querySelectorAll('.game-row').length;
    document.getElementById('totalCount').textContent = totalGames;
    document.getElementById('showingCount').textContent = totalGames;
}

// Clear all filters
function clearAllFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('startDate').value = '';
    document.getElementById('endDate').value = '';
    document.getElementById('tournamentFilter').value = '';
    document.getElementById('categoryFilter').value = '';
    document.getElementById('venueFilter').value = '';
    document.getElementById('timeFilter').value = '';

    applyFilters();
}

// Quick date filters
function filterByDate(period) {
    const today = new Date();
    let startDate, endDate;

    switch (period) {
        case 'today':
            startDate = endDate = today.toISOString().split('T')[0];
            break;
        case 'week':
            startDate = today.toISOString().split('T')[0];
            endDate = new Date(today.getTime() + 7 * 24 * 60 * 60 * 1000).toISOString().split('T')[0];
            break;
        case 'month':
            startDate = today.toISOString().split('T')[0];
            endDate = new Date(today.getFullYear(), today.getMonth() + 1, 0).toISOString().split('T')[0];
            break;
    }

    document.getElementById('startDate').value = startDate;
    document.getElementById('endDate').value = endDate;
    applyFilters();
}


</script>
                </div>
                <div class="col-lg-4">
                    <div class="section-title">
                        <h3>JH Team <span>Ranking</span></h3>
                    </div>
                    <div class="points-table">
                        @foreach(['Junior High'] as $division)
                        <table>
                            <thead>
                                <tr>
                                    <th class="th-o">Rank</th>
                                    <th>Team</th>
                                    <th class="th-o">W</th>
                                    <th class="th-o">L</th>
                                    <th class="th-o">PTS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rankings[$division] ?? [] as $index => $team)
                                    <tr>
                                        <td>Rank {{ $index + 1 }}</td>
                                        <td class="team-name">
                                            <img src="{{ asset('storage/' . $team->image) }}" alt="Team Image">
                                            <span>{{ $team->name }}</span>
                                        </td>
                                        <td>{{ $team->total_wins }}</td>
                                        <td>{{ $team->total_losses }}</td>
                                        <td>{{ number_format($team->total_points, 0, '.', ',') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Latest Section End -->

    <!-- Latest Section Begin -->
    <section class="latest-section mt-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title latest-title">
                    <h3> <b>About</b> Mindanao Mission Academy</h3>
                    <ul>
                        <li></li>
                    </ul>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="section-title" >
                            <h5 style="margin-bottom: 80px;">Mindanao Mission Academy is a private Seventh-day Adventist high school in Poblacion, Manticao, Misamis Oriental, Philippines. It is a boarding school operated by the North-Central Mindanao Conference of Seventh-day Adventists</h5>
                           
                        </div>
                    </div>
                    <div class="col-lg-6" style="text-align: center;">
                        <img src="landing/img/match/admin.jpg" alt="Description of image" style="width: 700px; height: auto;">
                    </div>
                </div>
            </div>
            
        </div>
    </div>
    </section>
    <!-- Latest Section End -->

    <!-- Footer Section Begin -->
    <footer class="footer-section set-bg" data-setbg="landing/img/footer-bg.jpg">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <div class="fs-logo">
                       
                        <ul>
                            <li><i class="fa fa-envelope"></i> mma7141947@gmail.com</li>
                            <li><i class="fa fa-copy"></i> +(63) 977 715 8918</li>
                            <li><i class="fa fa-thumb-tack"></i> Mindanao Mission Academy, Butuan - Cagayan de Oro - Iligan Rd, Manticao, Misamis Oriental</li>
                        </ul>
                        <div class="fs-social">
                         
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
       
    </footer>
    <!-- Footer Section End -->


    <!-- Js Plugins -->
    <script src="landing/js/jquery-3.3.1.min.js"></script>
    <script src="landing/js/bootstrap.min.js"></script>
    <script src="landing/js/jquery.magnific-popup.min.js"></script>
    <script src="landing/js/jquery.slicknav.js"></script>
    <script src="landing/js/owl.carousel.min.js"></script>
    <script src="landing/js/main.js"></script>
    <script>
        document.querySelectorAll('nav a').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();

        document.querySelector(this.getAttribute('href')).scrollIntoView({
            behavior: 'smooth'
        });
    });
});
    </script>

</body>

</html>





