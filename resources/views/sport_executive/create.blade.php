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
    <h1>Games</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/home">Home</a></li> 
        <li class="breadcrumb-item active">Create Tournament</li>
      </ol>
    </nav> 
  </div><!-- End Page Title -->

  {{-- <section class="section dashboard">
    <div class="row">
        <div class="card">
            <div class="card-body">
              <h5 class="card-title">Create Tournament Form</h5>
              @foreach ($errors->all() as $error)
              <div class="alert alert-danger" role="alert">
                {{ $error }}
              </div> 
              @endforeach
              <!-- Student Form -->
              <form action="{{ route('tournaments.store') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-6">
                  <label for="inputName5" class="form-label">Select Event Name:</label>
                  <select id="inputState" class="form-select" name="created_event_id" required>
                      <option value="">--Select Event--</option>
                      @foreach($categories as $category)
                      <optgroup label="{{ $category->name }}">
                          @foreach($events as $event)
                              @if($event->getEvent->category->name == $category->name) <!-- Group by category name -->
                                  <option value="{{ $event->id }}" 
                                      @if(!$event->getFacilitator) disabled @endif>
                                      {{ $event->getEvent->name }} --- 
                                      @if($event->getFacilitator) 
                                          Facilitator: {{ $event->getFacilitator->name }}
                                      @else
                                          No Facilitator Assigned
                                      @endif
                                  </option>
                              @endif
                          @endforeach
                      </optgroup>
                  @endforeach
                  </select> 
                </div>

                <div class="col-md-6">
                  <label for="division" class="form-label">Select Game Type:</label>
                  <select id="type" class="form-select" name="type" required>
                    <option  value="">--Select Game Type--</option>
                    <option value="single_elimination">Single Elimination</option>
                    <option value="double_elimination">Double Elimination</option>
                    <option value="round_robin">Round Robin</option>
                  </select>
                </div>
               
                <div class="col-md-6">
                  <label for="division" class="form-label">Select Division:</label>
                  <select id="" class="form-select" name="division" required>
                    <option  value="">--Select Division--</option>
                    <option value="Senior High">Senior High</option>
                    <option value="Junior High">Junior High</option>
                </select>
                </div>
                
                <div class="col-md-6">
                  <label for="inputState" class="form-label">Select Category:</label>
                  <select class="form-select" name="category" id="" required>
                    <option value="">--Select Category--</option>
                    <option value="Men's Category">Men's Category</option>
                    <option value="Women's Category">Women's Category</option>
                  </select>
                </div>
              
                  <input name="status" hidden value="0" class="form-control">
                <div class="text-center">
                  <button type="submit" class="btn btn-labeled btn-primary"><span class="btn-label"><i class="bi-save"></i></span> Save</button>
                  <button type="reset" class="btn btn-labeled btn-secondary"><span class="btn-label"><i class="bi-x"></i></span> Reset</button>
                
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
  </section> --}}

  <section class="section dashboard">
  <div class="row justify-content-center">
    <div class="col-lg-12">
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-primary text-white py-3">
          <div class="d-flex align-items-center">
            <i class="bi bi-trophy-fill fs-3 me-2"></i>
            <div>
              <h5 class="mb-0">Create New Tournament</h5>
              <small>Set up a new competition bracket</small>
            </div>
          </div>
        </div>
        
        <div class="card-body p-4">
          <!-- Error Alerts -->
          @if($errors->any())
            <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
              <i class="bi bi-exclamation-triangle-fill me-2"></i>
              <div>
                <strong>Please fix the following errors:</strong>
                <ul class="mb-0 mt-1">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            </div>
          @endif

          <!-- Tournament Form -->
          <form action="{{ route('tournaments.store') }}" method="POST" class="row g-4">
            @csrf
            
            <!-- Event Selection -->
            <div class="col-md-6">
              <label for="created_event_id" class="form-label fw-bold">
                <i class="bi bi-calendar-event me-1 text-primary"></i>
                Event Name <span class="text-danger">*</span>
              </label>
              <select id="created_event_id" class="form-select form-select-lg" name="created_event_id" required>
                <option value="">-- Select Event --</option>
                @foreach($categories as $category)
                  <optgroup label="{{ $category->name }}">
                    @foreach($events as $event)
                      @if($event->getEvent->category->name == $category->name)
                        <option value="{{ $event->id }}" 
                          @if(!$event->getFacilitator) disabled @endif
                          @if(old('created_event_id') == $event->id) selected @endif>
                          {{ $event->getEvent->name }} 
                          @if($event->getFacilitator) 
                            <small>(Facilitator: {{ $event->getFacilitator->name }})</small>
                          @else
                            <small class="text-danger">(No Facilitator Assigned)</small>
                          @endif
                        </option>
                      @endif
                    @endforeach
                  </optgroup>
                @endforeach
              </select>
              <div class="form-text">
                <i class="bi bi-info-circle me-1"></i>
                Events without facilitators are disabled
              </div>
            </div>

            <!-- Game Type Selection -->
            <div class="col-md-6">
              <label for="type" class="form-label fw-bold">
                <i class="bi bi-diagram-3 me-1 text-primary"></i>
                Game Type <span class="text-danger">*</span>
              </label>
              <select id="type" class="form-select form-select-lg" name="type" required>
                <option value="">-- Select Game Type --</option>
                <option value="single_elimination" @if(old('type') == 'single_elimination') selected @endif>
                  Single Elimination Tournament
                </option>
                <option value="double_elimination" @if(old('type') == 'double_elimination') selected @endif>
                  Double Elimination Tournament
                </option>
                <option value="round_robin" @if(old('type') == 'round_robin') selected @endif>
                  Round Robin Tournament
                </option>
              </select>
              <div class="form-text">
                <i class="bi bi-info-circle me-1"></i>
                Select the tournament bracket format
              </div>
            </div>
            
            <!-- Division Selection -->
            <div class="col-md-6">
              <label for="division" class="form-label fw-bold">
                <i class="bi bi-people me-1 text-primary"></i>
                Division <span class="text-danger">*</span>
              </label>
              <select id="division" class="form-select form-select-lg" name="division" required>
                <option value="">-- Select Division --</option>
                <option value="Senior High" @if(old('division') == 'Senior High') selected @endif>
                  Senior High School Division
                </option>
                <option value="Junior High" @if(old('division') == 'Junior High') selected @endif>
                  Junior High School Division
                </option>
              </select>
              <div class="form-text">
                <i class="bi bi-info-circle me-1"></i>
                Select the school division for this tournament
              </div>
            </div>
            
            <!-- Category Selection -->
            <div class="col-md-6">
              <label for="category" class="form-label fw-bold">
                <i class="bi bi-gender-ambiguous me-1 text-primary"></i>
                Category <span class="text-danger">*</span>
              </label>
              <select id="category" class="form-select form-select-lg" name="category" required>
                <option value="">-- Select Category --</option>
                <option value="Men's Category" @if(old('category') == "Men's Category") selected @endif>
                  Men's Category
                </option>
                <option value="Women's Category" @if(old('category') == "Women's Category") selected @endif>
                  Women's Category
                </option>
              </select>
              <div class="form-text">
                <i class="bi bi-info-circle me-1"></i>
                Select the gender category for this tournament
              </div>
            </div>
            
            <input name="status" type="hidden" value="0">
            
            <!-- Tournament Preview -->
            <div class="col-12 mt-4">
              <div class="card bg-light border">
                <div class="card-body">
                  <h6 class="card-title">
                    <i class="bi bi-eye me-1"></i>
                    Tournament Preview
                  </h6>
                  <div class="row text-center" id="tournamentPreview">
                    <div class="col-md-3 mb-2">
                      <div class="p-2 rounded bg-white shadow-sm">
                        <i class="bi bi-calendar-event text-primary"></i>
                        <div class="small text-muted">Event</div>
                        <div class="fw-bold" id="previewEvent">Not selected</div>
                      </div>
                    </div>
                    <div class="col-md-3 mb-2">
                      <div class="p-2 rounded bg-white shadow-sm">
                        <i class="bi bi-diagram-3 text-primary"></i>
                        <div class="small text-muted">Type</div>
                        <div class="fw-bold" id="previewType">Not selected</div>
                      </div>
                    </div>
                    <div class="col-md-3 mb-2">
                      <div class="p-2 rounded bg-white shadow-sm">
                        <i class="bi bi-people text-primary"></i>
                        <div class="small text-muted">Division</div>
                        <div class="fw-bold" id="previewDivision">Not selected</div>
                      </div>
                    </div>
                    <div class="col-md-3 mb-2">
                      <div class="p-2 rounded bg-white shadow-sm">
                        <i class="bi bi-gender-ambiguous text-primary"></i>
                        <div class="small text-muted">Category</div>
                        <div class="fw-bold" id="previewCategory">Not selected</div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Form Buttons -->
            <div class="col-12 text-center mt-4">
              <button type="submit" class="btn btn-primary btn-lg px-5">
                <i class="bi bi-trophy me-2"></i> Create Tournament
              </button>
              <button type="reset" class="btn btn-outline-secondary btn-lg px-5 ms-2">
                <i class="bi bi-arrow-counterclockwise me-2"></i> Reset Form
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
  $(document).ready(function() {
    // Original AJAX functionality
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
    
    // New preview functionality
    function updatePreview() {
      // Event
      var eventSelect = $('#created_event_id');
      var eventText = eventSelect.val() ? eventSelect.find('option:selected').text().split('---')[0].trim() : 'Not selected';
      $('#previewEvent').text(eventText);
      
      // Type
      var typeSelect = $('#type');
      var typeMap = {
        'single_elimination': 'Single Elimination',
        'double_elimination': 'Double Elimination',
        'round_robin': 'Round Robin'
      };
      var typeText = typeSelect.val() ? typeMap[typeSelect.val()] : 'Not selected';
      $('#previewType').text(typeText);
      
      // Division
      var divisionText = $('#division').val() || 'Not selected';
      $('#previewDivision').text(divisionText);
      
      // Category
      var categoryText = $('#category').val() || 'Not selected';
      $('#previewCategory').text(categoryText);
    }
    
    // Update preview on change
    $('#created_event_id, #type, #division, #category').on('change', updatePreview);
    
    // Initial update
    updatePreview();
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
@endsection