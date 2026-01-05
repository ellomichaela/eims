



<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Specer Template">
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/mma.png')}}">
    <meta name="keywords" content="Specer, unica, creative, html">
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
                        <h2>{{ $tournament->createdEvent->getEvent->name }} - {{ $tournament->division }} - Event Details</h2>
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
                                <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#standingModal"  data-placement="top" title="View Standing"><i class="fa fa-bar-chart" aria-hidden="true"></i> Standing</button>
                                @if(  $tournament->type == "double_elimination")
                                     <h4>Double Elimination</h4>
                                @endif
                                @if(  $tournament->type == "single_elimination")
                                  <h4>  Single Elimination </h4>
                                @endif
                                @if(  $tournament->type == "round_robin")
                                     <h4>Round Robin</h4>
                                @endif 
                                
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
                                @if($games->isNotEmpty())
                                    <div class="row">
                                        @foreach($games as $game)
                                            <div class="col-md-12 mb-3 text-center">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <h3 class="card-title">Round  {{ $game->round }} Game {{ $game->game_number }}</h3>
                                                        <h5 class="card-title">{{ $game->team1->name }} vs {{ $game->team2->name }}</h5>
                                                        <p class="card-text">
                                                            <strong>Date:</strong> {{ \Carbon\Carbon::parse($game->date)->format('M d, Y') }}
                                                        </p>
                                                        <p class="card-text">
                                                            <strong>Time:</strong> {{ \Carbon\Carbon::parse($game->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($game->end_time)->format('h:i A') }}
                                                        </p>
                                                        <p class="card-text">
                                                            <strong>Venue:</strong> {{ $game->venue->name }}
                                                        </p>
                                                        <p class="card-text">
                                                            <strong>Status:</strong>
                                                            @php
                                                                $now = \Carbon\Carbon::now('Asia/Manila');
                                                                $gameDate = \Carbon\Carbon::parse($game->date,'Asia/Manila');
                                                                $startTime = \Carbon\Carbon::parse($game->start_time,'Asia/Manila');
                                                                $endTime = \Carbon\Carbon::parse($game->end_time,'Asia/Manila');
                                                               // Combine the date with start and end times
                                                                $gameStart = $gameDate->copy()->setTime($startTime->hour, $startTime->minute, $startTime->second);
                                                                $gameEnd = $gameDate->copy()->setTime($endTime->hour, $endTime->minute, $endTime->second);
                                                            @endphp
                                                            @if($now->isSameDay($gameDate) && $now->between($gameStart, $gameEnd))
                                                                <span class="badge badge-success">Ongoing</span>
                                                            @elseif($gameStart->isFuture())
                                                                <span class="badge badge-primary">Upcoming</span>
                                                            @else
                                                                <span class="badge badge-secondary">Concluded</span>
                                                            @endif
                                                        </p>
                                                        @if($game->team1_score !== null && $game->team2_score !== null)
                                                            <p class="card-text">
                                                                <strong>Score:</strong> {{ $game->team1_score }} : {{ $game->team2_score }}
                                                            </p>
                                                        @elseif($gameEnd->isPast())
                                                            <p class="card-text">Score not yet updated</p>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p>There are no games scheduled for this event in the next 24 hours.</p>
                                @endif



                                <!-- Standing Modal -->
                                <div class="modal fade" id="standingModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Standing</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                        </div>
                                        <div class="modal-body">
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