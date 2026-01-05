@extends('layouts.index')

@section('content')
<div class="pagetitle">
    <h1>Events</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
        <li class="breadcrumb-item active">Events</li>
      </ol>
    </nav>
</div>

<section class="section dashboard">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                     <!-- Success Toast Notifications -->
                    @session('success')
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
                            title: "New event created successfully"
                        });
                    </script>
                    @endsession
                    @if (session('error'))
                    <div class="alert alert-danger mt-2">
                        {{ session('error') }}
                      </div>
                    @endif 
                    <button type="button" class="btn btn-labeled btn-primary add-event mt-3" data-bs-toggle="modal" data-bs-target="#createEventModal">
                        <span class="btn-label"><i class="bi bi-plus"></i></span> Add new event
                    </button>

                    {{-- <!-- Modal -->
                    <div class="modal fade" id="createEventModal" tabindex="-1" aria-labelledby="createEventModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="createEventModalLabel">Add New Event</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{route('events.store')}}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="eventName" class="form-label">Event Name</label>
                                            <input type="text" class="form-control" id="eventName" name="name" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="eventCategory" class="form-label">Category</label>
                                            <select class="form-select" id="eventCategory" name="category_id" required>
                                                @foreach($categories as $category)
                                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                       
                                        <div class="text-center">
                                            <button type="submit" class="btn btn-labeled btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#createEventModal">
                                                <span class="btn-label"><i class="bi bi-plus"></i></span> Add Event
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div> --}}

                    <!-- Create Event Modal -->
                    <div class="modal fade" id="createEventModal" tabindex="-1" aria-labelledby="createEventModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header bg-success text-white">
                                    <h5 class="modal-title" id="createEventModalLabel">
                                        <i class="bi bi-calendar-event me-2"></i>Add New Event
                                    </h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{route('events.store')}}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="eventName" class="form-label fw-bold text-start">Event Name</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-trophy"></i></span>
                                                <input type="text" class="form-control" id="eventName" name="name" placeholder="Enter event name" required>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="eventCategory" class="form-label fw-bold text-start">Category</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-tags"></i></span>
                                                <select class="form-select" id="eventCategory" name="category_id" required>
                                                    <option value="" disabled selected>Select a category</option>
                                                    @foreach($categories as $category)
                                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    
                                        <div class="text-center mt-4">
                                            <button type="submit" class="btn btn-success px-4">
                                                <i class="bi bi-plus-circle me-1"></i> Add Event
                                            </button>
                                            <button type="button" class="btn btn-secondary px-4 ms-2" data-bs-dismiss="modal">
                                                <i class="bi bi-x me-1"></i> Cancel
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- <div class="accordion mt-4" id="categoryAccordion">
                        @foreach($categories as $index => $category)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading{{ $index }}">
                                <button class="accordion-button {{ $index !== 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $index }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="collapse{{ $index }}">
                                    <b>{{ $category->name }}</b>
                                </button>
                            </h2>
                            <div id="collapse{{ $index }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" aria-labelledby="heading{{ $index }}" data-bs-parent="#categoryAccordion">
                                <div class="accordion-body">
                                    <div class="d-flex flex-wrap">
                                        @foreach($category->events as $event)
                                        <div class="form-check me-3">
                                            <label class="form-check-label" for="event-{{ $event->id }}">
                                                {{ $event->name }} 

                                                <a onclick="deleteAlert(event)" href="{{ url('event_delete', $event->id) }}"><span class="badge rounded-pill bg-danger"  data-bs-toggle="tooltip" title="Delete Event">-</span></a>
                                            </label>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div> --}}


                    <div class="accordion mt-4" id="categoryAccordion">
                        @foreach($categories as $index => $category)
                            <div class="accordion-item border-0 shadow-sm mb-3 rounded">
                                <h2 class="accordion-header" id="heading{{ $index }}">
                                    <button class="accordion-button bg-light {{ $index !== 0 ? 'collapsed' : '' }}" 
                                            type="button" 
                                            data-bs-toggle="collapse" 
                                            data-bs-target="#collapse{{ $index }}" 
                                            aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" 
                                            aria-controls="collapse{{ $index }}">
                                        📂 <strong class="ms-2">{{ $category->name }}</strong>
                                    </button>
                                </h2>
                                <div id="collapse{{ $index }}" 
                                    class="accordion-collapse collapse show" 
                                    aria-labelledby="heading{{ $index }}" 
                                    data-bs-parent="#categoryAccordion">
                                    <div class="accordion-body bg-white">
                                        @if($category->events->count())
                                            <div class="d-flex flex-wrap gap-3">
                                                @foreach($category->events as $event)
                                                    <div class="badge bg-secondary-subtle border border-secondary-subtle text-dark rounded-pill px-3 py-2 d-flex align-items-center">
                                                        <i class="bi bi-controller me-2"></i> {{ $event->name }}
                                                        
                                                        <a href="{{ url('event_delete', $event->id) }}" 
                                                        onclick="deleteAlert(event)" 
                                                        class="ms-2 text-danger" 
                                                        data-bs-toggle="tooltip" 
                                                        data-bs-placement="top" 
                                                        title="Delete Event">
                                                            <i class="bi bi-x-circle-fill"></i>
                                                        </a>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="text-muted">No events in this category.</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        function deleteAlert(ev) {
            ev.preventDefault();
            var urlToRedirect = ev.currentTarget.getAttribute('href');
            console.log(urlToRedirect);
            swal({
                title: "Are you sure to Delete this post",
                text: "You will not be able to revert this!",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })
            .then((willCancel) => {
                if (willCancel) {
                    swal({
                        title: "Deleted!",
                        text: "Your data has been deleted.",
                        icon: "success",
                    })
                    window.location.href = urlToRedirect;
                }
            });
        }
    </script>

     @php
    $introSteps = [
      
      ['element' => '.add-event', 'intro' => 'Click here to create a new event.'],
      ['element' => '.accordion', 'intro' => 'This section shows all events that have been created.'],
     
    ];
    $tourKey = 'tour_dashboard';
  @endphp

  </section>
@endsection
