@extends('team_leader.layouts.index')

@section('content-student')

<!-- End Page Title -->
{{-- 
  <section class="section dashboard">
    <div class="row">
        <div class="col-lg-12">     
             <!-- Recent Activity -->
        <div class="card">
            <div class="card-body">
              <h5 class="card-title">You are logged in as Team Leader <span>| {{ $student->name }}</span> </h5>
              <p class="small"> <b>Division:</b> {{ $student->division }} </p>
              <p class="small"> <b>Role:</b> <span class="badge bg-primary">Team Leader</span> </p>
              <p class="small"> <b>Team:</b> {{ $team->name }} </p>
            </div>
          </div><!-- End Recent Activity -->
            
        </div>
    </div>
  </section> --}}

<div class="pagetitle">
    <h1>Team Detials</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/home">Home</a></li>
        <li class="breadcrumb-item active">Team Details</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <section class="section dashboard">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title"> {{ $team->division }} Division </h3>
                    <div class="card-title">
                        <h1 class="text-center">{{ $team->name }} - Performance Summary</h1>
                      </div>
                    
                    @php
                        $groupedPerformances = $performances->groupBy(function($item) {
                            return $item->tournament->createdEvent->getEvent->name;
                        });

                        // Initialize grand totals
                        $grandTotalPoints = 0;
                        $grandTotalWins = 0;
                        $grandTotalLosses = 0;
                    @endphp

                    <table class="table table-bordered">
                        <thead class="table-primary">
                            <tr>
                                <th>Game</th>
                                <th>Category</th>
                                <th>Type</th>
                                <th>Total Points</th>
                                <th>Wins</th>
                                <th>Losses</th>
                                <th>Standing</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($groupedPerformances as $tournamentName => $tournamentPerformances)
                                {{-- Tournament Header Row --}}
                                <tr class="table-dark">
                                    <td colspan="7" class="fw-bold text-uppercase">
                                        🏆 {{ $tournamentName }}
                                    </td>
                                </tr>

                                @foreach($tournamentPerformances as $performance)
                                    <tr>
                                        <td>{{ $performance->tournament->createdEvent->getEvent->category->name }}</td>
                                        <td>{{ $performance->tournament->category }}</td>
                                        <td>
                                            @if( $performance->tournament->type == "double_elimination")
                                                Double Elimination
                                            @elseif( $performance->tournament->type == "single_elimination")
                                                Single Elimination
                                            @elseif( $performance->tournament->type == "round_robin")
                                                Round Robin
                                            @endif 
                                        </td>
                                        <td>{{ number_format($performance->points, 0, '.', ',') }}</td>
                                        <td>{{ $performance->wins }}</td>
                                        <td>{{ $performance->losses }}</td>
                                        <td>
                                            @php
                                                $standing = $performance->tournament->progress()
                                                    ->orderByDesc('points')
                                                    ->orderByDesc('wins')
                                                    ->pluck('team_id')
                                                    ->search($team->id) + 1;

                                                $totalTeams = $performance->tournament->progress()->count();

                                                // Accumulate totals
                                                $grandTotalPoints += $performance->points;
                                                $grandTotalWins += $performance->wins;
                                                $grandTotalLosses += $performance->losses;
                                            @endphp
                                            {{ $standing }} / {{ $totalTeams }}
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach

                            {{-- GRAND TOTAL ROW --}}
                            <tr class="table-secondary fw-bold text-uppercase">
                                <td colspan="3" class="text-end">Grand Total:</td>
                                <td>{{ number_format($grandTotalPoints, 0, '.', ',') }}</td>
                                <td>{{ $grandTotalWins }}</td>
                                <td>{{ $grandTotalLosses }}</td>
                                <td>-</td>
                            </tr>
                        </tbody>
                    </table>

                </div>
            </div>
           
        </div>

        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="card-title">
                        <h1 class="text-center">{{ $team->name }} - Point Adjustments</h1>
                    </div>
                    
                    <table class="table table-bordered">
                        <thead class="table-primary">  
                            <tr> 
                                <th>Name</th>
                                <th>Points</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Date</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $additionalAdjustments = $pointAdjustments->filter(fn($a) => $a->point->points_name === 'additional');
                                $deductionAdjustments = $pointAdjustments->filter(fn($a) => $a->point->points_name === 'deduction');
                            @endphp

                            {{-- ADDITIONAL SECTION --}}
                            @if($additionalAdjustments->count())
                                <tr class="table-success">
                                    <td colspan="6" class="fw-bold text-uppercase">🟢 Additional Points</td>
                                </tr>
                                @foreach($additionalAdjustments as $adjustment)
                                    <tr>
                                        <td>{{ $adjustment->point->name }}</td>
                                        <td>{{ number_format($adjustment->points) }}</td>
                                        <td>{{ $adjustment->quantity }}</td>
                                        <td style="color: green;">+{{ number_format($adjustment->total) }}</td>
                                        <td>{{ \Carbon\Carbon::parse($adjustment->date)->format('Y-m-d') }}</td>
                                        <td>{{ $adjustment->remark }}</td>
                                    </tr>
                                @endforeach
                            @endif

                            {{-- DEDUCTION SECTION --}}
                            @if($deductionAdjustments->count())
                                <tr class="table-danger">
                                    <td colspan="6" class="fw-bold text-uppercase">🔴 Deduction Points</td>
                                </tr>
                                @foreach($deductionAdjustments as $adjustment)
                                    <tr>
                                        <td>{{ $adjustment->point->name }}</td>
                                        <td>{{ number_format($adjustment->points) }}</td>
                                        <td>{{ $adjustment->quantity }}</td>
                                        <td style="color: red;">-{{ number_format($adjustment->total) }}</td>
                                        <td>{{ \Carbon\Carbon::parse($adjustment->date)->format('Y-m-d') }}</td>
                                        <td>{{ $adjustment->remark }}</td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>


                    <div class="row mt-4 g-4">
                        {{-- Total Additions --}}
                        <div class="col-md-4">
                            <div class="card border-success shadow">
                                <div class="card-body text-success">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-arrow-up-circle-fill fs-3 me-2"></i>
                                        <h5 class="card-title mb-0">Total Additions</h5>
                                    </div>
                                    <p class="card-text fs-5 fw-bold mb-0">+ {{ number_format($additions) }} points</p>
                                </div>
                            </div>
                        </div>

                        {{-- Total Deductions --}}
                        <div class="col-md-4">
                            <div class="card border-danger shadow">
                                <div class="card-body text-danger">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-arrow-down-circle-fill fs-3 me-2"></i>
                                        <h5 class="card-title mb-0">Total Deductions</h5>
                                    </div>
                                    <p class="card-text fs-5 fw-bold mb-0">- {{ number_format($deductions) }} points</p>
                                </div>
                            </div>
                        </div>

                        {{-- Net Adjustment --}}
                        <div class="col-md-4">
                            @php
                                $netPositive = $netAdjustment >= 0;
                                $netColor = $netPositive ? 'text-success border-success' : 'text-danger border-danger';
                                $netIcon = $netPositive ? 'bi-plus-circle-fill' : 'bi-dash-circle-fill';
                            @endphp
                            <div class="card {{ $netColor }} shadow">
                                <div class="card-body {{ $netColor }}">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi {{ $netIcon }} fs-3 me-2"></i>
                                        <h5 class="card-title mb-0">Net Adjustment</h5>
                                    </div>
                                    <p class="card-text fs-5 fw-bold mb-0">
                                        {{ $netPositive ? '+' : '-' }} {{ number_format(abs($netAdjustment)) }} points
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>


                </div>
            </div>
           
        </div>
    </div>
  </section>


@endsection

