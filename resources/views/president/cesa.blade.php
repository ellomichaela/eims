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
        <h1>CeSA Days</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/home">Home</a></li>
                <li class="breadcrumb-item active">CeSA Days</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section dashboard">
        <div>
            <div>
                <div>
                    <div>
                        <!-- Displaying Error Message -->
                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show mt-4" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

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
                                    title: "Cesa Created successfully"
                                });
                            </script>
                        @endsession

                        @session('successActive')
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
                                    title: "Cesa active successfully"
                                });
                            </script>
                        @endsession
                        @session('successInactive')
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
                                    title: "CeSA Days have been completed"
                                });
                            </script>
                        @endsession

                        @session('success-edit')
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
                                    title: "Cesa Edited successfully"
                                });
                            </script>
                        @endsession

                        <!-- Delete Confirmation Script -->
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
                       

                        {{-- <!-- Table with stripped rows -->
                        <table class="table">
                            <thead>
                                <tr>
                                    <th><b>Theme</b></th>
                                    <th><b>Tagline</b></th>
                                    <th>Year</th>
                                    <th>Description</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Setup</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cesas as $cesa)
                                    <tr>
                                        <td>{{ $cesa->theme }}</td>
                                        <td>{{ $cesa->tagline }}</td>
                                        <td>{{ $cesa->year }}</td>
                                        <td>{{ $cesa->description }}</td>
                                        <td>{{ $cesa->start_date }}</td>
                                        <td>{{ $cesa->end_date }}</td>
                                        <td>
                                            @if ($cesa->status == '1')
                                                <span class="badge bg-warning">Pending Setup</span>
                                            @endif
                                            @if ($cesa->status == '2')
                                                <span class="badge bg-success">Active</span>
                                            @endif
                                            @if ($cesa->status == '3')
                                                <span class="badge bg-primary">Completed</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($cesa->status == '1' || $cesa->status == '2')
                                                <a href="{{ route('setup-wizard.index') }}" class="btn btn-primary"
                                                    data-bs-toggle="tooltip" title="Setting up"><i
                                                        class="ri-settings-2-line"></i></a>
                                            @endif
                                            @if ($cesa->status == '3')
                                                <a href="{{ route('cesas.show', $cesa->id) }}" class="btn btn-primary"><i
                                                        class="ri-search-eye-line"></i></a>
                                            @endif
                                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                                data-bs-target="#editCesaModal{{ $cesa->id }}" data-bs-toggle="tooltip"
                                                title="Edit CeSA Days">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <a onclick="deleteAlert(event)" href="{{ url('cesa_delete', $cesa->id) }}"
                                                data-bs-toggle="tooltip" title="Delete CeSA Days" class="btn btn-danger"><i
                                                    class="bi bi-trash"></i></a>
                                        </td>
                                    </tr>

                                    <!-- Edit Modal for CeSA -->
                                    <div class="modal fade" id="editCesaModal{{ $cesa->id }}" tabindex="-1"
                                        aria-labelledby="editVenueModalLabel{{ $cesa->id }}" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="editCesaModalLabel">Edit CeSA Day</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{ route('cesas.update', $cesa->id) }}" method="POST"
                                                        class="row g-3">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="col-md-12">
                                                            <label class="form-label" for="floatingName">Theme</label>
                                                            <input type="text" value="{{ $cesa->theme }}"
                                                                class="form-control" name="theme" placeholder="Theme"
                                                                required>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label class="form-label" for="floatingName">Tagline</label>
                                                            <input type="text" value="{{ $cesa->tagline }}"
                                                                class="form-control" name="tagline" placeholder="Tagline"
                                                                required>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label class="form-label" for="floatingName">Year</label>
                                                            <input type="text" id="yearPicker" name="year"
                                                                class="form-control" value="{{ $cesa->year }}"
                                                                required>
                                                        </div>
                                                        <div class="col-md-12 mt-3">
                                                            <div class="form-floating">
                                                                <textarea class="form-control" placeholder="Description" name="description" id="floatingTextarea"
                                                                    style="height: 100px;">{{ $cesa->description }}</textarea>
                                                                <label for="floatingTextarea">Description</label>
                                                            </div>
                                                        </div>
                                                        <div class="row mt-4 mb-3">
                                                            <div class="col-md-6">
                                                                <label for="date">Start Date</label>
                                                                <input type="date" class="form-control"
                                                                    name="start_date" required
                                                                    value="{{ $cesa->start_date }}">
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label for="date">End Date</label>
                                                                <input type="date" class="form-control"
                                                                    name="end_date" required
                                                                    value="{{ $cesa->end_date }}">
                                                            </div>
                                                        </div>
                                                        <div class="text-center mt-3">
                                                            <button type="submit" class="btn btn-primary"><i
                                                                    class="bi bi-save"></i> Save Changes</button>
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal"><i class="bi bi-x"></i>
                                                                Cancel</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                        <!-- End Table with stripped rows --> --}}


                        <div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="card"> 
                                        <div class="card-header bg-primary text-white">
                                            <h4 class="mb-0"><i class="ri-calendar-event-line me-2"></i>CESA Events Management</h4>
                                            <div class="filter">
                                                    <a class="icon" href="#" data-bs-toggle="dropdown"> <span class="text-white">Filter</span>  <i class="ri-filter-fill fs-4" style="color: white;"></i> </a>
                                                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                                        <li class="dropdown-header text-start">
                                                            <h6>Filter</h6>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" id="showCurrentCesa"
                                                                href="{{ route('cesas.index', ['filter' => 'current']) }}">
                                                                Show current CeSA days
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" id="showAllCesa"
                                                                href="{{ route('cesas.index', ['filter' => 'all']) }}">
                                                                Show all CeSA days
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-center mb-4">
                                                <h5 class="card-title">All CESA Events</h5>
                                                <!-- Add CeSA Button -->
                                                <button type="button" class="btn btn-labeled btn-primary mt-3 add-cesa" data-bs-toggle="modal"
                                                    data-bs-target="#addCesaModal">
                                                    <span class="btn-label"><i class="bi bi-plus"></i></span> Create CeSA days
                                                </button>
                                            </div>
                                            
                                            <div class="row">
                                                @foreach ($cesas as $cesa)
                                                    <div class="col-md-6 col-lg-4 mb-4 cesa">
                                                        <div class="card h-100 border-0 shadow-lg">
                                                            <div class="card-header d-flex justify-content-between align-items-center">
                                                                <h5 class="mb-0 text-primary">{{ $cesa->theme }}</h5>
                                                                @if ($cesa->status == '1')
                                                                    {{-- <span class="badge bg-warning px-3 py-2">Pending Setup</span> --}}
                                                                     <span class="badge bg-success bg-opacity-10 text-warning rounded-pill px-3 py-2">
                                                                            <i class="ri-settings-2-line me-1"></i> Pending Setup
                                                                        </span>
                                                                @elseif ($cesa->status == '2')
                                                                    {{-- <span class="badge bg-success px-3 py-2">Active</span> --}}
                                                                     
                                                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">
                                                                            <i class="bi bi-calendar-check me-1"></i> Active
                                                                        </span>
                                                                    
                                                                @elseif ($cesa->status == '3')
                                                                    {{-- <span class="badge bg-primary px-3 py-2">Completed</span> --}}
                                                                     <span class="badge bg-success bg-opacity-10 text-primary rounded-pill px-3 py-2">
                                                                            <i class="bi bi-calendar-check me-1"></i> Completed
                                                                        </span>
                                                                @endif
                                                            </div>
                                                            <div class="card-body">
                                                                <h6 class="card-subtitle mt-2 text-muted">{{ $cesa->tagline }}</h6>
                                                                
                                                                <div class="mb-3">
                                                                    <p class="card-text text-truncate" title="{{ $cesa->description }}">
                                                                        {{ $cesa->description }}
                                                                    </p>
                                                                </div>
                                                                
                                                                <div class="row mb-3">
                                                                    <div class="col-6">
                                                                        <div class="d-flex align-items-center">
                                                                            <i class="ri-calendar-line text-primary me-2"></i>
                                                                            <small>Year: {{ $cesa->year }}</small>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <div class="d-flex align-items-center">
                                                                            <i class="ri-time-line text-primary me-2"></i>
                                                                            <small>Duration: {{ \Carbon\Carbon::parse($cesa->start_date)->format('M d') }} - {{ \Carbon\Carbon::parse($cesa->end_date)->format('M d, Y') }}</small>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="card-footer bg-white border-top-0">
                                                                <div class="d-flex justify-content-between">
                                                                    <div>
                                                                        @if ($cesa->status == '1' || $cesa->status == '2')
                                                                            <a href="{{ route('setup-wizard.index') }}" class="btn btn-primary setup-cesa btn-sm">
                                                                                <i class="ri-settings-2-line me-1"></i> Setup
                                                                            </a>
                                                                        @endif
                                                                        @if ($cesa->status == '3')
                                                                            <a href="{{ route('cesas.show', $cesa->id) }}" class="btn btn-info btn-sm">
                                                                                <i class="ri-search-eye-line me-1"></i> View
                                                                            </a>
                                                                        @endif
                                                                    </div>
                                                                    <div>
                                                                        <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editCesaModal{{ $cesa->id }}">
                                                                            <i class="bi bi-pencil-square me-1"></i> Edit
                                                                        </button>
                                                                        <button type="button" class="btn btn-outline-danger btn-sm ms-1" onclick="deleteAlert(event)" data-href="{{ url('cesa_delete', $cesa->id) }}">
                                                                            <i class="bi bi-trash me-1"></i> Delete
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <!-- Edit Modal for CeSA -->
                                                    <div class="modal fade" id="editCesaModal{{ $cesa->id }}" tabindex="-1" aria-labelledby="editCesaModalLabel{{ $cesa->id }}" aria-hidden="true">
                                                        <div class="modal-dialog modal-dialog-centered">
                                                            <div class="modal-content">
                                                                <div class="modal-header bg-primary text-white">
                                                                    <h5 class="modal-title" id="editCesaModalLabel">Edit CESA Event</h5>
                                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <form action="{{ route('cesas.update', $cesa->id) }}" method="POST" class="row g-3">
                                                                        @csrf
                                                                        @method('PUT')
                                                                        <div class="col-md-12">
                                                                            <label class="form-label fw-bold" for="theme">Theme</label>
                                                                            <div class="input-group">
                                                                                <span class="input-group-text"><i class="ri-bookmark-line"></i></span>
                                                                                <input type="text" value="{{ $cesa->theme }}" class="form-control" name="theme" placeholder="Theme" required>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-12">
                                                                            <label class="form-label fw-bold" for="tagline">Tagline</label>
                                                                            <div class="input-group">
                                                                                <span class="input-group-text"><i class="ri-chat-quote-line"></i></span>
                                                                                <input type="text" value="{{ $cesa->tagline }}" class="form-control" name="tagline" placeholder="Tagline" required>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-12">
                                                                            <label class="form-label fw-bold" for="year">Year</label>
                                                                            <div class="input-group">
                                                                                <span class="input-group-text"><i class="ri-calendar-line"></i></span>
                                                                                <input type="text" id="yearPicker" name="year" class="form-control" value="{{ $cesa->year }}" required>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-12">
                                                                            <label class="form-label fw-bold" for="description">Description</label>
                                                                            <div class="input-group">
                                                                                <span class="input-group-text"><i class="ri-file-text-line"></i></span>
                                                                                <textarea class="form-control" placeholder="Description" name="description" style="height: 100px;">{{ $cesa->description }}</textarea>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label class="form-label fw-bold" for="start_date">Start Date</label>
                                                                            <div class="input-group">
                                                                                <span class="input-group-text"><i class="ri-calendar-check-line"></i></span>
                                                                                <input type="date" class="form-control" name="start_date" required value="{{ $cesa->start_date }}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label class="form-label fw-bold" for="end_date">End Date</label>
                                                                            <div class="input-group">
                                                                                <span class="input-group-text"><i class="ri-calendar-check-line"></i></span>
                                                                                <input type="date" class="form-control" name="end_date" required value="{{ $cesa->end_date }}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="text-center mt-4">
                                                                            <button type="submit" class="btn btn-primary px-4">
                                                                                <i class="bi bi-save me-1"></i> Save Changes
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
                                                @endforeach
                                            </div>
                                            
                                            @if(count($cesas) == 0)
                                                <div class="text-center py-5">
                                                    <img src="{{ asset('assets/img/no-data.svg') }}" alt="No Data" style="max-width: 400px;" class="mb-3">
                                                    <h5 class="text-muted">No active CeSA events found</h5>
                                                    <p>Click the "Add New Cesa" button to create your first CESA event. <br> Or click the "Filter" button to show all past CESA event. </p>
                                                    
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Delete Confirmation Script -->
                        <script>
                            function deleteAlert(event) {
                                event.preventDefault();
                                
                                Swal.fire({
                                    title: 'Are you sure?',
                                    text: "You won't be able to revert this!",
                                    icon: 'warning',
                                    showCancelButton: true,
                                    confirmButtonColor: '#3085d6',
                                    cancelButtonColor: '#d33',
                                    confirmButtonText: 'Yes, delete it!'
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        window.location.href = event.target.closest('button').dataset.href || event.target.getAttribute('href');
                                    }
                                });
                            }
                        </script>

                        <!-- Modal for Adding CeSA -->
                        {{-- <div class="modal fade" id="addCesaModal" tabindex="-1" aria-labelledby="addCesaModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="addCesaModalLabel">Create CeSA Day</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="{{ route('cesas.store') }}" method="POST" class="row g-3">
                                            @csrf
                                            <div class="col-md-12">
                                                <label class="form-label" for="floatingName">Theme</label>
                                                <input type="text" class="form-control" name="theme"
                                                    placeholder="Theme" required>
                                            </div>
                                            <div class="col-md-12">
                                                <label class="form-label" for="floatingName">Tagline</label>
                                                <input type="text" class="form-control" name="tagline"
                                                    placeholder="Tagline" required>
                                            </div>
                                            <div class="col-md-12">
                                                <label class="form-label" for="floatingYear">Year</label>
                                                <input type="text" id="yearPicker" name="year"
                                                    class="form-control" required>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-floating">
                                                    <textarea class="form-control" placeholder="Description" name="description" id="floatingTextarea"
                                                        style="height: 100px;"></textarea>
                                                    <label for="floatingTextarea">Description</label>
                                                </div>
                                            </div>
                                            <div class="row mt-4 mb-3">
                                                <div class="col-md-6">
                                                    <label for="date">Start Date</label>
                                                    <input type="date" class="form-control" name="start_date"
                                                        required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="date">End Date</label>
                                                    <input type="date" class="form-control" name="end_date" required>
                                                </div>
                                            </div>
                                            <div class="text-center">
                                                <button type="submit" class="btn btn-labeled btn-primary"><span
                                                        class="btn-label"><i class="bi bi-save"></i></span> Save</button>
                                                <button type="reset" class="btn btn-labeled btn-secondary"
                                                    data-bs-dismiss="modal"><span class="btn-label"> <i
                                                            class="bi bi-x"></i></span> Cancel</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div> --}}

                        <!-- Modal for Adding CeSA -->
                        <div class="modal fade" id="addCesaModal" tabindex="-1" aria-labelledby="addCesaModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header bg-success text-white">
                                        <h5 class="modal-title" id="addCesaModalLabel">
                                            <i class="bi bi-plus-circle me-2"></i>Create New CESA Event
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="{{ route('cesas.store') }}" method="POST" class="row g-3">
                                            @csrf
                                            <div class="col-md-12">
                                                <label class="form-label fw-bold" for="theme">Theme</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="ri-bookmark-line"></i></span>
                                                    <input type="text" class="form-control" name="theme" placeholder="Enter event theme" required>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <label class="form-label fw-bold" for="tagline">Tagline</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="ri-chat-quote-line"></i></span>
                                                    <input type="text" class="form-control" name="tagline" placeholder="Enter catchy tagline" required>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <label class="form-label fw-bold" for="year">Year</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="ri-calendar-line"></i></span>
                                                    <input type="text" id="yearPicker" name="year" class="form-control" placeholder="Select year" required>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <label class="form-label fw-bold" for="description">Description</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="ri-file-text-line"></i></span>
                                                    <textarea class="form-control" placeholder="Describe your CESA event..." name="description" style="height: 100px;" required></textarea>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold" for="start_date">Start Date</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="ri-calendar-check-line"></i></span>
                                                    <input type="date" class="form-control" name="start_date" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold" for="end_date">End Date</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="ri-calendar-check-line"></i></span>
                                                    <input type="date" class="form-control" name="end_date" required>
                                                </div>
                                            </div>
                                            <!-- Form Actions -->
                                            <div class="text-center">
                                                <button type="submit" class="btn btn-labeled btn-success"> <span class="btn-label"><i class="bi bi-save"></i></span> Create CeSA </button>
                                                <button type="reset" class="btn btn-labeled btn-secondary" data-bs-dismiss="modal"><span class="btn-label"> <i class="bi bi-x"></i></span> Cancel</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const myTable = document.querySelector("#myTableCes");
                const dataTable = new simpleDatatables.DataTable(myTable);
            });
        </script>

        <script>
            $(document).ready(function() {
                $('#yearPicker').datepicker('destroy').datepicker({
                    format: "yyyy",
                    viewMode: "years",
                    minViewMode: "years",
                    autoclose: true
                });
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
                text-shadow: 5px 6px 2px rgba(0, 0, 0, 0.3);
            }
        </style>


     @php
    $introSteps = [
      
      ['element' => '.add-cesa', 'intro' => 'Click this button to add a new CESA.'],
      ['element' => '.cesa', 'intro' => 'This shows the currently active CESA.'],
      ['element' => '.setup-cesa', 'intro' => 'Click here to set up or configure CESA details.'],
      ['element' => '.filter', 'intro' => 'Use this filter to refine the data being displayed.'],
     
    ];
    $tourKey = 'tour_dashboard';
  @endphp

    </section>
@endsection
