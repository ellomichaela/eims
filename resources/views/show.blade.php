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
    <link rel="stylesheet" href=" {{ asset('landing/css/bootstrap.min.css') }}" type="text/css">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css')}}" rel="stylesheet">
    <link rel="stylesheet" href=" {{ asset('landing/css/font-awesome.min.css') }}" type="text/css">
    <link rel="stylesheet" href=" {{ asset('landing/css/owl.carousel.min.css') }}" type="text/css">
    <link rel="stylesheet" href=" {{ asset('landing/css/magnific-popup.css') }}" type="text/css">
    <link rel="stylesheet" href=" {{ asset('landing/css/slicknav.min.css') }} " type="text/css">
    <link rel="stylesheet" href="{{ asset('landing/css/style.css') }}" type="text/css">
</head>

<body>
    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

   

    <!-- Breadcrumb Section Begin -->
    <section class="breadcrumb-section set-bg" data-setbg="{{ asset('landing/img/breadcrumb-bg.jpg   ') }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="bs-text">
                        <h2>{{ $team->name }} Match Schedule</h2>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Breadcrumb Section End -->
   
    <!-- Schedule Section Begin -->
    <section class="schedule-section spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 left-blog-pad">
                    <div class="schedule-text">
                        <a href="{{ url()->previous() }}" class="btn btn-default btn-info mb-3 "> <i class="bi-arrow-return-left"></i> Go Back</a>
                       
                        @if($activeCesa)
                            <h4 class="st-title">{{ $activeCesa->theme }} {{ $activeCesa->year }}</h4>
                        @else
                            <h1 class="st-title">No active CESA Day</h1>
                        @endif
                        <div class="st-table">
                            <div class="container">
                                <div class="row">
                                    
                                    <div class="col-xl-12">
                            
                                        <div class="card">
                                            <div class="card-header">
                                                <div class="d-flex align-items-center">
                                                    @if($team->image)
                                                        <img src="{{ asset('storage/' . $team->image) }}" alt="{{ $team->name }} logo" class="img-thumbnail me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                                    @endif
                                                    <div>
                                                        <h1 class="mb-0 ml-2">{{ $team->name }}</h1>
                                                        <p class="text-muted mb-0 ml-3">Division: <b>{{ $team->division }}</b> </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <h2>Tournament</h2>
                                                @if($tournaments->isEmpty())
                                                    <div class="alert alert-info">
                                                        This team has not participated in any tournaments yet.
                                                    </div>
                                                @else
                                                    @foreach($tournaments as $tournament)
                                                        <div class="card mb-3">
                                                            <div class="card-header text-white" style="background-color: #00AA9E;">
                                                                <h3 class="mb-0">{{ $tournament->createdEvent->getEvent->name }} {{ $tournament->category }}</h3>
                                                            </div>
                                                            <div class="card-body">
                                                                <h4>Schedule</h4>
                                                                @php
                                                                    $teamGames = $tournament->games->filter(function($game) use ($team) {
                                                                        return $game->team1_id === $team->id || $game->team2_id === $team->id;
                                                                    });
                                            
                                                                    $groupedGames = $teamGames->groupBy(function($game) {
                                                                        return $game->date ? \Carbon\Carbon::parse($game->date)->format('Y-m-d') : 'Unscheduled';
                                                                    })->sortKeysDesc();
                                            
                                                                    $today = now()->format('Y-m-d');
                                                                @endphp
                                            
                                                                @if($groupedGames->isEmpty())
                                                                    <p class="text-muted">No games scheduled yet.</p>
                                                                @else
                                                                    @foreach($groupedGames as $date => $games)
                                                                        <h5 class="mt-4 mb-3">
                                                                            @if($date == 'Unscheduled')
                                                                                Unscheduled Games
                                                                            @elseif($date == $today)
                                                                                Today's Games ({{ \Carbon\Carbon::parse($date)->format('F j, Y') }})
                                                                            @else
                                                                                {{ \Carbon\Carbon::parse($date)->format('F j, Y') }}
                                                                            @endif
                                                                        </h5>
                                                                        <table class="table">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th>Time</th>
                                                                                    <th>Opponent</th>
                                                                                    <th>Result</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                @foreach($games->sortByDesc('start_time') as $game)
                                                                                    <tr>
                                                                                        <td>
                                                                                            @if($game->start_time && $game->end_time)
                                                                                                {{ \Carbon\Carbon::parse($game->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($game->end_time)->format('g:i A') }}
                                                                                            @else
                                                                                                TBD
                                                                                            @endif
                                                                                        </td>
                                                                                        <td>
                                                                                            @if($game->team1_id === $team->id)
                                                                                                {{ optional($game->team2)->name ?? 'TBD' }}
                                                                                            @else
                                                                                                {{ optional($game->team1)->name ?? 'TBD' }}
                                                                                            @endif
                                                                                        </td>
                                                                                        <td>
                                                                                            @if($game->winner_id)
                                                                                                @if($game->winner_id === $team->id)
                                                                                                    <span class="badge badge-success">Won</span>
                                                                                                @else
                                                                                                    <span class="badge badge-danger">Lost</span>
                                                                                                @endif
                                                                                            @else
                                                                                                <span class="badge badge-info">Upcoming</span>
                                                                                            @endif
                                                                                        </td>
                                                                                    </tr>
                                                                                @endforeach
                                                                            </tbody>
                                                                        </table>
                                                                    @endforeach
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Schedule Section End -->


    <!-- Footer Section Begin -->
    <footer class="footer-section set-bg" data-setbg=" {{ asset('landing/img/footer-bg.jpg   ') }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-6">
                    <div class="fs-logo">
                        <div class="logo">
                            
                        </div>
                        <ul>
                            <li><i class="fa fa-envelope"></i> mma7141947@gmail.com</li>
                            <li><i class="fa fa-copy"></i> +(63) 977 715 8918</li>
                            <li><i class="fa fa-thumb-tack"></i> Mindanao Mission Academy, Butuan - Cagayan de Oro - Iligan Rd, Manticao, Misamis Oriental</li>
                        </ul>
                        <div class="fs-social">
                            <a href="https://www.facebook.com/mindanaomissionacademyofficialpage/"><i class="fa fa-facebook"></i></a>
                            <a href="#"><i class="fa fa-twitter"></i></a>
                            <a href="#"><i class="fa fa-tumblr"></i></a>
                            <a href="#"><i class="fa fa-linkedin"></i></a>
                            <a href="#"><i class="fa fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
       
    </footer>
    <!-- Footer Section End -->


    <!-- Js Plugins -->
    <script src="{{ asset('landing/js/jquery-3.3.1.min.js ') }}"></script>
    <script src="{{ asset('landing/js/bootstrap.min.js ') }}"></script>
    <script src=" {{ asset('landing/js/jquery.magnific-popup.min.js') }}"></script>
    <script src=" {{ asset('landing/js/jquery.slicknav.js') }}"></script>
    <script src=" {{ asset('landing/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('landing/js/main.js ') }}"></script>
</body>

</html>