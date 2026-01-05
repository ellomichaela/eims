@extends('layouts.index')

@section('content')

<div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/home">Home</a></li>
        <li class="breadcrumb-item"><a href="/game-view">Game</a></li>
        <li class="breadcrumb-item active">Edit Schedule</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <section class="section dashboard">
    <div class="row">
        <div class="card">
            <div class="card-body">
              <h5 class="card-title">Edit Schedule</h5>
              @foreach ($errors->all() as $error)
              <div class="alert alert-danger" role="alert">
                {{ $error }}
              </div>
              @endforeach
              <!-- Student Form -->
              <form action="{{ route('game-view.update', $game->id) }}" method="POST" class="row g-3">
                @csrf
                @method('PUT') 
                <div class="col-md-6">
                  <label for="inputName5" class="form-label">Event Name</label>
                  <select id="inputState" class="form-select" name="fk_event_id">
                    @foreach($categories as $category)
                      <optgroup label="{{ $category->name }}">
                          @foreach($category->events as $event)
                            <option value="{{ $event->id }}" {{ $game->fk_event_id == $event->id ? 'selected' : '' }}>
                                {{ $event->name }}
                            </option>
                          @endforeach
                      </optgroup>
                  @endforeach
                  </select>
                </div>
                <div class="col-md-6">
                  <label for="inputName5" class="form-label">Game</label>
                  <select id="inputState" class="form-select" name="game_round">
                    <option selected>{{ $game->game_round }}</option>
                    <option value="">--Select Game--</option>
                    <option value="1">Game 1</option>
                    <option value="2">Game 2</option>
                    <option value="3">Game 3</option>
                    <option value="4">Game 4</option>
                    <option value="5">Game 5</option>
                    <option value="6">Game 6</option>
                    <option value="7">Game 7</option>
                    <option value="8">Game 8</option>
                    <option value="9">Game 9</option>
                    <option value="10">Game 10</option>
                  </select>
                </div>
                <div class="col-md-4">
                  <label for="inputState" class="form-label">CeSA Day</label>
                  <select id="cesa" class="form-select" name="fk_cesa_id">
                    @foreach($cesa as $id => $name)
                      <option disabled value="{{ $id }}" {{ $game->fk_cesa_id == $id ? 'selected' : '' }}>{{ $name }}</option>
                      <option hidden value="{{ $id }}" {{ $game->fk_cesa_id == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>

                </div>

                <div class="col-md-4">
                  <label for="division" class="form-label">Select Division:</label>
                  <select id="division" class="form-select" name="fk_division_id">
                    @foreach($division as $id => $name)
                      <option disabled value="{{ $id }}" {{ $game->fk_division_id == $id ? 'selected' : '' }}>{{ $name }}</option>
                      <option hidden value="{{ $id }}" {{ $game->fk_division_id == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
                </div>
                
                <div class="col-md-4">
                  <label for="inputState" class="form-label">Category</label>
                  <select class="form-select" name="category" id="">
                    <option selected>{{ $game->category }}</option>
                    <option value="Men Division">Men's Division</option>
                    <option value="Women Division">Women's Division</option>
                  </select>
                </div>
                
                <div class="col-md-12">
                    <div class="row border border-primary border-2">
                        <div class="col-6">
                            <h5 class="card-title">Team 1</h5>
                            <select id="team1" class="form-select border border-primary" name="fk_team_one">
                                @foreach($team as $id => $name)
                                <option value="{{ $id }}" {{ $game->fk_team_1 == $id ? 'selected' : '' }}>{{ $name }}</option>
                              @endforeach
                            </select>
                            
                        </div>
                        <div class="col-6 mb-4">
                            <h5 class="card-title">Team 2</h5>
                            <select id="team2" class="form-select border border-warning" name="fk_team_two">
                                @foreach($team as $id => $name)
                                <option value="{{ $id }}" {{ $game->fk_team_2 == $id ? 'selected' : '' }}>{{ $name }}</option>
                              @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                  <label for="inputState" class="form-label">Venue</label>
                  <select id="inputState" class="form-select" name="fk_venue_id">
                    @foreach($venues as $venue)
                        <option value="{{ $venue->id }}" {{ $game->fk_venue_id == $venue->id ? 'selected' : '' }}>
                            {{ $venue->name }}
                        </option>
                    @endforeach
                  </select>
                </div>
                <div class="col-md-3">
                  <label for="inputState" class="form-label">Facilitator</label>
                  <select id="inputState" class="form-select" name="fk_facilitator_id">
                    @foreach($facilitator as $facilitators)
                      <option value="{{ $facilitators->id }}" {{ $game->fk_facilitator_id == $facilitators->id ? 'selected' : '' }}>
                          {{ $facilitators->name }}
                      </option>
                    @endforeach
                  </select>
                </div>
                <div class="col-md-2">
                    <label for="inputState" class="form-label">Start Time</label>
                    <input type="time" value="{{ old('time', $game->start_time) }}" class="form-control" name="start_time" required>
                    </select>
                </div>
                <div class="col-md-2">
                  <label for="inputState" class="form-label">End Time</label>
                  <input type="time" id="time" value="{{ old('time', $game->end_time) }}" class="form-control" name="end_time" required>
                  </select>
              </div>
                <div class="col-md-2">
                    <label for="inputState" class="form-label">Date</label>
                    <input type="date" value="{{$game->date}}" class="form-control" name="date">
                    </select>
                </div>
                  <input name="score" hidden value="0" class="form-control" name="date">
                <div class="text-center">
                  <button type="submit" class="btn btn-primary"> <i class="bi bi-save"></i> Save</button>
                  <button type="reset" class="btn btn-secondary"><i class="bi bi-x"></i> Reset</button>
                </div>
              </form><!-- End Multi Columns Form -->

            </div>
          </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
      $(document).ready(function() {
          $('#cesa, #division').on('change', function() {
              var cesa = $('#cesa').val();
              var division = $('#division').val();

              $.ajax({
                  url: '/teams-filter',
                  type: 'GET',
                  data: {
                      cesa: cesa,
                      division: division
                  },
                  success: function(response) {
                      $('#team1').empty();
                      $('#team2').empty();
                      $('#team1').append('<option value="">--Select Team 1--</option>');
                      $('#team2').append('<option value="">--Select Team 2--</option>');
                      if (response.length > 0) {
                          $.each(response, function(index, team) {
                              $('#team1').append('<option value="' + team.id + '">' + team.name + ' </option>');
                              $('#team2').append('<option value="' + team.id + '">' + team.name + ' </option>');
                          });
                      } else {
                          $('#team1').append('<option value="">No teams found</option>');
                          $('#team2').append('<option value="">No teams found</option>');
                      }
                  }
              });
          });
      });
  </script>
  </section>

@endsection