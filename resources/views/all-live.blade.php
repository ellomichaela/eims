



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
                        <h2>All Ongoing Events</h2>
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
                       
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Schedule Section End -->

     <!-- Match Section Begin -->
     <section class="match-section set-bg mb-5" data-setbg="landing/img/match/match-bg.jpg">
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